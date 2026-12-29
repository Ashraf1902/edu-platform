<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Test;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected User $student;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $this->student = User::where('email', 'student@demo.com')->firstOrFail();
    }

    public function test_every_dashboard_page_renders_for_the_seeded_student(): void
    {
        $pages = [
            'dashboard.index',
            'dashboard.courses',
            'dashboard.lessons',
            'dashboard.tests',
            'dashboard.assignments',
            'dashboard.results',
            'dashboard.certificates',
            'dashboard.profile',
            'dashboard.settings',
            'dashboard.orders',
        ];

        foreach ($pages as $page) {
            $this->actingAs($this->student)->get(route($page))->assertOk();
        }
    }

    public function test_the_dashboard_only_shows_the_students_own_courses(): void
    {
        $this->actingAs($this->student)
            ->get(route('dashboard.courses'))
            ->assertViewHas('enrollments', fn ($enrollments) => $enrollments->every(
                fn ($enrollment) => $enrollment->user_id === $this->student->id
            ));
    }

    public function test_guests_cannot_reach_any_dashboard_page(): void
    {
        foreach (['dashboard.index', 'dashboard.courses', 'dashboard.lessons', 'dashboard.tests', 'dashboard.settings'] as $page) {
            $this->get(route($page))->assertRedirect(route('login'));
        }
    }

    public function test_marking_a_lesson_complete_updates_the_enrollment_progress(): void
    {
        $enrollment = $this->student->enrollments()->where('progress', '<', 100)->firstOrFail();
        $course = $enrollment->course;
        $lesson = $course->lessons()
            ->whereNotIn('id', $this->student->lessonCompletions()->pluck('lesson_id'))
            ->first();

        // Skip if the seeder already completed every lesson in this course.
        if (! $lesson) {
            $this->markTestSkipped('No incomplete lesson available in the seeded data.');
        }

        $before = $enrollment->progress;

        $this->actingAs($this->student)
            ->from(route('dashboard.lessons'))
            ->post(route('dashboard.lessons.toggle', $lesson))
            ->assertRedirect(route('dashboard.lessons'));

        $this->assertDatabaseHas('lesson_completions', [
            'user_id' => $this->student->id,
            'lesson_id' => $lesson->id,
        ]);

        $this->assertGreaterThan($before, $enrollment->fresh()->progress);
    }

    public function test_toggling_a_completed_lesson_again_marks_it_incomplete(): void
    {
        $completion = $this->student->lessonCompletions()->firstOrFail();
        $lesson = $completion->lesson;

        $this->actingAs($this->student)
            ->post(route('dashboard.lessons.toggle', $lesson))
            ->assertRedirect();

        $this->assertDatabaseMissing('lesson_completions', [
            'user_id' => $this->student->id,
            'lesson_id' => $lesson->id,
        ]);
    }

    public function test_a_student_cannot_toggle_a_lesson_from_a_course_they_are_not_enrolled_in(): void
    {
        $outsider = User::factory()->create(['role' => 'student']);
        $lesson = Lesson::whereNotIn('course_id', $outsider->enrollments()->pluck('course_id'))->firstOrFail();

        $this->actingAs($outsider)
            ->post(route('dashboard.lessons.toggle', $lesson))
            ->assertForbidden();

        $this->assertDatabaseMissing('lesson_completions', [
            'user_id' => $outsider->id,
            'lesson_id' => $lesson->id,
        ]);
    }

    public function test_a_student_cannot_open_a_lesson_from_a_course_they_are_not_enrolled_in(): void
    {
        $outsider = User::factory()->create(['role' => 'student']);
        $lesson = Lesson::whereNotIn('course_id', $outsider->enrollments()->pluck('course_id'))->firstOrFail();

        $this->actingAs($outsider)
            ->get(route('dashboard.lessons.show', $lesson))
            ->assertForbidden();
    }

    public function test_a_student_cannot_open_a_test_from_a_course_they_are_not_enrolled_in(): void
    {
        $outsider = User::factory()->create(['role' => 'student']);
        $test = Test::whereNotIn('course_id', $outsider->enrollments()->pluck('course_id'))->firstOrFail();

        $this->actingAs($outsider)
            ->get(route('dashboard.tests.show', $test))
            ->assertForbidden();
    }

    public function test_submitting_a_test_stores_the_result_and_the_answers(): void
    {
        $enrollment = $this->student->enrollments()->firstOrFail();
        [$test, $correctOptionId] = $this->makeAvailableTest($enrollment->course_id);

        $this->actingAs($this->student)
            ->post(route('dashboard.tests.submit', $test), [
                'answers' => [$test->questions->first()->id => $correctOptionId],
            ])
            ->assertRedirect(route('dashboard.tests.show', $test));

        $this->assertDatabaseHas('test_results', [
            'user_id' => $this->student->id,
            'test_id' => $test->id,
            'score' => 10,
        ]);

        $this->assertDatabaseHas('test_answers', [
            'test_result_id' => $this->student->testResults()->where('test_id', $test->id)->value('id'),
            'question_id' => $test->questions->first()->id,
            'is_correct' => true,
        ]);
    }

    public function test_submitting_the_same_test_twice_is_rejected(): void
    {
        $enrollment = $this->student->enrollments()->firstOrFail();
        [$test, $correctOptionId] = $this->makeAvailableTest($enrollment->course_id);

        $this->actingAs($this->student)
            ->post(route('dashboard.tests.submit', $test), ['answers' => []]);

        $this->actingAs($this->student)
            ->post(route('dashboard.tests.submit', $test), ['answers' => []])
            ->assertForbidden();
    }

    public function test_a_test_cannot_be_submitted_before_it_is_scheduled(): void
    {
        $enrollment = $this->student->enrollments()->firstOrFail();

        $test = Test::create([
            'course_id' => $enrollment->course_id,
            'title' => 'اختبار مستقبلي',
            'type' => 'exam',
            'scheduled_at' => now()->addWeek(),
            'duration_minutes' => 30,
            'total_marks' => 10,
        ]);

        $this->actingAs($this->student)
            ->post(route('dashboard.tests.submit', $test), ['answers' => []])
            ->assertForbidden();

        $this->assertDatabaseMissing('test_results', [
            'user_id' => $this->student->id,
            'test_id' => $test->id,
        ]);
    }

    public function test_an_assignment_needs_a_file_or_notes_before_it_can_be_submitted(): void
    {
        $assignment = $this->ungradedAssignment();

        $this->actingAs($this->student)
            ->from(route('dashboard.assignments.show', $assignment))
            ->post(route('dashboard.assignments.submit', $assignment), [])
            ->assertSessionHasErrors('file');

        $this->assertNull($assignment->submissionFor($this->student));
    }

    public function test_a_student_can_submit_an_assignment_with_notes_and_a_file(): void
    {
        $assignment = $this->ungradedAssignment();

        $this->actingAs($this->student)
            ->post(route('dashboard.assignments.submit', $assignment), [
                'notes' => 'تم حل جميع التمارين.',
                'file' => UploadedFile::fake()->create('answer.pdf', 120, 'application/pdf'),
            ])
            ->assertRedirect(route('dashboard.assignments.show', $assignment));

        $this->assertDatabaseHas('assignment_submissions', [
            'user_id' => $this->student->id,
            'assignment_id' => $assignment->id,
            'status' => 'submitted',
        ]);
    }

    public function test_a_graded_assignment_cannot_be_resubmitted(): void
    {
        $assignment = $this->student->enrollments()
            ->firstOrFail()
            ->course
            ->assignments()
            ->whereHas('submissions', fn ($q) => $q->where('user_id', $this->student->id)->where('status', 'graded'))
            ->first();

        if (! $assignment) {
            $this->markTestSkipped('No graded assignment in the seeded data.');
        }

        $this->actingAs($this->student)
            ->post(route('dashboard.assignments.submit', $assignment), ['notes' => 'محاولة ثانية'])
            ->assertForbidden();
    }

    public function test_a_student_can_update_their_profile(): void
    {
        $this->actingAs($this->student)
            ->from(route('dashboard.profile'))
            ->put(route('dashboard.profile.update'), [
                'name' => 'أحمد محمود الدين',
                'phone' => '01111111111',
                'grade' => 'second',
            ])
            ->assertRedirect(route('dashboard.profile'))
            ->assertSessionHas('status');

        $this->student->refresh();

        $this->assertSame('أحمد محمود الدين', $this->student->name);
        $this->assertSame('second', $this->student->grade);
        $this->assertSame('01111111111', $this->student->phone);
    }

    public function test_profile_update_validates_the_grade(): void
    {
        $this->actingAs($this->student)
            ->from(route('dashboard.profile'))
            ->put(route('dashboard.profile.update'), ['name' => '', 'grade' => 'fourth'])
            ->assertSessionHasErrors(['name', 'grade']);
    }

    public function test_a_student_can_change_their_password(): void
    {
        $this->actingAs($this->student)
            ->from(route('dashboard.settings'))
            ->put(route('dashboard.settings.password'), [
                'current_password' => 'password',
                'password' => 'a-brand-new-password',
                'password_confirmation' => 'a-brand-new-password',
            ])
            ->assertRedirect(route('dashboard.settings'));

        $this->assertTrue(Hash::check('a-brand-new-password', $this->student->fresh()->password));
    }

    public function test_password_change_rejects_a_wrong_current_password(): void
    {
        $this->actingAs($this->student)
            ->from(route('dashboard.settings'))
            ->put(route('dashboard.settings.password'), [
                'current_password' => 'not-my-password',
                'password' => 'a-brand-new-password',
                'password_confirmation' => 'a-brand-new-password',
            ])
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('password', $this->student->fresh()->password));
    }

    public function test_a_student_can_update_their_notification_preferences(): void
    {
        $this->actingAs($this->student)
            ->from(route('dashboard.settings'))
            ->put(route('dashboard.settings.notifications'), ['notify_email' => '1'])
            ->assertRedirect(route('dashboard.settings'));

        $this->student->refresh();

        $this->assertTrue($this->student->notify_email);
        $this->assertFalse($this->student->notify_sms);
    }

    public function test_marking_all_notifications_as_read_clears_the_unread_count(): void
    {
        $this->assertGreaterThan(0, $this->student->appNotifications()->unread()->count());

        $this->actingAs($this->student)
            ->from(route('dashboard.index'))
            ->post(route('dashboard.notifications.read'))
            ->assertRedirect(route('dashboard.index'));

        $this->assertSame(0, $this->student->appNotifications()->unread()->count());
    }

    /**
     * Build a test that is already scheduled in the past, with one question,
     * and hand back the id of that question's correct option.
     *
     * @return array{0: Test, 1: int}
     */
    protected function makeAvailableTest(int $courseId): array
    {
        $test = Test::create([
            'course_id' => $courseId,
            'title' => 'اختبار متاح',
            'type' => 'exam',
            'scheduled_at' => now()->subDay(),
            'duration_minutes' => 30,
            'total_marks' => 10,
        ]);

        $question = Question::create([
            'test_id' => $test->id,
            'question' => 'ما ناتج ٢ × ٣؟',
            'order_index' => 1,
            'points' => 10,
        ]);

        QuestionOption::create([
            'question_id' => $question->id,
            'option_text' => '٦',
            'is_correct' => true,
            'order_index' => 1,
        ]);

        $wrong = QuestionOption::create([
            'question_id' => $question->id,
            'option_text' => '٥',
            'is_correct' => false,
            'order_index' => 2,
        ]);

        $test->load('questions.options');

        $this->assertNotSame($question->id, $wrong->id);

        return [$test, $test->questions->first()->options->firstWhere('is_correct', true)->id];
    }

    protected function ungradedAssignment(): Assignment
    {
        $assignment = $this->student->enrollments()
            ->firstOrFail()
            ->course
            ->assignments()
            ->whereDoesntHave('submissions', fn ($q) => $q->where('user_id', $this->student->id))
            ->first();

        if ($assignment) {
            return $assignment;
        }

        $course = $this->student->enrollments()->firstOrFail()->course;

        return Assignment::create([
            'course_id' => $course->id,
            'title' => 'واجب جديد',
            'description' => 'حل التمارين من صفحة ١٠.',
            'due_at' => now()->addDays(3),
            'max_score' => 20,
        ]);
    }

    public function test_the_seeded_demo_student_has_data_on_every_dashboard_page(): void
    {
        $this->assertGreaterThan(0, Enrollment::where('user_id', $this->student->id)->count());
        $this->assertGreaterThan(0, $this->student->lessonCompletions()->count());
        $this->assertGreaterThan(0, $this->student->testResults()->count());
        $this->assertGreaterThan(0, $this->student->assignmentSubmissions()->count());
        $this->assertGreaterThan(0, $this->student->certificates()->count());
        $this->assertGreaterThan(0, $this->student->appNotifications()->count());
    }
}
