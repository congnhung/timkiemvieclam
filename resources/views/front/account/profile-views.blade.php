@extends('front.layouts.app')

@section('main')
<section class="tw-section tw-section-alt" style="padding-top: var(--sp-6);">
  <div class="container">
    <nav aria-label="breadcrumb" class="mb-4">
      <ol class="breadcrumb mb-0" style="font-size: var(--text-sm);">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Trang chủ</a></li>
        <li class="breadcrumb-item active text-dark fw-medium" aria-current="page">Nhà tuyển dụng xem hồ sơ bạn</li>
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
              <h3 class="mb-1 border-0 pb-0">Nhà tuyển dụng đã quan tâm hồ sơ của bạn</h3>
              <p class="text-muted small mb-0">
                Danh sách các doanh nghiệp đã mở xem CV Online hoặc gửi lời mời ứng tuyển trực tiếp cho bạn.
              </p>
            </div>
            <a href="{{ route('cv.myResumes') }}" class="tw-btn tw-btn-outline" style="font-size: 12.5px;">
              Cập nhật CV để tăng lượt xem
            </a>
          </div>

          @if ($profileViews->isNotEmpty())
            <div class="d-flex flex-column gap-3">
              @foreach ($profileViews as $item)
                @php
                  $data = json_decode($item->data, true) ?: [];
                  $empId = (int) ($data['employer_id'] ?? 0);
                  $empObj = $employersMap[$empId] ?? null;
                  $compName = $data['company_name'] ?? ($empObj->company_name ?? 'Nhà tuyển dụng');
                  $empImg = !empty($data['employer_image'])
                    ? asset('assets/user/profile_picture/thumb/' . $data['employer_image'])
                    : (!empty($empObj && $empObj->image)
                        ? asset('assets/user/profile_picture/thumb/' . $empObj->image)
                        : asset('assets/user/images/logo_web.jpg'));
                  $openJobsCount = $empObj ? ($empObj->jobs_count ?? 0) : 0;
                  $isInvitation = ($item->type === 'job_invitation');
                @endphp

                <div class="p-3 rounded-3 border d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3"
                  style="background: {{ $isInvitation ? '#f0fdf4' : '#ffffff' }}; border-color: {{ $isInvitation ? '#bbf7d0' : '#e2e8f0' }} !important;">
                  <div class="d-flex align-items-start gap-3">
                    <a href="{{ $empId ? route('company.detail', $empId) : 'javascript:void(0);' }}">
                      <img src="{{ $empImg }}" alt="{{ $compName }}" class="rounded-3 border bg-white p-1"
                        style="width: 54px; height: 54px; object-fit: contain;">
                    </a>
                    <div>
                      <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                        <a href="{{ $empId ? route('company.detail', $empId) : 'javascript:void(0);' }}"
                          class="fw-bold text-dark text-decoration-none" style="font-size: 15px;">
                          {{ $compName }}
                        </a>
                        @if ($isInvitation)
                          <span class="badge rounded-pill" style="background: #00b14f; color: #fff; font-size: 11px;">
                            Mời ứng tuyển
                          </span>
                        @else
                          <span class="badge rounded-pill" style="background: #e0f2fe; color: #0369a1; font-size: 11px;">
                            Đã xem CV
                          </span>
                        @endif
                      </div>
                      <div class="text-secondary" style="font-size: 13px;">
                        {{ $data['message'] ?? 'Nhà tuyển dụng đã xem hồ sơ của bạn.' }}
                      </div>
                      @if (!empty($data['hr_note']))
                        <div class="mt-2 p-2 px-3 rounded-3" style="background: #ffffff; border: 1px solid #bbf7d0; border-left: 3px solid #00b14f; font-size: 13px; color: #1e293b;">
                          <strong class="text-success">Lời nhắn từ HR:</strong> "{{ $data['hr_note'] }}"
                        </div>
                      @endif
                      <div class="text-muted mt-1" style="font-size: 11.5px;">
                        {{ \Carbon\Carbon::parse($item->created_at)->diffForHumans() }}
                        @if ($openJobsCount > 0)
                          · Đang tuyển <strong>{{ $openJobsCount }}</strong> vị trí
                        @endif
                      </div>
                    </div>
                  </div>

                  <div class="d-flex flex-wrap gap-2 flex-shrink-0">
                    @if ($isInvitation && !empty($data['job_id']))
                      <a href="{{ route('jobDetail', $data['job_id']) }}" class="tw-btn tw-btn-primary" style="font-size: 12.5px;">
                        Xem việc được mời
                      </a>
                      <a href="{{ route('account.messages', !empty($data['conversation_id']) ? ['conversation_id' => $data['conversation_id']] : []) }}" class="tw-btn tw-btn-outline" style="font-size: 12.5px;">
                        Phản hồi HR
                      </a>
                    @elseif ($empId)
                      <a href="{{ route('company.detail', $empId) }}" class="tw-btn tw-btn-outline" style="font-size: 12.5px;">
                        Xem công ty
                      </a>
                    @endif
                  </div>
                </div>
              @endforeach
            </div>

            <div class="mt-4 d-flex justify-content-center">
              {{ $profileViews->links() }}
            </div>
          @else
            <div class="text-center py-5">
              <div class="mb-3 text-muted" style="font-size: 36px;"><i class="fa fa-eye"></i></div>
              <h6 class="fw-bold text-dark">Chưa có lượt xem hồ sơ mới</h6>
              <p class="text-muted small mb-3" style="max-width: 460px; margin: 0 auto;">
                Hãy giữ công tắc <strong>"Đang BẬT tìm việc"</strong> ở cột bên trái và cập nhật đầy đủ kỹ năng trong CV Online để xuất hiện nổi bật trước các Nhà tuyển dụng!
              </p>
              <a href="{{ route('cv.builder') }}" class="tw-btn tw-btn-primary">Hoàn thiện CV Online ngay</a>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
