@extends('front.layouts.app')

@section('main')
<style>
  .tw-ins-wrap span { font-size: inherit; }
  .tw-ins-wrap h1, .tw-ins-wrap h2, .tw-ins-wrap h4 { padding-bottom: 0; }
  .tw-ins-wrap h2::after { display: none !important; }
  .ins-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 26px;
    box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
  }
  .ins-tab-btn {
    border: 1.5px solid #e2e8f0;
    background: #fff;
    color: #475569;
    font-weight: 700;
    font-size: 13.5px;
    padding: 10px 20px;
    border-radius: 999px;
    cursor: pointer;
    transition: all 0.15s;
  }
  .ins-tab-btn.active {
    background: #00b14f;
    border-color: #00b14f;
    color: #fff;
    box-shadow: 0 4px 12px rgba(0, 177, 79, 0.25);
  }
  .ins-res-box {
    background: linear-gradient(135deg, #ecfdf5 0%, #f0fdf4 100%);
    border: 1px solid #a7f3d0;
    border-radius: 14px;
    padding: 20px;
  }
</style>

<section class="tw-section tw-section-alt tw-ins-wrap" style="padding-top: var(--sp-6); padding-bottom: 60px;">
  <div class="container" style="max-width: 1040px;">
    <nav aria-label="breadcrumb" class="mb-3">
      <ol class="breadcrumb mb-0" style="font-size: 13px;">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Trang chủ</a></li>
        <li class="breadcrumb-item active text-dark fw-medium">Tính Bảo hiểm thất nghiệp & BHXH 1 lần</li>
      </ol>
    </nav>

    <div class="ins-card">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4 pb-3 border-bottom">
        <div>
          <span class="badge rounded-pill mb-2" style="background:#ecfdf5; color:#047857; border:1px solid #a7f3d0; font-size:11.5px;">
            Chuẩn Luật Việc làm & Luật BHXH Việt Nam
          </span>
          <h1 class="fw-bold text-dark mb-1" style="font-size: 22px;">Công cụ tính Bảo hiểm Thất nghiệp & BHXH 1 lần</h1>
          <p class="text-muted small mb-0">Ước tính chính xác mức trợ cấp thất nghiệp hàng tháng và tiền nhận bảo hiểm xã hội một lần.</p>
        </div>
        <div class="d-flex gap-2">
          <button type="button" class="ins-tab-btn active" id="tabBtnBhtn" onclick="switchInsTab('bhtn')">
            <i class="fa fa-shield me-1"></i> Bảo hiểm thất nghiệp
          </button>
          <button type="button" class="ins-tab-btn" id="tabBtnBhxh" onclick="switchInsTab('bhxh')">
            <i class="fa fa-money me-1"></i> BHXH 1 lần
          </button>
        </div>
      </div>

      {{-- TAB 1: BẢO HIỂM THẤT NGHIỆP --}}
      <div id="paneBhtn">
        <div class="row g-4">
          <div class="col-lg-5">
            <div class="mb-3">
              <label class="form-label fw-semibold text-dark small">Tiền lương đóng BHTN bình quân 6 tháng gần nhất (VNĐ)</label>
              <input type="text" id="bhtnSalary" class="form-control form-control-lg fw-bold" value="12,000,000"
                style="color:#00b14f; font-size:18px;" oninput="fmtNum(this); calcBhtn()">
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold text-dark small">Tổng số tháng đã đóng BHTN chưa hưởng</label>
              <input type="number" id="bhtnMonths" class="form-control" value="36" min="1" max="300" oninput="calcBhtn()">
              <div class="form-text small">Tối thiểu 12 tháng mới đủ điều kiện hưởng BHTN (tối đa 12 tháng hưởng).</div>
            </div>
            <div class="mb-4">
              <label class="form-label fw-semibold text-dark small">Vùng lương tối thiểu (tính trần trợ cấp tối đa)</label>
              <select id="bhtnRegion" class="form-select" onchange="calcBhtn()">
                <option value="4960000" selected>Vùng I — Lương tối thiểu 4.960.000đ (Trần 24.800.000đ/tháng)</option>
                <option value="4410000">Vùng II — Lương tối thiểu 4.410.000đ (Trần 22.050.000đ/tháng)</option>
                <option value="3860000">Vùng III — Lương tối thiểu 3.860.000đ (Trần 19.300.000đ/tháng)</option>
                <option value="3450000">Vùng IV — Lương tối thiểu 3.450.000đ (Trần 17.250.000đ/tháng)</option>
              </select>
            </div>
            <button type="button" class="btn btn-success w-100 rounded-pill py-2 fw-bold" style="background:#00b14f; border-color:#00b14f;" onclick="calcBhtn()">
              <i class="fa fa-calculator me-1"></i> Tính mức hưởng BHTN
            </button>
          </div>

          <div class="col-lg-7">
            <div class="ins-res-box mb-3">
              <div class="row text-center g-3">
                <div class="col-sm-4">
                  <div class="text-muted small">Mức hưởng / tháng</div>
                  <div class="fw-bold text-success fs-5" id="resBhtnMonthly">0 đ</div>
                </div>
                <div class="col-sm-4 border-start border-end">
                  <div class="text-muted small">Số tháng được hưởng</div>
                  <div class="fw-bold text-dark fs-5" id="resBhtnDuration">0 tháng</div>
                </div>
                <div class="col-sm-4">
                  <div class="text-muted small">Tổng tiền dự kiến nhận</div>
                  <div class="fw-bold text-primary fs-5" id="resBhtnTotal">0 đ</div>
                </div>
              </div>
            </div>

            <div class="p-3 rounded-3 border bg-light small text-secondary" id="bhtnExplain" style="line-height: 1.7;"></div>
          </div>
        </div>
      </div>

      {{-- TAB 2: BHXH 1 LẦN --}}
      <div id="paneBhxh" class="d-none">
        <div class="row g-4">
          <div class="col-lg-6">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="fw-bold text-dark small">Các giai đoạn đóng BHXH bắt buộc</span>
              <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold" onclick="addBhxhRow()">
                <i class="fa fa-plus me-1"></i> Thêm giai đoạn
              </button>
            </div>

            <div id="bhxhRows" class="d-flex flex-column gap-2 mb-3">
              <div class="p-3 rounded-3 border bg-light bhxh-row">
                <div class="row g-2 align-items-end">
                  <div class="col-5">
                    <label class="small fw-semibold text-muted">Thời kỳ</label>
                    <select class="form-select form-select-sm bhxh-era" onchange="calcBhxh()">
                      <option value="after" selected>Từ 2014 trở đi (Hệ số 2.0)</option>
                      <option value="before">Trước năm 2014 (Hệ số 1.5)</option>
                    </select>
                  </div>
                  <div class="col-3">
                    <label class="small fw-semibold text-muted">Số tháng</label>
                    <input type="number" class="form-control form-control-sm bhxh-months" value="36" min="1" max="480" oninput="calcBhxh()">
                  </div>
                  <div class="col-4">
                    <label class="small fw-semibold text-muted">Lương đóng (VNĐ)</label>
                    <input type="text" class="form-control form-control-sm fw-bold bhxh-sal" value="10,000,000" oninput="fmtNum(this); calcBhxh()">
                  </div>
                </div>
              </div>
            </div>

            <button type="button" class="btn btn-success w-100 rounded-pill py-2 fw-bold" style="background:#00b14f; border-color:#00b14f;" onclick="calcBhxh()">
              <i class="fa fa-calculator me-1"></i> Tính tiền BHXH 1 lần
            </button>
          </div>

          <div class="col-lg-6">
            <div class="ins-res-box mb-3">
              <div class="text-center mb-3">
                <div class="text-muted small">Tổng tiền BHXH 1 lần dự kiến nhận</div>
                <div class="fw-bold text-success" style="font-size: 28px;" id="resBhxhTotal">0 đ</div>
              </div>
              <div class="row text-center border-top pt-3 g-2 small">
                <div class="col-6 border-end">
                  <div class="text-muted">Mức bình quân tiền lương (Mbqtl)</div>
                  <div class="fw-bold text-dark" id="resBhxhAvg">0 đ</div>
                </div>
                <div class="col-6">
                  <div class="text-muted">Tổng thời gian tính hưởng</div>
                  <div class="fw-bold text-dark" id="resBhxhYears">0 năm</div>
                </div>
              </div>
            </div>

            <div class="p-3 rounded-3 border bg-light small text-secondary" id="bhxhExplain" style="line-height: 1.7;"></div>
          </div>
        </div>
      </div>

      <div class="mt-4 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2 small text-muted">
        <span>Cần tính thu nhập thực nhận hàng tháng?</span>
        <a href="{{ route('tools.salary') }}" class="fw-bold text-success text-decoration-none">
          Mở Công cụ Tính lương GROSS ⇄ NET &rarr;
        </a>
      </div>
    </div>
  </div>
</section>

<script>
function vnd(n) {
  return Math.round(n || 0).toLocaleString('vi-VN') + ' đ';
}
function parseNum(str) {
  return parseInt(String(str || '0').replace(/[^\d]/g, ''), 10) || 0;
}
function fmtNum(el) {
  const num = parseNum(el.value);
  el.value = num ? num.toLocaleString('en-US') : '';
}

function switchInsTab(tab) {
  document.getElementById('paneBhtn').classList.toggle('d-none', tab !== 'bhtn');
  document.getElementById('paneBhxh').classList.toggle('d-none', tab !== 'bhxh');
  document.getElementById('tabBtnBhtn').classList.toggle('active', tab === 'bhtn');
  document.getElementById('tabBtnBhxh').classList.toggle('active', tab === 'bhxh');
}

function calcBhtn() {
  const salary = parseNum(document.getElementById('bhtnSalary').value);
  const months = parseInt(document.getElementById('bhtnMonths').value, 10) || 0;
  const minRegion = parseInt(document.getElementById('bhtnRegion').value, 10) || 4960000;
  const cap = minRegion * 5;

  if (months < 12) {
    document.getElementById('resBhtnMonthly').textContent = '0 đ';
    document.getElementById('resBhtnDuration').textContent = 'Chưa đủ điều kiện';
    document.getElementById('resBhtnTotal').textContent = '0 đ';
    document.getElementById('bhtnExplain').innerHTML = '<strong class="text-danger">Chưa đủ điều kiện:</strong> Bạn cần đóng BHTN tối thiểu <strong>12 tháng</strong> trở lên mới được hưởng trợ cấp thất nghiệp theo Luật Việc làm.';
    return;
  }

  let duration = 3;
  if (months > 36) {
    duration = Math.min(12, 3 + Math.floor((months - 36) / 12));
  }
  const rawMonthly = salary * 0.6;
  const monthly = Math.min(rawMonthly, cap);
  const total = monthly * duration;
  const remaining = months <= 36 ? 0 : (months - 36) % 12;

  document.getElementById('resBhtnMonthly').textContent = vnd(monthly);
  document.getElementById('resBhtnDuration').textContent = duration + ' tháng';
  document.getElementById('resBhtnTotal').textContent = vnd(total);
  document.getElementById('bhtnExplain').innerHTML = `
    <div>• <strong>Công thức:</strong> 60% × ${vnd(salary)} = <strong>${vnd(rawMonthly)}</strong> (Trần tối đa 5 × lương tối thiểu vùng = ${vnd(cap)}).</div>
    <div>• <strong>Thời gian hưởng:</strong> Đóng đủ 12–36 tháng hưởng 3 tháng; cứ thêm đủ 12 tháng hưởng thêm 1 tháng (tối đa 12 tháng).</div>
    <div>• <strong>Số tháng bảo lưu cho lần sau:</strong> <strong>${remaining} tháng</strong>.</div>
  `;
}

function addBhxhRow() {
  document.getElementById('bhxhRows').insertAdjacentHTML('beforeend', `
    <div class="p-3 rounded-3 border bg-light bhxh-row position-relative">
      <button type="button" class="btn btn-sm text-danger position-absolute" style="top:4px; right:6px;" onclick="this.closest('.bhxh-row').remove(); calcBhxh()">
        <i class="fa fa-times"></i>
      </button>
      <div class="row g-2 align-items-end">
        <div class="col-5">
          <label class="small fw-semibold text-muted">Thời kỳ</label>
          <select class="form-select form-select-sm bhxh-era" onchange="calcBhxh()">
            <option value="after" selected>Từ 2014 trở đi (Hệ số 2.0)</option>
            <option value="before">Trước năm 2014 (Hệ số 1.5)</option>
          </select>
        </div>
        <div class="col-3">
          <label class="small fw-semibold text-muted">Số tháng</label>
          <input type="number" class="form-control form-control-sm bhxh-months" value="12" min="1" max="480" oninput="calcBhxh()">
        </div>
        <div class="col-4">
          <label class="small fw-semibold text-muted">Lương đóng (VNĐ)</label>
          <input type="text" class="form-control form-control-sm fw-bold bhxh-sal" value="10,000,000" oninput="fmtNum(this); calcBhxh()">
        </div>
      </div>
    </div>
  `);
  calcBhxh();
}

function roundYearsBhxh(totalMonths) {
  if (totalMonths <= 0) return 0;
  const full = Math.floor(totalMonths / 12);
  const rem = totalMonths % 12;
  if (rem === 0) return full;
  return full + (rem <= 6 ? 0.5 : 1);
}

function calcBhxh() {
  let mBefore = 0, mAfter = 0, totalWeighted = 0, totalMonths = 0;
  document.querySelectorAll('#bhxhRows .bhxh-row').forEach(row => {
    const era = row.querySelector('.bhxh-era').value;
    const m = parseInt(row.querySelector('.bhxh-months').value, 10) || 0;
    const sal = parseNum(row.querySelector('.bhxh-sal').value);
    if (m <= 0) return;
    if (era === 'before') mBefore += m; else mAfter += m;
    totalMonths += m;
    totalWeighted += m * sal;
  });

  if (totalMonths === 0) {
    document.getElementById('resBhxhTotal').textContent = '0 đ';
    document.getElementById('resBhxhAvg').textContent = '0 đ';
    document.getElementById('resBhxhYears').textContent = '0 năm';
    return;
  }

  const avg = totalWeighted / totalMonths;
  let totalAmount = 0;
  let yearsLabel = '';

  if (totalMonths < 12) {
    totalAmount = Math.min(totalWeighted * 0.22, avg * 2);
    yearsLabel = totalMonths + ' tháng (< 1 năm)';
    document.getElementById('bhxhExplain').innerHTML = `<div>• <strong>Trường hợp đóng dưới 1 năm:</strong> Mức hưởng bằng 22% tổng tiền lương đã đóng (tối đa 2 tháng mức bình quân).</div>`;
  } else {
    const yBefore = roundYearsBhxh(mBefore);
    const yAfter = roundYearsBhxh(mAfter);
    totalAmount = avg * (1.5 * yBefore + 2.0 * yAfter);
    yearsLabel = (yBefore + yAfter) + ' năm';
    document.getElementById('bhxhExplain').innerHTML = `
      <div>• <strong>Trước 2014:</strong> ${yBefore} năm × 1.5 × ${vnd(avg)} = <strong>${vnd(1.5 * yBefore * avg)}</strong></div>
      <div>• <strong>Từ 2014 trở đi:</strong> ${yAfter} năm × 2.0 × ${vnd(avg)} = <strong>${vnd(2.0 * yAfter * avg)}</strong></div>
      <div>• <strong>Quy tắc làm tròn:</strong> Lẻ 1–6 tháng tính 0,5 năm; lẻ 7–11 tháng tính 1 năm.</div>
    `;
  }

  document.getElementById('resBhxhTotal').textContent = vnd(totalAmount);
  document.getElementById('resBhxhAvg').textContent = vnd(avg);
  document.getElementById('resBhxhYears').textContent = yearsLabel;
}

calcBhtn();
calcBhxh();
</script>
@endsection
