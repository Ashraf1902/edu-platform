<?php

namespace App\Http\Controllers;

use App\Models\Teacher;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::withCount('courses')->get();

        return view('teachers', compact('teachers'));
    }

    public function show(Teacher $teacher)
    {
        $teacher->load('courses');

        return view('teacher-profile', compact('teacher'));
    }
}
