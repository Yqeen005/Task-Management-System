<x-guest-layout>
<h1>التحقق من البريد الإلكتروني</h1><p>يرجى فتح رابط التحقق في بريدك الإلكتروني.</p>
@if(session('status')==='verification-link-sent')<p class="alert">تم إرسال رابط تحقق جديد.</p>@endif
<form method="POST" action="{{ route('verification.send') }}">@csrf<button>إعادة إرسال رابط التحقق</button></form>
<form method="POST" action="{{ route('logout') }}">@csrf<button class="secondary">خروج</button></form>
</x-guest-layout>
