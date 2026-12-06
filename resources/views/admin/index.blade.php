@extends('admin.admin_master')

@section('content')
  @php
    $funnelMax = max(1, (int) $funnelApplied);
    $funnelSteps = [
      ['label' => 'Ứng tuyển', 'count' => $funnelApplied, 'color' => '#10b981', 'text' => '#047857'],
      ['label' => 'Đã xem', 'count' => $funnelViewed, 'color' => '#0284c7', 'text' => '#0369a1'],
      ['label' => 'Phỏng vấn', 'count' => $funnelInterview, 'color' => '#6366f1', 'text' => '#4338ca'],
      ['label' => 'Offer', 'count' => $funnelOffer, 'color' => '#f59e0b', 'text' => '#b45309'],
      ['label' => 'Trúng tuyển', 'count' => $funnelHired, 'color' => '#8b5cf6', 'text' => '#6d28d9'],
    ];
  @endphp

  {{-- Executive Page Header Strip --}}
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
    <div>
      <h3 class="fw-bold mb-1 text-dark" style="letter-spacing: -0.02em;">Tổng quan hệ thống</h3>
      <p class="text-muted fs-13 mb-0">
        Cập nhật lúc {{ \Carbon\Carbon::now()->format('H:i') }} &bull; {{ \Carbon\Carbon::now()->translatedFormat('l, d/m/Y') }}
      </p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
      <a href="{{ route('admin.job', ['status' => 0]) }}" class="btn btn-sm btn-ap-emerald px-3 py-2 d-inline-flex align-items-center gap-1.5">
        <i class="ti ti-circle-check fs-16"></i>
        <span>Duyệt tin mới{{ $pendingJobs > 0 ? ' (' . $pendingJobs . ')' : '' }}</span>
      </a>
      <a href="{{ url('/') }}" target="_blank" class="btn btn-sm btn-light border px-3 py-2 d-inline-flex align-items-center gap-1.5 fw-medium">
        <i class="ti ti-world fs-15"></i>
        <span>Xem website</span>
      </a>
    </div>
  </div>

  {{-- SLA Operational Alert Strip (Cảnh báo vận hành nhanh) --}}
  <div class="row g-2 mb-3">
    <div class="col-xl-3 col-sm-6">
      <a href="{{ route('admin.job', ['status' => 1]) }}" class="text-decoration-none">
        <div class="card ap-card mb-0 h-100" style="border-left: 3.5px solid #f59e0b !important;">
          <div class="card-body py-2.5 px-3 d-flex align-items-center justify-content-between">
            <div>
              <div class="fs-11 text-muted fw-semibold text-uppercase">Tin đã hết hạn nộp</div>
              <div class="fs-16 fw-bold text-dark">{{ number_format($staleJobsCount) }} <span class="fs-11 fw-normal text-muted">tin quá hạn</span></div>
            </div>
            <span class="badge bg-warning-subtle text-warning px-2 py-1 fs-11">Rà soát</span>
          </div>
        </div>
      </a>
    </div>
    <div class="col-xl-3 col-sm-6">
      <a href="{{ route('admin.job', ['status' => 1]) }}" class="text-decoration-none">
        <div class="card ap-card mb-0 h-100" style="border-left: 3.5px solid #0284c7 !important;">
          <div class="card-body py-2.5 px-3 d-flex align-items-center justify-content-between">
            <div>
              <div class="fs-11 text-muted fw-semibold text-uppercase">Tin chưa có hồ sơ (0 CV)</div>
              <div class="fs-16 fw-bold text-dark">{{ number_format($zeroApplyJobsCount) }} <span class="fs-11 fw-normal text-muted">vị trí</span></div>
            </div>
            <span class="badge bg-info-subtle text-info px-2 py-1 fs-11">Xem tin</span>
          </div>
        </div>
      </a>
    </div>
    <div class="col-xl-3 col-sm-6">
      <a href="{{ route('admin.apply.job') }}" class="text-decoration-none">
        <div class="card ap-card mb-0 h-100" style="border-left: 3.5px solid #ef4444 !important;">
          <div class="card-body py-2.5 px-3 d-flex align-items-center justify-content-between">
            <div>
              <div class="fs-11 text-muted fw-semibold text-uppercase">Hồ sơ bỏ quên &gt; 7 ngày</div>
              <div class="fs-16 fw-bold text-dark">{{ number_format($unviewedOldAppsCount) }} <span class="fs-11 fw-normal text-muted">chưa xem</span></div>
            </div>
            <span class="badge {{ $unviewedOldAppsCount > 0 ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' }} px-2 py-1 fs-11">
              {{ $unviewedOldAppsCount > 0 ? 'Nhắc NTD' : 'Tốt' }}
            </span>
          </div>
        </div>
      </a>
    </div>
    <div class="col-xl-3 col-sm-6">
      <a href="{{ route('admin.reports') }}" class="text-decoration-none">
        <div class="card ap-card mb-0 h-100" style="border-left: 3.5px solid #8b5cf6 !important;">
          <div class="card-body py-2.5 px-3 d-flex align-items-center justify-content-between">
            <div>
              <div class="fs-11 text-muted fw-semibold text-uppercase">Báo cáo &amp; CSKH tồn</div>
              <div class="fs-16 fw-bold text-dark">{{ number_format($pendingReportsCount + $pendingUserReportsCount) }} <span class="fs-11 fw-normal text-muted">yêu cầu</span></div>
            </div>
            <span class="badge {{ ($pendingReportsCount + $pendingUserReportsCount) > 0 ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' }} px-2 py-1 fs-11">
              {{ ($pendingReportsCount + $pendingUserReportsCount) > 0 ? 'Cần xử lý' : 'Sạch' }}
            </span>
          </div>
        </div>
      </a>
    </div>
  </div>

  {{-- Row 1: 4 Executive KPI Cards with Sparklines & Real Growth % --}}
  <div class="row g-3 mb-3">
    <div class="col-xl-3 col-sm-6">
      <div class="card ap-card ap-kpi-card h-100">
        <div class="card-body p-3">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="ap-kpi-title">Tổng việc làm</span>
            @if ($jobsGrowthPct > 0)
              <span class="ap-growth-up">&#8599; +{{ $jobsGrowthPct }}%</span>
            @elseif ($jobsGrowthPct < 0)
              <span class="ap-growth-down">&#8600; {{ $jobsGrowthPct }}%</span>
            @else
              <span class="ap-growth-flat">0%</span>
            @endif
          </div>
          <div class="d-flex align-items-end justify-content-between gap-2">
            <div>
              <div class="ap-kpi-value">{{ number_format($totalJobs) }}</div>
              <div class="fs-11 text-muted mt-1">{{ $activeJobs }} đang mở &bull; {{ $pendingJobs }} chờ duyệt</div>
            </div>
            <div id="spark-jobs" style="width: 100px; height: 42px;"></div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-sm-6">
      <div class="card ap-card ap-kpi-card h-100">
        <div class="card-body p-3">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="ap-kpi-title">Ứng viên &amp; CV</span>
            @if ($usersGrowthPct > 0)
              <span class="ap-growth-up">&#8599; +{{ $usersGrowthPct }}%</span>
            @elseif ($usersGrowthPct < 0)
              <span class="ap-growth-down">&#8600; {{ $usersGrowthPct }}%</span>
            @else
              <span class="ap-growth-flat">0%</span>
            @endif
          </div>
          <div class="d-flex align-items-end justify-content-between gap-2">
            <div>
              <div class="ap-kpi-value">{{ number_format($totalUsers) }}</div>
              <div class="fs-11 text-muted mt-1">{{ number_format($totalResumes) }} CV Online &bull; {{ $openToWorkCount }} bật tìm việc</div>
            </div>
            <div id="spark-users" style="width: 100px; height: 42px;"></div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-sm-6">
      <div class="card ap-card ap-kpi-card h-100">
        <div class="card-body p-3">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="ap-kpi-title">Nhà tuyển dụng</span>
            @if ($employersGrowthPct > 0)
              <span class="ap-growth-up">&#8599; +{{ $employersGrowthPct }}%</span>
            @elseif ($employersGrowthPct < 0)
              <span class="ap-growth-down">&#8600; {{ $employersGrowthPct }}%</span>
            @else
              <span class="ap-growth-flat">0%</span>
            @endif
          </div>
          <div class="d-flex align-items-end justify-content-between gap-2">
            <div>
              <div class="ap-kpi-value">{{ number_format($totalEmployers) }}</div>
              <div class="fs-11 mt-1">
                @if ($pendingEmployers > 0)
                  <span class="text-warning fw-semibold">{{ $pendingEmployers }} chờ xác minh MST</span>
                @else
                  <span class="text-success fw-medium">Tất cả đã xác minh</span>
                @endif
              </div>
            </div>
            <div id="spark-employers" style="width: 100px; height: 42px;"></div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-sm-6">
      <div class="card ap-card ap-kpi-card h-100">
        <div class="card-body p-3">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="ap-kpi-title">Hồ sơ &amp; AI Match</span>
            @if ($appsGrowthPct > 0)
              <span class="ap-growth-up">&#8599; +{{ $appsGrowthPct }}%</span>
            @elseif ($appsGrowthPct < 0)
              <span class="ap-growth-down">&#8600; {{ $appsGrowthPct }}%</span>
            @else
              <span class="ap-growth-flat">0%</span>
            @endif
          </div>
          <div class="d-flex align-items-end justify-content-between gap-2">
            <div>
              <div class="ap-kpi-value">{{ number_format($totalApplications) }}</div>
              <div class="fs-11 text-muted mt-1">Khớp AI TB: <strong class="text-primary">{{ $avgAiMatch }}%</strong> &bull; {{ $totalSavedJobs }} lưu</div>
            </div>
            <div id="spark-apps" style="width: 100px; height: 42px;"></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Row 2: Main Trend Chart + Industry/Province Donut & Recruitment Funnel --}}
  <div class="row g-3 mb-3">
    <div class="col-xl-8">
      <div class="card ap-card h-100">
        <div class="card-header bg-transparent border-bottom py-3 px-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
          <div>
            <h5 class="card-title mb-0 fw-bold fs-15 text-dark">Xu hướng tuyển dụng &amp; ứng tuyển</h5>
            <small id="apTrendSubtitle" class="text-muted fs-12">Thống kê việc làm mới và hồ sơ nộp ({{ $trendLabel }})</small>
          </div>
          <div class="d-flex flex-wrap align-items-center gap-2">
            <div class="ap-range-group" id="apRangeButtons">
              <button type="button" class="ap-range-btn {{ $activeRange === '7d' ? 'active' : '' }}" data-range="7d">7N</button>
              <button type="button" class="ap-range-btn {{ $activeRange === '30d' ? 'active' : '' }}" data-range="30d">30N</button>
              <button type="button" class="ap-range-btn {{ $activeRange === 'month' ? 'active' : '' }}" data-range="month">Tháng này</button>
              <button type="button" class="ap-range-btn {{ $activeRange === '6m' ? 'active' : '' }}" data-range="6m">6T</button>
              <button type="button" class="ap-range-btn {{ $activeRange === '12m' ? 'active' : '' }}" data-range="12m">12T</button>
            </div>
            <button type="button" id="apCustomRangeToggle" class="btn btn-sm btn-light border fs-12 px-2.5 py-1 fw-medium">
              <i class="ti ti-calendar-event me-1"></i>Tùy chọn
            </button>
          </div>
        </div>

        <div id="apCustomRangeBar" class="px-3 py-2 border-bottom d-none" style="background: var(--ap-surface-sub);">
          <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="fs-12 text-muted fw-medium">Khoảng thời gian:</span>
            <input type="date" id="apFromDate" class="form-control form-control-sm" style="width: 150px;" value="{{ now()->subDays(29)->format('Y-m-d') }}">
            <span class="text-muted">&rarr;</span>
            <input type="date" id="apToDate" class="form-control form-control-sm" style="width: 150px;" value="{{ now()->format('Y-m-d') }}">
            <button type="button" id="apApplyCustomRange" class="btn btn-sm btn-ap-emerald px-3">Áp dụng</button>
          </div>
        </div>

        <div class="card-body p-3">
          <div id="growth-trend-chart" style="min-height: 335px;"></div>
        </div>
      </div>
    </div>

    {{-- Col 4: Tabbed Donut (Ngành nghề | Tỉnh thành) + Recruitment Funnel --}}
    <div class="col-xl-4">
      <div class="card ap-card h-100">
        <div class="card-header bg-transparent border-bottom py-2.5 px-3">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
              <h5 class="card-title mb-0 fw-bold fs-15 text-dark">Phân bố thị trường</h5>
              <small id="apDistSubtitle" class="text-muted fs-11">Top 5 ngành nghề nhiều tin nhất</small>
            </div>
            <div class="ap-range-group" id="apDistToggle">
              <button type="button" class="ap-range-btn active" data-dist="career">Ngành</button>
              <button type="button" class="ap-range-btn" data-dist="province">Tỉnh/TP</button>
            </div>
          </div>
        </div>
        <div class="card-body p-3 d-flex flex-column justify-content-between">
          <div id="career-donut-chart" style="min-height: 255px;"></div>

          <div class="pt-3 mt-2 border-top">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <h6 class="fw-bold fs-13 mb-0 text-dark">Phễu tuyển dụng toàn hệ thống</h6>
              <span class="fs-11 text-muted">{{ number_format($funnelApplied) }} lượt</span>
            </div>
            @foreach ($funnelSteps as $step)
              @php $pct = round(($step['count'] / $funnelMax) * 100); @endphp
              <div class="ap-funnel-row">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <span class="fs-12 fw-medium text-dark">{{ $step['label'] }}</span>
                  <span class="fs-11 fw-semibold" style="color: {{ $step['text'] }};">{{ number_format($step['count']) }} ({{ $pct }}%)</span>
                </div>
                <div class="ap-funnel-track">
                  <div class="ap-funnel-fill" style="width: {{ max($pct, $step['count'] > 0 ? 4 : 0) }}%; background: {{ $step['color'] }};"></div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Row 4: Leaderboards (Top 5 Doanh nghiệp tích cực & Top 5 Việc làm hot + AI CV Match Count) --}}
  <div class="row g-3">
    <div class="col-xl-5">
      <div class="card ap-card h-100">
        <div class="card-header bg-transparent border-bottom py-3 px-3 d-flex align-items-center justify-content-between">
          <div>
            <h5 class="card-title mb-0 fw-bold fs-15 text-dark">Top 5 Doanh nghiệp tích cực</h5>
            <small class="text-muted fs-12">Xếp hạng theo số tin tuyển dụng đang hoạt động</small>
          </div>
          <a href="{{ route('admin.employer') }}" class="fs-12 fw-semibold text-success text-decoration-none">Tất cả &rarr;</a>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead>
                <tr>
                  <th class="ps-3">Doanh nghiệp</th>
                  <th class="text-center">Tin mở</th>
                  <th class="text-center">Hồ sơ</th>
                  <th class="text-end pe-3">Xem CV</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($topEmployers as $emp)
                  <tr>
                    <td class="ps-3" style="max-width: 210px;">
                      <a href="{{ route('admin.edit.employer', $emp->id) }}" class="fw-semibold text-dark text-decoration-none d-block text-truncate">
                        {{ $emp->company_name ?: $emp->fullname }}
                      </a>
                      <span class="fs-11 text-muted">{{ $emp->email }}</span>
                    </td>
                    <td class="text-center fw-bold text-success">{{ $emp->active_jobs_count }}</td>
                    <td class="text-center fw-semibold">{{ $emp->received_apps }}</td>
                    <td class="text-end pe-3">
                      <span class="badge {{ $emp->view_rate >= 60 ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }} fs-11">
                        {{ $emp->view_rate }}%
                      </span>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="4" class="text-center py-4 text-muted fs-13">Chưa có dữ liệu doanh nghiệp.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-7">
      <div class="card ap-card h-100">
        <div class="card-header bg-transparent border-bottom py-3 px-3 d-flex align-items-center justify-content-between">
          <div>
            <h5 class="card-title mb-0 fw-bold fs-15 text-dark">Top 5 Việc làm nổi bật</h5>
            <small class="text-muted fs-12">Các vị trí tuyển dụng thu hút nhiều hồ sơ ứng tuyển nhất</small>
          </div>
          <a href="{{ route('admin.job') }}" class="fs-12 fw-semibold text-success text-decoration-none">Tất cả &rarr;</a>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead>
                <tr>
                  <th class="ps-3">Vị trí tuyển dụng</th>
                  <th class="text-center">Đã nộp</th>
                  <th class="text-end pe-3">Thao tác</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($topJobs as $tJob)
                  <tr>
                    <td class="ps-3" style="max-width: 300px;">
                      <a href="{{ route('admin.edit.job', $tJob->id) }}" class="fw-semibold text-dark text-decoration-none d-block text-truncate">
                        {{ $tJob->title }}
                      </a>
                      <span class="fs-11 text-muted">{{ $tJob->company_name ?: ($tJob->user->company_name ?? 'Doanh nghiệp') }}</span>
                    </td>
                    <td class="text-center">
                      <span class="badge bg-light text-dark border fw-semibold">{{ $tJob->applications_count }} hồ sơ</span>
                    </td>
                    <td class="text-end pe-3">
                      <a href="{{ route('admin.edit.job', $tJob->id) }}" class="btn btn-sm btn-light border px-2.5 py-1 fs-12 text-nowrap">
                        Chi tiết
                      </a>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="3" class="text-center py-4 text-muted fs-13">Chưa có tin tuyển dụng đang hoạt động.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('customJs')
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      function isDarkMode() {
        return document.documentElement.getAttribute('data-admin-theme') === 'dark';
      }

      // 1. Mini Sparkline Charts
      function renderSpark(selector, data, color) {
        var el = document.querySelector(selector);
        if (!el) return;
        new ApexCharts(el, {
          chart: { type: 'area', height: 42, width: 100, sparkline: { enabled: true } },
          series: [{ data: data }],
          stroke: { curve: 'smooth', width: 2 },
          colors: [color],
          fill: {
            type: 'gradient',
            gradient: { shadeIntensity: 1, opacityFrom: 0.32, opacityTo: 0.02, stops: [0, 100] }
          },
          tooltip: {
            fixed: { enabled: false },
            x: { show: false },
            y: { title: { formatter: function () { return ''; } }, formatter: function (v) { return v + ' mới'; } },
            marker: { show: false }
          }
        }).render();
      }

      renderSpark('#spark-jobs', @json($sparkJobs), '#10b981');
      renderSpark('#spark-users', @json($sparkUsers), '#0284c7');
      renderSpark('#spark-employers', @json($sparkEmployers), '#f59e0b');
      renderSpark('#spark-apps', @json($sparkApps), '#8b5cf6');

      // 2. Main Multi-Series Growth Trend Chart
      var trendChart = new ApexCharts(document.querySelector('#growth-trend-chart'), {
        chart: { height: 335, type: 'area', toolbar: { show: false }, fontFamily: 'Be Vietnam Pro, sans-serif', background: 'transparent' },
        series: [
          { name: 'Việc làm mới', data: @json($trendJobs) },
          { name: 'Hồ sơ ứng tuyển', data: @json($trendApps) }
        ],
        colors: ['#10b981', '#0284c7'],
        stroke: { curve: 'smooth', width: [2.5, 2.5] },
        fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.32, opacityTo: 0.04, stops: [0, 95, 100] } },
        dataLabels: { enabled: false },
        xaxis: {
          categories: @json($trendDates),
          axisBorder: { show: false },
          axisTicks: { show: false },
          labels: { style: { colors: '#64748b', fontSize: '11px', fontFamily: 'Be Vietnam Pro, sans-serif' } }
        },
        yaxis: {
          min: 0,
          forceNiceScale: true,
          labels: { style: { colors: '#64748b', fontSize: '11px', fontFamily: 'Be Vietnam Pro, sans-serif' } }
        },
        grid: { borderColor: isDarkMode() ? '#1f2937' : '#f1f5f9', strokeDashArray: 4 },
        legend: { position: 'top', horizontalAlign: 'right', labels: { colors: '#64748b' } },
        tooltip: { theme: isDarkMode() ? 'dark' : 'light', y: { formatter: function (val) { return val + ' lượt'; } } }
      });
      trendChart.render();

      var trendApiUrl = "{{ route('admin.dashboard.trend') }}";
      var rangeButtons = document.querySelectorAll('#apRangeButtons .ap-range-btn');
      var customBar = document.getElementById('apCustomRangeBar');
      var customToggle = document.getElementById('apCustomRangeToggle');
      var subtitleEl = document.getElementById('apTrendSubtitle');

      function loadTrend(params) {
        var qs = new URLSearchParams(params).toString();
        fetch(trendApiUrl + '?' + qs, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
          .then(function (r) { return r.json(); })
          .then(function (data) {
            trendChart.updateOptions({ xaxis: { categories: data.dates } });
            trendChart.updateSeries([
              { name: 'Việc làm mới', data: data.jobs },
              { name: 'Hồ sơ ứng tuyển', data: data.apps }
            ]);
            if (subtitleEl) subtitleEl.textContent = 'Thống kê việc làm mới và hồ sơ nộp (' + data.label + ')';
          })
          .catch(function () {});
      }

      rangeButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
          rangeButtons.forEach(function (b) { b.classList.remove('active'); });
          this.classList.add('active');
          if (customBar) customBar.classList.add('d-none');
          loadTrend({ range: this.getAttribute('data-range') });
        });
      });

      if (customToggle && customBar) {
        customToggle.addEventListener('click', function () { customBar.classList.toggle('d-none'); });
      }

      var applyCustomBtn = document.getElementById('apApplyCustomRange');
      if (applyCustomBtn) {
        applyCustomBtn.addEventListener('click', function () {
          var from = document.getElementById('apFromDate').value;
          var to = document.getElementById('apToDate').value;
          if (!from || !to) return;
          rangeButtons.forEach(function (b) { b.classList.remove('active'); });
          loadTrend({ range: 'custom', from_date: from, to_date: to });
        });
      }

      // 3. Tabbed Donut Chart (Ngành nghề | Tỉnh thành)
      var distData = {
        career: {
          subtitle: 'Top 5 ngành nghề tuyển nhiều nhất',
          labels: @json($careerLabels),
          series: @json($careerSeries)
        },
        province: {
          subtitle: 'Top 5 tỉnh/thành phố có nhiều việc làm nhất',
          labels: @json($provinceLabels),
          series: @json($provinceSeries)
        }
      };

      function getCleanSeries(obj) {
        var valid = obj.series && obj.series.length > 0 && obj.series.some(function (v) { return v > 0; });
        return {
          hasData: valid,
          labels: valid ? obj.labels : ['Chưa có dữ liệu'],
          series: valid ? obj.series : [1]
        };
      }

      var initDist = getCleanSeries(distData.career);
      var donutChart = new ApexCharts(document.querySelector('#career-donut-chart'), {
        chart: { height: 255, type: 'donut', fontFamily: 'Be Vietnam Pro, sans-serif', background: 'transparent' },
        series: initDist.series,
        labels: initDist.labels,
        colors: ['#10b981', '#0284c7', '#f59e0b', '#6366f1', '#ec4899'],
        plotOptions: {
          pie: {
            donut: {
              size: '64%',
              labels: {
                show: true,
                name: { fontSize: '12px', offsetY: -4 },
                value: { fontSize: '20px', fontWeight: 700, offsetY: 4 },
                total: {
                  show: true,
                  label: 'Tổng tin',
                  fontSize: '12px',
                  fontWeight: 600,
                  color: '#64748b',
                  formatter: function (w) {
                    return w.globals.seriesTotals.reduce(function (a, b) { return a + b; }, 0);
                  }
                }
              }
            }
          }
        },
        dataLabels: { enabled: false },
        legend: {
          position: 'bottom',
          horizontalAlign: 'center',
          fontSize: '11.5px',
          labels: { colors: '#64748b' },
          markers: { radius: 4, width: 10, height: 10 },
          itemMargin: { horizontal: 8, vertical: 3 }
        },
        stroke: { width: 2, colors: [isDarkMode() ? '#111827' : '#ffffff'] },
        tooltip: { theme: isDarkMode() ? 'dark' : 'light', y: { formatter: function (val) { return val + ' việc làm'; } } }
      });
      donutChart.render();

      var distBtns = document.querySelectorAll('#apDistToggle .ap-range-btn');
      var distSub = document.getElementById('apDistSubtitle');
      distBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          var key = this.getAttribute('data-dist');
          distBtns.forEach(function (b) { b.classList.remove('active'); });
          this.classList.add('active');
          var d = getCleanSeries(distData[key]);
          if (distSub) distSub.textContent = distData[key].subtitle;
          donutChart.updateOptions({ labels: d.labels });
          donutChart.updateSeries(d.series);
        });
      });

      window.addEventListener('adminThemeChanged', function () {
        var dark = isDarkMode();
        trendChart.updateOptions({ grid: { borderColor: dark ? '#1f2937' : '#f1f5f9' }, tooltip: { theme: dark ? 'dark' : 'light' } });
        donutChart.updateOptions({ stroke: { colors: [dark ? '#111827' : '#ffffff'] }, tooltip: { theme: dark ? 'dark' : 'light' } });
      });

      // 4. Moderation Queue Tab Switcher
      var tabButtons = document.querySelectorAll('#apModTabs .ap-tab-btn');
      var tabPanes = document.querySelectorAll('.ap-tab-pane');
      tabButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
          var targetId = this.getAttribute('data-target');
          tabButtons.forEach(function (b) { b.classList.remove('active'); });
          this.classList.add('active');
          tabPanes.forEach(function (pane) {
            if (pane.id === targetId) pane.classList.remove('d-none');
            else pane.classList.add('d-none');
          });
        });
      });
    });
  </script>
@endsection
