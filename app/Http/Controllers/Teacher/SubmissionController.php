<?php

namespace App\Http\Controllers\Teacher;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SubmissionController extends TeacherBaseController
{
    public function index(Assignment $assignment)
    {
        abort_unless($this->teacherCourseIds()->contains($assignment->course_id), 403);

        $assignment->load('course');
        $submissions = $assignment->submissions()->with('user')->orderByRaw("status = 'submitted' desc")->orderBy('submitted_at')->get();

        return view('teacher.submissions.index', compact('assignment', 'submissions'));
    }

    public function edit(AssignmentSubmission $submission)
    {
        $submission->load(['assignment.course', 'user']);

        abort_unless($this->teacherCourseIds()->contains($submission->assignment->course_id), 403);

        return view('teacher.submissions.grade', compact('submission'));
    }

    public function update(Request $request, AssignmentSubmission $submission): RedirectResponse
    {
        $submission->load('assignment');

        abort_unless($this->teacherCourseIds()->contains($submission->assignment->course_id), 403);

        $request->validate([
            'score' => ['required', 'integer', 'min:0', 'max:'.$submission->assignment->max_score],
            'feedback' => ['nullable', 'string', 'max:2000'],
        ], [], ['score' => 'الدرجة', 'feedback' => 'ملاحظات']);

        $submission->update([
            'status' => 'graded',
            'score' => $request->score,
            'feedback' => $request->feedback,
        ]);

        $submission->user->notifyPlatform(
            '✅',
            'تم تصحيح واجبك: '.$submission->assignment->title,
            "حصلت على {$request->score} / {$submission->assignment->max_score}"
        );

        return redirect()
            ->route('teacher.assignments.submissions', $submission->assignment)
            ->with('status', 'تم حفظ الدرجة وإرسال إشعار للطالب.');
    }
}
