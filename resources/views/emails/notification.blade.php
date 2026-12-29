<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="margin:0; padding:0; background-color:#0b0f19; font-family: 'Segoe UI', Tahoma, Arial, sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#0b0f19; padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:480px; background-color:#161a29; border:1px solid #262b3d; border-radius:16px; overflow:hidden;">
                    <tr>
                        <td style="padding:28px 32px 16px; text-align:center;">
                            <div style="display:inline-block; width:36px; height:36px; background:linear-gradient(135deg,#6366f1,#22d3ee); border-radius:10px; color:#fff; font-weight:bold; font-size:18px; line-height:36px; margin-bottom:12px;">م</div>
                            <div style="color:#f4f6fb; font-weight:800; font-size:18px;">منصتي التعليمية</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:8px 32px 32px; text-align:right;">
                            <h1 style="color:#f4f6fb; font-size:20px; margin:0 0 12px;">{{ $notificationTitle }}</h1>
                            <p style="color:#8b91a7; font-size:15px; line-height:1.8; margin:0 0 24px;">{{ $notificationBody }}</p>
                            <a href="{{ url('/dashboard') }}" style="display:inline-block; background:linear-gradient(135deg,#6366f1,#22d3ee); color:#fff; text-decoration:none; font-weight:700; font-size:14px; padding:12px 28px; border-radius:10px;">الذهاب إلى لوحة التحكم</a>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:16px 32px; border-top:1px solid #262b3d; text-align:center;">
                            <p style="color:#5b6178; font-size:12px; margin:0;">تصلك هذه الرسالة لأنك مفعّل إشعارات البريد الإلكتروني في إعدادات حسابك.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
