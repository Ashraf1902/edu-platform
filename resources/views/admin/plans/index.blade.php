@extends('layouts.admin')

@php($title = 'خطط الأسعار')

@section('admin-content')

<div style="margin-bottom:20px;">
    <a href="{{ route('admin.plans.create') }}" class="btn btn-primary">+ إضافة خطة جديدة</a>
</div>

@if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
@endif

<div class="pricing-grid" data-reveal-group>
    @forelse ($plans as $plan)
        <div class="price-card {{ $plan->is_featured ? 'featured' : '' }}" data-reveal>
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
            <p class="muted small" style="margin-bottom:14px;">{{ $plan->orders_count }} عملية شراء</p>
            <div style="display:flex; gap:8px;">
                <a href="{{ route('admin.plans.edit', $plan) }}" class="btn btn-outline" style="flex:1;">تعديل</a>
                @if ($plan->orders_count === 0)
                    <form method="POST" action="{{ route('admin.plans.destroy', $plan) }}" onsubmit="return confirm('حذف هذه الخطة؟');" style="flex:1;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline btn-block" style="color:#ef4444;border-color:#ef4444;">حذف</button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <div class="empty-state">
            <span class="empty-state-icon">🏷️</span>
            لا توجد خطط بعد.
        </div>
    @endforelse
</div>

@endsection