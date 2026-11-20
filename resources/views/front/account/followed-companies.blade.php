@extends('front.layouts.app')

@section('main')
<style>
  .tw-follow-wrap span { font-size: inherit; }
  .tw-follow-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 16px;
    transition: all 0.2s;
  }
  .tw-follow-card:hover {
    border-color: #00b14f;
    box-shadow: 0 6px 18px rgba(0, 177, 79, 0.08);
  }
</style>

<section class="tw-section tw-section-alt tw-follow-wrap" style="padding-top: var(--sp-6);">
  <div class="container">
    <nav aria-label="breadcrumb" class="mb-4">
      <ol class="breadcrumb mb-0" style="font-size: 13px;">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Trang chủ</a></li>
        <li class="breadcrumb-item active text-dark fw-medium" aria-current="page">Công ty đang theo dõi</li>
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
                Công ty bạn đang theo dõi ({{ $follows->total() }})
              </h3>
              <p class="text-muted mb-0" style="font-size: 12.5px;">
                Hệ thống sẽ tự động gửi thông báo ngay khi các doanh nghiệp dưới đây đăng tin tuyển dụng mới.
              </p>
            </div>
            <a href="{{ route('companies') }}" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold" style="font-size: 12.5px;">
              Khám phá doanh nghiệp &rarr;
            </a>
          </div>

          @if ($follows->isNotEmpty())
            <div class="row g-3">
              @foreach ($follows as $item)
                @php
                  $emp = $item->employer;
                  if (!$emp) continue;
                  $compName = $emp->company_name ?: ($emp->fullname ?: 'Doanh nghiệp');
                  $logo = !empty($emp->image)
                    ? asset('assets/user/profile_picture/thumb/' . $emp->image)
                    : asset('assets/user/images/logo_web.jpg');
                @endphp
                <div class="col-md-6" id="followedCard{{ $emp->id }}">
                  <div class="tw-follow-card h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex align-items-start gap-3 mb-3">
                      <a href="{{ route('company.detail', $emp->id) }}">
                        <img src="{{ $logo }}" alt="{{ $compName }}" class="rounded-3 border bg-white p-1"
                          style="width: 56px; height: 56px; object-fit: contain;">
                      </a>
                      <div class="overflow-hidden flex-grow-1">
                        <a href="{{ route('company.detail', $emp->id) }}" class="fw-bold text-dark text-decoration-none d-block text-truncate" style="font-size: 14.5px;">
                          {{ $compName }}
                        </a>
                        @if ($emp->company_industry)
                          <div class="text-muted text-truncate" style="font-size: 12px;">
                            <i class="fa fa-briefcase me-1"></i>{{ $emp->company_industry }}
                          </div>
                        @endif
                        <div class="text-muted mt-1" style="font-size: 12px;">
                          <i class="fa fa-map-marker me-1 text-success"></i>{{ $emp->province ?: ($emp->location_detail ?: 'Việt Nam') }}
                        </div>
                      </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between pt-2.5 border-top gap-2">
                      <span class="badge rounded-pill" style="background: #ecfdf5; color: #047857; font-size: 11.5px; padding: 5px 10px;">
                        {{ $emp->jobs_count ?? 0 }} việc làm đang tuyển
                      </span>
                      <div class="d-flex gap-2">
                        <a href="{{ route('company.detail', $emp->id) }}" class="btn btn-sm btn-success rounded-pill px-3 fw-semibold" style="background:#00b14f; border-color:#00b14f; font-size:12px;">
                          Xem công ty
                        </a>
                        <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-2.5" style="font-size:12px;"
                          onclick="unfollowCompany({{ $emp->id }})">
                          Bỏ theo dõi
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>

            <div class="mt-4 d-flex justify-content-center">
              {{ $follows->links() }}
            </div>
          @else
            <div class="text-center py-5">
              <i class="fa fa-building-o text-muted mb-3" style="font-size: 48px; opacity: 0.3;"></i>
              <h6 class="fw-bold text-dark mb-1">Bạn chưa theo dõi doanh nghiệp nào</h6>
              <p class="text-muted small mb-3">Theo dõi các công ty yêu thích để không bỏ lỡ cơ hội việc làm mới nhất.</p>
              <a href="{{ route('companies') }}" class="btn btn-success btn-sm rounded-pill px-4 fw-semibold" style="background:#00b14f; border-color:#00b14f;">
                Xem danh sách Doanh nghiệp
              </a>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</section>

<script>
  function unfollowCompany(employerId) {
    if (!confirm('Bạn có chắc muốn bỏ theo dõi doanh nghiệp này?')) return;
    fetch('{{ url('/company') }}/' + employerId + '/follow', {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'Accept': 'application/json'
      }
    })
    .then(r => r.json())
    .then(res => {
      if (res.status) {
        const card = document.getElementById('followedCard' + employerId);
        if (card) card.remove();
        if (typeof toastr !== 'undefined') toastr.info(res.message);
      }
    });
  }
</script>
@endsection
