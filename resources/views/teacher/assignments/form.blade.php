@extends('layouts.teacher')

@php($title = $assignment ? 'تعديل الواجب' : 'إنشاء واجب جديد')

@section('teacher-content')

<a href="{{ route('teacher.assignments') }}" class="back-link">→ العودة إلى الواجبات</a>

@if ($errors->any())
    <div class="alert alert-error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="panel" data-reveal style="max-width:640px;">
    <form method="POST" action="{{ $assignment ? route('teacher.assignments.update', $assignment) : route('teacher.assignments.store') }}" class="auth-form">
        @csrf
        @if ($assignment) @method('PUT') @endif

        <label>الدورة
            <select name="course_id" required>
                <option value="">اختر الدورة</option>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}" {{ old('course_id', $assignment->course_id ?? '') == $course->id ? 'selected' : '' }}>{{ $course->title }}</option>
                @endforeach
            </select>
        </label>

        <label>عنوان الواجب
            <input type="text" name="title" value="{{ old('title', $assignment->title ?? '') }}" required>
        </label>

        <label>الوصف
            <textarea name="description" rows="4">{{ old('description', $assignment->description ?? '') }}</textarea>
        </label>

        <label>موعد التسليم
            <input type="datetime-local" name="due_at" value="{{ old('due_at', $assignment?->due_at?->format('Y-m-d\TH:i')) }}" required>
        </label>

        <label>الدرجة الكلية
            <input type="number" name="max_score" value="{{ old('max_score', $assignment->max_score ?? 20) }}" min="1" required>
        </label>

        <button type="submit" class="btn btn-primary btn-lg">{{ $assignment ? 'حفظ التغييرات' : 'إنشاء الواجب' }}</button>
    </form>
</div>

@endsection