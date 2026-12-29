@extends('layouts.teacher')

@php($title = 'الملف الشخصي')

@section('teacher-content')

<div class="panel" data-reveal style="max-width:600px;">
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

    <div style="display:flex;align-items:center;gap:16px;margin-bottom:24px;">
        <div class="user-mini-avatar" style="width:64px;height:64px;font-size:1.4rem;background: linear-gradient(135deg, {{ $teacher->color_from }}, {{ $teacher->color_to }});">{{ mb_substr($teacher->name, 0, 1) }}</div>
        <div>
            <h2 style="margin:0;">{{ $teacher->name }}</h2>
            <p class="muted" style="margin:2px 0 0;">{{ $teacher->subject }} · {{ $user->email }}</p>
        </div>
    </div>

    <form method="POST" action="{{ route('teacher.profile.update') }}" class="auth-form">
        @csrf
        @method('PUT')
        <label>الاسم الظاهر للطلاب
            <input type="text" name="name" value="{{ old('name', $teacher->name) }}" required>
        </label>
        <label>رقم الهاتف
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="01xxxxxxxxx">
        </label>
        <label>سنوات الخبرة
            <input type="number" name="experience_years" value="{{ old('experience_years', $teacher->experience_years) }}" min="0" max="60">
        </label>
        <label>نبذة تعريفية
            <textarea name="bio" rows="4">{{ old('bio', $teacher->bio) }}</textarea>
        </label>
        <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
    </form>
</div>

@endsection