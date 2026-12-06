@extends('front.layouts.app')

@section('main')
<style>
  .handbook-page {
    font-size: 14px;
    line-height: 1.55;
  }
  .handbook-page span {
    font-size: inherit;
  }
  .handbook-page .fs-10 { font-size: 11px !important; }
  .handbook-page .fs-11 { font-size: 12px !important; }
  .handbook-page .fs-12 { font-size: 13px !important; }
  .handbook-page .fs-13 { font-size: 14px !important; }
  .handbook-page .fs-14 { font-size: 14.5px !important; }
  .handbook-page .fs-16 { font-size: 18px !important; line-height: 1.35 !important; }
  .handbook-page .bg-success-subtle { background-color: #ecfdf5 !important; }
  .handbook-page .border-success-subtle { border-color: #a7f3d0 !important; }
  .handbook-hero-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(16, 185, 129, 0.18);
    color: #6ee7b7;
    border: 1px solid rgba(110, 231, 183, 0.35);
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 12px !important;
    font-weight: 600;
    margin-bottom: 12px;
  }
  .handbook-hero-icon {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 13px !important;
  }
  .handbook-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 60%, #064e3b 100%);
    color: #ffffff;
    padding: 38px 0 32px;
    position: relative;
    overflow: hidden;
  }
  .handbook-hero::after {
    content: '';
    position: absolute;
    top: -60px;
    right: -60px;
    width: 260px;
    height: 260px;
    background: radial-gradient(circle, rgba(16, 185, 129, 0.25) 0%, transparent 70%);
    border-radius: 50%;
    pointer-events: none;
  }
  .handbook-hero-title {
    font-size: 26px;
    font-weight: 800;
    color: #ffffff;
    letter-spacing: -0.5px;
    margin-bottom: 8px;
  }
  .handbook-hero-sub {
    font-size: 13.5px;
    color: #cbd5e1;
    max-width: 620px;
    line-height: 1.6;
    margin-bottom: 20px;
  }
  .handbook-search-bar {
    max-width: 580px;
    background: #ffffff;
    border-radius: 999px;
    padding: 5px 6px;
    display: flex;
    align-items: center;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
  }
  .handbook-search-bar input {
    border: none;
    outline: none;
    padding: 8px 16px;
    font-size: 13px;
    color: #0f172a;
    width: 100%;
    background: transparent;
  }
  .handbook-search-btn {
    background: #00b14f;
    color: #ffffff;
    border: none;
    border-radius: 999px;
    padding: 8px 20px;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    transition: all 0.2s ease;
  }
  .handbook-search-btn:hover {
    background: #009643;
  }

  /* Category pills */
  .handbook-cats {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    padding: 14px 0;
  }
  .handbook-cat-pill {
    padding: 7px 14px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 600;
    color: #475569;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    text-decoration: none;
    white-space: nowrap;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s ease;
    box-shadow: 0 1px 3px rgba(0,0,0,0.03);
  }
  .handbook-cat-pill:hover {
    color: #00b14f;
    border-color: #86efac;
    background: #f0fdf4;
  }
  .handbook-cat-pill.active {
    background: #00b14f;
    color: #ffffff;
    border-color: #00b14f;
    box-shadow: 0 4px 12px rgba(0, 177, 79, 0.28);
  }

  /* Featured Article Spotlight */
  .handbook-featured-card {
    background: #ffffff;
    border-radius: 14px;
    border: 1px solid #e2e8f0;
    overflow: hidden;
    box-shadow: 0 4px 18px rgba(0, 0, 0, 0.04);
    margin-bottom: 28px;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }
  .handbook-featured-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
  }
  .handbook-featured-banner {
    background: linear-gradient(135deg, #059669 0%, #047857 50%, #064e3b 100%);
    padding: 30px;
    color: #ffffff;
    display: flex;
    flex-direction: column;
    justify-content: center;
    min-height: 190px;
    position: relative;
  }

  /* Article Card Grid */
  .handbook-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    overflow: hidden;
    height: 100%;
    display: flex;
    flex-direction: column;
    transition: all 0.25s ease;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
  }
  .handbook-card:hover {
    border-color: #86efac;
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0, 177, 79, 0.1);
  }
  .handbook-card-header {
    height: 125px;
    padding: 16px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: relative;
    color: #ffffff;
    overflow: hidden;
  }
  .handbook-card-header::after {
    content: '';
    position: absolute;
    top: -20px;
    right: -20px;
    width: 90px;
    height: 90px;
    background: rgba(255, 255, 255, 0.12);
    border-radius: 50%;
  }
  .handbook-card-body {
    padding: 16px;
    display: flex;
    flex-direction: column;
    flex: 1;
    justify-content: space-between;
  }
  .handbook-card-title {
    font-size: 15px;
    font-weight: 700;
    line-height: 1.4;
    color: #0f172a;
    margin-bottom: 8px;
    text-decoration: none;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    transition: color 0.15s ease;
  }
  .handbook-card-title:hover {
    color: #00b14f;
  }
  .handbook-card-summary {
    font-size: 13px;
    color: #64748b;
    line-height: 1.55;
    margin-bottom: 14px;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }
  .handbook-card-meta {
    font-size: 12px;
    color: #94a3b8;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-top: 1px solid #f1f5f9;
    padding-top: 10px;
    margin-top: auto;
  }

  /* Sidebar widgets */
  .handbook-widget {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 18px;
    margin-bottom: 18px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.02);
  }
  .handbook-widget-title {
    font-size: 13.5px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 14px;
    padding-bottom: 8px;
    border-bottom: 1.5px solid #f1f5f9;
    display: flex;
    align-items: center;
    gap: 7px;
  }
