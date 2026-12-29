@extends('layouts.app')

@section('title', 'تسجيل الدخول')

@section('content')
<section class="auth-section">
    <div class="container auth-wrap" data-animate="auth-card">
        <div class="auth-card">
            <h1>مرحباً بعودتك</h1>
            <p class="muted">سجّل الدخول للوصول إلى لوحة الطالب الخاصة بك.</p>

            @if ($errors->any())
                <div class="alert alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="auth-form">
                @csrf
                <label>البريد الإلكتروني
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="example@mail.com">
                </label>
                <label>كلمة المرور
                    <input type="password" name="password" required placeholder="••••••••">
                </label>
                <label class="checkbox-row">
                    <input type="checkbox" name="remember"> تذكرني
                </label>
                <button type="submit" class="btn btn-primary btn-block btn-lg">دخول</button>
            </form>

            <p class="auth-footer">ليس لديك حساب؟ <a href="{{ route('register') }}">أنشئ حساباً جديداً</a></p>

            <div class="demo-hint">
                <strong>حساب تجريبي:</strong> student@demo.com / password
            </div>
        </div>
    </div>
</section>
@endsection
