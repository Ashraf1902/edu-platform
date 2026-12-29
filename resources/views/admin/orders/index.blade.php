@extends('layouts.admin')

@php($title = 'الطلبات والمدفوعات')

@section('admin-content')

@if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
@endif

<div class="tab-bar">
    <a href="{{ route('admin.orders') }}" class="{{ $status === 'all' ? 'active' : '' }}">الكل</a>
    <a href="{{ route('admin.orders', ['status' => 'pending']) }}" class="{{ $status === 'pending' ? 'active' : '' }}">قيد الانتظار</a>
    <a href="{{ route('admin.orders', ['status' => 'paid']) }}" class="{{ $status === 'paid' ? 'active' : '' }}">تم الدفع</a>
    <a href="{{ route('admin.orders', ['status' => 'failed']) }}" class="{{ $status === 'failed' ? 'active' : '' }}">فشل</a>
    <a href="{{ route('admin.orders', ['status' => 'refunded']) }}" class="{{ $status === 'refunded' ? 'active' : '' }}">مسترد</a>
</div>

<div class="panel" data-reveal>
    <table class="results-table">
        <thead>
            <tr>
                <th>#</th>
                <th>الطالب</th>
                <th>البند</th>
                <th>المبلغ</th>
                <th>طريقة الدفع</th>
                <th>الحالة</th>
                <th>التاريخ</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td>{{ $order->title }}</td>
                    <td>{{ $order->amount }} {{ $order->currency }}</td>
                    <td>{{ $order->payment_method === 'wallet' ? 'محفظة' : ($order->payment_method === 'card' ? 'بطاقة' : '—') }}</td>
                    <td>
                        <span class="badge-status {{ ['paid' => 'graded', 'pending' => 'pending', 'failed' => 'submitted'][$order->status] ?? 'pending' }}">
                            {{ ['pending' => 'قيد الانتظار', 'paid' => 'تم الدفع', 'failed' => 'فشل', 'cancelled' => 'ملغي', 'refunded' => 'مسترد'][$order->status] ?? $order->status }}
                        </span>
                    </td>
                    <td>{{ $order->created_at->translatedFormat('j F Y') }}</td>
                    <td>
                        @if ($order->status === 'paid')
                            <form method="POST" action="{{ route('admin.orders.refund', $order) }}" onsubmit="return confirm('تحديد هذا الطلب كمسترد؟');">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-outline" style="color:#f59e0b;border-color:#f59e0b;">استرداد</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8">
                    <div class="empty-state">
                        <span class="empty-state-icon">💳</span>
                        لا توجد طلبات مطابقة.
                    </div>
                </td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $orders->links() }}
</div>

@endsection