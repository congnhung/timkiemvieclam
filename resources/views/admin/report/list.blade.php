@extends('admin.admin_master')

@section('content')
  <div class="page-title-head d-flex align-items-sm-center flex-sm-row flex-column gap-2 mb-3">
    <div class="flex-grow-1">
      <h4 class="fs-18 fw-semibold mb-1">Quản lý báo cáo tin vi phạm</h4>
      <p class="text-muted fs-12 mb-0">Kiểm duyệt phản ánh từ ứng viên về tin tuyển dụng nghi ngờ lừa đảo, thu phí hoặc sai sự thật.</p>
    </div>

    <form action="{{ route('admin.reports') }}" method="GET" class="row row-cols-lg-auto g-2 align-items-center">
      @if (request()->filled('status') && request('status') !== 'all')
        <input type="hidden" name="status" value="{{ request('status') }}">
      @endif
      <div class="col">
        <input type="text" class="form-control form-control-sm" name="keyword"
          placeholder="Tìm theo tin đăng, công ty, người báo cáo..."
          value="{{ request('keyword') }}" style="min-width: 230px;">
      </div>
      <div class="col">
        <button type="submit" class="btn btn-sm btn-success">
          <i class="ti ti-search me-1"></i>Tìm kiếm
        </button>
      </div>
      @if (request()->filled('keyword') || (request()->filled('status') && request('status') !== 'all'))
        <div class="col">
          <a href="{{ route('admin.reports') }}" class="btn btn-sm btn-outline-secondary">Xóa lọc</a>
        </div>
      @endif
    </form>
  </div>

  {{-- Tabs lọc trạng thái --}}
  @php
    $currentStatus = request('status', 'all') ?: 'all';
  @endphp
  <div class="row mb-3">
    <div class="col-12">
      <div class="d-flex flex-wrap gap-2 align-items-center">
        <a href="{{ route('admin.reports', array_merge(request()->except('status', 'page'), ['status' => 'all'])) }}"
          class="btn btn-sm {{ $currentStatus === 'all' ? 'btn-primary' : 'btn-light border' }}">
          Tất cả báo cáo
          <span class="badge {{ $currentStatus === 'all' ? 'bg-white text-primary' : 'bg-secondary-subtle text-dark' }} ms-1">{{ $allCount ?? 0 }}</span>
        </a>

        <a href="{{ route('admin.reports', array_merge(request()->except('page'), ['status' => 'pending'])) }}"
          class="btn btn-sm {{ $currentStatus === 'pending' ? 'btn-danger' : 'btn-outline-danger' }}">
          Chờ xử lý
          <span class="badge {{ $currentStatus === 'pending' ? 'bg-white text-danger' : 'bg-danger text-white' }} ms-1">{{ $pendingCount ?? 0 }}</span>
        </a>

        <a href="{{ route('admin.reports', array_merge(request()->except('page'), ['status' => 'resolved'])) }}"
          class="btn btn-sm {{ $currentStatus === 'resolved' ? 'btn-success' : 'btn-outline-success' }}">
          Đã xử lý
          <span class="badge {{ $currentStatus === 'resolved' ? 'bg-white text-success' : 'bg-success text-white' }} ms-1">{{ $resolvedCount ?? 0 }}</span>
        </a>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-12">
      <div class="card border-0 shadow-sm">
        <div class="card-header border-bottom border-dashed d-flex align-items-center justify-content-between">
          <h4 class="header-title mb-0">Danh sách báo cáo vi phạm</h4>
          @if (($pendingCount ?? 0) > 0)
            <span class="badge bg-danger-subtle text-danger fs-12 px-2.5 py-1 rounded-pill fw-semibold">
              <i class="ti ti-alert-triangle me-1"></i>Có {{ $pendingCount }} báo cáo chờ kiểm duyệt
            </span>
          @endif
        </div>

        <div class="card-body p-0">
          <div class="table-responsive">
            @if ($reports->isNotEmpty())
              <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                  <tr>
                    <th class="ps-3" style="width: 38px;">#</th>
                    <th style="min-width: 170px;">Tin bị báo cáo</th>
                    <th style="min-width: 190px;">Lý do & Nội dung</th>
                    <th style="min-width: 145px;">Người báo cáo</th>
                    <th style="width: 1%;">Trạng thái</th>
                    <th style="width: 1%;">Thời gian</th>
                    <th class="text-end pe-3" style="min-width: 195px;">Thao tác xử lý</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($reports as $idx => $report)
                    <tr>
                      <td class="ps-3 text-muted fs-12">{{ $reports->firstItem() + $idx }}</td>

                      {{-- Tin bị báo cáo & Công ty --}}
                      <td>
                        <div class="d-flex flex-wrap align-items-center gap-1.5">
                          @if ($report->job && $report->job_id)
                            <a href="{{ route('admin.edit.job', $report->job_id) }}"
                              class="fw-bold text-dark text-decoration-none hover-primary fs-13"
                              title="Mở trang duyệt tin trong Admin">
                              {{ $report->job_title }}
                            </a>
                            <a href="{{ route('jobDetail', $report->job_id) }}" target="_blank"
                              class="text-primary text-decoration-none fs-13" title="Xem tin trên trang chủ">
                              <i class="ti ti-external-link"></i>
                            </a>
                          @else
                            <span class="fw-semibold text-muted">{{ $report->job_title }}</span>
                          @endif
                        </div>

                        <div class="fs-12 text-muted mt-1 d-flex flex-wrap align-items-center gap-1.5">
                          <span>
                            <i class="ti ti-building me-1 text-secondary"></i>
                            @if ($report->employer && $report->employer_id)
                              <a href="{{ route('admin.edit.employer', $report->employer_id) }}" class="text-secondary text-decoration-underline">
                                {{ $report->company_name }}
                              </a>
                            @else
                              {{ $report->company_name }}
                            @endif
                          </span>

                          @if ($report->job)
                            @if ((int) $report->job->status === 2)
                              <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle fs-10">Tin đã khóa</span>
                            @elseif ((int) $report->job->status === 1)
                              <span class="badge bg-success-subtle text-success border border-success-subtle fs-10">Tin đang mở</span>
                            @else
                              <span class="badge bg-warning-subtle text-warning border border-warning-subtle fs-10">Tin chờ duyệt</span>
                            @endif
                          @else
                            <span class="badge bg-light text-muted border fs-10">Tin đã xóa</span>
                          @endif

                          @if ($report->employer && (int) $report->employer->status === 2)
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle fs-10">NTD đã khóa</span>
                          @endif
                        </div>
                      </td>

                      {{-- Lý do & Nội dung --}}
                      <td>
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 mb-1 fw-semibold">
                          <i class="ti ti-flag me-1"></i>{{ $report->reason }}
                        </span>
                        <div class="text-dark fs-12 mt-1" style="max-width: 240px; white-space: pre-line; line-height: 1.45;">{{ $report->details }}</div>
                      </td>

                      {{-- Người báo cáo --}}
                      <td>
                        <div class="fw-semibold text-dark fs-13 text-nowrap">
                          <i class="ti ti-user me-1 text-secondary"></i>{{ $report->reporter_name }}
                        </div>
                        @if (!empty($report->reporter_email))
                          <div class="fs-12 text-muted mt-0.5 text-nowrap">
                            <a href="mailto:{{ $report->reporter_email }}" class="text-muted text-decoration-none">
                              <i class="ti ti-mail me-1"></i>{{ $report->reporter_email }}
                            </a>
                          </div>
                        @endif
                      </td>

                      {{-- Trạng thái xử lý --}}
                      <td class="text-nowrap">
                        @if (!$report->is_resolved)
                          <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 fw-bold">
                            <i class="ti ti-clock me-1"></i>Chờ xử lý
                          </span>
                        @else
                          @if ($report->resolution === 'Đã khóa tin' || $report->resolution === 'Đã khóa NTD')
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 fw-semibold">
                              <i class="ti ti-lock me-1"></i>{{ $report->resolution }}
                            </span>
                          @else
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fw-semibold">
                              <i class="ti ti-circle-check me-1"></i>{{ $report->resolution }}
                            </span>
                          @endif
                          <div class="fs-11 text-muted mt-1">
                            {{ \Carbon\Carbon::parse($report->read_at)->format('H:i d/m/Y') }}
                          </div>
                        @endif
                      </td>

                      {{-- Thời gian gửi --}}
                      <td class="text-nowrap">
                        <div class="fs-12 text-dark">{{ \Carbon\Carbon::parse($report->created_at)->format('d/m/Y') }}</div>
                        <div class="fs-11 text-muted">{{ \Carbon\Carbon::parse($report->created_at)->format('H:i') }} &bull; {{ \Carbon\Carbon::parse($report->created_at)->diffForHumans() }}</div>
                      </td>

                      {{-- Thao tác 1-click --}}
                      <td class="text-end pe-3">
                        <div class="d-inline-flex flex-wrap justify-content-end gap-1">
                          <form action="{{ route('admin.reports.lockJob', $report->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-warning py-1 px-2 fw-semibold"
                              title="Khóa tin tuyển dụng vi phạm (status = 2)">
                              <i class="ti ti-lock me-0.5"></i>Khóa tin
                            </button>
                          </form>

                          <form action="{{ route('admin.reports.lockEmployer', $report->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-danger py-1 px-2 fw-semibold"
                              title="Khóa tài khoản Nhà tuyển dụng & toàn bộ tin đăng">
                              <i class="ti ti-user-off me-0.5"></i>Khóa NTD
                            </button>
                          </form>

                          <form action="{{ route('admin.reports.resolve', $report->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-success py-1 px-2 fw-semibold"
                              title="Đánh dấu đã kiểm tra (không khóa)">
                              <i class="ti ti-check me-0.5"></i>Đã kiểm tra
                            </button>
                          </form>

                          <form action="{{ route('admin.reports.destroy', $report->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="delete btn btn-sm btn-light border py-1 px-2 text-danger"
                              title="Xóa báo cáo">
                              <i class="ti ti-trash me-0.5"></i>Xóa
                            </button>
                          </form>
                        </div>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            @else
              <div class="text-center py-5">
                <i class="ti ti-shield-check fs-36 text-success d-block mb-2"></i>
                <h6 class="fw-semibold text-dark mb-1">Không có báo cáo vi phạm nào</h6>
                <p class="text-muted fs-12 mb-0">Hiện chưa có tin tuyển dụng nào bị báo cáo trong danh mục này.</p>
              </div>
            @endif
          </div>

          @if ($reports->hasPages())
            <div class="d-flex justify-content-between align-items-center px-3 py-3 border-top">
              <div class="text-muted fs-12">
                Hiển thị {{ $reports->firstItem() }} - {{ $reports->lastItem() }} trên tổng số {{ $reports->total() }} báo cáo
              </div>
              <div>
                {{ $reports->links('pagination::bootstrap-5') }}
              </div>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
@endsection
