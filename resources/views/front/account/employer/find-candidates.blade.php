@extends('front.layouts.employer')

@section('page_title', 'Tìm kiếm Ứng viên (Kho CV)')

@section('main')
<style>
  .tw-cand-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 18px 20px;
    height: 100%;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
  }
  .tw-cand-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px -6px rgba(15, 23, 42, 0.08);
    border-color: rgba(0, 177, 79, 0.45);
  }
  .tw-skill-chip {
    display: inline-block;
    font-size: 11.5px !important;
    font-weight: 500 !important;
    padding: 3px 9px;
    border-radius: 6px;
    background: #f1f5f9;
    color: #334155;
    border: 1px solid #e2e8f0;
  }
</style>

<div class="tw-saas-card mb-4">
  {{-- Top Tabbar switching between Kho CV and CV đã mời --}}
  <div class="tw-status-tabs">
    <a href="{{ route('employer.findCandidates') }}" class="tw-status-tab active">
      <i class="fa fa-search"></i>
      <span>Kho CV đang bật tìm việc</span>
      <span class="badge rounded-pill bg-success-subtle text-success">{{ $resumes->total() }}</span>
    </a>
    <a href="{{ route('employer.invitedCandidates') }}" class="tw-status-tab">
      <i class="fa fa-paper-plane-o"></i>
      <span>CV đã mời ứng tuyển</span>
      <span class="badge rounded-pill bg-secondary-subtle text-dark" id="tabInvitedCount">{{ $invitedCount ?? 0 }}</span>
    </a>
  </div>

  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
      <h5 class="mb-1 text-dark">Kho CV Ứng viên đang Bật tìm việc</h5>
      <p class="text-muted small mb-0">Tra cứu hồ sơ công khai theo kỹ năng chuyên môn, xem trước CV Online và gửi lời mời ứng tuyển trực tiếp.</p>
    </div>
  </div>

  <form action="{{ route('employer.findCandidates') }}" method="GET" class="row g-2 align-items-center">
    @if ($employerJobs->isNotEmpty())
      <div class="col-md-4">
        <select name="ai_job_id" class="form-select" onchange="this.form.submit()" style="border-color: #10b981;">
          <option value="">AI chấm điểm theo vị trí đang tuyển...</option>
          @foreach ($employerJobs as $eJob)
            <option value="{{ $eJob->id }}" {{ (string) Request::get('ai_job_id') === (string) $eJob->id ? 'selected' : '' }}>
              AI Quét cho: {{ Str::limit(strip_tags($eJob->title), 42) }}
            </option>
          @endforeach
        </select>
      </div>
    @endif
    <div class="{{ $employerJobs->isNotEmpty() ? 'col-md-3' : 'col-md-6' }}">
      <input type="text" name="keyword" value="{{ Request::get('keyword') }}" class="form-control"
        placeholder="Chức danh, kỹ năng (PHP, Kế toán...)...">
    </div>
    <div class="col-md-3">
      <select name="province" class="form-select">
        <option value="">Tất cả Tỉnh / Thành phố</option>
        @foreach ($provinces as $prov)
          <option value="{{ $prov['full_name'] }}" {{ Request::get('province') == $prov['full_name'] ? 'selected' : '' }}>
            {{ $prov['full_name'] }}
          </option>
        @endforeach
      </select>
    </div>
    <div class="col-md-2 d-grid">
      <button type="submit" class="btn text-white" style="background: #00b14f; border-color: #00b14f; height: 40px;">
        <i class="fa fa-search"></i> <span>Tìm / Quét AI</span>
      </button>
    </div>
  </form>

  @if (!empty($selectedAiJob) && !empty($aiPoolSummary))
    <div class="mt-3 p-3 rounded-3 border" style="background: linear-gradient(135deg, #ecfdf5 0%, #f0f9ff 100%); border-color: #a7f3d0 !important;">
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
          <div class="fw-bold text-dark" style="font-size: 14px;">
            <i class="fa fa-magic text-success me-1"></i>
            Kết quả AI quét kho CV cho vị trí: <span style="color: #047857;">{{ strip_tags($selectedAiJob->title) }}</span>
          </div>
          <div class="text-muted mt-1" style="font-size: 13px;">
            Hệ thống đã phân tích <strong>{{ $aiPoolSummary['total_pool'] }} CV</strong>: phát hiện
            <strong class="text-success">{{ $aiPoolSummary['matched_count'] }} CV phù hợp (&ge;55% — {{ $aiPoolSummary['match_rate'] }}%)</strong>,
            trong đó <strong class="text-primary">{{ $aiPoolSummary['high_count'] }} CV rất phù hợp (&ge;75%)</strong> và
            <strong>{{ $aiPoolSummary['medium_count'] }} CV tiềm năng</strong>. Danh sách bên dưới đã tự động sắp xếp từ cao xuống thấp.
          </div>
        </div>
        <div class="d-flex align-items-center gap-2">
          @if (Request::get('only_matched') === '1')
            <a href="{{ route('employer.findCandidates', array_merge(request()->except('only_matched', 'page'))) }}" class="btn btn-sm btn-light border">Hiện tất cả CV</a>
          @else
            <a href="{{ route('employer.findCandidates', array_merge(request()->except('page'), ['only_matched' => '1'])) }}" class="btn btn-sm text-white" style="background: #00b14f;">Chỉ hiện {{ $aiPoolSummary['matched_count'] }} CV phù hợp</a>
          @endif
          <a href="{{ route('employer.findCandidates') }}" class="btn btn-sm btn-outline-secondary">Tắt lọc AI</a>
        </div>
      </div>
    </div>
  @endif
