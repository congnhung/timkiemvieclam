@extends('front.layouts.app')

@section('main')
<style>
  .article-header {
    background: linear-gradient(180deg, #f0fdf4 0%, #ffffff 100%);
    padding: 28px 0 20px;
    border-bottom: 1px solid #f1f5f9;
  }
  .article-breadcrumb {
    font-size: 12px;
    margin-bottom: 12px;
  }
  .article-breadcrumb a {
    color: #64748b;
    text-decoration: none;
  }
  .article-breadcrumb a:hover {
    color: #00b14f;
  }
  .article-title {
    font-size: 24px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.35;
    letter-spacing: -0.3px;
    margin-bottom: 14px;
  }
  .article-meta {
    font-size: 12px;
    color: #64748b;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
  }
  .article-body {
    font-size: 14px;
    line-height: 1.75;
    color: #334155;
  }
  .article-body h3 {
    font-size: 16px;
    font-weight: 700;
    color: #0f172a;
    margin-top: 24px;
    margin-bottom: 10px;
    border-left: 3.5px solid #00b14f;
    padding-left: 10px;
  }
  .article-body p {
    margin-bottom: 14px;
  }
  .article-body ul, .article-body ol {
    margin-bottom: 16px;
    padding-left: 22px;
  }
  .article-body li {
    margin-bottom: 6px;
  }
  .article-takeaways {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 18px 20px;
    margin-bottom: 24px;
  }
  .article-takeaways-title {
    font-size: 13.5px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 6px;
  }
</style>

{{-- HEADER BÀI VIẾT & BREADCRUMB --}}
<div class="article-header">
  <div class="container">
    <div class="article-breadcrumb">
      <a href="{{ route('home') }}"><i class="fa fa-home"></i> Trang chủ</a>
      <span class="mx-1.5 text-muted">/</span>
      <a href="{{ route('career.handbook') }}">Cẩm nang nghề nghiệp</a>
      <span class="mx-1.5 text-muted">/</span>
      <span class="text-secondary text-truncate d-inline-block align-bottom" style="max-width: 320px;">{{ $article['title'] }}</span>
    </div>

    <div class="d-flex align-items-center gap-2 mb-2">
      <span class="badge bg-success-subtle text-success border border-success-subtle fs-11 fw-semibold">
        {{ $article['category_name'] }}
      </span>
      <span class="badge bg-warning text-dark fs-10 fw-bold">{{ $article['badge'] }}</span>
    </div>

    <h1 class="article-title">{{ $article['title'] }}</h1>

    <div class="article-meta">
      <span><i class="fa fa-user-circle-o me-1"></i> {{ $article['author'] }}</span>
      <span><i class="fa fa-calendar-o me-1"></i> {{ $article['published_at'] }}</span>
      <span><i class="fa fa-clock-o me-1"></i> {{ $article['read_time'] }}</span>
      <span><i class="fa fa-eye me-1"></i> {{ number_format($article['views']) }} lượt xem</span>
    </div>
  </div>
</div>

{{-- NỘI DUNG BÀI VIẾT --}}
<div class="py-4" style="background: #ffffff;">
  <div class="container">
    <div class="row g-4">
      
      {{-- Cột nội dung bài viết chính --}}
      <div class="col-lg-8 col-12">
        <article class="article-body">
          
          {{-- Đoạn trích dẫn tóm tắt --}}
          <div class="p-3 rounded-3 mb-4" style="background: #f0fdf4; border-left: 4px solid #00b14f;">
            <p class="mb-0 fs-13 text-secondary fst-italic">
              {{ $article['summary'] }}
            </p>
          </div>

          {{-- Điểm cốt lõi cần nhớ (Key Takeaways) --}}
          @if(!empty($article['key_takeaways']))
            <div class="article-takeaways">
              <div class="article-takeaways-title text-success">
                <i class="fa fa-check-square-o"></i> Điểm cốt lõi cần nhớ trong bài viết
              </div>
              <ul class="mb-0 fs-12 text-secondary ps-3">
                @foreach($article['key_takeaways'] as $point)
                  <li class="mb-1">{{ $point }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          {{-- Toàn văn nội dung HTML --}}
          {!! $article['content'] !!}

          {{-- Nút quay lại & Chia sẻ --}}
          <div class="d-flex align-items-center justify-content-between pt-4 mt-4 border-top">
            <a href="{{ route('career.handbook') }}" class="btn btn-outline-secondary rounded-pill px-3 py-1.5 fs-12">
              &larr; Quay lại danh sách cẩm nang
            </a>
            <button type="button" class="btn btn-light border rounded-pill px-3 py-1.5 fs-12 text-secondary" onclick="navigator.clipboard.writeText(window.location.href); alert('Đã sao chép liên kết bài viết vào bộ nhớ đệm!');">
              <i class="fa fa-share-alt me-1"></i> Chia sẻ bài viết
            </button>
          </div>

          {{-- CTA Banner cuối bài --}}
          <div class="p-4 rounded-3 text-white mt-4" style="background: linear-gradient(135deg, #059669 0%, #047857 60%, #064e3b 100%);">
            <div class="row align-items-center">
              <div class="col-md-8 mb-3 mb-md-0">
                <h5 class="fw-bold mb-1">Tạo CV chuyên nghiệp chuẩn ATS ngay hôm nay!</h5>
                <p class="mb-0 fs-12 text-white-50">Sử dụng TopWork CV Builder với hàng chục mẫu hiện đại, hỗ trợ gợi ý bằng AI.</p>
              </div>
              <div class="col-md-4 text-md-end">
                <a href="{{ route('cv.templates') }}" class="btn btn-light text-success fw-bold rounded-pill px-3 py-1.5 fs-12 shadow-sm">
                  Tạo CV miễn phí &rarr;
                </a>
              </div>
            </div>
          </div>

        </article>
      </div>

      {{-- Cột bên phải (Bài viết liên quan & Công cụ) --}}
      <div class="col-lg-4 col-12">
        <div class="sticky-top" style="top: 80px; z-index: 5;">
          
          {{-- Bài viết liên quan --}}
          <div class="card border border-light-subtle rounded-3 shadow-sm mb-3">
            <div class="card-header bg-white py-2.5 px-3 border-bottom">
              <h6 class="fw-bold text-dark mb-0 fs-13"><i class="fa fa-bookmark text-success me-1"></i> Bài viết liên quan</h6>
            </div>
            <div class="list-group list-group-flush">
              @foreach($relatedArticles as $rel)
                <a href="{{ route('career.handbook.detail', $rel['slug']) }}" class="list-group-item list-group-item-action p-3">
                  <div class="d-flex align-items-center gap-1.5 mb-1">
                    <span class="badge bg-light text-secondary border fs-10">{{ $rel['category_name'] }}</span>
                    <span class="text-muted fs-10">&bull; {{ $rel['read_time'] }}</span>
                  </div>
                  <h6 class="fs-12 fw-bold text-dark mb-1" style="line-height: 1.4;">{{ $rel['title'] }}</h6>
                  <p class="fs-11 text-muted mb-0 text-truncate">{{ $rel['summary'] }}</p>
                </a>
              @endforeach
            </div>
          </div>

          {{-- Box Tìm việc làm --}}
          <div class="card border-0 rounded-3 shadow-sm text-center p-3" style="background: #f8fafc;">
            <i class="fa fa-briefcase text-success fs-2 mb-2"></i>
            <h6 class="fw-bold text-dark fs-13 mb-1">Bạn đang tìm kiếm việc làm?</h6>
            <p class="fs-11 text-muted mb-3">Hàng ngàn việc làm hấp dẫn lương cao đang chờ đón hồ sơ ứng tuyển của bạn.</p>
            <a href="{{ route('jobs') }}" class="btn btn-success rounded-pill px-3 py-1.5 fs-12 fw-semibold">
              Khám phá việc làm &rarr;
            </a>
          </div>

        </div>
      </div>

    </div>
  </div>
</div>
@endsection
