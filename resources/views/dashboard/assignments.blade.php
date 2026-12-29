@extends('layouts.dashboard')

@php($title = 'الواجبات')

@section('dashboard-content')

<div class="tab-bar">
    <a href="{{ route('dashboard.assignments') }}" class="{{ $filter === 'all' ? 'active' : '' }}">الكل</a>
    <a href="{{ route('dashboard.assignments', ['filter' => 'pending']) }}" class="{{ $filter === 'pending' ? 'active' : '' }}">لم تُسلَّم</a>
    <a href="{{ route('dashboard.assignments', ['filter' => 'submitted']) }}" class="{{ $filter === 'submitted' ? 'active' : '' }}">بانتظار التصحيح</a>
    <a href="{{ route('dashboard.assignments', ['filter' => 'graded']) }}" class="{{ $filter === 'graded' ? 'active' : '' }}">تم التصحيح</a>
</div>

<div data-reveal-group>
    @forelse ($assignments as $assignment)
        <a href="{{ route('dashboard.assignments.show', $assignment) }}" class="list-card" data-reveal style="text-decoration:none;">
            <div>
                <h4 style="margin:0 0 4px;">{{ $assignment->title }}</h4>
                <p class="muted small" style="margin:0 0 8px;">{{ $assignment->description }}</p>
                <div class="list-card-meta">
                    <span>{{ $assignment->course->subject }}</span>
                    <span>📅 موعد التسليم: {{ $assignment->due_at->translatedFormat('j F Y') }}</span>
                    <span>الدرجة الكلية: {{ $assignment->max_score }}</span>
                </div>
            </div>

            @if ($assignment->status_key === 'graded')
                <span class="score-pill-badge">{{ $assignment->submission->score }} / {{ $assignment->max_score }}</span>
            @elseif ($assignment->status_key === 'submitted')
                <span class="badge-status submitted">بانتظار التصحيح</span>
            @elseif ($assignment->due_at->isFuture())
                <span class="badge-status pending">لم يُسلَّم بعد</span>
            @else
                <span class="badge-status pending">متأخر</span>
            @endif
        </a>
    @empty
        <div class="empty-state">
            <span class="empty-state-icon">📋</span>
            لا توجد واجبات مطابقة لهذا الفلتر.
        </div>
    @endforelse
</div>

@endsection