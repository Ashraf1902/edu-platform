@extends('layouts.app')

@section('title', 'الأسعار')

@section('content')
<section class="page-header" data-mood="indigo">
    <div class="container">
        <span class="eyebrow">الأسعار</span>
        <h1>خطط تناسب الجميع</h1>
        <p class="muted">ادفع مرة واحدة وتمتّع بوصول كامل لكافة الدروس.</p>
    </div>
</section>

<section class="section" data-mood="cyan">
    <div class="container">
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <div class="pricing-grid" data-reveal-group>
            @foreach ($plans as $plan)
                <div class="price-card {{ $plan->is_featured ? 'featured' : '' }}">
                    @if ($plan->is_featured)
                        <span class="badge">الأكثر شيوعاً</span>
                    @endif
                    <h3>{{ $plan->name }}</h3>
                    <div class="price-amount"><strong>{{ $plan->price }}</strong> جنيه/{{ $plan->period_label }}</div>
                    <ul class="price-features">
                        @foreach ($plan->features as $feature)
                            <li>✓ {{ $feature }}</li>
                        @endforeach
                    </ul>
                    @auth
                        <a href="{{ route('checkout.show', ['type' => 'plan', 'id' => $plan->id]) }}" class="btn {{ $plan->is_featured ? 'btn-primary' : 'btn-outline' }} btn-block">اشترك الآن</a>
                    @else
                        <a href="{{ route('register') }}" class="btn {{ $plan->is_featured ? 'btn-primary' : 'btn-outline' }} btn-block">اشترك الآن</a>
                    @endauth
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection