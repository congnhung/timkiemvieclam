@extends('front.layouts.employer')

@section('page_title', 'Quản lý Chiến dịch Tin tuyển dụng')

@section('main')
<div class="tw-saas-card">
  {{-- Header Row --}}
  <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
    <div>
      <h5 class="fw-bold text-dark mb-1">Danh sách Chiến dịch Tuyển dụng</h5>
      <p class="text-muted small mb-0">Quản lý chiến dịch theo Phòng ban / Bộ phận, Ngành nghề và duyệt CV ứng viên riêng cho từng vị trí.</p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
      @if (!empty($activePlan))
        <a href="{{ route('employer.billing') }}" class="btn btn-sm btn-light border text-dark text-decoration-none">
          <i class="fa fa-diamond text-success me-1"></i>
          <strong>{{ $activePlan['name'] }}</strong>
          <span class="text-muted">({{ $activePlan['used_jobs'] }}/{{ $activePlan['job_limit'] > 0 ? $activePlan['job_limit'] : '∞' }} tin)</span>
        </a>
      @endif
      <a href="{{ route('account.createJob') }}" class="btn btn-sm text-white px-3 fw-semibold" style="background: #00b14f;">
        <i class="fa fa-plus me-1"></i> Đăng tin mới
      </a>
    </div>
  </div>

  {{-- Multi-Department & Career Filter Bar --}}
  <form action="{{ route('account.myJobs') }}" method="GET" class="row g-2 mb-3 p-3 rounded-3 border" style="background: #f8fafc;">
    <input type="hidden" name="status" value="{{ $statusFilter ?? 'all' }}">
    <div class="col-md-3">
      <select name="department" class="form-select form-select-sm" onchange="this.form.submit()">
        <option value="">-- Tất cả Phòng ban / Bộ phận --</option>
        @foreach (($departments ?? collect()) as $deptName => $deptCount)
          <option value="{{ $deptName }}" {{ Request::get('department') === $deptName ? 'selected' : '' }}>
            {{ $deptName }} ({{ $deptCount }} tin)
          </option>
        @endforeach
      </select>
    </div>
    <div class="col-md-3">
      <select name="career_id" class="form-select form-select-sm" onchange="this.form.submit()">
        <option value="">-- Tất cả Ngành nghề --</option>
        @foreach (($employerCareers ?? collect()) as $cItem)
          <option value="{{ $cItem['id'] }}" {{ (string) Request::get('career_id') === (string) $cItem['id'] ? 'selected' : '' }}>
            {{ $cItem['name'] }} ({{ $cItem['count'] }} tin)
          </option>
        @endforeach
      </select>
    </div>
    <div class="col-md-4">
      <input value="{{ Request::get('keyword') }}" type="text" name="keyword" id="keyword"
        placeholder="Tìm theo tiêu đề tin tuyển dụng..." class="form-control form-control-sm">
    </div>
    <div class="col-md-2 d-flex gap-1">
      <button type="submit" class="btn btn-sm text-white fw-semibold flex-grow-1" style="background: #00b14f;">
        <i class="fa fa-filter me-1"></i> Lọc
      </button>
      @if (Request::filled('department') || Request::filled('career_id') || Request::filled('keyword'))
        <a href="{{ route('account.myJobs', ['status' => $statusFilter ?? 'all']) }}" class="btn btn-sm btn-outline-secondary" title="Xóa bộ lọc">
          <i class="fa fa-refresh"></i>
        </a>
      @endif
    </div>
  </form>

  {{-- Status Filter Tabs --}}
  @php $curTab = $statusFilter ?? 'all'; @endphp
  <div class="tw-status-tabs">
    <a href="{{ route('account.myJobs', array_merge(request()->query(), ['status' => 'all', 'page' => 1])) }}"
      class="tw-status-tab {{ $curTab === 'all' ? 'active' : '' }}">
      Tất cả tin <span class="badge rounded-pill bg-secondary-subtle text-dark">{{ $tabCounts['all'] ?? 0 }}</span>
    </a>
    <a href="{{ route('account.myJobs', array_merge(request()->query(), ['status' => 'active', 'page' => 1])) }}"
      class="tw-status-tab {{ $curTab === 'active' ? 'active' : '' }}">
      Đang hiển thị <span class="badge rounded-pill bg-success-subtle text-success">{{ $tabCounts['active'] ?? 0 }}</span>
    </a>
    <a href="{{ route('account.myJobs', array_merge(request()->query(), ['status' => 'pending', 'page' => 1])) }}"
      class="tw-status-tab {{ $curTab === 'pending' ? 'active' : '' }}">
      Chờ Admin duyệt <span class="badge rounded-pill bg-warning-subtle text-warning">{{ $tabCounts['pending'] ?? 0 }}</span>
    </a>
    <a href="{{ route('account.myJobs', array_merge(request()->query(), ['status' => 'closed', 'page' => 1])) }}"
      class="tw-status-tab {{ $curTab === 'closed' ? 'active' : '' }}">
      Tạm dừng / Hết hạn <span class="badge rounded-pill bg-danger-subtle text-danger">{{ $tabCounts['closed'] ?? 0 }}</span>
    </a>
  </div>

  {{-- Campaigns Table --}}
  <div class="table-responsive">
    <table class="table align-middle table-hover mb-0" style="font-size: 13.5px;">
      <thead class="table-light">
        <tr>
          <th class="py-3">Chiến dịch / Vị trí tuyển dụng</th>
          <th class="py-3">Thời hạn</th>
          <th class="py-3 text-center">Hồ sơ ứng tuyển</th>
          <th class="py-3">Trạng thái</th>
          <th class="py-3 text-end">Thao tác</th>
        </tr>
      </thead>
      <tbody>
        @if ($jobs->isNotEmpty())
          @foreach ($jobs as $job)
            @php
              $totalApps = $job->applications->count();
              $newApps = $job->applications->whereNull('viewed_at')->count();
              $isPastExp = !empty($job->expiration_date) && \Carbon\Carbon::parse($job->expiration_date)->endOfDay()->isPast();
            @endphp
            <tr>
              <td class="py-3">
                <a href="{{ route('JobDetail_employer', $job->id) }}" class="fw-bold text-dark text-decoration-none d-block mb-1" style="font-size: 14.5px;">
                  {{ strip_tags($job->title) }}
                </a>
                <div class="d-flex flex-wrap align-items-center gap-1 mb-1">
                  @if (!empty($job->department))
                    <a href="{{ route('employer.candidates', ['department' => $job->department]) }}"
                      class="badge rounded-pill text-decoration-none"
                      style="background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; font-size: 11px; font-weight: 600;"
                      title="Lọc toàn bộ CV của {{ $job->department }} trên ATS">
                      <i class="fa fa-sitemap me-1"></i>{{ $job->department }}
                    </a>
                  @endif
                  @if (!empty($job->career))
                    <a href="{{ route('employer.candidates', ['career_id' => $job->career_id]) }}"
                      class="badge rounded-pill text-decoration-none"
                      style="background: #f8fafc; color: #475569; border: 1px solid #e2e8f0; font-size: 11px; font-weight: 500;"
                      title="Lọc toàn bộ CV ngành {{ $job->career->name }} trên ATS">
                      <i class="fa fa-tag me-1"></i>{{ $job->career->name }}
                    </a>
                  @endif
                </div>
                <div class="text-muted small">
                  <span class="fw-medium text-success">{{ $job->salary ?: 'Thỏa thuận' }}</span>
                  · {{ $job->jobType->name ?? 'Toàn thời gian' }}
                  · {{ $job->province ?? 'Toàn quốc' }}
                </div>
              </td>
              <td class="py-3">
                <div class="text-dark">Đăng: {{ \Carbon\Carbon::parse($job->created_at)->format('d/m/Y') }}</div>
                @if (!empty($job->expiration_date))
                  <small class="{{ $isPastExp ? 'text-danger fw-semibold' : 'text-muted' }}">
                    Hạn nộp: {{ \Carbon\Carbon::parse($job->expiration_date)->format('d/m/Y') }}
                  </small>
                @else
                  <small class="text-muted">Tuyển liên tục</small>
                @endif
              </td>
              <td class="py-3 text-center">
                <a href="{{ route('JobDetail_employer', $job->id) }}" class="text-decoration-none d-inline-flex align-items-center gap-1.5">
                  <span class="badge rounded-pill px-2.5 py-1 {{ $totalApps > 0 ? 'bg-success text-white' : 'bg-light text-dark border' }}" style="font-size: 12px;">
                    {{ $totalApps }} CV
                  </span>
                  @if ($newApps > 0)
                    <span class="badge rounded-pill bg-danger" style="font-size: 10.5px;">{{ $newApps }} mới</span>
                  @endif
                </a>
                <div class="text-muted" style="font-size: 11.5px; margin-top: 2px;">Chỉ tiêu: {{ $job->vacancy }} người</div>
              </td>
              <td class="py-3">
                @if ($job->status == 1 && !$isPastExp)
                  <span class="badge rounded-pill px-2.5 py-1" style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0;">Đang hiển thị</span>
                @elseif ($job->status == 0)
                  <span class="badge rounded-pill px-2.5 py-1" style="background: #fffbeb; color: #b45309; border: 1px solid #fde68a;">Chờ Admin duyệt</span>
                @elseif ($job->status == 3)
                  <span class="badge rounded-pill px-2.5 py-1" style="background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd;">Đủ chỉ tiêu</span>
                @else
                  <span class="badge rounded-pill px-2.5 py-1" style="background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca;">Tạm dừng / Hết hạn</span>
                @endif
              </td>
              <td class="py-3 text-end text-nowrap">
                <a href="{{ route('JobDetail_employer', $job->id) }}" class="btn btn-sm btn-outline-success fw-semibold me-1" style="font-size: 12px;">
                  Duyệt CV
                </a>
                <div class="dropdown d-inline-block">
                  <button class="btn btn-sm btn-light border" style="font-size: 12px;" data-bs-toggle="dropdown">
                    Thao tác <i class="fa fa-caret-down ms-1"></i>
                  </button>
                  <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="font-size: 13px; border-radius: 10px;">
                    <li>
                      <a class="dropdown-item py-1.5" href="{{ route('jobDetail', $job->id) }}" target="_blank">
                        <i class="fa fa-external-link me-2 text-muted"></i>Xem tin ngoài web
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item py-1.5" href="{{ route('account.editJob', $job->id) }}">
                        <i class="fa fa-pencil me-2 text-muted"></i>Chỉnh sửa nội dung
                      </a>
                    </li>
                    <li>
                      <button type="button" class="dropdown-item py-1.5 text-success fw-medium" onclick="submitJobAction('extend-job-form-{{ $job->id }}')">
                        <i class="fa fa-calendar-plus-o me-2"></i>Gia hạn thêm 15 ngày
                      </button>
                    </li>
                    @if (!empty($activePlan['allow_featured']))
                      <li>
                        <button type="button" class="dropdown-item py-1.5 fw-medium" style="color: #d97706;" onclick="submitJobAction('push-top-form-{{ $job->id }}')">
                          <i class="fa fa-rocket me-2"></i>Đẩy Top & Tin Nổi bật
                        </button>
                      </li>
                    @else
                      <li>
                        <a class="dropdown-item py-1.5 text-muted" href="{{ route('employer.billing') }}">
                          <i class="fa fa-lock me-2"></i>Đẩy Top (Gói Pro/VIP)
                        </a>
                      </li>
                    @endif
                    @if ($job->status != 0)
                      <li>
                        <button type="button" class="dropdown-item py-1.5" style="color: {{ $job->status == 1 ? '#b45309' : '#0284c7' }};" onclick="submitJobAction('toggle-job-form-{{ $job->id }}')">
                          <i class="fa {{ $job->status == 1 ? 'fa-pause' : 'fa-play' }} me-2"></i>{{ $job->status == 1 ? 'Tạm dừng nhận hồ sơ' : 'Mở lại nhận hồ sơ' }}
                        </button>
                      </li>
                    @endif
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                      <button type="button" class="dropdown-item py-1.5 text-danger" onclick="confirmation({{ $job->id }})">
                        <i class="fa fa-trash-o me-2"></i>Xoá chiến dịch
                      </button>
                    </li>
                  </ul>
                </div>
              </td>
            </tr>
          @endforeach
        @else
          <tr>
            <td colspan="5" class="text-center py-5 text-muted">
              Chưa có chiến dịch tuyển dụng nào trong mục này.
              <div class="mt-2">
                <a href="{{ route('account.createJob') }}" class="btn btn-sm text-white fw-semibold px-3" style="background: #00b14f;">
                  + Đăng tin tuyển dụng đầu tiên
                </a>
              </div>
            </td>
          </tr>
        @endif
      </tbody>
    </table>
  </div>

  {{-- Hidden Action Forms --}}
  @if ($jobs->isNotEmpty())
    @foreach ($jobs as $job)
      <form id="remove-job-form-{{ $job->id }}" action="{{ route('account.deleteJob') }}" method="POST" class="d-none">
        @csrf
        <input type="hidden" name="id" value="{{ $job->id }}">
      </form>
      <form id="extend-job-form-{{ $job->id }}" action="{{ route('account.extendJob', $job->id) }}" method="POST" class="d-none">@csrf</form>
      <form id="push-top-form-{{ $job->id }}" action="{{ route('account.pushJobTop', $job->id) }}" method="POST" class="d-none">@csrf</form>
      <form id="toggle-job-form-{{ $job->id }}" action="{{ route('account.toggleJobStatus', $job->id) }}" method="POST" class="d-none">@csrf</form>
    @endforeach
  @endif

  <div class="mt-4 d-flex justify-content-center">
    {{ $jobs->links() }}
  </div>
</div>
@endsection

@section('customJs')
<script>
  function submitJobAction(formId) {
    var form = document.getElementById(formId);
    if (form) form.submit();
  }

  function confirmation(jobId) {
    Swal.fire({
      title: 'Xóa chiến dịch tuyển dụng?',
      text: 'Tin tuyển dụng và dữ liệu liên quan sẽ bị xóa vĩnh viễn.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#00b14f',
      cancelButtonColor: '#ef4444',
      confirmButtonText: 'Đồng ý xóa',
      cancelButtonText: 'Hủy bỏ'
    }).then(function(result) {
      if (result.isConfirmed) {
        document.getElementById('remove-job-form-' + jobId).submit();
      }
    });
  }
</script>
@endsection
