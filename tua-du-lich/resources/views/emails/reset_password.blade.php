<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Khôi phục mật khẩu - Vĩnh Long Tour</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f3f4f6;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            color: #1f2937;
            -webkit-text-size-adjust: 100%;
        }
        .email-wrapper {
            width: 100%;
            background-color: #f3f4f6;
            padding: 30px 12px;
        }
        .email-container {
            max-width: 580px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            border: 1px solid #e5e7eb;
        }
        .email-header {
            background: linear-gradient(135deg, #15803d 0%, #059669 100%);
            padding: 32px 28px;
            text-align: center;
            color: #ffffff;
        }
        .header-title {
            margin: 10px 0 4px;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -0.3px;
        }
        .header-sub {
            margin: 0;
            font-size: 13px;
            color: #d1fae5;
        }
        .email-body {
            padding: 32px 28px;
            line-height: 1.6;
            font-size: 15px;
            color: #374151;
        }
        .greeting {
            font-size: 17px;
            font-weight: 600;
            color: #111827;
            margin-top: 0;
            margin-bottom: 12px;
        }
        .temp-pass-card {
            background-color: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: 12px;
            padding: 18px 20px;
            margin: 22px 0;
            text-align: center;
        }
        .temp-pass-label {
            font-size: 12px;
            text-transform: uppercase;
            font-weight: 700;
            color: #047857;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }
        .temp-pass-value {
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 2px;
            color: #065f46;
            background-color: #ffffff;
            display: inline-block;
            padding: 8px 20px;
            border-radius: 8px;
            border: 1px dashed #059669;
            user-select: all;
            margin: 4px 0;
            font-family: Consolas, Monaco, monospace;
        }
        .temp-pass-note {
            font-size: 12px;
            color: #065f46;
            margin-top: 8px;
            margin-bottom: 0;
        }
        .btn-action-container {
            text-align: center;
            margin: 28px 0;
        }
        .btn-action {
            display: inline-block;
            background: linear-gradient(135deg, #16a34a 0%, #059669 100%);
            color: #ffffff !important;
            text-decoration: none;
            padding: 14px 28px;
            font-size: 15px;
            font-weight: 700;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.35);
        }
        .direct-link-box {
            background-color: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 12px 14px;
            margin-top: 20px;
            word-break: break-all;
            font-size: 12px;
            color: #6b7280;
        }
        .security-alert {
            margin-top: 24px;
            padding: 12px 16px;
            background-color: #fffbeb;
            border-left: 4px solid #f59e0b;
            border-radius: 4px;
            font-size: 13px;
            color: #92400e;
        }
        .email-footer {
            background-color: #f9fafb;
            padding: 20px 28px;
            text-align: center;
            border-top: 1px solid #e5e7eb;
            font-size: 12px;
            color: #9ca3af;
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="email-container">
            <!-- Header -->
            <div class="email-header">
                <div style="font-size: 28px; line-height: 1;">🌴</div>
                <h1 class="header-title">Vĩnh Long Tour</h1>
                <p class="header-sub">Hệ Thống Du Lịch Sinh Thái & Văn Hóa Thông Minh</p>
            </div>

            <!-- Body Content -->
            <div class="email-body">
                <p class="greeting">Xin chào {{ $user->ten }},</p>
                <p style="margin-top: 0;">
                    Hệ thống đã nhận được yêu cầu khôi phục mật khẩu cho tài khoản của bạn (<strong>{{ $user->email }}</strong>).
                </p>

                <!-- Box 1: Mật khẩu mới được cấp tạm thời -->
                <div class="temp-pass-card">
                    <div class="temp-pass-label">Mật khẩu mới tạm thời của bạn</div>
                    <div class="temp-pass-value">{{ $temporaryPassword }}</div>
                    <p class="temp-pass-note">
                        ✓ Bạn có thể dùng mật khẩu này để đăng nhập ngay lập tức vào hệ thống.
                    </p>
                </div>

                <p style="margin-bottom: 8px;">
                    Để tăng cường bảo mật và đặt lại mật khẩu theo ý muốn của bạn, vui lòng nhấn vào nút bên dưới:
                </p>

                <!-- Box 2: Button Link Đổi Mật Khẩu -->
                <div class="btn-action-container">
                    <a href="{{ $resetUrl }}" target="_blank" class="btn-action">
                        🔑 Nhấn Vào Đây Để Đổi Mật Khẩu Mới
                    </a>
                </div>

                <!-- Fallback URL -->
                <div class="direct-link-box">
                    <strong>Đường dẫn trực tiếp:</strong><br>
                    <a href="{{ $resetUrl }}" style="color: #16a34a; text-decoration: underline;">{{ $resetUrl }}</a>
                </div>

                <!-- Security Note -->
                <div class="security-alert">
                    <strong>Lưu ý bảo mật:</strong> Liên kết đặt lại mật khẩu này có hiệu lực trong vòng <strong>{{ $expiresMinutes }} phút</strong>. Nếu bạn không thực hiện yêu cầu này, vui lòng bỏ qua email hoặc liên hệ với chúng tôi để được hỗ trợ.
                </div>
            </div>

            <!-- Footer -->
            <div class="email-footer">
                <p style="margin: 0 0 6px;">© {{ date('Y') }} Vĩnh Long Tour. Bản quyền thuộc về đội ngũ phát triển.</p>
                <p style="margin: 0;">Email này được gửi tự động từ hệ thống. Vui lòng không phản hồi trực tiếp vào địa chỉ này.</p>
            </div>
        </div>
    </div>
</body>
</html>
