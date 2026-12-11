<!DOCTYPE html>
<html class="no-js" lang="vi" />

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
  <title>@yield('title', 'TopWork - Website Tuyển dụng và Tìm kiếm Việc làm Hàng đầu')</title>
  <meta name="description" content="@yield('meta_description', 'Tìm kiếm việc làm uy tín, tạo CV trực tuyến chuẩn ATS, đánh giá độ phù hợp bằng AI và kết nối trực tiếp với nhà tuyển dụng hàng đầu.')" />
  <meta name="robots" content="index, follow" />
  <link rel="canonical" href="{{ url()->current() }}" />
  <meta property="og:type" content="website" />
  <meta property="og:title" content="@yield('title', 'TopWork - Website Tuyển dụng và Tìm kiếm Việc làm Hàng đầu')" />
  <meta property="og:description" content="@yield('meta_description', 'Tìm kiếm việc làm uy tín, tạo CV trực tuyến chuẩn ATS, đánh giá độ phù hợp bằng AI và kết nối trực tiếp với nhà tuyển dụng hàng đầu.')" />
  <meta property="og:url" content="{{ url()->current() }}" />
  <meta property="og:image" content="{{ asset('assets/user/images/logo_web.jpg') }}" />
  @if(env('GOOGLE_SITE_VERIFICATION'))
    <meta name="google-site-verification" content="{{ env('GOOGLE_SITE_VERIFICATION') }}" />
  @endif
  <meta name="viewport"
    content="width=device-width, initial-scale=1, shrink-to-fit=no, maximum-scale=1, user-scalable=no" />
  <meta name="HandheldFriendly" content="True" />
  <meta name="pinterest" content="nopin" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <!-- Google Fonts: Lexend (Tiếng Việt), Inter (English), Noto Sans SC (Chinese) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Lexend:wght@300;400;500;600;700;800;900&family=Noto+Sans+SC:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <!-- Immediate Theme & Language Initializer (No Flicker) -->
  <script>
    (function() {
      try {
        var theme = localStorage.getItem('topwork_theme');
        if (theme === 'dark') {
          document.documentElement.classList.add('dark');
        }
        var lang = localStorage.getItem('topwork_lang') || 'vi';
        document.documentElement.setAttribute('lang', lang);
        document.documentElement.classList.add('lang-' + lang);
      } catch(e) {}
    })();
  </script>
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
</head>

