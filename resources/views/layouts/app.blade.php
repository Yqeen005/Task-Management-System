<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>WorkNest | إدارة المهام</title>
    <link rel="stylesheet" href="{{ asset('worknest.css') }}">
</head>
<body>
    @include('layouts.navigation')
    <main class="container">
        @include('components.flash')
        @isset($header)<div class="page-head">{{ $header }}</div>@endisset
        {{ $slot }}
    </main>
</body>
</html>
