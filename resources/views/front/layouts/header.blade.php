<header class="tw-header">
  <nav class="tw-navbar">
    <div class="container-fluid tw-nav-inner">
      
      {{-- Brand Logo (TopWork Green style) --}}
      <a class="tw-logo" href="{{ route('home') }}">
        <img src="{{ asset('assets/user/images/logo_web.jpg') }}" alt="TopWork" class="tw-logo-img">
        <span class="tw-logo-text">TopWork<small>NHANH HƠN, DỄ DÀNG HƠN</small></span>
      </a>

      {{-- Mobile hamburger --}}
      <button class="tw-hamburger" type="button" aria-label="Menu">
        <span></span><span></span><span></span>
      </button>

      <div class="tw-nav-collapse" id="twNavCollapse">
        
        {{-- Navigation Links --}}
        <ul class="tw-nav-links">

          {{-- 1. Việc làm ▾ (Matches Image 2) --}}
          <li class="nav-item dropdown tw-nav-dropdown">
            <a href="javascript:void(0);" class="tw-nav-link dropdown-toggle {{ request()->routeIs('jobs*') ? 'active' : '' }}" 
               id="navDropdownJobs" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
              <span data-i18n="nav_jobs">Việc làm</span> <i class="fa fa-caret-down ms-1"></i>
            </a>
            <div class="dropdown-menu shadow-lg tw-dropdown-vieclam" aria-labelledby="navDropdownJobs">
              <a class="dropdown-item tw-dd-main-link" href="{{ route('jobs') }}">
                <i class="fa fa-search me-2" style="color: #00b14f;"></i> <span data-i18n="nav_find_job">Tìm việc làm</span>
              </a>
              <div class="dropdown-divider my-2"></div>
              <div class="tw-dd-group-header">
                <span><i class="fa fa-briefcase me-2" style="color: #00b14f;"></i> Quản lý việc làm</span>
                <i class="fa fa-chevron-down text-muted" style="font-size: 11px;"></i>
              </div>
              <ul class="list-unstyled mb-0 mt-1 tw-dd-sublist">
                <li>
                  <a class="dropdown-item tw-dd-subitem d-flex align-items-center justify-content-between" href="{{ route('jobs', ['recommended' => 1]) }}">
                    <span>• Việc làm dành riêng cho bạn</span>
                    <span class="badge bg-danger rounded-pill" style="font-size: 9.5px; padding: 2px 6px;">Mới</span>
                  </a>
                </li>
                <li>
                  <a class="dropdown-item tw-dd-subitem" href="{{ route('account.myJobApplication') }}" data-i18n="applied_jobs">
                    • Việc làm đã ứng tuyển
                  </a>
                </li>
                <li>
                  <a class="dropdown-item tw-dd-subitem" href="{{ route('account.savedJobs') }}" data-i18n="saved_jobs">
                    • Việc làm đã lưu
                  </a>
                </li>
                <li>
                  <a class="dropdown-item tw-dd-subitem" href="{{ route('jobs', ['urgent' => 1]) }}">
                    • Việc làm đang tuyển gấp
                  </a>
                </li>
                <li>
                  <a class="dropdown-item tw-dd-subitem d-flex align-items-center justify-content-between" href="{{ route('jobs', ['no_cv' => 1]) }}">
                    <span>• Việc làm không cần CV</span>
                    <span class="badge rounded-pill" style="background:#0891b2; color:#fff; font-size: 9.5px; padding: 2px 6px;">Nhanh</span>
                  </a>
                </li>
                <li>
                  <a class="dropdown-item tw-dd-subitem" href="{{ route('account.profileViews') }}">
                    • Nhà tuyển dụng xem hồ sơ bạn
                  </a>
                </li>
              </ul>
            </div>
          </li>

          {{-- 2. Công cụ ▾ (Shows Tạo CV) --}}
          <li class="nav-item dropdown tw-nav-dropdown">
            <a href="javascript:void(0);" class="tw-nav-link dropdown-toggle {{ (request()->routeIs('cv.*') || request()->routeIs('tools.*')) ? 'active' : '' }}" 
               id="navDropdownTools" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
              <span data-i18n="nav_tools">Công cụ</span> <i class="fa fa-caret-down ms-1"></i>
            </a>
            <div class="dropdown-menu shadow-lg tw-dropdown-congcu" aria-labelledby="navDropdownTools">
              <a class="dropdown-item py-2" href="{{ route('cv.templates') }}">
                <i class="fa fa-file-text-o me-2" style="width: 16px; color: #00b14f;"></i> <span data-i18n="nav_cv_templates">Mẫu CV xin việc</span>
              </a>
              <a class="dropdown-item py-2" href="{{ route('cv.builder') }}">
                <i class="fa fa-pencil-square-o text-success me-2" style="width: 16px;"></i> <span data-i18n="nav_cv_online">Tạo CV online</span>
              </a>
              <a class="dropdown-item py-2" href="{{ route('cv.myResumes') }}">
                <i class="fa fa-folder-open-o text-warning me-2" style="width: 16px;"></i> <span data-i18n="nav_manage_cv">Quản lý CV đã tạo</span>
              </a>
              <div class="dropdown-divider my-1"></div>
              <a class="dropdown-item py-2" href="{{ route('tools.salary') }}">
                <i class="fa fa-calculator me-2" style="width: 16px; color: #00b14f;"></i> Tính lương GROSS - NET
              </a>
              <a class="dropdown-item py-2" href="{{ route('tools.insurance') }}">
                <i class="fa fa-shield me-2" style="width: 16px; color: #0284c7;"></i> Tính BHTN & BHXH 1 lần
              </a>
              <a class="dropdown-item py-2 d-flex align-items-center justify-content-between" href="{{ route('tools.mbti') }}">
                <span><i class="fa fa-compass me-2" style="width: 16px; color: #7c3aed;"></i> Trắc nghiệm MBTI</span>
                <span class="badge bg-danger rounded-pill" style="font-size: 9px; padding: 2px 6px;">Mới</span>
              </a>
            </div>
          </li>

          {{-- 3. Doanh nghiệp --}}
          <li>
            <a href="{{ route('companies') }}" class="tw-nav-link {{ request()->routeIs('compan*') ? 'active' : '' }}">
              <span>Doanh nghiệp</span>
            </a>
          </li>

          {{-- 4. Cẩm nang nghề nghiệp --}}
          <li>
            <a href="{{ route('career.handbook') }}" class="tw-nav-link {{ request()->routeIs('career.handbook*') ? 'active' : '' }}"><span data-i18n="nav_handbook">Cẩm nang</span></a>
          </li>

          {{-- 5. HR Nexus --}}
          <li>
            <a href="{{ route('hr.nexus') }}" class="tw-nav-link {{ request()->routeIs('hr.nexus') ? 'active' : '' }}"><span data-i18n="nav_hrnexus">HR Nexus</span></a>
          </li>

        </ul>

        {{-- Right Side Actions --}}
        <div class="tw-nav-actions">
          @if (Auth::check() && Auth::user()->role === 'employer')
            <a href="{{ route('employer.dashboard') }}" class="btn btn-sm fw-bold px-2 py-1 rounded-pill d-none d-xl-inline-flex align-items-center gap-1 text-nowrap"
              style="background: #0f172a; color: #4ade80; border: 1px solid rgba(255,255,255,0.25); font-size: 12px; flex-shrink: 0;">
              <i class="fa fa-pie-chart"></i> Cổng NTD &rarr;
            </a>
          @endif
          
          {{-- Bell icon (Thông báo kèm chấm đỏ đếm chưa đọc) --}}
          @php
            $notifUrl = Auth::check() 
              ? (Auth::user()->role === 'employer' ? route('account.notificationEmployer') : route('account.notification')) 
              : route('account.login');
            $unreadNotifCount = 0;
            if (Auth::check()) {
              try {
                if (Auth::user()->role === 'employer') {
                  $unreadNotifCount = \DB::table('notifications_employer')
                    ->where('employer_id', Auth::id())
                    ->where('is_read', false)
                    ->count();
                } elseif (Auth::user()->role === 'user') {
                  $uAppNotif = \DB::table('notifications_user')
                    ->where('user_id', Auth::id())
                    ->where('is_read', false)
                    ->count();
                  $uSysNotif = \DB::table('notifications')
                    ->where('notifiable_type', \App\Models\User::class)
                    ->where('notifiable_id', Auth::id())
                    ->whereNull('read_at')
                    ->count();
                  $unreadNotifCount = $uAppNotif + $uSysNotif;
                }
              } catch (\Throwable $e) {
                $unreadNotifCount = 0;
              }
            }
          @endphp
          <a href="{{ $notifUrl }}" class="tw-nav-bell position-relative" title="Thông báo">
            <i class="fa fa-bell-o"></i>
            @if ($unreadNotifCount > 0)
              <span class="position-absolute badge rounded-pill bg-danger"
                style="top: -3px; right: -4px; font-size: 9.5px; padding: 2px 5px; line-height: 1.1; border: 1.5px solid #00b14f;">
                {{ $unreadNotifCount > 99 ? '99+' : $unreadNotifCount }}
              </span>
            @endif
          </a>

          @if(Auth::check())
            @php
              $userImg = Auth::user()->image ?? '';
              if (!empty($userImg)) {
                  if (str_starts_with($userImg, 'http://') || str_starts_with($userImg, 'https://')) {
                      $userAvatar = $userImg;
                  } elseif (file_exists(public_path('assets/user/profile_picture/thumb/' . $userImg))) {
                      $userAvatar = asset('assets/user/profile_picture/thumb/' . $userImg);
                  } elseif (file_exists(public_path('assets/user/profile_picture/' . $userImg))) {
                      $userAvatar = asset('assets/user/profile_picture/' . $userImg);
                  } elseif (file_exists(public_path($userImg))) {
                      $userAvatar = asset($userImg);
                  } else {
                      $userAvatar = asset('assets/user/images/avatar7.png');
                  }
              } else {
                  $userAvatar = asset('assets/user/images/avatar7.png');
              }
              $displayName = !empty(Auth::user()->fullname)
                  ? Auth::user()->fullname
                  : (!empty(Auth::user()->name)
                      ? Auth::user()->name
                      : (!empty(Auth::user()->company_name) ? Auth::user()->company_name : 'Tài khoản'));
            @endphp

            {{-- User Profile Pill (Matches Image 3) --}}
            <div class="dropdown tw-user-dropdown">
              <a href="javascript:void(0);" class="tw-user-pill dropdown-toggle" id="navDropdownUser"
                data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                <img src="{{ $userAvatar }}" alt="{{ $displayName }}" class="tw-user-pill-avatar">
                <span class="tw-user-pill-name">{{ $displayName }}</span>
                <i class="fa fa-caret-down tw-user-pill-caret"></i>
              </a>

              {{-- Dropdown Card (Matches Image 3) --}}
              <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 tw-dropdown-user-card">
                <li class="px-3 py-2 border-bottom">
                  <div class="fw-bold text-dark" style="font-size: 13px;">{{ $displayName }}</div>
                  <div class="text-muted small text-truncate" style="font-size: 11px;">{{ Auth::user()->email }}</div>
                </li>
                <li>
                  <a class="dropdown-item py-2" href="{{ route('account.profile') }}">
                    <i class="fa fa-user me-2 text-muted" style="width: 16px;"></i> Trang cá nhân
                  </a>
                </li>
                {{-- Tin nhắn moved here into Image 3 dropdown as requested --}}
                <li>
                  <a class="dropdown-item py-2 d-flex align-items-center justify-content-between" href="{{ route('account.messages') }}">
                    <span><i class="fa fa-comments-o me-2 text-muted" style="width: 16px;"></i> Tin nhắn</span>
                    <span class="badge rounded-pill bg-danger chat-unread-badge" style="display: none; font-size: 10px;"></span>
                  </a>
                </li>
                @if(Auth::user()->role === 'user')
                  <li>
                    <a class="dropdown-item py-2" href="{{ route('cv.myResumes') }}">
                      <i class="fa fa-file-text-o me-2 text-muted" style="width: 16px;"></i> CV của tôi
                    </a>
                  </li>
                  <li>
                    <a class="dropdown-item py-2" href="{{ route('account.savedJobs') }}">
                      <i class="fa fa-heart-o me-2 text-muted" style="width: 16px;"></i> Việc làm đã lưu
                    </a>
                  </li>
                  <li>
                    <a class="dropdown-item py-2" href="{{ route('account.myJobApplication') }}">
                      <i class="fa fa-paper-plane-o me-2 text-muted" style="width: 16px;"></i> Việc làm đã ứng tuyển
                    </a>
                  </li>
                  <li>
                    <a class="dropdown-item py-2" href="{{ route('account.jobInvitations') }}">
                      <i class="fa fa-envelope-open-o me-2 text-muted" style="width: 16px;"></i> Lời mời nhận việc
                    </a>
                  </li>
                  <li>
                    <a class="dropdown-item py-2" href="{{ route('account.followedCompanies') }}">
                      <i class="fa fa-building-o me-2 text-muted" style="width: 16px;"></i> Công ty đang theo dõi
                    </a>
                  </li>
                @elseif(Auth::user()->role === 'employer')
                  <li>
                    <a class="dropdown-item py-2" href="{{ route('employer.dashboard') }}">
                      <i class="fa fa-bar-chart me-2 text-muted" style="width: 16px;"></i> Tổng quan chiến dịch
                    </a>
                  </li>
                  <li>
                    <a class="dropdown-item py-2" href="{{ route('employer.findCandidates') }}">
                      <i class="fa fa-search me-2 text-muted" style="width: 16px;"></i> Tìm ứng viên (Kho CV)
                    </a>
                  </li>
                  <li>
                    <a class="dropdown-item py-2" href="{{ route('company.detail', Auth::id()) }}">
                      <i class="fa fa-building-o me-2 text-muted" style="width: 16px;"></i> Trang công ty của tôi
                    </a>
                  </li>
                  <li>
                    <a class="dropdown-item py-2" href="{{ route('account.myJobs') }}">
                      <i class="fa fa-briefcase me-2 text-muted" style="width: 16px;"></i> Việc làm đã đăng
                    </a>
                  </li>
                  <li>
                    <a class="dropdown-item py-2" href="{{ route('account.createJob') }}">
                      <i class="fa fa-plus me-2 text-muted" style="width: 16px;"></i> Đăng tin mới
                    </a>
                  </li>
                @elseif(Auth::user()->role === 'admin')
                  <li>
                    <a class="dropdown-item py-2" href="{{ route('admin.home') }}">
                      <i class="fa fa-dashboard me-2 text-muted" style="width: 16px;"></i> Trang quản trị
                    </a>
                  </li>
                @endif
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                  <a class="dropdown-item py-2 text-danger fw-semibold" href="{{ route('account.logout') }}">
                    <i class="fa fa-sign-out me-2" style="width: 16px;"></i> Đăng xuất
                  </a>
                </li>
              </ul>
            </div>

          @else
            {{-- Guest buttons --}}
            <a href="{{ route('account.login') }}" class="tw-btn-guest-login" data-i18n="nav_login">Đăng nhập</a>
            <a href="{{ route('account.registration') }}" class="tw-btn-guest-reg" data-i18n="nav_register">Đăng ký</a>
            <a href="{{ route('hr.nexus') }}" class="btn btn-sm fw-semibold px-2.5 py-1 rounded-pill d-none d-xl-inline-flex align-items-center gap-1"
              style="background: rgba(15, 23, 42, 0.25); color: #ffffff; border: 1px solid rgba(255, 255, 255, 0.45); font-size: 12px;"
              title="Dành cho Nhà tuyển dụng">
              Đăng tuyển & Tìm hồ sơ
            </a>
          @endif

          {{-- Nút Chuyển chế độ Sáng / Tối (Dark / Light Mode Toggle) --}}
          <button id="themeToggleBtn" class="tw-theme-toggle" type="button" onclick="toggleTheme()" aria-label="Đổi giao diện Sáng / Tối" title="Chuyển chế độ Sáng / Tối">
            <i class="fa fa-moon-o tw-theme-icon-moon"></i>
            <i class="fa fa-sun-o tw-theme-icon-sun" style="display: none; color: #fbbf24;"></i>
          </button>

          {{-- Language Switcher: Tiếng Việt, English, 中文 --}}
          <div class="dropdown tw-lang-dropdown">
            <button class="tw-lang-pill" type="button" id="langDropdown" data-bs-toggle="dropdown" aria-expanded="false" title="Chọn ngôn ngữ / Select Language / 选择语言">
              <img id="currentLangFlag" src="https://flagcdn.com/w20/vn.png" alt="VN" class="tw-flag-img">
              <span id="currentLangCode" class="tw-lang-code">VI</span>
              <i class="fa fa-caret-down text-white ms-1" style="font-size: 10px; opacity: 0.85;"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 tw-lang-menu" aria-labelledby="langDropdown">
              <li>
                <a class="dropdown-item tw-lang-item d-flex align-items-center gap-2 py-2" href="javascript:void(0);" onclick="setLanguage('vi')">
                  <img src="https://flagcdn.com/w20/vn.png" alt="Tiếng Việt" class="tw-flag-img-sm">
                  <span class="tw-lang-name">Tiếng Việt</span>
                  <span class="badge bg-success-subtle text-success ms-auto tw-lang-check vi-check">✓</span>
                </a>
              </li>
              <li>
                <a class="dropdown-item tw-lang-item d-flex align-items-center gap-2 py-2" href="javascript:void(0);" onclick="setLanguage('en')">
                  <img src="https://flagcdn.com/w20/gb.png" alt="English" class="tw-flag-img-sm">
                  <span class="tw-lang-name">English</span>
                  <span class="badge bg-success-subtle text-success ms-auto tw-lang-check en-check d-none">✓</span>
                </a>
              </li>
              <li>
                <a class="dropdown-item tw-lang-item d-flex align-items-center gap-2 py-2" href="javascript:void(0);" onclick="setLanguage('zh')">
                  <img src="https://flagcdn.com/w20/cn.png" alt="中文" class="tw-flag-img-sm">
                  <span class="tw-lang-name">中文 (Chinese)</span>
                  <span class="badge bg-success-subtle text-success ms-auto tw-lang-check zh-check d-none">✓</span>
                </a>
              </li>
            </ul>
          </div>

        </div>
      </div>
    </div>
  </nav>
  <div class="tw-progress-bar-wrap">
    <div id="progressBar" class="tw-progress-bar"></div>
  </div>
</header>

<script>
document.querySelector('.tw-hamburger')?.addEventListener('click', function() {
  document.getElementById('twNavCollapse')?.classList.toggle('open');
});
</script>
