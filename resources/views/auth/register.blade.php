@extends('layouts.app')

@section('title', 'إنشاء حساب')

@section('content')
<section class="auth-section">
    <div class="container auth-wrap" data-animate="auth-card">
        <div class="auth-card">
            <h1>أنشئ حسابك</h1>
            <p class="muted">انضم إلى آلاف الطلاب وابدأ رحلتك نحو التفوق.</p>

            @if ($errors->any())
                <div class="alert alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="auth-form">
                @csrf
                <label>الاسم بالكامل
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="اكتب اسمك">
                </label>
                <label>البريد الإلكتروني
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="example@mail.com">
                </label>
                <label>رقم الهاتف
                    <input type="text" name="phone" value="{{ old('phone') }}" placeholder="01xxxxxxxxx">
                </label>
                <label>الصف الدراسي
                    <select name="grade" required>
                        <option value="">اختر الصف</option>
                        <option value="first" {{ old('grade') === 'first' ? 'selected' : '' }}>الصف الأول الثانوي</option>
                        <option value="second" {{ old('grade') === 'second' ? 'selected' : '' }}>الصف الثاني الثانوي</option>
                        <option value="third" {{ old('grade') === 'third' ? 'selected' : '' }}>الصف الثالث الثانوي</option>
                    </select>
                </label>
                <label>كلمة المرور
                    <input type="password" name="password" required placeholder="••••••••">
                </label>
                <label>تأكيد كلمة المرور
                    <input type="password" name="password_confirmation" required placeholder="••••••••">
                </label>
                <button type="submit" class="btn btn-primary btn-block btn-lg">إنشاء الحساب</button>
            </form>

            <p class="auth-footer">لديك حساب بالفعل؟ <a href="{{ route('login') }}">سجّل الدخول</a></p>
        </div>
    </div>
</section>
@endsection
