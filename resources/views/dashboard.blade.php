@extends('layouts.app')

@section('title', 'لوحة الطالب')

@section('content')
<section class="dashboard">
    <div class="container">
        <div class="dashboard-head">
            <div>
                <h1>لوحة الطالب</h1>
                <p class="muted">مرحباً بعودتك، {{ Auth::user()->name }}</p>
            </div>
        </div>

        <div class="stat-cards" data-reveal-group>
            <div class="stat-card">
                <span class="stat-label">المعدل العام</span>
                <strong class="stat-value" data-count="{{ $stats['average_grade'] }}">0</strong>%
            </div>
            <div class="stat-card">
                <span class="stat-label">الإنجازات</span>
                <strong class="stat-value" data-count="{{ $stats['achievements'] }}">0</strong>
            </div>
            <div class="stat-card">
                <span class="stat-label">الاختبارات القادمة</span>
                <strong class="stat-value" data-count="{{ $stats['upcoming_tests'] }}">0</strong>
            </div>
            <div class="stat-card">
                <span class="stat-label">الدورات</span>
                <strong class="stat-value" data-count="{{ $stats['courses_count'] }}">0</strong>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="panel">
                <h2>الدورات الحالية</h2>
                <p class="muted">تابع تقدمك في الدورات النشطة</p>

                <div class="enrolled-list" data-reveal-group>
                    @forelse ($enrollments as $enrollment)
                        <div class="enrolled-item">
                            <span class="progress-badge">{{ $enrollment->progress }}%</span>
                            <div class="enrolled-body">
                                <h3>{{ $enrollment->course->title }}</h3>
                                <p class="muted">{{ $enrollment->course->teacher->name }}</p>
                                <div class="progress-bar">
                                    <div class="progress-fill" data-width="{{ $enrollment->progress }}"></div>
                                </div>
                                <p class="muted small">الدرس التالي: {{ $enrollment->next_lesson }}</p>
                            </div>
                            <a href="#" class="btn btn-outline">فتح الدورة</a>
                        </div>
                    @empty
                        <p class="muted">لم تشترك في أي دورة بعد. <a href="{{ route('courses.index') }}">استكشف الدورات</a></p>
                    @endforelse
                </div>
            </div>

            <div class="panel">
                <h2>سجل الإشعارات</h2>
                <p class="muted">آخر تحديثات نشاطك الدراسي</p>
                <div class="notif-list">
                    @foreach ($notifications as $notif)
                        <div class="notif-item">
                            <p>{{ $notif['text'] }}</p>
                            <span class="muted small">{{ $notif['time'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
