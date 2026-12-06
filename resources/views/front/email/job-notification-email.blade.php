<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Thông báo tuyển dụng — TopWork</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f5f7; font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; color:#111827; -webkit-font-smoothing:antialiased;">
  @php
    $eventType = (string) ($mailData['event_type'] ?? 'applied');
    $employer = $mailData['employer'] ?? null;
    $candidate = $mailData['user'] ?? null;
    $job = $mailData['job'] ?? null;

    $employerName = $employer?->company_name ?: ($employer?->fullname ?: 'Nhà tuyển dụng');
    $candidateName = $candidate?->fullname ?: ($mailData['candidate_name'] ?? 'Ứng viên');
    $candidateEmail = $candidate?->email ?: ($mailData['candidate_email'] ?? '');
    $candidateMobile = $candidate?->mobile ?: 'Chưa cập nhật';
    $jobTitle = strip_tags((string) ($job?->title ?? ($mailData['job_title'] ?? 'Vị trí tuyển dụng')));
    $jobId = $job?->id ?? ($mailData['job_id'] ?? null);
    $aiScore = $mailData['ai_match_score'] ?? null;
    $cvType = $mailData['cv_type'] ?? null;
    $coverLetter = trim((string) ($mailData['cover_letter'] ?? ''));
    $roundName = (string) ($mailData['round_name'] ?? '');
    $interviewDate = (string) ($mailData['interview_date'] ?? '');
    $offerStartDate = (string) ($mailData['offer_start_date'] ?? '');
    $candidateNote = trim((string) ($mailData['candidate_note'] ?? ''));
    $actionUrl = $mailData['action_url'] ?? ($jobId ? url('/jobs/detail-employer/' . $jobId) : url('/account/employer-candidates'));

    $topAccent = match($eventType) {
      'interview_reschedule' => '#d97706',
      'offer_declined' => '#64748b',
      default => '#00b14f',
    };

    $eyebrow = match($eventType) {
      'interview_confirmed' => 'PHẢN HỒI LỊCH PHỎNG VẤN',
      'interview_reschedule' => 'ĐỀ XUẤT ĐỔI LỊCH PHỎNG VẤN',
      'offer_accepted' => 'XÁC NHẬN NHẬN VIỆC',
      'offer_declined' => 'PHẢN HỒI THƯ MỜI NHẬN VIỆC',
      default => 'HỒ SƠ ỨNG TUYỂN MỚI',
    };

    $headline = match($eventType) {
      'interview_confirmed' => "{$candidateName} đã xác nhận tham gia phỏng vấn",
      'interview_reschedule' => "{$candidateName} đề xuất đổi lịch phỏng vấn",
      'offer_accepted' => "{$candidateName} đã xác nhận nhận việc",
      'offer_declined' => "{$candidateName} đã từ chối thư mời nhận việc",
      default => "Hồ sơ ứng tuyển mới cho vị trí {$jobTitle}",
    };
  @endphp

  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f5f7; padding:32px 16px;">
    <tr>
      <td align="center">
        <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px; width:100%; background-color:#ffffff; border:1px solid #e5e7eb; border-radius:8px; overflow:hidden;">
          {{-- Top thin brand rule --}}
          <tr>
            <td style="height:3px; background-color:{{ $topAccent }}; font-size:0; line-height:0;">&nbsp;</td>
          </tr>

          {{-- Brand header --}}
          <tr>
            <td style="padding:24px 32px 20px; border-bottom:1px solid #f1f5f9;">
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                <tr>
                  <td style="font-size:17px; font-weight:700; color:#111827; letter-spacing:-0.02em;">
                    TopWork
                  </td>
                  <td align="right" style="font-size:12px; color:#6b7280;">
                    Cổng Nhà tuyển dụng
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          {{-- Main content --}}
          <tr>
            <td style="padding:32px; font-size:14.5px; line-height:1.65; color:#374151;">
              <div style="font-size:11px; font-weight:600; letter-spacing:0.08em; color:{{ $eventType === 'interview_reschedule' ? '#b45309' : ($eventType === 'offer_declined' ? '#64748b' : '#059669') }}; text-transform:uppercase; margin-bottom:8px;">
                {{ $eyebrow }}
              </div>
              <h1 style="margin:0 0 24px; font-size:20px; font-weight:700; line-height:1.35; color:#111827; letter-spacing:-0.015em;">
                {{ $headline }}
              </h1>

              <p style="margin:0 0 16px;">Xin chào <strong style="color:#111827;">{{ $employerName }}</strong>,</p>

              @if($eventType === 'applied')
                <p style="margin:0 0 20px;">
                  Hệ thống ghi nhận một hồ sơ ứng tuyển mới từ <strong style="color:#111827;">{{ $candidateName }}</strong> cho vị trí
                  <strong style="color:#111827;">{{ $jobTitle }}</strong>.
                </p>
              @elseif($eventType === 'interview_confirmed')
                <p style="margin:0 0 20px;">
                  Ứng viên <strong style="color:#111827;">{{ $candidateName }}</strong> đã xác nhận tham gia
                  <strong style="color:#111827;">{{ $roundName }}</strong> cho vị trí <strong style="color:#111827;">{{ $jobTitle }}</strong>.
                </p>
              @elseif($eventType === 'interview_reschedule')
                <p style="margin:0 0 20px;">
                  Ứng viên <strong style="color:#111827;">{{ $candidateName }}</strong> gửi đề xuất thay đổi lịch hẹn đối với
                  <strong style="color:#111827;">{{ $roundName }}</strong> cho vị trí <strong style="color:#111827;">{{ $jobTitle }}</strong>.
                </p>
              @elseif($eventType === 'offer_accepted')
                <p style="margin:0 0 20px;">
                  Ứng viên <strong style="color:#111827;">{{ $candidateName }}</strong> đã đồng ý Thư mời nhận việc (Offer) cho vị trí
                  <strong style="color:#111827;">{{ $jobTitle }}</strong>.
                </p>
              @elseif($eventType === 'offer_declined')
                <p style="margin:0 0 20px;">
                  Ứng viên <strong style="color:#111827;">{{ $candidateName }}</strong> đã gửi phản hồi từ chối Thư mời nhận việc (Offer) cho vị trí
                  <strong style="color:#111827;">{{ $jobTitle }}</strong>.
                </p>
              @endif

              {{-- Bảng thông tin 2 cột tinh gọn --}}
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:20px 0 24px; border-top:1px solid #e5e7eb; border-bottom:1px solid #e5e7eb;">
                <tr>
                  <td width="38%" style="padding:12px 12px 12px 0; font-size:13px; color:#6b7280; border-bottom:1px solid #f3f4f6; vertical-align:top;">Vị trí tuyển dụng</td>
                  <td style="padding:12px 0; font-size:13.5px; font-weight:600; color:#111827; border-bottom:1px solid #f3f4f6; vertical-align:top;">
                    {{ $jobTitle }}@if($jobId) <span style="font-weight:400; color:#6b7280;">(#{{ $jobId }})</span>@endif
                  </td>
                </tr>
                <tr>
                  <td width="38%" style="padding:12px 12px 12px 0; font-size:13px; color:#6b7280; border-bottom:1px solid #f3f4f6; vertical-align:top;">Họ tên ứng viên</td>
                  <td style="padding:12px 0; font-size:13.5px; font-weight:600; color:#111827; border-bottom:1px solid #f3f4f6; vertical-align:top;">{{ $candidateName }}</td>
                </tr>
                @if($candidateEmail)
                  <tr>
                    <td width="38%" style="padding:12px 12px 12px 0; font-size:13px; color:#6b7280; border-bottom:1px solid #f3f4f6; vertical-align:top;">Email liên hệ</td>
                    <td style="padding:12px 0; font-size:13.5px; color:#111827; border-bottom:1px solid #f3f4f6; vertical-align:top;">
                      <a href="mailto:{{ $candidateEmail }}" style="color:#059669; text-decoration:underline;">{{ $candidateEmail }}</a>
                    </td>
                  </tr>
                @endif
                <tr>
                  <td width="38%" style="padding:12px 12px 12px 0; font-size:13px; color:#6b7280; border-bottom:1px solid #f3f4f6; vertical-align:top;">Số điện thoại</td>
                  <td style="padding:12px 0; font-size:13.5px; color:#111827; border-bottom:1px solid #f3f4f6; vertical-align:top;">{{ $candidateMobile }}</td>
                </tr>
                @if($aiScore)
                  <tr>
                    <td width="38%" style="padding:12px 12px 12px 0; font-size:13px; color:#6b7280; border-bottom:1px solid #f3f4f6; vertical-align:top;">Độ phù hợp (AI Match)</td>
                    <td style="padding:12px 0; font-size:13.5px; font-weight:600; color:#059669; border-bottom:1px solid #f3f4f6; vertical-align:top;">{{ $aiScore }}%</td>
                  </tr>
                @endif
                @if($cvType)
                  <tr>
                    <td width="38%" style="padding:12px 12px 12px 0; font-size:13px; color:#6b7280; border-bottom:1px solid #f3f4f6; vertical-align:top;">Hình thức hồ sơ</td>
                    <td style="padding:12px 0; font-size:13.5px; color:#111827; border-bottom:1px solid #f3f4f6; vertical-align:top;">
                      {{ $cvType === 'quick' ? 'Ứng tuyển nhanh (Không cần CV)' : ($cvType === 'online' ? 'CV Online trên hệ thống' : 'Tệp CV đính kèm (PDF/Word)') }}
                    </td>
                  </tr>
                @endif
                @if($roundName)
                  <tr>
                    <td width="38%" style="padding:12px 12px 12px 0; font-size:13px; color:#6b7280; border-bottom:1px solid #f3f4f6; vertical-align:top;">Vòng phỏng vấn</td>
                    <td style="padding:12px 0; font-size:13.5px; color:#111827; border-bottom:1px solid #f3f4f6; vertical-align:top;">{{ $roundName }}</td>
                  </tr>
                @endif
                @if($interviewDate)
                  <tr>
                    <td width="38%" style="padding:12px 12px 12px 0; font-size:13px; color:#6b7280; border-bottom:1px solid #f3f4f6; vertical-align:top;">Thời gian phỏng vấn</td>
                    <td style="padding:12px 0; font-size:13.5px; font-weight:600; color:#111827; border-bottom:1px solid #f3f4f6; vertical-align:top;">{{ $interviewDate }}</td>
                  </tr>
                @endif
                @if($offerStartDate)
                  <tr>
                    <td width="38%" style="padding:12px 12px 12px 0; font-size:13px; color:#6b7280; vertical-align:top;">Ngày nhận việc dự kiến</td>
                    <td style="padding:12px 0; font-size:13.5px; font-weight:600; color:#111827; vertical-align:top;">{{ $offerStartDate }}</td>
                  </tr>
                @endif
              </table>

              @if($coverLetter !== '')
                <div style="background-color:#f9fafb; border:1px solid #e5e7eb; border-radius:6px; padding:14px 16px; margin:16px 0; font-size:13.5px; color:#374151;">
                  <div style="font-size:12px; font-weight:600; color:#6b7280; margin-bottom:4px;">Thư giới thiệu của ứng viên</div>
                  {!! nl2br(e(\Illuminate\Support\Str::limit($coverLetter, 500))) !!}
                </div>
              @endif

              @if($candidateNote !== '')
                <div style="background-color:#f9fafb; border:1px solid #e5e7eb; border-radius:6px; padding:14px 16px; margin:16px 0; font-size:13.5px; color:#374151;">
                  <div style="font-size:12px; font-weight:600; color:#6b7280; margin-bottom:4px;">Ghi chú từ ứng viên</div>
                  {!! nl2br(e($candidateNote)) !!}
                </div>
              @endif

              {{-- CTA --}}
              <div style="margin:28px 0 12px;">
                <a href="{{ $actionUrl }}"
                   style="display:inline-block; background-color:#00b14f; color:#ffffff; text-decoration:none; font-weight:600; font-size:14px; padding:11px 22px; border-radius:6px;">
                  @if($eventType === 'applied')
                    Xem hồ sơ &amp; xét duyệt ứng viên
                  @else
                    Mở trang Quản lý Lịch phỏng vấn
                  @endif
                </a>
              </div>

              <p style="font-size:12.5px; color:#6b7280; margin:16px 0 0;">
                Bạn có thể bấm trực tiếp nút Trả lời (Reply) trong Gmail để liên hệ với ứng viên {{ $candidateName }}.
              </p>
            </td>
          </tr>

          {{-- Footer --}}
          <tr>
            <td style="padding:18px 32px; background-color:#fafafa; border-top:1px solid #f1f5f9; font-size:12px; color:#9ca3af;">
              © {{ date('Y') }} TopWork.vn · Nền tảng Tuyển dụng &amp; Việc làm Trực tuyến.
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
