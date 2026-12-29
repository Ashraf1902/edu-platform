@extends('layouts.app')

@section('title', 'المعلمون')

@section('content')
<section class="page-header" data-mood="indigo">
    <div class="container">
        <span class="eyebrow">المعلمون</span>
        <h1>تعرّف على معلمي المنصة</h1>
        <p class="muted">نخبة من أفضل {{ $teachers->count() }} معلمين في مصر بخبرات طويلة ومنهجيات تدريس متطورة.</p>
    </div>
</section>

<section class="section" data-mood="cyan">
    <div class="container">
        <div class="teacher-grid" data-reveal-group>
            @foreach ($teachers as $teacher)
                <a href="{{ route('teachers.show', $teacher) }}" class="teacher-card">
                    <div class="teacher-avatar" style="background: linear-gradient(135deg, {{ $teacher->color_from }}, {{ $teacher->color_to }})"></div>
                    <h3>{{ $teacher->name }}</h3>
                    <p class="muted">{{ $teacher->subject }}</p>
                    <span class="rating">★ {{ $teacher->rating }} · {{ number_format($teacher->students_count) }} طالب</span>
                    <p class="muted small">{{ $teacher->experience_years }} سنوات خبرة · {{ $teacher->courses_count }} دورة</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
