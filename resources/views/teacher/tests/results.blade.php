@extends('layouts.teacher')

@php($title = 'نتائج: ' . $test->title)

@section('teacher-content')

<a href="{{ route('teacher.tests') }}" class="back-link">→ العودة إلى الاختبارات</a>

<div class="panel" data-reveal>
    <div class="panel-head">
        <div>
            <h2 style="margin:0 0 4px;">{{ $test->title }}</h2>
            <p class="muted">{{ $test->course->title }} · الدرجة الكلية {{ $test->total_marks }}</p>
        </div>
    </div>

    <div class="result-metrics">
        <div class="result-metric">
            <strong>{{ $average ?? '—' }}</strong>
            <span class="muted small">متوسط الدرجات</span>
        </div>
        <div class="result-metric">
            <strong>{{ $highest ?? '—' }}</strong>
            <span class="muted small">أعلى درجة</span>
        </div>
        <div class="result-metric">
            <strong>{{ $lowest ?? '—' }}</strong>
            <span class="muted small">أقل درجة</span>
        </div>
    </div>

    <table class="results-table">
        <thead>
            <tr>
                <th>الطالب</th>
                <th>الدرجة</th>
                <th>تاريخ الأداء</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($results as $result)
                <tr>
                    <td>{{ $result->user->name }}</td>
                    <td>{{ $result->score }} / {{ $test->total_marks }}</td>
                    <td>{{ $result->taken_at?->translatedFormat('j F Y') ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="3">
                    <div class="empty-state">
                        <span class="empty-state-icon">📝</span>
                        لم يؤدِ أي طالب هذا الاختبار بعد.
                    </div>
                </td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection