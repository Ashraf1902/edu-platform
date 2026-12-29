@extends('layouts.app')

@section('title', 'تأكيد الطلب')

@section('content')
<section class="auth-section">
    <div class="container auth-wrap">
        <div class="auth-card" style="text-align:center;">
            <div style="background:#f59e0b22;border:1px solid #f59e0b;color:#f59e0b;padding:10px 16px;border-radius:10px;font-weight:700;font-size:0.85rem;margin-bottom:20px;">
                🧪 تأكيد ذاتي — لا يتم خصم أي مبلغ حقيقي
            </div>

            <h1>تأكيد الطلب</h1>
            <p class="muted">{{ $order->payment_method === 'demo' ? 'هذه محاكاة كاملة لتدفق الشراء لتجربة المنصة دون دفع.' : 'أكّد إتمام التحويل أو الدفع اليدوي لتفعيل اشتراكك.' }}</p>

            <div class="checkout-summary" style="text-align:right;">
                <div class="checkout-row">
                    <span>{{ $order->title }}</span>
                    <strong>{{ $order->amount }} {{ $order->currency }}</strong>
                </div>
            </div>

            <div style="display:flex; flex-direction:column; gap:12px; margin-top:24px;">
                <form method="POST" action="{{ route('checkout.confirm.store', $order) }}">
                    @csrf
                    <input type="hidden" name="success" value="1">
                    <button type="submit" class="btn btn-primary btn-block btn-lg">✅ تأكيد إتمام الطلب</button>
                </form>
                <form method="POST" action="{{ route('checkout.confirm.store', $order) }}">
                    @csrf
                    <input type="hidden" name="success" value="0">
                    <button type="submit" class="btn btn-outline btn-block" style="color:#ef4444;border-color:#ef4444;">❌ إلغاء الطلب</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
