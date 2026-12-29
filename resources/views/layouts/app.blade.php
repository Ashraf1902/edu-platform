<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'منصتي التعليمية') | منصة تعليمية للثانوية العامة</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="mood-glow" id="moodGlow" aria-hidden="true"></div>
    <div class="cursor-glow" id="cursorGlow" aria-hidden="true"></div>

    <header class="site-header" data-animate="header">
        <div class="container header-inner">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-badge">م</span>
                منصتي التعليمية
            </a>

            <nav class="main-nav">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">الرئيسية</a>
                <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">الدورات</a>
                <a href="{{ route('teachers.index') }}" class="{{ request()->routeIs('teachers.*') ? 'active' : '' }}">المعلمون</a>
                <a href="{{ route('pricing') }}" class="{{ request()->routeIs('pricing') ? 'active' : '' }}">الأسعار</a>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">من نحن</a>
                <a href="{{ route('faq') }}" class="{{ request()->routeIs('faq') ? 'active' : '' }}">الأسئلة الشائعة</a>
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">تواصل معنا</a>
                @auth
                    @if (Auth::user()->isAdmin())
                        <a href="{{ route('admin.index') }}" class="{{ request()->routeIs('admin.*') ? 'active' : '' }}">لوحة التحكم</a>
                    @elseif (Auth::user()->isTeacher())
                        <a href="{{ route('teacher.index') }}" class="{{ request()->routeIs('teacher.*') ? 'active' : '' }}">لوحة المعلم</a>
                    @else
                        <a href="{{ route('dashboard.index') }}" class="{{ request()->routeIs('dashboard.*') ? 'active' : '' }}">لوحة الطالب</a>
                    @endif
                @endauth
            </nav>

            <div class="header-actions">
                @auth
                    <span class="user-chip">{{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-ghost">خروج</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost">دخول</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">ابدأ الآن</a>
                @endauth
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-grid">
            <div>
                <div class="brand">
                    <span class="brand-badge">م</span>
                    منصتي التعليمية
                </div>
                <p class="muted">منصة تعليمية متخصصة لطلاب المرحلة الثانوية في مصر — دروس تفاعلية، اختبارات، وشرح مبسط من أفضل المعلمين.</p>
            </div>
            <div>
                <h4>روابط سريعة</h4>
                <a href="{{ route('home') }}">الرئيسية</a>
                <a href="{{ route('courses.index') }}">الدورات</a>
                <a href="{{ route('teachers.index') }}">المعلمون</a>
                <a href="{{ route('pricing') }}">الأسعار</a>
                <a href="{{ route('about') }}">من نحن</a>
                <a href="{{ route('faq') }}">الأسئلة الشائعة</a>
            </div>
            <div>
                <h4>تواصل معنا</h4>
                <p class="muted">support@mansety.edu</p>
                <p class="muted">19000</p>
            </div>
        </div>
        <div class="container footer-bottom">
            <span>© {{ date('Y') }} منصتي التعليمية. جميع الحقوق محفوظة.</span>
        </div>
    </footer>
</body>
</html>
