<x-app-layout>
<div class="page-head"><h1>الأقسام</h1>@can('manage-organization')<a class="btn" href="{{ route('departments.create') }}">إضافة قسم</a>@endcan</div>
<div class="panel"><form method="GET" class="filters">
    <x-select-field name="company_id" label="الشركة" :options="$companies->pluck('name','id')" :value="request('company_id')" placeholder="كل الشركات"/>
    <div class="actions"><button>فلترة</button><a class="btn secondary" href="{{ route('departments.index') }}">مسح الفلتر</a></div>
</form></div>
<div class="panel table-wrap"><table class="data-table"><thead><tr><th>القسم</th><th>الشركة</th><th>الموظفون</th><th>المهام</th><th>الإجراءات</th></tr></thead><tbody>
@forelse($departments as $department)
<tr><td>{{ $department->name }}</td><td>{{ $department->company->name }}</td><td>{{ $department->employees_count }}</td><td>{{ $department->tasks_count }}</td><td><div class="actions">@can('manage-organization')<a class="btn secondary small" href="{{ route('departments.edit',$department) }}">تعديل</a><x-delete-form :action="route('departments.destroy',$department)"/>@endcan</div></td></tr>
@empty<tr><td colspan="5" class="empty">لا توجد أقسام مطابقة.</td></tr>@endforelse
</tbody></table><x-pager :items="$departments"/></div>
</x-app-layout>
