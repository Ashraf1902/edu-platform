<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Enrollment;
use Illuminate\Support\Str;

class ProgressService
{
    /**
     * Recompute an enrollment's progress from real lesson-completion data,
     * and auto-issue a certificate the moment it crosses 100%.
     */
    public function recalculate(Enrollment $enrollment): void
    {
        $course = $enrollment->course;
        $lessonIds = $course->lessons()->pluck('id');
        $totalLessons = $lessonIds->count();

        $completedCount = $totalLessons > 0
            ? $enrollment->user->lessonCompletions()->whereIn('lesson_id', $lessonIds)->count()
            : 0;

        $progress = $totalLessons > 0 ? (int) round($completedCount / $totalLessons * 100) : 0;

        $nextLesson = $course->lessons()
            ->whereNotIn('id', $enrollment->user->lessonCompletions()->pluck('lesson_id'))
            ->orderBy('order_index')
            ->first();

        $enrollment->update([
            'progress' => $progress,
            'next_lesson' => $nextLesson?->title ?? 'مراجعة نهائية',
        ]);

        if ($progress >= 100) {
            $this->issueCertificateIfMissing($enrollment);
        }
    }

    /**
     * Recalculate every student's progress for a course — used when a
     * teacher adds/removes a lesson, since the total lesson count changed
     * for everyone already enrolled.
     */
    public function recalculateForCourse(int $courseId): void
    {
        Enrollment::where('course_id', $courseId)->with('user', 'course')->get()
            ->each(fn (Enrollment $enrollment) => $this->recalculate($enrollment));
    }

    protected function issueCertificateIfMissing(Enrollment $enrollment): void
    {
        $alreadyIssued = Certificate::where('user_id', $enrollment->user_id)
            ->where('course_id', $enrollment->course_id)
            ->exists();

        if ($alreadyIssued) {
            return;
        }

        $user = $enrollment->user;
        $course = $enrollment->course;

        $testResults = $user->testResults()->with('test')
            ->whereHas('test', fn ($q) => $q->where('course_id', $course->id))
            ->get();

        $assignmentResults = $user->assignmentSubmissions()->with('assignment')
            ->where('status', 'graded')
            ->whereHas('assignment', fn ($q) => $q->where('course_id', $course->id))
            ->get();

        $testPercent = $testResults->isNotEmpty()
            ? $testResults->avg(fn ($r) => $r->test->total_marks > 0 ? $r->score / $r->test->total_marks * 100 : null)
            : null;

        $assignmentPercent = $assignmentResults->isNotEmpty()
            ? $assignmentResults->avg(fn ($r) => $r->assignment->max_score > 0 ? $r->score / $r->assignment->max_score * 100 : null)
            : null;

        $components = array_filter([$testPercent, $assignmentPercent], fn ($v) => $v !== null);
        $score = $components ? (int) round(array_sum($components) / count($components)) : 100;

        $certificate = Certificate::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'certificate_number' => 'MNS-'.now()->year.'-'.Str::upper(Str::random(6)),
            'score' => $score,
            'issued_at' => now(),
        ]);

        $user->notifyPlatform('🎓', 'مبروك! حصلت على شهادة', "أتممت دورة {$course->title} بنجاح.");
    }
}
