<x-app-layout>
<div class="page-head"><h1>المستخدمون</h1>@can('manage-organization')<a class="btn" href="{{ route('users.create') }}">إضافة مستخدم</a>@endcan</div>
<div class="panel table-wrap"><table class="data-table"><thead><tr><th>الاسم والبريد</th><th>الدور</th><th>القسم</th><th>الحساب</th><th>الإجراءات</th></tr></thead><tbody>
@forelse($users as $user)
<tr><td>{{ $user->name }}<br><small>{{ $user->email }}</small></td><td>{{ \App\Support\TaskValues::ROLES[$user->role] ?? $user->role }}</td><td>{{ $user->department?->name ?? '—' }}</td><td><span class="badge {{ $user->is_active?'on':'off' }}">{{ $user->is_active?'فعال':'موقوف' }}</span></td><td><div class="actions">
@can('manage-organization')
    <a class="btn secondary small" href="{{ route('users.edit',$user) }}">تعديل / كلمة المرور</a>
    @unless(auth()->user()->is($user))
    <form method="POST" action="{{ route('users.toggle',$user) }}">@csrf @method('PATCH')<input type="hidden" name="is_active" value="{{ $user->is_active ? 0 : 1 }}"><button class="secondary small">{{ $user->is_active?'إيقاف':'تفعيل' }}</button></form>
    <x-delete-form :action="route('users.destroy',$user)" message="حذف المستخدم؟ إذا كان مرتبطاً بسجل عمل سيتم إيقاف حسابه بدلاً من حذفه."/>
    @endunless
@endcan
</div></td></tr>
@empty<tr><td colspan="5" class="empty">لا يوجد مستخدمون.</td></tr>@endforelse
</tbody></table><x-pager :items="$users"/></div>
</x-app-layout>
