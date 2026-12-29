@extends('layouts.admin')

@php($title = 'الطلاب')

@section('admin-content')

<form method="GET" class="filter-bar">
    <div></div>
    <input type="text" name="search" value="{{ $search }}" placeholder="ابحث بالاسم أو البريد الإلكتروني...">
</form>

<div class="panel" data-reveal>
    <table class="results-table">
        <thead>
            <tr>
                <th>الاسم</th>
                <th>البريد الإلكتروني</th>
                <th>الصف</th>
                <th>الدورات</th>
                <th>الشهادات</th>
                <th>تاريخ التسجيل</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($students as $student)
                <tr>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->grade_label }}</td>
                    <td>{{ $student->enrollments_count }}</td>
                    <td>{{ $student->certificates_count }}</td>
                    <td>{{ $student->created_at->translatedFormat('j F Y') }}</td>
                    <td><a href="{{ route('admin.students.show', $student) }}" class="btn btn-outline">عرض</a></td>
                </tr>
            @empty
                <tr><td colspan="7">
                    <div class="empty-state">
                        <span class="empty-state-icon">🧑‍🎓</span>
                        لا يوجد طلاب مطابقون.
                    </div>
                </td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $students->links() }}
</div>

@endsection