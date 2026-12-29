@extends('layouts.app')

@section('title', 'محاكاة الدفع (وضع الاختبار)')

@section('content')
<section class="auth-section">
    <div class="container auth-wrap">
        <div class="auth-card" style="text-align:center;">
            <div style="background:#f59e0b22;border:1px solid #f59e0b;color:#f59e0b;padding:10px 16px;border-radius:10px;font-weight:700;font-size:0.85rem;margin-bottom:20px;">
                🧪 وضع الاختبار — لا يتم خصم أي مبلغ حقيقي
            </div>

            <h1>محاكاة بوابة الدفع</h1>
            <p class="muted">هذه صفحة اختبار تحاكي بوابة Paymob — استخدمها لتجربة تدفق الشراء بالكامل قبل ربط حساب Paymob حقيقي.</p>

            <div class="checkout-summary" style="text-align:right;">
                <div class="checkout-row">
                    <span>{{ $order->title }}</span>
                    <strong>{{ $order->amount }} {{ $order->currency }}</strong>
                </div>
            </div>

            <div style="display:flex; flex-direction:column; gap:12px; margin-top:24px;">
                <form method="POST" action="{{ route('checkout.mock.confirm', $order) }}">
                    @csrf
                    <input type="hidden" name="success" value="1">
                    <button type="submit" class="btn btn-primary btn-block btn-lg">✅ محاكاة نجاح الدفع</button>
                </form>
                <form method="POST" action="{{ route('checkout.mock.confirm', $order) }}">
                    @csrf
                    <input type="hidden" name="success" value="0">
                    <button type="submit" class="btn btn-outline btn-block" style="color:#ef4444;border-color:#ef4444;">❌ محاكاة فشل الدفع</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection