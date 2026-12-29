@extends('layouts.dashboard')

@php($title = 'الإعدادات')

@section('dashboard-content')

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

<div class="panel" data-reveal style="max-width:600px;margin-bottom:24px;">
    <h2 style="margin-top:0;">تغيير كلمة المرور</h2>
    <form method="POST" action="{{ route('dashboard.settings.password') }}" class="auth-form">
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

<div class="panel" data-reveal style="max-width:600px;">
    <h2 style="margin-top:0;">تفضيلات الإشعارات</h2>
    <form method="POST" action="{{ route('dashboard.settings.notifications') }}">
        @csrf
        @method('PUT')
        <div class="toggle-row">
            <div>
                <h4>إشعارات البريد الإلكتروني</h4>
                <span class="muted small">استلام تحديثات الدروس والاختبارات عبر البريد</span>
            </div>
            <label class="switch">
                <input type="checkbox" name="notify_email" value="1" {{ $user->notify_email ? 'checked' : '' }}>
                <span class="slider"></span>
            </label>
        </div>
        <div class="toggle-row">
            <div>
                <h4>إشعارات الرسائل النصية</h4>
                <span class="muted small">استلام تذكيرات الاختبارات عبر SMS</span>
            </div>
            <label class="switch">
                <input type="checkbox" name="notify_sms" value="1" {{ $user->notify_sms ? 'checked' : '' }}>
                <span class="slider"></span>
            </label>
        </div>
        <button type="submit" class="btn btn-primary" style="margin-top:20px;">حفظ التفضيلات</button>
    </form>
</div>

@endsection
