@extends('layouts.teacher')

@php($title = 'الاختبارات')

@section('teacher-content')

<div style="margin-bottom:20px;">
    <a href="{{ route('teacher.tests.create') }}" class="btn btn-primary">+ إنشاء اختبار جديد</a>
</div>

@if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
@endif

<div data-reveal-group>
    @forelse ($tests as $test)
        <div class="list-card" data-reveal>
            <div>
                <h4 style="margin:0 0 4px;">{{ $test->title }}</h4>
                <div class="list-card-meta">
                    <span>{{ $test->course->subject }}</span>
                    <span>{{ $test->type === 'exam' ? 'امتحان' : 'اختبار قصير' }}</span>
                    <span>📅 {{ $test->scheduled_at->translatedFormat('j F Y') }}</span>
                    <span>{{ $test->questions_count }} سؤال</span>
                    <span>{{ $test->results_count }} طالب أجرى الاختبار</span>
                </div>
            </div>
            <div style="display:flex; gap:8px;">
                <a href="{{ route('teacher.tests.questions', $test) }}" class="btn btn-primary">الأسئلة</a>
                <a href="{{ route('teacher.tests.results', $test) }}" class="btn btn-outline">النتائج</a>
                <a href="{{ route('teacher.tests.edit', $test) }}" class="btn btn-outline">تعديل</a>
                <form method="POST" action="{{ route('teacher.tests.destroy', $test) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذا الاختبار؟ سيتم حذف جميع أسئلته ونتائجه.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline" style="color:#ef4444;border-color:#ef4444;">حذف</button>
                </form>
            </div>
        </div>
    @empty
        <div class="empty-state">
            <span class="empty-state-icon">📝</span>
            لا توجد اختبارات بعد.
        </div>
    @endforelse
</div>

@endsection