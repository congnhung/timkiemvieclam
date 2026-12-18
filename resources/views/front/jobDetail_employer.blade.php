@extends((Auth::check() && Auth::user()->role === 'employer') ? 'front.layouts.employer' : 'front.layouts.app')

@section('page_title', 'Chi tiết Chiến dịch & Duyệt Ứng viên')

@section('main')
  <section class="{{ (Auth::check() && Auth::user()->role === 'employer') ? '' : 'tw-section tw-section-alt' }}" style="{{ (Auth::check() && Auth::user()->role === 'employer') ? '' : 'padding-top: var(--sp-6);' }}">
    <div class="{{ (Auth::check() && Auth::user()->role === 'employer') ? 'container-fluid p-0' : 'container' }}">
      
      <!-- Breadcrumb -->
      <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0" style="font-size: var(--text-sm);">
          <li class="breadcrumb-item"><a href="{{ (Auth::check() && Auth::user()->role === 'employer') ? route('employer.dashboard') : route('home') }}" class="text-decoration-none text-muted">{{ (Auth::check() && Auth::user()->role === 'employer') ? 'Bảng điều khiển' : 'Trang chủ' }}</a></li>
          <li class="breadcrumb-item"><a href="{{ route('account.myJobs') }}" class="text-decoration-none text-muted">Chiến dịch tin đăng</a></li>
          <li class="breadcrumb-item active text-dark fw-medium text-truncate" style="max-width: 320px;" aria-current="page">
            {{ $job->title }}
          </li>
        </ol>
      </nav>

      <!-- DETAIL HEADER CARD -->
      <div class="tw-detail-header-card">
        <div class="d-flex flex-column flex-md-row align-items-start gap-4">
          <div>
            @php
              $companyLogo = !empty($job->user && $job->user->image)
                  ? asset('assets/user/profile_picture/thumb/' . $job->user->image)
                  : asset('assets/user/images/logo_web.jpg');
            @endphp
            <img src="{{ $companyLogo }}" alt="{{ $job->company_name }}" class="tw-detail-logo">
          </div>

          <div class="flex-grow-1">
            <h1 class="tw-detail-title">{{ $job->title }}</h1>
            <div class="tw-detail-company">
              <span>{{ $job->company_name }}</span>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-3" style="font-size: var(--text-sm);">
              <span class="text-muted">
                Đăng ngày: {{ \Carbon\Carbon::parse($job->created_at)->format('d/m/Y') }}
              </span>
              @if ($job->expiration_date)
                @php
                  $daysLeft = \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($job->expiration_date), false);
                @endphp
                <span class="text-muted">
                  Hạn nộp: <strong class="text-dark">{{ \Carbon\Carbon::parse($job->expiration_date)->format('d/m/Y') }}</strong>
                  @if ($daysLeft >= 0)
                    (Còn {{ $daysLeft }} ngày)
                  @else
                    <span class="text-danger">(Đã hết hạn)</span>
                  @endif
                </span>
              @endif
            </div>
          </div>

          <div class="d-flex flex-wrap gap-2 ms-md-auto mt-3 mt-md-0">
            <a href="#applicantsSection" class="tw-btn tw-btn-primary">
              <i class="fa fa-users me-1"></i> Danh sách ứng viên ({{ $applications->total() }})
            </a>
            <a href="{{ route('account.editJob', $job->id) }}" class="tw-btn tw-btn-outline">
              Chỉnh sửa tin
            </a>
            <a href="{{ route('jobDetail', $job->id) }}" target="_blank" class="tw-btn tw-btn-outline">
              Xem trang ứng viên
            </a>
          </div>
        </div>
      </div>

      <div class="row g-4">
        <!-- LEFT: DESCRIPTION & APPLICANTS -->
        <div class="col-lg-8">
          <!-- 6 METRICS -->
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

          <!-- DESCRIPTION -->
          <div class="tw-content-card">
            <div class="mb-4">
              <h3>Mô tả công việc</h3>
              <div>{!! !empty($job->description) ? (strip_tags($job->description) != $job->description ? $job->description : nl2br(e($job->description))) : 'Chưa có thông tin' !!}</div>
            </div>

            <div class="mb-4">
              <h3>Trách nhiệm công việc</h3>
              <div>{!! !empty($job->responsibility) ? (strip_tags($job->responsibility) != $job->responsibility ? $job->responsibility : nl2br(e($job->responsibility))) : 'Chưa có thông tin' !!}</div>
            </div>

            <div class="mb-4">
              <h3>Yêu cầu ứng viên</h3>
              <div>{!! !empty($job->qualifications) ? (strip_tags($job->qualifications) != $job->qualifications ? $job->qualifications : nl2br(e($job->qualifications))) : 'Chưa có thông tin' !!}</div>
            </div>

            <div>
              <h3>Phúc lợi</h3>
              <div>{!! !empty($job->benefits) ? (strip_tags($job->benefits) != $job->benefits ? $job->benefits : nl2br(e($job->benefits))) : 'Chưa có thông tin' !!}</div>
            </div>
          </div>
        </div>

        <!-- RIGHT: SUMMARY -->
        <div class="col-lg-4">
          <div class="tw-content-card">
            <h3 class="mb-3">Thông tin đăng tuyển</h3>
            <div class="d-flex flex-column gap-3" style="font-size: var(--text-sm);">
              @if (!empty($job->department))
                <div>
                  <span class="text-muted d-block" style="font-size: var(--text-xs); text-transform: uppercase;">Phòng ban / Bộ phận</span>
                  <a href="{{ route('employer.candidates', ['department' => $job->department]) }}" class="fw-semibold text-decoration-none" style="color: #1d4ed8;">
                    <i class="fa fa-sitemap me-1"></i>{{ $job->department }}
                  </a>
                </div>
              @endif
              @if (!empty($job->career))
                <div>
                  <span class="text-muted d-block" style="font-size: var(--text-xs); text-transform: uppercase;">Ngành nghề chuyên môn</span>
                  <span class="fw-medium">{{ $job->career->name }}</span>
                </div>
              @endif
              <div>
                <span class="text-muted d-block" style="font-size: var(--text-xs); text-transform: uppercase;">Địa chỉ</span>
                <span class="fw-medium">
                  {{ $job->location_detail ?? ($job->province ?? 'Việt Nam') }}
                </span>
              </div>
              @if (!empty($job->company_website))
                <div>
                  <span class="text-muted d-block" style="font-size: var(--text-xs); text-transform: uppercase;">Website</span>
                  <a href="{{ $job->company_website }}" target="_blank" class="text-decoration-none" style="color: var(--c-brand);">
                    {{ $job->company_website }}
                  </a>
                </div>
              @endif
              <div>
                <span class="text-muted d-block" style="font-size: var(--text-xs); text-transform: uppercase;">Người phụ trách</span>
                <span class="fw-medium">{{ $job->user->fullname }} ({{ $job->user->email }})</span>
              </div>
            </div>
          </div>
        </div>

        <!-- APPLICANTS LIST (FULL WIDTH COL-12) -->
        @if (Auth::user() && Auth::user()->id == $job->user_id)
          <style>
            .modal { z-index: 2100 !important; }
            .modal-backdrop { z-index: 2050 !important; }
          </style>
          <div class="col-12" id="applicantsSection">
            <style>
              #empJobAppsCard .emp-app-ctrl {
                font-size: 12.5px !important;
                font-weight: 600 !important;
                height: 32px !important;
                padding: 0 12px !important;
                line-height: 1 !important;
                display: inline-flex !important;
                align-items: center !important;
                gap: 5px;
                white-space: nowrap;
              }
              #empJobAppsCard table {
                width: 100% !important;
                table-layout: fixed !important;
              }
              #empJobAppsCard table th {
                font-size: 11px !important;
                font-weight: 700 !important;
                white-space: nowrap;
                padding: 10px 8px !important;
                color: #334155;
                text-transform: uppercase;
                letter-spacing: 0.02em;
              }
              #empJobAppsCard table td {
                font-size: 12.5px !important;
                padding: 10px 8px !important;
                vertical-align: middle;
                overflow-wrap: break-word;
                word-break: break-word;
              }
              #empJobAppsCard .emp-app-sub {
                font-size: 11.5px !important;
                color: #475569 !important;
                line-height: 1.35;
              }
              #empJobAppsCard .emp-app-pill {
                font-size: 11.5px !important;
                font-weight: 600 !important;
                padding: 4px 8px !important;
                border-radius: 999px !important;
                white-space: nowrap !important;
                display: inline-flex;
                align-items: center;
                gap: 4px;
                line-height: 1.2 !important;
              }
              #empJobAppsCard .emp-app-btn {
                font-size: 11.5px !important;
                font-weight: 600 !important;
                height: 29px !important;
                padding: 0 9px !important;
                border-radius: 7px !important;
                line-height: 1 !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
                gap: 4px;
                white-space: nowrap !important;
                text-decoration: none !important;
              }
              @media (max-width: 991.98px) {
                #empJobAppsCard table {
                  table-layout: auto !important;
                }
              }
            </style>
            <div class="tw-content-card shadow-sm" id="empJobAppsCard">
              <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3 pb-2 border-bottom">
                <div class="d-flex align-items-center gap-2">
                  <h5 class="mb-0 fw-bold text-dark" style="font-size: 15.5px !important;">Danh sách ứng viên nộp hồ sơ</h5>
                  <span class="emp-app-pill" style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0;">{{ $applications->total() }} hồ sơ</span>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                  @if ($applications->total() > 0)
                    <a href="{{ route('employer.exportApplications', $job->id) }}" class="btn btn-outline-success emp-app-ctrl">
                      <i class="fa fa-download"></i> Xuất Excel (.csv)
                    </a>
                  @endif
                  <span class="emp-app-sub text-nowrap">Sắp xếp:</span>
                  <div class="btn-group">
                    <a href="{{ route('JobDetail_employer', ['id' => $job->id, 'sort' => 'latest']) }}#applicantsSection"
                      class="btn emp-app-ctrl {{ ($currentSort ?? 'latest') === 'latest' ? 'btn-success text-white' : 'btn-outline-secondary' }}">
                      Mới nhất
                    </a>
                    <a href="{{ route('JobDetail_employer', ['id' => $job->id, 'sort' => 'ai_match']) }}#applicantsSection"
                      class="btn emp-app-ctrl {{ ($currentSort ?? '') === 'ai_match' ? 'btn-success text-white' : 'btn-outline-secondary' }}"
                      title="Xếp theo độ phù hợp AI từ cao xuống thấp">
                      ✨ Điểm AI Match
                    </a>
                  </div>
                </div>
              </div>

              @if ($applications->isNotEmpty())
                <div class="table-responsive" style="overflow-x: visible;">
                  <table class="table align-middle table-hover mb-0">
                    <thead class="table-light">
                      <tr>
                        <th style="width: 24%;">Ứng viên &amp; Liên hệ</th>
                        <th class="text-center" style="width: 10%;">AI Match</th>
                        <th style="width: 11%;">Ngày nộp</th>
                        <th style="width: 21%;">Hồ sơ CV &amp; Trao đổi</th>
                        <th style="width: 14%;">Trạng thái</th>
                        <th class="text-end" style="width: 20%;">Thao tác</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach ($applications as $application)
                        @php
                          $isQuickNoCv = ($application->cv_type === 'quick' || $application->cv_path === 'quick:no_cv');
                        @endphp
                        <tr>
                          <td>
                            <div class="fw-bold text-dark text-truncate" style="font-size: 13px;" title="{{ $application->user->fullname }}">{{ $application->user->fullname }}</div>
                            <div class="emp-app-sub text-truncate" title="{{ $application->user->email }}">
                              <i class="fa fa-envelope-o me-1"></i>{{ $application->user->email }}
                            </div>
                            <div class="emp-app-sub">
                              <i class="fa fa-phone me-1"></i>{{ $application->user->mobile ?: 'Chưa có SĐT' }}
                            </div>
                            @if (!empty($application->cover_letter))
                              <button type="button" class="btn p-0 mt-1 text-decoration-none fw-medium"
                                style="font-size: 11.5px !important; color: #0284c7;"
                                data-bs-toggle="modal" data-bs-target="#coverLetterModal{{ $application->id }}">
                                <i class="fa fa-envelope-open-o me-1"></i>Đọc thư giới thiệu
                              </button>
                            @endif
                            <div id="jobHrNotePreview{{ $application->id }}" class="mt-1 {{ empty($application->hr_note) ? 'd-none' : '' }}">
                              <span class="d-inline-block px-2 py-0.5 rounded-2"
                                style="background: #fffbeb; color: #92400e; border: 1px solid #fde68a; font-size: 11px; max-width: 100%; white-space: normal; line-height: 1.35;">
                                <i class="fa fa-sticky-note-o me-1"></i><strong>HR:</strong>
                                <span id="jobHrNoteText{{ $application->id }}">{{ $application->hr_note }}</span>
                              </span>
                            </div>
                          </td>
                          <td class="text-center">
                            @if ($isQuickNoCv)
                              <span class="emp-app-pill" style="background: #f1f5f9; color: #64748b; border: 1px solid #cbd5e1;" title="Ứng tuyển nhanh không đính kèm CV nên không chấm điểm AI">
                                Không chấm AI
                              </span>
                            @elseif (!empty($application->ai_match_score))
                              @php
                                $score = $application->ai_match_score;
                                $scoreBg = $score >= 80 ? '#dcfce7' : ($score >= 65 ? '#e0f2fe' : '#fef3c7');
                                $scoreColor = $score >= 80 ? '#16a34a' : ($score >= 65 ? '#0284c7' : '#d97706');
                                $scoreBorder = $score >= 80 ? '#bbf7d0' : ($score >= 65 ? '#bae6fd' : '#fde68a');
                              @endphp
                              <button type="button" class="btn emp-app-pill shadow-none"
                                style="background: {{ $scoreBg }}; color: {{ $scoreColor }}; border: 1px solid {{ $scoreBorder }};"
                                data-bs-toggle="modal" data-bs-target="#aiMatchModal{{ $application->id }}" title="Bấm để xem phân tích chi tiết của AI">
                                ✨ {{ $score }}%
                              </button>
                            @else
                              <span class="emp-app-sub">—</span>
                            @endif
                          </td>
                          <td>
                            <div class="fw-medium text-dark text-nowrap" style="font-size: 12.5px;">{{ \Carbon\Carbon::parse($application->applied_date)->format('d/m/Y') }}</div>
                            @if ($application->viewed_at)
                              <div class="emp-app-sub text-success text-nowrap"><i class="fa fa-eye me-1"></i>Đã xem</div>
                            @else
                              <div class="emp-app-sub text-nowrap"><i class="fa fa-clock-o me-1"></i>Chưa mở</div>
                            @endif
                          </td>
                          <td>
                            @php
                              $previewResumeId = $application->resume_id;
                              if (!$previewResumeId && !empty($application->cv_path) && str_starts_with($application->cv_path, 'online:')) {
                                  $parsedId = (int) str_replace('online:', '', $application->cv_path);
                                  if ($parsedId && \App\Models\Resume::where('id', $parsedId)->exists()) {
                                      $previewResumeId = $parsedId;
                                  }
                              }
                            @endphp
                            <div class="d-inline-flex align-items-center gap-1 flex-wrap">
                              @if ($isQuickNoCv)
                                <button type="button" class="btn emp-app-btn"
                                  style="background: #ecfeff; color: #0e7490; border: 1px solid #a5f3fc;"
                                  data-bs-toggle="modal" data-bs-target="#quickApplyModal{{ $application->id }}">
                                  <i class="fa fa-bolt"></i> Hồ sơ nhanh
                                </button>
                              @elseif ($previewResumeId)
                                <a href="{{ route('cv.preview', $previewResumeId) }}" target="_blank" class="emp-app-btn text-white"
                                  style="background: #00b14f; border: 1px solid #00b14f;" title="Xem CV Online trực tiếp">
                                  <i class="fa fa-id-card-o"></i> CV Online
                                </a>
                              @elseif (!empty($application->cv_path) && !str_starts_with($application->cv_path, 'online:'))
                                <a href="{{ route('view-cv', $application->cv_path) }}" target="_blank" class="emp-app-btn text-white"
                                  style="background: #00b14f; border: 1px solid #00b14f;" title="Xem trực tiếp trên trình duyệt">
                                  <i class="fa fa-eye"></i> Xem CV
                                </a>
                                <a href="{{ route('download-cv', $application->cv_path) }}" class="emp-app-btn btn-light border text-dark" title="Tải file về máy">
                                  <i class="fa fa-download"></i>
                                </a>
                              @else
                                <span class="emp-app-sub">Chưa có CV</span>
                              @endif
                              <button type="button" class="btn emp-app-btn"
                                style="background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe;"
                                onclick="startCandidateChat({{ (int) $job->id }}, {{ (int) $application->user_id }}, this)"
                                title="Nhắn tin trực tiếp với ứng viên {{ $application->user->fullname ?? '' }}">
                                <i class="fa fa-comments-o"></i> Nhắn tin
                              </button>
                            </div>
                          </td>
                          <td>
                            @if ($application->status == 1)
                              <span class="emp-app-pill" style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0;">Đã tiếp nhận</span>
                            @elseif ($application->status == 2)
                              <span class="emp-app-pill" style="background: #e0f2fe; color: #0284c7; border: 1px solid #bae6fd;">Mời phỏng vấn</span>
                              <div class="mt-1">
                                <span class="badge rounded-pill" style="background: #ede9fe; color: #6d28d9; font-size: 10.5px;">
                                  Vòng {{ $application->current_round_number }}
                                </span>
                              </div>
                            @elseif ($application->status == 3)
                              <span class="emp-app-pill" style="background: #dcfce7; color: #16a34a; border: 1px solid #bbf7d0;">Trúng tuyển</span>
                            @elseif ($application->status == 4)
                              <span class="emp-app-pill" style="background: #fee2e2; color: #dc2626; border: 1px solid #fecaca;">Chưa phù hợp</span>
                            @else
                              <span class="emp-app-pill" style="background: #fef9c3; color: #a16207; border: 1px solid #fde047;">Chờ duyệt</span>
                            @endif
                          </td>
                          <td class="text-end">
                            <div class="d-inline-flex align-items-center justify-content-end gap-1 flex-nowrap">
                              <button type="button" id="jobHrNoteBtn{{ $application->id }}"
                                class="btn emp-app-btn"
                                style="{{ !empty($application->hr_note) ? 'background: #fffbeb; color: #b45309; border: 1px solid #fcd34d;' : 'background: #f8fafc; color: #475569; border: 1px solid #cbd5e1;' }}"
                                data-bs-toggle="modal" data-bs-target="#jobHrNoteModal{{ $application->id }}"
                                title="Ghi chú HR">
                                <i class="fa fa-sticky-note-o"></i> Ghi chú
                              </button>
                              <button type="button" class="btn emp-app-btn text-white"
                                style="background: #00b14f; border: 1px solid #00b14f;"
                                onclick="showMessagePopup(event, {{ $application->id }})" title="Xử lý hồ sơ & Lên lịch hẹn phỏng vấn">
                                <i class="fa fa-sliders"></i> Xử lý
                              </button>
                            </div>
                          </td>
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>

                @if ($applications->hasPages())
                  <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 pt-3 mt-3 border-top">
                    <div class="emp-app-sub">
                      Hiển thị <strong>{{ $applications->firstItem() }}–{{ $applications->lastItem() }}</strong> trong tổng số <strong>{{ $applications->total() }}</strong> hồ sơ
                    </div>
                    <div>
                      {{ $applications->fragment('applicantsSection')->links() }}
                    </div>
                  </div>
                @endif

                {{-- Các Modal chi tiết đặt ngoài bảng để HTML hợp lệ và không ảnh hưởng bố cục cột --}}
                @foreach ($applications as $application)
                        <!-- Modal Hồ sơ ứng tuyển nhanh (Không cần CV) -->
                        @if ($application->cv_type === 'quick' || $application->cv_path === 'quick:no_cv')
                          @php $qd = is_array($application->quick_apply_data) ? $application->quick_apply_data : []; @endphp
                          <div class="modal fade" id="quickApplyModal{{ $application->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                              <div class="modal-content" style="border-radius: var(--r-lg, 14px);">
                                <div class="modal-header" style="background: #ecfeff; border-bottom: 1px solid #a5f3fc;">
                                  <h5 class="modal-title fw-bold fs-6" style="color: #0e7490;">
                                    <i class="fa fa-bolt me-1"></i> Hồ sơ ứng tuyển nhanh (Không cần CV)
                                  </h5>
                                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body p-4" style="font-size: 13.5px;">
                                  <div class="mb-2"><strong>Họ và tên:</strong> {{ $qd['fullname'] ?? $application->user->fullname }}</div>
                                  <div class="mb-2">
                                    <strong>Số điện thoại:</strong>
                                    @php $qPhoneVal = $qd['phone'] ?? ($application->user->mobile ?? ''); @endphp
                                    @if ($qPhoneVal)
                                      <a href="tel:{{ $qPhoneVal }}" class="fw-bold text-success text-decoration-none">{{ $qPhoneVal }}</a>
                                    @else
                                      <span class="text-muted">Chưa cung cấp</span>
                                    @endif
                                  </div>
                                  <div class="mb-2"><strong>Email:</strong> {{ $qd['email'] ?? $application->user->email }}</div>
                                  <div class="mb-2"><strong>Kinh nghiệm:</strong> {{ $qd['experience'] ?? 'Chưa ghi' }}</div>
                                  <div class="mb-3"><strong>Khu vực:</strong> {{ !empty($qd['province']) ? $qd['province'] : 'Chưa ghi' }}</div>
                                  @if (!empty($qd['summary']) || !empty($application->cover_letter))
                                    <div class="p-3 rounded-3 border bg-light" style="white-space: pre-line; line-height: 1.6;">
                                      {{ !empty($qd['summary']) ? $qd['summary'] : $application->cover_letter }}
                                    </div>
                                  @endif
                                </div>
                              </div>
                            </div>
                          </div>
                        @endif

                        <!-- Modal Chi tiết AI Match Score -->
                        @if (!empty($application->ai_match_data))
                          <div class="modal fade" id="aiMatchModal{{ $application->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                              <div class="modal-content" style="border-radius: var(--r-lg);">
                                <div class="modal-header border-bottom pb-3">
                                  <h5 class="modal-title fw-bold text-dark fs-6 d-flex align-items-center gap-2">
                                    <span>✨ Đánh giá AI Match:</span>
                                    <span class="text-success">{{ $application->user->fullname }}</span>
                                  </h5>
                                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body p-4">
                                  <div class="text-center pb-3 border-bottom mb-3">
                                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2"
                                      style="width: 72px; height: 72px; background: {{ $scoreBg }}; color: {{ $scoreColor }}; font-size: 26px; font-weight: 800; border: 2px solid {{ $scoreBorder }};">
                                      {{ $application->ai_match_score }}%
                                    </div>
                                    <h6 class="fw-bold mb-1" style="color: {{ $scoreColor }};">
                                      {{ $application->ai_match_data['match_level'] ?? 'Phù hợp' }}
                                    </h6>
                                    @if (!empty($application->ai_match_data['summary']))
                                      <p class="text-muted small mb-0 fst-italic" style="font-size: 12.5px;">
                                        "{{ $application->ai_match_data['summary'] }}"
                                      </p>
                                    @endif
                                  </div>

                                  @if (!empty($application->ai_match_data['strengths']))
                                    <div class="mb-3">
                                      <strong class="text-success small mb-1.5 d-block" style="font-size: 13px;">
                                        Điểm mạnh nổi bật:
                                      </strong>
                                      <ul class="mb-0 ps-3 small text-muted" style="font-size: 12.5px; line-height: 1.6;">
                                        @foreach ($application->ai_match_data['strengths'] as $st)
                                          <li>{{ $st }}</li>
                                        @endforeach
                                      </ul>
                                    </div>
                                  @endif

                                  @if (!empty($application->ai_match_data['missing_skills']))
                                    <div class="mb-0">
                                      <strong class="text-warning small mb-1.5 d-block" style="font-size: 13px; color: #d97706 !important;">
                                        Điểm cần lưu ý / kiểm tra thêm khi phỏng vấn:
                                      </strong>
                                      <ul class="mb-0 ps-3 small text-muted" style="font-size: 12.5px; line-height: 1.6;">
                                        @foreach ($application->ai_match_data['missing_skills'] as $ms)
                                          <li>{{ $ms }}</li>
                                        @endforeach
                                      </ul>
                                    </div>
                                  @endif
                                </div>
                                <div class="modal-footer border-top pt-2">
                                  <button type="button" class="tw-btn tw-btn-outline" data-bs-dismiss="modal">Đóng</button>
                                </div>
                              </div>
                            </div>
                          </div>
                        @endif

                        @if (!empty($application->cover_letter))
                          <div class="modal fade" id="coverLetterModal{{ $application->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                              <div class="modal-content" style="border-radius: 14px; border: 1px solid #e2e8f0;">
                                <div class="modal-header border-bottom pb-3">
                                  <h5 class="modal-title fw-bold text-dark fs-6">
                                    Thư giới thiệu — <span class="text-success">{{ $application->user->fullname }}</span>
                                  </h5>
                                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body p-4">
                                  <div class="p-3 rounded-3" style="background: #f8fafc; border: 1px solid #e2e8f0; white-space: pre-line; font-size: 13.5px; line-height: 1.65; color: #334155;">{{ $application->cover_letter }}</div>
                                </div>
                                <div class="modal-footer border-top pt-2">
                                  <button type="button" class="tw-btn tw-btn-outline" data-bs-dismiss="modal">Đóng</button>
                                </div>
                              </div>
                            </div>
                          </div>
                        @endif

                        <!-- Modal Phê duyệt & Hẹn lịch phỏng vấn -->
                        <div class="modal fade" id="processApplicationModal{{ $application->id }}" tabindex="-1"
                          aria-labelledby="processApplicationModalLabel{{ $application->id }}" aria-hidden="true">
                          <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content" style="border-radius: var(--r-lg); border: 1px solid var(--c-border);">
                              <div class="modal-header border-bottom pb-3">
                                <h5 class="modal-title fw-bold" id="processApplicationModalLabel{{ $application->id }}">
                                  Xử lý hồ sơ & Hẹn lịch phỏng vấn: {{ $application->user->fullname }}
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body p-4">
                                <form action="{{ route('process.application', ['id' => $application->id]) }}" method="POST">
                                  @csrf
                                  <input type="hidden" name="id" value="{{ $application->id }}">

                                  <div class="tw-form-group mb-3">
                                    <label class="fw-semibold mb-1" for="approvalSelect{{ $application->id }}">Trạng thái xét duyệt hồ sơ</label>
                                    <select class="tw-input" id="approvalSelect{{ $application->id }}" name="approval_status" onchange="toggleInterviewFields({{ $application->id }}, this.value)">
                                      <option value="0" {{ $application->status == '0' ? 'selected' : '' }}>⏳ Đang chờ xét duyệt</option>
                                      <option value="1" {{ $application->status == '1' ? 'selected' : '' }}>📄 Đã tiếp nhận hồ sơ</option>
                                      <option value="2" {{ $application->status == '2' ? 'selected' : '' }}>📅 Mời phỏng vấn</option>
                                      <option value="3" {{ $application->status == '3' ? 'selected' : '' }}>🎉 Trúng tuyển / Mời nhận việc</option>
                                      <option value="4" {{ $application->status == '4' ? 'selected' : '' }}>❌ Chưa phù hợp / Từ chối</option>
                                    </select>
                                  </div>

                                  <!-- Khung Hẹn lịch phỏng vấn thông minh (Hiển thị khi chọn status = 2) -->
                                  <div id="interviewBox{{ $application->id }}" class="p-3 mb-3 rounded-3"
                                    style="background: #f8fafc; border: 1px solid #e2e8f0; display: {{ $application->status == '2' ? 'block' : 'none' }};">
                                    <h6 class="fw-bold text-success mb-2 d-flex align-items-center gap-1.5" style="font-size: 14px;">
                                      <i class="fa fa-calendar-check-o"></i> Thiết lập lịch phỏng vấn (Nhiều vòng: V1, V2, V3...)
                                    </h6>

                                    @if (($application->interviews ?? collect())->isNotEmpty())
                                      <div class="mb-3 d-flex flex-wrap gap-1.5">
                                        @foreach ($application->interviews as $rd)
                                          <span class="badge rounded-pill" style="background: {{ $rd->result === 'passed' ? '#dcfce7' : ($rd->result === 'failed' ? '#fee2e2' : '#e0f2fe') }}; color: {{ $rd->result === 'passed' ? '#15803d' : ($rd->result === 'failed' ? '#b91c1c' : '#0369a1') }}; font-size: 11px;">
                                            {{ $rd->round_name }} ({{ $rd->result === 'passed' ? 'Đã đỗ' : ($rd->result === 'failed' ? 'Chưa đạt' : 'Đang hẹn') }})
                                          </span>
                                        @endforeach
                                      </div>
                                    @endif

                                    <div class="row g-3">
                                      <div class="col-md-5">
                                        <label class="small fw-semibold text-dark mb-1">Chọn vòng phỏng vấn *</label>
                                        @php $defaultJobRound = $application->interview ? $application->current_round_number : 1; @endphp
                                        <select class="tw-input" name="round_number" onchange="syncJobRoundName('jobRoundName{{ $application->id }}', this.value)">
                                          @foreach (\App\Models\Interview::roundPresets() as $rNum => $rTitle)
                                            <option value="{{ $rNum }}" {{ $defaultJobRound == $rNum ? 'selected' : '' }}>
                                              Vòng {{ $rNum }}{{ $application->interview && $rNum == $application->next_round_number ? ' (Đỗ vòng trước → Lên vòng mới)' : '' }}
                                            </option>
                                          @endforeach
                                        </select>
                                      </div>

                                      <div class="col-md-7">
                                        <label class="small fw-semibold text-dark mb-1">Tên vòng phỏng vấn</label>
                                        <input type="text" class="tw-input" id="jobRoundName{{ $application->id }}" name="round_name"
                                          value="{{ $application->current_round_name }}">
                                      </div>

                                      <div class="col-md-6">
                                        <label class="small fw-semibold text-dark mb-1">Thời gian phỏng vấn *</label>
                                        <input type="datetime-local" class="tw-input" name="interview_date"
                                          value="{{ $application->interview_date ? \Carbon\Carbon::parse($application->interview_date)->format('Y-m-d\TH:i') : '' }}">
                                      </div>

                                      <div class="col-md-6">
                                        <label class="small fw-semibold text-dark mb-1">Hình thức phỏng vấn *</label>
                                        <select class="tw-input" name="interview_type" id="interviewType{{ $application->id }}" onchange="updateInterviewPlaceholder({{ $application->id }}, this.value)">
                                          <option value="offline" {{ ($application->interview_type ?? 'offline') === 'offline' ? 'selected' : '' }}>🏢 Trực tiếp tại văn phòng</option>
                                          <option value="online" {{ ($application->interview_type ?? '') === 'online' ? 'selected' : '' }}>🌐 Trực tuyến (Google Meet / Zoom / Teams)</option>
                                        </select>
                                      </div>

                                      <div class="col-md-6">
                                        <label class="small fw-semibold text-dark mb-1" id="locationLabel{{ $application->id }}">
                                          {{ ($application->interview_type ?? 'offline') === 'online' ? 'Link phòng họp trực tuyến *' : 'Địa điểm phỏng vấn *' }}
                                        </label>
                                        <input type="text" class="tw-input" id="interviewLocation{{ $application->id }}" name="interview_location"
                                          placeholder="{{ ($application->interview_type ?? 'offline') === 'online' ? 'VD: https://meet.google.com/xyz-abcd-efg' : 'VD: Tầng 5, Tòa nhà Golden Palm, 21 Lê Văn Lương...' }}"
                                          value="{{ $application->interview_location ?? (Auth::user()->location_detail ?? '') }}">
                                      </div>

                                      <div class="col-md-6">
                                        <label class="small fw-semibold text-dark mb-1">Người liên hệ / Phụ trách</label>
                                        <input type="text" class="tw-input" name="interview_contact"
                                          placeholder="Họ tên - SĐT (VD: Ms. Hoa - 0987654321)"
                                          value="{{ $application->interview_contact ?? ((Auth::user()->fullname ?? '') . (Auth::user()->mobile ? ' - ' . Auth::user()->mobile : '')) }}">
                                      </div>

                                      <div class="col-12">
                                        <label class="small fw-semibold text-dark mb-1">Dặn dò ứng viên chuẩn bị</label>
                                        <input type="text" class="tw-input" name="interview_notes"
                                          placeholder="VD: Vui lòng mang theo CV bản in và portfolio dự án..."
                                          value="{{ $application->interview_notes ?? '' }}">
                                      </div>
                                    </div>
                                  </div>

                                  <!-- Khung Thư mời nhận việc Offer Letter (Hiển thị khi chọn status = 3) -->
                                  <div id="offerBox{{ $application->id }}" class="p-3 mb-3 rounded-3"
                                    style="background: #ecfdf5; border: 1px solid #a7f3d0; display: {{ $application->status == '3' ? 'block' : 'none' }};">
                                    <h6 class="fw-bold text-success mb-3 d-flex align-items-center gap-1.5" style="font-size: 14px;">
                                      <i class="fa fa-briefcase"></i> Thiết lập Thư mời nhận việc (Offer Letter)
                                    </h6>
                                    <div class="row g-3">
                                      <div class="col-md-6">
                                        <label class="small fw-semibold text-dark mb-1">Ngày & Giờ hẹn đi làm chính thức</label>
                                        <input type="datetime-local" class="tw-input" name="offer_start_date"
                                          value="{{ $application->offer_start_date ? \Carbon\Carbon::parse($application->offer_start_date)->format('Y-m-d\TH:i') : '' }}">
                                      </div>
                                      <div class="col-md-6">
                                        <label class="small fw-semibold text-dark mb-1">Mức lương & Đãi ngộ chính thức</label>
                                        <input type="text" class="tw-input" name="offer_salary"
                                          placeholder="VD: 20.000.000 VNĐ/tháng (Gross)"
                                          value="{{ $application->offer_salary ?: ($job->salary ?? '') }}">
                                      </div>
                                      <div class="col-md-6">
                                        <label class="small fw-semibold text-dark mb-1">Thời gian thử việc</label>
                                        <input type="text" class="tw-input" name="offer_probation"
                                          placeholder="VD: 2 tháng (hưởng 85% lương)"
                                          value="{{ $application->offer_probation ?: '2 tháng (hưởng 85% lương)' }}">
                                      </div>
                                      <div class="col-md-6">
                                        <label class="small fw-semibold text-dark mb-1">Người tiếp đón (HR)</label>
                                        <input type="text" class="tw-input" name="offer_contact"
                                          value="{{ $application->offer_contact ?: ((Auth::user()->fullname ?? '') . (Auth::user()->mobile ? ' - ' . Auth::user()->mobile : '')) }}">
                                      </div>
                                      <div class="col-12">
                                        <label class="small fw-semibold text-dark mb-1">Địa điểm nhận việc / làm việc</label>
                                        <input type="text" class="tw-input" name="offer_location"
                                          value="{{ $application->offer_location ?: ($job->location_detail ?? (Auth::user()->location_detail ?? '')) }}">
                                      </div>
                                      <div class="col-12">
                                        <label class="small fw-semibold text-dark mb-1">Hồ sơ mang theo & Lưu ý ngày đầu đi làm</label>
                                        <input type="text" class="tw-input" name="offer_notes"
                                          placeholder="VD: CCCD công chứng, bằng tốt nghiệp, 02 ảnh 3x4..."
                                          value="{{ $application->offer_notes ?? '' }}">
                                      </div>
                                    </div>
                                  </div>

                                  <div class="tw-form-group mb-3">
                                    <label class="fw-semibold mb-1">Nhận xét đánh giá vòng trước (nếu lên vòng / chốt KQ)</label>
                                    <textarea class="tw-input" name="evaluation_notes" rows="2"
                                      placeholder="Tùy chọn: Nhận xét chuyên môn gửi kèm trong hồ sơ & Email..."></textarea>
                                  </div>

                                  <div class="tw-form-group mb-3">
                                    <label class="fw-semibold mb-1" for="messageContent_{{ $application->id }}">Lời nhắn gửi kèm thông báo & Email ({{ $application->user->email ?? '' }})</label>
                                    <textarea class="tw-input" id="messageContent_{{ $application->id }}" name="message" rows="2"
                                      placeholder="Nhập lời chúc mừng, dặn dò hoặc phản hồi tới ứng viên..."></textarea>
                                  </div>

                                  <div class="d-flex justify-content-end gap-2 pt-2">
                                    <button type="button" class="tw-btn tw-btn-outline" data-bs-dismiss="modal">Đóng</button>
                                    <button type="submit" class="tw-btn tw-btn-primary">
                                      <i class="fa fa-paper-plane me-1"></i> Lưu & Gửi thông báo + Gmail
                                    </button>
                                  </div>
                                </form>
                              </div>
                            </div>
                          </div>
                        </div>

                        <!-- Modal Ghi chú HR đơn giản (AJAX) -->
                        <div class="modal fade" id="jobHrNoteModal{{ $application->id }}" tabindex="-1" aria-hidden="true">
                          <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content" style="border-radius: 14px;">
                              <div class="modal-header" style="background: #fffbeb; border-bottom: 1px solid #fde68a;">
                                <h5 class="modal-title fw-bold fs-6" style="color: #92400e;">
                                  <i class="fa fa-sticky-note-o me-1"></i> Ghi chú — {{ $application->user->fullname ?? 'Ứng viên' }}
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                              </div>
                              <div class="modal-body p-4" style="font-size: 13.5px;">
                                <p class="text-muted small mb-3">
                                  <i class="fa fa-lock me-1"></i> Ghi chú riêng để HR dễ nhớ khi theo dõi hồ sơ (ứng viên không nhìn thấy).
                                </p>
                                <div>
                                  <label class="form-label fw-semibold small">Nội dung ghi chú</label>
                                  <textarea id="jobHrNoteInput{{ $application->id }}" rows="4" class="form-control form-control-sm"
                                    placeholder="Nhập ghi chú nhanh về ứng viên...">{{ $application->hr_note }}</textarea>
                                </div>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Đóng</button>
                                <button type="button" id="jobHrNoteSubmit{{ $application->id }}" class="btn btn-sm text-white fw-semibold px-3"
                                  style="background: #00b14f;" onclick="saveJobHrNote({{ $application->id }})">
                                  <i class="fa fa-check me-1"></i> Lưu ghi chú
                                </button>
                              </div>
                            </div>
                          </div>
                        </div>
                @endforeach
              @else
                <p class="text-muted mb-0 small">Chưa có ứng viên nào nộp hồ sơ cho vị trí này.</p>
              @endif
            </div>
          </div>
        @endif
      </div>
    </div>
  </section>
@endsection

@section('customJs')
  <script>
    const JOB_ROUND_PRESETS = @json(\App\Models\Interview::roundPresets());

    function syncJobRoundName(inputId, roundNum) {
      var inp = document.getElementById(inputId);
      if (inp && JOB_ROUND_PRESETS[roundNum]) {
        inp.value = JOB_ROUND_PRESETS[roundNum];
      }
    }

    function showMessagePopup(event, applicationId) {
      event.preventDefault();
      var modalElement = document.getElementById('processApplicationModal' + applicationId);
      if (modalElement) {
        var modal = bootstrap.Modal.getOrCreateInstance(modalElement);
        modal.show();
      }
    }

    function toggleInterviewFields(appId, status) {
      var box = document.getElementById('interviewBox' + appId);
      if (box) {
        box.style.display = (status === '2') ? 'block' : 'none';
      }
      var offerBox = document.getElementById('offerBox' + appId);
      if (offerBox) {
        offerBox.style.display = (status === '3') ? 'block' : 'none';
      }
    }

    function updateInterviewPlaceholder(appId, type) {
      var locInput = document.getElementById('interviewLocation' + appId);
      var locLabel = document.getElementById('locationLabel' + appId);
      if (type === 'online') {
        if (locLabel) locLabel.innerText = 'Link phòng họp trực tuyến (Google Meet / Zoom) *';
        if (locInput && !locInput.value.startsWith('http')) {
          locInput.placeholder = 'VD: https://meet.google.com/xyz-abcd-efg';
        }
      } else {
        if (locLabel) locLabel.innerText = 'Địa điểm phỏng vấn *';
        if (locInput) {
          locInput.placeholder = 'VD: Tầng 5, Tòa nhà Golden Palm, 21 Lê Văn Lương...';
        }
      }
    }

    function saveJobHrNote(appId) {
      var ta = document.getElementById('jobHrNoteInput' + appId);
      var btn = document.getElementById('jobHrNoteSubmit' + appId);
      if (!ta || !btn) return;

      var oldHtml = btn.innerHTML;
      btn.disabled = true;
      btn.innerHTML = '<i class="fa fa-spinner fa-spin me-1"></i> Đang lưu...';

      $.ajax({
        url: '{{ url('/account/employer-candidates') }}/' + appId + '/hr-note',
        type: 'POST',
        dataType: 'json',
        data: {
          _token: '{{ csrf_token() }}',
          hr_note: ta.value
        },
        success: function(res) {
          btn.disabled = false;
          btn.innerHTML = oldHtml;
          if (res.status) {
            var previewWrap = document.getElementById('jobHrNotePreview' + appId);
            var previewText = document.getElementById('jobHrNoteText' + appId);
            var triggerBtn = document.getElementById('jobHrNoteBtn' + appId);

            if (res.hr_note) {
              if (previewText) previewText.textContent = res.hr_note;
              if (previewWrap) previewWrap.classList.remove('d-none');
              if (triggerBtn) {
                triggerBtn.style.background = '#fffbeb';
                triggerBtn.style.color = '#b45309';
                triggerBtn.style.border = '1px solid #fcd34d';
              }
            } else {
              if (previewText) previewText.textContent = '';
              if (previewWrap) previewWrap.classList.add('d-none');
              if (triggerBtn) {
                triggerBtn.style.background = '#f8fafc';
                triggerBtn.style.color = '#475569';
                triggerBtn.style.border = '1px solid #cbd5e1';
              }
            }

            var modalEl = document.getElementById('jobHrNoteModal' + appId);
            if (modalEl && typeof bootstrap !== 'undefined') {
              bootstrap.Modal.getOrCreateInstance(modalEl).hide();
            }
            if (typeof toastr !== 'undefined') {
              toastr.success(res.message || 'Đã lưu ghi chú nội bộ HR!');
            }
          }
        },
        error: function() {
          btn.disabled = false;
          btn.innerHTML = oldHtml;
          if (typeof toastr !== 'undefined') {
            toastr.error('Không thể lưu ghi chú lúc này. Vui lòng thử lại!');
          }
        }
      });
    }
  </script>
@endsection
