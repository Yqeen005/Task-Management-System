<x-app-layout>
<div class="page-head"><h1>سلة المحذوفات</h1><a class="btn secondary" href="{{ route('tasks.index') }}">المهام</a></div>
<div class="panel table-wrap"><table class="data-table"><thead><tr><th>المهمة</th><th>القسم</th><th>المسؤول</th><th>تاريخ الحذف</th><th>الإجراءات</th></tr></thead><tbody>
@forelse($tasks as $task)
<tr><td>{{ $task->title }}</td><td>{{ $task->department->name }}</td><td>{{ $task->assignee?->name ?? '—' }}</td><td>{{ $task->deleted_at->format('Y-m-d H:i') }}</td><td><div class="actions">
    @can('restore',$task)<form method="POST" action="{{ route('tasks.restore',$task) }}">@csrf @method('PATCH')<button class="small">استعادة</button></form>@endcan
    @can('forceDelete',$task)<x-delete-form :action="route('tasks.force',$task)" label="حذف نهائي" message="سيتم حذف المهمة وكل تعليقاتها ونشاطاتها نهائياً. هل أنت متأكد؟"/>@endcan
</div></td></tr>
@empty<tr><td colspan="5" class="empty">سلة المحذوفات فارغة.</td></tr>@endforelse
</tbody></table><x-pager :items="$tasks"/></div>
</x-app-layout>
