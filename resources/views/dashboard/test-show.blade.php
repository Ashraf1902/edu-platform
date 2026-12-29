@extends('layouts.dashboard')

@php($title = $test->title)

@section('dashboard-content')

<a href="{{ route('dashboard.tests') }}" class="back-link">→ العودة إلى الاختبارات</a>

@if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
@endif

<div class="panel" data-reveal>
    <div class="panel-head">
        <div>
            <h1 style="margin:0 0 6px;">{{ $test->title }}</h1>
            <p class="muted">
                {{ $test->course->subject }}
                @if ($test->lesson)
                    — درس: {{ $test->lesson->title }}
                @endif
            </p>
        </div>
        @if ($result)
            <span class="score-pill">{{ $result->score }} / {{ $test->total_marks }}</span>
        @endif
    </div>

    @if (! $result && ! $test->isAvailable())
        {{-- Not available yet --}}
        <div class="empty-state">
            <span class="empty-state-icon">🔒</span>
            هذا الاختبار سيُفتح بتاريخ {{ $test->scheduled_at->translatedFormat('l j F، h:i A') }}.
        </div>

    @elseif (! $result)
        {{-- Quiz-taking form --}}
        <p class="muted" style="margin-bottom:20px;">{{ $test->questions->count() }} سؤال — الدرجة الكلية {{ $test->total_marks }} — مدة الاختبار {{ $test->duration_minutes }} دقيقة. اختر إجابة واحدة لكل سؤال ثم اضغط "تسليم الاختبار".</p>

        <form method="POST" action="{{ route('dashboard.tests.submit', $test) }}">
            @csrf
            @foreach ($test->questions as $i => $question)
                <div class="quiz-question">
                    <h4>{{ $i + 1 }}. {{ $question->question }}</h4>
                    <div class="quiz-options">
                        @foreach ($question->options as $option)
                            <label class="quiz-option">
                                <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option->id }}" required>
                                <span>{{ $option->option_text }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <button type="submit" class="btn btn-primary btn-lg" style="margin-top:10px;">تسليم الاختبار</button>
        </form>

    @else
        {{-- Review of a graded attempt --}}
        <p class="muted" style="margin-bottom:20px;">تم التسليم بتاريخ {{ $result->taken_at->translatedFormat('j F Y، h:i A') }}</p>

        @foreach ($result->answers as $answer)
            <div class="quiz-question">
                <h4>{{ $loop->iteration }}. {{ $answer->question->question }}</h4>
                <div class="quiz-options">
                    @foreach ($answer->question->options as $option)
                        <div class="quiz-option review @if($option->is_correct) correct @elseif($answer->question_option_id === $option->id) incorrect @endif">
                            <span>{{ $option->option_text }}</span>
                            @if ($option->is_correct)
                                <span class="quiz-mark">✓</span>
                            @elseif ($answer->question_option_id === $option->id)
                                <span class="quiz-mark">✗</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    @endif
</div>

@endsection