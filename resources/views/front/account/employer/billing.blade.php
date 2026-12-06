@extends('front.layouts.employer')

@section('page_title', 'Gói dịch vụ & Thanh toán')

@section('main')
@php
  $planCode = $activePlan['code'] ?? 'free';
  $jobLimit = (int) ($activePlan['job_limit'] ?? 3);
  $usedJobs = (int) ($activePlan['used_jobs'] ?? 0);
  $usagePct = $jobLimit > 0 ? min(100, (int) round(($usedJobs / $jobLimit) * 100)) : 20;
@endphp

{{-- Banner gói hiện tại --}}
<div class="tw-saas-card mb-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: #fff; border: none;">
  <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
    <div>
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="badge rounded-pill px-2.5 py-1"
          style="background: {{ $planCode === 'vip' ? '#f59e0b' : ($planCode === 'pro' ? '#00b14f' : '#475569') }}; color: #fff;">
          {{ $activePlan['badge_label'] ?? 'FREE' }}
        </span>
        <span class="small" style="color: #94a3b8;">Gói dịch vụ đang sử dụng</span>
      </div>
      <h4 class="fw-bold text-white mb-1">{{ $activePlan['name'] ?? 'Gói Miễn phí' }}</h4>
      <div class="small" style="color: #cbd5e1;">
        @if (!empty($activePlan['expires_at']))
          Hiệu lực đến ngày <strong class="text-white">{{ $activePlan['expires_at']->format('d/m/Y') }}</strong>
          (còn {{ max(1, now()->diffInDays($activePlan['expires_at'], false)) }} ngày)
        @else
          Gói mặc định không giới hạn thời gian — nâng cấp lên <strong>Pro / VIP</strong> để mở rộng số tin và đẩy tin Nổi bật.
        @endif
      </div>
    </div>

    <div class="p-3 rounded-3" style="background: rgba(255,255,255,0.08); min-width: 310px;">
      <div class="d-flex justify-content-between align-items-center gap-3 mb-1.5 small">
        <span style="color: #cbd5e1; white-space: nowrap;">Hạn mức tin đang hoạt động</span>
        <strong class="text-white text-nowrap">
          {{ $usedJobs }} / {{ $jobLimit > 0 ? $jobLimit . ' tin' : 'Không giới hạn' }}
        </strong>
      </div>
      <div class="progress" style="height: 7px; background: rgba(255,255,255,0.16); border-radius: 999px;">
        <div class="progress-bar" role="progressbar"
          style="width: {{ $usagePct }}%; background: {{ ($jobLimit > 0 && $usedJobs >= $jobLimit) ? '#ef4444' : '#4ade80' }}; border-radius: 999px;"></div>
      </div>
      <div class="small mt-1.5" style="color: #94a3b8; font-size: 11.5px;">
        Tin Nổi bật / Đẩy Top:
        <strong style="color: {{ !empty($activePlan['allow_featured']) ? '#4ade80' : '#fbbf24' }};">
          {{ !empty($activePlan['allow_featured']) ? 'Đã mở khóa' : 'Chưa mở khóa' }}
        </strong>
      </div>
    </div>
  </div>
</div>

