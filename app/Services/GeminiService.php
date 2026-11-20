<?php

namespace App\Services;

use App\Models\Job;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    protected string $apiKey;
    protected string $model;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key') ?: env('GEMINI_API_KEY', '');
        $this->model = config('services.gemini.model') ?: env('GEMINI_MODEL', 'gemini-3.5-flash');
        $this->baseUrl = "https://generativelanguage.googleapis.com/v1beta/models/{$this->model}:generateContent";
    }

    /**
     * Kiểm tra xem API Key đã được cấu hình chưa
     */
    public function isConfigured(): bool
    {
        return !empty($this->apiKey);
    }

    /**
     * Gửi yêu cầu sinh nội dung văn bản tới Google Gemini
     */
    public function generateText(string $prompt, array $history = [], ?string $systemInstruction = null): ?string
    {
        if (!$this->isConfigured()) {
            return null;
        }

        try {
            $contents = [];

            // Thêm các lượt trò chuyện trước (nếu có)
            foreach (array_slice($history, -6) as $turn) {
                if (isset($turn['role']) && isset($turn['text'])) {
                    $role = ($turn['role'] === 'user') ? 'user' : 'model';
                    $contents[] = [
                        'role' => $role,
                        'parts' => [['text' => $turn['text']]]
                    ];
                }
            }

            // Thêm tin nhắn hiện tại
            $contents[] = [
                'role' => 'user',
                'parts' => [['text' => $prompt]]
            ];

            $payload = [
                'contents' => $contents,
                'generationConfig' => [
                    'temperature' => 0.85,
                    'maxOutputTokens' => 800,
                ]
            ];

            if (!empty($systemInstruction)) {
                $payload['system_instruction'] = [
                    'parts' => [['text' => $systemInstruction]]
                ];
            }

            $url = "{$this->baseUrl}?key={$this->apiKey}";

            $response = Http::timeout(8)->post($url, $payload);

            if ($response->successful()) {
                $data = $response->json();
                $parts = $data['candidates'][0]['content']['parts'] ?? [];
                $textParts = [];
                foreach ($parts as $part) {
                    if (isset($part['text'])) {
                        $textParts[] = $part['text'];
                    }
                }
                if (!empty($textParts)) {
                    return implode("\n", $textParts);
                }
            } else {
                Log::warning('Gemini API Error: ' . $response->body());
            }
        } catch (\Exception $e) {
            Log::error('Gemini Service Exception: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Trợ lý Chat Nghề Nghiệp TopWork (gắn sẵn dữ liệu việc làm thực tế)
     */
    public function chatCareer(string $message, array $history = []): ?string
    {
        // Tìm các việc làm phù hợp nhất với câu hỏi của người dùng để nạp vào ngữ cảnh AI
        $lower = mb_strtolower($message, 'UTF-8');
        $jobsQuery = Job::where('status', 1);

        $stopwords = ['tìm việc làm', 'tìm việc', 'việc làm', 'tuyển dụng', 'tìm cho mình', 'tìm giúp', 'có việc', 'nào không', 'ở đâu', 'cho tôi', 'vị trí', 'ở', 'tại', 'lương'];
        $clean = $lower;
        foreach ($stopwords as $sw) {
            $clean = str_replace($sw, ' ', $clean);
        }
        $words = array_filter(array_map('trim', explode(' ', $clean)));

        if (!empty($words)) {
            $jobsQuery->where(function ($q) use ($words) {
                foreach ($words as $w) {
                    if (mb_strlen($w) >= 2) {
                        $q->orWhere('title', 'like', '%' . $w . '%')
                          ->orWhere('keywords', 'like', '%' . $w . '%')
                          ->orWhere('province', 'like', '%' . $w . '%');
                    }
                }
            });
        }

        $relevantJobs = $jobsQuery->orderBy('isFeatured', 'desc')->take(6)->get(['id', 'title', 'company_name', 'salary', 'province']);

        // Nếu không có việc khớp từ khóa, lấy 6 việc mới nhất
        if ($relevantJobs->isEmpty()) {
            $relevantJobs = Job::where('status', 1)->orderBy('isFeatured', 'desc')->take(6)->get(['id', 'title', 'company_name', 'salary', 'province']);
        }

        $jobsContext = "";
        foreach ($relevantJobs as $j) {
            $jobsContext .= "- {$j->title} tại {$j->company_name} (Lương: {$j->salary}, Khu vực: {$j->province}). Link chi tiết: /jobs/detail/{$j->id}\n";
        }

        $systemPrompt = "Bạn là Trợ lý AI Tìm việc thông minh của nền tảng tuyển dụng TopWork (Việt Nam).\n"
            . "Nhiệm vụ: Tư vấn tìm việc làm, định hướng nghề nghiệp và gợi ý cơ hội việc làm thực tế trên TopWork.\n"
            . "Quy tắc trả lời:\n"
            . "1. Trả lời thân thiện, lịch sự, súc tích và hoàn toàn bằng tiếng Việt tự nhiên.\n"
            . "2. TUYỆT ĐỐI KHÔNG dùng các từ viết tắt kỹ thuật hoặc thuật ngữ khó hiểu như 'công thức XYZ', 'XYZ', 'placeholder'. Nếu tư vấn viết CV, hãy khuyên ứng viên nêu rõ kỹ năng thực tế, phần mềm đã dùng, và các thành tích/số liệu cụ thể.\n"
            . "3. Dựa vào danh sách việc làm đang mở dưới đây để gợi ý việc làm phù hợp cho người dùng. Kèm link dạng [Xem chi tiết](/jobs/detail/{id}).\n"
            . "4. Nếu trong danh sách chưa có vị trí đúng 100% người dùng tìm, hãy khéo léo thông báo và gợi ý các vị trí liên quan gần nhất trong danh sách, hoặc gợi ý từ khóa tìm kiếm phù hợp hơn.\n\n"
            . "Danh sách việc làm đang mở trên hệ thống:\n" . $jobsContext;

        return $this->generateText($message, $history, $systemPrompt);
    }

    /**
     * Tự động sinh mô tả công việc (Job Description) cho Nhà tuyển dụng
     */
    public function generateJobDescription(string $title, string $level = 'Nhân viên'): ?string
    {
        $prompt = "Hãy viết bản mô tả công việc chi tiết và chuyên nghiệp cho vị trí: {$title} (Cấp bậc: {$level}). "
            . "Format gồm 3 mục rõ ràng: 1. Trách nhiệm công việc, 2. Yêu cầu chuyên môn & kinh nghiệm, 3. Quyền lợi được hưởng.";

        $systemPrompt = "Bạn là chuyên gia nhân sự tuyển dụng cao cấp. Hãy viết Job Description hấp dẫn, súc tích và chuẩn mực.";

        return $this->generateText($prompt, [], $systemPrompt);
    }

    /**
     * Tự động sinh trọn gói bản mô tả công việc (JD) có cấu trúc chuẩn mực cho Nhà tuyển dụng
     * Trả về mảng 5 trường: description, responsibility, qualifications, benefits, keywords
     */
    public function generateStructuredJobDescription(string $title, ?string $skills = '', ?string $level = 'Nhân viên', ?string $careerName = ''): array
    {
        $skillsText = !empty($skills) ? $skills : 'chuyên môn phù hợp';
        $levelText = !empty($level) ? $level : 'Nhân viên';
        $careerText = !empty($careerName) ? $careerName : 'Chung';

        if ($this->isConfigured()) {
            $prompt = "Bạn là Giám đốc Nhân sự (HR Director) chuyên nghiệp tại Việt Nam.\n"
                . "Hãy soạn thảo một bản mô tả công việc (Job Description) hoàn chỉnh, hấp dẫn và chuẩn ATS cho vị trí sau:\n"
                . "- Vị trí công việc: {$title}\n"
                . "- Cấp bậc: {$levelText}\n"
                . "- Ngành nghề: {$careerText}\n"
                . "- Kỹ năng mong muốn: {$skillsText}\n\n"
                . "Yêu cầu: Hãy trả về DUY NHẤT một chuỗi JSON hợp lệ (không kèm lời chào hay giải thích nào khác) với đúng các khóa sau:\n"
                . "{\n"
                . "  \"salary\": \"khoảng lương phù hợp theo thị trường Việt Nam (ví dụ: 15 - 20 triệu VNĐ hoặc Thỏa thuận)\",\n"
                . "  \"description\": \"<p>Đoạn văn ngắn 2-3 câu giới thiệu tổng quan về vị trí, mục tiêu và đóng góp của nhân sự trong doanh nghiệp.</p>\",\n"
                . "  \"responsibility\": \"<ul><li>Mô tả nhiệm vụ cụ thể 1</li><li>Mô tả nhiệm vụ cụ thể 2</li><li>Mô tả nhiệm vụ cụ thể 3</li><li>Mô tả nhiệm vụ cụ thể 4</li><li>Mô tả nhiệm vụ cụ thể 5</li></ul>\",\n"
                . "  \"qualifications\": \"<ul><li>Yêu cầu kinh nghiệm, bằng cấp phù hợp</li><li>Kỹ năng chuyên môn cụ thể</li><li>Kỹ năng mềm, tinh thần làm việc nhóm và trách nhiệm</li><li>Khả năng tự học và thích ứng nhanh</li></ul>\",\n"
                . "  \"benefits\": \"<ul><li>Thu nhập cạnh tranh tương xứng năng lực + thưởng hiệu quả công việc / dự án</li><li>Tháng lương thứ 13, thưởng các dịp lễ Tết, sinh nhật</li><li>Đầy đủ chế độ BHXH, BHYT, BHTN theo luật lao động</li><li>Môi trường làm việc cởi mở, cơ hội thăng tiến rõ ràng</li><li>Chế độ đào tạo nội bộ, du lịch hàng năm, teambuilding</li></ul>\",\n"
                . "  \"keywords\": \"danh sách 5-7 từ khóa kỹ năng quan trọng nhất, cách nhau bằng dấu phẩy\"\n"
                . "}";

            $rawText = $this->generateText($prompt, [], "Bạn là hệ thống AI tạo JD chuẩn ATS, chỉ xuất mã JSON hợp lệ.");

            if (!empty($rawText)) {
                $cleaned = preg_replace('/^```(?:json)?\s*|\s*```$/m', '', trim($rawText));
                $parsed = json_decode($cleaned, true);

                if (is_array($parsed) && isset($parsed['description'], $parsed['responsibility'], $parsed['qualifications'], $parsed['benefits'])) {
                    return [
                        'salary' => $parsed['salary'] ?? 'Thỏa thuận',
                        'description' => $parsed['description'],
                        'responsibility' => $parsed['responsibility'],
                        'qualifications' => $parsed['qualifications'],
                        'benefits' => $parsed['benefits'],
                        'keywords' => $parsed['keywords'] ?? '',
                        'source' => 'gemini'
                    ];
                }
            }
        }

        // Dự phòng thông minh nếu API không cấu hình hoặc gặp sự cố
        return $this->generateFallbackJobDescription($title, $skills, $levelText, $careerText);
    }

    /**
     * Bộ sinh dữ liệu JD dự phòng theo ngữ cảnh thông minh (Smart Heuristic Fallback Engine)
     */
    protected function generateFallbackJobDescription(string $title, ?string $skills, string $level, string $career): array
    {
        $lowerTitle = mb_strtolower($title);
        $skillHint = !empty($skills) ? " ({$skills})" : "";

        // 1. Nhóm ngành Công nghệ thông tin / Lập trình (IT & Software)
        if (preg_match('/(developer|lập trình|it|software|backend|frontend|fullstack|php|laravel|react|node|vue|python|java|tester|qa|qc|devops)/i', $title)) {
            return [
                'salary' => '15 - 25 triệu VNĐ (Thỏa thuận)',
                'description' => "<p>Chúng tôi đang tìm kiếm nhân sự tài năng cho vị trí <strong>{$title}</strong> (Cấp bậc: {$level}) gia nhập đội ngũ công nghệ. Bạn sẽ đóng vai trò cốt lõi trong việc thiết kế, xây dựng và tối ưu các sản phẩm phần mềm hiện đại, phục vụ trực tiếp hàng ngàn người dùng.</p>",
                'responsibility' => "<ul>"
                    . "<li>Tham gia phân tích yêu cầu nghiệp vụ, thiết kế kiến trúc và phát triển các tính năng phần mềm cho vị trí {$title}{$skillHint}.</li>"
                    . "<li>Xây dựng và tối ưu hóa hệ thống RESTful API, đảm bảo khả năng mở rộng, độ bảo mật và tốc độ phản hồi cao.</li>"
                    . "<li>Phối hợp chặt chẽ với Product Owner, Designer và bộ phận Kiểm thử (QC) để đảm bảo chất lượng và tiến độ bàn giao sản phẩm.</li>"
                    . "<li>Thực hiện viết Unit Test, Code Review định kỳ và tối ưu hóa hiệu năng cơ sở dữ liệu.</li>"
                    . "<li>Chủ động nghiên cứu và áp dụng các giải pháp công nghệ mới để giải quyết các bài toán kỹ thuật phức tạp.</li>"
                    . "</ul>",
                'qualifications' => "<ul>"
                    . "<li>Có kinh nghiệm làm việc thực tế ở vị trí {$title} hoặc tương đương.</li>"
                    . "<li>Nắm vững tư duy lập trình, kiến trúc hệ thống, Design Patterns và quản lý mã nguồn bằng Git.</li>"
                    . "<li>Thành thạo cơ sở dữ liệu (MySQL / PostgreSQL / MongoDB) và kỹ năng tối ưu truy vấn.</li>"
                    . "<li>Kỹ năng phân tích, tư duy logic tốt và khả năng giải quyết vấn đề độc lập cũng như làm việc nhóm hiệu quả.</li>"
                    . "<li>Tinh thần trách nhiệm cao, chủ động trong công việc và sẵn sàng học hỏi công nghệ mới.</li>"
                    . "</ul>",
                'benefits' => "<ul>"
                    . "<li>Mức thu nhập cạnh tranh tương xứng với năng lực (Thỏa thuận hấp dẫn), xét duyệt tăng lương định kỳ 1 - 2 lần/năm.</li>"
                    . "<li>Tháng lương thứ 13 cố định, thưởng dự án và thưởng hiệu quả kinh doanh cuối năm.</li>"
                    . "<li>Đóng đầy đủ BHXH, BHYT, BHTN theo đúng quy định của Nhà nước.</li>"
                    . "<li>Cung cấp đầy đủ máy móc, thiết bị làm việc hiện đại (MacBook/PC cấu hình cao, màn hình đôi).</li>"
                    . "<li>Chế độ du lịch hàng năm (Company Trip), teambuilding định kỳ, cà phê, đồ ăn nhẹ miễn phí tại văn phòng.</li>"
                    . "</ul>",
                'keywords' => !empty($skills) ? $skills : "PHP, Laravel, MySQL, RESTful API, Git, Docker, Clean Code",
                'source' => 'builtin'
            ];
        }

        // 2. Nhóm ngành Marketing / Truyền thông / Content
        if (preg_match('/(marketing|content|seo|copywriter|truyền thông|social|ads|quảng cáo|media)/i', $title)) {
            return [
                'salary' => '12 - 18 triệu VNĐ',
                'description' => "<p>Chúng tôi đang tìm kiếm vị trí <strong>{$title}</strong> (Cấp bậc: {$level}) nhiệt huyết và sáng tạo để mở rộng quy mô thương hiệu và tiếp cận khách hàng tiềm năng, trực tiếp đóng góp vào mục tiêu tăng trưởng kinh doanh của công ty.</p>",
                'responsibility' => "<ul>"
                    . "<li>Lập kế hoạch, triển khai và theo dõi các chiến dịch truyền thông/marketing đa kênh cho vị trí {$title}{$skillHint}.</li>"
                    . "<li>Sáng tạo nội dung hấp dẫn, thông điệp truyền thông sắc bén trên các kênh mạng xã hội, website và ấn phẩm quảng cáo.</li>"
                    . "<li>Theo dõi, đo lường các chỉ số hiệu quả chiến dịch (KPIs, ROI, CTR, Conversion Rate) và báo cáo đề xuất cải thiện.</li>"
                    . "<li>Nghiên cứu xu hướng thị trường, phân tích hành vi khách hàng mục tiêu và hoạt động của đối thủ cạnh tranh.</li>"
                    . "<li>Phối hợp chặt chẽ với team Thiết kế và Sales để đảm bảo tính đồng bộ của chiến dịch.</li>"
                    . "</ul>",
                'qualifications' => "<ul>"
                    . "<li>Kinh nghiệm làm việc từ 1 năm trở lên tại vị trí {$title} hoặc các chuyên ngành Marketing, Truyền thông tương đương.</li>"
                    . "<li>Khả năng viết lách tốt, tư duy thẩm mỹ cao và nhanh nhạy nắm bắt xu hướng (trends).</li>"
                    . "<li>Thành thạo các công cụ phân tích đo lường và quản trị kênh (Google Analytics, Ads Manager, SEO tools).</li>"
                    . "<li>Kỹ năng giao tiếp, thuyết trình tốt, có tinh thần làm việc nhóm và chịu được áp lực tiến độ.</li>"
                    . "</ul>",
                'benefits' => "<ul>"
                    . "<li>Mức lương cứng cạnh tranh + Thưởng KPI chiến dịch hấp dẫn không giới hạn theo hiệu quả công việc.</li>"
                    . "<li>Thưởng tháng 13, thưởng lễ Tết, sinh nhật và các ngày kỷ niệm của công ty.</li>"
                    . "<li>Môi trường làm việc trẻ trung, năng động, khuyến khích sáng tạo và thử nghiệm ý tưởng mới.</li>"
                    . "<li>Được đào tạo nâng cao kỹ năng chuyên môn từ các chuyên gia đầu ngành.</li>"
                    . "<li>Chế độ phúc lợi đầy đủ: BHXH, du lịch trong và ngoài nước, teambuilding hàng quý.</li>"
                    . "</ul>",
                'keywords' => !empty($skills) ? $skills : "Marketing, Content, SEO, Social Media, Google Ads, Facebook Ads, Kế hoạch truyền thông",
                'source' => 'builtin'
            ];
        }

        // 3. Nhóm ngành Kinh doanh / Bán hàng (Sales / Business Development)
        if (preg_match('/(sales|kinh doanh|bán hàng|tư vấn|account executive|telesales|bds|bất động sản)/i', $title)) {
            return [
                'salary' => '10 - 20 triệu VNĐ (Lương cứng + Hoa hồng)',
                'description' => "<p>Chúng tôi cần tuyển dụng vị trí <strong>{$title}</strong> (Cấp bậc: {$level}) năng động, đam mê kinh doanh để mở rộng mạng lưới khách hàng, gia tăng doanh số và khẳng định vị thế thương hiệu trên thị trường.</p>",
                'responsibility' => "<ul>"
                    . "<li>Chủ động tìm kiếm, tiếp cận và mở rộng tệp khách hàng tiềm năng theo định hướng công ty.</li>"
                    . "<li>Tư vấn giải pháp, giới thiệu sản phẩm/dịch vụ và đàm phán chốt hợp đồng với khách hàng.</li>"
                    . "<li>Chăm sóc, duy trì mối quan hệ bền vững với khách hàng hiện tại và xử lý các phản hồi sau bán hàng.</li>"
                    . "<li>Lập kế hoạch doanh số cá nhân theo tuần/tháng/quý và hoàn thành chỉ tiêu doanh thu được giao.</li>"
                    . "<li>Thu thập thông tin thị trường, đóng góp ý kiến cải tiến sản phẩm và chính sách bán hàng.</li>"
                    . "</ul>",
                'qualifications' => "<ul>"
                    . "<li>Kỹ năng giao tiếp, đàm phán và thuyết phục khách hàng xuất sắc; giọng nói truyền cảm, rõ ràng.</li>"
                    . "<li>Có tinh thần trách nhiệm cao, kiên trì, đam mê chinh phục mục tiêu doanh số.</li>"
                    . "<li>Ưu tiên ứng viên có kinh nghiệm trong ngành {$career} hoặc các lĩnh vực liên quan.</li>"
                    . "<li>Kỹ năng xử lý tình huống linh hoạt, khả năng làm việc độc lập và chịu áp lực công việc tốt.</li>"
                    . "</ul>",
                'benefits' => "<ul>"
                    . "<li>Thu nhập hấp dẫn: Lương cứng cố định + Hoa hồng doanh số cao + Thưởng nóng vượt chỉ tiêu (Không giới hạn).</li>"
                    . "<li>Được cung cấp data khách hàng tiềm năng và hỗ trợ đầy đủ công cụ làm việc.</li>"
                    . "<li>Lộ trình thăng tiến rõ ràng lên các vị trí Trưởng nhóm / Quản lý theo năng lực thực tế.</li>"
                    . "<li>Đầy đủ chế độ BHXH, BHYT, BHTN theo quy định nhà nước.</li>"
                    . "<li>Thưởng tháng 13, du lịch hàng năm, quà sinh nhật và các hoạt động teambuilding gắn kết.</li>"
                    . "</ul>",
                'keywords' => !empty($skills) ? $skills : "Kỹ năng bán hàng, Đàm phán, Chăm sóc khách hàng, Telesales, B2B, B2C, Thuyết phục",
                'source' => 'builtin'
            ];
        }

        // 4. Mặc định / Các ngành nghề khác
        return [
            'salary' => '10 - 15 triệu VNĐ (Thỏa thuận)',
            'description' => "<p>Công ty chúng tôi đang tìm kiếm nhân sự phù hợp cho vị trí <strong>{$title}</strong> (Cấp bậc: {$level}). Đây là cơ hội tuyệt vời để bạn phát huy tối đa năng lực chuyên môn, cùng đội ngũ chuyên nghiệp tạo dựng giá trị và đóng góp vào sự phát triển chung của tổ chức.</p>",
            'responsibility' => "<ul>"
                . "<li>Tiếp nhận, lập kế hoạch và trực tiếp thực hiện các nhiệm vụ chuyên môn theo vị trí {$title}{$skillHint}.</li>"
                . "<li>Đảm bảo tiến độ và chất lượng công việc được giao, tuân thủ đúng quy trình nghiệp vụ của phòng ban.</li>"
                . "<li>Phối hợp nhịp nhàng với các bộ phận liên quan để giải quyết các vấn đề phát sinh trong công việc hàng ngày.</li>"
                . "<li>Lập báo cáo định kỳ về kết quả công việc và đề xuất các giải pháp nâng cao hiệu suất làm việc.</li>"
                . "<li>Thực hiện các nhiệm vụ khác theo sự phân công của cấp trên quản lý trực tiếp.</li>"
                . "</ul>",
            'qualifications' => "<ul>"
                . "<li>Tốt nghiệp Cao đẳng/Đại học chuyên ngành phù hợp với vị trí công việc.</li>"
                . "<li>Có kinh nghiệm làm việc thực tế ở vị trí {$title} hoặc các lĩnh vực tương đương.</li>"
                . "<li>Kỹ năng giao tiếp tốt, tư duy logic, cẩn thận, tỉ mỉ và có tinh thần trách nhiệm cao.</li>"
                . "<li>Thành thạo tin học văn phòng và các phần mềm/công cụ phục vụ công việc.</li>"
                . "<li>Khả năng làm việc độc lập tốt và phối hợp hiệu quả trong môi trường làm việc nhóm.</li>"
                . "</ul>",
            'benefits' => "<ul>"
                . "<li>Mức lương cạnh tranh theo thỏa thuận (tương xứng năng lực và kinh nghiệm thực tế).</li>"
                . "<li>Chế độ xét duyệt tăng lương định kỳ hàng năm và thưởng theo kết quả kinh doanh.</li>"
                . "<li>Tháng lương thứ 13, thưởng các dịp lễ, Tết, sinh nhật và các chế độ hiếu hỷ.</li>"
                . "<li>Được tham gia đóng đầy đủ BHXH, BHYT, BHTN theo quy định của Luật Lao động.</li>"
                . "<li>Môi trường làm việc văn minh, thân thiện, đồng nghiệp cởi mở sẵn sàng hỗ trợ.</li>"
                . "<li>Tham gia các hoạt động teambuilding, du lịch nghỉ dưỡng hàng năm của công ty.</li>"
                . "</ul>",
            'keywords' => !empty($skills) ? $skills : "Kỹ năng chuyên môn, Làm việc nhóm, Tinh thần trách nhiệm, Giải quyết vấn đề",
            'source' => 'builtin'
        ];
    }

    /**
     * AI Chấm điểm mức độ phù hợp giữa CV và Công việc (AI CV Match Score Engine)
     * Mặc định sử dụng Heuristic Engine siêu tốc (0.001s) để render web mượt mà tức thì, không gây lag / quay vòng trang.
     */
    public function matchScore(Job $job, $resume, bool $useExternalApi = false): array
    {
        // 1. Trích xuất thông tin Job
        $jobTitle = $job->title ?? '';
        $jobQualifications = strip_tags($job->qualifications ?? '');
        $jobDescription = strip_tags($job->description ?? '');
        $jobExperience = $job->experience ?? '0';
        $jobLevel = $job->job_level ?? '';
        $careerName = ($job->career && isset($job->career->name)) ? $job->career->name : '';

        // 2. Trích xuất thông tin Resume (Hỗ trợ cả Resume Model lẫn Dữ liệu ứng viên)
        $candTitle = is_object($resume) ? ($resume->candidate_title ?? '') : '';
        $candObjective = is_object($resume) ? ($resume->objective ?? '') : '';
        
        $candSkills = [];
        if (is_object($resume) && !empty($resume->skills_data)) {
            $skillsData = is_array($resume->skills_data) ? $resume->skills_data : json_decode($resume->skills_data, true);
            if (is_array($skillsData)) {
                foreach ($skillsData as $s) {
                    if (is_array($s) && !empty($s['name'])) {
                        $candSkills[] = $s['name'];
                    } elseif (is_string($s)) {
                        $candSkills[] = $s;
                    }
                }
            }
        }
        $skillsStr = implode(', ', $candSkills);

        $candExperience = '';
        if (is_object($resume) && !empty($resume->experience_data)) {
            $expData = is_array($resume->experience_data) ? $resume->experience_data : json_decode($resume->experience_data, true);
            if (is_array($expData)) {
                foreach ($expData as $e) {
                    if (is_array($e)) {
                        $candExperience .= ($e['position'] ?? '') . ' tại ' . ($e['company'] ?? '') . ': ' . ($e['description'] ?? '') . '; ';
                    }
                }
            }
        }

        $candEducation = '';
        if (is_object($resume) && !empty($resume->education_data)) {
            $eduData = is_array($resume->education_data) ? $resume->education_data : json_decode($resume->education_data, true);
            if (is_array($eduData)) {
                foreach ($eduData as $ed) {
                    if (is_array($ed)) {
                        $candEducation .= ($ed['school'] ?? '') . ' - ' . ($ed['major'] ?? '') . '; ';
                    }
                }
            }
        }

        // 3. Nếu bật useExternalApi và đã cấu hình Gemini AI
        if ($useExternalApi && $this->isConfigured()) {
            try {
                $prompt = "Bạn là chuyên gia Tuyển dụng Nhân sự (Senior Tech Recruiter / HR Tech AI) của TopWork. "
                    . "Hãy phân tích độ phù hợp giữa Hồ sơ Ứng viên (CV) và Yêu cầu công việc (JD) dưới đây:\n\n"
                    . "=== THÔNG TIN TIN TUYỂN DỤNG (JD) ===\n"
                    . "- Vị trí: {$jobTitle}\n"
                    . "- Ngành nghề: {$careerName} | Cấp bậc: {$jobLevel}\n"
                    . "- Kinh nghiệm yêu cầu: {$jobExperience} năm\n"
                    . "- Yêu cầu ứng viên: {$jobQualifications}\n"
                    . "- Mô tả công việc: {$jobDescription}\n\n"
                    . "=== THÔNG TIN ỨNG VIÊN (CV) ===\n"
                    . "- Chức danh: {$candTitle}\n"
                    . "- Mục tiêu: {$candObjective}\n"
                    . "- Kỹ năng: {$skillsStr}\n"
                    . "- Kinh nghiệm: {$candExperience}\n"
                    . "- Học vấn: {$candEducation}\n\n"
                    . "YÊU CẦU: Trả về duy nhất 1 JSON object hợp lệ (không kèm Markdown code block hay text thừa), theo định dạng sau:\n"
                    . "{\n"
                    . "  \"score\": (số nguyên từ 30 đến 98 đại diện cho % phù hợp),\n"
                    . "  \"match_level\": (\"Rất phù hợp\" nếu >=80, \"Phù hợp\" nếu 65-79, \"Tương đối phù hợp\" nếu 50-64, \"Cần hoàn thiện\" nếu <50),\n"
                    . "  \"strengths\": [\"điểm mạnh 1\", \"điểm mạnh 2\", \"điểm mạnh 3\"],\n"
                    . "  \"missing_skills\": [\"kỹ năng còn thiếu hoặc cần bổ sung 1\", \"kỹ năng 2\"],\n"
                    . "  \"summary\": \"Nhận xét ngắn gọn 1-2 câu về cơ hội ứng tuyển của ứng viên này.\"\n"
                    . "}";

                $rawResponse = $this->generateText($prompt);
                if (!empty($rawResponse)) {
                    $cleanJson = preg_replace('/```(?:json)?\s*(.*?)\s*```/s', '$1', trim($rawResponse));
                    $data = json_decode($cleanJson, true);
                    if (is_array($data) && isset($data['score'])) {
                        $data['source'] = 'ai';
                        return $data;
                    }
                }
            } catch (\Throwable $e) {
                Log::warning('Lỗi gọi Gemini Match Score: ' . $e->getMessage());
            }
        }

        // 4. Heuristic Fallback Engine thông minh (Tính điểm toán học & ngữ nghĩa tức thì 0.001s)
        return $this->calculateFallbackMatchScore(
            $jobTitle, $jobQualifications, $jobDescription, $jobExperience,
            $candTitle, $skillsStr, $candExperience, $candEducation
        );
    }

    /**
     * Thuật toán Heuristic tính điểm so khớp CV và JD (Chính xác, tin cậy, không phụ thuộc API ngoài)
     */
    protected function calculateFallbackMatchScore(
        string $jobTitle, string $jobQual, string $jobDesc, string $jobExp,
        string $candTitle, string $candSkills, string $candExp, string $candEdu
    ): array {
        $score = 50; // Điểm nền
        $strengths = [];
        $missing = [];

        // So khớp Chức danh
        $jobTitleLower = mb_strtolower($jobTitle);
        $candTitleLower = mb_strtolower($candTitle);
        $jobWords = array_filter(explode(' ', preg_replace('/[^\p{L}\p{N}]+/u', ' ', $jobTitleLower)), fn($w) => mb_strlen($w) > 2);

        $matchedTitleWords = 0;
        foreach ($jobWords as $w) {
            if (mb_strpos($candTitleLower, $w) !== false || mb_strpos(mb_strtolower($candSkills), $w) !== false) {
                $matchedTitleWords++;
            }
        }
        if (count($jobWords) > 0) {
            $titleRatio = $matchedTitleWords / count($jobWords);
            if ($titleRatio >= 0.5) {
                $score += 15;
                $strengths[] = "Định hướng chức danh ('{$candTitle}') rất sát với vị trí ứng tuyển ('{$jobTitle}').";
            } else {
                $missing[] = "Cân nhắc cập nhật tiêu đề nghề nghiệp để bám sát hơn với vị trí '{$jobTitle}'.";
            }
        }

        // So khớp Kỹ năng chuyên môn
        $commonTechKeywords = [
            'php', 'laravel', 'javascript', 'react', 'vue', 'node', 'python', 'java', 'sql', 'mysql',
            'git', 'html', 'css', 'docker', 'api', 'marketing', 'seo', 'sales', 'content', 'tiếng anh',
            'photoshop', 'figma', 'excel', 'word', 'quản lý', 'giao tiếp', 'làm việc nhóm'
        ];

        $matchedSkills = [];
        $missingKeywords = [];
        $jdFullText = mb_strtolower($jobTitle . ' ' . $jobQual . ' ' . $jobDesc);
        $cvFullText = mb_strtolower($candTitle . ' ' . $candSkills . ' ' . $candExp . ' ' . $candEdu);

        foreach ($commonTechKeywords as $kw) {
            if (mb_strpos($jdFullText, $kw) !== false) {
                if (mb_strpos($cvFullText, $kw) !== false) {
                    $matchedSkills[] = ucfirst($kw);
                } else {
                    $missingKeywords[] = ucfirst($kw);
                }
            }
        }

        if (count($matchedSkills) > 0) {
            $bonus = min(20, count($matchedSkills) * 5);
            $score += $bonus;
            $sampleSkills = implode(', ', array_slice($matchedSkills, 0, 3));
            $strengths[] = "Sở hữu các kỹ năng cốt lõi công ty đang tìm kiếm: {$sampleSkills}.";
        }

        if (count($missingKeywords) > 0) {
            $sampleMissing = implode(', ', array_slice($missingKeywords, 0, 2));
            $missing[] = "Nên bổ sung thêm kỹ năng hoặc kinh nghiệm thực chiến về: {$sampleMissing}.";
        } else {
            $missing[] = "Bổ sung thêm các chứng chỉ chuyên ngành liên quan để tăng sức cạnh tranh.";
        }

        // Đánh giá kinh nghiệm
        if (!empty($candExp)) {
            $score += 10;
            $strengths[] = "Hồ sơ có lịch sử kinh nghiệm làm việc và các dự án thực tế cụ thể.";
        } else {
            $missing[] = "Bổ sung thêm mô tả các dự án cá nhân hoặc hoạt động đã tham gia.";
        }

        if (empty($strengths)) {
            if (!empty($candTitle)) {
                $strengths[] = "Hồ sơ đã định hướng chuyên môn rõ ràng ('{$candTitle}').";
            } else {
                $strengths[] = "Hồ sơ ứng viên có các thông tin cơ bản đáp ứng tiêu chuẩn chung.";
            }
        }

        // Giới hạn điểm số từ 45% đến 96%
        $finalScore = max(45, min(96, $score));

        $level = 'Tương đối phù hợp';
        if ($finalScore >= 80) {
            $level = 'Rất phù hợp';
        } elseif ($finalScore >= 65) {
            $level = 'Phù hợp';
        } elseif ($finalScore < 50) {
            $level = 'Cần hoàn thiện';
        }

        return [
            'score' => $finalScore,
            'match_level' => $level,
            'strengths' => array_slice($strengths, 0, 3),
            'missing_skills' => array_slice($missing, 0, 2),
            'summary' => "Ứng viên đạt mức độ {$level} ({$finalScore}%) so với yêu cầu của vị trí {$jobTitle}.",
            'source' => 'heuristic'
        ];
    }

    /**
     * AI Chấm điểm & Gợi ý tối ưu CV Online (thang điểm 100 + 4 tiêu chí + viết lại Mục tiêu)
     */
    public function reviewCv(array $cv): array
    {
        $fullname = trim((string) ($cv['fullname'] ?? ''));
        $title = trim((string) ($cv['candidate_title'] ?? ''));
        $objective = trim((string) ($cv['objective'] ?? ''));
        $experiences = is_array($cv['experiences'] ?? null) ? $cv['experiences'] : [];
        $educations = is_array($cv['educations'] ?? null) ? $cv['educations'] : [];
        $projects = is_array($cv['projects'] ?? null) ? $cv['projects'] : [];
        $skills = is_array($cv['skills'] ?? null) ? $cv['skills'] : [];
        $certs = is_array($cv['certifications'] ?? null) ? $cv['certifications'] : [];

        // 1. Thử gọi Google Gemini API để nhận xét chuyên sâu theo đúng nội dung CV
        if ($this->isConfigured()) {
            $cvSummaryJson = json_encode([
                'fullname' => $fullname,
                'candidate_title' => $title,
                'email' => $cv['email'] ?? '',
                'phone' => $cv['phone'] ?? '',
                'website' => $cv['website'] ?? '',
                'objective' => $objective,
                'experiences' => array_slice($experiences, 0, 5),
                'educations' => array_slice($educations, 0, 3),
                'projects' => array_slice($projects, 0, 4),
                'skills' => array_slice($skills, 0, 12),
                'certifications' => array_slice($certs, 0, 5),
            ], JSON_UNESCAPED_UNICODE);

            $prompt = "Bạn là Chuyên gia Tuyển dụng & Chấm điểm CV chuẩn ATS tại Việt Nam.\n"
                . "Hãy đánh giá hồ sơ CV JSON sau đây:\n{$cvSummaryJson}\n\n"
                . "Trả về DUY NHẤT 1 đối tượng JSON hợp lệ (không bọc markdown ```) theo đúng cấu trúc:\n"
                . "{\n"
                . "  \"overall_score\": (số nguyên từ 35 đến 98),\n"
                . "  \"grade\": (\"Xuất sắc\" | \"Tốt\" | \"Khá\" | \"Cần cải thiện\"),\n"
                . "  \"criteria\": [\n"
                . "    {\"label\": \"Thông tin & Bố cục\", \"score\": (0-25), \"max\": 25},\n"
                . "    {\"label\": \"Mục tiêu nghề nghiệp\", \"score\": (0-20), \"max\": 20},\n"
                . "    {\"label\": \"Kinh nghiệm & Số liệu KPI\", \"score\": (0-35), \"max\": 35},\n"
                . "    {\"label\": \"Kỹ năng & Từ khóa ATS\", \"score\": (0-20), \"max\": 20}\n"
                . "  ],\n"
                . "  \"strengths\": [\"2-3 điểm mạnh cụ thể bằng tiếng Việt\"],\n"
                . "  \"improvements\": [\"3-4 gợi ý sửa cụ thể (nhấn mạnh thiếu số liệu KPI, từ khóa, dự án...)\"],\n"
                . "  \"rewritten_objective\": \"1 đoạn Mục tiêu nghề nghiệp 2-3 câu cực kỳ chuyên nghiệp, sắc sảo để ứng viên bấm áp dụng ngay.\"\n"
                . "}";

            $raw = $this->generateText($prompt);
            if ($raw) {
                $clean = preg_replace('/^```json\s*|\s*```$/m', '', trim($raw));
                $decoded = json_decode($clean, true);
                if (is_array($decoded) && isset($decoded['overall_score']) && isset($decoded['criteria'])) {
                    return [
                        'overall_score' => max(20, min(98, (int) $decoded['overall_score'])),
                        'grade' => (string) ($decoded['grade'] ?? 'Khá'),
                        'criteria' => $decoded['criteria'],
                        'strengths' => array_values(array_slice((array) ($decoded['strengths'] ?? []), 0, 4)),
                        'improvements' => array_values(array_slice((array) ($decoded['improvements'] ?? []), 0, 5)),
                        'rewritten_objective' => trim((string) ($decoded['rewritten_objective'] ?? '')),
                        'ai_source' => 'gemini',
                    ];
                }
            }
        }

        // 2. Fallback chấm điểm thông minh theo bộ tiêu chuẩn ATS / HR thực tế (luôn chạy ổn định 100%)
        $strengths = [];
        $improvements = [];

        // Tiêu chí 1: Thông tin & Bố cục (tối đa 25)
        $c1 = 8;
        if ($fullname !== '') $c1 += 4;
        if ($title !== '') $c1 += 5;
        if (!empty($cv['phone']) && !empty($cv['email'])) $c1 += 4;
        if (!empty($cv['address'])) $c1 += 2;
        if (!empty($cv['website'])) {
            $c1 += 2;
            $strengths[] = 'Có bổ sung link Portfolio / GitHub / LinkedIn giúp tăng độ tin cậy với HR.';
        } else {
            $improvements[] = 'Nên thêm đường dẫn Portfolio, LinkedIn hoặc GitHub để nhà tuyển dụng kiểm chứng năng lực thực tế.';
        }
        $c1 = min(25, $c1);

        // Tiêu chí 2: Mục tiêu nghề nghiệp (tối đa 20)
        $c2 = 4;
        $objLen = mb_strlen($objective);
        if ($objLen >= 80) {
            $c2 = 18;
            $strengths[] = 'Phần Mục tiêu nghề nghiệp được viết đầy đủ, rõ định hướng phát triển.';
        } elseif ($objLen >= 30) {
            $c2 = 12;
            $improvements[] = 'Mục tiêu nghề nghiệp còn hơi ngắn — nên nêu rõ số năm kinh nghiệm, thế mạnh cốt lõi và giá trị đóng góp cho công ty.';
        } else {
            $c2 = 4;
            $improvements[] = 'Đang thiếu phần Mục tiêu nghề nghiệp! Đây là đoạn đầu tiên HR đọc trong 6 giây đầu tiên.';
        }

        // Tiêu chí 3: Kinh nghiệm, Dự án & Số liệu KPI (tối đa 35)
        $c3 = 6;
        $allDesc = '';
        foreach ($experiences as $e) {
            $allDesc .= ' ' . ($e['description'] ?? '');
        }
        foreach ($projects as $p) {
            $allDesc .= ' ' . ($p['description'] ?? '');
        }
        if (count($experiences) >= 2) {
            $c3 += 14;
            $strengths[] = 'Lịch sử kinh nghiệm làm việc phong phú (' . count($experiences) . ' vị trí đã đảm nhiệm).';
        } elseif (count($experiences) === 1) {
            $c3 += 9;
        } else {
            $improvements[] = 'Chưa có mục Kinh nghiệm làm việc — nếu là sinh viên mới ra trường, hãy điền thực tập hoặc các dự án học thuật.';
        }

        if (count($projects) >= 1) {
            $c3 += 7;
            $strengths[] = 'Có trình bày Dự án tiêu biểu giúp minh chứng kỹ năng thực chiến.';
        } else {
            $improvements[] = 'Nên thêm ít nhất 1–2 Dự án tiêu biểu kèm vai trò cụ thể để CV nổi bật hơn các ứng viên cùng vị trí.';
        }

        // Kiểm tra có con số định lượng / KPI (%, số lượng, doanh thu...)
        if (preg_match('/\d+\s*(%|triệu|tỷ|người|dự án|khách|users|năm|tháng|KPI)/ui', $allDesc)) {
            $c3 += 8;
            $strengths[] = 'Đã biết dùng con số định lượng / KPI để chứng minh kết quả công việc.';
        } else {
            $improvements[] = 'Phần mô tả công việc đang thiếu con số KPI định lượng (VD: "tăng 25% doanh số", "tối ưu 40% tốc độ xử lý", "phục vụ 500+ khách hàng").';
        }
        $c3 = min(35, $c3);

        // Tiêu chí 4: Kỹ năng, Học vấn & Từ khóa ATS (tối đa 20)
        $c4 = 4;
        if (count($skills) >= 4) {
            $c4 += 8;
            $strengths[] = 'Danh sách kỹ năng chuyên môn rõ ràng (' . count($skills) . ' kỹ năng), dễ vượt qua bộ lọc từ khóa ATS.';
        } elseif (count($skills) >= 1) {
            $c4 += 4;
            $improvements[] = 'Nên bổ sung tối thiểu 4–6 kỹ năng cốt lõi gắn đúng với từ khóa trong mô tả tuyển dụng (JD).';
        } else {
            $improvements[] = 'Thiếu hoàn toàn mục Kỹ năng chuyên môn — hệ thống lọc CV tự động (ATS) sẽ đánh điểm rất thấp.';
        }
        if (count($educations) >= 1) $c4 += 5;
        else $improvements[] = 'Cần bổ sung thông tin Trình độ học vấn (Trường, Chuyên ngành, Niên khóa).';
        if (count($certs) >= 1) $c4 += 3;
        $c4 = min(20, $c4);

        $total = $c1 + $c2 + $c3 + $c4;
        $grade = $total >= 85 ? 'Xuất sắc' : ($total >= 70 ? 'Tốt' : ($total >= 55 ? 'Khá' : 'Cần cải thiện'));

        $roleLabel = $title ?: 'chuyên viên giàu nhiệt huyết';
        $topSkillNames = array_values(array_filter(array_map(fn($s) => $s['name'] ?? '', array_slice($skills, 0, 3))));
        $skillStr = !empty($topSkillNames) ? implode(', ', $topSkillNames) : 'chuyên môn vững vàng và kỹ năng giải quyết vấn đề';
        $rewritten = "Ứng viên vị trí {$roleLabel} với thế mạnh về {$skillStr}, tư duy hướng kết quả và khả năng thích nghi nhanh trong môi trường áp lực cao. Mong muốn vận dụng kinh nghiệm thực tế để đóng góp trực tiếp vào mục tiêu tăng trưởng của doanh nghiệp, đồng thời không ngừng nâng cao năng lực chuyên môn để gắn bó và phát triển lâu dài.";

        if (empty($strengths)) {
            $strengths[] = 'Cấu trúc CV đang sử dụng mẫu chuẩn TopWork dễ đọc, thân thiện với nhà tuyển dụng.';
        }

        return [
            'overall_score' => $total,
            'grade' => $grade,
            'criteria' => [
                ['label' => 'Thông tin & Bố cục', 'score' => $c1, 'max' => 25],
                ['label' => 'Mục tiêu nghề nghiệp', 'score' => $c2, 'max' => 20],
                ['label' => 'Kinh nghiệm & Số liệu KPI', 'score' => $c3, 'max' => 35],
                ['label' => 'Kỹ năng & Từ khóa ATS', 'score' => $c4, 'max' => 20],
            ],
            'strengths' => array_slice($strengths, 0, 4),
            'improvements' => array_slice($improvements, 0, 5),
            'rewritten_objective' => $rewritten,
            'ai_source' => 'smart_ats',
        ];
    }
}


