@extends('front.layouts.employer')

@section('page_title', 'Quản lý CV Ứng tuyển Tập trung (ATS)')

@section('main')
<div class="tw-saas-card">
  {{-- Top Filter Bar --}}
  <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3 mb-3">
    <div>
      <h5 class="fw-bold text-dark mb-1">Tất cả Hồ sơ Ứng tuyển (ATS)</h5>
      <p class="text-muted small mb-0">Quản lý tập trung và phân tách CV theo từng Phòng ban / Bộ phận, Ngành nghề và Chiến dịch tuyển dụng.</p>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
      <a href="{{ route('employer.exportAllCandidates', request()->query()) }}"
        class="btn btn-sm btn-outline-success fw-semibold">
        <i class="fa fa-download me-1"></i> Xuất Excel (.csv)
      </a>
      <div class="btn-group btn-group-sm">
        <a href="{{ route('employer.candidates', array_merge(request()->query(), ['sort' => 'latest'])) }}"
          class="btn {{ ($sort ?? 'latest') === 'latest' ? 'btn-dark' : 'btn-outline-secondary' }}">
          Mới nộp nhất
        </a>
        <a href="{{ route('employer.candidates', array_merge(request()->query(), ['sort' => 'ai_match'])) }}"
          class="btn {{ ($sort ?? '') === 'ai_match' ? 'btn-success' : 'btn-outline-secondary' }}">
          ✨ Xếp theo AI Match
        </a>
      </div>
    </div>
  </div>

  {{-- Quick Department Switcher Pills --}}
  @if (($departments ?? collect())->count() > 0)
    @php $activeDept = (string) Request::get('department', ''); @endphp
    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
      <span class="text-muted small fw-semibold me-1"><i class="fa fa-sitemap me-1"></i>Bộ phận:</span>
      <a href="{{ route('employer.candidates', array_merge(request()->except(['department', 'job_id', 'page']), ['page' => 1])) }}"
        class="badge rounded-pill text-decoration-none px-3 py-2"
        style="font-size: 12px; font-weight: 600; {{ $activeDept === '' ? 'background: #0f172a; color: #fff;' : 'background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1;' }}">
        Tất cả bộ phận ({{ $totalEmployerApps ?? 0 }} CV)
      </a>
      @foreach ($departments as $deptItem)
        @php $isDeptActive = ($activeDept === (string) $deptItem['key']); @endphp
        <a href="{{ route('employer.candidates', array_merge(request()->except(['job_id', 'page']), ['department' => $deptItem['key'], 'page' => 1])) }}"
          class="badge rounded-pill text-decoration-none px-3 py-2"
          style="font-size: 12px; font-weight: 600; {{ $isDeptActive ? 'background: #00b14f; color: #fff;' : 'background: #ffffff; color: #334155; border: 1px solid #cbd5e1;' }}">
          {{ $deptItem['label'] }}
          <span class="ms-1 opacity-75">({{ $deptItem['apps_count'] }} CV)</span>
        </a>
      @endforeach
    </div>
  @endif

  {{-- Multi-Level Search & Filter Form (Phòng ban -> Ngành nghề -> Vị trí -> Loại hồ sơ) --}}
  <form action="{{ route('employer.candidates') }}" method="GET" class="row g-2 mb-3 p-3 rounded-3 border" style="background: #f8fafc;">
    <input type="hidden" name="status" value="{{ $currentStatus ?? 'all' }}">
    <input type="hidden" name="sort" value="{{ $sort ?? 'latest' }}">

    <div class="col-md-3">
      <label class="form-label small text-muted mb-1" style="font-size: 11.5px; font-weight: 600;">Phòng ban / Bộ phận</label>
      <select name="department" class="form-select form-select-sm" onchange="this.form.job_id.value=''; this.form.submit();">
        <option value="">-- Tất cả phòng ban --</option>
        @foreach (($departments ?? collect()) as $deptItem)
          <option value="{{ $deptItem['key'] }}" {{ (string) Request::get('department') === (string) $deptItem['key'] ? 'selected' : '' }}>
            {{ $deptItem['label'] }} ({{ $deptItem['jobs_count'] }} tin · {{ $deptItem['apps_count'] }} CV)
          </option>
        @endforeach
      </select>
    </div>

    <div class="col-md-3">
      <label class="form-label small text-muted mb-1" style="font-size: 11.5px; font-weight: 600;">Ngành nghề chuyên môn</label>
      <select name="career_id" class="form-select form-select-sm" onchange="this.form.job_id.value=''; this.form.submit();">
        <option value="">-- Tất cả ngành nghề --</option>
        @foreach (($employerCareers ?? collect()) as $cItem)
          <option value="{{ $cItem['id'] }}" {{ (string) Request::get('career_id') === (string) $cItem['id'] ? 'selected' : '' }}>
            {{ $cItem['name'] }} ({{ $cItem['apps_count'] }} CV)
          </option>
        @endforeach
      </select>
    </div>

    <div class="col-md-3">
      <label class="form-label small text-muted mb-1 text-nowrap" style="font-size: 11.5px; font-weight: 600;">Vị trí tuyển dụng</label>
      <select name="job_id" class="form-select form-select-sm" onchange="this.form.submit()">
        <option value="">-- Tất cả vị trí ({{ ($dropdownJobs ?? $employerJobs)->count() }} tin) --</option>
        @foreach (($groupedDropdownJobs ?? collect()) as $deptGroupName => $jobsInGroup)
          <optgroup label="{{ $deptGroupName }}">
            @foreach ($jobsInGroup as $eJob)
              <option value="{{ $eJob->id }}" {{ (string) Request::get('job_id') === (string) $eJob->id ? 'selected' : '' }}>
                {{ strip_tags($eJob->title) }} ({{ $eJob->applications_count ?? 0 }} CV)
              </option>
            @endforeach
          </optgroup>
        @endforeach
      </select>
    </div>

    <div class="col-md-3">
      <label class="form-label small text-muted mb-1 text-nowrap" style="font-size: 11.5px; font-weight: 600;">Loại hồ sơ</label>
      <select name="cv_filter" class="form-select form-select-sm" onchange="this.form.submit()">
        <option value="">-- Tất cả hồ sơ --</option>
        <option value="unviewed" {{ Request::get('cv_filter') === 'unviewed' ? 'selected' : '' }}>Chưa mở xem</option>
        <option value="online" {{ Request::get('cv_filter') === 'online' ? 'selected' : '' }}>CV Online</option>
        <option value="upload" {{ Request::get('cv_filter') === 'upload' ? 'selected' : '' }}>File CV đính kèm</option>
        <option value="quick" {{ Request::get('cv_filter') === 'quick' ? 'selected' : '' }}>Hồ sơ nhanh (Không CV)</option>
        <option value="has_note" {{ Request::get('cv_filter') === 'has_note' ? 'selected' : '' }}>Đã có ghi chú HR</option>
      </select>
    </div>

    <div class="col-md-9 mt-2">
      <input type="text" name="keyword" value="{{ Request::get('keyword') }}" class="form-control form-control-sm"
        placeholder="Tìm theo tên ứng viên, email, SĐT hoặc nội dung ghi chú nội bộ HR...">
    </div>
    <div class="col-md-3 mt-2 d-flex gap-1.5">
      <button type="submit" class="btn btn-sm text-white fw-semibold flex-grow-1" style="background: #00b14f;">
        <i class="fa fa-filter me-1"></i> Lọc hồ sơ
      </button>
      @if (Request::filled('department') || Request::filled('career_id') || Request::filled('job_id') || Request::filled('cv_filter') || Request::filled('keyword'))
        <a href="{{ route('employer.candidates', ['status' => $currentStatus ?? 'all', 'sort' => $sort ?? 'latest']) }}"
          class="btn btn-sm btn-outline-secondary px-2.5" title="Đặt lại toàn bộ bộ lọc">
          <i class="fa fa-refresh"></i> Xóa lọc
        </a>
      @endif
    </div>
  </form>

  {{-- Pipeline Status Tabs --}}
  @php $st = (string) ($currentStatus ?? 'all'); @endphp
  <div class="tw-status-tabs">
    <a href="{{ route('employer.candidates', array_merge(request()->query(), ['status' => 'all', 'page' => 1])) }}"
      class="tw-status-tab {{ $st === 'all' ? 'active' : '' }}">
      Tất cả <span class="badge rounded-pill bg-secondary-subtle text-dark">{{ $statusCounts['all'] ?? 0 }}</span>
    </a>
    <a href="{{ route('employer.candidates', array_merge(request()->query(), ['status' => '0', 'page' => 1])) }}"
      class="tw-status-tab {{ $st === '0' ? 'active' : '' }}">
      Chờ duyệt <span class="badge rounded-pill bg-warning-subtle text-warning">{{ $statusCounts['0'] ?? 0 }}</span>
    </a>
    <a href="{{ route('employer.candidates', array_merge(request()->query(), ['status' => '1', 'page' => 1])) }}"
      class="tw-status-tab {{ $st === '1' ? 'active' : '' }}">
      Đã tiếp nhận <span class="badge rounded-pill bg-info-subtle text-info">{{ $statusCounts['1'] ?? 0 }}</span>
    </a>
    <a href="{{ route('employer.candidates', array_merge(request()->query(), ['status' => '2', 'page' => 1])) }}"
      class="tw-status-tab {{ $st === '2' ? 'active' : '' }}">
      Mời phỏng vấn <span class="badge rounded-pill bg-primary-subtle text-primary">{{ $statusCounts['2'] ?? 0 }}</span>
    </a>
    <a href="{{ route('employer.candidates', array_merge(request()->query(), ['status' => '3', 'page' => 1])) }}"
      class="tw-status-tab {{ $st === '3' ? 'active' : '' }}">
      Trúng tuyển <span class="badge rounded-pill bg-success-subtle text-success">{{ $statusCounts['3'] ?? 0 }}</span>
    </a>
    <a href="{{ route('employer.candidates', array_merge(request()->query(), ['status' => '4', 'page' => 1])) }}"
      class="tw-status-tab {{ $st === '4' ? 'active' : '' }}">
      Chưa phù hợp <span class="badge rounded-pill bg-danger-subtle text-danger">{{ $statusCounts['4'] ?? 0 }}</span>
    </a>
  </div>

  {{-- Candidates Table --}}
  @if ($applications->isNotEmpty())
    <div class="table-responsive">
      <table class="table align-middle table-hover mb-0 ats-candidates-table" style="font-size: 13px; width: 100%;">
        <thead class="table-light">
          <tr>
            <th class="py-2.5 px-2" style="width: 20%;">Ứng viên</th>
            <th class="py-2.5 px-2" style="width: 21%;">Vị trí ứng tuyển</th>
            <th class="py-2.5 px-2 text-center text-nowrap" style="width: 10%;">AI Match</th>
            <th class="py-2.5 px-2 text-center text-nowrap" style="width: 16%;">Hồ sơ CV</th>
            <th class="py-2.5 px-2 text-center text-nowrap" style="width: 12%;">Trạng thái</th>
            <th class="py-2.5 px-2 text-end text-nowrap" style="width: 21%;">Thao tác</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($applications as $app)
            @php
              $score = $app->ai_match_score;
              $scoreBg = $score >= 80 ? '#dcfce7' : ($score >= 65 ? '#e0f2fe' : '#fef3c7');
              $scoreColor = $score >= 80 ? '#16a34a' : ($score >= 65 ? '#0284c7' : '#d97706');
            @endphp
            <tr>
              <td class="py-2.5 px-2">
                <div class="fw-bold text-dark text-truncate" style="max-width: 175px;">{{ $app->user->fullname ?? 'Ứng viên' }}</div>
                <div class="text-muted text-truncate" style="font-size: 11.5px; max-width: 175px;" title="{{ $app->user->email ?? '' }}">{{ $app->user->email ?? '' }}</div>
                <div class="text-muted" style="font-size: 11.5px;">{{ $app->user->mobile ?? 'Chưa có SĐT' }}</div>
                @if (!empty($app->cover_letter))
                  <button type="button" class="btn btn-sm p-0 mt-0.5 text-decoration-none fw-semibold" style="font-size: 11px; color: #0284c7;"
                    data-bs-toggle="modal" data-bs-target="#atsCoverModal{{ $app->id }}">
                    <i class="fa fa-envelope-open-o me-1"></i>Đọc thư giới thiệu
                  </button>
                @endif
                <div id="hrNotePreview{{ $app->id }}" class="mt-1 {{ empty($app->hr_note) ? 'd-none' : '' }}">
                  <span class="d-inline-block px-2 py-0.5 rounded-2"
                    style="background: #fffbeb; color: #92400e; border: 1px solid #fde68a; font-size: 11px; max-width: 180px; white-space: normal; line-height: 1.35;">
                    <i class="fa fa-sticky-note-o me-1"></i><strong>HR:</strong>
                    <span id="hrNoteText{{ $app->id }}">{{ $app->hr_note }}</span>
                  </span>
                </div>
              </td>
              <td class="py-2.5 px-2">
                <a href="{{ route('JobDetail_employer', $app->job_id) }}" class="fw-semibold text-dark text-decoration-none d-block text-truncate mb-1" style="max-width: 195px;" title="{{ strip_tags($app->job->title ?? 'Công việc') }}">
                  {{ strip_tags($app->job->title ?? 'Công việc') }}
                </a>
                <div class="d-flex flex-wrap align-items-center gap-1 mb-1">
                  @if (!empty($app->job->department))
                    <a href="{{ route('employer.candidates', array_merge(request()->except(['job_id', 'page']), ['department' => $app->job->department, 'page' => 1])) }}"
                      class="badge rounded-pill text-decoration-none"
                      style="background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; font-size: 10px; font-weight: 600;">
                      <i class="fa fa-sitemap me-0.5"></i> {{ $app->job->department }}
                    </a>
                  @endif
                  @if (!empty($app->job->career))
                    <a href="{{ route('employer.candidates', array_merge(request()->except(['job_id', 'page']), ['career_id' => $app->job->career_id, 'page' => 1])) }}"
                      class="badge rounded-pill text-decoration-none"
                      style="background: #f8fafc; color: #475569; border: 1px solid #e2e8f0; font-size: 10px; font-weight: 500;">
                      {{ $app->job->career->name }}
                    </a>
                  @endif
                </div>
                <small class="text-muted" style="font-size: 11px;">Nộp: {{ \Carbon\Carbon::parse($app->applied_date ?? $app->created_at)->format('d/m/Y') }}</small>
                @if ($app->viewed_at)
                  <span class="text-success ms-1" style="font-size: 11px;"><i class="fa fa-eye"></i> Đã xem</span>
                @else
                  <span class="badge bg-danger-subtle text-danger ms-1" style="font-size: 10px;">Mới</span>
                @endif
              </td>
              <td class="py-2.5 px-1 text-center text-nowrap">
                @php
                  $isQuickNoCv = ($app->cv_type === 'quick' || $app->cv_path === 'quick:no_cv');
                  $hasRealCv = !$isQuickNoCv && ($app->resume_id || (!empty($app->cv_path) && str_starts_with($app->cv_path, 'online:')));
                @endphp
                @if ($isQuickNoCv || (!$hasRealCv && !$score))
                  <span class="badge rounded-pill bg-light text-muted border px-2 py-1" style="font-size: 10.5px;"
                    title="Hồ sơ ứng tuyển nhanh không đính kèm CV nên không áp dụng chấm điểm AI Match">
                    Không chấm AI
                  </span>
                @elseif ($score)
                  <button type="button" id="atsAiScoreBtn{{ $app->id }}" class="btn btn-sm fw-bold rounded-pill px-2 py-1"
                    style="background: {{ $scoreBg }}; color: {{ $scoreColor }}; font-size: 11.5px;"
                    data-bs-toggle="modal" data-bs-target="#atsAiModal{{ $app->id }}">
                    ✨ <span id="atsAiScoreNum{{ $app->id }}">{{ $score }}</span>%
                  </button>
                @else
                  <button type="button" id="atsAiScoreBtn{{ $app->id }}" class="btn btn-sm btn-outline-secondary rounded-pill px-2 py-0.5"
                    style="font-size: 11px;" onclick="rescoreWithGemini({{ $app->id }})">
                    ✨ Chấm AI
                  </button>
                @endif
              </td>
              <td class="py-2.5 px-1 text-center">
                @php
                  $previewResumeId = $app->resume_id;
                  if (!$previewResumeId && !empty($app->cv_path) && str_starts_with($app->cv_path, 'online:')) {
                      $parsedId = (int) str_replace('online:', '', $app->cv_path);
                      if ($parsedId && \App\Models\Resume::where('id', $parsedId)->exists()) {
                          $previewResumeId = $parsedId;
                      }
                  }
                @endphp
                <div class="d-inline-flex align-items-center justify-content-center gap-1 flex-wrap">
                  @if ($app->cv_type === 'quick' || $app->cv_path === 'quick:no_cv')
                    <button type="button" class="btn btn-sm py-1 px-2 fw-semibold"
                      style="font-size: 11.5px; background: #ecfeff; color: #0e7490; border: 1px solid #a5f3fc;"
                      data-bs-toggle="modal" data-bs-target="#atsQuickModal{{ $app->id }}">
                      <i class="fa fa-bolt me-1"></i>Hồ sơ nhanh
                    </button>
                  @elseif ($previewResumeId)
                    <a href="{{ route('cv.preview', $previewResumeId) }}" target="_blank" class="btn btn-sm btn-outline-success py-1 px-2" style="font-size: 11.5px;">
                      <i class="fa fa-id-card-o me-1"></i>CV Online
                    </a>
                  @elseif (!empty($app->cv_path) && !str_starts_with($app->cv_path, 'online:'))
                    <a href="{{ route('view-cv', $app->cv_path) }}" target="_blank" class="btn btn-sm btn-outline-primary py-1 px-2" style="font-size: 11.5px;">
                      <i class="fa fa-file-pdf-o me-1"></i>Xem CV
                    </a>
                  @else
                    <span class="badge bg-light text-muted border py-1 px-2" style="font-size: 11px;">Chưa có CV</span>
                  @endif
                  <button type="button" class="btn btn-sm py-1 px-2 fw-semibold"
                    style="font-size: 11.5px; background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe;"
                    onclick="startCandidateChat({{ (int) $app->job_id }}, {{ (int) $app->user_id }}, this)"
                    title="Nhắn tin trực tiếp với ứng viên {{ $app->user->fullname ?? '' }}">
                    <i class="fa fa-comments-o"></i> Nhắn tin
                  </button>
                </div>
              </td>
              <td class="py-2.5 px-1 text-center text-nowrap">
                @if ($app->status == 1)
                  <span class="badge rounded-pill" style="background: #f1f5f9; color: #334155; font-size: 11px;">Đã tiếp nhận</span>
                @elseif ($app->status == 2)
                  <span class="badge rounded-pill" style="background: #e0f2fe; color: #0284c7; font-size: 11px;">Mời phỏng vấn</span>
                  <div class="mt-1">
                    <span class="badge rounded-pill" style="background: #ede9fe; color: #6d28d9; font-size: 10px;">
                      Vòng {{ $app->current_round_number }}
                    </span>
                  </div>
                @elseif ($app->status == 3)
                  <span class="badge rounded-pill" style="background: #dcfce7; color: #15803d; font-size: 11px;">Trúng tuyển</span>
                @elseif ($app->status == 4)
                  <span class="badge rounded-pill" style="background: #fee2e2; color: #b91c1c; font-size: 11px;">Chưa phù hợp</span>
                @else
                  <span class="badge rounded-pill" style="background: #fef3c7; color: #b45309; font-size: 11px;">Chờ duyệt</span>
                @endif
              </td>
              <td class="py-2.5 px-2 text-end text-nowrap">
                <div class="d-inline-flex align-items-center justify-content-end gap-1">
                  <button type="button" id="hrNoteBtn{{ $app->id }}"
                    class="btn btn-sm fw-semibold px-2 py-1"
                    style="font-size: 11.5px; {{ !empty($app->hr_note) ? 'background: #fffbeb; color: #b45309; border: 1px solid #fcd34d;' : 'background: #f8fafc; color: #475569; border: 1px solid #cbd5e1;' }}"
                    data-bs-toggle="modal" data-bs-target="#atsHrNoteModal{{ $app->id }}"
                    title="Ghi chú đánh giá nội bộ HR (Ứng viên không nhìn thấy)">
                    <i class="fa fa-sticky-note-o"></i> Ghi chú
                  </button>
                  <button type="button" class="btn btn-sm text-white fw-semibold px-2 py-1" style="background: #00b14f; font-size: 11.5px;"
                    data-bs-toggle="modal" data-bs-target="#atsProcessModal{{ $app->id }}">
                    Xử lý & Hẹn lịch
                  </button>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="mt-4 d-flex justify-content-center">
      {{ $applications->links() }}
    </div>

    {{-- Modals (Outside table for valid DOM) --}}
    @foreach ($applications as $app)
      @if ($app->cv_type === 'quick' || $app->cv_path === 'quick:no_cv')
        @php $qd = is_array($app->quick_apply_data) ? $app->quick_apply_data : []; @endphp
        <div class="modal fade" id="atsQuickModal{{ $app->id }}" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 14px;">
              <div class="modal-header" style="background: #ecfeff; border-bottom: 1px solid #a5f3fc;">
                <h5 class="modal-title fw-bold fs-6" style="color: #0e7490;">
                  <i class="fa fa-bolt me-1"></i> Hồ sơ ứng tuyển nhanh (Không cần CV)
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body p-4" style="font-size: 13.5px;">
                <div class="mb-2"><strong>Họ và tên:</strong> {{ $qd['fullname'] ?? ($app->user->fullname ?? 'Ứng viên') }}</div>
                <div class="mb-2">
                  <strong>Số điện thoại:</strong>
                  @php $qPhoneVal = $qd['phone'] ?? ($app->user->mobile ?? ''); @endphp
                  @if ($qPhoneVal)
                    <a href="tel:{{ $qPhoneVal }}" class="fw-bold text-success text-decoration-none">{{ $qPhoneVal }}</a>
                  @else
                    <span class="text-muted">Chưa cung cấp</span>
                  @endif
                </div>
                <div class="mb-2"><strong>Email:</strong> {{ $qd['email'] ?? ($app->user->email ?? '') }}</div>
                <div class="mb-2"><strong>Kinh nghiệm:</strong> {{ $qd['experience'] ?? 'Chưa ghi' }}</div>
                <div class="mb-3"><strong>Khu vực:</strong> {{ !empty($qd['province']) ? $qd['province'] : 'Chưa ghi' }}</div>
                @if (!empty($qd['summary']) || !empty($app->cover_letter))
                  <div class="p-3 rounded-3 border bg-light" style="white-space: pre-line; line-height: 1.6;">
                    {{ !empty($qd['summary']) ? $qd['summary'] : $app->cover_letter }}
                  </div>
                @endif
              </div>
            </div>
          </div>
        </div>
      @endif
      @if (!empty($app->cover_letter))
        <div class="modal fade" id="atsCoverModal{{ $app->id }}" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 14px;">
              <div class="modal-header">
                <h5 class="modal-title fw-bold fs-6">Thư giới thiệu — {{ $app->user->fullname ?? 'Ứng viên' }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <div class="p-3 rounded-3 border bg-light" style="white-space: pre-line; font-size: 13.5px; line-height: 1.65;">{{ $app->cover_letter }}</div>
              </div>
            </div>
          </div>
        </div>
      @endif

      @if (!empty($app->ai_match_data))
        @php $isGeminiSrc = in_array(($app->ai_match_data['source'] ?? ''), ['gemini', 'ai'], true); @endphp
        <div class="modal fade" id="atsAiModal{{ $app->id }}" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content" style="border-radius: 14px;">
              <div class="modal-header py-3">
                <div>
                  <h5 class="modal-title fw-bold mb-1" style="font-size: 15px; color: #0f172a;">
                    Phân tích AI Match (<span id="atsModalScore{{ $app->id }}" style="font-size: inherit; color: #059669;">{{ $app->ai_match_score }}</span>%) — {{ $app->user->fullname ?? '' }}
                  </h5>
                  <span id="atsModalSourceBadge{{ $app->id }}" class="badge rounded-pill fw-semibold"
                    style="font-size: 11.5px; padding: 4px 10px; {{ $isGeminiSrc ? 'background: #eef2ff; color: #4338ca; border: 1px solid #c7d2fe;' : 'background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1;' }}">
                    {{ $isGeminiSrc ? 'Đã phân tích bằng AI' : 'Điểm ước tính nhanh (Bấm bên dưới để phân tích sâu bằng AI)' }}
                  </span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body" style="font-size: 13.5px; line-height: 1.65; color: #1e293b;">
                <p id="atsModalSummary{{ $app->id }}" class="fst-italic text-secondary mb-3" style="font-size: 13.5px;">"{{ $app->ai_match_data['summary'] ?? '' }}"</p>
                <div class="fw-bold text-success mb-2" style="font-size: 13.5px;">Điểm mạnh nổi bật:</div>
                <ul id="atsModalStrengths{{ $app->id }}" class="ps-3 mb-3" style="font-size: 13.5px;">
                  @foreach (($app->ai_match_data['strengths'] ?? []) as $sItem)
                    <li class="mb-1">{{ $sItem }}</li>
                  @endforeach
                </ul>
                <div class="fw-bold mb-2" style="font-size: 13.5px; color: #d97706;">Điểm cần lưu ý / Hỏi thêm khi phỏng vấn:</div>
                <ul id="atsModalMissing{{ $app->id }}" class="ps-3 mb-0" style="font-size: 13.5px;">
                  @foreach (($app->ai_match_data['missing_skills'] ?? []) as $mItem)
                    <li class="mb-1">{{ $mItem }}</li>
                  @endforeach
                </ul>
              </div>
              <div class="modal-footer justify-content-between py-2.5">
                <button type="button" id="atsRescoreBtn{{ $app->id }}" class="btn btn-sm fw-semibold"
                  style="background: #eef2ff; color: #4338ca; border: 1px solid #c7d2fe; font-size: 12.5px; padding: 6px 12px;"
                  onclick="rescoreWithGemini({{ $app->id }})">
                  <i class="fa fa-magic me-1"></i> Phân tích lại bằng AI
                </button>
                <button type="button" class="btn btn-sm btn-light border" style="font-size: 12.5px; padding: 6px 14px;" data-bs-dismiss="modal">Đóng</button>
              </div>
            </div>
          </div>
        </div>
      @endif

      {{-- Modal Ghi chú HR đơn giản (AJAX) --}}
      <div class="modal fade" id="atsHrNoteModal{{ $app->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content" style="border-radius: 14px;">
            <div class="modal-header" style="background: #fffbeb; border-bottom: 1px solid #fde68a;">
              <h5 class="modal-title fw-bold fs-6" style="color: #92400e;">
                <i class="fa fa-sticky-note-o me-1"></i> Ghi chú — {{ $app->user->fullname ?? 'Ứng viên' }}
              </h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4" style="font-size: 13.5px;">
              <div class="text-muted small mb-2">
                Vị trí: <strong class="text-dark">{{ strip_tags($app->job->title ?? '') }}</strong>
                @if (!empty($app->job->department))
                  · <span class="text-primary fw-semibold">{{ $app->job->department }}</span>
                @endif
              </div>
              <p class="text-muted small mb-3">
                <i class="fa fa-lock me-1"></i> Ghi chú riêng để HR dễ nhớ khi theo dõi hồ sơ (ứng viên không nhìn thấy).
              </p>
              <div>
                <label class="form-label fw-semibold small">Nội dung ghi chú</label>
                <textarea id="hrNoteInput{{ $app->id }}" rows="4" class="form-control form-control-sm"
                  placeholder="Nhập ghi chú nhanh về ứng viên...">{{ $app->hr_note }}</textarea>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Đóng</button>
              <button type="button" id="saveHrNoteSubmit{{ $app->id }}" class="btn btn-sm text-white fw-semibold px-3"
                style="background: #00b14f;" onclick="saveAtsHrNote({{ $app->id }})">
                <i class="fa fa-check me-1"></i> Lưu ghi chú
              </button>
            </div>
          </div>
        </div>
      </div>

      {{-- Modal Xử lý & Hẹn lịch phỏng vấn --}}
      <div class="modal fade" id="atsProcessModal{{ $app->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
          <div class="modal-content" style="border-radius: 14px;">
            <div class="modal-header">
              <h5 class="modal-title fw-bold fs-6">Xử lý hồ sơ & Hẹn lịch: {{ $app->user->fullname ?? '' }}</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('process.application', ['id' => $app->id]) }}" method="POST">
              @csrf
              <input type="hidden" name="id" value="{{ $app->id }}">
              <div class="modal-body p-4" style="font-size: 13.5px;">
                <div class="mb-3">
                  <label class="form-label fw-semibold">Trạng thái xét duyệt hồ sơ</label>
                  <select class="form-select" name="approval_status" onchange="toggleAtsInterview({{ $app->id }}, this.value)">
                    <option value="1" {{ $app->status == 1 ? 'selected' : '' }}>Đã tiếp nhận / Đang xem xét</option>
                    <option value="2" {{ ($app->status == 2 || $app->status == 0) ? 'selected' : '' }}>Mời phỏng vấn (Kèm đặt lịch hẹn)</option>
                    <option value="3" {{ $app->status == 3 ? 'selected' : '' }}>Chúc mừng Trúng tuyển (Offer)</option>
                    <option value="4" {{ $app->status == 4 ? 'selected' : '' }}>Từ chối / Chưa phù hợp</option>
                  </select>
                </div>

                <div id="atsIvBox{{ $app->id }}" class="p-3 rounded-3 mb-3 border" style="background: #f0fdf4; border-color: #bbf7d0 !important; {{ ($app->status == 1 || $app->status == 3 || $app->status == 4) ? 'display:none;' : '' }}">
                  <div class="fw-bold text-success mb-2">Thông tin Lịch hẹn Phỏng vấn (Hỗ trợ nhiều vòng)</div>
                  @if (($app->interviews ?? collect())->isNotEmpty())
                    <div class="mb-2.5 d-flex flex-wrap gap-1">
                      @foreach ($app->interviews as $rd)
                        <span class="badge rounded-pill" style="background: {{ $rd->result === 'passed' ? '#dcfce7' : ($rd->result === 'failed' ? '#fee2e2' : '#e0f2fe') }}; color: {{ $rd->result === 'passed' ? '#15803d' : ($rd->result === 'failed' ? '#b91c1c' : '#0369a1') }}; font-size: 11px;">
                          {{ $rd->round_name }} ({{ $rd->result === 'passed' ? 'Đã đỗ' : ($rd->result === 'failed' ? 'Chưa đạt' : 'Đang hẹn') }})
                        </span>
                      @endforeach
                    </div>
                  @endif
                  <div class="row g-3">
                    <div class="col-md-5">
                      <label class="form-label small fw-semibold">Vòng phỏng vấn</label>
                      @php $defaultRound = $app->interview ? $app->current_round_number : 1; @endphp
                      <select name="round_number" class="form-select form-select-sm" onchange="syncAtsRoundName('atsRoundName{{ $app->id }}', this.value)">
                        @foreach (\App\Models\Interview::roundPresets() as $rNum => $rTitle)
                          <option value="{{ $rNum }}" {{ $defaultRound == $rNum ? 'selected' : '' }}>Vòng {{ $rNum }}{{ $app->interview && $rNum == $app->next_round_number ? ' (Lên vòng mới)' : '' }}</option>
                        @endforeach
                      </select>
                    </div>
                    <div class="col-md-7">
                      <label class="form-label small fw-semibold">Tên vòng phỏng vấn</label>
                      <input type="text" id="atsRoundName{{ $app->id }}" name="round_name" class="form-control form-control-sm"
                        value="{{ $app->current_round_name }}">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label small fw-semibold">Ngày & Giờ phỏng vấn</label>
                      <input type="datetime-local" name="interview_date" class="form-control form-control-sm"
                        value="{{ !empty($app->interview_date) ? \Carbon\Carbon::parse($app->interview_date)->format('Y-m-d\TH:i') : '' }}">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label small fw-semibold">Hình thức</label>
                      <select name="interview_type" class="form-select form-select-sm">
                        <option value="online" {{ $app->interview_type === 'online' ? 'selected' : '' }}>Online (Google Meet / Zoom)</option>
                        <option value="offline" {{ $app->interview_type !== 'online' ? 'selected' : '' }}>Trực tiếp tại văn phòng</option>
                      </select>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label small fw-semibold">Link phòng họp hoặc Địa chỉ</label>
                      <input type="text" name="interview_location" class="form-control form-control-sm"
                        value="{{ $app->interview_location }}" placeholder="VD: https://meet.google.com/... hoặc địa chỉ công ty">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label small fw-semibold">Người liên hệ (HR)</label>
                      <input type="text" name="interview_contact" class="form-control form-control-sm"
                        value="{{ $app->interview_contact ?? (Auth::user()->fullname . ' - ' . (Auth::user()->mobile ?? '')) }}">
                    </div>
                    <div class="col-12">
                      <label class="form-label small fw-semibold">Ghi chú chuẩn bị cho ứng viên</label>
                      <textarea name="interview_notes" rows="2" class="form-control form-control-sm">{{ $app->interview_notes }}</textarea>
                    </div>
                  </div>
                </div>

                <div id="atsOfferBox{{ $app->id }}" class="p-3 rounded-3 mb-3 border" style="background: #ecfdf5; border-color: #a7f3d0 !important; {{ $app->status != 3 ? 'display:none;' : '' }}">
                  <div class="fw-bold text-success mb-2"><i class="fa fa-briefcase me-1"></i> Thông tin Thư mời nhận việc (Offer Letter)</div>
                  <div class="row g-3">
                    <div class="col-md-6">
                      <label class="form-label small fw-semibold">Ngày & Giờ hẹn đi làm chính thức</label>
                      <input type="datetime-local" name="offer_start_date" class="form-control form-control-sm"
                        value="{{ !empty($app->offer_start_date) ? \Carbon\Carbon::parse($app->offer_start_date)->format('Y-m-d\TH:i') : '' }}">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label small fw-semibold">Mức lương & Đãi ngộ chính thức</label>
                      <input type="text" name="offer_salary" class="form-control form-control-sm"
                        value="{{ $app->offer_salary ?: ($app->job->salary ?? '') }}" placeholder="VD: 20.000.000 VNĐ/tháng">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label small fw-semibold">Thời gian thử việc</label>
                      <input type="text" name="offer_probation" class="form-control form-control-sm"
                        value="{{ $app->offer_probation ?: '2 tháng (hưởng 85% lương)' }}">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label small fw-semibold">Người tiếp đón (HR)</label>
                      <input type="text" name="offer_contact" class="form-control form-control-sm"
                        value="{{ $app->offer_contact ?: (Auth::user()->fullname . (Auth::user()->mobile ? ' - ' . Auth::user()->mobile : '')) }}">
                    </div>
                    <div class="col-12">
                      <label class="form-label small fw-semibold">Địa điểm nhận việc / làm việc</label>
                      <input type="text" name="offer_location" class="form-control form-control-sm"
                        value="{{ $app->offer_location ?: ($app->job->location_detail ?? (Auth::user()->location_detail ?? '')) }}">
                    </div>
                    <div class="col-12">
                      <label class="form-label small fw-semibold">Hồ sơ mang theo & Lưu ý ngày đầu đi làm</label>
                      <textarea name="offer_notes" rows="2" class="form-control form-control-sm" placeholder="VD: CCCD bản sao công chứng, bằng cấp, 02 ảnh 3x4...">{{ $app->offer_notes }}</textarea>
                    </div>
                  </div>
                </div>

                <div class="mb-2">
                  <label class="form-label fw-semibold">Nhận xét đánh giá vòng trước (nếu lên vòng / chốt KQ)</label>
                  <textarea name="evaluation_notes" rows="2" class="form-control form-control-sm" placeholder="Tùy chọn: Nhận xét của hội đồng phỏng vấn..."></textarea>
                </div>

                <div>
                  <label class="form-label fw-semibold">Lời nhắn thông báo tới ứng viên</label>
                  <textarea name="message" rows="2" class="form-control" placeholder="Hệ thống sẽ gửi đồng thời thông báo web & Email tới Gmail {{ $app->user->email ?? '' }}..."></textarea>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Đóng</button>
                <button type="submit" class="btn text-white fw-semibold px-4" style="background: #00b14f;">
                  <i class="fa fa-paper-plane me-1"></i> Lưu & Gửi thông báo + Gmail
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    @endforeach
  @else
    <div class="text-center py-5 text-muted">
      Không tìm thấy hồ sơ ứng viên nào khớp với bộ lọc hiện tại.
    </div>
  @endif
