@extends('layouts.teacher')

@php($title = 'أسئلة: ' . $test->title)

@section('teacher-content')

<a href="{{ route('teacher.tests') }}" class="back-link">→ العودة إلى الاختبارات</a>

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

<div class="panel" data-reveal style="margin-bottom:24px;">
    <div class="panel-head">
        <div>
            <h2 style="margin:0 0 4px;">{{ $test->title }}</h2>
            <p class="muted">{{ $test->course->title }} · {{ $test->questions->count() }} سؤال · الدرجة الكلية {{ $test->total_marks }}</p>
        </div>
        <a href="{{ route('teacher.tests.edit', $test) }}" class="btn btn-outline">تعديل بيانات الاختبار</a>
    </div>
</div>

@forelse ($test->questions as $question)
    <div class="quiz-question" style="text-align:right;">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px;">
            <h4>{{ $loop->iteration }}. {{ $question->question }} <span class="muted small">({{ $question->points }} درجة)</span></h4>
            <div style="display:flex; gap:8px; flex-shrink:0;">
                <a href="{{ route('teacher.questions.edit', $question) }}" class="btn btn-outline">تعديل</a>
                <form method="POST" action="{{ route('teacher.questions.destroy', $question) }}" onsubmit="return confirm('حذف هذا السؤال؟');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline" style="color:#ef4444;border-color:#ef4444;">حذف</button>
                </form>
            </div>
        </div>
        <div class="quiz-options">
            @foreach ($question->options as $option)
                <div class="quiz-option review {{ $option->is_correct ? 'correct' : '' }}">
                    <span>{{ $option->option_text }}</span>
                    @if ($option->is_correct)
                        <span class="quiz-mark">✓</span>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@empty
    <div class="empty-state">
        <span class="empty-state-icon">📝</span>
        لا توجد أسئلة بعد — أضف أول سؤال أدناه.
    </div>
@endforelse

<div class="panel" data-reveal style="margin-top:24px;">
    <h3 style="margin-top:0;">إضافة سؤال جديد</h3>
    <form method="POST" action="{{ route('teacher.tests.questions.store', $test) }}" class="auth-form">
        @csrf

        <label>نص السؤال
            <textarea name="question" rows="2" required>{{ old('question') }}</textarea>
        </label>

        <label style="max-width:160px;">درجة السؤال
            <input type="number" name="points" value="{{ old('points', 1) }}" min="1" required>
        </label>

        <p class="muted small" style="margin:6px 0 0;">اكتب الخيارات (خياران على الأقل) وحدّد الإجابة الصحيحة بالضغط على الدائرة بجانبها:</p>

        @for ($i = 0; $i < 6; $i++)
            <label class="option-input-row">
                <input type="radio" name="correct_option" value="{{ $i }}" {{ old('correct_option') == $i ? 'checked' : '' }} required>
                <input type="text" name="options[]" value="{{ old('options.' . $i) }}" placeholder="الخيار {{ $i + 1 }}{{ $i >= 2 ? ' (اختياري)' : '' }}">
            </label>
        @endfor

        <button type="submit" class="btn btn-primary btn-lg">إضافة السؤال</button>
    </form>
</div>

@endsection