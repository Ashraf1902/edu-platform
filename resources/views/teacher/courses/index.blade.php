@extends('layouts.teacher')

@php($title = 'دوراتي')

@section('teacher-content')

<div style="margin-bottom:20px;">
    <a href="{{ route('teacher.courses.create') }}" class="btn btn-primary">+ إنشاء دورة جديدة</a>
</div>

@if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="course-grid" data-reveal-group>
    @forelse ($courses as $course)
        <div class="course-card" data-reveal>
            <div class="course-thumb" style="background: linear-gradient(135deg, {{ $course->teacher->color_from }}, {{ $course->teacher->color_to }})">
                <span class="play-icon">▶</span>
            </div>
            <div class="course-body">
                <span class="tag">{{ $course->subject }}</span>
                <h3>{{ $course->title }}</h3>
                <p class="muted">{{ $course->grade_label }} · {{ $course->price }} جنيه</p>
                <div class="list-card-meta" style="margin-bottom:14px;">
                    <span>{{ $course->enrollments_count }} طالب</span>
                    <span>{{ $course->lessons_count }} درس</span>
                    <span>{{ $course->assignments_count }} واجب</span>
                    <span>{{ $course->tests_count }} اختبار</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" data-width="{{ $course->avg_progress }}"></div>
                </div>
                <p class="muted small" style="margin-bottom:14px;">متوسط تقدم الطلاب: {{ $course->avg_progress }}%</p>
                <div style="display:flex; gap:8px;">
                    <a href="{{ route('teacher.students', ['course' => $course->id]) }}" class="btn btn-outline" style="flex:1;">الطلاب</a>
                    <a href="{{ route('teacher.courses.edit', $course) }}" class="btn btn-outline" style="flex:1;">تعديل</a>
                </div>
                @if ($course->enrollments_count === 0)
                    <form method="POST" action="{{ route('teacher.courses.destroy', $course) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذه الدورة؟ سيتم حذف جميع دروسها وواجباتها واختباراتها.');" style="margin-top:8px;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline btn-block" style="color:#ef4444;border-color:#ef4444;">حذف الدورة</button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <div class="empty-state">
            <span class="empty-state-icon">📖</span>
            لا توجد دورات بعد. أنشئ دورتك الأولى.
        </div>
    @endforelse
</div>

@endsection