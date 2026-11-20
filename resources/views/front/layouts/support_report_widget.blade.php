{{-- ===== FLOATING CSKH & REPORT WIDGET ===== --}}
<style>
  .cskh-float-btn {
    position: fixed !important;
    bottom: 24px !important;
    right: 24px !important;
    width: 54px !important;
    height: 54px !important;
    border-radius: 50% !important;
    background: #00b14f !important;
    color: #ffffff !important;
    border: none !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    cursor: pointer !important;
    box-shadow: 0 6px 20px rgba(0, 177, 79, 0.45) !important;
    z-index: 99999 !important;
    transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.25s ease, background 0.2s ease !important;
    text-decoration: none !important;
  }
  .cskh-float-btn:hover {
    background: #009643 !important;
    transform: scale(1.1) translateY(-2px) !important;
    box-shadow: 0 10px 25px rgba(0, 177, 79, 0.6) !important;
    color: #ffffff !important;
  }
  .cskh-float-btn svg {
    width: 26px;
    height: 26px;
    stroke: #ffffff;
    stroke-width: 2;
    fill: none;
    transition: transform 0.2s ease;
  }
  .cskh-float-btn:hover svg {
    transform: rotate(-8deg);
  }
  .cskh-badge-pulse {
    position: absolute;
    top: 2px;
    right: 2px;
    width: 12px;
    height: 12px;
    background: #ef4444;
    border: 2px solid #ffffff;
    border-radius: 50%;
  }
  .cskh-tooltip {
    position: absolute;
    right: 64px;
    background: #0f172a;
    color: #ffffff;
    font-size: 12.5px;
    font-weight: 500;
    padding: 6px 12px;
    border-radius: 8px;
    white-space: nowrap;
    opacity: 0;
    pointer-events: none;
    transform: translateX(10px);
    transition: all 0.2s ease;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    font-family: 'Lexend', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
  }
  .cskh-tooltip::after {
    content: '';
    position: absolute;
    right: -5px;
    top: 50%;
    transform: translateY(-50%);
    border-top: 5px solid transparent;
    border-bottom: 5px solid transparent;
    border-left: 5px solid #0f172a;
  }
  .cskh-float-btn:hover .cskh-tooltip {
    opacity: 1;
    transform: translateX(0);
  }
</style>

<button type="button" id="btnOpenSupportReportModal" class="cskh-float-btn" data-bs-toggle="modal" data-bs-target="#modalSupportReport" title="CSKH & Báo cáo vi phạm" aria-label="CSKH & Báo cáo vi phạm">
  <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
    <path d="M3 18v-6a9 9 0 0 1 18 0v6"></path>
    <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path>
  </svg>
  <span class="cskh-tooltip">CSKH & Báo cáo vi phạm</span>
</button>

{{-- MODAL GỬI BÁO CÁO VI PHẠM & CSKH --}}
<div class="modal fade" id="modalSupportReport" tabindex="-1" aria-labelledby="modalSupportReportLabel" aria-hidden="true" style="z-index: 105000;">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 14px; overflow: hidden; font-family: 'Lexend', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
      
      {{-- Modal Header --}}
      <div class="modal-header text-white px-4 py-3" style="background: #00b14f; border-bottom: none;">
        <div>
          <h5 class="modal-title fw-bold mb-0 text-white" id="modalSupportReportLabel" style="font-size: 16px;">
            CSKH & Tiếp nhận Báo cáo Vi phạm
          </h5>
          <div class="small text-white-50 mt-0.5" style="font-size: 12px;">
            Gửi phản ánh, khiếu nại hoặc sự cố đến Ban quản trị TopWork để được xử lý
          </div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      {{-- Modal Form --}}
      <form id="formSubmitSupportReport" enctype="multipart/form-data">
        @csrf
        <div class="modal-body p-4" style="background: #f8fafc;">
          
          <div id="cskhReportAlert" class="alert d-none py-2 px-3 mb-3 small" style="border-radius: 8px;"></div>

          <div class="row g-3">
            {{-- Loại phản ánh --}}
            <div class="col-md-6">
              <label for="cskh_report_type" class="form-label fw-semibold text-dark small mb-1">
                Loại phản ánh / Báo cáo: <span class="text-danger">*</span>
              </label>
              <select class="form-select form-select-sm" id="cskh_report_type" name="report_type" required style="border-radius: 8px; font-size: 13px;">
                <option value="fraud">Báo cáo lừa đảo / Thu phí trái phép</option>
                <option value="violation">Vi phạm tiêu chuẩn / Tin giả mạo</option>
                <option value="harassment">Quấy rối / Thái độ không chuẩn mực</option>
                <option value="fake_account">Tài khoản giả danh doanh nghiệp</option>
                <option value="technical_bug">Báo cáo lỗi kỹ thuật / Sự cố website</option>
                <option value="complaint">Khiếu nại chất lượng dịch vụ</option>
                <option value="suggestion">Đóng góp ý kiến cải tiến</option>
                <option value="other">Vấn đề khác</option>
              </select>
            </div>

            {{-- Tiêu đề --}}
            <div class="col-md-6">
              <label for="cskh_title" class="form-label fw-semibold text-dark small mb-1">
                Tiêu đề tóm tắt: <span class="text-danger">*</span>
              </label>
              <input type="text" class="form-control form-control-sm" id="cskh_title" name="title" 
                     placeholder="VD: Nghi ngờ công ty ABC thu tiền cọc làm việc" required style="border-radius: 8px; font-size: 13px;">
            </div>

            {{-- Nội dung chi tiết --}}
            <div class="col-12">
              <label for="cskh_content" class="form-label fw-semibold text-dark small mb-1">
                Nội dung chi tiết vụ việc: <span class="text-danger">*</span>
              </label>
              <textarea class="form-control" id="cskh_content" name="content" rows="4" 
                        placeholder="Vui lòng mô tả cụ thể: Tên đối tượng/tin đăng, thời gian, hình thức và các hành vi vi phạm..." required 
                        style="border-radius: 8px; font-size: 13px;"></textarea>
            </div>

            {{-- Đính kèm ảnh / bằng chứng --}}
            <div class="col-12">
              <label for="cskh_attachment" class="form-label fw-semibold text-dark small mb-1">
                Tệp minh chứng đính kèm (Ảnh chụp màn hình, tài liệu...):
              </label>
              <input class="form-control form-control-sm" type="file" id="cskh_attachment" name="attachment" 
                     accept="image/*,.pdf,.doc,.docx" style="border-radius: 8px; font-size: 12.5px;">
              <div class="form-text text-muted" style="font-size: 11px;">
                Chấp nhận tệp ảnh JPG, PNG, WEBP hoặc tài liệu PDF, DOC (Tối đa 5MB).
              </div>
            </div>

            <hr class="my-2 border-slate-200">

            {{-- Thông tin người gửi --}}
            <div class="col-md-4">
              <label for="cskh_name" class="form-label fw-semibold text-dark small mb-1">Họ và tên của bạn:</label>
              <input type="text" class="form-control form-control-sm" id="cskh_name" name="reporter_name" 
                     value="{{ Auth::check() ? (Auth::user()->fullname ?: Auth::user()->name) : '' }}"
                     placeholder="VD: Nguyễn Văn A" style="border-radius: 8px; font-size: 13px;">
            </div>

            <div class="col-md-4">
              <label for="cskh_email" class="form-label fw-semibold text-dark small mb-1">Email nhận phản hồi:</label>
              <input type="email" class="form-control form-control-sm" id="cskh_email" name="reporter_email" 
                     value="{{ Auth::check() ? Auth::user()->email : '' }}"
                     placeholder="VD: email@example.com" style="border-radius: 8px; font-size: 13px;">
            </div>

            <div class="col-md-4">
              <label for="cskh_phone" class="form-label fw-semibold text-dark small mb-1">Số điện thoại liên hệ:</label>
              <input type="text" class="form-control form-control-sm" id="cskh_phone" name="reporter_phone" 
                     value="{{ Auth::check() ? Auth::user()->mobile : '' }}"
                     placeholder="VD: 0987654321" style="border-radius: 8px; font-size: 13px;">
            </div>

          </div>

          <div class="mt-3 p-2.5 rounded bg-white border small text-muted">
            <span style="font-size: 12px; line-height: 1.4;">
              Thông tin phản ánh của bạn được bảo mật tuyệt đối. Ban quản trị TopWork sẽ kiểm tra và phản hồi sớm nhất.
            </span>
          </div>

        </div>

        {{-- Modal Footer --}}
        <div class="modal-footer bg-white py-2.5 px-4 d-flex justify-content-between">
          <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal" style="font-size: 13px; border-radius: 8px;">
            Đóng
          </button>
          <button type="submit" id="btnSubmitCskhReport" class="btn btn-sm text-white px-4 fw-semibold" 
                  style="background: #00b14f; border-radius: 8px; font-size: 13px;">
            Gửi báo cáo đến Ban quản trị
          </button>
        </div>
      </form>

    </div>
  </div>
</div>

<script>
$(document).ready(function() {
  $('#formSubmitSupportReport').on('submit', function(e) {
    e.preventDefault();
    var form = this;
    var formData = new FormData(form);
    var btn = $('#btnSubmitCskhReport');
    var alertBox = $('#cskhReportAlert');

    btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i>Đang gửi báo cáo...');
    alertBox.addClass('d-none').removeClass('alert-success alert-danger');

    $.ajax({
      url: '{{ route("user.report.store") }}',
      type: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      success: function(res) {
        if (res.status) {
          alertBox.removeClass('d-none').addClass('alert-success').html('<strong>Thành công!</strong> ' + res.message);
          form.reset();
          btn.prop('disabled', false).html('<span>Gửi báo cáo đến Ban quản trị</span>');
          setTimeout(function() {
            var modalEl = document.getElementById('modalSupportReport');
            var modal = bootstrap.Modal.getInstance(modalEl);
            if (modal) {
              modal.hide();
            } else {
              $('#modalSupportReport').modal('hide');
            }
            alertBox.addClass('d-none');
          }, 2500);
        } else {
          alertBox.removeClass('d-none').addClass('alert-danger').text(res.message || 'Có lỗi xảy ra.');
          btn.prop('disabled', false).html('<span>Gửi báo cáo đến Ban quản trị</span>');
        }
      },
      error: function(xhr) {
        var msg = 'Không thể gửi báo cáo. Vui lòng kiểm tra lại kết nối.';
        if (xhr.responseJSON && xhr.responseJSON.message) {
          msg = xhr.responseJSON.message;
        }
        alertBox.removeClass('d-none').addClass('alert-danger').text(msg);
        btn.prop('disabled', false).html('<span>Gửi báo cáo đến Ban quản trị</span>');
      }
    });
  });
});
</script>
