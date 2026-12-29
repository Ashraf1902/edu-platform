@extends('layouts.app')

@section('title', 'تم الدفع بنجاح')

@section('content')
<section class="auth-section">
    <div class="container auth-wrap">
        <div class="auth-card" style="text-align:center;">
            <div style="font-size:3rem;margin-bottom:10px;">✅</div>
            <h1>تم الدفع بنجاح!</h1>
            <p class="muted">شكراً لك — تم تفعيل اشتراكك وأصبح بإمكانك الوصول للمحتوى الآن.</p>
            <div style="display:flex;gap:12px;justify-content:center;margin-top:24px;flex-wrap:wrap;">
                <a href="{{ route('dashboard.index') }}" class="btn btn-primary">الذهاب إلى لوحة الطالب</a>
                <a href="{{ route('dashboard.orders') }}" class="btn btn-outline">عرض طلباتي</a>
            </div>
        </div>
    </div>
</section>
@endsection