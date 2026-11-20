<div class="sidenav-menu">
  <!-- Brand Logo -->
  <a href="{{ route('admin.home') }}" class="logo">
    <span class="logo-light">
      <span class="logo-lg"><img src="{{ asset('admin/images/logo-sm.png') }}" alt="logo"></span>
      <span class="logo-sm"><img src="{{ asset('admin/images/logo-sm.png') }}" alt="small logo"></span>
    </span>
    <span class="logo-dark">
      <span class="logo-lg"><img src="{{ asset('admin/images/logo-dark.png') }}" alt="dark logo"></span>
      <span class="logo-sm"><img src="{{ asset('admin/images/logo-sm.png') }}" alt="small logo"></span>
    </span>
  </a>
  <!-- Sidebar Hover Menu Toggle Button -->
  <button class="button-sm-hover">
    {!! file_get_contents(public_path('admin/icon/circle-arrow-left.svg')) !!}
  </button>
  <!-- Full Sidebar Menu Close Button -->
  <button class="button-close-fullsidebar">
    <i class="ti ti-x align-middle"></i>
  </button>
  <div data-simplebar>
    <!--- Sidenav Menu -->
    <ul class="side-nav">
      <li class="side-nav-item">
        <a href="{{ route('admin.home') }}" class="side-nav-link {{ request()->routeIs('admin.home') ? 'active' : '' }}">
          <span class="menu-icon">
            {!! file_get_contents(public_path('admin/icon/dashboard.svg')) !!}
          </span>
          <span class="menu-text"> Tổng quan </span>
        </a>
      </li>
      <li class="side-nav-item">
        <a href="{{ route('admin.career') }}" class="side-nav-link {{ request()->routeIs('admin.career*') || request()->routeIs('admin.*career*') ? 'active' : '' }}">
          <span class="menu-icon">
            {!! file_get_contents(public_path('admin/icon/category.svg')) !!}
          </span>
          <span class="menu-text"> Ngành nghề </span>
        </a>
      </li>
      <li class="side-nav-item">
        <a href="{{ route('admin.jobType') }}" class="side-nav-link {{ request()->routeIs('admin.jobType*') ? 'active' : '' }}">
          <span class="menu-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="9"></circle>
              <polyline points="12 7 12 12 15 15"></polyline>
            </svg>
          </span>
          <span class="menu-text"> Hình thức làm việc </span>
        </a>
      </li>
      <li class="side-nav-item">
        <a href="{{ route('admin.job') }}" class="side-nav-link {{ request()->routeIs('admin.job') || request()->routeIs('admin.job.*') || request()->routeIs('admin.edit.job*') ? 'active' : '' }}">
          <span class="menu-icon">
            {!! file_get_contents(public_path('admin/icon/briefcase-2.svg')) !!}
          </span>
          <span class="menu-text"> Việc làm </span>
          @php
            $pendingJobs = $adminPendingJobsCount ?? 0;
          @endphp
          @if ($pendingJobs > 0)
            <span class="badge rounded-pill bg-danger ms-auto fs-11 px-2 py-0.5 fw-semibold" title="{{ $pendingJobs }} việc làm chờ duyệt">{{ $pendingJobs }}</span>
          @endif
        </a>
      </li>
      <li class="side-nav-item">
        <a href="{{ route('admin.banner.index') }}" class="side-nav-link {{ request()->routeIs('admin.banner.*') ? 'active' : '' }}">
          <span class="menu-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
              <line x1="8" y1="21" x2="16" y2="21"></line>
              <line x1="12" y1="17" x2="12" y2="21"></line>
            </svg>
          </span>
          <span class="menu-text"> Banner quảng cáo </span>
        </a>
      </li>

      <li class="side-nav-item">
        <a href="{{ route('admin.user') }}" class="side-nav-link {{ request()->routeIs('admin.user*') || request()->routeIs('admin.edit.user*') ? 'active' : '' }}">
          <span class="menu-icon">
            {!! file_get_contents(public_path('admin/icon/users.svg')) !!}
          </span>
          <span class="menu-text"> Ứng viên </span>
        </a>
      </li>
      <li class="side-nav-item">
        <a href="{{ route('admin.employer') }}" class="side-nav-link {{ request()->routeIs('admin.employer*') || request()->routeIs('admin.edit.employer*') ? 'active' : '' }}">
          <span class="menu-icon">
            {!! file_get_contents(public_path('admin/icon/building.svg')) !!}
          </span>
          <span class="menu-text"> Nhà tuyển dụng </span>
          @php
            $pendingEmployers = $adminPendingEmployersCount ?? 0;
          @endphp
          @if ($pendingEmployers > 0)
            <span class="badge rounded-pill bg-danger ms-auto fs-11 px-2 py-0.5 fw-semibold" title="{{ $pendingEmployers }} nhà tuyển dụng chờ duyệt">{{ $pendingEmployers }}</span>
          @endif
        </a>
      </li>
      <li class="side-nav-item">
        <a href="{{ route('admin.apply.job') }}" class="side-nav-link {{ request()->routeIs('admin.apply.job*') ? 'active' : '' }}">
          <span class="menu-icon">
            {!! file_get_contents(public_path('admin/icon/file-cv.svg')) !!}
          </span>
          <span class="menu-text"> Ứng tuyển </span>
          @php
            $pendingApplies = $adminPendingApplicationsCount ?? 0;
          @endphp
          @if ($pendingApplies > 0)
            <span class="badge rounded-pill bg-warning text-dark ms-auto fs-11 px-2 py-0.5 fw-semibold" title="{{ $pendingApplies }} hồ sơ chờ duyệt">{{ $pendingApplies }}</span>
          @endif
        </a>
      </li>
      <li class="side-nav-item">
        <a href="{{ route('admin.handbook.index') }}" class="side-nav-link {{ request()->routeIs('admin.handbook.*') ? 'active' : '' }}">
          <span class="menu-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
              <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
            </svg>
          </span>
          <span class="menu-text"> Cẩm nang nghề nghiệp </span>
        </a>
      </li>
      <li class="side-nav-item">
        <a href="{{ route('admin.reports') }}" class="side-nav-link {{ request()->routeIs('admin.reports*') ? 'active' : '' }}">
          <span class="menu-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"></path>
              <line x1="4" y1="22" x2="4" y2="15"></line>
            </svg>
          </span>
          <span class="menu-text"> Báo cáo vi phạm </span>
          @php
            $pendingJobReportsCount = 0;
            try {
              $pendingJobReportsCount = \Illuminate\Support\Facades\DB::table('job_reports')
                ->where('status', 'pending')
                ->count();
            } catch (\Throwable $e) {
              $pendingJobReportsCount = 0;
            }
          @endphp
          @if ($pendingJobReportsCount > 0)
            <span class="badge rounded-pill bg-danger ms-auto fs-11 px-2 py-0.5 fw-semibold" title="{{ $pendingJobReportsCount }} báo cáo vi phạm chờ xử lý">{{ $pendingJobReportsCount }}</span>
          @endif
        </a>
      </li>

      <li class="side-nav-item">
        <a href="{{ route('admin.userReports') }}" class="side-nav-link {{ request()->routeIs('admin.userReports*') ? 'active' : '' }}">
          <span class="menu-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 18v-6a9 9 0 0 1 18 0v6"></path>
              <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path>
            </svg>
          </span>
          <span class="menu-text"> CSKH & Phản ánh </span>
          @php
            $pendingUserReportsCount = 0;
            try {
              $pendingUserReportsCount = \App\Models\UserReport::where('status', 0)->count();
            } catch (\Throwable $e) {
              $pendingUserReportsCount = 0;
            }
          @endphp
          @if ($pendingUserReportsCount > 0)
            <span class="badge rounded-pill bg-danger ms-auto fs-11 px-2 py-0.5 fw-semibold" title="{{ $pendingUserReportsCount }} phản ánh CSKH chờ xử lý">{{ $pendingUserReportsCount }}</span>
          @endif
        </a>
      </li>

      <li class="side-nav-item">
        <a href="{{ route('admin.mbtiQuestions.index') }}" class="side-nav-link {{ request()->routeIs('admin.mbtiQuestions*') ? 'active' : '' }}">
          <span class="menu-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="10"></circle>
              <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"></polygon>
            </svg>
          </span>
          <span class="menu-text"> Trắc nghiệm MBTI </span>
        </a>
      </li>

      {{-- <li class="side-nav-item">
        <a data-bs-toggle="collapse" href="#sidebarHospital" aria-expanded="false" aria-controls="sidebarHospital"
          class="side-nav-link">
          <span class="menu-icon">
            {!! file_get_contents(public_path('admin/icon/dashboard.svg')) !!}
          </span>
          <span class="menu-text"> Hospital</span>
          <span class="menu-arrow"></span>
        </a>
        <div class="collapse" id="sidebarHospital">
          <ul class="sub-menu">
            <li class="side-nav-item">
              <a href="apps-hospital-doctors.html" class="side-nav-link">
                <span class="menu-text">Doctors</span>
              </a>
            </li>
          </ul>
        </div>
      </li> --}}
    </ul>
    <div class="clearfix"></div>
  </div>
</div>
