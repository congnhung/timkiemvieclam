@extends((Auth::check() && Auth::user()->role === 'employer') ? 'front.layouts.employer' : 'front.layouts.app')

@section('page_title', 'Hồ sơ Thương hiệu Công ty & Tài khoản HR')

@section('main')
  @if (Auth::check() && Auth::user()->role === 'employer')
    {{-- GIAO DIỆN HỒ SƠ DOANH NGHIỆP TRONG EMPLOYER PORTAL --}}
    @php
      $empCoverUrl = asset('assets/user/images/covers/default_cover.jpg');
      if (!empty($user->company_cover) && file_exists(public_path('assets/user/images/covers/' . $user->company_cover))) {
        $empCoverUrl = asset('assets/user/images/covers/' . $user->company_cover);
      }
      $empLogoUrl = !empty($user->image) && file_exists(public_path('assets/user/profile_picture/thumb/' . $user->image))
        ? asset('assets/user/profile_picture/thumb/' . $user->image)
        : asset('assets/user/images/logo_web.jpg');
    @endphp

    {{-- Brand Identity Preview Banner --}}
    <div class="tw-saas-card p-0 overflow-hidden mb-4">
      <div style="height: 155px; background: url('{{ $empCoverUrl }}') center/cover no-repeat; position: relative;">
        <div style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(15,23,42,0.55), transparent);"></div>
      </div>
      <div class="px-4 pb-3 pt-2 d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3">
        <div class="d-flex align-items-end gap-3" style="margin-top: -42px; position: relative; z-index: 2;">
          <img src="{{ $empLogoUrl }}" alt="Logo" class="bg-white p-1 shadow-sm border"
            style="width: 88px; height: 88px; border-radius: 16px; object-fit: contain;">
          <div class="pb-1">
            <div class="d-flex align-items-center gap-2 flex-wrap">
              <h4 class="fw-bold text-dark mb-0">{{ $user->company_name ?: 'Chưa cập nhật tên công ty' }}</h4>
              <span class="badge rounded-pill" style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; font-size: 11px;">
                Doanh nghiệp xác thực
              </span>
            </div>
            <div class="text-muted small mt-0.5">
              {{ $user->company_industry ?: 'Đa lĩnh vực' }} · {{ $user->company_size ?: 'Quy mô đang cập nhật' }} · {{ $user->province ?: 'Việt Nam' }}
            </div>
          </div>
        </div>
        <div class="d-flex flex-wrap gap-2 pb-1">
          <button type="button" class="btn btn-sm btn-outline-secondary fw-medium" data-bs-toggle="modal" data-bs-target="#exampleModal">
            <i class="fa fa-camera me-1"></i> Đổi Logo
          </button>
          <a href="{{ route('company.detail', Auth::id()) }}" target="_blank" class="btn btn-sm text-white fw-semibold" style="background: #00b14f;">
            <i class="fa fa-external-link me-1"></i> Xem Trang Công Ty Công Khai
          </a>
        </div>
      </div>
    </div>

    <div class="row g-4 align-items-start">
      {{-- Cột Trái (7/12): Thông tin Doanh nghiệp & Thương hiệu --}}
      <div class="col-lg-7">
        <div class="tw-saas-card">
          <form action="" method="post" id="userFormCompany" name="userFormCompany" enctype="multipart/form-data">
            <h5 class="fw-bold text-dark mb-1">Thông tin Pháp nhân & Thương hiệu Tuyển dụng</h5>
            <p class="text-muted small mb-4 pb-2 border-bottom">Thông tin này xuất hiện trên trang thương hiệu công ty và mọi tin tuyển dụng.</p>

            <div class="tw-form-group mb-3">
              <label for="company_name">Tên doanh nghiệp / Công ty <span class="text-danger">*</span></label>
              <input type="text" name="company_name" id="company_name" placeholder="Tên công ty" class="tw-input" value="{{ $user->company_name }}">
              <p class="invalid-feedback d-block small mt-1 text-danger"></p>
            </div>

            <div class="row g-3 mb-3">
              {{-- Mã số thuế --}}
              <div class="col-md-5 tw-form-group">
                <label for="tax_code">Mã số thuế doanh nghiệp (MST)</label>
                <input type="text" name="tax_code" id="tax_code" placeholder="Ví dụ: 0101234567 (10 hoặc 13 số)" 
                       class="tw-input font-monospace" value="{{ $user->tax_code }}">
                <p class="invalid-feedback d-block small mt-1 text-danger" id="tax_code_feedback"></p>
                <small class="text-muted d-block mt-1" style="font-size: 11px;">Mã số thuế gồm 10 số (công ty mẹ) hoặc 13 số (chi nhánh).</small>
              </div>

              {{-- Giấy phép kinh doanh --}}
              <div class="col-md-7 tw-form-group">
                <label class="d-block mb-1">Giấy phép kinh doanh (GPKD)</label>
                
                {{-- Trạng thái hiện tại nếu đã có giấy phép --}}
                @if(!empty($user->business_license))
                  @php
                    $licUrl = Str::startsWith($user->business_license, 'http') ? $user->business_license : asset($user->business_license);
                    $isPdf = Str::endsWith(strtolower($user->business_license), '.pdf');
                  @endphp
                  <div class="p-2 border rounded bg-light mb-2 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                      @if(!$isPdf)
                        <a href="{{ $licUrl }}" target="_blank" title="Nhấp vào để phóng to xem ảnh lớn">
                          <img src="{{ $licUrl }}" alt="GPKD" class="rounded border shadow-xs" style="width: 44px; height: 44px; object-fit: cover; cursor: pointer;">
                        </a>
                      @else
                        <i class="fa fa-file-pdf-o text-danger fs-3"></i>
                      @endif
                      <div>
                        <a href="{{ $licUrl }}" target="_blank" class="text-success fw-bold text-decoration-none" style="font-size: 12.5px;">
                          <i class="fa fa-external-link me-1"></i> Xem ảnh GPKD hiện tại
                        </a>
                        <div class="text-muted" style="font-size: 11px;">Bấm vào để mở ảnh kích thước lớn</div>
                      </div>
                    </div>
                    <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 11px;">Đã đính kèm</span>
                  </div>
                @else
                  <div class="alert alert-warning py-1.5 px-2.5 mb-2 border border-warning-subtle text-muted" style="font-size: 12px;">
                    <i class="fa fa-exclamation-triangle text-warning me-1"></i> Chưa đính kèm giấy phép kinh doanh.
                  </div>
                @endif

                {{-- Nút chọn tệp ảnh mới hoặc dán link ảnh --}}
                <div class="d-flex flex-column gap-2">
                  <div>
                    <label for="business_license_file" class="small text-muted mb-0.5 d-block" style="font-size: 11.5px;">
                      <i class="fa fa-upload me-1"></i> Tải tệp ảnh/scan GPKD (JPG, PNG, PDF tối đa 5MB):
                    </label>
                    <input type="file" id="business_license_file" name="business_license_file" class="tw-input py-1 px-2" style="font-size: 12px; background: #fff;" accept="image/*,.pdf">
                    <p class="invalid-feedback d-block small mt-0.5 text-danger" id="license_file_feedback"></p>
                  </div>
                  <div>
                    <label for="business_license_url" class="small text-muted mb-0.5 d-block" style="font-size: 11.5px;">
                      <i class="fa fa-link me-1"></i> Hoặc link ảnh GPKD trực tuyến:
                    </label>
                    <input type="url" id="business_license_url" name="business_license_url" class="tw-input py-1 px-2" style="font-size: 12px;" 
                           value="{{ Str::startsWith($user->business_license, 'http') ? $user->business_license : '' }}"
                           placeholder="https://example.com/anh-giay-phep.jpg">
                    <p class="invalid-feedback d-block small mt-0.5 text-danger" id="license_url_feedback"></p>
                  </div>
                </div>
              </div>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-md-6 tw-form-group">
                <label for="company_industry">Lĩnh vực hoạt động</label>
                <select class="tw-input" id="company_industry" name="company_industry">
                  <option value="">Chọn lĩnh vực chính</option>
                  @php
                    $selectedIndustry = old('company_industry', $user->company_industry);
                    $industries = isset($careers) && $careers->isNotEmpty()
                      ? $careers->pluck('name')->unique()->values()->all()
                      : [];
                    if (!empty($selectedIndustry) && !in_array($selectedIndustry, $industries, true)) {
                      array_unshift($industries, $selectedIndustry);
                    }
                  @endphp
                  @foreach ($industries as $ind)
                    <option value="{{ $ind }}" {{ ($selectedIndustry == $ind) ? 'selected' : '' }}>{{ $ind }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-6 tw-form-group">
                <label for="company_size">Quy mô nhân sự</label>
                <select class="tw-input" id="company_size" name="company_size">
                  <option value="">Chọn quy mô</option>
                  @foreach (['Dưới 25 nhân sự', '25 - 99 nhân sự', '100 - 499 nhân sự', '500 - 999 nhân sự', '1.000+ nhân sự'] as $sz)
                    <option value="{{ $sz }}" {{ (old('company_size', $user->company_size) == $sz) ? 'selected' : '' }}>{{ $sz }}</option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="row g-2 mb-3">
              <div class="col-md-6">
                <label class="small fw-semibold mb-1">Tỉnh / Thành phố trụ sở</label>
                <select class="tw-input" id="province" name="province">
                  <option value="">Chọn tỉnh / thành</option>
                  @if (!empty($provinces))
                    @foreach ($provinces as $p)
                      <option value="{{ $p['full_name'] }}" {{ (old('province_name', $user->province) == $p['full_name'] || old('province_name', $user->province) == $p['name']) ? 'selected' : '' }}>
                        {{ $p['full_name'] }}
                      </option>
                    @endforeach
                  @elseif (!empty($user->province))
                    <option selected>{{ $user->province }}</option>
                  @endif
                </select>
                <input type="hidden" id="province_name" name="province_name" value="{{ old('province_name', $user->province) }}">
                <input type="hidden" id="district_name" name="district_name" value="">
                <input type="hidden" id="ward_name" name="ward_name" value="{{ old('ward_name', $user->wards) }}">
              </div>
              <div class="col-md-6">
                <label class="small fw-semibold mb-1">Phường / Xã</label>
                <select class="tw-input" id="wards" name="wards">
                  <option value="">Chọn Phường / Xã</option>
                  @if (!empty($user->wards))
                    <option value="{{ $user->wards }}" selected>{{ $user->wards }}</option>
                  @endif
                </select>
              </div>
              <div class="col-12 mt-2">
                <label class="small fw-semibold mb-1">Địa chỉ trụ sở chi tiết</label>
                <input type="text" class="tw-input" id="location_detail" name="location_detail"
                  placeholder="Số nhà, tòa nhà, tên đường..." value="{{ $user->location_detail }}">
              </div>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-md-6 tw-form-group">
                <label for="company_website">Website công ty</label>
                <input type="text" placeholder="https://company.vn" id="company_website" name="company_website" class="tw-input" value="{{ $user->company_website }}">
              </div>
              <div class="col-md-6 tw-form-group">
                <label for="company_facebook">Fanpage / LinkedIn</label>
                <input type="text" placeholder="https://facebook.com/company" id="company_facebook" name="company_facebook" class="tw-input" value="{{ $user->company_facebook }}">
              </div>
            </div>

            <div class="tw-form-group mb-3">
              <label for="company_cover">Ảnh bìa thương hiệu (Cover Banner)</label>
              <input type="file" id="company_cover" name="company_cover" class="tw-input" accept="image/*">
              <small class="text-muted d-block mt-1">Khuyến nghị kích thước 1200 x 380 px (Tối đa 3MB).</small>
            </div>

            <div class="tw-form-group mb-4">
              <label for="company_description">Giới thiệu doanh nghiệp & Văn hóa làm việc</label>
              <textarea rows="5" id="company_description" name="company_description" class="tw-input"
                placeholder="Mô tả sứ mệnh, tầm nhìn, môi trường làm việc và chế độ đãi ngộ nổi bật...">{{ $user->company_description }}</textarea>
            </div>

            <button type="submit" class="btn text-white fw-semibold px-4 py-2" style="background: #00b14f; border-radius: 8px;">
              <i class="fa fa-check me-1.5"></i> Lưu thông tin doanh nghiệp
            </button>
          </form>
        </div>
      </div>

      {{-- Cột Phải (5/12): Người phụ trách HR & Bảo mật --}}
      <div class="col-lg-5">
        <div class="tw-saas-card mb-4">
          <form action="" method="post" id="userForm" name="userForm">
            <h5 class="fw-bold text-dark mb-1">Người phụ trách Tuyển dụng (HR)</h5>
            <p class="text-muted small mb-3 pb-2 border-bottom">Thông tin liên hệ của đại diện nhân sự quản lý tài khoản.</p>

            <div class="tw-form-group mb-3">
              <label for="name">Họ tên HR phụ trách <span class="text-danger">*</span></label>
              <input type="text" name="name" id="name" class="tw-input" value="{{ $user->fullname }}">
              <p class="invalid-feedback d-block small mt-1 text-danger"></p>
            </div>

            <div class="tw-form-group mb-3">
              <label for="email">Email đăng nhập / nhận CV <span class="text-danger">*</span></label>
              <input type="text" name="email" id="email" class="tw-input" value="{{ $user->email }}">
              <p class="invalid-feedback d-block small mt-1 text-danger"></p>
            </div>

            <div class="tw-form-group mb-3">
              <label for="mobile">Số điện thoại liên hệ</label>
              <input type="text" name="mobile" id="mobile" class="tw-input" value="{{ $user->mobile }}">
              <p class="invalid-feedback d-block small mt-1 text-danger"></p>
            </div>

            <button type="submit" class="btn btn-dark fw-semibold px-3 py-2" style="border-radius: 8px; font-size: 13.5px;">
              Lưu thông tin HR
            </button>
          </form>
        </div>

        @if (Auth::user()->password !== null && Auth::user()->password !== '')
          <div class="tw-saas-card">
            <form action="" method="POST" id="changePasswordForm" name="changePasswordForm">
              <h5 class="fw-bold text-dark mb-1">Bảo mật & Đổi mật khẩu</h5>
              <p class="text-muted small mb-3 pb-2 border-bottom">Sử dụng mật khẩu mạnh để bảo vệ tài khoản doanh nghiệp.</p>

              <div class="tw-form-group mb-2.5">
                <label for="old_password">Mật khẩu hiện tại <span class="text-danger">*</span></label>
                <input type="password" name="old_password" id="old_password" class="tw-input">
                <p class="invalid-feedback d-block small mt-1 text-danger"></p>
              </div>
              <div class="tw-form-group mb-2.5">
                <label for="new_password">Mật khẩu mới <span class="text-danger">*</span></label>
                <input type="password" name="new_password" id="new_password" class="tw-input">
                <p class="invalid-feedback d-block small mt-1 text-danger"></p>
              </div>
              <div class="tw-form-group mb-3">
                <label for="confirm_password">Xác nhận mật khẩu mới <span class="text-danger">*</span></label>
                <input type="password" name="confirm_password" id="confirm_password" class="tw-input">
                <p class="invalid-feedback d-block small mt-1 text-danger"></p>
              </div>

              <button type="submit" class="btn btn-outline-success fw-semibold px-3 py-2" style="border-radius: 8px; font-size: 13.5px;">
                <i class="fa fa-key me-1"></i> Cập nhật mật khẩu
              </button>
            </form>
          </div>
        @endif
      </div>
    </div>

  @else
    {{-- GIAO DIỆN ỨNG VIÊN GIỮ NGUYÊN --}}
    <section class="tw-section tw-section-alt" style="padding-top: var(--sp-6);">
      <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
          <ol class="breadcrumb mb-0" style="font-size: 13.5px;">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Trang chủ</a></li>
            <li class="breadcrumb-item active text-dark fw-medium" aria-current="page">Thông tin tài khoản</li>
          </ol>
        </nav>

        <div class="row g-4">
          <div class="col-lg-3">
            @include('front.account.sidebar')
          </div>

          <div class="col-lg-9">
            <div class="tw-content-card">
              <form action="" method="post" id="userForm" name="userForm">
                <h3 class="mb-1" style="font-size: 18px; font-weight: 700; color: #1e293b;">Thông tin cá nhân</h3>
                <p class="text-muted mb-4" style="font-size: 13px;">Các trường đánh dấu <span class="text-danger">*</span> là bắt buộc.</p>

                <div class="tw-form-group">
                  <label for="name">Họ và tên <span class="text-danger">*</span></label>
                  <input type="text" name="name" id="name" placeholder="Nguyễn Văn A" class="tw-input" value="{{ $user->fullname }}">
                  <p class="invalid-feedback d-block small mt-1 text-danger"></p>
                </div>

                <div class="tw-form-group">
                  <label for="email">Email <span class="text-danger">*</span></label>
                  <input type="text" name="email" id="email" placeholder="email@domain.com" class="tw-input" value="{{ $user->email }}">
                  <p class="invalid-feedback d-block small mt-1 text-danger"></p>
                </div>

                <div class="tw-form-group">
                  <label for="mobile">Số điện thoại</label>
                  <input type="text" name="mobile" id="mobile" placeholder="0912345678" class="tw-input" value="{{ $user->mobile }}">
                  <p class="invalid-feedback d-block small mt-1 text-danger"></p>
                </div>

                <div class="pt-2">
                  <button type="submit" class="tw-btn tw-btn-primary">
                    <i class="fa fa-check me-1.5"></i> Lưu thay đổi
                  </button>
                </div>
              </form>
            </div>

            @if (Auth::check() && Auth::user()->password !== null && Auth::user()->password !== '')
              <div class="tw-content-card">
                <form action="" method="POST" id="changePasswordForm" name="changePasswordForm">
                  <h3 class="mb-1" style="font-size: 18px; font-weight: 700; color: #1e293b;">Đổi mật khẩu</h3>
                  <p class="text-muted mb-4" style="font-size: 13px;">Bạn nên sử dụng mật khẩu mạnh kết hợp chữ cái, số và ký tự đặc biệt.</p>

                  <div class="tw-form-group">
                    <label for="old_password">Mật khẩu hiện tại <span class="text-danger">*</span></label>
                    <input type="password" name="old_password" id="old_password" placeholder="Nhập mật khẩu hiện tại" class="tw-input">
                    <p class="invalid-feedback d-block small mt-1 text-danger"></p>
                  </div>
                  <div class="tw-form-group">
                    <label for="new_password">Mật khẩu mới <span class="text-danger">*</span></label>
                    <input type="password" name="new_password" id="new_password" placeholder="Tối thiểu 6 ký tự" class="tw-input">
                    <p class="invalid-feedback d-block small mt-1 text-danger"></p>
                  </div>
                  <div class="tw-form-group">
                    <label for="confirm_password">Xác nhận mật khẩu mới <span class="text-danger">*</span></label>
                    <input type="password" name="confirm_password" id="confirm_password" placeholder="Nhập lại mật khẩu mới" class="tw-input">
                    <p class="invalid-feedback d-block small mt-1 text-danger"></p>
                  </div>

                  <div class="pt-2">
                    <button type="submit" class="tw-btn tw-btn-primary">
                      <i class="fa fa-key me-1.5"></i> Cập nhật mật khẩu
                    </button>
                  </div>
                </form>
              </div>
            @endif
          </div>
        </div>
      </div>
    </section>
  @endif
@endsection

@section('customJs')
  <script type="text/javascript">
    $("#userForm").submit(function(e) {
      e.preventDefault();

      $.ajax({
        url: '{{ route('account.updateProfile') }}',
        type: 'put',
        dataType: 'json',
        data: $("#userForm").serializeArray(),
        success: function(response) {
          if (response.status == true) {
            $("#name").removeClass('is-invalid').siblings('p').html('');
            $("#email").removeClass('is-invalid').siblings('p').html('');
            $("#mobile").removeClass('is-invalid').siblings('p').html('');

            window.location.href = "{{ route('account.profile') }}";
          } else {
            var errors = response.errors;
            if (errors.name) {
              $("#name").addClass('is-invalid').siblings('p').html(errors.name);
            } else {
              $("#name").removeClass('is-invalid').siblings('p').html('');
            }
            if (errors.email) {
              $("#email").addClass('is-invalid').siblings('p').html(errors.email);
            } else {
              $("#email").removeClass('is-invalid').siblings('p').html('');
            }
            if (errors.mobile) {
              $("#mobile").addClass('is-invalid').siblings('p').html(errors.mobile);
            } else {
              $("#mobile").removeClass('is-invalid').siblings('p').html('');
            }
          }
        }
      });
    });

    $("#userFormCompany").submit(function(e) {
      e.preventDefault();

      var formData = new FormData(this);
      formData.append('_method', 'PUT');

      $.ajax({
        url: '{{ route('account.updateProfileCompany') }}',
        type: 'post',
        dataType: 'json',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
          if (response.status == true) {
            $("#company_name").removeClass('is-invalid').siblings('p').html('');
            $("#tax_code").removeClass('is-invalid');
            $("#tax_code_feedback").html('');
            $("#business_license_file").removeClass('is-invalid');
            $("#license_file_feedback").html('');
            $("#business_license_url").removeClass('is-invalid');
            $("#license_url_feedback").html('');
            window.location.href = "{{ route('account.profile') }}";
          } else {
            var errors = response.errors;
            if (errors.company_name) {
              $("#company_name").addClass('is-invalid').siblings('p').html(errors.company_name);
            } else {
              $("#company_name").removeClass('is-invalid').siblings('p').html('');
            }
            if (errors.tax_code) {
              $("#tax_code").addClass('is-invalid');
              $("#tax_code_feedback").html(errors.tax_code);
            } else {
              $("#tax_code").removeClass('is-invalid');
              $("#tax_code_feedback").html('');
            }
            if (errors.business_license_file) {
              $("#business_license_file").addClass('is-invalid');
              $("#license_file_feedback").html(errors.business_license_file);
            } else {
              $("#business_license_file").removeClass('is-invalid');
              $("#license_file_feedback").html('');
            }
            if (errors.business_license_url) {
              $("#business_license_url").addClass('is-invalid');
              $("#license_url_feedback").html(errors.business_license_url);
            } else {
              $("#business_license_url").removeClass('is-invalid');
              $("#license_url_feedback").html('');
            }
          }
        }
      });
    });

    $("#changePasswordForm").submit(function(e) {
      e.preventDefault();

      $.ajax({
        url: '{{ route('account.updatePassword') }}',
        type: 'post',
        dataType: 'json',
        data: $("#changePasswordForm").serializeArray(),
        success: function(response) {
          if (response.status == true) {
            window.location.href = "{{ route('account.profile') }}";
          } else {
            var errors = response.errors;
            if (errors.old_password) {
              $("#old_password").addClass('is-invalid').siblings('p').html(errors.old_password);
            } else {
              $("#old_password").removeClass('is-invalid').siblings('p').html('');
            }
            if (errors.new_password) {
              $("#new_password").addClass('is-invalid').siblings('p').html(errors.new_password);
            } else {
              $("#new_password").removeClass('is-invalid').siblings('p').html('');
            }
            if (errors.confirm_password) {
              $("#confirm_password").addClass('is-invalid').siblings('p').html(errors.confirm_password);
            } else {
              $("#confirm_password").removeClass('is-invalid').siblings('p').html('');
            }
          }
        }
      });
    });
  </script>

  <script>
    $(document).ready(function() {
      var currentWard = "{{ old('ward_name', $user->wards) }}";

      function loadWards(provinceVal, selectedWard) {
        if (!provinceVal) {
          $("#wards").html('<option value="">Chọn Phường / Xã</option>');
          $("#ward_name").val('');
          return;
        }

        $("#wards").html('<option value="">Đang tải xã / phường...</option>');

        $.getJSON('/api/proxy/wards/' + encodeURIComponent(provinceVal), function(response) {
          var html = '<option value="">Chọn Phường / Xã</option>';
          if (response && response.data && response.data.length > 0) {
            $.each(response.data, function(index, item) {
              var isSelected = (selectedWard && (selectedWard == item.full_name || selectedWard == item.name)) ? 'selected' : '';
              html += '<option value="' + item.full_name + '" ' + isSelected + '>' + item.full_name + '</option>';
            });
          }
          $("#wards").html(html);

          if ($("#wards").val()) {
            $("#ward_name").val($("#wards").val());
          }
        }).fail(function() {
          $("#wards").html('<option value="">Chọn Phường / Xã</option>');
        });
      }

      $("#province").change(function() {
        var selectedProvince = $(this).val();
        $("#province_name").val(selectedProvince);
        $("#ward_name").val('');
        loadWards(selectedProvince, '');
      });

      $("#wards").change(function() {
        var selectedWard = $(this).val();
        $("#ward_name").val(selectedWard);
      });

      var initialProvince = $("#province").val();
      if (initialProvince) {
        loadWards(initialProvince, currentWard);
      }
    });
  </script>
@endsection
