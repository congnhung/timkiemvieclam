<!DOCTYPE html>
<html lang="vi">

  <head>
    <meta charset="utf-8" />
    <title>Admin Portal — Hệ thống Quản trị Tuyển dụng</title>
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('admin/images/favicon.ico') }}">

    <!-- Restore Admin Content Theme before paint to avoid flash -->
    <script>
      (function () {
        var saved = localStorage.getItem('admin_pro_theme');
        if (saved === 'dark') {
          document.documentElement.setAttribute('data-admin-theme', 'dark');
        }
      })();
    </script>

    <!-- Theme Config Js -->
    <script src="{{ asset('admin/js/config.js') }}"></script>

    <!-- Vendor css -->
    <link href="{{ asset('admin/css/vendor.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- Icons css (Subsetted inline-font 32KB: zero FOIT / instant 0ms render) -->
    <link href="{{ asset('admin/css/icons-lite.css') }}?v={{ filemtime(public_path('admin/css/icons-lite.css')) }}" rel="stylesheet" type="text/css" />

    <!-- App css -->
    <link href="{{ asset('admin/css/app.min.css') }}" rel="stylesheet" type="text/css" id="app-style" />
    <link href="{{ asset('admin/css/app.css') }}" rel="stylesheet" type="text/css" />

    <!-- Admin Pro Style B Theme -->
    <link href="{{ asset('admin/css/admin-pro.css') }}?v={{ filemtime(public_path('admin/css/admin-pro.css')) }}" rel="stylesheet" type="text/css" />

    <link href="{{ asset('admin/vendor/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />

    <!-- Google Fonts: Be Vietnam Pro (Optimized native Vietnamese diacritics) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <style>
      :root {
        --osen-font-sans-serif: 'Be Vietnam Pro', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
        --bs-body-font-family: 'Be Vietnam Pro', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
      }
      html, body, h1, h2, h3, h4, h5, h6, button, input, select, textarea, .btn, .form-control, .form-select, .table, .badge, .dropdown-menu {
        font-family: 'Be Vietnam Pro', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif !important;
      }
      .ti, [class^="ti-"], [class*=" ti-"] {
        font-family: 'tabler-icons' !important;
        font-style: normal;
        font-weight: 400;
        font-variant: normal;
        text-transform: none;
        line-height: 1;
        display: inline-block;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
      }

      /* Projector-Ready High Contrast (Admin Light Mode only) */
      html:not([data-admin-theme="dark"]) .card {
        border: 1.5px solid #cbd5e1 !important;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06) !important;
      }
      html:not([data-admin-theme="dark"]) .text-muted {
        color: #334155 !important;
      }
      html:not([data-admin-theme="dark"]) .table thead th {
        color: #0f172a !important;
        font-weight: 700 !important;
        background-color: #f1f5f9 !important;
        border-bottom: 1.5px solid #cbd5e1 !important;
      }
      html:not([data-admin-theme="dark"]) .table tbody td {
        color: #0f172a !important;
        border-color: #cbd5e1 !important;
      }
      html:not([data-admin-theme="dark"]) .form-control,
      html:not([data-admin-theme="dark"]) .form-select {
        border: 1.5px solid #94a3b8 !important;
        color: #0f172a !important;
      }
      html:not([data-admin-theme="dark"]) .badge {
        font-weight: 600 !important;
      }
      html:not([data-admin-theme="dark"]) .sidenav-menu .side-nav-link {
        color: #0f172a !important;
        font-weight: 600 !important;
      }
      html:not([data-admin-theme="dark"]) .sidenav-menu .side-nav-title {
        color: #475569 !important;
        font-weight: 700 !important;
      }
    </style>

    @if (request()->routeIs('admin.edit.*', 'admin.handbook.*', 'admin.mbtiQuestions.*'))
      <link rel="stylesheet" href="{{ asset('assets/user/trumbowyg/trumbowyg.min.css') }}" />
    @endif
  </head>

  <body>
    <div class="wrapper">
      <!-- Sidenav Menu Start -->
      @include('admin.body.sidebar')
      <!-- Sidenav Menu End -->

      <!-- Topbar Start -->
      @include('admin.body.header')
      <!-- Topbar End -->

      <div class="page-content">
        <div class="page-container">
          @yield('content')
        </div>
      </div>
    </div>

    <script src="{{ asset('admin/js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('admin/js/vendor.min.js') }}"></script>
    <script src="{{ asset('admin/js/app.js') }}"></script>
    <script src="{{ asset('admin/js/extended-sweetalerts.js') }}"></script>

    <!-- ApexCharts (only on dashboard) & Plugins -->
    @if (request()->routeIs('admin.home'))
      <script src="{{ asset('admin/vendor/apexcharts/apexcharts.min.js') }}"></script>
    @endif
    <script src="{{ asset('admin/vendor/sweetalert2/sweetalert2.min.js') }}"></script>
    @if (request()->routeIs('admin.edit.*', 'admin.handbook.*', 'admin.mbtiQuestions.*'))
      <script src="{{ asset('assets/user/trumbowyg/trumbowyg.min.js') }}"></script>
    @endif

    <script>
      if ($.fn.trumbowyg && $('.textarea').length > 0) {
        $('.textarea').trumbowyg({
          btns: [
            ['viewHTML'],
            ['undo', 'redo'],
            ['formatting'],
            ['strong', 'em', 'del'],
            ['superscript', 'subscript'],
            ['link'],
            ['justifyLeft', 'justifyCenter', 'justifyRight', 'justifyFull'],
            ['unorderedList', 'orderedList'],
            ['horizontalRule'],
            ['removeformat'],
            ['fullscreen']
          ]
        });
      }

      // Admin Pro Theme Toggle + Global Quick Search (Ctrl+K)
      (function () {
        var toggleBtn = document.getElementById('apThemeToggle');
        var themeIcon = document.getElementById('apThemeIcon');

        function syncIcon() {
          if (!themeIcon) return;
          var isDark = document.documentElement.getAttribute('data-admin-theme') === 'dark';
          themeIcon.className = isDark ? 'ti ti-sun fs-19' : 'ti ti-moon fs-19';
        }
        syncIcon();

        if (toggleBtn) {
          toggleBtn.addEventListener('click', function () {
            var isDark = document.documentElement.getAttribute('data-admin-theme') === 'dark';
            if (isDark) {
              document.documentElement.removeAttribute('data-admin-theme');
              localStorage.setItem('admin_pro_theme', 'light');
            } else {
              document.documentElement.setAttribute('data-admin-theme', 'dark');
              localStorage.setItem('admin_pro_theme', 'dark');
            }
            syncIcon();
            window.dispatchEvent(new CustomEvent('adminThemeChanged'));
          });
        }

        // Ctrl+K Global Quick Search
        var searchInput = document.getElementById('apGlobalSearch');
        var searchBox = document.getElementById('apSearchResults');
        var searchUrl = "{{ route('admin.quickSearch') }}";
        var timer = null;

        document.addEventListener('keydown', function (e) {
          if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
            if (searchInput) {
              e.preventDefault();
              searchInput.focus();
              searchInput.select();
            }
          }
          if (e.key === 'Escape' && searchBox) {
            searchBox.classList.remove('show');
          }
        });

        if (searchInput && searchBox) {
          searchInput.addEventListener('input', function () {
            var q = this.value.trim();
            clearTimeout(timer);
            if (q.length < 2) {
              searchBox.classList.remove('show');
              searchBox.innerHTML = '';
              return;
            }
            timer = setTimeout(function () {
              fetch(searchUrl + '?q=' + encodeURIComponent(q), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
              })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                  var html = '';
                  if (data.jobs && data.jobs.length) {
                    html += '<div class="ap-search-group-title">Việc làm</div>';
                    data.jobs.forEach(function (j) {
                      var badge = j.status === 0
                        ? '<span class="badge bg-warning-subtle text-warning fs-10">Chờ duyệt</span>'
                        : (j.status === 1 ? '<span class="badge bg-success-subtle text-success fs-10">Đang mở</span>' : '<span class="badge bg-secondary-subtle text-secondary fs-10">Đã khóa</span>');
                      html += '<a class="ap-search-item" href="' + j.url + '"><div class="text-truncate"><div class="fw-semibold text-truncate">' + escapeHtml(j.title) + '</div><div class="fs-11 text-muted text-truncate">' + escapeHtml(j.sub) + '</div></div>' + badge + '</a>';
                    });
                  }
                  if (data.employers && data.employers.length) {
                    html += '<div class="ap-search-group-title">Nhà tuyển dụng</div>';
                    data.employers.forEach(function (e) {
                      html += '<a class="ap-search-item" href="' + e.url + '"><div class="text-truncate"><div class="fw-semibold text-truncate">' + escapeHtml(e.title) + '</div><div class="fs-11 text-muted text-truncate">' + escapeHtml(e.sub) + '</div></div><i class="ti ti-arrow-up-right text-muted"></i></a>';
                    });
                  }
                  if (data.users && data.users.length) {
                    html += '<div class="ap-search-group-title">Ứng viên</div>';
                    data.users.forEach(function (u) {
                      html += '<a class="ap-search-item" href="' + u.url + '"><div class="text-truncate"><div class="fw-semibold text-truncate">' + escapeHtml(u.title) + '</div><div class="fs-11 text-muted text-truncate">' + escapeHtml(u.sub) + '</div></div><i class="ti ti-arrow-up-right text-muted"></i></a>';
                    });
                  }
                  if (!html) {
                    html = '<div class="p-3 text-center text-muted fs-13">Không tìm thấy kết quả phù hợp cho "' + escapeHtml(q) + '"</div>';
                  }
                  searchBox.innerHTML = html;
                  searchBox.classList.add('show');
                })
                .catch(function () {});
            }, 220);
          });

          document.addEventListener('click', function (e) {
            if (!searchInput.contains(e.target) && !searchBox.contains(e.target)) {
              searchBox.classList.remove('show');
            }
          });
        }

        function escapeHtml(str) {
          return String(str || '').replace(/[&<>"']/g, function (m) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m];
          });
        }
      })();
    </script>
    @include('partials.realtime_pusher')
    @yield('customJs')
  </body>

</html>
