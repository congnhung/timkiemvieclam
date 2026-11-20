@extends('front.layouts.app')

@section('main')
  <style>
    .my-cv-wrap span { font-size: inherit; }

    /* CV Card styling */
    .my-cv-card {
      background: #fff;
      border: 1px solid #e2e8f0;
      border-radius: 12px;
      overflow: hidden;
      transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
      display: flex;
      flex-direction: column;
      height: 100%;
      box-shadow: 0 1px 3px rgba(0,0,0,0.04);
    }
    .my-cv-card:hover {
      transform: translateY(-4px);
      border-color: #00b14f;
      box-shadow: 0 12px 24px -6px rgba(0, 177, 79, 0.18), 0 4px 6px -2px rgba(0,0,0,0.05);
    }

    /* Miniature CV Mockup Preview container */
    .my-cv-thumb-wrap {
      height: 220px;
      background: linear-gradient(180deg, #f8fafc 0%, #edf2f7 100%);
      position: relative;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 10px;
      border-bottom: 1px solid #e2e8f0;
    }

    /* Miniature Sheet */
    .my-cv-sheet {
      width: 146px;
      height: 206px;
      background: #fff;
      box-shadow: 0 4px 14px rgba(0,0,0,0.12);
      border-radius: 4px;
      overflow: hidden;
      position: relative;
      display: flex;
      transition: transform 0.25s ease;
    }
    .my-cv-card:hover .my-cv-sheet {
      transform: scale(1.04);
    }

    /* Hover Overlay with Action Buttons */
    .my-cv-thumb-overlay {
      position: absolute;
      inset: 0;
      background: rgba(15, 23, 42, 0.68);
      backdrop-filter: blur(2px);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 9px;
      opacity: 0;
      transition: opacity 0.22s ease-in-out;
      z-index: 5;
    }
    .my-cv-card:hover .my-cv-thumb-overlay {
      opacity: 1;
    }
    .my-cv-overlay-btn {
      min-width: 110px;
      padding: 6px 14px;
      font-size: 12px;
      font-weight: 600;
      border-radius: 20px;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      transition: all 0.15s ease;
    }
    .my-cv-overlay-btn:hover {
      transform: translateY(-1px);
    }

    /* Micro elements inside miniature CV */
    .cvt-ms-sidebar {
      width: 35%;
      background: var(--mc-bg, #00b14f);
      padding: 7px 5px;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 4px;
    }
    .cvt-ms-avatar {
      width: 22px;
      height: 22px;
      border-radius: 50%;
      background: rgba(255,255,255,0.3);
      border: 1.5px solid #fff;
      margin-bottom: 2px;
      object-fit: cover;
    }
    .cvt-ms-line-w {
      height: 3px;
      border-radius: 2px;
      background: rgba(255,255,255,0.45);
      width: 80%;
      margin-bottom: 2px;
    }
    .cvt-ms-line-accent {
      height: 3px;
      border-radius: 2px;
      background: var(--mc-accent, #4ade80);
      width: 60%;
      margin-bottom: 3px;
    }
    .cvt-ms-main {
      width: 65%;
      padding: 7px;
      display: flex;
      flex-direction: column;
      gap: 3px;
    }
    .cvt-ms-title {
      height: 5px;
      width: 75%;
      background: var(--mc-bg, #00b14f);
      border-radius: 2px;
      margin-bottom: 1px;
    }
    .cvt-ms-subtitle {
      height: 3px;
      width: 50%;
      background: #94a3b8;
      border-radius: 2px;
      margin-bottom: 4px;
    }
    .cvt-ms-block {
      display: flex;
      flex-direction: column;
      gap: 2px;
      margin-bottom: 3px;
    }
    .cvt-ms-line-dark {
      height: 3px;
      background: #cbd5e1;
      border-radius: 2px;
    }
    .cvt-ms-top-wrap {
      width: 100%;
      display: flex;
      flex-direction: column;
    }
    .cvt-ms-header {
      height: 38px;
      background: var(--mc-bg, #0d9488);
      padding: 5px 7px;
      display: flex;
      align-items: center;
      gap: 6px;
    }
    .cvt-ms-header-avatar {
      width: 22px;
      height: 22px;
      border-radius: 50%;
      background: #fff;
      border: 1.5px solid #fff;
      object-fit: cover;
    }
    .cvt-ms-body {
      padding: 7px;
      display: flex;
      gap: 6px;
      flex: 1;
    }

    /* Bottom action buttons */
    .my-cv-btn-view {
      border: 1px solid #cbd5e1 !important;
      color: #334155 !important;
      background: #f8fafc !important;
      transition: all 0.15s ease;
    }
    .my-cv-btn-view:hover {
      background: #00b14f !important;
      color: #ffffff !important;
      border-color: #00b14f !important;
    }
    .my-cv-btn-view:hover i {
      color: #ffffff !important;
    }
  </style>

  <section class="section-5 bg-2 py-5 my-cv-wrap">
    <div class="container">
      <div class="row">
        <div class="col-lg-3">
          @include('front.account.sidebar')
        </div>

        <div class="col-lg-9">
          <div class="card border-0 shadow-sm mb-4 p-3 p-md-4" style="border-radius: 12px;">
            <div class="d-flex flex-wrap justify-content-between align-items-center pb-3 border-bottom mb-3 gap-2">
              <div>
                <h5 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2" style="font-size: 16.5px; padding:0;">
                  <i class="fa fa-file-text-o text-success"></i> CV đã tạo của tôi
                </h5>
                <p class="text-muted mb-0" style="font-size: 12.5px;">Quản lý, xem trước, chỉnh sửa, nhân bản hoặc tải PDF các mẫu CV chuyên nghiệp trên TopWork</p>
              </div>
              <div class="d-flex gap-2">
                <a href="{{ route('cv.templates') }}" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-semibold" style="font-size: 12px;">
                  <i class="fa fa-th-large me-1"></i> Kho 18 mẫu CV
                </a>
                <a href="{{ route('cv.builder') }}" class="btn btn-success btn-sm rounded-pill px-3 fw-semibold" style="font-size: 12px; background: #00b14f; border-color: #00b14f;">
                  <i class="fa fa-plus me-1"></i> Tạo CV mới
                </a>
              </div>
            </div>

            @php
              $tplMap = $allTemplates ?? \App\Http\Controllers\user\CvBuilderController::getTemplatesList();
            @endphp

            @if ($resumes->isNotEmpty())
              <div class="row g-3">
                @foreach ($resumes as $resume)
                  @php
                    $tplInfo = $tplMap[$resume->template ?? 'emerald_startup'] ?? null;
                    $tplLabel = $tplInfo['name'] ?? 'TopWork Chuẩn';
                    $tplKey = $resume->template ?? 'emerald_startup';
                    $layout = $tplInfo['layout'] ?? 'sidebar_left';
                    $themeColor = $resume->theme_color ?: ($tplInfo['primary_color'] ?? '#00b14f');
                    $accentColor = $tplInfo['accent_color'] ?? '#4ade80';

                    $avatarSrc = $resume->avatar
                      ? (\Illuminate\Support\Str::startsWith($resume->avatar, 'http')
                          ? $resume->avatar
                          : asset('assets/user/cv_avatars/' . $resume->avatar))
                      : (Auth::check() && Auth::user()->image 
                          ? asset('assets/user/profile_picture/thumb/' . Auth::user()->image) 
                          : asset('assets/user/images/avatar7.png'));
                  @endphp
                  <div class="col-md-6 col-12">
                    <div class="my-cv-card">
                      {{-- 1. CV Thumbnail / Miniature Preview with Hover Overlay --}}
                      <div class="my-cv-thumb-wrap">
                        {{-- Top Badge --}}
                        <div style="position: absolute; top: 8px; left: 10px; z-index: 2;">
                          <span class="badge rounded-pill fw-semibold shadow-sm" style="background-color: {{ $themeColor }}; color: #ffffff; font-size: 10.5px; padding: 4px 10px;">
                            {{ $tplLabel }}
                          </span>
                        </div>
                        <div style="position: absolute; top: 8px; right: 10px; z-index: 2;">
                          <span class="badge bg-white text-muted border shadow-sm" style="font-size: 10px; font-weight: 500;">
                            {{ \Carbon\Carbon::parse($resume->updated_at)->diffForHumans() }}
                          </span>
                        </div>

                        {{-- Miniature CV Sheet Preview --}}
                        <div class="my-cv-sheet" style="--mc-bg: {{ $themeColor }}; --mc-accent: {{ $accentColor }};">
                          @if($layout === 'sidebar_left')
                            <div class="cvt-ms-sidebar">
                              <img src="{{ $avatarSrc }}" class="cvt-ms-avatar" alt="Avatar" onerror="this.src='{{ asset('assets/user/images/avatar7.png') }}'">
                              <div class="cvt-ms-line-w"></div>
                              <div class="cvt-ms-line-accent"></div>
                              <div class="cvt-ms-line-w" style="width: 90%;"></div>
                              <div class="cvt-ms-line-w" style="width: 70%;"></div>
                              <div class="cvt-ms-line-w" style="width: 85%; margin-top: 5px;"></div>
                              <div class="cvt-ms-line-accent" style="width: 75%;"></div>
                            </div>
                            <div class="cvt-ms-main">
                              <div class="cvt-ms-title"></div>
                              <div class="cvt-ms-subtitle"></div>
                              <div class="cvt-ms-block">
                                <div class="cvt-ms-line-dark" style="width: 95%;"></div>
                                <div class="cvt-ms-line-dark" style="width: 85%;"></div>
                                <div class="cvt-ms-line-dark" style="width: 90%;"></div>
                              </div>
                              <div class="cvt-ms-block" style="margin-top: 3px;">
                                <div class="cvt-ms-line-dark" style="width: 90%;"></div>
                                <div class="cvt-ms-line-dark" style="width: 75%;"></div>
                              </div>
                            </div>

                          @elseif($layout === 'sidebar_right')
                            <div class="cvt-ms-main">
                              <div class="cvt-ms-title"></div>
                              <div class="cvt-ms-subtitle"></div>
                              <div class="cvt-ms-block">
                                <div class="cvt-ms-line-dark" style="width: 95%;"></div>
                                <div class="cvt-ms-line-dark" style="width: 82%;"></div>
                                <div class="cvt-ms-line-dark" style="width: 88%;"></div>
                              </div>
                              <div class="cvt-ms-block" style="margin-top: 3px;">
                                <div class="cvt-ms-line-dark" style="width: 92%;"></div>
                                <div class="cvt-ms-line-dark" style="width: 70%;"></div>
                              </div>
                            </div>
                            <div class="cvt-ms-sidebar">
                              <img src="{{ $avatarSrc }}" class="cvt-ms-avatar" alt="Avatar" onerror="this.src='{{ asset('assets/user/images/avatar7.png') }}'">
                              <div class="cvt-ms-line-w"></div>
                              <div class="cvt-ms-line-accent"></div>
                              <div class="cvt-ms-line-w" style="width: 85%;"></div>
                              <div class="cvt-ms-line-w" style="width: 70%;"></div>
                            </div>

                          @elseif($layout === 'header_banner')
                            <div class="cvt-ms-top-wrap">
                              <div class="cvt-ms-header">
                                <img src="{{ $avatarSrc }}" class="cvt-ms-header-avatar" alt="Avatar" onerror="this.src='{{ asset('assets/user/images/avatar7.png') }}'">
                                <div style="flex:1;">
                                  <div style="height:5px; background:#fff; width:65%; border-radius:2px; margin-bottom:2px;"></div>
                                  <div style="height:3px; background:rgba(255,255,255,0.7); width:45%; border-radius:2px;"></div>
                                </div>
                              </div>
                              <div class="cvt-ms-body">
                                <div style="width: 38%; display:flex; flex-direction:column; gap:3px;">
                                  <div style="height:3px; background:{{ $themeColor }}; width:65%; border-radius:2px;"></div>
                                  <div class="cvt-ms-line-dark" style="width: 90%;"></div>
                                  <div class="cvt-ms-line-dark" style="width: 75%;"></div>
                                </div>
                                <div style="width: 62%; display:flex; flex-direction:column; gap:3px;">
                                  <div style="height:3px; background:{{ $themeColor }}; width:60%; border-radius:2px;"></div>
                                  <div class="cvt-ms-line-dark" style="width: 95%;"></div>
                                  <div class="cvt-ms-line-dark" style="width: 85%;"></div>
                                </div>
                              </div>
                            </div>

                          @elseif($layout === 'header_split')
                            <div class="cvt-ms-top-wrap">
                              <div style="padding: 6px 8px; border-bottom: 2px solid {{ $themeColor }}; background:#fff; display:flex; justify-content:space-between; align-items:center;">
                                <div>
                                  <div style="height:5px; background:{{ $themeColor }}; width:50px; border-radius:2px; margin-bottom:2px;"></div>
                                  <div style="height:3px; background:#94a3b8; width:35px; border-radius:2px;"></div>
                                </div>
                                <img src="{{ $avatarSrc }}" style="width: 20px; height: 20px; border-radius: 5px; object-fit: cover; border: 1px solid {{ $accentColor }};" alt="Avatar" onerror="this.src='{{ asset('assets/user/images/avatar7.png') }}'">
                              </div>
                              <div style="padding: 7px; display:flex; gap:6px; flex:1;">
                                <div style="width:60%; display:flex; flex-direction:column; gap:3px;">
                                  <div class="cvt-ms-line-dark" style="width: 95%;"></div>
                                  <div class="cvt-ms-line-dark" style="width: 85%;"></div>
                                  <div class="cvt-ms-line-dark" style="width: 90%;"></div>
                                </div>
                                <div style="width:40%; background:#f8fafc; padding:4px; border-radius:4px; display:flex; flex-direction:column; gap:3px;">
                                  <div class="cvt-ms-line-dark" style="width: 90%;"></div>
                                  <div class="cvt-ms-line-dark" style="width: 75%;"></div>
                                </div>
                              </div>
                            </div>

                          @elseif($layout === 'timeline_pro')
                            <div class="cvt-ms-top-wrap">
                              <div style="background:{{ $themeColor }}; border-bottom:2px solid {{ $accentColor }}; padding:6px; display:flex; align-items:center; gap:6px;">
                                <img src="{{ $avatarSrc }}" style="width:18px; height:18px; border-radius:50%; border:1.5px solid {{ $accentColor }}; object-fit:cover;" alt="Avatar" onerror="this.src='{{ asset('assets/user/images/avatar7.png') }}'">
                                <div style="flex:1;">
                                  <div style="height:4px; background:#fff; width:65%; border-radius:2px; margin-bottom:2px;"></div>
                                  <div style="height:3px; background:{{ $accentColor }}; width:40%; border-radius:2px;"></div>
                                </div>
                              </div>
                              <div style="display:flex; flex:1;">
                                <div style="width:65%; padding:6px; display:flex; flex-direction:column; gap:4px;">
                                  <div style="border-left:1.5px solid #cbd5e1; padding-left:5px; position:relative;">
                                    <div style="width:4px; height:4px; border-radius:50%; background:{{ $accentColor }}; position:absolute; left:-3px; top:0;"></div>
                                    <div class="cvt-ms-line-dark" style="width:90%; margin-bottom:2px;"></div>
                                    <div class="cvt-ms-line-dark" style="width:75%;"></div>
                                  </div>
                                </div>
                                <div style="width:35%; background:#f8fafc; border-left:1px solid #e2e8f0; padding:5px; display:flex; flex-direction:column; gap:3px;">
                                  <div class="cvt-ms-line-dark" style="width:85%;"></div>
                                  <div class="cvt-ms-line-dark" style="width:70%;"></div>
                                </div>
                              </div>
                            </div>

                          @else
                            {{-- Single column / Modern / ATS Standard --}}
                            <div style="padding: 8px; width:100%; display:flex; flex-direction:column; gap:4px;">
                              <div style="text-align:center; margin-bottom:3px; border-bottom:1.5px solid {{ $themeColor }}; padding-bottom:3px;">
                                <div style="height:5px; background:{{ $themeColor }}; width:60%; margin:0 auto 2px; border-radius:2px;"></div>
                                <div style="height:3px; background:#64748b; width:40%; margin:0 auto; border-radius:2px;"></div>
                              </div>
                              <div class="cvt-ms-line-dark" style="width: 98%;"></div>
                              <div class="cvt-ms-line-dark" style="width: 92%;"></div>
                              <div class="cvt-ms-line-dark" style="width: 88%;"></div>
                              <div style="height:1px; background:#e2e8f0; margin: 2px 0;"></div>
                              <div class="cvt-ms-line-dark" style="width: 95%;"></div>
                              <div class="cvt-ms-line-dark" style="width: 85%;"></div>
                            </div>
                          @endif
                        </div>

                        {{-- Hover Overlay with Prominent Action Buttons --}}
                        <div class="my-cv-thumb-overlay">
                          <a href="{{ route('cv.preview', $resume->id) }}" target="_blank" class="my-cv-overlay-btn bg-white text-dark shadow-sm">
                            <i class="fa fa-eye text-success"></i> Xem CV
                          </a>
                          <a href="{{ route('cv.builder', ['id' => $resume->id]) }}" class="my-cv-overlay-btn text-white shadow-sm" style="background: #00b14f; border: 1px solid #009643;">
                            <i class="fa fa-pencil"></i> Chỉnh sửa
                          </a>
                          <a href="{{ route('cv.print', ['id' => $resume->id, 'print' => 1]) }}" target="_blank" class="my-cv-overlay-btn bg-dark text-white shadow-sm" style="opacity: 0.9;">
                            <i class="fa fa-download text-warning"></i> Tải PDF
                          </a>
                        </div>
                      </div>

                      {{-- 2. Card Body with Metadata & Bottom Quick Actions --}}
                      <div class="card-body p-3 d-flex flex-column justify-content-between flex-grow-1">
                        <div>
                          <h6 class="fw-bold mb-1 text-truncate" title="{{ $resume->title }}" style="font-size: 14.5px; color: #0f172a; padding:0;">
                            {{ $resume->title }}
                          </h6>

                          <p class="text-muted mb-2 text-truncate" style="font-size: 12.2px;">
                            <i class="fa fa-user text-secondary me-1" style="font-size: 11px;"></i>{{ $resume->fullname }}
                            @if ($resume->candidate_title)
                              — <span class="fw-semibold text-dark">{{ $resume->candidate_title }}</span>
                            @endif
                          </p>

                          @if(!empty($resume->objective))
                            <p class="text-muted mb-2" style="font-size: 11.5px; line-height:1.45; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
                              {{ $resume->objective }}
                            </p>
                          @endif

                          <div class="text-muted mb-3 d-flex flex-wrap gap-2" style="font-size: 11.5px;">
                            @if($resume->email)
                              <span class="d-inline-flex align-items-center gap-1"><i class="fa fa-envelope-o text-secondary"></i> {{ $resume->email }}</span>
                            @endif
                            @if($resume->phone)
                              <span class="d-inline-flex align-items-center gap-1"><i class="fa fa-phone text-secondary"></i> {{ $resume->phone }}</span>
                            @endif
                          </div>
                        </div>

                        {{-- Action Buttons bar --}}
                        <div class="d-flex flex-wrap gap-1.5 pt-2 border-top" style="gap: 6px;">
                          <a href="{{ route('cv.builder', ['id' => $resume->id]) }}" class="btn btn-sm btn-outline-success flex-grow-1 fw-semibold" style="font-size: 11.8px; padding: 5px 8px; border-radius: 6px;">
                            <i class="fa fa-pencil"></i> Sửa
                          </a>

                          <a href="{{ route('cv.preview', $resume->id) }}" target="_blank" class="btn btn-sm flex-grow-1 fw-semibold my-cv-btn-view" style="font-size: 11.8px; padding: 5px 8px; border-radius: 6px;">
                            <i class="fa fa-eye text-primary"></i> Xem
                          </a>

                          <a href="{{ route('cv.print', ['id' => $resume->id, 'print' => 1]) }}" target="_blank" class="btn btn-sm btn-success flex-grow-1 fw-semibold" style="font-size: 11.8px; padding: 5px 8px; border-radius: 6px; background:#00b14f; border-color:#00b14f;">
                            <i class="fa fa-download"></i> PDF
                          </a>

                          <form action="{{ route('cv.duplicate', $resume->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-light border" title="Nhân bản CV này" style="font-size: 11.8px; padding: 5px 8px; border-radius: 6px;">
                              <i class="fa fa-clone text-primary"></i>
                            </button>
                          </form>

                          <form action="{{ route('cv.delete', $resume->id) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Bạn có chắc chắn muốn xóa bản CV này?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa CV" style="font-size: 11.8px; padding: 5px 8px; border-radius: 6px;">
                              <i class="fa fa-trash"></i>
                            </button>
                          </form>
                        </div>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>

              <div class="mt-4 d-flex justify-content-center">
                {{ $resumes->links() }}
              </div>
            @else
              <div class="text-center py-5">
                <div class="mb-3">
                  <i class="fa fa-file-text-o text-muted" style="font-size: 54px; opacity: 0.3;"></i>
                </div>
                <h5 class="fw-bold text-dark mb-2">Bạn chưa tạo bản CV nào</h5>
                <p class="text-muted mx-auto mb-4" style="max-width: 440px; font-size: 13px;">
                  Sử dụng công cụ TopWork CV Builder với 18 mẫu CV theo 8 bố cục đa dạng, đổi màu tự do, hỗ trợ song ngữ Việt - Anh và tải PDF chuẩn A4 miễn phí.
                </p>
                <a href="{{ route('cv.templates') }}" class="btn btn-success rounded-pill px-4 py-2 fw-semibold" style="background:#00b14f; border-color:#00b14f; font-size:13px;">
                  <i class="fa fa-magic me-1"></i> Chọn mẫu CV ngay
                </a>
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
