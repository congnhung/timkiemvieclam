@extends('admin.admin_master')
@section('content')
  <div class="page-title-head d-flex align-items-sm-center flex-sm-row flex-column gap-2">
    <div class="flex-grow-1">
      <h4 class="fs-18 fw-semibold mb-0">Quản lý hình thức làm việc</h4>
    </div>
    <form action="{{ route('admin.jobType') }}" class="row row-cols-lg-auto g-2 align-items-center">
      <div class="col">
        <input type="text" class="form-control form-control-sm" name="keyword" placeholder="Tên hình thức làm việc..."
          value="{{ Request::get('keyword') }}">
      </div>
      <div class="col">
        <input class="form-control form-control-sm" id="example-date" type="date" name="date" lang="vi-VN"
          value="{{ Request::get('date') }}">
      </div>
      <div class="col">
        <button type="submit" class="btn btn-sm btn-success">Tìm kiếm</button>
      </div>
    </form>
  </div>

  <div class="row g-3">
    <div class="col-xl-4 col-lg-4">
      <div class="card">
        <div class="d-flex card-header justify-content-between align-items-center">
          <h4 class="header-title mb-0">Cập nhật</h4>
        </div>
        <div class="card-body">
          <form class="needs-validation" method="POST" action="{{ route('admin.jobType.update', $jobType->id) }}">
              @csrf
              <div class="mb-3">
                <label class="form-label" for="jobTypeName">Tên hình thức làm việc</label>
                <input type="text" id="jobTypeName" placeholder="ví dụ: Toàn thời gian"
                  class="form-control @error('name') is-invalid @enderror" name="name"
                  value="{{ old('name', $jobType->name) }}">
                @if ($errors->has('name'))
                  <span class="invalid-feedback">{{ $errors->first('name') }}</span>
                @endif
              </div>
              <div class="mb-3">
                <label class="form-label" for="jobTypeStatus">Trạng thái</label>
                <select id="jobTypeStatus" class="form-select @error('status') is-invalid @enderror" name="status">
                  <option value="1" {{ (string) old('status', $jobType->status) === '1' ? 'selected' : '' }}>Hoạt động</option>
                  <option value="0" {{ (string) old('status', $jobType->status) === '0' ? 'selected' : '' }}>Tạm dừng</option>
                </select>
                @if ($errors->has('status'))
                  <span class="invalid-feedback">{{ $errors->first('status') }}</span>
                @endif
              </div>
              <button class="btn btn-primary" type="submit">Cập nhật</button>
            </form>
        </div>
      </div>
    </div>

    <div class="col-xl-8 col-lg-8">
      <div class="card">
        <div class="d-flex card-header justify-content-between align-items-center">
          <h4 class="header-title mb-0">Danh sách</h4>
          <a href="{{ route('admin.jobType') }}" class="btn btn-sm btn-primary">
            {!! file_get_contents(public_path('admin/icon/plus.svg')) !!}
            <span class="ms-1">Thêm mới</span>
          </a>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            @if ($jobTypes->isNotEmpty())
              <table class="table table-hover align-middle mb-0">
                <thead>
                  <tr>
                    <th class="ps-3" style="width: 48px;">ID</th>
                    <th>Hình thức làm việc</th>
                    <th class="text-center" style="width: 1%;">Số việc làm</th>
                    <th style="width: 1%;">Trạng thái</th>
                    <th style="width: 1%;">Thời gian</th>
                    <th class="text-center pe-3" style="width: 1%;">Thao tác</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($jobTypes as $item)
                    <tr>
                      <td class="ps-3 text-muted">{{ $item->id }}</td>
                      <td class="fw-medium text-dark">{{ $item->name }}</td>
                      <td class="text-center text-nowrap">
                        <span class="badge bg-info-subtle text-info px-2 py-1">{{ $item->jobs_count ?? 0 }}</span>
                      </td>
                      <td class="text-nowrap">
                        @if ($item->status == 1)
                          <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Hoạt động</span>
                        @else
                          <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1">Tạm dừng</span>
                        @endif
                      </td>
                      <td class="text-muted text-nowrap">{{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') : '—' }}</td>
                      <td class="text-center pe-3 text-nowrap">
                        <div class="d-inline-flex align-items-center justify-content-center gap-1">
                          <a href="{{ route('admin.jobType.edit', ['id' => $item->id]) }}"
                            class="link-reset p-1 d-inline-flex align-items-center" title="Chỉnh sửa">
                            {!! file_get_contents(public_path('admin/icon/pencil.svg')) !!}
                          </a>
                          <form class="d-inline" method="POST"
                            action="{{ route('admin.jobType.destroy', $item->id) }}">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="delete link-reset p-1 border-0 bg-transparent d-inline-flex align-items-center" title="Xóa">
                              {!! file_get_contents(public_path('admin/icon/trash.svg')) !!}
                            </button>
                          </form>
                        </div>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
              @if ($jobTypes->hasPages())
                <div class="p-3 border-top">
                  {{ $jobTypes->links() }}
                </div>
              @endif
            @else
              <div class="text-center py-4 text-muted">
                <span>Không có dữ liệu</span>
              </div>
            @endif
          </div> <!-- end table-responsive-->
        </div>
      </div>
    </div>
  </div>
@endsection
@section('customJs')
  <script>
    let url = "{{ route('admin.jobType') }}";
  </script>
@endsection
