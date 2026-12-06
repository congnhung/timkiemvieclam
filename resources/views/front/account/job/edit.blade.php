@extends('front.layouts.employer')

@section('page_title', 'Chỉnh sửa Chiến dịch Tuyển dụng')

@section('main')
<form action="{{ route('account.updateJob', $job->id) }}" method="post" id="editJobForm" name="editJobForm">
  @csrf
  <div class="row g-4 align-items-start">
    {{-- CỘT CHÍNH (8/12) --}}
    <div class="col-lg-8">
      <div class="tw-saas-card mb-4">
        <div class="mb-3 pb-2 border-bottom">
          <h5 class="fw-bold text-dark mb-1">1. Thông tin vị trí tuyển dụng</h5>
          <p class="text-muted small mb-0">Cập nhật thông tin cho chiến dịch: <strong>{{ strip_tags($job->title) }}</strong></p>
        </div>

        <div class="row g-3">
          <div class="col-md-12 tw-form-group">
            <label for="title">Tiêu đề công việc <span class="text-danger">*</span></label>
            <input type="text" placeholder="Tiêu đề công việc" id="title" name="title"
              class="tw-input" value="{{ $job->title }}">
            <p class="invalid-feedback d-block small mt-1 text-danger"></p>
          </div>

          <div class="col-md-6 tw-form-group">
            <label for="choices-single-default">Ngành nghề <span class="text-danger">*</span></label>
            <select name="category" id="choices-single-default" class="tw-input">
              <option value="">Chọn ngành nghề</option>
              @if ($careers->isNotEmpty())
                @foreach ($careers as $career)
                  <option {{ $job->career_id == $career->id ? 'selected' : '' }} value="{{ $career->id }}">
                    {{ $career->name }}
                  </option>
                @endforeach
              @endif
            </select>
            <p class="invalid-feedback d-block small mt-1 text-danger"></p>
          </div>

          <div class="col-md-6 tw-form-group">
            <label for="department">Phòng ban / Bộ phận tuyển dụng</label>
            <input type="text" list="deptPresetListEdit" placeholder="Chọn nhanh hoặc nhập (VD: Khối Công nghệ & IT, Phòng Kinh doanh...)"
              id="department" name="department" class="tw-input" value="{{ $job->department }}">
            <datalist id="deptPresetListEdit">
              @foreach (\App\Models\Job::departmentPresets() as $deptPreset)
                <option value="{{ $deptPreset }}">
              @endforeach
            </datalist>
            <small class="text-muted" style="font-size: 11.5px;">Phân nhóm CV theo đúng bộ phận trên trang quản lý ứng viên.</small>
          </div>

          <div class="col-md-6 tw-form-group">
            <label for="jobType">Hình thức làm việc <span class="text-danger">*</span></label>
            <select name="jobType" id="jobType" class="form-select tw-input">
              <option value="">Chọn hình thức làm việc</option>
              @if ($jobtypes->isNotEmpty())
                @foreach ($jobtypes as $jobtype)
                  <option {{ $job->job_type_id == $jobtype->id ? 'selected' : '' }} value="{{ $jobtype->id }}">
                    {{ $jobtype->name }}
                  </option>
                @endforeach
              @endif
            </select>
            <p class="invalid-feedback d-block small mt-1 mb-0 text-danger"></p>
          </div>

          <div class="col-md-6 tw-form-group">
            <label for="vacancy">Số lượng cần tuyển <span class="text-danger">*</span></label>
            <input type="number" min="1" placeholder="Số lượng" id="vacancy" name="vacancy"
              class="tw-input" value="{{ $job->vacancy }}">
            <p class="invalid-feedback d-block small mt-1 mb-0 text-danger"></p>
          </div>

          <div class="col-md-6 tw-form-group">
            <label for="salary">Mức thu nhập dự kiến</label>
            <input type="text" placeholder="VD: 15 - 20 triệu" id="salary" name="salary" class="tw-input"
              value="{{ $job->salary }}">
          </div>

          <div class="col-md-6 tw-form-group">
            <label for="level">Cấp bậc <span class="text-danger">*</span></label>
            <input type="text" placeholder="VD: Nhân viên, Leader, Manager" id="level" name="level" class="tw-input"
              value="{{ $job->job_level }}">
            <p class="invalid-feedback d-block small mt-1 mb-0 text-danger"></p>
          </div>
        </div>

        <div class="tw-ai-jd-card mt-4 p-3.5 rounded-3"
          style="background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%); border: 1.5px dashed #00b14f;">
          <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
            <div>
              <div class="d-flex align-items-center gap-2 mb-1">
                <h6 class="fw-bold mb-0 text-dark">Trợ lý AI viết lại / tối ưu JD</h6>
                <span class="badge rounded-pill" style="background: #00b14f; color: #fff; font-size: 10.5px;">TopWork AI</span>
              </div>
              <p class="text-muted small mb-0">Tự động tối ưu lại nội dung Mô tả, Trách nhiệm, Yêu cầu & Phúc lợi theo tiêu chuẩn mới nhất.</p>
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
          <h5 class="fw-bold text-dark mb-1">2. Nội dung chi tiết JD</h5>
        </div>

        <div class="tw-form-group mb-3">
          <label for="description">Mô tả công việc</label>
          <textarea class="textarea" name="description" id="description" cols="5" rows="5"
            placeholder="Mô tả công việc cụ thể...">{{ $job->description }}</textarea>
        </div>

        <div class="tw-form-group mb-3">
          <label for="responsibility">Trách nhiệm công việc</label>
          <textarea class="textarea" name="responsibility" id="responsibility" cols="5" rows="5"
            placeholder="Trách nhiệm">{{ $job->responsibility }}</textarea>
        </div>

        <div class="tw-form-group mb-3">
          <label for="qualifications">Yêu cầu ứng viên</label>
          <textarea class="textarea" name="qualifications" id="qualifications" cols="5" rows="5"
            placeholder="Nhập yêu cầu công việc...">{{ $job->qualifications }}</textarea>
        </div>

        <div class="tw-form-group mb-0">
          <label for="benefits">Quyền lợi & Phúc lợi</label>
          <textarea class="textarea" name="benefits" id="benefits" cols="5" rows="5" placeholder="Phúc lợi">{{ $job->benefits }}</textarea>
        </div>
      </div>
    </div>

    {{-- CỘT PHỤ CỐ ĐỊNH (4/12) --}}
    <div class="col-lg-4">
      <div class="tw-saas-card" style="position: sticky; top: 82px;">
        <h5 class="fw-bold text-dark mb-3 pb-2 border-bottom">3. Cài đặt & Lưu thay đổi</h5>

        <div class="tw-form-group mb-3">
          <label for="experience">Kinh nghiệm tối thiểu</label>
          <select name="experience" id="experience" class="tw-input">
            <option value="none" {{ in_array(mb_strtolower(trim((string) $job->experience), 'UTF-8'), ['', '0', 'none', 'không yêu cầu', 'không yêu cầu kinh nghiệm']) ? 'selected' : '' }}>Không yêu cầu kinh nghiệm</option>
            <option value="under_1" {{ in_array(mb_strtolower(trim((string) $job->experience), 'UTF-8'), ['under_1', 'dưới 1 năm']) ? 'selected' : '' }}>Dưới 1 năm</option>
            <option value="1" {{ (string) $job->experience === '1' || mb_strtolower(trim((string) $job->experience), 'UTF-8') === '1 năm' ? 'selected' : '' }}>1 năm</option>
            <option value="2" {{ $job->experience == 2 ? 'selected' : '' }}>2 năm</option>
            <option value="3" {{ $job->experience == 3 ? 'selected' : '' }}>3 năm</option>
            <option value="4" {{ $job->experience == 4 ? 'selected' : '' }}>4 năm</option>
            <option value="5" {{ $job->experience == 5 ? 'selected' : '' }}>5 năm</option>
            <option value="6" {{ $job->experience == 6 ? 'selected' : '' }}>6 năm</option>
            <option value="7" {{ $job->experience == 7 ? 'selected' : '' }}>7 năm</option>
            <option value="8" {{ $job->experience == 8 ? 'selected' : '' }}>8 năm</option>
            <option value="9" {{ $job->experience == 9 ? 'selected' : '' }}>9 năm</option>
            <option value="10" {{ $job->experience == 10 ? 'selected' : '' }}>10 năm</option>
            <option value="10_plus" {{ $job->experience == '10_plus' ? 'selected' : '' }}>Trên 10 năm</option>
          </select>
        </div>

        <div class="tw-form-group mb-3">
          <label for="expiration_date">Hạn chót nhận hồ sơ</label>
          <input type="date" name="expiration_date" id="expiration_date" class="tw-input"
            value="{{ $job->expiration_date }}">
          <p class="invalid-feedback d-block small mt-1 text-danger"></p>
        </div>

        <div class="tw-form-group mb-3">
          <label for="keywords">Từ khóa kỹ năng (Tags)</label>
          <input type="text" id="keywords" name="keywords" class="tw-input"
            placeholder="Ví dụ: PHP, Java,..." value="{{ str_replace(['[', ']', '"'], '', $job->keywords) }}">
        </div>

        <div class="p-3 rounded-3 mb-3" style="background: #ecfeff; border: 1px solid #a5f3fc;">
          <div class="form-check form-switch mb-0">
            <input class="form-check-input" type="checkbox" role="switch" id="allow_no_cv" name="allow_no_cv" value="1"
              {{ old('allow_no_cv', $job->allow_no_cv) ? 'checked' : '' }} style="cursor: pointer;">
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
              {{ empty($activePlan['allow_featured']) ? 'disabled' : (old('isFeatured', $job->isFeatured) ? 'checked' : '') }}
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
            class="tw-input" value="{{ $job->company_name }}">
          <p class="invalid-feedback d-block small mt-1 text-danger"></p>
        </div>

        <div class="tw-form-group mb-2.5">
          <label class="small text-muted mb-1">Tỉnh / Thành phố</label>
          <select class="tw-input" id="province" name="province">
            <option value="">Chọn tỉnh / thành</option>
            @if (!empty($provinces))
              @foreach ($provinces as $p)
                <option value="{{ $p['full_name'] }}" {{ (old('province_name', $job->province) == $p['full_name'] || old('province_name', $job->province) == $p['name']) ? 'selected' : '' }}>
                  {{ $p['full_name'] }}
                </option>
              @endforeach
            @elseif (!empty($job->province))
              <option selected>{{ $job->province }}</option>
            @endif
          </select>
          <input type="hidden" id="province_name" name="province_name" value="{{ old('province_name', $job->province) }}">
          <input type="hidden" id="district_name" name="district_name" value="">
          <input type="hidden" id="ward_name" name="ward_name" value="{{ old('ward_name', $job->wards) }}">
        </div>

        <div class="tw-form-group mb-2.5">
          <label class="small text-muted mb-1">Phường / Xã</label>
          <select class="tw-input" id="wards" name="wards">
            <option value="">Chọn Phường / Xã</option>
            @if (!empty($job->wards))
              <option value="{{ $job->wards }}" selected>{{ $job->wards }}</option>
            @endif
          </select>
        </div>

        <div class="tw-form-group mb-2.5">
          <label class="small text-muted mb-1">Địa chỉ cụ thể</label>
          <input type="text" class="tw-input" id="location_detail" name="location_detail"
            placeholder="Địa chỉ cụ thể (Tòa nhà, số nhà, đường...)"
            value="{{ old('location_detail', $job->location_detail) }}">
        </div>

        <div class="tw-form-group mb-4">
          <label for="company_website" class="small text-muted mb-1">Website công ty</label>
          <input type="text" placeholder="https://topwork.vn" id="company_website"
            name="company_website" class="tw-input" value="{{ $job->company_website }}">
        </div>

        <div class="d-grid gap-2">
          <button type="submit" class="btn text-white fw-bold py-2.5" style="background: #00b14f; border-radius: 10px; font-size: 14px;">
            <i class="fa fa-check me-1.5"></i> Lưu cập nhật tin
          </button>
          <a href="{{ route('account.myJobs') }}" class="btn btn-light border py-2" style="font-size: 13px;">
            Quay lại danh sách
          </a>
        </div>
      </div>
    </div>
  </div>
</form>
@endsection

@section('customJs')
  <script type="text/javascript">
    $("#editJobForm").submit(function(e) {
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

      var formData = $("#editJobForm").serializeArray();
      var kwField = formData.find(function(item) { return item.name === 'keywords'; });
      if (kwField) {
        kwField.value = finalKeywords;
      } else {
        formData.push({ name: 'keywords', value: finalKeywords });
      }

      $.ajax({
        url: '{{ route('account.updateJob', $job->id) }}',
        type: 'POST',
        dataType: 'json',
        data: formData,
        success: function(response) {
          $("button[type=submit]").prop("disabled", false);
          if (response.status == true) {
            window.location.href = "{{ route('account.myJobs') }}";
          } else {
            var errors = response.errors;
            toastr.warning('Có lỗi xảy ra, hãy kiểm tra lại thông tin!');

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
      var currentWard = "{{ old('ward_name', $job->wards) }}";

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

    // Tạo / Cập nhật JD tự động bằng AI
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
