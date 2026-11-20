@extends('admin.admin_master')

@section('content')
  <div class="page-title-head d-flex align-items-sm-center flex-sm-row flex-column gap-2 mb-3">
    <div class="flex-grow-1">
      <h4 class="fs-18 fw-semibold mb-1">Ngân hàng câu hỏi Trắc nghiệm MBTI</h4>
      <p class="text-muted fs-12 mb-0">Quản lý các câu hỏi phân loại 4 cặp tính cách (E-I, S-N, T-F, J-P) dùng cho công cụ định hướng nghề nghiệp của TopWork.</p>
    </div>

    <div class="d-flex align-items-center gap-2">
      <a href="{{ route('tools.mbti') }}" target="_blank" class="btn btn-sm btn-outline-info">
        <i class="ti ti-external-link me-1"></i>Xem trang trắc nghiệm
      </a>
      <a href="{{ route('admin.mbtiQuestions.create') }}" class="btn btn-sm btn-success">
        <i class="ti ti-plus me-1"></i>Thêm câu hỏi mới
      </a>
    </div>
  </div>

  {{-- Thống kê số lượng theo 4 trục MBTI --}}
  <div class="row g-3 mb-3">
    <div class="col-md-3 col-sm-6">
      <div class="card mb-0 border shadow-none" style="border-left: 4px solid #6366f1 !important;">
        <div class="card-body p-3">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <p class="text-muted fs-12 mb-1 fw-medium">Trục E - I (Năng lượng)</p>
              <h4 class="mb-0 fs-20 fw-bold text-primary">{{ $counts['EI'] }} <span class="fs-12 fw-normal text-muted">câu hỏi</span></h4>
            </div>
            <span class="badge bg-primary-subtle text-primary rounded-pill p-2 fs-14">
              E - I
            </span>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 col-sm-6">
      <div class="card mb-0 border shadow-none" style="border-left: 4px solid #0284c7 !important;">
        <div class="card-body p-3">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <p class="text-muted fs-12 mb-1 fw-medium">Trục S - N (Nhận thức)</p>
              <h4 class="mb-0 fs-20 fw-bold text-info">{{ $counts['SN'] }} <span class="fs-12 fw-normal text-muted">câu hỏi</span></h4>
            </div>
            <span class="badge bg-info-subtle text-info rounded-pill p-2 fs-14">
              S - N
            </span>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 col-sm-6">
      <div class="card mb-0 border shadow-none" style="border-left: 4px solid #10b981 !important;">
        <div class="card-body p-3">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <p class="text-muted fs-12 mb-1 fw-medium">Trục T - F (Quyết định)</p>
              <h4 class="mb-0 fs-20 fw-bold text-success">{{ $counts['TF'] }} <span class="fs-12 fw-normal text-muted">câu hỏi</span></h4>
            </div>
            <span class="badge bg-success-subtle text-success rounded-pill p-2 fs-14">
              T - F
            </span>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 col-sm-6">
      <div class="card mb-0 border shadow-none" style="border-left: 4px solid #f59e0b !important;">
        <div class="card-body p-3">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <p class="text-muted fs-12 mb-1 fw-medium">Trục J - P (Lối sống)</p>
              <h4 class="mb-0 fs-20 fw-bold text-warning">{{ $counts['JP'] }} <span class="fs-12 fw-normal text-muted">câu hỏi</span></h4>
            </div>
            <span class="badge bg-warning-subtle text-warning rounded-pill p-2 fs-14">
              J - P
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Bộ lọc & Tìm kiếm --}}
  @php
    $currentAxis = request('axis', 'all') ?: 'all';
  @endphp
  <div class="card mb-3 border shadow-none">
    <div class="card-body p-3">
      <div class="row g-2 align-items-center">
        <div class="col-lg-7 col-12">
          <div class="d-flex flex-wrap gap-1 align-items-center">
            <span class="fs-12 fw-semibold text-muted me-2">Nhóm trục:</span>
            <a href="{{ route('admin.mbtiQuestions.index', array_merge(request()->except('axis', 'page'), ['axis' => 'all'])) }}"
              class="btn btn-xs px-2 py-1 {{ $currentAxis === 'all' ? 'btn-dark' : 'btn-light border' }}">
              Tất cả ({{ $counts['total'] }})
            </a>
            <a href="{{ route('admin.mbtiQuestions.index', array_merge(request()->except('page'), ['axis' => 'EI'])) }}"
              class="btn btn-xs px-2 py-1 {{ $currentAxis === 'EI' ? 'btn-primary' : 'btn-light border text-primary' }}">
              E - I ({{ $counts['EI'] }})
            </a>
            <a href="{{ route('admin.mbtiQuestions.index', array_merge(request()->except('page'), ['axis' => 'SN'])) }}"
              class="btn btn-xs px-2 py-1 {{ $currentAxis === 'SN' ? 'btn-info text-white' : 'btn-light border text-info' }}">
              S - N ({{ $counts['SN'] }})
            </a>
            <a href="{{ route('admin.mbtiQuestions.index', array_merge(request()->except('page'), ['axis' => 'TF'])) }}"
              class="btn btn-xs px-2 py-1 {{ $currentAxis === 'TF' ? 'btn-success' : 'btn-light border text-success' }}">
              T - F ({{ $counts['TF'] }})
            </a>
            <a href="{{ route('admin.mbtiQuestions.index', array_merge(request()->except('page'), ['axis' => 'JP'])) }}"
              class="btn btn-xs px-2 py-1 {{ $currentAxis === 'JP' ? 'btn-warning text-white' : 'btn-light border text-warning' }}">
              J - P ({{ $counts['JP'] }})
            </a>
          </div>
        </div>

        <div class="col-lg-5 col-12">
          <form action="{{ route('admin.mbtiQuestions.index') }}" method="GET" class="d-flex gap-2 justify-content-lg-end">
            @if (request()->filled('axis') && request('axis') !== 'all')
              <input type="hidden" name="axis" value="{{ request('axis') }}">
            @endif
            <select name="status" class="form-select form-select-sm" style="width: 140px;" onchange="this.form.submit()">
              <option value="all">-- Trạng thái --</option>
              <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Đang hiển thị</option>
              <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Tạm ẩn</option>
            </select>
            <input type="text" class="form-control form-control-sm" name="keyword"
              placeholder="Tìm nội dung câu hỏi, đáp án..."
              value="{{ request('keyword') }}">
            <button type="submit" class="btn btn-sm btn-success">
              <i class="ti ti-search"></i>
            </button>
            @if (request()->filled('keyword') || (request()->filled('status') && request('status') !== 'all') || (request()->filled('axis') && request('axis') !== 'all'))
              <a href="{{ route('admin.mbtiQuestions.index') }}" class="btn btn-sm btn-outline-secondary" title="Xóa lọc">
                <i class="ti ti-refresh"></i>
              </a>
            @endif
          </form>
        </div>
      </div>
    </div>
  </div>

  {{-- Bảng danh sách câu hỏi --}}
  <div class="card">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover table-centered mb-0 align-middle">
          <thead class="table-light">
            <tr>
              <th style="width: 50px;" class="text-center"># Thứ tự</th>
              <th style="width: 100px;" class="text-center">Trục MBTI</th>
              <th>Nội dung câu hỏi</th>
              <th style="width: 250px;">Đáp án A</th>
              <th style="width: 250px;">Đáp án B</th>
              <th style="width: 110px;" class="text-center">Trạng thái</th>
              <th style="width: 120px;" class="text-center">Thao tác</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($questions as $q)
              @php
                $axisBadgeClass = match($q->axis) {
                  'EI' => 'bg-primary-subtle text-primary border-primary',
                  'SN' => 'bg-info-subtle text-info border-info',
                  'TF' => 'bg-success-subtle text-success border-success',
                  'JP' => 'bg-warning-subtle text-warning border-warning',
                  default => 'bg-secondary-subtle text-secondary',
                };
              @endphp
              <tr>
                <td class="text-center fw-bold text-muted">
                  {{ $q->sort_order }}
                </td>

                <td class="text-center">
                  <span class="badge border {{ $axisBadgeClass }} px-2 py-1 fs-12 fw-semibold">
                    {{ $q->axis }}
                  </span>
                  <div class="text-muted" style="font-size: 10.5px; margin-top: 2px;">
                    @if ($q->axis === 'EI') Hướng ngoại / nội
                    @elseif ($q->axis === 'SN') Thực tế / Trực giác
                    @elseif ($q->axis === 'TF') Lý trí / Cảm xúc
                    @elseif ($q->axis === 'JP') Kỷ luật / Linh hoạt
                    @endif
                  </div>
                </td>

                <td>
                  <div class="fw-semibold text-dark fs-13" style="line-height: 1.45;">
                    {{ $q->question }}
                  </div>
                  <div class="text-muted mt-1" style="font-size: 11px;">
                    ID: #{{ $q->id }} | Cập nhật: {{ $q->updated_at ? $q->updated_at->format('d/m/Y H:i') : 'Mặc định' }}
                  </div>
                </td>

                <td>
                  <div class="p-2 rounded bg-light border" style="font-size: 12.5px;">
                    <div class="d-flex align-items-center gap-1 mb-1">
                      <span class="badge bg-success px-1.5 py-0.5 fs-10 fw-bold">A</span>
                      <span class="badge bg-secondary-subtle text-dark fs-10">[{{ $q->option_a_value }}]</span>
                    </div>
                    <div class="text-muted text-break" style="line-height: 1.35;">{{ $q->option_a_text }}</div>
                  </div>
                </td>

                <td>
                  <div class="p-2 rounded bg-light border" style="font-size: 12.5px;">
                    <div class="d-flex align-items-center gap-1 mb-1">
                      <span class="badge bg-info px-1.5 py-0.5 fs-10 fw-bold">B</span>
                      <span class="badge bg-secondary-subtle text-dark fs-10">[{{ $q->option_b_value }}]</span>
                    </div>
                    <div class="text-muted text-break" style="line-height: 1.35;">{{ $q->option_b_text }}</div>
                  </div>
                </td>

                <td class="text-center">
                  <form action="{{ route('admin.mbtiQuestions.toggleStatus', $q->id) }}" method="POST" class="d-inline">
                    @csrf
                    @if ($q->is_active)
                      <button type="submit" class="btn btn-xs btn-success rounded-pill px-2" title="Nhấn để tạm ẩn câu hỏi">
                        <i class="ti ti-check me-1"></i>Hiển thị
                      </button>
                    @else
                      <button type="submit" class="btn btn-xs btn-outline-secondary rounded-pill px-2" title="Nhấn để kích hoạt hiển thị">
                        <i class="ti ti-eye-off me-1"></i>Tạm ẩn
                      </button>
                    @endif
                  </form>
                </td>

                <td class="text-center">
                  <div class="d-inline-flex gap-1">
                    <a href="{{ route('admin.mbtiQuestions.edit', $q->id) }}" class="btn btn-sm btn-outline-primary px-2" title="Chỉnh sửa câu hỏi">
                      <i class="ti ti-edit"></i>
                    </a>

                    <form action="{{ route('admin.mbtiQuestions.destroy', $q->id) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Bạn có chắc chắn muốn xóa câu hỏi trắc nghiệm này?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-outline-danger px-2" title="Xóa câu hỏi">
                        <i class="ti ti-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="text-center py-5 text-muted">
                  <div class="mb-2"><i class="ti ti-file-search fs-36 text-muted"></i></div>
                  <p class="mb-0">Không tìm thấy câu hỏi trắc nghiệm MBTI nào phù hợp.</p>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($questions->hasPages())
        <div class="p-3 border-top d-flex justify-content-end">
          {{ $questions->links() }}
        </div>
      @endif
    </div>
  </div>
@endsection
