@extends('admin.admin_master')
@section('content')
  <div class="page-title-head d-flex align-items-sm-center flex-sm-row flex-column gap-2 mb-3">
    <div class="flex-grow-1">
      <h4 class="fs-18 fw-semibold mb-0">Quản lý Đơn hàng, Doanh thu &amp; Kê khai Thuế</h4>
      <p class="text-muted small mb-0">Theo dõi doanh thu theo kỳ (1–2–3 tháng hoặc tùy chọn), tính thuế GTGT / TNDN, lợi nhuận ròng và duyệt đơn NTD</p>
    </div>
    <div>
      <a href="{{ route('admin.orders.exportRevenue', request()->query()) }}" class="btn btn-sm btn-success fw-semibold">
        <i class="ti ti-download me-1"></i> Xuất báo cáo thuế (.csv)
      </a>
    </div>
  </div>

  {{-- Thanh chọn kỳ báo cáo (1 / 2 / 3 tháng / Tất cả / Tùy chọn ngày) & Thuế suất --}}
  <div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-3">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2 border-bottom">
        <div class="d-flex flex-wrap align-items-center gap-2">
          <span class="small fw-semibold text-muted me-1">Kỳ báo cáo:</span>
          @php
            $baseParams = [
              'status' => $statusFilter,
              'vat_rate' => $report['vat_rate'],
              'cit_rate' => $report['cit_rate'],
              'operating_cost' => $report['operating_cost'],
            ];
          @endphp
          <a href="{{ route('admin.orders.index', array_merge($baseParams, ['period' => '1m'])) }}"
            class="btn btn-sm {{ $report['period'] === '1m' ? 'btn-success fw-semibold' : 'btn-outline-secondary' }}">
            1 tháng
          </a>
          <a href="{{ route('admin.orders.index', array_merge($baseParams, ['period' => '2m'])) }}"
            class="btn btn-sm {{ $report['period'] === '2m' ? 'btn-success fw-semibold' : 'btn-outline-secondary' }}">
            2 tháng
          </a>
          <a href="{{ route('admin.orders.index', array_merge($baseParams, ['period' => '3m'])) }}"
            class="btn btn-sm {{ $report['period'] === '3m' ? 'btn-success fw-semibold' : 'btn-outline-secondary' }}">
            3 tháng
          </a>
          <a href="{{ route('admin.orders.index', array_merge($baseParams, ['period' => 'all'])) }}"
            class="btn btn-sm {{ $report['period'] === 'all' ? 'btn-dark fw-semibold' : 'btn-outline-secondary' }}">
            Tất cả
          </a>
        </div>
        <span class="badge bg-light text-dark border px-2.5 py-1.5 fw-medium">
          <i class="ti ti-calendar me-1 text-success"></i>{{ $report['period_label'] }}
        </span>
      </div>

      <form action="{{ route('admin.orders.index') }}" method="GET" class="row g-2 align-items-end">
        <input type="hidden" name="period" value="custom">
        <input type="hidden" name="status" value="{{ $statusFilter }}">
        <div class="col-md-2 col-sm-6">
          <label class="form-label small text-muted mb-1">Từ ngày</label>
          <input type="date" name="from_date" value="{{ $report['from_date'] }}" class="form-control form-control-sm">
        </div>
        <div class="col-md-2 col-sm-6">
          <label class="form-label small text-muted mb-1">Đến ngày</label>
          <input type="date" name="to_date" value="{{ $report['to_date'] }}" class="form-control form-control-sm">
        </div>
        <div class="col-md-2 col-sm-4">
          <label class="form-label small text-muted mb-1">Thuế GTGT / VAT (%)</label>
          <input type="number" step="0.5" min="0" max="30" name="vat_rate" value="{{ $report['vat_rate'] }}" class="form-control form-control-sm">
        </div>
        <div class="col-md-2 col-sm-4">
          <label class="form-label small text-muted mb-1">Thuế TNDN (%)</label>
          <input type="number" step="0.5" min="0" max="50" name="cit_rate" value="{{ $report['cit_rate'] }}" class="form-control form-control-sm">
        </div>
        <div class="col-md-2 col-sm-4">
          <label class="form-label small text-muted mb-1">Chi phí vận hành (đ)</label>
          <input type="number" min="0" step="10000" name="operating_cost" value="{{ $report['operating_cost'] }}" class="form-control form-control-sm" placeholder="0">
        </div>
        <div class="col-md-2">
          <button type="submit" class="btn btn-sm btn-primary w-100 fw-semibold">
            <i class="ti ti-calculator me-1"></i> Tính doanh thu
          </button>
        </div>
      </form>
    </div>
  </div>

  {{-- 4 Thẻ chỉ số Doanh thu - Thuế phải nộp - Lợi nhuận sau thuế --}}
  <div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
      <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #00b14f !important;">
        <div class="card-body">
          <div class="text-muted small mb-1">Tổng doanh thu (trong kỳ)</div>
          <h4 class="fw-bold text-dark mb-1">{{ number_format($report['gross_revenue'], 0, ',', '.') }}đ</h4>
          <div class="small text-muted">{{ $report['approved_orders_count'] }} đơn đã duyệt · Sau VAT: <strong>{{ number_format($report['revenue_excl_vat'], 0, ',', '.') }}đ</strong></div>
        </div>
      </div>
    </div>

    <div class="col-md-3 col-sm-6">
      <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #ef4444 !important;">
        <div class="card-body">
          <div class="text-muted small mb-1">Tổng thuế phải đóng</div>
          <h4 class="fw-bold text-danger mb-1">{{ number_format($report['total_tax'], 0, ',', '.') }}đ</h4>
          <div class="small text-muted">
            VAT ({{ $report['vat_rate'] }}%): <strong>{{ number_format($report['vat_tax'], 0, ',', '.') }}đ</strong>
            · TNDN ({{ $report['cit_rate'] }}%): <strong>{{ number_format($report['cit_tax'], 0, ',', '.') }}đ</strong>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 col-sm-6">
      <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #0284c7 !important;">
        <div class="card-body">
          <div class="text-muted small mb-1">Lợi nhuận ròng (sau thuế)</div>
          <h4 class="fw-bold {{ $report['net_profit'] >= 0 ? 'text-success' : 'text-danger' }} mb-1">
            {{ number_format($report['net_profit'], 0, ',', '.') }}đ
          </h4>
          <div class="small text-muted">
            Trước thuế: <strong>{{ number_format($report['profit_before_tax'], 0, ',', '.') }}đ</strong>
            @if ($report['operating_cost'] > 0)
              · CP: {{ number_format($report['operating_cost'], 0, ',', '.') }}đ
            @endif
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 col-sm-6">
      <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #f59e0b !important;">
        <div class="card-body">
          <div class="text-muted small mb-1">Đơn chờ duyệt / NTD Pro-VIP</div>
          <h4 class="fw-bold text-warning mb-1">{{ $stats['pending_count'] }} <span class="fs-14 text-muted fw-normal">đơn chờ</span></h4>
          <div class="small text-muted">Đang hoạt động: <strong class="text-dark">{{ $stats['active_plans'] }}</strong> doanh nghiệp trả phí</div>
        </div>
      </div>
    </div>
  </div>

  {{-- Bảng tổng hợp Doanh thu & Nghĩa vụ thuế theo từng tháng --}}
  @if (!empty($report['monthly_breakdown']))
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-header bg-white py-2.5 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-semibold text-dark">Bảng kê khai Doanh thu – Thuế – Lợi nhuận theo từng tháng</h6>
        <span class="small text-muted">VAT {{ $report['vat_rate'] }}% (tách từ giá bán) · TNDN {{ $report['cit_rate'] }}%</span>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-sm table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th class="ps-3 py-2">Tháng</th>
                <th class="py-2 text-center">Số đơn duyệt</th>
                <th class="py-2 text-end">Doanh thu gộp</th>
                <th class="py-2 text-end">Thuế GTGT ({{ $report['vat_rate'] }}%)</th>
                <th class="py-2 text-end">Doanh thu tính thuế</th>
                <th class="py-2 text-end">Thuế TNDN ({{ $report['cit_rate'] }}%)</th>
                <th class="py-2 text-end">Tổng thuế nộp</th>
                <th class="py-2 text-end pe-3">Lợi nhuận sau thuế</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($report['monthly_breakdown'] as $mRow)
                <tr>
                  <td class="ps-3 fw-semibold text-dark">{{ $mRow['month_label'] }}</td>
                  <td class="text-center">{{ $mRow['order_count'] }}</td>
                  <td class="text-end fw-semibold">{{ number_format($mRow['gross'], 0, ',', '.') }}đ</td>
                  <td class="text-end text-danger">{{ number_format($mRow['vat'], 0, ',', '.') }}đ</td>
                  <td class="text-end">{{ number_format($mRow['excl_vat'], 0, ',', '.') }}đ</td>
                  <td class="text-end text-danger">{{ number_format($mRow['cit'], 0, ',', '.') }}đ</td>
                  <td class="text-end fw-bold text-danger">{{ number_format($mRow['total_tax'], 0, ',', '.') }}đ</td>
                  <td class="text-end pe-3 fw-bold text-success">{{ number_format($mRow['net_profit'], 0, ',', '.') }}đ</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  @endif

  {{-- Bảng danh sách đơn hàng --}}
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
      <h5 class="card-title mb-0 fs-15 fw-semibold">Danh sách đơn đăng ký gói dịch vụ</h5>
      <div class="btn-group btn-group-sm">
        @php
          $tabQuery = request()->except(['status', 'page']);
        @endphp
        <a href="{{ route('admin.orders.index', array_merge($tabQuery, ['status' => 'all'])) }}"
          class="btn {{ $statusFilter === 'all' ? 'btn-dark' : 'btn-outline-secondary' }}">Tất cả</a>
        <a href="{{ route('admin.orders.index', array_merge($tabQuery, ['status' => 'pending'])) }}"
          class="btn {{ $statusFilter === 'pending' ? 'btn-warning text-dark fw-semibold' : 'btn-outline-secondary' }}">
          Chờ duyệt ({{ $stats['pending_count'] }})
        </a>
        <a href="{{ route('admin.orders.index', array_merge($tabQuery, ['status' => 'approved'])) }}"
          class="btn {{ $statusFilter === 'approved' ? 'btn-success' : 'btn-outline-secondary' }}">Đã duyệt</a>
        <a href="{{ route('admin.orders.index', array_merge($tabQuery, ['status' => 'rejected'])) }}"
          class="btn {{ $statusFilter === 'rejected' ? 'btn-danger' : 'btn-outline-secondary' }}">Từ chối</a>
      </div>
    </div>

    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th class="ps-3 py-3">Mã đơn</th>
              <th class="py-3">Nhà tuyển dụng</th>
              <th class="py-3">Gói đăng ký</th>
              <th class="py-3">Số tiền</th>
              <th class="py-3">Ghi chú CK</th>
              <th class="py-3">Trạng thái</th>
              <th class="py-3 text-end pe-3">Thao tác</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($orders as $order)
              <tr>
                <td class="ps-3">
                  <div class="fw-bold text-dark">{{ $order->order_code }}</div>
                  <div class="text-muted small">{{ $order->created_at->format('d/m/Y H:i') }}</div>
                </td>
                <td>
                  <div class="fw-semibold text-dark">{{ $order->employer->company_name ?: ($order->employer->fullname ?? 'NTD') }}</div>
                  <div class="text-muted small">{{ $order->employer->email ?? '' }}</div>
                </td>
                <td>
                  <span class="badge {{ ($order->package->code ?? '') === 'vip' ? 'bg-warning text-dark' : 'bg-success-subtle text-success' }}">
                    {{ $order->package->name ?? 'Gói dịch vụ' }}
                  </span>
                  @if ($order->expires_at)
                    <div class="text-muted small mt-1">Hết hạn: {{ $order->expires_at->format('d/m/Y') }}</div>
                  @endif
                </td>
                <td class="fw-bold text-success">{{ number_format($order->amount, 0, ',', '.') }}đ</td>
                <td class="small text-muted" style="max-width: 200px;">
                  {{ $order->transfer_note ?: 'Chuyển khoản VietQR' }}
                </td>
                <td>
                  @if ($order->status === 'approved')
                    <span class="badge bg-success-subtle text-success">Đã kích hoạt</span>
                  @elseif ($order->status === 'rejected')
                    <span class="badge bg-danger-subtle text-danger">Đã từ chối</span>
                  @else
                    <span class="badge bg-warning-subtle text-warning">Chờ duyệt</span>
                  @endif
                </td>
                <td class="text-end pe-3">
                  @if ($order->status === 'pending')
                    <form action="{{ route('admin.orders.approve', $order->id) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Xác nhận đã nhận tiền và kích hoạt gói cho đơn {{ $order->order_code }}?')">
                      @csrf
                      <button type="submit" class="btn btn-sm btn-success fw-semibold">
                        <i class="ti ti-check me-1"></i>Duyệt
                      </button>
                    </form>
                    <form action="{{ route('admin.orders.reject', $order->id) }}" method="POST" class="d-inline ms-1"
                      onsubmit="return confirm('Từ chối đơn hàng {{ $order->order_code }}?')">
                      @csrf
                      <button type="submit" class="btn btn-sm btn-outline-danger">
                        <i class="ti ti-x"></i> Từ chối
                      </button>
                    </form>
                  @else
                    <span class="text-muted small">{{ $order->approved_at ? $order->approved_at->format('d/m H:i') : '—' }}</span>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="text-center py-5 text-muted">
                  Chưa có đơn hàng nào trong kỳ báo cáo đã chọn.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    @if ($orders->hasPages())
      <div class="card-footer bg-white">
        {{ $orders->links() }}
      </div>
    @endif
  </div>
@endsection
