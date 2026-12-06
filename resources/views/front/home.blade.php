@extends('front.layouts.app')

@section('main')

@php
$getCareerIcon = function($name) {
  $lower = mb_strtolower($name, 'UTF-8');
  if (str_contains($lower, 'công nghệ') || str_contains($lower, 'it') || str_contains($lower, 'lập trình')) return 'fa-code';
  if (str_contains($lower, 'kinh doanh') || str_contains($lower, 'sales') || str_contains($lower, 'bán hàng')) return 'fa-line-chart';
  if (str_contains($lower, 'marketing') || str_contains($lower, 'quảng cáo') || str_contains($lower, 'truyền thông')) return 'fa-bullhorn';
  if (str_contains($lower, 'kế toán') || str_contains($lower, 'tài chính') || str_contains($lower, 'ngân hàng')) return 'fa-calculator';
  if (str_contains($lower, 'thiết kế') || str_contains($lower, 'đồ họa') || str_contains($lower, 'design')) return 'fa-paint-brush';
  if (str_contains($lower, 'giáo dục') || str_contains($lower, 'đào tạo') || str_contains($lower, 'giảng viên')) return 'fa-graduation-cap';
  if (str_contains($lower, 'y tế') || str_contains($lower, 'dược') || str_contains($lower, 'bác sĩ')) return 'fa-heartbeat';
  if (str_contains($lower, 'xây dựng') || str_contains($lower, 'kiến trúc')) return 'fa-building';
  if (str_contains($lower, 'nhân sự') || str_contains($lower, 'hr') || str_contains($lower, 'hành chính')) return 'fa-users';
  if (str_contains($lower, 'logistics') || str_contains($lower, 'vận chuyển') || str_contains($lower, 'kho vận')) return 'fa-truck';
  if (str_contains($lower, 'dịch vụ') || str_contains($lower, 'khách sạn') || str_contains($lower, 'nhà hàng')) return 'fa-cutlery';
  return 'fa-briefcase';
};
@endphp

