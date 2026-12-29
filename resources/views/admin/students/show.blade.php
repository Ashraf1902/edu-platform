@extends('layouts.admin')

@php($title = $student->name)

@section('admin-content')

<a href="{{ route('admin.students') }}" class="back-link">→ العودة إلى الطلاب</a>

<div class="panel" data-reveal style="margin-bottom:24px;">
    <div style="display:flex;align-items:center;gap:16px;">
        <div class="user-mini-avatar" style="width:64px;height:64px;font-size:1.4rem;">{{ mb_substr($student->name, 0, 1) }}</div>
        <div>
            <h2 style="margin:0;">{{ $student->name }}</h2>
            <p class="muted" style="margin:2px 0 0;">{{ $student->email }} · {{ $student->grade_label }} · {{ $student->phone ?? 'بدون رقم هاتف' }}</p>
            <p class="muted small" style="margin:4px 0 0;">مسجل منذ {{ $student->created_at->translatedFormat('j F Y') }}</p>
        </div>
    </div>
</div>

<div class="panel" data-reveal style="margin-bottom:24px;">
    <h3 style="margin-top:0;">الدورات المشترك بها</h3>
    @forelse ($student->enrollments as $enrollment)
        <div class="enrolled-item">
            <span class="progress-badge">{{ $enrollment->progress }}%</span>
            <div class="enrolled-body">
                <h4 style="margin:0 0 4px;">{{ $enrollment->course->title }}</h4>
                <p class="muted small">{{ $enrollment->course->teacher->name }}</p>
            </div>
        </div>
    @empty
        <div class="empty-state">
            <span class="empty-state-icon">📖</span>
            لم يشترك في أي دورة بعد.
        </div>
    @endforelse
</div>

<div class="panel" data-reveal>
    <h3 style="margin-top:0;">الشهادات</h3>
    @forelse ($student->certificates as $cert)
        <div class="list-card">
            <div>
                <h4 style="margin:0 0 4px;">{{ $cert->course->title }}</h4>
                <p class="muted small">{{ $cert->certificate_number }} · صدرت {{ $cert->issued_at->translatedFormat('j F Y') }}</p>
            </div>
            @if ($cert->score !== null)
                <span class="score-pill-badge">{{ $cert->score }}%</span>
            @endif
        </div>
    @empty
        <div class="empty-state">
            <span class="empty-state-icon">🎖️</span>
            لا توجد شهادات بعد.
        </div>
    @endforelse
</div>

@endsection