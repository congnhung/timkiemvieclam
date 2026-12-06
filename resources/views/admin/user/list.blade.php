@extends('admin.admin_master')
@section('content')
  <div class="page-title-head d-flex align-items-sm-center flex-sm-row flex-column gap-2 mb-3">
    <div class="flex-grow-1">
      <h4 class="fs-18 fw-semibold mb-1">Quản lý ứng viên</h4>
      <p class="text-muted fs-12 mb-0">Theo dõi, thêm mới, phân quyền và quản lý trạng thái tài khoản ứng viên trên hệ thống.</p>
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
          <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-sm btn-ap-emerald px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#createUserModal">
              <i class="ti ti-user-plus me-1"></i> Thêm ứng viên
            </button>
            <a href="{{ route('admin.export.users', request()->query()) }}" class="btn btn-sm btn-outline-success fw-semibold">
              <i class="ti ti-file-spreadsheet me-1"></i> Xuất Excel
            </a>
          </div>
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

  {{-- Modal Thêm ứng viên mới --}}
  <div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 shadow-lg rounded-3">
        <form action="{{ route('admin.store.user') }}" method="POST">
          @csrf
          <div class="modal-header border-bottom">
            <h5 class="modal-title fw-bold" id="createUserModalLabel">
              <i class="ti ti-user-plus text-success me-1"></i> Thêm ứng viên mới
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
          </div>
          <div class="modal-body p-4">
            @if ($errors->createUser->any())
              <div class="alert alert-danger py-2 px-3 fs-12 mb-3">
                <ul class="mb-0 ps-3">
                  @foreach ($errors->createUser->all() as $err)
                    <li>{{ $err }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            <div class="mb-3">
              <label class="form-label fw-semibold fs-13">Họ và tên <span class="text-danger">*</span></label>
              <input type="text" name="fullname" class="form-control" placeholder="Nguyễn Văn A" value="{{ old('fullname') }}" required>
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold fs-13">Email đăng nhập <span class="text-danger">*</span></label>
              <input type="email" name="email" class="form-control" placeholder="ungvien@email.com" value="{{ old('email') }}" required>
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold fs-13">Mật khẩu <span class="text-danger">*</span></label>
              <input type="password" name="password" class="form-control" placeholder="Tối thiểu 6 ký tự" required>
            </div>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold fs-13">Số điện thoại</label>
                <input type="text" name="mobile" class="form-control" placeholder="09xxxxxxxx" value="{{ old('mobile') }}">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold fs-13">Trạng thái <span class="text-danger">*</span></label>
                <select name="status" class="form-select">
                  <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Hoạt động</option>
                  <option value="2" {{ old('status') == '2' ? 'selected' : '' }}>Đã khóa</option>
                </select>
              </div>
            </div>
          </div>
          <div class="modal-footer border-top">
            <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Hủy</button>
            <button type="submit" class="btn btn-ap-emerald px-4">
              <i class="ti ti-check me-1"></i> Tạo ứng viên
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@section('customJs')
  @if ($errors->createUser->any())
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        var el = document.getElementById('createUserModal');
        if (el && window.bootstrap) {
          new bootstrap.Modal(el).show();
        }
      });
    </script>
  @endif
@endsection
