<x-guest-layout>
<h1>نسيت كلمة المرور؟</h1>
<p class="muted">أدخل بريدك الإلكتروني للحصول على رابط إعادة تعيين كلمة المرور.</p>
@if(session('status'))<div class="alert">{{ session('status') }}</div>@endif
<form method="POST" action="{{ route('password.email') }}">@csrf
<x-field name="email" label="البريد الإلكتروني" type="email" required/>
<div class="actions"><button>إرسال الرابط</button><a href="{{ route('login') }}">العودة</a></div>
</form>
</x-guest-layout>
