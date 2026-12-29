@extends('layouts.dashboard')

@php($title = 'طلباتي')

@section('dashboard-content')

<div class="panel" data-reveal>
    @forelse ($orders as $order)
        <div class="list-card">
            <div>
                <h4 style="margin:0 0 4px;">{{ $order->title }}</h4>
                <div class="list-card-meta">
                    <span>#{{ $order->id }}</span>
                    <span>{{ $order->created_at->translatedFormat('j F Y') }}</span>
                    @if ($order->payment_method)
                        <span>{{ ['manual' => 'دفع يدوي', 'demo' => 'تأكيد تجريبي'][$order->payment_method] ?? '—' }}</span>
                    @endif
                </div>
            </div>
            <div style="text-align:left;">
                <div class="score-pill" style="display:block;margin-bottom:6px;">{{ $order->amount }} {{ $order->currency }}</div>
                <span class="badge-status {{ ['paid' => 'graded', 'pending' => 'pending', 'failed' => 'submitted'][$order->status] ?? 'pending' }}">
                    {{ ['pending' => 'قيد الانتظار', 'paid' => 'تم الدفع', 'failed' => 'فشل', 'cancelled' => 'ملغي', 'refunded' => 'مسترد'][$order->status] ?? $order->status }}
                </span>
            </div>
        </div>
    @empty
        <div class="empty-state">
            <span class="empty-state-icon">🧾</span>
            لا توجد طلبات بعد.
        </div>
    @endforelse

    {{ $orders->links() }}
</div>

@endsection