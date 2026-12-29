@extends('layouts.dashboard')

@php($title = 'دوراتي')

@section('dashboard-content')

<div class="course-grid" data-reveal-group>
    @forelse ($enrollments as $enrollment)
        <div class="course-card" data-reveal>
            <div class="course-thumb" style="background: linear-gradient(135deg, {{ $enrollment->course->teacher->color_from }}, {{ $enrollment->course->teacher->color_to }})">
                <span class="play-icon">▶</span>
            </div>
            <div class="course-body">
                <span class="tag">{{ $enrollment->course->subject }}</span>
                <h3>{{ $enrollment->course->title }}</h3>
                <p class="muted">{{ $enrollment->course->teacher->name }} • {{ $enrollment->course->grade_label }}</p>
                <div class="progress-bar">
                    <div class="progress-fill" data-width="{{ $enrollment->progress }}"></div>
                </div>
                <p class="muted small" style="margin-bottom:14px;">{{ $enrollment->progress }}% مكتمل — الدرس التالي: {{ $enrollment->next_lesson }}</p>
                <a href="{{ route('dashboard.lessons') }}" class="btn btn-primary btn-block">متابعة الدورة</a>
            </div>
        </div>
    @empty
        <div class="empty-state">
            <span class="empty-state-icon">📖</span>
            لم تشترك في أي دورة بعد.
            <br><br>
            <a href="{{ route('courses.index') }}" class="btn btn-primary">استكشف الدورات</a>
        </div>
    @endforelse
</div>

@endsection
