@extends('layouts.teacher')

@php($title = 'الواجبات')

@section('teacher-content')

<div style="margin-bottom:20px;">
    <a href="{{ route('teacher.assignments.create') }}" class="btn btn-primary">+ إنشاء واجب جديد</a>
</div>

@if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
@endif

<div data-reveal-group>
    @forelse ($assignments as $assignment)
        <div class="list-card" data-reveal>
            <div>
                <h4 style="margin:0 0 4px;">{{ $assignment->title }}</h4>
                <div class="list-card-meta">
                    <span>{{ $assignment->course->subject }}</span>
                    <span>📅 موعد التسليم: {{ $assignment->due_at->translatedFormat('j F Y') }}</span>
                    <span>الدرجة الكلية: {{ $assignment->max_score }}</span>
                    @if ($assignment->pending_count > 0)
                        <span style="color:#f59e0b;font-weight:700;">{{ $assignment->pending_count }} بانتظار التصحيح</span>
                    @endif
                    <span class="muted">{{ $assignment->graded_count }} تم تصحيحه</span>
                </div>
            </div>
            <div style="display:flex; gap:8px;">
                <a href="{{ route('teacher.assignments.submissions', $assignment) }}" class="btn btn-primary">التسليمات</a>
                <a href="{{ route('teacher.assignments.edit', $assignment) }}" class="btn btn-outline">تعديل</a>
                <form method="POST" action="{{ route('teacher.assignments.destroy', $assignment) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذا الواجب؟');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline" style="color:#ef4444;border-color:#ef4444;">حذف</button>
                </form>
            </div>
        </div>
    @empty
        <div class="empty-state">
            <span class="empty-state-icon">📋</span>
            لا توجد واجبات بعد.
        </div>
    @endforelse
</div>

@endsection