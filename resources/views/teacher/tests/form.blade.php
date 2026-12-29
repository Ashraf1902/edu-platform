@extends('layouts.teacher')

@php($title = $test ? 'تعديل الاختبار' : 'إنشاء اختبار جديد')

@section('teacher-content')

<a href="{{ route('teacher.tests') }}" class="back-link">→ العودة إلى الاختبارات</a>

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
    <form method="POST" action="{{ $test ? route('teacher.tests.update', $test) : route('teacher.tests.store') }}" class="auth-form">
        @csrf
        @if ($test) @method('PUT') @endif

        <label>الدورة
            <select name="course_id" required>
                <option value="">اختر الدورة</option>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}" {{ old('course_id', $test->course_id ?? '') == $course->id ? 'selected' : '' }}>{{ $course->title }}</option>
                @endforeach
            </select>
        </label>

        <label>الدرس المرتبط (اختياري — اتركه فارغاً لاختبار شامل على الدورة)
            <select name="lesson_id">
                <option value="">بدون درس محدد</option>
                @foreach ($lessons as $lesson)
                    <option value="{{ $lesson->id }}" {{ old('lesson_id', $test->lesson_id ?? '') == $lesson->id ? 'selected' : '' }}>{{ $lesson->course->title }} — {{ $lesson->title }}</option>
                @endforeach
            </select>
        </label>

        <label>عنوان الاختبار
            <input type="text" name="title" value="{{ old('title', $test->title ?? '') }}" required>
        </label>

        <label>نوع الاختبار
            <select name="type" required>
                <option value="quiz" {{ old('type', $test->type ?? '') === 'quiz' ? 'selected' : '' }}>اختبار قصير</option>
                <option value="exam" {{ old('type', $test->type ?? '') === 'exam' ? 'selected' : '' }}>امتحان</option>
            </select>
        </label>

        <label>موعد الاختبار
            <input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at', $test?->scheduled_at?->format('Y-m-d\TH:i')) }}" required>
        </label>

        <label>مدة الاختبار (دقيقة)
            <input type="number" name="duration_minutes" value="{{ old('duration_minutes', $test->duration_minutes ?? 30) }}" min="1" required>
        </label>

        <label>الدرجة الكلية
            <input type="number" name="total_marks" value="{{ old('total_marks', $test->total_marks ?? 20) }}" min="1" required>
        </label>

        <button type="submit" class="btn btn-primary btn-lg">{{ $test ? 'حفظ التغييرات' : 'إنشاء الاختبار وإضافة الأسئلة' }}</button>
    </form>
</div>

@endsection