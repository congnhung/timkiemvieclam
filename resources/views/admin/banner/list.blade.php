@extends('admin.admin_master')
@section('content')
  <div class="page-title-head d-flex align-items-sm-center flex-sm-row flex-column gap-2 mb-3">
    <div class="flex-grow-1">
      <h4 class="fs-18 fw-semibold mb-0">Quản lý Ảnh Banner Quảng Cáo</h4>
      <p class="text-muted small mb-0">Đăng tải, chỉnh sửa và quản lý hình ảnh banner hiển thị trên slider trang chủ</p>
    </div>
  </div>

  <div class="row">
    <!-- FORM THÊM MỚI BANNER (CHỈ CẦN TẢI ẢNH) -->
    <div class="col-xl-4 col-lg-5">
      <div class="card shadow-sm border-0">
        <div class="card-header bg-success-subtle py-2.5">
          <h5 class="card-title text-success mb-0 fs-15">
            <i class="ti ti-photo-plus me-1"></i> Thêm ảnh Banner mới
          </h5>
        </div>
        <div class="card-body">
          <form method="POST" action="{{ route('admin.banner.create') }}" enctype="multipart/form-data">
            @csrf
            
            {{-- Chọn ảnh banner --}}
            <div class="mb-3">
              <label class="form-label fw-semibold" for="banner_image">
                Chọn hình ảnh Banner <span class="text-danger">*</span>
              </label>
              <input type="file" id="banner_image" name="image" accept="image/*"
                class="form-control @error('image') is-invalid @enderror"
                onchange="previewBanner(this)" required>
              <div class="form-text small text-muted">
                💡 Kích thước khuyến nghị: <strong>1200 x 400 px</strong> hoặc <strong>1600 x 550 px</strong> (tỉ lệ ngang ~ 3:1). Nhờ công nghệ <em>Ambient Glow</em>, mọi kích thước ảnh (kể cả 16:9) đều sẽ hiển thị trọn vẹn 100% nội dung, tự động hòa sắc nền và không bao giờ bị cắt mất chữ hay logo.
              </div>
              @if ($errors->has('image'))
                <span class="invalid-feedback d-block">{{ $errors->first('image') }}</span>
              @endif

              <!-- Khung xem trước ảnh ngay khi chọn -->
              <div class="mt-3 text-center" id="imagePreviewBox" style="display: none;">
                <div class="small text-muted mb-1 fw-semibold text-start">Xem trước:</div>
                <div class="rounded border p-1 shadow-sm" style="background: #0f172a;">
                  <img id="imagePreview" src="#" alt="Preview" class="img-fluid rounded" style="max-height: 180px; width: 100%; object-fit: contain;">
                </div>
              </div>
            </div>

            {{-- Link liên kết (Tùy chọn) --}}
            <div class="mb-3">
              <label class="form-label fw-semibold" for="link">Liên kết khi nhấp vào banner (Tùy chọn)</label>
              <input type="text" id="link" name="link"
                placeholder="VD: /jobs hoặc link website công ty..."
                class="form-control @error('link') is-invalid @enderror"
                value="{{ old('link') }}">
              <div class="form-text small text-muted">Để trống nếu không muốn đặt link chuyển trang.</div>
            </div>

            {{-- Trạng thái & Thứ tự --}}
            <div class="row">
              <div class="col-6 mb-3">
                <label class="form-label fw-semibold" for="status">Trạng thái</label>
                <select class="form-select" name="status" id="status">
                  <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Hiển thị</option>
                  <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Ẩn</option>
                </select>
              </div>
              <div class="col-6 mb-3">
                <label class="form-label fw-semibold" for="sort_order">Thứ tự ưu tiên</label>
                <input type="number" id="sort_order" name="sort_order"
                  placeholder="0, 1, 2..."
                  class="form-control"
                  value="{{ old('sort_order', 0) }}">
              </div>
            </div>

            <div class="d-grid mt-2">
              <button class="btn btn-success" type="submit">
                <i class="ti ti-upload me-1"></i> Tải lên & Lưu Banner
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- DANH SÁCH BANNER -->
    <div class="col-xl-8 col-lg-7">
      <div class="card shadow-sm border-0">
        <div class="card-header bg-light-subtle d-flex justify-content-between align-items-center py-2.5">
          <h5 class="card-title mb-0 fs-15">Danh sách ảnh Banner ({{ $banners->total() }})</h5>
          <span class="badge bg-success-subtle text-success small">Các banner đang hiển thị sẽ tự động xoay trên trang chủ</span>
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
                  @foreach ($banners as $banner)
                    <tr>
                      <td class="fw-semibold text-center text-muted">#{{ $banner->id }}</td>
                      <td>
                        <a href="{{ asset($banner->image) }}" target="_blank" title="Bấm để xem ảnh gốc">
                          <img src="{{ asset($banner->image) }}" alt="Banner #{{ $banner->id }}"
                            class="rounded border shadow-sm"
                            style="width: 150px; height: 65px; object-fit: cover;">
                        </a>
                      </td>
                      <td>
                        @if (!empty($banner->link))
                          <a href="{{ $banner->link }}" target="_blank" class="text-truncate d-inline-block text-primary small text-decoration-none" style="max-width: 220px;" title="{{ $banner->link }}">
                            <i class="ti ti-link me-1"></i>{{ $banner->link }}
                          </a>
                        @else
                          <span class="text-muted small">Không có</span>
                        @endif
                      </td>
                      <td class="text-center">
                        @if ($banner->status == 1)
                          <span class="badge bg-success-subtle text-success border border-success-subtle">Hiển thị</span>
                        @else
                          <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Đang ẩn</span>
                        @endif
                      </td>
                      <td class="small text-muted">
                        {{ \Carbon\Carbon::parse($banner->created_at)->format('d/m/Y') }}
                      </td>
                      <td class="text-center">
                        <div class="d-flex justify-content-center gap-1">
                          <a href="{{ route('admin.banner.edit', $banner->id) }}" class="btn btn-sm btn-outline-info" title="Sửa ảnh / liên kết">
                            <i class="ti ti-pencil"></i>
                          </a>
                          <form action="{{ route('admin.banner.delete', $banner->id) }}" method="POST"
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
                @else
                  <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                      <i class="ti ti-photo-off fs-24 d-block mb-2 text-secondary"></i>
                      Chưa có ảnh banner nào. Vui lòng chọn ảnh ở form bên trái để tải lên!
                    </td>
                  </tr>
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
          document.getElementById('imagePreviewBox').style.display = 'block';
        }
        reader.readAsDataURL(input.files[0]);
      }
    }
  </script>
@endsection
