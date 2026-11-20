@php
  $allTemplates = \App\Http\Controllers\user\CvBuilderController::getTemplatesList();
  $templateKey = $resume->template ?? 'emerald_startup';
  $tpl = $allTemplates[$templateKey] ?? $allTemplates['emerald_startup'];
  $themeColor = $resume->theme_color ?: ($tpl['primary_color'] ?? '#00b14f');
  $isOwner = Auth::check() && Auth::id() === $resume->user_id;
@endphp
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>{{ $resume->title ?? 'CV' }} — {{ $resume->fullname }}</title>
  <link rel="stylesheet" href="{{ asset('assets/user/css/font-awesome.css') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700;800;900&family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=Montserrat:wght@400;500;600;700;800&family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">

  @include('front.cv.partials.cv_styles')

  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Lexend', sans-serif;
      background: #475569;
      color: #1e293b;
    }
    .toolbar {
      background: #0f172a;
      color: #fff;
      padding: 11px 22px;
      display: flex;
      align-items: center;
      gap: 10px;
      position: sticky;
      top: 0;
      z-index: 100;
      box-shadow: 0 3px 10px rgba(0,0,0,0.25);
    }
    .toolbar h6 { margin: 0; font-size: 14px; font-weight: 700; flex: 1; color: #fff; }
    .tbtn {
      background: {{ $themeColor }};
      color: #fff;
      border: none;
      padding: 8px 16px;
      border-radius: 7px;
      font-weight: 600;
      font-size: 12.5px;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      text-decoration: none;
    }
    .tbtn:hover { opacity: 0.9; color: #fff; }
    .tbtn-sec { background: #334155; }
    .tbtn-sec:hover { background: #475569; }
    .sheet-wrap { padding: 28px 0; display: flex; justify-content: center; }

    @media print {
      .toolbar { display: none !important; }
      body { background: #fff !important; }
      .sheet-wrap { padding: 0 !important; }
      .cv-a4 {
        box-shadow: none !important;
        width: 210mm !important;
        min-height: 297mm !important;
      }
      @page { size: A4 portrait; margin: 0; }
    }
  </style>
</head>
<body>

<div class="toolbar">
  <h6><i class="fa fa-file-pdf-o me-2"></i>{{ $resume->fullname }} — {{ $resume->title ?? 'CV Chuyên Nghiệp' }}</h6>
  <button class="tbtn" onclick="window.print()"><i class="fa fa-print"></i> In / Lưu PDF</button>
  @if($isOwner)
    <a href="{{ route('cv.builder', ['id' => $resume->id]) }}" class="tbtn tbtn-sec"><i class="fa fa-edit"></i> Chỉnh sửa</a>
    <a href="{{ route('cv.myResumes') }}" class="tbtn tbtn-sec"><i class="fa fa-folder-open-o"></i> CV của tôi</a>
  @endif
</div>

<div class="sheet-wrap">
  @include('front.cv.partials.cv_sheet', ['resume' => $resume])
</div>

<script>
  if (new URLSearchParams(location.search).get('print') === '1') {
    window.addEventListener('load', function() {
      setTimeout(function() { window.print(); }, 250);
    });
  }
</script>
</body>
</html>
