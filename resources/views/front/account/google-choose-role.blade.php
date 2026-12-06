<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Chọn vai trò tài khoản — TopWork</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Be Vietnam Pro', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            min-height: 100vh;
            background: radial-gradient(circle at top left, #ecfdf5 0%, #f8fafc 45%, #eff6ff 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            color: #0f172a;
        }
        .role-card-wrap {
            width: 100%;
            max-width: 740px;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 12px 32px -8px rgba(15, 23, 42, 0.08), 0 4px 12px -4px rgba(15, 23, 42, 0.04);
            border: 1px solid rgba(15, 23, 42, 0.07);
            padding: 32px;
        }
        .brand-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 16px;
        }
        .brand-row img {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid #e2e8f0;
        }
        .brand-row span {
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -0.03em;
            color: #00b14f;
        }
        .verified-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #047857;
            font-size: 12.5px;
            font-weight: 500;
            padding: 6px 14px;
            border-radius: 999px;
            margin-bottom: 16px;
        }
        .verified-pill strong {
            font-weight: 600;
            color: #065f46;
        }
        .header-center {
            text-align: center;
            margin-bottom: 24px;
        }
        .header-center h1 {
            font-size: 24px;
            font-weight: 700;
            letter-spacing: -0.025em;
            line-height: 1.3;
            color: #0f172a;
            margin-bottom: 8px;
        }
        .header-center p {
            font-size: 14px;
            font-weight: 400;
            color: #64748b;
            line-height: 1.6;
            max-width: 520px;
            margin: 0 auto;
        }
        .role-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        @media (max-width: 640px) {
            .role-grid { grid-template-columns: 1fr; }
            .role-card-wrap { padding: 24px 20px; }
        }
        .role-option {
            border: 1.5px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.2s ease, border-color 0.2s ease;
        }
        .role-option.opt-cand:hover {
            border-color: rgba(2, 132, 199, 0.45);
            box-shadow: 0 12px 24px -8px rgba(2, 132, 199, 0.14);
            transform: translateY(-2px);
        }
        .role-option.opt-emp:hover {
            border-color: rgba(0, 177, 79, 0.45);
            box-shadow: 0 12px 24px -8px rgba(0, 177, 79, 0.14);
            transform: translateY(-2px);
        }
        .role-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }
        .icon-cand { background: #e0f2fe; color: #0284c7; }
        .icon-emp { background: #ecfdf5; color: #00b14f; }
        .role-option h2 {
            font-size: 17px;
            font-weight: 700;
            letter-spacing: -0.015em;
            margin-bottom: 8px;
            color: #0f172a;
        }
        .role-option .role-desc {
            font-size: 13.5px;
            font-weight: 400;
            color: #475569;
            line-height: 1.6;
            margin-bottom: 16px;
        }
        .role-features {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 20px;
            font-size: 12.5px;
            color: #334155;
        }
        .role-features li {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .role-btn {
            width: 100%;
            height: 44px;
            border: none;
            border-radius: 10px;
            padding: 0 16px;
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 600;
            letter-spacing: -0.01em;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.16s ease;
        }
        .role-btn:active {
            transform: scale(0.98);
        }
        .btn-cand {
            background: #0284c7;
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(2, 132, 199, 0.22);
        }
        .btn-cand:hover {
            background: #0369a1;
            box-shadow: 0 6px 14px rgba(2, 132, 199, 0.28);
        }
        .btn-emp {
            background: #00b14f;
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(0, 177, 79, 0.22);
        }
        .btn-emp:hover {
            background: #009643;
            box-shadow: 0 6px 14px rgba(0, 177, 79, 0.28);
        }
        .footer-link {
            text-align: center;
            margin-top: 24px;
            font-size: 13px;
            color: #64748b;
        }
        .footer-link a {
            color: #00b14f;
            text-decoration: none;
            font-weight: 600;
        }
        .footer-link a:hover { text-decoration: underline; }
    </style>
</head>

<body>
    @php
        $displayName = mb_convert_case(trim((string) ($pending['fullname'] ?? 'bạn')), MB_CASE_TITLE, 'UTF-8');
    @endphp
    <div class="role-card-wrap">
        <div class="brand-row">
            <img src="{{ asset('assets/user/images/logo_web.jpg') }}" alt="TopWork Logo">
            <span>TopWork</span>
        </div>

        <div class="header-center">
            <div class="verified-pill">
                <svg width="15" height="15" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <span>Đã xác thực Google: <strong>{{ $pending['email'] }}</strong></span>
            </div>
            <h1>Chào mừng {{ $displayName }}!</h1>
            <p>Đây là lần đầu Gmail này đăng nhập vào TopWork. Vui lòng chọn vai trò tài khoản phù hợp để tiếp tục.</p>
        </div>

        <div class="role-grid">
            {{-- Lựa chọn 1: Ứng viên --}}
            <div class="role-option opt-cand">
                <div>
                    <div class="role-icon icon-cand">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                    </div>
                    <h2>Tôi là Ứng viên</h2>
                    <p class="role-desc">Dành cho người tìm kiếm việc làm, sinh viên và chuyên gia phát triển sự nghiệp.</p>
                    <ul class="role-features">
                        <li>
                            <svg width="14" height="14" viewBox="0 0 20 20" fill="#0284c7"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span>Tạo CV Online chuyên nghiệp &amp; xuất PDF</span>
                        </li>
                        <li>
                            <svg width="14" height="14" viewBox="0 0 20 20" fill="#0284c7"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span>Tìm việc bằng Trợ lý AI &amp; chấm điểm AI Match</span>
                        </li>
                        <li>
                            <svg width="14" height="14" viewBox="0 0 20 20" fill="#0284c7"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span>Nhận lịch phỏng vấn &amp; Offer trực tiếp qua Gmail</span>
                        </li>
                    </ul>
                </div>
                <form action="{{ route('google.submitRole') }}" method="POST">
                    @csrf
                    <input type="hidden" name="role" value="user">
                    <button type="submit" class="role-btn btn-cand">
                        <span>Tiếp tục là Ứng viên</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </button>
                </form>
            </div>

            {{-- Lựa chọn 2: Nhà tuyển dụng --}}
            <div class="role-option opt-emp">
                <div>
                    <div class="role-icon icon-emp">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="4" y="2" width="16" height="20" rx="2" ry="2"/>
                            <path d="M9 22v-4h6v4"/>
                            <path d="M8 6h.01M16 6h.01M12 6h.01M12 10h.01M12 14h.01M16 10h.01M16 14h.01M8 10h.01M8 14h.01"/>
                        </svg>
                    </div>
                    <h2>Tôi là Nhà tuyển dụng</h2>
                    <p class="role-desc">Dành cho Doanh nghiệp &amp; phòng Nhân sự tìm kiếm và quản lý ứng viên.</p>
                    <ul class="role-features">
                        <li>
                            <svg width="14" height="14" viewBox="0 0 20 20" fill="#00b14f"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span>Đăng tin nhanh tích hợp AI tự sinh JD</span>
                        </li>
                        <li>
                            <svg width="14" height="14" viewBox="0 0 20 20" fill="#00b14f"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span>Quản lý phỏng vấn nhiều vòng (V1, V2, V3)</span>
                        </li>
                        <li>
                            <svg width="14" height="14" viewBox="0 0 20 20" fill="#00b14f"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span>Gửi lịch hẹn &amp; Offer tự động qua Gmail thật</span>
                        </li>
                    </ul>
                </div>
                <form action="{{ route('google.submitRole') }}" method="POST">
                    @csrf
                    <input type="hidden" name="role" value="employer">
                    <button type="submit" class="role-btn btn-emp">
                        <span>Đăng ký Nhà tuyển dụng</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </button>
                </form>
            </div>
        </div>

        <div class="footer-link">
            Nhầm tài khoản Google? <a href="{{ route('account.login') }}">Quay lại trang Đăng nhập</a>
        </div>
    </div>
</body>

</html>
