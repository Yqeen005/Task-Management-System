<nav class="nav">
    <div class="nav-inner">
        <a class="brand" href="{{ route('dashboard') }}">WorkNest</a>
        <div class="nav-links">
            <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">لوحة التحكم</a>
            @can('viewAny', \App\Models\Task::class)
                <a class="{{ request()->routeIs('tasks.*') && !request()->routeIs('tasks.trash') ? 'active' : '' }}" href="{{ route('tasks.index') }}">المهام</a>
            @endcan
            @can('manage-organization')
                <a href="{{ route('companies.index') }}">الشركات</a><a href="{{ route('departments.index') }}">الأقسام</a><a href="{{ route('users.index') }}">المستخدمون</a>
            @endcan
            @can('viewTrash', \App\Models\Task::class)
                <a href="{{ route('tasks.trash') }}">سلة المحذوفات</a>
            @endcan
        </div>
        <div class="nav-user">
            <details style="position:relative">
                <summary style="color:white">🔔 الإشعارات <span class="count">{{ auth()->user()->unreadNotifications()->count() }}</span></summary>
                <div style="position:absolute;z-index:10;background:#16374d;padding:10px;min-width:190px;border-radius:8px">
                    <a href="{{ route('notifications.index') }}">عرض جميع الإشعارات</a>
                    <form method="POST" action="{{ route('notifications.read-all') }}" style="margin-top:8px">@csrf @method('PATCH')<button class="secondary small">تحديد الكل كمقروء</button></form>
                </div>
            </details>
            <a href="{{ route('profile.edit') }}">{{ auth()->user()->name }} · {{ \App\Support\TaskValues::ROLES[auth()->user()->role] ?? '' }}</a>
            <form action="{{ route('logout') }}" method="POST">@csrf<button class="secondary small">خروج</button></form>
        </div>
    </div>
</nav>
