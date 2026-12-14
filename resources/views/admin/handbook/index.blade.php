@extends('admin.admin_master')

@section('content')
<style>
  .hb-stat-card {
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    background: #ffffff;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }
  .hb-stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
  }
  .hb-stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    flex-shrink: 0;
  }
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
  .hb-thumb-box {
    width: 72px;
    height: 48px;
    border-radius: 8px;
    overflow: hidden;
    border: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    font-size: 18px;
    flex-shrink: 0;
  }
  .hb-thumb-img {
    width: 72px;
    height: 48px;
    border-radius: 8px;
    object-fit: cover;
    border: 1px solid #e2e8f0;
    display: block;
  }
  .hb-title-link {
    color: #0f172a;
    font-weight: 600;
    font-size: 13.5px;
    text-decoration: none;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    transition: color 0.15s ease;
  }
  .hb-title-link:hover {
    color: #00b14f;
  }
  .hb-badge-active {
    background: #ecfdf5;
    color: #047857;
    border: 1px solid #a7f3d0;
    font-weight: 600;
    font-size: 11.5px;
    padding: 4px 10px;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    white-space: nowrap;
  }
  .hb-badge-draft {
    background: #f1f5f9;
    color: #475569;
    border: 1px solid #cbd5e1;
    font-weight: 600;
    font-size: 11.5px;
    padding: 4px 10px;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    white-space: nowrap;
  }
</style>

<!-- Header trang -->
<div class="page-title-head d-flex align-items-sm-center flex-sm-row flex-column justify-content-between gap-2 mb-3">
  <div>
    <h4 class="fs-18 fw-bold mb-1 text-dark">Quản lý Cẩm nang nghề nghiệp</h4>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 fs-12">
        <li class="breadcrumb-item"><a href="{{ route('admin.home') }}">Trang chủ</a></li>
        <li class="breadcrumb-item active" aria-current="page">Cẩm nang nghề nghiệp</li>
      </ol>
    </nav>
  </div>
  <div class="d-flex align-items-center gap-2">
    <a href="{{ route('career.handbook') }}" target="_blank" class="btn btn-outline-secondary btn-sm px-3 py-1.5 rounded-2">
      <i class="ti ti-external-link me-1"></i> Trang công khai
    </a>
    <a href="{{ route('admin.handbook.create') }}" class="btn btn-topwork btn-sm px-3 py-1.5 shadow-sm">
      <i class="ti ti-plus me-1"></i> Viết bài mới
    </a>
  </div>
</div>

<!-- 3 Thẻ thống kê -->
<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="card hb-stat-card mb-0">
      <div class="card-body p-3 d-flex align-items-center gap-3">
        <div class="hb-stat-icon bg-primary-subtle text-primary">
          <i class="ti ti-notebook"></i>
        </div>
        <div>
          <div class="text-muted fs-12 fw-medium">Tổng số bài viết cẩm nang</div>
          <h4 class="fw-bold mb-0 text-dark">{{ number_format($totalCount) }}</h4>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card hb-stat-card mb-0">
      <div class="card-body p-3 d-flex align-items-center gap-3">
        <div class="hb-stat-icon bg-success-subtle text-success">
          <i class="ti ti-circle-check"></i>
        </div>
        <div>
          <div class="text-muted fs-12 fw-medium">Đang xuất bản công khai</div>
          <h4 class="fw-bold mb-0 text-dark">{{ number_format($publishedCount) }}</h4>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card hb-stat-card mb-0">
      <div class="card-body p-3 d-flex align-items-center gap-3">
        <div class="hb-stat-icon bg-secondary-subtle text-secondary">
          <i class="ti ti-eye-off"></i>
        </div>
        <div>
          <div class="text-muted fs-12 fw-medium">Bản nháp / Đang tạm ẩn</div>
          <h4 class="fw-bold mb-0 text-dark">{{ number_format($draftCount) }}</h4>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Danh sách bài viết -->
