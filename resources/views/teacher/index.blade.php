@extends('layouts.teacher')

@php($title = 'لوحة المعلم')

@section('teacher-content')

<div class="stat-cards" data-reveal-group>
    <div class="stat-card" data-reveal>
        <span class="stat-label">دوراتي</span>
        <strong class="stat-value" data-count="{{ $stats['courses_count'] }}">0</strong>
    </div>
    <div class="stat-card" data-reveal>
        <span class="stat-label">الطلاب</span>
        <strong class="stat-value" data-count="{{ $stats['students_count'] }}">0</strong>
    </div>
    <div class="stat-card" data-reveal>
        <span class="stat-label">بانتظار التصحيح</span>
        <strong class="stat-value" data-count="{{ $stats['pending_grading'] }}">0</strong>
    </div>
    <div class="stat-card" data-reveal>
        <span class="stat-label">اختبارات قادمة</span>
        <strong class="stat-value" data-count="{{ $stats['upcoming_tests'] }}">0</strong>
    </div>
</div>

<div class="dashboard-grid">
    <div class="panel" data-reveal>
        <div class="panel-head"><h2>بانتظار التصحيح</h2></div>
        <p class="muted">واجبات الطلاب التي تحتاج تقييمك</p>

        @forelse ($pendingSubmissions->take(6) as $submission)
            <div class="list-card" style="margin-bottom:10px;">
                <div>
                    <h4 style="margin:0 0 4px;">{{ $submission->assignment->title }}</h4>
                    <p class="muted small">{{ $submission->user->name }} — {{ $submission->assignment->course->subject }}</p>
                </div>
                <a href="{{ route('teacher.submissions.grade', $submission) }}" class="btn btn-primary">تصحيح</a>
            </div>
        @empty
            <div class="empty-state">
                <span class="empty-state-icon">✅</span>
                لا توجد واجبات بانتظار التصحيح حالياً.
            </div>
        @endforelse
    </div>

    <div class="panel" data-reveal>
        <div class="panel-head"><h2>الاختبارات القادمة</h2></div>
        <p class="muted">اختبارات دوراتك في الأيام القادمة</p>

        @forelse ($upcomingTests as $test)
            <div class="test-list-item">
                <h4 style="margin:0 0 4px;">{{ $test->title }}</h4>
                <p class="muted small">{{ $test->course->subject }}</p>
                <p class="muted small">📅 {{ $test->scheduled_at->translatedFormat('l j F') }} ⏰ {{ $test->scheduled_at->format('h:i A') }}</p>
            </div>
        @empty
            <div class="empty-state">
                <span class="empty-state-icon">📅</span>
                لا توجد اختبارات قادمة.
            </div>
        @endforelse
    </div>
</div>

@endsection