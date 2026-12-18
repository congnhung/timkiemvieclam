@extends('front.layouts.employer')

@section('page_title', 'Quản lý Lịch hẹn Phỏng vấn & Kết quả')

@section('main')
{{-- 4 KPI Summary Cards --}}
<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3">
    <a href="{{ route('employer.interviews', ['tab' => 'waiting', 'job_id' => Request::get('job_id')]) }}" class="text-decoration-none d-block h-100">
      <div class="tw-saas-card h-100 p-3" style="{{ ($tab ?? 'waiting') === 'waiting' ? 'border-color: #38bdf8; box-shadow: 0 0 0 2px rgba(2,132,199,0.12);' : '' }}">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <span class="text-muted small fw-medium">Đang chờ phỏng vấn</span>
          <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; background: #e0f2fe; color: #0284c7;">
            <i class="fa fa-clock-o"></i>
          </div>
        </div>
        <h2 class="mb-0" style="color: #0284c7;">{{ $waitingInterviewCount }}</h2>
        <small class="text-muted">ứng viên đã hẹn lịch</small>
      </div>
    </a>
  </div>

  <div class="col-sm-6 col-xl-3">
    <a href="{{ route('employer.interviews', ['tab' => 'today', 'job_id' => Request::get('job_id')]) }}" class="text-decoration-none d-block h-100">
      <div class="tw-saas-card h-100 p-3" style="{{ ($tab ?? '') === 'today' ? 'border-color: #a78bfa; box-shadow: 0 0 0 2px rgba(124,58,237,0.12);' : '' }}">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <span class="text-muted small fw-medium">Phỏng vấn hôm nay</span>
          <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; background: #f3e8ff; color: #7c3aed;">
            <i class="fa fa-calendar"></i>
          </div>
        </div>
        <h2 class="mb-0" style="color: #7c3aed;">{{ $todayInterviewCount }}</h2>
        <small class="text-muted">lịch diễn ra trong ngày</small>
      </div>
    </a>
  </div>

  <div class="col-sm-6 col-xl-3">
    <a href="{{ route('employer.interviews', ['tab' => 'passed', 'job_id' => Request::get('job_id')]) }}" class="text-decoration-none d-block h-100">
      <div class="tw-saas-card h-100 p-3" style="{{ ($tab ?? '') === 'passed' ? 'border-color: #4ade80; box-shadow: 0 0 0 2px rgba(0,177,79,0.12);' : '' }}">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <span class="text-muted small fw-medium">CV đã đạt (Trúng tuyển)</span>
          <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; background: #ecfdf5; color: #00b14f;">
            <i class="fa fa-check-circle"></i>
          </div>
        </div>
        <h2 class="mb-0" style="color: #00b14f;">{{ $passedCount }}</h2>
        <small class="text-muted">ứng viên đạt yêu cầu</small>
      </div>
    </a>
  </div>

  <div class="col-sm-6 col-xl-3">
    <a href="{{ route('employer.interviews', ['tab' => 'failed', 'job_id' => Request::get('job_id')]) }}" class="text-decoration-none d-block h-100">
      <div class="tw-saas-card h-100 p-3" style="{{ ($tab ?? '') === 'failed' ? 'border-color: #fca5a5; box-shadow: 0 0 0 2px rgba(220,38,38,0.1);' : '' }}">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <span class="text-muted small fw-medium">Chưa phù hợp / Từ chối</span>
          <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; background: #fef2f2; color: #dc2626;">
            <i class="fa fa-times-circle"></i>
          </div>
        </div>
        <h2 class="mb-0 text-secondary">{{ $failedCount }}</h2>
        <small class="text-muted">hồ sơ đã đóng</small>
      </div>
    </a>
  </div>
</div>

