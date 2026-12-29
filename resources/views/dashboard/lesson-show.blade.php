@extends('layouts.dashboard')

@php($title = $lesson->title)

@section('dashboard-content')

<a href="{{ route('dashboard.lessons') }}" class="back-link">→ العودة إلى الدروس</a>

<div class="lesson-detail" data-reveal>
    <div class="lesson-video">
        @if ($lesson->video_url)
            {{-- Embed URL from Vimeo / Bunny Stream / Mux player --}}
            <div class="video-embed-wrap">
                <iframe src="{{ $lesson->video_url }}" loading="lazy" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>
            </div>
        @else
            <div class="video-placeholder">
                <span>🎬</span>
                <p class="muted">لم يتم رفع فيديو لهذا الدرس بعد.</p>
            </div>
        @endif
    </div>

    <div class="lesson-detail-head">
        <div>
            <span class="tag">{{ $lesson->course->subject }}</span>
            <h1>{{ $lesson->title }}</h1>
            <p class="muted">{{ $lesson->course->title }} · ⏱ {{ $lesson->duration_minutes }} دقيقة</p>
        </div>
        <form method="POST" action="{{ route('dashboard.lessons.toggle', $lesson) }}">
            @csrf
            <button type="submit" class="btn {{ $completed ? 'btn-outline' : 'btn-primary' }}">
                {{ $completed ? '✓ تم الإكمال — إلغاء' : 'وضع علامة كمكتمل' }}
            </button>
        </form>
    </div>

    @if ($lesson->pdf_url)
        <div class="panel" style="margin-top:24px;">
            <div class="panel-head"><h2>ملخص الدرس (PDF)</h2></div>
            <div class="pdf-embed-wrap">
                <iframe src="{{ $lesson->pdf_url }}" loading="lazy"></iframe>
            </div>
            <a href="{{ $lesson->pdf_url }}" target="_blank" rel="noopener" class="btn btn-outline" style="margin-top:14px;">تحميل الملف</a>
        </div>
    @endif

    @if ($quiz)
        <div class="panel" style="margin-top:24px;">
            <div class="panel-head"><h2>اختبار الدرس</h2></div>
            <div class="list-card" style="margin:0;">
                <div>
                    <h4 style="margin:0 0 4px;">{{ $quiz->title }}</h4>
                    <div class="list-card-meta">
                        <span>{{ $quiz->questions()->count() }} سؤال</span>
                        <span>⏱ {{ $quiz->duration_minutes }} دقيقة</span>
                        <span>الدرجة الكلية: {{ $quiz->total_marks }}</span>
                    </div>
                </div>
                @if ($quizResult)
                    <a href="{{ route('dashboard.tests.show', $quiz) }}" class="btn btn-outline">عرض النتيجة</a>
                @elseif (! $quiz->isAvailable())
                    <span class="badge-status pending">يُفتح {{ $quiz->scheduled_at->translatedFormat('j F') }}</span>
                @else
                    <a href="{{ route('dashboard.tests.show', $quiz) }}" class="btn btn-primary">ابدأ الاختبار</a>
                @endif
            </div>
        </div>
    @endif

    <div class="lesson-nav">
        @if ($previousLesson)
            <a href="{{ route('dashboard.lessons.show', $previousLesson) }}" class="btn btn-outline">→ {{ $previousLesson->title }}</a>
        @else
            <span></span>
        @endif
        @if ($nextLesson)
            <a href="{{ route('dashboard.lessons.show', $nextLesson) }}" class="btn btn-primary">{{ $nextLesson->title }} ←</a>
        @endif
    </div>
</div>

@endsection