<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\Message;
use App\Models\Resume;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RecruitmentWorkflowController extends Controller
{
    /**
     * Gia hạn tin tuyển dụng thêm 15 ngày (Nhà tuyển dụng)
     */
    public function extendJob($id)
    {
        $job = Job::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        $baseDate = (!empty($job->expiration_date) && Carbon::parse($job->expiration_date)->isFuture())
            ? Carbon::parse($job->expiration_date)
            : Carbon::now();

        $job->expiration_date = $baseDate->addDays(15)->format('Y-m-d');

        // Nếu tin đang ở trạng thái Hết hạn (2) hoặc Đủ số lượng (3), mở lại thành Đang tuyển (1)
        // Không tự mở nếu tin đang Chờ Admin duyệt (0)
        if (in_array((int) $job->status, [2, 3], true)) {
            $job->status = 1;
        }

        $job->save();

        return redirect()->back()->with('toastr', [
            'success' => 'Đã gia hạn tin tuyển dụng đến ngày ' . Carbon::parse($job->expiration_date)->format('d/m/Y') . '!',
        ]);
    }

    /**
     * Tạm dừng hoặc Mở lại nhận hồ sơ cho tin tuyển dụng (Nhà tuyển dụng)
     */
    public function toggleJobStatus($id)
    {
        $job = Job::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        if ((int) $job->status === 0) {
            return redirect()->back()->with('toastr', [
                'warning' => 'Tin đang chờ Quản trị viên phê duyệt, chưa thể thay đổi trạng thái.',
            ]);
        }

        if ((int) $job->status === 1) {
            $job->status = 2; // Tạm dừng / Đóng nhận hồ sơ
            $msg = 'Đã tạm dừng nhận hồ sơ cho tin tuyển dụng này.';
        } else {
            // Nếu hạn nộp đã qua thì tự động cộng thêm 15 ngày khi mở lại
            if (!empty($job->expiration_date) && Carbon::parse($job->expiration_date)->endOfDay()->isPast()) {
                $job->expiration_date = Carbon::now()->addDays(15)->format('Y-m-d');
            }
            $job->status = 1;
            $msg = 'Đã mở lại nhận hồ sơ cho tin tuyển dụng!';
        }

        $job->save();

        return redirect()->back()->with('toastr', ['success' => $msg]);
    }

    /**
     * Bật / Tắt trạng thái "Đang tìm việc" công khai của Ứng viên (AJAX)
     */
    public function toggleOpenToWork(Request $request)
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'user') {
            return response()->json(['status' => false, 'message' => 'Chức năng chỉ dành cho Ứng viên.'], 403);
        }

        $user->is_open_to_work = !$user->is_open_to_work;
        $user->save();

        return response()->json([
            'status' => true,
            'is_open_to_work' => (bool) $user->is_open_to_work,
            'message' => $user->is_open_to_work
                ? 'Đã BẬT trạng thái tìm việc! Nhà tuyển dụng xác thực có thể tìm thấy CV của bạn.'
                : 'Đã TẮT trạng thái tìm việc công khai.',
        ]);
    }

    /**
     * Kho CV Ứng viên — Lọc trực tiếp từ cơ sở dữ liệu theo đúng vị trí & ngành nghề Nhà tuyển dụng đang tuyển
     */
    public function findCandidates(Request $request)
    {
        if (!Auth::check() || !in_array(Auth::user()->role, ['employer', 'admin'], true)) {
            return redirect()->route('home')->with('toastr', ['error' => 'Trang này chỉ dành cho Nhà tuyển dụng.']);
        }

        $provinces = config('vietnam_provinces_34.provinces', []);
        $careers = \App\Models\Careers::where('status', 1)->orderBy('name', 'ASC')->get();

        // Danh sách vị trí đang mở của chính Nhà tuyển dụng (lấy trực tiếp từ bảng `jobs`)
        $employerJobs = Job::where('user_id', Auth::id())
            ->where('status', 1)
            ->with('career')
            ->orderBy('created_at', 'DESC')
            ->get();

        // Hỗ trợ tham số `job_id` (và tương thích ngược nếu link cũ truyền `ai_job_id`)
        $requestedJobId = $request->filled('job_id')
            ? (int) $request->input('job_id')
            : ($request->filled('ai_job_id') ? (int) $request->input('ai_job_id') : 0);

        $selectedJob = $requestedJobId > 0
            ? $employerJobs->firstWhere('id', $requestedJobId)
            : null;

        $selectedCareer = null;
        if (!$selectedJob && $request->filled('career_id')) {
            $selectedCareer = $careers->firstWhere('id', (int) $request->input('career_id'));
        }

        $query = Resume::query()
            ->select('resumes.*')
            ->join('users', 'resumes.user_id', '=', 'users.id')
            ->where('users.role', 'user')
            ->where('users.status', 1)
            ->where('users.is_open_to_work', 1)
            // Loại bỏ các bản nháp CV trống không có chức danh chuyên môn và không có kỹ năng
            ->where(function ($q) {
                $q->where(function ($sub) {
                    $sub->whereNotNull('resumes.candidate_title')
                        ->where('resumes.candidate_title', '!=', '')
                        ->where('resumes.candidate_title', '!=', 'Ứng viên tìm việc');
                })->orWhere(function ($sub) {
                    $sub->whereNotNull('resumes.skills_data')
                        ->where('resumes.skills_data', '!=', '[]')
                        ->where('resumes.skills_data', '!=', '');
                });
            })
            ->with('user');

        // Xác định tập từ khóa lọc đúng vị trí / ngành nghề đang tuyển từ CSDL
        $primaryTerms = [];
        $domainTerms = [];

        if ($selectedJob) {
            $extracted = $this->extractJobFilterTerms($selectedJob);
            $primaryTerms = $extracted['primary'];
            $domainTerms = $extracted['domain'];
        } elseif ($selectedCareer) {
            $domainTerms = $this->extractCareerDomainTerms((string) $selectedCareer->name);
            $primaryTerms = array_slice($domainTerms, 0, 6);
        } elseif ($employerJobs->isNotEmpty()) {
            // Mặc định lọc đúng theo tất cả các vị trí công ty đang tuyển — ẩn hoàn toàn CV trái ngành
            foreach ($employerJobs as $eJob) {
                $extracted = $this->extractJobFilterTerms($eJob);
                $primaryTerms = array_merge($primaryTerms, $extracted['primary']);
                $domainTerms = array_merge($domainTerms, $extracted['domain']);
            }
            $primaryTerms = array_values(array_unique($primaryTerms));
            $domainTerms = array_values(array_unique($domainTerms));
        } elseif (!empty(Auth::user()->company_industry)) {
            // Nếu công ty chưa đăng tin nào nhưng có khai báo ngành nghề hoạt động -> lọc theo ngành công ty
            $domainTerms = $this->extractCareerDomainTerms((string) Auth::user()->company_industry);
            $primaryTerms = array_slice($domainTerms, 0, 6);
        }

        $allMatchTerms = array_values(array_unique(array_merge($primaryTerms, $domainTerms)));

        // Áp bộ lọc chặt trực tiếp bằng SQL WHERE trên Chức danh & Kỹ năng CV để chỉ hiện ứng viên đúng ngành, ẩn hoàn toàn CV trái ngành
        if (!empty($allMatchTerms)) {
            $query->where(function ($q) use ($allMatchTerms) {
                foreach ($allMatchTerms as $term) {
                    $like = '%' . $term . '%';
                    $q->orWhere('resumes.candidate_title', 'like', $like)
                        ->orWhere('resumes.skills_data', 'like', $like);
                }
            });
        }

        // Lọc bổ sung theo từ khóa tìm kiếm do Nhà tuyển dụng nhập
        if ($request->filled('keyword')) {
            $kw = trim($request->keyword);
            $query->where(function ($q) use ($kw) {
                $q->where('resumes.candidate_title', 'like', "%{$kw}%")
                    ->orWhere('resumes.title', 'like', "%{$kw}%")
                    ->orWhere('resumes.fullname', 'like', "%{$kw}%")
                    ->orWhere('resumes.skills_data', 'like', "%{$kw}%")
                    ->orWhere('resumes.experience_data', 'like', "%{$kw}%")
                    ->orWhere('resumes.objective', 'like', "%{$kw}%");
            });
        }

        // Lọc theo Tỉnh / Thành phố
        if ($request->filled('province')) {
            $prov = trim($request->province);
            $cleanProv = preg_replace('/^(Thành phố|Tỉnh)\s+/ui', '', $prov);
            $query->where(function ($q) use ($prov, $cleanProv) {
                $q->where('resumes.address', 'like', "%{$prov}%")
                    ->orWhere('resumes.address', 'like', "%{$cleanProv}%")
                    ->orWhere('users.province', 'like', "%{$prov}%")
                    ->orWhere('users.province', 'like', "%{$cleanProv}%");
            });
        }

        // Sắp xếp bằng SQL theo độ khớp chức danh & kỹ năng (ưu tiên ứng viên khớp đúng vị trí lên đầu)
        if (!empty($primaryTerms)) {
            $orderParts = [];
            $bindings = [];
            foreach (array_slice($primaryTerms, 0, 10) as $term) {
                $like = '%' . $term . '%';
                $orderParts[] = '(CASE WHEN resumes.candidate_title LIKE ? THEN 10 ELSE 0 END)';
                $bindings[] = $like;
                $orderParts[] = '(CASE WHEN resumes.skills_data LIKE ? THEN 4 ELSE 0 END)';
                $bindings[] = $like;
                $orderParts[] = '(CASE WHEN resumes.objective LIKE ? THEN 2 ELSE 0 END)';
                $bindings[] = $like;
            }
            $query->orderByRaw('(' . implode(' + ', $orderParts) . ') DESC', $bindings);
        }

        $resumes = $query->orderBy('resumes.is_default', 'DESC')
            ->orderBy('resumes.updated_at', 'DESC')
            ->paginate(10)
            ->withQueryString();

        // Lấy danh sách ứng viên đã được Nhà tuyển dụng này mời từ bảng `job_invitations`
        $invitations = \App\Models\JobInvitation::where('employer_id', Auth::id())
            ->with('job')
            ->orderBy('created_at', 'DESC')
            ->get();

        $invitedMap = [];
        $invitedCount = $invitations->count();
        foreach ($invitations as $inv) {
            $candUid = (int) $inv->candidate_id;
            if (!isset($invitedMap[$candUid])) {
                $invitedMap[$candUid] = $inv->job->title ?? 'Vị trí tuyển dụng';
            }
        }

        return view('front.account.employer.find-candidates', [
            'resumes' => $resumes,
            'provinces' => $provinces,
            'careers' => $careers,
            'employerJobs' => $employerJobs,
            'invitedMap' => $invitedMap,
            'invitedCount' => $invitedCount,
            'selectedJob' => $selectedJob,
            'selectedCareer' => $selectedCareer,
            'highlightTerms' => array_values(array_unique(array_merge($primaryTerms, $domainTerms))),
        ]);
    }

    /**
     * Trích xuất từ khóa chuyên môn (chức danh, kỹ năng, ngành nghề) từ 1 tin tuyển dụng để lọc SQL
     */
    private function extractJobFilterTerms(Job $job): array
    {
        $primary = [];
        $domain = [];

        $noiseWords = [
            'tuyển dụng', 'tuyển gấp', 'nhân viên', 'chuyên viên', 'kỹ sư', 'thực tập sinh',
            'trưởng phòng', 'phó phòng', 'giám đốc', 'quản lý', 'toàn thời gian', 'bán thời gian',
            'fulltime', 'parttime', 'lương cao', 'không yêu cầu', 'senior', 'junior', 'middle',
            'fresher', 'intern', 'leader', 'manager', 'staff', 'executive', 'tại', 'và', 'cho',
            // Bỏ các từ viết tắt quá ngắn dễ trùng chuỗi con trong SQL LIKE (VD: 'git' trùng 'digital', 'soc' trùng 'chăm sóc')
            'git', 'soc', 'pr', 'it', 'hr', 'qa', 'qc', 'ai', 'ui', 'ux', 'bi', 'pm', 'ba',
        ];

        $rawTitle = trim(strip_tags((string) $job->title));
        $lowerTitle = mb_strtolower($rawTitle, 'UTF-8');

        // 1. Lấy các cụm từ khóa kỹ năng khai báo trong `jobs.keywords`
        if (!empty($job->keywords)) {
            $kwParts = preg_split('/[,;|\/]+/u', strip_tags((string) $job->keywords));
            foreach ($kwParts as $part) {
                $clean = mb_strtolower(trim($part), 'UTF-8');
                if (mb_strlen($clean, 'UTF-8') >= 3 && !in_array($clean, $noiseWords, true)) {
                    $primary[] = $clean;
                }
            }
        }

        // 2. Lấy cụm chuyên môn cốt lõi từ tiêu đề tin tuyển dụng (bỏ chức danh chung như "Nhân viên", "Kỹ sư")
        if ($lowerTitle !== '') {
            // Tách các thành phần trong dấu ngoặc (...) hoặc dấu / - |
            if (preg_match_all('/\(([^)]+)\)/u', $lowerTitle, $matches)) {
                foreach ($matches[1] as $inside) {
                    foreach (preg_split('/[\/,|;-]+/u', $inside) as $seg) {
                        $seg = trim($seg);
                        if (mb_strlen($seg, 'UTF-8') >= 3 && !in_array($seg, $noiseWords, true)) {
                            $primary[] = $seg;
                        }
                    }
                }
            }

            $titleWithoutParens = trim(preg_replace('/\([^)]*\)/u', ' ', $lowerTitle));
            $strippedTitle = trim(preg_replace(
                '/^(tuyển dụng|tuyển gấp|tuyển|nhân viên|chuyên viên|kỹ sư|thực tập sinh|trưởng phòng|phó phòng|trưởng nhóm|quản lý|senior|junior|middle|fresher|intern)\s+/ui',
                '',
                $titleWithoutParens
            ));
            if (mb_strlen($strippedTitle, 'UTF-8') >= 3 && !in_array($strippedTitle, $noiseWords, true)) {
                $primary[] = $strippedTitle;
            }
        }

        // 3. Mở rộng từ khóa đồng nghĩa chuẩn theo chuyên ngành để không bỏ sót ứng viên phù hợp,
        // đồng thời tách biệt chặt từng chuyên ngành (không trộn An ninh mạng với Web Laravel hay Kế toán)
        $combined = $lowerTitle . ' ' . mb_strtolower((string) $job->keywords, 'UTF-8');
        $careerName = mb_strtolower(trim((string) ($job->career->name ?? '')), 'UTF-8');

        if (preg_match('/(an ninh mạng|an toàn thông tin|bảo mật|cybersecurity|pentest|siem|firewall|tường lửa)/u', $combined)) {
            $domain = array_merge($domain, [
                'an ninh mạng', 'an toàn thông tin', 'bảo mật', '(siem)', 'sự cố an ninh', 'pentest',
                'kiểm thử xâm nhập', 'tường lửa', 'firewall', 'ids/ips',
                'quản trị mạng', 'active directory', 'digital forensics',
                'it helpdesk', 'hệ thống mạng',
            ]);
        } elseif (preg_match('/(cskh|chăm sóc khách hàng|dịch vụ khách hàng|tổng đài|call center)/u', $combined)) {
            $domain = array_merge($domain, [
                'chăm sóc khách hàng', 'cskh', 'dịch vụ khách hàng', 'tư vấn khách hàng',
                'quan hệ khách hàng', 'tổng đài', 'call center',
            ]);
        } elseif (preg_match('/(tester|qa engineer|qc engineer|kiểm thử)/u', $combined)) {
            $domain = array_merge($domain, [
                'tester', 'qa engineer', 'kiểm thử phần mềm', 'test case', 'automation test', 'manual tester',
            ]);
        } elseif (preg_match('/(ui\/ux|ui designer|ux designer|product designer|đồ họa|graphic|thiết kế)/u', $combined)) {
            $domain = array_merge($domain, [
                'ui/ux', 'product designer', 'figma', 'photoshop', 'illustrator', 'thiết kế đồ họa', 'wireframe',
            ]);
        } elseif (preg_match('/(fullstack|backend|frontend|web developer|lập trình|php|laravel|java|nodejs|react|vue|python|flutter|mobile|software|phần mềm)/u', $combined)) {
            $domain = array_merge($domain, [
                'lập trình', 'developer', 'fullstack', 'backend', 'frontend', 'web developer',
            ]);
            if (str_contains($combined, 'vuejs') || str_contains($combined, 'vue')) {
                $primary[] = 'vue.js';
            }
            if (str_contains($combined, 'restful api')) {
                $primary[] = 'rest api';
            }
        } elseif ($careerName !== '') {
            $domain = array_merge($domain, $this->extractCareerDomainTerms($careerName));
        }

        // Bổ sung 1 lần nếu cả primary và domain đều rỗng
        if (empty($primary) && empty($domain) && $careerName !== '') {
            $domain = $this->extractCareerDomainTerms($careerName);
        }

        return [
            'primary' => array_values(array_unique(array_filter($primary))),
            'domain' => array_values(array_unique(array_filter($domain))),
        ];
    }

    /**
     * Bản đồ từ khóa chuyên môn chuẩn theo tên ngành nghề (bảng `careers`)
     */
    private function extractCareerDomainTerms(string $careerName): array
    {
        $c = mb_strtolower(trim($careerName), 'UTF-8');
        if ($c === '') {
            return [];
        }

        $map = [
            'cntt - phần cứng / mạng' => ['an ninh mạng', 'an toàn thông tin', 'bảo mật', '(siem)', 'quản trị mạng', 'tường lửa', 'it helpdesk', 'hệ thống mạng', 'phần cứng'],
            'cntt - phần mềm' => ['lập trình', 'developer', 'fullstack', 'backend', 'frontend', 'php', 'laravel', 'java', 'nodejs', 'javascript', 'vue.js', 'vuejs', 'react', 'python', 'tester', 'qa engineer'],
            'kế toán / kiểm toán' => ['kế toán', 'kiểm toán', 'misa', 'thuế', 'báo cáo tài chính'],
            'tài chính / đầu tư' => ['tài chính', 'đầu tư', 'kế toán', 'thẩm định', 'tín dụng'],
            'ngân hàng / chứng khoán' => ['ngân hàng', 'quan hệ khách hàng', 'tín dụng', 'thẩm định', 'chứng khoán'],
            'tiếp thị' => ['marketing', 'digital marketing', 'seo', 'google ads', 'facebook ads', 'content marketing', 'tiếp thị', 'fanpage'],
            'quảng cáo / khuyến mãi / đối ngoại' => ['marketing', 'quảng cáo', 'seo', 'content marketing', 'google ads', 'facebook ads', 'truyền thông'],
            'bán hàng / kinh doanh' => ['kinh doanh', 'sales', 'bán hàng', 'b2b', 'telesales', 'crm', 'chốt hợp đồng'],
            'dịch vụ khách hàng' => ['chăm sóc khách hàng', 'cskh', 'dịch vụ khách hàng', 'quan hệ khách hàng', 'tư vấn khách hàng'],
            'nhân sự' => ['nhân sự', 'tuyển dụng', 'hrbp', 'c&b', 'luật lao động', 'đào tạo nhân sự'],
            'nghệ thuật / thiết kế / giải trí' => ['ui/ux', 'designer', 'thiết kế', 'figma', 'photoshop', 'illustrator', 'đồ họa'],
            'xây dựng' => ['xây dựng', 'revit', 'giám sát thi công', 'bóc tách khối lượng', 'kết cấu', 'công trình'],
            'kiến trúc' => ['kiến trúc', 'autocad', 'revit', 'thiết kế kiến trúc', 'nội thất'],
            'kỹ thuật ứng dụng / cơ khí' => ['cơ khí', 'tự động hóa', 'solidworks', 'autocad', 'plc siemens', 'bảo trì dây chuyền'],
            'xuất nhập khẩu / ngoại thương' => ['xuất nhập khẩu', 'logistics', 'hải quan', 'vnaccs', 'incoterms', 'vận tải'],
            'vận chuyển / giao thông / kho bãi' => ['logistics', 'kho bãi', 'vận tải', 'chuỗi cung ứng', 'xuất nhập khẩu'],
            'dược / sinh học' => ['dược sĩ', 'nhà thuốc', 'dược lý', 'gpp', 'gsp', 'trình dược'],
            'chăm sóc sức khoẻ / y tế' => ['y tế', 'dược sĩ', 'điều dưỡng', 'bác sĩ', 'chăm sóc bệnh nhân', 'lâm sàng'],
            'điều dưỡng' => ['điều dưỡng', 'chăm sóc bệnh nhân', 'bệnh viện', 'y tế'],
            'quản lý chất lượng (qa / qc)' => ['qa engineer', 'qc engineer', 'tester', 'kiểm thử phần mềm', 'quản lý chất lượng', 'test case'],
            'pháp lý / luật' => ['pháp lý', 'luật sư', 'pháp chế', 'tư vấn pháp luật'],
        ];

        foreach ($map as $key => $terms) {
            if ($c === $key || str_contains($c, $key) || str_contains($key, $c)) {
                return $terms;
            }
        }

        // Mặc định tách cụm từ theo dấu / trong tên ngành
        $parts = preg_split('/[\/,-]+/u', $c);
        return array_values(array_filter(array_map('trim', $parts), fn($p) => mb_strlen($p, 'UTF-8') >= 2));
    }

    /**
     * Nhà tuyển dụng gửi Lời mời ứng tuyển trực tiếp cho Ứng viên từ Kho CV
     */
    public function inviteCandidate(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'employer') {
            return response()->json(['status' => false, 'message' => 'Chỉ Nhà tuyển dụng mới có thể gửi lời mời.'], 403);
        }

        $request->validate([
            'candidate_id' => 'required|exists:users,id',
            'job_id' => 'required|exists:jobs,id',
            'resume_id' => 'nullable|integer',
            'note' => 'nullable|string|max:1000',
        ]);

        $job = Job::where('id', $request->job_id)->where('user_id', Auth::id())->first();
        if (!$job) {
            return response()->json(['status' => false, 'message' => 'Vị trí tuyển dụng không hợp lệ.'], 422);
        }

        $candidateId = (int) $request->candidate_id;
        $companyName = Auth::user()->company_name ?: (Auth::user()->fullname ?: 'Nhà tuyển dụng');
        $jobUrl = route('jobDetail', $job->id);

        $customNote = trim((string) $request->note);
        $chatMessage = "Xin chào! {$companyName} đã ấn tượng với CV của bạn trên Kho hồ sơ TopWork và trân trọng mời bạn ứng tuyển vị trí: \"{$job->title}\"."
            . ($customNote ? "\nLời nhắn từ HR: {$customNote}" : '')
            . "\nXem chi tiết & nộp hồ sơ tại: {$jobUrl}";

        // 1. Tạo cuộc hội thoại & gửi tin nhắn trực tiếp
        $conversation = Conversation::firstOrCreate(
            [
                'job_id' => $job->id,
                'user_id' => $candidateId,
                'employer_id' => Auth::id(),
            ],
            ['last_message_at' => now()]
        );

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => Auth::id(),
            'receiver_id' => $candidateId,
            'message' => $chatMessage,
            'is_read' => false,
        ]);
        $conversation->update(['last_message_at' => now()]);

        // 2. Lưu bản ghi chính thức vào bảng `job_invitations` (chuẩn 3NF)
        $resumeId = $request->filled('resume_id')
            ? (int) $request->resume_id
            : optional(Resume::where('user_id', $candidateId)->orderBy('is_default', 'DESC')->first())->id;

        $invitation = \App\Models\JobInvitation::create([
            'employer_id' => Auth::id(),
            'candidate_id' => $candidateId,
            'job_id' => $job->id,
            'resume_id' => $resumeId,
            'conversation_id' => $conversation->id,
            'hr_note' => $customNote ?: null,
            'read_at' => null,
        ]);

        // 3. Gửi thông báo realtime cho ứng viên ở chuông thông báo
        DB::table('notifications')->insert([
            'id' => (string) Str::uuid(),
            'type' => 'job_invitation',
            'notifiable_type' => User::class,
            'notifiable_id' => $candidateId,
            'data' => json_encode([
                'invitation_id' => $invitation->id,
                'employer_id' => Auth::id(),
                'company_name' => $companyName,
                'employer_image' => Auth::user()->image,
                'job_id' => $job->id,
                'job_title' => $job->title,
                'resume_id' => $resumeId,
                'hr_note' => $customNote,
                'conversation_id' => $conversation->id,
                'message' => "{$companyName} đã xem hồ sơ và mời bạn ứng tuyển vị trí: {$job->title}.",
            ], JSON_UNESCAPED_UNICODE),
            'read_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Đã gửi lời mời ứng tuyển & lưu vào danh sách CV đã mời!',
        ]);
    }

    /**
     * Quản lý danh sách các CV / Ứng viên mà Nhà tuyển dụng đã gửi lời mời ứng tuyển
     */
    public function invitedCandidates(Request $request)
    {
        if (!Auth::check() || !in_array(Auth::user()->role, ['employer', 'admin'], true)) {
            return redirect()->route('home');
        }

        $employerId = (int) Auth::id();
        $employerJobs = Job::where('user_id', $employerId)->orderBy('created_at', 'DESC')->get();

        // Lấy tất cả lời mời ứng tuyển của Nhà tuyển dụng này trực tiếp từ bảng `job_invitations`
        $allInvites = \App\Models\JobInvitation::where('employer_id', $employerId)
            ->with(['candidate', 'resume', 'job'])
            ->orderBy('created_at', 'DESC')
            ->get();

        $candidateIds = $allInvites->pluck('candidate_id')->map(fn($v) => (int) $v)->unique()->toArray();
        $defaultResumesMap = Resume::whereIn('user_id', $candidateIds)
            ->orderBy('is_default', 'DESC')
            ->orderBy('updated_at', 'DESC')
            ->get()
            ->groupBy('user_id');

        // Đối chiếu bảng job_applications để biết ứng viên đã nộp đơn sau khi được mời chưa
        $appliedPairs = JobApplication::where('employer_id', $employerId)
            ->whereIn('user_id', $candidateIds)
            ->get(['id', 'user_id', 'job_id'])
            ->keyBy(fn($a) => $a->user_id . '_' . $a->job_id);

        $enriched = $allInvites->map(function ($inv) use ($defaultResumesMap, $appliedPairs) {
            $candId = (int) $inv->candidate_id;
            $jobId = (int) ($inv->job_id ?? 0);
            $candResume = $inv->resume ?: (isset($defaultResumesMap[$candId]) ? $defaultResumesMap[$candId]->first() : null);

            $appliedApp = $appliedPairs[$candId . '_' . $jobId] ?? null;
            if ($appliedApp) {
                $inviteStatus = 'applied'; // Đã nộp CV ứng tuyển
            } elseif (!empty($inv->read_at)) {
                $inviteStatus = 'seen'; // Ứng viên đã xem lời mời
            } else {
                $inviteStatus = 'sent'; // Đã gửi, chờ ứng viên xem
            }

            return (object) [
                'id' => $inv->id,
                'candidate_id' => $candId,
                'candidate' => $inv->candidate,
                'resume' => $candResume,
                'job_id' => $jobId,
                'job_title' => $inv->job->title ?? 'Vị trí tuyển dụng',
                'hr_note' => $inv->hr_note ?? '',
                'conversation_id' => $inv->conversation_id,
                'invite_status' => $inviteStatus,
                'application_id' => $appliedApp->id ?? null,
                'read_at' => $inv->read_at,
                'created_at' => $inv->created_at,
            ];
        });

        // Lọc theo công việc nếu chọn
        if ($request->filled('job_id')) {
            $filterJobId = (int) $request->job_id;
            $enriched = $enriched->filter(fn($item) => $item->job_id === $filterJobId)->values();
        }

        $tabCounts = [
            'all' => $enriched->count(),
            'sent' => $enriched->where('invite_status', 'sent')->count(),
            'seen' => $enriched->where('invite_status', 'seen')->count(),
            'applied' => $enriched->where('invite_status', 'applied')->count(),
        ];

        $filterStatus = $request->input('status', 'all');
        if (in_array($filterStatus, ['sent', 'seen', 'applied'], true)) {
            $enriched = $enriched->where('invite_status', $filterStatus)->values();
        }

        // Tìm kiếm theo tên / email ứng viên
        if ($request->filled('keyword')) {
            $kw = mb_strtolower(trim($request->keyword));
            $enriched = $enriched->filter(function ($item) use ($kw) {
                $name = mb_strtolower($item->resume->fullname ?? ($item->candidate->fullname ?? ''));
                $email = mb_strtolower($item->candidate->email ?? '');
                $title = mb_strtolower($item->resume->candidate_title ?? '');
                return str_contains($name, $kw) || str_contains($email, $kw) || str_contains($title, $kw);
            })->values();
        }

        $totalKhoCv = Resume::join('users', 'resumes.user_id', '=', 'users.id')
            ->where('users.role', 'user')
            ->where('users.status', 1)
            ->where('users.is_open_to_work', 1)
            ->count();

        return view('front.account.employer.invited-candidates', [
            'invitations' => $enriched,
            'employerJobs' => $employerJobs,
            'tabCounts' => $tabCounts,
            'filterStatus' => $filterStatus,
            'totalKhoCv' => $totalKhoCv,
        ]);
    }

    /**
     * Quản lý Tất cả Lịch hẹn Phỏng vấn & Kết quả Tuyển dụng (Chờ phỏng vấn / Đã đạt / Không đạt)
     */
    public function employerInterviews(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'employer') {
            return redirect()->route('account.profile');
        }

        $employerId = Auth::id();
        $employerJobs = Job::where('user_id', $employerId)->orderBy('created_at', 'DESC')->get();

        $baseQuery = JobApplication::where('employer_id', $employerId);
        if ($request->filled('job_id')) {
            $baseQuery->where('job_id', (int) $request->job_id);
        }

        // Thống kê tổng quan cho 4 thẻ KPI & các Tab (truy vấn trên bảng `interviews`)
        $waitingInterviewCount = (clone $baseQuery)->where('status', '2')->count();
        $todayInterviewCount = (clone $baseQuery)
            ->where('status', '2')
            ->whereHas('interview', function ($iq) {
                $iq->whereNotNull('interview_date')->whereDate('interview_date', Carbon::today());
            })
            ->count();
        $passedCount = (clone $baseQuery)->where('status', '3')->count();
        $failedCount = (clone $baseQuery)->where('status', '4')->count();
        $allScheduledOrDecidedCount = (clone $baseQuery)
            ->where(function ($q) {
                $q->whereIn('status', ['2', '3', '4'])
                    ->orWhereHas('interview', fn($iq) => $iq->whereNotNull('interview_date'));
            })
            ->count();

        $tab = $request->input('tab', 'waiting');
        $selectedRound = $request->input('round', '');
        // Chỉ JOIN với vòng phỏng vấn mới nhất (MAX round_number) để tránh nhân bản dòng khi ứng viên phỏng vấn nhiều vòng
        $latestRoundsSub = DB::table('interviews')
            ->select('job_application_id', DB::raw('MAX(round_number) as max_round'))
            ->groupBy('job_application_id');

        $query = (clone $baseQuery)
            ->leftJoinSub($latestRoundsSub, 'latest_iv', function ($join) {
                $join->on('latest_iv.job_application_id', '=', 'job_applications.id');
            })
            ->leftJoin('interviews', function ($join) {
                $join->on('interviews.job_application_id', '=', 'latest_iv.job_application_id')
                    ->on('interviews.round_number', '=', 'latest_iv.max_round');
            })
            ->select('job_applications.*')
            ->with(['user', 'job', 'resume', 'interview', 'interviews', 'emailLogs']);

        if ($tab === 'waiting') {
            $query->where('job_applications.status', '2');
        } elseif ($tab === 'today') {
            $query->where('job_applications.status', '2')
                ->whereNotNull('interviews.interview_date')
                ->whereDate('interviews.interview_date', Carbon::today());
        } elseif ($tab === 'passed') {
            $query->where('job_applications.status', '3');
        } elseif ($tab === 'failed') {
            $query->where('job_applications.status', '4');
        } else {
            // tab = all: tất cả hồ sơ có lịch phỏng vấn hoặc đã có kết quả
            $query->where(function ($q) {
                $q->whereIn('job_applications.status', ['2', '3', '4'])
                    ->orWhereNotNull('interviews.interview_date');
            });
        }

        if ($request->filled('interview_type') && in_array($request->interview_type, ['online', 'offline'], true)) {
            $query->where('interviews.interview_type', $request->interview_type);
        }

        if ($request->filled('keyword')) {
            $kw = trim($request->keyword);
            $query->whereHas('user', function ($uq) use ($kw) {
                $uq->where('fullname', 'like', "%{$kw}%")
                    ->orWhere('email', 'like', "%{$kw}%")
                    ->orWhere('mobile', 'like', "%{$kw}%");
            });
        }

        // Đếm số hồ sơ theo từng vòng (Vòng 1, Vòng 2, Vòng 3+) trên bộ lọc hiện tại
        $round1Count = (clone $query)->whereRaw('COALESCE(interviews.round_number, 1) = 1')->count();
        $round2Count = (clone $query)->whereRaw('COALESCE(interviews.round_number, 1) = 2')->count();
        $round3PlusCount = (clone $query)->whereRaw('COALESCE(interviews.round_number, 1) >= 3')->count();

        if ($selectedRound === '1') {
            $query->whereRaw('COALESCE(interviews.round_number, 1) = 1');
        } elseif ($selectedRound === '2') {
            $query->whereRaw('COALESCE(interviews.round_number, 1) = 2');
        } elseif ($selectedRound === '3') {
            $query->whereRaw('COALESCE(interviews.round_number, 1) >= 3');
        }

        // Sắp xếp rõ ràng theo Vòng phỏng vấn (Vòng 1 -> Vòng 2 -> Vòng 3+), sau đó theo giờ phỏng vấn gần nhất
        $interviews = $query
            ->orderByRaw('COALESCE(interviews.round_number, 1) ASC')
            ->orderByRaw('interviews.interview_date IS NULL, interviews.interview_date ASC')
            ->orderBy('job_applications.updated_at', 'DESC')
            ->paginate(12)
            ->withQueryString();

        return view('front.account.employer.interviews', compact(
            'interviews',
            'employerJobs',
            'tab',
            'selectedRound',
            'round1Count',
            'round2Count',
            'round3PlusCount',
            'waitingInterviewCount',
            'todayInterviewCount',
            'passedCount',
            'failedCount',
            'allScheduledOrDecidedCount'
        ));
    }

    /**
     * Thu hồi / Xóa lời mời ứng tuyển đã gửi (trên bảng `job_invitations`)
     */
    public function revokeInvitation($id)
    {
        $inv = \App\Models\JobInvitation::where('id', $id)
            ->where('employer_id', Auth::id())
            ->first();

        if ($inv) {
            $invId = (int) $inv->id;
            $candId = (int) $inv->candidate_id;
            $inv->delete();

            // Dọn luôn thông báo tương ứng nếu còn
            try {
                $notifs = DB::table('notifications')
                    ->where('type', 'job_invitation')
                    ->where('notifiable_id', $candId)
                    ->get(['id', 'data']);
                foreach ($notifs as $n) {
                    $d = json_decode($n->data, true) ?: [];
                    if ((int) ($d['invitation_id'] ?? 0) === $invId) {
                        DB::table('notifications')->where('id', $n->id)->delete();
                    }
                }
            } catch (\Throwable $e) {}

            return redirect()->back()->with('toastr', ['success' => 'Đã thu hồi lời mời ứng tuyển.']);
        }

        return redirect()->back()->with('toastr', ['error' => 'Không tìm thấy lời mời cần thu hồi.']);
    }

    /**
     * Xóa thông báo hệ thống (lời mời ứng tuyển, lượt xem hồ sơ, tin mới công ty theo dõi)
     */
    public function destroySystemNotification($id)
    {
        DB::table('notifications')
            ->where('id', $id)
            ->where('notifiable_type', User::class)
            ->where('notifiable_id', Auth::id())
            ->delete();

        return redirect()->back()->with('toastr', ['success' => 'Đã xóa thông báo.']);
    }

    /**
     * Trang "Nhà tuyển dụng đã xem hồ sơ bạn" dành cho Ứng viên (đọc từ `profile_views` & `job_invitations`)
     */
    public function profileViews(Request $request)
    {
        $userId = Auth::id();

        // Đánh dấu đã đọc lời mời & thông báo liên quan
        \App\Models\JobInvitation::where('candidate_id', $userId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        DB::table('notifications')
            ->where('notifiable_type', User::class)
            ->where('notifiable_id', $userId)
            ->whereIn('type', ['profile_view', 'job_invitation'])
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $views = \App\Models\ProfileView::where('user_id', $userId)
            ->with(['employer', 'resume'])
            ->orderBy('viewed_at', 'DESC')
            ->get()
            ->map(function ($v) {
                $compName = $v->employer?->company_name ?: ($v->employer?->fullname ?: 'Nhà tuyển dụng');
                $cvTitle = $v->resume?->title ?: 'CV Online';
                $ts = $v->viewed_at ?: $v->created_at;
                return (object) [
                    'type' => 'profile_view',
                    'created_at' => $ts,
                    'sort_ts' => $ts ? Carbon::parse($ts)->timestamp : 0,
                    'data' => json_encode([
                        'employer_id' => $v->employer_id,
                        'company_name' => $compName,
                        'employer_image' => $v->employer?->image,
                        'resume_id' => $v->resume_id,
                        'resume_title' => $cvTitle,
                        'message' => "{$compName} vừa ghé xem hồ sơ CV \"{$cvTitle}\" của bạn.",
                    ], JSON_UNESCAPED_UNICODE),
                ];
            });

        $invites = \App\Models\JobInvitation::where('candidate_id', $userId)
            ->with(['employer', 'job'])
            ->orderBy('created_at', 'DESC')
            ->get()
            ->map(function ($inv) {
                $compName = $inv->employer?->company_name ?: ($inv->employer?->fullname ?: 'Nhà tuyển dụng');
                $jobTitle = $inv->job?->title ?: 'Vị trí tuyển dụng';
                return (object) [
                    'type' => 'job_invitation',
                    'created_at' => $inv->created_at,
                    'sort_ts' => $inv->created_at ? Carbon::parse($inv->created_at)->timestamp : 0,
                    'data' => json_encode([
                        'employer_id' => $inv->employer_id,
                        'company_name' => $compName,
                        'employer_image' => $inv->employer?->image,
                        'job_id' => $inv->job_id,
                        'job_title' => $jobTitle,
                        'hr_note' => $inv->hr_note,
                        'conversation_id' => $inv->conversation_id,
                        'message' => "{$compName} đã xem hồ sơ và mời bạn ứng tuyển vị trí: {$jobTitle}.",
                    ], JSON_UNESCAPED_UNICODE),
                ];
            });

        $merged = $views->concat($invites)->sortByDesc('sort_ts')->values();

        $perPage = 10;
        $currentPage = \Illuminate\Pagination\Paginator::resolveCurrentPage('page');
        $pagedItems = $merged->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $profileViews = new \Illuminate\Pagination\LengthAwarePaginator(
            $pagedItems,
            $merged->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $employerIds = $pagedItems->map(function ($item) {
            $d = json_decode($item->data, true) ?: [];
            return (int) ($d['employer_id'] ?? 0);
        })->filter()->unique()->values()->all();

        $employersMap = User::whereIn('id', $employerIds)
            ->withCount(['jobs' => fn($q) => $q->where('status', 1)])
            ->get()
            ->keyBy('id');

        return view('front.account.profile-views', [
            'profileViews' => $profileViews,
            'employersMap' => $employersMap,
        ]);
    }

    /**
     * Bảng Tổng quan Chiến dịch Tuyển dụng cho Nhà tuyển dụng (Employer Dashboard)
     */
    public function employerDashboard(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'employer') {
            return redirect()->route('account.profile');
        }

        $employerId = Auth::id();

        $totalJobs = Job::where('user_id', $employerId)->count();
        $activeJobs = Job::where('user_id', $employerId)->where('status', 1)->count();
        $pendingJobs = Job::where('user_id', $employerId)->where('status', 0)->count();

        $allApplications = JobApplication::where('employer_id', $employerId);
        $totalApplications = (clone $allApplications)->count();
        $unviewedApplications = (clone $allApplications)->whereNull('viewed_at')->count();
        $interviewCount = (clone $allApplications)->where('status', '2')->count();
        $hiredCount = (clone $allApplications)->where('status', '3')->count();
        $rejectedCount = (clone $allApplications)->where('status', '4')->count();

        $latestUpcomingSub = DB::table('interviews')
            ->select('job_application_id', DB::raw('MAX(round_number) as max_round'))
            ->groupBy('job_application_id');

        $upcomingInterviews = JobApplication::where('job_applications.employer_id', $employerId)
            ->where('job_applications.status', '2')
            ->joinSub($latestUpcomingSub, 'latest_iv', function ($join) {
                $join->on('latest_iv.job_application_id', '=', 'job_applications.id');
            })
            ->join('interviews', function ($join) {
                $join->on('interviews.job_application_id', '=', 'latest_iv.job_application_id')
                    ->on('interviews.round_number', '=', 'latest_iv.max_round');
            })
            ->whereNotNull('interviews.interview_date')
            ->where('interviews.interview_date', '>=', now()->subHours(2))
            ->select('job_applications.*')
            ->with(['user', 'job', 'interview', 'interviews'])
            ->orderBy('interviews.interview_date', 'ASC')
            ->take(5)
            ->get();

        $recentApplications = JobApplication::where('employer_id', $employerId)
            ->with(['user', 'job'])
            ->orderBy('created_at', 'DESC')
            ->take(6)
            ->get();

        // Biểu đồ lượng CV ứng tuyển theo khoảng thời gian người dùng chọn
        $chartRange = (string) $request->input('range', '7d');
        $allowedRanges = ['7d', '14d', '30d', 'month', '6m', '12m', 'custom'];
        if (!in_array($chartRange, $allowedRanges, true)) {
            $chartRange = '7d';
        }

        $today = Carbon::today();
        $groupByMonth = false;
        $chartRangeTitle = '7 ngày gần nhất';

        if ($chartRange === '14d') {
            $startDate = $today->copy()->subDays(13)->startOfDay();
            $endDate = $today->copy()->endOfDay();
            $chartRangeTitle = '14 ngày gần nhất';
        } elseif ($chartRange === '30d') {
            $startDate = $today->copy()->subDays(29)->startOfDay();
            $endDate = $today->copy()->endOfDay();
            $chartRangeTitle = '30 ngày gần nhất';
        } elseif ($chartRange === 'month') {
            $startDate = $today->copy()->startOfMonth()->startOfDay();
            $endDate = $today->copy()->endOfDay();
            $chartRangeTitle = 'Tháng ' . $today->format('m/Y');
        } elseif ($chartRange === '6m') {
            $startDate = $today->copy()->subMonths(5)->startOfMonth()->startOfDay();
            $endDate = $today->copy()->endOfDay();
            $groupByMonth = true;
            $chartRangeTitle = '6 tháng gần nhất';
        } elseif ($chartRange === '12m') {
            $startDate = $today->copy()->subMonths(11)->startOfMonth()->startOfDay();
            $endDate = $today->copy()->endOfDay();
            $groupByMonth = true;
            $chartRangeTitle = '12 tháng gần nhất';
        } elseif ($chartRange === 'custom') {
            try {
                $startDate = $request->filled('from_date')
                    ? Carbon::parse($request->input('from_date'))->startOfDay()
                    : $today->copy()->subDays(6)->startOfDay();
            } catch (\Throwable $e) {
                $startDate = $today->copy()->subDays(6)->startOfDay();
            }
            try {
                $endDate = $request->filled('to_date')
                    ? Carbon::parse($request->input('to_date'))->endOfDay()
                    : $today->copy()->endOfDay();
            } catch (\Throwable $e) {
                $endDate = $today->copy()->endOfDay();
            }

            if ($startDate->gt($endDate)) {
                $tmp = $startDate->copy();
                $startDate = $endDate->copy()->startOfDay();
                $endDate = $tmp->endOfDay();
            }

            $diffDays = $startDate->diffInDays($endDate) + 1;
            if ($diffDays > 31) {
                $groupByMonth = true;
            }
            $chartRangeTitle = $startDate->format('d/m/Y') . ' – ' . $endDate->format('d/m/Y');
        } else {
            $startDate = $today->copy()->subDays(6)->startOfDay();
            $endDate = $today->copy()->endOfDay();
            $chartRangeTitle = '7 ngày gần nhất';
        }

        $dailyChart = [];
        $chartPeriodTotal = 0;

        if ($groupByMonth) {
            $rawMonthly = JobApplication::where('employer_id', $employerId)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as m, COUNT(*) as total")
                ->groupBy('m')
                ->pluck('total', 'm')
                ->toArray();

            $cursor = $startDate->copy()->startOfMonth();
            $endMonth = $endDate->copy()->startOfMonth();
            while ($cursor->lte($endMonth)) {
                $key = $cursor->format('Y-m');
                $cnt = (int) ($rawMonthly[$key] ?? 0);
                $chartPeriodTotal += $cnt;
                $dailyChart[] = [
                    'label' => 'T' . $cursor->format('n/y'),
                    'full_label' => 'Tháng ' . $cursor->format('m/Y'),
                    'count' => $cnt,
                ];
                $cursor->addMonth();
            }
        } else {
            $rawDaily = JobApplication::where('employer_id', $employerId)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->selectRaw('DATE(created_at) as d, COUNT(*) as total')
                ->groupBy('d')
                ->pluck('total', 'd')
                ->toArray();

            $cursor = $startDate->copy()->startOfDay();
            $endDay = $endDate->copy()->startOfDay();
            while ($cursor->lte($endDay)) {
                $key = $cursor->format('Y-m-d');
                $cnt = (int) ($rawDaily[$key] ?? 0);
                $chartPeriodTotal += $cnt;
                $dailyChart[] = [
                    'label' => $cursor->format('d/m'),
                    'full_label' => $cursor->format('d/m/Y'),
                    'count' => $cnt,
                ];
                $cursor->addDay();
            }
        }

        $chartFromDate = $startDate->format('Y-m-d');
        $chartToDate = $endDate->format('Y-m-d');

        return view('front.account.employer.dashboard', compact(
            'totalJobs',
            'activeJobs',
            'pendingJobs',
            'totalApplications',
            'unviewedApplications',
            'interviewCount',
            'hiredCount',
            'rejectedCount',
            'upcomingInterviews',
            'recentApplications',
            'dailyChart',
            'chartRange',
            'chartRangeTitle',
            'chartPeriodTotal',
            'chartFromDate',
            'chartToDate'
        ));
    }

    /**
     * Helper áp dụng bộ lọc đa tầng ATS (Phòng ban, Ngành nghề, Vị trí, Loại CV, Từ khóa)
     */
    private function applyAtsCandidateFilters($query, Request $request, bool $includeKeywordAndCvFilter = true): void
    {
        if ($request->filled('department')) {
            $dept = trim((string) $request->department);
            if ($dept === '__unassigned__') {
                $query->whereHas('job', function ($jq) {
                    $jq->whereNull('department')->orWhere('department', '');
                });
            } else {
                $query->whereHas('job', function ($jq) use ($dept) {
                    $jq->where('department', $dept);
                });
            }
        }

        if ($request->filled('career_id')) {
            $careerId = (int) $request->career_id;
            $query->whereHas('job', function ($jq) use ($careerId) {
                $jq->where('career_id', $careerId);
            });
        }

        if ($request->filled('job_id')) {
            $query->where('job_id', (int) $request->job_id);
        }

        if (!$includeKeywordAndCvFilter) {
            return;
        }

        if ($request->filled('cv_filter')) {
            $cf = (string) $request->cv_filter;
            if ($cf === 'unviewed') {
                $query->whereNull('viewed_at');
            } elseif ($cf === 'online') {
                $query->where(function ($q) {
                    $q->where('cv_type', 'online')
                        ->orWhereNotNull('resume_id')
                        ->orWhere('cv_path', 'like', 'online:%');
                });
            } elseif ($cf === 'upload') {
                $query->where(function ($q) {
                    $q->where(function ($sq) {
                        $sq->whereNull('cv_type')->orWhere('cv_type', 'upload');
                    })
                        ->whereNull('resume_id')
                        ->where('cv_path', 'not like', 'online:%')
                        ->where('cv_path', '!=', 'quick:no_cv');
                });
            } elseif ($cf === 'quick') {
                $query->where(function ($q) {
                    $q->where('cv_type', 'quick')->orWhere('cv_path', 'quick:no_cv');
                });
            } elseif ($cf === 'has_note') {
                $query->whereNotNull('hr_note')->where('hr_note', '!=', '');
            }
        }

        if ($request->filled('keyword')) {
            $kw = trim((string) $request->keyword);
            $query->where(function ($outer) use ($kw) {
                $outer->where('hr_note', 'like', "%{$kw}%")
                    ->orWhereHas('user', function ($uq) use ($kw) {
                        $uq->where('fullname', 'like', "%{$kw}%")
                            ->orWhere('email', 'like', "%{$kw}%")
                            ->orWhere('mobile', 'like', "%{$kw}%");
                    });
            });
        }
    }

    /**
     * Quản lý CV Ứng viên tập trung (ATS) cho Nhà tuyển dụng — lọc đa tầng Phòng ban / Ngành nghề / Chiến dịch
     */
    public function employerCandidates(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'employer') {
            return redirect()->route('account.profile');
        }

        $employerId = Auth::id();
        $employerJobs = Job::where('user_id', $employerId)
            ->with('career')
            ->withCount('applications')
            ->orderBy('created_at', 'DESC')
            ->get();

        // Thống kê theo Phòng ban / Bộ phận (số tin & tổng số CV)
        $departments = $employerJobs
            ->groupBy(function ($j) {
                $d = trim((string) ($j->department ?? ''));
                return $d !== '' ? $d : '__unassigned__';
            })
            ->map(function ($grp, $key) {
                return [
                    'key' => $key,
                    'label' => $key === '__unassigned__' ? 'Chưa phân phòng ban' : $key,
                    'jobs_count' => $grp->count(),
                    'apps_count' => (int) $grp->sum('applications_count'),
                ];
            })
            ->sortByDesc('apps_count')
            ->values();

        // Thống kê theo Ngành nghề chuyên môn
        $employerCareers = $employerJobs
            ->filter(fn($j) => $j->career !== null)
            ->groupBy('career_id')
            ->map(function ($grp) {
                $first = $grp->first();
                return [
                    'id' => $first->career_id,
                    'name' => $first->career->name,
                    'jobs_count' => $grp->count(),
                    'apps_count' => (int) $grp->sum('applications_count'),
                ];
            })
            ->sortBy('name')
            ->values();

        // Lọc danh sách tin hiển thị trong dropdown Vị trí theo Phòng ban & Ngành nghề đang chọn
        $dropdownJobs = $employerJobs->filter(function ($j) use ($request) {
            if ($request->filled('department')) {
                $dept = trim((string) $request->department);
                $jDept = trim((string) ($j->department ?? ''));
                if ($dept === '__unassigned__' && $jDept !== '') {
                    return false;
                }
                if ($dept !== '__unassigned__' && $jDept !== $dept) {
                    return false;
                }
            }
            if ($request->filled('career_id') && (int) $j->career_id !== (int) $request->career_id) {
                return false;
            }
            return true;
        });

        $groupedDropdownJobs = $dropdownJobs->groupBy(function ($j) {
            $d = trim((string) ($j->department ?? ''));
            return $d !== '' ? $d : 'Chưa phân phòng ban';
        });

        $totalEmployerApps = (int) $employerJobs->sum('applications_count');

        $baseQuery = JobApplication::where('employer_id', $employerId);
        $this->applyAtsCandidateFilters($baseQuery, $request, true);

        $statusCounts = [
            'all' => (clone $baseQuery)->count(),
            '0' => (clone $baseQuery)->where('status', '0')->count(),
            '1' => (clone $baseQuery)->where('status', '1')->count(),
            '2' => (clone $baseQuery)->where('status', '2')->count(),
            '3' => (clone $baseQuery)->where('status', '3')->count(),
            '4' => (clone $baseQuery)->where('status', '4')->count(),
        ];

        $query = clone $baseQuery;
        $query->with(['user', 'job.career', 'resume']);

        $currentStatus = $request->input('status', 'all');
        if ($currentStatus !== 'all' && in_array((string) $currentStatus, ['0', '1', '2', '3', '4'], true)) {
            $query->where('status', (string) $currentStatus);
        }

        $sort = $request->input('sort', 'latest');
        if ($sort === 'ai_match') {
            $query->orderByRaw('ai_match_score IS NULL, ai_match_score DESC')->orderBy('created_at', 'DESC');
        } else {
            $query->orderBy('created_at', 'DESC');
        }

        $applications = $query->paginate(12)->withQueryString();

        // Chỉ tự động tính điểm AI Match nếu hồ sơ có đính kèm CV thực tế (không chấm cho ứng tuyển nhanh không CV)
        $gemini = app(\App\Services\GeminiService::class);
        foreach ($applications as $app) {
            $isQuickNoCv = ($app->cv_type === 'quick' || $app->cv_path === 'quick:no_cv');
            if (!$isQuickNoCv && $app->ai_match_score === null && $app->job && $app->resume) {
                $matchData = $gemini->matchScore($app->job, $app->resume);
                $app->ai_match_score = $matchData['score'] ?? 70;
                $app->ai_match_data = $matchData;
                $app->save();
            }
        }

        return view('front.account.employer.candidates', compact(
            'applications',
            'employerJobs',
            'dropdownJobs',
            'groupedDropdownJobs',
            'departments',
            'employerCareers',
            'totalEmployerApps',
            'statusCounts',
            'currentStatus',
            'sort'
        ));
    }

    /**
     * Lưu nhanh Ghi chú đánh giá nội bộ HR cho từng hồ sơ ứng tuyển (AJAX)
     */
    public function saveApplicationHrNote(Request $request, $id)
    {
        if (!Auth::check() || Auth::user()->role !== 'employer') {
            return response()->json([
                'status' => false,
                'message' => 'Bạn không có quyền thực hiện thao tác này.',
            ], 403);
        }

        $request->validate([
            'hr_note' => 'nullable|string|max:2000',
        ]);

        $app = JobApplication::where('id', (int) $id)
            ->where('employer_id', Auth::id())
            ->first();

        if (!$app) {
            return response()->json([
                'status' => false,
                'message' => 'Không tìm thấy hồ sơ ứng tuyển.',
            ], 404);
        }

        $note = trim((string) $request->input('hr_note', ''));
        $app->hr_note = $note !== '' ? $note : null;
        $app->save();

        return response()->json([
            'status' => true,
            'hr_note' => $app->hr_note,
            'message' => $app->hr_note
                ? 'Đã lưu ghi chú nội bộ HR!'
                : 'Đã xóa ghi chú nội bộ HR.',
        ]);
    }

    /**
     * Chấm điểm lại độ tương thích CV & JD trực tiếp bằng Google Gemini AI (AJAX)
     */
    public function rescoreApplicationAi(Request $request, $id, \App\Services\GeminiService $gemini)
    {
        if (!Auth::check() || Auth::user()->role !== 'employer') {
            return response()->json(['status' => false, 'message' => 'Không có quyền truy cập.'], 403);
        }

        $app = JobApplication::where('id', (int) $id)
            ->where('employer_id', Auth::id())
            ->with(['job.career', 'resume', 'user'])
            ->first();

        if (!$app || !$app->job) {
            return response()->json(['status' => false, 'message' => 'Không tìm thấy hồ sơ hoặc tin tuyển dụng.'], 404);
        }

        $isQuickNoCv = ($app->cv_type === 'quick' || $app->cv_path === 'quick:no_cv');
        if ($isQuickNoCv || !$app->resume) {
            return response()->json([
                'status' => false,
                'message' => 'Hồ sơ này nộp theo dạng ứng tuyển nhanh / chưa đính kèm CV Online nên hệ thống không chấm điểm AI Match.',
            ], 422);
        }

        $matchData = $gemini->matchScore($app->job, $app->resume, true);
        $app->ai_match_score = $matchData['score'] ?? 70;
        $app->ai_match_data = $matchData;
        $app->save();

        return response()->json([
            'status' => true,
            'score' => $app->ai_match_score,
            'data' => $matchData,
            'source' => $matchData['source'] ?? 'heuristic',
            'message' => ($matchData['source'] ?? '') === 'gemini'
                ? 'Google Gemini AI vừa phân tích và chấm điểm lại hồ sơ thành công!'
                : 'Đã chấm điểm lại bằng bộ đánh giá dự phòng.',
        ]);
    }

    /**
     * Xuất toàn bộ (hoặc theo bộ lọc đa tầng Phòng ban / Ngành nghề / Vị trí) danh sách CV ra Excel (.csv UTF-8)
     */
    public function exportAllCandidatesCsv(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'employer') {
            abort(403);
        }

        $query = JobApplication::where('employer_id', Auth::id())->with(['user', 'job.career']);
        $this->applyAtsCandidateFilters($query, $request, true);

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', (string) $request->status);
        }

        $applications = $query->orderByRaw('ai_match_score IS NULL, ai_match_score DESC')
            ->orderBy('created_at', 'DESC')
            ->get();

        $fileName = 'Danh_sach_ung_vien_' . date('dmY_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];

        $callback = function () use ($applications) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");
            fputcsv($file, [
                'STT', 'Họ và tên', 'Email', 'Số điện thoại',
                'Phòng ban / Bộ phận', 'Ngành nghề', 'Vị trí ứng tuyển', 'Hình thức hồ sơ',
                'Điểm AI Match (%)', 'Ngày nộp', 'Trạng thái', 'Lịch phỏng vấn',
                'Ghi chú nội bộ HR', 'Thư giới thiệu'
            ]);

            $statusLabels = [
                '0' => 'Chờ duyệt', '1' => 'Đã tiếp nhận', '2' => 'Mời phỏng vấn',
                '3' => 'Trúng tuyển', '4' => 'Chưa phù hợp',
            ];

            foreach ($applications as $i => $app) {
                if ($app->cv_type === 'quick' || $app->cv_path === 'quick:no_cv') {
                    $cvTypeLabel = 'Hồ sơ nhanh (Không CV)';
                } elseif ($app->cv_type === 'online' || $app->resume_id || str_starts_with((string) $app->cv_path, 'online:')) {
                    $cvTypeLabel = 'CV Online';
                } else {
                    $cvTypeLabel = 'File tải lên';
                }

                fputcsv($file, [
                    $i + 1,
                    $app->user->fullname ?? 'Ứng viên',
                    $app->user->email ?? '',
                    $app->user->mobile ?? 'Chưa cập nhật',
                    $app->job->department ?: 'Chưa phân phòng ban',
                    $app->job->career->name ?? '',
                    strip_tags($app->job->title ?? ''),
                    $cvTypeLabel,
                    $app->ai_match_score ? ($app->ai_match_score . '%') : 'Chưa tính',
                    !empty($app->applied_date) ? Carbon::parse($app->applied_date)->format('d/m/Y H:i') : '',
                    $statusLabels[(string) $app->status] ?? 'Chờ duyệt',
                    !empty($app->interview_date) ? Carbon::parse($app->interview_date)->format('H:i d/m/Y') : '',
                    $app->hr_note ?? '',
                    $app->cover_letter ?? '',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Theo dõi / Bỏ theo dõi Công ty (AJAX)
     */
    public function toggleFollowCompany($id)
    {
        if (!Auth::check()) {
            return response()->json([
                'status' => false,
                'redirect' => route('account.login'),
                'message' => 'Vui lòng đăng nhập để theo dõi công ty.',
            ], 401);
        }

        $employer = User::where('id', $id)->where('role', 'employer')->firstOrFail();
        $user = Auth::user();

        if ($user->id == $employer->id) {
            return response()->json([
                'status' => false,
                'message' => 'Bạn không thể tự theo dõi công ty của chính mình.',
            ], 422);
        }

        $empId = (int) $employer->id;
        $existing = \App\Models\CompanyFollower::where('user_id', $user->id)
            ->where('employer_id', $empId)
            ->first();

        if ($existing) {
            $existing->delete();
            $isFollowing = false;
            $msg = 'Đã bỏ theo dõi ' . ($employer->company_name ?: $employer->fullname) . '.';
        } else {
            \App\Models\CompanyFollower::create([
                'user_id' => $user->id,
                'employer_id' => $empId,
            ]);
            $isFollowing = true;
            $msg = 'Đã theo dõi ' . ($employer->company_name ?: $employer->fullname) . '! Bạn sẽ nhận được thông báo khi công ty có việc làm mới.';
        }

        $followersCount = self::countCompanyFollowers($empId);

        return response()->json([
            'status' => true,
            'following' => $isFollowing,
            'followers_count' => $followersCount,
            'message' => $msg,
        ]);
    }

    /**
     * Đếm số lượng người theo dõi của 1 doanh nghiệp
     */
    public static function countCompanyFollowers(int $employerId): int
    {
        return \App\Models\CompanyFollower::where('employer_id', $employerId)->count();
    }

    /**
     * Ứng viên xác nhận tham gia hoặc đề xuất đổi lịch phỏng vấn (Phản hồi 2 chiều)
     */
    public function respondInterview(Request $request, $applicationId)
    {
        $request->validate([
            'response' => 'required|in:confirmed,reschedule_requested',
            'note' => 'nullable|string|max:1000',
        ]);

        $application = JobApplication::where('id', $applicationId)
            ->where('user_id', Auth::id())
            ->with(['job', 'interview', 'employer'])
            ->firstOrFail();

        $responseType = $request->input('response');
        $note = trim((string) $request->input('note', ''));

        if ($responseType === 'reschedule_requested' && $note === '') {
            return redirect()->back()->with('toastr', [
                'warning' => 'Vui lòng nhập lý do hoặc khung giờ bạn mong muốn đổi lịch.',
            ]);
        }

        $interviewId = $request->input('interview_id');
        $interview = $interviewId
            ? \App\Models\Interview::where('id', $interviewId)->where('job_application_id', $application->id)->first()
            : $application->interviews()->reorder('round_number', 'desc')->first();

        if ($interview) {
            $interview->update([
                'candidate_response' => $responseType,
                'candidate_response_note' => $note ?: null,
                'responded_at' => now(),
            ]);
        } else {
            $interview = \App\Models\Interview::create([
                'job_application_id' => $application->id,
                'round_number' => 1,
                'round_name' => \App\Models\Interview::defaultRoundName(1),
                'result' => 'pending',
                'candidate_response' => $responseType,
                'candidate_response_note' => $note ?: null,
                'responded_at' => now(),
            ]);
        }

        $eventType = $responseType === 'confirmed' ? 'interview_confirmed' : 'interview_reschedule';

        // Gửi thông báo ngược lại cho Nhà tuyển dụng trên bảng notifications_employer
        try {
            DB::table('notifications_employer')->insert([
                'employer_id' => $application->employer_id,
                'job_notification_id' => $application->job_id,
                'user_id' => Auth::id(),
                'type' => $eventType,
                'is_read' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            \App\Events\RealtimeNotification::push(
                (int) $application->employer_id,
                'Phản hồi lịch phỏng vấn',
                (Auth::user()->fullname ?: 'Ứng viên') . ($responseType === 'confirmed' ? ' đã xác nhận tham gia phỏng vấn' : ' đề xuất đổi lịch phỏng vấn') . ' vị trí: ' . ($application->job->title ?? ''),
                route('employer.interviews'),
                $responseType === 'confirmed' ? 'success' : 'warning'
            );
        } catch (\Throwable $e) {}

        // Gửi Gmail thật tới Nhà tuyển dụng & lưu bảng email_logs
        $employer = $application->employer ?: User::find($application->employer_id);
        if ($employer && !empty($employer->email)) {
            $empMailable = new \App\Mail\JobNotificationEmail([
                'event_type' => $eventType,
                'employer' => $employer,
                'user' => Auth::user(),
                'job' => $application->job,
                'round_name' => $interview->round_name ?: \App\Models\Interview::defaultRoundName((int) $interview->round_number),
                'interview_date' => $interview->interview_date ? Carbon::parse($interview->interview_date)->format('H:i d/m/Y') : '',
                'candidate_note' => $note,
                'action_url' => route('employer.interviews'),
            ]);
            $empSubject = $empMailable->envelope()->subject;
            try {
                \Illuminate\Support\Facades\Mail::to($employer->email)->send($empMailable);
                \App\Models\EmailLog::create([
                    'job_application_id' => $application->id,
                    'interview_id' => $interview->id,
                    'sender_id' => Auth::id(),
                    'recipient_id' => $employer->id,
                    'recipient_email' => $employer->email,
                    'event_type' => $eventType,
                    'round_number' => (int) $interview->round_number,
                    'subject' => $empSubject,
                    'body_summary' => $note ?: ($responseType === 'confirmed' ? 'Ứng viên xác nhận tham gia phỏng vấn' : 'Ứng viên xin đổi lịch phỏng vấn'),
                    'status' => 'sent',
                    'error_message' => null,
                    'sent_at' => now(),
                ]);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Không gửi được Gmail phản hồi PV tới NTD: ' . $e->getMessage());
            }
        }

        $msg = $responseType === 'confirmed'
            ? 'Bạn đã xác nhận tham gia phỏng vấn! Nhà tuyển dụng đã nhận được thông báo.'
            : 'Đã gửi yêu cầu đổi lịch phỏng vấn tới Nhà tuyển dụng!';

        return redirect()->back()->with('toastr', ['success' => $msg]);
    }

    /**
     * Ứng viên xác nhận nhận việc (Đồng ý Offer) hoặc từ chối Thư mời nhận việc
     */
    public function respondOffer(Request $request, $applicationId)
    {
        $request->validate([
            'response' => 'required|in:accepted,declined',
            'note' => 'nullable|string|max:1000',
        ]);

        $application = JobApplication::where('id', $applicationId)
            ->where('user_id', Auth::id())
            ->where('status', '3')
            ->with(['job', 'employer', 'offer'])
            ->firstOrFail();

        $resp = $request->input('response');
        $note = trim((string) $request->input('note', ''));

        if ($resp === 'declined' && $note === '') {
            return redirect()->back()->with('toastr', [
                'warning' => 'Vui lòng nhập lý do nếu bạn muốn từ chối hoặc trao đổi thêm về Offer.',
            ]);
        }

        $offer = \App\Models\JobOffer::updateOrCreate(
            ['job_application_id' => $application->id],
            [
                'candidate_response' => $resp,
                'candidate_response_note' => $note ?: null,
                'responded_at' => now(),
            ]
        );

        $eventType = $resp === 'accepted' ? 'offer_accepted' : 'offer_declined';

        try {
            DB::table('notifications_employer')->insert([
                'employer_id' => $application->employer_id,
                'job_notification_id' => $application->job_id,
                'user_id' => Auth::id(),
                'type' => $eventType,
                'is_read' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            \App\Events\RealtimeNotification::push(
                (int) $application->employer_id,
                'Phản hồi thư mời nhận việc',
                (Auth::user()->fullname ?: 'Ứng viên') . ($resp === 'accepted' ? ' đã chấp nhận lời mời nhận việc' : ' đã từ chối lời mời nhận việc') . ' vị trí: ' . ($application->job->title ?? ''),
                route('employer.candidates'),
                $resp === 'accepted' ? 'success' : 'warning'
            );
        } catch (\Throwable $e) {}

        // Gửi Gmail thật báo Nhà tuyển dụng khi ứng viên xác nhận nhận việc hoặc từ chối Offer
        $employer = $application->employer ?: User::find($application->employer_id);
        if ($employer && !empty($employer->email)) {
            $empMailable = new \App\Mail\JobNotificationEmail([
                'event_type' => $eventType,
                'employer' => $employer,
                'user' => Auth::user(),
                'job' => $application->job,
                'offer_start_date' => $offer->start_date ? Carbon::parse($offer->start_date)->format('H:i d/m/Y') : '',
                'candidate_note' => $note,
                'action_url' => route('employer.interviews', ['tab' => 'passed']),
            ]);
            $empSubject = $empMailable->envelope()->subject;
            try {
                \Illuminate\Support\Facades\Mail::to($employer->email)->send($empMailable);
                \App\Models\EmailLog::create([
                    'job_application_id' => $application->id,
                    'interview_id' => null,
                    'sender_id' => Auth::id(),
                    'recipient_id' => $employer->id,
                    'recipient_email' => $employer->email,
                    'event_type' => $eventType,
                    'round_number' => null,
                    'subject' => $empSubject,
                    'body_summary' => $note ?: ($resp === 'accepted' ? 'Ứng viên xác nhận nhận việc (Offer)' : 'Ứng viên từ chối Offer'),
                    'status' => 'sent',
                    'error_message' => null,
                    'sent_at' => now(),
                ]);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Không gửi được Gmail phản hồi Offer tới NTD: ' . $e->getMessage());
            }
        }

        $msg = $resp === 'accepted'
            ? 'Chúc mừng! Bạn đã xác nhận nhận việc thành công. Nhà tuyển dụng đã nhận được thông báo!'
            : 'Đã gửi phản hồi từ chối Thư mời nhận việc tới Nhà tuyển dụng.';

        return redirect()->back()->with('toastr', ['success' => $msg]);
    }

    /**
     * Trang "Công ty đang theo dõi" dành cho Ứng viên (đọc từ `company_followers`)
     */
    public function followedCompanies()
    {
        $follows = \App\Models\CompanyFollower::where('user_id', Auth::id())
            ->with(['employer' => function ($q) {
                $q->with('company')->withCount(['jobs' => fn($jq) => $jq->where('status', 1)]);
            }])
            ->orderBy('created_at', 'DESC')
            ->paginate(10);

        return view('front.account.followed-companies', compact('follows'));
    }

    /**
     * Trang "Lời mời nhận việc / ứng tuyển" dành cho Ứng viên (đọc từ `job_invitations`)
     */
    public function candidateInvitations()
    {
        $userId = Auth::id();

        \App\Models\JobInvitation::where('candidate_id', $userId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $invitations = \App\Models\JobInvitation::where('candidate_id', $userId)
            ->with(['employer.company', 'job.jobType', 'resume'])
            ->orderBy('created_at', 'DESC')
            ->paginate(10);

        $appliedJobIds = JobApplication::where('user_id', $userId)
            ->pluck('job_id')
            ->map(fn($v) => (int) $v)
            ->toArray();

        return view('front.account.job-invitations', compact('invitations', 'appliedJobIds'));
    }

    /**
     * Nút "Đánh dấu đã đọc tất cả" cho cả Ứng viên lẫn Nhà tuyển dụng
     */
    public function markAllNotificationsRead()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('account.login');
        }

        if ($user->role === 'employer') {
            DB::table('notifications_employer')
                ->where('employer_id', $user->id)
                ->where('is_read', false)
                ->update(['is_read' => true]);
        } else {
            DB::table('notifications_user')
                ->where('user_id', $user->id)
                ->where('is_read', false)
                ->update(['is_read' => true]);

            DB::table('notifications')
                ->where('notifiable_type', User::class)
                ->where('notifiable_id', $user->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);

            \App\Models\JobInvitation::where('candidate_id', $user->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
        }

        return redirect()->back()->with('toastr', ['success' => 'Đã đánh dấu tất cả thông báo là đã đọc!']);
    }

    /**
     * Xóa tất cả thông báo cho Ứng viên hoặc Nhà tuyển dụng
     */
    public function clearAllNotifications()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('account.login');
        }

        if ($user->role === 'employer') {
            DB::table('notifications_employer')
                ->where('employer_id', $user->id)
                ->delete();

            DB::table('notifications')
                ->where('notifiable_type', User::class)
                ->where('notifiable_id', $user->id)
                ->delete();
        } else {
            DB::table('notifications_user')
                ->where('user_id', $user->id)
                ->delete();

            DB::table('notifications')
                ->where('notifiable_type', User::class)
                ->where('notifiable_id', $user->id)
                ->delete();
        }

        return redirect()->back()->with('toastr', ['success' => 'Đã xóa tất cả thông báo!']);
    }

    /**
     * Công cụ Trắc nghiệm nghề nghiệp MBTI (16 câu hỏi + Lưu lịch sử `mbti_results`)
     */
    public function mbtiTest()
    {
        $latestResult = null;
        if (Auth::check()) {
            $latestResult = \App\Models\MbtiResult::where('user_id', Auth::id())
                ->latest()
                ->first();
        }

        // Lấy bộ câu hỏi MBTI động từ CSDL (bảng `mbti_questions`)
        $dbQuestions = \App\Models\MbtiQuestion::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->map(function ($q) {
                return [
                    'id' => $q->id,
                    'axis' => $q->axis,
                    'q' => $q->question,
                    'a' => [
                        'v' => $q->option_a_value,
                        't' => $q->option_a_text,
                    ],
                    'b' => [
                        'v' => $q->option_b_value,
                        't' => $q->option_b_text,
                    ],
                ];
            });

        return view('front.tools.mbti-test', compact('latestResult', 'dbQuestions'));
    }

    /**
     * Lưu kết quả MBTI vào `mbti_results`, dùng AI phân tích theo danh mục ngành nghề động (`careers`) và chấm điểm việc làm phù hợp
     */
    public function mbtiSubmit(Request $request)
    {
        $request->validate([
            'mbti_type' => 'required|string|size:4',
            'personality_name' => 'required|string|max:150',
            'scores' => 'nullable|array',
            'careers' => 'nullable|array',
            'keywords' => 'nullable|array',
            'save' => 'nullable|boolean',
        ]);

        $type = strtoupper(trim($request->mbti_type));
        $personalityName = trim((string) $request->personality_name);
        $fallbackCareers = is_array($request->careers) ? $request->careers : [];
        $fallbackKeywords = is_array($request->keywords) ? $request->keywords : [];
        $scores = is_array($request->scores) ? $request->scores : [];

        $ePct = (int) ($scores['E'] ?? 50);
        $iPct = (int) ($scores['I'] ?? 50);
        $sPct = (int) ($scores['S'] ?? 50);
        $nPct = (int) ($scores['N'] ?? 50);
        $tPct = (int) ($scores['T'] ?? 50);
        $fPct = (int) ($scores['F'] ?? 50);
        $jPct = (int) ($scores['J'] ?? 50);
        $pPct = (int) ($scores['P'] ?? 50);

        // 1. Đọc toàn bộ danh mục ngành nghề đang hoạt động từ CSDL (`careers`) — tự động mở rộng khi thêm ngành/việc mới
        $allCareers = \App\Models\Careers::where('status', 1)
            ->withCount(['jobs as active_jobs_count' => fn($q) => $q->where('status', 1)])
            ->orderBy('name', 'ASC')
            ->get(['id', 'name']);
        $careerById = $allCareers->keyBy('id');

        // 2. Lấy hồ sơ CV đầy đủ nhất của ứng viên (ưu tiên CV mặc định có nội dung, tránh chọn nhầm bản nháp trống)
        $userResume = Auth::check() ? Resume::bestForUser(Auth::id(), true) : null;
        $cvContext = 'Chưa tạo CV trực tuyến trên hệ thống.';
        if ($userResume) {
            $skillsList = [];
            if (is_array($userResume->skills_data)) {
                foreach ($userResume->skills_data as $sk) {
                    $skName = is_array($sk) ? ($sk['name'] ?? '') : (is_string($sk) ? $sk : '');
                    if (trim($skName) !== '') {
                        $skillsList[] = trim($skName);
                    }
                }
            }
            $cvContext = 'Vị trí mục tiêu trong CV: ' . ($userResume->candidate_title ?: ($userResume->title ?: 'Chưa ghi'))
                . (!empty($skillsList) ? ' | Kỹ năng hiện có: ' . implode(', ', array_slice($skillsList, 0, 8)) : '')
                . (!empty($userResume->address) ? ' | Khu vực: ' . $userResume->address : '');
        }

        // 3. Gọi Google Gemini AI chọn ngành nghề thật từ bảng `careers` + phân tích cá nhân hóa theo 4 trục % & CV
        $aiSource = 'engine';
        $aiAnalysis = '';
        $recommendedCareerIds = [];
        $aiKeywords = [];

        if ($allCareers->isNotEmpty()) {
            try {
                $gemini = app(\App\Services\GeminiService::class);
                if ($gemini->isConfigured()) {
                    $careerLines = $allCareers->map(fn($c) => "- ID {$c->id}: {$c->name} ({$c->active_jobs_count} tin đang mở)")->implode("\n");

                    $systemInstruction = 'Bạn là chuyên gia tư vấn hướng nghiệp và tuyển dụng AI. Chỉ trả về đúng 1 đối tượng JSON hợp lệ (UTF-8), tuyệt đối không kèm giải thích ngoài JSON và không bọc dấu ```.';
                    $cvRule = $userResume
                        ? "1. BẮT BUỘC kết hợp cả tính cách {$type} lẫn hồ sơ CV thật của ứng viên ({$cvContext}): hãy chọn ít nhất 1-2 ngành giao thoa trực tiếp với chuyên môn CV này kết hợp cùng 1-2 ngành thế mạnh tính cách {$type}, và trong gạch đầu dòng thứ 3 phải nhắc trực tiếp tới nền tảng CV này."
                        : "1. Chọn các ngành nghề sát nhất với 4 trục tính cách {$type} của ứng viên từ danh mục CSDL.";

                    $prompt = "Hãy phân tích ứng viên vừa hoàn thành bài trắc nghiệm MBTI và chọn ngành nghề phù hợp nhất từ danh mục ngành nghề THỰC TẾ của hệ thống:\n"
                        . "- Mã tính cách: {$type} ({$personalityName})\n"
                        . "- Tỉ lệ 4 trục chi tiết: Hướng ngoại E={$ePct}% / Hướng nội I={$iPct}%; Thực tế S={$sPct}% / Trực giác N={$nPct}%; Lý trí T={$tPct}% / Cảm xúc F={$fPct}%; Nguyên tắc J={$jPct}% / Linh hoạt P={$pPct}%.\n"
                        . "- Hồ sơ CV hiện tại của ứng viên: {$cvContext}\n"
                        . "- Danh mục ngành nghề đang có trong CSDL hệ thống:\n{$careerLines}\n\n"
                        . "Lưu ý quan trọng:\n"
                        . "{$cvRule}\n"
                        . "2. Trong trường `analysis`, TUYỆT ĐỐI KHÔNG viết mã số ID (như 'ID 13' hay '(ID 49)'), chỉ gọi bằng tên ngành nghề tiếng Việt tự nhiên.\n\n"
                        . "Trả về JSON đúng cấu trúc sau:\n"
                        . "{\n"
                        . "  \"recommended_career_ids\": [2 đến 4 ID số nguyên lấy CHÍNH XÁC từ danh mục trên phù hợp nhất với MBTI và CV của ứng viên; ưu tiên các ngành phù hợp có tin đang mở (>0 tin) nếu sát năng lực],\n"
                        . "  \"extra_keywords\": [\"3 đến 5 từ khóa vị trí/kỹ năng rộng bằng tiếng Việt hoặc tiếng Anh liên quan\"],\n"
                        . "  \"analysis\": \"Phân tích cá nhân hóa tối đa 220 từ, đúng 3 gạch đầu dòng ngắn gọn (bắt đầu bằng ký tự •, cách nhau bằng \\n, không dùng **, không emoji, không viết mã ID):\\n• Phong cách làm việc thực tế: (dựa trên tỉ lệ % lệch ở 4 trục)\\n• Điểm mạnh & lưu ý khi phỏng vấn: (1 ưu thế nổi bật và 1 điểm cần lưu ý thực tế)\\n• Định hướng ngành nghề & gợi ý ứng tuyển: (nêu rõ sự kết hợp giữa tính cách MBTI, kỹ năng/vị trí trong CV nếu có, và các ngành nghề đã chọn ở trên)\"\n"
                        . "}";

                    $rawReply = $gemini->generateText($prompt, [], $systemInstruction, 14.0, true);
                    if (!empty(trim((string) $rawReply))) {
                        $cleaned = preg_replace('/^```(?:json)?\s*|\s*```$/m', '', trim((string) $rawReply));
                        $parsed = json_decode($cleaned, true);
                        if (!is_array($parsed)) {
                            $startPos = strpos($cleaned, '{');
                            $endPos = strrpos($cleaned, '}');
                            if ($startPos !== false && $endPos !== false && $endPos > $startPos) {
                                $parsed = json_decode(substr($cleaned, $startPos, $endPos - $startPos + 1), true);
                            }
                        }

                        if (is_array($parsed)) {
                            if (!empty($parsed['recommended_career_ids']) && is_array($parsed['recommended_career_ids'])) {
                                foreach ($parsed['recommended_career_ids'] as $cid) {
                                    $cidInt = (int) $cid;
                                    if ($careerById->has($cidInt) && !in_array($cidInt, $recommendedCareerIds, true)) {
                                        $recommendedCareerIds[] = $cidInt;
                                    }
                                    if (count($recommendedCareerIds) >= 4) {
                                        break;
                                    }
                                }
                            }
                            if (!empty($parsed['extra_keywords']) && is_array($parsed['extra_keywords'])) {
                                foreach ($parsed['extra_keywords'] as $kw) {
                                    $kwStr = trim((string) $kw);
                                    if ($kwStr !== '') {
                                        $aiKeywords[] = $kwStr;
                                    }
                                    if (count($aiKeywords) >= 6) {
                                        break;
                                    }
                                }
                            }
                            if (!empty($parsed['analysis']) && is_string($parsed['analysis'])) {
                                $aiAnalysis = trim(str_replace('**', '', $parsed['analysis']));
                                $aiSource = 'gemini';
                            }
                        }
                    }
                }
            } catch (\Throwable $e) {
            }
        }

        // 4. Cơ chế dự phòng chọn ngành động từ bảng `careers` nếu Gemini chưa trả về ID hợp lệ
        $searchKeywords = array_values(array_unique(array_filter(array_map(
            fn($k) => trim((string) $k),
            array_merge($aiKeywords, $fallbackKeywords)
        ))));

        if (empty($recommendedCareerIds) && $allCareers->isNotEmpty()) {
            $needles = array_merge($searchKeywords, $fallbackCareers);
            $scoredCareers = [];
            foreach ($allCareers as $c) {
                $cNameLower = mb_strtolower((string) $c->name, 'UTF-8');
                $hits = 0;
                foreach ($needles as $nd) {
                    $ndLower = mb_strtolower(trim((string) $nd), 'UTF-8');
                    if ($ndLower !== '' && (str_contains($cNameLower, $ndLower) || str_contains($ndLower, $cNameLower))) {
                        $hits++;
                    }
                }
                if ($hits > 0) {
                    $scoredCareers[] = [
                        'id' => (int) $c->id,
                        'hits' => $hits,
                        'jobs' => (int) $c->active_jobs_count,
                    ];
                }
            }
            usort($scoredCareers, fn($a, $b) => ($b['jobs'] > 0 <=> $a['jobs'] > 0) ?: ($b['hits'] <=> $a['hits']) ?: ($b['jobs'] <=> $a['jobs']));
            $recommendedCareerIds = array_slice(array_column($scoredCareers, 'id'), 0, 3);

            // Nếu khớp tên ngành chưa đủ (vd: từ khóa "Lập trình/IT" vs tên ngành "CNTT - Phần mềm"), tự suy ra từ các việc làm khớp từ khóa
            if (empty($recommendedCareerIds) && !empty($searchKeywords)) {
                $derivedIds = Job::where('status', 1)
                    ->whereNotNull('career_id')
                    ->where(function ($q) use ($searchKeywords) {
                        foreach ($searchKeywords as $kw) {
                            $q->orWhere('title', 'like', "%{$kw}%")
                              ->orWhere('keywords', 'like', "%{$kw}%");
                        }
                    })
                    ->selectRaw('career_id, COUNT(*) as cnt')
                    ->groupBy('career_id')
                    ->orderByDesc('cnt')
                    ->limit(3)
                    ->pluck('career_id')
                    ->map(fn($id) => (int) $id)
                    ->filter(fn($id) => $careerById->has($id))
                    ->values()
                    ->all();
                $recommendedCareerIds = $derivedIds;
            }
        }

        // 5. Truy vấn TOÀN BỘ việc làm đang mở thuộc nhóm ngành đã chọn (không bị giới hạn ở danh sách từ khóa cứng)
        $baseActiveQuery = fn() => Job::where('status', 1)
            ->with(['jobType', 'career', 'user'])
            ->orderByRaw("CASE WHEN expiration_date IS NOT NULL AND DATE(expiration_date) < CURDATE() THEN 1 ELSE 0 END ASC")
            ->orderBy('isFeatured', 'DESC')
            ->orderBy('created_at', 'DESC');

        $usedCareerFilter = false;
        $totalMatchedJobs = 0;
        $candidateJobs = collect();

        if (!empty($recommendedCareerIds)) {
            $careerJobsQuery = $baseActiveQuery()->whereIn('career_id', $recommendedCareerIds);
            $totalMatchedJobs = (clone $careerJobsQuery)->count();
            if ($totalMatchedJobs > 0) {
                $usedCareerFilter = true;
                $candidateJobs = $careerJobsQuery->take($userResume ? 30 : 6)->get();
            }
        }

        if ($candidateJobs->isEmpty() && !empty($searchKeywords)) {
            $kwQuery = $baseActiveQuery()->where(function ($q) use ($searchKeywords) {
                foreach ($searchKeywords as $kw) {
                    $q->orWhere('title', 'like', "%{$kw}%")
                      ->orWhere('keywords', 'like', "%{$kw}%")
                      ->orWhereHas('career', fn($cq) => $cq->where('name', 'like', "%{$kw}%"));
                }
            });
            $totalMatchedJobs = (clone $kwQuery)->count();
            if ($totalMatchedJobs > 0) {
                $candidateJobs = $kwQuery->take($userResume ? 30 : 6)->get();
            }
        }

        if ($candidateJobs->isEmpty()) {
            $candidateJobs = $baseActiveQuery()->take($userResume ? 15 : 6)->get();
            $totalMatchedJobs = 0;
        }

        // 6. Nếu ứng viên đã đăng nhập & có CV, chấm điểm độ phù hợp thực tế (TalentMatchService) để xếp Top 6 chuẩn nhất
        $today = \Illuminate\Support\Carbon::today();
        $talentMatch = $userResume ? app(\App\Services\TalentMatchService::class) : null;

        $rankedEntries = $candidateJobs->map(function ($job) use ($userResume, $talentMatch, $today) {
            $isExpired = !empty($job->expiration_date)
                && \Illuminate\Support\Carbon::parse($job->expiration_date)->startOfDay()->lt($today);
            $matchScore = null;
            $matchTier = null;
            if ($userResume && $talentMatch) {
                $res = $talentMatch->scoreResumeForJob($job, $userResume);
                $matchScore = (int) ($res['score'] ?? 0);
                $matchTier = $res['tier'] ?? 'low';
            }
            return [
                'job' => $job,
                'is_expired' => $isExpired,
                'match_score' => $matchScore,
                'match_tier' => $matchTier,
            ];
        });

        if ($userResume) {
            $rankedEntries = $rankedEntries->sort(function ($a, $b) {
                return ($a['is_expired'] <=> $b['is_expired'])
                    ?: (($b['match_score'] ?? 0) <=> ($a['match_score'] ?? 0))
                    ?: ((int) ($b['job']->isFeatured ?? 0) <=> (int) ($a['job']->isFeatured ?? 0))
                    ?: ((int) $b['job']->id <=> (int) $a['job']->id);
            });
        }

        $topEntries = $rankedEntries->take(6)->values();

        $formatted = $topEntries->map(function ($entry) {
            $job = $entry['job'];
            return [
                'id' => $job->id,
                'title' => $job->title,
                'company_name' => $job->company_name ?: ($job->user?->company_name ?: 'Doanh nghiệp tuyển dụng'),
                'salary' => $job->salary ?: 'Thỏa thuận',
                'province' => $job->province ?: 'Toàn quốc',
                'job_type' => $job->jobType?->name ?: 'Toàn thời gian',
                'career_name' => $job->career?->name ?: '',
                'match_score' => $entry['match_score'],
                'match_tier' => $entry['match_tier'],
                'is_expired' => $entry['is_expired'],
                'url' => route('jobDetail', $job->id),
            ];
        })->values();

        // 7. Chuẩn bị danh sách ngành nghề thật trong DB + link "Xem tất cả X việc làm phù hợp"
        $matchedCareersPayload = collect($recommendedCareerIds)->map(function ($cid) use ($careerById) {
            $c = $careerById->get($cid);
            if (!$c) {
                return null;
            }
            return [
                'id' => (int) $c->id,
                'name' => $c->name,
                'jobs_count' => (int) ($c->active_jobs_count ?? 0),
                'url' => route('jobs', ['career' => $c->id]),
            ];
        })->filter()->values();

        if ($usedCareerFilter && count($recommendedCareerIds) === 1) {
            $viewAllUrl = route('jobs', ['career' => $recommendedCareerIds[0]]);
        } elseif ($usedCareerFilter && count($recommendedCareerIds) > 1) {
            $viewAllUrl = route('jobs', ['careers' => implode(',', $recommendedCareerIds), 'mbti' => $type]);
        } else {
            $viewAllUrl = route('jobs');
        }

        $matchedCareerNames = $matchedCareersPayload->pluck('name')->all();

        // 8. Lưu kết quả MBTI cho tài khoản đã đăng nhập (chỉ khi làm bài mới, tránh lưu trùng khi bấm "Xem lại kết quả")
        $shouldSave = Auth::check() && $request->boolean('save', true);
        if ($shouldSave) {
            \App\Models\MbtiResult::create([
                'user_id' => Auth::id(),
                'mbti_type' => $type,
                'personality_name' => $personalityName,
                'scores_json' => $scores,
                'recommended_careers' => !empty($matchedCareerNames) ? $matchedCareerNames : $fallbackCareers,
            ]);
        }

        // 9. Phân tích dự phòng thông minh nếu không gọi được Gemini API
        if ($aiAnalysis === '') {
            $styleE = $ePct >= $iPct
                ? "xu hướng chủ động giao tiếp và cộng tác nhóm (Hướng ngoại {$ePct}%)"
                : "khả năng tập trung độc lập và tư duy chiều sâu (Hướng nội {$iPct}%)";
            $styleTF = $tPct >= $fPct
                ? "ra quyết định dựa trên dữ liệu và lập luận logic (Lý trí {$tPct}%)"
                : "nhạy bén với con người, khách hàng và sự đồng cảm (Cảm xúc {$fPct}%)";
            $styleJP = $jPct >= $pPct
                ? "làm việc có kế hoạch, bám sát tiến độ (Nguyên tắc {$jPct}%)"
                : "thích nghi nhanh và linh hoạt trước thay đổi (Linh hoạt {$pPct}%)";
            $careerStr = !empty($matchedCareerNames)
                ? implode(', ', $matchedCareerNames)
                : (!empty($fallbackCareers) ? implode(', ', array_slice($fallbackCareers, 0, 3)) : 'các vị trí chuyên môn');
            $jobTitlesSample = $topEntries->take(3)->map(fn($e) => $e['job']->title)->implode('; ');

            $aiAnalysis = "• Phong cách làm việc thực tế: Với mã {$type} ({$personalityName}), bạn nổi bật với {$styleE}, kết hợp {$styleTF} và {$styleJP}.\n"
                . "• Điểm mạnh & lưu ý khi phỏng vấn: Hãy chuẩn bị dẫn chứng cụ thể về dự án hoặc kết quả đã đạt được để thuyết phục nhà tuyển dụng; đồng thời chú trọng sự cân bằng giữa thế mạnh cá nhân và phối hợp liên phòng ban.\n"
                . "• Định hướng ngành nghề & gợi ý ứng tuyển: Nhóm ngành phù hợp nhất trên hệ thống gồm {$careerStr}" . ($jobTitlesSample ? " — bạn có thể bắt đầu ứng tuyển từ các tin nổi bật như: {$jobTitlesSample}." : ".");
        }

        return response()->json([
            'status' => true,
            'saved' => $shouldSave,
            'has_cv' => $userResume !== null,
            'matched_careers' => $matchedCareersPayload,
            'total_matched_jobs' => $totalMatchedJobs,
            'view_all_url' => $viewAllUrl,
            'jobs' => $formatted,
            'ai_analysis' => $aiAnalysis,
            'ai_source' => $aiSource,
        ]);
    }

    /**
     * Công cụ Tính Bảo hiểm thất nghiệp (BHTN) & BHXH 1 lần
     */
    public function insuranceCalculator()
    {
        return view('front.tools.insurance-calculator');
    }

    /**
     * Công cụ Tính lương GROSS ⇄ NET chuẩn quy định mới nhất
     */
    public function salaryCalculator()
    {
        return view('front.tools.salary-calculator');
    }

    /**
     * Trang Giải pháp Tuyển dụng thông minh HR Nexus dành cho Doanh nghiệp
     */
    public function hrNexus()
    {
        $totalCompanies = User::where('role', 'employer')->where('status', 1)->count();
        $totalCandidates = User::where('role', 'user')->where('status', 1)->count();
        $totalActiveJobs = Job::where('status', 1)->count();

        return view('front.hr-nexus', compact('totalCompanies', 'totalCandidates', 'totalActiveJobs'));
    }
}