{{-- Main Table Card --}}
<div class="tw-saas-card">
  @php $curTab = $tab ?? 'waiting'; @endphp
  <div class="tw-status-tabs">
    <a href="{{ route('employer.interviews', array_merge(request()->query(), ['tab' => 'waiting', 'page' => 1])) }}"
      class="tw-status-tab {{ $curTab === 'waiting' ? 'active' : '' }}">
      Đang chờ phỏng vấn <span class="badge rounded-pill bg-info-subtle text-info">{{ $waitingInterviewCount }}</span>
    </a>
    <a href="{{ route('employer.interviews', array_merge(request()->query(), ['tab' => 'today', 'page' => 1])) }}"
      class="tw-status-tab {{ $curTab === 'today' ? 'active' : '' }}">
      Hôm nay <span class="badge rounded-pill bg-primary-subtle text-primary">{{ $todayInterviewCount }}</span>
    </a>
    <a href="{{ route('employer.interviews', array_merge(request()->query(), ['tab' => 'passed', 'page' => 1])) }}"
      class="tw-status-tab {{ $curTab === 'passed' ? 'active' : '' }}">
      CV đã đạt <span class="badge rounded-pill bg-success-subtle text-success">{{ $passedCount }}</span>
    </a>
    <a href="{{ route('employer.interviews', array_merge(request()->query(), ['tab' => 'failed', 'page' => 1])) }}"
      class="tw-status-tab {{ $curTab === 'failed' ? 'active' : '' }}">
      Chưa phù hợp <span class="badge rounded-pill bg-danger-subtle text-danger">{{ $failedCount }}</span>
    </a>
    <a href="{{ route('employer.interviews', array_merge(request()->query(), ['tab' => 'all', 'page' => 1])) }}"
      class="tw-status-tab {{ $curTab === 'all' ? 'active' : '' }}">
      Tất cả <span class="badge rounded-pill bg-secondary-subtle text-dark">{{ $allScheduledOrDecidedCount }}</span>
    </a>
  </div>

  {{-- Filter Bar --}}
  <form action="{{ route('employer.interviews') }}" method="GET" class="row g-2 mb-2.5 p-3 rounded-3 border" style="background: #f8fafc;">
    <input type="hidden" name="tab" value="{{ $curTab }}">
    @if (!empty($selectedRound))
      <input type="hidden" name="round" value="{{ $selectedRound }}">
    @endif
    <div class="col-md-4">
      <select name="job_id" class="form-select" onchange="this.form.submit()">
        <option value="">-- Tất cả vị trí tuyển dụng --</option>
        @foreach ($employerJobs as $eJob)
          <option value="{{ $eJob->id }}" {{ Request::get('job_id') == $eJob->id ? 'selected' : '' }}>
            {{ strip_tags($eJob->title) }}
          </option>
        @endforeach
      </select>
    </div>
    <div class="col-md-3">
      <select name="interview_type" class="form-select" onchange="this.form.submit()">
        <option value="">-- Mọi hình thức PV --</option>
        <option value="online" {{ Request::get('interview_type') === 'online' ? 'selected' : '' }}>Online (Google Meet / Zoom)</option>
        <option value="offline" {{ Request::get('interview_type') === 'offline' ? 'selected' : '' }}>Trực tiếp tại văn phòng</option>
      </select>
    </div>
    <div class="col-md-3">
      <input type="text" name="keyword" value="{{ Request::get('keyword') }}" class="form-control"
        placeholder="Tìm tên, SĐT hoặc email...">
    </div>
    <div class="col-md-2 d-grid">
      <button type="submit" class="btn text-white" style="background: #00b14f; height: 40px;">
        <i class="fa fa-filter"></i> <span>Lọc</span>
      </button>
    </div>
  </form>

  {{-- Thanh lọc tách riêng Vòng 1 / Vòng 2 / Vòng 3+ --}}
  @php $curRound = (string) ($selectedRound ?? ''); @endphp
  <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
    <span class="text-muted fw-semibold" style="font-size: 12px;"><i class="fa fa-layers me-1"></i>Lọc theo vòng:</span>
    <a href="{{ route('employer.interviews', array_merge(request()->except('round', 'page'))) }}"
      class="btn btn-sm rounded-pill px-3 py-1 {{ $curRound === '' ? 'text-white fw-semibold' : 'btn-light border text-dark' }}"
      style="{{ $curRound === '' ? 'background: #0f172a;' : '' }} font-size: 12px;">
      Tất cả vòng <span class="ms-1 opacity-75">({{ ($round1Count ?? 0) + ($round2Count ?? 0) + ($round3PlusCount ?? 0) }})</span>
    </a>
    <a href="{{ route('employer.interviews', array_merge(request()->except('page'), ['round' => '1'])) }}"
      class="btn btn-sm rounded-pill px-3 py-1 {{ $curRound === '1' ? 'text-white fw-semibold' : 'btn-light border' }}"
      style="{{ $curRound === '1' ? 'background: #0284c7; border-color: #0284c7;' : 'color: #0369a1; background: #f0f9ff; border-color: #bae6fd;' }} font-size: 12px;">
      Vòng 1 <span class="ms-1 fw-bold">{{ $round1Count ?? 0 }}</span>
    </a>
    <a href="{{ route('employer.interviews', array_merge(request()->except('page'), ['round' => '2'])) }}"
      class="btn btn-sm rounded-pill px-3 py-1 {{ $curRound === '2' ? 'text-white fw-semibold' : 'btn-light border' }}"
      style="{{ $curRound === '2' ? 'background: #7c3aed; border-color: #7c3aed;' : 'color: #6d28d9; background: #f5f3ff; border-color: #ddd6fe;' }} font-size: 12px;">
      Vòng 2 <span class="ms-1 fw-bold">{{ $round2Count ?? 0 }}</span>
    </a>
    @if (($round3PlusCount ?? 0) > 0 || $curRound === '3')
      <a href="{{ route('employer.interviews', array_merge(request()->except('page'), ['round' => '3'])) }}"
        class="btn btn-sm rounded-pill px-3 py-1 {{ $curRound === '3' ? 'text-white fw-semibold' : 'btn-light border' }}"
        style="{{ $curRound === '3' ? 'background: #d97706; border-color: #d97706;' : 'color: #b45309; background: #fffbeb; border-color: #fde68a;' }} font-size: 12px;">
        Vòng 3+ <span class="ms-1 fw-bold">{{ $round3PlusCount ?? 0 }}</span>
      </a>
    @endif
  </div>

  {{-- Interviews List --}}
  @if ($interviews->isNotEmpty())
    <div class="table-responsive" style="overflow-x: visible;">
      <table class="table align-middle table-hover mb-0" style="font-size: 12.5px; width: 100%; table-layout: fixed;">
        <thead class="table-light">
          <tr>
            <th class="py-2.5 px-2" style="width: 27%;">Ứng viên & Vị trí</th>
            <th class="py-2.5 px-2" style="width: 28%;">Lịch & Địa điểm PV</th>
            <th class="py-2.5 px-2" style="width: 18%;">Trạng thái</th>
            <th class="py-2.5 px-2 text-end" style="width: 27%;">Thao tác</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($interviews as $app)
            @php
              $ivDate = !empty($app->interview_date) ? \Carbon\Carbon::parse($app->interview_date) : null;
              $isToday = $ivDate && $ivDate->isToday();
              $isPast = $ivDate && $ivDate->isPast() && !$isToday;
              $previewResumeId = $app->resume_id;
              if (!$previewResumeId && !empty($app->cv_path) && str_starts_with($app->cv_path, 'online:')) {
                  $parsedId = (int) str_replace('online:', '', $app->cv_path);
                  if ($parsedId && \App\Models\Resume::where('id', $parsedId)->exists()) {
                      $previewResumeId = $parsedId;
                  }
              }
              $rounds = $app->interviews ?? collect();
              $curRoundNum = $app->current_round_number;
              $curRoundName = $app->current_round_name;
            @endphp
            <tr>
              {{-- Cột 1: Ứng viên + Vị trí + CV + AI Match gọn gàng --}}
              <td class="py-3 px-2">
                <div class="d-flex align-items-center flex-wrap gap-1.5 mb-0.5">
                  <span class="fw-bold text-dark">{{ $app->user->fullname ?? 'Ứng viên' }}</span>
                  @if ($app->ai_match_score && $app->cv_type !== 'quick' && $app->cv_path !== 'quick:no_cv')
                    <span class="badge rounded-pill" style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; font-size: 10.5px !important;">
                      AI {{ $app->ai_match_score }}%
                    </span>
                  @endif
                </div>
                <a href="{{ route('JobDetail_employer', $app->job_id) }}" class="fw-medium text-primary text-decoration-none d-block text-truncate mb-0.5" style="max-width: 100%; font-size: 12px;" title="{{ strip_tags($app->job->title ?? 'Vị trí tuyển dụng') }}">
                  <i class="fa fa-briefcase me-1"></i>{{ strip_tags($app->job->title ?? 'Vị trí tuyển dụng') }}
                </a>
                <div class="text-muted text-truncate mb-1" style="font-size: 11px; max-width: 100%;" title="{{ ($app->user->mobile ?? '') . ' · ' . ($app->user->email ?? '') }}">
                  {{ $app->user->mobile ?? 'Chưa có SĐT' }} · {{ $app->user->email ?? '' }}
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                  @if ($app->cv_type === 'quick' || $app->cv_path === 'quick:no_cv')
                    <span class="badge rounded-pill" style="background: #ecfeff; color: #0e7490; border: 1px solid #a5f3fc; font-size: 10.5px !important;">
                      <i class="fa fa-bolt me-1"></i>Ứng tuyển nhanh
                    </span>
                  @elseif ($previewResumeId)
                    <a href="{{ route('cv.preview', $previewResumeId) }}" target="_blank" class="text-decoration-none fw-semibold text-nowrap" style="color: #00b14f; font-size: 12px;">
                      <i class="fa fa-id-card-o me-1"></i>Xem CV Online
                    </a>
                  @elseif (!empty($app->cv_path) && !str_starts_with($app->cv_path, 'online:'))
                    <a href="{{ route('view-cv', $app->cv_path) }}" target="_blank" class="text-decoration-none fw-semibold text-nowrap" style="color: #0284c7; font-size: 12px;">
                      <i class="fa fa-file-pdf-o me-1"></i>Xem file CV
                    </a>
                  @else
                    <span class="text-muted" style="font-size: 11.5px;">Chưa có CV</span>
                  @endif
                  <button type="button" class="btn btn-link p-0 text-decoration-none fw-semibold text-nowrap"
                    style="color: #1d4ed8; font-size: 12px;"
                    onclick="startCandidateChat({{ (int) $app->job_id }}, {{ (int) $app->user_id }}, this)"
                    title="Nhắn tin trực tiếp với ứng viên">
                    <i class="fa fa-comments-o me-1"></i>Nhắn tin
                  </button>
                </div>
              </td>

              {{-- Cột 2: Vòng PV (màu riêng Vòng 1 / Vòng 2 / Vòng 3+) + Thời gian + Địa điểm + Liên hệ HR --}}
              <td class="py-3 px-2">
                @php
                  $roundStyle = $curRoundNum >= 3
                    ? 'background: #fef3c7; color: #b45309; border: 1px solid #fde68a;'
                    : ($curRoundNum === 2
                      ? 'background: #ede9fe; color: #6d28d9; border: 1px solid #ddd6fe;'
                      : 'background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd;');
                @endphp
                <div class="mb-1 d-flex flex-wrap align-items-center gap-1">
                  <span class="badge rounded-pill text-truncate d-inline-block" style="{{ $roundStyle }} font-size: 10.5px !important; max-width: 100%;" title="{{ $curRoundName }}">
                    {{ $curRoundName }}
                  </span>
                  @if ($rounds->count() > 1)
                    @foreach ($rounds as $rd)
                      @php
                        $rdBg = $rd->result === 'passed' ? '#dcfce7' : ($rd->result === 'failed' ? '#fee2e2' : '#e0f2fe');
                        $rdColor = $rd->result === 'passed' ? '#15803d' : ($rd->result === 'failed' ? '#b91c1c' : '#0369a1');
                        $rdIcon = $rd->result === 'passed' ? '✓' : ($rd->result === 'failed' ? '✕' : '•');
                      @endphp
                      <span class="badge rounded-pill" style="background: {{ $rdBg }}; color: {{ $rdColor }}; font-size: 10px !important;" title="{{ $rd->round_name }}">
                        V{{ $rd->round_number }} {{ $rdIcon }}
                      </span>
                    @endforeach
                  @endif
                </div>

                @if ($ivDate)
                  <div class="fw-semibold text-dark" style="font-size: 13px;">
                    <i class="fa fa-calendar-o text-muted me-1"></i>{{ $ivDate->format('H:i - d/m/Y') }}
                    @if ($isToday && $app->status == 2)
                      <span class="badge rounded-pill bg-danger ms-1" style="font-size: 10px !important;">Hôm nay</span>
                    @elseif ($isPast && $app->status == 2)
                      <span class="badge rounded-pill bg-warning text-dark ms-1" style="font-size: 10px !important;">Chờ chốt KQ</span>
                    @endif
                  </div>
                @else
                  <div class="text-muted small">Chưa gắn giờ cụ thể</div>
                @endif

                <div class="mt-1">
                  @if ($app->interview_type === 'online')
                    <span class="badge rounded-pill" style="background: #e0f2fe; color: #0369a1; font-size: 10.5px !important;">Online</span>
                    @if (!empty($app->interview_location) && str_starts_with($app->interview_location, 'http'))
                      <a href="{{ $app->interview_location }}" target="_blank" class="fw-semibold text-decoration-none ms-1" style="color: #00b14f; font-size: 12px;">
                        Vào phòng họp &rarr;
                      </a>
                    @endif
                  @elseif (!empty($app->interview_location))
                    <div class="text-muted text-truncate" style="font-size: 11.5px; max-width: 100%;" title="{{ $app->interview_location }}">
                      <i class="fa fa-map-marker me-1"></i>{{ $app->interview_location }}
                    </div>
                  @endif
                  @if (!empty($app->interview_contact))
                    <div class="text-muted text-truncate mt-0.5" style="font-size: 11px; max-width: 100%;" title="HR: {{ $app->interview_contact }}">
                      <i class="fa fa-user-o me-1"></i>{{ $app->interview_contact }}
                    </div>
                  @endif
                </div>
              </td>

              {{-- Cột 3: Trạng thái & Phản hồi ứng viên --}}
              <td class="py-3 px-2">
                @if ($app->status == 2)
                  <span class="badge rounded-pill" style="{{ $roundStyle }} font-size: 11px !important;">
                    Chờ PV Vòng {{ $curRoundNum }}
                  </span>
                  @php $cResp = $app->candidate_response ?? 'pending'; @endphp
                  <div class="mt-1">
                    @if ($cResp === 'confirmed')
                      <span class="badge rounded-pill" style="background:#dcfce7; color:#15803d; font-size:10.5px !important;">
                        <i class="fa fa-check-circle me-1"></i>UV đã xác nhận
                      </span>
                    @elseif ($cResp === 'reschedule_requested')
                      <span class="badge rounded-pill" style="background:#fef3c7; color:#b45309; font-size:10.5px !important;"
                        title="{{ $app->candidate_response_note }}">
                        <i class="fa fa-clock-o me-1"></i>Xin đổi lịch
                      </span>
                      @if (!empty($app->candidate_response_note))
                        <div class="text-muted mt-1" style="font-size:11px; max-width:170px; line-height:1.35;">
                          "{{ Str::limit($app->candidate_response_note, 55) }}"
                        </div>
                      @endif
                    @else
                      <span class="text-muted" style="font-size:11px;">Chờ UV phản hồi</span>
                    @endif
                  </div>
                @elseif ($app->status == 3)
                  <span class="badge rounded-pill" style="background: #dcfce7; color: #15803d; border: 1px solid #86efac; font-size: 11px !important;">
                    <i class="fa fa-check me-1"></i>Trúng tuyển (Qua {{ $rounds->count() ?: 1 }} vòng)
                  </span>
                  @if (!empty($app->offer_start_date) || !empty($app->offer_salary))
                    <div class="mt-1 p-1.5 rounded-2 border" style="background: #f0fdf4; border-color: #bbf7d0 !important; font-size: 11px; line-height: 1.4;">
                      @if (!empty($app->offer_start_date))
                        <div class="text-dark"><strong>Đi làm:</strong> {{ \Carbon\Carbon::parse($app->offer_start_date)->format('H:i d/m/Y') }}</div>
                      @endif
                      @if (!empty($app->offer_salary))
                        <div class="text-success fw-semibold">{{ Str::limit($app->offer_salary, 28) }}</div>
                      @endif
                    </div>
                  @endif
                  <div class="mt-1">
                    @if ($app->offer_response === 'accepted')
                      <span class="badge rounded-pill" style="background:#dcfce7; color:#15803d; font-size:10.5px !important;">
                        <i class="fa fa-thumbs-up me-1"></i>UV đồng ý nhận việc
                      </span>
                    @elseif ($app->offer_response === 'declined')
                      <span class="badge rounded-pill" style="background:#fef3c7; color:#b45309; font-size:10.5px !important;" title="{{ $app->offer_response_note }}">
                        <i class="fa fa-times-circle me-1"></i>UV từ chối Offer
                      </span>
                    @elseif (!empty($app->offer_start_date) || !empty($app->offer_salary))
                      <span class="text-muted" style="font-size:11px;">Chờ UV xác nhận</span>
                    @endif
                  </div>
                @elseif ($app->status == 4)
                  <span class="badge rounded-pill" style="background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; font-size: 11px !important;">
                    Chưa phù hợp (Vòng {{ $curRoundNum }})
                  </span>
                @endif

                @php $lastMail = ($app->emailLogs ?? collect())->first(); @endphp
                @if ($lastMail)
                  <div class="mt-1">
                    @if ($lastMail->status === 'sent')
                      <span class="badge rounded-pill" style="background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; font-size: 10px !important;"
                        title="{{ $lastMail->subject }}">
                        <i class="fa fa-envelope-o me-1"></i>Đã gửi Gmail ({{ optional($lastMail->sent_at)->format('H:i d/m') }})
                      </span>
                    @else
                      <span class="badge rounded-pill" style="background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; font-size: 10px !important;"
                        title="{{ $lastMail->error_message }}">
                        <i class="fa fa-exclamation-triangle me-1"></i>Gửi Gmail lỗi
                      </span>
                    @endif
                  </div>
                @endif
              </td>

              {{-- Cột 4: Thao tác xếp lưới 2x2 cân đối, gọn trong 1 màn hình không cần kéo ngang --}}
              <td class="py-3 px-2 text-end">
                @if ($app->status == 2)
                  <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 5px; width: 100%; max-width: 215px; margin-left: auto;">
                    <button type="button" class="btn btn-sm text-white fw-semibold px-1 py-1 text-nowrap" style="background: #0284c7; font-size: 11px; overflow: hidden; text-overflow: ellipsis;"
                      data-bs-toggle="modal" data-bs-target="#ivNextRoundModal{{ $app->id }}"
                      title="Chốt ĐỖ Vòng {{ $curRoundNum }} & gửi Gmail mời phỏng vấn Vòng {{ $app->next_round_number }}">
                      <i class="fa fa-arrow-circle-right"></i> Đỗ V{{ $curRoundNum }}&rarr;V{{ $app->next_round_number }}
                    </button>

                    <button type="button" class="btn btn-sm text-white fw-semibold px-1 py-1 text-nowrap" style="background: #00b14f; font-size: 11px; overflow: hidden; text-overflow: ellipsis;"
                      data-bs-toggle="modal" data-bs-target="#ivHireOfferModal{{ $app->id }}"
                      title="Chốt Trúng tuyển, nhập ngày đi làm & lương chính thức (gửi Gmail Offer)">
                      <i class="fa fa-trophy"></i> Trúng tuyển
                    </button>

                    <button type="button" class="btn btn-sm btn-light border fw-medium px-1 py-1 text-nowrap" style="font-size: 11px; overflow: hidden; text-overflow: ellipsis;"
                      data-bs-toggle="modal" data-bs-target="#ivEditModal{{ $app->id }}" title="Đổi lịch hẹn hoặc cập nhật kết quả">
                      <i class="fa fa-sliders"></i> Đổi lịch
                    </button>

                    <form action="{{ route('process.application', ['id' => $app->id]) }}" method="POST" class="m-0 d-grid"
                      onsubmit="return confirm('Đánh dấu ứng viên Chưa phù hợp sau Vòng {{ $curRoundNum }} và gửi Gmail cảm ơn?');">
                      @csrf
                      <input type="hidden" name="id" value="{{ $app->id }}">
                      <input type="hidden" name="approval_status" value="4">
                      <button type="submit" class="btn btn-sm btn-light border text-danger fw-medium px-1 py-1 text-nowrap" style="font-size: 11px; overflow: hidden; text-overflow: ellipsis;" title="Không đạt & gửi Gmail cảm ơn">
                        <i class="fa fa-times"></i> Không đạt
                      </button>
                    </form>
                  </div>
                @else
                  <button type="button" class="btn btn-sm btn-light border fw-medium px-3 py-1 text-nowrap" style="font-size: 12px;"
                    data-bs-toggle="modal" data-bs-target="#ivEditModal{{ $app->id }}" title="Xem chi tiết hoặc cập nhật kết quả">
                    <i class="fa fa-sliders me-1"></i>Chi tiết
                  </button>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="mt-4 d-flex justify-content-center">
      {{ $interviews->links() }}
    </div>

    {{-- Modals chỉnh sửa lịch hẹn & Chốt đỗ vòng -> Hẹn vòng tiếp theo --}}
    @foreach ($interviews as $app)
      @php
        $appRounds = $app->interviews ?? collect();
        $nextRoundNum = $app->next_round_number;
        $nextRoundDefaultName = \App\Models\Interview::defaultRoundName($nextRoundNum);
      @endphp

      {{-- Modal 1: Chốt ĐỖ vòng hiện tại & Hẹn lịch Vòng tiếp theo (Gửi Gmail thật) --}}
      @if ($app->status == 2)
        <div class="modal fade" id="ivNextRoundModal{{ $app->id }}" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 14px; overflow: hidden;">
              <div class="modal-header text-white" style="background: linear-gradient(135deg, #0f172a 0%, #0284c7 100%);">
                <h5 class="modal-title text-white fs-6 fw-bold mb-0">
                  <i class="fa fa-arrow-circle-right me-1"></i>
                  Chốt ĐỖ Vòng {{ $app->current_round_number }} & Mời phỏng vấn Vòng {{ $nextRoundNum }} — {{ $app->user->fullname ?? 'Ứng viên' }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
              </div>
              <form action="{{ route('process.application', ['id' => $app->id]) }}" method="POST">
                @csrf
                <input type="hidden" name="id" value="{{ $app->id }}">
                <input type="hidden" name="approval_status" value="2">
                <input type="hidden" name="advance_round" value="1">
                <input type="hidden" name="round_number" value="{{ $nextRoundNum }}">
                <div class="modal-body p-4" style="font-size: 13.5px;">
                  <div class="p-3 rounded-3 mb-3" style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46;">
                    <strong><i class="fa fa-check-circle me-1"></i> Kết quả {{ $app->current_round_name }}: ĐẠT YÊU CẦU</strong>
                    <div class="small mt-1">
                      Hệ thống sẽ đánh dấu <strong>Vòng {{ $app->current_round_number }} = Đạt</strong>, tạo lịch <strong>Vòng {{ $nextRoundNum }}</strong> và tự động gửi thông báo web kèm <strong>Email trực tiếp tới {{ $app->user->email ?? 'Gmail ứng viên' }}</strong>.
                    </div>
                  </div>

                  <div class="mb-3">
                    <label class="form-label fw-semibold">Nhận xét đánh giá sau Vòng {{ $app->current_round_number }} (Tùy chọn)</label>
                    <textarea name="evaluation_notes" rows="2" class="form-control"
                      placeholder="VD: Kỹ năng chuyên môn vững, tư duy tốt, phù hợp văn hóa nhóm — đề xuất vào vòng tiếp theo..."></textarea>
                  </div>

                  <div class="p-3 rounded-3 mb-3 border" style="background: #f8fafc;">
                    <div class="fw-bold text-primary mb-2.5">
                      <i class="fa fa-calendar-plus-o me-1"></i> Thiết lập lịch phỏng vấn Vòng {{ $nextRoundNum }}
                    </div>
                    <div class="row g-3">
                      <div class="col-md-12">
                        <label class="form-label small fw-semibold">Tên vòng phỏng vấn *</label>
                        <input type="text" name="round_name" class="form-control" value="{{ $nextRoundDefaultName }}" required>
                      </div>
                      <div class="col-md-6">
                        <label class="form-label small fw-semibold">Ngày & Giờ phỏng vấn Vòng {{ $nextRoundNum }} *</label>
                        <input type="datetime-local" name="interview_date" class="form-control" required>
                      </div>
                      <div class="col-md-6">
                        <label class="form-label small fw-semibold">Hình thức phỏng vấn</label>
                        <select name="interview_type" class="form-select">
                          <option value="online" {{ $app->interview_type === 'online' ? 'selected' : '' }}>Online (Google Meet / Zoom)</option>
                          <option value="offline" {{ $app->interview_type !== 'online' ? 'selected' : '' }}>Trực tiếp tại văn phòng</option>
                        </select>
                      </div>
                      <div class="col-md-6">
                        <label class="form-label small fw-semibold">Link phòng họp hoặc Địa chỉ *</label>
                        <input type="text" name="interview_location" class="form-control"
                          value="{{ $app->interview_location }}" placeholder="https://meet.google.com/... hoặc địa chỉ phòng họp" required>
                      </div>
                      <div class="col-md-6">
                        <label class="form-label small fw-semibold">Người phỏng vấn / Liên hệ (HR)</label>
                        <input type="text" name="interview_contact" class="form-control"
                          value="{{ $app->interview_contact ?? (Auth::user()->fullname . ' - ' . (Auth::user()->mobile ?? '')) }}">
                      </div>
                      <div class="col-12">
                        <label class="form-label small fw-semibold">Lưu ý chuẩn bị cho Vòng {{ $nextRoundNum }}</label>
                        <textarea name="interview_notes" rows="2" class="form-control" placeholder="VD: Vui lòng chuẩn bị laptop để demo dự án hoặc làm bài test kỹ thuật..."></textarea>
                      </div>
                    </div>
                  </div>

                  <div>
                    <label class="form-label fw-semibold">Lời nhắn gửi kèm trong Email (Tùy chọn)</label>
                    <textarea name="message" rows="2" class="form-control" placeholder="Để trống nếu muốn dùng lời chúc mừng chuẩn của TopWork..."></textarea>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Hủy</button>
                  <button type="submit" class="btn text-white fw-semibold px-4" style="background: #0284c7;">
                    <i class="fa fa-paper-plane me-1"></i> Chốt Đỗ V{{ $app->current_round_number }} & Gửi Gmail mời V{{ $nextRoundNum }}
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      @endif

      {{-- Modal 1B: Chốt TRÚNG TUYỂN & Gửi Thư mời nhận việc (Offer Letter) qua Gmail --}}
      @if ($app->status == 2)
        <div class="modal fade" id="ivHireOfferModal{{ $app->id }}" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 14px; overflow: hidden;">
              <div class="modal-header text-white" style="background: linear-gradient(135deg, #0f172a 0%, #059669 100%);">
                <h5 class="modal-title text-white fs-6 fw-bold mb-0">
                  <i class="fa fa-trophy me-1"></i>
                  Chốt TRÚNG TUYỂN & Gửi Thư mời nhận việc (Offer): {{ $app->user->fullname ?? 'Ứng viên' }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
              </div>
              <form action="{{ route('process.application', ['id' => $app->id]) }}" method="POST">
                @csrf
                <input type="hidden" name="id" value="{{ $app->id }}">
                <input type="hidden" name="approval_status" value="3">
                <div class="modal-body p-4" style="font-size: 13.5px;">
                  <div class="p-3 rounded-3 mb-3" style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46;">
                    <strong><i class="fa fa-check-circle me-1"></i> Chốt Trúng tuyển sau {{ $app->current_round_name }}</strong>
                    <div class="small mt-1">
                      Hệ thống sẽ đánh dấu Đạt tất cả các vòng phỏng vấn, gửi thông báo trên web và bắn <strong>Thư mời nhận việc (Offer Letter)</strong> thẳng vào Gmail <strong>{{ $app->user->email ?? '' }}</strong>.
                    </div>
                  </div>

                  <div class="p-3 rounded-3 mb-3 border" style="background: #f8fafc;">
                    <div class="fw-bold text-success mb-2.5"><i class="fa fa-briefcase me-1"></i> Thông tin nhận việc & Đãi ngộ chính thức</div>
                    <div class="row g-3">
                      <div class="col-md-6">
                        <label class="form-label small fw-semibold">Ngày & Giờ hẹn đi làm chính thức *</label>
                        <input type="datetime-local" name="offer_start_date" class="form-control" required
                          value="{{ !empty($app->offer_start_date) ? \Carbon\Carbon::parse($app->offer_start_date)->format('Y-m-d\TH:i') : '' }}">
                      </div>
                      <div class="col-md-6">
                        <label class="form-label small fw-semibold">Mức lương & Phụ cấp chính thức *</label>
                        <input type="text" name="offer_salary" class="form-control" required
                          value="{{ $app->offer_salary ?: ($app->job->salary ?? '') }}"
                          placeholder="VD: 20.000.000 VNĐ/tháng (Gross) + Phụ cấp ăn trưa">
                      </div>
                      <div class="col-md-6">
                        <label class="form-label small fw-semibold">Thời gian thử việc</label>
                        <input type="text" name="offer_probation" class="form-control"
                          value="{{ $app->offer_probation ?: '2 tháng (hưởng 85% lương chính thức)' }}"
                          placeholder="VD: 2 tháng (hưởng 85% lương)">
                      </div>
                      <div class="col-md-6">
                        <label class="form-label small fw-semibold">Người tiếp đón (HR / Onboarding)</label>
                        <input type="text" name="offer_contact" class="form-control"
                          value="{{ $app->offer_contact ?: ($app->interview_contact ?: (Auth::user()->fullname . (Auth::user()->mobile ? ' - ' . Auth::user()->mobile : ''))) }}">
                      </div>
                      <div class="col-12">
                        <label class="form-label small fw-semibold">Địa điểm làm việc / Nơi đến nhận việc *</label>
                        <input type="text" name="offer_location" class="form-control" required
                          value="{{ $app->offer_location ?: ($app->job->location_detail ?? (Auth::user()->location_detail ?? '')) }}"
                          placeholder="VD: Tầng 5, Tòa nhà FPT Cầu Giấy, Hà Nội">
                      </div>
                      <div class="col-12">
                        <label class="form-label small fw-semibold">Hồ sơ cần mang theo & Lưu ý ngày đầu đi làm</label>
                        <textarea name="offer_notes" rows="2" class="form-control"
                          placeholder="VD: Mang theo CCCD bản sao công chứng, bằng tốt nghiệp, 02 ảnh 3x4, số tài khoản ngân hàng...">{{ $app->offer_notes ?: 'Vui lòng mang theo CCCD bản sao công chứng, bằng cấp liên quan, 02 ảnh 3x4 và laptop cá nhân (nếu có).' }}</textarea>
                      </div>
                    </div>
                  </div>

                  <div class="mb-3">
                    <label class="form-label fw-semibold">Nhận xét chung của Hội đồng tuyển dụng (Tùy chọn)</label>
                    <textarea name="evaluation_notes" rows="2" class="form-control" placeholder="VD: Xuất sắc vượt qua các vòng phỏng vấn..."></textarea>
                  </div>

                  <div>
                    <label class="form-label fw-semibold">Lời chúc mừng gửi kèm trong Email (Tùy chọn)</label>
                    <textarea name="message" rows="2" class="form-control" placeholder="Chào mừng bạn gia nhập đội ngũ của chúng tôi!"></textarea>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Hủy</button>
                  <button type="submit" class="btn text-white fw-semibold px-4" style="background: #00b14f;">
                    <i class="fa fa-paper-plane me-1"></i> Chốt Trúng tuyển & Gửi Offer qua Gmail
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      @endif

      {{-- Modal 2: Cập nhật lịch hẹn / Chỉnh sửa vòng / Xem lịch sử các vòng --}}
      <div class="modal fade" id="ivEditModal{{ $app->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
          <div class="modal-content" style="border-radius: 14px;">
            <div class="modal-header">
              <h5 class="modal-title text-dark fs-6 fw-bold">Quản lý Phỏng vấn nhiều vòng: {{ $app->user->fullname ?? 'Ứng viên' }}</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('process.application', ['id' => $app->id]) }}" method="POST">
              @csrf
              <input type="hidden" name="id" value="{{ $app->id }}">
              <div class="modal-body p-4" style="font-size: 13.5px;">
                {{-- Lịch sử các vòng phỏng vấn đã diễn ra --}}
                @if ($appRounds->isNotEmpty())
                  <div class="mb-3 p-3 rounded-3 border" style="background: #f8fafc;">
                    <div class="fw-bold text-dark small mb-2"><i class="fa fa-history me-1 text-primary"></i> Lịch sử các vòng phỏng vấn ({{ $appRounds->count() }} vòng):</div>
                    <div class="d-flex flex-column gap-2">
                      @foreach ($appRounds as $rItem)
                        @php
                          $rBadgeBg = $rItem->result === 'passed' ? '#dcfce7' : ($rItem->result === 'failed' ? '#fee2e2' : '#e0f2fe');
                          $rBadgeColor = $rItem->result === 'passed' ? '#15803d' : ($rItem->result === 'failed' ? '#b91c1c' : '#0369a1');
                          $rLabel = $rItem->result === 'passed' ? 'Đã đỗ' : ($rItem->result === 'failed' ? 'Không đạt' : 'Đang hẹn lịch');
                        @endphp
                        <div class="p-2 rounded-2 bg-white border d-flex flex-wrap justify-content-between align-items-center gap-2">
                          <div>
                            <strong class="text-dark">{{ $rItem->round_name }}</strong>
                            @if ($rItem->interview_date)
                              <span class="text-muted small ms-1">({{ \Carbon\Carbon::parse($rItem->interview_date)->format('H:i d/m/Y') }})</span>
                            @endif
                            @if (!empty($rItem->evaluation_notes))
                              <div class="text-muted small mt-0.5"><i class="fa fa-comment-o me-1"></i>{{ $rItem->evaluation_notes }}</div>
                            @endif
                          </div>
                          <span class="badge rounded-pill" style="background: {{ $rBadgeBg }}; color: {{ $rBadgeColor }};">{{ $rLabel }}</span>
                        </div>
                      @endforeach
                    </div>
                  </div>
                @endif

                {{-- Nhật ký gửi Gmail (từ bảng email_logs) --}}
                @php $appEmailLogs = $app->emailLogs ?? collect(); @endphp
                @if ($appEmailLogs->isNotEmpty())
                  <div class="mb-3 p-3 rounded-3 border" style="background: #f0fdf4; border-color: #bbf7d0 !important;">
                    <div class="fw-bold text-success small mb-2">
                      <i class="fa fa-envelope-o me-1"></i> Nhật ký đã gửi Gmail cho ứng viên ({{ $appEmailLogs->count() }} thư):
                    </div>
                    <div class="d-flex flex-column gap-1.5">
                      @foreach ($appEmailLogs->take(5) as $eLog)
                        <div class="p-2 rounded-2 bg-white border d-flex flex-wrap justify-content-between align-items-center gap-2" style="font-size: 12px;">
                          <div>
                            <div class="fw-semibold text-dark">{{ $eLog->subject }}</div>
                            <div class="text-muted" style="font-size: 11px;">
                              Tới: {{ $eLog->recipient_email }} · {{ optional($eLog->sent_at ?? $eLog->created_at)->format('H:i d/m/Y') }}
                            </div>
                          </div>
                          @if ($eLog->status === 'sent')
                            <span class="badge rounded-pill" style="background: #dcfce7; color: #15803d;">Đã gửi ✓</span>
                          @else
                            <span class="badge rounded-pill" style="background: #fee2e2; color: #b91c1c;" title="{{ $eLog->error_message }}">Lỗi gửi</span>
                          @endif
                        </div>
                      @endforeach
                    </div>
                  </div>
                @endif

                <div class="mb-3">
                  <label class="form-label fw-semibold">Trạng thái tuyển dụng</label>
                  <select class="form-select" name="approval_status" onchange="toggleIvScheduleBox({{ $app->id }}, this.value)">
                    <option value="2" {{ $app->status == 2 ? 'selected' : '' }}>Mời phỏng vấn / Cập nhật lịch hẹn vòng</option>
                    <option value="3" {{ $app->status == 3 ? 'selected' : '' }}>Chúc mừng Đạt phỏng vấn (Trúng tuyển chính thức)</option>
                    <option value="4" {{ $app->status == 4 ? 'selected' : '' }}>Chưa phù hợp / Từ chối</option>
                  </select>
                </div>

                <div id="ivScheduleFields{{ $app->id }}" class="p-3 rounded-3 mb-3 border"
                  style="background: #f8fafc; {{ $app->status != 2 ? 'display:none;' : '' }}">
                  <div class="row g-3">
                    <div class="col-md-5">
                      <label class="form-label small fw-semibold">Chọn vòng phỏng vấn</label>
                      <select name="round_number" class="form-select" onchange="syncRoundName('ivEditRoundName{{ $app->id }}', this.value)">
                        @foreach (\App\Models\Interview::roundPresets() as $rNum => $rTitle)
                          <option value="{{ $rNum }}" {{ $app->current_round_number == $rNum ? 'selected' : '' }}>Vòng {{ $rNum }}</option>
                        @endforeach
                      </select>
                    </div>
                    <div class="col-md-7">
                      <label class="form-label small fw-semibold">Tên vòng phỏng vấn</label>
                      <input type="text" id="ivEditRoundName{{ $app->id }}" name="round_name" class="form-control"
                        value="{{ $app->current_round_name }}">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label small fw-semibold">Ngày & Giờ phỏng vấn</label>
                      <input type="datetime-local" name="interview_date" class="form-control"
                        value="{{ !empty($app->interview_date) ? \Carbon\Carbon::parse($app->interview_date)->format('Y-m-d\TH:i') : '' }}">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label small fw-semibold">Hình thức phỏng vấn</label>
                      <select name="interview_type" class="form-select">
                        <option value="online" {{ $app->interview_type === 'online' ? 'selected' : '' }}>Online (Google Meet / Zoom)</option>
                        <option value="offline" {{ $app->interview_type !== 'online' ? 'selected' : '' }}>Trực tiếp tại văn phòng</option>
                      </select>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label small fw-semibold">Đường dẫn phòng họp hoặc Địa điểm</label>
                      <input type="text" name="interview_location" class="form-control"
                        value="{{ $app->interview_location }}" placeholder="https://meet.google.com/... hoặc địa chỉ">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label small fw-semibold">Người liên hệ (HR)</label>
                      <input type="text" name="interview_contact" class="form-control"
                        value="{{ $app->interview_contact ?? (Auth::user()->fullname . ' - ' . (Auth::user()->mobile ?? '')) }}">
                    </div>
                    <div class="col-12">
                      <label class="form-label small fw-semibold">Ghi chú dặn dò ứng viên</label>
                      <textarea name="interview_notes" rows="2" class="form-control">{{ $app->interview_notes }}</textarea>
                    </div>
                  </div>
                </div>

                <div id="ivOfferFields{{ $app->id }}" class="p-3 rounded-3 mb-3 border"
                  style="background: #ecfdf5; border-color: #a7f3d0 !important; {{ $app->status != 3 ? 'display:none;' : '' }}">
                  <div class="fw-bold text-success mb-2"><i class="fa fa-briefcase me-1"></i> Thông tin Thư mời nhận việc (Offer Letter)</div>
                  <div class="row g-3">
                    <div class="col-md-6">
                      <label class="form-label small fw-semibold">Ngày & Giờ hẹn đi làm</label>
                      <input type="datetime-local" name="offer_start_date" class="form-control"
                        value="{{ !empty($app->offer_start_date) ? \Carbon\Carbon::parse($app->offer_start_date)->format('Y-m-d\TH:i') : '' }}">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label small fw-semibold">Mức lương chính thức</label>
                      <input type="text" name="offer_salary" class="form-control"
                        value="{{ $app->offer_salary ?: ($app->job->salary ?? '') }}" placeholder="VD: 20.000.000 VNĐ/tháng">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label small fw-semibold">Thời gian thử việc</label>
                      <input type="text" name="offer_probation" class="form-control"
                        value="{{ $app->offer_probation ?: '2 tháng (hưởng 85% lương)' }}">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label small fw-semibold">Người tiếp đón (HR)</label>
                      <input type="text" name="offer_contact" class="form-control"
                        value="{{ $app->offer_contact ?: ($app->interview_contact ?? (Auth::user()->fullname . ' - ' . (Auth::user()->mobile ?? ''))) }}">
                    </div>
                    <div class="col-12">
                      <label class="form-label small fw-semibold">Địa điểm nhận việc / làm việc</label>
                      <input type="text" name="offer_location" class="form-control"
                        value="{{ $app->offer_location ?: ($app->job->location_detail ?? (Auth::user()->location_detail ?? '')) }}">
                    </div>
                    <div class="col-12">
                      <label class="form-label small fw-semibold">Hồ sơ mang theo & Lưu ý ngày đầu đi làm</label>
                      <textarea name="offer_notes" rows="2" class="form-control">{{ $app->offer_notes }}</textarea>
                    </div>
                  </div>
                </div>

                <div class="mb-3">
                  <label class="form-label fw-semibold">Nhận xét đánh giá hội đồng (Tùy chọn)</label>
                  <textarea name="evaluation_notes" rows="2" class="form-control" placeholder="Ghi chú đánh giá năng lực sau phỏng vấn..."></textarea>
                </div>

                <div>
                  <label class="form-label fw-semibold">Lời nhắn gửi kèm thông báo & Email (Tùy chọn)</label>
                  <textarea name="message" rows="2" class="form-control" placeholder="Hệ thống sẽ gửi đồng thời thông báo web và Email tới Gmail {{ $app->user->email ?? '' }}..."></textarea>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Đóng</button>
                <button type="submit" class="btn text-white" style="background: #00b14f;">
                  <i class="fa fa-paper-plane me-1"></i> Lưu & Gửi thông báo + Gmail
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    @endforeach
  @else
    <div class="text-center py-5">
      <div class="mb-2 text-muted" style="font-size: 34px;"><i class="fa fa-calendar-check-o"></i></div>
      <h6 class="text-dark">Chưa có ứng viên nào trong danh mục này</h6>
      <p class="text-muted small mb-3">Bạn có thể duyệt hồ sơ mới và lên lịch hẹn phỏng vấn tại mục Quản lý CV ứng tuyển.</p>
      <a href="{{ route('employer.candidates') }}" class="btn text-white" style="background: #00b14f;">
        <i class="fa fa-address-card-o"></i> <span>Đi tới Quản lý CV ứng tuyển</span>
      </a>
    </div>
  @endif
</div>
@endsection

@section('customJs')
<script>
  const ROUND_PRESETS = @json(\App\Models\Interview::roundPresets());

  function toggleIvScheduleBox(id, val) {
    var el = document.getElementById('ivScheduleFields' + id);
    if (el) el.style.display = (val === '2') ? 'block' : 'none';
    var offerEl = document.getElementById('ivOfferFields' + id);
    if (offerEl) offerEl.style.display = (val === '3') ? 'block' : 'none';
  }

  function syncRoundName(inputId, roundNum) {
    var inp = document.getElementById(inputId);
    if (inp && ROUND_PRESETS[roundNum]) {
      inp.value = ROUND_PRESETS[roundNum];
    }
  }

  document.querySelectorAll('.modal form').forEach(function (form) {
    form.addEventListener('submit', function () {
      var btn = form.querySelector('button[type="submit"]');
      if (btn && !btn.disabled) {
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Đang lưu &amp; gửi Gmail...';
      }
    });
  });
</script>
@endsection
