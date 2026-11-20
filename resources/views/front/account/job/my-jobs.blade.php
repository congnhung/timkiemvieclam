@extends('front.layouts.employer')

@section('page_title', 'Quản lý Chiến dịch Tin tuyển dụng')

@section('main')
<div class="tw-saas-card">
  {{-- Header Row --}}
  <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
    <div>
      <h5 class="fw-bold text-dark mb-1">Danh sách Chiến dịch Tuyển dụng</h5>
      <p class="text-muted small mb-0">Theo dõi trạng thái hiển thị, gia hạn thời gian nhận hồ sơ và duyệt ứng viên theo từng chiến dịch.</p>
    </div>
    <div class="d-flex gap-2">
      <form action="{{ route('account.myJobs') }}" method="GET" class="d-flex gap-2">
        <input type="hidden" name="status" value="{{ $statusFilter ?? 'all' }}">
        <input value="{{ Request::get('keyword') }}" type="text" name="keyword" id="keyword"
          placeholder="Tìm theo tiêu đề tin..." class="form-control form-control-sm" style="min-width: 210px;">
        <button type="submit" class="btn btn-sm text-white px-3 fw-semibold" style="background: #00b14f;">Tìm</button>
      </form>
    </div>
  </div>

  {{-- Status Filter Tabs (Chuẩn TopCV Smart Recruitment) --}}
  @php $curTab = $statusFilter ?? 'all'; @endphp
  <div class="tw-status-tabs">
    <a href="{{ route('account.myJobs', ['status' => 'all', 'keyword' => Request::get('keyword')]) }}"
      class="tw-status-tab {{ $curTab === 'all' ? 'active' : '' }}">
      Tất cả tin <span class="badge rounded-pill bg-secondary-subtle text-dark">{{ $tabCounts['all'] ?? 0 }}</span>
    </a>
    <a href="{{ route('account.myJobs', ['status' => 'active', 'keyword' => Request::get('keyword')]) }}"
      class="tw-status-tab {{ $curTab === 'active' ? 'active' : '' }}">
      Đang hiển thị <span class="badge rounded-pill bg-success-subtle text-success">{{ $tabCounts['active'] ?? 0 }}</span>
    </a>
    <a href="{{ route('account.myJobs', ['status' => 'pending', 'keyword' => Request::get('keyword')]) }}"
      class="tw-status-tab {{ $curTab === 'pending' ? 'active' : '' }}">
      Chờ Admin duyệt <span class="badge rounded-pill bg-warning-subtle text-warning">{{ $tabCounts['pending'] ?? 0 }}</span>
    </a>
    <a href="{{ route('account.myJobs', ['status' => 'closed', 'keyword' => Request::get('keyword')]) }}"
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
                <a href="{{ route('JobDetail_employer', $job->id) }}" class="fw-bold text-dark text-decoration-none d-block mb-0.5" style="font-size: 14.5px;">
                  {{ strip_tags($job->title) }}
                </a>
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
                    @if ($job->status != 0)
                      <li>
                        <button type="button" class="dropdown-item py-1.5 {{ $job->status == 1 ? 'text-warning' : 'text-primary' }}" onclick="submitJobAction('toggle-job-form-{{ $job->id }}')">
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
