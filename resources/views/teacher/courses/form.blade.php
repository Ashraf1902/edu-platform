@extends('layouts.teacher')

@php($title = $course ? 'تعديل الدورة' : 'إنشاء دورة جديدة')

@section('teacher-content')

<a href="{{ route('teacher.courses') }}" class="back-link">→ العودة إلى دوراتي</a>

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
    <form method="POST" action="{{ $course ? route('teacher.courses.update', $course) : route('teacher.courses.store') }}" class="auth-form">
        @csrf
        @if ($course) @method('PUT') @endif

        <label>عنوان الدورة
            <input type="text" name="title" value="{{ old('title', $course->title ?? '') }}" required>
        </label>

        <label>المادة
            <input type="text" name="subject" value="{{ old('subject', $course->subject ?? '') }}" required>
        </label>

        <label>الصف الدراسي
            <select name="grade" required>
                <option value="">اختر الصف</option>
                <option value="first" {{ old('grade', $course->grade ?? '') === 'first' ? 'selected' : '' }}>الصف الأول الثانوي</option>
                <option value="second" {{ old('grade', $course->grade ?? '') === 'second' ? 'selected' : '' }}>الصف الثاني الثانوي</option>
                <option value="third" {{ old('grade', $course->grade ?? '') === 'third' ? 'selected' : '' }}>الصف الثالث الثانوي</option>
            </select>
        </label>

        <label>الوصف
            <textarea name="description" rows="4">{{ old('description', $course->description ?? '') }}</textarea>
        </label>

        <label>السعر (جنيه)
            <input type="number" name="price" value="{{ old('price', $course->price ?? 499) }}" min="0" step="0.01" required>
        </label>

        <button type="submit" class="btn btn-primary btn-lg">{{ $course ? 'حفظ التغييرات' : 'إنشاء الدورة' }}</button>
    </form>

    @if ($course)
        <p class="muted small" style="margin-top:16px;">لإدارة الدروس والواجبات والاختبارات لهذه الدورة، استخدم صفحات "الدروس" و"الواجبات" و"الاختبارات" من القائمة الجانبية.</p>
    @endif
</div>

@endsection