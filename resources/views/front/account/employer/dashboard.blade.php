@extends('front.layouts.employer')

@section('page_title', 'Bảng tin Tổng quan Tuyển dụng')

@section('main')
{{-- Welcome Banner --}}
<div class="p-4 rounded-4 mb-4 text-white d-flex flex-wrap align-items-center justify-content-between gap-3 shadow-xs"
  style="background: linear-gradient(135deg, #0f172a 0%, #064e3b 100%);">
  <div>
    <div class="d-flex align-items-center gap-2 mb-1.5">
      <span class="badge rounded-pill" style="background: rgba(74, 222, 128, 0.2); color: #4ade80; font-size: 11px;">
        TopWork Smart Recruitment
      </span>
      <span class="text-white-50" style="font-size: 12px;">{{ \Carbon\Carbon::now()->format('d/m/Y') }}</span>
    </div>
    <h4 class="fw-bold text-white mb-1">{{ Auth::user()->company_name ?: Auth::user()->fullname }}</h4>
    <p class="text-white-50 small mb-0">Quản lý tập trung chiến dịch đăng tin, sàng lọc CV bằng AI và theo dõi lịch phỏng vấn.</p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="{{ route('employer.findCandidates') }}" class="btn btn-sm btn-outline-light px-3 py-2 rounded-3 fw-medium">
      <i class="fa fa-search me-1"></i> Tìm ứng viên (Kho CV)
    </a>
    <a href="{{ route('employer.candidates') }}" class="btn btn-sm btn-light px-3 py-2 rounded-3 fw-semibold text-dark">
      <i class="fa fa-address-card-o me-1 text-success"></i> Quản lý tất cả CV
    </a>
  </div>
</div>

{{-- 4 Bento KPI Cards --}}
<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="tw-saas-card h-100 p-3.5">
      <div class="d-flex justify-content-between align-items-start mb-2">
        <span class="text-muted fw-semibold text-uppercase" style="font-size: 11.5px; letter-spacing: 0.4px;">Chiến dịch đang mở</span>
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: #ecfdf5; color: #00b14f;">
          <i class="fa fa-briefcase"></i>
        </div>
      </div>
      <div class="d-flex align-items-baseline gap-2 mb-1">
        <h2 class="fw-bold mb-0 text-dark">{{ $activeJobs }}</h2>
        <span class="text-muted small">/ {{ $totalJobs }} tin</span>
      </div>
      <div class="small">
        @if ($pendingJobs > 0)
          <span class="text-warning fw-medium">{{ $pendingJobs }} tin đang chờ duyệt</span>
        @else
          <span class="text-success fw-medium">Đang hiển thị tốt</span>
        @endif
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="tw-saas-card h-100 p-3.5">
      <div class="d-flex justify-content-between align-items-start mb-2">
        <span class="text-muted fw-semibold text-uppercase" style="font-size: 11.5px; letter-spacing: 0.4px;">Tổng CV ứng tuyển</span>
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: #e0f2fe; color: #0284c7;">
          <i class="fa fa-file-text-o"></i>
        </div>
      </div>
      <div class="d-flex align-items-baseline gap-2 mb-1">
        <h2 class="fw-bold mb-0 text-dark">{{ $totalApplications }}</h2>
        <span class="text-muted small">hồ sơ</span>
      </div>
      <a href="{{ route('employer.candidates') }}" class="small text-decoration-none fw-medium" style="color: #0284c7;">
        Xem toàn bộ hồ sơ &rarr;
      </a>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="tw-saas-card h-100 p-3.5">
      <div class="d-flex justify-content-between align-items-start mb-2">
        <span class="text-muted fw-semibold text-uppercase" style="font-size: 11.5px; letter-spacing: 0.4px;">CV mới chưa mở</span>
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: #fffbeb; color: #d97706;">
          <i class="fa fa-clock-o"></i>
        </div>
      </div>
      <div class="d-flex align-items-baseline gap-2 mb-1">
        <h2 class="fw-bold mb-0" style="color: {{ $unviewedApplications > 0 ? '#d97706' : '#0f172a' }};">{{ $unviewedApplications }}</h2>
        <span class="text-muted small">hồ sơ mới</span>
      </div>
      <span class="text-muted small">Phản hồi sớm giúp tăng tỷ lệ nhận việc</span>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="tw-saas-card h-100 p-3.5">
      <div class="d-flex justify-content-between align-items-start mb-2">
        <span class="text-muted fw-semibold text-uppercase" style="font-size: 11.5px; letter-spacing: 0.4px;">Phỏng vấn & Trúng tuyển</span>
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: #f3e8ff; color: #7c3aed;">
          <i class="fa fa-calendar-check-o"></i>
        </div>
      </div>
      <div class="d-flex align-items-baseline gap-2 mb-1">
        <h2 class="fw-bold mb-0 text-dark">{{ $interviewCount }}</h2>
        <span class="badge rounded-pill" style="background: #ecfdf5; color: #047857; font-size: 11.5px;">{{ $hiredCount }} đạt</span>
      </div>
      <span class="text-muted small">{{ $rejectedCount }} hồ sơ chưa phù hợp</span>
    </div>
  </div>
