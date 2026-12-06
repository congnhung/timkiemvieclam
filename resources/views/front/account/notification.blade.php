@extends('front.layouts.app')

@section('main')
<style>
  .tw-notif-wrap,
  .tw-notif-wrap * {
    font-family: 'Lexend', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
  }
  .tw-notif-wrap i.fa {
    font-family: 'FontAwesome' !important;
  }
  .tw-notif-wrap span {
    font-size: inherit !important;
  }
  .tw-notif-item {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 16px 18px;
    position: relative;
    transition: box-shadow 0.15s ease, border-color 0.15s ease;
  }
  .tw-notif-item:hover {
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
  }
  .tw-notif-logo {
    width: 46px;
    height: 46px;
    border-radius: 10px;
    object-fit: contain;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    padding: 3px;
    flex-shrink: 0;
  }
  .tw-notif-title {
    font-size: 14px !important;
    font-weight: 600 !important;
    color: #0f172a;
    line-height: 1.4;
    margin-bottom: 4px;
  }
  .tw-notif-desc {
    font-size: 13px !important;
    font-weight: 400 !important;
    color: #475569;
    line-height: 1.5;
    margin-bottom: 8px;
  }
  .tw-notif-quote {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-left: 3px solid #00b14f;
    border-radius: 8px;
    padding: 10px 12px;
    font-size: 13px !important;
    line-height: 1.55;
    color: #1e293b;
    margin-bottom: 10px;
    white-space: pre-line;
  }
  .tw-notif-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12.5px !important;
    font-weight: 500 !important;
    padding: 6px 14px;
    border-radius: 999px;
    background: #00b14f;
    color: #ffffff !important;
    border: 1px solid #00b14f;
    text-decoration: none !important;
    transition: background 0.15s ease;
  }
  .tw-notif-btn-primary:hover {
    background: #009643;
    border-color: #009643;
  }
  .tw-notif-btn-outline {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12.5px !important;
    font-weight: 500 !important;
    padding: 6px 14px;
    border-radius: 999px;
    background: #ffffff;
    color: #0f172a !important;
    border: 1px solid #cbd5e1;
    text-decoration: none !important;
    transition: all 0.15s ease;
  }
  .tw-notif-btn-outline:hover {
    background: #f1f5f9;
    border-color: #94a3b8;
    color: #00b14f !important;
  }
  .tw-notif-del-btn {
    background: transparent;
    border: 1px solid #e2e8f0;
    color: #94a3b8;
    font-size: 12px !important;
    font-weight: 500 !important;
    padding: 4px 10px;
    border-radius: 6px;
    transition: all 0.15s ease;
  }
  .tw-notif-del-btn:hover {
    background: #fef2f2;
    border-color: #fecaca;
    color: #dc2626;
  }
</style>