<div class="card border-0 shadow-sm rounded-3">
  <div class="card-header bg-white border-bottom py-3 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
    <h5 class="mb-0 fw-bold text-dark fs-15">
      <i class="ti ti-list-details text-success me-1"></i> Danh sách bài viết ({{ count($articles) }})
    </h5>
  </div>

  <div class="card-body p-3 p-md-4">
    <!-- Bộ lọc tìm kiếm -->
    <form action="{{ route('admin.handbook.index') }}" method="GET" class="row g-2 mb-3">
      <div class="col-md-5">
        <div class="input-group input-group-sm">
          <span class="input-group-text bg-light border-end-0"><i class="ti ti-search text-muted"></i></span>
          <input type="text" name="keyword" class="form-control border-start-0 ps-0"
            placeholder="Tìm theo tiêu đề, tóm tắt hoặc đường dẫn slug..."
            value="{{ $keyword }}">
        </div>
      </div>
      <div class="col-md-3">
        <select name="category" class="form-select form-select-sm">
          @foreach ($categories as $cat)
            <option value="{{ $cat['id'] }}" {{ $selectedCategory === $cat['id'] ? 'selected' : '' }}>
              {{ $cat['name'] }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <select name="status" class="form-select form-select-sm">
          <option value="all" {{ $selectedStatus === 'all' ? 'selected' : '' }}>Tất cả trạng thái</option>
          <option value="1" {{ $selectedStatus === '1' ? 'selected' : '' }}>Đang xuất bản</option>
          <option value="0" {{ $selectedStatus === '0' ? 'selected' : '' }}>Bản nháp / Ẩn</option>
        </select>
      </div>
      <div class="col-md-2 d-flex gap-1">
        <button type="submit" class="btn btn-topwork btn-sm flex-grow-1">
          <i class="ti ti-filter me-1"></i> Lọc
        </button>
        <a href="{{ route('admin.handbook.index') }}" class="btn btn-outline-secondary btn-sm" title="Đặt lại bộ lọc">
          <i class="ti ti-refresh"></i>
        </a>
      </div>
    </form>

    <!-- Bảng dữ liệu -->
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0" style="font-size: 13px; width: 100%;">
        <thead class="table-light">
          <tr>
            <th style="width: 36px;" class="text-center px-2">#</th>
            <th style="width: 64px;" class="px-2">Ảnh</th>
            <th class="px-2">Tiêu đề & Liên kết bài viết</th>
            <th style="width: 150px;" class="px-2">Chuyên mục</th>
            <th style="width: 105px;" class="text-center px-2">Trạng thái</th>
            <th style="width: 115px;" class="text-center px-2">Thao tác</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($articles as $idx => $item)
            <tr>
              <td class="text-center text-muted fw-medium px-2">{{ $idx + 1 }}</td>
              <td class="px-2">
                @if (!empty($item['image']))
                  <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="hb-thumb-img"
                    style="width: 56px; height: 42px;"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                  <div class="hb-thumb-box" style="display: none; width: 56px; height: 42px; background: {{ $item['category_color'] ?? '#00b14f' }};">
                    <i class="ti ti-book"></i>
                  </div>
                @else
                  <div class="hb-thumb-box" style="width: 56px; height: 42px; background: {{ $item['gradient'] ?? 'linear-gradient(135deg, #10b981 0%, #059669 100%)' }};">
                    <i class="ti ti-book"></i>
                  </div>
                @endif
              </td>
              <td class="px-2">
                <a href="{{ route('admin.handbook.edit', $item['slug']) }}" class="hb-title-link mb-1" title="{{ $item['title'] }}">
                  {{ $item['title'] }}
                </a>
                <div class="text-muted fs-12 text-truncate mb-1" style="max-width: 280px;">
                  {{ $item['excerpt'] ?: $item['summary'] }}
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2 fs-11 text-muted">
                  <span><i class="ti ti-calendar me-1"></i>{{ $item['published_at'] }}</span>
                  <span>&bull;</span>
                  <span><i class="ti ti-clock me-1"></i>{{ $item['read_time'] }}</span>
                  <span>&bull;</span>
                  <a href="{{ route('career.handbook.detail', $item['slug']) }}" target="_blank" class="text-success text-decoration-none fw-medium">
                    <i class="ti ti-external-link me-0.5"></i>Xem bài viết
                  </a>
                </div>
              </td>
              <td class="px-2">
                <span class="badge bg-light text-dark border px-2 py-1 fw-medium text-wrap text-start" style="line-height: 1.35;">
                  {{ $item['category_name'] }}
                </span>
              </td>
              <td class="text-center text-nowrap px-2">
                @if ((int) ($item['status'] ?? 1) === 1)
                  <span class="hb-badge-active">
                    <i class="ti ti-point-filled"></i> Xuất bản
                  </span>
                @else
                  <span class="hb-badge-draft">
                    <i class="ti ti-point-filled"></i> Đang ẩn
                  </span>
                @endif
              </td>
              <td class="text-center text-nowrap px-2">
                <div class="btn-group btn-group-sm">
                  <a href="{{ route('career.handbook.detail', $item['slug']) }}" target="_blank"
                    class="btn btn-outline-success" title="Xem bài viết công khai">
                    <i class="ti ti-eye"></i>
                  </a>
                  <a href="{{ route('admin.handbook.edit', $item['slug']) }}"
                    class="btn btn-outline-primary" title="Chỉnh sửa bài viết">
                    <i class="ti ti-pencil"></i>
                  </a>
                  <button type="button" class="btn btn-outline-danger" title="Xóa bài viết"
                    onclick="confirmDeleteHandbook('{{ $item['slug'] }}', '{{ addslashes($item['title']) }}')">
                    <i class="ti ti-trash"></i>
                  </button>
                </div>
                <form id="delete-handbook-{{ $item['slug'] }}"
                  action="{{ route('admin.handbook.destroy', $item['slug']) }}" method="POST" class="d-none">
                  @csrf
                  @method('DELETE')
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center py-5 text-muted">
                <i class="ti ti-notebook-off fs-36 d-block mb-2 text-secondary"></i>
                <div class="fw-semibold text-dark mb-1">Không tìm thấy bài viết cẩm nang nào</div>
                <div class="fs-12 mb-3">Thử thay đổi bộ lọc tìm kiếm hoặc thêm bài viết mới cho hệ thống.</div>
                <a href="{{ route('admin.handbook.create') }}" class="btn btn-topwork btn-sm px-3">
                  <i class="ti ti-plus me-1"></i> Viết bài cẩm nang đầu tiên
                </a>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
  function confirmDeleteHandbook(slug, title) {
    var form = document.getElementById('delete-handbook-' + slug);
    if (!form) return;

    if (typeof Swal !== 'undefined') {
      Swal.fire({
        title: 'Xóa bài viết cẩm nang?',
        text: 'Bạn có chắc chắn muốn xóa bài viết "' + title + '" không? Hành động này không thể hoàn tác.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Đồng ý xóa',
        cancelButtonText: 'Hủy'
      }).then(function(result) {
        if (result.isConfirmed) {
          form.submit();
        }
      });
    } else if (confirm('Bạn có chắc chắn muốn xóa bài viết "' + title + '"?')) {
      form.submit();
    }
  }
</script>
@endsection
