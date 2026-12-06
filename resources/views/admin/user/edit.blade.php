@extends('admin.admin_master')
@section('content')
  <div class="page-title-head d-flex align-items-sm-center flex-sm-row flex-column gap-2 mb-3">
    <div class="flex-grow-1">
      <h4 class="fs-18 fw-semibold mb-1">Quản lý ứng viên</h4>
      <p class="text-muted fs-12 mb-0">Cập nhật thông tin và trạng thái tài khoản ứng viên #{{ $user->id }} ({{ $user->fullname }}).</p>
    </div>
    <div class="row row-cols-lg-auto g-2 align-items-center">
      <div class="col">
        <a href="{{ route('admin.user') }}" class="btn btn-sm btn-outline-secondary">
          <i class="ti ti-arrow-left me-1"></i>Quay lại danh sách
        </a>
      </div>
    </div>
  </div>

  <div class="row">
    {{-- Cột Form Chỉnh Sửa --}}
    <div class="col-xl-4 col-lg-5">
      <div class="card">
        <div class="card-header border-bottom d-flex justify-content-between align-items-center py-2.5">
          <h4 class="header-title mb-0 fs-15 fw-semibold">Cập nhật ứng viên #{{ $user->id }}</h4>
          @if ((int)$user->status === 1)
            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-0.5">Đang hoạt động</span>
          @else
            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-0.5">Đã khóa</span>
          @endif
        </div>
        <div class="card-body p-3">
          <form class="needs-validation" method="POST" action="{{ route('admin.update.user', $user->id) }}">
            @csrf
            <div class="mb-3">
              <label class="form-label fw-semibold" for="fullname">Họ và tên <span class="text-danger">*</span></label>
              <input type="text"
                class="form-control @error('fullname') is-invalid @enderror"
                id="fullname"
                name="fullname" value="{{ old('fullname', $user->fullname) }}" required>
              @error('fullname')
                <span class="invalid-feedback">{{ $message }}</span>
              @enderror
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold" for="email">Địa chỉ Email <span class="text-danger">*</span></label>
              <input type="email"
                class="form-control @error('email') is-invalid @enderror"
                id="email"
                name="email"
                value="{{ old('email', $user->email) }}" required>
              @error('email')
                <span class="invalid-feedback">{{ $message }}</span>
              @enderror
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold" for="mobile">Số điện thoại</label>
              <input type="text"
                class="form-control @error('mobile') is-invalid @enderror"
                id="mobile"
                name="mobile"
                placeholder="Ví dụ: 0912345678 (tùy chọn)"
                value="{{ old('mobile', $user->mobile) }}">
              @error('mobile')
                <span class="invalid-feedback">{{ $message }}</span>
              @enderror
            </div>

            <div class="mb-4">
              <label class="form-label fw-semibold" for="user_status">Trạng thái tài khoản <span class="text-danger">*</span></label>
              <select class="form-select @error('status') is-invalid @enderror" id="user_status" name="status" required>
                <option {{ (int)$user->status === 1 ? 'selected' : '' }} value="1">Hoạt động (Cho phép đăng nhập)</option>
                <option {{ (int)$user->status === 2 || (int)$user->status === 0 ? 'selected' : '' }} value="2">Đã khóa (Chặn đăng nhập)</option>
              </select>
              @error('status')
                <span class="invalid-feedback">{{ $message }}</span>
              @enderror
            </div>

            <div class="d-flex gap-2">
              <button class="btn btn-primary flex-grow-1" type="submit">
                <i class="ti ti-device-floppy me-1"></i>Lưu thay đổi
              </button>
              <a href="{{ route('admin.user') }}" class="btn btn-light border">Hủy</a>
            </div>
          </form>
        </div>
      </div>
    </div>

    {{-- Cột Danh Sách Ứng Viên --}}
    <div class="col-xl-8 col-lg-7">
      <div class="card">
        <div class="card-header border-bottom py-2.5 d-flex justify-content-between align-items-center">
          <h4 class="header-title mb-0 fs-15 fw-semibold">Danh sách ứng viên</h4>
          <span class="text-muted fs-12">Tổng: {{ $users->total() }}</span>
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
                    <th class="text-center" style="width: 110px;">Trạng thái</th>
                    <th style="width: 100px;">Ngày tạo</th>
                    <th class="text-center" style="width: 90px;">Thao tác</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($users as $item)
                    <tr class="{{ $item->id === $user->id ? 'table-warning' : '' }}">
                      <td class="fw-bold">{{ $item->id }}</td>
                      <td>
                        <span class="fw-semibold text-dark">{{ $item->fullname }}</span>
                        @if ($item->id === $user->id)
                          <span class="badge bg-primary-subtle text-primary ms-1 fs-10">Đang sửa</span>
                        @endif
                      </td>
                      <td>{{ $item->email }}</td>
                      <td>{{ $item->mobile ? $item->mobile : '...' }}</td>
                      <td class="text-center">
                        @if ((int)$item->status === 1)
                          <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-0.5">Hoạt động</span>
                        @else
                          <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-0.5 fw-semibold">Đã khóa</span>
                        @endif
                      </td>
                      <td>
                        {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') }}
                      </td>
                      <td class="text-center">
                        <div class="d-inline-flex gap-1">
                          <a href="{{ route('admin.edit.user', $item->id) }}" class="btn btn-xs btn-outline-primary p-1" title="Chỉnh sửa">
                            <i class="ti ti-pencil"></i>
                          </a>
                          <form class="d-inline" method="POST" action="{{ route('admin.delete.user', $item->id) }}"
                                onsubmit="return confirm('Bạn có chắc chắn muốn xóa ứng viên này?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-xs btn-outline-danger p-1" title="Xóa">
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
                <span>Không có dữ liệu</span>
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
