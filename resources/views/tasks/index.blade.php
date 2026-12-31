<x-app-layout>
<div class="page-head"><h1>المهام</h1>@can('create',\App\Models\Task::class)<a class="btn" href="{{ route('tasks.create') }}">إنشاء مهمة</a>@endcan</div>
<div class="panel"><form method="GET" action="{{ route('tasks.index') }}" class="filters">
    <div><label for="search">بحث بالعنوان أو الوصف</label><input id="search" name="search" value="{{ request('search') }}"></div>
    <x-select-field name="status" label="الحالة" :options="\App\Support\TaskValues::STATUSES" :value="request('status')" placeholder="كل الحالات"/>
    <x-select-field name="priority" label="الأولوية" :options="\App\Support\TaskValues::PRIORITIES" :value="request('priority')" placeholder="كل الأولويات"/>
    @if(auth()->user()->role !== 'employee')
        <x-select-field name="assigned_to" label="الموظف" :options="$employees->pluck('name','id')" :value="request('assigned_to')" placeholder="كل الموظفين"/>
    @endif
    <x-select-field name="sort" label="الترتيب" :options="['latest'=>'الأحدث','due_date'=>'موعد التسليم','priority'=>'الأولوية']" :value="request('sort','latest')"/>
    <div><label><input type="checkbox" name="overdue" value="1" @checked(request('overdue'))> المهام المتأخرة فقط</label></div>
    <div class="actions"><button>تطبيق الفلاتر</button><a href="{{ route('tasks.index') }}" class="btn secondary">مسح الفلاتر</a></div>
</form></div>
<div class="panel table-wrap">
<table class="data-table"><thead><tr><th>عنوان المهمة</th><th>القسم</th><th>المسؤول</th><th>الحالة</th><th>الأولوية</th><th>التسليم</th><th>الإجراءات</th></tr></thead><tbody>
@forelse($tasks as $task)
<tr class="{{ $task->isOverdue()?'overdue':'' }}"><td><a href="{{ route('tasks.show',$task) }}">{{ $task->title }}</a>@if($task->isOverdue()) <small class="danger-text">متأخرة</small>@endif</td><td>{{ $task->department->name }}</td><td>{{ $task->assignee?->name ?? 'غير مسندة' }}</td><td><x-status-badge :status="$task->status"/></td><td><x-priority-badge :priority="$task->priority"/></td><td>{{ $task->due_date?->format('Y-m-d') ?? '—' }}</td>
<td><div class="actions">
@can('view',$task)<a class="btn secondary small" href="{{ route('tasks.show',$task) }}">عرض</a>@endcan
@can('update',$task)<a class="btn secondary small" href="{{ route('tasks.edit',$task) }}">تعديل</a>@endcan
@can('delete',$task)<x-delete-form :action="route('tasks.destroy',$task)" message="نقل المهمة إلى سلة المحذوفات؟"/>@endcan
</div></td></tr>
@empty<tr><td colspan="7" class="empty">لا توجد مهام مطابقة للفلترة.</td></tr>@endforelse
</tbody></table><x-pager :items="$tasks"/></div>
</x-app-layout>