</div>

{{-- Row 2: Applications Bar Chart (Selectable Time Range) + Conversion Funnel --}}
<div class="row g-4 mb-4">
  <div class="col-lg-7">
    <div class="tw-saas-card h-100 d-flex flex-column justify-content-between">
      <div>
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
          <div>
            <h6 class="fw-bold text-dark mb-0">Lượng CV ứng tuyển ({{ $chartRangeTitle ?? '7 ngày gần nhất' }})</h6>
            <small class="text-muted">
              Tổng <strong class="text-dark">{{ $chartPeriodTotal ?? 0 }}</strong> hồ sơ trong khoảng thời gian đã chọn
            </small>
          </div>
          <form id="cvChartRangeForm" action="{{ route('employer.dashboard') }}" method="GET" class="d-flex align-items-center gap-2">
            <select name="range" id="cvChartRangeSelect" class="form-select form-select-sm" style="width: auto; min-width: 155px; font-size: 12.5px; border-radius: 8px;">
              <option value="7d" {{ ($chartRange ?? '7d') === '7d' ? 'selected' : '' }}>7 ngày gần nhất</option>
              <option value="14d" {{ ($chartRange ?? '') === '14d' ? 'selected' : '' }}>14 ngày gần nhất</option>
              <option value="30d" {{ ($chartRange ?? '') === '30d' ? 'selected' : '' }}>30 ngày gần nhất</option>
              <option value="month" {{ ($chartRange ?? '') === 'month' ? 'selected' : '' }}>Tháng này</option>
              <option value="6m" {{ ($chartRange ?? '') === '6m' ? 'selected' : '' }}>6 tháng gần nhất</option>
              <option value="12m" {{ ($chartRange ?? '') === '12m' ? 'selected' : '' }}>12 tháng gần nhất</option>
              <option value="custom" {{ ($chartRange ?? '') === 'custom' ? 'selected' : '' }}>Tùy chọn ngày...</option>
            </select>
          </form>
        </div>

        <form id="cvChartCustomForm" action="{{ route('employer.dashboard') }}" method="GET"
          class="p-2 rounded-3 bg-light border mb-3 align-items-center flex-wrap gap-2 {{ ($chartRange ?? '7d') === 'custom' ? 'd-flex' : 'd-none' }}"
          style="font-size: 12.5px;">
          <input type="hidden" name="range" value="custom">
          <div class="d-flex align-items-center gap-1">
            <span class="text-muted">Từ</span>
            <input type="date" name="from_date" class="form-control form-control-sm" value="{{ $chartFromDate ?? '' }}" max="{{ date('Y-m-d') }}" required style="width: auto; font-size: 12px;">
          </div>
          <div class="d-flex align-items-center gap-1">
            <span class="text-muted">đến</span>
            <input type="date" name="to_date" class="form-control form-control-sm" value="{{ $chartToDate ?? '' }}" max="{{ date('Y-m-d') }}" required style="width: auto; font-size: 12px;">
          </div>
          <button type="submit" class="btn btn-sm text-white fw-semibold px-3" style="background: #00b14f; font-size: 12px;">
            Xem thống kê
          </button>
        </form>
      </div>

      @php
        $chartItems = $dailyChart ?? [];
        $barCount = count($chartItems);
        $maxDay = 1;
        foreach ($chartItems as $dc) {
          if ($dc['count'] > $maxDay) $maxDay = $dc['count'];
        }
        $isDense = $barCount > 14;
        $labelStep = $barCount > 20 ? 3 : ($barCount > 12 ? 2 : 1);
      @endphp

      <div style="overflow-x: auto;">
        <div style="{{ $isDense ? 'min-width: 520px;' : '' }}">
          <div class="d-flex align-items-end justify-content-between pt-3 pb-1 px-1" style="height: 175px; border-bottom: 1px solid #e2e8f0; gap: {{ $isDense ? '4px' : '8px' }};">
            @foreach ($chartItems as $dc)
              @php
                $barHeight = $dc['count'] > 0 ? max(16, round(($dc['count'] / $maxDay) * 120)) : 6;
                $tooltipText = ($dc['full_label'] ?? $dc['label']) . ': ' . $dc['count'] . ' hồ sơ';
              @endphp
              <div class="d-flex flex-column align-items-center flex-grow-1" title="{{ $tooltipText }}" style="min-width: 0;">
                <span class="fw-bold mb-1" style="font-size: {{ $isDense ? '10px' : '11.5px' }}; color: {{ $dc['count'] > 0 ? '#00b14f' : '#94a3b8' }};">
                  {{ ($isDense && $dc['count'] === 0) ? '' : $dc['count'] }}
                </span>
                <div style="width: 100%; max-width: {{ $isDense ? '18px' : '38px' }}; height: {{ $barHeight }}px; border-radius: 5px 5px 0 0; background: {{ $dc['count'] > 0 ? 'linear-gradient(180deg, #00b14f 0%, #059669 100%)' : '#e2e8f0' }}; transition: height 0.3s ease;"></div>
              </div>
            @endforeach
          </div>
          <div class="d-flex justify-content-between pt-2 px-1" style="gap: {{ $isDense ? '4px' : '8px' }};">
            @foreach ($chartItems as $idx => $dc)
              @php
                $showLabel = ($idx % $labelStep === 0) || ($idx === $barCount - 1);
              @endphp
              <div class="text-center text-muted flex-grow-1" style="font-size: {{ $isDense ? '10px' : '11.5px' }}; min-width: 0; white-space: nowrap;" title="{{ $dc['full_label'] ?? $dc['label'] }}">
                {{ $showLabel ? $dc['label'] : '' }}
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    @php
      $denom = max(1, $totalApplications);
      $viewedCount = max(0, $totalApplications - $unviewedApplications);
      $pctViewed = round(($viewedCount / $denom) * 100);
      $pctInterview = round(($interviewCount / $denom) * 100);
      $pctHired = round(($hiredCount / $denom) * 100);
    @endphp
    <div class="tw-saas-card h-100 d-flex flex-column justify-content-between">
      <div>
        <h6 class="fw-bold text-dark mb-1">Phễu chuyển đổi tuyển dụng</h6>
        <small class="text-muted d-block mb-3">Hiệu suất xử lý từ lúc ứng viên nộp đơn đến khi nhận việc</small>

        <div class="mb-3">
          <div class="d-flex justify-content-between small mb-1">
            <span class="fw-medium text-secondary">1. Đã mở xem hồ sơ</span>
            <strong class="text-dark">{{ $viewedCount }}/{{ $totalApplications }} ({{ $pctViewed }}%)</strong>
          </div>
          <div class="progress" style="height: 9px; border-radius: 999px;">
            <div class="progress-bar" style="width: {{ $pctViewed }}%; background: #0284c7;"></div>
          </div>
        </div>

        <div class="mb-3">
          <div class="d-flex justify-content-between small mb-1">
            <span class="fw-medium text-secondary">2. Mời phỏng vấn</span>
            <strong style="color: #7c3aed;">{{ $interviewCount }} ({{ $pctInterview }}%)</strong>
          </div>
          <div class="progress" style="height: 9px; border-radius: 999px;">
            <div class="progress-bar" style="width: {{ $pctInterview }}%; background: #7c3aed;"></div>
          </div>
        </div>

        <div>
          <div class="d-flex justify-content-between small mb-1">
            <span class="fw-medium text-secondary">3. Trúng tuyển chính thức</span>
            <strong style="color: #00b14f;">{{ $hiredCount }} ({{ $pctHired }}%)</strong>
          </div>
          <div class="progress" style="height: 9px; border-radius: 999px;">
            <div class="progress-bar" style="width: {{ $pctHired }}%; background: #00b14f;"></div>
          </div>
        </div>
      </div>

      <div class="pt-3 mt-3 border-top d-flex justify-content-between align-items-center">
        <span class="text-muted small">Xuất báo cáo tổng hợp ứng viên:</span>
        <a href="{{ route('employer.exportAllCandidates') }}" class="btn btn-sm btn-outline-success fw-semibold" style="font-size: 12px;">
          <i class="fa fa-download me-1"></i> Xuất Excel (.csv)
        </a>
      </div>
    </div>
  </div>
