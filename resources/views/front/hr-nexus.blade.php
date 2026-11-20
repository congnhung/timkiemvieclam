@extends('front.layouts.app')

@section('main')
<style>
  .tw-nexus-hero {
    background: linear-gradient(135deg, #0f172a 0%, #111827 55%, #064e3b 100%);
    color: #ffffff;
    padding: 72px 0;
  }
  .tw-nexus-mockup {
    background: #1e293b;
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 16px;
    padding: 18px;
    box-shadow: 0 24px 48px rgba(0, 0, 0, 0.35);
  }
  .tw-nexus-feature {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 24px;
    height: 100%;
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
  }
  .tw-nexus-feature:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 24px -8px rgba(15, 23, 42, 0.08);
    border-color: rgba(0, 177, 79, 0.35);
  }
  .tw-nexus-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: #ecfdf5;
    color: #00b14f;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    margin-bottom: 16px;
  }
  .tw-step-num {
    width: 36px;
    height: 36px;
    border-radius: 999px;
    background: #00b14f;
    color: #fff;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    margin-bottom: 12px;
  }
</style>

{{-- HERO SECTION --}}
<section class="tw-nexus-hero">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <span class="badge rounded-pill px-3 py-1.5 mb-3" style="background: rgba(0, 177, 79, 0.22); color: #4ade80; border: 1px solid rgba(74, 222, 128, 0.4);">
          TopWork Employer Portal — Nền tảng Quản trị Tuyển dụng B2B
        </span>
        <h1 class="display-6 fw-bold text-white mb-3" style="line-height: 1.25;">
          Đăng tin miễn phí, sàng lọc CV bằng AI & tìm đúng nhân sự trong 24 giờ
        </h1>
        <p class="text-white-50 mb-4" style="font-size: 15px; line-height: 1.65;">
          Không gian quản trị tuyển dụng độc lập dành riêng cho Doanh nghiệp: Tự động viết JD chuẩn HR, xếp hạng ứng viên theo điểm AI Match, khai thác Kho CV mở tìm việc và hẹn lịch phỏng vấn khép kín.
        </p>

        <div class="d-flex flex-wrap gap-3 mb-4">
          @if (Auth::check() && Auth::user()->role === 'employer')
            <a href="{{ route('employer.dashboard') }}" class="btn btn-lg text-white fw-bold px-4" style="background: #00b14f; font-size: 15px; border-radius: 10px;">
              Mở Cổng Nhà Tuyển Dụng &rarr;
            </a>
            <a href="{{ route('employer.findCandidates') }}" class="btn btn-lg btn-outline-light px-4" style="font-size: 15px; border-radius: 10px;">
              Tìm ứng viên ngay
            </a>
          @else
            <a href="{{ route('account.employer.registration') }}" class="btn btn-lg text-white fw-bold px-4" style="background: #00b14f; font-size: 15px; border-radius: 10px;">
              Đăng ký Nhà tuyển dụng miễn phí
            </a>
            <a href="{{ route('account.login') }}" class="btn btn-lg btn-outline-light px-4" style="font-size: 15px; border-radius: 10px;">
              Đăng nhập Cổng NTD
            </a>
          @endif
        </div>

        <div class="d-flex flex-wrap gap-4 pt-2 border-top border-secondary">
          <div>
            <div class="h4 fw-bold mb-0" style="color: #4ade80;">{{ number_format($totalCompanies) }}+</div>
            <small class="text-white-50">Doanh nghiệp xác thực</small>
          </div>
          <div>
            <div class="h4 fw-bold mb-0 text-white">{{ number_format($totalCandidates) }}+</div>
            <small class="text-white-50">Hồ sơ ứng viên</small>
          </div>
          <div>
            <div class="h4 fw-bold mb-0" style="color: #38bdf8;">{{ number_format($totalActiveJobs) }}+</div>
            <small class="text-white-50">Chiến dịch đang chạy</small>
          </div>
        </div>
      </div>

      {{-- Interactive SaaS Dashboard Preview Mockup --}}
      <div class="col-lg-6">
        <div class="tw-nexus-mockup">
          <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom border-secondary">
            <div class="d-flex align-items-center gap-2">
              <span style="width:10px;height:10px;border-radius:50%;background:#ef4444;display:inline-block;"></span>
              <span style="width:10px;height:10px;border-radius:50%;background:#f59e0b;display:inline-block;"></span>
              <span style="width:10px;height:10px;border-radius:50%;background:#22c55e;display:inline-block;"></span>
              <span class="ms-2 small text-white-50 fw-medium">TopWork Employer Portal · ATS</span>
            </div>
            <span class="badge rounded-pill" style="background: rgba(0,177,79,0.25); color: #4ade80; font-size: 10.5px;">AI Active</span>
          </div>

          <div class="row g-2 mb-3">
            <div class="col-4">
              <div class="p-2.5 rounded-3" style="background: rgba(255,255,255,0.05);">
                <div class="text-white-50" style="font-size: 11px;">Tin đang chạy</div>
                <div class="fw-bold text-white fs-5">12</div>
              </div>
            </div>
            <div class="col-4">
              <div class="p-2.5 rounded-3" style="background: rgba(255,255,255,0.05);">
                <div class="text-white-50" style="font-size: 11px;">CV mới tiếp nhận</div>
                <div class="fw-bold fs-5" style="color: #4ade80;">48</div>
              </div>
            </div>
            <div class="col-4">
              <div class="p-2.5 rounded-3" style="background: rgba(255,255,255,0.05);">
                <div class="text-white-50" style="font-size: 11px;">Lịch phỏng vấn</div>
                <div class="fw-bold fs-5" style="color: #38bdf8;">09</div>
              </div>
            </div>
          </div>

          <div class="p-3 rounded-3" style="background: #0f172a;">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="small fw-semibold text-white">Xếp hạng Ứng viên tự động bằng AI</span>
              <span class="text-white-50" style="font-size: 11px;">Tức thì 0.01s</span>
            </div>
            <div class="d-flex align-items-center justify-content-between py-2 border-bottom border-secondary">
              <div>
                <div class="text-white fw-semibold" style="font-size: 13px;">Nguyễn Minh Anh</div>
                <div class="text-white-50" style="font-size: 11px;">Senior PHP Laravel · 3 năm KN</div>
              </div>
              <span class="badge rounded-pill" style="background: #dcfce7; color: #15803d;">✨ AI Match 92%</span>
            </div>
            <div class="d-flex align-items-center justify-content-between pt-2">
              <div>
                <div class="text-white fw-semibold" style="font-size: 13px;">Trần Hoàng Nam</div>
                <div class="text-white-50" style="font-size: 11px;">Fullstack Developer · 2 năm KN</div>
              </div>
              <span class="badge rounded-pill" style="background: #e0f2fe; color: #0369a1;">✨ AI Match 84%</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- 4 CORE FEATURES --}}
