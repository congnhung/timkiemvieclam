@extends('admin.admin_master')
@section('content')
  <div class="page-title-head d-flex align-items-sm-center flex-sm-row flex-column gap-2">
    <div class="flex-grow-1">
      <h4 class="fs-18 fw-semibold mb-0">Quản lý nhà tuyển dụng</h4>
    </div>
    <div class="row row-cols-lg-auto g-2 align-items-center">
      <div class="col">
        <a href="{{ route('admin.employer') }}" class="btn btn-success">Nhà tuyển dụng</a>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-xl-4">
      <div class="card">
        <div class="d-flex card-header justify-content-between align-items-center">
          <h4 class="header-title">Cập nhật</h4>
        </div>
      </div>
      <div class="card-body">
        <div class="table-responsive-sm">
          @if ($employer->status == 0)
            <div class="alert alert-warning py-2.5 px-3 mb-3 border border-warning-subtle" style="font-size: 13.5px;">
              <div class="d-flex align-items-center gap-2">
                <i class="ti ti-clock fs-20 text-warning"></i>
                <div>
                  <strong>Tài khoản đang chờ duyệt!</strong> Hãy kiểm tra thông tin hợp lệ, sau đó đổi <strong>Trạng thái</strong> sang <strong>"Hoạt động"</strong> và bấm <strong>Xử lý</strong> để Nhà tuyển dụng có thể đăng nhập.
                </div>
              </div>
            </div>
          @endif
          <form class="needs-validation" method="POST" action="{{ route('admin.update.employer', $employer->id) }}">
            @csrf
            <div class="mb-3">
              <label class="form-label fw-semibold" for="company_name">Tên công ty / Doanh nghiệp</label>
              <input type="text"
                class="form-control @error('company_name') is-invalid @enderror"
                name="company_name" id="company_name"
                value="{{ $errors->has('company_name') ? '' : old('company_name', $employer->company_name) }}"
                placeholder="Ví dụ: Công ty Cổ phần TopWork">
              @if ($errors->has('company_name'))
                <span class="invalid-feedback">{{ $errors->first('company_name') }}</span>
              @endif
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold" for="validationCustom01">Họ tên người đại diện</label>
              <input type="text"
                class="form-control @error('fullname') is-invalid @enderror"
                name="fullname" value="{{ $errors->has('fullname') ? '' : old('fullname', $employer->fullname) }}">
              @if ($errors->has('fullname'))
                <span class="invalid-feedback">{{ $errors->first('fullname') }}</span>
              @endif
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold" for="validationCustom01">Số điện thoại liên hệ</label>
              <input type="text"
                class="form-control @error('mobile') is-invalid @enderror" name="mobile"
                value="{{ $errors->has('mobile') ? '' : old('mobile', $employer->mobile) }}"
                placeholder="Ví dụ: 0912345678">
              @if ($errors->has('mobile'))
                <span class="invalid-feedback">{{ $errors->first('mobile') }}</span>
              @endif
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold" for="validationCustom01">Email đăng nhập</label>
              <input type="text"
                class="form-control @error('email') is-invalid @enderror" name="email"
                value="{{ $errors->has('email') ? '' : old('email', $employer->email) }}">
              @if ($errors->has('email'))
                <span class="invalid-feedback">{{ $errors->first('email') }}</span>
              @endif
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold" for="location_detail">Địa chỉ trụ sở công ty</label>
              <textarea class="form-control @error('location_detail') is-invalid @enderror" 
                name="location_detail" id="location_detail" rows="2"
                placeholder="Ví dụ: Tòa nhà TopWork, Cầu Giấy, Hà Nội">{{ $errors->has('location_detail') ? '' : old('location_detail', $employer->location_detail) }}</textarea>
              @if ($errors->has('location_detail'))
                <span class="invalid-feedback">{{ $errors->first('location_detail') }}</span>
              @endif
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold" for="company_website">Website công ty</label>
              <input type="text"
                class="form-control @error('company_website') is-invalid @enderror" name="company_website" id="company_website"
                value="{{ $errors->has('company_website') ? '' : old('company_website', $employer->company_website) }}"
                placeholder="Ví dụ: https://topwork.vn">
              @if ($errors->has('company_website'))
                <span class="invalid-feedback">{{ $errors->first('company_website') }}</span>
              @endif
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold" for="validationCustom02">Trạng thái tài khoản</label>
              <select class="form-select @error('status') is-invalid @enderror" name="status">
                <option value="0" {{ $employer->status == 0 ? 'selected' : '' }}>Chờ duyệt</option>
                <option value="1" {{ $employer->status == 1 ? 'selected' : '' }}>Hoạt động</option>
                <option value="2" {{ $employer->status == 2 ? 'selected' : '' }}>Đã khóa</option>
              </select>
              <span class="invalid-feedback">{{ $errors->first('status') }}</span>
            </div>

            <div class="d-flex gap-2">
              <button class="btn btn-primary" type="submit">
                <i class="ti ti-device-floppy me-1"></i> Lưu cập nhật
              </button>
              @if ($employer->status == 0)
                <a href="javascript:void(0)" onclick="document.getElementById('quickApproveForm').submit();" class="btn btn-success fw-semibold">
                  <i class="ti ti-check me-1"></i> Duyệt tài khoản
                </a>
              @endif
            </div>
          </form>

          @if ($employer->status == 0)
            <form id="quickApproveForm" action="{{ route('admin.approve.employer', $employer->id) }}" method="POST" style="display: none;">
              @csrf
            </form>
          @endif
        </div>
      </div>
    </div>
    <div class="col-xl-8">
      <div class="card">
        <div class="d-flex card-header justify-content-between align-items-center">
          <h4 class="header-title">Danh sách</h4>
        </div>
      </div>
      <div class="card-body">
        <div class="table-responsive-sm">
          <table class="table table-striped mb-0">
            <thead>
              <tr>
                <th>ID</th>
                <th>Công ty & Đại diện</th>
                <th>Email</th>
                <th>Số điện thoại</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($employers as $empItem)
                <tr>
                  <td><strong>#{{ $empItem->id }}</strong></td>
                  <td>
                    <div class="fw-bold text-dark">{{ $empItem->company_name ?: $empItem->fullname }}</div>
                    @if ($empItem->company_name)
                      <div class="text-muted fs-12">{{ $empItem->fullname }}</div>
                    @endif
                  </td>
                  <td>{{ $empItem->email }}</td>
                  <td>{{ $empItem->mobile ?? 'Chưa cập nhật' }}</td>
                  <td>
                    @if ($empItem->status == 1)
                      <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-0.5"><i class="ti ti-check me-0.5"></i>Hoạt động</span>
                    @elseif ($empItem->status == 0)
                      <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-0.5 fw-bold"><i class="ti ti-clock me-0.5"></i>Chờ duyệt</span>
                    @else
                      <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-0.5"><i class="ti ti-lock me-0.5"></i>Đã khóa</span>
                    @endif
                  </td>
                  <td class="text-muted">
                    <a href="{{ route('admin.edit.employer', $empItem->id) }}" class="link-reset fs-20 p-1 text-primary" title="Chỉnh sửa">
                      {!! file_get_contents(public_path('admin/icon/pencil.svg')) !!}
                    </a>
                    <form id="deleteForm-{{ $empItem->id }}" class="d-inline" method="POST"
                      action="{{ route('admin.delete.employer', $empItem->id) }}">
                      @csrf
                      @method('DELETE')
                      <button type="button" class="delete link-reset fs-20 p-1 border-0 bg-transparent text-danger" title="Xóa">
                        {!! file_get_contents(public_path('admin/icon/trash.svg')) !!}
                      </button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
          {{ $employers->links() }}
        </div> <!-- end table-responsive-->
      </div>
    </div>
  </div>
  </div>
@endsection