{{-- 3 Gói dịch vụ --}}
<div class="row g-4 mb-4">
  @foreach ($packages as $pkg)
    @php
      $isCurrent = $planCode === $pkg->code;
      $isPopular = $pkg->code === 'pro';
      $isVip = $pkg->code === 'vip';
      $features = is_array($pkg->features_json) ? $pkg->features_json : [];
    @endphp
    <div class="col-lg-4">
      <div class="tw-saas-card h-100 d-flex flex-column justify-content-between"
        style="{{ $isPopular ? 'border: 2px solid #00b14f; box-shadow: 0 10px 26px rgba(0, 177, 79, 0.12);' : ($isVip ? 'border: 1.5px solid #f59e0b;' : '') }}">
        <div>
          <div class="d-flex justify-content-between align-items-center gap-2 mb-1.5">
            <h5 class="fw-bold text-dark mb-0" style="font-size: 16px !important;">{{ $pkg->name }}</h5>
            @if ($isPopular)
              <span class="badge rounded-pill" style="background: #00b14f; color: #fff; font-size: 11px !important;">Phổ biến nhất</span>
            @elseif ($isVip)
              <span class="badge rounded-pill" style="background: #f59e0b; color: #fff; font-size: 11px !important;">Cao cấp</span>
            @endif
          </div>
          <p class="text-muted mb-3" style="font-size: 12.5px !important; line-height: 1.5; min-height: 38px;">{{ $pkg->description }}</p>

          <div class="mb-3 pb-3 border-bottom d-flex align-items-baseline gap-1">
            @if ($pkg->price == 0)
              <span class="fw-bold text-dark" style="font-size: 25px !important; line-height: 1;">0đ</span>
              <span class="text-muted" style="font-size: 12.5px !important;">/ mặc định</span>
            @else
              <span class="fw-bold" style="font-size: 25px !important; line-height: 1; color: {{ $isVip ? '#d97706' : '#00b14f' }};">
                {{ number_format($pkg->price, 0, ',', '.') }}đ
              </span>
              <span class="text-muted" style="font-size: 12.5px !important;">/ {{ $pkg->duration_days }} ngày</span>
            @endif
          </div>

          <ul class="list-unstyled mb-4" style="font-size: 13px !important; line-height: 1.5;">
            @foreach ($features as $feat)
              <li class="d-flex align-items-start gap-2 mb-2" style="font-size: 13px !important;">
                <i class="fa fa-check-circle text-success flex-shrink-0" style="margin-top: 3px; font-size: 13px;"></i>
                <span class="text-dark" style="font-size: 13px !important;">{{ $feat }}</span>
              </li>
            @endforeach
          </ul>
        </div>

        <div>
          @if ($pkg->code === 'free')
            <button type="button" class="btn btn-light border w-100 text-muted" disabled>
              {{ $isCurrent ? 'Đang sử dụng gói này' : 'Gói cơ bản mặc định' }}
            </button>
          @else
            <button type="button"
              class="btn w-100 fw-semibold text-white"
              style="background: {{ $isVip ? '#d97706' : '#00b14f' }}; border-color: {{ $isVip ? '#d97706' : '#00b14f' }};"
              onclick="openVietQrModal({{ $pkg->id }}, @js($pkg->name), {{ $pkg->price }}, {{ $pkg->duration_days }})">
              <i class="fa fa-qrcode me-1"></i>
              {{ $isCurrent ? 'Gia hạn thêm ' . $pkg->duration_days . ' ngày' : 'Nâng cấp ' . $pkg->name }}
            </button>
          @endif
        </div>
      </div>
    </div>
  @endforeach
</div>

