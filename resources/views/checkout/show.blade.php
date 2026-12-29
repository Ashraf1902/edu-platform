@extends('layouts.app')

@section('title', 'إتمام الشراء')

@section('content')
<section class="auth-section">
    <div class="container auth-wrap" data-animate="auth-card">
        <div class="auth-card">
            <h1>إتمام الشراء</h1>
            <p class="muted">راجع طلبك قبل تأكيد الاشتراك.</p>

            @if ($errors->any())
                <div class="alert alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="checkout-summary">
                <div class="checkout-row">
                    <span>{{ $title }}</span>
                    <strong>{{ $amount }} جنيه</strong>
                </div>
                @if ($type === 'plan')
                    <p class="muted small" style="margin-top:8px;">اشتراك لمدة {{ $orderable->period_label }} — يمنحك وصولاً لجميع الدورات على المنصة.</p>
                @else
                    <p class="muted small" style="margin-top:8px;">{{ $orderable->teacher->name }} · {{ $orderable->grade_label }}</p>
                @endif
            </div>

            <form method="POST" action="{{ route('checkout.pay', ['type' => $type, 'id' => $orderable->id]) }}" class="auth-form">
                @csrf
                <p class="muted" style="margin:6px 0 4px;">اختر طريقة تأكيد الطلب</p>
                <label class="payment-option">
                    <input type="radio" name="payment_method" value="manual" checked>
                    🏦 تحويل بنكي / دفع يدوي
                </label>
                <label class="payment-option">
                    <input type="radio" name="payment_method" value="demo">
                    🧪 تأكيد تجريبي فوري (بدون خصم مبلغ)
                </label>

                <button type="submit" class="btn btn-primary btn-block btn-lg" style="margin-top:10px;">متابعة تأكيد الطلب — {{ $amount }} جنيه</button>
            </form>

            <p class="auth-footer">لا يتم خصم أي مبلغ عبر المنصة؛ يتم تأكيد الطلب يدوياً أو تجريبياً 🔒</p>
        </div>
    </div>
</section>
@endsection
