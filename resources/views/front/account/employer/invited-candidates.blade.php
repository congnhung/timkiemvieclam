@extends('front.layouts.employer')

@section('page_title', 'Quản lý CV đã mời ứng tuyển')

@section('main')
<div class="tw-saas-card">
  {{-- Top Tabbar switching between Kho CV and CV đã mời --}}
  <div class="tw-status-tabs">
    <a href="{{ route('employer.findCandidates') }}" class="tw-status-tab">
      <i class="fa fa-search"></i>
      <span>Kho CV đang bật tìm việc</span>
      <span class="badge rounded-pill bg-secondary-subtle text-dark">{{ $totalKhoCv ?? 0 }}</span>
    </a>
    <a href="{{ route('employer.invitedCandidates') }}" class="tw-status-tab active">
      <i class="fa fa-paper-plane-o"></i>
      <span>CV đã mời ứng tuyển</span>
      <span class="badge rounded-pill bg-success-subtle text-success">{{ $tabCounts['all'] ?? 0 }}</span>
    </a>
  </div>

  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
      <h5 class="mb-1 text-dark">Danh sách CV đã gửi lời mời ứng tuyển</h5>
      <p class="text-muted small mb-0">Theo dõi phản hồi của ứng viên sau khi mời: đã xem thông báo, đã nộp hồ sơ hay cần nhắn tin trao đổi thêm.</p>
    </div>
  </div>

  {{-- Filter Form --}}
  <form action="{{ route('employer.invitedCandidates') }}" method="GET" class="row g-2 mb-3 p-3 rounded-3 border" style="background: #f8fafc;">
    <input type="hidden" name="status" value="{{ $filterStatus ?? 'all' }}">
    <div class="col-md-5">
      <select name="job_id" class="form-select" onchange="this.form.submit()">
        <option value="">-- Tất cả vị trí đã mời ({{ $employerJobs->count() }} tin) --</option>
        @foreach ($employerJobs as $eJob)
          <option value="{{ $eJob->id }}" {{ Request::get('job_id') == $eJob->id ? 'selected' : '' }}>
            {{ strip_tags($eJob->title) }}
          </option>
        @endforeach
      </select>
    </div>
    <div class="col-md-5">
      <input type="text" name="keyword" value="{{ Request::get('keyword') }}" class="form-control"
        placeholder="Tìm theo tên ứng viên, email hoặc chức danh CV...">
    </div>
    <div class="col-md-2 d-grid">
      <button type="submit" class="btn text-white" style="background: #00b14f; height: 40px;">
        <i class="fa fa-filter"></i> <span>Lọc danh sách</span>
      </button>
    </div>
  </form>

  {{-- Response Status Sub-tabs --}}
  @php $curSt = $filterStatus ?? 'all'; @endphp
  <div class="d-flex flex-wrap gap-2 mb-3">
    <a href="{{ route('employer.invitedCandidates', array_merge(request()->query(), ['status' => 'all'])) }}"
      class="btn btn-sm {{ $curSt === 'all' ? 'btn-dark' : 'btn-light border' }}">
      Tất cả ({{ $tabCounts['all'] ?? 0 }})
    </a>
    <a href="{{ route('employer.invitedCandidates', array_merge(request()->query(), ['status' => 'sent'])) }}"
      class="btn btn-sm {{ $curSt === 'sent' ? 'btn-warning text-dark' : 'btn-light border' }}">
      Chờ ứng viên xem ({{ $tabCounts['sent'] ?? 0 }})
    </a>
    <a href="{{ route('employer.invitedCandidates', array_merge(request()->query(), ['status' => 'seen'])) }}"
      class="btn btn-sm {{ $curSt === 'seen' ? 'btn-info text-white' : 'btn-light border' }}">
      Ứng viên đã xem ({{ $tabCounts['seen'] ?? 0 }})
    </a>
    <a href="{{ route('employer.invitedCandidates', array_merge(request()->query(), ['status' => 'applied'])) }}"
      class="btn btn-sm {{ $curSt === 'applied' ? 'btn-success text-white' : 'btn-light border' }}">
      Đã nộp hồ sơ ({{ $tabCounts['applied'] ?? 0 }})
    </a>
  </div>

  {{-- Invitations Table --}}
  @if ($invitations->isNotEmpty())
    <div class="table-responsive">
      <table class="table align-middle table-hover mb-0">
        <thead class="table-light">
          <tr>
            <th class="py-3">Ứng viên & Hồ sơ CV</th>
            <th class="py-3">Vị trí mời ứng tuyển</th>
            <th class="py-3">Lời nhắn HR đã gửi</th>
            <th class="py-3">Trạng thái phản hồi</th>
            <th class="py-3 text-end">Thao tác</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($invitations as $inv)
            @php
              $cvObj = $inv->resume;
              $candObj = $inv->candidate;
              $candName = $cvObj->fullname ?? ($candObj->fullname ?? 'Ứng viên');
              $candTitle = $cvObj->candidate_title ?? ($cvObj->title ?? 'Ứng viên');
              $candEmail = $candObj->email ?? ($cvObj->email ?? '');
              $candAvatar = !empty($cvObj && $cvObj->avatar)
                ? $cvObj->avatar
                : (!empty($candObj && $candObj->image)
                    ? asset('assets/user/profile_picture/thumb/' . $candObj->image)
                    : asset('assets/user/images/avatar7.png'));
            @endphp
            <tr>
              <td class="py-3">
                <div class="d-flex align-items-center gap-2">
                  <img src="{{ $candAvatar }}" alt="{{ $candName }}" class="rounded-circle border flex-shrink-0"
                    style="width: 40px; height: 40px; object-fit: cover;">
                  <div>
                    <div class="fw-bold text-dark">{{ $candName }}</div>
                    <div class="small" style="color: #00b14f; font-weight: 500;">{{ $candTitle }}</div>
                    @if ($candEmail)
                      <div class="text-muted" style="font-size: 11.5px;">{{ $candEmail }}</div>
                    @endif
                  </div>
                </div>
              </td>
              <td class="py-3">
                <a href="{{ route('JobDetail_employer', $inv->job_id) }}" class="fw-semibold text-dark text-decoration-none d-block" style="max-width: 220px;">
                  {{ strip_tags($inv->job_title) }}
                </a>
                <small class="text-muted">Mời {{ \Carbon\Carbon::parse($inv->created_at)->diffForHumans() }}</small>
              </td>
              <td class="py-3" style="max-width: 260px;">
                @if (!empty($inv->hr_note))
                  <div class="text-secondary small" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;" title="{{ $inv->hr_note }}">
                    "{{ $inv->hr_note }}"
                  </div>
                @else
                  <span class="text-muted small fst-italic">Lời mời mặc định hệ thống</span>
                @endif
              </td>
              <td class="py-3">
                @if ($inv->invite_status === 'applied')
                  <span class="badge rounded-pill" style="background: #dcfce7; color: #15803d; border: 1px solid #86efac;">
                    <i class="fa fa-check-circle me-1"></i>Đã nộp CV ứng tuyển
                  </span>
                @elseif ($inv->invite_status === 'seen')
                  <span class="badge rounded-pill" style="background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd;">
                    <i class="fa fa-eye me-1"></i>Ứng viên đã xem
                  </span>
                @else
                  <span class="badge rounded-pill" style="background: #fef3c7; color: #b45309; border: 1px solid #fde68a;">
                    <i class="fa fa-clock-o me-1"></i>Đã gửi lời mời
                  </span>
                @endif
              </td>
              <td class="py-3 text-end text-nowrap">
                <div class="d-inline-flex align-items-center gap-1">
                  @if ($cvObj)
                    <a href="{{ route('cv.preview', $cvObj->id) }}" target="_blank" class="btn btn-sm btn-light border" title="Xem CV Online">
                      <i class="fa fa-eye"></i> <span>Xem CV</span>
                    </a>
                  @endif
                  @if ($inv->invite_status === 'applied')
                    <a href="{{ route('JobDetail_employer', $inv->job_id) }}" class="btn btn-sm text-white" style="background: #00b14f;" title="Duyệt hồ sơ ứng tuyển">
                      <span>Duyệt CV</span>
                    </a>
                  @endif
                  <a href="{{ route('account.messages', !empty($inv->conversation_id) ? ['conversation_id' => $inv->conversation_id] : []) }}"
                    class="btn btn-sm btn-outline-primary" title="Mở tin nhắn trao đổi">
                    <i class="fa fa-comments-o"></i> <span>Chat</span>
                  </a>
                  <form action="{{ route('employer.revokeInvitation', $inv->id) }}" method="POST" class="d-inline m-0"
                    onsubmit="return confirm('Thu hồi lời mời ứng tuyển đã gửi cho ứng viên này?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-light border text-danger" title="Thu hồi lời mời">
                      <i class="fa fa-trash-o"></i>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @else
    <div class="text-center py-5">
      <div class="mb-2 text-muted" style="font-size: 34px;"><i class="fa fa-paper-plane-o"></i></div>
      <h6 class="text-dark">Chưa có CV nào trong danh sách đã mời</h6>
      <p class="text-muted small mb-3">Hãy vào Kho CV ứng viên để tìm hồ sơ phù hợp và gửi lời mời ứng tuyển.</p>
      <a href="{{ route('employer.findCandidates') }}" class="btn text-white" style="background: #00b14f;">
        <i class="fa fa-search"></i> <span>Khám phá Kho CV ngay</span>
      </a>
    </div>
  @endif
</div>
@endsection
