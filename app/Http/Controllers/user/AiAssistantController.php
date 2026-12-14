<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\Career;
use App\Models\SupportConversation;
use App\Models\SupportMessage;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class AiAssistantController extends Controller
{
    protected GeminiService $gemini;

    public function __construct(GeminiService $gemini)
    {
        $this->gemini = $gemini;
    }

    /**
     * Xử lý tin nhắn gửi tới Trợ lý AI (Google Gemini + Engine dự phòng) & Đồng bộ về CSKH Admin
     */
    public function chat(Request $request)
    {
        $message = trim($request->input('message') ?? $request->json('message') ?? '');
        if (empty($message)) {
            $raw = json_decode($request->getContent(), true);
            $message = trim($raw['message'] ?? '');
        }
        if (empty($message)) {
            return response()->json([
                'status' => false,
                'reply' => 'Bạn vui lòng nhập câu hỏi hoặc yêu cầu để mình hỗ trợ nhé!'
            ]);
        }

        $sessionId = $request->input('session_id') ?? $request->header('X-Session-Id');
        if (empty($sessionId)) {
            $sessionId = 'cskh_' . time() . '_' . Str::random(12);
        }

        // Tìm hoặc tạo cuộc hội thoại CSKH
        $conversation = SupportConversation::firstOrCreate(
            ['session_id' => $sessionId],
            [
                'user_id' => Auth::id(),
                'user_name' => Auth::check() ? Auth::user()->fullname : 'Khách truy cập',
                'user_email' => Auth::check() ? Auth::user()->email : null,
                'status' => 'ai_answering',
            ]
        );

        if (Auth::check() && empty($conversation->user_id)) {
            $conversation->update([
                'user_id' => Auth::id(),
                'user_name' => Auth::user()->fullname,
                'user_email' => Auth::user()->email,
            ]);
        }

        // Lưu tin nhắn của người dùng vào CSDL
        $userMsg = SupportMessage::create([
            'support_conversation_id' => $conversation->id,
            'sender_type' => 'user',
            'sender_id' => Auth::id(),
            'message' => $message,
            'is_read' => true,
        ]);

        $conversation->update(['last_message_at' => now()]);

        $history = $request->input('history');
        if (is_string($history)) {
            $history = json_decode($history, true);
        }
        if (!is_array($history)) {
            $history = [];
        }

        // 1. Phân tích ngữ cảnh & nhận diện xem người dùng có đang hỏi tìm việc làm không
        $structuredData = $this->findStructuredJobsForMessage($message);
        $structuredData['is_job_search'] = (bool) preg_match(
            '/(tìm việc|việc làm|tuyển dụng|ứng tuyển|đang tuyển|có việc|vị trí nào|job|thực tập|fresher|intern|lương\s*\d|tại\s*(hà nội|tp|hcm|đà nẵng|hồ chí minh|nghệ an|vinh|hải phòng|cần thơ))/iu',
            $message
        );

        // 2. Nếu đã cấu hình Google Gemini API Key -> Sử dụng Gemini AI kèm ngữ cảnh việc làm chuẩn xác
        $response = null;
        $source = 'builtin';
        if ($this->gemini->isConfigured()) {
            $response = $this->gemini->chatCareer($message, $history, $structuredData['jobs_models'] ?? null, $structuredData);
            if (!empty($response)) {
                $source = 'gemini';
            }
        }

        // 3. Dự phòng: Engine Tuyển dụng nội bộ (Đồng bộ 100% danh sách việc làm chính xác)
        if (empty($response)) {
            $response = $this->generateRecruitmentReply($message, $structuredData);
            $source = 'builtin';
        }

        // Lưu phản hồi của AI vào CSDL để Admin theo dõi toàn bộ luồng trò chuyện
        $aiMsg = SupportMessage::create([
            'support_conversation_id' => $conversation->id,
            'sender_type' => 'ai',
            'message' => $response,
            'is_read' => true,
        ]);

        return response()->json([
            'status' => true,
            'source' => $source,
            'session_id' => $sessionId,
            'user_message_id' => $userMsg->id,
            'ai_message_id' => $aiMsg->id,
            'reply' => $response,
            'jobs' => $structuredData['jobs'],
            'filter_params' => $structuredData['filter_params'],
        ]);
    }

    /**
     * Lắng nghe tin nhắn mới từ CSKH Admin (Polling realtime cho khách)
     */
    public function poll(Request $request)
    {
        $sessionId = $request->query('session_id');
        $lastId = (int)$request->query('last_id', 0);

        if (empty($sessionId)) {
            return response()->json(['status' => false, 'messages' => []]);
        }

        $conversation = SupportConversation::where('session_id', $sessionId)->first();
        if (!$conversation) {
            return response()->json(['status' => false, 'messages' => []]);
        }

        // Lấy tin nhắn mới chưa nhận (đặc biệt là tin do Admin gửi)
        $messages = SupportMessage::where('support_conversation_id', $conversation->id)
            ->where('id', '>', $lastId)
            ->where('sender_type', 'admin')
            ->orderBy('id', 'asc')
            ->get()
            ->map(function ($m) {
                return [
                    'id' => $m->id,
                    'sender_type' => $m->sender_type,
                    'sender_name' => $m->senderUser ? $m->senderUser->fullname : 'Chuyên viên CSKH',
                    'message' => $m->message,
                    'created_at' => $m->created_at->format('H:i - d/m/Y'),
                ];
            });

        if ($messages->isNotEmpty()) {
            $conversation->update(['unread_for_user' => 0]);
        }

        return response()->json([
            'status' => true,
            'conversation_status' => $conversation->status,
            'messages' => $messages
        ]);
    }

    /**
     * Lấy lịch sử hội thoại khi người dùng F5 hoặc mở lại widget
     */
    public function history(Request $request)
    {
        $sessionId = $request->query('session_id');
        if (empty($sessionId)) {
            return response()->json(['status' => false, 'messages' => []]);
        }

        $conversation = SupportConversation::where('session_id', $sessionId)->first();
        if (!$conversation) {
            return response()->json(['status' => false, 'messages' => []]);
        }

        $messages = SupportMessage::where('support_conversation_id', $conversation->id)
            ->orderBy('id', 'asc')
            ->take(50)
            ->get()
            ->map(function ($m) {
                return [
                    'id' => $m->id,
                    'sender_type' => $m->sender_type,
                    'sender_name' => $m->sender_type === 'admin' 
                        ? ($m->senderUser ? $m->senderUser->fullname : 'Chuyên viên CSKH')
                        : ($m->sender_type === 'user' ? 'Bạn' : 'Trợ lý AI'),
                    'message' => $m->message,
                    'created_at' => $m->created_at->format('H:i - d/m/Y'),
                ];
            });

        return response()->json([
            'status' => true,
            'conversation_status' => $conversation->status,
            'messages' => $messages
        ]);
    }

    /**
     * Bộ máy phản hồi nghề nghiệp thông minh tích hợp sẵn
     */
    private function generateRecruitmentReply(string $msg, ?array $structuredData = null): string
    {
        $lower = mb_strtolower($msg, 'UTF-8');

        // 1. Trường hợp: Tư vấn viết CV / sửa CV
        if (Str::contains($lower, ['cv', 'hồ sơ', 'mục tiêu', 'viết cv', 'tạo cv', 'sửa cv'])) {
            return "💡 **Bí quyết viết CV nổi bật, thu hút nhà tuyển dụng:**\n\n"
                . "1. **Làm nổi bật thành tích bằng số liệu cụ thể:** Nêu rõ kết quả đạt được, đo lường bằng con số thực tế qua các hành động hoặc dự án đã làm.\n"
                . "2. **Thêm kỹ năng & công cụ chuyên môn:** Nêu rõ các phần mềm, kỹ năng thực hành bạn đã sử dụng thành thạo.\n"
                . "3. **Tránh từ ngữ sáo rỗng:** Bỏ các từ chung chung như *\"chăm chỉ\", \"nhiệt huyết\", \"năng động\"* mà hãy chứng minh bằng dự án thực tế.\n\n"
                . "👉 Bạn có thể trải nghiệm ngay công cụ **[Trình tạo CV Online](/cv-builder)** của TopWork để tạo ngay bản CV đẹp mắt và chuẩn chỉnh!";
        }

        // 2. Trường hợp: Luyện phỏng vấn / Câu hỏi phỏng vấn
        if (Str::contains($lower, ['phỏng vấn', 'interview', 'câu hỏi', 'trả lời phỏng vấn', 'deal lương'])) {
            return "🎯 **5 Câu hỏi phỏng vấn phổ biến nhất & Cách trả lời khôn ngoan:**\n\n"
                . "1. **\"Hãy giới thiệu ngắn gọn về bản thân?\"**\n"
                . "   👉 *Công thức:* 60 giây tóm tắt (Số năm kinh nghiệm + Thành tích nổi bật nhất + Lý do bạn quan tâm vị trí này).\n\n"
                . "2. **\"Điểm mạnh lớn nhất của bạn là gì?\"**\n"
                . "   👉 Nêu kèm minh chứng cụ thể trong dự án gần nhất, không nói chung chung.\n\n"
                . "3. **\"Kỳ vọng mức lương của bạn là bao nhiêu?\"**\n"
                . "   👉 Nêu dải lương kèm giải thích dựa trên năng lực và giá trị bạn có thể mang lại ngay cho công ty.\n\n"
                . "4. **\"Tại sao bạn nghỉ việc ở công ty cũ?\"**\n"
                . "   👉 Hướng tới tương lai: *Tìm kiếm thử thách công nghệ mới hoặc cơ hội phát triển quy mô lớn hơn*.\n\n"
                . "Bạn đang chuẩn bị phỏng vấn cho vị trí nào? Hãy nhắn cho mình để mình đưa ra bộ câu hỏi sát nhất nhé!";
        }

        // 3. Trường hợp: Chào hỏi đơn thuần
        if (in_array(trim($lower), ['chào', 'hello', 'hi', 'alo', 'chào bạn', 'bạn là ai', 'giúp gì'])) {
            $userName = Auth::check() ? Auth::user()->fullname : 'bạn';
            return "Xin chào {$userName}! 👋 Mình là **Trợ lý AI TopWork**.\n\n"
                . "Mình có thể hỗ trợ bạn:\n"
                . "• 🔍 **Tìm việc làm phù hợp:** (Ví dụ gõ: *Kế toán*, *Lập trình Laravel ở Hà Nội*)\n"
                . "• 📝 **Tư vấn viết CV chuẩn:** (Ví dụ gõ: *Góp ý viết CV*)\n"
                . "• 🎯 **Luyện phỏng vấn thử & Deal lương**\n\n"
                . "Hôm nay bạn cần mình hỗ trợ điều gì?";
        }

        // 4. Mặc định: Phản hồi tìm kiếm việc làm (đồng bộ 100% với structuredData)
        $jobs = !empty($structuredData['jobs']) ? $structuredData['jobs'] : [];
        $isFallback = !empty($structuredData['is_fallback']);
        $cleanKeyword = $structuredData['clean_keyword'] ?? '';
        $provinceDisplay = $structuredData['province_display'] ?? '';
        $salaryDisplay = $structuredData['salary_display'] ?? '';

        if (!empty($jobs)) {
            if ($isFallback) {
                $reply = ($structuredData['fallback_reason'] ?? "Hiện chưa có bài đăng khớp trực tiếp với yêu cầu của bạn.") 
                    . "\n\nTopWork gợi ý bạn các cơ hội việc làm nổi bật đang tuyển gấp trên hệ thống:\n\n";
            } else {
                $kwStr = !empty($cleanKeyword) ? " với từ khóa **\"{$cleanKeyword}\"**" : "";
                $locStr = !empty($provinceDisplay) ? " tại **{$provinceDisplay}**" : "";
                $salStr = !empty($salaryDisplay) ? " (mức lương {$salaryDisplay})" : "";
                $reply = "Dưới đây là các vị trí việc làm phù hợp nhất{$kwStr}{$locStr}{$salStr} trên hệ thống:\n\n";
            }

            foreach (array_slice($jobs, 0, 4) as $job) {
                $salary = !empty($job['salary']) ? $job['salary'] : 'Thỏa thuận';
                $location = !empty($job['province']) ? $job['province'] : 'Toàn quốc';
                $reply .= "🔹 **{$job['title']}**\n";
                $reply .= "   🏢 {$job['company_name']}\n";
                $reply .= "   💰 Mức lương: {$salary} | 📍 {$location}\n";
                $reply .= "   👉 [Xem chi tiết & Ứng tuyển ngay]({$job['detail_url']})\n\n";
            }
            $reply .= "Bạn cũng có thể xem toàn bộ việc làm tại trang [**Tìm việc làm**](/jobs)!";
            return $reply;
        }

        return "Cảm ơn bạn đã trò chuyện! Hãy nhập vị trí công việc, kỹ năng hoặc địa điểm mong muốn (Ví dụ: *Kế toán*, *Lập trình PHP tại Hà Nội*) để mình gợi ý việc làm tốt nhất nhé!";
    }

    /**
     * Tìm danh sách việc làm có cấu trúc và tham số bộ lọc từ câu chat của người dùng
     * (Sử dụng thuật toán xếp hạng ưu tiên Độ khớp chính xác Tiêu đề > Ngành nghề > Kỹ năng)
     */
    public function findStructuredJobsForMessage(string $msg): array
    {
        $lower = mb_strtolower(trim($msg), 'UTF-8');
        $clean = $lower;

        // 1. Nhận diện địa điểm (Tỉnh/Thành & Đô thị lớn)
        $matchedProvince = null;
        $provinceDisplay = null;
        $locationAliases = [
            'thành phố hồ chí minh' => 'Thành phố Hồ Chí Minh',
            'tp hồ chí minh' => 'Thành phố Hồ Chí Minh',
            'tp.hồ chí minh' => 'Thành phố Hồ Chí Minh',
            'tp.hcm' => 'Thành phố Hồ Chí Minh',
            'tphcm' => 'Thành phố Hồ Chí Minh',
            'sài gòn' => 'Thành phố Hồ Chí Minh',
            'hồ chí minh' => 'Thành phố Hồ Chí Minh',
            'thành phố hà nội' => 'Thành phố Hà Nội',
            'hà nội' => 'Thành phố Hà Nội',
            'thành phố đà nẵng' => 'Thành phố Đà Nẵng',
            'đà nẵng' => 'Thành phố Đà Nẵng',
            'thành phố hải phòng' => 'Thành phố Hải Phòng',
            'hải phòng' => 'Thành phố Hải Phòng',
            'thành phố cần thơ' => 'Thành phố Cần Thơ',
            'cần thơ' => 'Thành phố Cần Thơ',
            'thành phố vinh' => 'Tỉnh Nghệ An',
            'tp vinh' => 'Tỉnh Nghệ An',
            'nghệ an' => 'Tỉnh Nghệ An',
            'bình dương' => 'Tỉnh Bình Dương',
            'đồng nai' => 'Tỉnh Đồng Nai',
            'bắc ninh' => 'Tỉnh Bắc Ninh',
            'quảng ninh' => 'Tỉnh Quảng Ninh',
            'khánh hòa' => 'Tỉnh Khánh Hòa',
            'nha trang' => 'Tỉnh Khánh Hòa',
            'bà rịa' => 'Tỉnh Bà Rịa - Vũng Tàu',
            'vũng tàu' => 'Tỉnh Bà Rịa - Vũng Tàu',
            'thừa thiên huế' => 'Tỉnh Thừa Thiên Huế',
            'huế' => 'Tỉnh Thừa Thiên Huế',
            'long an' => 'Tỉnh Long An',
            'thanh hóa' => 'Tỉnh Thanh Hóa',
            'hải dương' => 'Tỉnh Hải Dương',
            'nam định' => 'Tỉnh Nam Định',
            'hưng yên' => 'Tỉnh Hưng Yên',
            'vĩnh phúc' => 'Tỉnh Vĩnh Phúc',
            'thái nguyên' => 'Tỉnh Thái Nguyên',
            'bắc giang' => 'Tỉnh Bắc Giang',
            'lâm đồng' => 'Tỉnh Lâm Đồng',
            'đà lạt' => 'Tỉnh Lâm Đồng',
            'tiền giang' => 'Tỉnh Tiền Giang',
            'quảng nam' => 'Tỉnh Quảng Nam',
            'bình định' => 'Tỉnh Bình Định',
            'quy nhơn' => 'Tỉnh Bình Định',
        ];

        foreach ($locationAliases as $alias => $stdName) {
            if (Str::contains($clean, $alias)) {
                $matchedProvince = $stdName;
                $provinceDisplay = (in_array($alias, ['thành phố vinh', 'tp vinh'])) ? 'Thành phố Vinh (Nghệ An)' : $stdName;
                $clean = str_replace($alias, ' ', $clean);
                break;
            }
        }

        // 2. Nhận diện mức lương (đồng bộ với bộ lọc JobsController)
        $matchedSalaryRange = null;
        $salaryDisplay = null;
        if (preg_match('/(lương\s*)?(dưới|<)\s*10\s*(triệu|tr|vnd|đ)?/u', $clean)) {
            $matchedSalaryRange = 'under_10';
            $salaryDisplay = 'dưới 10 triệu';
        } elseif (preg_match('/(lương\s*)?10\s*(-|đến|tới)\s*15\s*(triệu|tr|vnd|đ)?/u', $clean)) {
            $matchedSalaryRange = '10_15';
            $salaryDisplay = '10 - 15 triệu';
        } elseif (preg_match('/(lương\s*)?15\s*(-|đến|tới)\s*20\s*(triệu|tr|vnd|đ)?/u', $clean)) {
            $matchedSalaryRange = '15_20';
            $salaryDisplay = '15 - 20 triệu';
        } elseif (preg_match('/(lương\s*)?20\s*(-|đến|tới)\s*25\s*(triệu|tr|vnd|đ)?/u', $clean)) {
            $matchedSalaryRange = '20_25';
            $salaryDisplay = '20 - 25 triệu';
        } elseif (preg_match('/(lương\s*)?(trên|>|hơn)\s*(15|20|25|30)\s*(triệu|tr|vnd|đ)?/u', $clean, $m)) {
            $val = intval($m[3]);
            $matchedSalaryRange = ($val >= 25) ? 'above_25' : '15_20';
            $salaryDisplay = "trên {$val} triệu";
        } elseif (preg_match('/(lương\s*)?(khoảng|tầm)?\s*(15|20|25|10)\s*(triệu|tr)/u', $clean, $m)) {
            $val = intval($m[3]);
            $matchedSalaryRange = ($val >= 20) ? '20_25' : '15_20';
            $salaryDisplay = "khoảng {$val} triệu";
        } elseif (preg_match('/thương lượng|thỏa thuận/u', $clean)) {
            $matchedSalaryRange = 'negotiable';
            $salaryDisplay = 'thỏa thuận';
        }

        $isInternSearch = (bool)preg_match('/thực tập|mới ra trường|mới tốt nghiệp|sinh viên|intern|fresher/u', $lower);

        // Xóa tất cả các biểu thức liên quan đến lương khỏi từ khóa tìm kiếm
        $clean = preg_replace('/(mức\s*)?lương\s*(cao|thỏa thuận|thương lượng)?/ui', ' ', $clean);
        $clean = preg_replace('/(trên|dưới|>|<|từ|đến|hơn|khoảng|tầm)?\s*\d+(\.\d+)?\s*(-|đến|tới)?\s*(\d+(\.\d+)?)?\s*(triệu|tr|vnd|đ|k)?/ui', ' ', $clean);

        // Xóa stopwords thông dụng tiếng Việt
        $commonStopwords = [
            'tìm việc làm', 'tìm việc', 'việc làm', 'tuyển dụng', 'công việc', 'vị trí', 'nghề nghiệp',
            'tìm cho mình', 'tìm giúp', 'có việc', 'nào không', 'ở đâu', 'cho tôi', 'cho mình',
            'thành phố', 'tỉnh', 'khu vực', 'ở', 'tại', 'với', 'cho', 'mới nhất', 'hot', 'hôm nay',
            'cần tìm', 'muốn tìm', 'xin việc', 'ứng tuyển', 'hãy tìm', 'giúp',
            'thực tập', 'mới ra trường', 'mới tốt nghiệp', 'sinh viên'
        ];
        foreach ($commonStopwords as $sw) {
            $clean = str_replace($sw, ' ', $clean);
        }
        $clean = preg_replace('/(?<!\p{L})(?:mình|tôi|em|anh|chị|bạn|nhé|nha|ạ|ơi|những|các|đang|cần|muốn|tìm|với|cho|giúp)(?!\p{L})/iu', ' ', $clean);
        $clean = trim(preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $clean));
        $clean = trim(preg_replace('/\s+/', ' ', $clean));

        // 4. Khởi tạo truy vấn dữ liệu từ CSDL
        $jobsQuery = Job::with(['career', 'jobType'])->where('status', 1);

        if (!empty($matchedProvince)) {
            $jobsQuery->where(function($q) use ($matchedProvince) {
                $q->where('province', 'like', '%' . $matchedProvince . '%')
                  ->orWhere('location_detail', 'like', '%' . $matchedProvince . '%');
            });
        }

        if ($isInternSearch) {
            $jobsQuery->where(function($q) {
                $q->where('job_level', 'like', '%thực tập%')
                  ->orWhere('job_level', 'like', '%intern%')
                  ->orWhere('job_level', 'like', '%fresher%')
                  ->orWhere('title', 'like', '%thực tập%')
                  ->orWhere('title', 'like', '%intern%')
                  ->orWhere('title', 'like', '%fresher%')
                  ->orWhere('experience', 'none')
                  ->orWhere('experience', '0')
                  ->orWhere('experience', 'like', '%không%');
            });
        }

        // Lọc theo khoảng lương chính xác nếu người dùng yêu cầu
        if (!empty($matchedSalaryRange)) {
            $currentJobs = (clone $jobsQuery)->get(['id', 'salary']);
            $matchedIds = [];
            foreach ($currentJobs as $cj) {
                if ($this->matchSalaryRange($cj->salary, $matchedSalaryRange)) {
                    $matchedIds[] = $cj->id;
                }
            }
            if (!empty($matchedIds)) {
                $jobsQuery->whereIn('id', $matchedIds);
            }
        }

        $isFallback = false;
        $fallbackReason = null;
        $jobs = collect();

        if (!empty($clean) && mb_strlen($clean) >= 2) {
            $matchedCareerIds = Career::where('name', 'like', '%' . $clean . '%')->pluck('id')->toArray();

            // TIER 1A: Khớp cụm từ chính xác trong Tiêu đề, Kỹ năng, Ngành nghề
            $exactQuery = (clone $jobsQuery)->where(function($q) use ($clean, $matchedCareerIds) {
                $q->where('title', 'like', '%' . $clean . '%')
                  ->orWhere('keywords', 'like', '%' . $clean . '%');
                if (!empty($matchedCareerIds)) {
                    $q->orWhereIn('career_id', $matchedCareerIds);
                }
            });

            if ($exactQuery->count() > 0) {
                $careerList = empty($matchedCareerIds) ? '0' : implode(',', $matchedCareerIds);
                $escapedKw = addslashes($clean);
                $jobs = $exactQuery->orderByRaw("
                    CASE 
                        WHEN title LIKE '%{$escapedKw}%' THEN 1
                        WHEN career_id IN ({$careerList}) THEN 2
                        WHEN keywords LIKE '%{$escapedKw}%' THEN 3
                        ELSE 4
                    END ASC, isFeatured DESC, created_at DESC
                ")->take(4)->get();
            } else {
                // TIER 1B: Khớp từng từ đơn
                $words = array_values(array_filter(explode(' ', $clean), fn($w) => mb_strlen($w) >= 2));
                if (!empty($words)) {
                    $tokenQuery = (clone $jobsQuery)->where(function($q) use ($words) {
                        foreach ($words as $w) {
                            $q->where(function($sub) use ($w) {
                                $sub->where('title', 'like', '%' . $w . '%')
                                    ->orWhere('keywords', 'like', '%' . $w . '%')
                                    ->orWhereHas('career', function($cq) use ($w) {
                                        $cq->where('name', 'like', '%' . $w . '%');
                                    });
                            });
                        }
                    });
                    if ($tokenQuery->count() > 0) {
                        $jobs = $tokenQuery->orderBy('isFeatured', 'desc')->orderBy('created_at', 'desc')->take(4)->get();
                    }
                }

                // TIER 2: Tìm trong mô tả (chỉ khi không có kết quả ở tiêu đề)
                if ($jobs->isEmpty()) {
                    $descQuery = (clone $jobsQuery)->where('description', 'like', '%' . $clean . '%');
                    if ($descQuery->count() > 0) {
                        $jobs = $descQuery->orderBy('isFeatured', 'desc')->orderBy('created_at', 'desc')->take(4)->get();
                    }
                }
            }
        } else {
            // Không có từ khóa chức danh cụ thể (ví dụ chỉ tìm theo địa điểm hoặc thực tập)
            $jobs = $jobsQuery->orderBy('isFeatured', 'desc')->orderBy('created_at', 'desc')->take(4)->get();
        }

        // Xử lý khi rỗng (Fallback)
        if ($jobs->isEmpty()) {
            $isFallback = true;
            if (!empty($provinceDisplay)) {
                $fallbackReason = "Khu vực **{$provinceDisplay}** hiện chưa có tin tuyển dụng phù hợp";
            } elseif (!empty($clean)) {
                $fallbackReason = "Từ khóa **\"{$clean}\"** hiện chưa có bài đăng khớp trực tiếp";
            } else {
                $fallbackReason = "Hiện chưa có việc làm khớp hoàn toàn với tiêu chí bạn tìm kiếm";
            }

            // Gợi ý 4 việc làm HOT nhất trên hệ thống
            $jobs = Job::with(['career', 'jobType'])->where('status', 1)
                ->orderBy('isFeatured', 'desc')
                ->orderBy('created_at', 'desc')
                ->take(4)
                ->get();
        }

        $formattedJobs = $jobs->map(function ($job) {
            return [
                'id' => $job->id,
                'title' => $job->title,
                'company_name' => $job->company_name,
                'salary' => !empty($job->salary) ? $job->salary : 'Thỏa thuận',
                'province' => !empty($job->province) ? $job->province : 'Toàn quốc',
                'job_type' => $job->jobType ? $job->jobType->name : 'Toàn thời gian',
                'detail_url' => route('jobDetail', $job->id),
            ];
        })->toArray();

        return [
            'jobs' => $formattedJobs,
            'jobs_models' => $jobs,
            'clean_keyword' => $clean,
            'is_fallback' => $isFallback,
            'fallback_reason' => $fallbackReason,
            'province_display' => $provinceDisplay,
            'salary_display' => $salaryDisplay,
            'filter_params' => [
                'keyword' => $clean,
                'province' => $matchedProvince ?? '',
                'salary_range' => $matchedSalaryRange ?? '',
            ]
        ];
    }

    /**
     * So khớp khoảng lương của việc làm
     */
    private function matchSalaryRange(?string $salaryText, string $range): bool
    {
        if (empty($salaryText)) return true;
        $s = mb_strtolower(trim($salaryText), 'UTF-8');
        if (Str::contains($s, ['thỏa thuận', 'thương lượng'])) {
            return $range === 'negotiable';
        }
        if ($range === 'negotiable') return false;

        $min = 0; $max = 0;
        if (preg_match('/(\d+)\s*(-|đến|tới)\s*(\d+)\s*triệu/u', $s, $m)) {
            $min = intval($m[1]);
            $max = intval($m[3]);
        } elseif (preg_match('/(\d+)\s*triệu/u', $s, $m)) {
            $min = intval($m[1]);
            $max = intval($m[1]);
        } elseif (preg_match_all('/(\d{1,3})\.000\.000/u', $s, $m)) {
            if (!empty($m[1])) {
                $vals = array_map('intval', $m[1]);
                $min = min($vals);
                $max = max($vals);
            }
        } elseif (preg_match_all('/(\d+)/u', $s, $m)) {
            $vals = array_filter(array_map('intval', $m[1]), fn($v) => $v > 0 && $v < 1000);
            if (!empty($vals)) {
                $min = min($vals);
                $max = max($vals);
            }
        }

        if ($min == 0 && $max == 0) return true;

        switch ($range) {
            case 'under_10':
                return $min < 10;
            case '10_15':
                return ($min <= 15 && $max >= 10);
            case '15_20':
                return ($min <= 20 && $max >= 15);
            case '20_25':
                return ($min <= 25 && $max >= 20);
            case 'above_25':
                return $max >= 25;
            default:
                return true;
        }
    }
}
