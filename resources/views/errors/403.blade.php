<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>403 - غير مصرح بالدخول</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            text-align: center;
            padding-top: 100px;
        }
        h1 {
            font-size: 80px;
            color: #dc2626;
        }
        a {
            color: #2563eb;
        }
    </style>
</head>
<body>
    <h1>403</h1>
    <h2>غير مصرح بالدخول</h2>
    <p>ليس لديك صلاحية للوصول إلى هذه الصفحة.</p>
    <a href="{{ url('/dashboard') }}">
        العودة إلى لوحة التحكم
    </a>
</body>
</html>