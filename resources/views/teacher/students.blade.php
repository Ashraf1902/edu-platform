@extends('layouts.teacher')

@php($title = 'الطلاب')

@section('teacher-content')

<div class="tab-bar">
    <a href="{{ route('teacher.students') }}" class="{{ ! $filterCourseId ? 'active' : '' }}">الكل</a>
    @foreach ($courses as $course)
        <a href="{{ route('teacher.students', ['course' => $course->id]) }}" class="{{ (string) $filterCourseId === (string) $course->id ? 'active' : '' }}">{{ $course->title }}</a>
    @endforeach
</div>

<div class="panel" data-reveal>
    <table class="results-table">
        <thead>
            <tr>
                <th>الطالب</th>
                <th>الصف</th>
                <th>الدورة</th>
                <th>التقدم</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($enrollments as $enrollment)
                <tr>
                    <td>{{ $enrollment->user->name }}</td>
                    <td>{{ $enrollment->user->grade_label }}</td>
                    <td>{{ $enrollment->course->title }}</td>
                    <td>
                        <span class="progress-badge">{{ $enrollment->progress }}%</span>
                    </td>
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