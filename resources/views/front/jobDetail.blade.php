@extends('front.layouts.app')

@section('main')
  <section class="tw-section tw-section-alt" style="padding-top: var(--sp-6);">
    <div class="container">
      
      <!-- Breadcrumb -->
      <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb mb-0" style="font-size: var(--text-sm);">
          <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Trang chủ</a></li>
          <li class="breadcrumb-item"><a href="{{ route('jobs') }}" class="text-decoration-none text-muted">Việc làm</a></li>
          <li class="breadcrumb-item active text-dark fw-medium text-truncate" style="max-width: 320px;" aria-current="page">
            {{ $job->title }}
          </li>
        </ol>
      </nav>

      <!-- DETAIL HEADER CARD -->
      <div class="tw-detail-header-card">
        <div class="d-flex flex-column flex-md-row align-items-start gap-4">
          <!-- Company Logo -->
          <div>
            @php
              $companyLogo = !empty($job->user && $job->user->image)
                  ? asset('assets/user/profile_picture/thumb/' . $job->user->image)
                  : asset('assets/user/images/logo_web.jpg');
            @endphp
            <a href="{{ route('company.detail', $job->user_id) }}" title="Xem trang công ty {{ $job->company_name }}">
              <img src="{{ $companyLogo }}" alt="{{ $job->company_name }}" class="tw-detail-logo">
            </a>
          </div>

          <!-- Job Info & Title -->
          <div class="flex-grow-1">
            <h1 class="tw-detail-title">{{ $job->title }}</h1>

            <div class="tw-detail-company d-flex flex-wrap align-items-center gap-2">
              <a href="{{ route('company.detail', $job->user_id) }}" class="text-decoration-none fw-bold" style="color: var(--c-brand-dark, #00873c);">
                <i class="fa fa-building-o me-1"></i>{{ $job->company_name }}
              </a>
              <a href="{{ route('company.detail', $job->user_id) }}" class="badge rounded-pill text-decoration-none" style="background: rgba(0, 177, 79, 0.12); color: #00873c; font-size: 11px; padding: 4px 10px; font-weight: 600;">
                Xem trang công ty ➔
              </a>
              @if (!empty($job->allow_no_cv))
                <span class="badge rounded-pill" style="background: #ecfeff; color: #0e7490; border: 1px solid #a5f3fc; font-size: 11px; padding: 4px 10px; font-weight: 600;">
                  <i class="fa fa-bolt me-1"></i>Ứng tuyển nhanh không cần CV
                </span>
              @endif
              @if (!empty($job->company_website))
                <a href="{{ $job->company_website }}" target="_blank" class="small text-muted text-decoration-none" title="Website công ty">
                  <i class="fa fa-external-link"></i> Website
                </a>
              @endif
            </div>

            <div class="d-flex flex-wrap align-items-center gap-3" style="font-size: var(--text-sm);">
              @php
                $daysLeft = null;
                if ($job->expiration_date) {
                    $daysLeft = \Carbon\Carbon::today()->diffInDays(\Carbon\Carbon::parse($job->expiration_date)->startOfDay(), false);
                }
              @endphp

              <span class="text-muted">
                Hạn nộp hồ sơ: 
                <strong class="text-dark">{{ $job->expiration_date ? \Carbon\Carbon::parse($job->expiration_date)->format('d/m/Y') : 'Tuyển liên tục' }}</strong>
                @if ($daysLeft !== null)
                  @if ($daysLeft > 0)
                    (Còn {{ $daysLeft }} ngày)
                  @elseif ($daysLeft == 0)
                    <span class="text-danger fw-bold">(Hết hạn hôm nay)</span>
                  @else
                    <span class="text-danger">(Đã hết hạn)</span>
                  @endif
                @endif
              </span>

              <span class="text-muted">
                Đăng ngày: {{ \Carbon\Carbon::parse($job->created_at)->format('d/m/Y') }}
              </span>
            </div>
          </div>

          <!-- Top Actions -->
          @php
            $isJobExpired = ($job->status != 1) || ($daysLeft !== null && $daysLeft < 0);
          @endphp
          <div class="tw-job-actions-wrap ms-md-auto mt-3 mt-md-0">
            @if (Auth::check() && Auth::user()->role === 'user')
              @if ($userHasApplied)
                <button class="tw-btn-apply" disabled style="background: #94a3b8 !important; border-color: #94a3b8 !important; cursor: not-allowed; opacity: 0.9;">
                  <i class="fa fa-check-circle me-1"></i> Đã ứng tuyển
                </button>
              @elseif ($isJobExpired)
                <button class="tw-btn-apply" disabled style="background: #64748b !important; border-color: #64748b !important; cursor: not-allowed; opacity: 0.9;">
                  <i class="fa fa-ban me-1"></i> Đã hết hạn ứng tuyển
                </button>
              @else
                <button class="tw-btn-apply" data-bs-toggle="modal" data-bs-target="#applyJobModal">
                  <i class="fa fa-paper-plane me-1.5"></i> Ứng tuyển ngay
                </button>
              @endif

              <div class="d-flex gap-2 mt-2">
                <button type="button" class="tw-btn-chat-ntd btn-open-chat" data-job-id="{{ $job->id }}" title="Nhắn tin với nhà tuyển dụng">
                  <i class="fa fa-comments me-1"></i> Chat với NTD
                </button>
                <button type="button" class="tw-btn-save-job" onclick="saveJobHeart({{ $job->id }}, this)" title="{{ $count == 1 ? 'Bỏ lưu tin' : 'Lưu tin tuyển dụng này' }}">
                  <i class="fa {{ $count == 1 ? 'fa-heart text-danger' : 'fa-heart-o' }} me-1"></i>
                  <span class="save-text">{{ $count == 1 ? 'Đã lưu' : 'Lưu tin' }}</span>
                </button>
              </div>

            @elseif (Auth::check() && Auth::user()->role === 'employer')
              <a href="{{ route('JobDetail_employer', $job->id) }}" class="tw-btn-apply">
                <i class="fa fa-users me-1.5"></i> Quản lý ứng viên
              </a>
              <div class="d-flex gap-2 mt-2">
                <button type="button" class="tw-btn-save-job w-100" onclick="saveJobHeart({{ $job->id }}, this)">
                  <i class="fa {{ $count == 1 ? 'fa-heart text-danger' : 'fa-heart-o' }} me-1"></i>
                  <span class="save-text">{{ $count == 1 ? 'Đã lưu' : 'Lưu tin' }}</span>
                </button>
              </div>

            @else
              <a href="{{ route('account.login') }}" class="tw-btn-apply">
                <i class="fa fa-sign-in me-1.5"></i> Đăng nhập để ứng tuyển
              </a>
              <div class="d-flex gap-2 mt-2">
                <a href="{{ route('account.login') }}" class="tw-btn-chat-ntd">
                  <i class="fa fa-comments me-1"></i> Chat với NTD
                </a>
                <button type="button" class="tw-btn-save-job" onclick="saveJobHeart({{ $job->id }}, this)">
                  <i class="fa {{ $count == 1 ? 'fa-heart text-danger' : 'fa-heart-o' }} me-1"></i>
                  <span class="save-text">{{ $count == 1 ? 'Đã lưu' : 'Lưu tin' }}</span>
                </button>
              </div>
            @endif
          </div>
        </div>
      </div>

      <!-- MAIN LAYOUT: LEFT CONTENT + RIGHT SIDEBAR -->
      <div class="row g-4">
        <!-- LEFT COLUMN: SPEC & CONTENT -->
        <div class="col-lg-8">
          <!-- 6 METRIC BOXES -->
          <div class="tw-metrics-grid">
            <div class="tw-metric-card">
              <div class="tw-metric-label">Mức lương</div>
              <div class="tw-metric-value" style="color: var(--c-brand);">{{ !empty($job->salary) ? $job->salary : 'Thỏa thuận' }}</div>
            </div>

            <div class="tw-metric-card">
              <div class="tw-metric-label">Địa điểm</div>
              <div class="tw-metric-value">{{ !empty($job->province) ? $job->province : 'Toàn quốc' }}</div>
            </div>

            <div class="tw-metric-card">
              <div class="tw-metric-label">Kinh nghiệm</div>
              <div class="tw-metric-value">{{ $job->experience_label }}</div>
            </div>

            <div class="tw-metric-card">
              <div class="tw-metric-label">Cấp bậc</div>
              <div class="tw-metric-value">{{ !empty($job->job_level) ? $job->job_level : 'Nhân viên' }}</div>
            </div>

            <div class="tw-metric-card">
              <div class="tw-metric-label">Hình thức</div>
              <div class="tw-metric-value">{{ !empty($job->jobType) ? $job->jobType->name : 'Toàn thời gian' }}</div>
            </div>

            <div class="tw-metric-card">
              <div class="tw-metric-label">Số lượng tuyển</div>
              <div class="tw-metric-value">{{ !empty($job->vacancy) ? $job->vacancy . ' người' : 'Không giới hạn' }}</div>
            </div>
          </div>

          <!-- PHÂN TÍCH ĐỘ PHÙ HỢP BẰNG AI (ON-DEMAND AJAX) -->
          @if (Auth::check() && Auth::user()->role === 'user')
            @php
              $hasInitialAi = !empty($aiMatch);
              $initScore = (int) ($aiMatch['score'] ?? 0);
            @endphp
            <style>
              #jobAiAnalysisCard {
                font-family: 'Lexend', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important;
                background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 60%, #f0fdfa 100%) !important;
                border: 1px solid #bbf7d0 !important;
                border-radius: 14px !important;
                padding: 18px 20px !important;
                box-shadow: 0 4px 16px rgba(0, 177, 79, 0.07) !important;
              }
              #jobAiAnalysisCard span,
              #jobAiAnalysisCard strong,
              #jobAiAnalysisCard p {
                font-family: inherit !important;
              }
              #jobAiAnalysisCard span {
                font-size: inherit !important;
              }
              #jobAiAnalysisCard .ai-card-title {
                font-size: 15.5px !important;
                font-weight: 700 !important;
                line-height: 1.3 !important;
                color: #0f172a !important;
                padding: 0 !important;
                margin: 0 !important;
                letter-spacing: -0.01em;
              }
              #jobAiAnalysisCard .ai-card-badge {
                font-size: 11.5px !important;
                font-weight: 600 !important;
                line-height: 1.2 !important;
                padding: 3px 10px !important;
                border-radius: 999px !important;
                background: #dcfce7 !important;
                color: #15803d !important;
                border: 1px solid #86efac !important;
                white-space: nowrap;
              }
              #jobAiAnalysisCard .ai-card-sub {
                font-size: 13px !important;
                line-height: 1.45 !important;
                color: #475569 !important;
                margin: 5px 0 0 0 !important;
              }
              #jobAiAnalysisCard .ai-card-score {
                font-size: 14px !important;
                font-weight: 700 !important;
                color: #009643 !important;
              }
              #jobAiAnalysisCard .ai-btn-primary,
              #jobAiAnalysisCard .ai-btn-outline {
                font-family: inherit !important;
                font-size: 13px !important;
                font-weight: 600 !important;
                line-height: 1.25 !important;
                height: 36px !important;
                padding: 0 16px !important;
                border-radius: 999px !important;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 6px;
                white-space: nowrap;
                transition: background 0.15s ease, transform 0.15s ease;
              }
              #jobAiAnalysisCard .ai-btn-primary {
                background: #00b14f !important;
                color: #ffffff !important;
                border: 1px solid #00b14f !important;
                box-shadow: 0 2px 8px rgba(0, 177, 79, 0.25) !important;
              }
              #jobAiAnalysisCard .ai-btn-primary:hover {
                background: #009643 !important;
                border-color: #009643 !important;
                transform: translateY(-1px);
              }
              #jobAiAnalysisCard .ai-btn-outline {
                background: #ffffff !important;
                color: #047857 !important;
                border: 1px solid #86efac !important;
              }
              #jobAiAnalysisCard .ai-btn-outline:hover {
                background: #dcfce7 !important;
              }
              #jobAiAnalysisCard .ai-detail-quote {
                font-size: 13px !important;
                line-height: 1.65 !important;
                color: #334155 !important;
                margin-bottom: 14px !important;
              }
              #jobAiAnalysisCard .ai-detail-heading {
                font-size: 13.5px !important;
                font-weight: 700 !important;
                line-height: 1.4 !important;
                margin-bottom: 8px !important;
                display: block;
              }
              #jobAiAnalysisCard .ai-detail-list {
                padding-left: 18px !important;
                margin: 0 !important;
              }
              #jobAiAnalysisCard .ai-detail-list li {
                font-size: 13px !important;
                font-weight: 400 !important;
                line-height: 1.6 !important;
                color: #334155 !important;
                list-style-type: disc !important;
                margin-bottom: 5px !important;
              }
              #jobAiAnalysisCard .ai-detail-list li:last-child {
                margin-bottom: 0 !important;
              }
            </style>
            <div class="tw-content-card mb-4" id="jobAiAnalysisCard">
              <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                <div class="d-flex align-items-center gap-3" style="min-width: 0;">
                  <div style="width: 44px; height: 44px; border-radius: 12px; background: #00b14f; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; box-shadow: 0 3px 10px rgba(0, 177, 79, 0.25);">
                    ✨
                  </div>
                  <div style="min-width: 0;">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                      <h5 class="ai-card-title">Phân tích độ phù hợp bằng AI</h5>
                      <span id="jobAiLevelBadge" class="ai-card-badge {{ $hasInitialAi ? '' : 'd-none' }}">
                        {{ $aiMatch['data']['match_level'] ?? 'Phù hợp' }}
                      </span>
                    </div>

                    <p id="jobAiPromptText" class="ai-card-sub {{ $hasInitialAi ? 'd-none' : '' }}">
                      @if (!empty($hasCandidateResume))
                        Đối chiếu CV <strong class="text-dark">{{ $candidateResumeTitle }}</strong> với yêu cầu công việc này bằng AI.
                      @else
                        Tạo CV trực tuyến để AI phân tích điểm mạnh và mức độ phù hợp với công việc này.
                      @endif
                    </p>

                    <div id="jobAiScoreLine" class="d-flex flex-wrap align-items-center gap-2 mt-1 {{ $hasInitialAi ? '' : 'd-none' }}">
                      <span class="ai-card-sub" style="margin: 0 !important;">
                        Độ phù hợp hồ sơ: <strong id="jobAiScoreValue" class="ai-card-score">{{ $initScore }}%</strong>
                      </span>
                      <div id="jobAiProgressWrap" class="{{ $hasInitialAi ? '' : 'd-none' }}" style="width: 96px;">
                        <div class="progress" style="height: 7px; border-radius: 999px; background: #dcfce7;">
                          <div id="jobAiProgressBar" class="progress-bar" role="progressbar"
                            style="width: {{ $initScore }}%; background: #00b14f; border-radius: 999px;"
                            aria-valuenow="{{ $initScore }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                  @if (!empty($hasCandidateResume))
                    <button type="button" id="btnRunJobAiAnalysis" onclick="runJobAiAnalysis({{ $job->id }})" class="ai-btn-primary">
                      <i class="fa fa-magic"></i>
                      <span id="btnRunJobAiLabel">{{ $hasInitialAi ? 'Phân tích lại' : 'Phân tích bằng AI' }}</span>
                    </button>
                  @else
                    <a href="{{ route('cv.builder') }}" class="ai-btn-primary text-decoration-none">
                      <i class="fa fa-file-text-o"></i> Tạo CV để phân tích
                    </a>
                  @endif

                  <button type="button" id="btnToggleJobAiDetails"
                    class="ai-btn-outline {{ $hasInitialAi ? '' : 'd-none' }}"
                    data-bs-toggle="collapse" data-bs-target="#aiMatchDetailsCollapse">
                    Xem chi tiết ▾
                  </button>
                </div>
              </div>

              <div id="jobAiLoadingBox" class="d-none pt-3 mt-3 border-top border-success-subtle">
                <div class="d-flex align-items-center gap-2 text-success fw-medium" style="font-size: 13px;">
                  <i class="fa fa-spinner fa-spin"></i>
                  <span>AI đang đọc CV và phân tích mức độ phù hợp với vị trí này, vui lòng đợi vài giây...</span>
                </div>
              </div>

              <div class="collapse" id="aiMatchDetailsCollapse">
                <div class="pt-3 mt-3 border-top border-success-subtle">
                  <p id="jobAiSummaryText" class="ai-detail-quote mb-3 fst-italic {{ !empty($aiMatch['data']['summary']) ? '' : 'd-none' }}">
                    <i class="fa fa-quote-left text-muted me-1"></i><span id="jobAiSummarySpan">{{ $aiMatch['data']['summary'] ?? '' }}</span>
                  </p>

                  <div class="row g-3">
                    <div class="col-md-6">
                      <div class="p-3 rounded-3 bg-white border border-success-subtle h-100">
                        <strong class="ai-detail-heading text-success">
                          Điểm mạnh nổi bật của bạn
                        </strong>
                        <ul id="jobAiStrengthsList" class="ai-detail-list">
                          @foreach (($aiMatch['data']['strengths'] ?? []) as $st)
                            <li>{{ $st }}</li>
                          @endforeach
                        </ul>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="p-3 rounded-3 bg-white border border-warning-subtle h-100">
                        <strong class="ai-detail-heading" style="color: #d97706 !important;">
                          Gợi ý trau dồi / cần lưu ý
                        </strong>
                        <ul id="jobAiMissingList" class="ai-detail-list">
                          @foreach (($aiMatch['data']['missing_skills'] ?? []) as $ms)
                            <li>{{ $ms }}</li>
                          @endforeach
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          @endif

          <!-- JOB DESCRIPTION CARD -->
          <div class="tw-content-card">
            <div class="mb-5">
              <h3>Mô tả công việc</h3>
              <div>
                @if (!empty($job->description))
                  {!! strip_tags($job->description) != $job->description ? $job->description : nl2br(e($job->description)) !!}
                @else
                  <p class="text-muted fst-italic">Chưa có thông tin mô tả chi tiết từ nhà tuyển dụng.</p>
                @endif
              </div>
            </div>

            <div class="mb-5">
              <h3>Yêu cầu ứng viên</h3>
              <div>
                @if (!empty($job->qualifications))
                  {!! strip_tags($job->qualifications) != $job->qualifications ? $job->qualifications : nl2br(e($job->qualifications)) !!}
                @elseif (!empty($job->responsibility))
                  {!! strip_tags($job->responsibility) != $job->responsibility ? $job->responsibility : nl2br(e($job->responsibility)) !!}
                @else
                  <p class="text-muted fst-italic">Trao đổi cụ thể hơn khi phỏng vấn.</p>
                @endif
              </div>
            </div>

            <div class="mb-5">
              <h3>Quyền lợi & Phúc lợi</h3>
              <div>
                @if (!empty($job->benefits))
                  {!! strip_tags($job->benefits) != $job->benefits ? $job->benefits : nl2br(e($job->benefits)) !!}
                @else
                  <p class="text-muted fst-italic">Chế độ lương thưởng, bảo hiểm theo quy định của Luật lao động và chính sách công ty.</p>
                @endif
              </div>
            </div>

            <div class="mb-5">
              <h3>Địa điểm làm việc</h3>
              <div>
                <p>
                  @if (!empty($job->location_detail))
                    {{ $job->location_detail }}
                    @if (!empty($job->wards) && !empty($job->province))
                      ({{ $job->wards }}, {{ $job->province }})
                    @elseif (!empty($job->district) && !empty($job->province))
                      ({{ $job->district }}, {{ $job->province }})
                    @elseif (!empty($job->province))
                      ({{ $job->province }})
                    @endif
                  @elseif (!empty($job->wards) && !empty($job->province))
                    {{ $job->wards }}, {{ $job->province }}
                  @elseif (!empty($job->district) && !empty($job->province))
                    {{ $job->district }}, {{ $job->province }}
                  @else
                    {{ $job->province ?? 'Địa chỉ trao đổi trực tiếp khi liên hệ' }}
                  @endif
                </p>
              </div>
            </div>

            @if (!empty($job->keywords))
              <div class="mb-4">
                <h3>Kỹ năng liên quan</h3>
                <div class="d-flex flex-wrap gap-2">
                  @php $keywords = explode(',', $job->keywords); @endphp
                  @foreach ($keywords as $kw)
                    @if (trim($kw) != '')
                      <a href="{{ route('jobs', ['keyword' => trim($kw)]) }}" class="tw-job-tag">
                        {{ trim($kw) }}
                      </a>
                    @endif
                  @endforeach
                </div>
              </div>
            @endif

            <!-- BOTTOM ACTION BANNER -->
            <div class="p-4 rounded-3 border mt-5 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3 bg-light">
              <div>
                <h5 class="fw-bold mb-1">Ứng tuyển công việc này</h5>
                <p class="text-muted small mb-0">Nộp CV trước hạn chót để nhà tuyển dụng xem xét sớm nhất.</p>
              </div>
              <div>
                @if (Auth::check() && Auth::user()->role === 'user')
                  @if ($userHasApplied)
                    <button class="tw-btn tw-btn-outline" disabled>Đã nộp đơn</button>
                  @elseif ($isJobExpired)
                    <button class="tw-btn tw-btn-outline text-danger border-danger" disabled>Đã hết hạn ứng tuyển</button>
                  @else
                    <button class="tw-btn tw-btn-primary" data-bs-toggle="modal" data-bs-target="#applyJobModal">
                      Nộp hồ sơ ngay
                    </button>
                  @endif
                @elseif ($isJobExpired)
                  <button class="tw-btn tw-btn-outline text-muted" disabled>Đã hết hạn ứng tuyển</button>
                @else
                  <a href="{{ route('account.login') }}" class="tw-btn tw-btn-primary">
                    Đăng nhập để nộp đơn
                  </a>
                @endif
              </div>
            </div>
          </div>
        </div>

        <!-- RIGHT COLUMN: SIDEBAR -->
        <div class="col-lg-4">
          <!-- 1. THÔNG TIN DOANH NGHIỆP -->
          <div class="tw-content-card">
            <div class="text-center pb-3 border-bottom mb-3">
              <a href="{{ route('company.detail', $job->user_id) }}" class="d-inline-block">
                <img src="{{ $companyLogo }}" alt="{{ $job->company_name }}" class="tw-job-logo mb-2 shadow-xs" style="width: 60px; height: 60px; object-fit: cover; border-radius: 12px; border: 1px solid #e2e8f0;">
              </a>
              <h5 class="fw-bold mb-1">
                <a href="{{ route('company.detail', $job->user_id) }}" class="text-decoration-none text-dark" style="transition: color 0.2s;">
                  {{ $job->company_name }}
                </a>
              </h5>
              <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 11px;">
                <i class="fa fa-check-circle me-1"></i> Doanh nghiệp xác thực
              </span>
            </div>

            <div class="d-flex flex-column gap-3 mb-4" style="font-size: var(--text-sm);">
              <div>
                <span class="text-muted d-block" style="font-size: var(--text-xs); text-transform: uppercase;">Địa chỉ</span>
                <span class="fw-medium">
                  {{ $job->location_detail ?? ($job->province ?? 'Việt Nam') }}
                </span>
              </div>

              @if (!empty($job->company_website))
                <div>
                  <span class="text-muted d-block" style="font-size: var(--text-xs); text-transform: uppercase;">Website</span>
                  <a href="{{ $job->company_website }}" target="_blank" class="text-decoration-none fw-medium" style="color: var(--c-brand);">
                    {{ $job->company_website }}
                  </a>
                </div>
              @endif

              <div>
                <span class="text-muted d-block" style="font-size: var(--text-xs); text-transform: uppercase;">Email</span>
                <span class="fw-medium">{{ $job->user->email ?? 'Chưa công khai' }}</span>
              </div>
            </div>

            <div class="d-flex flex-column gap-2">
              <a href="{{ route('company.detail', $job->user_id) }}" class="tw-btn tw-btn-primary w-100 text-center d-flex align-items-center justify-content-center gap-1.5 shadow-sm">
                <i class="fa fa-building"></i> Xem trang công ty & Việc làm
              </a>

              @if (Auth::check() && Auth::user()->role === 'user')
                <button type="button" class="tw-btn tw-btn-outline w-100 text-center btn-open-chat"
                  data-job-id="{{ $job->id }}">
                  <i class="fa fa-comments me-1"></i> Nhắn tin với Nhà tuyển dụng
                </button>
              @elseif (!Auth::check())
                <a href="{{ route('account.login') }}" class="tw-btn tw-btn-outline w-100 text-center">
                  <i class="fa fa-comments me-1"></i> Nhắn tin với Nhà tuyển dụng
                </a>
              @endif
            </div>

            <div class="pt-3 mt-3 border-top d-flex align-items-center justify-content-between gap-2">
              <span class="text-muted" style="font-size: 12px;">
                <i class="fa fa-shield text-success me-1"></i>Tin có dấu hiệu bất thường?
              </span>
              <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold text-nowrap"
                style="font-size: 12px; background: #fef2f2; color: #dc2626; border: 1px solid #fecaca;"
                data-bs-toggle="modal" data-bs-target="#reportJobModal">
                <i class="fa fa-flag-o me-1"></i> Báo cáo tin vi phạm
              </button>
            </div>
          </div>

          <!-- 2. BANNER TẠO CV ONLINE -->
          <div class="tw-content-card text-center" style="background: var(--c-brand-light); border-color: rgba(0,177,79,0.2);">
            <h5 class="fw-bold mb-2">Chưa có CV chuyên nghiệp?</h5>
            <p class="text-muted small mb-4">Tạo CV online miễn phí theo chuẩn hiện đại và tải PDF ngay lập tức.</p>
            <a href="{{ route('cv.builder') }}" class="tw-btn tw-btn-primary w-100 text-center">
              Tạo CV ngay
            </a>
          </div>

          <!-- 3. VIỆC LÀM TƯƠNG TỰ -->
          @if (!empty($relatedJobs) && $relatedJobs->isNotEmpty())
            <div class="tw-content-card">
              <h6 class="fw-bold pb-2 mb-3 border-bottom">Việc làm liên quan</h6>
              <div class="d-flex flex-column gap-3">
                @foreach ($relatedJobs as $rJob)
                  @php
                    $rLogo = !empty($rJob->user && $rJob->user->image)
                        ? asset('assets/user/profile_picture/thumb/' . $rJob->user->image)
                        : asset('assets/user/images/logo_web.jpg');
                  @endphp
                  <div class="d-flex align-items-start gap-2 pb-2 border-bottom">
                    <img src="{{ $rLogo }}" alt="{{ $rJob->company_name }}" class="tw-job-logo" style="width: 40px; height: 40px;">
                    <div class="flex-grow-1 overflow-hidden">
                      <a href="{{ route('jobDetail', $rJob->id) }}"
                        class="text-decoration-none fw-medium text-dark d-block text-truncate"
                        style="font-size: var(--text-sm);"
                        title="{{ $rJob->title }}">
                        {{ $rJob->title }}
                      </a>
                      <span class="text-muted d-block text-truncate" style="font-size: var(--text-xs);">{{ $rJob->company_name }}</span>
                      <div class="d-flex gap-2 mt-1">
                        <span class="tw-job-badge tw-badge-salary" style="font-size: 10px;">
                          {{ !empty($rJob->salary) ? $rJob->salary : 'Thỏa thuận' }}
                        </span>
                        <span class="tw-job-badge tw-badge-loc" style="font-size: 10px;">
                          {{ $rJob->province ?? 'Toàn quốc' }}
                        </span>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          @endif
        </div>
      </div>
    </div>
  </section>

  <!-- APPLY JOB MODAL -->
  @if (Auth::check() && Auth::user()->role === 'user')
    <style>
      #applyJobModal { z-index: 2100 !important; }
      .modal-backdrop { z-index: 2050 !important; }
    </style>
    <div class="modal fade" id="applyJobModal" tabindex="-1" aria-labelledby="applyJobModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-scrollable" style="max-width: 560px; margin: 75px auto 30px;">
        <div class="modal-content" style="border-radius: var(--r-lg); border: 1px solid var(--c-border); box-shadow: var(--shadow-lg);">
          <div class="modal-header border-bottom pb-3">
            <h5 class="modal-title fw-bold" id="applyJobModalLabel">
              Ứng tuyển: <span style="color: var(--c-brand);">{{ $job->title }}</span>
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>

          <div class="modal-body p-4">
            <form id="applyJobForm" method="POST" enctype="multipart/form-data">
              <input type="hidden" name="id" value="{{ $job->id }}">
              @csrf

              @php
                $hasOnlineResumes = ($userResumes && $userResumes->isNotEmpty());
                $allowNoCv = !empty($job->allow_no_cv);
                $defaultCvMode = $hasOnlineResumes ? 'online' : ($allowNoCv ? 'quick' : 'upload');
              @endphp

              <div id="section_readonly_account" style="{{ $defaultCvMode === 'quick' ? 'display: none;' : '' }}">
                <div class="tw-form-group">
                  <label for="name">Họ và tên</label>
                  <input type="text" class="tw-input" id="name" name="name"
                    value="{{ Auth::user()->fullname }}" readonly style="background-color: var(--c-gray-100);">
                </div>

                <div class="tw-form-group">
                  <label for="email">Email liên hệ</label>
                  <input type="email" class="tw-input" id="email" name="email"
                    value="{{ Auth::user()->email }}" readonly style="background-color: var(--c-gray-100);">
                </div>

                <div class="tw-form-group">
                  <label for="phone">Số điện thoại</label>
                  <input type="text" class="tw-input" id="phone" name="phone"
                    value="{{ Auth::user()->mobile ?? 'Chưa cập nhật' }}" readonly style="background-color: var(--c-gray-100);">
                </div>
              </div>

              <!-- CHỌN PHƯƠNG THỨC NỘP CV -->
              <div class="tw-form-group my-3 p-3 rounded" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                <label class="fw-bold d-block mb-2 text-dark" style="font-size: 13px;">Phương thức nộp hồ sơ <span class="text-danger">*</span></label>
                <div class="d-flex flex-wrap gap-3">
                  @if ($allowNoCv)
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="cv_type" id="cv_type_quick" value="quick"
                        {{ $defaultCvMode === 'quick' ? 'checked' : '' }}
                        onchange="toggleCvType('quick')">
                      <label class="form-check-label fw-semibold" for="cv_type_quick" style="font-size: 13px; cursor: pointer; color: #0e7490;">
                        <i class="fa fa-bolt me-1"></i> Ứng tuyển nhanh (Không cần CV)
                      </label>
                    </div>
                  @endif
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="cv_type" id="cv_type_online" value="online" 
                      {{ $defaultCvMode === 'online' ? 'checked' : '' }}
                      onchange="toggleCvType('online')">
                    <label class="form-check-label fw-semibold text-dark" for="cv_type_online" style="font-size: 13px; cursor: pointer;">
                      <i class="fa fa-id-card-o text-success me-1"></i> Sử dụng CV Online
                    </label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="cv_type" id="cv_type_upload" value="upload" 
                      {{ $defaultCvMode === 'upload' ? 'checked' : '' }}
                      onchange="toggleCvType('upload')">
                    <label class="form-check-label fw-semibold text-dark" for="cv_type_upload" style="font-size: 13px; cursor: pointer;">
                      <i class="fa fa-upload text-primary me-1"></i> Tải file từ máy tính
                    </label>
                  </div>
                </div>
              </div>

              <!-- KHỐI ỨNG TUYỂN NHANH KHÔNG CẦN CV -->
              @if ($allowNoCv)
                <div id="section_cv_quick" style="{{ $defaultCvMode === 'quick' ? '' : 'display: none;' }}">
                  <div class="p-3 rounded-3 mb-3" style="background: #ecfeff; border: 1px solid #a5f3fc;">
                    <div class="small fw-semibold mb-2" style="color: #0e7490;">
                      <i class="fa fa-bolt me-1"></i> Ứng tuyển trong 30 giây — không cần đính kèm file CV! Nhà tuyển dụng sẽ liên hệ trực tiếp qua SĐT bạn cung cấp.
                    </div>
                    <div class="row g-2.5">
                      <div class="col-md-6">
                        <label for="quick_fullname" class="form-label small fw-semibold text-dark mb-1">Họ và tên <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" id="quick_fullname" name="quick_fullname"
                          value="{{ Auth::user()->fullname }}" placeholder="Nhập họ tên của bạn" style="font-size: 13px;">
                      </div>
                      <div class="col-md-6">
                        <label for="quick_phone" class="form-label small fw-semibold text-dark mb-1">Số điện thoại liên hệ <span class="text-danger">*</span></label>
                        <input type="tel" class="form-control form-control-sm" id="quick_phone" name="quick_phone"
                          value="{{ Auth::user()->mobile ?? '' }}" placeholder="VD: 0987654321" style="font-size: 13px;">
                        <div class="invalid-feedback" id="quick-phone-error"></div>
                      </div>
                      <div class="col-md-6">
                        <label for="quick_experience" class="form-label small fw-semibold text-dark mb-1">Kinh nghiệm làm việc</label>
                        <select class="form-select form-select-sm" id="quick_experience" name="quick_experience" style="font-size: 13px;">
                          <option value="Chưa có kinh nghiệm">Chưa có kinh nghiệm</option>
                          <option value="Dưới 1 năm">Dưới 1 năm</option>
                          <option value="1 - 2 năm">1 - 2 năm</option>
                          <option value="2 - 5 năm">2 - 5 năm</option>
                          <option value="Trên 5 năm">Trên 5 năm</option>
                        </select>
                      </div>
                      <div class="col-md-6">
                        <label for="quick_province" class="form-label small fw-semibold text-dark mb-1">Khu vực hiện tại</label>
                        <input type="text" class="form-control form-control-sm" id="quick_province" name="quick_province"
                          value="{{ Auth::user()->province ?? '' }}" placeholder="VD: Hà Nội, TP. Hồ Chí Minh..." style="font-size: 13px;">
                      </div>
                      <div class="col-12">
                        <label for="quick_summary" class="form-label small fw-semibold text-dark mb-1">Tóm tắt kinh nghiệm / lợi thế (Không bắt buộc)</label>
                        <textarea class="form-control form-control-sm" id="quick_summary" name="quick_summary" rows="2"
                          placeholder="VD: Đã làm bán hàng 1 năm, giao tiếp tốt, có thể đi làm ngay..." style="font-size: 13px;"></textarea>
                      </div>
                    </div>
                  </div>
                </div>
              @endif

              <!-- KHỐI CHỌN CV ONLINE -->
              <div id="section_cv_online" style="{{ $defaultCvMode === 'online' ? '' : 'display: none;' }}">
                @if ($hasOnlineResumes)
                  <div class="tw-form-group mb-3">
                    <label for="resume_id" class="small fw-semibold mb-1">Chọn CV đã tạo trên hệ thống:</label>
                    <select class="form-select" id="resume_id" name="resume_id" style="font-size: 13px;">
                      @foreach ($userResumes as $resume)
                        <option value="{{ $resume->id }}" data-preview-url="{{ route('cv.preview', $resume->id) }}">
                          {{ $resume->title ?? 'CV Chuyên Nghiệp' }} (Cập nhật: {{ $resume->updated_at->format('d/m/Y') }})
                        </option>
                      @endforeach
                    </select>
                    <div class="mt-2 d-flex justify-content-between align-items-center">
                      <a id="btnPreviewSelectedCv" href="{{ route('cv.preview', $userResumes->first()->id) }}" target="_blank" class="small text-decoration-none" style="color: #00b14f; font-weight: 600;">
                        <i class="fa fa-eye me-1"></i> Xem trước CV này
                      </a>
                      <a href="{{ route('cv.builder') }}" target="_blank" class="small text-muted text-decoration-none">
                        <i class="fa fa-plus me-1"></i> Tạo CV mới
                      </a>
                    </div>
                  </div>
                @else
                  <div class="p-3 bg-light rounded text-center small text-muted mb-3 border">
                    Bạn chưa có CV Online nào trên hệ thống.<br>
                    <a href="{{ route('cv.builder') }}" target="_blank" style="color: #00b14f; font-weight: 600;">Tạo CV Online ngay</a> hoặc chọn phương thức khác ở trên.
                  </div>
                @endif
              </div>

              <!-- KHỐI TẢI FILE CV -->
              <div id="section_cv_upload" style="{{ $defaultCvMode === 'upload' ? '' : 'display: none;' }}">
                <div class="tw-form-group mb-3">
                  <label for="cv" class="small fw-semibold mb-1">
                    Tải lên file CV <span class="text-danger">* (.pdf, .doc, .docx)</span>
                  </label>
                  <input type="file" class="form-control" id="cv" name="cv" accept=".pdf,.doc,.docx" style="font-size: 13px;">
                  <div class="invalid-feedback" id="cv-error"></div>
                  <div class="form-text small mt-1" style="font-size: var(--text-xs);">
                    Khuyên dùng file PDF dung lượng dưới 10MB.
                  </div>
                </div>
              </div>

              <!-- THƯ GIỚI THIỆU (COVER LETTER - CHUẨN TOPCV) -->
              <div class="tw-form-group mt-3 pt-2 border-top">
                <div class="d-flex justify-content-between align-items-center mb-1.5">
                  <label for="cover_letter" class="fw-bold text-dark mb-0" style="font-size: 13px;">
                    <i class="fa fa-pencil-square-o text-success me-1"></i> Thư giới thiệu <span class="text-muted fw-normal">(Không bắt buộc)</span>
                  </label>
                  <button type="button" class="btn btn-sm py-0.5 px-2 rounded-pill" onclick="fillSampleCoverLetter()"
                    style="font-size: 11.5px; background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; font-weight: 600;">
                    <i class="fa fa-magic me-1"></i> Điền mẫu gợi ý nhanh
                  </button>
                </div>
                <textarea class="form-control" id="cover_letter" name="cover_letter" rows="4"
                  placeholder="Một thư giới thiệu ngắn gọn, chỉn chu sẽ giúp bạn gây ấn tượng mạnh hơn với Nhà tuyển dụng..."
                  style="font-size: 13px; border-color: #cbd5e1;"></textarea>
              </div>
            </form>
          </div>

          <div class="modal-footer border-top pt-3">
            <button type="button" class="tw-btn tw-btn-outline" data-bs-dismiss="modal">Đóng</button>
            <button type="button" class="tw-btn tw-btn-primary" onclick="submitApplication({{ $job->id }})">
              Nộp hồ sơ
            </button>
          </div>
        </div>
      </div>
    </div>
  @endif

  <!-- REPORT JOB VIOLATION MODAL -->
  <style>
    #reportJobModal { z-index: 2100 !important; }
    .modal-backdrop { z-index: 2050 !important; }
  </style>
  <div class="modal fade" id="reportJobModal" tabindex="-1" aria-labelledby="reportJobModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 540px;">
      <div class="modal-content" style="border-radius: var(--r-lg, 14px); border: 1px solid var(--c-border, #e2e8f0); box-shadow: var(--shadow-lg);">
        <div class="modal-header border-bottom pb-3">
          <h5 class="modal-title fw-bold text-dark" id="reportJobModalLabel">
            <i class="fa fa-flag text-danger me-1.5"></i> Báo cáo tin tuyển dụng vi phạm
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <form id="reportJobForm" onsubmit="event.preventDefault(); submitJobReport();">
          <div class="modal-body p-4">
            <input type="hidden" name="job_id" value="{{ $job->id }}">
            @csrf

            <div class="p-3 rounded-3 mb-3" style="background: #fef2f2; border: 1px solid #fecaca; font-size: 12.5px; color: #991b1b;">
              <i class="fa fa-info-circle me-1"></i>
              Báo cáo của bạn được bảo mật và gửi trực tiếp tới Ban quản trị <strong>TopWork</strong> để kiểm tra tin:
              <strong>{{ $job->title }}</strong> ({{ $job->company_name }}).
            </div>

            <div class="row g-2 mb-3">
              <div class="col-md-6">
                <label for="reporter_name" class="form-label small fw-semibold mb-1">Họ và tên của bạn</label>
                <input type="text" class="form-control" id="reporter_name" name="reporter_name"
                  value="{{ Auth::check() ? Auth::user()->fullname : '' }}"
                  placeholder="Nhập họ tên (không bắt buộc)" style="font-size: 13px;">
              </div>
              <div class="col-md-6">
                <label for="reporter_email" class="form-label small fw-semibold mb-1">Email liên hệ</label>
                <input type="email" class="form-control" id="reporter_email" name="reporter_email"
                  value="{{ Auth::check() ? Auth::user()->email : '' }}"
                  placeholder="email@example.com" style="font-size: 13px;">
              </div>
            </div>

            <div class="mb-3">
              <label for="report_reason" class="form-label small fw-semibold mb-1">
                Lý do báo cáo <span class="text-danger">*</span>
              </label>
              <select class="form-select" id="report_reason" name="reason" required style="font-size: 13px;">
                <option value="">-- Chọn lý do vi phạm --</option>
                <option value="Nghi ngờ lừa đảo / Thu phí ứng viên">Nghi ngờ lừa đảo / Thu phí ứng viên</option>
                <option value="Thông tin việc làm / mức lương sai sự thật">Thông tin việc làm / mức lương sai sự thật</option>
                <option value="Giả mạo thương hiệu doanh nghiệp">Giả mạo thương hiệu doanh nghiệp</option>
                <option value="Nội dung phản cảm / Vi phạm pháp luật">Nội dung phản cảm / Vi phạm pháp luật</option>
                <option value="Tin đăng trùng lặp / Spam">Tin đăng trùng lặp / Spam</option>
                <option value="Lý do khác">Lý do khác</option>
              </select>
            </div>

            <div class="mb-1">
              <label for="report_details" class="form-label small fw-semibold mb-1">
                Mô tả chi tiết dấu hiệu vi phạm <span class="text-danger">*</span>
              </label>
              <textarea class="form-control" id="report_details" name="details" rows="4" required
                placeholder="Vui lòng cung cấp thêm thông tin cụ thể (ví dụ: yêu cầu nộp phí giữ chỗ, địa chỉ ảo, liên hệ qua kênh đáng ngờ...)"
                style="font-size: 13px;"></textarea>
            </div>
          </div>

          <div class="modal-footer border-top pt-3">
            <button type="button" class="tw-btn tw-btn-outline" data-bs-dismiss="modal">Hủy</button>
            <button type="submit" id="btnSubmitReport" class="btn btn-danger fw-semibold px-4" style="border-radius: 8px; font-size: 13.5px;">
              <i class="fa fa-paper-plane me-1"></i> Gửi báo cáo
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Loading overlay -->
  <div id="loading-overlay"
    style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(255, 255, 255, 0.85); z-index:9999; text-align:center;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
      <div class="spinner-border text-success" role="status" style="width: 2.5rem; height: 2.5rem;">
        <span class="visually-hidden">Đang xử lý...</span>
      </div>
      <p class="mt-3 fw-medium text-dark" style="font-size: var(--text-sm);">Đang nộp hồ sơ của bạn, vui lòng đợi giây lát...</p>
    </div>
  </div>
