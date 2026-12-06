@extends('front.layouts.app')

@section('main')
  <style>
    /* ===== AI CHAT JOB SEARCH HERO BOX (COMPACT & CLEAN) ===== */
    .tw-ai-search-box {
      background: #ffffff;
      border: 1px solid #dcfce7;
      border-left: 3.5px solid #00b14f;
      border-radius: 10px;
      padding: 12px 16px;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
      margin-bottom: 18px;
    }
    .tw-ai-search-header {
      display: flex;
      align-items: center;
      gap: 8px;
      flex-wrap: wrap;
    }
    .tw-ai-badge {
      display: inline-block;
      background: #ecfdf5;
      color: #047857;
      border: 1px solid #a7f3d0;
      padding: 2px 8px;
      border-radius: 12px;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.02em;
    }
    .tw-ai-subtitle {
      font-size: 12px;
      color: #64748b;
    }
    .tw-ai-input-wrap {
      margin: 8px 0 6px;
    }
    .tw-ai-input-group {
      display: flex;
      position: relative;
      align-items: center;
      gap: 6px;
    }
    .tw-ai-input {
      width: 100%;
      height: 36px;
      border: 1px solid #cbd5e1;
      border-radius: 6px;
      padding: 6px 12px 6px 32px;
      font-size: 13px;
      background: #f8fafc;
      color: #0f172a;
      outline: none;
      transition: all 0.2s ease;
    }
    .tw-ai-input:focus {
      background: #ffffff;
      border-color: #00b14f;
      box-shadow: 0 0 0 2px rgba(0, 177, 79, 0.15);
    }
    .tw-ai-input-icon {
      position: absolute;
      left: 10px;
      width: 14px;
      height: 14px;
      color: #00b14f;
      pointer-events: none;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .tw-ai-input-icon svg {
      width: 100%;
      height: 100%;
    }
    .tw-ai-submit-btn {
      height: 36px;
      padding: 0 14px;
      background: #00b14f;
      color: #ffffff;
      border: none;
      border-radius: 6px;
      font-size: 12.5px;
      font-weight: 600;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 4px;
      white-space: nowrap;
      transition: all 0.2s ease;
    }
    .tw-ai-submit-btn:hover {
      background: #009643;
    }
    .tw-ai-chips {
      display: flex;
      gap: 6px;
      flex-wrap: wrap;
      align-items: center;
      margin-top: 4px;
    }
    .tw-ai-chips-label {
      font-size: 11.5px;
      color: #94a3b8;
      font-weight: 500;
    }
    .tw-ai-chip {
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: 12px;
      padding: 2px 8px;
      font-size: 11.5px;
      color: #475569;
      cursor: pointer;
      transition: all 0.15s ease;
    }
    .tw-ai-chip:hover {
      background: #ecfdf5;
      border-color: #86efac;
      color: #047857;
    }

    /* Kết quả trả về của AI */
    .tw-ai-results {
      background: #fcfdfd;
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      padding: 10px 14px;
      margin-top: 10px;
      animation: fadeIn 0.25s ease;
    }
    .tw-ai-results-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 8px;
      padding-bottom: 6px;
      border-bottom: 1px solid #f1f5f9;
      font-size: 12.5px;
      font-weight: 600;
      color: #0f172a;
    }
    .tw-ai-close-btn {
      background: transparent;
      border: none;
      font-size: 13px;
      color: #94a3b8;
      cursor: pointer;
      padding: 1px 5px;
      border-radius: 3px;
    }
    .tw-ai-close-btn:hover {
      color: #334155;
      background: #f1f5f9;
    }
    .tw-ai-reply-text {
      font-size: 12.5px;
      line-height: 1.5;
      color: #334155;
      margin-bottom: 10px;
    }
    .tw-ai-jobs-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
      gap: 8px;
    }
    .tw-ai-job-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 6px;
      padding: 8px 10px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      transition: all 0.15s ease;
    }
    .tw-ai-job-card:hover {
      border-color: #86efac;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
    }
    .tw-ai-job-title {
      font-size: 12.5px;
      font-weight: 600;
      color: #0f172a;
      margin-bottom: 2px;
      text-decoration: none;
      display: -webkit-box;
      -webkit-line-clamp: 1;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
    .tw-ai-job-title:hover {
      color: #00b14f;
    }
    .tw-ai-job-company {
      font-size: 11.5px;
      color: #64748b;
      margin-bottom: 6px;
      display: -webkit-box;
      -webkit-line-clamp: 1;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
    .tw-ai-job-meta {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 11.5px;
    }
    .tw-ai-salary {
      font-weight: 700;
      color: #00b14f;
    }
    .tw-ai-loc {
      color: #64748b;
      font-size: 11px;
    }
    .tw-ai-card-btn {
      font-size: 11px;
      padding: 3px 8px;
      border-radius: 4px;
      background: #00b14f;
      color: #fff;
      text-decoration: none;
      font-weight: 600;
      display: block;
      margin-top: 6px;
      text-align: center;
      transition: background 0.15s ease;
    }
    .tw-ai-card-btn:hover {
      background: #009643;
      color: #fff;
    }
    .tw-ai-actions {
      margin-top: 8px;
      padding-top: 6px;
      border-top: 1px solid #f1f5f9;
      display: flex;
      gap: 8px;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
    }
    .tw-ai-filter-hint {
      font-size: 11.5px;
      color: #64748b;
    }
    .tw-ai-action-btn {
      font-size: 11.5px;
      padding: 4px 10px;
      border-radius: 4px;
    }
    @media (max-width: 768px) {
      .tw-ai-input-group {
        flex-direction: column;
      }
      .tw-ai-submit-btn {
        width: 100%;
        justify-content: center;
      }
    }

    /* ===== HORIZONTAL SEARCH & FILTER BAR ===== */
    .tw-ai-submit-btn {
      font-size: 13.5px !important;
      font-weight: 600 !important;
    }
    .tw-ai-submit-btn span,
    .tw-horizontal-filter-card span {
      font-size: inherit !important;
    }
    .tw-horizontal-filter-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 12px;
      padding: 14px 18px;
      box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04);
      margin-bottom: 18px;
    }
    .tw-filter-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 12px;
      padding-bottom: 8px;
      border-bottom: 1px solid #f1f5f9;
    }
    .tw-filter-heading {
      font-size: 14px !important;
      font-weight: 700 !important;
      color: #0f172a !important;
      display: flex;
      align-items: center;
      gap: 7px;
      margin: 0 !important;
      padding: 0 !important;
    }
    .tw-filter-heading::after {
      display: none !important;
      content: none !important;
    }
    .tw-filter-btn-wrap .btn {
      font-size: 13.5px !important;
      font-weight: 600 !important;
      padding: 0 20px !important;
      gap: 7px !important;
    }
    .tw-filter-primary-row {
      display: grid;
      grid-template-columns: 2fr 1.3fr 1.3fr 1.2fr auto;
      gap: 10px;
      align-items: center;
    }
    @media (max-width: 991px) {
      .tw-filter-primary-row {
        grid-template-columns: 1fr 1fr;
      }
      .tw-filter-btn-wrap {
        grid-column: 1 / -1;
      }
    }
    @media (max-width: 576px) {
      .tw-filter-primary-row {
        grid-template-columns: 1fr;
      }
    }
    .tw-input-with-icon {
      position: relative;
      display: flex;
      align-items: center;
    }
    .tw-input-with-icon .tw-input-icon {
      position: absolute;
      left: 12px;
      top: 50%;
      transform: translateY(-50%);
      color: #00b14f;
      font-size: 13px;
      pointer-events: none;
      z-index: 2;
    }
    .tw-input-with-icon .form-control,
    .tw-input-with-icon .form-select {
      padding-left: 34px !important;
      height: 42px;
      border-radius: 8px;
      font-size: 13px;
      border: 1px solid #cbd5e1;
      background-color: #f8fafc;
      color: #0f172a;
      transition: all 0.2s ease;
    }
    .tw-input-with-icon .form-control:focus,
    .tw-input-with-icon .form-select:focus {
      background-color: #ffffff;
      border-color: #00b14f;
      box-shadow: 0 0 0 2px rgba(0, 177, 79, 0.15);
    }
    .tw-filter-advanced-row {
      background: #f8fafc;
      border-radius: 8px;
      padding: 12px 14px;
      margin-top: 12px;
      border: 1px dashed #cbd5e1;
    }
    .tw-filter-sublabel {
      font-size: 11.5px;
      font-weight: 600;
      color: #475569;
      margin-bottom: 4px;
      display: block;
    }
    .tw-job-type-pill {
      display: inline-flex;
      align-items: center;
      padding: 4px 10px;
      font-size: 11.5px;
      border-radius: 16px;
      background: #ffffff;
      border: 1px solid #cbd5e1;
      color: #334155;
      cursor: pointer;
      transition: all 0.15s ease;
      user-select: none;
      margin-bottom: 2px;
    }
    .tw-job-type-pill:hover,
    .tw-job-type-pill.active {
      background: #ecfdf5;
      border-color: #00b14f;
      color: #00b14f;
      font-weight: 600;
    }
    /* Dark mode styles */
    html.dark .tw-horizontal-filter-card {
      background: #1e293b;
      border-color: #334155;
    }
    html.dark .tw-filter-header {
      border-bottom-color: #334155;
    }
    html.dark .tw-filter-heading {
      color: #f1f5f9;
    }
    html.dark .tw-input-with-icon .form-control,
    html.dark .tw-input-with-icon .form-select {
      background-color: #0f172a;
      border-color: #334155;
      color: #f1f5f9;
    }
    html.dark .tw-input-with-icon .tw-input-icon {
      color: #10b981;
    }
    html.dark .tw-filter-advanced-row {
      background: #0f172a;
      border-color: #334155;
    }
    html.dark .tw-filter-sublabel {
      color: #94a3b8;
    }
    html.dark .tw-job-type-pill {
      background: #1e293b;
      border-color: #334155;
      color: #cbd5e1;
    }
    html.dark .tw-job-type-pill:hover,
    html.dark .tw-job-type-pill.active {
      background: #064e3b;
      border-color: #059669;
      color: #6ee7b7;
    }
  </style>

  <section class="tw-section tw-section-alt" style="padding-top: var(--sp-6);">
    <div class="container">
      
      <!-- Breadcrumb -->
      <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb mb-0" style="font-size: var(--text-sm);">
          <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Trang chủ</a></li>
          <li class="breadcrumb-item active text-dark fw-medium" aria-current="page">Tìm việc làm</li>
        </ol>
      </nav>

      {{-- ===== HỘP CHAT AI TÌM VIỆC LÀM NHANH (COMPACT) ===== --}}
      <div class="tw-ai-search-box">
        <div class="tw-ai-search-header">
          <span class="tw-ai-badge">Trợ lý AI</span>
          <span class="tw-ai-subtitle">Mô tả công việc mong muốn để AI gợi ý nhanh</span>
        </div>

        <form id="aiSearchForm" class="tw-ai-input-wrap">
          <div class="tw-ai-input-group">
            <span class="tw-ai-input-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
              </svg>
            </span>
            <input type="text" id="aiSearchInput" class="tw-ai-input" 
              placeholder="Nhập yêu cầu: Ví dụ: Lập trình PHP ở Hà Nội lương > 15 triệu..." autocomplete="off">
            <button type="submit" class="tw-ai-submit-btn" id="aiSearchBtn">
              <span>Tìm kiếm</span>
            </button>
          </div>
        </form>

        <div class="tw-ai-chips">
          <span class="tw-ai-chips-label">Gợi ý:</span>
          <button type="button" class="tw-ai-chip" data-prompt="Lập trình viên PHP Laravel">Lập trình Laravel</button>
          <button type="button" class="tw-ai-chip" data-prompt="Việc làm tại Hà Nội lương trên 15 triệu">Hà Nội > 15 triệu</button>
          <button type="button" class="tw-ai-chip" data-prompt="Việc làm tại Thành phố Hồ Chí Minh">TP. Hồ Chí Minh</button>
          <button type="button" class="tw-ai-chip" data-prompt="Kế toán">Kế toán</button>
          <button type="button" class="tw-ai-chip" data-prompt="Việc làm thực tập mới ra trường">Thực tập / Mới ra trường</button>
        </div>

        {{-- Khung hiển thị kết quả AI --}}
        <div id="aiSearchResults" class="tw-ai-results" style="display: none;">
          <div class="tw-ai-results-header">
            <span>Gợi ý việc làm phù hợp:</span>
            <button type="button" id="aiCloseResults" class="tw-ai-close-btn" title="Đóng">✕</button>
          </div>
          
          <div id="aiReplyText" class="tw-ai-reply-text"></div>
          
          <div id="aiJobsList" class="tw-ai-jobs-grid"></div>

          <div class="tw-ai-actions">
            <div id="aiFilterHint" class="tw-ai-filter-hint"></div>
            <div class="d-flex gap-2">
              <button type="button" id="aiApplyFilterBtn" class="btn btn-sm btn-outline-success tw-ai-action-btn">
                Lọc danh sách bên dưới
              </button>
              <button type="button" id="aiOpenFullChatBtn" class="btn btn-sm btn-success tw-ai-action-btn">
                Hỏi thêm AI
              </button>
            </div>
          </div>
        </div>
      </div>

      @php
        $salary = Request::get('salary_range', '');
        $exp = Request::get('experience', '');
        $level = Request::get('job_level', '');
        $currentProv = Request::get('province', '');
        $currentCareer = Request::get('career', '');
        $hasAdvanced = !empty($exp) || !empty($level) || !empty($jobTypeArray);
        $hasAnyFilter = !empty(Request::get('keyword')) || !empty($currentProv) || !empty($currentCareer) || !empty($salary) || !empty($exp) || !empty($level) || !empty($jobTypeArray);
      @endphp

      {{-- ===== THANH BỘ LỌC NGANG TÌM KIẾM ĐA TIÊU CHÍ (HORIZONTAL FILTER BAR) ===== --}}
      <div class="tw-horizontal-filter-card">
        <form action="{{ route('jobs') }}" method="GET" id="searchForm">
          <input type="hidden" name="sort" id="form_sort" value="{{ Request::get('sort', '1') }}">

          <div class="tw-filter-header">
            <h2 class="tw-filter-heading">
              <i class="fa fa-sliders text-success"></i>
              <span>Bộ lọc tìm kiếm tiêu chuẩn</span>
            </h2>
            <div class="d-flex align-items-center gap-3">
              <button type="button" id="toggleAdvancedFiltersBtn" class="btn btn-sm btn-link text-decoration-none text-muted p-0" style="font-size: 12.5px;">
                <i class="fa fa-filter me-1 text-success"></i><span id="advBtnText">{{ $hasAdvanced ? 'Thu gọn bộ lọc nâng cao' : 'Thêm tiêu chí lọc (Kinh nghiệm, Cấp bậc...)' }}</span>
                <i class="fa fa-chevron-{{ $hasAdvanced ? 'up' : 'down' }} ms-1" style="font-size: 10px;"></i>
              </button>
              @if ($hasAnyFilter)
                <a href="{{ route('jobs') }}" class="small text-decoration-none text-danger fw-medium" style="font-size: 12px;">
                  <i class="fa fa-refresh me-1"></i>Xóa lọc
                </a>
              @endif
            </div>
          </div>

          <!-- Primary Filters Row -->
          <div class="tw-filter-primary-row">
            <!-- Keyword -->
            <div class="tw-input-with-icon">
              <i class="fa fa-search tw-input-icon"></i>
              <input value="{{ Request::get('keyword') }}" type="text" name="keyword" id="keyword"
                placeholder="Vị trí, kỹ năng, công ty..." class="form-control">
            </div>

            <!-- Province -->
            <div class="tw-input-with-icon">
              <i class="fa fa-map-marker tw-input-icon"></i>
              <select class="form-select" id="province" name="province">
                <option value="">Tất cả địa điểm</option>
                @if(!empty($provinces))
                  @foreach ($provinces as $p)
                    <option value="{{ $p['full_name'] }}" {{ ($currentProv == $p['full_name'] || $currentProv == $p['name'] || $currentProv == $p['id']) ? 'selected' : '' }}>
                      {{ $p['full_name'] }}
                    </option>
                  @endforeach
                @endif
              </select>
            </div>

            <!-- Career -->
            <div class="tw-input-with-icon">
              <i class="fa fa-briefcase tw-input-icon"></i>
              <select name="career" id="career" class="form-select">
                <option value="">Tất cả ngành nghề</option>
                @if ($careers->isNotEmpty())
                  @foreach ($careers as $career)
                    <option {{ $currentCareer == $career->id ? 'selected' : '' }} value="{{ $career->id }}">
                      {{ $career->name }}
                    </option>
                  @endforeach
                @endif
              </select>
            </div>

            <!-- Salary Range -->
            <div class="tw-input-with-icon">
              <i class="fa fa-money tw-input-icon"></i>
              <select name="salary_range" id="salary_range" class="form-select">
                <option value="" {{ $salary == '' ? 'selected' : '' }}>Tất cả mức lương</option>
                <option value="under_10" {{ $salary == 'under_10' ? 'selected' : '' }}>Dưới 10 triệu</option>
                <option value="10_15" {{ $salary == '10_15' ? 'selected' : '' }}>10 - 15 triệu</option>
                <option value="15_20" {{ $salary == '15_20' ? 'selected' : '' }}>15 - 20 triệu</option>
                <option value="20_25" {{ $salary == '20_25' ? 'selected' : '' }}>20 - 25 triệu</option>
                <option value="above_25" {{ $salary == 'above_25' ? 'selected' : '' }}>Trên 25 triệu</option>
                <option value="negotiable" {{ $salary == 'negotiable' ? 'selected' : '' }}>Thỏa thuận</option>
              </select>
            </div>

            <!-- Submit button -->
            <div class="tw-filter-btn-wrap">
              <button type="submit" class="btn btn-success fw-bold w-100 d-flex align-items-center justify-content-center gap-1.5" style="background: #00b14f; border-color: #00b14f; height: 42px; border-radius: 8px;">
                <i class="fa fa-search"></i>
                <span>Tìm kiếm</span>
              </button>
            </div>
          </div>

          <!-- Advanced Filters Row (Expandable) -->
          <div id="advancedFiltersCollapse" class="tw-filter-advanced-row" style="{{ $hasAdvanced ? '' : 'display: none;' }}">
            <div class="row g-3 align-items-center">
              <!-- Experience -->
              <div class="col-lg-3 col-md-6">
                <label class="tw-filter-sublabel" for="experience"><i class="fa fa-graduation-cap me-1 text-muted"></i>Kinh nghiệm:</label>
                <select name="experience" id="experience" class="form-select form-select-sm">
                  <option value="" {{ $exp == '' ? 'selected' : '' }}>Tất cả kinh nghiệm</option>
                  <option value="none" {{ $exp == 'none' ? 'selected' : '' }}>Chưa có kinh nghiệm</option>
                  <option value="under_1" {{ $exp == 'under_1' ? 'selected' : '' }}>Dưới 1 năm</option>
                  <option value="1" {{ $exp == '1' ? 'selected' : '' }}>1 năm</option>
                  <option value="2" {{ $exp == '2' ? 'selected' : '' }}>2 năm</option>
                  <option value="3" {{ $exp == '3' ? 'selected' : '' }}>3 năm</option>
                  <option value="4" {{ $exp == '4' ? 'selected' : '' }}>4 năm</option>
                  <option value="5" {{ $exp == '5' ? 'selected' : '' }}>5 năm</option>
                  <option value="5_plus" {{ $exp == '5_plus' || $exp == '10_plus' ? 'selected' : '' }}>Trên 5 năm</option>
                </select>
              </div>

              <!-- Job Level -->
              <div class="col-lg-3 col-md-6">
                <label class="tw-filter-sublabel" for="job_level"><i class="fa fa-user-circle me-1 text-muted"></i>Cấp bậc:</label>
                <select name="job_level" id="job_level" class="form-select form-select-sm">
                  <option value="" {{ $level == '' ? 'selected' : '' }}>Tất cả cấp bậc</option>
                  <option value="Thực tập" {{ $level == 'Thực tập' ? 'selected' : '' }}>Thực tập sinh</option>
                  <option value="Nhân viên" {{ $level == 'Nhân viên' ? 'selected' : '' }}>Nhân viên / Chuyên viên</option>
                  <option value="Trưởng nhóm" {{ $level == 'Trưởng nhóm' ? 'selected' : '' }}>Trưởng nhóm / Leader</option>
                  <option value="Trưởng phòng" {{ $level == 'Trưởng phòng' ? 'selected' : '' }}>Trưởng / Phó phòng</option>
                  <option value="Giám đốc" {{ $level == 'Giám đốc' ? 'selected' : '' }}>Giám đốc / Quản lý</option>
                </select>
              </div>

              <!-- Job Types -->
              <div class="col-lg-6 col-12">
                <label class="tw-filter-sublabel"><i class="fa fa-clock-o me-1 text-muted"></i>Hình thức làm việc:</label>
                <div class="d-flex flex-wrap gap-2">
                  @if ($jobTypes->isNotEmpty())
                    @foreach ($jobTypes as $jobType)
                      @php $checked = in_array($jobType->id, $jobTypeArray); @endphp
                      <label class="tw-job-type-pill {{ $checked ? 'active' : '' }}">
                        <input type="checkbox" name="job_type[]" value="{{ $jobType->id }}" {{ $checked ? 'checked' : '' }} style="display:none;">
                        <span>{{ $jobType->name }}</span>
                      </label>
                    @endforeach
                  @endif
                </div>
              </div>
            </div>
          </div>

        </form>
      </div>

      {{-- Active Filter Tags --}}
      @if ($hasAnyFilter)
        <div class="d-flex flex-wrap align-items-center gap-2 mb-3 px-1">
          <span class="text-muted small fw-medium" style="font-size: 12px;"><i class="fa fa-filter text-success me-1"></i>Đang áp dụng lọc:</span>
          @if (Request::get('keyword'))
            <span class="badge bg-white text-dark border d-flex align-items-center gap-1.5 py-1 px-2.5 rounded-pill shadow-sm" style="font-size: 12px;">
              Từ khóa: <strong>{{ Request::get('keyword') }}</strong>
              <a href="javascript:void(0);" onclick="$('#keyword').val(''); $('#searchForm').submit();" class="text-danger ms-1 text-decoration-none fw-bold">✕</a>
            </span>
          @endif
          @if ($currentProv)
            <span class="badge bg-white text-dark border d-flex align-items-center gap-1.5 py-1 px-2.5 rounded-pill shadow-sm" style="font-size: 12px;">
              Địa điểm: <strong>{{ $currentProv }}</strong>
              <a href="javascript:void(0);" onclick="$('#province').val(''); $('#searchForm').submit();" class="text-danger ms-1 text-decoration-none fw-bold">✕</a>
            </span>
          @endif
          @if ($currentCareer)
            @php $matchedCareer = $careers->firstWhere('id', $currentCareer); @endphp
            @if ($matchedCareer)
              <span class="badge bg-white text-dark border d-flex align-items-center gap-1.5 py-1 px-2.5 rounded-pill shadow-sm" style="font-size: 12px;">
                Ngành nghề: <strong>{{ $matchedCareer->name }}</strong>
                <a href="javascript:void(0);" onclick="$('#career').val(''); $('#searchForm').submit();" class="text-danger ms-1 text-decoration-none fw-bold">✕</a>
              </span>
            @endif
          @endif
          @if ($salary)
            @php
              $salLabels = [
                'under_10' => 'Dưới 10 triệu',
                '10_15' => '10 - 15 triệu',
                '15_20' => '15 - 20 triệu',
                '20_25' => '20 - 25 triệu',
                'above_25' => 'Trên 25 triệu',
                'negotiable' => 'Thỏa thuận',
              ];
            @endphp
            <span class="badge bg-white text-dark border d-flex align-items-center gap-1.5 py-1 px-2.5 rounded-pill shadow-sm" style="font-size: 12px;">
              Lương: <strong>{{ $salLabels[$salary] ?? $salary }}</strong>
              <a href="javascript:void(0);" onclick="$('#salary_range').val(''); $('#searchForm').submit();" class="text-danger ms-1 text-decoration-none fw-bold">✕</a>
            </span>
          @endif
          @if ($exp)
            <span class="badge bg-white text-dark border d-flex align-items-center gap-1.5 py-1 px-2.5 rounded-pill shadow-sm" style="font-size: 12px;">
              Kinh nghiệm: <strong>{{ $exp }}</strong>
              <a href="javascript:void(0);" onclick="$('#experience').val(''); $('#searchForm').submit();" class="text-danger ms-1 text-decoration-none fw-bold">✕</a>
            </span>
          @endif
          @if ($level)
            <span class="badge bg-white text-dark border d-flex align-items-center gap-1.5 py-1 px-2.5 rounded-pill shadow-sm" style="font-size: 12px;">
              Cấp bậc: <strong>{{ $level }}</strong>
              <a href="javascript:void(0);" onclick="$('#job_level').val(''); $('#searchForm').submit();" class="text-danger ms-1 text-decoration-none fw-bold">✕</a>
            </span>
          @endif
          <a href="{{ route('jobs') }}" class="small text-danger fw-semibold text-decoration-none ms-2" style="font-size: 11.5px;">
            <i class="fa fa-times-circle me-1"></i>Xóa tất cả
          </a>
        </div>
      @endif

      @if (!empty($isRecommendedMode))
        <div class="alert d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3"
          style="background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 12px; color: #065f46; padding: 12px 16px;">
          <div style="font-size: 13.5px;">
            <i class="fa fa-magic me-1.5"></i>
            @if (!empty($recommendedResume))
              <strong>Việc làm dành riêng cho bạn:</strong> Đang lọc theo hồ sơ <strong>"{{ $recommendedResume->title ?? 'CV mặc định' }}"</strong>
              @if (!empty($recommendedResume->candidate_title))
                ({{ $recommendedResume->candidate_title }})
              @endif
            @elseif (Auth::check())
              <strong>Việc làm gợi ý:</strong> Bạn chưa tạo CV Online mặc định — hãy tạo CV để hệ thống đối chiếu kỹ năng chính xác hơn!
            @else
              <strong>Việc làm gợi ý:</strong> Đăng nhập và tạo CV Online để nhận gợi ý cá nhân hóa theo kỹ năng của bạn.
            @endif
          </div>
          <div class="d-flex gap-2">
            @if (Auth::check() && empty($recommendedResume))
              <a href="{{ route('cv.builder') }}" class="btn btn-sm btn-success fw-semibold" style="font-size: 12px;">Tạo CV ngay</a>
            @endif
            <a href="{{ route('jobs') }}" class="btn btn-sm btn-outline-success" style="font-size: 12px;">Xem tất cả việc làm</a>
          </div>
        </div>
      @endif

      @if (!empty($multiCareerNames))
        <div class="alert d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3"
          style="background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 12px; color: #065f46; padding: 12px 16px;">
          <div style="font-size: 13.5px;">
            <i class="fa fa-compass me-1.5"></i>
            <strong>Việc làm phù hợp{{ !empty($mbtiFilter) ? ' nhóm tính cách ' . $mbtiFilter : '' }}:</strong>
            Đang lọc theo {{ count($multiCareerNames) }} ngành nghề do AI gợi ý:
            <strong>{{ implode(', ', $multiCareerNames) }}</strong>
          </div>
          <a href="{{ route('jobs') }}" class="btn btn-sm btn-outline-success" style="font-size: 12px;">Xem tất cả việc làm</a>
        </div>
      @endif

      @if (!empty($isNoCvMode))
        <div class="alert d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3"
          style="background: #ecfeff; border: 1px solid #a5f3fc; border-radius: 12px; color: #155e75; padding: 12px 16px;">
          <div style="font-size: 13.5px;">
            <i class="fa fa-bolt me-1.5"></i>
            <strong>Việc làm không cần CV (Ứng tuyển nhanh):</strong>
            Chỉ cần điền Họ tên, Số điện thoại và kinh nghiệm ngắn gọn trong 30 giây — không bắt buộc file CV.
          </div>
          <a href="{{ route('jobs') }}" class="btn btn-sm btn-outline-info" style="font-size: 12px; color: #0e7490; border-color: #0891b2;">Xem tất cả việc làm</a>
        </div>
      @endif

      <!-- Results Count & Sort bar -->
      <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 pb-3 border-bottom">
        <div>
          <h1 class="h4 fw-bold mb-1" style="color: var(--c-text);">
            {{ !empty($isNoCvMode) ? 'Việc làm không cần CV (Ứng tuyển nhanh)' : (!empty($isRecommendedMode) ? 'Việc làm dành riêng cho bạn' : (Request::boolean('urgent') ? 'Việc làm đang tuyển gấp' : 'Tìm việc làm phù hợp')) }}
          </h1>
          <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
            <span class="text-muted small me-2">
              Tìm thấy <strong style="color: var(--c-brand);">{{ $jobsCount }}</strong> việc làm đang mở tuyển
            </span>
            <a href="{{ route('jobs') }}" class="badge rounded-pill text-decoration-none px-2.5 py-1"
              style="font-size: 11.5px; {{ (!Request::boolean('urgent') && empty($isRecommendedMode) && empty($isNoCvMode)) ? 'background:#00b14f;color:#fff;' : 'background:#f1f5f9;color:#475569;' }}">
              Tất cả
            </a>
            <a href="{{ route('jobs', ['urgent' => 1]) }}" class="badge rounded-pill text-decoration-none px-2.5 py-1"
              style="font-size: 11.5px; {{ Request::boolean('urgent') ? 'background:#ef4444;color:#fff;' : 'background:#fef2f2;color:#b91c1c;border:1px solid #fecaca;' }}">
              <i class="fa fa-bolt me-1"></i>Tuyển gấp
            </a>
            <a href="{{ route('jobs', ['no_cv' => 1]) }}" class="badge rounded-pill text-decoration-none px-2.5 py-1"
              style="font-size: 11.5px; {{ !empty($isNoCvMode) ? 'background:#0891b2;color:#fff;' : 'background:#ecfeff;color:#0e7490;border:1px solid #a5f3fc;' }}">
              <i class="fa fa-paper-plane me-1"></i>Không cần CV
            </a>
            <a href="{{ route('jobs', ['recommended' => 1]) }}" class="badge rounded-pill text-decoration-none px-2.5 py-1"
              style="font-size: 11.5px; {{ !empty($isRecommendedMode) ? 'background:#0284c7;color:#fff;' : 'background:#f0f9ff;color:#0369a1;border:1px solid #bae6fd;' }}">
              Dành riêng cho bạn
            </a>
          </div>
        </div>
        <div class="d-flex align-items-center gap-2 mt-3 mt-md-0">
          <label for="sort" class="text-muted small text-nowrap mb-0">Sắp xếp:</label>
          <select name="sort" id="sort" class="form-select form-select-sm" style="min-width: 140px; border-color: var(--c-border); font-size: var(--text-sm);">
            <option value="1" {{ Request::get('sort') == '1' || !Request::has('sort') ? 'selected' : '' }}>Mới nhất</option>
            <option value="0" {{ Request::get('sort') == '0' ? 'selected' : '' }}>Cũ nhất</option>
          </select>
        </div>
      </div>

      <div class="row g-4">
        <!-- JOB LISTINGS FULL WIDTH -->
        <div class="col-12">
          @if ($jobs->isNotEmpty())
            <div class="row g-3">
              @foreach ($jobs as $job)
                @php
                  $isSaved = in_array($job->id, $savedJobIds);
                  $companyLogo = !empty($job->user && $job->user->image)
                      ? asset('assets/user/profile_picture/thumb/' . $job->user->image)
                      : asset('assets/user/images/logo_web.jpg');
                  $jobUrl = (Auth::check() && Auth::user()->role === 'employer')
                      ? route('JobDetail_employer', $job->id)
                      : route('jobDetail', $job->id);
                @endphp
                <div class="col-lg-6 col-12 d-flex">
                  <div class="tw-job-card w-100">
                    <div class="tw-job-card-top">
                      <a href="{{ $jobUrl }}">
                        <img src="{{ $companyLogo }}" alt="{{ $job->company_name }}" class="tw-job-logo">
                      </a>

                      <div style="flex: 1; min-width: 0;">
                        <a href="{{ $jobUrl }}" class="tw-job-title text-decoration-none d-block text-truncate" title="{{ $job->title }}">
                          {{ $job->title }}
                        </a>
                        <a href="{{ route('company.detail', $job->user_id) }}" class="tw-job-company text-truncate d-inline-block text-decoration-none" title="Xem hồ sơ công ty: {{ $job->company_name }}">
                          {{ $job->company_name }}
                        </a>
                      </div>

                      <a href="javascript:void(0);"
                        class="tw-job-heart ms-auto"
                        onclick="toggleSaveJob({{ $job->id }}, this)"
                        title="{{ $isSaved ? 'Hủy lưu tin' : 'Lưu tin' }}">
                        <i class="fa {{ $isSaved ? 'fa-heart text-danger' : 'fa-heart-o' }}"></i>
                      </a>
                    </div>

                    <div class="tw-job-meta">
                      @php
                        $daysLeftCard = !empty($job->expiration_date)
                          ? \Carbon\Carbon::today()->diffInDays(\Carbon\Carbon::parse($job->expiration_date)->startOfDay(), false)
                          : null;
                        $isExpiredCard = ($daysLeftCard !== null && $daysLeftCard < 0);
                        $isUrgentCard = ($daysLeftCard !== null && $daysLeftCard >= 0 && $daysLeftCard <= 7);
                      @endphp
                      @if ($isExpiredCard)
                        <span class="tw-job-badge" style="background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; font-weight: 700;">
                          <i class="fa fa-ban me-1"></i>Đã hết hạn
                        </span>
                      @else
                        @if (!empty($job->isFeatured))
                          <span class="tw-job-badge" style="background: #fffbeb; color: #b45309; border: 1px solid #fde68a; font-weight: 700;">
                            <i class="fa fa-star text-warning me-1"></i>HOT VIP
                          </span>
                        @endif
                        @if ($isUrgentCard)
                          <span class="tw-job-badge" style="background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; font-weight: 600;">
                            <i class="fa fa-bolt me-1"></i>Tuyển gấp
                          </span>
                        @endif
                        @if (!empty($job->allow_no_cv))
                          <span class="tw-job-badge" style="background: #ecfeff; color: #0e7490; border: 1px solid #a5f3fc; font-weight: 600;">
                            <i class="fa fa-paper-plane me-1"></i>Không cần CV
                          </span>
                        @endif
                      @endif
                      <span class="tw-job-badge tw-badge-salary">
                        {{ !empty($job->salary) ? $job->salary : 'Thỏa thuận' }}
                      </span>
                      @if (!empty($job->province))
                        <span class="tw-job-badge tw-badge-loc">{{ $job->province }}</span>
                      @elseif (!empty($job->wards))
                        <span class="tw-job-badge tw-badge-loc">{{ $job->wards }}</span>
                      @elseif (!empty($job->district))
                        <span class="tw-job-badge tw-badge-loc">{{ $job->district }}</span>
                      @endif

                      @if (!empty($job->experience))
                        <span class="tw-job-badge tw-badge-loc">
                          {{ $job->experience_label }}
                        </span>
                      @endif

                      @if (!empty($job->jobType))
                        <span class="tw-job-badge tw-badge-type">{{ $job->jobType->name }}</span>
                      @endif
                    </div>

                    @if (!empty($job->keywords))
                      <div class="tw-job-tags">
                        @php $keywords = explode(',', $job->keywords); @endphp
                        @foreach ($keywords as $idx => $kw)
                          @if ($idx < 3 && trim($kw) != '')
                            <span class="tw-job-tag">{{ trim($kw) }}</span>
                          @endif
                        @endforeach
                      </div>
                    @endif

                    <div class="tw-job-footer d-flex justify-content-between align-items-center pt-2 border-top mt-auto">
                      <span class="small text-muted" style="font-size: var(--text-xs);">
                        @if ($daysLeftCard !== null)
                          @if ($daysLeftCard > 0)
                            Còn {{ $daysLeftCard }} ngày
                          @elseif ($daysLeftCard === 0)
                            <span class="text-danger fw-semibold">Hết hạn hôm nay</span>
                          @else
                            <span class="text-danger fw-semibold"><i class="fa fa-ban me-1"></i>Đã hết hạn</span>
                          @endif
                        @else
                          Đăng {{ \Carbon\Carbon::parse($job->created_at)->diffForHumans() }}
                        @endif
                      </span>

                      <a href="{{ $jobUrl }}" class="tw-btn tw-btn-outline" style="padding: 4px 12px; font-size: var(--text-xs);">
                        Xem chi tiết
                      </a>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-5 d-flex justify-content-center">
              {{ $jobs->links() }}
            </div>
          @else
            <!-- Empty state -->
            <div class="tw-content-card text-center py-5">
              <h4 class="fw-bold mb-2">Chưa tìm thấy công việc phù hợp</h4>
              <p class="text-muted mx-auto mb-4" style="max-width: 440px;">
                Chưa có việc làm nào khớp với bộ lọc hiện tại. Bạn vui lòng thử thay đổi từ khóa hoặc mở rộng tiêu chí.
              </p>
              <div>
                <a href="{{ route('jobs') }}" class="tw-btn tw-btn-primary">
                  Xem tất cả việc làm
                </a>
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
    $("#searchForm").submit(function(e) {
      e.preventDefault();
      var url = '{{ route('jobs') }}?';

      var keyword = $("#keyword").val().trim();
      var province = $("#province").val();
      var career = $("#career").val();
      var experience = $("#experience").val();
      var jobLevel = $("#job_level").val();
      var salaryRange = $("#salary_range").val() || $("input[name='salary_range']:checked").val() || "";
      var sort = $("#sort").val();

      var checkedJobTypes = $("input:checkbox[name='job_type[]']:checked, input:checkbox[name='job_type']:checked").map(function() {
        return $(this).val();
      }).get();

      if (keyword !== "") {
        url += '&keyword=' + encodeURIComponent(keyword);
      }
      if (province && province !== "") {
        url += '&province=' + encodeURIComponent(province);
      }
      if (career !== "") {
        url += '&career=' + career;
      }
      if (experience !== "") {
        url += '&experience=' + experience;
      }
      if (jobLevel !== "") {
        url += '&job_level=' + encodeURIComponent(jobLevel);
      }
      if (salaryRange && salaryRange !== "") {
        url += '&salary_range=' + salaryRange;
      }
      if (checkedJobTypes.length > 0) {
        url += '&jobType=' + checkedJobTypes.join(',');
      }
      if (sort !== "") {
        url += '&sort=' + sort;
      }

      window.location.href = url;
    });

    $("#sort").change(function() {
      $("#form_sort").val($(this).val());
      $("#searchForm").submit();
    });

    $("#toggleAdvancedFiltersBtn").on('click', function() {
      var collapse = $("#advancedFiltersCollapse");
      collapse.slideToggle(200, function() {
        var isVisible = collapse.is(':visible');
        $("#advBtnText").text(isVisible ? 'Thu gọn bộ lọc nâng cao' : 'Thêm tiêu chí lọc (Kinh nghiệm, Cấp bậc...)');
        $("#toggleAdvancedFiltersBtn").find('i.fa-chevron-up, i.fa-chevron-down')
          .toggleClass('fa-chevron-up fa-chevron-down');
      });
    });

    $(".tw-job-type-pill").on('click', function() {
      var self = $(this);
      setTimeout(function() {
        var isChecked = self.find('input[type="checkbox"]').is(':checked');
        self.toggleClass('active', isChecked);
      }, 20);
    });

    function toggleSaveJob(jobId, element) {
      @if (!Auth::check())
        toastr.warning('Vui lòng đăng nhập để lưu công việc này!');
        setTimeout(function() {
          window.location.href = "{{ route('account.login') }}";
        }, 1200);
        return;
      @endif

      $.ajax({
        url: '{{ route('saveJob') }}',
        type: 'POST',
        data: {
          id: jobId,
          _token: '{{ csrf_token() }}'
        },
        dataType: 'json',
        success: function(response) {
          if (response.status === true) {
            if (response.action === 'saved') {
              $(element).find('i').removeClass('fa-heart-o').addClass('fa-heart text-danger');
              toastr.success(response.message);
            } else {
              $(element).find('i').removeClass('fa-heart text-danger').addClass('fa-heart-o');
              toastr.info(response.message);
            }
          } else {
            toastr.error(response.message || 'Có lỗi xảy ra!');
          }
        },
        error: function() {
          toastr.error('Không thể kết nối đến máy chủ.');
        }
      });
    }

    // ===== XỬ LÝ CHAT AI TÌM VIỆC LÀM (LỰA CHỌN 2) =====
    var currentAiFilterParams = null;

    function executeAiJobSearch(promptText) {
      promptText = $.trim(promptText);
      if (!promptText) return;

      var btn = $("#aiSearchBtn");
      var originalHtml = btn.html();
      btn.prop("disabled", true).html('<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Đang tìm...');

      var sessionId = localStorage.getItem('tw_cskh_session_id') || ('ai_search_' + Date.now());

      $.ajax({
        url: '{{ route('ai.chat') }}',
        type: 'POST',
        data: {
          message: promptText,
          session_id: sessionId,
          _token: '{{ csrf_token() }}'
        },
        dataType: 'json',
        success: function(res) {
          btn.prop("disabled", false).html(originalHtml);

          if (res.status) {
            currentAiFilterParams = res.filter_params || {};

            // Format markdown reply text
            var reply = res.reply || "";
            reply = reply.replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>');
            reply = reply.replace(/\*\*([^*]+)$/g, '<strong>$1</strong>');
            reply = reply.replace(/(?:\r\n|\r|\n)\s*[\*\-]\s+/g, '<br>• ');
            reply = reply.replace(/:\s*[\*\-]\s+/g, ':<br>• ');
            reply = reply.replace(/\[([^\]]+)\]\(([^)]+)\)/g, '<a href="$2" target="_blank" class="fw-semibold text-success text-decoration-underline">$1</a>');
            reply = reply.replace(/\n{2,}/g, '<br>');
            reply = reply.replace(/\n/g, '<br>');
            
            $("#aiReplyText").html(reply);

            // Render danh sách Thẻ việc làm gọn gàng, không icon rườm rà
            var jobsHtml = "";
            if (res.jobs && res.jobs.length > 0) {
              $.each(res.jobs, function(i, job) {
                jobsHtml += `
                  <div class="tw-ai-job-card">
                    <div>
                      <a href="${job.detail_url}" target="_blank" class="tw-ai-job-title" title="${job.title}">
                        ${job.title}
                      </a>
                      <div class="tw-ai-job-company">${job.company_name}</div>
                    </div>
                    <div>
                      <div class="tw-ai-job-meta">
                        <span class="tw-ai-salary">${job.salary}</span>
                        <span class="tw-ai-loc">${job.province}</span>
                      </div>
                      <a href="${job.detail_url}" target="_blank" class="tw-ai-card-btn">
                        Xem chi tiết →
                      </a>
                    </div>
                  </div>
                `;
              });
            }
            $("#aiJobsList").html(jobsHtml);

            // Hiển thị gợi ý bộ lọc rõ ràng, dịch mã nội bộ thành tiếng Việt
            if (currentAiFilterParams && (currentAiFilterParams.keyword || currentAiFilterParams.province || currentAiFilterParams.salary_range)) {
              var hints = [];
              if (currentAiFilterParams.keyword) {
                hints.push('Từ khóa: <strong>' + currentAiFilterParams.keyword + '</strong>');
              }
              if (currentAiFilterParams.province) {
                hints.push('Địa điểm: <strong>' + currentAiFilterParams.province + '</strong>');
              }
              if (currentAiFilterParams.salary_range) {
                var salMap = {
                  'under_10': 'Dưới 10 triệu',
                  '10_15': '10 - 15 triệu',
                  '15_20': '15 - 20 triệu',
                  '20_25': '20 - 25 triệu',
                  'above_25': 'Trên 25 triệu',
                  'negotiable': 'Thỏa thuận',
                  'over_30': 'Trên 25 triệu'
                };
                var salLabel = salMap[currentAiFilterParams.salary_range] || currentAiFilterParams.salary_range;
                hints.push('Mức lương: <strong>' + salLabel + '</strong>');
              }
              $("#aiFilterHint").html('<em>Tiêu chí nhận diện: ' + hints.join(' | ') + '</em>');
              $("#aiApplyFilterBtn").show();
            } else {
              $("#aiFilterHint").html('');
              $("#aiApplyFilterBtn").hide();
            }

            $("#aiSearchResults").slideDown(250);
            $('html, body').animate({
              scrollTop: $("#aiSearchResults").offset().top - 80
            }, 250);
          } else {
            toastr.info(res.reply || 'Không tìm thấy kết quả phù hợp.');
          }
        },
        error: function() {
          btn.prop("disabled", false).html(originalHtml);
          toastr.error('Có lỗi xảy ra khi kết nối tới Trợ lý AI.');
        }
      });
    }

    $("#aiSearchForm").on('submit', function(e) {
      e.preventDefault();
      var q = $("#aiSearchInput").val();
      executeAiJobSearch(q);
    });

    $(".tw-ai-chip").on('click', function() {
      var prompt = $(this).data("prompt");
      $("#aiSearchInput").val(prompt);
      executeAiJobSearch(prompt);
    });

    $("#aiCloseResults").on('click', function() {
      $("#aiSearchResults").slideUp(200);
    });

    $("#aiApplyFilterBtn").on('click', function() {
      if (!currentAiFilterParams) return;

      if (currentAiFilterParams.keyword) {
        $("#keyword").val(currentAiFilterParams.keyword);
      }
      if (currentAiFilterParams.province) {
        $("#province").val(currentAiFilterParams.province);
      }
      if (currentAiFilterParams.salary_range) {
        $("#salary_range").val(currentAiFilterParams.salary_range);
        $("input[name='salary_range'][value='" + currentAiFilterParams.salary_range + "']").prop('checked', true);
      }

      toastr.success('Đang áp dụng bộ lọc vào danh sách việc làm...');
      setTimeout(function() {
        $("#searchForm").submit();
      }, 400);
    });

    $("#aiOpenFullChatBtn").on('click', function() {
      if ($("#aiChatLauncher").length) {
        $("#aiChatLauncher").click();
      }
    });
  </script>
@endsection
