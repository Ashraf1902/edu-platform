<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Order;
use App\Models\Test;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LearningJourneyTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_new_student_can_register_enrol_complete_lessons_and_submit_a_quiz(): void
    {
        $this->seed();
        config(['paymob.mock' => true]);

        // 1. Authentication: register a fresh student account.
        $this->post(route('register.store'), [
            'name' => 'طالب جديد',
            'email' => 'new.student@example.com',
            'grade' => 'third',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertRedirect(route('dashboard.index'));

        $this->assertAuthenticated();
        $student = User::where('email', 'new.student@example.com')->firstOrFail();
        $this->assertSame('student', $student->role);

        // 2. Course enrolment through the mock checkout flow.
        $course = Course::firstOrFail();
        $this->get(route('courses.index'))
            ->assertOk()
            ->assertSee($course->title);

        $this->post(route('checkout.pay', ['type' => 'course', 'id' => $course->id]), [
            'payment_method' => 'card',
        ])->assertRedirect();

        $order = Order::where('user_id', $student->id)
            ->where('orderable_type', Course::class)
            ->where('orderable_id', $course->id)
            ->firstOrFail();

        $this->post(route('checkout.mock.confirm', $order), ['success' => true])
            ->assertRedirect(route('checkout.success'));

        $enrollment = Enrollment::where('user_id', $student->id)
            ->where('course_id', $course->id)
            ->firstOrFail();
        $this->assertSame(0, $enrollment->progress);

        // 3. Lesson completion drives progress and issues a certificate at 100%.
        $lessons = $course->lessons()->orderBy('order_index')->get();
        $this->assertGreaterThan(0, $lessons->count());

        foreach ($lessons as $lesson) {
            $this->post(route('dashboard.lessons.toggle', $lesson))->assertRedirect();
        }

        $this->assertSame(100, $enrollment->fresh()->progress);
        $this->assertDatabaseHas('certificates', [
            'user_id' => $student->id,
            'course_id' => $course->id,
        ]);

        // 4. Quiz submission stores the score and per-question answers.
        $test = Test::where('course_id', $course->id)
            ->where('scheduled_at', '<=', now())
            ->firstOrFail();

        $answers = $test->questions()->with('options')->get()
            ->mapWithKeys(fn ($question) => [
                $question->id => $question->options->firstWhere('is_correct', true)?->id,
            ])
            ->all();

        $this->assertNotEmpty($answers);

        $this->post(route('dashboard.tests.submit', $test), ['answers' => $answers])
            ->assertRedirect(route('dashboard.tests.show', $test));

        $this->assertDatabaseHas('test_results', [
            'user_id' => $student->id,
            'test_id' => $test->id,
            'score' => $test->total_marks,
        ]);
        $this->assertDatabaseHas('test_answers', [
            'is_correct' => true,
            'test_result_id' => $student->testResults()->where('test_id', $test->id)->value('id'),
        ]);
    }
}
