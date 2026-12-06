@extends('front.layouts.employer')

@section('page_title', 'Đăng tin Tuyển dụng mới')

@section('main')
@if (!empty($activePlan) && empty($activePlan['can_post_more']))
  <div class="alert d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4"
    style="background: #fffbeb; border: 1px solid #fcd34d; border-radius: 12px; color: #92400e;">
    <div>
      <i class="fa fa-exclamation-triangle me-1"></i>
      Bạn đã sử dụng <strong>{{ $activePlan['used_jobs'] }}/{{ $activePlan['job_limit'] }} tin</strong> của <strong>{{ $activePlan['name'] }}</strong>.
      Vui lòng nâng cấp lên gói <strong>Pro / VIP</strong> để đăng thêm tin tuyển dụng.
    </div>
    <a href="{{ route('employer.billing') }}" class="btn btn-sm text-white fw-semibold flex-shrink-0" style="background: #00b14f;">
      <i class="fa fa-diamond me-1"></i> Nâng cấp gói ngay
    </a>
  </div>
@endif

<form action="" method="post" id="createJobForm" name="createJobForm">
  <div class="row g-4 align-items-start">
    {{-- CỘT CHÍNH (8/12): Thông tin vị trí + AI viết JD + Nội dung chi tiết --}}
    <div class="col-lg-8">
      <div class="tw-saas-card mb-4">
        <div class="mb-3 pb-2 border-bottom">
          <h5 class="fw-bold text-dark mb-1">1. Thông tin vị trí tuyển dụng</h5>
          <p class="text-muted small mb-0">Các trường có dấu <span class="text-danger">*</span> là thông tin bắt buộc.</p>
        </div>

        <div class="row g-3">
          <div class="col-md-12 tw-form-group">
            <label for="title">Tiêu đề chiến dịch / Vị trí tuyển dụng <span class="text-danger">*</span></label>
            <input type="text" placeholder="Ví dụ: Chuyên viên Kế toán Tổng hợp / Senior Laravel Developer" id="title" name="title"
              class="tw-input" value="{{ old('title') }}">
            <p class="invalid-feedback d-block small mt-1 text-danger"></p>
          </div>

          <div class="col-md-6 tw-form-group">
            <label for="choices-single-default">Ngành nghề chuyên môn <span class="text-danger">*</span></label>
            <select id="choices-single-default" name="category" class="tw-input">
              @if ($careers->isNotEmpty())
                @foreach ($careers as $career)
                  <option value="{{ $career->id }}" {{ old('category') == $career->id ? 'selected' : '' }}>
                    {{ $career->name }}
                  </option>
                @endforeach
              @endif
            </select>
            <p class="invalid-feedback d-block small mt-1 text-danger"></p>
          </div>

          <div class="col-md-6 tw-form-group">
            <label for="department">Phòng ban / Bộ phận tuyển dụng</label>
            <input type="text" list="deptPresetList" placeholder="Chọn nhanh hoặc nhập (VD: Khối Công nghệ & IT, Phòng Kinh doanh...)"
              id="department" name="department" class="tw-input" value="{{ old('department') }}">
            <datalist id="deptPresetList">
              @foreach (\App\Models\Job::departmentPresets() as $deptPreset)
                <option value="{{ $deptPreset }}">
              @endforeach
            </datalist>
            <small class="text-muted" style="font-size: 11.5px;">Giúp gom nhóm và lọc riêng CV theo từng phòng ban trên trang ATS.</small>
          </div>

          <div class="col-md-6 tw-form-group">
            <label for="jobType">Hình thức làm việc <span class="text-danger">*</span></label>
            <select name="jobType" id="jobType" class="form-select tw-input">
              @if ($jobtypes->isNotEmpty())
                @foreach ($jobtypes as $jobtype)
                  <option value="{{ $jobtype->id }}" {{ old('jobType') == $jobtype->id ? 'selected' : '' }}>
                    {{ $jobtype->name }}
                  </option>
                @endforeach
              @endif
            </select>
            <p class="invalid-feedback d-block small mt-1 mb-0 text-danger"></p>
          </div>

          <div class="col-md-6 tw-form-group">
            <label for="vacancy">Số lượng cần tuyển <span class="text-danger">*</span></label>
            <input type="number" min="1" placeholder="Ví dụ: 3" id="vacancy" name="vacancy"
              class="tw-input" value="{{ old('vacancy', 1) }}">
            <p class="invalid-feedback d-block small mt-1 mb-0 text-danger"></p>
          </div>

          <div class="col-md-6 tw-form-group">
            <label for="salary">Mức thu nhập dự kiến</label>
            <input type="text" placeholder="VD: 15 - 20 triệu" id="salary" name="salary"
              class="tw-input" value="{{ old('salary') }}">
          </div>

          <div class="col-md-6 tw-form-group">
            <label for="level">Cấp bậc <span class="text-danger">*</span></label>
            <input type="text" placeholder="VD: Nhân viên, Leader, Manager" id="level" name="level"
              class="tw-input" value="{{ old('level') }}">
            <p class="invalid-feedback d-block small mt-1 mb-0 text-danger"></p>
          </div>
        </div>

        {{-- AI JD GENERATOR CARD --}}
        <div class="tw-ai-jd-card mt-4 p-3.5 rounded-3"
          style="background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%); border: 1.5px dashed #00b14f;">
          <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
            <div>
              <div class="d-flex align-items-center gap-2 mb-1">
                <h6 class="fw-bold mb-0 text-dark">Trợ lý AI soạn thảo JD tự động</h6>
                <span class="badge rounded-pill" style="background: #00b14f; color: #fff; font-size: 10.5px;">TopWork AI</span>
              </div>
              <p class="text-muted small mb-0">
                Nhập <strong>Tiêu đề vị trí</strong> phía trên rồi bấm nút để AI viết sẵn toàn bộ Mô tả, Trách nhiệm, Yêu cầu & Phúc lợi trong 5 giây.
              </p>
            </div>
            <button type="button" id="btnGenerateAiJd" class="btn text-white fw-semibold px-3 py-2 rounded-pill d-flex align-items-center gap-2 flex-shrink-0"
              style="background: #00b14f; font-size: 13px;">
              <i class="fa fa-magic"></i>
              <span>Tạo JD bằng AI</span>
            </button>
          </div>
        </div>
      </div>

      <div class="tw-saas-card">
        <div class="mb-3 pb-2 border-bottom">
          <h5 class="fw-bold text-dark mb-1">2. Nội dung chi tiết bản mô tả công việc (JD)</h5>
          <p class="text-muted small mb-0">Trình bày rõ ràng giúp hệ thống AI Match tính điểm ứng viên chính xác hơn.</p>
        </div>

        <div class="tw-form-group mb-3">
          <label for="description">Mô tả công việc</label>
          <textarea class="textarea" name="description" id="description" cols="5" rows="5"
            placeholder="Mô tả công việc cụ thể...">{{ old('description') }}</textarea>
        </div>

        <div class="tw-form-group mb-3">
          <label for="responsibility">Trách nhiệm công việc</label>
          <textarea class="textarea" name="responsibility" id="responsibility" cols="5" rows="5"
            placeholder="Các đầu việc chính...">{{ old('responsibility') }}</textarea>
        </div>

        <div class="tw-form-group mb-3">
          <label for="qualifications">Yêu cầu ứng viên</label>
          <textarea class="textarea" name="qualifications" id="qualifications" cols="5" rows="5"
            placeholder="Kinh nghiệm, bằng cấp, kỹ năng...">{{ old('qualifications') }}</textarea>
        </div>

        <div class="tw-form-group mb-0">
          <label for="benefits">Quyền lợi & Chế độ đãi ngộ</label>
          <textarea class="textarea" name="benefits" id="benefits" cols="5" rows="5"
            placeholder="Lương tháng 13, bảo hiểm, du lịch...">{{ old('benefits') }}</textarea>
        </div>
      </div>
    </div>

    {{-- CỘT PHỤ CỐ ĐỊNH (4/12): Cài đặt hạn nộp, Khu vực, Công ty & Xuất bản --}}
    <div class="col-lg-4">
      <div class="tw-saas-card" style="position: sticky; top: 82px;">
        <h5 class="fw-bold text-dark mb-3 pb-2 border-bottom">3. Thiết lập & Xuất bản</h5>

        <div class="tw-form-group mb-3">
          <label for="experience">Kinh nghiệm tối thiểu</label>
          <select name="experience" id="experience" class="tw-input">
            <option value="none" {{ in_array(old('experience'), ['none', '0']) ? 'selected' : '' }}>Không yêu cầu kinh nghiệm</option>
            <option value="under_1" {{ old('experience') == 'under_1' ? 'selected' : '' }}>Dưới 1 năm</option>
            <option value="1" {{ old('experience', '1') == '1' ? 'selected' : '' }}>1 năm</option>
            <option value="2" {{ old('experience') == '2' ? 'selected' : '' }}>2 năm</option>
            <option value="3" {{ old('experience') == '3' ? 'selected' : '' }}>3 năm</option>
            <option value="4" {{ old('experience') == '4' ? 'selected' : '' }}>4 năm</option>
            <option value="5" {{ old('experience') == '5' ? 'selected' : '' }}>5 năm</option>
            <option value="6" {{ old('experience') == '6' ? 'selected' : '' }}>6 năm</option>
            <option value="7" {{ old('experience') == '7' ? 'selected' : '' }}>7 năm</option>
            <option value="8" {{ old('experience') == '8' ? 'selected' : '' }}>8 năm</option>
            <option value="9" {{ old('experience') == '9' ? 'selected' : '' }}>9 năm</option>
            <option value="10" {{ old('experience') == '10' ? 'selected' : '' }}>10 năm</option>
            <option value="10_plus" {{ old('experience') == '10_plus' ? 'selected' : '' }}>Trên 10 năm</option>
          </select>
        </div>

        <div class="tw-form-group mb-3">
          <label for="expiration_date">Hạn chót nhận hồ sơ</label>
          <input type="date" name="expiration_date" id="expiration_date" class="tw-input"
            value="{{ old('expiration_date') }}">
          <p class="invalid-feedback d-block small mt-1 text-danger"></p>
        </div>

        <div class="tw-form-group mb-3">
          <label for="keywords">Từ khóa kỹ năng (Tags)</label>
          <input type="text" id="keywords" name="keywords" class="tw-input" placeholder="Ví dụ: PHP, Laravel, MySQL">
        </div>

        <div class="p-3 rounded-3 mb-3" style="background: #ecfeff; border: 1px solid #a5f3fc;">
          <div class="form-check form-switch mb-0">
            <input class="form-check-input" type="checkbox" role="switch" id="allow_no_cv" name="allow_no_cv" value="1"
              {{ old('allow_no_cv') ? 'checked' : '' }} style="cursor: pointer;">
            <label class="form-check-label fw-bold text-dark" for="allow_no_cv" style="font-size: 13px; cursor: pointer;">
              <i class="fa fa-bolt text-info me-1"></i> Cho phép ứng tuyển nhanh không cần CV
            </label>
          </div>
          <div class="text-muted mt-1" style="font-size: 11.5px; line-height: 1.45;">
            Ứng viên chỉ cần điền Họ tên, SĐT và kinh nghiệm ngắn gọn (phù hợp tuyển gấp, bán hàng, thực tập sinh...).
          </div>
        </div>

        <div class="p-3 rounded-3 mb-3" style="background: #fffbeb; border: 1px solid #fde68a;">
          <div class="form-check form-switch mb-0">
            <input class="form-check-input" type="checkbox" role="switch" id="isFeatured" name="isFeatured" value="1"
              {{ empty($activePlan['allow_featured']) ? 'disabled' : (old('isFeatured') ? 'checked' : '') }}
              style="cursor: {{ empty($activePlan['allow_featured']) ? 'not-allowed' : 'pointer' }};">
            <label class="form-check-label fw-bold text-dark" for="isFeatured" style="font-size: 13px; cursor: pointer;">
              <i class="fa fa-star text-warning me-1"></i> Đẩy tin Nổi bật / Tuyển gấp
            </label>
          </div>
          <div class="text-muted mt-1" style="font-size: 11.5px; line-height: 1.45;">
            @if (!empty($activePlan['allow_featured']))
              Hiển thị nổi bật trên trang chủ và ưu tiên đầu kết quả tìm kiếm ({{ $activePlan['name'] }}).
            @else
              Dành cho <strong>Gói Pro / VIP</strong>.
              <a href="{{ route('employer.billing') }}" class="text-success fw-semibold text-decoration-none">Nâng cấp ngay →</a>
            @endif
          </div>
        </div>

        <hr class="my-3">
        <h6 class="fw-bold text-dark mb-2.5">Địa điểm & Pháp nhân</h6>

        <div class="tw-form-group mb-2.5">
          <label for="company_name">Tên doanh nghiệp <span class="text-danger">*</span></label>
          <input type="text" placeholder="Tên công ty" id="company_name" name="company_name"
            class="tw-input" value="{{ old('company_name', $user->company_name) }}">
          <p class="invalid-feedback d-block small mt-1 text-danger"></p>
        </div>

        <div class="tw-form-group mb-2.5">
          <label class="small text-muted mb-1">Tỉnh / Thành phố</label>
          <select class="tw-input" id="province" name="province">
            <option value="">Chọn tỉnh / thành</option>
            @if(!empty($provinces))
              @foreach ($provinces as $p)
                <option value="{{ $p['full_name'] }}" {{ (old('province_name', $user->province) == $p['full_name'] || old('province_name', $user->province) == $p['name']) ? 'selected' : '' }}>
                  {{ $p['full_name'] }}
                </option>
              @endforeach
            @endif
          </select>
          <input type="hidden" id="province_name" name="province_name" value="{{ old('province_name', $user->province) }}">
          <input type="hidden" id="district_name" name="district_name" value="">
          <input type="hidden" id="ward_name" name="ward_name" value="{{ old('ward_name', $user->wards) }}">
        </div>

        <div class="tw-form-group mb-2.5">
          <label class="small text-muted mb-1">Phường / Xã</label>
          <select class="tw-input" id="wards" name="wards">
            <option value="">Chọn Phường / Xã</option>
            @if (!empty($user->wards))
              <option value="{{ $user->wards }}" selected>{{ $user->wards }}</option>
            @endif
          </select>
        </div>

        <div class="tw-form-group mb-2.5">
          <label class="small text-muted mb-1">Địa chỉ làm việc cụ thể</label>
          <input type="text" class="tw-input" id="location_detail" name="location_detail"
            placeholder="Số nhà, tòa nhà, tên đường..."
            value="{{ old('location_detail', $user->location_detail) }}">
        </div>

        <div class="tw-form-group mb-4">
          <label for="company_website" class="small text-muted mb-1">Website công ty</label>
          <input type="text" placeholder="https://company.vn" id="company_website"
            name="company_website" class="tw-input"
            value="{{ old('company_website', $user->company_website) }}">
        </div>

        <div class="d-grid gap-2">
          <button type="submit" class="btn text-white fw-bold py-2.5" style="background: #00b14f; border-radius: 10px; font-size: 14px;">
            <i class="fa fa-paper-plane me-1.5"></i> Đăng tin tuyển dụng
          </button>
          <a href="{{ route('account.myJobs') }}" class="btn btn-light border py-2" style="font-size: 13px;">
            Quay lại danh sách tin
          </a>
        </div>
      </div>
    </div>
  </div>
</form>
@endsection

@section('customJs')
  <script type="text/javascript">
    $("#createJobForm").submit(function(e) {
      e.preventDefault();
      $("button[type=submit]").prop("disabled", true);

      // Đồng bộ từ khóa kỹ năng (Keywords)
      var finalKeywords = $.trim($("#keywords").val());
      if (window.keywordChoicesInstance) {
        var choiceTags = window.keywordChoicesInstance.getValue(true);
        if (Array.isArray(choiceTags) && choiceTags.length > 0) {
          finalKeywords = choiceTags.join(', ');
        }
        var pending = $.trim($(".choices__input--cloned").val());
        if (pending) {
          finalKeywords = finalKeywords ? (finalKeywords + ', ' + pending) : pending;
        }
      }
      $("#keywords").val(finalKeywords);

      var formData = $("#createJobForm").serializeArray();
      var kwField = formData.find(function(item) { return item.name === 'keywords'; });
      if (kwField) {
        kwField.value = finalKeywords;
      } else {
        formData.push({ name: 'keywords', value: finalKeywords });
      }

      $.ajax({
        url: '{{ route('account.saveJob') }}',
        type: 'POST',
        dataType: 'json',
        data: formData,
        success: function(response) {
          $("button[type=submit]").prop("disabled", false);
          if (response.status == true) {
            $("#title").removeClass('is-invalid').siblings('p').html('');
            $("#category").removeClass('is-invalid').siblings('p').html('');
            $("#jobType").removeClass('is-invalid').siblings('p').html('');
            $("#vacancy").removeClass('is-invalid').siblings('p').html('');
            $("#level").removeClass('is-invalid').siblings('p').html('');
            $("#company_name").removeClass('is-invalid').siblings('p').html('');
            $("#expiration_date").removeClass('is-invalid').siblings('p').html('');

            window.location.href = "{{ route('account.myJobs') }}";
          } else {
            var errors = response.errors || {};
            if (response.quota_exceeded && response.message) {
              toastr.warning(response.message);
              return;
            }
            toastr.warning(response.message || 'Có lỗi xảy ra, hãy kiểm tra lại thông tin!');
            
            if (errors.title) {
              $("#title").addClass('is-invalid').siblings('p').html(errors.title);
            } else {
              $("#title").removeClass('is-invalid').siblings('p').html('');
            }
            if (errors.category) {
              $("#category").addClass('is-invalid').siblings('p').html(errors.category);
            } else {
              $("#category").removeClass('is-invalid').siblings('p').html('');
            }
            if (errors.jobType) {
              $("#jobType").addClass('is-invalid').siblings('p').html(errors.jobType);
            } else {
              $("#jobType").removeClass('is-invalid').siblings('p').html('');
            }
            if (errors.vacancy) {
              $("#vacancy").addClass('is-invalid').siblings('p').html(errors.vacancy);
            } else {
              $("#vacancy").removeClass('is-invalid').siblings('p').html('');
            }
            if (errors.level) {
              $("#level").addClass('is-invalid').siblings('p').html(errors.level);
            } else {
              $("#level").removeClass('is-invalid').siblings('p').html('');
            }
            if (errors.company_name) {
              $("#company_name").addClass('is-invalid').siblings('p').html(errors.company_name);
            } else {
              $("#company_name").removeClass('is-invalid').siblings('p').html('');
            }
            if (errors.expiration_date) {
              $("#expiration_date").addClass('is-invalid').siblings('p').html(errors.expiration_date);
            } else {
              $("#expiration_date").removeClass('is-invalid').siblings('p').html('');
            }
          }
        }
      });
    });
  </script>

  <script>
    $(document).ready(function() {
      var currentWard = "{{ old('ward_name', $user->wards) }}";

      function loadWards(provinceVal, selectedWard) {
        if (!provinceVal) {
          $("#wards").html('<option value="">Chọn Phường / Xã</option>');
          $("#ward_name").val('');
          return;
        }

        $("#wards").html('<option value="">Đang tải xã / phường...</option>');

        $.getJSON('/api/proxy/wards/' + encodeURIComponent(provinceVal), function(response) {
          var html = '<option value="">Chọn Phường / Xã</option>';
          if (response && response.data && response.data.length > 0) {
            $.each(response.data, function(index, item) {
              var isSelected = (selectedWard && (selectedWard == item.full_name || selectedWard == item.name)) ? 'selected' : '';
              html += '<option value="' + item.full_name + '" ' + isSelected + '>' + item.full_name + '</option>';
            });
          }
          $("#wards").html(html);

          if ($("#wards").val()) {
            $("#ward_name").val($("#wards").val());
          }
        }).fail(function() {
          $("#wards").html('<option value="">Chọn Phường / Xã</option>');
        });
      }

      $("#province").change(function() {
        var selectedProvince = $(this).val();
        $("#province_name").val(selectedProvince);
        $("#ward_name").val('');
        loadWards(selectedProvince, '');
      });

      $("#wards").change(function() {
        var selectedWard = $(this).val();
        $("#ward_name").val(selectedWard);
      });

      var initialProvince = $("#province").val();
      if (initialProvince) {
        loadWards(initialProvince, currentWard);
      }
    });
  </script>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const element = document.getElementById('choices-single-default');
      if (element) {
        new Choices(element, {
          searchEnabled: true,
          placeholder: true,
          placeholderValue: 'Chọn ngành nghề',
          itemSelectText: 'Nhấn để chọn',
        });
      }

      const keywordInput = document.getElementById('keywords');
      if (keywordInput) {
        window.keywordChoicesInstance = new Choices(keywordInput, {
          removeItemButton: true,
          uniqueItemText: 'Từ khóa này đã có',
          placeholder: true,
          placeholderValue: 'Nhập từ khóa (Ví dụ: PHP, Java)',
          delimiter: ',',
          editItems: true,
          removeItems: true
        });
      }
    });

    // Tạo JD tự động bằng AI
    $(document).ready(function() {
      $("#btnGenerateAiJd").click(function(e) {
        e.preventDefault();
        var title = $.trim($("#title").val());
        if (!title) {
          if (typeof toastr !== 'undefined') {
            toastr.warning('Vui lòng nhập "Tiêu đề công việc" trước để AI soạn thảo JD chính xác!');
          } else {
            alert('Vui lòng nhập "Tiêu đề công việc" trước để AI soạn thảo JD chính xác!');
          }
          $("#title").focus().addClass('is-invalid');
          return;
        }
        $("#title").removeClass('is-invalid');

        var $btn = $(this);
        var oldHtml = $btn.html();
        $btn.prop("disabled", true).html('<i class="fa fa-spinner fa-spin me-2"></i>Gemini AI đang soạn thảo...');

        var postData = {
          title: title,
          level: $.trim($("#level").val()),
          category_id: $("#choices-single-default").val(),
          skills: $.trim($("#keywords").val()),
          _token: '{{ csrf_token() }}'
        };

        $.ajax({
          url: '{{ route('account.generateAiJd') }}',
          type: 'POST',
          dataType: 'json',
          data: postData,
          success: function(res) {
            $btn.prop("disabled", false).html(oldHtml);
            if (res.status && res.data) {
              function setEditorHtml(id, html) {
                var $el = $(id);
                if ($el.length) {
                  if ($.fn.trumbowyg && $el.data('trumbowyg')) {
                    $el.trumbowyg('html', html);
                  } else {
                    $el.val(html);
                  }
                }
              }

              if (res.data.salary && !$.trim($("#salary").val())) {
                $("#salary").val(res.data.salary);
              }

              setEditorHtml('#description', res.data.description);
              setEditorHtml('#responsibility', res.data.responsibility);
              setEditorHtml('#qualifications', res.data.qualifications);
              setEditorHtml('#benefits', res.data.benefits);

              if (res.data.keywords) {
                $("#keywords").val(res.data.keywords);
                if (window.keywordChoicesInstance) {
                  try {
                    window.keywordChoicesInstance.clearStore();
                    var tags = res.data.keywords.split(',').map(function(s) { return s.trim(); }).filter(Boolean);
                    window.keywordChoicesInstance.setValue(tags);
                  } catch (err) {
                    console.warn("Choices tag set warning:", err);
                  }
                }
              }

              if (typeof toastr !== 'undefined') {
                toastr.success('Gemini AI đã soạn thảo JD thành công! Bạn có thể xem và tinh chỉnh lại các mục bên dưới.');
              }

              $('html, body').animate({
                scrollTop: $("#description").closest('.tw-form-group').offset().top - 100
              }, 400);
            } else {
              var msg = res.message || 'Không thể tạo JD vào lúc này. Vui lòng thử lại!';
              if (typeof toastr !== 'undefined') toastr.error(msg); else alert(msg);
            }
          },
          error: function(xhr) {
            $btn.prop("disabled", false).html(oldHtml);
            var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Có lỗi khi kết nối AI.';
            if (typeof toastr !== 'undefined') toastr.error(msg); else alert(msg);
          }
        });
      });
    });
  </script>
@endsection
