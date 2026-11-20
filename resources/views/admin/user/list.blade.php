@extends('admin.admin_master')
@section('content')
  <div class="page-title-head d-flex align-items-sm-center flex-sm-row flex-column gap-2 mb-3">
    <div class="flex-grow-1">
      <h4 class="fs-18 fw-semibold mb-1">Quản lý ứng viên</h4>
      <p class="text-muted fs-12 mb-0">Theo dõi, phân quyền và quản lý trạng thái tài khoản ứng viên trên hệ thống TopWork.</p>
    </div>

    <form action="{{ route('admin.user') }}" method="GET" class="row row-cols-lg-auto g-2 align-items-center">
      @if (request()->filled('status') && request('status') !== 'all')
        <input type="hidden" name="status" value="{{ request('status') }}">
      @endif
      <div class="col">
        <input type="text" class="form-control form-control-sm" name="keyword" placeholder="Họ tên, email, SĐT..."
          value="{{ Request::get('keyword') }}">
      </div>
      <div class="col">
        <input class="form-control form-control-sm" value="{{ Request::get('date') }}" id="example-date" type="date" name="date">
      </div>
      <div class="col">
        <button type="submit" class="btn btn-sm btn-success">
          <i class="ti ti-search me-1"></i>Tìm kiếm
        </button>
      </div>
      @if (request()->filled('keyword') || request()->filled('date') || (request()->filled('status') && request('status') !== 'all'))
        <div class="col">
          <a href="{{ route('admin.user') }}" class="btn btn-sm btn-outline-secondary">Xóa lọc</a>
        </div>
      @endif
    </form>
  </div>

  {{-- Tabs lọc trạng thái --}}
  @php
    $currentStatus = request('status', 'all');
  @endphp
  <div class="row mb-3">
    <div class="col-12">
      <div class="d-flex flex-wrap gap-2 align-items-center">
        <a href="{{ route('admin.user', array_merge(request()->except('status', 'page'))) }}"
          class="btn btn-sm {{ !request()->has('status') || request('status') === '' || request('status') === 'all' ? 'btn-primary' : 'btn-light border' }}">
          Tất cả ứng viên <span class="badge bg-white text-dark ms-1">{{ $allCount ?? 0 }}</span>
        </a>
        <a href="{{ route('admin.user', array_merge(request()->except('page'), ['status' => 1])) }}"
          class="btn btn-sm {{ request('status') === '1' || request('status') === 1 ? 'btn-success' : 'btn-outline-success' }}">
          Hoạt động
          <span class="badge {{ request('status') === '1' || request('status') === 1 ? 'bg-white text-success' : 'bg-success text-white' }} ms-1">{{ $activeCount ?? 0 }}</span>
        </a>
        <a href="{{ route('admin.user', array_merge(request()->except('page'), ['status' => 2])) }}"
          class="btn btn-sm {{ request('status') === '2' || request('status') === 2 ? 'btn-danger' : 'btn-outline-danger' }}">
          Đã khóa
          <span class="badge {{ request('status') === '2' || request('status') === 2 ? 'bg-white text-danger' : 'bg-danger text-white' }} ms-1">{{ $lockedCount ?? 0 }}</span>
        </a>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-xl-12">
      <div class="card">
        <div class="card-header border-bottom border-dashed d-flex align-items-center justify-content-between flex-wrap gap-2">
          <h4 class="header-title mb-0">Danh sách ứng viên</h4>
          <a href="{{ route('admin.export.users', request()->query()) }}" class="btn btn-sm btn-outline-success fw-semibold">
            <i class="ti ti-file-spreadsheet me-1"></i> Xuất Excel
          </a>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            @if ($users->isNotEmpty())
              <table class="table table-hover table-centered mb-0 align-middle">
                <thead class="table-light">
                  <tr>
                    <th style="width: 50px;">ID</th>
                    <th>Họ tên</th>
                    <th>Email</th>
                    <th>Số điện thoại</th>
                    <th class="text-center" style="width: 120px;">Trạng thái</th>
                    <th style="width: 110px;">Ngày tạo</th>
                    <th class="text-center" style="width: 140px;">Thao tác</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($users as $user)
                    <tr>
                      <td class="fw-bold">{{ $user->id }}</td>
                      <td class="fw-semibold text-dark">{{ $user->fullname }}</td>
                      <td>{{ $user->email }}</td>
                      <td>{{ $user->mobile ? $user->mobile : '...' }}</td>
                      <td class="text-center">
                        @if ((int)$user->status === 1)
                          <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-0.5">Hoạt động</span>
                        @else
                          <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-0.5 fw-semibold">Đã khóa</span>
                        @endif
                      </td>
                      <td>
                        {{ \Carbon\Carbon::parse($user->created_at)->format('d/m/Y') }}
                      </td>
                      <td class="text-center">
                        <div class="d-inline-flex gap-1 align-items-center">
                          {{-- Nút 1-click Khóa / Mở khóa --}}
                          <form action="{{ route('admin.toggle.user', $user->id) }}" method="POST" class="d-inline">
                            @csrf
                            @if ((int)$user->status === 1)
                              <button type="submit" class="btn btn-xs btn-outline-warning py-0.5 px-1.5" title="Khóa tài khoản này"
                                onclick="return confirm('Bạn có chắc chắn muốn KHÓA tài khoản ứng viên {{ $user->fullname }}?');">
                                <i class="ti ti-lock me-0.5"></i>Khóa
                              </button>
                            @else
                              <button type="submit" class="btn btn-xs btn-outline-success py-0.5 px-1.5" title="Mở khóa tài khoản này"
                                onclick="return confirm('Bạn có chắc chắn muốn MỞ KHÓA tài khoản ứng viên {{ $user->fullname }}?');">
                                <i class="ti ti-lock-open me-0.5"></i>Mở khóa
                              </button>
                            @endif
                          </form>

                          {{-- Sửa chi tiết --}}
                          <a href="{{ route('admin.edit.user', $user->id) }}" class="btn btn-xs btn-outline-primary py-0.5 px-1.5" title="Chỉnh sửa chi tiết">
                            <i class="ti ti-pencil"></i>
                          </a>

                          {{-- Xóa --}}
                          <form class="d-inline" method="POST" action="{{ route('admin.delete.user', $user->id) }}"
                            onsubmit="return confirm('Bạn có chắc chắn muốn xóa tài khoản ứng viên này?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-xs btn-outline-danger py-0.5 px-1.5" title="Xóa">
                              <i class="ti ti-trash"></i>
                            </button>
                          </form>
                        </div>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>

              @if ($users->hasPages())
                <div class="p-3 border-top d-flex justify-content-end">
                  {{ $users->links() }}
                </div>
              @endif
            @else
              <div class="text-center py-4 text-muted">
                <span>Không có dữ liệu ứng viên phù hợp</span>
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
