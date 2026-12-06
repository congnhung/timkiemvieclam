<header class="app-topbar">
  <div class="page-container topbar-menu">
    <div class="d-flex align-items-center gap-3">
      <!-- Sidebar Toggle Button -->
      <button class="sidenav-toggle-button px-2" aria-label="Bật/tắt menu">
        <i class="ti ti-menu-deep fs-24"></i>
      </button>

      <!-- Global Quick Search -->
      <div class="ap-search-wrap">
        <i class="ti ti-search ap-search-icon"></i>
        <input
          type="text"
          id="apGlobalSearch"
          class="ap-search-input"
          placeholder="Tìm nhanh việc làm, ứng viên, doanh nghiệp..."
          autocomplete="off"
        />
        <div id="apSearchResults" class="ap-search-results"></div>
      </div>
    </div>

    <div class="d-flex align-items-center gap-2">
      <!-- Quick Export Dropdown -->
      <div class="dropdown d-none d-md-block">
        <button class="ap-btn-export dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="ti ti-file-spreadsheet fs-17"></i>
          <span>Xuất báo cáo</span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow-sm border mt-2" style="min-width: 220px; border-radius: 12px;">
          <li><h6 class="dropdown-header fs-11 text-uppercase text-muted">Xuất dữ liệu Excel (CSV)</h6></li>
          <li>
            <a class="dropdown-item py-2 d-flex align-items-center gap-2" href="{{ route('admin.export.jobs') }}">
              <i class="ti ti-briefcase text-success fs-16"></i> Danh sách việc làm
            </a>
          </li>
          <li>
            <a class="dropdown-item py-2 d-flex align-items-center gap-2" href="{{ route('admin.export.employers') }}">
              <i class="ti ti-building text-warning fs-16"></i> Danh sách nhà tuyển dụng
            </a>
          </li>
          <li>
            <a class="dropdown-item py-2 d-flex align-items-center gap-2" href="{{ route('admin.export.users') }}">
              <i class="ti ti-users text-info fs-16"></i> Danh sách ứng viên
            </a>
          </li>
          <li>
            <a class="dropdown-item py-2 d-flex align-items-center gap-2" href="{{ route('admin.export.applications') }}">
              <i class="ti ti-file-check text-primary fs-16"></i> Hồ sơ ứng tuyển
            </a>
          </li>
        </ul>
      </div>

      <!-- Light / Dark Theme Toggle -->
      <button type="button" id="apThemeToggle" class="ap-theme-toggle" title="Chuyển chế độ Sáng / Tối">
        <i id="apThemeIcon" class="ti ti-moon fs-19"></i>
      </button>

      <!-- Notification Dropdown -->
      <div class="topbar-item">
        <div class="dropdown">
          @php
            $unreadNotis = auth()->check() ? auth()->user()->unreadNotifications : collect();
            $unreadCount = $unreadNotis->count();
            $headerPendingJobs = $adminPendingJobsCount ?? 0;
            $headerPendingEmployers = $adminPendingEmployersCount ?? 0;
            $totalPending = $headerPendingJobs + $headerPendingEmployers;
            $bellCount = max($unreadCount, $totalPending);
          @endphp
          <button class="topbar-link dropdown-toggle drop-arrow-none position-relative" data-bs-toggle="dropdown"
            data-bs-offset="0,20" type="button" data-bs-auto-close="outside" aria-haspopup="false"
            aria-expanded="false" title="Thông báo hệ thống">
            <i class="ti ti-bell fs-22"></i>
            @if ($bellCount > 0)
              <span class="alert-count position-absolute">{{ $bellCount }}</span>
            @endif
          </button>
          <div class="dropdown-menu p-0 dropdown-menu-end shadow-lg border" style="min-width: 420px; width: 430px; max-width: 95vw; border-radius: 12px; overflow: hidden;">
            <div class="p-3 border-bottom d-flex align-items-center justify-content-between gap-2">
              <h6 class="m-0 fs-15 fw-semibold">Thông báo hệ thống</h6>
              <div class="d-flex align-items-center gap-1.5">
                @if ($headerPendingJobs > 0)
                  <span class="badge bg-danger-subtle text-danger fs-11 px-2 py-1 rounded-pill fw-semibold">{{ $headerPendingJobs }} việc làm</span>
                @endif
                @if ($headerPendingEmployers > 0)
                  <span class="badge bg-warning-subtle text-warning fs-11 px-2 py-1 rounded-pill fw-semibold">{{ $headerPendingEmployers }} NTD</span>
                @endif
                @if (auth()->check() && ($unreadCount > 0 || auth()->user()->notifications()->exists()))
                  <form action="{{ route('admin.notifications.clearAll') }}" method="POST" class="d-inline m-0"
                    onsubmit="return confirm('Bạn có chắc chắn muốn xóa TẤT CẢ thông báo hệ thống?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-xs btn-outline-danger py-0.5 px-2 fs-11 fw-semibold" title="Xóa tất cả thông báo">
                      <i class="ti ti-trash me-0.5"></i>Xóa tất cả
                    </button>
                  </form>
                @endif
              </div>
            </div>
            <div class="position-relative z-2 card shadow-none rounded-0 mb-0 border-0" style="max-height: 320px;" data-simplebar>
              @if ($unreadCount == 0 && $totalPending == 0)
                <div class="dropdown-item notification-item py-4 text-wrap text-center">
                  <i class="ti ti-bell-check fs-32 text-success d-block mb-1"></i>
                  <h6 class="fw-medium text-muted mt-2 mb-0">Không có thông báo mới</h6>
                  <p class="fs-12 text-muted mb-0">Mọi tin việc làm và tài khoản đều đã được xử lý.</p>
                </div>
              @else
                @if ($unreadCount > 0)
                  @foreach ($unreadNotis as $notification)
                    <a class="text-muted dropdown-item notification-item py-2.5 px-3 border-bottom"
                      href="{{ route('admin.notifications.markAsRead', $notification->id) }}">
                      @if (($notification->data['type'] ?? '') === 'new_employer')
                        <span class="flex-grow-1">
                          <span class="badge bg-warning-subtle text-warning fs-10 px-1.5 py-0.5 me-1">NTD mới</span>
                          <b class="text-primary">{{ $notification->data['employer_name'] ?? 'Nhà tuyển dụng' }}</b>
                          vừa đăng ký tài khoản &bull; <span class="badge bg-danger-subtle text-danger fs-10">Cần duyệt</span>
                        </span>
                      @else
                        <span class="flex-grow-1">
                          <span class="badge bg-danger-subtle text-danger fs-10 px-1.5 py-0.5 me-1">Chờ duyệt</span>
                          <b class="text-primary">{{ $notification->data['employer_name'] ?? 'Nhà tuyển dụng' }}</b>
                          vừa thêm: <b>{{ $notification->data['job_title'] ?? 'Công việc mới' }}</b>.
                        </span>
                      @endif
                      <br />
                      <span class="fs-11 text-muted">{{ $notification->created_at->diffForHumans() }}</span>
                    </a>
                  @endforeach
                @else
                  @php
                    $pendingJobsList = $headerPendingJobs > 0 ? \App\Models\Job::where('status', 0)->latest()->take(3)->get(['id', 'title', 'company_name', 'created_at', 'user_id']) : collect();
                    $pendingEmployersList = $headerPendingEmployers > 0 ? \App\Models\User::where('role', 'employer')->where('status', 0)->latest()->take(3)->get(['id', 'fullname', 'email', 'mobile', 'created_at']) : collect();
                  @endphp
                  @foreach ($pendingEmployersList as $pEmp)
                    <a class="text-muted dropdown-item notification-item py-2.5 px-3 border-bottom"
                      href="{{ route('admin.employer', ['status' => 0]) }}">
                      <div class="d-flex align-items-start justify-content-between">
                        <span class="flex-grow-1">
                          <span class="badge bg-warning-subtle text-warning fs-10 px-1.5 py-0.5 me-1">NTD mới</span>
                          <b class="text-primary">{{ $pEmp->company_name ?: $pEmp->fullname }}</b>
                          <div class="mt-1 fs-12 text-muted">{{ $pEmp->email }}</div>
                        </span>
                        <span class="badge bg-danger-subtle text-danger fs-10 ms-2">Chờ duyệt</span>
                      </div>
                      <div class="fs-11 text-muted mt-1">{{ \Carbon\Carbon::parse($pEmp->created_at)->diffForHumans() }}</div>
                    </a>
                  @endforeach
                  @foreach ($pendingJobsList as $pJob)
                    <a class="text-muted dropdown-item notification-item py-2.5 px-3 border-bottom"
                      href="{{ route('admin.edit.job', $pJob->id) }}">
                      <span class="flex-grow-1">
                        <span class="badge bg-danger-subtle text-danger fs-10 px-1.5 py-0.5 me-1">Chờ duyệt</span>
                        <b class="text-primary">{{ $pJob->company_name ?: ($pJob->user->fullname ?? 'Nhà tuyển dụng') }}</b>
                        đăng: <b>{{ $pJob->title }}</b>.
                      </span>
                      <br />
                      <span class="fs-11 text-muted">{{ \Carbon\Carbon::parse($pJob->created_at)->diffForHumans() }}</span>
                    </a>
                  @endforeach
                @endif
              @endif
            </div>
            @if ($headerPendingEmployers > 0)
              <a href="{{ route('admin.employer', ['status' => 0]) }}" class="dropdown-item text-center text-primary py-2 fw-semibold fs-12 border-top">
                Xem nhà tuyển dụng chờ xác minh ({{ $headerPendingEmployers }}) &rarr;
              </a>
            @endif
            @if ($headerPendingJobs > 0)
              <a href="{{ route('admin.job', ['status' => 0]) }}" class="dropdown-item text-center text-primary py-2 fw-semibold fs-12 border-top">
                Xem việc làm chờ duyệt ({{ $headerPendingJobs }}) &rarr;
              </a>
            @endif
          </div>
        </div>
      </div>

      <!-- User Dropdown -->
      <div class="topbar-item nav-user">
        <div class="dropdown">
          <a class="topbar-link dropdown-toggle drop-arrow-none px-2" data-bs-toggle="dropdown" data-bs-offset="0,16"
            type="button" aria-haspopup="false" aria-expanded="false">
            <img
              src="{{ Auth::user()->image ? asset('admin/upload/profile/' . Auth::user()->image) : asset('admin/images/avatar-default.png') }}"
              width="34" height="34" class="rounded-circle me-lg-2 d-flex object-fit-cover border" alt="avatar">
            <span class="d-lg-flex flex-column gap-0 d-none text-start">
              <span class="fw-semibold fs-13 text-dark lh-sm">{{ Auth::user()->fullname ?: 'Quản trị viên' }}</span>
              <span class="fs-11 text-muted lh-sm">Quản trị viên</span>
            </span>
            <i class="ti ti-chevron-down d-none d-lg-block align-middle ms-2 text-muted"></i>
          </a>
          <div class="dropdown-menu dropdown-menu-end shadow-sm border mt-2" style="border-radius: 12px;">
            <a href="{{ route('admin.profile') }}" class="dropdown-item py-2">
              <i class="ti ti-user-hexagon me-2 fs-16 align-middle"></i>
              <span class="align-middle">Hồ sơ quản trị</span>
            </a>
            <a href="{{ url('/') }}" target="_blank" class="dropdown-item py-2">
              <i class="ti ti-world me-2 fs-16 align-middle"></i>
              <span class="align-middle">Xem trang chủ</span>
            </a>
            <div class="dropdown-divider"></div>
            <a href="{{ route('account.logout') }}" class="dropdown-item py-2 fw-semibold text-danger">
              <i class="ti ti-logout me-2 fs-16 align-middle"></i>
              <span class="align-middle">Đăng xuất</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>
