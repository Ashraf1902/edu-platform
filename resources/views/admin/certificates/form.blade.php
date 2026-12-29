@extends('layouts.admin')

@php($title = 'إصدار شهادة يدوياً')

@section('admin-content')

<a href="{{ route('admin.certificates') }}" class="back-link">→ العودة إلى الشهادات</a>

@if ($errors->any())
    <div class="alert alert-error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="panel" data-reveal style="max-width:600px;">
    <p class="muted small" style="margin-bottom:16px;">استخدم هذا فقط لحالات استثنائية — الشهادات تصدر تلقائياً عند إتمام الطالب 100% من الدورة.</p>
    <form method="POST" action="{{ route('admin.certificates.store') }}" class="auth-form">
        @csrf

        <label>الطالب
            <select name="user_id" required>
                <option value="">اختر الطالب</option>
                @foreach ($students as $student)
                    <option value="{{ $student->id }}">{{ $student->name }} — {{ $student->email }}</option>
                @endforeach
            </select>
        </label>

        <label>الدورة
            <select name="course_id" required>
                <option value="">اختر الدورة</option>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}">{{ $course->title }} — {{ $course->teacher->name }}</option>
                @endforeach
            </select>
        </label>

        <label>النتيجة (%)
            <input type="number" name="score" min="0" max="100" value="90" required>
        </label>

        <button type="submit" class="btn btn-primary btn-lg">إصدار الشهادة</button>
    </form>
</div>

@endsection