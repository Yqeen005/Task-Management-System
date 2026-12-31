<x-app-layout>
<div class="page-head"><h1>{{ $company->exists ? 'تعديل الشركة' : 'إضافة شركة' }}</h1><a href="{{ route('companies.index') }}">العودة</a></div>
<form class="panel form-grid form-narrow" method="POST" action="{{ $company->exists ? route('companies.update',$company) : route('companies.store') }}">
    @csrf @if($company->exists) @method('PUT') @endif
    <x-field name="name" label="اسم الشركة" :value="$company->name" required/>
    <x-field name="email" label="البريد الإلكتروني" type="email" :value="$company->email"/>
    <x-field name="phone" label="الهاتف" :value="$company->phone"/>
    <x-field name="address" label="العنوان" :value="$company->address"/>
    <div class="full"><button>حفظ الشركة</button></div>
</form>
</x-app-layout>
