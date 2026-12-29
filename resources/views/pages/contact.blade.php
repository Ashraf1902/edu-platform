@extends('layouts.app')

@section('title', 'تواصل معنا')

@section('content')
<section class="page-header" data-mood="indigo">
    <div class="container">
        <span class="eyebrow" data-reveal>تواصل معنا</span>
        <h1 data-reveal>نحن هنا لمساعدتك</h1>
        <p class="muted" data-reveal>أرسل لنا استفسارك وسنعود إليك خلال 24 ساعة.</p>
    </div>
</section>

<section class="section" data-mood="indigo">
    <div class="container contact-grid">
        <div class="panel contact-form-panel" data-reveal>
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

            <form method="POST" action="{{ route('contact.store') }}" class="auth-form contact-form">
                @csrf
                <div class="form-row">
                    <label>الاسم بالكامل
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="اكتب اسمك">
                    </label>
                    <label>البريد الإلكتروني
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="example@mail.com">
                    </label>
                </div>
                <div class="form-row">
                    <label>رقم الهاتف
                        <input type="text" name="phone" value="{{ old('phone') }}" placeholder="01xxxxxxxxx">
                    </label>
                    <label>الموضوع
                        <input type="text" name="subject" value="{{ old('subject') }}" required placeholder="استفسار عن دورة">
                    </label>
                </div>
                <label>الرسالة
                    <textarea name="message" rows="6" required placeholder="اكتب رسالتك هنا...">{{ old('message') }}</textarea>
                </label>
                <button type="submit" class="btn btn-primary btn-lg">إرسال الرسالة</button>
            </form>
        </div>

        <div class="contact-side" data-reveal-group>
            <div class="contact-info-card" data-reveal>
                <span class="contact-icon">✉️</span>
                <div><h4>البريد الإلكتروني</h4><p class="muted">support@mansety.edu</p></div>
            </div>
            <div class="contact-info-card" data-reveal>
                <span class="contact-icon">📞</span>
                <div><h4>الهاتف</h4><p class="muted">19000</p></div>
            </div>
            <div class="contact-info-card" data-reveal>
                <span class="contact-icon">📍</span>
                <div><h4>العنوان</h4><p class="muted">القاهرة، جمهورية مصر العربية</p></div>
            </div>
            <div class="contact-info-card" data-reveal>
                <span class="contact-icon">🕐</span>
                <div><h4>أوقات العمل</h4><p class="muted">السبت - الخميس، 9 صباحاً - 9 مساءً</p></div>
            </div>
        </div>
    </div>
</section>
@endsection
