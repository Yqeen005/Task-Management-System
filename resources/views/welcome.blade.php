<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>WorkNest | إدارة المهام</title><link rel="stylesheet" href="{{ asset('worknest.css') }}"></head>
<body><main class="guest"><div class="panel"><h1>WorkNest</h1><h2>نظام إدارة المهام</h2><p class="muted">إدارة الشركات والأقسام ومتابعة المهام والإشعارات في مكان واحد.</p>@auth<a class="btn" href="{{ route('dashboard') }}">لوحة التحكم</a>@else<a class="btn" href="{{ route('login') }}">تسجيل الدخول</a>@endauth</div></main></body>
</html>
