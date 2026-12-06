@extends('front.layouts.app')

@section('main')
<style>
  .modal {
    z-index: 2100 !important;
  }
  .modal-backdrop {
    z-index: 2050 !important;
  }
  .tw-interview-modal-dialog {
    max-width: 500px;
    margin: 85px auto 30px !important;
  }
  #candAppliedCard {
    font-family: 'Lexend', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important;
  }
  #candAppliedCard .cand-search-input {
    font-size: 13px !important;
    height: 36px !important;
    padding: 0 12px !important;
    border-radius: 8px !important;
  }
  #candAppliedCard .cand-search-btn {
    font-size: 13px !important;
    font-weight: 600 !important;
    height: 36px !important;
    padding: 0 18px !important;
    border-radius: 8px !important;
    line-height: 1 !important;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }
  #candAppliedCard table th {
    font-size: 12px !important;
    font-weight: 600 !important;
    white-space: nowrap;
    padding: 10px 10px !important;
  }
  #candAppliedCard table td {
    font-size: 13px !important;
    padding: 12px 10px !important;
    vertical-align: middle;
  }
  #candAppliedCard .cand-opt-btn {
    font-size: 12.5px !important;
    font-weight: 600 !important;
    height: 30px !important;
    padding: 0 11px !important;
    border-radius: 7px !important;
    line-height: 1 !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 4px;
    white-space: nowrap;
  }
  #candAppliedCard .dropdown-menu {
    min-width: 155px;
    padding: 5px 0 !important;
    border-radius: 10px !important;
    z-index: 1060 !important;
  }
  #candAppliedCard .dropdown-menu .dropdown-item,
  #candAppliedCard .dropdown-menu button.dropdown-item,
  #candAppliedCard .dropdown-menu a.dropdown-item {
    font-family: inherit !important;
    font-size: 13px !important;
    font-weight: 500 !important;
    line-height: 1.4 !important;
    padding: 7px 14px !important;
    margin: 0 !important;
    width: 100%;
    text-align: left;
  }
  #candAppliedCard .dropdown-divider {
    margin: 4px 0 !important;
  }
  @media (min-width: 992px) {
    #candAppliedCard .cand-table-wrap {
      overflow: visible !important;
    }
  }
