<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Teacher;

class HomeController extends Controller
{
    public function index()
    {
        $teachers = Teacher::withCount('courses')->get();

        // "أشهر المواد" — only 4 featured courses on the homepage, one per teacher.
        $featuredCourses = Course::with('teacher')
            ->orderByDesc('rating')
            ->get()
            ->unique('teacher_id')
            ->take(4);

        $stats = [
            'success_rate' => 97,
            'courses_count' => Course::count(),
            'teachers_count' => Teacher::count(),
            'students_count' => 25000,
        ];

        return view('home', compact('teachers', 'featuredCourses', 'stats'));
    }
}
