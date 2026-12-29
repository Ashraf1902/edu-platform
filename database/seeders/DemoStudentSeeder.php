<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use App\Services\ProgressService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoStudentSeeder extends Seeder
{
    public function run(): void
    {
        $student = User::create([
            'name' => 'أحمد محمود',
            'email' => 'student@demo.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'grade' => 'third',
            'phone' => '01000000000',
        ]);

        // Target completion per course, in seed order (Math, Physics, Chemistry, English).
        // These just decide how many lessons get marked complete below — the
        // enrollment's actual stored `progress` and any certificate are then
        // computed for real by ProgressService, the same code path the live
        // app uses. Chemistry targets 100% so the Certificates page has
        // something to show.
        $targets = [68, 42, 100, 30];

        Course::with(['lessons', 'tests', 'assignments'])->get()->values()
            ->each(function (Course $course, $i) use ($student, $targets) {
                $pct = $targets[$i] ?? rand(20, 90);

                $enrollment = $student->enrollments()->create([
                    'course_id' => $course->id,
                    'progress' => 0,
                    'next_lesson' => $course->lessons->sortBy('order_index')->first()?->title ?? 'الدرس الأول',
                ]);

                // Mark a proportional number of lessons complete.
                $completeCount = (int) round($pct / 100 * $course->lessons->count());
                $course->lessons->sortBy('order_index')->take($completeCount)->each(function ($lesson) use ($student) {
                    $student->lessonCompletions()->create([
                        'lesson_id' => $lesson->id,
                        'completed_at' => now()->subDays(rand(1, 20)),
                    ]);
                });

                // Result for the already-passed quiz — actually answer each question so the
                // review page has real data, then derive the score from those answers.
                $pastTest = $course->tests->firstWhere('type', 'quiz');
                if ($pastTest) {
                    $pastTest->load('questions.options');

                    $result = $student->testResults()->create([
                        'test_id' => $pastTest->id,
                        'score' => 0,
                        'taken_at' => $pastTest->scheduled_at,
                    ]);

                    $earned = 0;
                    $total = $pastTest->questions->count();
                    // Roughly hit the target progress percentage when picking correct/incorrect answers.
                    $correctChance = min(max($pct / 100, 0.2), 0.95);

                    foreach ($pastTest->questions as $question) {
                        $shouldBeCorrect = (mt_rand(1, 100) / 100) <= $correctChance;
                        $option = $shouldBeCorrect
                            ? $question->options->firstWhere('is_correct', true)
                            : $question->options->firstWhere('is_correct', false);

                        $result->answers()->create([
                            'question_id' => $question->id,
                            'question_option_id' => $option?->id,
                            'is_correct' => (bool) $option?->is_correct,
                        ]);

                        if ($option?->is_correct) {
                            $earned++;
                        }
                    }

                    $testScore = $total > 0 ? (int) round($pastTest->total_marks * $earned / $total) : 0;
                    $result->update(['score' => $testScore]);
                }

                // Grade the older assignment (with realistic notes + teacher feedback);
                // leave the newer one genuinely unsubmitted so the real upload flow can be tested.
                $pastAssignment = $course->assignments->sortBy('due_at')->first();
                if ($pastAssignment) {
                    $assignmentScore = (int) round($pastAssignment->max_score * min($pct + rand(-5, 10), 100) / 100);
                    $feedbackByBand = $assignmentScore >= $pastAssignment->max_score * 0.8
                        ? 'عمل ممتاز! استمر على هذا المستوى.'
                        : ($assignmentScore >= $pastAssignment->max_score * 0.5
                            ? 'حل جيد بشكل عام، راجع الأخطاء البسيطة الموضحة في الملف.'
                            : 'يحتاج مراجعة أوسع للوحدة — يُرجى حضور جلسة المراجعة.');

                    $student->assignmentSubmissions()->create([
                        'assignment_id' => $pastAssignment->id,
                        'status' => 'graded',
                        'score' => $assignmentScore,
                        'feedback' => $feedbackByBand,
                        'notes' => 'تم حل جميع التمارين المطلوبة.',
                        'submitted_at' => $pastAssignment->due_at->subDay(),
                    ]);
                }

                // Real progress calculation + auto-certificate-issuance, same
                // code path the live app uses when a student toggles a lesson.
                (new ProgressService)->recalculate($enrollment);
            });

        $notifications = [
            ['icon' => '✅', 'title' => 'تم تصحيح واجب الرياضيات', 'body' => 'حصلت على 18/20 — عمل ممتاز!', 'minutes_ago' => 10],
            ['icon' => '⏰', 'title' => 'اختبار الجبر يقترب', 'body' => 'متبقي يومان على موعد الاختبار', 'minutes_ago' => 60],
            ['icon' => '📘', 'title' => 'درس جديد متاح', 'body' => 'أضاف أ. محمد درس المعادلات التربيعية', 'minutes_ago' => 180],
            ['icon' => '🏅', 'title' => 'إنجاز جديد!', 'body' => 'حصلت على شارة «طالب مجتهد»', 'minutes_ago' => 1440],
            ['icon' => '📝', 'title' => 'تذكير بالواجب', 'body' => 'واجب الفيزياء يجب تسليمه غداً', 'minutes_ago' => 1450],
        ];

        foreach ($notifications as $n) {
            $student->appNotifications()->create([
                'icon' => $n['icon'],
                'title' => $n['title'],
                'body' => $n['body'],
                'created_at' => now()->subMinutes($n['minutes_ago']),
                'updated_at' => now()->subMinutes($n['minutes_ago']),
                'read_at' => $n['minutes_ago'] > 200 ? now()->subMinutes($n['minutes_ago'] - 30) : null,
            ]);
        }
    }
}