<section class="tw-section tw-section-alt">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="h3 fw-bold text-dark mb-2">Hệ sinh thái Tuyển dụng Toàn diện cho HR</h2>
      <p class="text-muted mb-0">Rút ngắn 70% thời gian sàng lọc và nâng tầm thương hiệu tuyển dụng của doanh nghiệp</p>
    </div>

    <div class="row g-4 mb-5">
      <div class="col-md-6 col-lg-3">
        <div class="tw-nexus-feature">
          <div class="tw-nexus-icon"><i class="fa fa-magic"></i></div>
          <h5 class="fw-bold text-dark" style="font-size: 16px;">AI Viết JD Tự động</h5>
          <p class="text-muted small mb-0">Chỉ cần nhập tiêu đề vị trí, AI tự động tạo trọn bộ Mô tả công việc, Yêu cầu ứng viên và Chế độ phúc lợi chuẩn mực.</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="tw-nexus-feature">
          <div class="tw-nexus-icon"><i class="fa fa-bolt"></i></div>
          <h5 class="fw-bold text-dark" style="font-size: 16px;">AI Match Sàng lọc CV</h5>
          <p class="text-muted small mb-0">Tự động chấm điểm % tương thích giữa CV và JD, chỉ rõ điểm mạnh, kỹ năng còn thiếu và sắp xếp ứng viên tiềm năng lên đầu.</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="tw-nexus-feature">
          <div class="tw-nexus-icon"><i class="fa fa-search"></i></div>
          <h5 class="fw-bold text-dark" style="font-size: 16px;">Kho CV Mở Tìm việc</h5>
          <p class="text-muted small mb-0">Chủ động tìm kiếm các ứng viên đang bật trạng thái tìm việc theo kỹ năng, khu vực và gửi lời mời ứng tuyển chỉ với 1 click.</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="tw-nexus-feature">
          <div class="tw-nexus-icon"><i class="fa fa-calendar-check-o"></i></div>
          <h5 class="fw-bold text-dark" style="font-size: 16px;">ATS & Lịch Phỏng vấn</h5>
          <p class="text-muted small mb-0">Quản lý phễu ứng viên tập trung, đặt lịch họp Google Meet/Zoom, đồng bộ lịch và xuất báo cáo Excel tiếng Việt chuẩn xác.</p>
        </div>
      </div>
    </div>

    {{-- 4-STEP WORKFLOW --}}
    <div class="p-4 p-md-5 rounded-4 bg-white border">
      <h4 class="fw-bold text-dark text-center mb-4">Quy trình 4 bước tuyển dụng khép kín trên TopWork</h4>
      <div class="row g-4 text-center">
        <div class="col-sm-6 col-lg-3">
          <div class="tw-step-num">1</div>
          <h6 class="fw-bold text-dark">Tạo trang Thương hiệu</h6>
          <p class="text-muted small mb-0">Đăng ký tài khoản NTD, xác thực doanh nghiệp và thiết lập Landing Page công ty chuyên nghiệp.</p>
        </div>
        <div class="col-sm-6 col-lg-3">
          <div class="tw-step-num">2</div>
          <h6 class="fw-bold text-dark">Đăng chiến dịch bằng AI</h6>
          <p class="text-muted small mb-0">Khởi tạo tin tuyển dụng nhanh với Trợ lý AI viết JD và tiếp cận hàng nghìn ứng viên phù hợp.</p>
        </div>
        <div class="col-sm-6 col-lg-3">
          <div class="tw-step-num">3</div>
          <h6 class="fw-bold text-dark">Duyệt AI Match & Săn CV</h6>
          <p class="text-muted small mb-0">Xem điểm AI Match, đọc thư giới thiệu hoặc chủ động mời ứng viên từ Kho CV công khai.</p>
        </div>
        <div class="col-sm-6 col-lg-3">
          <div class="tw-step-num">4</div>
          <h6 class="fw-bold text-dark">Phỏng vấn & Tuyển dụng</h6>
          <p class="text-muted small mb-0">Gửi lịch phỏng vấn trực tuyến, chat trực tiếp với ứng viên và chốt nhân sự nhanh chóng.</p>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