</div>

@if ($resumes->isNotEmpty())
  <div class="row g-3">
    @foreach ($resumes as $cv)
      @php
        $candAvatar = !empty($cv->avatar)
          ? $cv->avatar
          : (!empty($cv->user && $cv->user->image)
              ? asset('assets/user/profile_picture/thumb/' . $cv->user->image)
              : asset('assets/user/images/avatar7.png'));

        $skillsList = [];
        if (is_array($cv->skills_data)) {
          foreach ($cv->skills_data as $sk) {
            $skName = is_array($sk) ? ($sk['name'] ?? '') : (is_string($sk) ? $sk : '');
            if (!empty(trim($skName))) $skillsList[] = trim($skName);
          }
        }
        $candDisplayName = $cv->fullname ?: ($cv->user->fullname ?? 'Ứng viên');
      @endphp
      <div class="col-md-6">
        <div class="tw-cand-card">
          <div>
            <div class="d-flex align-items-start gap-3 mb-2">
              <img src="{{ $candAvatar }}" alt="{{ $candDisplayName }}" class="rounded-circle border flex-shrink-0"
                style="width: 52px; height: 52px; object-fit: cover;">
              <div class="overflow-hidden flex-grow-1">
                <div class="d-flex align-items-center justify-content-between gap-2">
                  <h6 class="text-dark mb-0 text-truncate" style="font-size: 15px !important;" title="{{ $candDisplayName }}">
                    {{ $candDisplayName }}
                  </h6>
                  @if (isset($aiScoreMap[$cv->id]))
                    @php
                      $aiS = $aiScoreMap[$cv->id]['score'];
                      $aiBg = $aiS >= 75 ? '#ecfdf5' : ($aiS >= 55 ? '#e0f2fe' : '#f1f5f9');
                      $aiFg = $aiS >= 75 ? '#047857' : ($aiS >= 55 ? '#0369a1' : '#64748b');
                    @endphp
                    <span class="badge rounded-pill flex-shrink-0" style="background: {{ $aiBg }}; color: {{ $aiFg }}; font-size: 11.5px !important; font-weight: 700 !important; padding: 4px 10px;">
                      AI Match: {{ $aiS }}%
                    </span>
                  @else
                    <span class="badge rounded-pill flex-shrink-0" style="background: #ecfdf5; color: #047857; font-size: 11px !important; font-weight: 500 !important; padding: 4px 9px;">
                      Đang tìm việc
                    </span>
                  @endif
                </div>
                <div class="text-truncate mt-1" style="font-size: 13px; font-weight: 500; color: #00b14f;">
                  {{ $cv->candidate_title ?: ($cv->title ?: 'Ứng viên tiềm năng') }}
                </div>
                <div class="text-muted text-truncate mt-1" style="font-size: 12px;">
                  <i class="fa fa-map-marker me-1"></i>{{ $cv->address ?: ($cv->user->province ?? 'Việt Nam') }}
                </div>
              </div>
            </div>

            @if (!empty($cv->objective))
              <p class="text-muted mb-2" style="font-size: 12.5px; line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                {{ $cv->objective }}
              </p>
            @endif

            @if (!empty($skillsList))
              <div class="d-flex flex-wrap gap-1 mb-2">
                @foreach (array_slice($skillsList, 0, 5) as $skName)
                  <span class="tw-skill-chip">{{ $skName }}</span>
                @endforeach
              </div>
            @endif
          </div>

          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-3 border-top mt-2">
            <span class="text-muted" style="font-size: 12px !important;">
              Cập nhật {{ $cv->updated_at->diffForHumans() }}
            </span>
            <div class="d-flex align-items-center gap-2 ms-auto">
              <a href="{{ route('cv.preview', $cv->id) }}" target="_blank" class="btn btn-sm btn-light border">
                <i class="fa fa-eye"></i> <span>Xem CV</span>
              </a>
              @php $alreadyInvitedJob = $invitedMap[$cv->user_id] ?? null; @endphp
              <button type="button"
                class="btn btn-sm {{ $alreadyInvitedJob ? '' : 'text-white' }} btn-open-invite"
                style="{{ $alreadyInvitedJob ? 'background: #ecfdf5; color: #047857; border: 1px solid #6ee7b7;' : 'background: #00b14f; border-color: #00b14f;' }}"
                title="{{ $alreadyInvitedJob ? 'Đã mời vào: ' . $alreadyInvitedJob . ' (Bấm để mời thêm vị trí khác)' : 'Gửi lời mời ứng tuyển' }}"
                data-bs-toggle="modal"
                data-bs-target="#inviteCandidateModal"
                data-candidate-id="{{ $cv->user_id }}"
                data-resume-id="{{ $cv->id }}"
                data-candidate-name="{{ $candDisplayName }}">
                @if ($alreadyInvitedJob)
                  <i class="fa fa-check"></i> <span>Đã mời</span>
                @else
                  <i class="fa fa-paper-plane-o"></i> <span>Mời ứng tuyển</span>
                @endif
              </button>
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  <div class="mt-4 d-flex justify-content-center">
    {{ $resumes->links() }}
  </div>
