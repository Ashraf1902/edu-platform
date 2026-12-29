@extends('layouts.teacher')

@php
    $title = 'تعديل السؤال';
@endphp

@section('teacher-content')

<a href="{{ route('teacher.tests.questions', $question->test) }}" class="back-link">→ العودة إلى الأسئلة</a>

@if ($errors->any())
    <div class="alert alert-error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@php
    $existingOptions = $question->options->values();
    $correctIndex = $existingOptions->search(fn ($o) => $o->is_correct);
@endphp

<div class="panel" data-reveal style="max-width:640px;">
    <form method="POST" action="{{ route('teacher.questions.update', $question) }}" class="auth-form">
        @csrf
        @method('PUT')

        <label>نص السؤال
            <textarea name="question" rows="2" required>{{ old('question', $question->question) }}</textarea>
        </label>

        <label style="max-width:160px;">درجة السؤال
            <input type="number" name="points" value="{{ old('points', $question->points) }}" min="1" required>
        </label>

        <p class="muted small" style="margin:6px 0 0;">اكتب الخيارات وحدّد الإجابة الصحيحة:</p>

        @for ($i = 0; $i < 6; $i++)
            <label class="option-input-row">
                <input type="radio" name="correct_option" value="{{ $i }}" {{ old('correct_option', $correctIndex) == $i ? 'checked' : '' }} required>
                <input type="text" name="options[]" value="{{ old('options.' . $i, $existingOptions[$i]->option_text ?? '') }}" placeholder="الخيار {{ $i + 1 }}{{ $i >= 2 ? ' (اختياري)' : '' }}">
            </label>
        @endfor

        <button type="submit" class="btn btn-primary btn-lg">حفظ التغييرات</button>
    </form>
</div>

@endsection