{{-- ===== VIECLAM24H-STYLE MODERN HERO SECTION (GỌN GÀNG, HIỆN ĐẠI, KHÔNG RỐI MẮT, FONT NHỎ ĐẸP) ===== --}}
<style>
  .tw-vl24-hero {
    background: linear-gradient(180deg, #f0fdf4 0%, #f8fafc 65%, #ffffff 100%);
    padding: 16px 0 20px;
    border-bottom: 1px solid #f1f5f9;
    position: relative;
  }
  .tw-vl24-hero .container {
    max-width: 1080px;
  }
  .tw-vl24-search-bar {
    display: flex;
    align-items: center;
    background: #ffffff;
    border: 1.5px solid #dcfce7;
    border-radius: 999px;
    padding: 4px 6px;
    box-shadow: 0 3px 14px rgba(0, 177, 79, 0.08), 0 1px 3px rgba(0, 0, 0, 0.03);
    transition: all 0.25s ease;
  }
  .tw-vl24-search-bar:focus-within {
    border-color: #00b14f;
    box-shadow: 0 4px 18px rgba(0, 177, 79, 0.16);
  }
  .tw-vl24-ai-btn {
    background: linear-gradient(135deg, #ede9fe 0%, #f3e8ff 100%);
    color: #7c3aed;
    font-weight: 700;
    font-size: 11.5px;
    border-radius: 999px;
    padding: 6px 12px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    border: 1px solid #ddd6fe;
    flex-shrink: 0;
    transition: all 0.2s ease;
    white-space: nowrap;
  }
  .tw-vl24-ai-btn:hover {
    background: #ddd6fe;
    color: #6d28d9;
    transform: translateY(-1px);
  }
  .tw-vl24-divider {
    width: 1px;
    height: 20px;
    background: #e2e8f0;
    margin: 0 7px;
    flex-shrink: 0;
  }
  .tw-vl24-input-wrap {
    flex: 1.4;
    display: flex;
    align-items: center;
    min-width: 130px;
  }
  .tw-vl24-input-wrap input {
    width: 100%;
    border: none;
    outline: none;
    background: transparent;
    font-size: 12.5px;
    color: #0f172a;
    padding: 3px 5px;
  }
  .tw-vl24-input-wrap input::placeholder {
    color: #94a3b8;
  }
  .tw-vl24-select-wrap {
    flex: 1;
    display: flex;
    align-items: center;
    min-width: 105px;
  }
  .tw-vl24-select-wrap select {
    width: 100%;
    border: none;
    outline: none;
    background: transparent;
    font-size: 12px;
    color: #334155;
    padding: 3px 5px;
    cursor: pointer;
  }
  .tw-vl24-search-btn {
    background: #00b14f;
    color: #ffffff;
    border: none;
    border-radius: 999px;
    padding: 7px 18px;
    font-weight: 600;
    font-size: 12.5px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    white-space: nowrap;
    flex-shrink: 0;
    transition: all 0.2s ease;
  }
  .tw-vl24-search-btn:hover {
    background: #009643;
    box-shadow: 0 3px 10px rgba(0, 177, 79, 0.25);
  }
  .tw-vl24-cat-box {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 10px 12px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
    height: 100%;
    min-height: 280px;
    max-height: 280px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }
  .tw-vl24-cat-list {
    display: flex;
    flex-direction: column;
    gap: 3px;
  }
  .tw-vl24-cat-item {
    display: flex;
    align-items: center;
    gap: 7px;
    padding: 5px 8px;
    border-radius: 7px;
    font-size: 11.5px;
    font-weight: 500;
    color: #334155;
    text-decoration: none;
    transition: all 0.15s ease;
  }
  .tw-vl24-cat-item:hover {
    background: #f1f5f9;
    color: #00b14f;
    padding-left: 10px;
  }
  .tw-vl24-cat-item .tw-cat-ico {
    font-size: 11px;
    width: 14px;
    text-align: center;
  }
  .tw-vl24-cat-footer {
    border-top: 1px dashed #e2e8f0;
    padding-top: 6px;
    text-align: center;
  }
  .tw-vl24-cat-all-link {
    font-size: 11px;
    font-weight: 600;
    color: #00b14f;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
  }
  .tw-vl24-cat-all-link:hover {
    text-decoration: underline;
  }
  .tw-vl24-carousel {
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
    width: 100%;
    height: 280px;
    max-height: 280px;
    position: relative;
    background: #0f172a;
  }
  .tw-vl24-carousel .carousel-inner,
  .tw-vl24-carousel .carousel-item {
    width: 100%;
    height: 280px;
  }
  .tw-vl24-banner-wrapper {
    position: relative;
    width: 100%;
    height: 280px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background: #0f172a;
  }
  .tw-vl24-banner-ambient {
    position: absolute;
    inset: -30px;
    background-size: cover;
    background-position: center;
    filter: blur(28px) brightness(0.7) saturate(1.25);
    transform: scale(1.2);
    opacity: 0.85;
    z-index: 1;
    pointer-events: none;
  }
  .tw-vl24-banner-img {
    position: relative;
    z-index: 2;
    max-width: 100%;
    max-height: 100%;
    width: 100%;
    height: 100%;
    object-fit: contain;
    object-position: center;
    display: block;
    filter: drop-shadow(0 4px 14px rgba(0, 0, 0, 0.25));
  }
  .tw-vl24-carousel .carousel-indicators [data-bs-target] {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    margin: 0 3px;
    background-color: rgba(255, 255, 255, 0.7);
    border: none;
  }
  .tw-vl24-carousel .carousel-indicators .active {
    width: 18px;
    border-radius: 4px;
    background-color: #00b14f;
  }
  .tw-vl24-carousel .carousel-caption {
    left: 0;
    right: 0;
    bottom: 0;
    padding: 10px 20px;
    background: linear-gradient(180deg, transparent 0%, rgba(15, 23, 42, 0.8) 100%);
    text-align: left;
    z-index: 3;
  }
  .tw-vl24-carousel .carousel-caption h4 {
    font-size: 13.5px;
  }
  .tw-vl24-carousel .carousel-control-prev,
  .tw-vl24-carousel .carousel-control-next {
    width: 36px;
    opacity: 0;
    transition: opacity 0.2s ease;
    z-index: 4;
  }
  .tw-vl24-carousel:hover .carousel-control-prev,
  .tw-vl24-carousel:hover .carousel-control-next {
    opacity: 0.9;
  }
  .tw-vl24-default-banner {
    width: 100%;
    height: 280px;
    min-height: 280px;
    max-height: 280px;
    border-radius: 14px;
    background: linear-gradient(135deg, #e0f2fe 0%, #dcfce7 60%, #fef3c7 100%);
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 24px 32px;
    box-shadow: 0 3px 12px rgba(0, 0, 0, 0.04);
    position: relative;
    overflow: hidden;
  }
  .tw-vl24-default-banner::before {
    content: '';
    position: absolute;
    top: -50px;
    right: -50px;
    width: 200px;
    height: 200px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.35);
    pointer-events: none;
  }
  .tw-vl24-default-content {
    position: relative;
    z-index: 1;
    max-width: 360px;
  }
  .tw-vl24-title {
    font-size: 22px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.2;
    margin-bottom: 2px;
  }
  .tw-vl24-subtitle {
    font-size: 13.5px;
    font-weight: 600;
    color: #334155;
    margin-bottom: 8px;
  }
  .tw-vl24-default-img-wrap img {
    height: 170px;
    border-radius: 10px;
    object-fit: cover;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
  }
  .tw-vl24-stats-bar {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 8px 20px;
    display: flex;
    align-items: center;
    justify-content: space-around;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
  }
  .tw-vl24-stat-item {
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .tw-vl24-stat-num {
    font-size: 14.5px;
    font-weight: 800;
  }
  .tw-vl24-stat-text {
    font-size: 11.5px;
    color: #64748b;
    font-weight: 500;
  }
  .tw-vl24-stat-divider {
    width: 1px;
    height: 18px;
    background: #e2e8f0;
  }
  @media (max-width: 991px) {
    .tw-vl24-search-bar {
      flex-wrap: wrap;
      border-radius: 14px;
      padding: 8px;
      gap: 6px;
    }
    .tw-vl24-input-wrap,
    .tw-vl24-select-wrap {
      width: 100%;
      flex: none;
      border-bottom: 1px solid #f1f5f9;
      padding-bottom: 4px;
    }
    .tw-vl24-search-btn {
      width: 100%;
      justify-content: center;
      border-radius: 8px;
    }
    .tw-vl24-carousel,
    .tw-vl24-carousel .carousel-inner,
    .tw-vl24-carousel .carousel-item,
    .tw-vl24-banner-wrapper,
    .tw-vl24-banner-img {
      height: 180px;
      max-height: 180px;
    }
    .tw-vl24-default-banner {
      aspect-ratio: auto;
      height: 180px;
      min-height: 180px;
      max-height: 180px;
    }
    .tw-vl24-stats-bar {
      flex-direction: column;
      gap: 6px;
      align-items: flex-start;
    }
    .tw-vl24-stat-divider {
      display: none;
    }
  }
</style>

<section class="tw-vl24-hero">
  <div class="container">
    {{-- 1. HÀNG TÌM KIẾM NGANG (GỌN GÀNG, HIỆN ĐẠI) --}}
    <div class="row align-items-center mb-3">
      <div class="col-12">
        <form id="searchFormHome" class="tw-vl24-search-bar">
          {{-- Nút Hỏi AI (giống "Hỏi Chớp" ViecLam24h) --}}
          <a href="{{ route('jobs') }}#aiSearchBox" class="tw-vl24-ai-btn" title="Tìm việc nhanh với Trợ lý AI TopWork">
            <span>✨</span> <span data-i18n="ask_ai">Hỏi AI</span>
          </a>
          <div class="tw-vl24-divider d-none d-md-block"></div>

          {{-- Ô Nhập vị trí / Từ khoá --}}
          <div class="tw-vl24-input-wrap">
            <i class="fa fa-search text-muted me-2" style="font-size: 13px;"></i>
            <input type="text" name="keyword" id="keyword" placeholder="Nhập vị trí muốn ứng tuyển..." data-i18n-placeholder="search_placeholder" autocomplete="off">
          </div>
          <div class="tw-vl24-divider d-none d-md-block"></div>

          {{-- Chọn ngành nghề --}}
          <div class="tw-vl24-select-wrap d-none d-md-flex">
            <select name="career" id="career">
              <option value="" data-i18n="all_careers">Tất cả ngành nghề</option>
              @foreach ($newCareers as $career)
                <option value="{{ $career->id }}">{{ $career->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="tw-vl24-divider d-none d-md-block"></div>

          {{-- Chọn địa điểm --}}
          <div class="tw-vl24-select-wrap d-none d-md-flex">
            <select id="province" name="province">
              <option value="" data-i18n="all_locations">Tất cả địa điểm</option>
              @if(!empty($provinces))
                @foreach ($provinces as $p)
                  <option value="{{ $p['full_name'] }}" {{ Request::get('province') == $p['full_name'] ? 'selected' : '' }}>
                    {{ $p['full_name'] }}
                  </option>
                @endforeach
              @endif
            </select>
          </div>

          {{-- Nút Tìm việc --}}
          <button type="submit" class="tw-vl24-search-btn">
            <i class="fa fa-search me-1"></i> <span data-i18n="search_btn">Tìm việc</span>
          </button>
        </form>
      </div>
    </div>

    {{-- 2. HÀNG DANH MỤC & BANNER CAROUSEL (CHUẨN VIECLAM24H) --}}
    <div class="row g-3 align-items-stretch">
      {{-- Cột trái: Danh mục ngành nghề nổi bật (Style ViecLam24h) --}}
      <div class="col-lg-3 d-none d-lg-block">
        <div class="tw-vl24-cat-box">
          <div class="tw-vl24-cat-list">
            @php
              $topCareers = $newCareers->take(7);
            @endphp
            @foreach($topCareers as $cat)
              <a href="{{ route('jobs', ['career' => $cat->id]) }}" class="tw-vl24-cat-item">
                <i class="fa {{ $getCareerIcon($cat->name) }} text-secondary tw-cat-ico"></i>
                <span class="text-truncate">{{ $cat->name }}</span>
              </a>
            @endforeach
          </div>
          <div class="tw-vl24-cat-footer">
            <a href="{{ route('jobs') }}" class="tw-vl24-cat-all-link">
              <span data-i18n="all_cats_link">Tất cả các ngành</span> <i class="fa fa-angle-right ms-1"></i>
            </a>
          </div>
        </div>
      </div>

      {{-- Cột phải: Banner Carousel chuẩn ViecLam24h --}}
      <div class="col-lg-9 col-12">
        @if(isset($banners) && $banners->isNotEmpty())
          <div id="heroBannerCarousel" class="carousel slide carousel-fade tw-vl24-carousel" data-bs-ride="carousel" data-bs-interval="4500">
            <div class="carousel-indicators">
              @foreach($banners as $index => $banner)
                <button type="button" data-bs-target="#heroBannerCarousel" data-bs-slide-to="{{ $index }}" class="{{ $index === 0 ? 'active' : '' }}" aria-label="Slide {{ $index + 1 }}"></button>
              @endforeach
            </div>
            <div class="carousel-inner">
              @foreach($banners as $index => $banner)
                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                  @if(!empty($banner->link))
                    <a href="{{ $banner->link }}" target="{{ str_starts_with($banner->link, 'http') ? '_blank' : '_self' }}" class="tw-vl24-banner-wrapper d-flex text-decoration-none">
                  @else
                    <div class="tw-vl24-banner-wrapper">
                  @endif
                      {{-- Lớp nền mờ Ambient Glow: Tự động trích xuất màu sắc của chính bức ảnh, xóa bỏ khoảng trống --}}
                      <div class="tw-vl24-banner-ambient" style="background-image: url('{{ asset($banner->image) }}');"></div>

                      {{-- Ảnh banner chính: Luôn hiển thị trọn vẹn 100%, không bị cắt chữ dù bất kỳ kích thước nào --}}
                      <img src="{{ asset($banner->image) }}" class="tw-vl24-banner-img" alt="{{ $banner->title ?? 'Banner TopWork' }}">
                      
                      @if(!empty($banner->title))
                        <div class="carousel-caption">
                          <span class="badge bg-success mb-1" style="font-size: 10px; font-weight: 500;">
                            <i class="fa fa-bullhorn me-1"></i> Quảng cáo nhà tuyển dụng
                          </span>
                          <h4 class="text-white mb-0 fw-bold fs-6" style="text-shadow: 0 2px 4px rgba(0,0,0,0.7);">{{ $banner->title }}</h4>
                        </div>
                      @endif
                  @if(!empty($banner->link))
                    </a>
                  @else
                    </div>
                  @endif
                </div>
              @endforeach
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#heroBannerCarousel" data-bs-slide="prev">
              <span class="carousel-control-prev-icon rounded-circle bg-dark bg-opacity-50 p-2" aria-hidden="true" style="background-size: 50%;"></span>
              <span class="visually-hidden">Trước</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroBannerCarousel" data-bs-slide="next">
              <span class="carousel-control-next-icon rounded-circle bg-dark bg-opacity-50 p-2" aria-hidden="true" style="background-size: 50%;"></span>
              <span class="visually-hidden">Sau</span>
            </button>
          </div>
        @else
          {{-- Banner mặc định hiện đại kiểu ViecLam24h nếu chưa có banner DB --}}
          <div class="tw-vl24-default-banner">
            <div class="tw-vl24-default-content">
              <div class="badge bg-success-subtle text-success px-2.5 py-1 mb-2 fw-bold" style="font-size: 10.5px; border: 1px solid #bbf7d0;">
                TopWork &bull; Việc làm hàng đầu
              </div>
              <h2 class="tw-vl24-title" data-i18n="hero_title">Tìm đúng việc</h2>
              <p class="tw-vl24-subtitle" data-i18n="hero_subtitle">Nhanh hơn. Dễ dàng hơn!</p>
              <a href="{{ route('jobs') }}" class="btn btn-success rounded-pill px-3 py-1 fw-bold fs-12 shadow-sm mt-1" data-i18n="explore_jobs">
                Khám phá việc làm &rarr;
              </a>
            </div>
            <div class="tw-vl24-default-img-wrap d-none d-md-block">
              <img src="{{ asset('assets/user/images/login/jobs_background.jpg') }}" alt="TopWork Banner">
            </div>
          </div>
        @endif
      </div>
    </div>

    {{-- Thống kê nhanh chân trang (Stats) --}}
    <div class="tw-vl24-stats-bar mt-2.5">
      <div class="tw-vl24-stat-item">
        <span class="tw-vl24-stat-num text-success">10.000+</span>
        <span class="tw-vl24-stat-text" data-i18n="stat_jobs">Việc làm đang tuyển</span>
      </div>
      <div class="tw-vl24-stat-divider"></div>
      <div class="tw-vl24-stat-item">
        <span class="tw-vl24-stat-num text-primary">2.000+</span>
        <span class="tw-vl24-stat-text" data-i18n="stat_companies">Doanh nghiệp hàng đầu</span>
      </div>
      <div class="tw-vl24-stat-divider"></div>
      <div class="tw-vl24-stat-item">
        <span class="tw-vl24-stat-num text-dark">50.000+</span>
        <span class="tw-vl24-stat-text" data-i18n="stat_candidates">Ứng viên tin tưởng</span>
      </div>
    </div>
  </div>
</section>

{{-- ===== VIỆC LÀM GẤP (Urgent Jobs) ===== --}}
@if($featureJobs->isNotEmpty())
<section class="tw-section tw-urgent-section">
  <div class="container">
    <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
      <div class="tw-section-head mb-0">
        <h2 class="mb-1" data-i18n="urgent_heading">Việc làm nổi bật</h2>
        <p class="mb-0 text-muted" data-i18n="urgent_sub">Các vị trí có chế độ đãi ngộ tốt và nhiều ứng viên quan tâm</p>
      </div>
      <a href="{{ route('jobs') }}" class="tw-view-more-link d-none d-sm-inline-flex align-items-center gap-1 text-decoration-none">
        <span data-i18n="urgent_view_all">Xem tất cả</span> <i class="fa fa-arrow-right"></i>
      </a>
    </div>

    {{-- Horizontal scrollable row on mobile, 2-col grid on desktop --}}
    <div class="tw-urgent-scroll-wrap">
      <div class="tw-urgent-row">
        @foreach ($featureJobs as $job)
          @php
            $detailRoute = (Auth::check() && Auth::user()->role === 'employer')
              ? route('JobDetail_employer', $job->id)
              : route('jobDetail', $job->id);
            $logoSrc = asset('assets/user/profile_picture/thumb/' . ($job->user->image ?? 'logo-page.jpg'));
          @endphp
          <div class="tw-urgent-card-wrap">
            <div class="tw-job-card-h">
              <img src="{{ $logoSrc }}" alt="{{ $job->company_name }}" class="tw-job-logo-h"
                   onerror="this.src='{{ asset('assets/user/images/avatar7.png') }}'">
              <div class="tw-job-card-h-body">
                <a href="{{ $detailRoute }}" class="tw-job-title tw-job-title-h" title="{{ $job->title }}">
                  {{ Str::words(strip_tags($job->title), 8) }}
                </a>
                <div class="tw-job-company mb-2">
                  <i class="fa fa-building-o me-1 text-muted"></i> {{ Str::words(strip_tags($job->company_name), 6) }}
                </div>
                <div class="tw-job-meta mb-0">
                  @php
                    $homeJobExpired = !empty($job->expiration_date)
                      && \Carbon\Carbon::today()->diffInDays(\Carbon\Carbon::parse($job->expiration_date)->startOfDay(), false) < 0;
                  @endphp
                  @if($homeJobExpired)
                    <span class="tw-job-badge" style="background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; font-weight: 700;">
                      <i class="fa fa-ban"></i> Đã hết hạn
                    </span>
                  @endif
                  @if(!empty($job->province))
                    <span class="tw-job-badge tw-badge-loc">
                      <i class="fa fa-map-marker"></i> {{ $job->province }}
                    </span>
                  @endif
                  @if(Auth::check() && !is_null($job->salary))
                    <span class="tw-job-badge tw-badge-salary">
                      <i class="fa fa-money"></i> {{ $job->salary }}
                    </span>
                  @elseif(is_null($job->salary))
                    <span class="tw-job-badge tw-badge-salary">
                      <i class="fa fa-handshake-o"></i> Thỏa thuận
                    </span>
                  @endif
                  @if(!empty($job->jobType->name))
                    <span class="tw-job-badge tw-badge-type">
                      <i class="fa fa-briefcase"></i> {{ $job->jobType->name }}
                    </span>
                  @endif
                </div>
              </div>
              <div class="tw-job-card-h-action">
                @if(Auth::check() && Auth::user()->role === 'user')
                  <a class="tw-job-heart" href="javascript:void(0)" onclick="saveJobHeart({{ $job->id }}, this)" title="Lưu việc làm">
                    <i class="fa {{ $job->is_saved ? 'fa-heart text-danger' : 'fa-heart-o' }}"></i>
                  </a>
                @endif
                <div class="tw-job-card-h-bottom">
                  <span class="tw-job-time">
                    <i class="fa fa-clock-o"></i> {{ $job->created_at ? $job->created_at->diffForHumans() : 'Mới' }}
                  </span>
                  <a href="{{ $detailRoute }}" class="tw-btn-detail">Ứng tuyển <i class="fa fa-arrow-right"></i></a>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>

    <div class="text-center mt-4">
      <a href="{{ route('jobs') }}" class="tw-view-all">
        Xem tất cả việc làm <i class="fa fa-arrow-right"></i>
      </a>
    </div>
  </div>
</section>
@endif

{{-- ===== VIỆC LÀM MỚI NHẤT (horizontal card layout) ===== --}}
@if($latesJobs->isNotEmpty())
<section class="tw-section tw-section-alt">
  <div class="container">
    <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
      <div class="tw-section-head mb-0">
        <h2 class="mb-1">Việc làm mới nhất</h2>
        <p class="mb-0 text-muted">Những cơ hội việc làm mới được đăng tuyển trong ngày</p>
      </div>
      <a href="{{ route('jobs') }}" class="tw-view-more-link d-none d-sm-inline-flex align-items-center gap-1 text-decoration-none">
        Xem tất cả <i class="fa fa-arrow-right"></i>
      </a>
    </div>

    <div class="row g-3">
      @foreach ($latesJobs as $job)
        @php
          $detailRoute = (Auth::check() && Auth::user()->role === 'employer')
            ? route('JobDetail_employer', $job->id)
            : route('jobDetail', $job->id);
          $logoSrc = asset('assets/user/profile_picture/thumb/' . ($job->user->image ?? 'logo-page.jpg'));
        @endphp
        <div class="col-12 col-md-6">
          <div class="tw-job-card-h tw-job-card-h-flat">
            <img src="{{ $logoSrc }}" alt="{{ $job->company_name }}" class="tw-job-logo-h"
                 onerror="this.src='{{ asset('assets/user/images/avatar7.png') }}'">
            <div class="tw-job-card-h-body">
              <a href="{{ $detailRoute }}" class="tw-job-title tw-job-title-h" title="{{ $job->title }}">
                {{ Str::words(strip_tags($job->title), 8) }}
              </a>
              <div class="tw-job-company mb-2">
                <i class="fa fa-building-o me-1 text-muted"></i> {{ Str::words(strip_tags($job->company_name), 6) }}
              </div>
              <div class="tw-job-meta mb-0">
                @php
                  $latestJobExpired = !empty($job->expiration_date)
                    && \Carbon\Carbon::today()->diffInDays(\Carbon\Carbon::parse($job->expiration_date)->startOfDay(), false) < 0;
                @endphp
                @if($latestJobExpired)
                  <span class="tw-job-badge" style="background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; font-weight: 700;">
                    <i class="fa fa-ban"></i> Đã hết hạn
                  </span>
                @endif
                @if(!empty($job->province))
                  <span class="tw-job-badge tw-badge-loc">
                    <i class="fa fa-map-marker"></i> {{ $job->province }}
                  </span>
                @endif
                @if(Auth::check() && !is_null($job->salary))
                  <span class="tw-job-badge tw-badge-salary">
                    <i class="fa fa-money"></i> {{ $job->salary }}
                  </span>
                @elseif(is_null($job->salary))
                  <span class="tw-job-badge tw-badge-salary">
                    <i class="fa fa-handshake-o"></i> Thỏa thuận
                  </span>
                @endif
                @if(!empty($job->jobType->name))
                  <span class="tw-job-badge tw-badge-type">
                    <i class="fa fa-briefcase"></i> {{ $job->jobType->name }}
                  </span>
                @endif
              </div>
            </div>
            <div class="tw-job-card-h-action">
              @if(Auth::check() && Auth::user()->role === 'user')
                <a class="tw-job-heart" href="javascript:void(0)" onclick="saveJobHeart({{ $job->id }}, this)" title="Lưu việc làm">
                  <i class="fa {{ $job->is_saved ? 'fa-heart text-danger' : 'fa-heart-o' }}"></i>
                </a>
              @endif
              <div class="tw-job-card-h-bottom">
                <span class="tw-job-time">
                  <i class="fa fa-clock-o"></i> {{ $job->created_at ? $job->created_at->diffForHumans() : 'Mới' }}
                </span>
                <a href="{{ $detailRoute }}" class="tw-btn-detail">Ứng tuyển <i class="fa fa-arrow-right"></i></a>
              </div>
            </div>
          </div>
        </div>
      @endforeach
    </div>

    <div class="text-center mt-4 pt-2">
      <a href="{{ route('jobs') }}" class="tw-view-all">
        Xem tất cả việc làm mới nhất <i class="fa fa-arrow-right"></i>
      </a>
    </div>
  </div>
</section>
@endif

{{-- ===== NGÀNH NGHỀ PHỔ BIẾN ===== --}}
@if($careers->isNotEmpty())
<section class="tw-section">
  <div class="container">
    <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
      <div class="tw-section-head mb-0">
        <h2 class="mb-1">Top ngành nghề nổi bật</h2>
        <p class="mb-0 text-muted">Lựa chọn ngành nghề phù hợp với năng lực và mục tiêu sự nghiệp</p>
      </div>
      <a href="{{ route('jobs') }}" class="tw-view-more-link d-none d-sm-inline-flex align-items-center gap-1 text-decoration-none">
        Xem tất cả việc làm <i class="fa fa-arrow-right"></i>
      </a>
    </div>

    <div class="tw-career-grid">
      @foreach ($careers as $group)
        @foreach ($group as $career)
          <a href="{{ route('jobs') }}?career={{ $career->id }}" class="tw-career-chip">
            <div class="tw-career-chip-icon">
              <i class="fa {{ $getCareerIcon($career->name) }}"></i>
            </div>
            <div class="tw-career-chip-info">
              <span class="tw-career-chip-name" title="{{ $career->name }}">{{ $career->name }}</span>
              <span class="tw-career-chip-count">{{ number_format($career->jobs_count) }} việc làm</span>
            </div>
          </a>
        @endforeach
      @endforeach
    </div>
  </div>
</section>
@endif

{{-- ===== DOANH NGHIỆP NỔI BẬT ===== --}}
@if(isset($topEmployers) && $topEmployers->isNotEmpty())
<section class="tw-section tw-section-alt">
  <div class="container">
    <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
      <div class="tw-section-head mb-0">
        <h2 class="mb-1">Công ty nổi bật</h2>
        <p class="mb-0 text-muted">Những doanh nghiệp hàng đầu đang tuyển dụng tích cực</p>
      </div>
    </div>

    <div class="tw-company-grid">
      @foreach ($topEmployers as $employer)
        @php
          $employerLogo = asset('assets/user/profile_picture/thumb/' . ($employer->image ?? 'logo-page.jpg'));
        @endphp
        <a href="{{ route('company.detail', $employer->id) }}"
           class="tw-company-logo-item" title="{{ $employer->company_name ?? $employer->name }}">
          <div class="tw-company-logo-inner">
            <img src="{{ $employerLogo }}"
                 alt="{{ $employer->company_name ?? $employer->name }}"
                 onerror="this.src='{{ asset('assets/user/images/avatar7.png') }}'">
            <div class="tw-company-logo-label">{{ Str::limit($employer->company_name ?? $employer->name, 20) }}</div>
            <div class="tw-company-logo-count"><i class="fa fa-briefcase me-1"></i>{{ $employer->jobs_count }} việc làm</div>
          </div>
        </a>
      @endforeach
    </div>
  </div>
</section>
@endif

{{-- ===== CTA BANNER ===== --}}
<section class="tw-section pt-3 pb-5">
  <div class="container">
    <div class="tw-cta p-4 p-md-5">
      <div class="row align-items-center justify-content-center">
        <div class="col-lg-8 text-center">
          <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-50 rounded-pill px-3 py-1 mb-3 fw-semibold text-uppercase" style="letter-spacing: 0.5px; font-size: 11px;">
            Dành cho Nhà tuyển dụng & Doanh nghiệp
          </span>
          <h3 class="fw-bold text-white mb-2" style="font-size: clamp(22px, 3.2vw, 32px);">
            Bạn đang tìm kiếm nhân sự tài năng?
          </h3>
          <p class="text-white-50 fs-6 mb-4 mx-auto" style="max-width: 620px;">
            Tiếp cận mạng lưới hơn 50.000+ hồ sơ ứng viên chất lượng cao. Đăng tin tuyển dụng hoàn toàn miễn phí và quản lý hồ sơ ứng tuyển thông minh.
          </p>
          <div class="d-flex flex-wrap gap-3 justify-content-center align-items-center mb-4">
            <span class="text-white-50 small"><i class="fa fa-check-circle text-success me-1"></i> Đăng tin miễn phí</span>
            <span class="text-white-50 small"><i class="fa fa-check-circle text-success me-1"></i> Quản lý CV thông minh</span>
            <span class="text-white-50 small"><i class="fa fa-check-circle text-success me-1"></i> Tiếp cận ứng viên chuẩn xác</span>
          </div>
          <div class="tw-cta-btns">
            <a href="{{ route('account.createJob') }}" class="tw-cta-btn-green shadow-sm">
              <i class="fa fa-plus-circle me-1"></i> Đăng tin tuyển dụng ngay
            </a>
            <a href="{{ route('cv.builder') }}" class="tw-cta-btn-outline">
              <i class="fa fa-file-text-o me-1"></i> Tạo CV xin việc
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection

@section('customJs')
<script>
document.getElementById('searchFormHome').addEventListener('submit', function(e) {
  e.preventDefault();
  let url = '{{ route("jobs") }}?';
  const keyword = document.getElementById('keyword').value.trim();
  const province = document.getElementById('province').value;
  const career = document.getElementById('career').value;
  if (keyword) url += '&keyword=' + encodeURIComponent(keyword);
  if (province) url += '&province=' + encodeURIComponent(province);
  if (career) url += '&career=' + career;
  window.location.href = url;
});

function saveJobHeart(id, element) {
  event.preventDefault();
  $.ajax({
    url: '{{ route("saveJob") }}', type: 'post',
    data: { id: id }, dataType: 'json',
    success: function(res) {
      if (res.status === false) { toastr.error(res.message); }
      else {
        if (res.action === 'saved') {
          $(element).find('i').removeClass('fa-heart-o').addClass('fa-heart text-danger');
          toastr.success('Đã thêm vào yêu thích');
        } else {
          $(element).find('i').removeClass('fa-heart text-danger').addClass('fa-heart-o');
          toastr.warning('Đã hủy yêu thích');
        }
      }
    }
  });
}
</script>
@endsection
