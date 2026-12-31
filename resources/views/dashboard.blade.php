<x-app-layout>
<div class="page-head"><div><h1>لوحة التحكم</h1><p class="muted">مرحباً، {{ auth()->user()->name }} · {{ \App\Support\TaskValues::ROLES[auth()->user()->role] }}</p></div><a href="{{ route('tasks.index') }}" class="btn">عرض المهام</a></div>
@if(count($summary))
<div class="stats">@foreach($summary as $label=>$number)<div class="stat"><span>{{ $label }}</span><strong>{{ $number }}</strong></div>@endforeach</div>
@endif
<h2>المهام حسب الحالة</h2>
<div class="stats">
@foreach(\App\Support\TaskValues::STATUSES as $key=>$label)
<div class="stat"><x-status-badge :status="$key"/><strong>{{ $counts[$key] ?? 0 }}</strong><a href="{{ route('tasks.index',['status'=>$key]) }}">عرض المهام</a></div>
@endforeach
</div>
@if(auth()->user()->role==='admin')
<section class="panel"><h2>آخر عشرة نشاطات</h2>
@forelse($activities as $activity)
<div class="item"><strong>{{ \App\Support\TaskValues::ACTIONS[$activity->action] ?? $activity->action }}</strong> · @if($activity->task && !$activity->task->trashed())<a href="{{ route('tasks.show',$activity->task) }}">{{ $activity->task->title }}</a>@else<span>{{ $activity->task?->title ?? 'مهمة محذوفة' }}</span>@endif<br><small>{{ $activity->user->name }} · {{ $activity->created_at->format('Y-m-d H:i') }}</small></div>
@empty<p class="empty">لا توجد نشاطات.</p>@endforelse
</section>
@elseif(auth()->user()->role==='manager')
<div class="split">
<section class="panel"><div class="page-head"><h2>المهام المتأخرة</h2><a href="{{ route('tasks.index',['overdue'=>1]) }}">عرض الكل</a></div>
@forelse($overdue as $task)<div class="item"><a href="{{ route('tasks.show',$task) }}">{{ $task->title }}</a> · <span class="danger-text">{{ $task->due_date->format('Y-m-d') }}</span><br><small>{{ $task->assignee?->name ?? 'غير مسندة' }}</small></div>
@empty<p class="empty">لا توجد مهام متأخرة.</p>@endforelse
</section>
<section class="panel"><h2>أكثر الموظفين إنجازاً هذا الشهر</h2>
@forelse($leaders as $employee)<div class="item">{{ $employee->name }} · {{ $employee->completed_count }} مهمة مكتملة</div>@empty<p class="empty">لا يوجد موظفون.</p>@endforelse
</section>
</div>
@else
<div class="split">
<section class="panel"><h2>مهام مستحقة خلال 3 أيام</h2>
@forelse($dueSoon as $task)<div class="item"><a href="{{ route('tasks.show',$task) }}">{{ $task->title }}</a> · {{ $task->due_date->format('Y-m-d') }}</div>@empty<p class="empty">لا توجد مهام قريبة من موعد التسليم.</p>@endforelse
</section>
<section class="panel"><div class="page-head"><h2>آخر الإشعارات</h2><a href="{{ route('notifications.index') }}">عرض الكل</a></div>
@forelse($notifications as $notification)
<div class="item"><strong>{{ $notification->data['message'] ?? 'إشعار' }}</strong><p>{{ $notification->data['title'] ?? '' }}</p><form method="POST" action="{{ route('notifications.open',$notification) }}">@csrf @method('PATCH')<button class="small secondary">فتح المهمة</button></form></div>
@empty<p class="empty">لا توجد إشعارات.</p>@endforelse
</section>
</div>
@endif
</x-app-layout>
