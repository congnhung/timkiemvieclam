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
  <form action="{{ route('employer.interviews') }}" method="GET" class="row g-2 mb-3 p-3 rounded-3 border" style="background: #f8fafc;">
    <input type="hidden" name="tab" value="{{ $curTab }}">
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

  {{-- Interviews List --}}
  @if ($interviews->isNotEmpty())
    <div class="table-responsive">
      <table class="table align-middle table-hover mb-0">
        <thead class="table-light">
          <tr>
            <th class="py-3">Ứng viên & Hồ sơ</th>
            <th class="py-3">Vị trí ứng tuyển</th>
            <th class="py-3">Thời gian & Địa điểm PV</th>
            <th class="py-3">Kết quả / Trạng thái</th>
            <th class="py-3 text-end">Chốt kết quả & Thao tác</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($interviews as $app)
            @php
              $ivDate = !empty($app->interview_date) ? \Carbon\Carbon::parse($app->interview_date) : null;
              $isToday = $ivDate && $ivDate->isToday();
              $isPast = $ivDate && $ivDate->isPast() && !$isToday;
            @endphp
            <tr>
              <td class="py-3">
                <div class="fw-semibold text-dark">{{ $app->user->fullname ?? 'Ứng viên' }}</div>
                <div class="text-muted small">{{ $app->user->mobile ?? 'Chưa có SĐT' }} · {{ $app->user->email ?? '' }}</div>
                <div class="d-flex align-items-center gap-2 mt-1">
                  @php
                    $previewResumeId = $app->resume_id;
                    if (!$previewResumeId && !empty($app->cv_path) && str_starts_with($app->cv_path, 'online:')) {
                        $parsedId = (int) str_replace('online:', '', $app->cv_path);
                        if ($parsedId && \App\Models\Resume::where('id', $parsedId)->exists()) {
                            $previewResumeId = $parsedId;
                        }
                    }
                  @endphp
                  @if ($previewResumeId)
                    <a href="{{ route('cv.preview', $previewResumeId) }}" target="_blank" class="small text-decoration-none fw-medium" style="color: #00b14f;">
                      <i class="fa fa-id-card-o me-1"></i>Xem CV Online
                    </a>
                  @elseif (!empty($app->cv_path) && !str_starts_with($app->cv_path, 'online:'))
                    <a href="{{ route('view-cv', $app->cv_path) }}" target="_blank" class="small text-decoration-none fw-medium" style="color: #0284c7;">
                      <i class="fa fa-file-pdf-o me-1"></i>Xem file CV
                    </a>
                  @else
                    <span class="text-muted small" style="font-size: 11px;">Chưa có CV</span>
                  @endif
                  @if ($app->ai_match_score)
                    <span class="badge rounded-pill" style="background: #ecfdf5; color: #047857; font-size: 10.5px !important;">
                      AI {{ $app->ai_match_score }}%
                    </span>
                  @endif
                </div>
              </td>

              <td class="py-3">
                <a href="{{ route('JobDetail_employer', $app->job_id) }}" class="fw-medium text-dark text-decoration-none d-block" style="max-width: 200px;">
                  {{ strip_tags($app->job->title ?? 'Vị trí tuyển dụng') }}
                </a>
                @if (!empty($app->interview_contact))
                  <small class="text-muted d-block">HR: {{ $app->interview_contact }}</small>
                @endif
              </td>

              <td class="py-3">
                @if ($ivDate)
                  <div class="fw-semibold text-dark">
                    {{ $ivDate->format('H:i - d/m/Y') }}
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
                      <a href="{{ $app->interview_location }}" target="_blank" class="small fw-semibold text-decoration-none ms-1" style="color: #00b14f;">
                        Vào phòng họp &rarr;
                      </a>
                    @endif
                  @elseif (!empty($app->interview_location))
                    <span class="text-muted small"><i class="fa fa-map-marker me-1"></i>{{ Str::limit($app->interview_location, 38) }}</span>
                  @endif
                </div>
              </td>

              <td class="py-3">
                @if ($app->status == 2)
                  <span class="badge rounded-pill" style="background: #e0f2fe; color: #0284c7; border: 1px solid #bae6fd;">
                    Chờ phỏng vấn
                  </span>
                  @php $cResp = $app->candidate_response ?? 'pending'; @endphp
                  <div class="mt-1">
                    @if ($cResp === 'confirmed')
                      <span class="badge rounded-pill" style="background:#dcfce7; color:#15803d; font-size:10.5px !important;">
                        <i class="fa fa-check-circle me-1"></i>Ứng viên đã xác nhận
                      </span>
                    @elseif ($cResp === 'reschedule_requested')
                      <span class="badge rounded-pill" style="background:#fef3c7; color:#b45309; font-size:10.5px !important;"
                        title="{{ $app->candidate_response_note }}">
                        <i class="fa fa-clock-o me-1"></i>Xin đổi lịch
                      </span>
                      @if (!empty($app->candidate_response_note))
                        <div class="text-muted mt-1" style="font-size:11px; max-width:190px; line-height:1.35;">
                          "{{ Str::limit($app->candidate_response_note, 65) }}"
                        </div>
                      @endif
                    @else
                      <span class="text-muted" style="font-size:11px;">Chờ UV phản hồi</span>
                    @endif
                  </div>
                @elseif ($app->status == 3)
                  <span class="badge rounded-pill" style="background: #dcfce7; color: #15803d; border: 1px solid #86efac;">
                    <i class="fa fa-check me-1"></i>CV Đã đạt
                  </span>
                @elseif ($app->status == 4)
                  <span class="badge rounded-pill" style="background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca;">
                    Chưa phù hợp
                  </span>
                @endif
              </td>

              <td class="py-3 text-end text-nowrap">
                <div class="d-inline-flex align-items-center gap-1">
                  @if ($app->status == 2)
                    {{-- Chốt Đạt nhanh 1-click sau phỏng vấn --}}
                    <form action="{{ route('process.application', ['id' => $app->id]) }}" method="POST" class="d-inline m-0"
                      onsubmit="return confirm('Xác nhận ứng viên này ĐẠT phỏng vấn (Trúng tuyển) và gửi thông báo chúc mừng?');">
                      @csrf
                      <input type="hidden" name="id" value="{{ $app->id }}">
                      <input type="hidden" name="approval_status" value="3">
                      <button type="submit" class="btn btn-sm text-white" style="background: #00b14f;" title="Chốt ứng viên Đạt phỏng vấn">
                        <i class="fa fa-check"></i> <span>Chốt Đạt</span>
                      </button>
                    </form>

                    {{-- Chốt Không đạt nhanh --}}
                    <form action="{{ route('process.application', ['id' => $app->id]) }}" method="POST" class="d-inline m-0"
                      onsubmit="return confirm('Đánh dấu hồ sơ Chưa phù hợp sau buổi phỏng vấn?');">
                      @csrf
                      <input type="hidden" name="id" value="{{ $app->id }}">
                      <input type="hidden" name="approval_status" value="4">
                      <button type="submit" class="btn btn-sm btn-light border text-danger" title="Không đạt">
                        <i class="fa fa-times"></i>
                      </button>
                    </form>
                  @endif

                  <button type="button" class="btn btn-sm btn-light border"
                    data-bs-toggle="modal" data-bs-target="#ivEditModal{{ $app->id }}" title="Đổi lịch hẹn hoặc cập nhật kết quả">
                    <i class="fa fa-sliders"></i> <span>{{ $app->status == 2 ? 'Đổi lịch' : 'Cập nhật' }}</span>
                  </button>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="mt-4 d-flex justify-content-center">
      {{ $interviews->links() }}
    </div>

    {{-- Modals chỉnh sửa lịch hẹn & trạng thái --}}
    @foreach ($interviews as $app)
      <div class="modal fade" id="ivEditModal{{ $app->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
          <div class="modal-content" style="border-radius: 14px;">
            <div class="modal-header">
              <h5 class="modal-title text-dark">Cập nhật Lịch hẹn & Kết quả: {{ $app->user->fullname ?? 'Ứng viên' }}</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('process.application', ['id' => $app->id]) }}" method="POST">
              @csrf
              <input type="hidden" name="id" value="{{ $app->id }}">
              <div class="modal-body p-4">
                <div class="mb-3">
                  <label class="form-label">Trạng thái tuyển dụng</label>
                  <select class="form-select" name="approval_status" onchange="toggleIvScheduleBox({{ $app->id }}, this.value)">
                    <option value="2" {{ $app->status == 2 ? 'selected' : '' }}>Mời phỏng vấn / Cập nhật lại lịch hẹn</option>
                    <option value="3" {{ $app->status == 3 ? 'selected' : '' }}>Chúc mừng Đạt phỏng vấn (Trúng tuyển)</option>
                    <option value="4" {{ $app->status == 4 ? 'selected' : '' }}>Chưa phù hợp / Từ chối</option>
                  </select>
                </div>

                <div id="ivScheduleFields{{ $app->id }}" class="p-3 rounded-3 mb-3 border"
                  style="background: #f8fafc; {{ $app->status != 2 ? 'display:none;' : '' }}">
                  <div class="row g-3">
                    <div class="col-md-6">
                      <label class="form-label">Ngày & Giờ phỏng vấn</label>
                      <input type="datetime-local" name="interview_date" class="form-control"
                        value="{{ !empty($app->interview_date) ? \Carbon\Carbon::parse($app->interview_date)->format('Y-m-d\TH:i') : '' }}">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label">Hình thức phỏng vấn</label>
                      <select name="interview_type" class="form-select">
                        <option value="online" {{ $app->interview_type === 'online' ? 'selected' : '' }}>Online (Google Meet / Zoom)</option>
                        <option value="offline" {{ $app->interview_type !== 'online' ? 'selected' : '' }}>Trực tiếp tại văn phòng</option>
                      </select>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label">Đường dẫn phòng họp hoặc Địa điểm</label>
                      <input type="text" name="interview_location" class="form-control"
                        value="{{ $app->interview_location }}" placeholder="https://meet.google.com/... hoặc địa chỉ">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label">Người liên hệ (HR)</label>
                      <input type="text" name="interview_contact" class="form-control"
                        value="{{ $app->interview_contact ?? (Auth::user()->fullname . ' - ' . (Auth::user()->mobile ?? '')) }}">
                    </div>
                    <div class="col-12">
                      <label class="form-label">Ghi chú dặn dò ứng viên</label>
                      <textarea name="interview_notes" rows="2" class="form-control">{{ $app->interview_notes }}</textarea>
                    </div>
                  </div>
                </div>

                <div>
                  <label class="form-label">Lời nhắn gửi tới ứng viên (Tùy chọn)</label>
                  <textarea name="message" rows="2" class="form-control" placeholder="Để trống nếu muốn dùng thông báo mặc định của hệ thống..."></textarea>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Đóng</button>
                <button type="submit" class="btn text-white" style="background: #00b14f;">Lưu & Thông báo cho ứng viên</button>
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
  function toggleIvScheduleBox(id, val) {
    var el = document.getElementById('ivScheduleFields' + id);
    if (el) el.style.display = (val === '2') ? 'block' : 'none';
  }
</script>
@endsection
