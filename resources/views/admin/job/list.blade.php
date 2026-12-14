@extends('admin.admin_master')
@section('content')
  <div class="page-title-head d-flex align-items-sm-center flex-sm-row flex-column gap-2">
    <div class="flex-grow-1">
      <h4 class="fs-18 fw-semibold mb-0">Quản lý tin việc làm</h4>
    </div>
    <form action="{{ route('admin.job') }}" class="row row-cols-lg-auto g-2 align-items-center">
      @if (request()->has('status') && request('status') !== '')
        <input type="hidden" name="status" value="{{ request('status') }}">
      @endif
      @if (request('vip') == '1')
        <input type="hidden" name="vip" value="1">
      @endif
      <div class="col">
        <input type="text" class="form-control" name="keyword" placeholder="Tên việc cần tìm ?"
          value="{{ Request::get('keyword') }}">
      </div>
      <div class="col">
        <input class="form-control" value="{{ Request::get('date') }}" id="example-date" type="date" name="date">
      </div>
      <div class="col">
        <button type="submit" class="btn btn-success">Tìm kiếm</button>
      </div>
      @if (request()->has('keyword') || request()->has('date') || request()->has('status') || request('vip') == '1')
        <div class="col">
          <a href="{{ route('admin.job') }}" class="btn btn-outline-secondary">Xóa lọc</a>
        </div>
      @endif
    </form>
  </div>

  {{-- Tabs lọc trạng thái --}}
  <div class="row mb-3">
    <div class="col-12">
      <div class="d-flex flex-wrap gap-2 align-items-center">
        <a href="{{ route('admin.job', array_merge(request()->except('status', 'vip', 'page'))) }}"
          class="btn btn-sm {{ (!request()->has('status') || request('status') === '' || request('status') === 'all') && request('vip') != '1' ? 'btn-primary' : 'btn-light border' }}">
          Tất cả việc làm <span class="badge bg-white text-dark ms-1">{{ $allCount ?? 0 }}</span>
        </a>
        <a href="{{ route('admin.job', array_merge(request()->except('vip', 'page'), ['status' => 0])) }}"
          class="btn btn-sm {{ (request('status') === '0' || request('status') === 0) && request('vip') != '1' ? 'btn-danger' : 'btn-outline-danger' }}">
          Chờ duyệt
          <span class="badge {{ (request('status') === '0' || request('status') === 0) && request('vip') != '1' ? 'bg-white text-danger' : 'bg-danger text-white' }} ms-1">{{ $pendingCount ?? 0 }}</span>
        </a>
        <a href="{{ route('admin.job', array_merge(request()->except('vip', 'page'), ['status' => 1])) }}"
          class="btn btn-sm {{ (request('status') === '1' || request('status') === 1) && request('vip') != '1' ? 'btn-success' : 'btn-outline-success' }}">
          Đã duyệt
          <span class="badge {{ (request('status') === '1' || request('status') === 1) && request('vip') != '1' ? 'bg-white text-success' : 'bg-success text-white' }} ms-1">{{ $approvedCount ?? 0 }}</span>
        </a>
        <a href="{{ route('admin.job', array_merge(request()->except('vip', 'page'), ['status' => 2])) }}"
          class="btn btn-sm {{ (request('status') === '2' || request('status') === 2) && request('vip') != '1' ? 'btn-secondary' : 'btn-outline-secondary' }}">
          Đã khóa
          <span class="badge {{ (request('status') === '2' || request('status') === 2) && request('vip') != '1' ? 'bg-white text-secondary' : 'bg-secondary text-white' }} ms-1">{{ $lockedCount ?? 0 }}</span>
        </a>
        <a href="{{ route('admin.job', array_merge(request()->except('status', 'page'), ['vip' => 1])) }}"
          class="btn btn-sm {{ request('vip') == '1' ? 'btn-warning text-dark fw-semibold' : 'btn-outline-warning text-dark' }}">
          <i class="ti ti-crown me-1"></i>Tin VIP
          <span class="badge {{ request('vip') == '1' ? 'bg-dark text-warning' : 'bg-warning text-dark' }} ms-1">{{ $vipCount ?? 0 }}</span>
        </a>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-xl-12">
      <div class="card">
        <div class="d-flex card-header justify-content-between align-items-center flex-wrap gap-2">
          <div class="d-flex align-items-center gap-2">
            <h4 class="header-title mb-0">Danh sách tin việc làm</h4>
            @if (($pendingCount ?? 0) > 0)
              <span class="badge bg-danger-subtle text-danger fs-12 px-2.5 py-1 rounded-pill">
                Có {{ $pendingCount }} tin cần duyệt
              </span>
            @endif
          </div>
          <a href="{{ route('admin.export.jobs', request()->query()) }}" class="btn btn-sm btn-outline-success fw-semibold">
            <i class="ti ti-file-spreadsheet me-1"></i> Xuất Excel
          </a>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
          @if ($jobs->isNotEmpty())
            <table class="table table-striped align-middle mb-0">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Tiêu đề</th>
                  <th>Trạng thái</th>
                  <th class="text-center">Tin VIP</th>
                  <th>Tên ngành nghề</th>
                  <th>Thời gian</th>
                  <th class="text-center">Thao tác</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($jobs as $item)
                  <tr>
                    <td>{{ $item->id }}</td>
                    <td>
                      <a href="{{ route('admin.edit.job', $item->id) }}" class="fw-semibold text-dark text-decoration-none hover-primary">
                        {{ $item->title }}
                      </a>
                      @if ($item->isFeatured)
                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle ms-1">VIP</span>
                      @endif
                    </td>
                    <td>
                      @if ($item->status == env('STATUS_APPROVED'))
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Đã duyệt</span>
                      @elseif ($item->status == env('STATUS_PENDING'))
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 fw-bold">Chờ duyệt</span>
                      @elseif ($item->status == env('STATUS_LOCKED'))
                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1">Đã khóa</span>
                      @endif
                    </td>
                    <td class="text-center">
                      <form action="{{ route('admin.job.toggleFeatured', $item->id) }}" method="POST" class="d-inline">
                        @csrf
                        @if ($item->isFeatured)
                          <button type="submit" class="btn btn-sm btn-warning text-dark fw-semibold py-0.5 px-2" title="Nhấn 1 click để tắt Tin VIP">
                            <i class="ti ti-star-filled me-1"></i>Đang VIP
                          </button>
                        @else
                          <button type="submit" class="btn btn-sm btn-outline-secondary py-0.5 px-2" title="Nhấn 1 click để bật Tin VIP nổi bật">
                            <i class="ti ti-crown me-1"></i>Bật VIP
                          </button>
                        @endif
                      </form>
                    </td>
                    <td>{{ $item->career->name ?? 'Chưa phân loại' }}</td>
                    <td class="text-nowrap">
                      <div>{{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') }}</div>
                      @if (!empty($item->expiration_date))
                        @php
                          $expDate = \Carbon\Carbon::parse($item->expiration_date);
                          $isExpired = $expDate->endOfDay()->isPast();
                        @endphp
                        <div class="small {{ $isExpired ? 'text-danger fw-semibold' : 'text-muted' }}" style="font-size: 11.5px;">
                          Hạn: {{ $expDate->format('d/m/Y') }}
                        </div>
                      @else
                        <div class="small text-muted" style="font-size: 11.5px;">Chưa đặt hạn</div>
                      @endif
                    </td>
                    <td class="text-muted text-center">
                      <a href="{{ route('admin.edit.job', $item->id) }}" class="link-reset fs-20 p-1 text-primary" title="Xem chi tiết và duyệt tin">
                        {!! file_get_contents(public_path('admin/icon/pencil.svg')) !!}
                      </a>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
            <div class="mt-3">
              {{ $jobs->links() }}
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
