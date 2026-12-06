@extends('admin.admin_master')

@section('content')
<style>
  .btn-topwork {
    background: #00b14f;
    border-color: #00b14f;
    color: #ffffff;
    font-weight: 600;
    border-radius: 8px;
    transition: all 0.15s ease;
  }
  .btn-topwork:hover {
    background: #009643;
    border-color: #009643;
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(0, 177, 79, 0.25);
  }
  .hb-form-card {
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    background: #ffffff;
  }
  .hb-preview-frame {
    width: 100%;
    height: 156px;
    border-radius: 10px;
    border: 1px dashed #cbd5e1;
    background: #f8fafc;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
  }
  .hb-preview-frame img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }
</style>

<!-- Header trang -->
<div class="page-title-head d-flex align-items-sm-center flex-sm-row flex-column justify-content-between gap-2 mb-3">
  <div>
    <h4 class="fs-18 fw-bold mb-1 text-dark">
      {{ $isEdit ? 'Chỉnh sửa bài viết cẩm nang' : 'Thêm bài viết cẩm nang mới' }}
    </h4>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 fs-12">
        <li class="breadcrumb-item"><a href="{{ route('admin.home') }}">Trang chủ</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.handbook.index') }}">Cẩm nang nghề nghiệp</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $isEdit ? 'Chỉnh sửa' : 'Viết bài mới' }}</li>
      </ol>
    </nav>
  </div>
  <div class="d-flex align-items-center gap-2">
    @if ($isEdit && !empty($article['slug']))
      <a href="{{ route('career.handbook.detail', $article['slug']) }}" target="_blank"
        class="btn btn-outline-success btn-sm px-3 py-1.5 rounded-2">
        <i class="ti ti-external-link me-1"></i> Xem bài viết
      </a>
    @endif
    <a href="{{ route('admin.handbook.index') }}" class="btn btn-outline-secondary btn-sm px-3 py-1.5 rounded-2">
      <i class="ti ti-arrow-left me-1"></i> Quay lại danh sách
    </a>
  </div>
</div>

