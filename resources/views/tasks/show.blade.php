<x-app-layout>
<div class="page-head"><h1>{{ $task->title }}</h1><div class="actions">
<a class="btn secondary" href="{{ route('tasks.index') }}">عودة</a>
@can('update',$task)<a class="btn" href="{{ route('tasks.edit',$task) }}">تعديل</a>@endcan
@can('delete',$task)<x-delete-form :action="route('tasks.destroy',$task)" message="نقل المهمة إلى السلة؟"/>@endcan
</div></div>
<div class="split">
<div class="stack">
<section class="panel">
    <h2>تفاصيل المهمة</h2>
    <p class="prewrap">{{ $task->description ?: 'لا يوجد وصف.' }}</p>
    <dl>
        <dt>القسم</dt><dd>{{ $task->department->name }}</dd>
        <dt>المنشئ</dt><dd>{{ $task->creator->name }}</dd>
        <dt>المسؤول</dt><dd>{{ $task->assignee?->name ?? 'غير مسندة' }}</dd>
        <dt>الحالة</dt><dd><x-status-badge :status="$task->status"/></dd>
        <dt>الأولوية</dt><dd><x-priority-badge :priority="$task->priority"/></dd>
        <dt>موعد التسليم</dt><dd>{{ $task->due_date?->format('Y-m-d') ?? '—' }} @if($task->isOverdue())<span class="danger-text">متأخرة</span>@endif</dd>
        <dt>تاريخ الإنجاز</dt><dd>{{ $task->completed_at?->format('Y-m-d H:i') ?? '—' }}</dd>
    </dl>
    @can('updateStatus',$task)
    <form method="POST" action="{{ route('tasks.status',$task) }}" class="filters">
        @csrf @method('PATCH')
        <x-select-field name="status" label="تغيير الحالة" :options="\App\Support\TaskValues::STATUSES" :value="$task->status" required/>
        <div><button>تحديث الحالة</button></div>
    </form>
    @endcan
</section>
<section class="panel">
    <h2>التعليقات ({{ $task->comments->count() }})</h2>
    @forelse($task->comments->sortByDesc('created_at') as $comment)
    <div class="item"><strong>{{ $comment->user->name }}</strong> <small>{{ $comment->created_at->format('Y-m-d H:i') }}</small><p class="prewrap">{{ $comment->body }}</p>
        @can('delete',$comment)<x-delete-form :action="route('comments.destroy',$comment)" message="حذف التعليق؟"/>@endcan
    </div>
    @empty<p class="muted">لا توجد تعليقات.</p>@endforelse
    @can('comment',$task)
    <form method="POST" action="{{ route('tasks.comments.store',$task) }}" style="margin-top:14px">
        @csrf <x-field name="body" label="إضافة تعليق" type="textarea" required/>
        <button style="margin-top:10px">إرسال التعليق</button>
    </form>
    @endcan
</section>
</div>
<section class="panel">
    <h2>سجل النشاطات</h2>
    <ol class="timeline">
        @forelse($task->activities->sortByDesc('id') as $activity)
        <li><strong>{{ \App\Support\TaskValues::ACTIONS[$activity->action] ?? $activity->action }}</strong><div><small>{{ $activity->user->name }} · {{ $activity->created_at->format('Y-m-d H:i') }}</small></div>
            @if($activity->old_value !== null || $activity->new_value !== null)
                <div class="prewrap">{{ \App\Support\TaskValues::STATUSES[$activity->old_value] ?? $activity->old_value ?? '—' }} ← {{ \App\Support\TaskValues::STATUSES[$activity->new_value] ?? $activity->new_value ?? '—' }}</div>
            @endif
        </li>
        @empty<li>لا توجد نشاطات بعد.</li>@endforelse
    </ol>
</section>
</div>
</x-app-layout>
