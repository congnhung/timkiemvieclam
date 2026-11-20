@extends('admin.admin_master')
@section('content')
  <div class="page-title-head d-flex align-items-sm-center flex-sm-row flex-column gap-2">
    <div class="flex-grow-1">
      <h4 class="fs-18 fw-semibold mb-0">Quản lý nhà tuyển dụng</h4>
    </div>
    <form action="{{ route('admin.employer') }}" class="row row-cols-lg-auto g-2 align-items-center">
      @if (request()->has('status') && request('status') !== '')
        <input type="hidden" name="status" value="{{ request('status') }}">
      @endif
      <div class="col">
        <input type="text" class="form-control" name="keyword" placeholder="Họ tên hoặc email..."
          value="{{ Request::get('keyword') }}">
      </div>
      <div class="col">
        <input class="form-control" value="{{ Request::get('date') }}" id="example-date" type="date" name="date">
      </div>
      <div class="col">
        <button type="submit" class="btn btn-success">Tìm kiếm</button>
      </div>
      @if (request()->has('keyword') || request()->has('date') || request()->has('status'))
        <div class="col">
          <a href="{{ route('admin.employer') }}" class="btn btn-outline-secondary">Xóa lọc</a>
        </div>
      @endif
    </form>
  </div>

  {{-- Tabs lọc trạng thái --}}
  <div class="row mb-3">
    <div class="col-12">
      <div class="d-flex flex-wrap gap-2 align-items-center">
        <a href="{{ route('admin.employer', array_merge(request()->except('status', 'page'))) }}"
          class="btn btn-sm {{ !request()->has('status') || request('status') === '' || request('status') === 'all' ? 'btn-primary' : 'btn-light border' }}">
          Tất cả NTD <span class="badge bg-white text-dark ms-1">{{ $allCount ?? 0 }}</span>
        </a>
        <a href="{{ route('admin.employer', array_merge(request()->except('page'), ['status' => 0])) }}"
          class="btn btn-sm {{ request('status') === '0' || request('status') === 0 ? 'btn-danger' : 'btn-outline-danger' }}">
          Chờ duyệt
          <span class="badge {{ request('status') === '0' || request('status') === 0 ? 'bg-white text-danger' : 'bg-danger text-white' }} ms-1">{{ $pendingCount ?? 0 }}</span>
        </a>
        <a href="{{ route('admin.employer', array_merge(request()->except('page'), ['status' => 1])) }}"
          class="btn btn-sm {{ request('status') === '1' || request('status') === 1 ? 'btn-success' : 'btn-outline-success' }}">
          Hoạt động
          <span class="badge {{ request('status') === '1' || request('status') === 1 ? 'bg-white text-success' : 'bg-success text-white' }} ms-1">{{ $activeCount ?? 0 }}</span>
        </a>
        <a href="{{ route('admin.employer', array_merge(request()->except('page'), ['status' => 2])) }}"
          class="btn btn-sm {{ request('status') === '2' || request('status') === 2 ? 'btn-secondary' : 'btn-outline-secondary' }}">
          Đã khóa
          <span class="badge {{ request('status') === '2' || request('status') === 2 ? 'bg-white text-secondary' : 'bg-secondary text-white' }} ms-1">{{ $lockedCount ?? 0 }}</span>
        </a>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-xl-12">
      <div class="card">
        <div class="card-header border-bottom border-dashed d-flex align-items-center justify-content-between flex-wrap gap-2">
          <div class="d-flex align-items-center gap-2">
            <h4 class="header-title mb-0">Danh sách Nhà tuyển dụng</h4>
            @if (($pendingCount ?? 0) > 0)
              <span class="badge bg-danger-subtle text-danger fs-12 px-2.5 py-1 rounded-pill">
                Có {{ $pendingCount }} NTD cần duyệt
              </span>
            @endif
          </div>
          <a href="{{ route('admin.export.employers', request()->query()) }}" class="btn btn-sm btn-outline-success fw-semibold">
            <i class="ti ti-file-spreadsheet me-1"></i> Xuất Excel
          </a>
        </div>
      </div>
      <div class="card-body">
        <div class="table-responsive-sm">
          @if ($employers->isNotEmpty())
            <table class="table table-striped align-middle mb-0">
              <thead>
                <tr>
                  <th style="width: 50px;">ID</th>
                  <th>Doanh nghiệp / Công ty</th>
                  <th>Thông tin liên hệ</th>
                  <th>Địa chỉ & Website</th>
                  <th style="width: 120px;">Trạng thái</th>
                  <th style="width: 100px;">Ngày tạo</th>
                  <th class="text-center" style="width: 180px;">Thao tác</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($employers as $employer)
                  <tr>
                    <td><strong>#{{ $employer->id }}</strong></td>
                    <td>
                      <div>
                        <a href="{{ route('admin.edit.employer', $employer->id) }}" class="fw-bold text-dark text-decoration-none hover-primary fs-14">
                          {{ $employer->company_name ?: ($employer->fullname ?? 'Chưa cập nhật tên cty') }}
                        </a>
                      </div>
                      <div class="text-muted fs-12 mt-1">
                        <i class="ti ti-user me-1 text-secondary"></i>Người đại diện: <span class="fw-semibold text-dark">{{ $employer->fullname }}</span>
                      </div>
                    </td>
                    <td>
                      <div>
                        <a href="tel:{{ $employer->mobile }}" class="fw-bold text-success text-decoration-none fs-13">
                          <i class="ti ti-phone me-1"></i>{{ $employer->mobile ?? 'Chưa cập nhật' }}
                        </a>
                      </div>
                      <div class="text-muted fs-12 mt-0.5">
                        <i class="ti ti-mail me-1 text-secondary"></i>{{ $employer->email }}
                      </div>
                    </td>
                    <td>
                      <div class="text-truncate fs-12 text-dark" style="max-width: 220px;" title="{{ $employer->location_detail ?? 'Chưa có địa chỉ' }}">
                        <i class="ti ti-map-pin me-1 text-danger"></i>{{ $employer->location_detail ?? 'Chưa có địa chỉ' }}
                      </div>
                      @if (!empty($employer->company_website))
                        <div class="fs-11 mt-0.5">
                          <a href="{{ $employer->company_website }}" target="_blank" class="text-primary text-decoration-none">
                            <i class="ti ti-world me-1"></i>{{ Str::limit($employer->company_website, 25) }}
                          </a>
                        </div>
                      @endif
                    </td>
                    <td>
                      @if ($employer->status == 1)
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Hoạt động</span>
                      @elseif ($employer->status == 0)
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 fw-bold">Chờ duyệt</span>
                      @else
                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1">Đã khóa</span>
                      @endif
                    </td>
                    <td>
                      <span class="fs-12 text-muted">{{ \Carbon\Carbon::parse($employer->created_at)->format('d/m/Y') }}</span>
                    </td>
                    <td class="text-center text-muted">
                      <div class="d-flex align-items-center justify-content-center gap-1">
                        {{-- Nút Xem chi tiết đầy đủ để duyệt --}}
                        <button type="button" class="btn btn-sm btn-outline-info py-1 px-2 fw-semibold"
                          data-bs-toggle="modal" data-bs-target="#viewModal-{{ $employer->id }}" title="Xem đầy đủ thông tin tên cty, SĐT, địa chỉ để duyệt">
                          Xem
                        </button>

                        @if ($employer->status == 0)
                          <form action="{{ route('admin.approve.employer', $employer->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success py-1 px-2 fw-semibold" title="Phê duyệt tài khoản này ngay">
                              Duyệt
                            </button>
                          </form>
                        @endif

                        <a href="{{ route('admin.edit.employer', $employer->id) }}" class="btn btn-sm btn-light border py-1 px-1.5 text-primary" title="Chỉnh sửa">
                          <i class="ti ti-edit fs-15"></i>
                        </a>

                        <form id="deleteForm-{{ $employer->id }}" class="d-inline" method="POST"
                          action="{{ route('admin.delete.employer', $employer->id) }}">
                          @csrf
                          @method('DELETE')
                          <button type="button" class="delete btn btn-sm btn-light border py-1 px-1.5 text-danger" title="Xóa tài khoản">
                            <i class="ti ti-trash fs-15"></i>
                          </button>
                        </form>
                      </div>

                      {{-- Modal Chi tiết Nhà tuyển dụng để duyệt --}}
                      <div class="modal fade" id="viewModal-{{ $employer->id }}" tabindex="-1" aria-labelledby="viewModalLabel-{{ $employer->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg text-start">
                          <div class="modal-content border-0 shadow-lg rounded-3">
                            <div class="modal-header bg-light border-bottom">
                              <h5 class="modal-title fw-bold" id="viewModalLabel-{{ $employer->id }}">
                                <i class="ti ti-building text-primary me-1 fs-20"></i> Thông tin chi tiết Nhà tuyển dụng #{{ $employer->id }}
                              </h5>
                              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4">
                              <div class="row g-3">
                                <div class="col-md-12">
                                  <div class="p-3 bg-light rounded-3 border">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                      <div>
                                        <span class="text-muted fs-11 text-uppercase fw-semibold">Tên công ty / Doanh nghiệp</span>
                                        <h4 class="mb-0 text-primary fw-bold mt-1">
                                          {{ $employer->company_name ?: 'Chưa cập nhật tên công ty' }}
                                        </h4>
                                      </div>
                                      <div>
                                        @if ($employer->status == 0)
                                          <span class="badge bg-danger px-3 py-2 fs-12"><i class="ti ti-clock me-1"></i>Chờ duyệt</span>
                                        @elseif ($employer->status == 1)
                                          <span class="badge bg-success px-3 py-2 fs-12"><i class="ti ti-check me-1"></i>Đang hoạt động</span>
                                        @else
                                          <span class="badge bg-secondary px-3 py-2 fs-12"><i class="ti ti-lock me-1"></i>Đã khóa</span>
                                        @endif
                                      </div>
                                    </div>
                                  </div>
                                </div>

                                <div class="col-md-6">
                                  <div class="card h-100 mb-0 border">
                                    <div class="card-body p-3">
                                      <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                                        <i class="ti ti-user-check text-info me-1"></i> Người đại diện liên hệ
                                      </h6>
                                      <div class="mb-2.5">
                                        <span class="text-muted fs-12 d-block">Họ và tên người đại diện:</span>
                                        <span class="fw-semibold text-dark fs-14">{{ $employer->fullname }}</span>
                                      </div>
                                      <div class="mb-2.5">
                                        <span class="text-muted fs-12 d-block">Số điện thoại liên hệ:</span>
                                        <a href="tel:{{ $employer->mobile }}" class="fw-bold text-success fs-15 text-decoration-none">
                                          <i class="ti ti-phone-call me-1"></i>{{ $employer->mobile ?? 'Chưa cập nhật' }}
                                        </a>
                                      </div>
                                      <div>
                                        <span class="text-muted fs-12 d-block">Email tài khoản:</span>
                                        <a href="mailto:{{ $employer->email }}" class="fw-semibold text-primary text-decoration-none">
                                          <i class="ti ti-mail me-1"></i>{{ $employer->email }}
                                        </a>
                                      </div>
                                    </div>
                                  </div>
                                </div>

                                <div class="col-md-6">
                                  <div class="card h-100 mb-0 border">
                                    <div class="card-body p-3">
                                      <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                                        <i class="ti ti-map-pin text-danger me-1"></i> Địa chỉ & Website
                                      </h6>
                                      <div class="mb-2.5">
                                        <span class="text-muted fs-12 d-block">Địa chỉ trụ sở công ty:</span>
                                        <span class="fw-semibold text-dark fs-13">
                                          {{ $employer->location_detail ?? 'Chưa cập nhật địa chỉ' }}
                                        </span>
                                      </div>
                                      <div class="mb-2.5">
                                        <span class="text-muted fs-12 d-block">Website công ty:</span>
                                        @if (!empty($employer->company_website))
                                          <a href="{{ $employer->company_website }}" target="_blank" class="fw-semibold text-primary text-decoration-underline">
                                            {{ $employer->company_website }} <i class="ti ti-external-link fs-12"></i>
                                          </a>
                                        @else
                                          <span class="text-muted fs-13">Chưa có website</span>
                                        @endif
                                      </div>
                                      <div>
                                        <span class="text-muted fs-12 d-block">Thời gian đăng ký:</span>
                                        <span class="text-muted fs-13">
                                          {{ \Carbon\Carbon::parse($employer->created_at)->format('H:i - d/m/Y') }} 
                                          ({{ \Carbon\Carbon::parse($employer->created_at)->diffForHumans() }})
                                        </span>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="modal-footer bg-light border-top d-flex justify-content-between">
                              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                              <div class="d-flex gap-2">
                                @if ($employer->status == 0)
                                  <form action="{{ route('admin.approve.employer', $employer->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success fw-bold px-3">
                                      <i class="ti ti-check me-1"></i> Phê duyệt tài khoản này
                                    </button>
                                  </form>
                                @endif
                                <a href="{{ route('admin.edit.employer', $employer->id) }}" class="btn btn-outline-primary fw-semibold">
                                  <i class="ti ti-edit me-1"></i> Chỉnh sửa
                                </a>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
            <div class="mt-3">
              {{ $employers->links() }}
            </div>
          @else
            <div class="text-center py-4">
              <i class="ti ti-folder-off fs-36 text-muted"></i>
              <p class="text-muted mt-2">Không tìm thấy dữ liệu phù hợp.</p>
            </div>
          @endif
        </div> <!-- end table-responsive-->
      </div> <!-- end card body-->
    </div> <!-- end card -->
  </div><!-- end col-->
  </div>
@endsection