<form method="POST" enctype="multipart/form-data"
  action="{{ $isEdit ? route('admin.handbook.update', $article['slug']) : route('admin.handbook.store') }}">
  @csrf

  <div class="row g-3">
    <!-- Cột nội dung chính -->
    <div class="col-lg-8">
      <div class="card hb-form-card shadow-sm mb-0">
        <div class="card-header bg-white border-bottom py-3 px-3 px-md-4">
          <h5 class="mb-0 fw-bold text-dark fs-15">
            <i class="ti ti-file-description text-success me-1"></i> Nội dung bài viết
          </h5>
        </div>
        <div class="card-body p-3 p-md-4">
          <!-- Tiêu đề -->
          <div class="mb-3">
            <label for="title" class="form-label fw-semibold text-dark">
              Tiêu đề bài viết <span class="text-danger">*</span>
            </label>
            <input type="text" id="title" name="title"
              class="form-control @error('title') is-invalid @enderror"
              placeholder="VD: Bí quyết viết CV chuẩn ATS chinh phục nhà tuyển dụng..."
              value="{{ old('title', $article['title'] ?? '') }}" required>
            @error('title')
              <span class="invalid-feedback d-block">{{ $message }}</span>
            @enderror
          </div>

          <!-- Đoạn tóm tắt ngắn (Excerpt) -->
          <div class="mb-3">
            <label for="excerpt" class="form-label fw-semibold text-dark">
              Tóm tắt ngắn (Excerpt) <span class="text-danger">*</span>
            </label>
            <textarea id="excerpt" name="excerpt" rows="3"
              class="form-control @error('excerpt') is-invalid @enderror"
              placeholder="Nhập 2 - 3 câu mô tả ngắn gọn nội dung cốt lõi hiển thị trên thẻ bài viết..." required>{{ old('excerpt', $article['excerpt'] ?? ($article['summary'] ?? '')) }}</textarea>
            @error('excerpt')
              <span class="invalid-feedback d-block">{{ $message }}</span>
            @enderror
          </div>

          <!-- Nội dung HTML chi tiết -->
          <div class="mb-0">
            <label for="content" class="form-label fw-semibold text-dark">
              Nội dung chi tiết (HTML) <span class="text-danger">*</span>
            </label>
            <textarea id="content" name="content" rows="14"
              class="form-control textarea @error('content') is-invalid @enderror"
              placeholder="Nhập nội dung bài viết (hỗ trợ thẻ HTML h3, p, ul, li, strong, table...)">{{ old('content', $article['content'] ?? '') }}</textarea>
            <div class="form-text fs-12 text-muted mt-1">
              Mẹo: Sử dụng thẻ <code>&lt;h3&gt;</code> cho các tiêu đề mục chính để bố cục bài viết rõ ràng và tự động trích xuất điểm cốt lõi.
            </div>
            @error('content')
              <span class="invalid-feedback d-block">{{ $message }}</span>
            @enderror
          </div>
        </div>
      </div>
    </div>

    <!-- Cột thiết lập xuất bản & phân loại -->
    <div class="col-lg-4">
      <div class="card hb-form-card shadow-sm mb-3">
        <div class="card-header bg-white border-bottom py-3 px-3 px-md-4">
          <h5 class="mb-0 fw-bold text-dark fs-15">
            <i class="ti ti-settings text-success me-1"></i> Thiết lập & Xuất bản
          </h5>
        </div>
        <div class="card-body p-3 p-md-4">
          <!-- Chuyên mục -->
          <div class="mb-3">
            <label for="category" class="form-label fw-semibold text-dark">
              Chuyên mục <span class="text-danger">*</span>
            </label>
            @php
              $currentCategory = old('category', $article['category'] ?? 'cv_tips');
            @endphp
            <select id="category" name="category" class="form-select @error('category') is-invalid @enderror" required>
              @foreach ($categories as $cat)
                <option value="{{ $cat['id'] }}" {{ $currentCategory === $cat['id'] ? 'selected' : '' }}>
                  {{ $cat['name'] }}
                </option>
              @endforeach
            </select>
            @error('category')
              <span class="invalid-feedback d-block">{{ $message }}</span>
            @enderror
          </div>

          <!-- Thời lượng đọc -->
          <div class="mb-3">
            <label for="read_time" class="form-label fw-semibold text-dark">
              Thời lượng đọc <span class="text-danger">*</span>
            </label>
            <input type="text" id="read_time" name="read_time"
              class="form-control @error('read_time') is-invalid @enderror"
              placeholder="VD: 5 phút đọc"
              value="{{ old('read_time', $article['read_time'] ?? '5 phút đọc') }}" required>
            @error('read_time')
              <span class="invalid-feedback d-block">{{ $message }}</span>
            @enderror
          </div>

          <!-- Trạng thái -->
          <div class="mb-3">
            <label for="handbook_status" class="form-label fw-semibold text-dark">
              Trạng thái hiển thị <span class="text-danger">*</span>
            </label>
            @php
              $currentStatus = (string) old('status', isset($article['status']) ? $article['status'] : 1);
            @endphp
            <select id="handbook_status" name="status" class="form-select @error('status') is-invalid @enderror" required>
              <option value="1" {{ $currentStatus === '1' ? 'selected' : '' }}>Xuất bản (Hiển thị công khai)</option>
              <option value="0" {{ $currentStatus === '0' ? 'selected' : '' }}>Bản nháp (Tạm ẩn)</option>
            </select>
            @error('status')
              <span class="invalid-feedback d-block">{{ $message }}</span>
            @enderror
          </div>

          <!-- Ảnh đại diện (Tải từ máy hoặc dán URL) -->
          <div class="mb-3">
            @php
              $currentImage = old('image', $article['image'] ?? '');
            @endphp
            <div class="d-flex align-items-center justify-content-between mb-1">
              <label for="image_file" class="form-label mb-0">
                Ảnh đại diện (Tùy chọn)
              </label>
              <button type="button" id="hbClearImgBtn"
                class="btn btn-xs btn-outline-danger py-0 px-2 {{ !empty($currentImage) ? '' : 'd-none' }}"
                onclick="clearHandbookImage()">
                <i class="ti ti-x me-1"></i>Xóa ảnh
              </button>
            </div>
            <input type="hidden" id="remove_image" name="remove_image" value="0">

            <input type="file" id="image_file" name="image_file" accept="image/*"
              class="form-control @error('image_file') is-invalid @enderror"
              onchange="previewHandbookFile(this)">
            @error('image_file')
              <span class="invalid-feedback d-block">{{ $message }}</span>
            @enderror

            <div class="mt-2">
              <input type="text" id="image" name="image"
                class="form-control form-control-sm @error('image') is-invalid @enderror"
                placeholder="Hoặc dán URL ảnh (https://...)"
                value="{{ $currentImage }}"
                oninput="updateHandbookImagePreview(this.value)">
              @error('image')
                <span class="invalid-feedback d-block">{{ $message }}</span>
              @enderror
            </div>

            <!-- Xem trước ảnh đại diện -->
            <div class="hb-preview-frame mt-2">
              <img id="hbPreviewImg" src="{{ $currentImage ?: '#' }}" alt="Xem trước ảnh"
                style="{{ !empty($currentImage) ? '' : 'display: none;' }}"
                onerror="this.style.display='none'; document.getElementById('hbPreviewPlaceholder').style.display='block';">
              <div id="hbPreviewPlaceholder" class="text-center px-3 text-muted fs-12"
                style="{{ !empty($currentImage) ? 'display: none;' : '' }}">
                <i class="ti ti-photo fs-28 d-block mb-1 text-secondary"></i>
                Chọn ảnh từ máy hoặc dán URL (để trống sẽ dùng nền màu chuyên mục)
              </div>
            </div>
          </div>

          @if ($isEdit && !empty($article['slug']))
            <div class="p-2.5 rounded-2 bg-light border fs-12 text-muted mb-3">
              <div class="fw-semibold text-dark mb-0.5">Đường dẫn (Slug):</div>
              <code class="text-success">{{ $article['slug'] }}</code>
            </div>
          @endif

          <div class="d-grid gap-2 pt-1">
            <button type="submit" class="btn btn-topwork py-2">
              <i class="ti ti-device-floppy me-1"></i>
              {{ $isEdit ? 'Lưu thay đổi bài viết' : 'Đăng bài viết mới' }}
            </button>
            <a href="{{ route('admin.handbook.index') }}" class="btn btn-light border py-2 text-secondary fw-medium">
              Hủy bỏ
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</form>

