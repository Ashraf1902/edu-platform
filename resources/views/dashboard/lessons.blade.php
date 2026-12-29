@extends('layouts.dashboard')

@php($title = 'الدروس')

@section('dashboard-content')

<div class="tab-bar">
    <a href="{{ route('dashboard.lessons') }}" class="{{ $filter === 'all' ? 'active' : '' }}">الكل</a>
    <a href="{{ route('dashboard.lessons', ['filter' => 'incomplete']) }}" class="{{ $filter === 'incomplete' ? 'active' : '' }}">لم تكتمل</a>
    <a href="{{ route('dashboard.lessons', ['filter' => 'completed']) }}" class="{{ $filter === 'completed' ? 'active' : '' }}">مكتملة</a>
</div>

@forelse ($lessonsByCourse as $courseTitle => $lessons)
    <h3 class="course-group-title">{{ $courseTitle }}</h3>
    <div data-reveal-group>
        @foreach ($lessons as $lesson)
            <div class="lesson-item" data-reveal>
                <form method="POST" action="{{ route('dashboard.lessons.toggle', $lesson) }}">
                    @csrf
                    <button type="submit" class="lesson-check {{ $lesson->completed ? 'completed' : '' }}" title="{{ $lesson->completed ? 'إلغاء الإكمال' : 'وضع علامة كمكتمل' }}">✓</button>
                </form>
                <div class="lesson-info">
                    <h4><a href="{{ route('dashboard.lessons.show', $lesson) }}">{{ $lesson->title }}</a></h4>
                    <span class="muted small">⏱ {{ $lesson->duration_minutes }} دقيقة</span>
                </div>
                @if ($lesson->is_preview)
                    <span class="lesson-badge">معاينة مجانية</span>
                @endif
                <a href="{{ route('dashboard.lessons.show', $lesson) }}" class="btn btn-outline">مشاهدة</a>
            </div>
        @endforeach
    </div>
@empty
    <div class="empty-state">
        <span class="empty-state-icon">🎬</span>
        لا توجد دروس مطابقة لهذا الفلتر.
    </div>
@endforelse

@endsection