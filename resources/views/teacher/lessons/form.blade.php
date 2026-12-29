@extends('layouts.teacher')

@php($title = $lesson ? 'تعديل الدرس' : 'إضافة درس جديد')

@section('teacher-content')

<a href="{{ route('teacher.lessons') }}" class="back-link">→ العودة إلى الدروس</a>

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
    <form method="POST" action="{{ $lesson ? route('teacher.lessons.update', $lesson) : route('teacher.lessons.store') }}" class="auth-form">
        @csrf
        @if ($lesson) @method('PUT') @endif

        <label>الدورة
            <select name="course_id" required>
                <option value="">اختر الدورة</option>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}" {{ old('course_id', $lesson->course_id ?? '') == $course->id ? 'selected' : '' }}>{{ $course->title }}</option>
                @endforeach
            </select>
        </label>

        <label>عنوان الدرس
            <input type="text" name="title" value="{{ old('title', $lesson->title ?? '') }}" required>
        </label>

        <label>ترتيب الدرس
            <input type="number" name="order_index" value="{{ old('order_index', $lesson->order_index ?? 1) }}" min="1" required>
        </label>

        <label>مدة الدرس (دقيقة)
            <input type="number" name="duration_minutes" value="{{ old('duration_minutes', $lesson->duration_minutes ?? 30) }}" min="1" required>
        </label>

        <label>رابط الفيديو (Vimeo / Bunny / Mux embed)
            <input type="url" name="video_url" value="{{ old('video_url', $lesson->video_url ?? '') }}" placeholder="https://player.vimeo.com/video/...">
        </label>

        <label>رابط ملف PDF (اختياري)
            <input type="url" name="pdf_url" value="{{ old('pdf_url', $lesson->pdf_url ?? '') }}" placeholder="https://...">
        </label>

        <label class="checkbox-row">
            <input type="checkbox" name="is_preview" value="1" {{ old('is_preview', $lesson->is_preview ?? false) ? 'checked' : '' }}>
            معاينة مجانية (يمكن مشاهدته بدون اشتراك)
        </label>

        <button type="submit" class="btn btn-primary btn-lg">{{ $lesson ? 'حفظ التغييرات' : 'إضافة الدرس' }}</button>
    </form>
</div>

@endsection