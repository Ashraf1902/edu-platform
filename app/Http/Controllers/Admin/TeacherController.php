<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::with('user')
            ->withCount('courses')
            ->get()
            ->map(function (Teacher $teacher) {
                $teacher->students_total = $teacher->courses()
                    ->withCount('enrollments')
                    ->get()
                    ->sum('enrollments_count');

                return $teacher;
            });

        return view('admin.teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('admin.teachers.form', ['teacher' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make('password'),
            'role' => 'teacher',
        ]);

        Teacher::create([
            'user_id' => $user->id,
            'name' => $data['name'],
            'subject' => $data['subject'],
            'bio' => $data['bio'],
            'experience_years' => $data['experience_years'] ?? 0,
            'color_from' => $data['color_from'],
            'color_to' => $data['color_to'],
        ]);

        return redirect()->route('admin.teachers')->with('status', 'تم إنشاء حساب المعلم بنجاح — كلمة المرور المبدئية: password');
    }

    public function edit(Teacher $teacher)
    {
        $teacher->load(['user', 'courses']);

        return view('admin.teachers.form', ['teacher' => $teacher]);
    }

    public function update(Request $request, Teacher $teacher): RedirectResponse
    {
        $data = $this->validated($request, $teacher->user_id);

        $teacher->user->update(['name' => $data['name'], 'email' => $data['email']]);
        $teacher->update([
            'name' => $data['name'],
            'subject' => $data['subject'],
            'bio' => $data['bio'],
            'experience_years' => $data['experience_years'] ?? 0,
            'color_from' => $data['color_from'],
            'color_to' => $data['color_to'],
        ]);

        return redirect()->route('admin.teachers')->with('status', 'تم تحديث بيانات المعلم بنجاح.');
    }

    public function destroy(Teacher $teacher): RedirectResponse
    {
        $hasStudents = $teacher->courses()->whereHas('enrollments')->exists();

        abort_if($hasStudents, 403, 'لا يمكن حذف معلم لديه طلاب مشتركون في دوراته.');

        $teacher->user?->delete();
        $teacher->delete();

        return redirect()->route('admin.teachers')->with('status', 'تم حذف حساب المعلم.');
    }

    protected function validated(Request $request, ?int $ignoreUserId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'.($ignoreUserId ? ','.$ignoreUserId : '')],
            'subject' => ['required', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'experience_years' => ['nullable', 'integer', 'min:0', 'max:60'],
            'color_from' => ['required', 'string', 'max:7'],
            'color_to' => ['required', 'string', 'max:7'],
        ], [], [
            'name' => 'الاسم', 'email' => 'البريد الإلكتروني', 'subject' => 'المادة',
            'bio' => 'نبذة تعريفية', 'experience_years' => 'سنوات الخبرة',
            'color_from' => 'اللون الأول', 'color_to' => 'اللون الثاني',
        ]);
    }
}