{{-- Lịch sử đơn hàng --}}
<div class="tw-saas-card">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h5 class="fw-bold text-dark mb-0">Lịch sử đơn hàng thanh toán</h5>
      <p class="text-muted small mb-0">Theo dõi trạng thái kích hoạt gói dịch vụ của doanh nghiệp.</p>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table align-middle table-hover mb-0">
      <thead class="table-light">
        <tr>
          <th class="py-2.5">Mã đơn</th>
          <th class="py-2.5">Gói dịch vụ</th>
          <th class="py-2.5">Số tiền</th>
          <th class="py-2.5">Trạng thái</th>
          <th class="py-2.5">Thời hạn hiệu lực</th>
          <th class="py-2.5 text-end">Thao tác</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($orders as $ord)
          <tr>
            <td class="fw-bold text-dark">{{ $ord->order_code }}</td>
            <td>
              <span class="fw-semibold text-dark">{{ $ord->package->name ?? 'Gói dịch vụ' }}</span>
              <div class="text-muted small">{{ $ord->created_at->format('d/m/Y H:i') }}</div>
            </td>
            <td class="fw-bold text-success">{{ number_format($ord->amount, 0, ',', '.') }}đ</td>
            <td>
              @if ($ord->status === 'approved')
                <span class="badge bg-success-subtle text-success border border-success-subtle">Đã kích hoạt</span>
              @elseif ($ord->status === 'rejected')
                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Từ chối</span>
                @if (!empty($ord->admin_note))
                  <div class="text-danger small mt-0.5">{{ $ord->admin_note }}</div>
                @endif
              @else
                <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Chờ Admin duyệt</span>
              @endif
            </td>
            <td class="small text-muted">
              @if ($ord->starts_at && $ord->expires_at)
                {{ $ord->starts_at->format('d/m/Y') }} → <strong class="text-dark">{{ $ord->expires_at->format('d/m/Y') }}</strong>
              @else
                —
              @endif
            </td>
            <td class="text-end">
              @if ($ord->status === 'pending')
                <button type="button" class="btn btn-sm btn-outline-primary me-1"
                  onclick="showExistingQr(@js($ord->order_code), @js($ord->package->name ?? ''), {{ $ord->amount }})">
                  <i class="fa fa-qrcode"></i> Xem QR
                </button>
                <form action="{{ route('employer.billing.cancel', $ord->id) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('Hủy đơn hàng {{ $ord->order_code }}?')">
                  @csrf
                  <button type="submit" class="btn btn-sm btn-outline-danger">Hủy</button>
                </form>
              @else
                <span class="text-muted small">—</span>
              @endif
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="text-center py-4 text-muted">
              Chưa có đơn hàng nâng cấp nào. Hãy chọn gói <strong>Pro</strong> hoặc <strong>VIP</strong> ở trên để bắt đầu!
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- Modal Thanh toán VietQR khi đặt mua gói mới --}}
<div class="modal fade" id="vietQrPayModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius: 14px;">
      <div class="modal-header" style="background: #f0fdf4; border-bottom: 1px solid #bbf7d0;">
        <h5 class="modal-title fw-bold text-dark">
          <i class="fa fa-qrcode text-success me-1"></i> Thanh toán chuyển khoản VietQR
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{ route('employer.billing.order') }}" method="POST">
        @csrf
        <input type="hidden" name="package_id" id="qrPackageId" value="">
        <div class="modal-body p-4">
          <div class="d-flex justify-content-between align-items-center p-2.5 rounded-3 mb-3" style="background: #f8fafc; border: 1px solid #e2e8f0;">
            <div>
              <div class="small text-muted">Gói đã chọn</div>
              <div class="fw-bold text-dark" id="qrPackageName">Gói Pro</div>
            </div>
            <div class="text-end">
              <div class="small text-muted">Số tiền thanh toán</div>
              <div class="fw-bold text-success" style="font-size: 17px;" id="qrAmountText">299.000đ</div>
            </div>
          </div>

          <div class="text-center mb-3">
            <img id="qrCodeImg" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" alt="VietQR" class="img-fluid rounded-3 border p-2 bg-white" style="max-height: 250px;"
              onerror="this.style.display='none'; document.getElementById('qrOfflineBox').classList.remove('d-none');">
            <div id="qrOfflineBox" class="d-none p-3 rounded-3 border bg-light text-muted small">
              Không tải được ảnh QR (chế độ Offline) — vui lòng chuyển khoản theo thông tin tài khoản bên dưới.
            </div>
          </div>

          <div class="p-3 rounded-3 mb-3 small" style="background: #f8fafc; border: 1px dashed #cbd5e1;">
            <div class="d-flex justify-content-between mb-1">
              <span class="text-muted">Ngân hàng:</span>
              <strong class="text-dark">{{ $bankInfo['bank_name'] }}</strong>
            </div>
            <div class="d-flex justify-content-between mb-1">
              <span class="text-muted">Số tài khoản:</span>
              <strong class="text-dark">{{ $bankInfo['account_no'] }}</strong>
            </div>
            <div class="d-flex justify-content-between mb-1">
              <span class="text-muted">Chủ tài khoản:</span>
              <strong class="text-dark">{{ $bankInfo['account_name'] }}</strong>
            </div>
            <div class="d-flex justify-content-between">
              <span class="text-muted">Nội dung CK:</span>
              <strong class="text-success" id="qrTransferContent">NANGCAP PRO</strong>
            </div>
          </div>

          <div>
            <label class="form-label small fw-semibold">Ghi chú giao dịch (tùy chọn)</label>
            <input type="text" name="transfer_note" class="form-control form-control-sm"
              placeholder="VD: Đã chuyển khoản từ tài khoản công ty...">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Đóng</button>
          <button type="submit" class="btn btn-sm text-white fw-semibold px-3" style="background: #00b14f;">
            <i class="fa fa-check me-1"></i> Tôi đã chuyển khoản — Gửi duyệt
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- Modal Xem lại QR của đơn đang chờ duyệt --}}
<div class="modal fade" id="viewExistingQrModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content" style="border-radius: 14px;">
      <div class="modal-header">
        <h6 class="modal-title fw-bold mb-0" id="existingQrTitle">Mã VietQR</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center p-3">
        <img id="existingQrImg" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" alt="VietQR" class="img-fluid rounded-3 border p-2 mb-2">
        <div class="small text-muted">Nội dung chuyển khoản: <strong class="text-success" id="existingQrCode"></strong></div>
        <div class="small text-muted">Số tiền: <strong class="text-dark" id="existingQrAmt"></strong></div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('customJs')
