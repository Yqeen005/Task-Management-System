<x-app-layout>
<div class="page-head"><h1>الإشعارات</h1><form method="POST" action="{{ route('notifications.read-all') }}">@csrf @method('PATCH')<button>تحديد الكل كمقروء</button></form></div>
<div class="panel">
@forelse($notifications as $notification)
    <div class="item {{ $notification->read_at?'':'row-unread' }}">
        <div class="actions"><strong>{{ $notification->data['message'] ?? 'إشعار' }}</strong><span class="badge">{{ $notification->read_at?'مقروء':'جديد' }}</span></div>
        <p>{{ $notification->data['title'] ?? '' }} · <small>{{ $notification->created_at->format('Y-m-d H:i') }}</small></p>
        <form method="POST" action="{{ route('notifications.open',$notification) }}">@csrf @method('PATCH')<button class="small secondary">فتح المهمة</button></form>
    </div>
@empty<p class="empty">لا توجد إشعارات.</p>@endforelse
<x-pager :items="$notifications"/>
</div>
</x-app-layout>
