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
              <i class="fa fa-users me-1"></i> Danh sách ứng viên ({{ $applications->count() }})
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
              <div class="tw-metric-value">{{ !empty($job->experience) ? $job->experience . ' năm' : 'Không yêu cầu' }}</div>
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
            <div class="tw-content-card shadow-sm">
              <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4 pb-2 border-bottom">
                <div class="d-flex align-items-center gap-2">
                  <h3 class="mb-0 border-0 pb-0">Danh sách ứng viên nộp hồ sơ</h3>
                  <span class="tw-job-badge tw-badge-type">{{ $applications->count() }} hồ sơ</span>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                  @if ($applications->isNotEmpty())
                    <a href="{{ route('employer.exportApplications', $job->id) }}" class="btn btn-sm btn-outline-success fw-semibold" style="font-size: 12px;">
                      <i class="fa fa-download me-1"></i> Xuất Excel (.csv)
                    </a>
                  @endif
                  <span class="text-muted small text-nowrap" style="font-size: 12px;">Sắp xếp:</span>
                  <div class="btn-group btn-group-sm">
                    <a href="{{ route('JobDetail_employer', ['id' => $job->id, 'sort' => 'latest']) }}" class="btn {{ ($currentSort ?? 'latest') === 'latest' ? 'btn-success' : 'btn-outline-secondary' }}" style="font-size: 12px;">
                      Mới nhất
                    </a>
                    <a href="{{ route('JobDetail_employer', ['id' => $job->id, 'sort' => 'ai_match']) }}" class="btn {{ ($currentSort ?? '') === 'ai_match' ? 'btn-success' : 'btn-outline-secondary' }}" style="font-size: 12px;" title="Xếp theo độ phù hợp AI từ cao xuống thấp">
                      ✨ Điểm AI Match
                    </a>
                  </div>
                </div>
              </div>

              @if ($applications->isNotEmpty())
                <div class="table-responsive">
                  <table class="table align-middle table-hover" style="font-size: var(--text-sm);">
                    <thead class="table-light">
                      <tr>
                        <th class="fw-semibold py-3" style="min-width: 170px;">Ứng viên</th>
                        <th class="fw-semibold py-3" style="min-width: 220px;">Liên hệ</th>
                        <th class="fw-semibold py-3 text-center" style="min-width: 140px;">Độ phù hợp AI</th>
                        <th class="fw-semibold py-3" style="min-width: 130px;">Ngày nộp</th>
                        <th class="fw-semibold py-3" style="min-width: 140px;">CV Ứng tuyển</th>
                        <th class="fw-semibold py-3" style="min-width: 140px;">Trạng thái</th>
                        <th class="text-end fw-semibold py-3" style="min-width: 160px;">Thao tác</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach ($applications as $application)
                        <tr>
                          <td class="py-3">
                            <strong class="text-dark d-block" style="font-size: 14.5px;">{{ $application->user->fullname }}</strong>
                            @if (!empty($application->cover_letter))
                              <button type="button" class="btn btn-sm p-0 mt-1 text-decoration-none fw-semibold"
                                style="font-size: 11.5px; color: #0284c7;"
                                data-bs-toggle="modal" data-bs-target="#coverLetterModal{{ $application->id }}">
                                <i class="fa fa-envelope-open-o me-1"></i>Đọc thư giới thiệu
                              </button>
                            @endif
                          </td>
                          <td class="py-3">
                            <div><i class="fa fa-envelope-o text-muted me-1"></i>{{ $application->user->email }}</div>
                            <small class="text-muted"><i class="fa fa-phone text-muted me-1"></i>{{ $application->user->mobile ?? 'Chưa có SĐT' }}</small>
                          </td>
                          <td class="text-center py-3">
                            @if (!empty($application->ai_match_score))
                              @php
                                $score = $application->ai_match_score;
                                $scoreBg = $score >= 80 ? '#dcfce7' : ($score >= 65 ? '#e0f2fe' : '#fef3c7');
                                $scoreColor = $score >= 80 ? '#16a34a' : ($score >= 65 ? '#0284c7' : '#d97706');
                                $scoreBorder = $score >= 80 ? '#bbf7d0' : ($score >= 65 ? '#bae6fd' : '#fde68a');
                              @endphp
                              <button type="button" class="btn btn-sm text-nowrap fw-bold px-2.5 py-1 rounded-pill shadow-none"
                                style="font-size: 12px; background: {{ $scoreBg }}; color: {{ $scoreColor }}; border: 1px solid {{ $scoreBorder }};"
                                data-bs-toggle="modal" data-bs-target="#aiMatchModal{{ $application->id }}" title="Bấm để xem phân tích chi tiết của AI">
                                ✨ {{ $score }}%
                              </button>
                            @else
                              <span class="text-muted small" style="font-size: 11px;">Đang tính...</span>
                            @endif
                          </td>
                          <td class="py-3">
                            <span class="fw-medium text-dark">{{ \Carbon\Carbon::parse($application->applied_date)->format('d/m/Y') }}</span>
                            @if ($application->viewed_at)
                              <span class="d-block text-success small" style="font-size: 11px;">
                                <i class="fa fa-eye me-0.5"></i> Đã xem
                              </span>
                            @else
                              <span class="d-block text-muted small" style="font-size: 11px;">
                                <i class="fa fa-clock-o me-0.5"></i> Chưa mở
                              </span>
                            @endif
                          </td>
                          <td class="py-3">
                            @php
                              $previewResumeId = $application->resume_id;
                              if (!$previewResumeId && !empty($application->cv_path) && str_starts_with($application->cv_path, 'online:')) {
                                  $parsedId = (int) str_replace('online:', '', $application->cv_path);
                                  if ($parsedId && \App\Models\Resume::where('id', $parsedId)->exists()) {
                                      $previewResumeId = $parsedId;
                                  }
                              }
                            @endphp
                            @if ($previewResumeId)
                              <a href="{{ route('cv.preview', $previewResumeId) }}" target="_blank" class="tw-btn tw-btn-primary" style="padding: 4px 10px; font-size: 12px;" title="Xem CV Online trực tiếp">
                                <i class="fa fa-id-card-o me-1"></i> CV Online
                              </a>
                            @elseif (!empty($application->cv_path) && !str_starts_with($application->cv_path, 'online:'))
                              <div class="d-inline-flex gap-1">
                                <a href="{{ route('view-cv', $application->cv_path) }}" target="_blank" class="tw-btn tw-btn-primary" style="padding: 4px 10px; font-size: 12px;" title="Xem trực tiếp trên trình duyệt">
                                  <i class="fa fa-eye me-1"></i> Xem
                                </a>
                                <a href="{{ route('download-cv', $application->cv_path) }}" class="tw-btn tw-btn-outline" style="padding: 4px 8px; font-size: 12px;" title="Tải file về máy">
                                  <i class="fa fa-download"></i>
                                </a>
                              </div>
                            @else
                              <span class="text-muted small">Chưa có CV</span>
                            @endif
                          </td>
                          <td class="py-3">
                            @if ($application->status == 1)
                              <span class="tw-job-badge tw-badge-type">Đã tiếp nhận</span>
                            @elseif ($application->status == 2)
                              <span class="tw-job-badge" style="background: #e0f2fe; color: #0284c7; border: 1px solid #bae6fd;">Mời phỏng vấn</span>
                            @elseif ($application->status == 3)
                              <span class="tw-job-badge" style="background: #dcfce7; color: #16a34a; border: 1px solid #bbf7d0;">Trúng tuyển</span>
                            @elseif ($application->status == 4)
                              <span class="tw-job-badge" style="background: #fee2e2; color: #dc2626; border: 1px solid #fecaca;">Chưa phù hợp</span>
                            @else
                              <span class="tw-job-badge tw-badge-salary">Đang chờ duyệt</span>
                            @endif
                          </td>
                          <td class="text-end text-nowrap py-3">
                            <button type="button" class="tw-btn tw-btn-primary" style="padding: 6px 14px; font-size: var(--text-xs); font-weight: 600;"
                              onclick="showMessagePopup(event, {{ $application->id }})" title="Xử lý hồ sơ & Lên lịch hẹn phỏng vấn">
                              <i class="fa fa-sliders me-1"></i> Xử lý & Hẹn lịch
                            </button>
                          </td>
                        </tr>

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
                                    <h6 class="fw-bold text-success mb-3 d-flex align-items-center gap-1.5" style="font-size: 14px;">
                                      <i class="fa fa-calendar-check-o"></i> Thiết lập lịch phỏng vấn
                                    </h6>

                                    <div class="row g-3">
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

                                  <div class="tw-form-group mb-3">
                                    <label class="fw-semibold mb-1" for="messageContent_{{ $application->id }}">Lời nhắn gửi kèm thông báo</label>
                                    <textarea class="tw-input" id="messageContent_{{ $application->id }}" name="message" rows="2"
                                      placeholder="Nhập lời chúc mừng, dặn dò hoặc phản hồi tới ứng viên..."></textarea>
                                  </div>

                                  <div class="d-flex justify-content-end gap-2 pt-2">
                                    <button type="button" class="tw-btn tw-btn-outline" data-bs-dismiss="modal">Đóng</button>
                                    <button type="submit" class="tw-btn tw-btn-primary">
                                      <i class="fa fa-paper-plane me-1"></i> Lưu & Gửi thông báo
                                    </button>
                                  </div>
                                </form>
                              </div>
                            </div>
                          </div>
                        </div>
                      @endforeach
                    </tbody>
                  </table>
                </div>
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
  </script>
@endsection
