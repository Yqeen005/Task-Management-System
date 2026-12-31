<x-guest-layout>
<h1>تسجيل الدخول</h1>
@if(session('status'))<div class="alert">{{ session('status') }}</div>@endif
<form method="POST" action="{{ route('login') }}">
    @csrf
    <x-field name="email" label="البريد الإلكتروني" type="email" required/>
    <x-field name="password" label="كلمة المرور" type="password" required/>
    <label><input name="remember" type="checkbox" value="1"> تذكرني</label>
    <div class="actions"><button>دخول</button><a href="{{ route('password.request') }}">نسيت كلمة المرور؟</a></div>
</form>
</x-guest-layout>
