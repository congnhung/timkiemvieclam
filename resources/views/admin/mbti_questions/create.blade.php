@extends('admin.admin_master')

@section('content')
  <div class="page-title-head d-flex align-items-sm-center flex-sm-row flex-column gap-2 mb-3">
    <div class="flex-grow-1">
      <h4 class="fs-18 fw-semibold mb-1">Thêm mới câu hỏi Trắc nghiệm MBTI</h4>
      <p class="text-muted fs-12 mb-0">Tạo câu hỏi định hướng tính cách thuộc 1 trong 4 cặp phân loại MBTI.</p>
    </div>

    <div>
      <a href="{{ route('admin.mbtiQuestions.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="ti ti-arrow-left me-1"></i>Quay lại danh sách
      </a>
    </div>
  </div>

  <div class="row justify-content-center">
    <div class="col-lg-9 col-12">
      <div class="card">
        <div class="card-header border-bottom py-3">
          <h5 class="card-title mb-0 fs-15 fw-semibold">Thông tin câu hỏi & Phương án trả lời</h5>
        </div>
        <div class="card-body p-4">
          <form action="{{ route('admin.mbtiQuestions.store') }}" method="POST">
            @csrf

            <div class="row g-3 mb-3">
              {{-- Trục MBTI --}}
              <div class="col-md-6">
                <label for="axis" class="form-label fw-semibold">Trục tính cách MBTI <span class="text-danger">*</span></label>
                <select name="axis" id="axis" class="form-select @error('axis') is-invalid @enderror" required onchange="handleAxisChange(this.value)">
                  <option value="" disabled {{ old('axis') ? '' : 'selected' }}>-- Chọn trục tính cách --</option>
                  <option value="EI" {{ old('axis') === 'EI' ? 'selected' : '' }}>Trục E - I (Hướng ngoại Extraversion / Hướng nội Introversion)</option>
                  <option value="SN" {{ old('axis') === 'SN' ? 'selected' : '' }}>Trục S - N (Thực tế Sensing / Trực giác iNtuition)</option>
                  <option value="TF" {{ old('axis') === 'TF' ? 'selected' : '' }}>Trục T - F (Lý trí Thinking / Cảm xúc Feeling)</option>
                  <option value="JP" {{ old('axis') === 'JP' ? 'selected' : '' }}>Trục J - P (Nguyên tắc Judging / Linh hoạt Perceiving)</option>
                </select>
                @error('axis')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              {{-- Thứ tự hiển thị --}}
              <div class="col-md-3">
                <label for="sort_order" class="form-label fw-semibold">Thứ tự hiển thị</label>
                <input type="number" name="sort_order" id="sort_order" class="form-control @error('sort_order') is-invalid @enderror"
                  value="{{ old('sort_order', $nextOrder) }}" min="1">
                @error('sort_order')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              {{-- Trạng thái --}}
              <div class="col-md-3">
                <label class="form-label fw-semibold">Trạng thái kích hoạt</label>
                <div class="form-check form-switch mt-2">
                  <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active', '1') == '1' ? 'checked' : '' }}>
                  <label class="form-check-label" for="is_active">Hiển thị trong bài thi</label>
                </div>
              </div>
            </div>

            {{-- Nội dung câu hỏi --}}
            <div class="mb-4">
              <label for="question" class="form-label fw-semibold">Nội dung câu hỏi tình huống <span class="text-danger">*</span></label>
              <textarea name="question" id="question" rows="3" class="form-control @error('question') is-invalid @enderror"
                placeholder="VD: Khi tiếp nhận một công việc hay dự án mới, bạn chú trọng điều gì trước tiên?" required>{{ old('question') }}</textarea>
              @error('question')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="row g-3 mb-4">
              {{-- Phương án A --}}
              <div class="col-md-6">
                <div class="card border border-success-subtle bg-light-subtle h-100 mb-0">
                  <div class="card-header bg-success-subtle py-2 d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-success fs-13"><i class="ti ti-circle-check me-1"></i>Đáp án A</span>
                    <div class="d-flex align-items-center gap-1">
                      <span class="fs-12 text-muted">Giá trị tính cách:</span>
                      <input type="text" name="option_a_value" id="option_a_value" class="form-control form-control-sm text-center fw-bold text-success text-uppercase"
                        style="width: 55px;" value="{{ old('option_a_value', 'E') }}" maxlength="2" required>
                    </div>
                  </div>
                  <div class="card-body p-3">
                    <label for="option_a_text" class="form-label fs-12 fw-medium text-muted">Nội dung đáp án A <span class="text-danger">*</span></label>
                    <textarea name="option_a_text" id="option_a_text" rows="4" class="form-control @error('option_a_text') is-invalid @enderror"
                      placeholder="Mô tả hành vi hoặc thiên hướng tương ứng với lựa chọn A..." required>{{ old('option_a_text') }}</textarea>
                    @error('option_a_text')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
              </div>

              {{-- Phương án B --}}
              <div class="col-md-6">
                <div class="card border border-info-subtle bg-light-subtle h-100 mb-0">
                  <div class="card-header bg-info-subtle py-2 d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-info fs-13"><i class="ti ti-circle-check me-1"></i>Đáp án B</span>
                    <div class="d-flex align-items-center gap-1">
                      <span class="fs-12 text-muted">Giá trị tính cách:</span>
                      <input type="text" name="option_b_value" id="option_b_value" class="form-control form-control-sm text-center fw-bold text-info text-uppercase"
                        style="width: 55px;" value="{{ old('option_b_value', 'I') }}" maxlength="2" required>
                    </div>
                  </div>
                  <div class="card-body p-3">
                    <label for="option_b_text" class="form-label fs-12 fw-medium text-muted">Nội dung đáp án B <span class="text-danger">*</span></label>
                    <textarea name="option_b_text" id="option_b_text" rows="4" class="form-control @error('option_b_text') is-invalid @enderror"
                      placeholder="Mô tả hành vi hoặc thiên hướng tương ứng với lựa chọn B..." required>{{ old('option_b_text') }}</textarea>
                    @error('option_b_text')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
              </div>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-2 border-top">
              <a href="{{ route('admin.mbtiQuestions.index') }}" class="btn btn-light border">Hủy bỏ</a>
              <button type="submit" class="btn btn-success px-4">
                <i class="ti ti-device-floppy me-1"></i>Lưu câu hỏi
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script>
    function handleAxisChange(axis) {
      const valA = document.getElementById('option_a_value');
      const valB = document.getElementById('option_b_value');
      if (axis === 'EI') {
        valA.value = 'E';
        valB.value = 'I';
      } else if (axis === 'SN') {
        valA.value = 'S';
        valB.value = 'N';
      } else if (axis === 'TF') {
        valA.value = 'T';
        valB.value = 'F';
      } else if (axis === 'JP') {
        valA.value = 'J';
        valB.value = 'P';
      }
    }
  </script>
@endsection
