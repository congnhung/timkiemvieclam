@extends('admin.admin_master')
@section('content')
  <div class="page-title-head d-flex align-items-sm-center flex-sm-row flex-column gap-2 mb-3">
    <div class="flex-grow-1">
      <h4 class="fs-18 fw-semibold mb-0">Cập nhật Ảnh Banner #{{ $banner->id }}</h4>
      <p class="text-muted small mb-0">Thay đổi hình ảnh banner hoặc cập nhật liên kết, trạng thái hiển thị</p>
    </div>
    <div>
      <a href="{{ route('admin.banner.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="ti ti-arrow-left me-1"></i> Quay lại danh sách
      </a>
    </div>
  </div>

  <div class="row">
    <!-- FORM CẬP NHẬT BANNER -->
    <div class="col-xl-4 col-lg-5">
      <div class="card shadow-sm border-0">
        <div class="card-header bg-info-subtle py-2.5">
          <h5 class="card-title text-info mb-0 fs-15">
            <i class="ti ti-edit me-1"></i> Chỉnh sửa ảnh Banner #{{ $banner->id }}
          </h5>
        </div>
        <div class="card-body">
          <form method="POST" action="{{ route('admin.banner.update', $banner->id) }}" enctype="multipart/form-data">
            @csrf

            {{-- Ảnh hiện tại & Chọn ảnh mới --}}
            <div class="mb-3">
              <label class="form-label fw-semibold" for="banner_image">Thay thế hình ảnh mới</label>
              <input type="file" id="banner_image" name="image" accept="image/*"
                class="form-control @error('image') is-invalid @enderror"
                onchange="previewBanner(this)">
              <div class="form-text small text-muted">Bỏ trống nếu muốn giữ nguyên ảnh hiện tại. Khuyến nghị chuẩn: <strong>1200 x 400 px</strong> hoặc <strong>1600 x 550 px</strong> (tỉ lệ ngang ~ 3:1).</div>
              @if ($errors->has('image'))
                <span class="invalid-feedback d-block">{{ $errors->first('image') }}</span>
              @endif

              <!-- Current / Preview image box -->
              <div class="mt-3 text-center" id="imagePreviewBox">
                <div class="small text-muted mb-1 fw-semibold text-start" id="previewLabel">Ảnh hiện tại:</div>
                <div class="rounded border p-1 shadow-sm" style="background: #0f172a;">
                  <img id="imagePreview" src="{{ asset($banner->image) }}" alt="Preview" class="img-fluid rounded" style="max-height: 180px; width: 100%; object-fit: contain;">
                </div>
              </div>
            </div>

            {{-- Link liên kết (Tùy chọn) --}}
            <div class="mb-3">
              <label class="form-label fw-semibold" for="link">Liên kết khi nhấp vào banner (Tùy chọn)</label>
              <input type="text" id="link" name="link"
                placeholder="VD: /jobs hoặc link website công ty..."
                class="form-control @error('link') is-invalid @enderror"
                value="{{ old('link', $banner->link) }}">
              <div class="form-text small text-muted">Để trống nếu không muốn đặt link chuyển trang.</div>
            </div>

            {{-- Trạng thái & Thứ tự --}}
            <div class="row">
              <div class="col-6 mb-3">
                <label class="form-label fw-semibold" for="status">Trạng thái</label>
                <select class="form-select" name="status" id="status">
                  <option value="1" {{ old('status', $banner->status) == '1' ? 'selected' : '' }}>Hiển thị</option>
                  <option value="0" {{ old('status', $banner->status) == '0' ? 'selected' : '' }}>Ẩn</option>
                </select>
              </div>
              <div class="col-6 mb-3">
                <label class="form-label fw-semibold" for="sort_order">Thứ tự ưu tiên</label>
                <input type="number" id="sort_order" name="sort_order"
                  placeholder="0, 1, 2..."
                  class="form-control"
                  value="{{ old('sort_order', $banner->sort_order) }}">
              </div>
            </div>

            <div class="d-flex gap-2 mt-2">
              <button class="btn btn-success flex-grow-1" type="submit">
                <i class="ti ti-device-floppy me-1"></i> Lưu thay đổi
              </button>
              <a href="{{ route('admin.banner.index') }}" class="btn btn-outline-secondary">Hủy</a>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- DANH SÁCH BANNER -->
    <div class="col-xl-8 col-lg-7">
      <div class="card shadow-sm border-0">
        <div class="card-header bg-light-subtle d-flex justify-content-between align-items-center py-2.5">
          <h5 class="card-title mb-0 fs-15">Danh sách ảnh Banner</h5>
          <a href="{{ route('admin.banner.index') }}" class="btn btn-sm btn-success">
            <i class="ti ti-plus me-1"></i> Thêm mới
          </a>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover table-centered mb-0 align-middle">
              <thead class="table-light">
                <tr>
                  <th style="width: 50px;" class="text-center">#ID</th>
                  <th style="width: 170px;">Hình ảnh</th>
                  <th>Liên kết (Link)</th>
                  <th style="width: 100px;" class="text-center">Trạng thái</th>
                  <th style="width: 100px;">Ngày đăng</th>
                  <th style="width: 90px;" class="text-center">Thao tác</th>
                </tr>
              </thead>
              <tbody>
                @if ($banners->isNotEmpty())
                  @foreach ($banners as $b)
                    <tr class="{{ $b->id == $banner->id ? 'table-active' : '' }}">
                      <td class="fw-semibold text-center text-muted">#{{ $b->id }}</td>
                      <td>
                        <a href="{{ asset($b->image) }}" target="_blank" title="Bấm để xem ảnh gốc">
                          <img src="{{ asset($b->image) }}" alt="Banner #{{ $b->id }}"
                            class="rounded border shadow-sm"
                            style="width: 150px; height: 65px; object-fit: cover;">
                        </a>
                      </td>
                      <td>
                        @if (!empty($b->link))
                          <a href="{{ $b->link }}" target="_blank" class="text-truncate d-inline-block text-primary small text-decoration-none" style="max-width: 220px;" title="{{ $b->link }}">
                            <i class="ti ti-link me-1"></i>{{ $b->link }}
                          </a>
                        @else
                          <span class="text-muted small">Không có</span>
                        @endif
                      </td>
                      <td class="text-center">
                        @if ($b->status == 1)
                          <span class="badge bg-success-subtle text-success border border-success-subtle">Hiển thị</span>
                        @else
                          <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Đang ẩn</span>
                        @endif
                      </td>
                      <td class="small text-muted">
                        {{ \Carbon\Carbon::parse($b->created_at)->format('d/m/Y') }}
                      </td>
                      <td class="text-center">
                        <div class="d-flex justify-content-center gap-1">
                          <a href="{{ route('admin.banner.edit', $b->id) }}" class="btn btn-sm {{ $b->id == $banner->id ? 'btn-info' : 'btn-outline-info' }}" title="Sửa ảnh / liên kết">
                            <i class="ti ti-pencil"></i>
                          </a>
                          <form action="{{ route('admin.banner.delete', $b->id) }}" method="POST"
                            onsubmit="return confirm('Bạn có chắc chắn muốn xóa ảnh banner này không?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa banner">
                              <i class="ti ti-trash"></i>
                            </button>
                          </form>
                        </div>
                      </td>
                    </tr>
                  @endforeach
                @endif
              </tbody>
            </table>
          </div>
        </div>
        @if ($banners->hasPages())
          <div class="card-footer bg-light-subtle d-flex justify-content-end py-2">
            {{ $banners->links() }}
          </div>
        @endif
      </div>
    </div>
  </div>

  <script>
    function previewBanner(input) {
      if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
          document.getElementById('imagePreview').src = e.target.result;
          document.getElementById('previewLabel').textContent = 'Xem trước ảnh mới:';
        }
        reader.readAsDataURL(input.files[0]);
      }
    }
  </script>
@endsection
