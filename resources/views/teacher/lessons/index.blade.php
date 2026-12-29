@extends('layouts.teacher')

@php($title = 'الدروس')

@section('teacher-content')

<div style="margin-bottom:20px;">
    <a href="{{ route('teacher.lessons.create') }}" class="btn btn-primary">+ إضافة درس جديد</a>
</div>

@if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
@endif

@forelse ($lessons as $courseTitle => $courseLessons)
    <h3 class="course-group-title">{{ $courseTitle }}</h3>
    <div data-reveal-group>
        @foreach ($courseLessons as $lesson)
            <div class="lesson-item" data-reveal>
                <div class="lesson-info">
                    <h4>{{ $lesson->title }}</h4>
                    <span class="muted small">⏱ {{ $lesson->duration_minutes }} دقيقة @if($lesson->is_preview) · معاينة مجانية @endif</span>
                </div>
                <a href="{{ route('teacher.lessons.edit', $lesson) }}" class="btn btn-outline">تعديل</a>
                <form method="POST" action="{{ route('teacher.lessons.destroy', $lesson) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذا الدرس؟');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline" style="color:#ef4444;border-color:#ef4444;">حذف</button>
                </form>
            </div>
        @endforeach
    </div>
@empty
    <div class="empty-state">
        <span class="empty-state-icon">🎬</span>
        لا توجد دروس بعد.
    </div>
@endforelse

@endsection