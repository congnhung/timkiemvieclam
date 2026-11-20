@extends('front.layouts.employer')

@section('page_title', 'Quản lý CV Ứng tuyển Tập trung (ATS)')

@section('main')
<div class="tw-saas-card">
  {{-- Top Filter Bar --}}
  <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3 mb-3">
    <div>
      <h5 class="fw-bold text-dark mb-1">Tất cả Hồ sơ Ứng tuyển</h5>
      <p class="text-muted small mb-0">Sàng lọc hồ sơ ứng viên trên mọi chiến dịch bằng điểm tương thích AI Match và hẹn lịch phỏng vấn.</p>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
      <a href="{{ route('employer.exportAllCandidates', ['job_id' => Request::get('job_id'), 'status' => $currentStatus ?? 'all']) }}"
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

  {{-- Search & Job Filter Form --}}
  <form action="{{ route('employer.candidates') }}" method="GET" class="row g-2 mb-3 p-3 rounded-3 border" style="background: #f8fafc;">
    <input type="hidden" name="status" value="{{ $currentStatus ?? 'all' }}">
    <input type="hidden" name="sort" value="{{ $sort ?? 'latest' }}">
    <div class="col-md-5">
      <select name="job_id" class="form-select form-select-sm" onchange="this.form.submit()">
        <option value="">-- Tất cả vị trí tuyển dụng ({{ $employerJobs->count() }} tin) --</option>
        @foreach ($employerJobs as $eJob)
          <option value="{{ $eJob->id }}" {{ Request::get('job_id') == $eJob->id ? 'selected' : '' }}>
            {{ strip_tags($eJob->title) }}
          </option>
        @endforeach
      </select>
    </div>
    <div class="col-md-5">
      <input type="text" name="keyword" value="{{ Request::get('keyword') }}" class="form-control form-control-sm"
        placeholder="Tìm theo tên ứng viên, email hoặc số điện thoại...">
    </div>
    <div class="col-md-2 d-grid">
      <button type="submit" class="btn btn-sm text-white fw-semibold" style="background: #00b14f;">
        <i class="fa fa-filter me-1"></i> Lọc hồ sơ
      </button>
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
      <table class="table align-middle table-hover mb-0" style="font-size: 13.5px;">
        <thead class="table-light">
          <tr>
            <th class="py-3">Ứng viên</th>
            <th class="py-3">Vị trí ứng tuyển</th>
            <th class="py-3 text-center">AI Match</th>
            <th class="py-3">Hồ sơ CV</th>
            <th class="py-3">Trạng thái</th>
            <th class="py-3 text-end">Thao tác</th>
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
              <td class="py-3">
                <div class="fw-bold text-dark">{{ $app->user->fullname ?? 'Ứng viên' }}</div>
                <div class="text-muted small">{{ $app->user->email ?? '' }} · {{ $app->user->mobile ?? 'Chưa có SĐT' }}</div>
                @if (!empty($app->cover_letter))
                  <button type="button" class="btn btn-sm p-0 mt-0.5 text-decoration-none fw-semibold" style="font-size: 11.5px; color: #0284c7;"
                    data-bs-toggle="modal" data-bs-target="#atsCoverModal{{ $app->id }}">
                    <i class="fa fa-envelope-open-o me-1"></i>Đọc thư giới thiệu
                  </button>
                @endif
              </td>
              <td class="py-3">
                <a href="{{ route('JobDetail_employer', $app->job_id) }}" class="fw-medium text-dark text-decoration-none d-block text-truncate" style="max-width: 220px;">
                  {{ strip_tags($app->job->title ?? 'Công việc') }}
                </a>
                <small class="text-muted">Nộp: {{ \Carbon\Carbon::parse($app->applied_date ?? $app->created_at)->format('d/m/Y') }}</small>
                @if ($app->viewed_at)
                  <span class="text-success small ms-1"><i class="fa fa-eye"></i> Đã xem</span>
                @else
                  <span class="badge bg-danger-subtle text-danger ms-1" style="font-size: 10px;">Mới</span>
                @endif
              </td>
              <td class="py-3 text-center">
                @if ($score)
                  <button type="button" class="btn btn-sm fw-bold rounded-pill px-2.5 py-1"
                    style="background: {{ $scoreBg }}; color: {{ $scoreColor }}; font-size: 12px;"
                    data-bs-toggle="modal" data-bs-target="#atsAiModal{{ $app->id }}">
                    ✨ {{ $score }}%
                  </button>
                @else
                  <span class="text-muted small">-</span>
                @endif
              </td>
              <td class="py-3">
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
                  <a href="{{ route('cv.preview', $previewResumeId) }}" target="_blank" class="btn btn-sm btn-outline-success py-1 px-2.5" style="font-size: 12px;">
                    <i class="fa fa-id-card-o me-1"></i>CV Online
                  </a>
                @elseif (!empty($app->cv_path) && !str_starts_with($app->cv_path, 'online:'))
                  <a href="{{ route('view-cv', $app->cv_path) }}" target="_blank" class="btn btn-sm btn-outline-primary py-1 px-2.5" style="font-size: 12px;">
                    <i class="fa fa-file-pdf-o me-1"></i>Xem CV
                  </a>
                @else
                  <span class="badge bg-light text-muted border py-1 px-2" style="font-size: 11px;">Chưa có CV</span>
                @endif
              </td>
              <td class="py-3">
                @if ($app->status == 1)
                  <span class="badge rounded-pill" style="background: #f1f5f9; color: #334155;">Đã tiếp nhận</span>
                @elseif ($app->status == 2)
                  <span class="badge rounded-pill" style="background: #e0f2fe; color: #0284c7;">Mời phỏng vấn</span>
                @elseif ($app->status == 3)
                  <span class="badge rounded-pill" style="background: #dcfce7; color: #15803d;">Trúng tuyển</span>
                @elseif ($app->status == 4)
                  <span class="badge rounded-pill" style="background: #fee2e2; color: #b91c1c;">Chưa phù hợp</span>
                @else
                  <span class="badge rounded-pill" style="background: #fef3c7; color: #b45309;">Chờ duyệt</span>
                @endif
              </td>
              <td class="py-3 text-end text-nowrap">
                <button type="button" class="btn btn-sm text-white fw-semibold px-3 py-1" style="background: #00b14f; font-size: 12px;"
                  data-bs-toggle="modal" data-bs-target="#atsProcessModal{{ $app->id }}">
                  Xử lý & Hẹn lịch
                </button>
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
        <div class="modal fade" id="atsAiModal{{ $app->id }}" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 14px;">
              <div class="modal-header">
                <h5 class="modal-title fw-bold fs-6">✨ Phân tích AI Match ({{ $app->ai_match_score }}%) — {{ $app->user->fullname ?? '' }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body" style="font-size: 13px;">
                <p class="fst-italic text-secondary mb-3">"{{ $app->ai_match_data['summary'] ?? '' }}"</p>
                @if (!empty($app->ai_match_data['strengths']))
                  <div class="fw-bold text-success mb-1">Điểm mạnh nổi bật:</div>
                  <ul class="ps-3 mb-3">
                    @foreach ($app->ai_match_data['strengths'] as $sItem)
                      <li>{{ $sItem }}</li>
                    @endforeach
                  </ul>
                @endif
                @if (!empty($app->ai_match_data['missing_skills']))
                  <div class="fw-bold text-warning mb-1">Điểm cần lưu ý thêm:</div>
                  <ul class="ps-3 mb-0">
                    @foreach ($app->ai_match_data['missing_skills'] as $mItem)
                      <li>{{ $mItem }}</li>
                    @endforeach
                  </ul>
                @endif
              </div>
            </div>
          </div>
        </div>
      @endif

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
                  <div class="fw-bold text-success mb-2">Thông tin Lịch hẹn Phỏng vấn</div>
                  <div class="row g-3">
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

                <div>
                  <label class="form-label fw-semibold">Lời nhắn thông báo tới ứng viên</label>
                  <textarea name="message" rows="2" class="form-control" placeholder="Hệ thống sẽ gửi thông báo trực tiếp tới tài khoản ứng viên..."></textarea>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Đóng</button>
                <button type="submit" class="btn text-white fw-semibold px-4" style="background: #00b14f;">Lưu & Gửi thông báo</button>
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
  function toggleAtsInterview(appId, statusVal) {
    var box = document.getElementById('atsIvBox' + appId);
    if (box) {
      box.style.display = (statusVal === '2') ? 'block' : 'none';
    }
  }
</script>
@endsection