@else
  <div class="tw-saas-card text-center py-5">
    <p class="text-muted mb-3">Không tìm thấy hồ sơ ứng viên nào khớp với bộ lọc hiện tại.</p>
    <a href="{{ route('employer.findCandidates') }}" class="btn btn-sm btn-outline-success">Xem toàn bộ Kho CV</a>
  </div>
@endif

{{-- Modal Gửi lời mời ứng tuyển --}}
<div class="modal fade" id="inviteCandidateModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
      <div class="modal-header border-bottom">
        <h5 class="modal-title text-dark">
          Mời ứng tuyển: <span id="inviteCandName" style="color: #00b14f;"></span>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        @if ($employerJobs->isNotEmpty())
          <input type="hidden" id="inviteCandidateId" value="">
          <input type="hidden" id="inviteResumeId" value="">
          <div class="mb-3">
            <label for="inviteJobId" class="form-label">Chọn vị trí đang tuyển của công ty bạn <span class="text-danger">*</span></label>
            <select id="inviteJobId" class="form-select">
              @foreach ($employerJobs as $eJob)
                <option value="{{ $eJob->id }}" {{ (!empty($selectedAiJob) && $selectedAiJob->id === $eJob->id) ? 'selected' : '' }}>{{ strip_tags($eJob->title) }} ({{ $eJob->salary ?: 'Thỏa thuận' }})</option>
              @endforeach
            </select>
          </div>
          <div class="mb-2">
            <label for="inviteNote" class="form-label">Lời nhắn từ phòng Nhân sự (Tùy chọn)</label>
            <textarea id="inviteNote" rows="3" class="form-control"
              placeholder="VD: Chào bạn, chúng tôi đánh giá cao kinh nghiệm trong CV của bạn và trân trọng mời bạn ứng tuyển..."></textarea>
          </div>
          <small class="text-muted d-block">
            Hệ thống sẽ gửi đồng thời Thông báo và Tin nhắn trực tiếp kèm đường dẫn công việc tới ứng viên.
          </small>
        @else
          <div class="text-center py-3">
            <p class="text-muted mb-3">Công ty bạn hiện chưa có chiến dịch tin đăng nào đang hiển thị (đã duyệt) để gửi lời mời ứng tuyển.</p>
            <a href="{{ route('account.createJob') }}" class="btn text-white" style="background: #00b14f;">
              <i class="fa fa-plus"></i> <span>Đăng tin tuyển dụng ngay</span>
            </a>
          </div>
        @endif
      </div>
      @if ($employerJobs->isNotEmpty())
        <div class="modal-footer border-top">
          <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Hủy</button>
          <button type="button" id="btnSendInvite" class="btn text-white" style="background: #00b14f;" onclick="sendCandidateInvite()">
            <i class="fa fa-paper-plane"></i> <span>Gửi lời mời ngay</span>
          </button>
        </div>
      @endif
    </div>
  </div>
