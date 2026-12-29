@extends('layouts.dashboard')

@php($title = 'النتائج')

@section('dashboard-content')

@forelse ($byCourse as $row)
    <div class="panel result-course-panel" data-reveal>
        <div class="result-course-head">
            <h3 style="margin:0;">{{ $row['course']->title }}</h3>
            <span class="progress-badge">{{ $row['progress'] }}% تقدم</span>
        </div>

        <div class="result-metrics">
            <div class="result-metric">
                <strong>{{ $row['test_avg'] !== null ? $row['test_avg'] . '%' : '—' }}</strong>
                <span class="muted small">متوسط الاختبارات</span>
            </div>
            <div class="result-metric">
                <strong>{{ $row['assignment_avg'] !== null ? $row['assignment_avg'] . '%' : '—' }}</strong>
                <span class="muted small">متوسط الواجبات</span>
            </div>
            <div class="result-metric">
                <strong>{{ $row['progress'] }}%</strong>
                <span class="muted small">نسبة إتمام الدورة</span>
            </div>
        </div>

        @if ($row['test_results']->isNotEmpty() || $row['assignment_results']->isNotEmpty())
            <table class="results-table">
                <thead>
                    <tr>
                        <th>البند</th>
                        <th>النوع</th>
                        <th>الدرجة</th>
                        <th>التاريخ</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($row['test_results'] as $result)
                        <tr>
                            <td>{{ $result->test->title }}</td>
                            <td>اختبار</td>
                            <td>{{ $result->score }} / {{ $result->test->total_marks }}</td>
                            <td>{{ $result->taken_at?->translatedFormat('j F Y') }}</td>
                            <td><a href="{{ route('dashboard.tests.show', $result->test) }}" class="btn btn-outline">عرض النتيجة</a></td>
                        </tr>
                    @endforeach
                    @foreach ($row['assignment_results'] as $result)
                        <tr>
                            <td>{{ $result->assignment->title }}</td>
                            <td>واجب</td>
                            <td>{{ $result->score }} / {{ $result->assignment->max_score }}</td>
                            <td>{{ $result->submitted_at?->translatedFormat('j F Y') }}</td>
                            <td>—</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="muted">لا توجد نتائج مسجلة بعد في هذه الدورة.</p>
        @endif
    </div>
@empty
    <div class="empty-state">
        <span class="empty-state-icon">📈</span>
        لا توجد نتائج بعد. اشترك في دورة لتبدأ رحلتك.
    </div>
@endforelse

@endsection