@extends('admin.admin_master')

@section('content')
  {{-- Page Header --}}
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
    <div>
      <h3 class="fw-bold mb-1 text-dark" style="letter-spacing: -0.02em;">AI Sàng lọc &amp; Phân tích Kho CV</h3>
      <p class="text-muted fs-13 mb-0">
        Đối chiếu tự động từng tin tuyển dụng đang mở với toàn bộ <strong>{{ number_format($totalPoolResumes) }} CV Online</strong> trong kho ứng viên để đo độ phù hợp.
      </p>
    </div>
    <a href="{{ route('admin.home') }}" class="btn btn-sm btn-light border px-3 py-2 fw-medium">
      <i class="ti ti-arrow-left me-1"></i>Về Tổng quan
    </a>
  </div>

  {{-- Job Selector Card --}}
  <div class="card ap-card mb-3">
    <div class="card-body p-3">
      <form action="{{ route('admin.aiTalentMatch') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-lg-6">
          <label class="form-label fs-12 fw-semibold text-muted mb-1">Chọn công việc đang tuyển cần AI quét kho CV</label>
          <select name="job_id" class="form-select" onchange="this.form.submit()">
            @forelse ($activeJobs as $j)
              <option value="{{ $j->id }}" {{ $selectedJob && $selectedJob->id === $j->id ? 'selected' : '' }}>
                [#{{ $j->id }}] {{ $j->title }} — {{ $j->company_name ?: ($j->user->company_name ?? 'Doanh nghiệp') }} ({{ $j->province ?: 'Toàn quốc' }})
              </option>
            @empty
              <option value="">Chưa có tin tuyển dụng đang hoạt động</option>
            @endforelse
          </select>
        </div>
        <div class="col-lg-3">
          <label class="form-label fs-12 fw-semibold text-muted mb-1">Lọc theo mức độ phù hợp</label>
          <select name="tier" class="form-select" onchange="this.form.submit()">
            <option value="all" {{ $tierFilter === 'all' ? 'selected' : '' }}>Tất cả CV trong kho</option>
            <option value="matched" {{ $tierFilter === 'matched' ? 'selected' : '' }}>Chỉ CV phù hợp (&ge; 55%)</option>
            <option value="high" {{ $tierFilter === 'high' ? 'selected' : '' }}>Rất phù hợp (&ge; 75%)</option>
            <option value="medium" {{ $tierFilter === 'medium' ? 'selected' : '' }}>Tiềm năng (55% – 74%)</option>
          </select>
        </div>
        <div class="col-lg-3 d-grid">
          <button type="submit" class="btn btn-ap-emerald py-2">
            <i class="ti ti-sparkles me-1"></i>Quét kho CV ngay
          </button>
        </div>
      </form>
    </div>
  </div>

  @if ($selectedJob && $analysis)
    @php
      $filteredCandidates = array_values(array_filter($analysis['candidates'], function ($item) use ($tierFilter) {
        if ($tierFilter === 'high') return $item['tier'] === 'high';
        if ($tierFilter === 'medium') return $item['tier'] === 'medium';
        if ($tierFilter === 'matched') return $item['tier'] === 'high' || $item['tier'] === 'medium';
        return true;
      }));
    @endphp

    {{-- Summary KPIs for Selected Job --}}
    <div class="row g-3 mb-3">
      <div class="col-xl-3 col-sm-6">
        <div class="card ap-card h-100">
          <div class="card-body p-3">
            <div class="fs-12 text-muted fw-semibold">Tổng kho CV đã quét</div>
            <div class="fs-28 fw-bold text-dark mt-1">{{ number_format($analysis['total_pool']) }}</div>
            <div class="fs-11 text-muted mt-1">CV Online của ứng viên đang hoạt động</div>
          </div>
        </div>
      </div>
      <div class="col-xl-3 col-sm-6">
        <div class="card ap-card h-100" style="border-left: 4px solid #10b981 !important;">
          <div class="card-body p-3">
            <div class="fs-12 text-muted fw-semibold">CV phù hợp (&ge; 55%)</div>
            <div class="d-flex align-items-baseline gap-2 mt-1">
              <span class="fs-28 fw-bold text-success">{{ number_format($analysis['matched_count']) }}</span>
              <span class="badge bg-success-subtle text-success fs-12">{{ $analysis['match_rate'] }}% kho CV</span>
            </div>
            <div class="fs-11 text-muted mt-1">Điểm trung bình nhóm phù hợp: <strong>{{ $analysis['avg_matched_score'] }}%</strong></div>
          </div>
        </div>
      </div>
      <div class="col-xl-3 col-sm-6">
        <div class="card ap-card h-100" style="border-left: 4px solid #0284c7 !important;">
          <div class="card-body p-3">
            <div class="fs-12 text-muted fw-semibold">Rất phù hợp (&ge; 75%)</div>
            <div class="fs-28 fw-bold text-primary mt-1">{{ number_format($analysis['high_count']) }}</div>
            <div class="fs-11 text-muted mt-1">Ứng viên ưu tiên mời phỏng vấn sớm</div>
          </div>
        </div>
      </div>
      <div class="col-xl-3 col-sm-6">
        <div class="card ap-card h-100" style="border-left: 4px solid #f59e0b !important;">
          <div class="card-body p-3">
            <div class="fs-12 text-muted fw-semibold">Tiềm năng (55% – 74%)</div>
            <div class="fs-28 fw-bold text-warning mt-1">{{ number_format($analysis['medium_count']) }}</div>
            <div class="fs-11 text-muted mt-1">Ít phù hợp (&lt;55%): {{ number_format($analysis['low_count']) }} CV</div>
          </div>
        </div>
      </div>
    </div>

    {{-- Gemini AI Executive Insight Panel --}}
    <div class="card ap-card mb-3" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.06) 0%, rgba(2, 132, 199, 0.05) 100%);">
      <div class="card-body p-3">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
          <div>
            <h6 class="fw-bold mb-0 text-dark">
              <i class="ti ti-sparkles text-success me-1"></i>
              Nhận định chuyên sâu từ AI cho vị trí: <span class="text-primary">{{ $selectedJob->title }}</span>
            </h6>
            @if (!empty($analysis['job_skills']))
              <div class="d-flex flex-wrap gap-1 mt-1.5">
                <span class="fs-11 text-muted me-1">Kỹ năng trích xuất từ JD:</span>
                @foreach ($analysis['job_skills'] as $jsk)
                  <span class="badge bg-white text-dark border fs-11 fw-medium">{{ $jsk }}</span>
                @endforeach
              </div>
            @endif
          </div>
          <button type="button" id="btnDeepAnalyze" data-job-id="{{ $selectedJob->id }}" class="btn btn-sm btn-ap-emerald px-3 py-2">
            <i class="ti ti-wand me-1"></i>Phân tích sâu bằng Gemini AI
          </button>
        </div>
        <div id="aiDeepResult" class="d-none mt-2 p-3 rounded-3 bg-white border fs-13" style="white-space: pre-line; line-height: 1.65;"></div>
      </div>
    </div>

    <div class="row g-3">
      {{-- Left Col 8: Ranked CV List --}}
      <div class="col-xl-8">
        <div class="card ap-card h-100">
          <div class="card-header bg-transparent border-bottom py-3 px-3 d-flex align-items-center justify-content-between">
            <div>
              <h5 class="card-title mb-0 fw-bold fs-15 text-dark">Danh sách CV xếp hạng theo độ phù hợp ({{ count($filteredCandidates) }})</h5>
              <small class="text-muted fs-12">Tự động chấm điểm theo chức danh, kỹ năng, địa điểm và độ hoàn thiện hồ sơ</small>
            </div>
          </div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                <thead>
                  <tr>
                    <th class="ps-3">Ứng viên &amp; Chức danh CV</th>
                    <th style="width: 145px;">Độ khớp AI</th>
                    <th>Kỹ năng khớp / Còn thiếu</th>
                    <th class="text-end pe-3">Hồ sơ</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse ($filteredCandidates as $item)
                    @php
                      $cv = $item['resume'];
                      $name = $cv->fullname ?: ($cv->user->fullname ?? 'Ứng viên');
                      $score = $item['score'];
                      $barColor = $score >= 75 ? '#10b981' : ($score >= 55 ? '#0284c7' : '#94a3b8');
                      $badgeCls = $score >= 75 ? 'bg-success-subtle text-success' : ($score >= 55 ? 'bg-info-subtle text-info' : 'bg-secondary-subtle text-secondary');
                    @endphp
                    <tr>
                      <td class="ps-3" style="max-width: 240px;">
                        <div class="fw-semibold text-dark text-truncate">{{ $name }}</div>
                        <div class="fs-12 text-success text-truncate">{{ $cv->candidate_title ?: ($cv->title ?: 'CV Online') }}</div>
                        <div class="fs-11 text-muted mt-0.5">
                          <i class="ti ti-map-pin me-0.5"></i>{{ $cv->address ?: ($cv->user->province ?? 'Việt Nam') }}
                          @if ($item['already_applied'])
                            <span class="badge bg-primary-subtle text-primary fs-10 ms-1">Đã nộp đơn</span>
                          @endif
                          @if ($item['already_invited'])
                            <span class="badge bg-warning-subtle text-warning fs-10 ms-1">Đã mời</span>
                          @endif
                        </div>
                      </td>
                      <td>
                        <div class="d-flex align-items-center justify-content-between mb-1">
                          <span class="badge {{ $badgeCls }} fw-bold fs-12">{{ $score }}%</span>
                          <span class="fs-10 text-muted">
                            {{ $score >= 75 ? 'Rất khớp' : ($score >= 55 ? 'Phù hợp' : 'Thấp') }}
                          </span>
                        </div>
                        <div class="progress" style="height: 6px; border-radius: 99px;">
                          <div class="progress-bar" style="width: {{ $score }}%; background: {{ $barColor }};"></div>
                        </div>
                      </td>
                      <td style="max-width: 260px;">
                        <div class="d-flex flex-wrap gap-1">
                          @foreach ($item['matched_skills'] as $ms)
                            <span class="badge bg-success-subtle text-success border border-success-subtle fs-10">&check; {{ $ms }}</span>
                          @endforeach
                          @foreach (array_slice($item['missing_skills'], 0, 2) as $miss)
                            <span class="badge bg-light text-muted border fs-10">Thiếu: {{ $miss }}</span>
                          @endforeach
                          @if (empty($item['matched_skills']) && !empty($item['cv_skills']))
                            @foreach (array_slice($item['cv_skills'], 0, 3) as $cs)
                              <span class="badge bg-light text-dark border fs-10">{{ $cs }}</span>
                            @endforeach
                          @endif
                        </div>
                      </td>
                      <td class="text-end pe-3 text-nowrap">
                        <a href="{{ route('cv.preview', $cv->id) }}" target="_blank" class="btn btn-sm btn-light border px-2.5 py-1 fs-12">
                          <i class="ti ti-eye me-1"></i>Xem CV
                        </a>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="4" class="text-center py-4 text-muted fs-13">
                        Không có CV nào đạt bộ lọc hiện tại. Hãy chọn "Tất cả CV trong kho" để xem toàn bộ.
                      </td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      {{-- Right Col 4: Job Supply Matrix (Tất cả tin đang mở & số CV phù hợp) --}}
      <div class="col-xl-4">
        <div class="card ap-card h-100">
          <div class="card-header bg-transparent border-bottom py-3 px-3">
            <h5 class="card-title mb-0 fw-bold fs-15 text-dark">Tổng quan nguồn CV theo tin tuyển</h5>
            <small class="text-muted fs-12">Nhấp vào từng vị trí để xem danh sách CV khớp</small>
          </div>
          <div class="card-body p-0">
            <div class="list-group list-group-flush">
              @foreach ($jobMatrixJobs as $mj)
                @php
                  $mInfo = $jobMatrixMap[$mj->id] ?? ['matched_count' => 0, 'total_pool' => $totalPoolResumes, 'high_count' => 0];
                  $isActive = $selectedJob && $selectedJob->id === $mj->id;
                @endphp
                <a href="{{ route('admin.aiTalentMatch', ['job_id' => $mj->id]) }}"
                  class="list-group-item list-group-item-action py-2.5 px-3 {{ $isActive ? 'bg-success-subtle bg-opacity-25 border-start border-success border-3' : '' }}">
                  <div class="d-flex justify-content-between align-items-start gap-2">
                    <div class="overflow-hidden">
                      <div class="fw-semibold fs-13 text-dark text-truncate">{{ $mj->title }}</div>
                      <div class="fs-11 text-muted text-truncate">{{ $mj->company_name ?: ($mj->user->company_name ?? 'Doanh nghiệp') }}</div>
                    </div>
                    <span class="badge {{ $mInfo['matched_count'] > 0 ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }} fs-11 text-nowrap flex-shrink-0">
                      {{ $mInfo['matched_count'] }} CV khớp
                    </span>
                  </div>
                </a>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </div>
  @else
    <div class="card ap-card">
      <div class="card-body p-5 text-center text-muted">
        <i class="ti ti-briefcase-off fs-36 d-block mb-2"></i>
        Hiện chưa có tin tuyển dụng đang hoạt động để chạy phân tích AI.
      </div>
    </div>
  @endif
