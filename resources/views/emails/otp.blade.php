<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;">
    <div style="max-width: 500px; margin: auto; background: white; padding: 20px; border-radius: 8px; text-align: center;">
        <h2 style="color: #333;">مرحباً بك!</h2>
        <p style="color: #555; font-size: 16px;">رمز التحقق لتأكيد حسابك هو:</p>
        <div style="font-size: 32px; font-weight: bold; color: #2d89ef; letter-spacing: 5px; margin: 20px 0;">
            {{ $code }}
        </div>
        <p style="color: #888; font-size: 14px;">هذا الرمز صالح لمدة 5 دقائق فقط. لا تشاركه مع أحد.</p>
    </div>
</body>
</html>
