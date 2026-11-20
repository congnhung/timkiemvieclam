@extends('front.layouts.app')

@section('main')
<style>
  .tw-calc-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
  }
  .tw-summary-box {
    background: linear-gradient(135deg, #ecfdf5 0%, #f0fdf4 100%);
    border: 1px solid #a7f3d0;
    border-radius: 14px;
    padding: 20px;
  }
</style>

<section class="tw-section tw-section-alt" style="padding-top: var(--sp-6);">
  <div class="container" style="max-width: 1080px;">
    <nav aria-label="breadcrumb" class="mb-4">
      <ol class="breadcrumb mb-0" style="font-size: var(--text-sm);">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Trang chủ</a></li>
        <li class="breadcrumb-item active text-dark fw-medium" aria-current="page">Công cụ tính lương GROSS - NET</li>
      </ol>
    </nav>

    <div class="tw-calc-card mb-4">
      <div class="mb-4 pb-3 border-bottom">
        <span class="badge rounded-pill mb-2" style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; font-size: 11.5px;">
          Chuẩn quy định Bảo hiểm & Thuế TNCN hiện hành
        </span>
        <h1 class="h4 fw-bold text-dark mb-1">Công cụ tính lương GROSS sang NET / NET sang GROSS</h1>
        <p class="text-muted small mb-0">
          Áp dụng mức giảm trừ gia cảnh bản thân <strong>11.000.000đ/tháng</strong>, người phụ thuộc <strong>4.400.000đ/người/tháng</strong> và mức lương tối thiểu vùng mới nhất.
        </p>
      </div>

      <div class="row g-4">
        {{-- Cột nhập thông số --}}
        <div class="col-lg-5">
          <div class="mb-3">
            <label class="form-label fw-semibold text-dark" style="font-size: 13.5px;">Thu nhập (VNĐ / tháng)</label>
            <input type="text" id="salaryInput" class="form-control form-control-lg fw-bold"
              value="18,000,000" placeholder="VD: 18,000,000"
              style="font-size: 18px; color: #00b14f; border-color: #cbd5e1;" oninput="formatCurrencyInput(this)">
          </div>

          <div class="row g-3 mb-3">
            <div class="col-6">
              <label class="form-label fw-semibold text-dark" style="font-size: 13px;">Số người phụ thuộc</label>
              <input type="number" id="dependentsInput" class="form-control" value="0" min="0" max="20">
            </div>
            <div class="col-6">
              <label class="form-label fw-semibold text-dark" style="font-size: 13px;">Vùng lương tối thiểu</label>
              <select id="regionSelect" class="form-select">
                <option value="1" selected>Vùng I (4.960.000đ)</option>
                <option value="2">Vùng II (4.410.000đ)</option>
                <option value="3">Vùng III (3.860.000đ)</option>
                <option value="4">Vùng IV (3.450.000đ)</option>
              </select>
            </div>
          </div>

          <div class="mb-4">
            <label class="form-label fw-semibold text-dark" style="font-size: 13px;">Mức lương đóng Bảo hiểm</label>
            <div class="d-flex gap-3 mb-2">
              <div class="form-check">
                <input class="form-check-input" type="radio" name="insMode" id="insFull" value="full" checked onchange="toggleCustomIns()">
                <label class="form-check-label small" for="insFull">Trên lương chính thức</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="insMode" id="insCustom" value="custom" onchange="toggleCustomIns()">
                <label class="form-check-label small" for="insCustom">Khác (Nhập mức đóng)</label>
              </div>
            </div>
            <input type="text" id="customInsInput" class="form-control d-none" value="5,000,000"
              placeholder="Nhập mức đóng BHXH..." oninput="formatCurrencyInput(this)">
          </div>

          <div class="d-grid gap-2 d-sm-flex">
            <button type="button" class="tw-btn tw-btn-primary flex-grow-1 justify-content-center py-2.5" onclick="runSalaryCalc('GROSS_TO_NET')">
              GROSS &rarr; NET
            </button>
            <button type="button" class="tw-btn tw-btn-outline flex-grow-1 justify-content-center py-2.5" onclick="runSalaryCalc('NET_TO_GROSS')">
              NET &rarr; GROSS
            </button>
          </div>
        </div>

        {{-- Cột kết quả --}}
        <div class="col-lg-7">
          <div class="tw-summary-box mb-3">
            <div class="row text-center g-3">
              <div class="col-sm-4">
                <div class="text-muted small">Lương GROSS</div>
                <div id="resGross" class="fw-bold text-dark fs-5">0 đ</div>
              </div>
              <div class="col-sm-4 border-start border-end">
                <div class="text-muted small">Bảo hiểm + Thuế</div>
                <div id="resDeduct" class="fw-bold text-danger fs-5">0 đ</div>
              </div>
              <div class="col-sm-4">
                <div class="text-muted small">Lương NET thực nhận</div>
                <div id="resNet" class="fw-bold fs-4" style="color: #00b14f;">0 đ</div>
              </div>
            </div>
          </div>

          <h6 class="fw-bold text-dark mb-2" style="font-size: 14px;">Bảng diễn giải chi tiết (VNĐ)</h6>
          <div class="table-responsive">
            <table class="table table-sm table-bordered align-middle mb-0" style="font-size: 13px;">
              <tbody>
                <tr>
                  <td class="fw-medium bg-light">Lương GROSS</td>
                  <td id="tblGross" class="text-end fw-bold">0</td>
                </tr>
                <tr>
                  <td>Bảo hiểm xã hội (8%)</td>
                  <td id="tblBhxh" class="text-end text-danger">-0</td>
                </tr>
                <tr>
                  <td>Bảo hiểm y tế (1.5%)</td>
                  <td id="tblBhyt" class="text-end text-danger">-0</td>
                </tr>
                <tr>
                  <td>Bảo hiểm thất nghiệp (1%)</td>
                  <td id="tblBhtn" class="text-end text-danger">-0</td>
                </tr>
                <tr class="table-light">
                  <td class="fw-semibold">Thu nhập trước thuế</td>
                  <td id="tblBeforeTax" class="text-end fw-semibold">0</td>
                </tr>
                <tr>
                  <td>Giảm trừ gia cảnh bản thân</td>
                  <td class="text-end text-muted">-11,000,000</td>
                </tr>
                <tr>
                  <td>Giảm trừ người phụ thuộc</td>
                  <td id="tblDepDeduct" class="text-end text-muted">0</td>
                </tr>
                <tr class="table-light">
                  <td class="fw-semibold">Thu nhập tính thuế TNCN</td>
                  <td id="tblTaxable" class="text-end fw-semibold">0</td>
                </tr>
                <tr>
                  <td>Thuế Thu nhập cá nhân (*)</td>
                  <td id="tblPit" class="text-end text-danger fw-semibold">-0</td>
                </tr>
                <tr style="background: #ecfdf5;">
                  <td class="fw-bold" style="color: #047857;">Lương NET (Thực lĩnh)</td>
                  <td id="tblNet" class="text-end fw-bold" style="color: #00b14f; font-size: 15px;">0</td>
                </tr>
                <tr>
                  <td class="text-muted small">Tổng chi phí Doanh nghiệp chi trả (Gồm 21.5% BH người sử dụng LĐ đóng)</td>
                  <td id="tblEmployerCost" class="text-end fw-semibold text-secondary">0</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    {{-- Bảng 7 bậc thuế TNCN --}}
    <div class="tw-calc-card">
      <h6 class="fw-bold text-dark mb-3" style="font-size: 14.5px;">Chi tiết 7 bậc Thuế Thu nhập cá nhân (TNCN)</h6>
      <div class="table-responsive">
        <table class="table table-sm table-striped align-middle mb-0" style="font-size: 13px;">
          <thead class="table-light">
            <tr>
              <th>Bậc</th>
              <th>Phần thu nhập tính thuế / tháng</th>
              <th class="text-center">Thuế suất</th>
              <th class="text-end">Số tiền nộp</th>
            </tr>
          </thead>
          <tbody id="pitBracketsBody"></tbody>
        </table>
      </div>
    </div>
  </div>
</section>
@endsection

@section('customJs')
<script>
  var REGION_MIN_WAGE = { 1: 4960000, 2: 4410000, 3: 3860000, 4: 3450000 };
  var BASE_SALARY_CAP = 2340000 * 20; // Trần BHXH, BHYT = 20 lần lương cơ sở (46.800.000đ)

  function parseMoney(str) {
    return parseInt(String(str || '0').replace(/[^\d]/g, ''), 10) || 0;
  }

  function fmt(num) {
    return Math.round(num).toLocaleString('en-US');
  }

  function formatCurrencyInput(el) {
    var val = parseMoney(el.value);
    el.value = val > 0 ? fmt(val) : '';
  }

  function toggleCustomIns() {
    var isCustom = document.getElementById('insCustom').checked;
    document.getElementById('customInsInput').classList.toggle('d-none', !isCustom);
  }

  function computeFromGross(gross, dependents, region, customInsBase) {
    var bhtnCap = (REGION_MIN_WAGE[region] || 4960000) * 20;
    var insBase = customInsBase !== null ? customInsBase : gross;

    var bhxhBase = Math.min(insBase, BASE_SALARY_CAP);
    var bhtnBase = Math.min(insBase, bhtnCap);

    var bhxh = bhxhBase * 0.08;
    var bhyt = bhxhBase * 0.015;
    var bhtn = bhtnBase * 0.01;
    var totalIns = bhxh + bhyt + bhtn;

    var beforeTax = Math.max(0, gross - totalIns);
    var depDeduct = dependents * 4400000;
    var taxable = Math.max(0, beforeTax - 11000000 - depDeduct);

    var brackets = [
      { label: 'Đến 5 triệu VNĐ', limit: 5000000, rate: 0.05 },
      { label: 'Trên 5 đến 10 triệu VNĐ', limit: 5000000, rate: 0.10 },
      { label: 'Trên 10 đến 18 triệu VNĐ', limit: 8000000, rate: 0.15 },
      { label: 'Trên 18 đến 32 triệu VNĐ', limit: 14000000, rate: 0.20 },
      { label: 'Trên 32 đến 52 triệu VNĐ', limit: 20000000, rate: 0.25 },
      { label: 'Trên 52 đến 80 triệu VNĐ', limit: 28000000, rate: 0.30 },
      { label: 'Trên 80 triệu VNĐ', limit: Infinity, rate: 0.35 }
    ];

    var remain = taxable;
    var pit = 0;
    var detailRows = [];

    for (var i = 0; i < brackets.length; i++) {
      var b = brackets[i];
      var portion = remain > 0 ? Math.min(remain, b.limit) : 0;
      var taxAmt = portion * b.rate;
      pit += taxAmt;
      remain -= portion;
      detailRows.push({ step: i + 1, label: b.label, rate: Math.round(b.rate * 100) + '%', tax: taxAmt });
    }

    var net = gross - totalIns - pit;
    var empIns = bhxhBase * 0.175 + bhxhBase * 0.03 + bhtnBase * 0.01; // 21.5%
    var employerCost = gross + empIns;

    return {
      gross: gross, bhxh: bhxh, bhyt: bhyt, bhtn: bhtn, totalIns: totalIns,
      beforeTax: beforeTax, depDeduct: depDeduct, taxable: taxable, pit: pit,
      net: net, employerCost: employerCost, brackets: detailRows
    };
  }

  function runSalaryCalc(mode) {
    var amount = parseMoney(document.getElementById('salaryInput').value);
    var dependents = parseInt(document.getElementById('dependentsInput').value, 10) || 0;
    var region = parseInt(document.getElementById('regionSelect').value, 10) || 1;
    var isCustom = document.getElementById('insCustom').checked;
    var customIns = isCustom ? parseMoney(document.getElementById('customInsInput').value) : null;

    var result;
    if (mode === 'GROSS_TO_NET') {
      result = computeFromGross(amount, dependents, region, customIns);
    } else {
      // Tìm chính xác mức GROSS từ NET bằng Binary Search
      var low = amount;
      var high = amount * 2 + 50000000;
      for (var iter = 0; iter < 50; iter++) {
        var mid = (low + high) / 2;
        var test = computeFromGross(mid, dependents, region, customIns);
        if (test.net < amount) {
          low = mid;
        } else {
          high = mid;
        }
      }
      result = computeFromGross(Math.round((low + high) / 2), dependents, region, customIns);
    }

    document.getElementById('resGross').textContent = fmt(result.gross) + ' đ';
    document.getElementById('resDeduct').textContent = '-' + fmt(result.totalIns + result.pit) + ' đ';
    document.getElementById('resNet').textContent = fmt(result.net) + ' đ';

    document.getElementById('tblGross').textContent = fmt(result.gross);
    document.getElementById('tblBhxh').textContent = '-' + fmt(result.bhxh);
    document.getElementById('tblBhyt').textContent = '-' + fmt(result.bhyt);
    document.getElementById('tblBhtn').textContent = '-' + fmt(result.bhtn);
    document.getElementById('tblBeforeTax').textContent = fmt(result.beforeTax);
    document.getElementById('tblDepDeduct').textContent = result.depDeduct > 0 ? '-' + fmt(result.depDeduct) : '0';
    document.getElementById('tblTaxable').textContent = fmt(result.taxable);
    document.getElementById('tblPit').textContent = '-' + fmt(result.pit);
    document.getElementById('tblNet').textContent = fmt(result.net);
    document.getElementById('tblEmployerCost').textContent = fmt(result.employerCost);

    var tbody = document.getElementById('pitBracketsBody');
    tbody.innerHTML = result.brackets.map(function(r) {
      return '<tr>'
        + '<td>Bậc ' + r.step + '</td>'
        + '<td>' + r.label + '</td>'
        + '<td class="text-center">' + r.rate + '</td>'
        + '<td class="text-end fw-semibold ' + (r.tax > 0 ? 'text-danger' : 'text-muted') + '">' + fmt(r.tax) + ' đ</td>'
        + '</tr>';
    }).join('');
  }

  document.addEventListener('DOMContentLoaded', function() {
    runSalaryCalc('GROSS_TO_NET');
  });
</script>
@endsection
