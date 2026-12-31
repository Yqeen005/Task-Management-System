<x-guest-layout>
<h1>إعادة تعيين كلمة المرور</h1>
<form method="POST" action="{{ route('password.store') }}">@csrf
<input type="hidden" name="token" value="{{ $request->route('token') }}">
<x-field name="email" label="البريد الإلكتروني" type="email" :value="$request->email" required/>
<x-field name="password" label="كلمة المرور الجديدة" type="password" required/>
<x-field name="password_confirmation" label="تأكيد كلمة المرور" type="password" required/>
<button>حفظ كلمة المرور</button>
</form>
</x-guest-layout>
