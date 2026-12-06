@extends('front.layouts.app')

@section('main')
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700;800;900&family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=Montserrat:wght@400;500;600;700;800&family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">

  @include('front.cv.partials.cv_styles')

  <style>
    .cv-preview-toolbar {
      font-family: 'Lexend', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }
    .cv-preview-toolbar span { font-size: inherit !important; }
    .cv-preview-toolbar .btn {
      font-family: inherit !important;
      font-size: 13px !important;
      font-weight: 600 !important;
      height: 34px !important;
      padding: 0 13px !important;
      border-radius: 8px !important;
      line-height: 1 !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      gap: 6px;
      white-space: nowrap;
    }
    .cv-preview-toolbar .btn i {
      font-size: 12.5px !important;
      margin: 0 !important;
    }
    .cv-sheet-wrapper {
      background: #475569;
      padding: 28px 16px 48px;
      display: flex;
      justify-content: center;
      overflow-x: auto;
    }
  </style>

  @php
    $isOwner = Auth::check() && Auth::id() === $resume->user_id;
    $allTemplates = \App\Http\Controllers\user\CvBuilderController::getTemplatesList();
    $tplName = $allTemplates[$resume->template ?? 'emerald_startup']['name'] ?? 'TopWork Chuẩn';
  @endphp

  <div class="cv-preview-toolbar py-2.5 bg-white border-bottom shadow-sm">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 py-1">
      <div class="d-flex align-items-center gap-2">
        @if($isOwner)
          <a href="{{ route('cv.myResumes') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fa fa-arrow-left me-1"></i> CV của tôi
          </a>
        @else
          <a href="javascript:history.back()" class="btn btn-outline-secondary btn-sm">
            <i class="fa fa-arrow-left me-1"></i> Quay lại
          </a>
        @endif
        <div>
          <h6 class="mb-0 fw-bold text-dark" style="font-size: 14.5px; padding: 0;">{{ $resume->title ?: ('CV ' . $resume->fullname) }}</h6>
          <div class="text-muted" style="font-size: 11.5px;">Mẫu: {{ $tplName }}</div>
        </div>
      </div>

      <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn btn-light border btn-sm fw-semibold" onclick="copyShareLink('{{ route('cv.preview', $resume->id) }}')">
          <i class="fa fa-share-alt me-1 text-primary"></i> Chia sẻ link
        </button>
        @if($isOwner)
          <a href="{{ route('cv.builder', ['id' => $resume->id]) }}" class="btn btn-outline-success btn-sm fw-semibold">
            <i class="fa fa-pencil me-1"></i> Chỉnh sửa CV
          </a>
        @endif
        <a href="{{ route('cv.print', ['id' => $resume->id, 'print' => 1]) }}" target="_blank" class="btn btn-success btn-sm fw-semibold" style="background:#00b14f; border-color:#00b14f;">
          <i class="fa fa-download me-1"></i> Tải PDF / In A4
        </a>
      </div>
    </div>
  </div>

  <div class="cv-sheet-wrapper">
    @include('front.cv.partials.cv_sheet', ['resume' => $resume])
  </div>

  <script>
    function copyShareLink(url) {
      if (navigator.clipboard) {
        navigator.clipboard.writeText(url).then(() => {
          if (typeof toastr !== 'undefined') toastr.success('Đã sao chép đường dẫn CV Online!');
          else alert('Đã sao chép link: ' + url);
        });
      } else {
        prompt('Sao chép đường dẫn CV Online:', url);
      }
    }
  </script>
@endsection
