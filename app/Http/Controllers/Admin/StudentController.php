<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $students = User::where('role', 'student')
            ->withCount('enrollments', 'certificates')
            ->when($search, fn ($q) => $q->where(fn ($w) => $w->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%")))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.students.index', compact('students', 'search'));
    }

    public function show(User $student)
    {
        abort_unless($student->role === 'student', 404);

        $student->load(['enrollments.course.teacher', 'certificates.course']);

        return view('admin.students.show', compact('student'));
    }
}