</style>

<div class="handbook-page">
{{-- 1. HERO BANNER CẨM NANG --}}
<section class="handbook-hero">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-8">
        <span class="handbook-hero-pill">
          Kho tàng kiến thức nghề nghiệp
        </span>
        <h1 class="handbook-hero-title">Cẩm Nang Nghề Nghiệp & Bí Quyết Tuyển Dụng</h1>
        <p class="handbook-hero-sub">
          Tổng hợp kiến thức thực chiến từ chuyên gia: Hướng dẫn viết CV chuẩn ATS, mẹo trả lời phỏng vấn đỉnh cao, 
          chiến lược đàm phán lương và cập nhật xu hướng thị trường lao động 2026.
        </p>

        {{-- Thanh tìm kiếm bài viết --}}
        <form action="{{ route('career.handbook') }}" method="GET" class="handbook-search-bar">
          <input type="hidden" name="category" value="{{ $selectedCategory }}">
          <i class="fa fa-search text-muted ms-2"></i>
          <input type="text" name="keyword" value="{{ $keyword }}" placeholder="Tìm kiếm kinh nghiệm viết CV, phỏng vấn, lương GROSS - NET...">
          <button type="submit" class="handbook-search-btn">Tìm kiếm</button>
        </form>
      </div>
      <div class="col-lg-4 d-none d-lg-block text-end">
        <div class="d-inline-flex flex-column gap-3 text-start p-3 rounded-3" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.12); max-width: 300px;">
          <div class="text-white ps-2" style="border-left: 2.5px solid #10b981;">
            <div class="fs-12 fw-bold">100% Kiến thức thực chiến</div>
            <div class="fs-11 text-white-50">Cập nhật theo luật lao động mới nhất</div>
          </div>
          <div class="text-white ps-2" style="border-left: 2.5px solid #38bdf8;">
            <div class="fs-12 fw-bold">Tích hợp công cụ thông minh</div>
            <div class="fs-11 text-white-50">Tạo CV AI & Tính điểm khớp nối</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- 2. THANH DANH MỤC (TABS) --}}
<div class="bg-white border-bottom shadow-sm sticky-top" style="z-index: 10;">
  <div class="container">
    <div class="handbook-cats">
      @foreach($categories as $cat)
        <a href="{{ route('career.handbook', ['category' => $cat['id'], 'keyword' => $keyword]) }}" 
           class="handbook-cat-pill {{ $selectedCategory === $cat['id'] ? 'active' : '' }}">
          <span>{{ $cat['name'] }}</span>
        </a>
      @endforeach
    </div>
  </div>
</div>

