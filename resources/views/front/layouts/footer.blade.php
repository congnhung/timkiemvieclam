<footer class="tw-footer">
  <div class="container">
    <div class="tw-footer-top">
      {{-- Brand Column --}}
      <div class="tw-footer-brand">
        <a href="{{ route('home') }}" class="d-inline-flex align-items-center gap-2.5 text-decoration-none mb-2">
          <img src="{{ asset('assets/user/images/logo_web_footer.png') }}" alt="TopWork" class="tw-footer-logo">
          <span class="tw-footer-brand-title">Top<span style="color: #00b14f;">Work</span></span>
        </a>
        <p class="tw-footer-tagline">Nền tảng công nghệ tuyển dụng & kết nối việc làm hàng đầu Việt Nam.</p>
        <div class="tw-footer-socials">
          <a href="https://facebook.com/" target="_blank" title="Facebook"><i class="fa fa-facebook"></i></a>
          <a href="https://linkedin.com/" target="_blank" title="LinkedIn"><i class="fa fa-linkedin"></i></a>
          <a href="https://twitter.com/" target="_blank" title="Twitter"><i class="fa fa-twitter"></i></a>
          <a href="https://youtube.com/" target="_blank" title="YouTube"><i class="fa fa-youtube-play"></i></a>
        </div>
      </div>

      {{-- Column Ứng viên --}}
      <div class="tw-footer-col">
        <h6 class="tw-footer-col-title">Ứng viên</h6>
        <ul>
          <li><a href="{{ route('jobs') }}">Tìm việc làm</a></li>
          <li><a href="{{ route('cv.builder') }}">Tạo CV Online</a></li>
          <li><a href="{{ route('tools.salary') }}">Tính lương Gross - Net</a></li>
          <li><a href="{{ route('tools.insurance') }}">Tính BHTN & BHXH 1 lần</a></li>
          <li><a href="{{ route('tools.mbti') }}">Trắc nghiệm MBTI</a></li>
          <li><a href="{{ route('career.handbook') }}">Cẩm nang nghề nghiệp</a></li>
          @if(Auth::check() && Auth::user()->role === 'user')
            <li><a href="{{ route('cv.myResumes') }}">CV của tôi</a></li>
            <li><a href="{{ route('account.savedJobs') }}">Việc đã lưu</a></li>
          @else
            <li><a href="{{ route('account.login') }}">Đăng nhập ứng viên</a></li>
          @endif
        </ul>
      </div>

      {{-- Column Nhà tuyển dụng --}}
      <div class="tw-footer-col">
        <h6 class="tw-footer-col-title">Nhà tuyển dụng</h6>
        <ul>
          @if(Auth::check() && Auth::user()->role === 'employer')
            <li><a href="{{ route('employer.dashboard') }}">Tổng quan chiến dịch</a></li>
            <li><a href="{{ route('employer.findCandidates') }}">Tìm ứng viên (Kho CV)</a></li>
            <li><a href="{{ route('account.createJob') }}">Đăng tin tuyển dụng</a></li>
            <li><a href="{{ route('account.myJobs') }}">Quản lý tin đăng</a></li>
          @else
            <li><a href="{{ route('hr.nexus') }}">Giải pháp HR Nexus</a></li>
            <li><a href="{{ route('account.employer.registration') }}">Đăng ký tuyển dụng</a></li>
            <li><a href="{{ route('account.login') }}">Đăng nhập NTD</a></li>
          @endif
        </ul>
      </div>

      {{-- Column Liên hệ --}}
      <div class="tw-footer-col">
        <h6 class="tw-footer-col-title">Liên hệ</h6>
        <ul class="tw-footer-contact-list">
          <li><i class="fa fa-phone me-2 text-success"></i>0123.456.789</li>
          <li><i class="fa fa-envelope-o me-2 text-success"></i>contact@topwork.vn</li>
          <li><i class="fa fa-map-marker me-2 text-success"></i>Hà Nội, Việt Nam</li>
        </ul>
      </div>
    </div>
  </div>

  <div class="tw-footer-bottom">
    <div class="container">
      <div class="tw-footer-bottom-inner">
        <span>© {{ date('Y') }} <strong>TopWork.vn</strong> — Tuyển dụng trực tuyến uy tín</span>
        <span>Designed by <a href="#" class="tw-footer-credit">CôngNhung</a></span>
      </div>
    </div>
  </div>
</footer>
