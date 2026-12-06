@php
  $pendingJobs = $adminPendingJobsCount ?? 0;
  $pendingEmployers = $adminPendingEmployersCount ?? 0;
  $pendingApplies = $adminPendingApplicationsCount ?? 0;

  $pendingJobReportsCount = 0;
  $pendingUserReportsCount = 0;
  $pendingOrdersCount = 0;
  try {
    $pendingJobReportsCount = \Illuminate\Support\Facades\DB::table('job_reports')->where('status', 'pending')->count();
    $pendingUserReportsCount = \App\Models\UserReport::where('status', 0)->count();
    if (\Illuminate\Support\Facades\Schema::hasTable('employer_orders')) {
      $pendingOrdersCount = \App\Models\EmployerOrder::where('status', 'pending')->count();
    }
  } catch (\Throwable $e) {
  }
@endphp

<div class="sidenav-menu">
  <!-- Brand Logo (Admin Portal — Style B) -->
  <a href="{{ route('admin.home') }}" class="ap-brand">
    <span class="ap-brand-icon">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
        <polygon points="12 2 22 8.5 22 15.5 12 22 2 15.5 2 8.5 12 2"></polygon>
        <polyline points="12 22 12 15.5"></polyline>
        <polyline points="22 8.5 12 15.5 2 8.5"></polyline>
      </svg>
    </span>
    <span class="ap-brand-text">
      <span class="ap-brand-name">Admin Portal</span>
      <span class="ap-brand-sub">Quản trị tuyển dụng</span>
    </span>
  </a>

  <!-- Sidebar Hover Toggle & Mobile Close -->
  <button class="button-sm-hover" aria-label="Thu gọn menu">
    {!! file_get_contents(public_path('admin/icon/circle-arrow-left.svg')) !!}
  </button>
  <button class="button-close-fullsidebar" aria-label="Đóng menu">
    <i class="ti ti-x align-middle"></i>
  </button>

  <div data-simplebar>
    <ul class="side-nav">
      <!-- NHÓM 1: ĐIỀU HÀNH -->
      <li class="ap-nav-section">Điều hành</li>
      <li class="side-nav-item">
        <a href="{{ route('admin.home') }}" class="side-nav-link {{ request()->routeIs('admin.home') ? 'active' : '' }}">
          <span class="menu-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="3" width="7" height="9" rx="1.5"></rect>
              <rect x="14" y="3" width="7" height="5" rx="1.5"></rect>
              <rect x="14" y="12" width="7" height="9" rx="1.5"></rect>
              <rect x="3" y="16" width="7" height="5" rx="1.5"></rect>
            </svg>
          </span>
          <span class="menu-text">Tổng quan</span>
        </a>
      </li>

      <!-- NHÓM 2: KIỂM DUYỆT -->
      <li class="ap-nav-section">Kiểm duyệt</li>
      <li class="side-nav-item">
        <a href="{{ route('admin.job') }}" class="side-nav-link {{ request()->routeIs('admin.job') || request()->routeIs('admin.job.*') || request()->routeIs('admin.edit.job*') ? 'active' : '' }}">
          <span class="menu-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="2" y="7" width="20" height="14" rx="2"></rect>
              <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"></path>
            </svg>
          </span>
          <span class="menu-text">Việc làm</span>
          @if ($pendingJobs > 0)
            <span class="ap-nav-badge ap-nav-badge-danger" title="{{ $pendingJobs }} việc làm chờ duyệt">{{ $pendingJobs }}</span>
          @endif
        </a>
      </li>
      <li class="side-nav-item">
        <a href="{{ route('admin.employer') }}" class="side-nav-link {{ request()->routeIs('admin.employer*') || request()->routeIs('admin.edit.employer*') ? 'active' : '' }}">
          <span class="menu-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 21h18"></path>
              <path d="M5 21V7l8-4v18"></path>
              <path d="M19 21V11l-6-4"></path>
              <path d="M9 9v.01"></path>
              <path d="M9 12v.01"></path>
              <path d="M9 15v.01"></path>
            </svg>
          </span>
          <span class="menu-text">Nhà tuyển dụng</span>
          @if ($pendingEmployers > 0)
            <span class="ap-nav-badge ap-nav-badge-warn" title="{{ $pendingEmployers }} nhà tuyển dụng chờ xác minh">{{ $pendingEmployers }}</span>
          @endif
        </a>
      </li>
      <li class="side-nav-item">
        <a href="{{ route('admin.orders.index') }}" class="side-nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
          <span class="menu-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="2" y="5" width="20" height="14" rx="2"></rect>
              <line x1="2" y1="10" x2="22" y2="10"></line>
            </svg>
          </span>
          <span class="menu-text">Đơn hàng & Doanh thu</span>
          @if ($pendingOrdersCount > 0)
            <span class="ap-nav-badge ap-nav-badge-danger" title="{{ $pendingOrdersCount }} đơn chờ duyệt">{{ $pendingOrdersCount }}</span>
          @endif
        </a>
      </li>

      <!-- NHÓM 3: QUẢN LÝ -->
      <li class="ap-nav-section">Quản lý</li>
      <li class="side-nav-item">
        <a href="{{ route('admin.user') }}" class="side-nav-link {{ request()->routeIs('admin.user*') || request()->routeIs('admin.edit.user*') ? 'active' : '' }}">
          <span class="menu-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
              <circle cx="9" cy="7" r="4"></circle>
              <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
              <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
            </svg>
          </span>
          <span class="menu-text">Ứng viên</span>
        </a>
      </li>
      <li class="side-nav-item">
        <a href="{{ route('admin.apply.job') }}" class="side-nav-link {{ request()->routeIs('admin.apply.job*') ? 'active' : '' }}">
          <span class="menu-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
              <polyline points="14 2 14 8 20 8"></polyline>
              <path d="M9 15l2 2 4-4"></path>
            </svg>
          </span>
          <span class="menu-text">Ứng tuyển</span>
          @if ($pendingApplies > 0)
            <span class="ap-nav-badge ap-nav-badge-slate" title="{{ $pendingApplies }} hồ sơ chờ xử lý">{{ $pendingApplies }}</span>
          @endif
        </a>
      </li>
      <li class="side-nav-item">
        <a href="{{ route('admin.career') }}" class="side-nav-link {{ request()->routeIs('admin.career*') || request()->routeIs('admin.*career*') ? 'active' : '' }}">
          <span class="menu-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M4 4h6v6H4z"></path>
              <path d="M14 4h6v6h-6z"></path>
              <path d="M4 14h6v6H4z"></path>
              <path d="M17 17m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"></path>
            </svg>
          </span>
          <span class="menu-text">Ngành nghề</span>
        </a>
      </li>
      <li class="side-nav-item">
        <a href="{{ route('admin.jobType') }}" class="side-nav-link {{ request()->routeIs('admin.jobType*') ? 'active' : '' }}">
          <span class="menu-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="9"></circle>
              <polyline points="12 7 12 12 15 15"></polyline>
            </svg>
          </span>
          <span class="menu-text">Hình thức làm việc</span>
        </a>
      </li>
      <li class="side-nav-item">
        <a href="{{ route('admin.banner.index') }}" class="side-nav-link {{ request()->routeIs('admin.banner.*') ? 'active' : '' }}">
          <span class="menu-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
              <line x1="8" y1="21" x2="16" y2="21"></line>
              <line x1="12" y1="17" x2="12" y2="21"></line>
            </svg>
          </span>
          <span class="menu-text">Banner quảng cáo</span>
        </a>
      </li>

      <!-- NHÓM 4: HỖ TRỢ & NỘI DUNG -->
      <li class="ap-nav-section">Hỗ trợ & Nội dung</li>
      <li class="side-nav-item">
        <a href="{{ route('admin.reports') }}" class="side-nav-link {{ request()->routeIs('admin.reports*') ? 'active' : '' }}">
          <span class="menu-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"></path>
              <line x1="4" y1="22" x2="4" y2="15"></line>
            </svg>
          </span>
          <span class="menu-text">Báo cáo vi phạm</span>
          @if ($pendingJobReportsCount > 0)
            <span class="ap-nav-badge ap-nav-badge-danger" title="{{ $pendingJobReportsCount }} báo cáo chờ xử lý">{{ $pendingJobReportsCount }}</span>
          @endif
        </a>
      </li>
      <li class="side-nav-item">
        <a href="{{ route('admin.userReports') }}" class="side-nav-link {{ request()->routeIs('admin.userReports*') ? 'active' : '' }}">
          <span class="menu-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 18v-6a9 9 0 0 1 18 0v6"></path>
              <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path>
            </svg>
          </span>
          <span class="menu-text">CSKH & Phản ánh</span>
          @if ($pendingUserReportsCount > 0)
            <span class="ap-nav-badge ap-nav-badge-danger" title="{{ $pendingUserReportsCount }} phản ánh chờ xử lý">{{ $pendingUserReportsCount }}</span>
          @endif
        </a>
      </li>
      <li class="side-nav-item">
        <a href="{{ route('admin.handbook.index') }}" class="side-nav-link {{ request()->routeIs('admin.handbook.*') ? 'active' : '' }}">
          <span class="menu-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
              <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
            </svg>
          </span>
          <span class="menu-text">Cẩm nang</span>
        </a>
      </li>
      <li class="side-nav-item">
        <a href="{{ route('admin.mbtiQuestions.index') }}" class="side-nav-link {{ request()->routeIs('admin.mbtiQuestions*') ? 'active' : '' }}">
          <span class="menu-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="10"></circle>
              <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"></polygon>
            </svg>
          </span>
          <span class="menu-text">Trắc nghiệm MBTI</span>
        </a>
      </li>
    </ul>
    <div class="clearfix"></div>
  </div>
</div>