@endsection

@section('customJs')
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var btn = document.getElementById('btnDeepAnalyze');
      var box = document.getElementById('aiDeepResult');
      if (!btn || !box) return;

      btn.addEventListener('click', function () {
        var jobId = this.getAttribute('data-job-id');
        var origHtml = this.innerHTML;
        this.disabled = true;
        this.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Đang phân tích...';

        fetch("{{ route('admin.aiTalentMatch.deepAnalyze') }}", {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: JSON.stringify({ job_id: jobId })
        })
          .then(function (r) { return r.json(); })
          .then(function (data) {
            var tag = data.source === 'gemini'
              ? '<span class="badge bg-primary-subtle text-primary mb-2">Nguồn: Google Gemini AI</span>\n'
              : '<span class="badge bg-success-subtle text-success mb-2">Nguồn: Bộ máy phân tích ATS nội bộ</span>\n';
            box.innerHTML = tag + '<div>' + String(data.summary || '').replace(/</g, '&lt;').replace(/>/g, '&gt;') + '</div>';
            box.classList.remove('d-none');
          })
          .catch(function () {
            box.innerHTML = '<span class="text-danger">Không thể kết nối máy chủ phân tích lúc này. Vui lòng thử lại.</span>';
            box.classList.remove('d-none');
          })
          .finally(function () {
            btn.disabled = false;
            btn.innerHTML = origHtml;
          });
      });
    });
  </script>
@endsection
