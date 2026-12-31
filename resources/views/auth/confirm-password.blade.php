<x-guest-layout>
<h1>تأكيد كلمة المرور</h1><p>يرجى تأكيد كلمة المرور للمتابعة.</p>
<form method="POST" action="{{ route('password.confirm') }}">@csrf
<x-field name="password" label="كلمة المرور" type="password" required/>
<button>تأكيد</button>
</form>
</x-guest-layout>
