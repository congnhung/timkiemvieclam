@extends('front.layouts.app')

@section('main')
<style>
  .tw-inv-wrap span { font-size: inherit; }
</style>

<section class="tw-section tw-section-alt tw-inv-wrap" style="padding-top: var(--sp-6);">
  <div class="container">
    <nav aria-label="breadcrumb" class="mb-4">
      <ol class="breadcrumb mb-0" style="font-size: 13px;">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Trang chủ</a></li>
        <li class="breadcrumb-item active text-dark fw-medium" aria-current="page">Lời mời nhận việc</li>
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
              <h3 class="mb-1 border-0 pb-0" style="font-size: 17px; font-weight: 700; color: #0f172a;">
                Lời mời ứng tuyển từ Nhà tuyển dụng ({{ $invitations->total() }})
              </h3>
              <p class="text-muted mb-0" style="font-size: 12.5px;">
                Tổng hợp các doanh nghiệp đã chủ động xem hồ sơ CV của bạn trong Kho CV và gửi lời mời trực tiếp.
              </p>
            </div>
            <a href="{{ route('cv.myResumes') }}" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold" style="font-size: 12.5px;">
              Quản lý CV của tôi
            </a>
          </div>

          @if ($invitations->isNotEmpty())
            <div class="d-flex flex-column gap-3">
              @foreach ($invitations as $inv)
                @php
                  $emp = $inv->employer;
                  $job = $inv->job;
                  $compName = $emp?->company_name ?: ($emp?->fullname ?: 'Doanh nghiệp');
                  $logo = !empty($emp?->image)
                    ? asset('assets/user/profile_picture/thumb/' . $emp->image)
                    : asset('assets/user/images/logo_web.jpg');
                  $alreadyApplied = $job && in_array((int) $job->id, $appliedJobIds, true);
                @endphp

                <div class="p-3.5 p-md-4 rounded-3 border bg-white" style="border-left: 4px solid #00b14f !important;">
                  <div class="d-flex flex-column flex-md-row align-items-md-start justify-content-between gap-3">
                    <div class="d-flex align-items-start gap-3">
                      <a href="{{ $emp ? route('company.detail', $emp->id) : 'javascript:void(0);' }}">
                        <img src="{{ $logo }}" alt="{{ $compName }}" class="rounded-3 border bg-white p-1"
                          style="width: 56px; height: 56px; object-fit: contain;">
                      </a>
                      <div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                          <span class="fw-bold text-dark" style="font-size: 15px;">
                            {{ $job?->title ?: 'Vị trí tuyển dụng' }}
                          </span>
                          @if ($alreadyApplied)
                            <span class="badge rounded-pill" style="background:#dcfce7; color:#15803d; font-size:11px;">
                              <i class="fa fa-check me-1"></i>Đã nộp hồ sơ
                            </span>
                          @else
                            <span class="badge rounded-pill" style="background:#e0f2fe; color:#0369a1; font-size:11px;">
                              Lời mời mới
                            </span>
                          @endif
                        </div>

                        <div class="text-muted mb-1" style="font-size: 13px;">
                          <strong>{{ $compName }}</strong>
                          @if ($job?->salary) · <span class="text-success fw-semibold">{{ $job->salary }}</span> @endif
                          @if ($job?->province) · {{ $job->province }} @endif
                        </div>

                        @if (!empty($inv->hr_note))
                          <div class="mt-2 p-2.5 px-3 rounded-3" style="background:#f0fdf4; border:1px solid #bbf7d0; font-size:13px; color:#1e293b;">
                            <strong class="text-success">Lời nhắn từ HR:</strong> "{{ $inv->hr_note }}"
                          </div>
                        @endif

                        <div class="text-muted mt-2" style="font-size: 11.5px;">
                          <i class="fa fa-clock-o me-1"></i>Nhận lời mời {{ \Carbon\Carbon::parse($inv->created_at)->diffForHumans() }}
                          @if ($inv->resume)
                            · Qua hồ sơ: <strong>{{ $inv->resume->title }}</strong>
                          @endif
                        </div>
                      </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 flex-shrink-0">
                      @if ($job)
                        <a href="{{ route('jobDetail', $job->id) }}" class="btn btn-sm text-white fw-semibold rounded-pill px-3" style="background:#00b14f; font-size:12.5px;">
                          {{ $alreadyApplied ? 'Xem tin tuyển dụng' : 'Xem & Ứng tuyển ngay' }}
                        </a>
                      @endif
                      @if ($inv->conversation_id)
                        <a href="{{ route('account.messages', ['conversation_id' => $inv->conversation_id]) }}" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold" style="font-size:12.5px;">
                          <i class="fa fa-comments-o me-1"></i> Phản hồi HR
                        </a>
                      @endif
                    </div>
                  </div>
                </div>
              @endforeach
            </div>

            <div class="mt-4 d-flex justify-content-center">
              {{ $invitations->links() }}
            </div>
          @else
            <div class="text-center py-5">
              <i class="fa fa-envelope-open-o text-muted mb-3" style="font-size: 48px; opacity: 0.3;"></i>
              <h6 class="fw-bold text-dark mb-1">Chưa có lời mời ứng tuyển nào</h6>
              <p class="text-muted small mb-3">Hãy bật công tắc <strong>Đang BẬT tìm việc</strong> bên trái và cập nhật CV thật nổi bật để HR chủ động liên hệ bạn!</p>
              <a href="{{ route('cv.builder') }}" class="btn btn-success btn-sm rounded-pill px-4 fw-semibold" style="background:#00b14f; border-color:#00b14f;">
                Cập nhật CV Online ngay
              </a>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
