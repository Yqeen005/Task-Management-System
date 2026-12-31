<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}"><title>WorkNest | إدارة المهام</title><link rel="stylesheet" href="{{ asset('worknest.css') }}"></head>
<body><main class="guest"><a class="brand" href="/">WorkNest</a><div class="panel">{{ $slot }}</div></main></body>
</html>
