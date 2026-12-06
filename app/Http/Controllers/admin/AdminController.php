<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Careers;
use App\Models\CompanyFollower;
use App\Models\EmailLog;
use App\Models\Interview;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\JobOffer;
use App\Models\JobReport;
use App\Models\Resume;
use App\Models\SavedJob;
use App\Models\User;
use App\Models\UserReport;
use App\Services\TalentMatchService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminController extends Controller
{
  public function __construct()
  {
    $this->middleware('auth');
    $this->middleware(function ($request, $next) {
      if (Auth::user()->role !== 'admin') {
        return redirect()->route('account.profile');
      }
      return $next($request);
    });
  }

  public function index(Request $request, TalentMatchService $talentMatch)
  {
    // 1. Core KPI totals
    $totalJobs = Job::count();
    $activeJobs = Job::where('status', 1)->count();
    $pendingJobs = Job::where('status', 0)->count();
    $lockedJobs = Job::where('status', 2)->count();

    $totalUsers = User::where('role', 'user')->count();
    $totalEmployers = User::where('role', 'employer')->count();
    $pendingEmployers = User::where('role', 'employer')->where('status', 0)->count();

    $totalApplications = JobApplication::count();
    $totalResumes = Resume::count();
    $totalSavedJobs = SavedJob::count();
    $avgAiMatch = round(JobApplication::whereNotNull('ai_match_score')->avg('ai_match_score') ?? 0);

    // 2. Growth % (30 days vs previous 30 days)
    $now = Carbon::now();
    $curStart = $now->copy()->subDays(30);
    $prevStart = $now->copy()->subDays(60);

    $jobsGrowthPct = $this->calcGrowth(
      Job::where('created_at', '>=', $curStart)->count(),
      Job::whereBetween('created_at', [$prevStart, $curStart])->count()
    );
    $usersGrowthPct = $this->calcGrowth(
      User::where('role', 'user')->where('created_at', '>=', $curStart)->count(),
      User::where('role', 'user')->whereBetween('created_at', [$prevStart, $curStart])->count()
    );
    $employersGrowthPct = $this->calcGrowth(
      User::where('role', 'employer')->where('created_at', '>=', $curStart)->count(),
      User::where('role', 'employer')->whereBetween('created_at', [$prevStart, $curStart])->count()
    );
    $appsGrowthPct = $this->calcGrowth(
      JobApplication::where('created_at', '>=', $curStart)->count(),
      JobApplication::whereBetween('created_at', [$prevStart, $curStart])->count()
    );

    // 3. 7-day Sparklines for KPI cards
    $sparkJobs = [];
    $sparkUsers = [];
    $sparkEmployers = [];
    $sparkApps = [];
    for ($i = 6; $i >= 0; $i--) {
      $d = Carbon::today()->subDays($i);
      $sparkJobs[] = Job::whereDate('created_at', $d)->count();
      $sparkUsers[] = User::where('role', 'user')->whereDate('created_at', $d)->count();
      $sparkEmployers[] = User::where('role', 'employer')->whereDate('created_at', $d)->count();
      $sparkApps[] = JobApplication::whereDate('created_at', $d)->count();
    }

    // 4. Main Growth Trend Chart
    $range = $request->get('range', '30d');
    $trend = $this->buildTrendSeries($range, $request->get('from_date'), $request->get('to_date'));

    // 5. Top 5 Careers & Top 5 Provinces (34 tỉnh thành)
    $topCareers = Careers::withCount('jobs')
      ->orderByDesc('jobs_count')
      ->take(5)
      ->get();
    $careerLabels = $topCareers->pluck('name')->toArray();
    $careerSeries = $topCareers->pluck('jobs_count')->toArray();

    $topProvinces = Job::whereNotNull('province')
      ->where('province', '!=', '')
      ->selectRaw('province, COUNT(*) as cnt')
      ->groupBy('province')
      ->orderByDesc('cnt')
      ->take(5)
      ->get();
    $provinceLabels = $topProvinces->pluck('province')->map(function ($p) {
      return trim(preg_replace('/^(Thành phố|Tỉnh)\s+/ui', '', (string) $p));
    })->toArray();
    $provinceSeries = $topProvinces->pluck('cnt')->map(fn($c) => (int) $c)->toArray();

    // 6. System-wide Recruitment Funnel
    $funnelApplied = $totalApplications;
    $funnelViewed = JobApplication::where(function ($q) {
      $q->whereNotNull('viewed_at')->orWhere('status', '>', 0);
    })->count();
    $funnelInterview = max(
      JobApplication::where('status', 2)->count(),
      $this->safeCount(fn() => Interview::distinct('job_application_id')->count('job_application_id'))
    );
    $funnelOffer = $this->safeCount(fn() => JobOffer::count());
    $funnelHired = JobApplication::where('status', 3)->count();

    // 7. Operational SLA Alerts & Marketplace Health Metrics
    $staleJobsCount = Job::where('status', 1)
      ->whereNotNull('expiration_date')
      ->whereDate('expiration_date', '<', Carbon::today())
      ->count();
    $zeroApplyJobsCount = Job::where('status', 1)->doesntHave('applications')->count();
    $unviewedOldAppsCount = JobApplication::where('status', 0)
      ->whereNull('viewed_at')
      ->where('created_at', '<', $now->copy()->subDays(7))
      ->count();

    $avgAppsPerJob = $activeJobs > 0 ? round($totalApplications / $activeJobs, 1) : 0.0;
    $cvViewRate = $totalApplications > 0 ? round(($funnelViewed / $totalApplications) * 100, 1) : 0.0;
    $offerAccepted = $this->safeCount(fn() => JobOffer::where('candidate_response', 'accepted')->count());
    $offerResponded = $this->safeCount(fn() => JobOffer::whereIn('candidate_response', ['accepted', 'declined'])->count());
    $offerAcceptRate = $offerResponded > 0 ? round(($offerAccepted / $offerResponded) * 100, 1) : ($funnelOffer > 0 ? 0.0 : 0.0);
    $openToWorkCount = User::where('role', 'user')->where('status', 1)->where('is_open_to_work', 1)->count();

    // 8. Leaderboards: Top 5 Active Employers & Top 5 Hot Jobs (with AI CV Pool Match count!)
    $topEmployers = User::where('role', 'employer')
      ->with('company')
      ->withCount(['jobs as active_jobs_count' => fn($q) => $q->where('status', 1)])
      ->orderByDesc('active_jobs_count')
      ->take(5)
      ->get()
      ->map(function ($emp) {
        $empApps = JobApplication::where('employer_id', $emp->id)->count();
        $empViewed = JobApplication::where('employer_id', $emp->id)
          ->where(fn($q) => $q->whereNotNull('viewed_at')->orWhere('status', '>', 0))
          ->count();
        $emp->received_apps = $empApps;
        $emp->view_rate = $empApps > 0 ? round(($empViewed / $empApps) * 100) : 0;
        return $emp;
      });

    $topJobs = Job::with(['user', 'career'])
      ->where('status', 1)
      ->withCount('applications')
      ->orderByDesc('applications_count')
      ->orderByDesc('created_at')
      ->take(5)
      ->get();

    $topJobsAiMap = $talentMatch->summarizeJobsAgainstPool($topJobs);

    // 9. 1-Click Moderation Queues
    $pendingJobsQueue = Job::with('user')->where('status', 0)->latest()->take(6)->get();
    $pendingEmployersQueue = User::where('role', 'employer')->where('status', 0)->latest()->take(6)->get();
    $pendingReportsQueue = $this->safeGet(fn() => JobReport::where('status', 'pending')->latest()->take(6)->get());
    $pendingReportsCount = $this->safeCount(fn() => JobReport::where('status', 'pending')->count());
    $pendingUserReportsQueue = $this->safeGet(fn() => UserReport::where('status', 0)->latest()->take(6)->get());
    $pendingUserReportsCount = $this->safeCount(fn() => UserReport::where('status', 0)->count());

    // 10. Activity & Gmail SMTP Feed + Upcoming Interviews
    $emailTotal = $this->safeCount(fn() => EmailLog::count());
    $emailSent = $this->safeCount(fn() => EmailLog::where('status', 'sent')->count());
    $emailFailed = $this->safeCount(fn() => EmailLog::where('status', 'failed')->count());
    $emailRate = $emailTotal > 0 ? round(($emailSent / $emailTotal) * 100, 1) : 100.0;

    $recentEmailLogs = $this->safeGet(fn() => EmailLog::latest()->take(5)->get());
    $upcomingInterviews = $this->safeGet(fn() => Interview::with(['application.user', 'application.job'])
      ->where('interview_date', '>=', now())
      ->orderBy('interview_date')
      ->take(4)
      ->get());

    return view('admin.index', [
      'totalJobs' => $totalJobs,
      'activeJobs' => $activeJobs,
      'pendingJobs' => $pendingJobs,
      'lockedJobs' => $lockedJobs,
      'totalUsers' => $totalUsers,
      'totalEmployers' => $totalEmployers,
      'pendingEmployers' => $pendingEmployers,
      'totalApplications' => $totalApplications,
      'totalResumes' => $totalResumes,
      'totalSavedJobs' => $totalSavedJobs,
      'avgAiMatch' => $avgAiMatch,
      'jobsGrowthPct' => $jobsGrowthPct,
      'usersGrowthPct' => $usersGrowthPct,
      'employersGrowthPct' => $employersGrowthPct,
      'appsGrowthPct' => $appsGrowthPct,
      'sparkJobs' => $sparkJobs,
      'sparkUsers' => $sparkUsers,
      'sparkEmployers' => $sparkEmployers,
      'sparkApps' => $sparkApps,
      'activeRange' => $trend['range'],
      'trendLabel' => $trend['label'],
      'trendDates' => $trend['dates'],
      'trendJobs' => $trend['jobs'],
      'trendApps' => $trend['apps'],
      'careerLabels' => $careerLabels,
      'careerSeries' => $careerSeries,
      'provinceLabels' => $provinceLabels,
      'provinceSeries' => $provinceSeries,
      'funnelApplied' => $funnelApplied,
      'funnelViewed' => $funnelViewed,
      'funnelInterview' => $funnelInterview,
      'funnelOffer' => $funnelOffer,
      'funnelHired' => $funnelHired,
      'staleJobsCount' => $staleJobsCount,
      'zeroApplyJobsCount' => $zeroApplyJobsCount,
      'unviewedOldAppsCount' => $unviewedOldAppsCount,
      'avgAppsPerJob' => $avgAppsPerJob,
      'cvViewRate' => $cvViewRate,
      'offerAccepted' => $offerAccepted,
      'offerResponded' => $offerResponded,
      'offerAcceptRate' => $offerAcceptRate,
      'openToWorkCount' => $openToWorkCount,
      'topEmployers' => $topEmployers,
      'topJobs' => $topJobs,
      'topJobsAiMap' => $topJobsAiMap,
      'pendingJobsQueue' => $pendingJobsQueue,
      'pendingEmployersQueue' => $pendingEmployersQueue,
      'pendingReportsQueue' => $pendingReportsQueue,
      'pendingReportsCount' => $pendingReportsCount,
      'pendingUserReportsQueue' => $pendingUserReportsQueue,
      'pendingUserReportsCount' => $pendingUserReportsCount,
      'emailTotal' => $emailTotal,
      'emailSent' => $emailSent,
      'emailFailed' => $emailFailed,
      'emailRate' => $emailRate,
      'recentEmailLogs' => $recentEmailLogs,
      'upcomingInterviews' => $upcomingInterviews,
    ]);
  }

  /**
   * Trang AI Sàng lọc & Phân tích Kho CV phù hợp cho từng tin tuyển dụng (Admin)
   */
  public function aiTalentMatch(Request $request, TalentMatchService $talentMatch)
  {
    $activeJobs = Job::with(['career', 'user'])
      ->where('status', 1)
      ->withCount('applications')
      ->latest()
      ->get();

    $allResumes = Resume::query()
      ->select('resumes.*')
      ->join('users', 'resumes.user_id', '=', 'users.id')
      ->where('users.role', 'user')
      ->where('users.status', 1)
      ->with('user')
      ->orderBy('resumes.is_default', 'DESC')
      ->orderBy('resumes.updated_at', 'DESC')
      ->get();

    // Ma trận tổng quan: mỗi tin tuyển dụng có bao nhiêu CV phù hợp trong kho
    $jobMatrixJobs = $activeJobs->take(15);
    $jobMatrixMap = $talentMatch->summarizeJobsAgainstPool($jobMatrixJobs, $allResumes);

    $selectedJob = null;
    if ($request->filled('job_id')) {
      $selectedJob = $activeJobs->firstWhere('id', (int) $request->job_id);
    }
    if (!$selectedJob && $activeJobs->isNotEmpty()) {
      $selectedJob = $activeJobs->first();
    }

    $analysis = $selectedJob
      ? $talentMatch->analyzePoolForJob($selectedJob, $allResumes)
      : null;

    $tierFilter = $request->get('tier', 'all');

    return view('admin.ai_talent_match', [
      'activeJobs' => $activeJobs,
      'jobMatrixJobs' => $jobMatrixJobs,
      'jobMatrixMap' => $jobMatrixMap,
      'selectedJob' => $selectedJob,
      'analysis' => $analysis,
      'tierFilter' => $tierFilter,
      'totalPoolResumes' => $allResumes->count(),
    ]);
  }

  /**
   * AJAX: Phân tích nhận định chuyên sâu nguồn CV bằng Google Gemini AI
   */
  public function aiTalentDeepAnalyze(Request $request, TalentMatchService $talentMatch)
  {
    $job = Job::with(['career', 'user'])->findOrFail((int) $request->input('job_id'));
    $analysis = $talentMatch->analyzePoolForJob($job);
    $result = $talentMatch->summarizePoolWithGemini($job, $analysis);

    return response()->json([
      'status' => true,
      'source' => $result['source'],
      'summary' => $result['summary'],
      'matched_count' => $analysis['matched_count'],
      'high_count' => $analysis['high_count'],
      'total_pool' => $analysis['total_pool'],
      'match_rate' => $analysis['match_rate'],
    ]);
  }

  /**
   * AJAX endpoint to dynamically update the dashboard trend chart
   */
  public function trendData(Request $request)
  {
    $range = $request->get('range', '30d');
    $trend = $this->buildTrendSeries($range, $request->get('from_date'), $request->get('to_date'));
    return response()->json($trend);
  }

  /**
   * Topbar Global Quick Search across Jobs, Employers, Candidates
   */
  public function quickSearch(Request $request)
  {
    $q = trim((string) $request->get('q', ''));
    if (mb_strlen($q) < 2) {
      return response()->json(['jobs' => [], 'employers' => [], 'users' => []]);
    }

    $jobs = Job::where('title', 'like', "%{$q}%")
      ->orWhere('company_name', 'like', "%{$q}%")
      ->latest()
      ->take(4)
      ->get(['id', 'title', 'company_name', 'status'])
      ->map(fn($j) => [
        'id' => $j->id,
        'title' => $j->title,
        'sub' => $j->company_name ?: 'Doanh nghiệp',
        'status' => (int) $j->status,
        'url' => route('admin.edit.job', $j->id),
      ]);

    $employers = User::where('role', 'employer')
      ->where(function ($query) use ($q) {
        $query->where('fullname', 'like', "%{$q}%")
          ->orWhere('email', 'like', "%{$q}%")
          ->orWhereHas('company', function ($cq) use ($q) {
            $cq->where('company_name', 'like', "%{$q}%");
          });
      })
      ->latest()
      ->take(3)
      ->get(['id', 'fullname', 'email', 'status'])
      ->map(fn($e) => [
        'id' => $e->id,
        'title' => $e->company_name ?: $e->fullname,
        'sub' => $e->email,
        'status' => (int) $e->status,
        'url' => route('admin.edit.employer', $e->id),
      ]);

    $users = User::where('role', 'user')
      ->where(function ($query) use ($q) {
        $query->where('fullname', 'like', "%{$q}%")
          ->orWhere('email', 'like', "%{$q}%");
      })
      ->latest()
      ->take(3)
      ->get(['id', 'fullname', 'email'])
      ->map(fn($u) => [
        'id' => $u->id,
        'title' => $u->fullname ?: 'Ứng viên',
        'sub' => $u->email,
        'url' => route('admin.edit.user', $u->id),
      ]);

    return response()->json([
      'jobs' => $jobs,
      'employers' => $employers,
      'users' => $users,
    ]);
  }

  /**
   * 1-Click Quick Approve Job from Dashboard Moderation Queue
   */
  public function quickApproveJob($id)
  {
    $job = Job::findOrFail($id);
    $wasApprovedBefore = ((int) $job->status === 1);
    $job->status = 1;
    $job->save();

    if (!$wasApprovedBefore && !empty($job->user_id)) {
      try {
        $employerId = (int) $job->user_id;
        $employer = User::find($employerId);
        $companyName = $job->company_name ?: ($employer->company_name ?? 'Doanh nghiệp');
        $followerIds = CompanyFollower::where('employer_id', $employerId)->pluck('user_id');
        foreach ($followerIds as $followerId) {
          DB::table('notifications')->insert([
            'id' => (string) Str::uuid(),
            'type' => 'new_company_job',
            'notifiable_type' => User::class,
            'notifiable_id' => $followerId,
            'data' => json_encode([
              'employer_id' => $employerId,
              'company_name' => $companyName,
              'employer_image' => $employer->image ?? null,
              'job_id' => $job->id,
              'job_title' => $job->title,
              'message' => "Công ty bạn đang theo dõi ({$companyName}) vừa đăng tuyển vị trí mới: {$job->title}",
            ], JSON_UNESCAPED_UNICODE),
            'read_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
          ]);
        }
      } catch (\Throwable $e) {
      }
    }

    toastr()->success('Đã phê duyệt và hiển thị công khai tin tuyển dụng!', ' ');
    return redirect()->back();
  }

  /**
   * 1-Click Quick Lock/Reject Job from Dashboard Moderation Queue
   */
  public function quickLockJob($id)
  {
    $job = Job::findOrFail($id);
    $job->status = 2;
    $job->save();

    toastr()->warning('Đã khóa/từ chối tin tuyển dụng.', ' ');
    return redirect()->back();
  }

  private function calcGrowth(int $current, int $previous): float
  {
    if ($previous === 0) {
      return $current > 0 ? 100.0 : 0.0;
    }
    return round((($current - $previous) / $previous) * 100, 1);
  }

  private function safeCount(callable $fn): int
  {
    try {
      return (int) $fn();
    } catch (\Throwable $e) {
      return 0;
    }
  }

  private function safeGet(callable $fn)
  {
    try {
      return $fn();
    } catch (\Throwable $e) {
      return collect();
    }
  }

  private function buildTrendSeries(string $range, ?string $fromDate = null, ?string $toDate = null): array
  {
    $today = Carbon::today();
    $dates = [];
    $jobs = [];
    $apps = [];

    if ($range === '7d') {
      $start = $today->copy()->subDays(6);
      $end = $today->copy();
      $label = '7 ngày gần nhất';
      $byMonth = false;
    } elseif ($range === 'month') {
      $start = $today->copy()->startOfMonth();
      $end = $today->copy();
      $label = 'Tháng ' . $today->format('m/Y');
      $byMonth = false;
    } elseif ($range === '6m') {
      $start = $today->copy()->subMonths(5)->startOfMonth();
      $end = $today->copy()->endOfMonth();
      $label = '6 tháng gần nhất';
      $byMonth = true;
    } elseif ($range === '12m') {
      $start = $today->copy()->subMonths(11)->startOfMonth();
      $end = $today->copy()->endOfMonth();
      $label = '12 tháng gần nhất';
      $byMonth = true;
    } elseif ($range === 'custom' && $fromDate && $toDate) {
      try {
        $start = Carbon::parse($fromDate)->startOfDay();
        $end = Carbon::parse($toDate)->endOfDay();
        if ($start->gt($end)) {
          [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
        }
        $diffDays = $start->diffInDays($end);
        $byMonth = $diffDays > 62;
        $label = $start->format('d/m/Y') . ' – ' . $end->format('d/m/Y');
      } catch (\Throwable $e) {
        $range = '30d';
        $start = $today->copy()->subDays(29);
        $end = $today->copy();
        $label = '30 ngày gần nhất';
        $byMonth = false;
      }
    } else {
      $range = '30d';
      $start = $today->copy()->subDays(29);
      $end = $today->copy();
      $label = '30 ngày gần nhất';
      $byMonth = false;
    }

    if ($byMonth) {
      $cursor = $start->copy()->startOfMonth();
      $endMonth = $end->copy()->startOfMonth();
      while ($cursor->lte($endMonth)) {
        $dates[] = $cursor->format('m/Y');
        $jobs[] = Job::whereYear('created_at', $cursor->year)->whereMonth('created_at', $cursor->month)->count();
        $apps[] = JobApplication::whereYear('created_at', $cursor->year)->whereMonth('created_at', $cursor->month)->count();
        $cursor->addMonth();
      }
    } else {
      $jobsByDay = Job::selectRaw('DATE(created_at) as d, COUNT(*) as c')
        ->whereBetween('created_at', [$start->copy()->startOfDay(), $end->copy()->endOfDay()])
        ->groupBy('d')
        ->pluck('c', 'd');

      $appsByDay = JobApplication::selectRaw('DATE(created_at) as d, COUNT(*) as c')
        ->whereBetween('created_at', [$start->copy()->startOfDay(), $end->copy()->endOfDay()])
        ->groupBy('d')
        ->pluck('c', 'd');

      $cursor = $start->copy()->startOfDay();
      $endDay = $end->copy()->startOfDay();
      while ($cursor->lte($endDay)) {
        $key = $cursor->format('Y-m-d');
        $dates[] = $cursor->format('d/m');
        $jobs[] = (int) ($jobsByDay[$key] ?? 0);
        $apps[] = (int) ($appsByDay[$key] ?? 0);
        $cursor->addDay();
      }
    }

    return [
      'range' => $range,
      'label' => $label,
      'dates' => $dates,
      'jobs' => $jobs,
      'apps' => $apps,
      'totalJobsRange' => array_sum($jobs),
      'totalAppsRange' => array_sum($apps),
    ];
  }
}
