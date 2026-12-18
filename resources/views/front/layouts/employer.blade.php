<!DOCTYPE html>
<html class="no-js" lang="vi">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
  <title>@yield('page_title', 'Trung tâm Tuyển dụng') — TopWork Business</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('assets/user/css/font-awesome.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/user/trumbowyg/trumbowyg.min.css') }}" />
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/user/css/style.css') }}" />
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/user/css/message.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/user/choices/public/assets/styles/choices.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/user/css/toastr.min.css') }}" />
  <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/user/images/logo_web.jpg') }}" />
  <link href="{{ asset('assets/user/css/select2.min.css') }}" rel="stylesheet" />
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/user/css/topcv_theme.css') }}" />
  @include('front.layouts.design_system')

  <style>
    :root {
      --emp-sidebar-w: 260px;
      --emp-topbar-h: 58px;
      --emp-navy: #0f172a;
      --emp-brand: #00b14f;
      --emp-brand-dark: #009643;
      --emp-bg: #f1f5f9;
      --emp-font: 'Lexend', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }

    /* ==========================================================================
       TYPOGRAPHY & LEGACY CSS RESET FOR EMPLOYER PORTAL (SAAS B2B STANDARD)
       Neutralizes style.css rules: span {1.25em}, h1-h6 {padding-bottom:20px}, .btn {16px}
       ========================================================================== */
    body.tw-emp-body {
      background: var(--emp-bg) !important;
      font-family: var(--emp-font) !important;
      font-size: 13.5px !important;
      line-height: 1.5 !important;
      color: #1e293b !important;
      margin: 0;
      min-height: 100vh;
      -webkit-font-smoothing: antialiased;
    }

    body.tw-emp-body *,
    body.tw-emp-body button,
    body.tw-emp-body input,
    body.tw-emp-body select,
    body.tw-emp-body textarea,
    body.tw-emp-body h1,
    body.tw-emp-body h2,
    body.tw-emp-body h3,
    body.tw-emp-body h4,
    body.tw-emp-body h5,
    body.tw-emp-body h6,
    body.tw-emp-body p,
    body.tw-emp-body span,
    body.tw-emp-body a,
    body.tw-emp-body label,
    body.tw-emp-body li,
    body.tw-emp-body td,
    body.tw-emp-body th,
    body.tw-emp-body .btn,
    body.tw-emp-body .form-control,
    body.tw-emp-body .form-select,
    body.tw-emp-body .dropdown-menu,
    body.tw-emp-body .dropdown-item,
    body.tw-emp-body .badge {
      font-family: var(--emp-font) !important;
    }

    body.tw-emp-body .dropdown-menu .dropdown-item,
    body.tw-emp-body .dropdown-menu button.dropdown-item,
    body.tw-emp-body .dropdown-menu a.dropdown-item {
      font-size: 13px !important;
      font-weight: 500 !important;
      line-height: 1.45 !important;
      padding: 7px 14px !important;
      display: flex;
      align-items: center;
    }

    /* Fix legacy span { font-size: 1.25em } */
    body.tw-emp-body span {
      font-size: inherit;
    }

    /* Fix legacy p { font-size: 16px; line-height: 1.8 } */
    body.tw-emp-body p {
      font-size: 13.5px;
      line-height: 1.5;
    }
    body.tw-emp-body small,
    body.tw-emp-body .small {
      font-size: 12.5px !important;
      line-height: 1.45;
    }

    /* Harmonious Heading Scale (Lexend optimized — clean, not heavy) */
    body.tw-emp-body h1,
    body.tw-emp-body h2,
    body.tw-emp-body h3,
    body.tw-emp-body h4,
    body.tw-emp-body h5,
    body.tw-emp-body h6 {
      padding: 0 !important;
      line-height: 1.35 !important;
      letter-spacing: -0.01em;
      font-weight: 600;
    }
    body.tw-emp-body h2::after {
      display: none !important;
      content: none !important;
    }
    body.tw-emp-body h2 { font-size: 22px !important; font-weight: 700; }
    body.tw-emp-body h3 { font-size: 18px !important; font-weight: 600; }
    body.tw-emp-body h4 { font-size: 16.5px !important; font-weight: 600; }
    body.tw-emp-body h5 { font-size: 15.5px !important; font-weight: 600; }
    body.tw-emp-body h6 { font-size: 14px !important; font-weight: 600; }

    /* Unified Buttons, Inputs & Badges (Override legacy #a8df8e from style.css) */
    body.tw-emp-body .btn {
      font-size: 13px !important;
      font-weight: 500 !important;
      line-height: 1.35 !important;
      padding: 7px 14px;
      border-radius: 8px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      white-space: nowrap;
    }
    body.tw-emp-body .btn-sm {
      font-size: 12px !important;
      padding: 5px 11px !important;
      border-radius: 7px;
    }
    body.tw-emp-body .btn-outline-primary {
      color: #0284c7 !important;
      border: 1px solid #7dd3fc !important;
      background: #f0f9ff !important;
    }
    body.tw-emp-body .btn-outline-primary:hover {
      background: #0284c7 !important;
      color: #ffffff !important;
      border-color: #0284c7 !important;
    }
    body.tw-emp-body .btn-outline-success {
      color: #047857 !important;
      border: 1px solid #6ee7b7 !important;
      background: #ecfdf5 !important;
    }
    body.tw-emp-body .btn-outline-success:hover {
      background: #00b14f !important;
      color: #ffffff !important;
      border-color: #00b14f !important;
    }
    body.tw-emp-body .btn i.fa,
    body.tw-emp-body .dropdown-item i.fa {
      font-family: 'FontAwesome' !important;
      font-size: 13px;
    }
    body.tw-emp-body i.fa {
      font-family: 'FontAwesome' !important;
    }

    body.tw-emp-body .form-control,
    body.tw-emp-body .form-select,
    body.tw-emp-body .tw-input {
      font-size: 13.5px !important;
      font-weight: 500 !important;
      height: 40px;
      padding: 8px 12px !important;
      border-radius: 8px !important;
      border: 1.5px solid #94a3b8 !important;
      color: #0f172a;
      background-color: #ffffff;
    }
    body.tw-emp-body .form-select {
      padding-right: 34px !important;
      text-overflow: ellipsis;
    }
    body.tw-emp-body textarea.form-control,
    body.tw-emp-body textarea.tw-input {
      height: auto !important;
    }
    body.tw-emp-body .form-control:focus,
    body.tw-emp-body .form-select:focus,
    body.tw-emp-body .tw-input:focus {
      border-color: #00b14f !important;
      box-shadow: 0 0 0 3px rgba(0, 177, 79, 0.14) !important;
      outline: none;
    }
    body.tw-emp-body label,
    body.tw-emp-body .form-label {
      font-size: 13px !important;
      font-weight: 600 !important;
      color: #334155;
      margin-bottom: 5px;
    }
    body.tw-emp-body .badge {
      font-size: 11.5px !important;
      font-weight: 600 !important;
      padding: 4px 10px;
      line-height: 1.2;
      white-space: nowrap;
    }
    body.tw-emp-body table th {
      font-size: 12px !important;
      font-weight: 700 !important;
      text-transform: uppercase;
      letter-spacing: 0.03em;
      color: #0f172a !important;
      background-color: #f1f5f9 !important;
      border-bottom: 1.5px solid #cbd5e1 !important;
    }
    body.tw-emp-body table td {
      font-size: 13.5px !important;
      color: #0f172a;
      border-color: #cbd5e1 !important;
    }
    body.tw-emp-body .text-muted {
      color: #334155 !important;
    }
    body.tw-emp-body .border {
      border-color: #cbd5e1 !important;
    }
    body.tw-emp-body .tw-detail-title {
      font-size: 18px !important;
      font-weight: 700 !important;
      line-height: 1.35 !important;
    }

    /* Fractional Spacing Helpers (4px Grid Alignment) */
    body.tw-emp-body .p-2\.5 { padding: 10px !important; }
    body.tw-emp-body .p-3\.5 { padding: 14px !important; }
    body.tw-emp-body .px-2\.5 { padding-left: 10px !important; padding-right: 10px !important; }
    body.tw-emp-body .py-0\.5 { padding-top: 2px !important; padding-bottom: 2px !important; }
    body.tw-emp-body .py-1\.5 { padding-top: 6px !important; padding-bottom: 6px !important; }
    body.tw-emp-body .py-2\.5 { padding-top: 10px !important; padding-bottom: 10px !important; }
    body.tw-emp-body .mb-0\.5 { margin-bottom: 2px !important; }
    body.tw-emp-body .mb-1\.5 { margin-bottom: 6px !important; }
    body.tw-emp-body .mb-2\.5 { margin-bottom: 10px !important; }
    body.tw-emp-body .mt-0\.5 { margin-top: 2px !important; }
    body.tw-emp-body .me-1\.5 { margin-right: 6px !important; }
    body.tw-emp-body .gap-1\.5 { gap: 6px !important; }
    body.tw-emp-body .gap-2\.5 { gap: 10px !important; }

    /* ==========================================================================
       SIDEBAR & TOPBAR LAYOUT
       ========================================================================== */
    .tw-emp-sidebar {
      position: fixed;
      top: 0;
      left: 0;
      bottom: 0;
      width: var(--emp-sidebar-w);
      background: #ffffff;
      color: #475569;
      z-index: 1040;
      display: flex;
      flex-direction: column;
      border-right: 1px solid #e2e8f0;
      box-shadow: 2px 0 12px rgba(15, 23, 42, 0.04);
      transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .tw-emp-brand {
      height: var(--emp-topbar-h);
      padding: 0 18px;
      display: flex;
      align-items: center;
      gap: 10px;
      border-bottom: 1px solid #e2e8f0;
      text-decoration: none !important;
      flex-shrink: 0;
    }
    .tw-emp-brand img {
      width: 32px;
      height: 32px;
      border-radius: 8px;
      object-fit: cover;
      background: #fff;
      border: 1px solid #e2e8f0;
    }
    .tw-emp-brand-title {
      font-family: 'Lexend', sans-serif !important;
      font-weight: 700 !important;
      font-size: 16px !important;
      color: #0f172a;
      line-height: 1.1;
    }
    .tw-emp-brand-badge {
      display: inline-block;
      font-size: 9.5px !important;
      font-weight: 700 !important;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      padding: 2px 6px;
      border-radius: 4px;
      background: #ecfdf5;
      color: #059669;
      border: 1px solid #a7f3d0;
      margin-top: 2px;
    }

    .tw-emp-company-box {
      margin: 12px 12px 6px;
      padding: 10px 12px;
      border-radius: 10px;
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .tw-emp-company-logo {
      width: 38px;
      height: 38px;
      border-radius: 8px;
      object-fit: contain;
      background: #ffffff;
      border: 1px solid #e2e8f0;
      padding: 2px;
      flex-shrink: 0;
      cursor: pointer;
    }
    .tw-emp-company-name {
      font-size: 13.5px !important;
      font-weight: 600;
      color: #0f172a;
      line-height: 1.3;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .tw-emp-company-verified {
      font-size: 11.5px !important;
      color: #059669;
      display: flex;
      align-items: center;
      gap: 4px;
      margin-top: 2px;
    }

    .tw-emp-nav-scroll {
      flex: 1 1 auto;
      overflow-y: auto;
      padding: 6px 10px 14px;
    }
    .tw-emp-nav-scroll::-webkit-scrollbar { width: 4px; }
    .tw-emp-nav-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }

    .tw-emp-nav-section {
      font-size: 11px !important;
      font-weight: 700 !important;
      text-transform: uppercase;
      letter-spacing: 0.6px;
      color: #475569;
      padding: 12px 10px 5px;
    }
    .tw-emp-nav-list {
      list-style: none;
      padding: 0;
      margin: 0;
      display: flex;
      flex-direction: column;
      gap: 2px;
    }
    .tw-emp-nav-link {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 8.5px 11px;
      border-radius: 9px;
      color: #0f172a !important;
      font-size: 13.5px !important;
      font-weight: 600 !important;
      text-decoration: none !important;
      white-space: nowrap;
      transition: all 0.15s ease;
    }
    .tw-emp-nav-link > span:first-of-type {
      font-size: 13.5px !important;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .tw-emp-nav-link i.tw-nav-ic {
      width: 18px;
      text-align: center;
      font-size: 15px !important;
      color: #334155;
      flex-shrink: 0;
    }
    .tw-emp-nav-link:hover {
      background: #f1f5f9;
      color: #000000 !important;
    }
    .tw-emp-nav-link:hover i.tw-nav-ic {
      color: #059669;
    }
    .tw-emp-nav-link.active {
      background: #ecfdf5;
      color: #047857 !important;
      font-weight: 700 !important;
      box-shadow: inset 3.5px 0 0 #00b14f;
    }
    .tw-emp-nav-link.active i.tw-nav-ic {
      color: #059669;
    }
    .tw-emp-pill-count {
      margin-left: auto;
      font-size: 11.5px !important;
      font-weight: 700 !important;
      padding: 2px 8px;
      border-radius: 999px;
      background: #f1f5f9;
      color: #0f172a;
      border: 1px solid #cbd5e1;
    }
    .tw-emp-pill-hot {
      margin-left: auto;
      font-size: 11.5px !important;
      font-weight: 700 !important;
      padding: 2px 8px;
      border-radius: 999px;
      background: #fef2f2;
      color: #dc2626;
      border: 1px solid #fecaca;
    }

    .tw-emp-sidebar-footer {
      padding: 10px 12px;
      border-top: 1px solid #e2e8f0;
      display: flex;
      flex-direction: column;
      gap: 4px;
    }

    .tw-emp-main-wrap {
      margin-left: var(--emp-sidebar-w);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .tw-emp-topbar {
      position: sticky;
      top: 0;
      z-index: 1030;
      height: var(--emp-topbar-h);
      background: #ffffff;
      border-bottom: 1px solid #e2e8f0;
      padding: 0 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
    }

    .tw-emp-page-heading {
      font-size: 15.5px !important;
      font-weight: 700 !important;
      color: #0f172a;
      margin: 0;
    }

    .tw-emp-content {
      flex: 1 1 auto;
      padding: 20px 24px 32px;
      max-width: 1400px;
      width: 100%;
      margin: 0 auto;
    }

    .tw-saas-card {
      background: #ffffff;
      border: 1.5px solid #cbd5e1;
      border-radius: 12px;
      box-shadow: 0 2px 6px rgba(15, 23, 42, 0.07);
      padding: 20px;
    }

    .tw-status-tabs {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      border-bottom: 1.5px solid #cbd5e1;
      padding-bottom: 12px;
      margin-bottom: 16px;
    }
    .tw-status-tab {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 6px 12px;
      border-radius: 8px;
      font-size: 12.5px !important;
      font-weight: 600 !important;
      color: #475569 !important;
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      text-decoration: none !important;
      transition: all 0.15s ease;
    }
    .tw-status-tab:hover {
      background: #f1f5f9;
      color: #0f172a !important;
    }
    .tw-status-tab.active {
      background: #ecfdf5;
      color: #047857 !important;
      border-color: #6ee7b7;
    }

    .modal { z-index: 2100 !important; }
    .modal-backdrop { z-index: 2050 !important; }

    .tw-emp-backdrop {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.5);
      z-index: 1035;
    }

    @media (max-width: 991.98px) {
      .tw-emp-sidebar { transform: translateX(-100%); }
      .tw-emp-sidebar.open { transform: translateX(0); }
      .tw-emp-backdrop.show { display: block; }
      .tw-emp-main-wrap { margin-left: 0; }
      .tw-emp-topbar { padding: 0 16px; }
      .tw-emp-content { padding: 16px; }
    }
  </style>
</head>

<body class="tw-emp-body">
  @php
    $empUser = Auth::user();
    $empId = $empUser ? $empUser->id : 0;
    $empLogo = asset('assets/user/images/logo_web.jpg');
    if ($empUser && !empty($empUser->image)) {
      if (str_starts_with($empUser->image, 'http')) {
        $empLogo = $empUser->image;
      } elseif (file_exists(public_path('assets/user/profile_picture/thumb/' . $empUser->image))) {
        $empLogo = asset('assets/user/profile_picture/thumb/' . $empUser->image);
      } elseif (file_exists(public_path('assets/user/profile_picture/' . $empUser->image))) {
        $empLogo = asset('assets/user/profile_picture/' . $empUser->image);
      }
    }
    $empCompanyName = ($empUser && !empty($empUser->company_name))
      ? $empUser->company_name
      : ($empUser->fullname ?? 'Nhà tuyển dụng');

    $navJobCount = 0;
    $navUnviewedCvCount = 0;
    $navInterviewCount = 0;
    $navInvitedCount = 0;
    $navUnreadNotifCount = 0;
    $navUnreadMsgCount = 0;
    $navPlanBadge = 'FREE';
    $navPlanCode = 'free';
    if ($empId) {
      try {
        $navJobCount = \App\Models\Job::where('user_id', $empId)->count();
        $navUnviewedCvCount = \App\Models\JobApplication::where('employer_id', $empId)->whereNull('viewed_at')->count();
        $navInterviewCount = \App\Models\JobApplication::where('employer_id', $empId)->where('status', '2')->count();
        $navInvitedCount = \App\Models\JobInvitation::where('employer_id', $empId)->count();
        $navUnreadNotifCount = \DB::table('notifications_employer')->where('employer_id', $empId)->where('is_read', false)->count();
        $navUnreadMsgCount = \App\Models\Message::where('receiver_id', $empId)->where('is_read', false)->count();
        $navPlan = \App\Models\EmployerOrder::activePlanFor($empId);
        $navPlanBadge = $navPlan['badge_label'] ?? 'FREE';
        $navPlanCode = $navPlan['code'] ?? 'free';
      } catch (\Throwable $e) {}
    }
  @endphp

  <div class="tw-emp-backdrop" id="empSidebarBackdrop" onclick="toggleEmpSidebar()"></div>

  {{-- LEFT SIDEBAR --}}
  <aside class="tw-emp-sidebar" id="empSidebar">
    <a href="{{ route('employer.dashboard') }}" class="tw-emp-brand">
      <img src="{{ asset('assets/user/images/logo_web.jpg') }}" alt="TopWork">
      <div>
        <div class="tw-emp-brand-title">TopWork</div>
        <span class="tw-emp-brand-badge">Employer Portal</span>
      </div>
    </a>

    <div class="tw-emp-company-box">
      <img src="{{ $empLogo }}" alt="{{ $empCompanyName }}" class="tw-emp-company-logo"
        data-bs-toggle="modal" data-bs-target="#exampleModal" title="Bấm để đổi logo công ty">
      <div class="overflow-hidden flex-grow-1">
        <div class="tw-emp-company-name" title="{{ $empCompanyName }}">{{ $empCompanyName }}</div>
        <div class="tw-emp-company-verified">
          <i class="fa fa-check-circle"></i> <span>Doanh nghiệp xác thực</span>
        </div>
      </div>
    </div>

    <div class="tw-emp-nav-scroll">
      <div class="tw-emp-nav-section">Bảng điều khiển</div>
      <ul class="tw-emp-nav-list">
        <li>
          <a href="{{ route('employer.dashboard') }}" class="tw-emp-nav-link {{ request()->routeIs('employer.dashboard') ? 'active' : '' }}">
            <i class="fa fa-pie-chart tw-nav-ic"></i>
            <span>Bảng tin tổng quan</span>
          </a>
        </li>
      </ul>

      <div class="tw-emp-nav-section">Quản lý Tuyển dụng</div>
      <ul class="tw-emp-nav-list">
        <li>
          <a href="{{ route('account.createJob') }}" class="tw-emp-nav-link {{ request()->routeIs('account.createJob') ? 'active' : '' }}">
            <i class="fa fa-plus-circle tw-nav-ic"></i>
            <span>Đăng tin tuyển dụng</span>
          </a>
        </li>
        <li>
          <a href="{{ route('account.myJobs') }}" class="tw-emp-nav-link {{ request()->routeIs('account.myJobs', 'account.editJob') ? 'active' : '' }}">
            <i class="fa fa-briefcase tw-nav-ic"></i>
            <span>Chiến dịch tin đăng</span>
            @if ($navJobCount > 0)
              <span class="tw-emp-pill-count">{{ $navJobCount }}</span>
            @endif
          </a>
        </li>
        <li>
          <a href="{{ route('employer.candidates') }}" class="tw-emp-nav-link {{ request()->routeIs('employer.candidates', 'JobDetail_employer') ? 'active' : '' }}">
            <i class="fa fa-address-card-o tw-nav-ic"></i>
            <span>Quản lý CV ứng tuyển</span>
            @if ($navUnviewedCvCount > 0)
              <span class="tw-emp-pill-hot" title="CV mới chưa mở xem">{{ $navUnviewedCvCount }}</span>
            @endif
          </a>
        </li>
        <li>
          <a href="{{ route('employer.interviews') }}" class="tw-emp-nav-link {{ request()->routeIs('employer.interviews') ? 'active' : '' }}">
            <i class="fa fa-calendar-check-o tw-nav-ic"></i>
            <span>Lịch hẹn phỏng vấn</span>
            @if ($navInterviewCount > 0)
              <span class="tw-emp-pill-count" style="background: #e0f2fe; color: #0284c7; border-color: #bae6fd;">{{ $navInterviewCount }}</span>
            @endif
          </a>
        </li>
        <li>
          <a href="{{ route('employer.findCandidates') }}" class="tw-emp-nav-link {{ request()->routeIs('employer.findCandidates') ? 'active' : '' }}">
            <i class="fa fa-search tw-nav-ic"></i>
            <span>Tìm ứng viên (Kho CV)</span>
          </a>
        </li>
        <li>
          <a href="{{ route('employer.invitedCandidates') }}" class="tw-emp-nav-link {{ request()->routeIs('employer.invitedCandidates') ? 'active' : '' }}">
            <i class="fa fa-paper-plane-o tw-nav-ic"></i>
            <span>CV đã mời ứng tuyển</span>
            @if ($navInvitedCount > 0)
              <span class="tw-emp-pill-count" id="sidebarInvitedBadge">{{ $navInvitedCount }}</span>
            @endif
          </a>
        </li>
        <li>
          <a href="{{ route('employer.billing') }}" class="tw-emp-nav-link {{ request()->routeIs('employer.billing*') ? 'active' : '' }}">
            <i class="fa fa-diamond tw-nav-ic"></i>
            <span>Gói dịch vụ</span>
            <span class="tw-emp-pill-count"
              style="background: {{ $navPlanCode === 'vip' ? '#fef3c7' : ($navPlanCode === 'pro' ? '#ecfdf5' : '#f1f5f9') }}; color: {{ $navPlanCode === 'vip' ? '#b45309' : ($navPlanCode === 'pro' ? '#047857' : '#475569') }}; border-color: {{ $navPlanCode === 'vip' ? '#fde68a' : ($navPlanCode === 'pro' ? '#a7f3d0' : '#e2e8f0') }};">
              {{ $navPlanBadge }}
            </span>
          </a>
        </li>
      </ul>

      <div class="tw-emp-nav-section">Thương hiệu & Tương tác</div>
      <ul class="tw-emp-nav-list">
        <li>
          <a href="{{ route('account.messages') }}" class="tw-emp-nav-link {{ request()->routeIs('account.messages') ? 'active' : '' }}">
            <i class="fa fa-comments-o tw-nav-ic"></i>
            <span>Tin nhắn ứng viên</span>
            @if ($navUnreadMsgCount > 0)
              <span class="tw-emp-pill-hot">{{ $navUnreadMsgCount }}</span>
            @endif
          </a>
        </li>
        <li>
          <a href="{{ route('account.notificationEmployer') }}" class="tw-emp-nav-link {{ request()->routeIs('account.notificationEmployer') ? 'active' : '' }}">
            <i class="fa fa-bell-o tw-nav-ic"></i>
            <span>Thông báo hệ thống</span>
            @if ($navUnreadNotifCount > 0)
              <span class="tw-emp-pill-hot">{{ $navUnreadNotifCount }}</span>
            @endif
          </a>
        </li>
        <li>
          <a href="{{ route('account.profile') }}" class="tw-emp-nav-link {{ request()->routeIs('account.profile') ? 'active' : '' }}">
            <i class="fa fa-building-o tw-nav-ic"></i>
            <span>Hồ sơ công ty & HR</span>
          </a>
        </li>
      </ul>
    </div>

    <div class="tw-emp-sidebar-footer">
      <a href="{{ route('company.detail', $empId) }}" target="_blank" class="tw-emp-nav-link">
        <i class="fa fa-external-link tw-nav-ic"></i>
        <span>Xem trang công ty</span>
      </a>
      <a href="{{ route('account.logout') }}" class="tw-emp-nav-link" style="color: #dc2626 !important;">
        <i class="fa fa-sign-out tw-nav-ic" style="color: #dc2626;"></i>
        <span>Đăng xuất tài khoản</span>
      </a>
    </div>
  </aside>

  {{-- MAIN WORKSPACE --}}
  <div class="tw-emp-main-wrap">
    <header class="tw-emp-topbar">
      <div class="d-flex align-items-center gap-2">
        <button type="button" class="btn btn-sm btn-light border d-lg-none" onclick="toggleEmpSidebar()">
          <i class="fa fa-bars"></i>
        </button>
        <h1 class="tw-emp-page-heading">@yield('page_title', 'Trung tâm Quản trị Tuyển dụng')</h1>
      </div>

      <div class="d-flex align-items-center gap-2">
        <a href="{{ route('home') }}" class="btn btn-sm btn-light border text-secondary d-none d-md-inline-flex">
          <i class="fa fa-globe"></i> <span>Trang việc làm</span>
        </a>

        <a href="{{ route('account.notificationEmployer') }}" class="btn btn-sm btn-light border position-relative" title="Thông báo Nhà tuyển dụng">
          <i class="fa fa-bell-o text-dark"></i>
          @if ($navUnreadNotifCount > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 9.5px !important; padding: 2px 5px;">
              {{ $navUnreadNotifCount > 99 ? '99+' : $navUnreadNotifCount }}
            </span>
          @endif
        </a>

        <a href="{{ route('account.createJob') }}" class="btn btn-sm text-white" style="background: #00b14f; border-color: #00b14f;">
          <i class="fa fa-plus"></i> <span>Đăng tin ngay</span>
        </a>

        <div class="dropdown">
          <button class="btn btn-sm btn-light border rounded-pill px-2 py-1" type="button" data-bs-toggle="dropdown">
            <img src="{{ $empLogo }}" alt="logo" class="rounded-circle border" style="width: 24px; height: 24px; object-fit: cover;">
            <span class="d-none d-sm-inline text-dark text-truncate" style="max-width: 130px; font-size: 12.5px !important;">
              {{ $empUser->fullname ?? 'HR' }}
            </span>
            <i class="fa fa-caret-down text-muted" style="font-size: 11px;"></i>
          </button>
          <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-1" style="font-size: 13px; border-radius: 10px; min-width: 210px;">
            <li class="px-3 py-2 border-bottom">
              <div class="fw-bold text-dark text-truncate" style="font-size: 13px;">{{ $empCompanyName }}</div>
              <div class="text-muted text-truncate" style="font-size: 11.5px;">{{ $empUser->email ?? '' }}</div>
            </li>
            <li><a class="dropdown-item py-2" href="{{ route('account.profile') }}"><i class="fa fa-building-o me-2 text-muted"></i>Hồ sơ công ty</a></li>
            <li><a class="dropdown-item py-2" href="{{ route('company.detail', $empId) }}" target="_blank"><i class="fa fa-external-link me-2 text-muted"></i>Xem trang công ty</a></li>
            <li><button type="button" class="dropdown-item py-2" data-bs-toggle="modal" data-bs-target="#exampleModal"><i class="fa fa-camera me-2 text-muted"></i>Đổi logo công ty</button></li>
            <li><hr class="dropdown-divider my-1"></li>
            <li><a class="dropdown-item py-2 text-danger fw-semibold" href="{{ route('account.logout') }}"><i class="fa fa-sign-out me-2"></i>Đăng xuất</a></li>
          </ul>
        </div>
      </div>
    </header>

    <main class="tw-emp-content">
      @yield('main')
    </main>
  </div>

  {{-- Modal Đổi Logo Công Ty --}}
  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="border-radius: 12px;">
        <div class="modal-header">
          <h5 class="modal-title fw-bold" id="exampleModalLabel">Cập nhật Logo Doanh nghiệp</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="profilePicForm" name="profilePicForm" action="" method="post">
            <div class="mb-3">
              <label for="image" class="form-label">Chọn ảnh logo vuông rõ nét (PNG, JPG)</label>
              <input type="file" class="form-control" id="image" name="image" accept="image/*">
              <p class="text-danger small mt-1 mb-0" id="image-error"></p>
            </div>
            <div class="d-flex justify-content-end gap-2">
              <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Đóng</button>
              <button type="submit" class="btn text-white" style="background: #00b14f;">Lưu Logo</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script src="{{ asset('assets/user/js/jquery-3.6.0.min.js') }}"></script>
  <script src="{{ asset('assets/user/js/select2.min.js') }}"></script>
  <script src="{{ asset('assets/user/js/sweetalert.js') }}"></script>
  <script src="{{ asset('assets/user/choices/public/assets/scripts/choices.min.js') }}"></script>
  <script src="{{ asset('assets/user/js/bootstrap.bundle.5.1.3.min.js') }}"></script>
  <script src="{{ asset('assets/user/js/custom.js') }}"></script>
  <script src="{{ asset('assets/user/js/datepicker.js') }}"></script>
  <script src="{{ asset('assets/user/trumbowyg/trumbowyg.min.js') }}"></script>
  <script src="{{ asset('assets/user/js/toastr.min.js') }}"></script>

  @include('front.layouts.chat_widget')

  @if (session()->has('toastr'))
    <script>
      toastr.options = { "closeButton": true, "progressBar": true, "positionClass": "toast-top-right", "timeOut": "5000" };
      @foreach (session('toastr') as $type => $message)
        toastr.{{ $type }}(@json($message));
      @endforeach
    </script>
  @endif

  <script>
    function toggleEmpSidebar() {
      document.getElementById('empSidebar')?.classList.toggle('open');
      document.getElementById('empSidebarBackdrop')?.classList.toggle('show');
    }

    function startCandidateChat(jobId, candidateId, btnEl) {
      if (!candidateId) {
        if (typeof toastr !== 'undefined') toastr.warning('Không xác định được ứng viên để nhắn tin.');
        return;
      }
      var oldHtml = btnEl ? btnEl.innerHTML : '';
      if (btnEl) {
        btnEl.disabled = true;
        btnEl.innerHTML = '<i class="fa fa-spinner fa-spin"></i>';
      }
      $.ajax({
        url: '{{ route('chat.init') }}',
        type: 'POST',
        dataType: 'json',
        data: {
          _token: '{{ csrf_token() }}',
          job_id: jobId || 0,
          candidate_id: candidateId
        },
        success: function(res) {
          if (res.status && res.conversation_id) {
            window.location.href = '{{ route('account.messages') }}?conversation_id=' + res.conversation_id;
          } else {
            if (btnEl) { btnEl.disabled = false; btnEl.innerHTML = oldHtml; }
            if (typeof toastr !== 'undefined') toastr.error(res.message || 'Không thể mở cuộc trò chuyện.');
          }
        },
        error: function(xhr) {
          if (btnEl) { btnEl.disabled = false; btnEl.innerHTML = oldHtml; }
          var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Không thể mở cuộc trò chuyện lúc này.';
          if (typeof toastr !== 'undefined') toastr.error(msg);
        }
      });
    }

    $('.textarea').trumbowyg();

    $.ajaxSetup({
      headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    $("#profilePicForm").submit(function(e) {
      e.preventDefault();
      var submitBtn = $(this).find('button[type="submit"]');
      submitBtn.prop('disabled', true).text('Đang tải lên...');
      $("#image-error").html('');

      var formData = new FormData(this);
      $.ajax({
        url: '{{ route('account.updateProfilePicture') }}',
        type: 'post',
        data: formData,
        dataType: 'json',
        contentType: false,
        processData: false,
        success: function(response) {
          submitBtn.prop('disabled', false).text('Lưu Logo');
          if (response.status == false) {
            if (response.errors && response.errors.image) {
              $("#image-error").html(response.errors.image);
            }
          } else {
            window.location.reload();
          }
        },
        error: function() {
          submitBtn.prop('disabled', false).text('Lưu Logo');
          $("#image-error").html('Có lỗi xảy ra khi tải ảnh lên, vui lòng thử lại!');
        }
      });
    });
  </script>

  @include('partials.realtime_pusher')
  @yield('customJs')
</body>

</html>
