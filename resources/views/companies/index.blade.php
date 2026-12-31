<x-app-layout>
<div class="page-head"><h1>الشركات</h1>@can('manage-organization')<a class="btn" href="{{ route('companies.create') }}">إضافة شركة</a>@endcan</div>
<div class="panel">
    <form method="GET" class="filters">
        <div><label for="search">البحث بالاسم</label><input id="search" name="search" value="{{ request('search') }}"></div>
        <div class="actions"><button>بحث</button><a class="btn secondary" href="{{ route('companies.index') }}">مسح البحث</a></div>
    </form>
</div>
<div class="panel table-wrap"><table class="data-table"><thead><tr><th>الشركة</th><th>البريد</th><th>الهاتف</th><th>عدد الأقسام</th><th>الإجراءات</th></tr></thead><tbody>
@forelse($companies as $company)
<tr><td>{{ $company->name }}</td><td>{{ $company->email ?? '—' }}</td><td>{{ $company->phone ?? '—' }}</td><td><a href="{{ route('departments.index',['company_id'=>$company->id]) }}">{{ $company->departments_count }}</a></td>
<td><div class="actions">@can('manage-organization')<a class="btn small secondary" href="{{ route('companies.edit',$company) }}">تعديل</a><x-delete-form :action="route('companies.destroy',$company)" :message="'سيتم حذف الشركة وأقسامها وعددها '.$company->departments_count.'. هل أنت متأكد؟'"/>@endcan</div></td></tr>
@empty<tr><td colspan="5" class="empty">لا توجد شركات مطابقة.</td></tr>@endforelse
</tbody></table><x-pager :items="$companies"/></div>
</x-app-layout>
