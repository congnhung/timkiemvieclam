<style>
  .tw-sidebar-card span {
    font-size: inherit;
  }
  .tw-sidebar-nav {
    list-style: none;
    margin: 0;
    padding: 0;
  }
  .tw-sidebar-nav li a {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 11px 16px;
    color: #334155 !important;
    font-size: 13.5px !important;
    font-weight: 500 !important;
    font-family: var(--font, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif) !important;
    text-decoration: none !important;
    border-bottom: 1px solid #f1f5f9;
    transition: all 0.15s ease;
    line-height: 1.4 !important;
  }
  .tw-sidebar-nav li a span {
    font-size: 13.5px !important;
    font-weight: inherit !important;
    font-family: inherit !important;
    color: inherit !important;
    white-space: nowrap;
  }
  .tw-sidebar-nav li:last-child a {
    border-bottom: none;
  }
  .tw-sidebar-nav li a:hover {
    background: #f0fdf4 !important;
    color: #00b14f !important;
  }
  .tw-sidebar-nav li a.active {
    background: #ecfdf5 !important;
    color: #00b14f !important;
    font-weight: 600 !important;
    border-left: 3px solid #00b14f;
  }
  .tw-sidebar-nav li a i {
    font-size: 15px !important;
    width: 18px;
    text-align: center;
    flex-shrink: 0;
  }
</style>

<div class="tw-sidebar-card p-4 text-center">
  @if (Auth::user()->image != '')
    <img src="{{ asset('assets/user/profile_picture/thumb/'.Auth::user()->image) }}" alt="avatar" class="rounded-circle mb-3 border shadow-sm" style="width: 96px; height: 96px; object-fit: cover; border-color: #e2e8f0 !important;">
  @else
    <img src="{{ asset('assets/user/images/avatar7.png') }}" alt="avatar" class="rounded-circle mb-3 border shadow-sm" style="width: 96px; height: 96px; object-fit: cover; border-color: #e2e8f0 !important;">
  @endif
  
  <h5 class="fw-bold mb-1" style="color: #1e293b; font-size: 16px;">{{ Auth::user()->fullname }}</h5>
  <p class="text-muted mb-3" style="font-size: 13px; font-weight: 500;">{{ Auth::user()->designation ?? (Auth::user()->role === 'employer' ? 'Nhà tuyển dụng' : 'Ứng viên') }}</p>

  @if (Auth::check() && Auth::user()->role === 'user')
    <button data-bs-toggle="modal" data-bs-target="#exampleModal" type="button" class="tw-btn tw-btn-outline w-100 mb-3">
      <i class="fa fa-camera me-1.5"></i> Đổi ảnh đại diện
    </button>

    {{-- Hộp Bật / Tắt trạng thái Tìm việc chuẩn TopCV --}}
    @php $isOpenWork = (bool) (Auth::user()->is_open_to_work ?? true); @endphp
    <div id="openToWorkBox" class="p-2.5 rounded-3 text-start border"
      style="background: {{ $isOpenWork ? '#ecfdf5' : '#f8fafc' }}; border-color: {{ $isOpenWork ? '#a7f3d0' : '#e2e8f0' }} !important;">
      <div class="d-flex align-items-center justify-content-between mb-1">
        <span id="openToWorkLabel" class="fw-bold" style="font-size: 12.5px; color: {{ $isOpenWork ? '#047857' : '#475569' }};">
          {{ $isOpenWork ? 'Đang BẬT tìm việc' : 'Đang TẮT tìm việc' }}
        </span>
        <div class="form-check form-switch mb-0">
          <input class="form-check-input" type="checkbox" role="switch" id="toggleOpenWorkInput"
            style="cursor: pointer; width: 36px; height: 18px;"
            {{ $isOpenWork ? 'checked' : '' }} onchange="toggleOpenToWorkStatus(this)">
        </div>
      </div>
      <div class="text-muted" style="font-size: 11px; line-height: 1.4;">
        Cho phép Nhà tuyển dụng xác thực tìm thấy CV Online của bạn trong Kho hồ sơ.
      </div>
    </div>
  @endif
  @if (Auth::check() && Auth::user()->role === 'employer')
    <button data-bs-toggle="modal" data-bs-target="#exampleModal" type="button" class="tw-btn tw-btn-outline w-100">
      <i class="fa fa-camera me-1.5"></i> Đổi logo công ty
    </button>
  @endif
</div>

