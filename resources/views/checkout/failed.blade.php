@extends('layouts.app')

@section('title', 'فشلت عملية الدفع')

@section('content')
<section class="auth-section">
    <div class="container auth-wrap">
        <div class="auth-card" style="text-align:center;">
            <div style="font-size:3rem;margin-bottom:10px;">❌</div>
            <h1>لم تكتمل عملية الدفع</h1>
            <p class="muted">حدث خطأ أثناء معالجة الدفع أو تم إلغاؤه. لم يتم خصم أي مبلغ. يمكنك المحاولة مرة أخرى.</p>
            <div style="display:flex;gap:12px;justify-content:center;margin-top:24px;flex-wrap:wrap;">
                <a href="{{ route('pricing') }}" class="btn btn-primary">المحاولة مرة أخرى</a>
                <a href="{{ route('contact') }}" class="btn btn-outline">تواصل معنا</a>
            </div>
        </div>
    </div>
</section>
@endsection