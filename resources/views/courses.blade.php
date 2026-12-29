@extends('layouts.app')

@section('title', 'الدورات')

@section('content')
<section class="page-header" data-mood="indigo">
    <div class="container">
        <span class="eyebrow">الدورات</span>
        <h1>جميع الدورات</h1>
        <p class="muted">{{ $courses->count() }} دورة متاحة في مواد الثانوية العامة.</p>
    </div>
</section>

<section class="section" data-mood="cyan">
    <div class="container">
        <form class="filter-bar" method="GET">
            <div class="filter-tabs">
                <button type="submit" name="grade" value="all" class="{{ request('grade', 'all') === 'all' ? 'active' : '' }}">الكل</button>
                <button type="submit" name="grade" value="first" class="{{ request('grade') === 'first' ? 'active' : '' }}">الأول الثانوي</button>
                <button type="submit" name="grade" value="second" class="{{ request('grade') === 'second' ? 'active' : '' }}">الثاني الثانوي</button>
                <button type="submit" name="grade" value="third" class="{{ request('grade') === 'third' ? 'active' : '' }}">الثالث الثانوي</button>
            </div>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="ابحث عن دورة أو معلم...">
        </form>

        <div class="course-grid" data-reveal-group>
            @forelse ($courses as $course)
                <div class="course-card">
                    <div class="course-thumb" style="background: linear-gradient(135deg, {{ $course->teacher->color_from }}, {{ $course->teacher->color_to }})">
                        <span class="play-icon">▶</span>
                    </div>
                    <div class="course-body">
                        <span class="tag">{{ $course->subject }}</span>
                        <h3>{{ $course->title }}</h3>
                        <p class="muted">{{ $course->teacher->name }} • {{ $course->grade_label }}</p>
                        <div class="course-meta">
                            <span>{{ number_format($course->students_count) }} طالب</span>
                            <span>{{ $course->lessons_count }} درس</span>
                            <span>{{ $course->hours_count }} ساعة</span>
                        </div>
                        <div class="course-footer">
                            <span class="rating">★ {{ $course->rating }}</span>
                            <strong class="price">{{ $course->price }} جنيه</strong>
                        </div>
                        <a href="{{ route('checkout.show', ['type' => 'course', 'id' => $course->id]) }}" class="btn btn-primary btn-block">اشترك في الدورة</a>
                    </div>
                </div>
            @empty
                <p class="muted">لا توجد دورات مطابقة لبحثك.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
