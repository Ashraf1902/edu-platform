@extends('layouts.app')

@section('title', $title ?? 'لوحة المعلم')

@section('content')
@php
    $user = Auth::user();
    $teacherProfile = $user->teacherProfile;
    $navMain = [
        ['route' => 'teacher.index', 'icon' => '🏠', 'label' => 'الرئيسية'],
        ['route' => 'teacher.courses', 'icon' => '📖', 'label' => 'دوراتي'],
        ['route' => 'teacher.students', 'icon' => '🧑‍🎓', 'label' => 'الطلاب'],
        ['route' => 'teacher.lessons', 'icon' => '🎬', 'label' => 'الدروس'],
        ['route' => 'teacher.assignments', 'icon' => '📋', 'label' => 'الواجبات'],
        ['route' => 'teacher.tests', 'icon' => '📝', 'label' => 'الاختبارات'],
    ];
    $navAccount = [
        ['route' => 'teacher.profile', 'icon' => '👤', 'label' => 'الملف الشخصي'],
        ['route' => 'teacher.settings', 'icon' => '⚙️', 'label' => 'الإعدادات'],
    ];
    $unreadCount = $user->appNotifications()->unread()->count();
    $latestNotifications = $user->appNotifications()->take(6)->get();
@endphp

<div class="dashboard-shell">
    <aside class="dashboard-sidebar">
        <div class="sidebar-group">
            <p class="sidebar-group-title">القائمة الرئيسية</p>
            @foreach ($navMain as $item)
                <a href="{{ route($item['route']) }}" class="sidebar-link {{ request()->routeIs($item['route']) ? 'active' : '' }}">
                    <span class="sidebar-icon">{{ $item['icon'] }}</span> {{ $item['label'] }}
                </a>
            @endforeach
        </div>
        <div class="sidebar-group">
            <p class="sidebar-group-title">الحساب</p>
            @foreach ($navAccount as $item)
                <a href="{{ route($item['route']) }}" class="sidebar-link {{ request()->routeIs($item['route']) ? 'active' : '' }}">
                    <span class="sidebar-icon">{{ $item['icon'] }}</span> {{ $item['label'] }}
                </a>
            @endforeach
        </div>
    </aside>

    <div class="dashboard-main">
        <div class="dashboard-topbar">
            <div class="topbar-title">
                <h1>{{ $title ?? 'لوحة المعلم' }}</h1>
                <p class="muted">مرحباً بعودتك، {{ $user->name }} 👋</p>
            </div>

            <div class="topbar-actions">
                <button type="button" class="notif-bell" id="notifBellBtn" aria-label="الإشعارات">
                    🔔
                    @if ($unreadCount > 0)
                        <span class="notif-badge">{{ $unreadCount }}</span>
                    @endif
                </button>

                <div class="notif-dropdown" id="notifDropdown">
                    <div class="notif-dropdown-head">
                        <h4>الإشعارات</h4>
                    </div>
                    @forelse ($latestNotifications as $n)
                        <div class="notif-item {{ is_null($n->read_at) ? 'unread' : '' }}">
                            <div class="notif-row">
                                <span>{{ $n->icon }}</span>
                                <div>
                                    <strong style="font-size:0.85rem;">{{ $n->title }}</strong>
                                    <p class="muted small" style="margin:2px 0 0;">{{ $n->body }}</p>
                                    <span class="muted small">{{ $n->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="muted small" style="padding:10px;">لا توجد إشعارات بعد.</p>
                    @endforelse
                </div>

                <div class="user-mini">
                    <div class="user-mini-avatar">{{ mb_substr($user->name, 0, 1) }}</div>
                    <div>
                        <div class="user-mini-name">{{ $user->name }}</div>
                        <div class="user-mini-grade">{{ $teacherProfile->subject ?? 'معلم' }}</div>
                    </div>
                </div>
            </div>
        </div>

        @yield('teacher-content')
    </div>
</div>
@endsection