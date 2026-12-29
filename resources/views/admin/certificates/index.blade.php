@extends('layouts.admin')

@php($title = 'الشهادات')

@section('admin-content')

<div style="margin-bottom:20px;">
    <a href="{{ route('admin.certificates.create') }}" class="btn btn-primary">+ إصدار شهادة يدوياً</a>
</div>

@if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
@endif

<div class="panel" data-reveal>
    <table class="results-table">
        <thead>
            <tr>
                <th>الطالب</th>
                <th>الدورة</th>
                <th>المعلم</th>
                <th>النتيجة</th>
                <th>رقم الشهادة</th>
                <th>تاريخ الإصدار</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($certificates as $cert)
                <tr>
                    <td>{{ $cert->user->name }}</td>
                    <td>{{ $cert->course->title }}</td>
                    <td>{{ $cert->course->teacher->name }}</td>
                    <td>{{ $cert->score }}%</td>
                    <td style="direction:ltr; text-align:right;">{{ $cert->certificate_number }}</td>
                    <td>{{ $cert->issued_at->translatedFormat('j F Y') }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.certificates.destroy', $cert) }}" onsubmit="return confirm('حذف هذه الشهادة؟');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline" style="color:#ef4444;border-color:#ef4444;">حذف</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">
                    <div class="empty-state">
                        <span class="empty-state-icon">🎖️</span>
                        لا توجد شهادات مُصدرة بعد.
                    </div>
                </td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $certificates->links() }}
</div>

@endsection