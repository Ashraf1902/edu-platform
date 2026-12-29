@extends('layouts.dashboard')

@php($title = 'الاختبارات')

@section('dashboard-content')

<h3 class="course-group-title">الاختبارات القادمة</h3>
<div data-reveal-group>
    @forelse ($upcoming as $test)
        <div class="list-card" data-reveal>
            <div>
                @if ($test->isUrgent())
                    <span class="badge-urgent">عاجل</span>
                @endif
                <h4 style="margin:0 0 4px;"><a href="{{ route('dashboard.tests.show', $test) }}">{{ $test->title }}</a></h4>
                <div class="list-card-meta">
                    <span>{{ $test->course->subject }}</span>
                    <span>📅 {{ $test->scheduled_at->translatedFormat('l j F') }}</span>
                    <span>⏰ {{ $test->scheduled_at->format('h:i A') }}</span>
                    <span>⏱ {{ $test->duration_minutes }} دقيقة</span>
                    <span>الدرجة الكلية: {{ $test->total_marks }}</span>
                </div>
            </div>
            <span class="badge-status upcoming">{{ $test->type === 'exam' ? 'امتحان' : 'اختبار قصير' }}</span>
        </div>
    @empty
        <div class="empty-state">
            <span class="empty-state-icon">📝</span>
            لا توجد اختبارات قادمة.
        </div>
    @endforelse
</div>

<h3 class="course-group-title">الاختبارات السابقة</h3>
<div data-reveal-group>
    @forelse ($past as $test)
        <div class="list-card" data-reveal>
            <div>
                <h4 style="margin:0 0 4px;"><a href="{{ route('dashboard.tests.show', $test) }}">{{ $test->title }}</a></h4>
                <div class="list-card-meta">
                    <span>{{ $test->course->subject }}</span>
                    <span>📅 {{ $test->scheduled_at->translatedFormat('l j F') }}</span>
                </div>
            </div>
            @if ($test->my_result && ! is_null($test->my_result->score))
                <a href="{{ route('dashboard.tests.show', $test) }}" class="score-pill">{{ $test->my_result->score }} / {{ $test->total_marks }}</a>
            @else
                <a href="{{ route('dashboard.tests.show', $test) }}" class="btn btn-primary">بدء الاختبار</a>
            @endif
        </div>
    @empty
        <div class="empty-state">
            <span class="empty-state-icon">📝</span>
            لا توجد اختبارات سابقة.
        </div>
    @endforelse
</div>

@endsection