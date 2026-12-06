<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Thông báo tuyển dụng — TopWork</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f5f7; font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; color:#111827; -webkit-font-smoothing:antialiased;">
  @php
    $status = (string) ($mailData['status'] ?? '2');
    $eventType = (string) ($mailData['event_type'] ?? ($status === '3' ? 'hired' : ($status === '4' ? 'rejected' : 'interview')));
    $isHired = $eventType === 'hired' || $status === '3';
    $isRejected = $eventType === 'rejected' || $status === '4';
    $isNextRound = $eventType === 'next_round';
    $roundNumber = (int) ($mailData['round_number'] ?? 1);
    $roundName = $mailData['round_name'] ?? "Vòng {$roundNumber}: Phỏng vấn";
    $passedRoundName = $mailData['passed_round_name'] ?? '';
    $passedRoundNumber = (int) ($mailData['passed_round_number'] ?? 0);
    $roundsHistory = $mailData['rounds_history'] ?? [];

    $companyName = $mailData['company_name'] ?? 'Doanh nghiệp';
    $candidateName = $mailData['candidate_name'] ?? 'Ứng viên';
    $jobTitle = $mailData['job_title'] ?? 'Vị trí tuyển dụng';

    $topAccent = $isRejected ? '#64748b' : '#00b14f';
    $eyebrow = $isHired
      ? 'THƯ MỜI NHẬN VIỆC'
      : ($isRejected
        ? 'KẾT QUẢ TUYỂN DỤNG'
        : ($isNextRound ? "MỜI PHỎNG VẤN VÒNG {$roundNumber}" : "THƯ MỜI PHỎNG VẤN"));

    $headline = $isHired
      ? "Chúc mừng bạn trúng tuyển vị trí {$jobTitle}"
      : ($isRejected
        ? "Thông báo kết quả ứng tuyển vị trí {$jobTitle}"
        : ($isNextRound
          ? "Chúc mừng vượt qua Vòng {$passedRoundNumber} — Mời tham gia Vòng {$roundNumber}"
          : "Thư mời phỏng vấn ({$roundName})"));

    $hasOfferDetails = !empty($mailData['offer_start_date'])
      || !empty($mailData['offer_salary'])
      || !empty($mailData['offer_probation'])
      || !empty($mailData['offer_location'])
      || !empty($mailData['offer_contact'])
      || !empty($mailData['offer_notes']);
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
                    {{ $companyName }}
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          {{-- Main content --}}
          <tr>
            <td style="padding:32px; font-size:14.5px; line-height:1.65; color:#374151;">
              <div style="font-size:11px; font-weight:600; letter-spacing:0.08em; color:{{ $isRejected ? '#64748b' : '#059669' }}; text-transform:uppercase; margin-bottom:8px;">
                {{ $eyebrow }}
              </div>
              <h1 style="margin:0 0 24px; font-size:20px; font-weight:700; line-height:1.35; color:#111827; letter-spacing:-0.015em;">
                {{ $headline }}
              </h1>

              <p style="margin:0 0 16px;">Xin chào <strong style="color:#111827;">{{ $candidateName }}</strong>,</p>

              @if($isHired)
                <p style="margin:0 0 20px;">
                  <strong style="color:#111827;">{{ $companyName }}</strong> trân trọng chúc mừng bạn đã vượt qua các vòng phỏng vấn và chính thức trúng tuyển vào vị trí
                  <strong style="color:#111827;">{{ $jobTitle }}</strong>.
                </p>

                @if($hasOfferDetails)
                  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:20px 0 24px; border-top:1px solid #e5e7eb; border-bottom:1px solid #e5e7eb;">
                    @if(!empty($mailData['offer_start_date']))
                      <tr>
                        <td width="38%" style="padding:12px 12px 12px 0; font-size:13px; color:#6b7280; border-bottom:1px solid #f3f4f6; vertical-align:top;">Ngày nhận việc</td>
                        <td style="padding:12px 0; font-size:13.5px; font-weight:600; color:#111827; border-bottom:1px solid #f3f4f6; vertical-align:top;">{{ $mailData['offer_start_date'] }}</td>
                      </tr>
                    @endif
                    @if(!empty($mailData['offer_salary']))
                      <tr>
                        <td width="38%" style="padding:12px 12px 12px 0; font-size:13px; color:#6b7280; border-bottom:1px solid #f3f4f6; vertical-align:top;">Mức lương &amp; đãi ngộ</td>
                        <td style="padding:12px 0; font-size:13.5px; font-weight:600; color:#111827; border-bottom:1px solid #f3f4f6; vertical-align:top;">{{ $mailData['offer_salary'] }}</td>
                      </tr>
                    @endif
                    @if(!empty($mailData['offer_probation']))
                      <tr>
                        <td width="38%" style="padding:12px 12px 12px 0; font-size:13px; color:#6b7280; border-bottom:1px solid #f3f4f6; vertical-align:top;">Thời gian thử việc</td>
                        <td style="padding:12px 0; font-size:13.5px; color:#111827; border-bottom:1px solid #f3f4f6; vertical-align:top;">{{ $mailData['offer_probation'] }}</td>
                      </tr>
                    @endif
                    @if(!empty($mailData['offer_location']))
                      <tr>
                        <td width="38%" style="padding:12px 12px 12px 0; font-size:13px; color:#6b7280; border-bottom:1px solid #f3f4f6; vertical-align:top;">Địa điểm làm việc</td>
                        <td style="padding:12px 0; font-size:13.5px; color:#111827; border-bottom:1px solid #f3f4f6; vertical-align:top;">{{ $mailData['offer_location'] }}</td>
                      </tr>
                    @endif
                    @if(!empty($mailData['offer_contact']))
                      <tr>
                        <td width="38%" style="padding:12px 12px 12px 0; font-size:13px; color:#6b7280; border-bottom:1px solid #f3f4f6; vertical-align:top;">Người tiếp đón (HR)</td>
                        <td style="padding:12px 0; font-size:13.5px; color:#111827; border-bottom:1px solid #f3f4f6; vertical-align:top;">{{ $mailData['offer_contact'] }}</td>
                      </tr>
                    @endif
                    @if(!empty($mailData['offer_notes']))
                      <tr>
                        <td width="38%" style="padding:12px 12px 12px 0; font-size:13px; color:#6b7280; vertical-align:top;">Hồ sơ cần chuẩn bị</td>
                        <td style="padding:12px 0; font-size:13.5px; color:#374151; line-height:1.6; vertical-align:top;">{!! nl2br(e($mailData['offer_notes'])) !!}</td>
                      </tr>
                    @endif
                  </table>
                @endif

              @elseif($isRejected)
                <p style="margin:0 0 16px;">
                  Cảm ơn bạn đã dành thời gian quan tâm và ứng tuyển vào vị trí
                  <strong style="color:#111827;">{{ $jobTitle }}</strong> tại
                  <strong style="color:#111827;">{{ $companyName }}</strong>.
                </p>
                <p style="margin:0 0 20px;">
                  Sau quá trình xem xét kỹ lưỡng
                  @if(!empty($mailData['failed_round_name']))
                    sau <strong style="color:#111827;">{{ $mailData['failed_round_name'] }}</strong>
                  @endif
                  , rất tiếc hiện tại hồ sơ của bạn chưa phù hợp với tiêu chí của đợt tuyển dụng lần này. Chúng tôi xin phép lưu thông tin của bạn để ưu tiên liên hệ khi có vị trí phù hợp hơn trong thời gian tới.
                </p>

              @elseif($isNextRound)
                <p style="margin:0 0 16px;">
                  Chúc mừng bạn đã vượt qua <strong style="color:#111827;">{{ $passedRoundName ?: "Vòng {$passedRoundNumber}" }}</strong> cho vị trí
                  <strong style="color:#111827;">{{ $jobTitle }}</strong> tại <strong style="color:#111827;">{{ $companyName }}</strong>.
                </p>
                <p style="margin:0 0 20px;">
                  Phòng Nhân sự trân trọng mời bạn tiếp tục tham gia <strong style="color:#111827;">{{ $roundName }}</strong> theo lịch hẹn chi tiết dưới đây:
                </p>

              @else
                <p style="margin:0 0 20px;">
                  Hồ sơ ứng tuyển của bạn cho vị trí <strong style="color:#111827;">{{ $jobTitle }}</strong> tại
                  <strong style="color:#111827;">{{ $companyName }}</strong> đã được đánh giá cao. Chúng tôi trân trọng mời bạn tham gia
                  <strong style="color:#111827;">{{ $roundName }}</strong> theo thông tin dưới đây:
                </p>
              @endif

              {{-- Chi tiết lịch phỏng vấn --}}
              @if(!$isHired && !$isRejected)
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:20px 0 24px; border-top:1px solid #e5e7eb; border-bottom:1px solid #e5e7eb;">
                  <tr>
                    <td width="38%" style="padding:12px 12px 12px 0; font-size:13px; color:#6b7280; border-bottom:1px solid #f3f4f6; vertical-align:top;">Vòng phỏng vấn</td>
                    <td style="padding:12px 0; font-size:13.5px; font-weight:600; color:#111827; border-bottom:1px solid #f3f4f6; vertical-align:top;">{{ $roundName }}</td>
                  </tr>
                  @if(!empty($mailData['interview_date']))
                    <tr>
                      <td width="38%" style="padding:12px 12px 12px 0; font-size:13px; color:#6b7280; border-bottom:1px solid #f3f4f6; vertical-align:top;">Thời gian</td>
                      <td style="padding:12px 0; font-size:13.5px; font-weight:600; color:#111827; border-bottom:1px solid #f3f4f6; vertical-align:top;">{{ $mailData['interview_date'] }}</td>
                    </tr>
                  @endif
                  <tr>
                    <td width="38%" style="padding:12px 12px 12px 0; font-size:13px; color:#6b7280; border-bottom:1px solid #f3f4f6; vertical-align:top;">Hình thức</td>
                    <td style="padding:12px 0; font-size:13.5px; color:#111827; border-bottom:1px solid #f3f4f6; vertical-align:top;">
                      {{ ($mailData['interview_type'] ?? 'offline') === 'online' ? 'Phỏng vấn trực tuyến (Online)' : 'Phỏng vấn trực tiếp tại văn phòng' }}
                    </td>
                  </tr>
                  @if(!empty($mailData['interview_location']))
                    <tr>
                      <td width="38%" style="padding:12px 12px 12px 0; font-size:13px; color:#6b7280; border-bottom:1px solid #f3f4f6; vertical-align:top;">
                        {{ ($mailData['interview_type'] ?? 'offline') === 'online' ? 'Link phòng họp' : 'Địa điểm' }}
                      </td>
                      <td style="padding:12px 0; font-size:13.5px; color:#111827; border-bottom:1px solid #f3f4f6; vertical-align:top;">
                        @if(str_starts_with((string) $mailData['interview_location'], 'http'))
                          <a href="{{ $mailData['interview_location'] }}" style="color:#059669; text-decoration:underline;">{{ $mailData['interview_location'] }}</a>
                        @else
                          {{ $mailData['interview_location'] }}
                        @endif
                      </td>
                    </tr>
                  @endif
                  @if(!empty($mailData['interview_contact']))
                    <tr>
                      <td width="38%" style="padding:12px 12px 12px 0; font-size:13px; color:#6b7280; border-bottom:1px solid #f3f4f6; vertical-align:top;">Người liên hệ (HR)</td>
                      <td style="padding:12px 0; font-size:13.5px; color:#111827; border-bottom:1px solid #f3f4f6; vertical-align:top;">{{ $mailData['interview_contact'] }}</td>
                    </tr>
                  @endif
                  @if(!empty($mailData['interview_notes']))
                    <tr>
                      <td width="38%" style="padding:12px 12px 12px 0; font-size:13px; color:#6b7280; vertical-align:top;">Lưu ý chuẩn bị</td>
                      <td style="padding:12px 0; font-size:13.5px; color:#374151; line-height:1.6; vertical-align:top;">{!! nl2br(e($mailData['interview_notes'])) !!}</td>
                    </tr>
                  @endif
                </table>
              @endif

              {{-- Nhận xét đánh giá --}}
              @if(!empty($mailData['evaluation_notes']))
                <div style="background-color:#f9fafb; border:1px solid #e5e7eb; border-radius:6px; padding:14px 16px; margin:16px 0; font-size:13.5px; color:#374151;">
                  <div style="font-size:12px; font-weight:600; color:#6b7280; margin-bottom:4px;">Nhận xét từ Hội đồng tuyển dụng</div>
                  {!! nl2br(e($mailData['evaluation_notes'])) !!}
                </div>
              @endif

              {{-- Lịch sử các vòng phỏng vấn --}}
              @if(!empty($roundsHistory) && count($roundsHistory) > 1)
                <div style="margin:20px 0;">
                  <div style="font-size:12px; font-weight:600; color:#6b7280; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:8px;">
                    Tiến trình phỏng vấn
                  </div>
                  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-top:1px solid #e5e7eb;">
                    @foreach($roundsHistory as $rh)
                      @php
                        $rStatusText = match($rh['result'] ?? 'pending') {
                          'passed' => 'Đạt',
                          'failed' => 'Chưa đạt',
                          default => 'Đang hẹn lịch',
                        };
                        $rColor = match($rh['result'] ?? 'pending') {
                          'passed' => '#059669',
                          'failed' => '#b91c1c',
                          default => '#4b5563',
                        };
                      @endphp
                      <tr>
                        <td style="padding:10px 0; font-size:13px; color:#111827; border-bottom:1px solid #f3f4f6;">
                          <strong>{{ $rh['round_name'] }}</strong>
                          @if(!empty($rh['interview_date']))
                            <span style="color:#6b7280;"> · {{ $rh['interview_date'] }}</span>
                          @endif
                        </td>
                        <td align="right" style="padding:10px 0; font-size:12.5px; font-weight:600; color:{{ $rColor }}; border-bottom:1px solid #f3f4f6; white-space:nowrap;">
                          {{ $rStatusText }}
                        </td>
                      </tr>
                    @endforeach
                  </table>
                </div>
              @endif

              {{-- Lời nhắn từ HR --}}
              @if(!empty($mailData['custom_message']))
                <div style="background-color:#f9fafb; border:1px solid #e5e7eb; border-radius:6px; padding:14px 16px; margin:16px 0; font-size:13.5px; color:#374151;">
                  <div style="font-size:12px; font-weight:600; color:#6b7280; margin-bottom:4px;">Lời nhắn từ Phòng Nhân sự</div>
                  {!! nl2br(e($mailData['custom_message'])) !!}
                </div>
              @endif

              {{-- CTA --}}
              <div style="margin:28px 0 12px;">
                <a href="{{ $mailData['action_url'] ?? url('/account/my-job-application') }}"
                   style="display:inline-block; background-color:{{ $isRejected ? '#111827' : '#00b14f' }}; color:#ffffff; text-decoration:none; font-weight:600; font-size:14px; padding:11px 22px; border-radius:6px;">
                  @if($isHired)
                    Xác nhận nhận việc trên TopWork
                  @elseif($isRejected)
                    Xem thêm cơ hội việc làm
                  @else
                    Phản hồi lịch phỏng vấn trên TopWork
                  @endif
                </a>
              </div>

              @if(!$isRejected)
                <p style="font-size:12.5px; color:#6b7280; margin:16px 0 0;">
                  @if($isHired)
                    Vui lòng xác nhận trạng thái nhận việc trực tiếp trên hệ thống hoặc trả lời email này nếu bạn cần trao đổi thêm với Phòng Nhân sự.
                  @else
                    Bạn có thể xác nhận tham gia hoặc đề xuất đổi khung giờ phỏng vấn trực tiếp trên TopWork, hoặc trả lời email này để liên hệ HR.
                  @endif
                </p>
              @endif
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
