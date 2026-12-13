@extends('front.layouts.app')

@section('main')
  <section class="tw-section tw-section-alt" style="padding-top: var(--sp-4);">
    <div class="container">
      
      <!-- Breadcrumb -->
      <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0" style="font-size: var(--text-sm);">
          <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Trang chủ</a></li>
          <li class="breadcrumb-item"><a href="{{ route('companies') }}" class="text-decoration-none text-muted">Doanh nghiệp</a></li>
          <li class="breadcrumb-item active text-dark fw-medium text-truncate" style="max-width: 350px;" aria-current="page">
            {{ $employer->company_name ?? ($employer->fullname ?? 'Hồ sơ công ty') }}
          </li>
        </ol>
      </nav>

      <!-- COMPANY HERO BANNER CARD -->
      <div class="tw-content-card p-0 overflow-hidden mb-4 border-0 shadow-sm" style="border-radius: 16px;">
        @php
          $coverUrl = asset('assets/user/images/covers/default_cover.jpg');
          if (!empty($employer->company_cover)) {
              if (str_starts_with($employer->company_cover, 'http')) {
                  $coverUrl = $employer->company_cover;
              } elseif (file_exists(public_path('assets/user/images/covers/' . $employer->company_cover))) {
                  $coverUrl = asset('assets/user/images/covers/' . $employer->company_cover);
              }
          }
        @endphp

        <!-- Cover Banner Image -->
        <div style="height: 220px; position: relative; background: url('{{ $coverUrl }}') center/cover no-repeat;">
          <div style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,0.45) 0%, rgba(0,0,0,0.05) 60%, transparent 100%);"></div>

          {{-- Nút đổi ảnh bìa nhanh khi đúng tài khoản nhà tuyển dụng --}}
          @if (Auth::check() && (Auth::id() == $employer->id || Auth::user()->role === 'admin'))
            <form id="quickCoverForm" action="{{ route('account.updateProfileCompany') }}" method="POST" enctype="multipart/form-data" style="display: none;">
              @csrf
              <input type="hidden" name="_method" value="PUT">
              <input type="hidden" name="company_name" value="{{ $employer->company_name ?? $employer->fullname }}">
              <input type="file" id="quickCoverInput" name="company_cover" accept="image/*" onchange="uploadCompanyCover(this)">
            </form>
            <button type="button" class="btn btn-sm btn-light border shadow-sm position-absolute" style="bottom: 14px; right: 18px; z-index: 5; font-size: 12px; font-weight: 500;" onclick="document.getElementById('quickCoverInput').click();">
              <i class="fa fa-camera me-1"></i> Đổi ảnh bìa
            </button>
          @endif
        </div>

        <!-- Header Info (Logo sits halfway on banner, Name sits completely below banner) -->
        <div class="px-4 pb-4 pt-2" style="background: #ffffff; position: relative;">
          <div class="d-flex flex-column flex-md-row align-items-start gap-3 gap-md-4">
            
            <!-- Company Logo (ONLY Logo moves up by -55px) -->
            @php
              $logoUrl = asset('assets/user/images/logo_web.jpg');
              if (!empty($employer->image)) {
                  if (str_starts_with($employer->image, 'http')) {
                      $logoUrl = $employer->image;
                  } elseif (file_exists(public_path('assets/user/profile_picture/thumb/' . $employer->image))) {
                      $logoUrl = asset('assets/user/profile_picture/thumb/' . $employer->image);
                  } elseif (file_exists(public_path('assets/user/profile_picture/' . $employer->image))) {
                      $logoUrl = asset('assets/user/profile_picture/' . $employer->image);
                  }
              }
            @endphp
            <div class="flex-shrink-0" style="margin-top: -55px; position: relative; z-index: 3;">
              <img src="{{ $logoUrl }}" 
                   alt="{{ $employer->company_name ?? 'Company Logo' }}" 
                   class="shadow-sm bg-white p-1"
                   style="width: 110px; height: 110px; object-fit: contain; border-radius: 16px; border: 3px solid #ffffff;">
            </div>

            <!-- Company Name & Meta Tags (Clean, completely in white area, NO overlap) -->
            <div class="flex-grow-1 pt-2">
              <div class="d-flex flex-wrap align-items-center gap-2 mb-1.5">
                <h1 class="h3 fw-bold mb-0 text-dark" style="letter-spacing: -0.3px; line-height: 1.3;">
                  {{ $employer->company_name ?? ($employer->fullname ?? 'Nhà tuyển dụng') }}
                </h1>
                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1" style="font-size: 11px;">
                  Doanh nghiệp xác thực
                </span>
              </div>

              <!-- Meta Items (Clean text, no unnecessary icons) -->
              <div class="d-flex flex-wrap align-items-center gap-2 text-muted small mb-3" style="font-size: 13px;">
                @if (!empty($employer->company_industry))
                  <span>{{ $employer->company_industry }}</span>
                  <span class="text-secondary">•</span>
                @endif

                <span>{{ $employer->province ?? 'Toàn quốc' }}</span>

                @if (!empty($employer->company_size))
                  <span class="text-secondary">•</span>
                  <span>{{ $employer->company_size }}</span>
                @endif

                <span class="text-secondary">•</span>
                <span class="text-dark fw-medium">{{ $activeJobsCount }} vị trí đang tuyển</span>

                <span class="text-secondary">•</span>
                <span class="text-dark fw-medium"><span id="companyFollowersCount" style="font-size: inherit;">{{ $followersCount ?? 0 }}</span> người theo dõi</span>
              </div>

              <!-- Actions Buttons (Clean & minimal) -->
              <div class="d-flex flex-wrap gap-2">
                <a href="#company-jobs" class="tw-btn tw-btn-primary shadow-xs" style="font-size: 13px; padding: 7px 18px;">
                  Việc làm đang tuyển ({{ $activeJobsCount }})
                </a>

                @if (!Auth::check() || Auth::id() != $employer->id)
                  <button type="button" id="btnFollowCompany" onclick="toggleFollowCompany({{ $employer->id }})"
                    class="tw-btn {{ !empty($isFollowing) ? 'tw-btn-primary' : 'tw-btn-outline' }}"
                    style="font-size: 13px; padding: 7px 16px;">
                    <span id="followCompanyText" style="font-size: inherit;">{{ !empty($isFollowing) ? '✓ Đang theo dõi' : '+ Theo dõi công ty' }}</span>
                  </button>
                @endif

                @if (!empty($employer->company_website))
                  <a href="{{ $employer->company_website }}" target="_blank" class="tw-btn tw-btn-outline" style="font-size: 13px; padding: 7px 16px;">
                    Website công ty ↗
                  </a>
                @endif

                @if (!empty($employer->company_facebook))
                  <a href="{{ $employer->company_facebook }}" target="_blank" class="tw-btn tw-btn-outline" style="font-size: 13px; padding: 7px 16px;">
                    Fanpage
                  </a>
                @endif

                <button type="button" class="tw-btn tw-btn-outline" onclick="copyCompanyUrl()" style="font-size: 13px; padding: 7px 16px;" title="Chia sẻ trang">
                  Chia sẻ
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- MAIN CONTENT: 2 COLUMNS -->
      <div class="row g-4">
        <!-- LEFT COLUMN: ABOUT & JOBS -->
        <div class="col-lg-8">
          
          <!-- 1. GIỚI THIỆU DOANH NGHIỆP -->
          <div class="tw-content-card mb-4">
            <h3 class="mb-3 pb-2 border-bottom" style="font-size: 18px;">
              Giới thiệu về doanh nghiệp
            </h3>

            <div class="company-desc text-secondary" style="font-size: 14px; line-height: 1.7;">
              @if (!empty($employer->company_description))
                {!! nl2br(e($employer->company_description)) !!}
              @else
                <p>
                  Chào mừng bạn đến với trang tuyển dụng chính thức của 
                  <strong class="text-dark">{{ $employer->company_name ?? 'Doanh nghiệp' }}</strong> trên TopWork!
                </p>
                <p>
                  Chúng tôi cam kết xây dựng một môi trường làm việc văn minh, năng động, khuyến khích sự sáng tạo và đổi mới. 
                  Tại đây, mỗi thành viên đều được trao cơ hội để bứt phá giới hạn bản thân, phát huy tối đa năng lực và nhận được sự đãi ngộ xứng đáng.
                </p>
              @endif
            </div>

            <!-- Cultural Highlights (Clean, no clunky icons) -->
            <div class="row g-3 mt-3 pt-3 border-top">
              <div class="col-sm-4">
                <div class="p-3 rounded-3 bg-light border h-100 text-center">
                  <h6 class="fw-bold mb-1 text-dark" style="font-size: 13px;">Đãi ngộ cạnh tranh</h6>
                  <p class="text-muted small mb-0" style="font-size: 11.5px;">Chính sách lương thưởng rõ ràng, đánh giá năng lực minh bạch.</p>
                </div>
              </div>
              <div class="col-sm-4">
                <div class="p-3 rounded-3 bg-light border h-100 text-center">
                  <h6 class="fw-bold mb-1 text-dark" style="font-size: 13px;">Lộ trình thăng tiến</h6>
                  <p class="text-muted small mb-0" style="font-size: 11.5px;">Định hướng phát triển chuyên môn, nâng tầm kỹ năng vững vàng.</p>
                </div>
              </div>
              <div class="col-sm-4">
                <div class="p-3 rounded-3 bg-light border h-100 text-center">
                  <h6 class="fw-bold mb-1 text-dark" style="font-size: 13px;">Môi trường năng động</h6>
                  <p class="text-muted small mb-0" style="font-size: 11.5px;">Đồng nghiệp gắn kết, teambuilding và phúc lợi chu đáo.</p>
                </div>
              </div>
            </div>
          </div>

          <!-- 2. DANH SÁCH VIỆC LÀM ĐANG TUYỂN DỤNG -->
          <div class="tw-content-card" id="company-jobs">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4 pb-2 border-bottom">
              <div>
                <h3 class="mb-0" style="font-size: 18px;">
                  Vị trí đang tuyển dụng
                </h3>
              </div>
              <span class="badge bg-light text-dark border px-3 py-1.5 rounded-pill" style="font-size: 12px;">
                Tổng số: <strong class="text-success">{{ $activeJobsCount }}</strong> công việc
              </span>
            </div>

            @if ($jobs->isNotEmpty())
              <div class="d-flex flex-column gap-3">
                @foreach ($jobs as $job)
                  <div class="p-3 rounded-3 border bg-white shadow-xs hover-card transition-all" style="border-color: #e2e8f0 !important;">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-2">
                      <div class="flex-grow-1">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                          <a href="{{ route('jobDetail', $job->id) }}" class="fw-bold text-dark text-decoration-none fs-6 hover-brand">
                            {{ $job->title }}
                          </a>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-2 text-muted small mb-2" style="font-size: 12px;">
                          @if ($job->jobType)
                            <span class="badge bg-light text-dark border">{{ $job->jobType->name }}</span>
                          @endif
                          @if ($job->career)
                            <span class="badge bg-light text-muted border">{{ $job->career->name }}</span>
                          @endif
                          <span>{{ $job->province ?? 'Toàn quốc' }}</span>
                        </div>
                      </div>

                      <!-- Mức lương & Hành động -->
                      <div class="text-md-end flex-shrink-0">
                        <div class="fw-bold text-success mb-2" style="font-size: 14px;">
                          {{ !empty($job->salary) ? $job->salary : 'Thỏa thuận' }}
                        </div>
                        <a href="{{ route('jobDetail', $job->id) }}" class="tw-btn tw-btn-primary" style="font-size: 12px; padding: 5px 14px;">
                          Xem chi tiết & Ứng tuyển
                        </a>
                      </div>
                    </div>

                    <!-- Hạn chót -->
                    <div class="pt-2 mt-2 border-top d-flex justify-content-between align-items-center text-muted" style="font-size: 11.5px;">
                      <span>
                        Hạn nộp: {{ $job->expiration_date ? \Carbon\Carbon::parse($job->expiration_date)->format('d/m/Y') : 'Tuyển liên tục' }}
                      </span>
                      <span>
                        Đăng ngày: {{ \Carbon\Carbon::parse($job->created_at)->format('d/m/Y') }}
                      </span>
                    </div>
                  </div>
                @endforeach
              </div>
            @else
              <div class="text-center py-5 text-muted">
                <p class="mb-1 fw-medium">Hiện doanh nghiệp chưa có công việc nào đang mở tuyển.</p>
                <small>Vui lòng quay lại sau hoặc tham khảo các vị trí việc làm khác trên hệ thống.</small>
                <div class="mt-3">
                  <a href="{{ route('jobs') }}" class="tw-btn tw-btn-outline" style="font-size: 12px;">
                    Tìm việc làm khác
                  </a>
                </div>
              </div>
            @endif
          </div>
        </div>

        <!-- RIGHT COLUMN: SIDEBAR INFO -->
        <div class="col-lg-4">
          <!-- 1. THÔNG TIN TRỤ SỞ VÀ LIÊN HỆ -->
          <div class="tw-content-card mb-4">
            <h3 class="mb-3 pb-2 border-bottom" style="font-size: 16px;">
              Thông tin liên hệ
            </h3>

            <div class="d-flex flex-column gap-3" style="font-size: var(--text-sm);">
              <div>
                <span class="text-muted d-block" style="font-size: 11px; text-transform: uppercase;">Địa chỉ trụ sở</span>
                <span class="fw-medium text-dark">
                  {{ $employer->location_detail ?? ($employer->province ?? 'Việt Nam') }}
                  @if (!empty($employer->wards))
                    , {{ $employer->wards }}
                  @endif
                </span>
              </div>

              @if (!empty($employer->company_industry))
                <div>
                  <span class="text-muted d-block" style="font-size: 11px; text-transform: uppercase;">Lĩnh vực</span>
                  <span class="fw-medium text-dark">{{ $employer->company_industry }}</span>
                </div>
              @endif

              @if (!empty($employer->company_size))
                <div>
                  <span class="text-muted d-block" style="font-size: 11px; text-transform: uppercase;">Quy mô công ty</span>
                  <span class="fw-medium text-dark">{{ $employer->company_size }}</span>
                </div>
              @endif

              @if (!empty($employer->company_website))
                <div>
                  <span class="text-muted d-block" style="font-size: 11px; text-transform: uppercase;">Website chính thức</span>
                  <a href="{{ $employer->company_website }}" target="_blank" class="fw-medium text-decoration-none" style="color: var(--c-brand);">
                    {{ $employer->company_website }} ↗
                  </a>
                </div>
              @endif

              <div>
                <span class="text-muted d-block" style="font-size: 11px; text-transform: uppercase;">Email tuyển dụng</span>
                <span class="fw-medium text-dark">{{ $employer->email }}</span>
              </div>

              @if (!empty($employer->mobile))
                <div>
                  <span class="text-muted d-block" style="font-size: 11px; text-transform: uppercase;">Hotline liên hệ</span>
                  <span class="fw-medium text-dark">{{ $employer->mobile }}</span>
                </div>
              @endif
            </div>
          </div>

          <!-- 2. GỢI Ý CÁC DOANH NGHIỆP NỔI BẬT KHÁC (Removed fire icon) -->
          @if (!empty($otherCompanies) && $otherCompanies->isNotEmpty())
            <div class="tw-content-card">
              <h3 class="mb-3 pb-2 border-bottom" style="font-size: 16px;">
                Doanh nghiệp nổi bật khác
              </h3>

              <div class="d-flex flex-column gap-3">
                @foreach ($otherCompanies as $other)
                  @php
                    $otherLogo = asset('assets/user/images/logo_web.jpg');
                    if (!empty($other->image)) {
                        if (str_starts_with($other->image, 'http')) {
                            $otherLogo = $other->image;
                        } elseif (file_exists(public_path('assets/user/profile_picture/thumb/' . $other->image))) {
                            $otherLogo = asset('assets/user/profile_picture/thumb/' . $other->image);
                        }
                    }
                  @endphp
                  <a href="{{ route('company.detail', $other->id) }}" class="d-flex align-items-center gap-3 p-2 rounded-2 text-decoration-none hover-bg transition-all">
                    <img src="{{ $otherLogo }}" alt="{{ $other->company_name ?? $other->name }}" class="rounded border shadow-xs" style="width: 44px; height: 44px; object-fit: contain; background: #fff;">
                    <div style="flex: 1; min-width: 0;">
                      <h6 class="mb-0 text-dark fw-bold text-truncate" style="font-size: 13px;">
                        {{ $other->company_name ?? ($other->name ?? 'Công ty') }}
                      </h6>
                      <small class="text-muted d-block text-truncate" style="font-size: 11.5px;">
                        {{ $other->jobs_count }} việc làm đang mở
                      </small>
                    </div>
                  </a>
                @endforeach
              </div>
            </div>
          @endif
        </div>
      </div>
    </div>
  </section>
