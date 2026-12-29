@extends('layouts.dashboard')

@php($title = 'لوحة الطالب')

@section('dashboard-content')

<div class="stat-cards" data-reveal-group>
    <div class="stat-card" data-reveal>
        <span class="stat-label">المعدل العام</span>
        <strong class="stat-value" data-count="{{ $stats['average_grade'] }}">0</strong>%
    </div>
    <div class="stat-card" data-reveal>
        <span class="stat-label">الإنجازات</span>
        <strong class="stat-value" data-count="{{ $stats['achievements'] }}">0</strong>
    </div>
    <div class="stat-card" data-reveal>
        <span class="stat-label">الاختبارات القادمة</span>
        <strong class="stat-value" data-count="{{ $stats['upcoming_tests'] }}">0</strong>
    </div>
    <div class="stat-card" data-reveal>
        <span class="stat-label">الدورات</span>
        <strong class="stat-value" data-count="{{ $stats['courses_count'] }}">0</strong>
    </div>
</div>

<div class="dashboard-grid">
    <div class="panel" data-reveal>
        <div class="panel-head"><h2>الاختبارات القادمة</h2></div>
        <p class="muted">استعد لاختباراتك في الوقت المناسب</p>

        @forelse ($upcomingTests as $test)
            <div class="test-list-item">
                @if ($test->isUrgent())
                    <span class="badge-urgent">عاجل</span>
                @endif
                <h4 style="margin:0 0 4px;">{{ $test->title }}</h4>
                <p class="muted small">{{ $test->course->subject }}</p>
                <p class="muted small">📅 {{ $test->scheduled_at->translatedFormat('l j F') }} ⏰ {{ $test->scheduled_at->format('h:i A') }}</p>
            </div>
        @empty
            <div class="empty-state">
                <span class="empty-state-icon">📅</span>
                لا توجد اختبارات قادمة حالياً.
            </div>
        @endforelse
    </div>

    <div class="panel" data-reveal>
        <div class="panel-head">
            <h2>الدورات الحالية</h2>
            <a href="{{ route('dashboard.courses') }}">عرض الكل</a>
        </div>
        <p class="muted">تابع تقدمك في الدورات النشطة</p>

        <div data-reveal-group>
            @forelse ($enrollments as $enrollment)
                <div class="enrolled-item" data-reveal>
                    <span class="progress-badge">{{ $enrollment->progress }}%</span>
                    <div class="enrolled-body">
                        <h3>{{ $enrollment->course->title }}</h3>
                        <p class="muted">{{ $enrollment->course->teacher->name }}</p>
                        <div class="progress-bar">
                            <div class="progress-fill" data-width="{{ $enrollment->progress }}"></div>
                        </div>
                        <p class="muted small">الدرس التالي: {{ $enrollment->next_lesson }}</p>
                    </div>
                    <a href="{{ route('dashboard.lessons') }}" class="btn btn-outline">فتح الدورة</a>
                </div>
            @empty
                <div class="empty-state">
                    <span class="empty-state-icon">📖</span>
                    لم تشترك في أي دورة بعد. <a href="{{ route('courses.index') }}">استكشف الدورات</a>
                </div>
            @endforelse
        </div>
    </div>
</div>

<div class="dashboard-grid">
    <div class="panel" data-reveal>
        <div class="panel-head"><h2>سجل الإشعارات</h2></div>
        <p class="muted">آخر تحديثات نشاطك الدراسي</p>
        @forelse ($notifications as $notif)
            <div class="notif-item">
                <div class="notif-row" style="display:flex;gap:10px;">
                    <span>{{ $notif->icon }}</span>
                    <div>
                        <p style="margin:0;">{{ $notif->title }} — {{ $notif->body }}</p>
                        <span class="muted small">{{ $notif->created_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        @empty
            <p class="muted">لا توجد إشعارات بعد.</p>
        @endforelse
    </div>

    <div class="panel" data-reveal>
        <div class="panel-head"><h2>الإنجازات</h2></div>
        <p class="muted">احتفل بإنجازاتك الأخيرة</p>
        <div class="achievement-grid">
            @foreach ($achievements as $a)
                <div class="achievement-card">
                    <span class="achievement-icon">{{ $a['icon'] }}</span>
                    <div>
                        <strong style="display:block;font-size:0.9rem;">{{ $a['title'] }}</strong>
                        <span class="muted small">{{ $a['body'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

@endsection
