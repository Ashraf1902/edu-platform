@extends('layouts.admin')

@php($title = 'المعلمون')

@section('admin-content')

<div style="margin-bottom:20px;">
    <a href="{{ route('admin.teachers.create') }}" class="btn btn-primary">+ إضافة معلم جديد</a>
</div>

@if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
@endif

<div class="teacher-grid" data-reveal-group>
    @forelse ($teachers as $teacher)
        <div class="teacher-card" data-reveal>
            <div class="teacher-avatar" style="background: linear-gradient(135deg, {{ $teacher->color_from }}, {{ $teacher->color_to }});"></div>
            <h3>{{ $teacher->name }}</h3>
            <p class="muted">{{ $teacher->subject }}</p>
            <span class="rating">★ {{ $teacher->rating }} · {{ $teacher->students_total }} طالب</span>
            <p class="muted small">{{ $teacher->courses_count }} دورة · {{ $teacher->user->email ?? '—' }}</p>
            <div style="display:flex; gap:8px; margin-top:14px;">
                <a href="{{ route('admin.teachers.edit', $teacher) }}" class="btn btn-outline" style="flex:1;">تعديل</a>
                @if ($teacher->students_total === 0)
                    <form method="POST" action="{{ route('admin.teachers.destroy', $teacher) }}" onsubmit="return confirm('حذف حساب هذا المعلم؟');" style="flex:1;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline btn-block" style="color:#ef4444;border-color:#ef4444;">حذف</button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <div class="empty-state">
            <span class="empty-state-icon">🧑‍🏫</span>
            لا يوجد معلمون بعد.
        </div>
    @endforelse
</div>

@endsection