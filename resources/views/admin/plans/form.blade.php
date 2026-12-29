@extends('layouts.admin')

@php($title = $plan ? 'تعديل الخطة' : 'إضافة خطة جديدة')

@section('admin-content')

<a href="{{ route('admin.plans') }}" class="back-link">→ العودة إلى الخطط</a>

@if ($errors->any())
    <div class="alert alert-error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="panel" data-reveal style="max-width:640px;">
    <form method="POST" action="{{ $plan ? route('admin.plans.update', $plan) : route('admin.plans.store') }}" class="auth-form">
        @csrf
        @if ($plan) @method('PUT') @endif

        <label>اسم الخطة
            <input type="text" name="name" value="{{ old('name', $plan->name ?? '') }}" required>
        </label>

        <label>السعر (جنيه)
            <input type="number" name="price" value="{{ old('price', $plan->price ?? '') }}" min="0" step="0.01" required>
        </label>

        <label>وصف المدة (مثال: "3 شهور")
            <input type="text" name="period_label" value="{{ old('period_label', $plan->period_label ?? '') }}" required>
        </label>

        <label>عدد الأشهر
            <input type="number" name="period_months" value="{{ old('period_months', $plan->period_months ?? 1) }}" min="1" required>
        </label>

        <label>نسبة الخصم (اختياري)
            <input type="number" name="discount_percent" value="{{ old('discount_percent', $plan->discount_percent ?? 0) }}" min="0" max="100">
        </label>

        <label>ترتيب العرض
            <input type="number" name="order_index" value="{{ old('order_index', $plan->order_index ?? 1) }}" min="1" required>
        </label>

        <label>المزايا (كل ميزة في سطر منفصل)
            <textarea name="features" rows="5" required>{{ old('features', $plan ? implode("\n", $plan->features) : '') }}</textarea>
        </label>

        <label class="checkbox-row">
            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $plan->is_featured ?? false) ? 'checked' : '' }}>
            إبراز هذه الخطة كـ "الأكثر شيوعاً"
        </label>

        <button type="submit" class="btn btn-primary btn-lg">{{ $plan ? 'حفظ التغييرات' : 'إنشاء الخطة' }}</button>
    </form>
</div>

@endsection