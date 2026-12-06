@extends('front.layouts.employer')

@section('page_title', 'Thông báo Tuyển dụng')

@section('main')
<div class="tw-saas-card">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 pb-3 border-bottom">
    <div>
      <h5 class="fw-bold text-dark mb-1">Trung tâm Thông báo Nhà Tuyển Dụng</h5>
      <p class="text-muted small mb-0">Cập nhật tức thì khi có ứng viên mới nộp hồ sơ hoặc chiến dịch sắp hết hạn.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
      @if ($notifications_employer->count())
        <form action="{{ route('account.notifications.markAllRead') }}" method="POST" class="d-inline m-0">
          @csrf
          <button type="submit" class="btn btn-sm btn-light border fw-semibold">
            <i class="fa fa-check-square-o text-success me-1"></i> Đánh dấu đã đọc tất cả
          </button>
        </form>
        <form action="{{ route('account.notifications.clearAll') }}" method="POST" class="d-inline m-0"
          onsubmit="return confirm('Bạn có chắc chắn muốn xóa TẤT CẢ thông báo tuyển dụng?');">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold">
            <i class="fa fa-trash-o me-1"></i> Xóa tất cả
          </button>
        </form>
      @endif
      <a href="{{ route('employer.candidates') }}" class="btn btn-sm btn-outline-success fw-semibold">
        Quản lý tất cả CV &rarr;
      </a>
    </div>
  </div>

  @if ($notifications_employer->count())
    <div class="d-flex flex-column gap-2.5">
      @foreach ($notifications_employer as $notification)
        @php
          $candImg = !empty($notification->users && $notification->users->image)
            ? asset('assets/user/profile_picture/thumb/' . $notification->users->image)
            : asset('assets/user/images/avatar7.png');
          $isApplied = ($notification->type === 'applied');
          $isCanceled = ($notification->type === 'canceled');
          $borderColor = in_array($notification->type, ['applied', 'interview_confirmed', 'offer_accepted'], true)
            ? '#00b14f'
            : (in_array($notification->type, ['canceled', 'offer_declined'], true) ? '#ef4444' : '#f59e0b');
        @endphp

        <div class="p-3 rounded-3 border d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3"
          style="background: #ffffff; border-left: 4px solid {{ $borderColor }} !important;">
          <div class="d-flex align-items-start gap-3">
            <img src="{{ $candImg }}" alt="avatar" class="rounded-circle border flex-shrink-0"
              style="width: 46px; height: 46px; object-fit: cover;">
            <div style="font-size: 13.5px;">
              @if ($isApplied)
                <div class="text-dark mb-0.5">
                  Ứng viên <strong>{{ $notification->users->fullname ?? 'Ứng viên' }}</strong> vừa nộp hồ sơ vào vị trí
                  @if ($notification->job_notification_id)
                    <a href="{{ route('JobDetail_employer', $notification->job_notification_id) }}" class="fw-bold text-decoration-none" style="color: #00b14f;">
                      {{ strip_tags($notification->jobs->title ?? 'Tin tuyển dụng') }}
                    </a>
                  @else
                    <strong>{{ strip_tags($notification->jobs->title ?? 'Tin tuyển dụng') }}</strong>
                  @endif
                </div>
              @elseif ($isCanceled)
                <div class="text-dark mb-0.5">
                  Ứng viên <strong>{{ $notification->users->fullname ?? 'Ứng viên' }}</strong> đã rút đơn ứng tuyển khỏi vị trí
                  <strong>{{ strip_tags($notification->jobs->title ?? 'Tin tuyển dụng') }}</strong>.
                </div>
              @elseif ($notification->type === 'interview_confirmed')
                <div class="text-dark mb-0.5">
                  Ứng viên <strong>{{ $notification->users->fullname ?? 'Ứng viên' }}</strong> đã
                  <span class="badge bg-success">Xác nhận tham gia phỏng vấn</span> vị trí
                  <strong>{{ strip_tags($notification->jobs->title ?? 'Tin tuyển dụng') }}</strong>.
                </div>
              @elseif ($notification->type === 'interview_reschedule')
                <div class="text-dark mb-0.5">
                  Ứng viên <strong>{{ $notification->users->fullname ?? 'Ứng viên' }}</strong> đã gửi
                  <span class="badge bg-warning text-dark">Yêu cầu đổi lịch phỏng vấn</span> vị trí
                  <strong>{{ strip_tags($notification->jobs->title ?? 'Tin tuyển dụng') }}</strong>.
                  <a href="{{ route('employer.interviews') }}" class="fw-semibold text-decoration-none ms-1" style="color:#00b14f;">Xem lịch hẹn &rarr;</a>
                </div>
              @elseif ($notification->type === 'offer_accepted')
                <div class="text-dark mb-0.5">
                  Ứng viên <strong>{{ $notification->users->fullname ?? 'Ứng viên' }}</strong> đã
                  <span class="badge bg-success">Xác nhận nhận việc (Offer)</span> cho vị trí
                  <strong>{{ strip_tags($notification->jobs->title ?? 'Tin tuyển dụng') }}</strong>.
                  <a href="{{ route('employer.interviews') }}" class="fw-semibold text-decoration-none ms-1" style="color:#00b14f;">Xem chi tiết &rarr;</a>
                </div>
              @elseif ($notification->type === 'offer_declined')
                <div class="text-dark mb-0.5">
                  Ứng viên <strong>{{ $notification->users->fullname ?? 'Ứng viên' }}</strong> đã
                  <span class="badge bg-danger">Từ chối Thư mời nhận việc (Offer)</span> cho vị trí
                  <strong>{{ strip_tags($notification->jobs->title ?? 'Tin tuyển dụng') }}</strong>.
                  <a href="{{ route('employer.interviews') }}" class="fw-semibold text-decoration-none ms-1" style="color:#00b14f;">Xem lý do &rarr;</a>
                </div>
              @elseif ($notification->type === 'job_near_expiration')
                <div class="text-dark mb-0.5">
                  Chiến dịch <strong>{{ strip_tags($notification->jobs->title ?? 'Tin tuyển dụng') }}</strong> sẽ hết hạn nhận hồ sơ trong <span class="text-danger fw-bold">3 ngày tới</span>.
                </div>
              @else
                <div class="text-dark mb-0.5">Thông báo mới từ hệ thống TopWork.</div>
              @endif
              <small class="text-muted">{{ \Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}</small>
            </div>
          </div>

          <div class="d-flex align-items-center gap-2 flex-shrink-0">
            @if ($notification->job_notification_id)
              <a href="{{ route('JobDetail_employer', $notification->job_notification_id) }}" class="btn btn-sm text-white fw-semibold px-3" style="background: #00b14f; font-size: 12px;">
                Xem hồ sơ
              </a>
            @endif
            <form action="{{ route('notifications.destroyEmployer', $notification->id) }}" method="POST" class="m-0">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-sm btn-light border text-danger" style="font-size: 12px;" title="Xóa thông báo">
                <i class="fa fa-trash-o"></i>
              </button>
            </form>
          </div>
        </div>
      @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-center">
      {{ $notifications_employer->links() }}
    </div>
  @else
    <div class="text-center py-5">
      <div class="mb-2 text-muted" style="font-size: 36px;"><i class="fa fa-bell-o"></i></div>
      <h6 class="fw-bold text-dark">Chưa có thông báo mới</h6>
      <p class="text-muted small mb-0">Khi có ứng viên nộp CV vào chiến dịch của bạn, hệ thống sẽ báo ngay tại đây.</p>
    </div>
  @endif
</div>
@endsection
