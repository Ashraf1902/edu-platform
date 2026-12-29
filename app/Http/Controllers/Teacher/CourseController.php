<?php

namespace App\Http\Controllers\Teacher;

use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CourseController extends TeacherBaseController
{
    public function index()
    {
        $courses = $this->teacher()->courses()
            ->withCount(['enrollments', 'lessons', 'assignments', 'tests'])
            ->get()
            ->map(function ($course) {
                $course->avg_progress = (int) round($course->enrollments()->avg('progress') ?? 0);

                return $course;
            });

        return view('teacher.courses.index', compact('courses'));
    }

    public function create()
    {
        return view('teacher.courses.form', ['course' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['teacher_id'] = $this->teacher()->id;

        Course::create($data);

        return redirect()->route('teacher.courses')->with('status', 'تم إنشاء الدورة بنجاح.');
    }

    public function edit(Course $course)
    {
        abort_unless($this->teacherCourseIds()->contains($course->id), 403);

        return view('teacher.courses.form', ['course' => $course]);
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        abort_unless($this->teacherCourseIds()->contains($course->id), 403);

        $course->update($this->validated($request));

        return redirect()->route('teacher.courses')->with('status', 'تم تحديث بيانات الدورة بنجاح.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        abort_unless($this->teacherCourseIds()->contains($course->id), 403);

        abort_if($course->enrollments()->exists(), 403, 'لا يمكن حذف دورة يوجد بها طلاب مشتركون بالفعل.');

        $course->delete();

        return redirect()->route('teacher.courses')->with('status', 'تم حذف الدورة.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'grade' => ['required', 'in:first,second,third'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0'],
        ], [], [
            'title' => 'عنوان الدورة', 'subject' => 'المادة', 'grade' => 'الصف الدراسي',
            'description' => 'الوصف', 'price' => 'السعر',
        ]);
    }
}
