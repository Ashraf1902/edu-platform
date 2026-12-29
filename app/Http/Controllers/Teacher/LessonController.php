<?php

namespace App\Http\Controllers\Teacher;

use App\Models\Lesson;
use App\Services\ProgressService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LessonController extends TeacherBaseController
{
    public function index()
    {
        $lessons = Lesson::whereIn('course_id', $this->teacherCourseIds())
            ->with('course')
            ->orderBy('course_id')
            ->orderBy('order_index')
            ->get()
            ->groupBy(fn (Lesson $lesson) => $lesson->course->title);

        return view('teacher.lessons.index', compact('lessons'));
    }

    public function create()
    {
        $courses = $this->teacher()->courses;

        return view('teacher.lessons.form', ['courses' => $courses, 'lesson' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        Lesson::create($data);

        $lesson = Lesson::create($data);

        (new ProgressService)->recalculateForCourse($lesson->course_id);

        return redirect()->route('teacher.lessons')->with('status', 'تم إضافة الدرس بنجاح.');
    }

    public function edit(Lesson $lesson)
    {
        abort_unless($this->teacherCourseIds()->contains($lesson->course_id), 403);

        return view('teacher.lessons.form', ['courses' => $this->teacher()->courses, 'lesson' => $lesson]);
    }

    public function update(Request $request, Lesson $lesson): RedirectResponse
    {
        abort_unless($this->teacherCourseIds()->contains($lesson->course_id), 403);

        $lesson->update($this->validated($request));

        return redirect()->route('teacher.lessons')->with('status', 'تم تحديث الدرس بنجاح.');
    }

    public function destroy(Lesson $lesson): RedirectResponse
    {
        abort_unless($this->teacherCourseIds()->contains($lesson->course_id), 403);

        $courseId = $lesson->course_id;
        $lesson->delete();

        (new ProgressService)->recalculateForCourse($courseId);

        return back()->with('status', 'تم حذف الدرس.');
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'title' => ['required', 'string', 'max:255'],
            'order_index' => ['required', 'integer', 'min:1'],
            'duration_minutes' => ['required', 'integer', 'min:1'],
            'video_url' => ['nullable', 'url', 'max:500'],
            'pdf_url' => ['nullable', 'url', 'max:500'],
            'is_preview' => ['nullable', 'boolean'],
        ], [], [
            'course_id' => 'الدورة', 'title' => 'عنوان الدرس', 'order_index' => 'الترتيب',
            'duration_minutes' => 'المدة بالدقائق', 'video_url' => 'رابط الفيديو', 'pdf_url' => 'رابط الملف',
        ]);

        abort_unless($this->teacherCourseIds()->contains((int) $data['course_id']), 403);

        $data['is_preview'] = $request->boolean('is_preview');

        return $data;
    }
}
