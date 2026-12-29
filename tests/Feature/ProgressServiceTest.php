<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Teacher;
use App\Models\Test;
use App\Models\TestResult;
use App\Models\User;
use App\Services\ProgressService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ProgressServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_progress_is_zero_when_no_lesson_is_complete(): void
    {
        $student = $this->freshStudent();
        $course = $this->courseWithoutEnrollments();
        $enrollment = $this->enroll($student, $course);

        (new ProgressService)->recalculate($enrollment);

        $this->assertSame(0, $enrollment->fresh()->progress);
    }

    public function test_progress_is_the_percentage_of_completed_lessons(): void
    {
        $student = $this->freshStudent();
        $course = $this->courseWithoutEnrollments();
        $enrollment = $this->enroll($student, $course);

        $lessons = $course->lessons()->orderBy('order_index')->get();

        // 4 lessons, complete 1 -> 25%.
        $student->lessonCompletions()->create([
            'lesson_id' => $lessons->first()->id,
            'completed_at' => now(),
        ]);

        (new ProgressService)->recalculate($enrollment);

        $this->assertSame(25, $enrollment->fresh()->progress);
        $this->assertSame($lessons[1]->title, $enrollment->fresh()->next_lesson);
    }

    public function test_next_lesson_falls_back_to_a_final_review_label_when_everything_is_done(): void
    {
        $student = $this->freshStudent();
        $course = $this->courseWithoutEnrollments();
        $enrollment = $this->enroll($student, $course);

        $course->lessons()->get()->each(fn ($lesson) => $student->lessonCompletions()->create([
            'lesson_id' => $lesson->id,
            'completed_at' => now(),
        ]));

        (new ProgressService)->recalculate($enrollment);

        $this->assertSame(100, $enrollment->fresh()->progress);
        $this->assertSame('مراجعة نهائية', $enrollment->fresh()->next_lesson);
    }

    public function test_a_certificate_is_issued_once_the_course_is_complete(): void
    {
        Mail::fake();

        $student = $this->freshStudent();
        $course = $this->courseWithoutEnrollments();
        $enrollment = $this->enroll($student, $course);

        $course->lessons()->get()->each(fn ($lesson) => $student->lessonCompletions()->create([
            'lesson_id' => $lesson->id,
            'completed_at' => now(),
        ]));

        (new ProgressService)->recalculate($enrollment);

        $this->assertSame(1, $student->certificates()->count());
        $this->assertDatabaseHas('certificates', [
            'user_id' => $student->id,
            'course_id' => $course->id,
        ]);
    }

    public function test_the_certificate_is_not_issued_twice(): void
    {
        Mail::fake();

        $student = $this->freshStudent();
        $course = $this->courseWithoutEnrollments();
        $enrollment = $this->enroll($student, $course);

        $course->lessons()->get()->each(fn ($lesson) => $student->lessonCompletions()->create([
            'lesson_id' => $lesson->id,
            'completed_at' => now(),
        ]));

        (new ProgressService)->recalculate($enrollment);
        (new ProgressService)->recalculate($enrollment);

        $this->assertSame(1, $student->certificates()->count());
    }

    public function test_no_certificate_before_the_course_is_finished(): void
    {
        Mail::fake();

        $student = $this->freshStudent();
        $course = $this->courseWithoutEnrollments();
        $enrollment = $this->enroll($student, $course);

        $student->lessonCompletions()->create([
            'lesson_id' => $course->lessons()->firstOrFail()->id,
            'completed_at' => now(),
        ]);

        (new ProgressService)->recalculate($enrollment);

        $this->assertSame(0, $student->certificates()->count());
    }

    public function test_the_certificate_score_averages_the_test_and_assignment_percentages(): void
    {
        Mail::fake();

        $student = $this->freshStudent();
        $course = $this->courseWithoutEnrollments();
        $enrollment = $this->enroll($student, $course);

        $test = Test::create([
            'course_id' => $course->id,
            'title' => 'اختبار',
            'type' => 'exam',
            'scheduled_at' => now()->subDay(),
            'duration_minutes' => 30,
            'total_marks' => 40,
        ]);

        // 20/40 -> 50%
        TestResult::create([
            'user_id' => $student->id,
            'test_id' => $test->id,
            'score' => 20,
            'taken_at' => now()->subDay(),
        ]);

        $assignment = Assignment::create([
            'course_id' => $course->id,
            'title' => 'واجب',
            'description' => 'وصف',
            'due_at' => now()->subDay(),
            'max_score' => 20,
        ]);

        // 10/20 -> 50%
        $student->assignmentSubmissions()->create([
            'assignment_id' => $assignment->id,
            'status' => 'graded',
            'score' => 10,
            'submitted_at' => now()->subDay(),
        ]);

        $course->lessons()->get()->each(fn ($lesson) => $student->lessonCompletions()->create([
            'lesson_id' => $lesson->id,
            'completed_at' => now(),
        ]));

        (new ProgressService)->recalculate($enrollment);

        $certificate = Certificate::where('user_id', $student->id)
            ->where('course_id', $course->id)
            ->firstOrFail();

        $this->assertSame(50, $certificate->score);
    }

    public function test_a_course_with_no_scores_defaults_the_certificate_to_a_hundred(): void
    {
        Mail::fake();

        $student = $this->freshStudent();
        $course = $this->courseWithoutEnrollments();
        $enrollment = $this->enroll($student, $course);

        $course->lessons()->get()->each(fn ($lesson) => $student->lessonCompletions()->create([
            'lesson_id' => $lesson->id,
            'completed_at' => now(),
        ]));

        (new ProgressService)->recalculate($enrollment);

        $this->assertSame(100, Certificate::where('user_id', $student->id)->firstOrFail()->score);
    }

    public function test_recalculating_for_a_course_updates_every_enrolled_student(): void
    {
        $course = $this->courseWithoutEnrollments();

        $students = collect([$this->freshStudent(), $this->freshStudent()]);

        $students->each(fn ($student) => $this->enroll($student, $course));

        $firstLesson = $course->lessons()->orderBy('order_index')->firstOrFail();
        $students->first()->lessonCompletions()->create([
            'lesson_id' => $firstLesson->id,
            'completed_at' => now(),
        ]);

        (new ProgressService)->recalculateForCourse($course->id);

        $this->assertSame(25, Enrollment::where('course_id', $course->id)->where('user_id', $students[0]->id)->value('progress'));
        $this->assertSame(0, Enrollment::where('course_id', $course->id)->where('user_id', $students[1]->id)->value('progress'));
    }

    protected function freshStudent(): User
    {
        return User::factory()->create(['role' => 'student']);
    }

    /**
     * The demo student is enrolled in every seeded course, so progress tests
     * run against a course created here that nothing else is attached to.
     */
    protected function courseWithoutEnrollments()
    {
        $teacher = Teacher::firstOrFail();

        $course = Course::create([
            'teacher_id' => $teacher->id,
            'title' => 'دورة اختبارية',
            'subject' => $teacher->subject,
            'grade' => 'first',
            'description' => 'دورة تُنشأ داخل الاختبار.',
            'price' => 100,
            'rating' => 5,
            'students_count' => 0,
            'lessons_count' => 4,
            'hours_count' => 1,
        ]);

        foreach (range(1, 4) as $index) {
            $course->lessons()->create([
                'title' => "الدرس {$index}",
                'order_index' => $index,
                'duration_minutes' => 30,
                'is_preview' => false,
            ]);
        }

        return $course->fresh('lessons');
    }

    protected function enroll(User $student, $course): Enrollment
    {
        return Enrollment::create([
            'user_id' => $student->id,
            'course_id' => $course->id,
            'progress' => 0,
            'next_lesson' => 'الدرس الأول',
        ]);
    }
}
