<x-app-layout>
<div class="page-head"><h1>{{ $department->exists ? 'تعديل القسم' : 'إضافة قسم' }}</h1><a href="{{ route('departments.index') }}">العودة</a></div>
<form class="panel form-grid form-narrow" method="POST" action="{{ $department->exists ? route('departments.update',$department) : route('departments.store') }}">
    @csrf @if($department->exists) @method('PUT') @endif
    <x-field name="name" label="اسم القسم" :value="$department->name" required/>
    <x-select-field name="company_id" label="الشركة" :options="$companies->pluck('name','id')" :value="$department->company_id" placeholder="اختر الشركة" required/>
    <div class="full"><x-field name="description" label="الوصف" type="textarea" :value="$department->description"/></div>
    <div class="full"><button>حفظ القسم</button></div>
</form>
</x-app-layout>