<div class="tw-sidebar-card">
  <ul class="tw-sidebar-nav">
    <li>
      <a href="{{ route("account.profile") }}" class="{{ request()->routeIs('account.profile') ? 'active' : '' }}">
        <i class="fa fa-user-circle-o" style="width: 18px; text-align: center; color: #00b14f;"></i>
        <span>Thông tin tài khoản</span>
      </a>
    </li>
    <li>
      <a href="{{ route("account.messages") }}" class="{{ request()->routeIs('account.messages') ? 'active' : '' }}">
        <i class="fa fa-comments-o" style="width: 18px; text-align: center; color: #00b14f;"></i>
        <span>Tin nhắn trao đổi</span>
      </a>
    </li>
    @if (Auth::check() && Auth::user()->role === 'employer')
      <li>
        <a href="{{ route("employer.dashboard") }}" class="{{ request()->routeIs('employer.dashboard') ? 'active' : '' }}">
          <i class="fa fa-bar-chart" style="width: 18px; text-align: center; color: #00b14f;"></i>
          <span>Tổng quan chiến dịch</span>
        </a>
      </li>
      <li>
        <a href="{{ route("employer.findCandidates") }}" class="{{ request()->routeIs('employer.findCandidates') ? 'active' : '' }}">
          <i class="fa fa-search" style="width: 18px; text-align: center; color: #00b14f;"></i>
          <span>Tìm ứng viên (Kho CV)</span>
        </a>
      </li>
      <li>
        <a href="{{ route("company.detail", Auth::id()) }}" target="_blank">
          <i class="fa fa-building-o" style="width: 18px; text-align: center; color: #00b14f;"></i>
          <span>Trang công ty của tôi <i class="fa fa-external-link ms-1 text-muted" style="font-size: 11px;"></i></span>
        </a>
      </li>
      <li>
        <a href="{{ route("account.createJob") }}" class="{{ request()->routeIs('account.createJob') ? 'active' : '' }}">
          <i class="fa fa-plus-circle" style="width: 18px; text-align: center; color: #00b14f;"></i>
          <span>Đăng bài tuyển dụng</span>
        </a>
      </li>
      <li>
        <a href="{{ route("account.myJobs") }}" class="{{ request()->routeIs('account.myJobs') ? 'active' : '' }}">
          <i class="fa fa-briefcase" style="width: 18px; text-align: center; color: #00b14f;"></i>
          <span>Công việc đã đăng</span>
        </a>
      </li>
    @endif
    @if (Auth::check() && Auth::user()->role === 'user')
      <li>
        <a href="{{ route("cv.myResumes") }}" class="{{ request()->routeIs('cv.myResumes') ? 'active' : '' }}">
          <i class="fa fa-file-text-o" style="width: 18px; text-align: center; color: #00b14f;"></i>
          <span>CV đã tạo của tôi</span>
        </a>
      </li>
      <li>
        <a href="{{ route("account.myJobApplication") }}" class="{{ request()->routeIs('account.myJobApplication') ? 'active' : '' }}">
          <i class="fa fa-paper-plane-o" style="width: 18px; text-align: center; color: #00b14f;"></i>
          <span>Công việc đã ứng tuyển</span>
        </a>
      </li>
      <li>
        <a href="{{ route("account.savedJobs") }}" class="{{ request()->routeIs('account.savedJobs') ? 'active' : '' }}">
          <i class="fa fa-heart-o" style="width: 18px; text-align: center; color: #00b14f;"></i>
          <span>Công việc yêu thích</span>
        </a>
      </li>
      <li>
        <a href="{{ route("account.profileViews") }}" class="{{ request()->routeIs('account.profileViews') ? 'active' : '' }}">
          <i class="fa fa-eye" style="width: 18px; text-align: center; color: #00b14f;"></i>
          <span>NTD đã xem hồ sơ</span>
        </a>
      </li>
      <li>
        <a href="{{ route("account.jobInvitations") }}" class="{{ request()->routeIs('account.jobInvitations') ? 'active' : '' }}">
          <i class="fa fa-envelope-open-o" style="width: 18px; text-align: center; color: #00b14f;"></i>
          <span>Lời mời nhận việc</span>
        </a>
      </li>
      <li>
        <a href="{{ route("account.followedCompanies") }}" class="{{ request()->routeIs('account.followedCompanies') ? 'active' : '' }}">
          <i class="fa fa-building-o" style="width: 18px; text-align: center; color: #00b14f;"></i>
          <span>Công ty đang theo dõi</span>
        </a>
      </li>
    @endif
    <li>
      <a href="{{ route('account.logout') }}" style="color: #ef4444;">
        <i class="fa fa-sign-out" style="width: 18px; text-align: center; color: #ef4444;"></i>
        <span>Đăng xuất</span>
      </a>
    </li>                                                         
  </ul>
</div>

@if (Auth::check() && Auth::user()->role === 'user')
<script>
  function toggleOpenToWorkStatus(el) {
    fetch('{{ route('account.toggleOpenToWork') }}', {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'Accept': 'application/json'
      }
    })
    .then(function(r) { return r.json(); })
    .then(function(res) {
      if (res.status) {
        var box = document.getElementById('openToWorkBox');
        var lbl = document.getElementById('openToWorkLabel');
        if (res.is_open_to_work) {
          box.style.background = '#ecfdf5';
          box.style.borderColor = '#a7f3d0';
          lbl.style.color = '#047857';
          lbl.textContent = 'Đang BẬT tìm việc';
        } else {
          box.style.background = '#f8fafc';
          box.style.borderColor = '#e2e8f0';
          lbl.style.color = '#475569';
          lbl.textContent = 'Đang TẮT tìm việc';
        }
        if (typeof toastr !== 'undefined') {
          toastr.success(res.message);
        }
      }
    })
    .catch(function() {
      el.checked = !el.checked;
    });
  }
</script>
@endif
