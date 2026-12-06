<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Resume;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CvBuilderController extends Controller
{
    /**
     * Danh sách 18 mẫu CV đa dạng theo 8 bố cục cấu trúc khác biệt
     */
    public static function getTemplatesList()
    {
        return [
            'emerald_startup' => [
                'id' => 'emerald_startup',
                'name' => 'TopWork Chuẩn (Green)',
                'badge' => 'KHUYÊN DÙNG',
                'badge_color' => 'success',
                'category' => 'modern',
                'category_name' => 'Hiện đại',
                'tags' => ['Chuẩn TopWork', 'Cột trái'],
                'description' => 'Màu xanh lục thương hiệu TopWork chuyên nghiệp, khung liên hệ bo góc nổi bật, ghi điểm ngay với HR.',
                'primary_color' => '#00b14f',
                'accent_color' => '#4ade80',
                'font' => 'Lexend',
                'layout' => 'sidebar_left',
            ],
            'nordic_slate' => [
                'id' => 'nordic_slate',
                'name' => 'Bắc Âu Cột Phải (Nordic)',
                'badge' => 'MỚI',
                'badge_color' => 'success',
                'category' => 'elegant',
                'category_name' => 'Thanh lịch',
                'tags' => ['Cột phải', 'Chuẩn F-Pattern'],
                'description' => 'Đặt Kinh nghiệm & Dự án bên trái theo luồng đọc tự nhiên của HR, cột kỹ năng bên phải sang trọng.',
                'primary_color' => '#334155',
                'accent_color' => '#38bdf8',
                'font' => 'Lexend',
                'layout' => 'sidebar_right',
            ],
            'tech_slate' => [
                'id' => 'tech_slate',
                'name' => 'Fullstack Developer (IT)',
                'badge' => 'HOT',
                'badge_color' => 'danger',
                'category' => 'it',
                'category_name' => 'IT & Công nghệ',
                'tags' => ['IT & Tech', 'Tech Chips'],
                'description' => 'Thiết kế chuyên biệt cho Lập trình viên: Header Dark Slate, Tech Stack dạng chip code và thẻ Dự án.',
                'primary_color' => '#0f172a',
                'accent_color' => '#38bdf8',
                'font' => 'Roboto',
                'layout' => 'tech_modern',
            ],
            'executive_dark' => [
                'id' => 'executive_dark',
                'name' => 'Giám Đốc & Quản Lý (Timeline)',
                'badge' => 'VIP',
                'badge_color' => 'dark',
                'category' => 'professional',
                'category_name' => 'Chuyên nghiệp',
                'tags' => ['Timeline', 'Cấp quản lý'],
                'description' => 'Trục thời gian nối điểm vàng Gold quyền lực trên nền tiêu đề Dark Slate dành cho Leader, Manager.',
                'primary_color' => '#1e293b',
                'accent_color' => '#f59e0b',
                'font' => 'Lexend',
                'layout' => 'timeline_pro',
            ],
            'fresh_graduate' => [
                'id' => 'fresh_graduate',
                'name' => 'Sinh Viên & Thực Tập (Card)',
                'badge' => 'PHỔ BIẾN',
                'badge_color' => 'info',
                'category' => 'student',
                'category_name' => 'Sinh viên',
                'tags' => ['Sinh viên', 'Bố cục Card'],
                'description' => 'Nền pastel trẻ trung với các khối Card trắng bo tròn, tôn vinh Học vấn, Hoạt động và Kỹ năng mềm.',
                'primary_color' => '#059669',
                'accent_color' => '#34d399',
                'font' => 'Lexend',
                'layout' => 'pastel_card',
            ],
            'teal_mint' => [
                'id' => 'teal_mint',
                'name' => 'Thanh Lịch (Teal Banner)',
                'badge' => 'ƯA THÍCH',
                'badge_color' => 'primary',
                'category' => 'elegant',
                'category_name' => 'Thanh lịch',
                'tags' => ['Banner ngang', 'Thanh lịch'],
                'description' => 'Header banner xanh ngọc toàn chiều ngang kèm liên hệ viên nang mềm mại, phù hợp mọi ngành nghề.',
                'primary_color' => '#0d9488',
                'accent_color' => '#5eead4',
                'font' => 'Be Vietnam Pro',
                'layout' => 'header_banner',
            ],
            'creative_coral' => [
                'id' => 'creative_coral',
                'name' => 'Marketing & Media (Coral)',
                'badge' => 'SÁNG TẠO',
                'badge_color' => 'warning',
                'category' => 'creative',
                'category_name' => 'Sáng tạo',
                'tags' => ['Sáng tạo', 'Marketing'],
                'description' => 'Bố cục tạp chí hiện đại với điểm nhấn cam san hô rực rỡ cho Marketing, Content, PR, Event.',
                'primary_color' => '#ea580c',
                'accent_color' => '#fdba74',
                'font' => 'Montserrat',
                'layout' => 'header_split',
            ],
            'ats_standard' => [
                'id' => 'ats_standard',
                'name' => 'Chuẩn Quốc Tế (ATS 100%)',
                'badge' => 'ATS CHUẨN',
                'badge_color' => 'dark',
                'category' => 'ats',
                'category_name' => 'Chuẩn ATS',
                'tags' => ['1 Cột ATS', 'Đa quốc gia'],
                'description' => 'Định dạng 1 cột chuẩn Harvard không đồ họa thừa, tỷ lệ vượt máy quét hồ sơ ATS tự động đạt 99%.',
                'primary_color' => '#18181b',
                'accent_color' => '#71717a',
                'font' => 'Roboto',
                'layout' => 'single_column',
            ],
            'modern_navy' => [
                'id' => 'modern_navy',
                'name' => 'Hiện Đại (Modern Navy)',
                'badge' => 'HOT',
                'badge_color' => 'danger',
                'category' => 'modern',
                'category_name' => 'Hiện đại',
                'tags' => ['Hiện đại', 'Chuyên nghiệp'],
                'description' => 'Thiết kế cột trái màu xanh hải quân lịch lãm, ảnh chân dung bo góc vuông mềm tạo sự tin cậy.',
                'primary_color' => '#0f2942',
                'accent_color' => '#38bdf8',
                'font' => 'Lexend',
                'layout' => 'sidebar_left',
            ],
            'ruby_sales' => [
                'id' => 'ruby_sales',
                'name' => 'Kinh Doanh & BĐS (Ruby)',
                'badge' => 'HOT',
                'badge_color' => 'danger',
                'category' => 'modern',
                'category_name' => 'Hiện đại',
                'tags' => ['Sales & BĐS', 'Cột phải'],
                'description' => 'Tông đỏ Ruby năng động kết hợp cột phải cá tính, làm bật KPI doanh số và kỹ năng đàm phán.',
                'primary_color' => '#be123c',
                'accent_color' => '#fda4af',
                'font' => 'Montserrat',
                'layout' => 'sidebar_right',
            ],
            'cyber_emerald' => [
                'id' => 'cyber_emerald',
                'name' => 'AI, Data & Cloud Engineer',
                'badge' => 'MỚI',
                'badge_color' => 'success',
                'category' => 'it',
                'category_name' => 'IT & Công nghệ',
                'tags' => ['Data / AI', 'Tech Grid'],
                'description' => 'Bố cục công nghệ cao tông xanh rừng đậm, tối ưu trình bày Tech Stack, Chứng chỉ AWS/Google & Dự án.',
                'primary_color' => '#064e3b',
                'accent_color' => '#34d399',
                'font' => 'Roboto',
                'layout' => 'tech_modern',
            ],
            'sakura_creative' => [
                'id' => 'sakura_creative',
                'name' => 'UI/UX & Thiết Kế (Sakura)',
                'badge' => 'MỚI',
                'badge_color' => 'warning',
                'category' => 'creative',
                'category_name' => 'Sáng tạo',
                'tags' => ['UI/UX Design', 'Pastel Card'],
                'description' => 'Phong cách Card nổi bo tròn trên nền hồng phấn nghệ thuật, cực hợp Designer, Stylist, Sáng tạo nội dung.',
                'primary_color' => '#db2777',
                'accent_color' => '#f9a8d4',
                'font' => 'Be Vietnam Pro',
                'layout' => 'pastel_card',
            ],
            'ocean_banking' => [
                'id' => 'ocean_banking',
                'name' => 'Tài Chính & Ngân Hàng',
                'badge' => 'CHUẨN',
                'badge_color' => 'primary',
                'category' => 'professional',
                'category_name' => 'Chuyên nghiệp',
                'tags' => ['Ngân hàng', 'Kế toán'],
                'description' => 'Sắc xanh dương Ocean chỉn chu, cấu trúc rõ ràng cho Kế toán, Kiểm toán, Ngân hàng và Nhân sự.',
                'primary_color' => '#0369a1',
                'accent_color' => '#7dd3fc',
                'font' => 'Lexend',
                'layout' => 'sidebar_left',
            ],
            'indigo_architect' => [
                'id' => 'indigo_architect',
                'name' => 'Kỹ Sư & Xây Dựng (Indigo)',
                'badge' => 'MỚI',
                'badge_color' => 'success',
                'category' => 'professional',
                'category_name' => 'Chuyên nghiệp',
                'tags' => ['Kỹ thuật', 'Timeline'],
                'description' => 'Bố cục trục thời gian kỹ thuật sắc sảo tông chàm Indigo, lý tưởng cho Kỹ sư Xây dựng, Cơ khí, Điện tử.',
                'primary_color' => '#3730a3',
                'accent_color' => '#a5b4fc',
                'font' => 'Roboto',
                'layout' => 'timeline_pro',
            ],
            'royal_purple' => [
                'id' => 'royal_purple',
                'name' => 'Thời Thượng (Royal Centered)',
                'badge' => 'VIP',
                'badge_color' => 'dark',
                'category' => 'elegant',
                'category_name' => 'Thanh lịch',
                'tags' => ['Banner giữa', 'Cao cấp'],
                'description' => 'Banner tím hoàng gia căn giữa đối xứng kết hợp thân 2 cột cân bằng, tạo ấn tượng sang trọng.',
                'primary_color' => '#6d28d9',
                'accent_color' => '#c4b5fd',
                'font' => 'Montserrat',
                'layout' => 'header_banner',
            ],
            'burgundy_luxury' => [
                'id' => 'burgundy_luxury',
                'name' => 'Khách Sạn & Dịch Vụ Cao Cấp',
                'badge' => 'VIP',
                'badge_color' => 'dark',
                'category' => 'professional',
                'category_name' => 'Chuyên nghiệp',
                'tags' => ['Hospitality', 'Sang trọng'],
                'description' => 'Header gradient đỏ rượu vang phối chữ kem tinh tế, phù hợp Quản lý Khách sạn, Hàng không, Chăm sóc KH.',
                'primary_color' => '#881337',
                'accent_color' => '#fda4af',
                'font' => 'Be Vietnam Pro',
                'layout' => 'header_split',
            ],
            'classic_serif' => [
                'id' => 'classic_serif',
                'name' => 'Cổ Điển Học Thuật (Serif)',
                'badge' => 'CHUẨN',
                'badge_color' => 'secondary',
                'category' => 'classic',
                'category_name' => 'Cổ điển',
                'tags' => ['Giáo dục & Luật', 'Cổ điển'],
                'description' => 'Kiểu chữ có chân Georgia trang trọng, chuẩn mực cho Giảng viên, Giáo viên, Pháp chế, Hành chính.',
                'primary_color' => '#374151',
                'accent_color' => '#9ca3af',
                'font' => 'Georgia',
                'layout' => 'header_split',
            ],
            'minimalist_clean' => [
                'id' => 'minimalist_clean',
                'name' => 'Tối Giản Tinh Tế (Minimal)',
                'badge' => 'ATS CHUẨN',
                'badge_color' => 'primary',
                'category' => 'simple',
                'category_name' => 'Đơn giản',
                'tags' => ['1 Cột có ảnh', 'Chuẩn ATS'],
                'description' => 'Thiết kế 1 cột thoáng đãng có ảnh đại diện góc phải, vừa đẹp mắt vừa thân thiện hệ thống ATS.',
                'primary_color' => '#0f766e',
                'accent_color' => '#64748b',
                'font' => 'Be Vietnam Pro',
                'layout' => 'single_column',
            ],
        ];
    }

    /**
     * Màn hình danh sách tất cả mẫu CV (Gallery)
     */
    public function templates(Request $request)
    {
        $allTemplates = self::getTemplatesList();
        $category = $request->get('category', 'all');

        $templates = $allTemplates;
        if ($category !== 'all') {
            $templates = array_filter($allTemplates, function ($t) use ($category) {
                if ($category === 'simple') {
                    return in_array($t['category'], ['simple', 'ats', 'student']);
                }
                return $t['category'] === $category;
            });
        }

        return view('front.cv.templates', [
            'templates' => $templates,
            'allTemplates' => $allTemplates,
            'currentCategory' => $category,
        ]);
    }

    /**
     * Màn hình tạo và chỉnh sửa CV Online
     */
    public function index(Request $request)
    {
        $resume = null;
        // Chỉ tải CV cũ nếu có truyền ID cụ thể trên URL
        if ($request->has('id')) {
            $resume = Resume::find($request->id);
            if ($resume && Auth::check() && $resume->user_id !== Auth::id()) {
                $resume = null; // Không được sửa CV của người khác
            }
        }

        $allTemplates = self::getTemplatesList();
        
        // Ưu tiên template từ request parameter, sau đó mới đến resume template, cuối cùng là emerald_startup (TopWork chuẩn)
        if ($request->has('template') && isset($allTemplates[$request->template])) {
            $selectedTemplateKey = $request->template;
        } elseif ($resume && !empty($resume->template) && isset($allTemplates[$resume->template])) {
            $selectedTemplateKey = $resume->template;
        } else {
            $selectedTemplateKey = 'emerald_startup';
        }
        $selectedTemplate = $allTemplates[$selectedTemplateKey];

        $user = Auth::user();
        $defaultFullName = $user ? ($user->fullname ?? $user->name) : 'Nhung Nguyễn Công';
        $defaultEmail = $user ? $user->email : 'congnhungdz2@gmail.com';
        $defaultPhone = $user && $user->mobile ? $user->mobile : '';
        $defaultAvatar = $user && $user->image 
            ? asset('assets/user/profile_picture/thumb/' . $user->image) 
            : asset('assets/user/images/avatar_silhouette.svg');

        // Khởi tạo form trống chuẩn vieclam24h (chỉ lấy Tên và Email của tài khoản)
        $defaultData = [
            'title' => 'CV ' . $defaultFullName,
            'fullname' => $defaultFullName,
            'candidate_title' => '',
            'email' => $defaultEmail,
            'phone' => $defaultPhone,
            'birthday' => '',
            'gender' => '',
            'address' => '',
            'website' => '',
            'avatar' => $defaultAvatar,
            'theme_color' => $selectedTemplate['primary_color'] ?? '#00b14f',
            'template' => $selectedTemplateKey,
            'font' => $selectedTemplate['font'] ?? 'Lexend',
            'objective' => '',
            'experience' => [],
            'education' => [],
            'skills' => [],
            'projects' => [],
            'certifications' => []
        ];

        // Nếu người dùng chọn template cụ thể qua URL
        if ($request->has('template') && isset($allTemplates[$request->template])) {
            $defaultData['template'] = $request->template;
            $defaultData['theme_color'] = $selectedTemplate['primary_color'];
            $defaultData['font'] = $selectedTemplate['font'];
        }

        return view('front.cv.builder', [
            'resume' => $resume,
            'defaultData' => $defaultData,
            'allTemplates' => $allTemplates,
            'selectedTemplate' => $selectedTemplate,
        ]);
    }

    /**
     * Lưu CV qua AJAX
     */
    public function save(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'status' => false,
                'require_login' => true,
                'message' => 'Vui lòng đăng nhập để lưu CV của bạn!'
            ]);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|max:255',
            'fullname' => 'required|max:255',
            'candidate_title' => 'nullable|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|max:50',
        ], [
            'title.required' => 'Vui lòng nhập tên bản CV.',
            'fullname.required' => 'Họ và tên không được để trống.',
            'email.required' => 'Email không được để trống.',
            'email.email' => 'Email không đúng định dạng.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }

        $resumeId = $request->input('resume_id');
        $resume = null;
        if (!empty($resumeId)) {
            $resume = Resume::where('id', $resumeId)->where('user_id', Auth::id())->first();
        }

        if (!$resume) {
            $resume = new Resume();
            $resume->user_id = Auth::id();
        }

        $resume->title = $request->input('title', 'CV Chưa đặt tên');
        $resume->fullname = $request->input('fullname');
        $resume->candidate_title = $request->input('candidate_title');
        $resume->email = $request->input('email');
        $resume->phone = $request->input('phone');
        $resume->birthday = $request->input('birthday');
        $resume->gender = $request->input('gender');
        $resume->address = $request->input('address');
        $resume->website = $request->input('website');
        $resume->avatar = $request->input('avatar');
        $resume->theme_color = $request->input('theme_color', '#00b14f');
        $resume->template = $request->input('template', 'modern_navy');
        $resume->objective = $request->input('objective');

        // Parse JSON data arrays
        $resume->experience_data = $request->input('experience_data') ? json_decode($request->input('experience_data'), true) : [];
        $resume->education_data = $request->input('education_data') ? json_decode($request->input('education_data'), true) : [];
        $resume->skills_data = $request->input('skills_data') ? json_decode($request->input('skills_data'), true) : [];
        $resume->projects_data = $request->input('projects_data') ? json_decode($request->input('projects_data'), true) : [];
        $resume->certifications_data = $request->input('certifications_data') ? json_decode($request->input('certifications_data'), true) : [];

        $resume->save();

        return response()->json([
            'status' => true,
            'resume_id' => $resume->id,
            'message' => 'Lưu CV thành công!'
        ]);
    }

    /**
     * Tải ảnh đại diện cho CV
     */
    public function uploadAvatar(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'avatar_file' => 'required|image|mimes:jpeg,png,jpg,webp|max:3072',
        ], [
            'avatar_file.required' => 'Vui lòng chọn ảnh.',
            'avatar_file.image' => 'Tệp phải là hình ảnh.',
            'avatar_file.mimes' => 'Hình ảnh phải có đuôi: jpeg, png, jpg, webp.',
            'avatar_file.max' => 'Kích thước ảnh không vượt quá 3MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first('avatar_file')
            ]);
        }

        if ($request->hasFile('avatar_file')) {
            $file = $request->file('avatar_file');
            $filename = 'cv_avatar_' . (Auth::id() ?? 'guest') . '_' . time() . '.' . $file->getClientOriginalExtension();
            $destPath = public_path('assets/user/cv_avatars');

            if (!file_exists($destPath)) {
                mkdir($destPath, 0755, true);
            }

            $file->move($destPath, $filename);

            return response()->json([
                'status' => true,
                'avatar_url' => asset('assets/user/cv_avatars/' . $filename),
                'message' => 'Cập nhật ảnh đại diện CV thành công!'
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Không tìm thấy tệp tải lên.'
        ]);
    }

    /**
     * Danh sách CV đã tạo của ứng viên
     */
    public function myResumes()
    {
        $resumes = Resume::where('user_id', Auth::id())
            ->orderBy('updated_at', 'DESC')
            ->paginate(6);

        return view('front.cv.my_resumes', [
            'resumes' => $resumes,
            'allTemplates' => self::getTemplatesList(),
        ]);
    }

    /**
     * Nhân bản CV nhanh để tùy chỉnh cho vị trí khác
     */
    public function duplicate($id)
    {
        $resume = Resume::where('id', $id)->where('user_id', Auth::id())->first();
        if (!$resume) {
            return redirect()->back()->with('toastr', ['error' => 'Không tìm thấy bản CV cần nhân bản!']);
        }

        $clone = $resume->replicate();
        $clone->title = ($resume->title ?: 'CV Ứng Tuyển') . ' (Bản sao)';
        $clone->is_default = false;
        $clone->save();

        return redirect()->route('cv.myResumes')->with('toastr', ['success' => 'Đã nhân bản CV thành công!']);
    }

    /**
     * Trang xem trước CV và tải PDF (Tối ưu in A4)
     */
    public function printPdf($id)
    {
        $resume = Resume::findOrFail($id);

        return view('front.cv.print', [
            'resume' => $resume
        ]);
    }

    /**
     * Xem trước CV
     */
    public function preview($id)
    {
        $resume = Resume::findOrFail($id);

        // Nếu là Nhà tuyển dụng xem CV Online của ứng viên
        if (Auth::check() && Auth::user()->role === 'employer' && Auth::id() !== $resume->user_id) {
            $companyName = Auth::user()->company_name ?? (Auth::user()->fullname ?? 'Nhà tuyển dụng');

            // 1. Ghi nhận lịch sử "Nhà tuyển dụng đã xem hồ sơ bạn" vào bảng `profile_views` (chống trùng 12 giờ)
            try {
                $recentView = \App\Models\ProfileView::where('employer_id', Auth::id())
                    ->where('user_id', $resume->user_id)
                    ->where('resume_id', $resume->id)
                    ->where('viewed_at', '>=', now()->subHours(12))
                    ->exists();

                if (!$recentView) {
                    \App\Models\ProfileView::create([
                        'employer_id' => Auth::id(),
                        'user_id' => $resume->user_id,
                        'resume_id' => $resume->id,
                        'viewed_at' => now(),
                    ]);

                    \DB::table('notifications')->insert([
                        'id' => (string) \Illuminate\Support\Str::uuid(),
                        'type' => 'profile_view',
                        'notifiable_type' => \App\Models\User::class,
                        'notifiable_id' => $resume->user_id,
                        'data' => json_encode([
                            'employer_id' => Auth::id(),
                            'company_name' => $companyName,
                            'employer_image' => Auth::user()->image,
                            'resume_id' => $resume->id,
                            'resume_title' => $resume->title ?? 'CV Online',
                            'message' => "{$companyName} vừa ghé xem hồ sơ CV \"{$resume->title}\" của bạn.",
                        ], JSON_UNESCAPED_UNICODE),
                        'read_at' => null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            } catch (\Throwable $e) {}

            // 2. Nếu ứng viên đã nộp đơn cho NTD này thì tự động chuyển sang Đã tiếp nhận
            $application = \App\Models\JobApplication::where('resume_id', $id)
                ->where('employer_id', Auth::id())
                ->with('job')
                ->first();

            if ($application && empty($application->viewed_at)) {
                $application->viewed_at = now();
                if ($application->status == '0') {
                    $application->status = '1';
                }
                $application->save();

                try {
                    $jobTitle = $application->job->title ?? 'công việc';
                    \DB::table('notifications_user')->insert([
                        'user_id' => $application->user_id,
                        'job_notification_id' => $application->id,
                        'message' => "{$companyName} vừa mở xem CV Online của bạn cho vị trí: {$jobTitle}.",
                        'type' => 'viewed',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                } catch (\Throwable $e) {}
            }
        }

        return view('front.cv.preview', [
            'resume' => $resume
        ]);
    }

    /**
     * AI Chấm điểm & Gợi ý tối ưu nội dung CV (lưu lịch sử vào bảng `cv_reviews`)
     */
    public function aiReview(Request $request)
    {
        $payload = [
            'fullname' => $request->input('fullname', ''),
            'candidate_title' => $request->input('candidate_title', ''),
            'email' => $request->input('email', ''),
            'phone' => $request->input('phone', ''),
            'address' => $request->input('address', ''),
            'website' => $request->input('website', ''),
            'objective' => $request->input('objective', ''),
            'experiences' => json_decode((string) $request->input('experience_data', '[]'), true) ?: [],
            'educations' => json_decode((string) $request->input('education_data', '[]'), true) ?: [],
            'projects' => json_decode((string) $request->input('projects_only', '[]'), true) ?: [],
            'skills' => json_decode((string) $request->input('skills_data', '[]'), true) ?: [],
            'certifications' => json_decode((string) $request->input('certifications_data', '[]'), true) ?: [],
        ];

        $gemini = app(\App\Services\GeminiService::class);
        $review = $gemini->reviewCv($payload);

        // Lưu lịch sử đánh giá CV vào bảng `cv_reviews` nếu người dùng đã đăng nhập
        if (Auth::check()) {
            $resumeId = $request->filled('resume_id') ? (int) $request->input('resume_id') : null;
            if ($resumeId && !Resume::where('id', $resumeId)->where('user_id', Auth::id())->exists()) {
                $resumeId = null;
            }
            try {
                \App\Models\CvReview::create([
                    'resume_id' => $resumeId,
                    'user_id' => Auth::id(),
                    'overall_score' => (int) ($review['overall_score'] ?? 0),
                    'criteria_json' => $review['criteria'] ?? [],
                    'strengths_json' => $review['strengths'] ?? [],
                    'improvements_json' => $review['improvements'] ?? [],
                    'rewritten_objective' => $review['rewritten_objective'] ?? null,
                    'ai_source' => $review['ai_source'] ?? 'smart_ats',
                ]);
            } catch (\Throwable $e) {}
        }

        return response()->json([
            'status' => true,
            'review' => $review,
        ]);
    }

    /**
     * AI Viết toàn bộ nội dung CV từ vị trí ứng tuyển & ghi chú của ứng viên (100% Google Gemini AI thật)
     */
    public function aiGenerate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'target_position' => 'required|string|min:2|max:150',
            'experience_level' => 'nullable|string|max:80',
            'background_notes' => 'nullable|string|max:1500',
            'lang' => 'nullable|in:vi,en',
            'fullname' => 'nullable|string|max:120',
        ], [
            'target_position.required' => 'Vui lòng nhập vị trí bạn muốn ứng tuyển để AI viết CV chính xác.',
            'target_position.min' => 'Tên vị trí ứng tuyển cần tối thiểu 2 ký tự.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $gemini = app(\App\Services\GeminiService::class);
        $generated = $gemini->generateCvContent([
            'target_position' => $request->input('target_position'),
            'experience_level' => $request->input('experience_level', 'Mới ra trường (0 - 1 năm)'),
            'background_notes' => $request->input('background_notes', ''),
            'lang' => $request->input('lang', 'vi'),
            'fullname' => $request->input('fullname', Auth::user()->fullname ?? ''),
        ]);

        if (!$generated) {
            return response()->json([
                'status' => false,
                'message' => 'Không thể kết nối tới AI lúc này (vui lòng kiểm tra kết nối mạng hoặc API Key rồi thử lại).',
            ], 503);
        }

        return response()->json([
            'status' => true,
            'ai_source' => 'gemini',
            'data' => $generated,
        ]);
    }

    /**
     * Xóa CV
     */
    public function delete($id)
    {
        $resume = Resume::where('id', $id)->where('user_id', Auth::id())->first();

        if ($resume) {
            $resume->delete();
            return redirect()->back()->with('toastr', ['success' => 'Đã xóa CV thành công!']);
        }

        return redirect()->back()->with('toastr', ['error' => 'Không tìm thấy CV cần xóa!']);
    }
}

