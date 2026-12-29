@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')
<section class="hero" data-mood="indigo">
    <div class="container hero-grid">
        <div class="hero-copy" data-animate="hero-copy">
            <span class="eyebrow">منصة تعليمية متخصصة للثانوية العامة</span>
            <h1 class="word-reveal">
                <span class="word-line">
                    <span class="word">تعلّم</span>
                    <span class="word">بذكاء،</span>
                </span>
                <span class="word-line">
                    <span class="word">وحقّق</span>
                    <span class="word">أعلى</span>
                    <span class="word">الدرجات.</span>
                </span>
            </h1>
            <p class="lead">دروس تفاعلية، اختبارات ذكية، وشرح مبسط لجميع مواد الصف الأول والثاني والثالث الثانوي — على يد نخبة من أفضل {{ $stats['teachers_count'] }} معلمين في مصر.</p>
            <div class="hero-actions">
                <a href="{{ route('register') }}" class="btn btn-primary btn-lg">ابدأ الآن ←</a>
                <a href="{{ route('courses.index') }}" class="btn btn-outline btn-lg">استكشف المواد</a>
            </div>
        </div>
        <div class="hero-visual" data-animate="hero-visual">
            <div class="floating-card">
                <div class="card-row"><span class="dot green"></span> شرح المفهوم</div>
                <div class="card-row"><span class="dot green"></span> أمثلة محلولة</div>
                <div class="card-row">ملخص PDF</div>
                <div class="card-row">اختبار قصير</div>
                <div class="progress-mini">
                    <span>معدل التقدم في الوحدة</span>
                    <strong>78%</strong>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="stats-bar" data-animate="stats" data-mood="indigo">
    <div class="container stats-grid">
        <div class="stat"><strong>{{ $stats['success_rate'] }}%</strong><span>نسبة النجاح</span></div>
        <div class="stat"><strong>{{ $stats['courses_count'] }}+</strong><span>دورة</span></div>
        <div class="stat"><strong>{{ $stats['teachers_count'] }}</strong><span>معلم</span></div>
        <div class="stat"><strong>{{ number_format($stats['students_count']) }}+</strong><span>طالب</span></div>
    </div>
</section>

<section class="section" data-mood="cyan">
    <div class="container">
        <div class="section-head" data-reveal>
            <span class="eyebrow">اختر صفك</span>
            <h2>الصفوف الدراسية</h2>
            <p class="muted">محتوى مخصص لكل صف من صفوف المرحلة الثانوية.</p>
        </div>
        <div class="grade-grid" data-reveal-group>
            <a href="{{ route('courses.index', ['grade' => 'first']) }}" class="grade-card">
                <span class="grade-icon">🎓</span>
                <h3>الصف الأول الثانوي</h3>
                <p class="muted">مادة دراسية شاملة</p>
                <span class="link-arrow">استكشف المواد ←</span>
            </a>
            <a href="{{ route('courses.index', ['grade' => 'second']) }}" class="grade-card accent-2">
                <span class="grade-icon">🎓</span>
                <h3>الصف الثاني الثانوي</h3>
                <p class="muted">مادة دراسية شاملة</p>
                <span class="link-arrow">استكشف المواد ←</span>
            </a>
            <a href="{{ route('courses.index', ['grade' => 'third']) }}" class="grade-card accent-3">
                <span class="grade-icon">🎓</span>
                <h3>الصف الثالث الثانوي</h3>
                <p class="muted">مادة دراسية شاملة</p>
                <span class="link-arrow">استكشف المواد ←</span>
            </a>
        </div>
    </div>
</section>

<section class="section section-alt" data-mood="amber">
    <div class="container">
        <div class="section-head" data-reveal>
            <span class="eyebrow">المواد المميزة</span>
            <h2>أشهر المواد بين الطلاب</h2>
            <p class="muted">مادة واحدة مميزة من كل معلم من نخبتنا.</p>
        </div>
        <div class="course-grid" data-reveal-group>
            @foreach ($featuredCourses as $course)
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
            @endforeach
        </div>
    </div>
</section>

<section class="section" data-mood="cyan">
    <div class="container">
        <div class="section-head" data-reveal>
            <span class="eyebrow">لماذا نحن</span>
            <h2>لماذا يختارنا الطلاب؟</h2>
        </div>
        <div class="features-grid" data-reveal-group>
            <div class="feature"><span class="feature-icon">📹</span><h3>دروس مسجلة</h3><p class="muted">شاهد الدرس في أي وقت وبقدر ما تحتاج.</p></div>
            <div class="feature"><span class="feature-icon">⚡</span><h3>دروس تفاعلية</h3><p class="muted">شرح مبسط وتفاعلي بأدوات حديثة.</p></div>
            <div class="feature"><span class="feature-icon">🎓</span><h3>معلمون محترفون</h3><p class="muted">نخبة من أفضل المعلمين ذوي الخبرة الطويلة.</p></div>
            <div class="feature"><span class="feature-icon">📈</span><h3>متابعة التقدم</h3><p class="muted">تقارير تفصيلية عن أداءك وتوصيات ذكية.</p></div>
            <div class="feature"><span class="feature-icon">🏅</span><h3>شهادات معتمدة</h3><p class="muted">احصل على شهادة إتمام لكل دورة.</p></div>
            <div class="feature"><span class="feature-icon">📝</span><h3>اختبارات وتقييم</h3><p class="muted">بنك أسئلة ضخم واختبارات دورية.</p></div>
        </div>
    </div>
</section>

<section class="section section-alt" data-mood="indigo">
    <div class="container">
        <div class="section-head" data-reveal>
            <span class="eyebrow">أفضل المعلمين</span>
            <h2>نخبة من المعلمين</h2>
        </div>
        <div class="teacher-grid" data-reveal-group>
            @foreach ($teachers as $teacher)
                <a href="{{ route('teachers.show', $teacher) }}" class="teacher-card">
                    <div class="teacher-avatar" style="background: linear-gradient(135deg, {{ $teacher->color_from }}, {{ $teacher->color_to }})"></div>
                    <h3>{{ $teacher->name }}</h3>
                    <p class="muted">{{ $teacher->subject }}</p>
                    <span class="rating">★ {{ $teacher->rating }} · {{ number_format($teacher->students_count) }} طالب</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="cta-band" data-animate="cta" data-mood="amber">
    <div class="container cta-inner">
        <h2>جاهز لتبدأ رحلتك نحو التفوق؟</h2>
        <p>انضم إلى آلاف الطلاب الذين حققوا أعلى الدرجات مع منصتنا.</p>
        <a href="{{ route('register') }}" class="btn btn-light btn-lg">سجّل الآن مجاناً</a>
    </div>
</section>
@endsection
