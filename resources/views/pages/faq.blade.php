@extends('layouts.app')

@section('title', 'الأسئلة الشائعة')

@section('content')
<section class="page-header" data-mood="indigo">
    <div class="container">
        <span class="eyebrow" data-reveal>الأسئلة الشائعة</span>
        <h1 data-reveal>نجيب على كل استفساراتك</h1>
        <p class="muted" data-reveal>أهم الأسئلة التي تصلنا من الطلاب وأولياء الأمور.</p>
    </div>
</section>

<section class="section" data-mood="indigo">
    <div class="container narrow">
        <div class="accordion" data-reveal-group>
            @foreach ($faqs as $i => $faq)
                <div class="accordion-item {{ $i === 0 ? 'open' : '' }}" data-reveal>
                    <button type="button" class="accordion-trigger">
                        <span>{{ $faq['q'] }}</span>
                        <span class="accordion-icon">⌄</span>
                    </button>
                    <div class="accordion-panel">
                        <p class="muted">{{ $faq['a'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
