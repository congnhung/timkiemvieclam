<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Careers;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\Resume;
use App\Models\SavedJob;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
  public function __construct()
  {
    // Kiểm tra xem người dùng có phải là admin không
    $this->middleware('auth');
    $this->middleware(function ($request, $next) {
      if (Auth::user()->role !== 'admin') {
        return redirect()->route('account.profile');  // Hoặc trang khác nếu không phải admin
      }
      return $next($request);
    });
  }

  public function index()
  {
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

    // Top ngành nghề cho biểu đồ tròn (Donut Chart)
    $topCareers = Careers::withCount('jobs')
      ->orderByDesc('jobs_count')
      ->take(5)
      ->get();
    $careerLabels = $topCareers->pluck('name')->toArray();
    $careerSeries = $topCareers->pluck('jobs_count')->toArray();

    // Xu hướng 7 ngày gần nhất (Việc làm & Ứng tuyển)
    $trendDates = [];
    $trendJobs = [];
    $trendApps = [];
    for ($i = 6; $i >= 0; $i--) {
      $date = Carbon::today()->subDays($i);
      $trendDates[] = $date->format('d/m');
      $trendJobs[] = Job::whereDate('created_at', $date)->count();
      $trendApps[] = JobApplication::whereDate('created_at', $date)->count();
    }

    return view('admin.index', compact(
      'totalJobs',
      'activeJobs',
      'pendingJobs',
      'lockedJobs',
      'totalUsers',
      'totalEmployers',
      'pendingEmployers',
      'totalApplications',
      'totalResumes',
      'totalSavedJobs',
      'avgAiMatch',
      'careerLabels',
      'careerSeries',
      'trendDates',
      'trendJobs',
      'trendApps'
    ));
  }
}
