@extends('layouts.dashboard')

@php($title = $assignment->title)

@section('dashboard-content')

<a href="{{ route('dashboard.assignments') }}" class="back-link">→ العودة إلى الواجبات</a>

@if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="panel" data-reveal>
    <div class="panel-head">
        <div>
            <h1 style="margin:0 0 6px;">{{ $assignment->title }}</h1>
            <p class="muted">{{ $assignment->course->subject }} · {{ $assignment->course->title }}</p>
        </div>
        @if ($submission?->status === 'graded')
            <span class="score-pill-badge">{{ $submission->score }} / {{ $assignment->max_score }}</span>
        @endif
    </div>

    <p style="margin:16px 0;">{{ $assignment->description }}</p>

    <div class="list-card-meta" style="margin-bottom:24px;">
        <span>📅 موعد التسليم: {{ $assignment->due_at->translatedFormat('l j F Y، h:i A') }}</span>
        <span>الدرجة الكلية: {{ $assignment->max_score }}</span>
    </div>

    @if ($submission?->status === 'graded')
        {{-- Graded: read-only review --}}
        <div class="submission-block">
            <h3>تسليمك</h3>
            @if ($submission->file_path)
                <a href="{{ Storage::url($submission->file_path) }}" target="_blank" rel="noopener" class="btn btn-outline">📎 عرض الملف المُرفق</a>
            @endif
            @if ($submission->notes)
                <p class="muted" style="margin-top:12px;">{{ $submission->notes }}</p>
            @endif
            <p class="muted small" style="margin-top:12px;">تم التسليم بتاريخ {{ $submission->submitted_at->translatedFormat('j F Y، h:i A') }}</p>
        </div>

        <div class="submission-block" style="margin-top:16px;">
            <h3>تقييم المعلم</h3>
            <div class="result-metric" style="display:inline-block;margin-bottom:12px;">
                <strong>{{ $submission->score }} / {{ $assignment->max_score }}</strong>
                <span class="muted small">الدرجة</span>
            </div>
            @if ($submission->feedback)
                <p class="muted">{{ $submission->feedback }}</p>
            @else
                <p class="muted">لا توجد ملاحظات إضافية من المعلم.</p>
            @endif
        </div>

    @elseif ($submission?->status === 'submitted')
        {{-- Submitted, awaiting grading --}}
        <div class="submission-block">
            <h3>تم التسليم ✓</h3>
            @if ($submission->file_path)
                <a href="{{ Storage::url($submission->file_path) }}" target="_blank" rel="noopener" class="btn btn-outline">📎 عرض الملف المُرفق</a>
            @endif
            @if ($submission->notes)
                <p class="muted" style="margin-top:12px;">{{ $submission->notes }}</p>
            @endif
            <p class="muted small" style="margin-top:12px;">تم التسليم بتاريخ {{ $submission->submitted_at->translatedFormat('j F Y، h:i A') }} — بانتظار تصحيح المعلم.</p>
        </div>

        <h3 style="margin-top:24px;">تعديل التسليم</h3>
        <p class="muted small" style="margin-bottom:16px;">يمكنك رفع ملف جديد أو تعديل ملاحظاتك قبل أن يبدأ المعلم بالتصحيح.</p>
        @include('dashboard.partials.assignment-form')

    @else
        {{-- Not submitted yet --}}
        <h3>تسليم الواجب</h3>
        <p class="muted small" style="margin-bottom:16px;">أرفق ملف الحل (PDF أو صورة أو Word) و/أو اكتب ملاحظة، ثم اضغط "تسليم الواجب".</p>
        @include('dashboard.partials.assignment-form')
    @endif
</div>

@endsection