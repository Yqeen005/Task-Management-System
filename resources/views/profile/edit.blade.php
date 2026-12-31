<x-app-layout>
<h1>الملف الشخصي</h1>
@if(session('status'))<div class="alert">تم حفظ التغييرات.</div>@endif
<form class="panel form-grid form-narrow" method="POST" action="{{ route('profile.update') }}">
    @csrf @method('PATCH')<h2 class="full">معلومات الحساب</h2>
    <x-field name="name" label="الاسم" :value="$user->name" required/>
    <x-field name="email" label="البريد الإلكتروني" type="email" :value="$user->email" required/>
    <div class="full"><button>حفظ</button></div>
</form>
<form class="panel form-grid form-narrow" method="POST" action="{{ route('password.update') }}">
    @csrf @method('PUT')<h2 class="full">تغيير كلمة المرور</h2>
    <x-field name="current_password" label="كلمة المرور الحالية" type="password" required/>
    <x-field name="password" label="كلمة المرور الجديدة" type="password" required/>
    <x-field name="password_confirmation" label="التأكيد" type="password" required/>
    @foreach($errors->updatePassword->all() as $error)<p class="field-error full">{{ $error }}</p>@endforeach
    <div class="full"><button>حفظ كلمة المرور</button></div>
</form>
@if($user->role!=='admin')
<form class="panel form-grid form-narrow" method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('هل أنت متأكد من حذف حسابك؟')">
    @csrf @method('DELETE')<h2 class="full">حذف الحساب</h2>
    <div><label for="delete_password">كلمة المرور للتأكيد</label><input id="delete_password" name="password" type="password" required></div>
    @foreach($errors->userDeletion->all() as $error)<p class="field-error full">{{ $error }}</p>@endforeach
    <div class="full"><button class="danger">حذف حسابي</button></div>
</form>
@endif
</x-app-layout>
