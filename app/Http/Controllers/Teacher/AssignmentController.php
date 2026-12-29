<?php

namespace App\Http\Controllers\Teacher;

use App\Models\Assignment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AssignmentController extends TeacherBaseController
{
    public function index()
    {
        $assignments = Assignment::whereIn('course_id', $this->teacherCourseIds())
            ->with('course')
            ->withCount([
                'submissions as pending_count' => fn ($q) => $q->where('status', 'submitted'),
                'submissions as graded_count' => fn ($q) => $q->where('status', 'graded'),
            ])
            ->orderByDesc('due_at')
            ->get();

        return view('teacher.assignments.index', compact('assignments'));
    }

    public function create()
    {
        $courses = $this->teacher()->courses;

        return view('teacher.assignments.form', ['courses' => $courses, 'assignment' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        Assignment::create($this->validated($request));

        return redirect()->route('teacher.assignments')->with('status', 'تم إنشاء الواجب بنجاح.');
    }

    public function edit(Assignment $assignment)
    {
        abort_unless($this->teacherCourseIds()->contains($assignment->course_id), 403);

        return view('teacher.assignments.form', ['courses' => $this->teacher()->courses, 'assignment' => $assignment]);
    }

    public function update(Request $request, Assignment $assignment): RedirectResponse
    {
        abort_unless($this->teacherCourseIds()->contains($assignment->course_id), 403);

        $assignment->update($this->validated($request));

        return redirect()->route('teacher.assignments')->with('status', 'تم تحديث الواجب بنجاح.');
    }

    public function destroy(Assignment $assignment): RedirectResponse
    {
        abort_unless($this->teacherCourseIds()->contains($assignment->course_id), 403);

        $assignment->delete();

        return back()->with('status', 'تم حذف الواجب.');
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'due_at' => ['required', 'date'],
            'max_score' => ['required', 'integer', 'min:1', 'max:1000'],
        ], [], [
            'course_id' => 'الدورة', 'title' => 'عنوان الواجب', 'description' => 'الوصف',
            'due_at' => 'موعد التسليم', 'max_score' => 'الدرجة الكلية',
        ]);

        abort_unless($this->teacherCourseIds()->contains((int) $data['course_id']), 403);

        return $data;
    }
}