<section class="tw-section tw-section-alt tw-notif-wrap" style="padding-top: var(--sp-6);">
  <div class="container">
    <nav aria-label="breadcrumb" class="mb-4">
      <ol class="breadcrumb mb-0" style="font-size: 13px;">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Trang chủ</a></li>
        <li class="breadcrumb-item active text-dark fw-medium" aria-current="page">Thông báo của tôi</li>
      </ol>
    </nav>

    <div class="row g-4">
      <div class="col-lg-3">
        @include('front.account.sidebar')
      </div>

      <div class="col-lg-9">
        <div class="tw-content-card">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 pb-3 border-bottom">
            <div>
              <h3 class="mb-1 border-0 pb-0" style="font-size: 17px !important; font-weight: 700; color: #0f172a;">
                Thông báo hệ thống & Ứng tuyển
              </h3>
              <p class="text-muted mb-0" style="font-size: 12.5px !important;">
                Cập nhật lời mời từ phòng Nhân sự, lịch phỏng vấn và trạng thái xét duyệt hồ sơ của bạn.
              </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
              @if ($mergedNotifications->count())
                <form action="{{ route('account.notifications.markAllRead') }}" method="POST" class="d-inline m-0">
                  @csrf
                  <button type="submit" class="tw-notif-btn-outline" style="cursor:pointer;">
                    <i class="fa fa-check-square-o text-success"></i> Đánh dấu đã đọc tất cả
                  </button>
                </form>
                <form action="{{ route('account.notifications.clearAll') }}" method="POST" class="d-inline m-0"
                  onsubmit="return confirm('Bạn có chắc chắn muốn xóa TẤT CẢ thông báo của mình?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="tw-notif-btn-outline" style="cursor:pointer; color: #dc2626 !important; border-color: #fecaca; background: #fef2f2;">
                    <i class="fa fa-trash-o"></i> Xóa tất cả
                  </button>
                </form>
              @endif
              <a href="{{ route('account.myJobApplication') }}" class="tw-notif-btn-outline">
                Việc làm đã ứng tuyển &rarr;
              </a>
            </div>
          </div>

          @if ($mergedNotifications->count())
            <div class="d-flex flex-column gap-3">
              @foreach ($mergedNotifications as $item)
                @if ($item->stream === 'system')
                  @php
                    $sysData = json_decode($item->data, true) ?: [];
                    $sysLogo = !empty($sysData['employer_image'])
                      ? asset('assets/user/profile_picture/thumb/' . $sysData['employer_image'])
                      : asset('assets/user/images/logo_web.jpg');
                  @endphp
                  <div class="tw-notif-item" style="border-left: 3.5px solid #00b14f;">
                    <div class="d-flex align-items-start gap-3">
                      <img src="{{ $sysLogo }}" alt="logo" class="tw-notif-logo">

                      <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                          <div>
                            @if ($item->type === 'job_invitation')
                              <div class="tw-notif-title">
                                Lời mời ứng tuyển từ <span style="color: #00b14f;">{{ $sysData['company_name'] ?? 'Nhà tuyển dụng' }}</span>
                              </div>
                            @elseif ($item->type === 'profile_view')
                              <div class="tw-notif-title">
                                Nhà tuyển dụng đã xem hồ sơ của bạn
                              </div>
                            @elseif ($item->type === 'new_company_job')
                              <div class="tw-notif-title">
                                Tin tuyển dụng mới từ công ty bạn theo dõi
                              </div>
                            @endif
                          </div>

                          <form action="{{ route('notifications.destroySystem', $item->id) }}" method="POST" class="m-0 flex-shrink-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="tw-notif-del-btn" title="Xóa thông báo">Xóa</button>
                          </form>
                        </div>

                        <div class="tw-notif-desc">{{ $sysData['message'] ?? '' }}</div>

                        @if ($item->type === 'job_invitation' && !empty($sysData['hr_note']))
                          <div class="tw-notif-quote">
                            <strong style="color: #047857;">Lời nhắn từ phòng Nhân sự:</strong> "{{ $sysData['hr_note'] }}"
                          </div>
                        @endif

                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-2">
                          <div class="d-flex flex-wrap gap-2">
                            @if ($item->type === 'job_invitation')
                              @if (!empty($sysData['job_id']))
                                <a href="{{ route('jobDetail', $sysData['job_id']) }}" class="tw-notif-btn-primary">
                                  Xem công việc & Ứng tuyển
                                </a>
                              @endif
                              <a href="{{ route('account.messages', !empty($sysData['conversation_id']) ? ['conversation_id' => $sysData['conversation_id']] : []) }}" class="tw-notif-btn-outline">
                                <i class="fa fa-comments-o"></i> Mở tin nhắn phản hồi HR
                              </a>
                            @elseif ($item->type === 'profile_view')
                              <a href="{{ route('account.profileViews') }}" class="tw-notif-btn-outline">
                                Xem danh sách NTD xem hồ sơ
                              </a>
                            @elseif ($item->type === 'new_company_job' && !empty($sysData['job_id']))
                              <a href="{{ route('jobDetail', $sysData['job_id']) }}" class="tw-notif-btn-primary">
                                Xem tin mới ngay
                              </a>
                            @endif
                          </div>

                          <span class="text-muted" style="font-size: 11.5px !important;">
                            {{ \Carbon\Carbon::parse($item->created_at)->diffForHumans() }}
                          </span>
                        </div>
                      </div>
                    </div>
                  </div>
                @else
                  @php
                    $empLogo = !empty($item->employer_image)
                      ? asset('assets/user/profile_picture/thumb/' . $item->employer_image)
                      : asset('assets/user/images/logo_web.jpg');
                    $empDisplay = !empty($item->employer_company_name) ? $item->employer_company_name : $item->employer_name;
                    $accentColor = '#0284c7';
                    if ($item->type === 'hired' || $item->type === 'approved') $accentColor = '#00b14f';
                    elseif ($item->type === 'rejected' || $item->type === 'deleted') $accentColor = '#ef4444';
                    elseif ($item->type === 'job_near_expiration' || $item->type === 'expired') $accentColor = '#f59e0b';
                  @endphp
                  <div class="tw-notif-item" style="border-left: 3.5px solid {{ $accentColor }};">
                    <div class="d-flex align-items-start gap-3">
                      <img src="{{ $empLogo }}" alt="logo" class="tw-notif-logo">

                      <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                          <div class="tw-notif-title">
                            @if ($item->type == 'interview')
                              Lời mời phỏng vấn từ <span style="color: #0284c7;">{{ $empDisplay }}</span> — {{ $item->job_title }}
                            @elseif ($item->type == 'hired')
                              Chúc mừng bạn trúng tuyển tại <span style="color: #00b14f;">{{ $empDisplay }}</span> — {{ $item->job_title }}
                            @elseif ($item->type == 'viewed')
                              {{ $empDisplay }} đã mở xem hồ sơ ứng tuyển của bạn
                            @elseif ($item->type == 'approved')
                              Hồ sơ được tiếp nhận tại {{ $empDisplay }} — {{ $item->job_title }}
                            @elseif ($item->type == 'rejected')
                              Kết quả xét duyệt hồ sơ tại {{ $empDisplay }} — {{ $item->job_title }}
                            @elseif ($item->type == 'job_reached')
                              Vị trí {{ $item->job_title }} đã đủ số lượng tuyển
                            @elseif ($item->type == 'expired')
                              Vị trí {{ $item->job_title }} đã hết hạn ứng tuyển
                            @elseif ($item->type == 'job_near_expiration')
                              Vị trí {{ $item->job_title }} sắp hết hạn trong 3 ngày tới
                            @elseif ($item->type == 'deleted')
                              Nhà tuyển dụng {{ $empDisplay }} đã đóng vị trí {{ $item->job_title }}
                            @endif
                          </div>

                          <form action="{{ route('notifications.destroy', $item->id) }}" method="POST" class="m-0 flex-shrink-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="tw-notif-del-btn" title="Xóa thông báo">Xóa</button>
                          </form>
                        </div>

                        @if (!empty($item->message))
                          <div class="tw-notif-desc">{{ $item->message }}</div>
                        @endif

                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-2">
                          <div>
                            @if ($item->type == 'interview')
                              <a href="{{ route('account.myJobApplication') }}" class="tw-notif-btn-primary" style="background: #0284c7; border-color: #0284c7;">
                                Xem chi tiết lịch & link họp
                              </a>
                            @elseif ($item->type == 'hired')
                              <a href="{{ route('account.myJobApplication') }}" class="tw-notif-btn-primary">
                                Xem Thư mời nhận việc (Offer)
                              </a>
                            @endif
                          </div>
                          <span class="text-muted" style="font-size: 11.5px !important;">
                            {{ \Carbon\Carbon::parse($item->created_at)->diffForHumans() }}
                          </span>
                        </div>
                      </div>
                    </div>
                  </div>
                @endif
              @endforeach
            </div>

            <div class="mt-4 d-flex justify-content-center">
              {{ $mergedNotifications->links() }}
            </div>
          @else
            <div class="text-center py-5">
              <div class="mb-2 text-muted" style="font-size: 36px;"><i class="fa fa-bell-o"></i></div>
              <h6 class="fw-bold text-dark" style="font-size: 15px !important;">Chưa có thông báo mới</h6>
              <p class="text-muted mb-3" style="font-size: 13px !important;">
                Khi nhà tuyển dụng xem hồ sơ, gửi lời mời hoặc phản hồi đơn ứng tuyển, thông báo sẽ xuất hiện tại đây.
              </p>
              <a href="{{ route('jobs') }}" class="tw-notif-btn-primary">Khám phá việc làm ngay</a>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
