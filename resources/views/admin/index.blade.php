@extends('layouts.admin')

@php($title = 'لوحة التحكم')

@section('admin-content')

<div class="stat-cards" data-reveal-group>
    <div class="stat-card" data-reveal>
        <span class="stat-label">الطلاب</span>
        <strong class="stat-value" data-count="{{ $stats['students_count'] }}">0</strong>
    </div>
    <div class="stat-card" data-reveal>
        <span class="stat-label">المعلمون</span>
        <strong class="stat-value" data-count="{{ $stats['teachers_count'] }}">0</strong>
    </div>
    <div class="stat-card" data-reveal>
        <span class="stat-label">الدورات</span>
        <strong class="stat-value" data-count="{{ $stats['courses_count'] }}">0</strong>
    </div>
    <div class="stat-card" data-reveal>
        <span class="stat-label">اشتراكات نشطة</span>
        <strong class="stat-value" data-count="{{ $stats['active_subscriptions'] }}">0</strong>
    </div>
</div>

<div class="stat-cards" data-reveal-group>
    <div class="stat-card" data-reveal>
        <span class="stat-label">إيرادات هذا الشهر</span>
        <strong class="stat-value" style="font-size:1.5rem;">{{ number_format($stats['revenue_month'], 0) }} جنيه</strong>
    </div>
    <div class="stat-card" data-reveal>
        <span class="stat-label">إجمالي الإيرادات</span>
        <strong class="stat-value" style="font-size:1.5rem;">{{ number_format($stats['revenue_total'], 0) }} جنيه</strong>
    </div>
    <div class="stat-card" data-reveal>
        <span class="stat-label">بانتظار التصحيح (الكل)</span>
        <strong class="stat-value" data-count="{{ $stats['pending_grading'] }}">0</strong>
    </div>
    <div class="stat-card" data-reveal>
        <span class="stat-label">رسائل جديدة</span>
        <strong class="stat-value" data-count="{{ $stats['new_messages'] }}">0</strong>
    </div>
</div>

<div class="dashboard-grid">
    <div class="panel" data-reveal>
        <div class="panel-head">
            <h2>أحدث الطلبات</h2>
            <a href="{{ route('admin.orders') }}">عرض الكل</a>
        </div>
        @forelse ($recentOrders as $order)
            <div class="list-card" style="margin-bottom:10px;">
                <div>
                    <h4 style="margin:0 0 4px;">{{ $order->title }}</h4>
                    <p class="muted small">{{ $order->user->name }} · {{ $order->created_at->translatedFormat('j F Y') }}</p>
                </div>
                <span class="badge-status {{ ['paid' => 'graded', 'pending' => 'pending', 'failed' => 'submitted'][$order->status] ?? 'pending' }}">
                    {{ ['pending' => 'قيد الانتظار', 'paid' => 'تم الدفع', 'failed' => 'فشل', 'cancelled' => 'ملغي', 'refunded' => 'مسترد'][$order->status] ?? $order->status }}
                </span>
            </div>
        @empty
            <div class="empty-state">
                <span class="empty-state-icon">💳</span>
                لا توجد طلبات بعد.
            </div>
        @endforelse
    </div>

    <div class="panel" data-reveal>
        <div class="panel-head">
            <h2>رسائل التواصل الأخيرة</h2>
            <a href="{{ route('admin.messages') }}">عرض الكل</a>
        </div>
        @forelse ($recentMessages as $message)
            <div class="notif-item">
                <p style="margin:0;font-weight:700;">{{ $message->name }} — {{ $message->subject }}</p>
                <span class="muted small">{{ $message->created_at->diffForHumans() }}</span>
            </div>
        @empty
            <div class="empty-state">
                <span class="empty-state-icon">✉️</span>
                لا توجد رسائل بعد.
            </div>
        @endforelse
    </div>
</div>

<div class="panel" data-reveal style="margin-top:24px;">
    <div class="panel-head">
        <h2>أحدث الطلاب المسجلين</h2>
        <a href="{{ route('admin.students') }}">عرض الكل</a>
    </div>
    <table class="results-table">
        <thead>
            <tr><th>الاسم</th><th>البريد الإلكتروني</th><th>الصف</th><th>تاريخ التسجيل</th></tr>
        </thead>
        <tbody>
            @forelse ($recentStudents as $student)
                <tr>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->grade_label }}</td>
                    <td>{{ $student->created_at->translatedFormat('j F Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="4">
                    <div class="empty-state">
                        <span class="empty-state-icon">🧑‍🎓</span>
                        لا يوجد طلاب مسجلون بعد.
                    </div>
                </td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection