<?php

namespace App\Services;

use App\Models\Article;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class CareerHandbookService
{
    /**
     * Đường dẫn file JSON cũ (chỉ dùng để tự động nhập dữ liệu sang bảng `articles` lần đầu)
     */
    protected function getStoragePath(): string
    {
        return storage_path('app/career_handbook_articles.json');
    }

    /**
     * Tự động nạp dữ liệu từ file JSON cũ hoặc bài mẫu vào bảng `articles` nếu bảng đang trống
     */
    public function ensureSeeded(): void
    {
        if (Article::count() > 0) {
            return;
        }

        $items = null;
        $path = $this->getStoragePath();
        if (File::exists($path)) {
            $decoded = json_decode(File::get($path), true);
            if (is_array($decoded) && !empty($decoded)) {
                $items = $decoded;
            }
        }
        if (empty($items)) {
            $items = $this->getSeedArticles();
        }

        foreach (array_reverse($items) as $raw) {
            $norm = $this->normalizeArticle($raw);
            if ($norm['slug'] === '' || Article::where('slug', $norm['slug'])->exists()) {
                continue;
            }
            Article::create([
                'slug'          => $norm['slug'],
                'title'         => $norm['title'],
                'category'      => $norm['category'],
                'badge'         => $norm['badge'],
                'read_time'     => $norm['read_time'],
                'views'         => $norm['views'],
                'published_at'  => $norm['published_at'],
                'author'        => $norm['author'],
                'image'         => $norm['image'] ?: null,
                'gradient'      => $norm['gradient'],
                'icon'          => $norm['icon'],
                'summary'       => $norm['summary'],
                'key_takeaways' => $norm['key_takeaways'],
                'content'       => $norm['content'],
                'status'        => $norm['status'],
            ]);
        }
    }

    /**
     * Cấu hình màu sắc, icon, gradient mặc định theo từng danh mục
     */
    protected function getCategoryMetaMap(): array
    {
        return [
            'cv_tips' => [
                'name'     => 'Bí quyết viết CV',
                'color'    => '#00b14f',
                'badge'    => 'Cẩm nang Hot',
                'gradient' => 'linear-gradient(135deg, #10b981 0%, #059669 100%)',
                'icon'     => 'fa-file-text',
            ],
            'interview' => [
                'name'     => 'Kỹ năng phỏng vấn',
                'color'    => '#3b82f6',
                'badge'    => 'Khuyên đọc',
                'gradient' => 'linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%)',
                'icon'     => 'fa-comments',
            ],
            'salary_law' => [
                'name'     => 'Tiền lương & Chế độ',
                'color'    => '#8b5cf6',
                'badge'    => 'Kiến thức cốt lõi',
                'gradient' => 'linear-gradient(135deg, #8b5cf6 0%, #6d28d9 100%)',
                'icon'     => 'fa-calculator',
            ],
            'career_growth' => [
                'name'     => 'Định hướng sự nghiệp',
                'color'    => '#f59e0b',
                'badge'    => 'Định hướng sự nghiệp',
                'gradient' => 'linear-gradient(135deg, #f59e0b 0%, #d97706 100%)',
                'icon'     => 'fa-graduation-cap',
            ],
            'tech_trend' => [
                'name'     => 'Xu hướng AI & Công nghệ',
                'color'    => '#06b6d4',
                'badge'    => 'Xu hướng 2026',
                'gradient' => 'linear-gradient(135deg, #06b6d4 0%, #0891b2 100%)',
                'icon'     => 'fa-code',
            ],
        ];
    }

    /**
     * Danh mục cẩm nang nghề nghiệp (tương thích 100% với HomeController)
     */
    public function getCategories(): array
    {
        return [
            ['id' => 'all', 'name' => 'Tất cả bài viết', 'icon' => 'fa-th-large'],
            ['id' => 'cv_tips', 'name' => 'Bí quyết viết CV', 'icon' => 'fa-file-text-o'],
            ['id' => 'interview', 'name' => 'Kỹ năng phỏng vấn', 'icon' => 'fa-comments-o'],
            ['id' => 'salary_law', 'name' => 'Tiền lương & Chế độ', 'icon' => 'fa-balance-scale'],
            ['id' => 'career_growth', 'name' => 'Định hướng sự nghiệp', 'icon' => 'fa-compass'],
            ['id' => 'tech_trend', 'name' => 'Xu hướng AI & Công nghệ', 'icon' => 'fa-rocket'],
        ];
    }

    /**
     * Danh sách tất cả bài viết cho Admin (đọc trực tiếp từ bảng `articles`)
     */
    public function getAllForAdmin(): array
    {
        $this->ensureSeeded();

        return Article::orderBy('id', 'DESC')
            ->get()
            ->map(fn(Article $a) => $this->normalizeArticle($a->toArray()))
            ->values()
            ->all();
    }

    /**
     * Danh sách bài viết hiển thị công khai (status == 1)
     */
    public function getAllArticles(): array
    {
        $this->ensureSeeded();

        return Article::where('status', 1)
            ->orderBy('id', 'DESC')
            ->get()
            ->map(fn(Article $a) => $this->normalizeArticle($a->toArray()))
            ->values()
            ->all();
    }

    /**
     * Lấy bài viết theo slug
     */
    public function getBySlug(string $slug, bool $includeInactive = false): ?array
    {
        $this->ensureSeeded();

        $query = Article::where('slug', $slug);
        if (!$includeInactive) {
            $query->where('status', 1);
        }
        $article = $query->first();

        return $article ? $this->normalizeArticle($article->toArray()) : null;
    }

    /**
     * Alias giữ nguyên tên hàm cũ mà HomeController::careerHandbookDetail đang gọi
     */
    public function getArticleBySlug(string $slug): ?array
    {
        return $this->getBySlug($slug, false);
    }

    /**
     * Lấy các bài viết liên quan
     */
    public function getRelatedArticles(string $currentSlug, ?string $category = null, int $limit = 3): array
    {
        $all = $this->getAllArticles();
        $related = [];
        foreach ($all as $item) {
            if ($item['slug'] === $currentSlug) {
                continue;
            }
            if ($category && $item['category'] === $category) {
                $related[] = $item;
            }
        }
        if (count($related) < $limit) {
            foreach ($all as $item) {
                if ($item['slug'] === $currentSlug || in_array($item, $related, true)) {
                    continue;
                }
                $related[] = $item;
                if (count($related) >= $limit) {
                    break;
                }
            }
        }
        return array_slice($related, 0, $limit);
    }

    /**
     * Thêm mới hoặc cập nhật bài viết Cẩm nang nghề nghiệp trong bảng `articles`
     */
    public function saveArticle(array $data, ?string $oldSlug = null): array
    {
        $this->ensureSeeded();

        $existingModel = ($oldSlug !== null && $oldSlug !== '')
            ? Article::where('slug', $oldSlug)->first()
            : null;
        $existing = $existingModel ? $this->normalizeArticle($existingModel->toArray()) : null;

        $metaMap = $this->getCategoryMetaMap();
        $category = (string) ($data['category'] ?? ($existing['category'] ?? 'cv_tips'));
        if (!isset($metaMap[$category])) {
            $category = 'cv_tips';
        }
        $catMeta = $metaMap[$category];

        $title = trim((string) ($data['title'] ?? ($existing['title'] ?? '')));

        if (!empty($data['slug'])) {
            $desiredSlug = Str::slug((string) $data['slug']);
        } elseif ($existing !== null) {
            $desiredSlug = $existing['slug'];
        } else {
            $desiredSlug = Str::slug($title);
        }
        if ($desiredSlug === '') {
            $desiredSlug = 'cam-nang-' . time();
        }

        // Chống trùng slug trong bảng articles
        $slug = $desiredSlug;
        $counter = 2;
        while (
            Article::where('slug', $slug)
                ->when($existingModel, fn($q) => $q->where('id', '!=', $existingModel->id))
                ->exists()
        ) {
            $slug = $desiredSlug . '-' . $counter;
            $counter++;
        }

        $readTime = trim((string) ($data['read_time'] ?? ($existing['read_time'] ?? '5 phút đọc')));
        if ($readTime === '') {
            $readTime = '5 phút đọc';
        } elseif (ctype_digit($readTime)) {
            $readTime .= ' phút đọc';
        }

        $content = (string) ($data['content'] ?? ($existing['content'] ?? ''));
        $excerpt = trim((string) ($data['excerpt'] ?? $data['summary'] ?? ($existing['excerpt'] ?? $existing['summary'] ?? '')));
        if ($excerpt === '' && $content !== '') {
            $excerpt = Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($content))), 180);
        }

        $image = trim((string) ($data['image'] ?? ($existing['image'] ?? '')));
        $status = isset($data['status']) ? ((int) $data['status'] === 1 ? 1 : 0) : (int) ($existing['status'] ?? 1);

        $gradient = $catMeta['gradient'];
        if ($image !== '' && preg_match('/^(https?:\/\/|\/)/i', $image) && !preg_match('/[\'"();<>]/', $image)) {
            $gradient = "linear-gradient(135deg, rgba(15, 23, 42, 0.58) 0%, rgba(5, 150, 105, 0.72) 100%), url('{$image}') center/cover no-repeat " . $catMeta['color'];
        } elseif ($existing !== null && empty($image) && ($existing['category'] ?? '') === $category && !empty($existing['gradient']) && !str_contains($existing['gradient'], 'url(')) {
            $gradient = $existing['gradient'];
        }

        $takeaways = $existing['key_takeaways'] ?? [];
        if (isset($data['key_takeaways'])) {
            if (is_array($data['key_takeaways'])) {
                $takeaways = array_values(array_filter(array_map('trim', $data['key_takeaways'])));
            } elseif (is_string($data['key_takeaways'])) {
                $lines = preg_split('/\r\n|\r|\n/', $data['key_takeaways']);
                $takeaways = array_values(array_filter(array_map('trim', $lines ?: [])));
            }
        }
        if (empty($takeaways)) {
            $takeaways = $this->extractKeyTakeaways($content, $excerpt, $catMeta['name']);
        }

        $payload = [
            'slug'          => $slug,
            'title'         => $title,
            'category'      => $category,
            'badge'         => trim((string) ($data['badge'] ?? ($existing['badge'] ?? $catMeta['badge']))),
            'read_time'     => $readTime,
            'views'         => (int) ($existing['views'] ?? 0),
            'published_at'  => $existing['published_at'] ?? now()->format('d/m/Y'),
            'author'        => trim((string) ($data['author'] ?? ($existing['author'] ?? 'Ban Biên Tập TopWork'))),
            'image'         => $image ?: null,
            'gradient'      => $gradient,
            'icon'          => ($existing !== null && ($existing['category'] ?? '') === $category && !empty($existing['icon']))
                ? $existing['icon']
                : $catMeta['icon'],
            'summary'       => $excerpt,
            'key_takeaways' => $takeaways,
            'content'       => $content,
            'status'        => $status,
        ];

        if ($existingModel) {
            $existingModel->update($payload);
            $model = $existingModel->fresh();
        } else {
            $model = Article::create($payload);
        }

        return $this->normalizeArticle($model->toArray());
    }

    /**
     * Xóa bài viết theo slug trong bảng `articles`
     */
    public function deleteArticle(string $slug): bool
    {
        return Article::where('slug', $slug)->delete() > 0;
    }

    /**
     * Chuẩn hóa cấu trúc dữ liệu bài viết để luôn tương thích mọi màn hình
     */
    protected function normalizeArticle(array $item): array
    {
        $metaMap = $this->getCategoryMetaMap();
        $category = (string) ($item['category'] ?? 'cv_tips');
        if (!isset($metaMap[$category])) {
            $category = 'cv_tips';
        }
        $catMeta = $metaMap[$category];

        $summary = (string) ($item['summary'] ?? $item['excerpt'] ?? '');
        $excerpt = (string) ($item['excerpt'] ?? $item['summary'] ?? '');
        $takeaways = is_array($item['key_takeaways'] ?? null) ? array_values($item['key_takeaways']) : [];
        if (empty($takeaways)) {
            $takeaways = $this->extractKeyTakeaways((string) ($item['content'] ?? ''), $summary, $catMeta['name']);
        }

        return [
            'id'             => (int) ($item['id'] ?? 0),
            'slug'           => (string) ($item['slug'] ?? ''),
            'title'          => (string) ($item['title'] ?? ''),
            'category'       => $category,
            'category_name'  => (string) ($item['category_name'] ?? $catMeta['name']),
            'category_color' => (string) ($item['category_color'] ?? $catMeta['color']),
            'badge'          => (string) ($item['badge'] ?? $catMeta['badge']),
            'read_time'      => (string) ($item['read_time'] ?? '5 phút đọc'),
            'views'          => (int) ($item['views'] ?? 0),
            'published_at'   => (string) ($item['published_at'] ?? now()->format('d/m/Y')),
            'author'         => (string) ($item['author'] ?? 'Ban Biên Tập TopWork'),
            'gradient'       => (string) ($item['gradient'] ?? $catMeta['gradient']),
            'icon'           => (string) ($item['icon'] ?? $catMeta['icon']),
            'image'          => (string) ($item['image'] ?? ''),
            'summary'        => $summary,
            'excerpt'        => $excerpt,
            'key_takeaways'  => $takeaways,
            'content'        => (string) ($item['content'] ?? ''),
            'status'         => isset($item['status']) ? ((int) $item['status'] === 1 ? 1 : 0) : 1,
        ];
    }

    /**
     * Đảm bảo slug là duy nhất trong danh sách
     */
    protected function makeUniqueSlug(string $baseSlug, array $articles, ?int $ignoreIndex = null): string
    {
        $slug = $baseSlug;
        $counter = 2;

        while (true) {
            $exists = false;
            foreach ($articles as $idx => $article) {
                if ($ignoreIndex !== null && $idx === $ignoreIndex) {
                    continue;
                }
                if (($article['slug'] ?? '') === $slug) {
                    $exists = true;
                    break;
                }
            }
            if (!$exists) {
                return $slug;
            }
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }
    }

    /**
     * Tự động trích xuất điểm cốt lõi từ các thẻ tiêu đề H2/H3 hoặc tóm tắt
     */
    protected function extractKeyTakeaways(string $htmlContent, string $excerpt, string $categoryName): array
    {
        $points = [];
        if (preg_match_all('/<h[23][^>]*>(.*?)<\/h[23]>/is', $htmlContent, $matches)) {
            foreach ($matches[1] as $rawHeading) {
                $clean = trim(preg_replace('/^\d+[\.\)\-\s]+/', '', strip_tags($rawHeading)));
                if ($clean !== '') {
                    $points[] = $clean;
                }
                if (count($points) >= 4) {
                    break;
                }
            }
        }

        if (empty($points) && $excerpt !== '') {
            $points[] = $excerpt;
        }
        if (count($points) < 2) {
            $points[] = 'Kiến thức chuyên sâu thuộc chuyên mục ' . $categoryName . ' trên TopWork.';
        }

        return $points;
    }

    /**
     * Ghi danh sách bài viết xuống file JSON
     */
    protected function writeArticles(array $articles): void
    {
        $path = $this->getStoragePath();
        $dir = dirname($path);
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }
        File::put($path, json_encode(array_values($articles), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    /**
     * Dữ liệu khởi tạo mặc định ban đầu (Auto-seed khi chưa có file JSON)
     */
    protected function getSeedArticles(): array
    {
        return [
            [
                'id' => 1,
                'slug' => 'bi-quyet-viet-cv-chuan-ats-chinh-phuc-nha-tuyen-dung',
                'title' => 'Bí quyết viết CV chuẩn ATS: Tối ưu từ khóa giúp đỗ vòng lọc hồ sơ 99%',
                'category' => 'cv_tips',
                'category_name' => 'Bí quyết viết CV',
                'category_color' => '#00b14f',
                'badge' => 'Cẩm nang Hot',
                'read_time' => '5 phút đọc',
                'views' => 4320,
                'published_at' => '15/11/2026',
                'author' => 'Chuyên gia Tuyển dụng TopWork',
                'gradient' => 'linear-gradient(135deg, #10b981 0%, #059669 100%)',
                'icon' => 'fa-file-text',
                'image' => '',
                'status' => 1,
                'summary' => 'Hơn 75% CV của ứng viên bị phần mềm tự động ATS loại trước khi đến tay nhà tuyển dụng. Nắm vững cách bố trí bố cục, chèn từ khóa và định lượng kết quả theo mô hình STAR.',
                'key_takeaways' => [
                    'Sử dụng định dạng chuẩn một cột hoặc hai cột gọn gàng, tránh lạm dụng bảng biểu phức tạp khiến máy quét lỗi.',
                    'Trích xuất chính xác 5 - 7 từ khóa then chốt từ bản mô tả công việc (JD) vào phần Kỹ năng và Kinh nghiệm.',
                    'Định lượng mọi thành tích đạt được bằng con số cụ thể (Doanh thu tăng bao nhiêu %, tiết kiệm bao nhiêu giờ làm việc).',
                    'Tận dụng công cụ TopWork CV Builder để tạo mẫu CV tối ưu độ tương thích ATS hoàn toàn miễn phí.'
                ],
                'content' => <<<HTML
<h3>1. Hệ thống ATS (Applicant Tracking System) là gì?</h3>
<p>ATS là phần mềm quản lý và sàng lọc ứng viên tự động được hơn 90% doanh nghiệp vừa và lớn tin dùng. Thay vì đọc thủ công từng CV, ATS sẽ tự động quét văn bản, trích xuất dữ liệu học vấn, kinh nghiệm và tính toán điểm khớp nối (Match Score) dựa trên các từ khóa trong bản mô tả công việc (JD).</p>

<div class="alert alert-success border-0 rounded-3 p-3 my-3">
  <strong><i class="fa fa-lightbulb-o me-2"></i>Quy tắc vàng:</strong> Một bản CV xuất sắc không phải là bản CV có thiết kế rườm rà, mà là bản CV cung cấp thông tin chuẩn xác, súc tích và máy quét dễ đọc nhất!
</div>

<h3>2. 4 lỗi phổ biến khiến CV bị "đánh trượt" ngay từ vòng gửi xe</h3>
<ul>
  <li><strong>Lạm dụng hình khối và bảng biểu lồng nhau:</strong> Các định dạng đồ họa phức tạp có thể khiến hệ thống quét văn bản OCR bị lỗi hoặc đọc nhầm thứ tự các dòng.</li>
  <li><strong>Đặt tiêu đề mục mơ hồ:</strong> Hãy sử dụng các tiêu đề chuẩn mực như <em>"Kinh nghiệm làm việc"</em>, <em>"Học vấn & Bằng cấp"</em>, <em>"Kỹ năng chuyên môn"</em> thay vì các từ ngữ hoa mỹ khó hiểu.</li>
  <li><strong>Không đồng bộ từ khóa với JD tuyển dụng:</strong> Nếu tin tuyển dụng yêu cầu kỹ năng <code>Laravel RESTful API</code>, nhưng trong CV bạn chỉ ghi <code>Lập trình web</code>, ATS sẽ đánh giá độ phù hợp của bạn ở mức rất thấp.</li>
  <li><strong>Viết dài dòng, thiếu số liệu chứng minh:</strong> Nhà tuyển dụng trung bình chỉ dành 6 giây để lướt qua một bản CV. Hãy tập trung vào những kết quả nổi bật nhất.</li>
</ul>

<h3>3. Áp dụng công thức STAR để định lượng thành tích</h3>
<p>Khi mô tả các dự án và công việc đã qua, hãy áp dụng triệt để mô hình STAR:</p>
<ul>
  <li><strong>S (Situation - Hoàn cảnh):</strong> Bối cảnh bài toán hoặc dự án bạn tham gia là gì?</li>
  <li><strong>T (Task - Nhiệm vụ):</strong> Trách nhiệm và mục tiêu cụ thể bạn được giao.</li>
  <li><strong>A (Action - Hành động):</strong> Bạn đã sử dụng kỹ năng, công nghệ hoặc giải pháp nào để giải quyết?</li>
  <li><strong>R (Result - Kết quả):</strong> Kết quả đạt được bằng con số (Ví dụ: <em>Tối ưu hóa tốc độ tải trang nhanh hơn 40%, tăng tỷ lệ chuyển đổi đơn hàng thêm 18%</em>).</li>
</ul>

<h3>4. Lời khuyên từ chuyên gia</h3>
<p>Hãy tạo và quản lý hồ sơ chuyên nghiệp với tính năng <strong>TopWork CV Builder</strong>. Hệ thống hỗ trợ đo độ tương thích bằng AI, xuất file PDF chuẩn in ấn và lưu trữ trực tuyến để nộp hồ sơ chỉ với 1 cú click chuột.</p>
HTML
            ],
            [
                'id' => 2,
                'slug' => 'top-10-cau-hoi-phong-van-kinh-dien-va-cach-tra-loi-an-tuong',
                'title' => 'Top 10 câu hỏi phỏng vấn kinh điển và cách trả lời gây ấn tượng với nhà tuyển dụng',
                'category' => 'interview',
                'category_name' => 'Kỹ năng phỏng vấn',
                'category_color' => '#3b82f6',
                'badge' => 'Khuyên đọc',
                'read_time' => '7 phút đọc',
                'views' => 6180,
                'published_at' => '14/11/2026',
                'author' => 'Chuyên gia Đào tạo Kỹ năng',
                'gradient' => 'linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%)',
                'icon' => 'fa-comments',
                'image' => '',
                'status' => 1,
                'summary' => 'Bật mí chiến thuật trả lời thông minh các câu hỏi phỏng vấn hóc búa nhất: Giới thiệu bản thân, Điểm mạnh & Điểm yếu, Định hướng 3 năm tới và Lý do chuyển việc.',
                'key_takeaways' => [
                    'Giới thiệu bản thân trong 90 giây theo công thức: Hiện tại - Quá khứ - Tương lai.',
                    'Khi nói về điểm yếu, luôn kèm theo giải pháp thực tế bạn đang nỗ lực cải thiện.',
                    'Thể hiện sự hiểu biết sâu sắc về sản phẩm và văn hóa của doanh nghiệp.',
                    'Luôn chuẩn bị 2 - 3 câu hỏi thông minh để hỏi ngược lại người phỏng vấn ở cuối buổi.'
                ],
                'content' => <<<HTML
<h3>1. Câu hỏi 1: "Hãy giới thiệu đôi nét về bản thân bạn?"</h3>
<p>Đây là câu hỏi mở màn nhưng quyết định đến 60% ấn tượng đầu tiên. Đừng đọc lại y nguyên những gì đã viết trên CV! Hãy áp dụng công thức <strong>Present - Past - Future</strong>:</p>
<ul>
  <li><strong>Hiện tại (Present):</strong> Giới thiệu ngắn gọn vị trí, chuyên môn chính và điểm mạnh nổi bật nhất của bạn.</li>
  <li><strong>Quá khứ (Past):</strong> Tóm tắt 1 hoặc 2 dự án/thành tựu tiêu biểu chứng minh năng lực của bạn.</li>
  <li><strong>Tương lai (Future):</strong> Lý do tại sao bạn có mặt trong buổi phỏng vấn hôm nay và bạn kỳ vọng đóng góp gì cho công ty.</li>
</ul>

<h3>2. Câu hỏi 2: "Điểm yếu lớn nhất của bạn là gì?"</h3>
<p>Tuyệt đối tránh câu trả lời sáo rỗng như: <em>"Tôi là người quá cầu toàn"</em> hoặc <em>"Tôi quá đam mê công việc"</em>. Nhà tuyển dụng cần thấy sự trung thực và tinh thần học hỏi:</p>
<div class="alert alert-info border-0 rounded-3 p-3 my-3">
  <strong>Gợi ý trả lời xuất sắc:</strong> <em>"Trước đây tôi thường gặp khó khăn khi phải thuyết trình trước đám đông. Nhận ra điều đó, trong 6 tháng qua tôi đã chủ động tham gia câu lạc bộ kỹ năng và tự luyện tập dẫn dắt các buổi họp nội bộ nhỏ. Hiện tại tôi đã tự tin hơn rất nhiều và đang tiếp tục hoàn thiện kỹ năng này."</em>
</div>

<h3>3. Câu hỏi 3: "Tại sao bạn muốn làm việc tại công ty chúng tôi?"</h3>
<p>Hãy tìm hiểu kỹ website, fanpage, sản phẩm và văn hóa của doanh nghiệp trước khi bước vào phòng phỏng vấn. Nhấn mạnh sự giao thoa giữa mục tiêu phát triển của bạn và định hướng phát triển của công ty.</p>

<h3>4. Những câu hỏi "vàng" bạn nên hỏi lại Nhà tuyển dụng</h3>
<ul>
  <li><em>"Theo anh/chị, tiêu chí quan trọng nhất để đánh giá một nhân sự thành công ở vị trí này sau 3 tháng thử việc là gì?"</em></li>
  <li><em>"Đội ngũ đang đối mặt với thách thức kỹ thuật lớn nhất nào trong quý tới?"</em></li>
</ul>
HTML
            ],
            [
                'id' => 3,
                'slug' => 'phan-biet-luong-gross-va-luong-net-de-khong-bi-thiet-thoi',
                'title' => 'Phân biệt Lương GROSS và Lương NET: Người lao động cần biết để không bị thiệt thòi',
                'category' => 'salary_law',
                'category_name' => 'Tiền lương & Chế độ',
                'category_color' => '#8b5cf6',
                'badge' => 'Kiến thức cốt lõi',
                'read_time' => '6 phút đọc',
                'views' => 3890,
                'published_at' => '12/11/2026',
                'author' => 'Luật sư Tư vấn Lao động',
                'gradient' => 'linear-gradient(135deg, #8b5cf6 0%, #6d28d9 100%)',
                'icon' => 'fa-calculator',
                'image' => '',
                'status' => 1,
                'summary' => 'Nhiều ứng viên nhầm lẫn giữa lương thỏa thuận và tiền thực nhận về tay. Hướng dẫn chi tiết cách tính bảo hiểm 10.5%, thuế TNCN và mẹo đàm phán hợp đồng tối ưu.',
                'key_takeaways' => [
                    'Lương GROSS là tổng thu nhập bao gồm các khoản bảo hiểm và thuế TNCN.',
                    'Lương NET là số tiền thực tế người lao động được chuyển khoản vào tài khoản ngân hàng.',
                    'Người lao động đóng 10.5% bảo hiểm (BHXH 8%, BHYT 1.5%, BHTN 1%).',
                    'Nên đàm phán lương GROSS để đảm bảo mọi quyền lợi thai sản, ốm đau, thất nghiệp ở mức cao nhất.'
                ],
                'content' => <<<HTML
<h3>1. Định nghĩa Lương GROSS và Lương NET</h3>
<p><strong>Lương GROSS:</strong> Là tổng thu nhập người lao động nhận được trước khi trừ các khoản đóng bảo hiểm bắt buộc và Thuế thu nhập cá nhân (TNCN).</p>
<p><strong>Lương NET:</strong> Là số tiền thực lĩnh người lao động được doanh nghiệp chuyển vào tài khoản ngân hàng vào mỗi kỳ nhận lương.</p>

<div class="alert alert-warning border-0 rounded-3 p-3 my-3">
  <strong>Công thức chuyển đổi:</strong> <br>
  <code>Lương NET = Lương GROSS - (BHXH 8% + BHYT 1.5% + BHTN 1%) - Thuế TNCN (nếu có)</code>
</div>

<h3>2. Bảng tỷ lệ trích nộp bảo hiểm theo quy định hiện hành</h3>
<table class="table table-bordered table-striped mt-3">
  <thead>
    <tr class="table-light">
      <th>Khoản trích nộp</th>
      <th>Người lao động đóng</th>
      <th>Doanh nghiệp đóng</th>
      <th>Tổng nộp quỹ</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>Bảo hiểm xã hội (BHXH)</td>
      <td>8.0%</td>
      <td>17.0%</td>
      <td>25.0%</td>
    </tr>
    <tr>
      <td>Bảo hiểm y tế (BHYT)</td>
      <td>1.5%</td>
      <td>3.0%</td>
      <td>4.5%</td>
    </tr>
    <tr>
      <td>Bảo hiểm thất nghiệp (BHTN)</td>
      <td>1.0%</td>
      <td>1.0%</td>
      <td>2.0%</td>
    </tr>
    <tr class="fw-bold">
      <td>Tổng cộng</td>
      <td class="text-danger">10.5%</td>
      <td class="text-primary">21.5%</td>
      <td>32.0%</td>
    </tr>
  </tbody>
</table>

<h3>3. Nên chọn nhận lương GROSS hay lương NET?</h3>
<p>Lời khuyên từ các chuyên gia nhân sự hàng đầu: <strong>Nên đàm phán hợp đồng bằng Lương GROSS</strong> vì:</p>
<ul>
  <li>Mọi mức hưởng trợ cấp như ốm đau, thai sản, tai nạn lao động và trợ cấp thất nghiệp đều được tính căn cứ trên mức lương đóng bảo hiểm (lương GROSS).</li>
  <li>Đảm bảo tính minh bạch tài chính, giúp bạn dễ dàng chứng minh thu nhập khi mở thẻ tín dụng hoặc làm hồ sơ du học/visa.</li>
</ul>
HTML
            ],
            [
                'id' => 4,
                'slug' => 'chien-luoc-dam-phan-luong-kheo-leo-khi-nhan-offer-viec-lam',
                'title' => 'Chiến lược đàm phán lương khéo léo và chuyên nghiệp khi nhận Offer việc làm mới',
                'category' => 'salary_law',
                'category_name' => 'Tiền lương & Chế độ',
                'category_color' => '#8b5cf6',
                'badge' => 'Bí quyết thực chiến',
                'read_time' => '5 phút đọc',
                'views' => 2940,
                'published_at' => '10/11/2026',
                'author' => 'HR Director TopWork',
                'gradient' => 'linear-gradient(135deg, #ec4899 0%, #be185d 100%)',
                'icon' => 'fa-handshake-o',
                'image' => '',
                'status' => 1,
                'summary' => 'Nghệ thuật thương lượng thu nhập không gây mất thiện cảm. Cách đưa ra khoảng lương (Salary Range), đàm phán phúc lợi đi kèm và thời điểm vàng để chốt Offer.',
                'key_takeaways' => [
                    'Nghiên cứu kỹ mặt bằng lương thị trường của vị trí trước buổi đàm phán.',
                    'Đưa ra khoảng lương (Range) với mức sàn là kỳ vọng thấp nhất của bạn.',
                    'Mở rộng đàm phán sang các phúc lợi ngoài lương: Ngày phép, thưởng dự án, lộ trình tăng lương định kỳ.',
                    'Luôn giữ thái độ hòa nhã, chuyên nghiệp và cảm ơn doanh nghiệp vì cơ hội làm việc.'
                ],
                'content' => <<<HTML
<h3>1. Thời điểm vàng để đàm phán mức lương</h3>
<p>Nhiều ứng viên mắc sai lầm khi hỏi dồn dập về mức lương ngay trong những phút đầu phỏng vấn. Hãy nhớ rằng: <strong>Thời điểm bạn có quyền thương lượng mạnh mẽ nhất là khi Nhà tuyển dụng đã quyết định chọn bạn và gửi thư mời nhận việc (Offer Letter)!</strong></p>

<h3>2. Nguyên tắc "Khoảng lương" (Salary Range)</h3>
<p>Khi nhà tuyển dụng hỏi: <em>"Mức lương mong muốn của bạn là bao nhiêu?"</em>, đừng bao giờ đưa ra một con số cố định. Hãy đưa ra một khoảng linh hoạt:</p>
<div class="alert alert-success border-0 rounded-3 p-3 my-3">
  <em>"Dựa trên các yêu cầu công việc chi tiết và năng lực chuyên môn có thể đóng góp ngay cho dự án, tôi kỳ vọng mức thu nhập từ 18.000.000 - 22.000.000 VNĐ (Gross). Tuy nhiên tôi hoàn toàn cởi mở trao đổi dựa trên tổng thể gói đãi ngộ của quý công ty."</em>
</div>

<h3>3. Nếu công ty không thể đáp ứng mức lương trần, hãy đàm phán phúc lợi!</h3>
<ul>
  <li>Chế độ xét tăng lương sau 6 tháng thay vì 1 năm.</li>
  <li>Hỗ trợ máy tính làm việc cấu hình cao hoặc trợ cấp chi phí gửi xe, ăn trưa.</li>
  <li>Chính sách làm việc kết hợp linh hoạt (Hybrid / Remote 1 - 2 ngày/tuần).</li>
  <li>Thưởng chỉ tiêu KPI hoặc thưởng phần trăm theo doanh thu dự án hoàn thành.</li>
</ul>
HTML
            ],
            [
                'id' => 5,
                'slug' => 'sinh-vien-moi-ra-truong-lam-sao-de-co-viec-khi-thieu-kinh-nghiem',
                'title' => 'Sinh viên mới ra trường: Làm thế nào để có việc làm tốt khi "thiếu kinh nghiệm"?',
                'category' => 'career_growth',
                'category_name' => 'Định hướng sự nghiệp',
                'category_color' => '#f59e0b',
                'badge' => 'Dành cho sinh viên',
                'read_time' => '6 phút đọc',
                'views' => 5210,
                'published_at' => '08/11/2026',
                'author' => 'Ban Cố Vấn Hướng Nghiệp',
                'gradient' => 'linear-gradient(135deg, #f59e0b 0%, #d97706 100%)',
                'icon' => 'fa-graduation-cap',
                'image' => '',
                'status' => 1,
                'summary' => 'Biến đồ án môn học, khóa luận tốt nghiệp và hoạt động ngoại khóa thành vũ khí chinh phục nhà tuyển dụng ngay khi vừa rời ghế nhà trường.',
                'key_takeaways' => [
                    'Nhà tuyển dụng tuyển fresher không tìm kiếm chuyên gia 5 năm kinh nghiệm, họ tìm kiếm người có tư duy tốt và thái độ học hỏi cầu tiến.',
                    'Xây dựng Portfolio thực tế chứa các bài tập lớn, đồ án cá nhân hoặc link mã nguồn GitHub.',
                    'Làm nổi bật kỹ năng mềm: Giao tiếp, giải quyết vấn đề, tinh thần trách nhiệm và khả năng thích ứng.',
                    'Chủ động thực tập sớm ngay từ năm 3 - năm 4 để cọ xát môi trường doanh nghiệp thực tế.'
                ],
                'content' => <<<HTML
<h3>1. Hiểu đúng về kỳ vọng của Nhà tuyển dụng đối với Fresher</h3>
<p>Nhiều bạn sinh viên mang tâm lý tự ti khi thấy các tin tuyển dụng ghi "yêu cầu kinh nghiệm". Thực tế, đối với vị trí Fresher hoặc Junior, doanh nghiệp chú trọng 3 yếu tố hàng đầu:</p>
<ol>
  <li><strong>Nền tảng kiến thức cốt lõi:</strong> Bạn có nắm vững nguyên lý cơ bản của chuyên ngành hay không?</li>
  <li><strong>Thái độ và sự chủ động:</strong> Tinh thần ham học hỏi, không ngại việc khó và sẵn sàng tiếp thu hướng dẫn từ tiền bối.</li>
  <li><strong>Khả năng hòa nhập:</strong> Tinh thần làm việc nhóm và kỹ năng lắng nghe tích cực.</li>
</ol>

<h3>2. Cách biến Đồ án tốt nghiệp thành "Dự án thực chiến" trên CV</h3>
<p>Thay vì chỉ ghi chung chung <em>"Làm đồ án môn học điểm 8"</em>, hãy trình bày chuyên nghiệp như một sản phẩm thương mại:</p>
<ul>
  <li>Tên đề tài / Hệ thống xây dựng.</li>
  <li>Công nghệ và ngôn ngữ sử dụng (VD: Laravel, MySQL, Bootstrap, Git).</li>
  <li>Quy mô bài toán giải quyết và các tính năng chính đã hoàn thiện.</li>
  <li>Đính kèm đường dẫn demo trực tiếp hoặc link GitHub để NTD kiểm chứng mã nguồn.</li>
</ul>

<h3>3. Kênh tìm việc làm uy tín dành cho sinh viên</h3>
<p>Truy cập mục <strong>Việc làm thực tập / Fresher</strong> trên TopWork, bật thông báo việc làm và gửi hồ sơ trực tuyến tới hàng ngàn doanh nghiệp đối tác uy tín trên toàn quốc.</p>
HTML
            ],
            [
                'id' => 6,
                'slug' => 'xu-huong-tuyen-dung-nganh-it-va-ky-nang-ai-nam-2026',
                'title' => 'Xu hướng tuyển dụng ngành CNTT năm 2026: Kỹ năng nào đang được săn đón?',
                'category' => 'tech_trend',
                'category_name' => 'Xu hướng AI & Công nghệ',
                'category_color' => '#06b6d4',
                'badge' => 'Xu hướng 2026',
                'read_time' => '8 phút đọc',
                'views' => 7420,
                'published_at' => '05/11/2026',
                'author' => 'Tech Lead & AI Specialist',
                'gradient' => 'linear-gradient(135deg, #06b6d4 0%, #0891b2 100%)',
                'icon' => 'fa-code',
                'image' => '',
                'status' => 1,
                'summary' => 'Thị trường công nghệ đang tái định hình mạnh mẽ. Lập trình viên biết ứng dụng Generative AI và tư duy hệ thống đang nắm giữ lợi thế cạnh tranh áp đảo.',
                'key_takeaways' => [
                    'Các vị trí khát nhân lực: Fullstack Developer, AI/Data Engineer, DevOps và An toàn thông tin.',
                    'Kỹ năng ứng dụng AI (AI-assisted coding, Prompt Engineering) trở thành yêu cầu tiêu chuẩn.',
                    'Tư duy giải quyết bài toán nghiệp vụ (Domain Knowledge) quan trọng hơn việc chỉ gõ cú pháp code.',
                    'Khả năng ngoại ngữ (tiếng Anh) giúp nhân đôi mức lương và mở rộng cơ hội làm việc Remote quốc tế.'
                ],
                'content' => <<<HTML
<h3>1. Toàn cảnh thị trường tuyển dụng IT 2026</h3>
<p>Làn sóng phát triển vũ bão của Trí tuệ nhân tạo (AI) đã chuyển dịch trọng tâm tuyển dụng: Từ việc tuyển lập trình viên thuần túy (Code Monkey) sang tuyển các kỹ sư phần mềm có khả năng giải quyết bài toán thực tế và làm chủ các công cụ hỗ trợ AI.</p>

<h3>2. Top các kỹ năng được săn đón nhất hiện nay</h3>
<ul>
  <li><strong>Fullstack Web & API Development:</strong> Làm chủ các Framework hiện đại (Laravel, Node.js, Next.js, Vue/React) cùng kiến trúc Microservices và RESTful/GraphQL API.</li>
  <li><strong>AI Integration & Automation:</strong> Biết cách tích hợp các mô hình ngôn ngữ lớn (LLM như Gemini, OpenAI) vào sản phẩm thông qua API để tự động hóa quy trình nghiệp vụ.</li>
  <li><strong>DevOps & Cloud:</strong> Triển khai ứng dụng trên Docker, CI/CD pipeline, AWS hoặc Cloud Server với tính ổn định cao.</li>
  <li><strong>Data Security:</strong> Tư duy bảo mật ngay từ khâu thiết kế (Security by Design), phòng ngừa các lỗ hổng SQL Injection, XSS, CSRF.</li>
</ul>

<h3>3. Lời khuyên định hướng tương lai</h3>
<p>Hãy liên tục cập nhật công nghệ mới, xây dựng các sản phẩm thực tế có người dùng thật và nâng cao trình độ tiếng Anh chuyên ngành để đón đầu cơ hội bứt phá sự nghiệp.</p>
HTML
            ],
        ];
    }
}
