<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mã Xác Thực Đặt Lại Mật Khẩu</title>
    <style>
        body {
            margin: 0;
            padding: 24px 12px;
            background-color: #F5FAFC;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            color: #17324D;
            line-height: 1.6;
        }
        .container {
            max-width: 580px;
            margin: 0 auto;
            background: #FFFFFF;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(18, 103, 130, 0.12);
            box-shadow: 0 12px 36px rgba(23, 50, 77, 0.08);
        }
        .header {
            background: linear-gradient(135deg, #17324D 0%, #126782 55%, #17BEBB 100%);
            color: #FFFFFF;
            padding: 36px 28px;
            text-align: center;
        }
        .badge-chip {
            display: inline-block;
            background: rgba(255, 180, 84, 0.22);
            border: 1px solid #FFB454;
            color: #FFB454;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            padding: 4px 14px;
            border-radius: 50px;
            margin-bottom: 12px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 0.5px;
            color: #FFFFFF;
        }
        .header p {
            margin: 8px 0 0;
            font-size: 13px;
            color: rgba(245, 250, 252, 0.88);
        }
        .body-content {
            padding: 34px 30px;
        }
        .greeting {
            font-size: 16px;
            font-weight: 700;
            color: #17324D;
            margin-bottom: 12px;
        }
        .desc {
            font-size: 14px;
            color: #4A5D6E;
            margin: 0 0 22px;
        }
        .otp-wrapper {
            background: #F5FAFC;
            border: 2px dashed #17BEBB;
            border-radius: 14px;
            padding: 24px 16px;
            text-align: center;
            margin: 24px 0;
        }
        .otp-label {
            font-size: 11.5px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-weight: 700;
            color: #126782;
            margin-bottom: 8px;
        }
        .otp-number {
            font-size: 36px;
            font-weight: 800;
            color: #17324D;
            letter-spacing: 8px;
            font-family: 'Courier New', Courier, monospace;
            display: inline-block;
            padding: 4px 12px;
            background: #FFFFFF;
            border-radius: 10px;
            border: 1px solid rgba(23, 190, 187, 0.3);
            box-shadow: 0 4px 12px rgba(23, 190, 187, 0.12);
        }
        .otp-hint {
            margin-top: 10px;
            font-size: 12px;
            color: #FFB454;
            font-weight: 600;
        }
        .security-notice {
            background: rgba(255, 180, 84, 0.1);
            border-left: 4px solid #FFB454;
            padding: 12px 16px;
            border-radius: 0 10px 10px 0;
            font-size: 12.5px;
            color: #6C5228;
            margin-bottom: 24px;
        }
        .footer {
            background: #F5FAFC;
            padding: 20px 24px;
            text-align: center;
            font-size: 12px;
            color: #6A7E8F;
            border-top: 1px solid rgba(18, 103, 130, 0.08);
        }
        .footer strong {
            color: #126782;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="badge-chip">Đà Nẵng Smart Travel AI</div>
            <h1>ĐẶT LẠI MẬT KHẨU</h1>
            <p>Yêu cầu xác minh tài khoản an toàn</p>
        </div>
        <div class="body-content">
            <div class="greeting">Xin chào {{ $data['ho_va_ten'] ?? 'Quý khách' }},</div>
            <p class="desc">
                Hệ thống nhận được yêu cầu thiết lập lại mật khẩu cho tài khoản <strong>Đà Nẵng Smart Travel</strong> liên kết với email này. Vui lòng sử dụng mã xác thực gồm <strong>8 chữ số</strong> sau để xác nhận danh tính:
            </p>

            <div class="otp-wrapper">
                <div class="otp-label">MÃ XÁC THỰC ĐẶT LẠI MẬT KHẨU (8 SỐ)</div>
                <div class="otp-number">{{ $data['ma_xac_thuc'] ?? '' }}</div>
                <div class="otp-hint">⏱ Mã có hiệu lực trong vòng 15 phút</div>
            </div>

            <div class="security-notice">
                <strong>Lưu ý quan trọng:</strong> Nếu bạn không thực hiện yêu cầu này, có thể ai đó đang cố gắng truy cập tài khoản của bạn. Mật khẩu hiện tại của bạn vẫn an toàn và không bị thay đổi.
            </div>

            <p style="margin: 0; font-size: 13px; color: #6A7E8F;">
                Trân trọng cảm ơn,<br>
                <strong>Đội ngũ Kỹ thuật & An ninh Đà Nẵng Smart Travel</strong>
            </p>
        </div>
        <div class="footer">
            <p style="margin: 0 0 6px;">© {{ date('Y') }} <strong>Đà Nẵng Smart Travel</strong>. All rights reserved.</p>
            <p style="margin: 0; font-size: 11px;">Hệ thống xác thực mã hoá SSL 256-Bit • TP. Đà Nẵng, Việt Nam</p>
        </div>
    </div>
</body>
</html>