</style>
  <section class="tw-section tw-section-alt" style="padding-top: var(--sp-6);">
    <div class="container">
      
      <!-- Breadcrumb -->
      <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb mb-0" style="font-size: var(--text-sm);">
          <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Trang chủ</a></li>
          <li class="breadcrumb-item active text-dark fw-medium" aria-current="page">Công việc đã ứng tuyển</li>
        </ol>
      </nav>

      <div class="row g-4">
        <div class="col-lg-3">
          @include('front.account.sidebar')
        </div>

        <div class="col-lg-9">
          <div class="tw-content-card" id="candAppliedCard">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3 pb-3 border-bottom">
              <div>
                <h5 class="fw-bold text-dark mb-1" style="font-size: 16.5px !important; padding: 0 !important;">Hồ sơ đã ứng tuyển</h5>
                <p class="text-muted mb-0" style="font-size: 12.5px !important;">
                  Theo dõi trạng thái duyệt hồ sơ của các công việc bạn đã nộp đơn.
                </p>
              </div>

              <div>
                <form action="" name="searchForm" id="searchForm" class="d-flex gap-2">
                  <input value="{{ Request::get('keyword') }}" type="text" name="keyword" id="keyword" placeholder="Tìm theo tiêu đề..."
                    class="tw-input cand-search-input" style="min-width: 210px;">
                  <button type="submit" class="tw-btn tw-btn-primary cand-search-btn">Tìm</button>
                </form>
              </div>
            </div>

            <div class="table-responsive cand-table-wrap">
              <table class="table align-middle mb-0">
                <thead class="table-light">
                  <tr>
                    <th scope="col" style="min-width: 180px;">Vị trí ứng tuyển</th>
                    <th scope="col">Ngày nộp</th>
                    <th scope="col">Tổng hồ sơ</th>
                    <th scope="col" style="min-width: 280px;">Tiến trình ứng tuyển</th>
                    <th scope="col" class="text-end">Thao tác</th>
                  </tr>
                </thead>
                <tbody>
                  @if ($jobApplications->isNotEmpty())
                    @foreach ($jobApplications as $jobApplication)
                      <form id="remove-jobApplication-form-{{ $jobApplication->id }}" action="{{ route('account.removeJobs') }}" method="POST" style="display: none;">
                        @csrf
                        <input type="hidden" name="id" value="{{ $jobApplication->id }}">
                      </form>
                      <tr>
                        <td>
                          <a href="{{ route('jobDetail', $jobApplication->job_id) }}" class="fw-bold text-dark text-decoration-none d-block">
                            {{ Str::words(strip_tags($jobApplication->job->title), 6) }}
                          </a>
                          <small class="text-muted">{{ $jobApplication->job->jobType->name }} · {{ $jobApplication->job->province ?? 'Toàn quốc' }}</small>
                          @if (!empty($jobApplication->ai_match_score))
                            <div class="mt-1">
                              <span class="badge" style="background: rgba(0, 177, 79, 0.1); color: #00873c; border: 1px solid rgba(0, 177, 79, 0.25); font-size: 11px; font-weight: 600;">
                                ✨ AI Match: {{ $jobApplication->ai_match_score }}%
                              </span>
                            </div>
                          @endif
                        </td>
                        <td class="text-nowrap">{{ \Carbon\Carbon::parse($jobApplication->applied_date)->format('d/m/Y') }}</td>
                        <td class="text-nowrap">{{ $jobApplication->job->applications->count() }} người</td>
                        <td>
                          <!-- Visual Stepper Pipeline -->
                          <div class="tw-pipeline-stepper">
                            <!-- Step 1: Đã nộp -->
                            <div class="tw-pipeline-step is-active">
                              <div class="tw-pipeline-dot" title="Hồ sơ đã gửi thành công"><i class="fa fa-check"></i></div>
                              <div class="tw-pipeline-title">Đã nộp</div>
                              <div class="tw-pipeline-sub">{{ \Carbon\Carbon::parse($jobApplication->applied_date)->format('d/m') }}</div>
                            </div>

                            <!-- Step 2: NTD đã xem -->
                            @php
                              $isViewed = !empty($jobApplication->viewed_at) || $jobApplication->status >= 1;
                            @endphp
                            <div class="tw-pipeline-step {{ $isViewed ? 'is-active' : '' }}">
                              <div class="tw-pipeline-dot" title="{{ $isViewed ? 'Nhà tuyển dụng đã mở xem CV' : 'Đang chờ NTD mở xem' }}">
                                @if ($isViewed)
                                  <i class="fa fa-eye"></i>
                                @else
                                  2
                                @endif
                              </div>
                              <div class="tw-pipeline-title">NTD đã xem</div>
                              <div class="tw-pipeline-sub">
                                @if (!empty($jobApplication->viewed_at))
                                  {{ \Carbon\Carbon::parse($jobApplication->viewed_at)->format('d/m') }}
                                @elseif ($jobApplication->status >= 1)
                                  Đã xem
                                @else
                                  Chờ xem
                                @endif
                              </div>
                            </div>

                            <!-- Step 3: Phỏng vấn (Hỗ trợ nhiều vòng V1, V2, V3...) -->
                            @php
                              $roundsList = $jobApplication->interviews ?? collect();
                              $isInterview = ($jobApplication->status == 2);
                              $passedInterview = ($jobApplication->status == 3);
                              $hasAnyInterview = $roundsList->isNotEmpty() || $isInterview;
                            @endphp
                            <div class="tw-pipeline-step {{ $isInterview ? 'is-active is-interview' : ($passedInterview ? 'is-active' : '') }}">
                              <div class="tw-pipeline-dot" title="{{ $isInterview ? $jobApplication->current_round_name : '' }}">
                                @if ($isInterview)
                                  <i class="fa fa-calendar-check"></i>
                                @elseif ($passedInterview)
                                  <i class="fa fa-check"></i>
                                @else
                                  3
                                @endif
                              </div>
                              <div class="tw-pipeline-title">
                                @if ($isInterview)
                                  PV Vòng {{ $jobApplication->current_round_number }}
                                @elseif ($passedInterview && $roundsList->count() > 0)
                                  Qua {{ $roundsList->count() }} vòng
                                @else
                                  Phỏng vấn
                                @endif
                              </div>
                              <div class="tw-pipeline-sub">
                                @if ($isInterview && !empty($jobApplication->interview_date))
                                  {{ \Carbon\Carbon::parse($jobApplication->interview_date)->format('d/m') }}
                                @elseif ($isInterview)
                                  Có lịch
                                @elseif ($passedInterview)
                                  Đã qua
                                @else
                                  Chờ lịch
                                @endif
                              </div>
                            </div>

                            <!-- Step 4: Kết quả -->
                            @php
                              $isHired = ($jobApplication->status == 3);
                              $isRejected = ($jobApplication->status == 4);
                            @endphp
                            <div class="tw-pipeline-step {{ $isHired ? 'is-active is-passed' : ($isRejected ? 'is-active is-failed' : '') }}">
                              <div class="tw-pipeline-dot" title="Kết quả tuyển dụng">
                                @if ($isHired)
                                  <i class="fa fa-check"></i>
                                @elseif ($isRejected)
                                  <i class="fa fa-times"></i>
                                @else
                                  4
                                @endif
                              </div>
                              <div class="tw-pipeline-title">
                                @if ($isHired)
                                  <span class="text-success fw-bold">Trúng tuyển</span>
                                @elseif ($isRejected)
                                  <span class="text-danger">Từ chối</span>
                                @else
                                  Kết quả
                                @endif
                              </div>
                              <div class="tw-pipeline-sub">
                                @if ($isHired)
                                  Chúc mừng!
                                @elseif ($isRejected)
                                  Chưa phù hợp
                                @else
                                  Đang xét
                                @endif
                              </div>
                            </div>
                          </div>

                          @if ($hasAnyInterview || $jobApplication->status == 3)
                            <div class="mt-3 d-flex flex-wrap align-items-center gap-2" style="gap: 8px;">
                              @foreach ($roundsList as $rd)
                                @php
                                  $rdBg = $rd->result === 'passed' ? '#dcfce7' : ($rd->result === 'failed' ? '#fee2e2' : '#e0f2fe');
                                  $rdColor = $rd->result === 'passed' ? '#15803d' : ($rd->result === 'failed' ? '#b91c1c' : '#0369a1');
                                  $rdText = $rd->result === 'passed' ? 'Đỗ ✓' : ($rd->result === 'failed' ? 'Chưa đạt' : 'Đang hẹn');
                                @endphp
                                <span class="badge rounded-pill" style="background: {{ $rdBg }}; color: {{ $rdColor }}; font-size: 10.5px;">
                                  V{{ $rd->round_number }}: {{ $rdText }}
                                </span>
                              @endforeach

                              @if ($jobApplication->status == 3)
                                <button type="button" class="btn btn-sm text-white rounded-pill px-3 py-1 shadow-xs d-inline-flex align-items-center gap-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#offerDetailModal{{ $jobApplication->id }}"
                                        style="font-size: 11px; font-weight: 600; background: #00b14f; border-color: #00b14f;">
                                  <i class="fa fa-briefcase"></i> Xem Thư mời nhận việc (Offer)
                                </button>
                                @if ($jobApplication->offer_response === 'accepted')
                                  <span class="badge rounded-pill" style="background:#dcfce7; color:#15803d; font-size:10.5px;">
                                    <i class="fa fa-check-circle me-1"></i>Đã xác nhận đi làm
                                  </span>
                                @elseif ($jobApplication->offer_response === 'declined')
                                  <span class="badge rounded-pill" style="background:#fef3c7; color:#b45309; font-size:10.5px;">
                                    Đã từ chối Offer
                                  </span>
                                @endif
                              @endif

                              @if ($hasAnyInterview)
                                <button type="button" class="btn btn-sm btn-outline-info rounded-pill px-3 py-1 shadow-xs d-inline-flex align-items-center gap-1"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#interviewDetailModal{{ $jobApplication->id }}" 
                                        style="font-size: 11px; font-weight: 600; background: #f0f9ff; border-color: #bae6fd; color: #0284c7;">
                                  <i class="fa fa-calendar text-primary"></i>
                                  {{ $isInterview ? ('Xem lịch Vòng ' . $jobApplication->current_round_number) : 'Xem lịch sử các vòng PV' }}
                                </button>
                              @endif
                            </div>
                          @endif
                        </td>                                                                                               
                        <td class="text-end">
                          <div class="dropdown d-inline-block">
                            <button class="tw-btn tw-btn-outline cand-opt-btn" data-bs-toggle="dropdown">
                              Tuỳ chọn ▾
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border">
                              <li>
                                <a class="dropdown-item" href="{{ route('jobDetail', $jobApplication->job_id) }}">
                                  Xem lại tin
                                </a>
                              </li>
                              @if ($jobApplication->status == 2)
                                <li>
                                  <a class="dropdown-item text-primary" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#interviewDetailModal{{ $jobApplication->id }}">
                                    <i class="fa fa-calendar-check-o me-1"></i> Xem lịch phỏng vấn
                                  </a>
                                </li>
                              @endif
                              @if ($jobApplication->status == 3)
                                <li>
                                  <a class="dropdown-item text-success fw-semibold" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#offerDetailModal{{ $jobApplication->id }}">
                                    <i class="fa fa-briefcase me-1"></i> Xem Thư mời nhận việc
                                  </a>
                                </li>
                              @endif
                              <li><hr class="dropdown-divider"></li>
                              <li>
                                <button type="button" class="dropdown-item text-danger" onclick="confirmation({{ $jobApplication->id }})">
                                  Hủy ứng tuyển
                                </button>
                              </li>
                            </ul>
                          </div>
                        </td>
                      </tr>
                    @endforeach
                  @else
                    <tr>
                      <td colspan="5" class="text-center py-4 text-muted">
                        Bạn chưa nộp hồ sơ vào công việc nào.
                      </td>
                    </tr>
                  @endif
                </tbody>
              </table>
            </div>

            {{-- Modals for Interview Details (Hỗ trợ nhiều vòng V1, V2, V3...) --}}
            @if ($jobApplications->isNotEmpty())
              @foreach ($jobApplications as $jobApplication)
                @php
                  $modalRounds = $jobApplication->interviews ?? collect();
                  $showIvModal = $jobApplication->status == 2 || $modalRounds->isNotEmpty();
                @endphp
                @if ($showIvModal)
                  <div class="modal fade" id="interviewDetailModal{{ $jobApplication->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog tw-interview-modal-dialog modal-dialog-scrollable">
                      <div class="modal-content border-0 shadow-lg" style="border-radius: 14px; overflow: hidden;">
                        <div class="modal-header text-white" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); padding: 12px 18px;">
                          <h5 class="modal-title fs-6 fw-bold text-white mb-0">
                            {{ $jobApplication->current_round_name }}
                          </h5>
                          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-3 p-md-4">
                          <div class="text-center pb-2.5 border-bottom mb-3">
                            <h6 class="fw-bold text-dark mb-1" style="font-size: 15px;">{{ strip_tags($jobApplication->job->title) }}</h6>
                            <span class="text-muted" style="font-size: 12px;">{{ $jobApplication->job->company_name ?? 'TopWork' }}</span>
                          </div>

                          <div class="d-flex flex-column gap-3" style="font-size: 13px;">
                            {{-- Tiến trình các vòng phỏng vấn (nếu có nhiều vòng hoặc đã có kết quả) --}}
                            @if ($modalRounds->isNotEmpty())
                              <div class="p-3 rounded-3 border" style="background: #f8fafc;">
                                <div class="fw-bold text-dark mb-2" style="font-size: 12.5px;">
                                  <i class="fa fa-list-ol text-primary me-1"></i> Tiến trình các vòng phỏng vấn ({{ $modalRounds->count() }} vòng):
                                </div>
                                <div class="d-flex flex-column gap-2">
                                  @foreach ($modalRounds as $mRd)
                                    @php
                                      $mBg = $mRd->result === 'passed' ? '#dcfce7' : ($mRd->result === 'failed' ? '#fee2e2' : '#e0f2fe');
                                      $mColor = $mRd->result === 'passed' ? '#15803d' : ($mRd->result === 'failed' ? '#b91c1c' : '#0369a1');
                                      $mLabel = $mRd->result === 'passed' ? 'Đã đỗ ✓' : ($mRd->result === 'failed' ? 'Chưa đạt' : 'Đang hẹn lịch');
                                    @endphp
                                    <div class="p-2 rounded-2 bg-white border">
                                      <div class="d-flex justify-content-between align-items-center gap-2">
                                        <strong class="text-dark" style="font-size: 12.5px;">{{ $mRd->round_name }}</strong>
                                        <span class="badge rounded-pill" style="background: {{ $mBg }}; color: {{ $mColor }}; font-size: 10.5px;">{{ $mLabel }}</span>
                                      </div>
                                      @if ($mRd->interview_date)
                                        <div class="text-muted mt-0.5" style="font-size: 11.5px;">
                                          <i class="fa fa-clock-o me-1"></i>{{ \Carbon\Carbon::parse($mRd->interview_date)->format('H:i - d/m/Y') }}
                                        </div>
                                      @endif
                                      @if (!empty($mRd->evaluation_notes))
                                        <div class="mt-1 p-1.5 rounded bg-light text-secondary" style="font-size: 11.5px;">
                                          <strong>Nhận xét:</strong> {{ $mRd->evaluation_notes }}
                                        </div>
                                      @endif
                                    </div>
                                  @endforeach
                                </div>
                              </div>
                            @endif

                            <!-- Thời gian vòng hiện tại -->
                            <div class="p-3 rounded-3" style="background: #f0f9ff; border: 1px solid #bae6fd;">
                              <div class="text-secondary fw-medium mb-1" style="font-size: 12px;">Thời gian ({{ $jobApplication->current_round_name }}):</div>
                              <div class="text-primary fw-bold" style="font-size: 14.5px;">
                                @if (!empty($jobApplication->interview_date))
                                  {{ \Carbon\Carbon::parse($jobApplication->interview_date)->format('H:i - d/m/Y') }}
                                  <span class="text-muted fw-normal" style="font-size: 11.5px;">({{ \Carbon\Carbon::parse($jobApplication->interview_date)->diffForHumans() }})</span>
                                @else
                                  Đang cập nhật thời gian
                                @endif
                              </div>
                            </div>

                            <!-- Hình thức & Địa điểm -->
                            <div class="p-3 rounded-3 bg-light border">
                              <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="text-secondary fw-medium" style="font-size: 12px;">Hình thức:</span>
                                @if ($jobApplication->interview_type == 'online')
                                  <span class="badge rounded-pill fw-semibold px-2.5 py-1" style="background: #0284c7; color: #ffffff !important; font-size: 11px;">
                                    Online (Trực tuyến)
                                  </span>
                                @else
                                  <span class="badge rounded-pill fw-semibold px-2.5 py-1" style="background: #475569; color: #ffffff !important; font-size: 11px;">
                                    Trực tiếp tại văn phòng
                                  </span>
                                @endif
                              </div>
                              <div>
                                @if ($jobApplication->interview_type == 'online')
                                  <div class="text-muted mb-1.5" style="font-size: 11.5px;">Đường dẫn phòng họp:</div>
                                  @if (!empty($jobApplication->interview_location) && Str::startsWith($jobApplication->interview_location, 'http'))
                                    <a href="{{ $jobApplication->interview_location }}" target="_blank" class="btn btn-sm text-white fw-semibold px-3 py-1.5 rounded-pill shadow-xs" style="background: #00b14f; border-color: #00b14f; font-size: 12px;">
                                      Vào phòng họp (Google Meet / Zoom) &rarr;
                                    </a>
                                  @else
                                    <div class="fw-medium text-dark" style="font-size: 12.5px;">{{ $jobApplication->interview_location ?? 'Sẽ gửi qua email/tin nhắn' }}</div>
                                  @endif
                                @else
                                  <div class="text-muted mb-1" style="font-size: 11.5px;">Địa điểm:</div>
                                  <div class="fw-medium text-dark" style="font-size: 12.5px;">{{ $jobApplication->interview_location ?? 'Đang cập nhật địa chỉ' }}</div>
                                @endif
                              </div>
                            </div>

                            <!-- Người liên hệ -->
                            @if (!empty($jobApplication->interview_contact))
                              <div class="p-3 rounded-3 bg-light border">
                                <div class="text-secondary fw-medium mb-1" style="font-size: 12px;">Người liên hệ / HR:</div>
                                <div class="fw-semibold text-dark" style="font-size: 13px;">{{ $jobApplication->interview_contact }}</div>
                              </div>
                            @endif

                            <!-- Lưu ý / Ghi chú -->
                            @if (!empty($jobApplication->interview_notes))
                              <div class="p-3 rounded-3 border" style="background: #fffbeb; border-color: #fde68a !important;">
                                <div class="fw-bold text-dark mb-1" style="font-size: 12px;">Ghi chú từ Nhà tuyển dụng:</div>
                                <div class="text-secondary" style="font-size: 12px; white-space: pre-line;">{{ $jobApplication->interview_notes }}</div>
                              </div>
                            @endif

                            <!-- Phản hồi 2 chiều từ Ứng viên (chỉ hiện khi đang chờ phỏng vấn status == 2) -->
                            @if ($jobApplication->status == 2)
                              @php
                                $candResp = $jobApplication->candidate_response ?? 'pending';
                              @endphp
                              <div class="p-3 rounded-3 border" style="background: #f8fafc; border-color: #cbd5e1 !important;">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                  <span class="fw-bold text-dark" style="font-size: 12.5px;">Phản hồi lịch hẹn Vòng {{ $jobApplication->current_round_number }}:</span>
                                  @if ($candResp === 'confirmed')
                                    <span class="badge rounded-pill" style="background:#dcfce7; color:#15803d; font-size:11px;">
                                      <i class="fa fa-check-circle me-1"></i>Đã xác nhận tham gia
                                    </span>
                                  @elseif ($candResp === 'reschedule_requested')
                                    <span class="badge rounded-pill" style="background:#fef3c7; color:#b45309; font-size:11px;">
                                      <i class="fa fa-clock-o me-1"></i>Đã gửi yêu cầu đổi lịch
                                    </span>
                                  @else
                                    <span class="badge rounded-pill" style="background:#e2e8f0; color:#475569; font-size:11px;">
                                      Chưa phản hồi
                                    </span>
                                  @endif
                                </div>

                                @if ($candResp === 'reschedule_requested' && !empty($jobApplication->candidate_response_note))
                                  <div class="mb-2 p-2 rounded bg-white border" style="font-size:12px; color:#334155;">
                                    <strong>Đề xuất của bạn:</strong> {{ $jobApplication->candidate_response_note }}
                                  </div>
                                @endif

                                <div class="d-flex flex-wrap gap-2">
                                  <form action="{{ route('account.interviews.respond', $jobApplication->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="interview_id" value="{{ $jobApplication->interview?->id }}">
                                    <input type="hidden" name="response" value="confirmed">
                                    <button type="submit" class="btn btn-sm text-white fw-semibold rounded-pill px-3" style="background:#00b14f; font-size:12px;">
                                      <i class="fa fa-check me-1"></i> {{ $candResp === 'confirmed' ? 'Đã xác nhận tham gia' : 'Xác nhận tham gia' }}
                                    </button>
                                  </form>

                                  <button type="button" class="btn btn-sm btn-outline-warning text-dark fw-semibold rounded-pill px-3" style="font-size:12px;"
                                    onclick="var b=document.getElementById('rescheduleBox{{ $jobApplication->id }}'); b.classList.toggle('d-none');">
                                    <i class="fa fa-calendar-times-o me-1"></i> Xin đổi lịch
                                  </button>
                                </div>

                                <form id="rescheduleBox{{ $jobApplication->id }}" action="{{ route('account.interviews.respond', $jobApplication->id) }}" method="POST" class="mt-2 d-none">
                                  @csrf
                                  <input type="hidden" name="interview_id" value="{{ $jobApplication->interview?->id }}">
                                  <input type="hidden" name="response" value="reschedule_requested">
                                  <textarea name="note" rows="2" class="form-control mb-2" style="font-size:12px;" required
                                    placeholder="VD: Em bận lịch thi buổi sáng, xin phép HR dời sang 14h30 chiều thứ 5 ạ...">{{ $jobApplication->candidate_response_note }}</textarea>
                                  <button type="submit" class="btn btn-sm btn-warning fw-semibold rounded-pill px-3" style="font-size:12px;">
                                    Gửi yêu cầu đổi lịch tới HR
                                  </button>
                                </form>
                              </div>
                            @endif
                          </div>
                        </div>
                        <div class="modal-footer bg-light d-flex justify-content-between p-2.5">
                          @php
                            $startTime = !empty($jobApplication->interview_date) ? \Carbon\Carbon::parse($jobApplication->interview_date)->format('Ymd\THis') : '';
                            $endTime = !empty($jobApplication->interview_date) ? \Carbon\Carbon::parse($jobApplication->interview_date)->addHour()->format('Ymd\THis') : '';
                            $calTitle = rawurlencode($jobApplication->current_round_name . ': ' . strip_tags($jobApplication->job->title) . ' - ' . ($jobApplication->job->company_name ?? 'TopWork'));
                            $calDetails = rawurlencode("Vòng: " . $jobApplication->current_round_name . "\nVị trí: " . strip_tags($jobApplication->job->title) . "\nLiên hệ: " . ($jobApplication->interview_contact ?? '') . "\nGhi chú: " . ($jobApplication->interview_notes ?? ''));
                            $calLocation = rawurlencode($jobApplication->interview_location ?? '');
                            $googleCalendarUrl = "https://calendar.google.com/calendar/render?action=TEMPLATE&text={$calTitle}&dates={$startTime}/{$endTime}&details={$calDetails}&location={$calLocation}";
                          @endphp
                          <a href="{{ $googleCalendarUrl }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1.5" style="font-size: 12px;">
                            Thêm vào Google Calendar
                          </a>
                          <button type="button" class="btn btn-sm btn-secondary rounded-pill px-3 py-1.5" data-bs-dismiss="modal" style="font-size: 12px;">Đóng</button>
                        </div>
                      </div>
                    </div>
                  </div>
                @endif

                {{-- Modal Thư mời nhận việc chính thức (Offer Letter) khi status == 3 --}}
                @if ($jobApplication->status == 3)
                  <div class="modal fade" id="offerDetailModal{{ $jobApplication->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog tw-interview-modal-dialog modal-dialog-scrollable">
                      <div class="modal-content border-0 shadow-lg" style="border-radius: 14px; overflow: hidden;">
                        <div class="modal-header text-white" style="background: linear-gradient(135deg, #0f172a 0%, #059669 100%); padding: 14px 18px;">
                          <h5 class="modal-title fs-6 fw-bold text-white mb-0">
                            <i class="fa fa-trophy me-1"></i> Thư mời nhận việc chính thức (Offer Letter)
                          </h5>
                          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-3 p-md-4" style="font-size: 13px;">
                          <div class="text-center pb-2.5 border-bottom mb-3">
                            <h6 class="fw-bold text-dark mb-1" style="font-size: 15.5px;">{{ strip_tags($jobApplication->job->title) }}</h6>
                            <span class="text-muted" style="font-size: 12px;">{{ $jobApplication->job->company_name ?? 'TopWork' }}</span>
                          </div>

                          <div class="d-flex flex-column gap-3">
                            <div class="p-3 rounded-3" style="background: #ecfdf5; border: 1px solid #a7f3d0;">
                              <div class="text-secondary fw-medium mb-1" style="font-size: 12px;">Ngày & Giờ hẹn đi làm chính thức:</div>
                              <div class="text-success fw-bold" style="font-size: 15px;">
                                @if (!empty($jobApplication->offer_start_date))
                                  <i class="fa fa-calendar-check-o me-1"></i>
                                  {{ \Carbon\Carbon::parse($jobApplication->offer_start_date)->format('H:i - d/m/Y') }}
                                @else
                                  Nhà tuyển dụng sẽ liên hệ chốt ngày nhận việc
                                @endif
                              </div>
                            </div>

                            <div class="p-3 rounded-3 bg-light border">
                              <div class="text-secondary fw-medium mb-1" style="font-size: 12px;">Mức lương & Đãi ngộ chính thức:</div>
                              <div class="fw-bold text-dark" style="font-size: 14px;">
                                {{ $jobApplication->offer_salary ?: ($jobApplication->job->salary ?: 'Theo thỏa thuận khi phỏng vấn') }}
                              </div>
                              @if (!empty($jobApplication->offer_probation))
                                <div class="text-muted mt-1" style="font-size: 12px;">
                                  <strong>Thử việc:</strong> {{ $jobApplication->offer_probation }}
                                </div>
                              @endif
                            </div>

                            @if (!empty($jobApplication->offer_location))
                              <div class="p-3 rounded-3 bg-light border">
                                <div class="text-secondary fw-medium mb-1" style="font-size: 12px;">Địa điểm nhận việc / làm việc:</div>
                                <div class="fw-semibold text-dark">{{ $jobApplication->offer_location }}</div>
                              </div>
                            @endif

                            @if (!empty($jobApplication->offer_contact))
                              <div class="p-3 rounded-3 bg-light border">
                                <div class="text-secondary fw-medium mb-1" style="font-size: 12px;">Người tiếp đón (HR / Onboarding):</div>
                                <div class="fw-semibold text-dark">{{ $jobApplication->offer_contact }}</div>
                              </div>
                            @endif

                            @if (!empty($jobApplication->offer_notes))
                              <div class="p-3 rounded-3 border" style="background: #fffbeb; border-color: #fde68a !important;">
                                <div class="fw-bold text-dark mb-1" style="font-size: 12px;">Hồ sơ mang theo & Lưu ý ngày đầu đi làm:</div>
                                <div class="text-secondary" style="font-size: 12px; white-space: pre-line;">{{ $jobApplication->offer_notes }}</div>
                              </div>
                            @endif

                            {{-- Phản hồi Offer 2 chiều --}}
                            @php $offerResp = $jobApplication->offer_response ?? 'pending'; @endphp
                            <div class="p-3 rounded-3 border" style="background: #f8fafc; border-color: #cbd5e1 !important;">
                              <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="fw-bold text-dark" style="font-size: 12.5px;">Phản hồi Thư mời nhận việc:</span>
                                @if ($offerResp === 'accepted')
                                  <span class="badge rounded-pill" style="background:#dcfce7; color:#15803d; font-size:11px;">
                                    <i class="fa fa-check-circle me-1"></i>Đã xác nhận nhận việc
                                  </span>
                                @elseif ($offerResp === 'declined')
                                  <span class="badge rounded-pill" style="background:#fef3c7; color:#b45309; font-size:11px;">
                                    <i class="fa fa-times-circle me-1"></i>Đã từ chối Offer
                                  </span>
                                @else
                                  <span class="badge rounded-pill" style="background:#e2e8f0; color:#475569; font-size:11px;">
                                    Chờ bạn xác nhận
                                  </span>
                                @endif
                              </div>

                              @if (!empty($jobApplication->offer_response_note))
                                <div class="mb-2 p-2 rounded bg-white border" style="font-size:12px; color:#334155;">
                                  <strong>Phản hồi của bạn:</strong> {{ $jobApplication->offer_response_note }}
                                </div>
                              @endif

                              <div class="d-flex flex-wrap gap-2">
                                <form action="{{ route('account.offers.respond', $jobApplication->id) }}" method="POST" class="d-inline">
                                  @csrf
                                  <input type="hidden" name="response" value="accepted">
                                  <button type="submit" class="btn btn-sm text-white fw-semibold rounded-pill px-3" style="background:#00b14f; font-size:12px;">
                                    <i class="fa fa-check me-1"></i> {{ $offerResp === 'accepted' ? 'Đã xác nhận đi làm' : 'Xác nhận nhận việc' }}
                                  </button>
                                </form>

                                <button type="button" class="btn btn-sm btn-outline-danger fw-semibold rounded-pill px-3" style="font-size:12px;"
                                  onclick="var ob=document.getElementById('declineOfferBox{{ $jobApplication->id }}'); ob.classList.toggle('d-none');">
                                  <i class="fa fa-times me-1"></i> Từ chối Offer
                                </button>
                              </div>

                              <form id="declineOfferBox{{ $jobApplication->id }}" action="{{ route('account.offers.respond', $jobApplication->id) }}" method="POST" class="mt-2 d-none">
                                @csrf
                                <input type="hidden" name="response" value="declined">
                                <textarea name="note" rows="2" class="form-control mb-2" style="font-size:12px;" required
                                  placeholder="Nhập lý do từ chối hoặc đề xuất thương lượng lại ngày bắt đầu / mức lương...">{{ $jobApplication->offer_response_note }}</textarea>
                                <button type="submit" class="btn btn-sm btn-danger fw-semibold rounded-pill px-3" style="font-size:12px;">
                                  Gửi phản hồi tới Nhà tuyển dụng
                                </button>
                              </form>
                            </div>
                          </div>
                        </div>
                        <div class="modal-footer bg-light d-flex justify-content-between p-2.5">
                          @if (!empty($jobApplication->offer_start_date))
                            @php
                              $oStart = \Carbon\Carbon::parse($jobApplication->offer_start_date)->format('Ymd\THis');
                              $oEnd = \Carbon\Carbon::parse($jobApplication->offer_start_date)->addHours(2)->format('Ymd\THis');
                              $oTitle = rawurlencode('Ngày đi làm chính thức: ' . strip_tags($jobApplication->job->title) . ' - ' . ($jobApplication->job->company_name ?? 'TopWork'));
                              $oDetails = rawurlencode("Mức lương: " . ($jobApplication->offer_salary ?? '') . "\nHR đón tiếp: " . ($jobApplication->offer_contact ?? '') . "\nLưu ý: " . ($jobApplication->offer_notes ?? ''));
                              $oLoc = rawurlencode($jobApplication->offer_location ?? '');
                              $oCalUrl = "https://calendar.google.com/calendar/render?action=TEMPLATE&text={$oTitle}&dates={$oStart}/{$oEnd}&details={$oDetails}&location={$oLoc}";
                            @endphp
                            <a href="{{ $oCalUrl }}" target="_blank" class="btn btn-sm btn-outline-success rounded-pill px-3 py-1.5" style="font-size: 12px;">
                              Thêm ngày đi làm vào Google Calendar
                            </a>
                          @else
                            <span></span>
                          @endif
                          <button type="button" class="btn btn-sm btn-secondary rounded-pill px-3 py-1.5" data-bs-dismiss="modal" style="font-size: 12px;">Đóng</button>
                        </div>
                      </div>
                    </div>
                  </div>
                @endif
              @endforeach
            @endif

            <div class="mt-4 d-flex justify-content-center">
              {{ $jobApplications->links() }}
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection

@section('customJs')
  <script type="text/javascript">
    $("#searchForm").submit(function(e) {
      e.preventDefault();
      var url = '{{ route('account.myJobApplication') }}?';
      var keyword = $("#keyword").val();
      if (keyword != "") {
        url += '&keyword=' + encodeURIComponent(keyword);
      }
      window.location.href = url;
    });

    function confirmation(jobApplicationId) {
      Swal.fire({
        title: 'Bạn có chắc chắn?',
        text: 'Đơn ứng tuyển của bạn sẽ bị hủy bỏ.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#00b14f',
        cancelButtonColor: '#ef4444',
        confirmButtonText: 'Đồng ý',
        cancelButtonText: 'Không'
      }).then((result) => {
        if (result.isConfirmed) {
          document.getElementById(`remove-jobApplication-form-${jobApplicationId}`).submit();
        }
      });
    }
  </script>
@endsection
