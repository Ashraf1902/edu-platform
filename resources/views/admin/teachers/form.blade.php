@extends('layouts.admin')

@php($title = $teacher ? 'تعديل بيانات المعلم' : 'إضافة معلم جديد')

@section('admin-content')

<a href="{{ route('admin.teachers') }}" class="back-link">→ العودة إلى المعلمين</a>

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
    <form method="POST" action="{{ $teacher ? route('admin.teachers.update', $teacher) : route('admin.teachers.store') }}" class="auth-form">
        @csrf
        @if ($teacher) @method('PUT') @endif

        <label>الاسم
            <input type="text" name="name" value="{{ old('name', $teacher->name ?? '') }}" required>
        </label>

        <label>البريد الإلكتروني (لتسجيل الدخول)
            <input type="email" name="email" value="{{ old('email', $teacher->user->email ?? '') }}" required>
        </label>

        <label>المادة
            <input type="text" name="subject" value="{{ old('subject', $teacher->subject ?? '') }}" required>
        </label>

        <label>نبذة تعريفية
            <textarea name="bio" rows="3">{{ old('bio', $teacher->bio ?? '') }}</textarea>
        </label>

        <label>سنوات الخبرة
            <input type="number" name="experience_years" value="{{ old('experience_years', $teacher->experience_years ?? 5) }}" min="0" max="60">
        </label>

        <label>لون البطاقة (البداية)
            <input type="color" name="color_from" value="{{ old('color_from', $teacher->color_from ?? '#4f46e5') }}">
        </label>

        <label>لون البطاقة (النهاية)
            <input type="color" name="color_to" value="{{ old('color_to', $teacher->color_to ?? '#06b6d4') }}">
        </label>

        <button type="submit" class="btn btn-primary btn-lg">{{ $teacher ? 'حفظ التغييرات' : 'إنشاء الحساب' }}</button>
    </form>

    @if (! $teacher)
        <p class="muted small" style="margin-top:16px;">سيتم إنشاء الحساب بكلمة مرور مبدئية: <strong>password</strong> — يمكن للمعلم تغييرها لاحقاً من صفحة الإعدادات.</p>
    @endif
</div>

@endsection