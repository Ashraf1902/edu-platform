@extends('layouts.dashboard')

@php($title = 'الملف الشخصي')

@section('dashboard-content')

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
        <div class="user-mini-avatar" style="width:64px;height:64px;font-size:1.4rem;">{{ mb_substr($user->name, 0, 1) }}</div>
        <div>
            <h2 style="margin:0;">{{ $user->name }}</h2>
            <p class="muted" style="margin:2px 0 0;">{{ $user->email }}</p>
        </div>
    </div>

    <form method="POST" action="{{ route('dashboard.profile.update') }}" class="auth-form">
        @csrf
        @method('PUT')
        <label>الاسم بالكامل
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
        </label>
        <label>البريد الإلكتروني
            <input type="email" value="{{ $user->email }}" disabled>
        </label>
        <label>رقم الهاتف
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="01xxxxxxxxx">
        </label>
        <label>الصف الدراسي
            <select name="grade" required>
                <option value="first" {{ $user->grade === 'first' ? 'selected' : '' }}>الصف الأول الثانوي</option>
                <option value="second" {{ $user->grade === 'second' ? 'selected' : '' }}>الصف الثاني الثانوي</option>
                <option value="third" {{ $user->grade === 'third' ? 'selected' : '' }}>الصف الثالث الثانوي</option>
            </select>
        </label>
        <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
    </form>
</div>

@endsection