{{-- 3. NỘI DUNG CHÍNH (ARTICLES GRID + SIDEBAR) --}}
<section class="py-4" style="background: #f8fafc; min-height: 520px;">
  <div class="container">
    <div class="row g-4">
      
      {{-- Cột bài viết (Bên trái) --}}
      <div class="col-lg-8 col-12">
        
        {{-- Thông báo kết quả tìm kiếm nếu có --}}
        @if(!empty($keyword))
          <div class="d-flex align-items-center justify-content-between bg-white p-3 rounded-3 border mb-3">
            <div class="fs-13">
              Kết quả tìm kiếm từ khóa: <strong>"{{ $keyword }}"</strong> ({{ count($articles) }} bài viết)
            </div>
            <a href="{{ route('career.handbook', ['category' => $selectedCategory]) }}" class="btn btn-sm btn-outline-secondary rounded-pill fs-11">
              <i class="fa fa-times me-1"></i> Xóa tìm kiếm
            </a>
          </div>
        @endif

        {{-- BÀI VIẾT NỔI BẬT TIÊU ĐIỂM (Chỉ hiện khi xem tất cả và không tìm kiếm) --}}
        @if($selectedCategory === 'all' && empty($keyword) && $featuredArticle)
          <div class="handbook-featured-card">
            <div class="row g-0">
              <div class="col-md-5 handbook-featured-banner"
                @if(!empty($featuredArticle['image']))
                  style="background: linear-gradient(180deg, rgba(15,23,42,0.45) 0%, rgba(15,23,42,0.82) 100%), url('{{ $featuredArticle['image'] }}') center/cover no-repeat;"
                @endif>
                <span class="badge bg-warning text-dark fw-bold mb-2 align-self-start" style="font-size: 10.5px;">
                  {{ $featuredArticle['badge'] }}
                </span>
                <h3 class="fs-16 fw-bold mb-2">{{ $featuredArticle['title'] }}</h3>
                <div class="fs-11 text-white-50 mt-auto">
                  {{ $featuredArticle['read_time'] }} &bull; {{ number_format($featuredArticle['views']) }} lượt xem
                </div>
              </div>
              <div class="col-md-7 p-3 p-md-4 d-flex flex-column justify-content-between">
                <div>
                  <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-success-subtle text-success border border-success-subtle fs-11 fw-semibold">
                      {{ $featuredArticle['category_name'] }}
                    </span>
                    <span class="text-muted fs-11">{{ $featuredArticle['published_at'] }}</span>
                  </div>
                  <p class="fs-12 text-secondary mb-3" style="line-height: 1.6;">
                    {{ $featuredArticle['summary'] }}
                  </p>
                  <ul class="list-unstyled mb-3 fs-12 text-dark">
                    @foreach(array_slice($featuredArticle['key_takeaways'], 0, 2) as $point)
                      <li class="d-flex align-items-start gap-2 mb-1">
                        <span class="text-success fw-bold">&bull;</span> <span>{{ $point }}</span>
                      </li>
                    @endforeach
                  </ul>
                </div>
                <div>
                  <a href="{{ route('career.handbook.detail', $featuredArticle['slug']) }}" class="btn btn-success rounded-pill px-3 py-1.5 fs-12 fw-semibold">
                    Đọc toàn bộ bài viết &rarr;
                  </a>
                </div>
              </div>
            </div>
          </div>
        @endif

        {{-- DANH SÁCH BÀI VIẾT DẠNG GRID --}}
        @if(count($articles) > 0)
          <div class="row g-3">
            @foreach($articles as $art)
              <div class="col-md-6 col-12">
                <div class="handbook-card">
                  {{-- Header có ảnh đại diện hoặc gradient màu theo chủ đề --}}
                  <div class="handbook-card-header"
                    style="{{ !empty($art['image']) ? "background: linear-gradient(180deg, rgba(15,23,42,0.35) 0%, rgba(15,23,42,0.72) 100%), url('" . $art['image'] . "') center/cover no-repeat;" : 'background: ' . $art['gradient'] . ';' }}">
                    <div class="d-flex align-items-center justify-content-between">
                      <span class="badge bg-white text-dark fw-bold rounded-pill" style="font-size: 10.5px;">
                        {{ $art['category_name'] }}
                      </span>
                      <span class="badge bg-black bg-opacity-25 text-white" style="font-size: 10.5px;">
                        {{ $art['read_time'] }}
                      </span>
                    </div>
                    <div class="d-flex align-items-center justify-content-end">
                      <span class="badge bg-white bg-opacity-25 text-white fs-10 fw-semibold">{{ $art['badge'] }}</span>
                    </div>
                  </div>

                  {{-- Nội dung tóm tắt --}}
                  <div class="handbook-card-body">
                    <div>
                      <a href="{{ route('career.handbook.detail', $art['slug']) }}" class="handbook-card-title" title="{{ $art['title'] }}">
                        {{ $art['title'] }}
                      </a>
                      <p class="handbook-card-summary">
                        {{ $art['summary'] }}
                      </p>
                    </div>

                    <div class="handbook-card-meta">
                      <span>{{ $art['published_at'] }}</span>
                      <a href="{{ route('career.handbook.detail', $art['slug']) }}" class="text-success fw-bold text-decoration-none fs-11">
                        Xem chi tiết &rarr;
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        @else
          {{-- Trạng thái không tìm thấy bài viết --}}
          <div class="text-center py-5 bg-white rounded-3 border">
            <i class="fa fa-search text-muted mb-3" style="font-size: 42px;"></i>
            <h5 class="fw-bold text-dark">Chưa có bài viết phù hợp</h5>
            <p class="text-muted fs-12 mb-3">Rất tiếc, không tìm thấy bài viết nào theo bộ lọc hoặc từ khóa bạn vừa nhập.</p>
            <a href="{{ route('career.handbook') }}" class="btn btn-outline-success rounded-pill px-3 py-1.5 fs-12">
              Xem tất cả bài viết cẩm nang
            </a>
          </div>
        @endif

      </div>

      {{-- Cột Widget bên phải (Sidebar) --}}
      <div class="col-lg-4 col-12">

        {{-- Widget 1: Tạo CV Online bằng AI --}}
        <div class="handbook-widget" style="background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%); border-color: #bbf7d0;">
          <h6 class="fw-bold text-success mb-2 fs-13">CV Builder AI</h6>
          <p class="fs-12 text-secondary mb-3" style="line-height: 1.5;">
            Áp dụng ngay các bí quyết trong cẩm nang để tạo mẫu CV chuẩn mực, tối ưu hóa điểm ATS và gây ấn tượng mạnh với NTD.
          </p>
          <a href="{{ route('cv.templates') }}" class="btn btn-success w-100 rounded-pill fs-12 fw-bold shadow-sm">
            Tạo CV chuẩn ATS miễn phí
          </a>
        </div>

        {{-- Widget 2: Khám phá việc làm hot --}}
        <div class="handbook-widget">
          <div class="handbook-widget-title">
            Việc làm tuyển dụng mới nhất
          </div>
          <p class="fs-12 text-muted mb-3">
            Hơn 10.000+ vị trí việc làm hấp dẫn từ các doanh nghiệp hàng đầu đang chờ đón bạn.
          </p>
          <a href="{{ route('jobs') }}" class="btn btn-outline-dark w-100 rounded-pill fs-12 fw-semibold">
            Tìm kiếm việc làm ngay &rarr;
          </a>
        </div>

        {{-- Widget 3: Chủ đề xem nhiều nhất --}}
        <div class="handbook-widget">
          <div class="handbook-widget-title">
            Chủ đề được quan tâm
          </div>
          <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('career.handbook', ['keyword' => 'CV']) }}" class="badge bg-light text-secondary border px-2 py-1 text-decoration-none fs-11"># Mẫu CV ATS</a>
            <a href="{{ route('career.handbook', ['keyword' => 'phỏng vấn']) }}" class="badge bg-light text-secondary border px-2 py-1 text-decoration-none fs-11"># Câu hỏi phỏng vấn</a>
            <a href="{{ route('career.handbook', ['keyword' => 'lương']) }}" class="badge bg-light text-secondary border px-2 py-1 text-decoration-none fs-11"># Lương GROSS - NET</a>
            <a href="{{ route('career.handbook', ['keyword' => 'sinh viên']) }}" class="badge bg-light text-secondary border px-2 py-1 text-decoration-none fs-11"># Thực tập sinh Fresher</a>
            <a href="{{ route('career.handbook', ['keyword' => 'AI']) }}" class="badge bg-light text-secondary border px-2 py-1 text-decoration-none fs-11"># Xu hướng việc làm AI</a>
            <a href="{{ route('career.handbook', ['keyword' => 'Offer']) }}" class="badge bg-light text-secondary border px-2 py-1 text-decoration-none fs-11"># Đàm phán Offer</a>
          </div>
        </div>

      </div>

    </div>
  </div>
</section>
</div>
@endsection
