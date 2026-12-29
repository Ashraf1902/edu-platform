@extends('layouts.app')

@section('title', $teacher->name)

@section('content')
<section class="page-header" data-mood="indigo">
    <div class="container teacher-header">
        <div class="teacher-avatar lg" style="background: linear-gradient(135deg, {{ $teacher->color_from }}, {{ $teacher->color_to }})"></div>
        <div>
            <h1>{{ $teacher->name }}</h1>
            <p class="muted">{{ $teacher->subject }} · {{ $teacher->experience_years }} سنوات خبرة</p>
            <span class="rating">★ {{ $teacher->rating }} · {{ number_format($teacher->students_count) }} طالب</span>
        </div>
    </div>
</section>

<section class="section" data-mood="cyan">
    <div class="container">
        <p class="lead">{{ $teacher->bio }}</p>

        <h2 class="mt">دورات {{ $teacher->name }}</h2>
        <div class="course-grid" data-reveal-group>
            @foreach ($teacher->courses as $course)
                <div class="course-card">
                    <div class="course-thumb" style="background: linear-gradient(135deg, {{ $teacher->color_from }}, {{ $teacher->color_to }})">
                        <span class="play-icon">▶</span>
                    </div>
                    <div class="course-body">
                        <span class="tag">{{ $course->subject }}</span>
                        <h3>{{ $course->title }}</h3>
                        <p class="muted">{{ $course->grade_label }}</p>
                        <div class="course-footer">
                            <span class="rating">★ {{ $course->rating }}</span>
                            <strong class="price">{{ $course->price }} جنيه</strong>
                        </div>
                        <a href="{{ route('checkout.show', ['type' => 'course', 'id' => $course->id]) }}" class="btn btn-primary btn-block">اشترك في الدورة</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