<script>
  const QR_BANK_ID = @json($bankInfo['bank_id']);
  const QR_ACC_NO = @json($bankInfo['account_no']);
  const QR_ACC_NAME = @json($bankInfo['account_name']);
  const EMP_USER_ID = {{ Auth::id() }};

  function buildVietQrUrl(amount, info) {
    return 'https://img.vietqr.io/image/' + QR_BANK_ID + '-' + QR_ACC_NO + '-compact2.png'
      + '?amount=' + encodeURIComponent(amount)
      + '&addInfo=' + encodeURIComponent(info)
      + '&accountName=' + encodeURIComponent(QR_ACC_NAME);
  }

  function openVietQrModal(pkgId, pkgName, price, days) {
    var content = 'NTD' + EMP_USER_ID + ' ' + pkgName.toUpperCase().replace(/[^A-Z0-9 ]/g, '').trim();
    document.getElementById('qrPackageId').value = pkgId;
    document.getElementById('qrPackageName').textContent = pkgName + ' (' + days + ' ngày)';
    document.getElementById('qrAmountText').textContent = Number(price).toLocaleString('vi-VN') + 'đ';
    document.getElementById('qrTransferContent').textContent = content;

    var img = document.getElementById('qrCodeImg');
    img.style.display = 'inline-block';
    document.getElementById('qrOfflineBox').classList.add('d-none');
    img.src = buildVietQrUrl(price, content);

    bootstrap.Modal.getOrCreateInstance(document.getElementById('vietQrPayModal')).show();
  }

  function showExistingQr(orderCode, pkgName, amount) {
    document.getElementById('existingQrTitle').textContent = 'VietQR — ' + orderCode;
    document.getElementById('existingQrCode').textContent = orderCode;
    document.getElementById('existingQrAmt').textContent = Number(amount).toLocaleString('vi-VN') + 'đ';
    document.getElementById('existingQrImg').src = buildVietQrUrl(amount, orderCode);
    bootstrap.Modal.getOrCreateInstance(document.getElementById('viewExistingQrModal')).show();
  }
</script>
@endsection
