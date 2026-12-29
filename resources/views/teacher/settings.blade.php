@extends('layouts.teacher')

@php($title = 'الإعدادات')

@section('teacher-content')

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

<div class="panel" data-reveal style="max-width:600px;">
    <h2 style="margin-top:0;">تغيير كلمة المرور</h2>
    <form method="POST" action="{{ route('teacher.settings.password') }}" class="auth-form">
        @csrf
        @method('PUT')
        <label>كلمة المرور الحالية
            <input type="password" name="current_password" required>
        </label>
        <label>كلمة المرور الجديدة
            <input type="password" name="password" required>
        </label>
        <label>تأكيد كلمة المرور الجديدة
            <input type="password" name="password_confirmation" required>
        </label>
        <button type="submit" class="btn btn-primary">تحديث كلمة المرور</button>
    </form>
</div>

@endsection