</div>
@endsection

@section('customJs')
<script>
  var activeInviteTriggerBtn = null;

  $(document).on('click', '.btn-open-invite', function() {
    activeInviteTriggerBtn = this;
    var candidateId = $(this).attr('data-candidate-id') || '';
    var resumeId = $(this).attr('data-resume-id') || '';
    var candidateName = $(this).attr('data-candidate-name') || 'Ứng viên';
    $('#inviteCandidateId').val(candidateId);
    $('#inviteResumeId').val(resumeId);
    $('#inviteCandName').text(candidateName);
  });

  function sendCandidateInvite() {
    var btn = document.getElementById('btnSendInvite');
    var candId = $('#inviteCandidateId').val();
    var resumeId = $('#inviteResumeId').val();
    var jobId = $('#inviteJobId').val();
    var note = $('#inviteNote').val();

    if (!candId || !jobId) {
      toastr.warning('Vui lòng chọn vị trí tuyển dụng hợp lệ.');
      return;
    }

    btn.disabled = true;
    btn.innerHTML = '<span>Đang gửi...</span>';

    $.ajax({
      url: '{{ route('employer.inviteCandidate') }}',
      type: 'POST',
      dataType: 'json',
      data: {
        _token: '{{ csrf_token() }}',
        candidate_id: candId,
        resume_id: resumeId,
        job_id: jobId,
        note: note
      },
      success: function(res) {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa fa-paper-plane"></i> <span>Gửi lời mời ngay</span>';
        if (res.status) {
          toastr.success(res.message || 'Đã gửi lời mời ứng tuyển thành công!');
          var modalEl = document.getElementById('inviteCandidateModal');
          if (window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(modalEl).hide();
          } else {
            $('#inviteCandidateModal').modal('hide');
          }
          $('#inviteNote').val('');
          if (activeInviteTriggerBtn) {
            activeInviteTriggerBtn.classList.remove('text-white');
            activeInviteTriggerBtn.style.background = '#ecfdf5';
            activeInviteTriggerBtn.style.color = '#047857';
            activeInviteTriggerBtn.style.borderColor = '#6ee7b7';
            activeInviteTriggerBtn.innerHTML = '<i class="fa fa-check"></i> <span>Đã mời</span>';
          }
          var cntEl = document.getElementById('tabInvitedCount');
          if (cntEl) cntEl.textContent = (parseInt(cntEl.textContent, 10) || 0) + 1;
        } else {
          toastr.error(res.message || 'Không thể gửi lời mời.');
        }
      },
      error: function(xhr) {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa fa-paper-plane"></i> <span>Gửi lời mời ngay</span>';
        var errMsg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Có lỗi xảy ra, vui lòng thử lại.';
        toastr.error(errMsg);
      }
    });
  }
</script>
@endsection
