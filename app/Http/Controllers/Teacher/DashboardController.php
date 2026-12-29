<?php

namespace App\Http\Controllers\Teacher;

use App\Models\AssignmentSubmission;
use App\Models\Enrollment;
use App\Models\Test;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class DashboardController extends TeacherBaseController
{
    public function index()
    {
        $teacher = $this->teacher();
        $courseIds = $this->teacherCourseIds();

        $studentsCount = Enrollment::whereIn('course_id', $courseIds)->distinct()->count('user_id');

        $pendingSubmissions = AssignmentSubmission::whereHas(
            'assignment',
            fn ($q) => $q->whereIn('course_id', $courseIds)
        )->where('status', 'submitted')->with(['user', 'assignment.course'])->latest('submitted_at')->get();

        $upcomingTests = Test::whereIn('course_id', $courseIds)
            ->where('scheduled_at', '>=', now())
            ->with('course')
            ->orderBy('scheduled_at')
            ->take(5)
            ->get();

        $stats = [
            'courses_count' => $courseIds->count(),
            'students_count' => $studentsCount,
            'pending_grading' => $pendingSubmissions->count(),
            'upcoming_tests' => $upcomingTests->count(),
        ];

        return view('teacher.index', compact('teacher', 'stats', 'pendingSubmissions', 'upcomingTests'));
    }

    // public function courses()
    // {
    //     $courses = $this->teacher()->courses()
    //         ->withCount(['enrollments', 'lessons', 'assignments', 'tests'])
    //         ->get()
    //         ->map(function ($course) {
    //             $course->avg_progress = (int) round($course->enrollments()->avg('progress') ?? 0);

    //             return $course;
    //         });

    //     return view('teacher.courses', compact('courses'));
    // }

    public function students(Request $request)
    {
        $courseIds = $this->teacherCourseIds();
        $filterCourseId = $request->get('course');

        $enrollments = Enrollment::whereIn('course_id', $courseIds)
            ->when($filterCourseId, fn ($q) => $q->where('course_id', $filterCourseId))
            ->with(['user', 'course'])
            ->orderByDesc('progress')
            ->get();

        $courses = $this->teacher()->courses;

        return view('teacher.students', compact('enrollments', 'courses', 'filterCourseId'));
    }

    public function profile()
    {
        return view('teacher.profile', ['teacher' => $this->teacher(), 'user' => Auth::user()]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $teacher = $this->teacher();
        $user = Auth::user();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'experience_years' => ['nullable', 'integer', 'min:0', 'max:60'],
        ], [], [
            'name' => 'الاسم', 'phone' => 'رقم الهاتف', 'bio' => 'نبذة تعريفية', 'experience_years' => 'سنوات الخبرة',
        ]);

        $user->update(['phone' => $request->phone]);
        $teacher->update([
            'name' => $request->name,
            'bio' => $request->bio,
            'experience_years' => $request->experience_years ?? $teacher->experience_years,
        ]);

        return back()->with('status', 'تم تحديث بياناتك بنجاح.');
    }

    public function settings()
    {
        return view('teacher.settings');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ], [], [
            'current_password' => 'كلمة المرور الحالية',
            'password' => 'كلمة المرور الجديدة',
        ]);

        Auth::user()->update(['password' => Hash::make($request->password)]);

        return back()->with('status', 'تم تغيير كلمة المرور بنجاح.');
    }
}
