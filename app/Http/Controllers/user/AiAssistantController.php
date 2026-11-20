<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Job;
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

        // 1. Nếu đã cấu hình Google Gemini API Key -> Sử dụng Gemini AI
        $response = null;
        $source = 'builtin';
        if ($this->gemini->isConfigured()) {
            $response = $this->gemini->chatCareer($message, $history);
            if (!empty($response)) {
                $source = 'gemini';
            }
        }

        // 2. Dự phòng: Engine Tuyển dụng nội bộ (Built-in Career Engine)
        if (empty($response)) {
            $response = $this->generateRecruitmentReply($message);
            $source = 'builtin';
        }

        // Lưu phản hồi của AI vào CSDL để Admin theo dõi toàn bộ luồng trò chuyện
        $aiMsg = SupportMessage::create([
            'support_conversation_id' => $conversation->id,
            'sender_type' => 'ai',
            'message' => $response,
            'is_read' => true,
        ]);

        $structuredData = $this->findStructuredJobsForMessage($message);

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
    private function generateRecruitmentReply(string $msg): string
    {
        $lower = mb_strtolower($msg, 'UTF-8');

        // 1. Trường hợp: Tìm kiếm việc làm
        if (Str::contains($lower, ['tìm việc', 'việc làm', 'tuyển dụng', 'job', 'vị trí', 'công việc', 'developer', 'bán hàng', 'kế toán', 'marketing'])) {
            $filler = ['tìm việc làm', 'tìm việc', 'việc làm', 'tuyển dụng', 'tìm cho mình', 'tìm giúp', 'có việc', 'nào không', 'ở đâu', 'cho tôi', 'vị trí'];
            $cleanKeyword = trim(str_ireplace($filler, '', $msg));

            $jobsQuery = Job::where('status', 1);
            if (!empty($cleanKeyword) && mb_strlen($cleanKeyword) >= 2) {
                $jobsQuery->where(function($q) use ($cleanKeyword) {
                    $q->where('title', 'like', '%' . $cleanKeyword . '%')
                      ->orWhere('keywords', 'like', '%' . $cleanKeyword . '%')
                      ->orWhere('description', 'like', '%' . $cleanKeyword . '%')
                      ->orWhere('company_name', 'like', '%' . $cleanKeyword . '%')
                      ->orWhere('province', 'like', '%' . $cleanKeyword . '%');
                });
            }

            $jobs = $jobsQuery->orderBy('isFeatured', 'desc')->orderBy('created_at', 'desc')->take(3)->get();

            // Nếu không tìm thấy theo từ khóa, lấy 3 việc làm nổi bật nhất gợi ý
            $isFallback = false;
            if ($jobs->isEmpty()) {
                $jobs = Job::where('status', 1)->orderBy('isFeatured', 'desc')->orderBy('created_at', 'desc')->take(3)->get();
                $isFallback = true;
            }

            if ($jobs->isNotEmpty()) {
                if ($isFallback && !empty($cleanKeyword)) {
                    $reply = "Hiện chưa có bài đăng khớp tuyệt đối với từ khóa **\"{$cleanKeyword}\"**, nhưng mình gợi ý 3 cơ hội việc làm đang HOT nhất trên hệ thống:\n\n";
                } else {
                    $reply = "Dưới đây là các vị trí việc làm phù hợp nhất trên hệ thống dành cho bạn:\n\n";
                }

                foreach ($jobs as $job) {
                    $salary = !empty($job->salary) ? $job->salary : 'Thỏa thuận';
                    $location = !empty($job->province) ? $job->province : 'Toàn quốc';
                    $reply .= "🔹 **{$job->title}**\n";
                    $reply .= "   🏢 {$job->company_name}\n";
                    $reply .= "   💰 Mức lương: {$salary} | 📍 {$location}\n";
                    $reply .= "   👉 [Xem chi tiết & Ứng tuyển ngay](/jobs/detail/{$job->id})\n\n";
                }
                $reply .= "Bạn cũng có thể xem toàn bộ việc làm tại trang [**Tìm việc làm**](/jobs)!";
                return $reply;
            }
        }

        // 2. Trường hợp: Tư vấn viết CV / sửa CV
        if (Str::contains($lower, ['cv', 'hồ sơ', 'kinh nghiệm', 'mục tiêu', 'viết cv', 'tạo cv', 'sửa cv'])) {
            return "💡 **Bí quyết viết CV nổi bật, thu hút nhà tuyển dụng:**\n\n"
                . "1. **Làm nổi bật thành tích bằng số liệu cụ thể:** Nêu rõ kết quả đạt được, đo lường bằng con số thực tế qua các hành động hoặc dự án đã làm.\n"
                . "2. **Thêm kỹ năng & công cụ chuyên môn:** Nêu rõ các phần mềm, kỹ năng thực hành bạn đã sử dụng thành thạo.\n"
                . "3. **Tránh từ ngữ sáo rỗng:** Bỏ các từ chung chung như *\"chăm chỉ\", \"nhiệt huyết\", \"năng động\"* mà hãy chứng minh bằng dự án thực tế.\n\n"
                . "👉 Bạn có thể trải nghiệm ngay công cụ **[Trình tạo CV Online](/cv-builder)** của TopWork để tạo ngay bản CV đẹp mắt và chuẩn chỉnh!";
        }

        // 3. Trường hợp: Luyện phỏng vấn / Câu hỏi phỏng vấn
        if (Str::contains($lower, ['phỏng vấn', 'interview', 'câu hỏi', 'trả lời phỏng vấn', 'deal lương', 'mức lương'])) {
            return "🎯 **5 Câu hỏi phỏng vấn phổ biến nhất & Cách trả lời khôn ngoan:**\n\n"
                . "1. **\"Hãy giới thiệu ngắn gọn về bản thân?\"**\n"
                . "   👉 *Công thức:* 60 giây tóm tắt (Số năm kinh nghiệm + Thành tích nổi bật nhất + Lý do bạn quan tâm vị trí này).\n\n"
                . "2. **\"Điểm mạnh lớn nhất của bạn là gì?\"**\n"
                . "   👉 Nêu kèm minh chứng cụ thể trong dự án gần nhất, không nói chung chung.\n\n"
                . "3. **\"Kỳ vọng mức lương của bạn là bao nhiêu?\"**\n"
                . "   👉 Nêu dải lương (ví dụ: *15 - 18 triệu Net* kèm giải thích dựa trên năng lực và giá trị bạn có thể mang lại ngay cho công ty).\n\n"
                . "4. **\"Tại sao bạn nghỉ việc ở công ty cũ?\"**\n"
                . "   👉 Hướng tới tương lai: *Tìm kiếm thử thách công nghệ mới hoặc cơ hội phát triển quy mô lớn hơn*.\n\n"
                . "Bạn đang chuẩn bị phỏng vấn cho vị trí nào? Hãy nhắn cho mình để mình đưa ra bộ câu hỏi sát nhất nhé!";
        }

        // 4. Trường hợp: Chào hỏi
        if (Str::contains($lower, ['chào', 'hello', 'hi', 'bạn là ai', 'giúp gì'])) {
            $userName = Auth::check() ? Auth::user()->fullname : 'bạn';
            return "Xin chào {$userName}! 👋 Mình là **Trợ lý AI TopWork** (được tích hợp cùng Google Gemini).\n\n"
                . "Mình có thể hỗ trợ bạn:\n"
                . "• 🔍 **Tìm việc làm phù hợp:** (Ví dụ gõ: *Tìm việc Laravel ở Hà Nội*)\n"
                . "• 📝 **Tư vấn viết CV chuẩn:** (Ví dụ gõ: *Góp ý viết CV*)\n"
                . "• 🎯 **Luyện phỏng vấn thử & Deal lương**\n\n"
                . "Hôm nay bạn cần mình hỗ trợ điều gì?";
        }

        // 5. Phản hồi chung
        return "Cảm ơn bạn đã trò chuyện! Để mình hỗ trợ bạn tốt nhất, bạn có thể chọn một trong các gợi ý dưới đây:\n\n"
            . "• Gõ: **\"Tìm việc làm [Ngành nghề / Vị trí]\"** để xem các việc làm đang mở.\n"
            . "• Gõ: **\"Cách viết CV chuẩn\"** để nhận mẹo viết CV có số liệu thực chiến.\n"
            . "• Gõ: **\"Câu hỏi phỏng vấn [Vị trí]\"** để luyện tập trả lời phỏng vấn.\n\n"
            . "Hoặc bạn có thể truy cập [**Trình tạo CV Online**](/cv-builder) để tạo ngay bản CV đẹp mắt nhé!";
    }

    /**
     * Tìm danh sách việc làm có cấu trúc và tham số bộ lọc từ câu chat của người dùng
     */
    public function findStructuredJobsForMessage(string $msg): array
    {
        $lower = mb_strtolower($msg, 'UTF-8');
        
        // 1. Nhận diện địa điểm (Tỉnh/Thành)
        $matchedProvince = null;
        $provincesMap = [
            'hà nội' => 'Thành phố Hà Nội',
            'hồ chí minh' => 'Thành phố Hồ Chí Minh',
            'tp.hcm' => 'Thành phố Hồ Chí Minh',
            'tphcm' => 'Thành phố Hồ Chí Minh',
            'sài gòn' => 'Thành phố Hồ Chí Minh',
            'đà nẵng' => 'Thành phố Đà Nẵng',
            'hải phòng' => 'Thành phố Hải Phòng',
            'cần thơ' => 'Thành phố Cần Thơ',
            'bình dương' => 'Tỉnh Bình Dương',
            'đồng nai' => 'Tỉnh Đồng Nai',
            'bắc ninh' => 'Tỉnh Bắc Ninh',
            'quảng ninh' => 'Tỉnh Quảng Ninh',
            'khánh hòa' => 'Tỉnh Khánh Hòa',
            'nha trang' => 'Tỉnh Khánh Hòa',
            'bà rịa' => 'Tỉnh Bà Rịa - Vũng Tàu',
            'vũng tàu' => 'Tỉnh Bà Rịa - Vũng Tàu',
            'huế' => 'Tỉnh Thừa Thiên Huế',
            'thừa thiên huế' => 'Tỉnh Thừa Thiên Huế',
        ];
        foreach ($provincesMap as $key => $provFullName) {
            if (Str::contains($lower, $key)) {
                $matchedProvince = $provFullName;
                break;
            }
        }

        // 2. Nhận diện khoảng lương (khớp chuẩn với bộ lọc JobsController)
        $matchedSalaryRange = null;
        if (preg_match('/dưới\s*10|nhỏ hơn\s*10|<\s*10/u', $lower)) {
            $matchedSalaryRange = 'under_10';
        } elseif (preg_match('/10\s*(-|đến|tới)\s*15/u', $lower)) {
            $matchedSalaryRange = '10_15';
        } elseif (preg_match('/15\s*(-|đến|tới)\s*20/u', $lower)) {
            $matchedSalaryRange = '15_20';
        } elseif (preg_match('/20\s*(-|đến|tới)\s*25/u', $lower)) {
            $matchedSalaryRange = '20_25';
        } elseif (preg_match('/trên\s*(15|20|25|30)|>\s*(15|20|25|30)|cao/u', $lower)) {
            $matchedSalaryRange = 'above_25';
        } elseif (preg_match('/thương lượng|thỏa thuận/u', $lower)) {
            $matchedSalaryRange = 'negotiable';
        }

        // 3. Tách từ khóa công việc / kỹ năng
        $stopwords = [
            'tìm việc làm', 'tìm việc', 'việc làm', 'tuyển dụng', 'tìm cho mình', 'tìm giúp', 
            'có việc', 'nào không', 'ở đâu', 'cho tôi', 'vị trí', 'ở hà nội', 'tại hà nội', 
            'ở tphcm', 'tại tphcm', 'ở hồ chí minh', 'tại hồ chí minh', 'ở sài gòn', 'tại sài gòn',
            'ở đà nẵng', 'tại đà nẵng', 'hà nội', 'hồ chí minh', 'tphcm', 'đà nẵng',
            'lương trên 15 triệu', 'lương trên 20 triệu', 'lương 15 triệu', 'lương 20 triệu', 
            'lương cao', 'mới nhất', 'hot', 'hôm nay', 'tại', 'ở', 'với'
        ];
        $cleanKeyword = $lower;
        foreach ($stopwords as $stop) {
            $cleanKeyword = str_replace($stop, ' ', $cleanKeyword);
        }
        $cleanKeyword = trim(preg_replace('/\s+/', ' ', $cleanKeyword));

        // 4. Truy vấn CSDL Jobs
        $jobsQuery = Job::with('jobType')->where('status', 1);

        if (!empty($cleanKeyword) && mb_strlen($cleanKeyword) >= 2) {
            // Thử tìm chính xác cả cụm từ trước
            $exactMatchedCount = (clone $jobsQuery)->where(function($q) use ($cleanKeyword) {
                $q->where('title', 'like', '%' . $cleanKeyword . '%')
                  ->orWhere('keywords', 'like', '%' . $cleanKeyword . '%')
                  ->orWhere('company_name', 'like', '%' . $cleanKeyword . '%')
                  ->orWhere('description', 'like', '%' . $cleanKeyword . '%');
            })->count();

            if ($exactMatchedCount > 0) {
                $jobsQuery->where(function($q) use ($cleanKeyword) {
                    $q->where('title', 'like', '%' . $cleanKeyword . '%')
                      ->orWhere('keywords', 'like', '%' . $cleanKeyword . '%')
                      ->orWhere('company_name', 'like', '%' . $cleanKeyword . '%')
                      ->orWhere('description', 'like', '%' . $cleanKeyword . '%');
                });
            } else {
                // Nếu cụm từ dài không có, tách các từ đơn quan trọng (>= 2 ký tự) để tìm kiếm mở rộng
                $words = array_filter(explode(' ', $cleanKeyword));
                $jobsQuery->where(function($q) use ($words) {
                    foreach ($words as $w) {
                        if (mb_strlen($w) >= 2) {
                            $q->orWhere('title', 'like', '%' . $w . '%')
                              ->orWhere('keywords', 'like', '%' . $w . '%')
                              ->orWhere('description', 'like', '%' . $w . '%');
                        }
                    }
                });
            }
        }

        if (!empty($matchedProvince)) {
            $jobsQuery->where(function($q) use ($matchedProvince) {
                $q->where('province', 'like', '%' . $matchedProvince . '%')
                  ->orWhere('location_detail', 'like', '%' . $matchedProvince . '%');
            });
        }

        $jobs = $jobsQuery->orderBy('isFeatured', 'desc')->orderBy('created_at', 'desc')->take(4)->get();

        // Dự phòng: nếu tìm theo từ khóa không có, lấy 3 việc nổi bật gần nhất
        if ($jobs->isEmpty()) {
            $jobs = Job::with('jobType')->where('status', 1)
                ->orderBy('isFeatured', 'desc')
                ->orderBy('created_at', 'desc')
                ->take(3)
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
            'filter_params' => [
                'keyword' => $cleanKeyword,
                'province' => $matchedProvince ?? '',
                'salary_range' => $matchedSalaryRange ?? '',
            ]
        ];
    }
}
