<x-app-layout>
<div class="page-head"><h1>{{ $user->exists ? 'تعديل المستخدم' : 'إضافة مستخدم' }}</h1><a href="{{ route('users.index') }}">العودة</a></div>
<form class="panel form-grid form-narrow" method="POST" action="{{ $user->exists ? route('users.update',$user) : route('users.store') }}">
    @csrf @if($user->exists) @method('PUT') @endif
    <x-field name="name" label="اسم المستخدم" :value="$user->name" required/>
    <x-field name="email" label="البريد الإلكتروني" type="email" :value="$user->email" required/>
    <x-field name="phone" label="الهاتف" :value="$user->phone"/>
    <x-select-field name="role" label="الدور" :options="\App\Support\TaskValues::ROLES" :value="$user->role ?? 'employee'" required/>
    <x-select-field name="department_id" label="القسم" :options="$departments->mapWithKeys(fn($d)=>[$d->id=>$d->company->name.' / '.$d->name])" :value="$user->department_id" placeholder="اختر القسم"/>
    <x-select-field name="is_active" label="حالة الحساب" :options="[1=>'فعال',0=>'موقوف']" :value="$user->exists ? (int)$user->is_active : 1" required/>
    @unless($user->exists)
        <x-field name="password" label="كلمة المرور" type="password" required/>
        <x-field name="password_confirmation" label="تأكيد كلمة المرور" type="password" required/>
    @endunless
    <div class="full"><button>حفظ المستخدم</button></div>
</form>
@if($user->exists)
<form class="panel form-grid form-narrow" method="POST" action="{{ route('users.reset-password',$user) }}">
    @csrf @method('PATCH')
    <h2 class="full">إعادة تعيين كلمة المرور</h2>
    <x-field name="password" label="كلمة المرور الجديدة" type="password" required/>
    <x-field name="password_confirmation" label="تأكيد كلمة المرور" type="password" required/>
    <div class="full"><button>إعادة تعيين</button></div>
</form>
@endif
</x-app-layout>