@endsection

@section('customJs')
  <script type="text/javascript">
    function toggleCvType(type) {
      if (type === 'online') {
        $('#section_readonly_account').slideDown(150);
        $('#section_cv_online').slideDown(150);
        $('#section_cv_upload').slideUp(150);
        $('#section_cv_quick').slideUp(150);
      } else if (type === 'quick') {
        $('#section_readonly_account').slideUp(150);
        $('#section_cv_online').slideUp(150);
        $('#section_cv_upload').slideUp(150);
        $('#section_cv_quick').slideDown(150);
      } else {
        $('#section_readonly_account').slideDown(150);
        $('#section_cv_online').slideUp(150);
        $('#section_cv_quick').slideUp(150);
        $('#section_cv_upload').slideDown(150);
      }
    }

    function fillSampleCoverLetter() {
      var candidateName = @json(Auth::user()->fullname ?? 'Ứng viên');
      var jobTitle = @json(strip_tags($job->title));
      var companyName = @json($job->company_name ?? 'Quý công ty');
      var sample = "Kính gửi Bộ phận Tuyển dụng " + companyName + ",\n\n"
        + "Qua nền tảng TopWork, tôi được biết Quý công ty đang tuyển dụng vị trí " + jobTitle + ". "
        + "Với kiến thức chuyên môn và tinh thần trách nhiệm cao, tôi tin rằng mình có thể đáp ứng tốt các yêu cầu công việc và đóng góp tích cực cho đội ngũ.\n\n"
        + "Rất mong có cơ hội được trao đổi chi tiết hơn trong buổi phỏng vấn. Trân trọng cảm ơn!\n"
        + candidateName;
      $('#cover_letter').val(sample).focus();
    }

    $(document).ready(function() {
      $('#resume_id').on('change', function() {
        var url = $(this).find('option:selected').data('preview-url');
        if (url) {
          $('#btnPreviewSelectedCv').attr('href', url);
        }
      });
    });

    function submitApplication(id) {
      var cvType = $('input[name="cv_type"]:checked').val() || 'upload';

      if (cvType === 'upload') {
        var cvFile = $('#cv')[0].files[0];
        if (!cvFile) {
          $('#cv').addClass('is-invalid');
          $('#cv-error').text('Vui lòng chọn file CV từ máy tính để ứng tuyển.');
          return;
        } else {
          $('#cv').removeClass('is-invalid');
          $('#cv-error').text('');
        }
      } else if (cvType === 'quick') {
        var qName = $.trim($('#quick_fullname').val());
        var qPhone = $.trim($('#quick_phone').val());
        if (!qName || qName.length < 2) {
          toastr.warning('Vui lòng nhập họ và tên liên hệ.');
          $('#quick_fullname').focus();
          return;
        }
        if (!/^[0-9+\s().-]{9,15}$/.test(qPhone)) {
          $('#quick_phone').addClass('is-invalid');
          $('#quick-phone-error').text('Vui lòng nhập số điện thoại hợp lệ (9-15 chữ số).');
          $('#quick_phone').focus();
          return;
        } else {
          $('#quick_phone').removeClass('is-invalid');
          $('#quick-phone-error').text('');
        }
      } else {
        var resumeId = $('#resume_id').val();
        if (!resumeId) {
          toastr.warning('Vui lòng chọn một CV Online hoặc tạo CV mới trước khi nộp.');
          return;
        }
      }

      var formData = new FormData($('#applyJobForm')[0]);
      formData.append('id', id);
      formData.append('cv_type', cvType);

      $('#loading-overlay').show();

      $.ajax({
        url: '{{ route('applyJob') }}',
        type: 'POST',
        dataType: 'json',
        processData: false,
        contentType: false,
        data: formData,
        success: function(response) {
          $('#loading-overlay').hide();
          if (response.status === true) {
            toastr.success(response.message || 'Nộp đơn thành công!');
            $('#applyJobModal').modal('hide');
            setTimeout(function() {
              location.reload();
            }, 1000);
          } else {
            toastr.error(response.message || 'Có lỗi xảy ra khi nộp hồ sơ.');
            if (response.errors) {
              toastr.error(response.errors);
            }
          }
        },
        error: function(xhr) {
          $('#loading-overlay').hide();
          toastr.error('Có lỗi xảy ra trong quá trình nộp hồ sơ. Vui lòng thử lại!');
        }
      });
    }

    function saveJobHeart(id, element) {
      @if (!Auth::check())
        toastr.warning('Vui lòng đăng nhập để lưu công việc này!');
        setTimeout(function() {
          window.location.href = "{{ route('account.login') }}";
        }, 1200);
        return;
      @endif

      $.ajax({
        url: '{{ route('saveJob') }}',
        type: 'post',
        data: {
          id: id,
          _token: '{{ csrf_token() }}'
        },
        dataType: 'json',
        success: function(response) {
          if (response.status === false) {
            toastr.error(response.message);
          } else {
            if (response.action === 'saved') {
              $(element).find('i').removeClass('fa-heart-o').addClass('fa-heart text-danger');
              $(element).find('.save-text').text('Đã lưu');
              toastr.success(response.message || 'Đã thêm vào mục yêu thích');
            } else {
              $(element).find('i').removeClass('fa-heart text-danger').addClass('fa-heart-o');
              $(element).find('.save-text').text('Lưu tin');
              toastr.info(response.message || 'Đã hủy lưu việc làm');
            }
          }
        },
        error: function() {
          toastr.error("Có lỗi xảy ra, vui lòng thử lại.");
        }
      });
    }

    function runJobAiAnalysis(jobId) {
      var $btn = $('#btnRunJobAiAnalysis');
      var $loading = $('#jobAiLoadingBox');
      if (!$btn.length) return;

      $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Đang phân tích...');
      $loading.removeClass('d-none');

      $.ajax({
        url: '{{ url('/jobs/detail') }}/' + jobId + '/analyze-ai',
        type: 'POST',
        dataType: 'json',
        data: { _token: '{{ csrf_token() }}' },
        success: function(res) {
          $loading.addClass('d-none');
          $btn.prop('disabled', false).html('<i class="fa fa-magic me-1"></i> <span id="btnRunJobAiLabel">Phân tích lại</span>');

          if (res.status && res.data) {
            var score = parseInt(res.score, 10) || 0;
            var d = res.data;

            $('#jobAiPromptText').addClass('d-none');
            $('#jobAiScoreLine').removeClass('d-none');
            $('#jobAiScoreValue').text(score + '%');

            $('#jobAiLevelBadge').text(d.match_level || 'Phù hợp').removeClass('d-none');

            $('#jobAiProgressWrap').removeClass('d-none');
            $('#jobAiProgressBar').css('width', score + '%').attr('aria-valuenow', score);
            $('#btnToggleJobAiDetails').removeClass('d-none');

            if (d.summary) {
              $('#jobAiSummarySpan').text(d.summary);
              $('#jobAiSummaryText').removeClass('d-none');
            } else {
              $('#jobAiSummaryText').addClass('d-none');
            }

            var renderList = function(selector, items, fallback) {
              var arr = Array.isArray(items) && items.length ? items : [fallback];
              var html = arr.map(function(item) {
                var li = document.createElement('li');
                li.textContent = item;
                return li.outerHTML;
              }).join('');
              $(selector).html(html);
            };

            renderList('#jobAiStrengthsList', d.strengths, 'Hồ sơ có nền tảng phù hợp với yêu cầu chung.');
            renderList('#jobAiMissingList', d.missing_skills, 'Không có kỹ năng thiếu đáng kể, bạn có thể tự tin ứng tuyển.');

            // Tự động mở chi tiết ngay sau khi AI phân tích xong
            var colEl = document.getElementById('aiMatchDetailsCollapse');
            if (colEl && typeof bootstrap !== 'undefined') {
              bootstrap.Collapse.getOrCreateInstance(colEl, { toggle: false }).show();
            }

            if (typeof toastr !== 'undefined') {
              toastr.success('Đã hoàn tất phân tích độ phù hợp bằng AI (' + score + '%)!');
            }
          } else {
            if (typeof toastr !== 'undefined') {
              toastr.warning(res.message || 'Không thể phân tích lúc này.');
            }
          }
        },
        error: function(xhr) {
          $loading.addClass('d-none');
          $btn.prop('disabled', false).html('<i class="fa fa-magic me-1"></i> <span id="btnRunJobAiLabel">Phân tích bằng AI</span>');
          var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Không thể kết nối AI lúc này, vui lòng thử lại.';
          if (typeof toastr !== 'undefined') {
            toastr.error(msg);
          }
        }
      });
    }

    function submitJobReport() {
      var reason = $.trim($('#report_reason').val());
      var details = $.trim($('#report_details').val());

      if (!reason) {
        toastr.warning('Vui lòng chọn lý do báo cáo vi phạm.');
        $('#report_reason').focus();
        return;
      }
      if (!details) {
        toastr.warning('Vui lòng nhập mô tả chi tiết dấu hiệu vi phạm.');
        $('#report_details').focus();
        return;
      }

      var $btn = $('#btnSubmitReport');
      var origHtml = $btn.html();
      $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Đang gửi...');

      $.ajax({
        url: '{{ route('job.report') }}',
        type: 'POST',
        dataType: 'json',
        data: $('#reportJobForm').serialize(),
        success: function(response) {
          $btn.prop('disabled', false).html(origHtml);
          if (response.status === true) {
            toastr.success(response.message || 'Đã gửi báo cáo vi phạm tới Ban quản trị TopWork!');
            $('#reportJobModal').modal('hide');
            $('#report_reason').val('');
            $('#report_details').val('');
          } else {
            toastr.error(response.message || 'Không thể gửi báo cáo. Vui lòng kiểm tra lại thông tin.');
          }
        },
        error: function() {
          $btn.prop('disabled', false).html(origHtml);
          toastr.error('Có lỗi xảy ra khi gửi báo cáo. Vui lòng thử lại sau!');
        }
      });
    }
  </script>
@endsection
