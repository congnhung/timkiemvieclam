<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Thông báo tuyển dụng từ TopWork</title>
</head>
<body style="margin:0; padding:0; background:#f1f5f9; font-family: Arial, Helvetica, sans-serif; color:#1e293b;">
  @php
    $isHired = ((string) ($mailData['status'] ?? '2')) === '3';
    $accent = $isHired ? '#059669' : '#00b14f';
  @endphp
  <table width="100%" cellpadding="0" cellspacing="0" style="padding: 28px 12px;">
    <tr>
      <td align="center">
        <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px; background:#ffffff; border-radius:14px; overflow:hidden; box-shadow: 0 6px 24px rgba(15,23,42,0.08);">
          {{-- Header --}}
          <tr>
            <td style="background: linear-gradient(135deg, #0f172a 0%, {{ $accent }} 100%); padding: 26px 32px; color:#ffffff;">
              <div style="font-size: 20px; font-weight: 800; letter-spacing: 0.4px;">TopWork</div>
              <div style="font-size: 12px; opacity: 0.9; margin-top: 2px;">Nền tảng Tuyển dụng & Việc làm Thông minh</div>
              <div style="margin-top: 18px; font-size: 21px; font-weight: 700; line-height: 1.35;">
                @if($isHired)
                  Chúc mừng bạn đã trúng tuyển!
                @else
                  Thư mời tham gia phỏng vấn
                @endif
              </div>
            </td>
          </tr>

          {{-- Body --}}
          <tr>
            <td style="padding: 28px 32px; font-size: 14.5px; line-height: 1.65; color:#334155;">
              <p style="margin-top:0;">Xin chào <strong>{{ $mailData['candidate_name'] ?? 'Ứng viên' }}</strong>,</p>

              @if($isHired)
                <p>
                  <strong>{{ $mailData['company_name'] ?? 'Nhà tuyển dụng' }}</strong> trân trọng thông báo bạn đã
                  <strong style="color:#059669;">ĐẠT TUYỂN DỤNG</strong> cho vị trí
                  <strong>{{ $mailData['job_title'] ?? '' }}</strong>.
                </p>
              @else
                <p>
                  Hồ sơ ứng tuyển của bạn cho vị trí <strong>{{ $mailData['job_title'] ?? '' }}</strong> tại
                  <strong>{{ $mailData['company_name'] ?? 'Nhà tuyển dụng' }}</strong> đã được đánh giá cao.
                  Nhà tuyển dụng trân trọng mời bạn tham gia buổi phỏng vấn với thông tin chi tiết dưới đây:
                </p>

                <table width="100%" cellpadding="0" cellspacing="0" style="background:#f8fafc; border:1px solid #e2e8f0; border-left:4px solid #00b14f; border-radius:8px; margin: 18px 0;">
                  <tr>
                    <td style="padding: 16px 18px; font-size: 13.5px; line-height: 1.75;">
                      @if(!empty($mailData['interview_date']))
                        <div><strong>Thời gian:</strong> {{ $mailData['interview_date'] }}</div>
                      @endif
                      <div><strong>Hình thức:</strong> {{ ($mailData['interview_type'] ?? 'offline') === 'online' ? 'Phỏng vấn Online' : 'Phỏng vấn Trực tiếp tại văn phòng' }}</div>
                      @if(!empty($mailData['interview_location']))
                        <div><strong>Địa điểm / Link họp:</strong> {{ $mailData['interview_location'] }}</div>
                      @endif
                      @if(!empty($mailData['interview_contact']))
                        <div><strong>Người liên hệ:</strong> {{ $mailData['interview_contact'] }}</div>
                      @endif
                      @if(!empty($mailData['interview_notes']))
                        <div><strong>Lưu ý chuẩn bị:</strong> {{ $mailData['interview_notes'] }}</div>
                      @endif
                    </td>
                  </tr>
                </table>
              @endif

              @if(!empty($mailData['custom_message']))
                <div style="background:#ecfdf5; border:1px solid #a7f3d0; border-radius:8px; padding:12px 16px; margin:16px 0; font-size:13.5px; color:#065f46;">
                  <strong>Lời nhắn từ Phòng Nhân sự:</strong><br>
                  {{ $mailData['custom_message'] }}
                </div>
              @endif

              <div style="text-align:center; margin: 26px 0 12px;">
                <a href="{{ $mailData['action_url'] ?? url('/account/my-job-application') }}"
                   style="display:inline-block; background:#00b14f; color:#ffffff; text-decoration:none; font-weight:700; font-size:14px; padding:12px 26px; border-radius:999px;">
                  {{ $isHired ? 'Xem chi tiết trên TopWork' : 'Xác nhận lịch phỏng vấn trên TopWork' }}
                </a>
              </div>

              <p style="font-size:12.5px; color:#64748b; margin-bottom:0;">
                Bạn có thể bấm trực tiếp vào nút phía trên để xác nhận tham gia hoặc đề xuất đổi lịch phỏng vấn ngay trong tài khoản TopWork.
              </p>
            </td>
          </tr>

          {{-- Footer --}}
          <tr>
            <td style="background:#f8fafc; border-top:1px solid #e2e8f0; padding:16px 32px; text-align:center; font-size:12px; color:#94a3b8;">
              © {{ date('Y') }} TopWork.vn — Hệ thống Tuyển dụng Trực tuyến. Email được gửi tự động, vui lòng không phản hồi trực tiếp email này.
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