@endsection

@section('customJs')
  <script>
    function copyCompanyUrl() {
      var dummy = document.createElement('input');
      var text = window.location.href;
      document.body.appendChild(dummy);
      dummy.value = text;
      dummy.select();
      document.execCommand('copy');
      document.body.removeChild(dummy);

      if (typeof Swal !== 'undefined') {
        Swal.fire({
          icon: 'success',
          title: 'Đã sao chép liên kết!',
          text: 'Bạn có thể chia sẻ liên kết trang công ty này đến mọi người.',
          timer: 2000,
          showConfirmButton: false
        });
      } else {
        alert('Đã sao chép liên kết công ty vào bộ nhớ tạm!');
      }
    }

    function toggleFollowCompany(employerId) {
      @if (!Auth::check())
        window.location.href = '{{ route('account.login') }}';
        return;
      @endif

      fetch('{{ url('/company') }}/' + employerId + '/follow', {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': '{{ csrf_token() }}',
          'Accept': 'application/json'
        }
      })
      .then(function(r) { return r.json(); })
      .then(function(res) {
        if (res.status) {
          var btn = document.getElementById('btnFollowCompany');
          var txt = document.getElementById('followCompanyText');
          var cnt = document.getElementById('companyFollowersCount');
          if (cnt) cnt.textContent = res.followers_count;
          if (res.following) {
            btn.classList.remove('tw-btn-outline');
            btn.classList.add('tw-btn-primary');
            txt.textContent = '✓ Đang theo dõi';
          } else {
            btn.classList.remove('tw-btn-primary');
            btn.classList.add('tw-btn-outline');
            txt.textContent = '+ Theo dõi công ty';
          }
          if (typeof toastr !== 'undefined') toastr.success(res.message);
        } else if (res.message) {
          if (typeof toastr !== 'undefined') toastr.warning(res.message);
        }
      });
    }

    function uploadCompanyCover(input) {
      if (input.files && input.files[0]) {
        var formData = new FormData(document.getElementById('quickCoverForm'));
        $.ajax({
          url: '{{ route('account.updateProfileCompany') }}',
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          success: function(res) {
            if (res.status) {
              window.location.reload();
            } else {
              alert('Không thể tải ảnh bìa lên. Vui lòng thử lại!');
            }
          },
          error: function() {
            alert('Có lỗi xảy ra khi tải ảnh lên.');
          }
        });
      }
    }
  </script>
@endsection