</div>

{{-- Row 3: Upcoming Interviews & Recent Applicants --}}
<div class="row g-4">
  <div class="col-lg-5">
    <div class="tw-saas-card h-100">
      <div class="d-flex justify-content-between align-items-center pb-2.5 mb-3 border-bottom">
        <h6 class="fw-bold text-dark mb-0">Lịch hẹn phỏng vấn sắp tới</h6>
        <a href="{{ route('employer.interviews') }}" class="small text-decoration-none fw-semibold" style="color: #00b14f;">
          Quản lý tất cả ({{ $interviewCount }}) &rarr;
        </a>
      </div>

      @if ($upcomingInterviews->isNotEmpty())
        <div class="d-flex flex-column gap-2.5">
          @foreach ($upcomingInterviews as $iv)
            <div class="p-3 rounded-3 border" style="background: #f8fafc; border-color: #e2e8f0 !important;">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <div>
                  <strong class="text-dark" style="font-size: 13.5px;">{{ $iv->user->fullname ?? 'Ứng viên' }}</strong>
                  <span class="badge rounded-pill ms-1" style="background: #ede9fe; color: #6d28d9; font-size: 10.5px;">
                    Vòng {{ $iv->current_round_number }}
                  </span>
                </div>
                <span class="badge rounded-pill" style="background: #e0f2fe; color: #0369a1; font-size: 11px;">
                  {{ \Carbon\Carbon::parse($iv->interview_date)->format('H:i - d/m/Y') }}
                </span>
              </div>
              <div class="text-muted text-truncate mb-2" style="font-size: 12px;">
                Vị trí: {{ strip_tags($iv->job->title ?? '') }}
              </div>
              <div class="d-flex align-items-center justify-content-between">
                <span class="badge rounded-pill" style="background: #f1f5f9; color: #475569; font-size: 11px;">
                  {{ $iv->interview_type === 'online' ? 'Online' : 'Trực tiếp' }}
                </span>
                @if ($iv->interview_type === 'online' && !empty($iv->interview_location) && str_starts_with($iv->interview_location, 'http'))
                  <a href="{{ $iv->interview_location }}" target="_blank" class="small fw-semibold text-decoration-none" style="color: #00b14f; font-size: 12px;">
                    Mở phòng họp &rarr;
                  </a>
                @endif
              </div>
            </div>
          @endforeach
        </div>
      @else
        <div class="text-center py-4 text-muted small">
          Chưa có lịch phỏng vấn nào sắp diễn ra.
        </div>
      @endif
    </div>
  </div>

  <div class="col-lg-7">
    <div class="tw-saas-card h-100">
      <div class="d-flex justify-content-between align-items-center pb-2.5 mb-3 border-bottom">
        <h6 class="fw-bold text-dark mb-0">Hồ sơ ứng tuyển mới nhất</h6>
        <a href="{{ route('employer.candidates') }}" class="small text-decoration-none fw-semibold" style="color: #00b14f;">
          Quản lý tất cả CV &rarr;
        </a>
      </div>

      @if ($recentApplications->isNotEmpty())
        <div class="table-responsive">
          <table class="table align-middle table-hover mb-0" style="font-size: 13px;">
            <thead class="table-light">
              <tr>
                <th>Ứng viên</th>
                <th>Chiến dịch tin</th>
                <th class="text-center">AI Match</th>
                <th>Ngày nộp</th>
                <th class="text-end">Thao tác</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($recentApplications as $rApp)
                <tr>
                  <td>
                    <div class="fw-semibold text-dark">{{ $rApp->user->fullname ?? 'Ứng viên' }}</div>
                    <div class="text-muted" style="font-size: 11.5px;">{{ $rApp->user->email ?? '' }}</div>
                  </td>
                  <td class="text-truncate" style="max-width: 180px;">{{ strip_tags($rApp->job->title ?? '') }}</td>
                  <td class="text-center">
                    @if ($rApp->ai_match_score)
                      <span class="badge rounded-pill" style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0;">
                        ✨ {{ $rApp->ai_match_score }}%
                      </span>
                    @else
                      <span class="text-muted small">-</span>
                    @endif
                  </td>
                  <td class="text-muted">{{ \Carbon\Carbon::parse($rApp->applied_date ?? $rApp->created_at)->format('d/m') }}</td>
                  <td class="text-end">
                    <a href="{{ route('JobDetail_employer', $rApp->job_id) }}" class="btn btn-sm btn-outline-success py-1 px-2.5" style="font-size: 12px;">
                      Duyệt hồ sơ
                    </a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @else
        <div class="text-center py-4 text-muted small">
          Chưa có ứng viên nộp hồ sơ. Hãy đăng tin mới hoặc tìm ứng viên trong Kho CV!
        </div>
      @endif
    </div>
  </div>
</div>
@endsection

@section('customJs')
<script>
  (function () {
    var select = document.getElementById('cvChartRangeSelect');
    var rangeForm = document.getElementById('cvChartRangeForm');
    var customForm = document.getElementById('cvChartCustomForm');
    if (!select || !rangeForm || !customForm) return;

    select.addEventListener('change', function () {
      if (select.value === 'custom') {
        customForm.classList.remove('d-none');
        customForm.classList.add('d-flex');
      } else {
        customForm.classList.add('d-none');
        customForm.classList.remove('d-flex');
        rangeForm.submit();
      }
    });
  })();
</script>
@endsection
