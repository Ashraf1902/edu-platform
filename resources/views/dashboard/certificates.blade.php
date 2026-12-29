@extends('layouts.dashboard')

@php($title = 'الشهادات')

@section('dashboard-content')

<div class="cert-grid" data-reveal-group>
    @foreach ($certificates as $cert)
        <div class="cert-card" data-reveal>
    <span class="cert-icon">🎖️</span>
    <h3>{{ $cert->course->title }}</h3>
    <p class="muted small">{{ $cert->course->teacher->name }}</p>
    @if ($cert->score !== null)
        <span class="grade-badge" style="color: {{ $cert->gradeColor() }}; border-color: {{ $cert->gradeColor() }};">
            {{ $cert->gradeLabel() }} — {{ $cert->score }}%
        </span>
    @endif
    <p class="cert-number">{{ $cert->certificate_number }}</p>
    <p class="muted small" style="margin-bottom:16px;">صدرت بتاريخ {{ $cert->issued_at->translatedFormat('j F Y') }}</p>
    <a href="{{ route('dashboard.certificates.download', $cert) }}" class="btn btn-primary btn-block">تحميل الشهادة</a>
</div>
    @endforeach

    @foreach ($enrollments as $enrollment)
        @continue($certificates->firstWhere('course_id', $enrollment->course_id))
        <div class="cert-card locked" data-reveal>
            <span class="cert-icon">🔒</span>
            <h3>{{ $enrollment->course->title }}</h3>
            <p class="muted small" style="margin-bottom:16px;">أكمل {{ $enrollment->progress }}% من الدورة — أنه الدورة بالكامل للحصول على الشهادة.</p>
            <div class="progress-bar">
                <div class="progress-fill" data-width="{{ $enrollment->progress }}"></div>
            </div>
        </div>
    @endforeach
</div>

@if ($certificates->isEmpty() && $enrollments->isEmpty())
    <div class="empty-state">
        <span class="empty-state-icon">🎖️</span>
        لم تشترك في أي دورة بعد لتحصل على شهادة.
    </div>
@endif

@endsection
