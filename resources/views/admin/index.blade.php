@extends('admin.admin_master')

@section('content')
  {{-- Welcome Banner / Quick Header --}}
  <div class="row mb-3">
    <div class="col-12">
      <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border-radius: 14px;">
        <div class="card-body p-4 text-white">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
              <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge px-2.5 py-1 text-white" style="background: rgba(0, 177, 79, 0.25); border: 1px solid rgba(0, 177, 79, 0.5);">
                  Hệ thống đang hoạt động
                </span>
                <span class="text-white-50 fs-12">{{ \Carbon\Carbon::now()->translatedFormat('l, d/m/Y') }}</span>
              </div>
              <h3 class="fw-bold mb-1 text-white">Xin chào, {{ Auth::user()->name ?? 'Quản trị viên' }}! 👋</h3>
              <p class="text-white-50 mb-0 fs-13">Chào mừng bạn trở lại Trung tâm Điều hành Tuyển dụng thông minh TopWork.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
              <a href="{{ url('/') }}" target="_blank" class="btn btn-sm btn-outline-light d-flex align-items-center shadow-sm">
                Xem website
              </a>
              <a href="{{ route('admin.job') }}" class="btn btn-sm btn-success d-flex align-items-center shadow-sm" style="background-color: #00b14f; border-color: #00b14f;">
                Quản lý việc làm
              </a>
              <a href="{{ route('admin.apply.job') }}" class="btn btn-sm btn-light d-flex align-items-center shadow-sm text-dark fw-medium">
                Lịch sử ứng tuyển ({{ $totalApplications }})
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Row 1: KPI Statistic Cards --}}
  <div class="row g-3 mb-3">
    {{-- Card 1: Việc làm --}}
    <div class="col-xl-3 col-sm-6">
      <div class="card h-100 border-0 shadow-sm" style="border-radius: 12px; transition: transform 0.2s ease;">
        <div class="card-body p-3">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="text-muted fs-12 text-uppercase fw-semibold tracking-wider">Tổng việc làm</span>
            <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: rgba(0, 177, 79, 0.12); color: #00b14f;">
              <i class="ti ti-briefcase fs-22"></i>
            </div>
          </div>
          <div class="d-flex align-items-baseline gap-2 mb-2">
            <h2 class="fw-bold mb-0 text-dark">{{ number_format($totalJobs) }}</h2>
            <span class="text-muted fs-12">tin tuyển dụng</span>
          </div>
          <div class="d-flex flex-wrap gap-1.5 pt-1 border-top">
            <span class="badge bg-success-subtle text-success fs-11 fw-medium px-2 py-1">
              {{ $activeJobs }} Đang tuyển
            </span>
            @if ($pendingJobs > 0)
              <span class="badge bg-warning-subtle text-warning fs-11 fw-medium px-2 py-1">
                {{ $pendingJobs }} Chờ duyệt
              </span>
            @endif
            @if ($lockedJobs > 0)
              <span class="badge bg-secondary-subtle text-secondary fs-11 fw-medium px-2 py-1">
                {{ $lockedJobs }} Đã khóa
              </span>
            @endif
          </div>
        </div>
      </div>
    </div>

    {{-- Card 2: Ứng viên & CV --}}
    <div class="col-xl-3 col-sm-6">
      <div class="card h-100 border-0 shadow-sm" style="border-radius: 12px; transition: transform 0.2s ease;">
        <div class="card-body p-3">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="text-muted fs-12 text-uppercase fw-semibold tracking-wider">Ứng viên đăng ký</span>
            <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: rgba(14, 165, 233, 0.12); color: #0284c7;">
              <i class="ti ti-users fs-22"></i>
            </div>
          </div>
          <div class="d-flex align-items-baseline gap-2 mb-2">
            <h2 class="fw-bold mb-0 text-dark">{{ number_format($totalUsers) }}</h2>
            <span class="text-muted fs-12">người tìm việc</span>
          </div>
          <div class="d-flex align-items-center gap-1.5 pt-1 border-top">
            <span class="badge bg-info-subtle text-info fs-11 fw-medium px-2 py-1">
              {{ $totalResumes }} CV Online đã tạo
            </span>
            <span class="text-muted fs-11 ms-auto">CV Builder</span>
          </div>
        </div>
      </div>
    </div>

    {{-- Card 3: Nhà tuyển dụng --}}
    <div class="col-xl-3 col-sm-6">
      <div class="card h-100 border-0 shadow-sm" style="border-radius: 12px; transition: transform 0.2s ease;">
        <div class="card-body p-3">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="text-muted fs-12 text-uppercase fw-semibold tracking-wider">Nhà tuyển dụng</span>
            <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: rgba(245, 158, 11, 0.12); color: #d97706;">
              <i class="ti ti-building fs-22"></i>
            </div>
          </div>
          <div class="d-flex align-items-baseline gap-2 mb-2">
            <h2 class="fw-bold mb-0 text-dark">{{ number_format($totalEmployers) }}</h2>
            <span class="text-muted fs-12">doanh nghiệp</span>
          </div>
          <div class="d-flex align-items-center gap-1.5 pt-1 border-top">
            @if ($pendingEmployers > 0)
              <span class="badge bg-danger-subtle text-danger fs-11 fw-medium px-2 py-1">
                {{ $pendingEmployers }} Chờ xác minh
              </span>
            @else
              <span class="badge bg-success-subtle text-success fs-11 fw-medium px-2 py-1">
                100% Hoạt động
              </span>
            @endif
            <a href="{{ route('admin.employer') }}" class="fs-11 text-decoration-none ms-auto text-primary">Quản lý &rarr;</a>
          </div>
        </div>
      </div>
    </div>

    {{-- Card 4: Hồ sơ ứng tuyển & AI Match --}}
    <div class="col-xl-3 col-sm-6">
      <div class="card h-100 border-0 shadow-sm" style="border-radius: 12px; transition: transform 0.2s ease;">
        <div class="card-body p-3">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="text-muted fs-12 text-uppercase fw-semibold tracking-wider">Lượt ứng tuyển</span>
            <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: rgba(147, 51, 234, 0.12); color: #9333ea;">
              <i class="ti ti-sparkles fs-22"></i>
            </div>
          </div>
          <div class="d-flex align-items-baseline gap-2 mb-2">
            <h2 class="fw-bold mb-0 text-dark">{{ number_format($totalApplications) }}</h2>
            <span class="text-muted fs-12">hồ sơ nộp</span>
          </div>
          <div class="d-flex align-items-center gap-1.5 pt-1 border-top">
            <span class="badge fs-11 fw-medium px-2 py-1" style="background: #f3e8ff; color: #9333ea; border: 1px solid #e9d5ff;">
              ✨ Khớp AI TB: {{ $avgAiMatch }}%
            </span>
            <span class="badge bg-light text-muted fs-11 ms-auto" title="Lượt lưu tin">
              {{ $totalSavedJobs }} lưu
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Row 2: Charts (Growth Trend Area Chart & Careers Donut Chart) --}}
  <div class="row g-3 mb-3">
    {{-- Col 8: Area Chart --}}
    <div class="col-xl-8">
      <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
        <div class="card-header bg-transparent border-bottom d-flex flex-wrap align-items-center justify-content-between py-3 px-3.5">
          <div>
            <h5 class="card-title mb-0 fw-semibold fs-15 text-dark">
              Xu hướng tuyển dụng & ứng tuyển
            </h5>
            <small class="text-muted fs-12">Thống kê số việc làm mới và hồ sơ nộp trong 7 ngày gần nhất</small>
          </div>
          <div class="d-flex align-items-center gap-2 mt-2 mt-sm-0">
            <span class="badge bg-light text-dark border px-2 py-1 fs-11">
              <span class="d-inline-block rounded-circle me-1" style="width: 8px; height: 8px; background: #00b14f;"></span>Việc làm
            </span>
            <span class="badge bg-light text-dark border px-2 py-1 fs-11">
              <span class="d-inline-block rounded-circle me-1" style="width: 8px; height: 8px; background: #0284c7;"></span>Hồ sơ nộp
            </span>
          </div>
        </div>
        <div class="card-body p-3">
          <div id="growth-trend-chart" style="min-height: 350px;"></div>
        </div>
      </div>
    </div>

    {{-- Col 4: Donut Chart --}}
    <div class="col-xl-4">
      <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
        <div class="card-header bg-transparent border-bottom d-flex align-items-center justify-content-between py-3 px-3.5">
          <div>
            <h5 class="card-title mb-0 fw-semibold fs-15 text-dark">
              Phân bố theo ngành nghề
            </h5>
            <small class="text-muted fs-12">Top lĩnh vực tuyển dụng hàng đầu</small>
          </div>
          <a href="{{ route('admin.career') }}" class="btn btn-sm btn-light fs-11 px-2 py-1">Xem tất cả</a>
        </div>
        <div class="card-body p-3 d-flex flex-column justify-content-center">
          <div id="career-donut-chart" style="min-height: 310px;"></div>
          <div class="mt-2 pt-2 border-top">
            <div class="d-flex justify-content-between text-muted fs-11">
              <span>Đang phân loại: <strong>{{ count($careerLabels) }} ngành chủ chốt</strong></span>
              <span>Tổng: <strong>{{ $totalJobs }} tin</strong></span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('customJs')
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // 1. Growth Trend Chart (Spline Area Chart)
      const trendDates = @json($trendDates);
      const trendJobs = @json($trendJobs);
      const trendApps = @json($trendApps);

      const trendOptions = {
        chart: {
          height: 350,
          type: 'area',
          toolbar: { show: false },
          parentHeightOffset: 0,
          fontFamily: 'Lexend, sans-serif'
        },
        series: [
          {
            name: 'Việc làm mới',
            data: trendJobs
          },
          {
            name: 'Hồ sơ ứng tuyển',
            data: trendApps
          }
        ],
        colors: ['#00b14f', '#0284c7'],
        stroke: {
          curve: 'smooth',
          width: [2.5, 2.5]
        },
        fill: {
          type: 'gradient',
          gradient: {
            shadeIntensity: 1,
            opacityFrom: 0.35,
            opacityTo: 0.05,
            stops: [0, 90, 100]
          }
        },
        dataLabels: { enabled: false },
        xaxis: {
          categories: trendDates,
          axisBorder: { show: false },
          axisTicks: { show: false },
          labels: {
            style: {
              colors: '#64748b',
              fontSize: '11px',
              fontFamily: 'Lexend, sans-serif'
            }
          }
        },
        yaxis: {
          min: 0,
          forceNiceScale: true,
          labels: {
            style: {
              colors: '#64748b',
              fontSize: '11px',
              fontFamily: 'Lexend, sans-serif'
            }
          }
        },
        grid: {
          borderColor: '#f1f5f9',
          strokeDashArray: 4,
          padding: { top: 0, right: 10, bottom: 0, left: 10 }
        },
        legend: {
          position: 'top',
          horizontalAlign: 'right',
          fontFamily: 'Lexend, sans-serif',
          labels: { colors: '#475569' }
        },
        tooltip: {
          theme: 'light',
          y: {
            formatter: function (val) {
              return val + ' lượt';
            }
          }
        }
      };

      const trendChart = new ApexCharts(document.querySelector("#growth-trend-chart"), trendOptions);
      trendChart.render();

      // 2. Career Distribution Donut Chart
      const careerLabels = @json($careerLabels);
      const careerSeries = @json($careerSeries);

      // Fallback if no career has jobs
      const hasCareerData = careerSeries && careerSeries.length > 0 && careerSeries.some(v => v > 0);
      const finalLabels = hasCareerData ? careerLabels : ['Chưa phân loại'];
      const finalSeries = hasCareerData ? careerSeries : [1];

      const donutOptions = {
        chart: {
          height: 310,
          type: 'donut',
          fontFamily: 'Lexend, sans-serif'
        },
        series: finalSeries,
        labels: finalLabels,
        colors: ['#00b14f', '#0284c7', '#f59e0b', '#8b5cf6', '#ec4899', '#64748b'],
        plotOptions: {
          pie: {
            donut: {
              size: '68%',
              labels: {
                show: true,
                total: {
                  show: true,
                  label: 'Tổng tin',
                  fontSize: '13px',
                  fontWeight: 600,
                  color: '#475569',
                  formatter: function (w) {
                    return hasCareerData ? w.globals.seriesTotals.reduce((a, b) => a + b, 0) : '0';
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
          fontSize: '11px',
          fontFamily: 'Lexend, sans-serif',
          labels: { colors: '#475569' },
          itemMargin: { horizontal: 6, vertical: 3 }
        },
        stroke: { width: 2, colors: ['#ffffff'] },
        tooltip: {
          theme: 'light',
          y: {
            formatter: function (val) {
              return val + ' việc làm';
            }
          }
        }
      };

      const donutChart = new ApexCharts(document.querySelector("#career-donut-chart"), donutOptions);
      donutChart.render();
    });
  </script>
@endsection