<script>
  function previewHandbookFile(input) {
    var img = document.getElementById('hbPreviewImg');
    var placeholder = document.getElementById('hbPreviewPlaceholder');
    var clearBtn = document.getElementById('hbClearImgBtn');
    var removeInput = document.getElementById('remove_image');
    if (removeInput) removeInput.value = '0';

    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function(e) {
        img.src = e.target.result;
        img.style.display = 'block';
        placeholder.style.display = 'none';
        if (clearBtn) clearBtn.classList.remove('d-none');
      };
      reader.readAsDataURL(input.files[0]);
    }
  }

  function updateHandbookImagePreview(url) {
    var trimmed = (url || '').trim();
    var img = document.getElementById('hbPreviewImg');
    var placeholder = document.getElementById('hbPreviewPlaceholder');
    var clearBtn = document.getElementById('hbClearImgBtn');
    var removeInput = document.getElementById('remove_image');
    if (!img || !placeholder) return;
    if (removeInput) removeInput.value = '0';

    if (trimmed.length > 0) {
      img.src = trimmed;
      img.style.display = 'block';
      placeholder.style.display = 'none';
      if (clearBtn) clearBtn.classList.remove('d-none');
    } else {
      img.removeAttribute('src');
      img.style.display = 'none';
      placeholder.style.display = 'block';
      if (clearBtn) clearBtn.classList.add('d-none');
    }
  }

  function clearHandbookImage() {
    var fileInput = document.getElementById('image_file');
    var urlInput = document.getElementById('image');
    var removeInput = document.getElementById('remove_image');
    var img = document.getElementById('hbPreviewImg');
    var placeholder = document.getElementById('hbPreviewPlaceholder');
    var clearBtn = document.getElementById('hbClearImgBtn');
    if (fileInput) fileInput.value = '';
    if (urlInput) urlInput.value = '';
    if (removeInput) removeInput.value = '1';
    if (img) {
      img.removeAttribute('src');
      img.style.display = 'none';
    }
    if (placeholder) placeholder.style.display = 'block';
    if (clearBtn) clearBtn.classList.add('d-none');
  }
</script>
@endsection
