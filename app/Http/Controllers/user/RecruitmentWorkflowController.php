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
     * Kho CV Ứng viên — Nhà tuyển dụng chủ động tìm kiếm hồ sơ (Chuẩn TopCV & Vieclam24h)
     */
    public function findCandidates(Request $request)
    {
        if (!Auth::check() || !in_array(Auth::user()->role, ['employer', 'admin'], true)) {
            return redirect()->route('home')->with('toastr', ['error' => 'Trang này chỉ dành cho Nhà tuyển dụng.']);
        }

        $provinces = config('vietnam_provinces_34.provinces', []);

        $query = Resume::query()
            ->select('resumes.*')
            ->join('users', 'resumes.user_id', '=', 'users.id')
            ->where('users.role', 'user')
            ->where('users.status', 1)
            ->where('users.is_open_to_work', 1)
            ->with('user');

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

        $resumes = $query->orderBy('resumes.is_default', 'DESC')
            ->orderBy('resumes.updated_at', 'DESC')
            ->paginate(9)
            ->withQueryString();

        // Danh sách công việc đang mở của Nhà tuyển dụng để gửi lời mời ứng tuyển
        $employerJobs = Job::where('user_id', Auth::id())
            ->where('status', 1)
            ->orderBy('created_at', 'DESC')
            ->get();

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
            'employerJobs' => $employerJobs,
            'invitedMap' => $invitedMap,
            'invitedCount' => $invitedCount,
        ]);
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
        $query = (clone $baseQuery)
            ->leftJoin('interviews', 'interviews.job_application_id', '=', 'job_applications.id')
            ->select('job_applications.*')
            ->with(['user', 'job', 'resume', 'interview']);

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

        // Ưu tiên sắp xếp theo ngày phỏng vấn gần nhất, sau đó ngày cập nhật mới nhất
        $interviews = $query
            ->orderByRaw('interviews.interview_date IS NULL, interviews.interview_date ASC')
            ->orderBy('job_applications.updated_at', 'DESC')
            ->paginate(12)
            ->withQueryString();

        return view('front.account.employer.interviews', compact(
            'interviews',
            'employerJobs',
            'tab',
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
    public function employerDashboard()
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

        $upcomingInterviews = JobApplication::where('job_applications.employer_id', $employerId)
            ->where('job_applications.status', '2')
            ->join('interviews', 'interviews.job_application_id', '=', 'job_applications.id')
            ->whereNotNull('interviews.interview_date')
            ->where('interviews.interview_date', '>=', now()->subHours(2))
            ->select('job_applications.*')
            ->with(['user', 'job', 'interview'])
            ->orderBy('interviews.interview_date', 'ASC')
            ->take(5)
            ->get();

        $recentApplications = JobApplication::where('employer_id', $employerId)
            ->with(['user', 'job'])
            ->orderBy('created_at', 'DESC')
            ->take(6)
            ->get();

        // Biểu đồ lượng CV nộp 7 ngày gần nhất
        $rawDaily = JobApplication::where('employer_id', $employerId)
            ->where('created_at', '>=', Carbon::now()->subDays(6)->startOfDay())
            ->selectRaw('DATE(created_at) as d, COUNT(*) as total')
            ->groupBy('d')
            ->pluck('total', 'd')
            ->toArray();

        $dailyChart = [];
        for ($i = 6; $i >= 0; $i--) {
            $dayObj = Carbon::now()->subDays($i);
            $key = $dayObj->format('Y-m-d');
            $dailyChart[] = [
                'label' => $dayObj->format('d/m'),
                'count' => (int) ($rawDaily[$key] ?? 0),
            ];
        }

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
            'dailyChart'
        ));
    }

    /**
     * Quản lý CV Ứng viên tập trung (ATS) cho Nhà tuyển dụng — lọc trên toàn bộ chiến dịch
     */
    public function employerCandidates(Request $request)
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

        $statusCounts = [
            'all' => (clone $baseQuery)->count(),
            '0' => (clone $baseQuery)->where('status', '0')->count(),
            '1' => (clone $baseQuery)->where('status', '1')->count(),
            '2' => (clone $baseQuery)->where('status', '2')->count(),
            '3' => (clone $baseQuery)->where('status', '3')->count(),
            '4' => (clone $baseQuery)->where('status', '4')->count(),
        ];

        $query = clone $baseQuery;
        $query->with(['user', 'job', 'resume']);

        $currentStatus = $request->input('status', 'all');
        if ($currentStatus !== 'all' && in_array((string) $currentStatus, ['0', '1', '2', '3', '4'], true)) {
            $query->where('status', (string) $currentStatus);
        }

        if ($request->filled('keyword')) {
            $kw = trim($request->keyword);
            $query->whereHas('user', function ($uq) use ($kw) {
                $uq->where('fullname', 'like', "%{$kw}%")
                    ->orWhere('email', 'like', "%{$kw}%")
                    ->orWhere('mobile', 'like', "%{$kw}%");
            });
        }

        $sort = $request->input('sort', 'latest');
        if ($sort === 'ai_match') {
            $query->orderByRaw('ai_match_score IS NULL, ai_match_score DESC')->orderBy('created_at', 'DESC');
        } else {
            $query->orderBy('created_at', 'DESC');
        }

        $applications = $query->paginate(12)->withQueryString();

        // Tự động tính điểm AI Match nếu có hồ sơ chưa có điểm
        $gemini = app(\App\Services\GeminiService::class);
        foreach ($applications as $app) {
            if ($app->ai_match_score === null && $app->job) {
                $resumeToScore = $app->resume ?? Resume::where('user_id', $app->user_id)->orderBy('is_default', 'DESC')->first();
                if ($resumeToScore) {
                    $matchData = $gemini->matchScore($app->job, $resumeToScore);
                    $app->ai_match_score = $matchData['score'] ?? 70;
                    $app->ai_match_data = $matchData;
                    $app->save();
                }
            }
        }

        return view('front.account.employer.candidates', compact(
            'applications',
            'employerJobs',
            'statusCounts',
            'currentStatus',
            'sort'
        ));
    }

    /**
     * Xuất toàn bộ (hoặc theo bộ lọc) danh sách CV ứng viên của Nhà tuyển dụng ra Excel (.csv UTF-8)
     */
    public function exportAllCandidatesCsv(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'employer') {
            abort(403);
        }

        $query = JobApplication::where('employer_id', Auth::id())->with(['user', 'job']);
        if ($request->filled('job_id')) {
            $query->where('job_id', (int) $request->job_id);
        }
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', (string) $request->status);
        }

        $applications = $query->orderByRaw('ai_match_score IS NULL, ai_match_score DESC')
            ->orderBy('created_at', 'DESC')
            ->get();

        $fileName = 'Danh_sach_ung_vien_TopWork_' . date('dmY_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];

        $callback = function () use ($applications) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");
            fputcsv($file, [
                'STT', 'Họ và tên', 'Email', 'Số điện thoại', 'Vị trí ứng tuyển',
                'Điểm AI Match (%)', 'Ngày nộp', 'Trạng thái', 'Lịch phỏng vấn', 'Thư giới thiệu'
            ]);

            $statusLabels = [
                '0' => 'Chờ duyệt', '1' => 'Đã tiếp nhận', '2' => 'Mời phỏng vấn',
                '3' => 'Trúng tuyển', '4' => 'Chưa phù hợp',
            ];

            foreach ($applications as $i => $app) {
                fputcsv($file, [
                    $i + 1,
                    $app->user->fullname ?? 'Ứng viên',
                    $app->user->email ?? '',
                    $app->user->mobile ?? 'Chưa cập nhật',
                    strip_tags($app->job->title ?? ''),
                    $app->ai_match_score ? ($app->ai_match_score . '%') : 'Chưa tính',
                    !empty($app->applied_date) ? Carbon::parse($app->applied_date)->format('d/m/Y H:i') : '',
                    $statusLabels[(string) $app->status] ?? 'Chờ duyệt',
                    !empty($app->interview_date) ? Carbon::parse($app->interview_date)->format('H:i d/m/Y') : '',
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
            ->with(['job', 'interview'])
            ->firstOrFail();

        $responseType = $request->input('response');
        $note = trim((string) $request->input('note', ''));

        if ($responseType === 'reschedule_requested' && $note === '') {
            return redirect()->back()->with('toastr', [
                'warning' => 'Vui lòng nhập lý do hoặc khung giờ bạn mong muốn đổi lịch.',
            ]);
        }

        $interview = \App\Models\Interview::updateOrCreate(
            ['job_application_id' => $application->id],
            [
                'candidate_response' => $responseType,
                'candidate_response_note' => $note ?: null,
                'responded_at' => now(),
            ]
        );

        // Gửi thông báo ngược lại cho Nhà tuyển dụng trên bảng notifications_employer
        try {
            DB::table('notifications_employer')->insert([
                'employer_id' => $application->employer_id,
                'job_notification_id' => $application->job_id,
                'user_id' => Auth::id(),
                'type' => $responseType === 'confirmed' ? 'interview_confirmed' : 'interview_reschedule',
                'is_read' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (\Throwable $e) {}

        $msg = $responseType === 'confirmed'
            ? 'Bạn đã xác nhận tham gia phỏng vấn! Nhà tuyển dụng đã nhận được thông báo.'
            : 'Đã gửi yêu cầu đổi lịch phỏng vấn tới Nhà tuyển dụng!';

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
     * Lưu kết quả MBTI vào `mbti_results` và gợi ý việc làm thật trên TopWork
     */
    public function mbtiSubmit(Request $request)
    {
        $request->validate([
            'mbti_type' => 'required|string|size:4',
            'personality_name' => 'required|string|max:150',
            'scores' => 'nullable|array',
            'careers' => 'nullable|array',
            'keywords' => 'nullable|array',
        ]);

        $type = strtoupper(trim($request->mbti_type));
        $careers = is_array($request->careers) ? $request->careers : [];
        $keywords = is_array($request->keywords) ? $request->keywords : [];

        if (Auth::check()) {
            \App\Models\MbtiResult::create([
                'user_id' => Auth::id(),
                'mbti_type' => $type,
                'personality_name' => trim($request->personality_name),
                'scores_json' => $request->scores ?: [],
                'recommended_careers' => $careers,
            ]);
        }

        // Tìm việc làm đang mở trên TopWork phù hợp với nhóm tính cách MBTI
        $jobsQuery = Job::where('status', 1)->with(['jobType', 'career']);
        if (!empty($keywords)) {
            $jobsQuery->where(function ($q) use ($keywords) {
                foreach ($keywords as $kw) {
                    $kw = trim((string) $kw);
                    if ($kw !== '') {
                        $q->orWhere('title', 'like', "%{$kw}%")
                          ->orWhere('keywords', 'like', "%{$kw}%")
                          ->orWhereHas('career', fn($cq) => $cq->where('name', 'like', "%{$kw}%"));
                    }
                }
            });
        }

        $matchedJobs = $jobsQuery->orderBy('isFeatured', 'DESC')->orderBy('created_at', 'DESC')->take(6)->get();
        if ($matchedJobs->isEmpty()) {
            $matchedJobs = Job::where('status', 1)->with(['jobType', 'career'])
                ->orderBy('isFeatured', 'DESC')->orderBy('created_at', 'DESC')->take(4)->get();
        }

        $formatted = $matchedJobs->map(function ($job) {
            return [
                'id' => $job->id,
                'title' => $job->title,
                'company_name' => $job->company_name ?: ($job->user?->company_name ?: 'Doanh nghiệp TopWork'),
                'salary' => $job->salary ?: 'Thỏa thuận',
                'province' => $job->province ?: 'Toàn quốc',
                'job_type' => $job->jobType?->name ?: 'Toàn thời gian',
                'url' => route('jobDetail', $job->id),
            ];
        })->values();

        return response()->json([
            'status' => true,
            'saved' => Auth::check(),
            'jobs' => $formatted,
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
