<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Carbon\Carbon;
use App\Models\Job;
use App\Models\JobApply;

class AppServiceProvider extends ServiceProvider
{
  /**
   * Register any application services.
   */
  public function register(): void
  {
    //
  }

  /**
   * Bootstrap any application services.
   */
  public function boot(): void
  {
    if (app()->environment('production')) {
      URL::forceScheme('https');
    }

    // Thiết lập ngôn ngữ mặc định của Carbon là tiếng Việt
    Carbon::setLocale('vi');
    Paginator::useBootstrapFive();

    // Chia sẻ số lượng thông báo cần duyệt cho các trang admin (tối ưu static cache trong cùng 1 request)
    View::composer(['admin.*', 'admin.body.sidebar', 'admin.body.header'], function ($view) {
      static $sharedCounts = null;
      if ($sharedCounts === null) {
        try {
          $sharedCounts = [
            'adminPendingJobsCount' => Job::where('status', 0)->count(),
            'adminPendingApplicationsCount' => JobApply::where('status', 0)->count(),
            'adminPendingEmployersCount' => \App\Models\User::where('role', 'employer')->where('status', 0)->count(),
          ];
        } catch (\Throwable $e) {
          $sharedCounts = [
            'adminPendingJobsCount' => 0,
            'adminPendingApplicationsCount' => 0,
            'adminPendingEmployersCount' => 0,
          ];
        }
      }

      $view->with($sharedCounts);
    });
  }
}