<body data-instant-intensity="mousedown">

  @include('front.layouts.header')

  @yield('main')
  @if (Auth::check() && Auth::user()->role === 'user')
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title pb-0" id="exampleModalLabel">Đổi ảnh đại diện</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form id="profilePicForm" name="profilePicForm" action="" method="post">
              <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Chọn ảnh đại diện</label>
                <input type="file" class="form-control" id="image" name="image">
                <p class="text-danger" id="image-error"></p>
              </div>
              <div class="d-flex justify-content-end gap-2">
                <button type="button" class="tw-btn tw-btn-secondary" data-bs-dismiss="modal">Đóng</button>
                <button type="submit" class="tw-btn tw-btn-primary">Cập nhật</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  @endif

  @if (Auth::check() && Auth::user()->role === 'employer')
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title pb-0" id="exampleModalLabel">Đổi ảnh logo công ty</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form id="profilePicForm" name="profilePicForm" action="" method="post">
              <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Chọn logo</label>
                <input type="file" class="form-control" id="image" name="image">
                <p class="text-danger" id="image-error"></p>
              </div>
              <div class="d-flex justify-content-end gap-2">
                <button type="button" class="tw-btn tw-btn-secondary" data-bs-dismiss="modal">Đóng</button>
                <button type="submit" class="tw-btn tw-btn-primary">Cập nhật</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  @endif

  @include('front.layouts.footer')


  <script src="{{ asset('assets/user/js/jquery-3.6.0.min.js') }}"></script>
  <script src="{{ asset('assets/user/js/jquery.js') }}"></script>
  <script src="{{ asset('assets/user/js/select2.min.js') }}"></script>
  <script src="{{ asset('assets/user/js/sweetalert.js') }}"></script>
  <script src="{{ asset('assets/user/choices/public/assets/scripts/choices.min.js') }}"></script>
  <script src="{{ asset('assets/user/js/bootstrap.bundle.5.1.3.min.js') }}"></script>
  {{-- <script src="{{ asset('admin/vendor/bootstrap/bootstrap.js') }}"></script> --}}
  <script src="{{ asset('assets/user/js/instantpages.5.1.0.min.js') }}"></script>
  <script src="{{ asset('assets/user/js/lazyload.17.6.0.min.js') }}"></script>
  <script src="{{ asset('assets/user/js/custom.js') }}"></script>
  <script src="{{ asset('assets/user/js/datepicker.js') }}"></script>
  <script src="{{ asset('assets/user/trumbowyg/trumbowyg.min.js') }}"></script>
  <script src="{{ asset('assets/user/js/toastr.min.js') }}"></script>

  @if (session()->has('toastr'))
    <script>
      toastr.options = {
        "closeButton": true,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "timeOut": "6000"
      };

      @foreach (session('toastr') as $type => $message)
        toastr.{{ $type }}('{{ $message }}');
      @endforeach
    </script>
  @endif

  <script>
    $('.textarea').trumbowyg();

    $.ajaxSetup({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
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
          submitBtn.prop('disabled', false).text('Cập nhật');
          if (response.status == false) {
            var errors = response.errors;
            if (errors.image) {
              $("#image-error").html(errors.image);
            }
          } else {
            window.location.reload();
          }
        },
        error: function(xhr) {
          submitBtn.prop('disabled', false).text('Cập nhật');
          console.error(xhr);
          $("#image-error").html('Có lỗi xảy ra khi xử lý ảnh, vui lòng thử lại!');
        }
      });
    });
  </script>

  <script>
    window.addEventListener('beforeunload', function () {
      var progressBar = document.getElementById('progressBar');
      var progressContainer = document.getElementById('progressBarContainer') || document.querySelector('.tw-progress-bar-wrap');

      // Hiển thị thanh tiến trình khi trang bắt đầu chuyển
      if (progressContainer) progressContainer.style.display = 'block';
      if (progressBar) {
        progressBar.style.width = '0%';
        progressBar.setAttribute('aria-valuenow', 0);
      }

      var progress = 0;
      var interval = setInterval(function () {
        if (progress < 90) {
          progress += 2; // Tăng chiều rộng dần lên 90% khi đang chuyển trang
          if (progressBar) {
            progressBar.style.width = progress + '%';
            progressBar.setAttribute('aria-valuenow', progress);
          }
        } else {
          clearInterval(interval); // Dừng tăng khi đạt đến 90%
        }
      }, 50); // Điều chỉnh tốc độ tăng (ms)
    });

    document.addEventListener('readystatechange', function () {
      var progressBar = document.getElementById('progressBar');
      var progressContainer = document.getElementById('progressBarContainer') || document.querySelector('.tw-progress-bar-wrap');

      if (document.readyState === 'complete') {
        // Khi trang tải hoàn tất, hoàn thành thanh tiến trình
        if (progressBar) {
          progressBar.style.width = '100%';
          progressBar.setAttribute('aria-valuenow', 100);
        }
        setTimeout(function () {
          if (progressContainer) progressContainer.style.display = 'none';
        }, 80);
      }
    });
  </script>

  @include('front.layouts.support_report_widget')
  @include('front.layouts.ai_chat_widget')
  @include('front.layouts.chat_widget')

  {{-- Global Theme (Sáng/Tối) and Language (VI/EN/ZH) Manager --}}
  <script>
    const topworkTranslations = {
      vi: {
        code: 'VI',
        flag: 'https://flagcdn.com/w20/vn.png',
        fontName: 'Lexend',
        nav_jobs: 'Việc làm',
        nav_tools: 'Công cụ',
        nav_handbook: 'Cẩm nang',
        nav_hrnexus: 'HR Nexus',
        nav_north: 'Miền Bắc',
        nav_login: 'Đăng nhập',
        nav_register: 'Đăng ký',
        nav_notif: 'Thông báo',
        nav_find_job: 'Tìm việc làm',
        nav_cv_templates: 'Mẫu CV xin việc',
        nav_cv_online: 'Tạo CV online',
        nav_manage_cv: 'Quản lý CV đã tạo',
        ask_ai: 'Hỏi AI',
        search_placeholder: 'Nhập vị trí muốn ứng tuyển...',
        all_careers: 'Tất cả ngành nghề',
        all_locations: 'Tất cả địa điểm',
        search_btn: 'Tìm việc',
        immediate_job: 'Việc đi làm ngay',
        no_cv_job: 'Việc không cần CV',
        badge_new: 'Mới',
        all_cats_link: 'Tất cả các ngành',
        stat_jobs: 'Việc làm đang tuyển',
        stat_companies: 'Doanh nghiệp hàng đầu',
        stat_candidates: 'Ứng viên tin tưởng',
        hero_title: 'Tìm đúng việc',
        hero_subtitle: 'Nhanh hơn. Dễ dàng hơn!',
        explore_jobs: 'Khám phá việc làm →',
        profile: 'Trang cá nhân',
        messages: 'Tin nhắn',
        my_cv: 'CV của tôi',
        saved_jobs: 'Việc làm đã lưu',
        applied_jobs: 'Việc làm đã ứng tuyển',
        posted_jobs: 'Việc làm đã đăng',
        create_job: 'Đăng tin mới',
        admin_panel: 'Trang quản trị',
        logout: 'Đăng xuất',
        urgent_heading: 'Việc làm nổi bật',
        urgent_sub: 'Các vị trí có chế độ đãi ngộ tốt và nhiều ứng viên quan tâm',
        urgent_view_all: 'Xem tất cả'
      },
      en: {
        code: 'EN',
        flag: 'https://flagcdn.com/w20/gb.png',
        fontName: 'Inter',
        nav_jobs: 'Jobs',
        nav_tools: 'Tools',
        nav_handbook: 'Career Guide',
        nav_hrnexus: 'HR Nexus',
        nav_north: 'North Region',
        nav_login: 'Log In',
        nav_register: 'Sign Up',
        nav_notif: 'Notifications',
        nav_find_job: 'Find Jobs',
        nav_cv_templates: 'CV Templates',
        nav_cv_online: 'Create CV Online',
        nav_manage_cv: 'Manage My CVs',
        ask_ai: 'Ask AI',
        search_placeholder: 'Enter job title or keyword...',
        all_careers: 'All Careers',
        all_locations: 'All Locations',
        search_btn: 'Search',
        immediate_job: 'Immediate Start',
        no_cv_job: 'No CV Required',
        badge_new: 'New',
        all_cats_link: 'All Categories',
        stat_jobs: 'Active Jobs',
        stat_companies: 'Top Companies',
        stat_candidates: 'Trusted Candidates',
        hero_title: 'Find The Right Job',
        hero_subtitle: 'Faster. Easier!',
        explore_jobs: 'Explore Jobs →',
        profile: 'My Profile',
        messages: 'Messages',
        my_cv: 'My Resumes',
        saved_jobs: 'Saved Jobs',
        applied_jobs: 'Applied Jobs',
        posted_jobs: 'Posted Jobs',
        create_job: 'Post a Job',
        admin_panel: 'Admin Dashboard',
        logout: 'Log Out',
        urgent_heading: 'Featured Jobs',
        urgent_sub: 'High-salary positions with great benefits',
        urgent_view_all: 'View All'
      },
      zh: {
        code: '中文',
        flag: 'https://flagcdn.com/w20/cn.png',
        fontName: 'Noto Sans SC',
        nav_jobs: '找工作',
        nav_tools: '求职工具',
        nav_handbook: '职业指南',
        nav_hrnexus: 'HR 枢纽',
        nav_north: '北部地区',
        nav_login: '登录',
        nav_register: '注册',
        nav_notif: '通知中心',
        nav_find_job: '搜索职位',
        nav_cv_templates: '简历模板',
        nav_cv_online: '在线制作简历',
        nav_manage_cv: '我的简历管理',
        ask_ai: '咨询 AI',
        search_placeholder: '输入期望职位或关键词...',
        all_careers: '全部行业',
        all_locations: '全部地区',
        search_btn: '搜索职位',
        immediate_job: '立即入职',
        no_cv_job: '免简历入职',
        badge_new: '最新',
        all_cats_link: '全部行业分类',
        stat_jobs: '个热招职位',
        stat_companies: '家顶尖企业',
        stat_candidates: '名求职者信赖',
        hero_title: '找到满意好工作',
        hero_subtitle: '更快，更简单！',
        explore_jobs: '浏览全部职位 →',
        profile: '个人主页',
        messages: '我的消息',
        my_cv: '我的简历',
        saved_jobs: '已收藏职位',
        applied_jobs: '已申请职位',
        posted_jobs: '已发布职位',
        create_job: '发布新职位',
        admin_panel: '管理控制台',
        logout: '退出登录',
        urgent_heading: '精选热门职位',
        urgent_sub: '高薪福利优厚，招聘中',
        urgent_view_all: '查看全部'
      }
    };

    function toggleTheme() {
      const isDark = document.documentElement.classList.toggle('dark');
      try {
        localStorage.setItem('topwork_theme', isDark ? 'dark' : 'light');
      } catch(e) {}
      syncThemeUI(isDark);
    }

    function syncThemeUI(isDark) {
      const moon = document.querySelector('.tw-theme-icon-moon');
      const sun = document.querySelector('.tw-theme-icon-sun');
      if (moon && sun) {
        if (isDark) {
          moon.style.display = 'none';
          sun.style.display = 'inline-block';
        } else {
          moon.style.display = 'inline-block';
          sun.style.display = 'none';
        }
      }
    }

    function setLanguage(lang) {
      if (!topworkTranslations[lang]) lang = 'vi';
      try {
        localStorage.setItem('topwork_lang', lang);
      } catch(e) {}

      document.documentElement.setAttribute('lang', lang);
      document.documentElement.classList.remove('lang-vi', 'lang-en', 'lang-zh');
      document.documentElement.classList.add('lang-' + lang);
      if (document.body) {
        document.body.classList.remove('lang-vi', 'lang-en', 'lang-zh');
        document.body.classList.add('lang-' + lang);
      }

      const dict = topworkTranslations[lang];

      // Update current flag & code on header button
      const flagEl = document.getElementById('currentLangFlag');
      const codeEl = document.getElementById('currentLangCode');
      if (flagEl) flagEl.src = dict.flag;
      if (codeEl) codeEl.textContent = dict.code;

      // Update checkmarks in dropdown
      document.querySelectorAll('.tw-lang-check').forEach(el => el.classList.add('d-none'));
      const activeCheck = document.querySelector('.' + lang + '-check');
      if (activeCheck) activeCheck.classList.remove('d-none');

      // Update elements with data-i18n
      document.querySelectorAll('[data-i18n]').forEach(el => {
        const key = el.getAttribute('data-i18n');
        if (dict[key]) {
          if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') {
            el.placeholder = dict[key];
          } else {
            el.textContent = dict[key];
          }
        }
      });

      // Update elements with data-i18n-placeholder
      document.querySelectorAll('[data-i18n-placeholder]').forEach(el => {
        const key = el.getAttribute('data-i18n-placeholder');
        if (dict[key]) {
          el.placeholder = dict[key];
        }
      });
    }

    // Auto initialize on load
    document.addEventListener('DOMContentLoaded', function() {
      const isDark = document.documentElement.classList.contains('dark');
      syncThemeUI(isDark);

      const savedLang = localStorage.getItem('topwork_lang') || 'vi';
      setLanguage(savedLang);
    });
  </script>

  @include('partials.realtime_pusher')
  @yield('customJs')
</body>

</html>
