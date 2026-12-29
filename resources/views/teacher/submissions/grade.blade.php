@extends('layouts.teacher')

@php($title = 'تصحيح الواجب')

@section('teacher-content')

<a href="{{ route('teacher.assignments.submissions', $submission->assignment) }}" class="back-link">→ العودة إلى التسليمات</a>

@if ($errors->any())
    <div class="alert alert-error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="panel" data-reveal style="max-width:700px;">
    <div class="panel-head">
        <div>
            <h2 style="margin:0 0 4px;">{{ $submission->assignment->title }}</h2>
            <p class="muted">{{ $submission->user->name }} · {{ $submission->assignment->course->title }}</p>
        </div>
        @if ($submission->status === 'graded')
            <span class="score-pill-badge">{{ $submission->score }} / {{ $submission->assignment->max_score }}</span>
        @endif
    </div>

    <div class="submission-block" style="margin:20px 0;">
        <h3>تسليم الطالب</h3>
        @if ($submission->file_path)
            <a href="{{ Storage::url($submission->file_path) }}" target="_blank" rel="noopener" class="btn btn-outline">📎 عرض الملف المُرفق</a>
        @else
            <p class="muted small">لم يرفق الطالب أي ملف.</p>
        @endif

        @if ($submission->notes)
            <p class="muted" style="margin-top:12px;">{{ $submission->notes }}</p>
        @endif

        <p class="muted small" style="margin-top:12px;">
            {{ $submission->submitted_at ? 'تم التسليم بتاريخ ' . $submission->submitted_at->translatedFormat('j F Y، h:i A') : 'لم يُسلَّم بعد' }}
        </p>
    </div>

    <form method="POST" action="{{ route('teacher.submissions.update', $submission) }}" class="auth-form">
        @csrf
        @method('PUT')

        <label>الدرجة (من {{ $submission->assignment->max_score }})
            <input type="number" name="score" value="{{ old('score', $submission->score) }}" min="0" max="{{ $submission->assignment->max_score }}" required>
        </label>

        <label>ملاحظات للطالب
            <textarea name="feedback" rows="4" placeholder="اكتب ملاحظاتك على حل الطالب...">{{ old('feedback', $submission->feedback) }}</textarea>
        </label>

        <button type="submit" class="btn btn-primary btn-lg">{{ $submission->status === 'graded' ? 'تحديث الدرجة' : 'حفظ الدرجة وإرسال إشعار للطالب' }}</button>
    </form>
</div>

@endsection