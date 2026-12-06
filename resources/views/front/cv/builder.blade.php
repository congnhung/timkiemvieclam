@extends('front.layouts.app')

@php
  $reqTpl = request()->get('template');
  $currentTemplateKey = ($reqTpl && isset($allTemplates[$reqTpl]))
      ? $reqTpl
      : ($resume->template ?? ($defaultData['template'] ?? 'emerald_startup'));
  if (!isset($allTemplates[$currentTemplateKey])) {
      $currentTemplateKey = 'emerald_startup';
  }
  $selectedTpl = $allTemplates[$currentTemplateKey];

  $chosenThemeColor = request()->has('template')
      ? ($selectedTpl['primary_color'] ?? '#00b14f')
      : ($resume->theme_color ?? ($selectedTpl['primary_color'] ?? '#00b14f'));

  $parsed = $resume ? $resume->parsedSections() : [
      'projects' => [],
      'activities' => [],
      'languages' => [],
      'references' => [],
      'meta' => ['lang' => 'vi', 'font' => '', 'hobby' => ''],
  ];

  $chosenFont = request()->has('template')
      ? ($selectedTpl['font'] ?? 'Lexend')
      : (!empty($parsed['meta']['font']) ? $parsed['meta']['font'] : ($selectedTpl['font'] ?? 'Lexend'));

  $cd = $resume ? [
    'id'               => $resume->id,
    'title'            => $resume->title ?: ('CV ' . $resume->fullname),
    'fullname'         => $resume->fullname,
    'candidate_title'  => $resume->candidate_title,
    'email'            => $resume->email,
    'phone'            => $resume->phone,
    'birthday'         => $resume->birthday,
    'gender'           => $resume->gender,
    'address'          => $resume->address,
    'website'          => $resume->website,
    'avatar'           => $resume->avatar
                           ? (\Illuminate\Support\Str::startsWith($resume->avatar, 'http')
                               ? $resume->avatar
                               : asset('assets/user/cv_avatars/' . $resume->avatar))
                           : asset('assets/user/images/avatar_silhouette.svg'),
    'theme_color'      => $chosenThemeColor,
    'template'         => $currentTemplateKey,
    'font'             => $chosenFont,
    'lang'             => $parsed['meta']['lang'] ?? 'vi',
    'hobby'            => $parsed['meta']['hobby'] ?? '',
    'show_qr'          => array_key_exists('show_qr', $parsed['meta']) ? (bool) $parsed['meta']['show_qr'] : true,
    'objective'        => $resume->objective ?? '',
    'experience'       => is_array($resume->experience_data) ? $resume->experience_data : [],
    'education'        => is_array($resume->education_data) ? $resume->education_data : [],
    'skills'           => is_array($resume->skills_data) ? $resume->skills_data : [],
    'projects'         => $parsed['projects'],
    'activities'       => $parsed['activities'],
    'languages'        => $parsed['languages'],
    'references'       => $parsed['references'],
    'certifications'   => is_array($resume->certifications_data) ? $resume->certifications_data : [],
  ] : array_merge($defaultData, [
    'id' => '',
    'template' => $currentTemplateKey,
    'theme_color' => $chosenThemeColor,
    'font' => $chosenFont,
    'lang' => 'vi',
    'hobby' => '',
    'show_qr' => true,
    'projects' => [],
    'activities' => [],
    'languages' => [],
    'references' => [],
    'certifications' => [],
  ]);
@endphp

@section('main')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700;800;900&family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=Montserrat:wght@400;500;600;700;800&family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">

@include('front.cv.partials.cv_styles')

<style>
/* ============================================================
   CV BUILDER WORKSPACE UI
   ============================================================ */
body { background: #f8fafc; font-family: 'Lexend', sans-serif !important; }
.cvb-topbar span, .cvb-layout span { font-size: inherit; }
.cvb-layout h3 { padding-bottom: 0; }

/* ---- Top bar ---- */
.cvb-topbar {
  position: sticky; top: 60px; z-index: 900;
  background: #ffffff;
  border-bottom: 1px solid #e2e8f0;
  padding: 8px 18px;
  display: flex; align-items: center; justify-content: space-between;
  flex-wrap: wrap; gap: 10px;
  box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
}
.cvb-back-btn {
  width: 34px; height: 34px; border-radius: 8px;
  border: 1px solid #e2e8f0; background: #fff; color: #334155;
  display: inline-flex; align-items: center; justify-content: center;
  text-decoration: none; transition: all 0.15s; flex-shrink: 0;
}
.cvb-back-btn:hover { background: #f1f5f9; color: #00b14f; border-color: #00b14f; }

.cvb-title-box {
  display: flex; align-items: center; gap: 6px;
  background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;
  padding: 4px 10px; min-width: 210px; max-width: 270px;
}
.cvb-title-box:focus-within { border-color: #00b14f; background: #fff; box-shadow: 0 0 0 3px rgba(0,177,79,0.1); }
.cvb-title-input {
  border: none; background: transparent; outline: none;
  font-size: 13px; font-weight: 700; color: #0f172a; width: 100%;
}

.cvb-controls { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
.cvb-ctrl-btn {
  display: inline-flex; align-items: center; gap: 6px;
  padding: 6px 12px; border-radius: 999px;
  border: 1px solid #e2e8f0; background: #fff;
  color: #1e293b; font-size: 12.5px; font-weight: 600;
  cursor: pointer; transition: all 0.15s;
}
.cvb-ctrl-btn:hover { border-color: #00b14f; color: #00b14f; }
.cvb-color-dot { width: 13px; height: 13px; border-radius: 50%; display: inline-block; border: 1.5px solid rgba(0,0,0,0.15); }

.cvb-color-menu { padding: 12px; width: 228px; border-radius: 12px; border: 1px solid #e2e8f0; }
.cvb-swatch-grid { display: grid; grid-template-columns: repeat(6, 1fr); gap: 8px; margin-bottom: 10px; }
.cvb-color-swatch {
  width: 26px; height: 26px; border-radius: 50%; cursor: pointer;
  border: 2px solid #fff; box-shadow: 0 0 0 1px #cbd5e1; transition: transform 0.15s;
}
.cvb-color-swatch:hover { transform: scale(1.14); }
.cvb-color-swatch.active { box-shadow: 0 0 0 2px #0f172a; transform: scale(1.12); }

.cvb-template-menu {
  max-height: 390px; overflow-y: auto; min-width: 295px;
  border-radius: 12px; padding: 6px; border: 1px solid #e2e8f0;
}
.cvb-template-option { border-radius: 8px; font-size: 12.5px; font-weight: 500; padding: 7px 10px; }
.cvb-template-option.active { background: #ecfdf5 !important; color: #00b14f !important; font-weight: 700; }

/* Language Switcher */
.cvb-lang-group {
  display: inline-flex; background: #f1f5f9; border-radius: 999px; padding: 2px; border: 1px solid #e2e8f0;
}
.cvb-lang-pill {
  border: none; background: transparent; color: #64748b;
  font-size: 11.5px; font-weight: 700; padding: 4px 10px; border-radius: 999px;
  cursor: pointer; transition: all 0.15s;
}
.cvb-lang-pill.active { background: #00b14f; color: #fff; box-shadow: 0 1px 3px rgba(0,177,79,0.25); }

.cvb-btn-save {
  padding: 6px 14px; border-radius: 999px; border: 1.5px solid #00b14f;
  background: #fff; color: #00b14f; font-size: 12.5px; font-weight: 700;
  display: inline-flex; align-items: center; gap: 5px; cursor: pointer; transition: all 0.15s;
}
.cvb-btn-save:hover { background: #ecfdf5; }

.cvb-btn-finish {
  padding: 6px 15px; border-radius: 999px; border: 1.5px solid #00b14f;
  background: #00b14f; color: #fff; font-size: 12.5px; font-weight: 700;
  display: inline-flex; align-items: center; gap: 5px; cursor: pointer; transition: all 0.15s;
}
.cvb-btn-finish:hover { background: #009643; border-color: #009643; }

/* ---- 2-Pane Split Layout ---- */
.cvb-layout {
  display: grid;
  grid-template-columns: 440px 1fr;
  min-height: calc(100vh - 116px);
}
@media (max-width: 1024px) {
  .cvb-layout { grid-template-columns: 1fr; }
}

/* Left Form Panel */
.cvb-panel {
  background: #ffffff;
  border-right: 1px solid #e2e8f0;
  padding: 20px 18px 80px;
  overflow-y: auto;
  height: calc(100vh - 116px);
}
@media (max-width: 1024px) {
  .cvb-panel { height: auto; border-right: none; border-bottom: 1px solid #e2e8f0; }
}
.cvb-panel::-webkit-scrollbar { width: 6px; }
.cvb-panel::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }

.cvb-main-section-title { font-size: 16px; font-weight: 800; color: #0f172a; margin-bottom: 14px; }
.cvb-add-section-block {
  border-top: 1px solid #f1f5f9;
  padding-top: 16px;
  margin-top: 16px;
}
.cvb-section-header-title {
  font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 10px;
  display: flex; justify-content: space-between; align-items: center;
}
.cvb-label { font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px; display: block; }
.cvb-input {
  width: 100%; border: 1px solid #cbd5e1; border-radius: 8px;
  padding: 7px 10px; font-size: 12.8px; color: #0f172a; background: #fff;
  transition: border-color 0.15s, box-shadow 0.15s;
}
.cvb-input:focus { outline: none; border-color: #00b14f; box-shadow: 0 0 0 3px rgba(0,177,79,0.1); }
.cvb-input::placeholder { color: #94a3b8; font-size: 12px; }

.cvb-avatar-sidebox { display: flex; flex-direction: column; align-items: center; gap: 8px; }
.cvb-avatar-img {
  width: 86px; height: 86px; border-radius: 50%; object-fit: cover;
  border: 2px solid #e2e8f0; background: #f8fafc;
}
.cvb-btn-upload {
  font-size: 11.5px; font-weight: 600; color: #334155;
  border: 1px solid #cbd5e1; border-radius: 7px; padding: 5px 8px;
  cursor: pointer; text-align: center; width: 100%; background: #f8fafc;
}
.cvb-btn-upload:hover { border-color: #00b14f; color: #00b14f; background: #ecfdf5; }

.cvb-entry-card {
  background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px;
  padding: 12px; margin-bottom: 10px; position: relative;
}
.cvb-del-btn {
  position: absolute; top: 8px; right: 8px;
  width: 24px; height: 24px; border-radius: 6px; border: none;
  background: #fee2e2; color: #dc2626; font-size: 11px;
  display: inline-flex; align-items: center; justify-content: center; cursor: pointer;
}
.cvb-del-btn:hover { background: #fecaca; }

.cvb-link-add {
  background: #f0fdf4; border: 1px dashed #86efac; color: #00b14f;
  font-size: 12.5px; font-weight: 700; padding: 7px 12px; border-radius: 8px;
  width: 100%; text-align: center; cursor: pointer; transition: all 0.15s;
}
.cvb-link-add:hover { background: #dcfce7; border-color: #00b14f; }

.cvb-sample-btn {
  font-size: 11.5px; font-weight: 600; color: #00b14f;
  background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 6px;
  padding: 3px 8px; cursor: pointer;
}

/* Right Preview Pane */
.cvb-preview-pane {
  background: #e2e8f0;
  overflow-y: auto; overflow-x: hidden;
  padding: 16px 16px 60px;
  display: flex; flex-direction: column; align-items: center;
  height: calc(100vh - 116px);
}
@media (max-width: 1024px) {
  .cvb-preview-pane { height: auto; min-height: 700px; }
}
.cvb-zoom-bar {
  display: flex; align-items: center; gap: 6px;
  background: #ffffff; padding: 4px 12px; border-radius: 999px;
  box-shadow: 0 2px 6px rgba(15,23,42,0.08); margin-bottom: 14px;
  border: 1px solid #cbd5e1;
}
.cvb-zoom-btn {
  background: none; border: none; color: #475569;
  font-size: 11.5px; font-weight: 600; padding: 3px 7px;
  border-radius: 4px; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;
}
.cvb-zoom-btn:hover { background: #ecfdf5; color: #00b14f; }
.cvb-zoom-level { font-size: 11.5px; font-weight: 700; color: #0f172a; min-width: 40px; text-align: center; }
.cv-a4-scale-container { display: flex; justify-content: center; align-items: flex-start; position: relative; }
</style>

<!-- TOP TOOLBAR -->
<div class="cvb-topbar">
  <div class="d-flex align-items-center gap-2">
    <a href="{{ route('cv.templates') }}" class="cvb-back-btn" title="Quay lại kho 18 mẫu CV">
      <i class="fa fa-arrow-left"></i>
    </a>
    <div class="cvb-title-box" title="Đặt tên bản CV để dễ quản lý khi ứng tuyển nhiều công ty">
      <i class="fa fa-pencil text-muted" style="font-size: 12px;"></i>
      <input type="text" id="cv_title" class="cvb-title-input" value="{{ $cd['title'] }}" placeholder="Tên bản CV (VD: CV Backend FPT)">
    </div>
  </div>

  <div class="cvb-controls">
    {{-- 1. Đổi màu (12 màu chuẩn + Custom Picker) --}}
    <div class="dropdown">
      <button class="cvb-ctrl-btn dropdown-toggle" type="button" id="dropdownColor" data-bs-toggle="dropdown" aria-expanded="false">
        <span class="cvb-color-dot" id="colorDot" style="background: {{ $cd['theme_color'] }};"></span>
        <span>Đổi màu</span>
      </button>
      <div class="dropdown-menu shadow cvb-color-menu" aria-labelledby="dropdownColor">
        @php
          $swatches = [
            '#00b14f' => 'TopWork Green',
            '#059669' => 'Emerald',
            '#0d9488' => 'Teal Mint',
            '#0369a1' => 'Ocean Blue',
            '#0f2942' => 'Modern Navy',
            '#3730a3' => 'Indigo',
            '#6d28d9' => 'Royal Purple',
            '#db2777' => 'Sakura Pink',
            '#be123c' => 'Ruby Red',
            '#881337' => 'Burgundy',
            '#ea580c' => 'Creative Coral',
            '#1e293b' => 'Executive Dark',
          ];
        @endphp
        <div class="cvb-swatch-grid">
          @foreach($swatches as $hex => $name)
            <span class="cvb-color-swatch {{ strtolower($cd['theme_color']) === strtolower($hex) ? 'active' : '' }}"
                  data-color="{{ $hex }}"
                  style="background: {{ $hex }};"
                  title="{{ $name }}"></span>
          @endforeach
        </div>
        <div class="d-flex align-items-center justify-content-between pt-2 border-top" style="font-size: 11.5px;">
          <span class="text-muted fw-semibold">Màu tùy chỉnh:</span>
          <input type="color" id="customColorPicker" value="{{ $cd['theme_color'] }}" style="width: 32px; height: 24px; border: none; background: none; cursor: pointer;">
        </div>
      </div>
    </div>

    {{-- 2. Phông chữ --}}
    <div class="dropdown">
      <button class="cvb-ctrl-btn dropdown-toggle" type="button" id="dropdownFont" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="fa fa-font"></i>
        <span id="currentFontName">{{ $cd['font'] }}</span>
      </button>
      <ul class="dropdown-menu shadow" style="border-radius: 10px; font-size: 12.5px;">
        @foreach(['Lexend' => 'Lexend (Hiện đại)', 'Be Vietnam Pro' => 'Be Vietnam Pro (Thanh lịch)', 'Roboto' => 'Roboto (Chuẩn mực)', 'Montserrat' => 'Montserrat (Năng động)', 'Georgia' => 'Georgia (Cổ điển)'] as $fKey => $fLabel)
          <li>
            <button type="button" class="dropdown-item py-1.5 font-opt {{ $cd['font'] === $fKey ? 'fw-bold text-success' : '' }}"
                    onclick="selectFont('{{ $fKey }}')">{{ $fLabel }}</button>
          </li>
        @endforeach
      </ul>
    </div>

    {{-- 3. Đổi mẫu CV (18 mẫu / 8 bố cục) --}}
    <div class="dropdown">
      <button class="cvb-ctrl-btn dropdown-toggle" type="button" id="dropdownTemplate" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="fa fa-th-large text-success"></i>
        <span id="currentTemplateName">{{ $selectedTpl['name'] }}</span>
      </button>
      <ul class="dropdown-menu shadow cvb-template-menu" aria-labelledby="dropdownTemplate">
        @foreach($allTemplates as $k => $tpl)
          <li>
            <button type="button" class="dropdown-item d-flex justify-content-between align-items-center cvb-template-option {{ $cd['template'] === $k ? 'active' : '' }}"
                    data-template="{{ $k }}"
                    onclick="selectTemplate('{{ $k }}')">
              <span>{{ $tpl['name'] }}</span>
              <span class="badge bg-light text-dark border" style="font-size: 9.5px;">{{ $tpl['tags'][1] ?? $tpl['badge'] }}</span>
            </button>
          </li>
        @endforeach
      </ul>
    </div>

    {{-- 4. Chuyển đổi ngôn ngữ tiêu đề CV (VI / EN) --}}
    <div class="cvb-lang-group" title="Đổi ngôn ngữ tiêu đề các mục trong CV">
      <button type="button" class="cvb-lang-pill {{ $cd['lang'] === 'vi' ? 'active' : '' }}" id="langBtnVi" onclick="setCvLang('vi')">VI</button>
      <button type="button" class="cvb-lang-pill {{ $cd['lang'] === 'en' ? 'active' : '' }}" id="langBtnEn" onclick="setCvLang('en')">EN</button>
    </div>

    {{-- 4b. Bật / Tắt Mã QR trên CV PDF --}}
    <button type="button" id="btnToggleQr" class="cvb-ctrl-btn" onclick="toggleCvQr()" title="Gắn mã QR mở CV Online ở góc bản in PDF">
      <i class="fa fa-qrcode {{ !empty($cd['show_qr']) ? 'text-success' : 'text-muted' }}" id="qrIcon"></i>
      <span id="qrLabel">{{ !empty($cd['show_qr']) ? 'QR: Bật' : 'QR: Tắt' }}</span>
    </button>

    {{-- 4c. AI Viết nội dung CV tự động (Gemini AI thật) --}}
    <button type="button" id="btnAiWriteCv" class="cvb-ctrl-btn" onclick="openAiWriteCvModal()"
      style="background:#ecfdf5; color:#047857; border-color:#6ee7b7;" title="Nhờ AI tự động soạn toàn bộ nội dung CV theo vị trí ứng tuyển">
      <i class="fa fa-pencil"></i>
      <span>AI Viết CV</span>
    </button>

    {{-- 4d. AI Đánh giá & Gợi ý sửa CV --}}
    <button type="button" id="btnAiReview" class="cvb-ctrl-btn" onclick="runAiCvReview()"
      style="background:#0f172a; color:#4ade80; border-color:#0f172a;" title="Chấm điểm thang 100 & gợi ý tối ưu nội dung CV bằng AI">
      <i class="fa fa-magic"></i>
      <span>AI Đánh giá CV</span>
    </button>

    {{-- 5. Lưu CV & Xuất PDF --}}
    <button type="button" id="btnSaveCv" class="cvb-btn-save">
      <i class="fa fa-floppy-o"></i> Lưu CV
    </button>
    <button type="button" id="btnExportPdf" class="cvb-btn-finish">
      <i class="fa fa-print"></i> Lưu & Xuất PDF
    </button>
  </div>
</div>

<!-- MAIN 2-PANE BUILDER -->
<div class="cvb-layout">

  <!-- ========== LEFT FORM PANEL ========== -->
  <div class="cvb-panel">
    <input type="hidden" id="resume_id" value="{{ $cd['id'] }}">
    <input type="hidden" id="cv_theme_color" value="{{ $cd['theme_color'] }}">
    <input type="hidden" id="cv_template_key" value="{{ $cd['template'] }}">
    <input type="hidden" id="cv_font_family" value="{{ $cd['font'] }}">
    <input type="hidden" id="cv_lang" value="{{ $cd['lang'] }}">
    <input type="hidden" id="cv_show_qr" value="{{ !empty($cd['show_qr']) ? '1' : '0' }}">
    <input type="hidden" id="cv_avatar_url" value="{{ $cd['avatar'] }}">

    <!-- 1. THÔNG TIN CƠ BẢN -->
    <div>
      <h3 class="cvb-main-section-title">Thông tin cơ bản</h3>

      <div class="row g-3 mb-2.5">
        <div class="col-8">
          <div class="mb-2.5">
            <label class="cvb-label">Vị trí ứng tuyển <i class="fa fa-info-circle text-muted" title="Chức danh hiển thị dưới tên bạn"></i></label>
            <input type="text" class="cvb-input" id="f_candidate_title" value="{{ $cd['candidate_title'] }}"
                   placeholder="VD: Lập trình viên PHP / Nhân viên Kinh doanh">
          </div>
          <div>
            <label class="cvb-label">Họ và tên <span class="text-danger">*</span></label>
            <input type="text" class="cvb-input" id="f_fullname" value="{{ $cd['fullname'] }}" placeholder="Nhập họ và tên đầy đủ">
          </div>
        </div>

        <div class="col-4">
          <label class="cvb-label text-center">Ảnh hồ sơ</label>
          <div class="cvb-avatar-sidebox">
            <img src="{{ $cd['avatar'] }}" id="avatarPreview" alt="avatar" class="cvb-avatar-img">
            <label for="avatarFileInput" class="cvb-btn-upload">
              <i class="fa fa-camera"></i> Đổi ảnh
            </label>
            <input type="file" id="avatarFileInput" class="d-none" accept="image/*">
          </div>
        </div>
      </div>

      <div class="row g-2 mb-2.5 mt-1">
        <div class="col-6">
          <label class="cvb-label">Email <span class="text-danger">*</span></label>
          <input type="email" class="cvb-input" id="f_email" value="{{ $cd['email'] }}" placeholder="email@example.com">
        </div>
        <div class="col-6">
          <label class="cvb-label">Số điện thoại</label>
          <input type="tel" class="cvb-input" id="f_phone" value="{{ $cd['phone'] }}" placeholder="VD: 0912 345 678">
        </div>
      </div>

      <div class="row g-2 mb-2.5">
        <div class="col-6">
          <label class="cvb-label">Ngày sinh</label>
          <input type="text" class="cvb-input" id="f_birthday" value="{{ $cd['birthday'] }}" placeholder="VD: 15/08/2002">
        </div>
        <div class="col-6">
          <label class="cvb-label">Giới tính</label>
          <select class="cvb-input" id="f_gender">
            <option value="">-- Chọn --</option>
            <option value="Nam" {{ $cd['gender'] === 'Nam' ? 'selected' : '' }}>Nam</option>
            <option value="Nữ" {{ $cd['gender'] === 'Nữ' ? 'selected' : '' }}>Nữ</option>
            <option value="Khác" {{ $cd['gender'] === 'Khác' ? 'selected' : '' }}>Khác</option>
          </select>
        </div>
      </div>

      <div class="mb-2.5">
        <label class="cvb-label">Địa chỉ hiện tại</label>
        <input type="text" class="cvb-input" id="f_address" value="{{ $cd['address'] }}" placeholder="VD: Cầu Giấy, Hà Nội">
      </div>

      <div>
        <label class="cvb-label">Website / LinkedIn / GitHub / Portfolio</label>
        <input type="text" class="cvb-input" id="f_website" value="{{ $cd['website'] }}" placeholder="VD: github.com/congnhung hoặc linkedin.com/in/...">
      </div>
    </div>

    <!-- 2. MỤC TIÊU NGHỀ NGHIỆP (CÓ GỢI Ý MẪU NHANH) -->
    <div class="cvb-add-section-block">
      <div class="cvb-section-header-title">
        <span>Mục tiêu nghề nghiệp</span>
        <div class="dropdown">
          <button type="button" class="cvb-sample-btn dropdown-toggle" data-bs-toggle="dropdown">
            <i class="fa fa-lightbulb-o"></i> Chèn mẫu gợi ý
          </button>
          <ul class="dropdown-menu dropdown-menu-end shadow" style="font-size: 12px; border-radius: 10px;">
            <li><button type="button" class="dropdown-item" onclick="fillObjectiveSample('it')">💻 Ngành IT / Lập trình viên</button></li>
            <li><button type="button" class="dropdown-item" onclick="fillObjectiveSample('sales')">📈 Ngành Kinh doanh / Sales</button></li>
            <li><button type="button" class="dropdown-item" onclick="fillObjectiveSample('marketing')">📣 Ngành Marketing / Content</button></li>
            <li><button type="button" class="dropdown-item" onclick="fillObjectiveSample('accounting')">📊 Ngành Kế toán / Tài chính</button></li>
            <li><button type="button" class="dropdown-item" onclick="fillObjectiveSample('student')">🎓 Sinh viên mới ra trường / Thực tập</button></li>
          </ul>
        </div>
      </div>
      <textarea class="cvb-input" id="f_objective" rows="4" placeholder="Tóm tắt 2-4 câu về thế mạnh chuyên môn, số năm kinh nghiệm và định hướng đóng góp cho doanh nghiệp...">{{ $cd['objective'] }}</textarea>
    </div>

    <!-- 3. KINH NGHIỆM LÀM VIỆC -->
    <div class="cvb-add-section-block">
      <div class="cvb-section-header-title"><span>Kinh nghiệm làm việc</span></div>
      <div id="exp_list">
        @foreach ($cd['experience'] as $exp)
        <div class="cvb-entry-card" data-section="exp">
          <button type="button" class="cvb-del-btn" onclick="delCard(this)" title="Xóa"><i class="fa fa-times"></i></button>
          <div class="mb-2">
            <label class="cvb-label">Vị trí đảm nhiệm</label>
            <input class="cvb-input exp-position" value="{{ $exp['position'] ?? '' }}" placeholder="VD: Chuyên viên Kinh doanh / Backend Developer">
          </div>
          <div class="row g-2 mb-2">
            <div class="col-7">
              <label class="cvb-label">Tên công ty</label>
              <input class="cvb-input exp-company" value="{{ $exp['company'] ?? '' }}" placeholder="VD: Công ty Cổ phần FPT">
            </div>
            <div class="col-5">
              <label class="cvb-label">Thời gian</label>
              <input class="cvb-input exp-period" value="{{ $exp['period'] ?? '' }}" placeholder="06/2023 - Hiện tại">
            </div>
          </div>
          <div>
            <label class="cvb-label">Mô tả công việc & Thành tích</label>
            <textarea class="cvb-input exp-desc" rows="3" placeholder="- Phát triển tính năng...&#10;- Đạt 120% KPI doanh số quý...">{{ $exp['description'] ?? '' }}</textarea>
          </div>
        </div>
        @endforeach
      </div>
      <button type="button" class="cvb-link-add" onclick="addCard('exp')">
        <i class="fa fa-plus"></i> Thêm kinh nghiệm làm việc
      </button>
    </div>

    <!-- 4. TRÌNH ĐỘ HỌC VẤN -->
    <div class="cvb-add-section-block">
      <div class="cvb-section-header-title"><span>Trình độ học vấn</span></div>
      <div id="edu_list">
        @foreach ($cd['education'] as $edu)
        <div class="cvb-entry-card" data-section="edu">
          <button type="button" class="cvb-del-btn" onclick="delCard(this)" title="Xóa"><i class="fa fa-times"></i></button>
          <div class="mb-2">
            <label class="cvb-label">Trường / Cơ sở đào tạo</label>
            <input class="cvb-input edu-school" value="{{ $edu['school'] ?? '' }}" placeholder="VD: Trường Đại học Vinh">
          </div>
          <div class="row g-2 mb-2">
            <div class="col-7">
              <label class="cvb-label">Chuyên ngành</label>
              <input class="cvb-input edu-major" value="{{ $edu['major'] ?? '' }}" placeholder="VD: Công nghệ thông tin">
            </div>
            <div class="col-5">
              <label class="cvb-label">Niên khóa</label>
              <input class="cvb-input edu-period" value="{{ $edu['period'] ?? '' }}" placeholder="2021 - 2025">
            </div>
          </div>
          <div>
            <label class="cvb-label">Thành tích / GPA</label>
            <textarea class="cvb-input edu-desc" rows="2" placeholder="VD: GPA 3.4/4.0 - Sinh viên Giỏi">{{ $edu['description'] ?? '' }}</textarea>
          </div>
        </div>
        @endforeach
      </div>
      <button type="button" class="cvb-link-add" onclick="addCard('edu')">
        <i class="fa fa-plus"></i> Thêm học vấn
      </button>
    </div>

    <!-- 5. DỰ ÁN TIÊU BIỂU -->
    <div class="cvb-add-section-block">
      <div class="cvb-section-header-title"><span>Dự án tiêu biểu</span></div>
      <div id="proj_list">
        @foreach ($cd['projects'] as $pr)
        <div class="cvb-entry-card" data-section="proj">
          <button type="button" class="cvb-del-btn" onclick="delCard(this)" title="Xóa"><i class="fa fa-times"></i></button>
          <div class="mb-2">
            <label class="cvb-label">Tên dự án</label>
            <input class="cvb-input proj-name" value="{{ $pr['name'] ?? '' }}" placeholder="VD: Hệ thống Tuyển dụng trực tuyến TopWork">
          </div>
          <div class="row g-2 mb-2">
            <div class="col-7">
              <label class="cvb-label">Vai trò / Công nghệ</label>
              <input class="cvb-input proj-role" value="{{ $pr['role'] ?? '' }}" placeholder="VD: Fullstack Dev (Laravel, MySQL)">
            </div>
            <div class="col-5">
              <label class="cvb-label">Thời gian</label>
              <input class="cvb-input proj-period" value="{{ $pr['period'] ?? '' }}" placeholder="2025">
            </div>
          </div>
          <div>
            <label class="cvb-label">Mô tả dự án & Kết quả</label>
            <textarea class="cvb-input proj-desc" rows="2" placeholder="Mô tả chức năng chính, quy mô nhóm hoặc link demo...">{{ $pr['description'] ?? '' }}</textarea>
          </div>
        </div>
        @endforeach
      </div>
      <button type="button" class="cvb-link-add" onclick="addCard('proj')">
        <i class="fa fa-plus"></i> Thêm dự án tiêu biểu
      </button>
    </div>

    <!-- 6. KỸ NĂNG CHUYÊN MÔN -->
    <div class="cvb-add-section-block">
      <div class="cvb-section-header-title"><span>Kỹ năng chuyên môn</span></div>
      <div id="skill_list">
        @foreach ($cd['skills'] as $sk)
        @php $lvl = intval($sk['level'] ?? 80); @endphp
        <div class="d-flex align-items-center gap-2 mb-2 skill-row">
          <input class="cvb-input skill-name" value="{{ $sk['name'] ?? '' }}" placeholder="VD: PHP Laravel / Giao tiếp..." style="flex:1">
          <input type="range" class="skill-range" min="20" max="100" step="5" value="{{ $lvl }}" style="width: 76px;"
            oninput="this.nextElementSibling.textContent=this.value+'%'; renderPreview()">
          <span class="skill-pct fw-semibold text-muted" style="font-size:11.5px; width:34px;">{{ $lvl }}%</span>
          <button type="button" class="btn btn-sm btn-light border p-1" onclick="this.closest('.skill-row').remove(); renderPreview()">
            <i class="fa fa-times text-danger"></i>
          </button>
        </div>
        @endforeach
      </div>
      <button type="button" class="cvb-link-add" onclick="addSkill()">
        <i class="fa fa-plus"></i> Thêm kỹ năng
      </button>
    </div>

    <!-- 7. NGOẠI NGỮ -->
    <div class="cvb-add-section-block">
      <div class="cvb-section-header-title"><span>Ngoại ngữ</span></div>
      <div id="lang_list">
        @foreach ($cd['languages'] as $lg)
        <div class="d-flex align-items-center gap-2 mb-2 lang-row">
          <input class="cvb-input lang-name" value="{{ $lg['name'] ?? '' }}" placeholder="VD: Tiếng Anh" style="flex:1.1;">
          <input class="cvb-input lang-level" value="{{ $lg['level'] ?? '' }}" placeholder="VD: IELTS 7.0 / Khá" style="flex:1;">
          <button type="button" class="btn btn-sm btn-light border p-1" onclick="this.closest('.lang-row').remove(); renderPreview()">
            <i class="fa fa-times text-danger"></i>
          </button>
        </div>
        @endforeach
      </div>
      <button type="button" class="cvb-link-add" onclick="addLanguage()">
        <i class="fa fa-plus"></i> Thêm ngoại ngữ
      </button>
    </div>

    <!-- 8. CHỨNG CHỈ & GIẢI THƯỞNG -->
    <div class="cvb-add-section-block">
      <div class="cvb-section-header-title"><span>Chứng chỉ & Giải thưởng</span></div>
      <div id="cert_list">
        @foreach ($cd['certifications'] as $cr)
        <div class="cvb-entry-card" data-section="cert">
          <button type="button" class="cvb-del-btn" onclick="delCard(this)" title="Xóa"><i class="fa fa-times"></i></button>
          <div class="mb-2">
            <label class="cvb-label">Tên chứng chỉ / Giải thưởng</label>
            <input class="cvb-input cert-name" value="{{ $cr['name'] ?? '' }}" placeholder="VD: TOEIC 850 / Giải Nhì NCKH Sinh viên">
          </div>
          <div class="row g-2">
            <div class="col-7">
              <label class="cvb-label">Tổ chức cấp</label>
              <input class="cvb-input cert-org" value="{{ $cr['organization'] ?? '' }}" placeholder="VD: IIG Việt Nam">
            </div>
            <div class="col-5">
              <label class="cvb-label">Năm</label>
              <input class="cvb-input cert-year" value="{{ $cr['year'] ?? '' }}" placeholder="2024">
            </div>
          </div>
        </div>
        @endforeach
      </div>
      <button type="button" class="cvb-link-add" onclick="addCard('cert')">
        <i class="fa fa-plus"></i> Thêm chứng chỉ / giải thưởng
      </button>
    </div>

    <!-- 9. HOẠT ĐỘNG NGOẠI KHÓA -->
    <div class="cvb-add-section-block">
      <div class="cvb-section-header-title"><span>Hoạt động ngoại khóa</span></div>
      <div id="act_list">
        @foreach ($cd['activities'] as $act)
        <div class="cvb-entry-card" data-section="act">
          <button type="button" class="cvb-del-btn" onclick="delCard(this)" title="Xóa"><i class="fa fa-times"></i></button>
          <div class="mb-2">
            <label class="cvb-label">Tên CLB / Hoạt động tình nguyện</label>
            <input class="cvb-input act-name" value="{{ $act['name'] ?? '' }}" placeholder="VD: Trưởng ban Truyền thông CLB Tin học">
          </div>
          <div>
            <label class="cvb-label">Mô tả đóng góp</label>
            <textarea class="cvb-input act-desc" rows="2" placeholder="Tổ chức sự kiện cho 300 sinh viên...">{{ $act['description'] ?? '' }}</textarea>
          </div>
        </div>
        @endforeach
      </div>
      <button type="button" class="cvb-link-add" onclick="addCard('act')">
        <i class="fa fa-plus"></i> Thêm hoạt động
      </button>
    </div>

    <!-- 10. SỞ THÍCH CÁ NHÂN -->
    <div class="cvb-add-section-block">
      <div class="cvb-section-header-title"><span>Sở thích</span></div>
      <textarea class="cvb-input" id="f_hobby" rows="2" placeholder="VD: Đọc sách công nghệ, Chạy bộ, Chụp ảnh...">{{ $cd['hobby'] }}</textarea>
    </div>

    <!-- 11. NGƯỜI THAM CHIẾU -->
    <div class="cvb-add-section-block">
      <div class="cvb-section-header-title"><span>Người tham chiếu</span></div>
      <div id="ref_list">
        @foreach ($cd['references'] as $ref)
        <div class="d-flex align-items-center gap-2 mb-2 ref-row">
          <input class="cvb-input ref-name" value="{{ $ref['name'] ?? '' }}" placeholder="Họ tên & Chức vụ" style="flex:1.1;">
          <input class="cvb-input ref-info" value="{{ $ref['info'] ?? '' }}" placeholder="SĐT / Email liên hệ" style="flex:1;">
          <button type="button" class="btn btn-sm btn-light border p-1" onclick="this.closest('.ref-row').remove(); renderPreview()">
            <i class="fa fa-times text-danger"></i>
          </button>
        </div>
        @endforeach
      </div>
      <button type="button" class="cvb-link-add" onclick="addReference()">
        <i class="fa fa-plus"></i> Thêm người tham chiếu
      </button>
    </div>

  </div><!-- /cvb-panel -->

  <!-- ========== RIGHT LIVE PREVIEW ========== -->
  <div class="cvb-preview-pane" id="cvbPreviewPane">
    <div class="cvb-zoom-bar">
      <button type="button" class="cvb-zoom-btn" onclick="adjustZoom(-0.05)" title="Thu nhỏ"><i class="fa fa-minus"></i></button>
      <span class="cvb-zoom-level" id="zoomLevel">100%</span>
      <button type="button" class="cvb-zoom-btn" onclick="adjustZoom(0.05)" title="Phóng to"><i class="fa fa-plus"></i></button>
      <button type="button" class="cvb-zoom-btn" onclick="resetZoom()" title="Tự căn vừa màn hình"><i class="fa fa-arrows-alt"></i> Vừa màn hình</button>
    </div>

    <div class="cv-a4-scale-container" id="cvA4ScaleContainer">
      <div class="cv-a4 cv-layout-{{ $selectedTpl['layout'] ?? 'sidebar_left' }} cv-template-{{ $currentTemplateKey }}"
           id="cvA4"
           style="--cv-theme: {{ $cd['theme_color'] }}; --cv-sidebar-bg: {{ $cd['theme_color'] }}; font-family: '{{ $cd['font'] }}', sans-serif;">
      </div>
    </div>
  </div>

</div>

<style>
  #aiWriteCvModal,
  #aiCvReviewModal {
    font-family: 'Be Vietnam Pro', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
    font-size: 13.5px;
    line-height: 1.55;
  }
  #aiWriteCvModal span,
  #aiCvReviewModal span {
    font-size: inherit;
  }
  #aiWriteCvModal .form-label {
    font-size: 13px;
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 6px;
    display: block;
  }
  #aiWriteCvModal .ai-label-hint {
    font-size: 12px !important;
    font-weight: 400;
    color: #64748b;
  }
  #aiWriteCvModal .form-control,
  #aiWriteCvModal .form-select {
    font-size: 13.5px;
    line-height: 1.45;
    padding: 9px 12px;
    border-radius: 9px;
    border: 1px solid #cbd5e1;
    color: #0f172a;
  }
  #aiWriteCvModal textarea.form-control {
    min-height: 92px;
    line-height: 1.55;
    resize: vertical;
  }
  #aiWriteCvModal .btn,
  #aiCvReviewModal .btn {
    font-size: 13px !important;
    padding: 7px 16px !important;
    line-height: 1.35;
  }
</style>

{{-- MODAL AI VIẾT NỘI DUNG CV TỰ ĐỘNG --}}
<div class="modal fade" id="aiWriteCvModal" tabindex="-1" aria-hidden="true" style="z-index: 2100;">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
      <div class="modal-header border-0 text-white" style="background: linear-gradient(135deg, #065f46 0%, #00b14f 100%); padding: 16px 22px;">
        <div>
          <h5 class="modal-title fw-bold mb-1 text-white" style="font-size: 15.5px; line-height: 1.3;">
            <i class="fa fa-pencil me-2"></i>Trợ lý AI viết nội dung CV
          </h5>
          <div style="font-size: 12.5px; color: #dcfce7; line-height: 1.45;">Nhập vị trí muốn ứng tuyển — AI sẽ tự soạn khung CV chuẩn ATS để bạn chỉnh sửa lại</div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <div class="mb-3">
          <label class="form-label" for="aiGenPosition">Vị trí bạn muốn ứng tuyển <span class="text-danger">*</span></label>
          <input type="text" id="aiGenPosition" class="form-control"
            placeholder="VD: Lập trình viên PHP Laravel, Chuyên viên Kế toán, Nhân viên Kinh doanh...">
        </div>
        <div class="mb-3">
          <label class="form-label" for="aiGenLevel">Mức kinh nghiệm hiện tại</label>
          <select id="aiGenLevel" class="form-select">
            <option value="Thực tập sinh / Sinh viên năm cuối">Thực tập sinh / Sinh viên năm cuối</option>
            <option value="Mới ra trường (0 - 1 năm)" selected>Mới ra trường (0 - 1 năm)</option>
            <option value="1 - 3 năm kinh nghiệm">1 - 3 năm kinh nghiệm</option>
            <option value="Trên 3 năm kinh nghiệm / Senior">Trên 3 năm kinh nghiệm / Senior</option>
          </select>
        </div>
        <div class="mb-1">
          <label class="form-label" for="aiGenNotes">
            Thông tin thêm về bạn <span class="ai-label-hint">(tùy chọn — càng cụ thể AI viết càng sát)</span>
          </label>
          <textarea id="aiGenNotes" rows="3" class="form-control"
            placeholder="VD: Học CNTT Đại học Vinh, biết PHP Laravel, MySQL, từng làm đồ án website tuyển dụng, tiếng Anh đọc hiểu tài liệu tốt..."></textarea>
        </div>
        <div id="aiWriteCvStatus" class="d-none mt-3 p-2.5 rounded-3 fw-medium text-success" style="font-size: 12.5px; background: #f0fdf4; border: 1px solid #bbf7d0;">
          <i class="fa fa-spinner fa-spin me-1"></i> AI đang phân tích yêu cầu và soạn toàn bộ nội dung CV cho bạn (khoảng 3–6 giây)...
        </div>
      </div>
      <div class="modal-footer bg-light border-top py-3 px-4">
        <button type="button" class="btn btn-light border rounded-pill" data-bs-dismiss="modal">Đóng</button>
        <button type="button" id="btnSubmitAiWriteCv" class="btn text-white fw-semibold rounded-pill"
          style="background: #00b14f; border-color: #00b14f;" onclick="submitAiWriteCv()">
          <i class="fa fa-magic me-1"></i> Tạo nội dung CV bằng AI
        </button>
      </div>
    </div>
  </div>
</div>

{{-- MODAL AI CHẤM ĐIỂM & GỢI Ý SỬA CV --}}
<div class="modal fade" id="aiCvReviewModal" tabindex="-1" aria-hidden="true" style="z-index: 2100;">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
      <div class="modal-header border-0 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #065f46 100%); padding: 16px 22px;">
        <div>
          <h5 class="modal-title fw-bold mb-1 text-white" style="font-size: 15.5px; line-height: 1.3;">
            <i class="fa fa-magic me-2" style="color:#4ade80;"></i>Trợ lý AI — Đánh giá & Tối ưu CV chuẩn ATS
          </h5>
          <div style="font-size: 12.5px; color: #cbd5e1; line-height: 1.45;">Phân tích bố cục, số liệu KPI, từ khóa tuyển dụng và tự động viết lại Mục tiêu nghề nghiệp</div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4" id="aiReviewBody">
        <div class="text-center py-5">
          <div class="spinner-border text-success mb-3" role="status"></div>
          <div class="fw-semibold text-dark">AI đang đọc và chấm điểm CV của bạn...</div>
          <div class="text-muted small mt-1">Quá trình phân tích mất khoảng 2–4 giây</div>
        </div>
      </div>
      <div class="modal-footer bg-light border-top py-2.5 px-4">
        <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold" onclick="runAiCvReview()">
          <i class="fa fa-refresh me-1"></i> Chấm lại sau khi sửa
        </button>
        <button type="button" class="btn btn-sm btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Đóng</button>
      </div>
    </div>
  </div>
</div>
@endsection

@section('customJs')
<script>
const CV_TEMPLATES = @json($allTemplates);

const CV_LABELS = {
  vi: {
    contact: 'THÔNG TIN LIÊN HỆ',
    objective: 'MỤC TIÊU NGHỀ NGHIỆP',
    experience: 'KINH NGHIỆM LÀM VIỆC',
    education: 'TRÌNH ĐỘ HỌC VẤN',
    projects: 'DỰ ÁN TIÊU BIỂU',
    skills: 'KỸ NĂNG CHUYÊN MÔN',
    languages: 'NGOẠI NGỮ',
    certs: 'CHỨNG CHỈ & GIẢI THƯỞNG',
    activities: 'HOẠT ĐỘNG NGOẠI KHÓA',
    hobby: 'SỞ THÍCH',
    references: 'NGƯỜI THAM CHIẾU',
    phName: 'HỌ VÀ TÊN',
    phTitle: 'VỊ TRÍ ỨNG TUYỂN',
    phPhone: 'Điền số điện thoại',
    phAddress: 'Điền địa chỉ liên hệ'
  },
  en: {
    contact: 'CONTACT INFO',
    objective: 'CAREER OBJECTIVE',
    experience: 'WORK EXPERIENCE',
    education: 'EDUCATION',
    projects: 'KEY PROJECTS',
    skills: 'PROFESSIONAL SKILLS',
    languages: 'LANGUAGES',
    certs: 'CERTIFICATIONS & AWARDS',
    activities: 'ACTIVITIES',
    hobby: 'INTERESTS',
    references: 'REFERENCES',
    phName: 'FULL NAME',
    phTitle: 'JOB TITLE / POSITION',
    phPhone: 'Phone number',
    phAddress: 'City, Country'
  }
};

const OBJECTIVE_SAMPLES = {
  it: 'Lập trình viên Web với nền tảng vững chắc về PHP (Laravel), JavaScript, MySQL và RESTful API. Có kinh nghiệm xây dựng ứng dụng web tối ưu hiệu năng và trải nghiệm người dùng. Mong muốn đóng góp kỹ năng kỹ thuật vào các dự án phần mềm trọng điểm của công ty và phát triển lên vị trí Senior Developer trong 2 năm tới.',
  sales: 'Chuyên viên Kinh doanh năng động với kỹ năng tư vấn, đàm phán và chăm sóc khách hàng chuyên nghiệp. Từng đạt và vượt 115% KPI doanh số hàng quý. Mong muốn gia nhập đội ngũ kinh doanh của doanh nghiệp để mở rộng tệp khách hàng tiềm năng và bứt phá doanh thu bền vững.',
  marketing: 'Chuyên viên Marketing sáng tạo với kinh nghiệm triển khai chiến dịch Digital Marketing đa kênh (Facebook, TikTok, SEO Content) và phân tích dữ liệu người dùng. Hướng tới mục tiêu gia tăng độ nhận diện thương hiệu và tối ưu tỷ lệ chuyển đổi khách hàng cho doanh nghiệp.',
  accounting: 'Cử nhân Kế toán - Kiểm toán cẩn trọng, nắm vững chuẩn mực kế toán Việt Nam (VAS), nghiệp vụ thuế và thành thạo Excel, MISA. Mong muốn đảm nhận vị trí Kế toán viên tại công ty để đảm bảo tính chính xác, minh bạch tài chính và tối ưu quy trình báo cáo.',
  student: 'Sinh viên năm cuối / mới tốt nghiệp với tinh thần cầu tiến, khả năng tự học nhanh và kỹ năng làm việc nhóm tốt qua các dự án học thuật & hoạt động CLB. Mong muốn vận dụng kiến thức chuyên ngành vào môi trường thực tế tại doanh nghiệp để hoàn thiện kỹ năng nghề nghiệp và gắn bó lâu dài.'
};

function esc(str) {
  return String(str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}

function fillObjectiveSample(type) {
  const box = document.getElementById('f_objective');
  if (!box || !OBJECTIVE_SAMPLES[type]) return;
  box.value = OBJECTIVE_SAMPLES[type];
  renderPreview();
  if (typeof toastr !== 'undefined') toastr.info('Đã chèn mẫu mục tiêu nghề nghiệp! Bạn có thể chỉnh sửa lại cho phù hợp.');
}

function setCvLang(lang) {
  document.getElementById('cv_lang').value = lang;
  document.getElementById('langBtnVi').classList.toggle('active', lang === 'vi');
  document.getElementById('langBtnEn').classList.toggle('active', lang === 'en');
  renderPreview();
}

function selectFont(fontName) {
  document.getElementById('cv_font_family').value = fontName;
  document.getElementById('currentFontName').textContent = fontName;
  document.querySelectorAll('.font-opt').forEach(el => {
    el.classList.toggle('fw-bold', el.textContent.startsWith(fontName));
    el.classList.toggle('text-success', el.textContent.startsWith(fontName));
  });
  renderPreview();
}

function selectTemplate(tplKey) {
  if (!CV_TEMPLATES[tplKey]) return;
  const tpl = CV_TEMPLATES[tplKey];

  document.getElementById('cv_template_key').value = tplKey;
  document.getElementById('cv_theme_color').value = tpl.primary_color;
  document.getElementById('cv_font_family').value = tpl.font || 'Lexend';

  const colorDot = document.getElementById('colorDot');
  if (colorDot) colorDot.style.background = tpl.primary_color;
  const customPicker = document.getElementById('customColorPicker');
  if (customPicker) customPicker.value = tpl.primary_color;
  const fontLabel = document.getElementById('currentFontName');
  if (fontLabel) fontLabel.textContent = tpl.font || 'Lexend';
  const nameEl = document.getElementById('currentTemplateName');
  if (nameEl) nameEl.textContent = tpl.name;

  document.querySelectorAll('.cvb-template-option').forEach(el => {
    el.classList.toggle('active', el.getAttribute('data-template') === tplKey);
  });
  document.querySelectorAll('.cvb-color-swatch').forEach(swatch => {
    swatch.classList.toggle('active', swatch.getAttribute('data-color').toLowerCase() === tpl.primary_color.toLowerCase());
  });

  const url = new URL(window.location.href);
  url.searchParams.set('template', tplKey);
  window.history.replaceState({}, '', url.toString());

  renderPreview();
  if (typeof toastr !== 'undefined') toastr.success('Đã chuyển sang mẫu: ' + tpl.name);
}

/* Data Extractors */
function getExpData() {
  const items = [];
  document.querySelectorAll('#exp_list .cvb-entry-card').forEach(card => {
    const pos = (card.querySelector('.exp-position')?.value || '').trim();
    const comp = (card.querySelector('.exp-company')?.value || '').trim();
    const per = (card.querySelector('.exp-period')?.value || '').trim();
    const desc = (card.querySelector('.exp-desc')?.value || '').trim();
    if (pos || comp || per || desc) items.push({ position: pos, company: comp, period: per, description: desc });
  });
  return items;
}

function getEduData() {
  const items = [];
  document.querySelectorAll('#edu_list .cvb-entry-card').forEach(card => {
    const sch = (card.querySelector('.edu-school')?.value || '').trim();
    const maj = (card.querySelector('.edu-major')?.value || '').trim();
    const per = (card.querySelector('.edu-period')?.value || '').trim();
    const desc = (card.querySelector('.edu-desc')?.value || '').trim();
    if (sch || maj || per || desc) items.push({ school: sch, major: maj, period: per, description: desc });
  });
  return items;
}

function getProjectsData() {
  const items = [];
  document.querySelectorAll('#proj_list .cvb-entry-card').forEach(card => {
    const name = (card.querySelector('.proj-name')?.value || '').trim();
    const role = (card.querySelector('.proj-role')?.value || '').trim();
    const period = (card.querySelector('.proj-period')?.value || '').trim();
    const desc = (card.querySelector('.proj-desc')?.value || '').trim();
    if (name || role || period || desc) items.push({ type: 'project', name, role, period, description: desc });
  });
  return items;
}

function getSkillsData() {
  const items = [];
  document.querySelectorAll('#skill_list .skill-row').forEach(row => {
    const name = (row.querySelector('.skill-name')?.value || '').trim();
    const level = row.querySelector('.skill-range')?.value || '80';
    if (name) items.push({ name, level });
  });
  return items;
}

function getLanguagesData() {
  const items = [];
  document.querySelectorAll('#lang_list .lang-row').forEach(row => {
    const name = (row.querySelector('.lang-name')?.value || '').trim();
    const level = (row.querySelector('.lang-level')?.value || '').trim();
    if (name) items.push({ type: 'language', name, level });
  });
  return items;
}

function getCertsData() {
  const items = [];
  document.querySelectorAll('#cert_list .cvb-entry-card').forEach(card => {
    const name = (card.querySelector('.cert-name')?.value || '').trim();
    const organization = (card.querySelector('.cert-org')?.value || '').trim();
    const year = (card.querySelector('.cert-year')?.value || '').trim();
    if (name || organization || year) items.push({ name, organization, year });
  });
  return items;
}

function getActivitiesData() {
  const items = [];
  document.querySelectorAll('#act_list .cvb-entry-card').forEach(card => {
    const name = (card.querySelector('.act-name')?.value || '').trim();
    const description = (card.querySelector('.act-desc')?.value || '').trim();
    if (name || description) items.push({ type: 'activity', name, role: '', period: '', description });
  });
  return items;
}

function getReferencesData() {
  const items = [];
  document.querySelectorAll('#ref_list .ref-row').forEach(row => {
    const name = (row.querySelector('.ref-name')?.value || '').trim();
    const info = (row.querySelector('.ref-info')?.value || '').trim();
    if (name) items.push({ type: 'reference', name, info });
  });
  return items;
}

/* Section HTML Builders */
function htmlExp(list, isTimeline = false) {
  return list.map(e => `
    <div class="${isTimeline ? 'cva-tl-node' : 'cva-item'}">
      <div class="cva-item-head">
        <div class="cva-item-title">${esc(e.position)}</div>
        ${e.period ? `<div class="cva-item-period"><i class="fa fa-clock-o me-1"></i>${esc(e.period)}</div>` : ''}
      </div>
      <div class="cva-item-sub">${esc(e.company)}</div>
      ${e.description ? `<div class="cva-item-desc">${esc(e.description)}</div>` : ''}
    </div>
  `).join('');
}

function htmlEdu(list, isTimeline = false) {
  return list.map(e => `
    <div class="${isTimeline ? 'cva-tl-node' : 'cva-item'}">
      <div class="cva-item-head">
        <div class="cva-item-title">${esc(e.school)}</div>
        ${e.period ? `<div class="cva-item-period"><i class="fa fa-calendar me-1"></i>${esc(e.period)}</div>` : ''}
      </div>
      <div class="cva-item-sub">${esc(e.major)}</div>
      ${e.description ? `<div class="cva-item-desc">${esc(e.description)}</div>` : ''}
    </div>
  `).join('');
}

function htmlProj(list, isTimeline = false) {
  return list.map(p => `
    <div class="${isTimeline ? 'cva-tl-node' : 'cva-item'}">
      <div class="cva-item-head">
        <div class="cva-item-title">${esc(p.name)}</div>
        ${p.period ? `<div class="cva-item-period">${esc(p.period)}</div>` : ''}
      </div>
      ${p.role ? `<div class="cva-item-sub">${esc(p.role)}</div>` : ''}
      ${p.description ? `<div class="cva-item-desc">${esc(p.description)}</div>` : ''}
    </div>
  `).join('');
}

function htmlSkillBars(skills, onDark = false) {
  return skills.map(s => `
    <div style="margin-bottom:8px;">
      <div style="display:flex; justify-content:space-between; font-size:11.5px; color:${onDark ? '#f1f5f9' : '#334155'}; margin-bottom:2px;">
        <span>${esc(s.name)}</span><span>${esc(s.level)}%</span>
      </div>
      <div style="height:4px; background:${onDark ? 'rgba(255,255,255,0.22)' : '#e2e8f0'}; border-radius:2px;">
        <div style="height:100%; width:${esc(s.level)}%; background:${onDark ? 'var(--cv-accent)' : 'var(--cv-theme)'}; border-radius:2px;"></div>
      </div>
    </div>
  `).join('');
}

function htmlCerts(certs, onDark = false) {
  return certs.map(c => `
    <div style="margin-bottom:8px;">
      <div style="font-size:11.8px; font-weight:700; color:${onDark ? '#fff' : '#0f172a'};">${esc(c.name)}</div>
      <div style="font-size:11px; color:${onDark ? 'rgba(255,255,255,0.8)' : '#64748b'};">${esc(c.organization)}${c.year ? ' · ' + esc(c.year) : ''}</div>
    </div>
  `).join('');
}

function htmlLangs(langs, onDark = false) {
  return langs.map(l => `
    <div style="font-size:11.5px; color:${onDark ? '#f1f5f9' : '#334155'}; margin-bottom:5px; display:flex; justify-content:space-between; gap:6px;">
      <span style="font-weight:600;">${esc(l.name)}</span>
      ${l.level ? `<span style="opacity:0.85;">${esc(l.level)}</span>` : ''}
    </div>
  `).join('');
}

function htmlActs(acts) {
  return acts.map(a => `
    <div class="cva-item">
      <div class="cva-item-title">${esc(a.name)}</div>
      ${a.description ? `<div class="cva-item-desc">${esc(a.description)}</div>` : ''}
    </div>
  `).join('');
}

function htmlRefs(refs) {
  return refs.map(r => `
    <div style="font-size:11.5px; margin-bottom:5px;">
      <strong>${esc(r.name)}</strong>${r.info ? ` — <span style="color:#64748b;">${esc(r.info)}</span>` : ''}
    </div>
  `).join('');
}

/* ============================================================
   8 DISTINCT STRUCTURAL LAYOUT RENDERERS
   ============================================================ */
function renderSidebarLayout(d, L) {
  return `
    <div class="cva-sidebar">
      <div class="cva-avatar-wrap"><img src="${esc(d.avatar)}" alt="avatar"></div>
      <div class="cva-sb-title">${L.contact}</div>
      <div class="cva-contact-item ${!d.phone ? 'cva-contact-placeholder' : ''}"><i class="fa fa-phone"></i><span>${esc(d.phone || L.phPhone)}</span></div>
      <div class="cva-contact-item"><i class="fa fa-envelope"></i><span>${esc(d.email)}</span></div>
      ${d.birthday ? `<div class="cva-contact-item"><i class="fa fa-calendar"></i><span>${esc(d.birthday)}</span></div>` : ''}
      ${d.gender ? `<div class="cva-contact-item"><i class="fa fa-user"></i><span>${esc(d.gender)}</span></div>` : ''}
      <div class="cva-contact-item ${!d.address ? 'cva-contact-placeholder' : ''}"><i class="fa fa-map-marker"></i><span>${esc(d.address || L.phAddress)}</span></div>
      ${d.website ? `<div class="cva-contact-item"><i class="fa fa-globe"></i><span>${esc(d.website)}</span></div>` : ''}

      ${d.skills.length ? `<div class="cva-sb-title">${L.skills}</div>${htmlSkillBars(d.skills, true)}` : ''}
      ${d.languages.length ? `<div class="cva-sb-title">${L.languages}</div>${htmlLangs(d.languages, true)}` : ''}
      ${d.certs.length ? `<div class="cva-sb-title">${L.certs}</div>${htmlCerts(d.certs, true)}` : ''}
      ${d.hobby ? `<div class="cva-sb-title">${L.hobby}</div><div style="font-size:11.5px; color:rgba(255,255,255,0.9); white-space:pre-wrap;">${esc(d.hobby)}</div>` : ''}
    </div>
    <div class="cva-main">
      <div class="cva-name">${esc(d.name)}</div>
      <div class="cva-jobtitle ${d.isTitlePh ? 'is-placeholder' : ''}">${esc(d.title)}</div>

      ${d.objective ? `<div class="cva-sec-title">${L.objective}</div><div class="cva-objective">${esc(d.objective)}</div>` : ''}
      ${d.experiences.length ? `<div class="cva-sec-title">${L.experience}</div>${htmlExp(d.experiences)}` : ''}
      ${d.projects.length ? `<div class="cva-sec-title">${L.projects}</div>${htmlProj(d.projects)}` : ''}
      ${d.educations.length ? `<div class="cva-sec-title">${L.education}</div>${htmlEdu(d.educations)}` : ''}
      ${d.activities.length ? `<div class="cva-sec-title">${L.activities}</div>${htmlActs(d.activities)}` : ''}
      ${d.references.length ? `<div class="cva-sec-title">${L.references}</div>${htmlRefs(d.references)}` : ''}
    </div>
  `;
}

function renderHeaderBannerLayout(d, L) {
  return `
    <div class="cva-banner-top">
      <img src="${esc(d.avatar)}" alt="avatar" class="cva-banner-avatar">
      <div style="flex:1;">
        <div class="cva-banner-name">${esc(d.name)}</div>
        <div class="cva-banner-title">${esc(d.title)}</div>
        <div class="cva-banner-contact">
          <span><i class="fa fa-envelope"></i> ${esc(d.email)}</span>
          ${d.phone ? `<span><i class="fa fa-phone"></i> ${esc(d.phone)}</span>` : ''}
          ${d.birthday ? `<span><i class="fa fa-calendar"></i> ${esc(d.birthday)}</span>` : ''}
          ${d.gender ? `<span><i class="fa fa-user"></i> ${esc(d.gender)}</span>` : ''}
          ${d.address ? `<span><i class="fa fa-map-marker"></i> ${esc(d.address)}</span>` : ''}
          ${d.website ? `<span><i class="fa fa-globe"></i> ${esc(d.website)}</span>` : ''}
        </div>
      </div>
    </div>
    <div class="cva-banner-body">
      <div>
        ${d.skills.length ? `<div class="cva-sec-title">${L.skills}</div>${htmlSkillBars(d.skills, false)}` : ''}
        ${d.educations.length ? `<div class="cva-sec-title">${L.education}</div>${htmlEdu(d.educations)}` : ''}
        ${d.languages.length ? `<div class="cva-sec-title">${L.languages}</div>${htmlLangs(d.languages, false)}` : ''}
        ${d.certs.length ? `<div class="cva-sec-title">${L.certs}</div>${htmlCerts(d.certs, false)}` : ''}
        ${d.hobby ? `<div class="cva-sec-title">${L.hobby}</div><div class="cva-item-desc">${esc(d.hobby)}</div>` : ''}
      </div>
      <div>
        ${d.objective ? `<div class="cva-sec-title">${L.objective}</div><div class="cva-objective">${esc(d.objective)}</div>` : ''}
        ${d.experiences.length ? `<div class="cva-sec-title">${L.experience}</div>${htmlExp(d.experiences)}` : ''}
        ${d.projects.length ? `<div class="cva-sec-title">${L.projects}</div>${htmlProj(d.projects)}` : ''}
        ${d.activities.length ? `<div class="cva-sec-title">${L.activities}</div>${htmlActs(d.activities)}` : ''}
        ${d.references.length ? `<div class="cva-sec-title">${L.references}</div>${htmlRefs(d.references)}` : ''}
      </div>
    </div>
  `;
}

function renderHeaderSplitLayout(d, L) {
  return `
    <div class="cva-split-top">
      <div style="flex:1;">
        <div class="cva-split-name">${esc(d.name)}</div>
        <div class="cva-split-title">${esc(d.title)}</div>
        <div class="cva-split-contact">
          <span><i class="fa fa-envelope me-1"></i>${esc(d.email)}</span>
          ${d.phone ? `<span><i class="fa fa-phone me-1"></i>${esc(d.phone)}</span>` : ''}
          ${d.birthday ? `<span><i class="fa fa-calendar me-1"></i>${esc(d.birthday)}</span>` : ''}
          ${d.gender ? `<span><i class="fa fa-user me-1"></i>${esc(d.gender)}</span>` : ''}
          ${d.address ? `<span><i class="fa fa-map-marker me-1"></i>${esc(d.address)}</span>` : ''}
          ${d.website ? `<span><i class="fa fa-globe me-1"></i>${esc(d.website)}</span>` : ''}
        </div>
      </div>
      <img src="${esc(d.avatar)}" alt="avatar" class="cva-split-avatar">
    </div>
    <div class="cva-split-body">
      <div>
        ${d.objective ? `<div class="cva-sec-title">${L.objective}</div><div class="cva-objective">${esc(d.objective)}</div>` : ''}
        ${d.experiences.length ? `<div class="cva-sec-title">${L.experience}</div>${htmlExp(d.experiences)}` : ''}
        ${d.projects.length ? `<div class="cva-sec-title">${L.projects}</div>${htmlProj(d.projects)}` : ''}
        ${d.activities.length ? `<div class="cva-sec-title">${L.activities}</div>${htmlActs(d.activities)}` : ''}
      </div>
      <div class="cva-split-side">
        ${d.educations.length ? `<div class="cva-sec-title">${L.education}</div>${htmlEdu(d.educations)}` : ''}
        ${d.skills.length ? `<div class="cva-sec-title">${L.skills}</div>${htmlSkillBars(d.skills, false)}` : ''}
        ${d.languages.length ? `<div class="cva-sec-title">${L.languages}</div>${htmlLangs(d.languages, false)}` : ''}
        ${d.certs.length ? `<div class="cva-sec-title">${L.certs}</div>${htmlCerts(d.certs, false)}` : ''}
        ${d.hobby ? `<div class="cva-sec-title">${L.hobby}</div><div class="cva-item-desc">${esc(d.hobby)}</div>` : ''}
        ${d.references.length ? `<div class="cva-sec-title">${L.references}</div>${htmlRefs(d.references)}` : ''}
      </div>
    </div>
  `;
}

function renderTimelineProLayout(d, L) {
  return `
    <div class="cva-tl-header">
      <img src="${esc(d.avatar)}" alt="avatar" class="cva-tl-avatar">
      <div style="flex:1;">
        <div class="cva-tl-name">${esc(d.name)}</div>
        <div class="cva-tl-role">${esc(d.title)}</div>
        <div class="cva-tl-contacts">
          <span><i class="fa fa-envelope"></i>${esc(d.email)}</span>
          ${d.phone ? `<span><i class="fa fa-phone"></i>${esc(d.phone)}</span>` : ''}
          ${d.birthday ? `<span><i class="fa fa-calendar"></i>${esc(d.birthday)}</span>` : ''}
          ${d.address ? `<span><i class="fa fa-map-marker"></i>${esc(d.address)}</span>` : ''}
          ${d.website ? `<span><i class="fa fa-globe"></i>${esc(d.website)}</span>` : ''}
        </div>
      </div>
    </div>
    <div class="cva-tl-body">
      <div class="cva-tl-main">
        ${d.objective ? `<div class="cva-sec-title">${L.objective}</div><div class="cva-objective" style="border-left:3px solid var(--cv-accent); padding:8px 0 8px 12px; background:#f8fafc; border-radius:0 6px 6px 0;">${esc(d.objective)}</div>` : ''}
        ${d.experiences.length ? `<div class="cva-sec-title">${L.experience}</div><div class="cva-tl-track">${htmlExp(d.experiences, true)}</div>` : ''}
        ${d.projects.length ? `<div class="cva-sec-title">${L.projects}</div><div class="cva-tl-track">${htmlProj(d.projects, true)}</div>` : ''}
        ${d.educations.length ? `<div class="cva-sec-title">${L.education}</div><div class="cva-tl-track">${htmlEdu(d.educations, true)}</div>` : ''}
      </div>
      <div class="cva-tl-side">
        ${d.skills.length ? `<div class="cva-sec-title">${L.skills}</div>${htmlSkillBars(d.skills, false)}` : ''}
        ${d.languages.length ? `<div class="cva-sec-title">${L.languages}</div>${htmlLangs(d.languages, false)}` : ''}
        ${d.certs.length ? `<div class="cva-sec-title">${L.certs}</div>${htmlCerts(d.certs, false)}` : ''}
        ${d.activities.length ? `<div class="cva-sec-title">${L.activities}</div>${htmlActs(d.activities)}` : ''}
        ${d.hobby ? `<div class="cva-sec-title">${L.hobby}</div><div class="cva-item-desc">${esc(d.hobby)}</div>` : ''}
        ${d.references.length ? `<div class="cva-sec-title">${L.references}</div>${htmlRefs(d.references)}` : ''}
      </div>
    </div>
  `;
}

function renderTechModernLayout(d, L) {
  const chips = d.skills.map(s => `<span class="cva-tech-chip">${esc(s.name)} <span style="color:#64748b;font-weight:500;">· ${esc(s.level)}%</span></span>`).join('');
  const projCards = d.projects.map(p => `
    <div class="cva-tech-proj-card">
      <div class="cva-item-head">
        <div class="cva-item-title">${esc(p.name)}</div>
        ${p.period ? `<div class="cva-item-period">${esc(p.period)}</div>` : ''}
      </div>
      ${p.role ? `<div class="cva-item-sub">${esc(p.role)}</div>` : ''}
      ${p.description ? `<div class="cva-item-desc">${esc(p.description)}</div>` : ''}
    </div>
  `).join('');

  return `
    <div class="cva-tech-header">
      <div style="flex:1;">
        <div class="cva-tech-name">${esc(d.name)}</div>
        <div class="cva-tech-role">&lt;${esc(d.title)} /&gt;</div>
        <div class="cva-tech-contacts">
          <span><i class="fa fa-envelope"></i>${esc(d.email)}</span>
          ${d.phone ? `<span><i class="fa fa-phone"></i>${esc(d.phone)}</span>` : ''}
          ${d.website ? `<span><i class="fa fa-github"></i>${esc(d.website)}</span>` : ''}
          ${d.address ? `<span><i class="fa fa-map-marker"></i>${esc(d.address)}</span>` : ''}
          ${d.birthday ? `<span><i class="fa fa-calendar"></i>${esc(d.birthday)}</span>` : ''}
        </div>
      </div>
      <img src="${esc(d.avatar)}" alt="avatar" class="cva-tech-avatar">
    </div>
    <div class="cva-tech-body">
      ${d.objective ? `<div class="cva-sec-title">${L.objective}</div><div class="cva-objective">${esc(d.objective)}</div>` : ''}
      ${d.skills.length ? `<div class="cva-sec-title">${L.skills}</div><div class="cva-tech-chips">${chips}</div>` : ''}
      ${d.experiences.length ? `<div class="cva-sec-title">${L.experience}</div>${htmlExp(d.experiences)}` : ''}
      ${d.projects.length ? `<div class="cva-sec-title">${L.projects}</div><div class="cva-tech-grid2">${projCards}</div>` : ''}
      <div class="cva-tech-grid2" style="margin-top:4px;">
        <div>
          ${d.educations.length ? `<div class="cva-sec-title">${L.education}</div>${htmlEdu(d.educations)}` : ''}
          ${d.activities.length ? `<div class="cva-sec-title">${L.activities}</div>${htmlActs(d.activities)}` : ''}
        </div>
        <div>
          ${d.certs.length ? `<div class="cva-sec-title">${L.certs}</div>${htmlCerts(d.certs, false)}` : ''}
          ${d.languages.length ? `<div class="cva-sec-title">${L.languages}</div>${htmlLangs(d.languages, false)}` : ''}
          ${d.references.length ? `<div class="cva-sec-title">${L.references}</div>${htmlRefs(d.references)}` : ''}
        </div>
      </div>
    </div>
  `;
}

function renderPastelCardLayout(d, L) {
  const pills = d.skills.map(s => `<span class="cva-pill-tag">${esc(s.name)} · ${esc(s.level)}%</span>`).join('');
  return `
    <div class="cva-pcard cva-pcard-hero">
      <img src="${esc(d.avatar)}" alt="avatar" class="cva-pcard-avatar">
      <div style="flex:1;">
        <div class="cva-name" style="margin-bottom:2px;">${esc(d.name)}</div>
        <div class="cva-jobtitle ${d.isTitlePh ? 'is-placeholder' : ''}" style="margin-bottom:8px;">${esc(d.title)}</div>
        <div style="display:flex; flex-wrap:wrap; gap:5px 12px; font-size:11.5px; color:#475569;">
          <span><i class="fa fa-envelope me-1" style="color:var(--cv-theme)"></i>${esc(d.email)}</span>
          ${d.phone ? `<span><i class="fa fa-phone me-1" style="color:var(--cv-theme)"></i>${esc(d.phone)}</span>` : ''}
          ${d.birthday ? `<span><i class="fa fa-calendar me-1" style="color:var(--cv-theme)"></i>${esc(d.birthday)}</span>` : ''}
          ${d.address ? `<span><i class="fa fa-map-marker me-1" style="color:var(--cv-theme)"></i>${esc(d.address)}</span>` : ''}
          ${d.website ? `<span><i class="fa fa-globe me-1" style="color:var(--cv-theme)"></i>${esc(d.website)}</span>` : ''}
        </div>
      </div>
    </div>
    ${d.objective ? `<div class="cva-pcard"><div class="cva-sec-title" style="margin-top:0;">${L.objective}</div><div class="cva-objective" style="margin-bottom:0;">${esc(d.objective)}</div></div>` : ''}
    <div class="cva-pcard-grid">
      <div class="cva-pcard-col">
        ${d.educations.length ? `<div class="cva-pcard"><div class="cva-sec-title" style="margin-top:0;">${L.education}</div>${htmlEdu(d.educations)}</div>` : ''}
        ${d.skills.length ? `<div class="cva-pcard"><div class="cva-sec-title" style="margin-top:0;">${L.skills}</div><div>${pills}</div></div>` : ''}
        ${(d.languages.length || d.certs.length) ? `
          <div class="cva-pcard">
            ${d.languages.length ? `<div class="cva-sec-title" style="margin-top:0;">${L.languages}</div>${htmlLangs(d.languages, false)}` : ''}
            ${d.certs.length ? `<div class="cva-sec-title">${L.certs}</div>${htmlCerts(d.certs, false)}` : ''}
          </div>
        ` : ''}
        ${d.hobby ? `<div class="cva-pcard"><div class="cva-sec-title" style="margin-top:0;">${L.hobby}</div><div class="cva-item-desc">${esc(d.hobby)}</div></div>` : ''}
      </div>
      <div class="cva-pcard-col">
        ${d.experiences.length ? `<div class="cva-pcard"><div class="cva-sec-title" style="margin-top:0;">${L.experience}</div>${htmlExp(d.experiences)}</div>` : ''}
        ${d.projects.length ? `<div class="cva-pcard"><div class="cva-sec-title" style="margin-top:0;">${L.projects}</div>${htmlProj(d.projects)}</div>` : ''}
        ${d.activities.length ? `<div class="cva-pcard"><div class="cva-sec-title" style="margin-top:0;">${L.activities}</div>${htmlActs(d.activities)}</div>` : ''}
        ${d.references.length ? `<div class="cva-pcard"><div class="cva-sec-title" style="margin-top:0;">${L.references}</div>${htmlRefs(d.references)}</div>` : ''}
      </div>
    </div>
  `;
}

function renderSingleColumnLayout(d, L) {
  const isPureAts = (d.tplKey === 'ats_standard');
  const skillBadges = d.skills.map(s => `<span style="background:#f8fafc; border:1px solid #cbd5e1; padding:3px 10px; border-radius:4px; font-size:11.5px; font-weight:600;">${esc(s.name)} (${esc(s.level)}%)</span>`).join('');
  return `
    <div class="cva-single-top" style="${isPureAts ? 'text-align:center; border-bottom:2px solid #111827;' : 'display:flex; justify-content:space-between; align-items:center; gap:18px;'}">
      <div>
        <div class="cva-single-name" style="${isPureAts ? 'color:#111827;' : 'color:var(--cv-theme);'}">${esc(d.name)}</div>
        <div class="cva-single-title" style="${isPureAts ? 'color:#374151;' : ''}">${esc(d.title)}</div>
        <div class="cva-single-contact" style="${isPureAts ? 'justify-content:center;' : ''}">
          <span>${esc(d.email)}</span>
          ${d.phone ? `<span>• ${esc(d.phone)}</span>` : ''}
          ${d.address ? `<span>• ${esc(d.address)}</span>` : ''}
          ${d.birthday ? `<span>• ${esc(d.birthday)}</span>` : ''}
          ${d.website ? `<span>• ${esc(d.website)}</span>` : ''}
        </div>
      </div>
      ${!isPureAts ? `<img src="${esc(d.avatar)}" alt="avatar" style="width:76px; height:76px; border-radius:50%; object-fit:cover; border:2.5px solid var(--cv-theme); flex-shrink:0;">` : ''}
    </div>
    <div class="cva-single-body">
      ${d.objective ? `<div class="cva-single-sec-title">${L.objective}</div><div class="cva-objective">${esc(d.objective)}</div>` : ''}
      ${d.experiences.length ? `<div class="cva-single-sec-title">${L.experience}</div>${htmlExp(d.experiences)}` : ''}
      ${d.projects.length ? `<div class="cva-single-sec-title">${L.projects}</div>${htmlProj(d.projects)}` : ''}
      ${d.educations.length ? `<div class="cva-single-sec-title">${L.education}</div>${htmlEdu(d.educations)}` : ''}
      ${d.skills.length ? `<div class="cva-single-sec-title">${L.skills}</div><div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:6px;">${skillBadges}</div>` : ''}
      ${d.languages.length ? `<div class="cva-single-sec-title">${L.languages}</div>${htmlLangs(d.languages, false)}` : ''}
      ${d.certs.length ? `<div class="cva-single-sec-title">${L.certs}</div>${htmlCerts(d.certs, false)}` : ''}
      ${d.activities.length ? `<div class="cva-single-sec-title">${L.activities}</div>${htmlActs(d.activities)}` : ''}
      ${d.hobby ? `<div class="cva-single-sec-title">${L.hobby}</div><div class="cva-item-desc">${esc(d.hobby)}</div>` : ''}
      ${d.references.length ? `<div class="cva-single-sec-title">${L.references}</div>${htmlRefs(d.references)}` : ''}
    </div>
  `;
}

function renderPreview() {
  const cvA4 = document.getElementById('cvA4');
  if (!cvA4) return;

  const theme = document.getElementById('cv_theme_color').value || '#00b14f';
  const tplKey = document.getElementById('cv_template_key').value || 'emerald_startup';
  const font = document.getElementById('cv_font_family').value || 'Lexend';
  const lang = document.getElementById('cv_lang').value || 'vi';
  const L = CV_LABELS[lang] || CV_LABELS.vi;
  const tpl = CV_TEMPLATES[tplKey] || { layout: 'sidebar_left', accent_color: '#4ade80' };
  const layout = tpl.layout || 'sidebar_left';

  cvA4.style.setProperty('--cv-theme', theme);
  cvA4.style.setProperty('--cv-sidebar-bg', theme);
  cvA4.style.setProperty('--cv-accent', tpl.accent_color || '#4ade80');
  cvA4.style.fontFamily = `'${font}', sans-serif`;
  cvA4.className = `cv-a4 cv-layout-${layout} cv-template-${tplKey}`;

  const rawName = (document.getElementById('f_fullname').value || '').trim();
  const rawTitle = (document.getElementById('f_candidate_title').value || '').trim();

  const d = {
    tplKey,
    name: rawName || L.phName,
    title: rawTitle || L.phTitle,
    isTitlePh: !rawTitle,
    email: (document.getElementById('f_email').value || '').trim() || 'email@example.com',
    phone: (document.getElementById('f_phone').value || '').trim(),
    birthday: (document.getElementById('f_birthday').value || '').trim(),
    gender: document.getElementById('f_gender').value || '',
    address: (document.getElementById('f_address').value || '').trim(),
    website: (document.getElementById('f_website').value || '').trim(),
    objective: (document.getElementById('f_objective').value || '').trim(),
    hobby: (document.getElementById('f_hobby').value || '').trim(),
    avatar: document.getElementById('cv_avatar_url').value,
    experiences: getExpData(),
    educations: getEduData(),
    projects: getProjectsData(),
    skills: getSkillsData(),
    languages: getLanguagesData(),
    certs: getCertsData(),
    activities: getActivitiesData(),
    references: getReferencesData()
  };

  if (layout === 'header_banner') {
    cvA4.innerHTML = renderHeaderBannerLayout(d, L);
  } else if (layout === 'header_split') {
    cvA4.innerHTML = renderHeaderSplitLayout(d, L);
  } else if (layout === 'timeline_pro') {
    cvA4.innerHTML = renderTimelineProLayout(d, L);
  } else if (layout === 'tech_modern') {
    cvA4.innerHTML = renderTechModernLayout(d, L);
  } else if (layout === 'pastel_card') {
    cvA4.innerHTML = renderPastelCardLayout(d, L);
  } else if (layout === 'single_column') {
    cvA4.innerHTML = renderSingleColumnLayout(d, L);
  } else {
    cvA4.innerHTML = renderSidebarLayout(d, L);
  }

  // Gắn khối Mã QR xem trước ngay trên tờ A4 nếu người dùng đang bật QR
  const showQr = (document.getElementById('cv_show_qr')?.value || '1') === '1';
  if (showQr) {
    const rid = document.getElementById('resume_id')?.value || '';
    const previewTarget = rid ? ('{{ url('/cv-preview') }}/' + rid) : '{{ url('/cv-templates') }}';
    const qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=110x110&margin=4&data=' + encodeURIComponent(previewTarget);
    cvA4.insertAdjacentHTML('beforeend', `
      <div style="position:absolute; bottom:16px; right:18px; background:rgba(255,255,255,0.96); border:1px solid #e2e8f0; border-radius:10px; padding:6px 8px; display:flex; align-items:center; gap:7px; box-shadow:0 2px 8px rgba(15,23,42,0.08); z-index:5;">
        <img src="${qrUrl}" alt="QR CV Online" style="width:50px; height:50px; display:block; border-radius:4px;">
        <div style="font-size:9.5px; line-height:1.35; color:#475569; max-width:74px;">
          <div style="font-weight:800; color:#0f172a; font-size:10px;">TopWork CV</div>
          <div>${lang === 'en' ? 'Scan to view online profile' : 'Quét QR xem hồ sơ Online'}</div>
        </div>
      </div>
    `);
  }

  fitA4Preview();
}

/* Bind live inputs */
function bindPanelInputs() {
  document.querySelectorAll('.cvb-panel input, .cvb-panel textarea, .cvb-panel select').forEach(el => {
    el.removeEventListener('input', renderPreview);
    el.removeEventListener('change', renderPreview);
    el.addEventListener('input', renderPreview);
    el.addEventListener('change', renderPreview);
  });
}
bindPanelInputs();

function delCard(btn) {
  btn.closest('.cvb-entry-card').remove();
  renderPreview();
}

function addCard(type) {
  let html = '';
  if (type === 'exp') {
    html = `
      <div class="cvb-entry-card" data-section="exp">
        <button type="button" class="cvb-del-btn" onclick="delCard(this)"><i class="fa fa-times"></i></button>
        <div class="mb-2">
          <label class="cvb-label">Vị trí đảm nhiệm</label>
          <input class="cvb-input exp-position" placeholder="VD: Chuyên viên Kinh doanh / Backend Developer">
        </div>
        <div class="row g-2 mb-2">
          <div class="col-7"><label class="cvb-label">Tên công ty</label><input class="cvb-input exp-company" placeholder="VD: Công ty Cổ phần FPT"></div>
          <div class="col-5"><label class="cvb-label">Thời gian</label><input class="cvb-input exp-period" placeholder="06/2023 - Hiện tại"></div>
        </div>
        <div><label class="cvb-label">Mô tả công việc & Thành tích</label><textarea class="cvb-input exp-desc" rows="3" placeholder="- Mô tả trách nhiệm và kết quả đạt được..."></textarea></div>
      </div>`;
    document.getElementById('exp_list').insertAdjacentHTML('beforeend', html);
  } else if (type === 'edu') {
    html = `
      <div class="cvb-entry-card" data-section="edu">
        <button type="button" class="cvb-del-btn" onclick="delCard(this)"><i class="fa fa-times"></i></button>
        <div class="mb-2"><label class="cvb-label">Trường / Cơ sở đào tạo</label><input class="cvb-input edu-school" placeholder="VD: Trường Đại học Vinh"></div>
        <div class="row g-2 mb-2">
          <div class="col-7"><label class="cvb-label">Chuyên ngành</label><input class="cvb-input edu-major" placeholder="VD: Công nghệ thông tin"></div>
          <div class="col-5"><label class="cvb-label">Niên khóa</label><input class="cvb-input edu-period" placeholder="2021 - 2025"></div>
        </div>
        <div><label class="cvb-label">Thành tích / GPA</label><textarea class="cvb-input edu-desc" rows="2" placeholder="VD: GPA 3.4/4.0"></textarea></div>
      </div>`;
    document.getElementById('edu_list').insertAdjacentHTML('beforeend', html);
  } else if (type === 'proj') {
    html = `
      <div class="cvb-entry-card" data-section="proj">
        <button type="button" class="cvb-del-btn" onclick="delCard(this)"><i class="fa fa-times"></i></button>
        <div class="mb-2"><label class="cvb-label">Tên dự án</label><input class="cvb-input proj-name" placeholder="VD: Hệ thống Tuyển dụng TopWork"></div>
        <div class="row g-2 mb-2">
          <div class="col-7"><label class="cvb-label">Vai trò / Công nghệ</label><input class="cvb-input proj-role" placeholder="VD: Fullstack Dev (Laravel, MySQL)"></div>
          <div class="col-5"><label class="cvb-label">Thời gian</label><input class="cvb-input proj-period" placeholder="2025"></div>
        </div>
        <div><label class="cvb-label">Mô tả dự án & Kết quả</label><textarea class="cvb-input proj-desc" rows="2" placeholder="Mô tả chức năng chính, quy mô nhóm..."></textarea></div>
      </div>`;
    document.getElementById('proj_list').insertAdjacentHTML('beforeend', html);
  } else if (type === 'cert') {
    html = `
      <div class="cvb-entry-card" data-section="cert">
        <button type="button" class="cvb-del-btn" onclick="delCard(this)"><i class="fa fa-times"></i></button>
        <div class="mb-2"><label class="cvb-label">Tên chứng chỉ / Giải thưởng</label><input class="cvb-input cert-name" placeholder="VD: IELTS 7.0 / Học bổng Khuyến khích"></div>
        <div class="row g-2">
          <div class="col-7"><label class="cvb-label">Tổ chức cấp</label><input class="cvb-input cert-org" placeholder="VD: IDP / Nhà trường"></div>
          <div class="col-5"><label class="cvb-label">Năm</label><input class="cvb-input cert-year" placeholder="2024"></div>
        </div>
      </div>`;
    document.getElementById('cert_list').insertAdjacentHTML('beforeend', html);
  } else if (type === 'act') {
    html = `
      <div class="cvb-entry-card" data-section="act">
        <button type="button" class="cvb-del-btn" onclick="delCard(this)"><i class="fa fa-times"></i></button>
        <div class="mb-2"><label class="cvb-label">Tên CLB / Hoạt động</label><input class="cvb-input act-name" placeholder="VD: Thành viên Ban Tổ chức Ngày hội Việc làm"></div>
        <div><label class="cvb-label">Mô tả đóng góp</label><textarea class="cvb-input act-desc" rows="2" placeholder="Hỗ trợ truyền thông và đón tiếp doanh nghiệp..."></textarea></div>
      </div>`;
    document.getElementById('act_list').insertAdjacentHTML('beforeend', html);
  }
  bindPanelInputs();
  renderPreview();
}

function addSkill() {
  document.getElementById('skill_list').insertAdjacentHTML('beforeend', `
    <div class="d-flex align-items-center gap-2 mb-2 skill-row">
      <input class="cvb-input skill-name" placeholder="Tên kỹ năng..." style="flex:1">
      <input type="range" class="skill-range" min="20" max="100" step="5" value="80" style="width: 76px;"
        oninput="this.nextElementSibling.textContent=this.value+'%'; renderPreview()">
      <span class="skill-pct fw-semibold text-muted" style="font-size:11.5px; width:34px;">80%</span>
      <button type="button" class="btn btn-sm btn-light border p-1" onclick="this.closest('.skill-row').remove(); renderPreview()">
        <i class="fa fa-times text-danger"></i>
      </button>
    </div>`);
  bindPanelInputs();
  renderPreview();
}

function addLanguage() {
  document.getElementById('lang_list').insertAdjacentHTML('beforeend', `
    <div class="d-flex align-items-center gap-2 mb-2 lang-row">
      <input class="cvb-input lang-name" placeholder="VD: Tiếng Anh" style="flex:1.1;">
      <input class="cvb-input lang-level" placeholder="VD: IELTS 7.0 / Giao tiếp tốt" style="flex:1;">
      <button type="button" class="btn btn-sm btn-light border p-1" onclick="this.closest('.lang-row').remove(); renderPreview()">
        <i class="fa fa-times text-danger"></i>
      </button>
    </div>`);
  bindPanelInputs();
  renderPreview();
}

function addReference() {
  document.getElementById('ref_list').insertAdjacentHTML('beforeend', `
    <div class="d-flex align-items-center gap-2 mb-2 ref-row">
      <input class="cvb-input ref-name" placeholder="Họ tên & Chức vụ" style="flex:1.1;">
      <input class="cvb-input ref-info" placeholder="SĐT / Email liên hệ" style="flex:1;">
      <button type="button" class="btn btn-sm btn-light border p-1" onclick="this.closest('.ref-row').remove(); renderPreview()">
        <i class="fa fa-times text-danger"></i>
      </button>
    </div>`);
  bindPanelInputs();
  renderPreview();
}

/* Swatches & Custom Color Picker */
document.querySelectorAll('.cvb-color-swatch').forEach(swatch => {
  swatch.addEventListener('click', e => {
    e.stopPropagation();
    document.querySelectorAll('.cvb-color-swatch').forEach(s => s.classList.remove('active'));
    swatch.classList.add('active');
    const color = swatch.getAttribute('data-color');
    document.getElementById('cv_theme_color').value = color;
    document.getElementById('colorDot').style.background = color;
    document.getElementById('customColorPicker').value = color;
    renderPreview();
  });
});

document.getElementById('customColorPicker').addEventListener('input', function() {
  document.querySelectorAll('.cvb-color-swatch').forEach(s => s.classList.remove('active'));
  document.getElementById('cv_theme_color').value = this.value;
  document.getElementById('colorDot').style.background = this.value;
  renderPreview();
});

/* Zoom & Auto-Fit */
let currentScale = 1.0;
let userAdjustedZoom = false;

function fitA4Preview(forceAuto = false) {
  const pane = document.getElementById('cvbPreviewPane');
  const a4 = document.getElementById('cvA4');
  const container = document.getElementById('cvA4ScaleContainer');
  if (!pane || !a4 || !container) return;

  const availableWidth = pane.clientWidth - 44;
  const baseWidth = 794;

  if (!userAdjustedZoom || forceAuto) {
    let autoScale = availableWidth / baseWidth;
    autoScale = Math.min(1.0, Math.max(0.42, autoScale));
    currentScale = Math.round(autoScale * 100) / 100;
    if (forceAuto) userAdjustedZoom = false;
  }

  a4.style.transform = `scale(${currentScale})`;
  container.style.width = `${Math.round(baseWidth * currentScale)}px`;
  container.style.height = `${Math.round((a4.offsetHeight || 1123) * currentScale + 20)}px`;
  const zoomText = document.getElementById('zoomLevel');
  if (zoomText) zoomText.textContent = `${Math.round(currentScale * 100)}%`;
}

function adjustZoom(delta) {
  userAdjustedZoom = true;
  currentScale = Math.round(Math.min(1.3, Math.max(0.4, currentScale + delta)) * 100) / 100;
  fitA4Preview(false);
}

function resetZoom() {
  fitA4Preview(true);
}

window.addEventListener('resize', () => { if (!userAdjustedZoom) fitA4Preview(); });

/* Avatar Upload */
document.getElementById('avatarFileInput').addEventListener('change', function() {
  if (!this.files || !this.files[0]) return;
  const formData = new FormData();
  formData.append('avatar_file', this.files[0]);
  formData.append('_token', '{{ csrf_token() }}');

  toastr.info('Đang tải ảnh đại diện...');
  $.ajax({
    url: '{{ route("cv.uploadAvatar") }}',
    type: 'POST',
    data: formData,
    processData: false,
    contentType: false,
    success: function(res) {
      if (res.status) {
        document.getElementById('avatarPreview').src = res.avatar_url;
        document.getElementById('cv_avatar_url').value = res.avatar_url;
        renderPreview();
        toastr.success(res.message);
      } else {
        toastr.error(res.message);
      }
    },
    error: function() { toastr.error('Lỗi khi tải ảnh lên.'); }
  });
});

/* Save CV (Persists all 11 sections + meta into existing Resumes schema) */
function saveCv(callback) {
  const packedProjects = [
    {
      type: '_meta',
      lang: document.getElementById('cv_lang').value || 'vi',
      font: document.getElementById('cv_font_family').value || 'Lexend',
      hobby: (document.getElementById('f_hobby').value || '').trim(),
      show_qr: (document.getElementById('cv_show_qr')?.value || '1') === '1'
    },
    ...getProjectsData(),
    ...getActivitiesData(),
    ...getLanguagesData(),
    ...getReferencesData()
  ];

  const payload = {
    _token: '{{ csrf_token() }}',
    resume_id: document.getElementById('resume_id').value,
    title: (document.getElementById('cv_title').value || '').trim() || 'CV Ứng Tuyển',
    fullname: (document.getElementById('f_fullname').value || '').trim(),
    candidate_title: (document.getElementById('f_candidate_title').value || '').trim() || 'Ứng viên tiềm năng',
    email: (document.getElementById('f_email').value || '').trim(),
    phone: (document.getElementById('f_phone').value || '').trim(),
    birthday: (document.getElementById('f_birthday').value || '').trim(),
    gender: document.getElementById('f_gender').value,
    address: (document.getElementById('f_address').value || '').trim(),
    website: (document.getElementById('f_website').value || '').trim(),
    objective: (document.getElementById('f_objective').value || '').trim(),
    avatar: document.getElementById('cv_avatar_url').value,
    theme_color: document.getElementById('cv_theme_color').value,
    template: document.getElementById('cv_template_key').value,
    experience_data: JSON.stringify(getExpData()),
    education_data: JSON.stringify(getEduData()),
    skills_data: JSON.stringify(getSkillsData()),
    projects_data: JSON.stringify(packedProjects),
    certifications_data: JSON.stringify(getCertsData()),
  };

  $.ajax({
    url: '{{ route("cv.save") }}',
    type: 'POST',
    data: payload,
    dataType: 'json',
    success: function(res) {
      if (res.status) {
        document.getElementById('resume_id').value = res.resume_id;
        toastr.success('Đã lưu CV thành công!');
        if (typeof callback === 'function') callback(res);
      } else if (res.require_login) {
        toastr.warning(res.message);
        setTimeout(() => { window.location.href = '{{ route("account.login") }}'; }, 1500);
      } else if (res.errors) {
        toastr.error(Object.values(res.errors)[0][0]);
      }
    },
    error: function() { toastr.error('Không thể kết nối máy chủ để lưu CV.'); }
  });
}

let lastAiObjectiveSuggestion = '';

function toggleCvQr() {
  const inp = document.getElementById('cv_show_qr');
  const nextVal = inp.value === '1' ? '0' : '1';
  inp.value = nextVal;
  document.getElementById('qrLabel').textContent = nextVal === '1' ? 'QR: Bật' : 'QR: Tắt';
  const icon = document.getElementById('qrIcon');
  icon.classList.toggle('text-success', nextVal === '1');
  icon.classList.toggle('text-muted', nextVal !== '1');
  renderPreview();
}

function applyAiObjective() {
  if (!lastAiObjectiveSuggestion) return;
  const objEl = document.getElementById('f_objective');
  if (objEl) {
    objEl.value = lastAiObjectiveSuggestion;
    renderPreview();
    if (typeof toastr !== 'undefined') toastr.success('Đã áp dụng Mục tiêu nghề nghiệp AI gợi ý vào CV!');
  }
}

function runAiCvReview() {
  const modalEl = document.getElementById('aiCvReviewModal');
  const bodyEl = document.getElementById('aiReviewBody');
  const bsModal = window.bootstrap ? bootstrap.Modal.getOrCreateInstance(modalEl) : null;
  if (bsModal) bsModal.show();

  bodyEl.innerHTML = `
    <div class="text-center py-5">
      <div class="spinner-border text-success mb-3" role="status"></div>
      <div class="fw-semibold text-dark">AI đang phân tích & chấm điểm CV của bạn...</div>
      <div class="text-muted small mt-1">Đang kiểm tra bố cục, số liệu KPI và mật độ từ khóa ATS</div>
    </div>
  `;

  $.ajax({
    url: '{{ route("cv.aiReview") }}',
    type: 'POST',
    data: {
      _token: '{{ csrf_token() }}',
      resume_id: document.getElementById('resume_id').value,
      fullname: (document.getElementById('f_fullname').value || '').trim(),
      candidate_title: (document.getElementById('f_candidate_title').value || '').trim(),
      email: (document.getElementById('f_email').value || '').trim(),
      phone: (document.getElementById('f_phone').value || '').trim(),
      address: (document.getElementById('f_address').value || '').trim(),
      website: (document.getElementById('f_website').value || '').trim(),
      objective: (document.getElementById('f_objective').value || '').trim(),
      experience_data: JSON.stringify(getExpData()),
      education_data: JSON.stringify(getEduData()),
      projects_only: JSON.stringify(getProjectsData()),
      skills_data: JSON.stringify(getSkillsData()),
      certifications_data: JSON.stringify(getCertsData())
    },
    dataType: 'json',
    success: function(res) {
      if (!res.status || !res.review) {
        bodyEl.innerHTML = '<div class="alert alert-danger mb-0">Không thể phân tích CV lúc này, vui lòng thử lại.</div>';
        return;
      }
      const r = res.review;
      lastAiObjectiveSuggestion = r.rewritten_objective || '';
      const scoreColor = r.overall_score >= 80 ? '#00b14f' : (r.overall_score >= 60 ? '#0284c7' : '#ea580c');

      const criteriaHtml = (r.criteria || []).map(c => {
        const pct = Math.min(100, Math.round((c.score / (c.max || 25)) * 100));
        return `
          <div class="mb-2">
            <div class="d-flex justify-content-between small fw-semibold mb-1">
              <span>${esc(c.label)}</span>
              <span style="color:${scoreColor};">${c.score}/${c.max}</span>
            </div>
            <div style="height:6px; background:#e2e8f0; border-radius:99px; overflow:hidden;">
              <div style="width:${pct}%; height:100%; background:${scoreColor};"></div>
            </div>
          </div>
        `;
      }).join('');

      const strengthsHtml = (r.strengths || []).map(s =>
        `<li class="mb-1.5"><i class="fa fa-check-circle text-success me-1.5"></i> ${esc(s)}</li>`
      ).join('');

      const improvementsHtml = (r.improvements || []).map(s =>
        `<li class="mb-1.5"><i class="fa fa-exclamation-triangle text-warning me-1.5"></i> ${esc(s)}</li>`
      ).join('');

      bodyEl.innerHTML = `
        <div class="row g-3 align-items-center mb-4 pb-3 border-bottom">
          <div class="col-md-4 text-center">
            <div style="width:110px; height:110px; border-radius:50%; border:7px solid ${scoreColor}; display:inline-flex; flex-direction:column; align-items:center; justify-content:center; background:#f8fafc;">
              <span style="font-size:30px; font-weight:900; color:${scoreColor}; line-height:1;">${r.overall_score}</span>
              <span style="font-size:11px; color:#64748b; font-weight:600;">/ 100 điểm</span>
            </div>
            <div class="fw-bold mt-2" style="color:${scoreColor}; font-size:15px;">Xếp loại: ${esc(r.grade)}</div>
            <div class="text-muted" style="font-size:11.5px;">Đã phân tích bằng ${r.ai_source === 'gemini' ? 'AI' : 'hệ thống ATS'}</div>
          </div>
          <div class="col-md-8">${criteriaHtml}</div>
        </div>

        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <div class="p-3 rounded-3 h-100" style="background:#f0fdf4; border:1px solid #bbf7d0;">
              <div class="fw-bold text-success mb-2" style="font-size:13.5px;">Điểm mạnh nổi bật</div>
              <ul class="list-unstyled mb-0" style="font-size:12.5px; color:#1e293b;">${strengthsHtml}</ul>
            </div>
          </div>
          <div class="col-md-6">
            <div class="p-3 rounded-3 h-100" style="background:#fffbeb; border:1px solid #fde68a;">
              <div class="fw-bold text-warning mb-2" style="font-size:13.5px; color:#b45309 !important;">Cần tối ưu để tăng tỷ lệ đậu</div>
              <ul class="list-unstyled mb-0" style="font-size:12.5px; color:#1e293b;">${improvementsHtml}</ul>
            </div>
          </div>
        </div>

        ${lastAiObjectiveSuggestion ? `
          <div class="p-3 rounded-3" style="background:#f8fafc; border:1px solid #cbd5e1;">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
              <span class="fw-bold text-dark" style="font-size:13px;"><i class="fa fa-lightbulb-o text-success me-1"></i> Gợi ý viết lại Mục tiêu nghề nghiệp chuyên nghiệp hơn:</span>
              <button type="button" class="btn btn-sm btn-success rounded-pill px-3 fw-semibold" style="background:#00b14f; border-color:#00b14f; font-size:12px;" onclick="applyAiObjective()">
                <i class="fa fa-check me-1"></i> Áp dụng ngay vào CV
              </button>
            </div>
            <div style="font-size:12.8px; color:#334155; line-height:1.6;">"${esc(lastAiObjectiveSuggestion)}"</div>
          </div>
        ` : ''}
      `;
    },
    error: function() {
      bodyEl.innerHTML = '<div class="alert alert-danger mb-0">Lỗi kết nối tới máy chủ AI. Vui lòng thử lại sau.</div>';
    }
  });
}

function openAiWriteCvModal() {
  const curTitle = document.getElementById('f_candidate_title')?.value?.trim() || '';
  const posInput = document.getElementById('aiGenPosition');
  if (posInput && !posInput.value.trim() && curTitle) {
    posInput.value = curTitle;
  }
  document.getElementById('aiWriteCvStatus')?.classList.add('d-none');
  const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('aiWriteCvModal'));
  modal.show();
  setTimeout(() => posInput?.focus(), 200);
}

function submitAiWriteCv() {
  const position = (document.getElementById('aiGenPosition')?.value || '').trim();
  if (position.length < 2) {
    if (typeof toastr !== 'undefined') toastr.warning('Vui lòng nhập vị trí muốn ứng tuyển!');
    document.getElementById('aiGenPosition')?.focus();
    return;
  }

  const $btn = $('#btnSubmitAiWriteCv');
  const oldHtml = $btn.html();
  $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Đang viết CV...');
  $('#aiWriteCvStatus').removeClass('d-none');

  $.ajax({
    url: '{{ route("cv.aiGenerate") }}',
    type: 'POST',
    dataType: 'json',
    data: {
      _token: '{{ csrf_token() }}',
      target_position: position,
      experience_level: document.getElementById('aiGenLevel')?.value || '',
      background_notes: document.getElementById('aiGenNotes')?.value || '',
      lang: document.getElementById('cv_lang')?.value || 'vi',
      fullname: document.getElementById('f_fullname')?.value || ''
    },
    success: function(res) {
      $btn.prop('disabled', false).html(oldHtml);
      $('#aiWriteCvStatus').addClass('d-none');

      if (!res.status || !res.data) {
        if (typeof toastr !== 'undefined') toastr.error(res.message || 'AI chưa tạo được nội dung CV.');
        return;
      }

      const d = res.data;

      if (d.candidate_title) {
        document.getElementById('f_candidate_title').value = d.candidate_title;
      }
      if (d.objective) {
        document.getElementById('f_objective').value = d.objective;
      }

      // 1. Kinh nghiệm làm việc
      if (Array.isArray(d.experiences) && d.experiences.length) {
        const expWrap = document.getElementById('exp_list');
        expWrap.innerHTML = '';
        d.experiences.forEach(item => {
          addCard('exp');
          const card = expWrap.lastElementChild;
          if (!card) return;
          card.querySelector('.exp-position').value = item.position || '';
          card.querySelector('.exp-company').value = item.company || '';
          card.querySelector('.exp-period').value = item.period || '';
          card.querySelector('.exp-desc').value = item.description || '';
        });
      }

      // 2. Học vấn
      if (Array.isArray(d.educations) && d.educations.length) {
        const eduWrap = document.getElementById('edu_list');
        eduWrap.innerHTML = '';
        d.educations.forEach(item => {
          addCard('edu');
          const card = eduWrap.lastElementChild;
          if (!card) return;
          card.querySelector('.edu-school').value = item.school || '';
          card.querySelector('.edu-major').value = item.major || '';
          card.querySelector('.edu-period').value = item.period || '';
          card.querySelector('.edu-desc').value = item.description || '';
        });
      }

      // 3. Dự án tiêu biểu
      if (Array.isArray(d.projects) && d.projects.length) {
        const projWrap = document.getElementById('proj_list');
        projWrap.innerHTML = '';
        d.projects.forEach(item => {
          addCard('proj');
          const card = projWrap.lastElementChild;
          if (!card) return;
          card.querySelector('.proj-name').value = item.name || '';
          card.querySelector('.proj-role').value = item.role || '';
          card.querySelector('.proj-period').value = item.period || '';
          card.querySelector('.proj-desc').value = item.description || '';
        });
      }

      // 4. Kỹ năng
      if (Array.isArray(d.skills) && d.skills.length) {
        const skWrap = document.getElementById('skill_list');
        skWrap.innerHTML = '';
        d.skills.forEach(item => {
          addSkill();
          const row = skWrap.lastElementChild;
          if (!row) return;
          const lvl = parseInt(item.level, 10) || 80;
          row.querySelector('.skill-name').value = item.name || '';
          row.querySelector('.skill-range').value = lvl;
          row.querySelector('.skill-pct').textContent = lvl + '%';
        });
      }

      // 5. Ngoại ngữ
      if (Array.isArray(d.languages) && d.languages.length) {
        const lgWrap = document.getElementById('lang_list');
        lgWrap.innerHTML = '';
        d.languages.forEach(item => {
          addLanguage();
          const row = lgWrap.lastElementChild;
          if (!row) return;
          row.querySelector('.lang-name').value = item.name || '';
          row.querySelector('.lang-level').value = item.level || '';
        });
      }

      // 6. Chứng chỉ / Giải thưởng
      if (Array.isArray(d.certifications) && d.certifications.length) {
        const certWrap = document.getElementById('cert_list');
        certWrap.innerHTML = '';
        d.certifications.forEach(item => {
          addCard('cert');
          const card = certWrap.lastElementChild;
          if (!card) return;
          card.querySelector('.cert-name').value = item.name || '';
          card.querySelector('.cert-org').value = item.org || '';
          card.querySelector('.cert-year').value = item.year || '';
        });
      }

      bindPanelInputs();
      renderPreview();
      setTimeout(() => fitA4Preview(false), 60);

      bootstrap.Modal.getOrCreateInstance(document.getElementById('aiWriteCvModal')).hide();
      if (typeof toastr !== 'undefined') {
        toastr.success('AI đã soạn xong nội dung CV! Bạn hãy rà soát và chỉnh lại cho đúng thông tin thực tế rồi bấm Lưu CV nhé.');
      }
    },
    error: function(xhr) {
      $btn.prop('disabled', false).html(oldHtml);
      $('#aiWriteCvStatus').addClass('d-none');
      const msg = (xhr.responseJSON && xhr.responseJSON.message)
        ? xhr.responseJSON.message
        : 'Không thể kết nối tới AI lúc này, vui lòng thử lại sau.';
      if (typeof toastr !== 'undefined') toastr.error(msg);
    }
  });
}

document.getElementById('btnSaveCv')?.addEventListener('click', () => saveCv());
document.getElementById('btnExportPdf')?.addEventListener('click', () => {
  saveCv(res => window.open('{{ url("/cv-print") }}/' + res.resume_id + '?print=1', '_blank'));
});

renderPreview();
setTimeout(fitA4Preview, 60);
window.addEventListener('load', fitA4Preview);
</script>
@endsection
