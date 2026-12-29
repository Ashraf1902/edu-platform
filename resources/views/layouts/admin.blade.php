@extends('layouts.app')

@section('title', $title ?? 'لوحة التحكم')

@section('content')
@php
    $user = Auth::user();
    $navMain = [
        ['route' => 'admin.index', 'icon' => '🏠', 'label' => 'الرئيسية'],
        ['route' => 'admin.teachers', 'icon' => '🧑‍🏫', 'label' => 'المعلمون'],
        ['route' => 'admin.students', 'icon' => '🧑‍🎓', 'label' => 'الطلاب'],
        ['route' => 'admin.orders', 'icon' => '💳', 'label' => 'الطلبات والمدفوعات'],
        ['route' => 'admin.plans', 'icon' => '🏷️', 'label' => 'خطط الأسعار'],
        ['route' => 'admin.messages', 'icon' => '✉️', 'label' => 'رسائل التواصل'],
        ['route' => 'admin.certificates', 'icon' => '🎖️', 'label' => 'الشهادات'],
    ];
    $navAccount = [
        ['route' => 'admin.settings', 'icon' => '⚙️', 'label' => 'الإعدادات'],
    ];
    $unreadMessagesCount = \App\Models\ContactMessage::unread()->count();
@endphp

<div class="dashboard-shell">
    <aside class="dashboard-sidebar">
        <div class="sidebar-group">
            <p class="sidebar-group-title">القائمة الرئيسية</p>
            @foreach ($navMain as $item)
                <a href="{{ route($item['route']) }}" class="sidebar-link {{ request()->routeIs($item['route']) ? 'active' : '' }}">
                    <span class="sidebar-icon">{{ $item['icon'] }}</span> {{ $item['label'] }}
                    @if ($item['route'] === 'admin.messages' && $unreadMessagesCount > 0)
                        <span class="notif-badge" style="position:static; margin-right:auto;">{{ $unreadMessagesCount }}</span>
                    @endif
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
                <h1>{{ $title ?? 'لوحة التحكم' }}</h1>
                <p class="muted">مرحباً بعودتك، {{ $user->name }} 👋</p>
            </div>

            <div class="topbar-actions">
                <div class="user-mini">
                    <div class="user-mini-avatar">{{ mb_substr($user->name, 0, 1) }}</div>
                    <div>
                        <div class="user-mini-name">{{ $user->name }}</div>
                        <div class="user-mini-grade">مدير المنصة</div>
                    </div>
                </div>
            </div>
        </div>

        @yield('admin-content')
    </div>
</div>
@endsection
