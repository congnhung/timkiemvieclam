@extends('front.layouts.app')

@section('main')
  <section class="tw-section tw-section-alt" style="padding-top: var(--sp-6);">
    <div class="container">
      
      <!-- Breadcrumb -->
      <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb mb-0" style="font-size: var(--text-sm);">
          <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Trang chủ</a></li>
          <li class="breadcrumb-item active text-dark fw-medium" aria-current="page">Danh sách Doanh nghiệp</li>
        </ol>
      </nav>

      <!-- HERO SEARCH BANNER -->
      <div class="tw-content-card p-4 p-md-5 mb-4 border-0 shadow-sm" style="border-radius: 16px; background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 50%, #e0f2fe 100%);">
        <div class="row align-items-center">
          <div class="col-lg-8 mx-auto text-center">
            <h1 class="h2 fw-bold text-dark mb-2" style="letter-spacing: -0.5px;">Khám Phá Các Công Ty Hàng Đầu</h1>
            <p class="text-secondary mb-4" style="font-size: 14.5px;">
              Tìm hiểu văn hóa doanh nghiệp, môi trường làm việc và ứng tuyển ngay vào các vị trí việc làm mơ ước.
            </p>

            <form action="{{ route('companies') }}" method="GET" class="d-flex flex-column flex-sm-row gap-2 bg-white p-2 rounded-3 shadow-sm border">
              <div class="flex-grow-1 position-relative">
                <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Nhập tên công ty, ngành nghề..." class="form-control border-0 shadow-none ps-3" style="font-size: 14px;">
              </div>
              <div class="col-sm-4 border-start-sm">
                <select name="province" class="form-select border-0 shadow-none" style="font-size: 14px;">
                  <option value="">Tất cả địa điểm</option>
                  @if (!empty($provinces))
                    @foreach ($provinces as $prov)
                      @php
                        $provName = is_array($prov) ? ($prov['full_name'] ?? $prov['name']) : $prov;
                      @endphp
                      <option value="{{ $provName }}" {{ request('province') == $provName ? 'selected' : '' }}>
                        {{ $provName }}
                      </option>
                    @endforeach
                  @endif
                </select>
              </div>
              <button type="submit" class="tw-btn tw-btn-primary px-4 py-2" style="font-size: 14px;">
                <i class="fa fa-search me-1.5"></i> Tìm kiếm
              </button>
            </form>
          </div>
        </div>
      </div>

      <!-- COMPANIES GRID -->
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0 text-dark" style="font-size: 18px;">
          Doanh nghiệp tuyển dụng nổi bật
        </h4>
        <span class="text-muted small" style="font-size: 13px;">
          Tìm thấy <strong class="text-success">{{ $companies->total() }}</strong> doanh nghiệp
        </span>
      </div>

      @if ($companies->isNotEmpty())
        <div class="row g-4">
          @foreach ($companies as $comp)
            @php
              $logo = asset('assets/user/images/logo_web.jpg');
              if (!empty($comp->image)) {
                  if (str_starts_with($comp->image, 'http')) {
                      $logo = $comp->image;
                  } elseif (file_exists(public_path('assets/user/profile_picture/thumb/' . $comp->image))) {
                      $logo = asset('assets/user/profile_picture/thumb/' . $comp->image);
                  } elseif (file_exists(public_path('assets/user/profile_picture/' . $comp->image))) {
                      $logo = asset('assets/user/profile_picture/' . $comp->image);
                  }
              }
              $coverUrl = asset('assets/user/images/covers/default_cover.jpg');
              if (!empty($comp->company_cover) && file_exists(public_path('assets/user/images/covers/' . $comp->company_cover))) {
                  $coverUrl = asset('assets/user/images/covers/' . $comp->company_cover);
              }
              $coverStyle = 'background: url(' . $coverUrl . ') center/cover no-repeat;';
            @endphp
            <div class="col-xl-4 col-md-6 d-flex">
              <div class="tw-content-card p-0 w-100 overflow-hidden d-flex flex-column border shadow-xs hover-card transition-all" style="border-radius: 14px; border-color: #e2e8f0 !important;">
                <!-- Cover Banner -->
                <div style="height: 110px; position: relative; {{ $coverStyle }}">
                  <div style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,0.45) 0%, rgba(0,0,0,0.1) 60%, transparent 100%);"></div>
                </div>

                <!-- Company Card Body -->
                <div class="p-3 d-flex flex-column flex-grow-1" style="margin-top: -38px; position: relative;">
                  <div class="d-flex align-items-end justify-content-between mb-2">
                    <img src="{{ $logo }}" 
                         alt="{{ $comp->company_name ?? $comp->name }}" 
                         class="shadow-sm rounded-3 bg-white p-1"
                         style="width: 68px; height: 68px; object-fit: contain; border: 2px solid #fff;">

                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1" style="font-size: 11px;">
                      {{ $comp->jobs_count }} việc làm
                    </span>
                  </div>

                  <h5 class="fw-bold mb-1 text-truncate" style="font-size: 16px;">
                    <a href="{{ route('company.detail', $comp->id) }}" class="text-dark text-decoration-none hover-brand" title="{{ $comp->company_name ?? $comp->name }}">
                      {{ $comp->company_name ?? ($comp->fullname ?? 'Nhà tuyển dụng') }}
                    </a>
                  </h5>

                  <div class="d-flex flex-wrap align-items-center gap-2 text-muted small mb-3" style="font-size: 12px;">
                    @if (!empty($comp->company_industry))
                      <span class="text-truncate" style="max-width: 160px;">
                        {{ $comp->company_industry }}
                      </span>
                      <span>•</span>
                    @endif
                    <span>{{ $comp->province ?? 'Toàn quốc' }}</span>
                  </div>

                  <p class="text-secondary small mb-3 flex-grow-1" style="font-size: 12.5px; line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                    {{ !empty($comp->company_description) ? strip_tags($comp->company_description) : 'Môi trường làm việc chuyên nghiệp, cơ hội phát triển năng lực và chế độ đãi ngộ hấp dẫn.' }}
                  </p>

                  <div class="pt-2 border-top mt-auto d-flex justify-content-between align-items-center">
                    <span class="text-muted small" style="font-size: 11.5px;">
                      Xác thực TopWork
                    </span>
                    <a href="{{ route('company.detail', $comp->id) }}" class="tw-btn tw-btn-primary" style="font-size: 12px; padding: 5px 14px;">
                      Xem chi tiết ➔
                    </a>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>

        <div class="mt-4 d-flex justify-content-center">
          {{ $companies->withQueryString()->links() }}
        </div>
      @else
        <div class="tw-content-card text-center py-5">
          <i class="fa fa-building-o fs-1 text-muted mb-2"></i>
          <h5 class="fw-bold text-dark">Không tìm thấy doanh nghiệp phù hợp</h5>
          <p class="text-muted small">Hãy thử tìm với từ khóa khác hoặc điều chỉnh lại bộ lọc địa điểm.</p>
          <a href="{{ route('companies') }}" class="tw-btn tw-btn-outline mt-2" style="font-size: 13px;">
            Xem tất cả doanh nghiệp
          </a>
        </div>
      @endif

    </div>
  </section>
@endsection