</div>
@endsection

@section('customJs')
<script>
  const ATS_ROUND_PRESETS = @json(\App\Models\Interview::roundPresets());

  function toggleAtsInterview(appId, statusVal) {
    var box = document.getElementById('atsIvBox' + appId);
    if (box) {
      box.style.display = (statusVal === '2') ? 'block' : 'none';
    }
    var offerBox = document.getElementById('atsOfferBox' + appId);
    if (offerBox) {
      offerBox.style.display = (statusVal === '3') ? 'block' : 'none';
    }
  }

  function syncAtsRoundName(inputId, roundNum) {
    var inp = document.getElementById(inputId);
    if (inp && ATS_ROUND_PRESETS[roundNum]) {
      inp.value = ATS_ROUND_PRESETS[roundNum];
    }
  }

  function saveAtsHrNote(appId) {
    var ta = document.getElementById('hrNoteInput' + appId);
    var btn = document.getElementById('saveHrNoteSubmit' + appId);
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
          var previewWrap = document.getElementById('hrNotePreview' + appId);
          var previewText = document.getElementById('hrNoteText' + appId);
          var triggerBtn = document.getElementById('hrNoteBtn' + appId);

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

          var modalEl = document.getElementById('atsHrNoteModal' + appId);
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

  function rescoreWithGemini(appId) {
    var btn = document.getElementById('atsRescoreBtn' + appId);
    var oldHtml = btn ? btn.innerHTML : '';
    if (btn) {
      btn.disabled = true;
      btn.innerHTML = '<i class="fa fa-spinner fa-spin me-1"></i> Đang phân tích bằng AI...';
    }

    $.ajax({
      url: '{{ url('/account/employer-candidates') }}/' + appId + '/rescore-ai',
      type: 'POST',
      dataType: 'json',
      data: { _token: '{{ csrf_token() }}' },
      success: function(res) {
        if (btn) {
          btn.disabled = false;
          btn.innerHTML = oldHtml;
        }
        if (res.status && res.data) {
          var s = parseInt(res.score, 10) || 70;
          var scoreBtn = document.getElementById('atsAiScoreBtn' + appId);
          var scoreNum = document.getElementById('atsAiScoreNum' + appId);
          var modalScore = document.getElementById('atsModalScore' + appId);
          if (scoreNum) scoreNum.textContent = s;
          if (modalScore) modalScore.textContent = s;
          if (scoreBtn) {
            scoreBtn.style.background = s >= 80 ? '#dcfce7' : (s >= 65 ? '#e0f2fe' : '#fef3c7');
            scoreBtn.style.color = s >= 80 ? '#16a34a' : (s >= 65 ? '#0284c7' : '#d97706');
          }

          var badge = document.getElementById('atsModalSourceBadge' + appId);
          if (badge) {
            if (res.source === 'gemini') {
              badge.textContent = 'Đã phân tích bằng AI';
              badge.style.background = '#eef2ff';
              badge.style.color = '#4338ca';
              badge.style.border = '1px solid #c7d2fe';
            } else {
              badge.textContent = 'Điểm ước tính nhanh';
            }
          }

          var sumEl = document.getElementById('atsModalSummary' + appId);
          if (sumEl) sumEl.textContent = '"' + (res.data.summary || '') + '"';

          var strList = document.getElementById('atsModalStrengths' + appId);
          if (strList && Array.isArray(res.data.strengths)) {
            strList.innerHTML = res.data.strengths.map(function(i) {
              var li = document.createElement('li');
              li.textContent = i;
              return li.outerHTML;
            }).join('');
          }

          var misList = document.getElementById('atsModalMissing' + appId);
          if (misList && Array.isArray(res.data.missing_skills)) {
            misList.innerHTML = res.data.missing_skills.map(function(i) {
              var li = document.createElement('li');
              li.textContent = i;
              return li.outerHTML;
            }).join('');
          }

          if (typeof toastr !== 'undefined') {
            toastr.success(res.message || 'Đã phân tích bằng Gemini AI!');
          }
        }
      },
      error: function() {
        if (btn) {
          btn.disabled = false;
          btn.innerHTML = oldHtml;
        }
        if (typeof toastr !== 'undefined') {
          toastr.error('Không thể kết nối Gemini AI lúc này.');
        }
      }
    });
  }
</script>
@endsection
