@extends('layouts.app')

@section('title', 'من نحن')

@section('content')
<section class="page-header" data-mood="indigo">
    <div class="container">
        <span class="eyebrow" data-reveal>من نحن</span>
        <h1 data-reveal>نصنع مستقبل التعليم في مصر</h1>
        <p class="muted" data-reveal>منصّة تعليمية أُسست ليتمكّن كل طالب من الوصول إلى تعليم عالي الجودة أينما كان.</p>
    </div>
</section>

<section class="section" data-mood="indigo">
    <div class="container">
        <div class="values-grid" data-reveal-group>
            <div class="value-card" data-reveal>
                <span class="value-icon">💙</span>
                <h3>قيمنا</h3>
                <p class="muted">الجودة، الشفافية، الابتكار، وخدمة الطالب أولاً.</p>
            </div>
            <div class="value-card" data-reveal>
                <span class="value-icon">👁️</span>
                <h3>رؤيتنا</h3>
                <p class="muted">أن نكون المنصة التعليمية الأولى في مصر والوطن العربي.</p>
            </div>
            <div class="value-card" data-reveal>
                <span class="value-icon">🎯</span>
                <h3>رسالتنا</h3>
                <p class="muted">توفير محتوى تعليمي عالي الجودة يتناسب مع احتياجات طلاب الثانوية.</p>
            </div>
        </div>
    </div>
</section>

<section class="section section-alt" data-mood="cyan">
    <div class="container">
        <div class="story-panel" data-reveal>
            <h2>قصتنا</h2>
            <p class="muted">بدأت منصّتي التعليمية عام 2020 بحلم بسيط: تسهيل رحلة الطالب المصري في المرحلة الثانوية، ومن هنا جمعنا نخبة من أفضل المعلمين وأدوات التعلم الحديثة لنقدّم تجربة تعليمية متكاملة — دروس تفاعلية، اختبارات ذكية، ومتابعة شخصية لكل طالب.</p>
        </div>

        <div class="stats-grid-2" data-reveal-group>
            @foreach ($stats as $stat)
                <div class="stat-block" data-reveal>
                    <span class="stat-icon">{{ $stat['icon'] }}</span>
                    <strong class="stat-value" data-count="{{ $stat['value'] }}" data-suffix="{{ $stat['suffix'] }}">0</strong>
                    <span class="muted">{{ $stat['label'] }}</span>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
