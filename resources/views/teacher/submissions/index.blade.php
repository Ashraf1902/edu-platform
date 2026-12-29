@extends('layouts.teacher')

@php($title = 'تسليمات: ' . $assignment->title)

@section('teacher-content')

<a href="{{ route('teacher.assignments') }}" class="back-link">→ العودة إلى الواجبات</a>

@if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
@endif

<div class="panel" data-reveal>
    <div class="panel-head">
        <div>
            <h2 style="margin:0 0 4px;">{{ $assignment->title }}</h2>
            <p class="muted">{{ $assignment->course->title }} · الدرجة الكلية {{ $assignment->max_score }}</p>
        </div>
    </div>

    <table class="results-table">
        <thead>
            <tr>
                <th>الطالب</th>
                <th>الحالة</th>
                <th>تاريخ التسليم</th>
                <th>الدرجة</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($submissions as $submission)
                <tr>
                    <td>{{ $submission->user->name }}</td>
                    <td>
                        @if ($submission->status === 'graded')
                            <span class="badge-status graded">تم التصحيح</span>
                        @else
                            <span class="badge-status submitted">بانتظار التصحيح</span>
                        @endif
                    </td>
                    <td>{{ $submission->submitted_at?->translatedFormat('j F Y') ?? '—' }}</td>
                    <td>{{ $submission->status === 'graded' ? $submission->score . ' / ' . $assignment->max_score : '—' }}</td>
                    <td><a href="{{ route('teacher.submissions.grade', $submission) }}" class="btn btn-primary">{{ $submission->status === 'graded' ? 'مراجعة' : 'تصحيح' }}</a></td>
                </tr>
            @empty
                <tr><td colspan="5">
                    <div class="empty-state">
                        <span class="empty-state-icon">📋</span>
                        لم يسلّم أي طالب هذا الواجب بعد.
                    </div>
                </td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection