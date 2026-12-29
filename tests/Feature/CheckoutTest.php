<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Order;
use App\Models\Plan;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected User $buyer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $this->buyer = User::where('email', 'student@demo.com')->firstOrFail();
    }

    public function test_a_course_checkout_page_renders_for_a_buyer(): void
    {
        $course = $this->unownedCourse();

        $this->actingAs($this->buyer)
            ->get(route('checkout.show', ['type' => 'course', 'id' => $course->id]))
            ->assertOk()
            ->assertViewHas('type', 'course')
            ->assertViewHas('amount', $course->price);
    }

    public function test_an_already_enrolled_course_sends_the_buyer_back_to_their_courses(): void
    {
        $course = $this->buyer->enrollments()->firstOrFail()->course;

        $this->actingAs($this->buyer)
            ->get(route('checkout.show', ['type' => 'course', 'id' => $course->id]))
            ->assertRedirect(route('dashboard.courses'));
    }

    public function test_a_plan_checkout_page_renders_for_a_buyer(): void
    {
        $plan = Plan::firstOrFail();

        $this->actingAs($this->buyer)
            ->get(route('checkout.show', ['type' => 'plan', 'id' => $plan->id]))
            ->assertOk()
            ->assertViewHas('type', 'plan')
            ->assertViewHas('amount', $plan->price);
    }

    public function test_starting_checkout_creates_a_pending_order_and_redirects_to_confirmation(): void
    {
        $course = $this->unownedCourse();

        $this->actingAs($this->buyer)
            ->post(route('checkout.pay', ['type' => 'course', 'id' => $course->id]), [
                'payment_method' => 'manual',
            ])
            ->assertRedirect();

        $order = Order::where('user_id', $this->buyer->id)
            ->where('orderable_type', Course::class)
            ->where('orderable_id', $course->id)
            ->firstOrFail();

        $this->assertSame('pending', $order->status);
        $this->assertSame('manual', $order->payment_method);

        $this->actingAs($this->buyer)
            ->get(route('checkout.confirm', $order))
            ->assertOk()
            ->assertSee($order->title);
    }

    public function test_starting_checkout_requires_a_valid_payment_method(): void
    {
        $course = $this->unownedCourse();

        $this->actingAs($this->buyer)
            ->from(route('checkout.show', ['type' => 'course', 'id' => $course->id]))
            ->post(route('checkout.pay', ['type' => 'course', 'id' => $course->id]), [
                'payment_method' => 'bitcoin',
            ])
            ->assertSessionHasErrors('payment_method');

        $this->assertSame(0, Order::count());
    }

    public function test_confirming_a_course_order_enrolls_the_buyer(): void
    {
        $course = $this->unownedCourse();
        $order = $this->pendingOrderFor(Course::class, $course->id);

        $this->actingAs($this->buyer)
            ->post(route('checkout.confirm.store', $order), ['success' => true])
            ->assertRedirect(route('checkout.success'));

        $this->assertSame('paid', $order->fresh()->status);
        $this->assertNotNull($order->fresh()->reference);
        $this->assertNotNull($order->fresh()->paid_at);
        $this->assertDatabaseHas('enrollments', [
            'user_id' => $this->buyer->id,
            'course_id' => $course->id,
        ]);
    }

    public function test_confirming_a_plan_order_creates_a_subscription_and_enrolls_in_every_course(): void
    {
        $plan = Plan::firstOrFail();
        $order = $this->pendingOrderFor(Plan::class, $plan->id);

        $this->actingAs($this->buyer)
            ->post(route('checkout.confirm.store', $order), ['success' => true])
            ->assertRedirect(route('checkout.success'));

        $this->assertDatabaseHas('subscriptions', [
            'user_id' => $this->buyer->id,
            'plan_id' => $plan->id,
            'status' => 'active',
        ]);

        $this->assertSame(
            Course::count(),
            $this->buyer->enrollments()->count()
        );
    }

    public function test_cancelling_an_order_marks_it_failed_and_enrolls_nobody(): void
    {
        $course = $this->unownedCourse();
        $order = $this->pendingOrderFor(Course::class, $course->id);

        $this->actingAs($this->buyer)
            ->post(route('checkout.confirm.store', $order), [])
            ->assertRedirect(route('checkout.failed'));

        $this->assertSame('failed', $order->fresh()->status);
        $this->assertDatabaseMissing('enrollments', [
            'user_id' => $this->buyer->id,
            'course_id' => $course->id,
        ]);
    }

    public function test_an_order_cannot_be_confirmed_twice(): void
    {
        $course = $this->unownedCourse();
        $order = $this->pendingOrderFor(Course::class, $course->id);

        $this->actingAs($this->buyer)->post(route('checkout.confirm.store', $order), ['success' => true]);

        $this->actingAs($this->buyer)
            ->post(route('checkout.confirm.store', $order), ['success' => true])
            ->assertForbidden();
    }

    public function test_a_buyer_cannot_touch_someone_elses_order(): void
    {
        $course = $this->unownedCourse();
        $order = $this->pendingOrderFor(Course::class, $course->id);

        $this->actingAs(User::factory()->create(['role' => 'student']))
            ->get(route('checkout.confirm', $order))
            ->assertForbidden();

        $this->actingAs(User::factory()->create(['role' => 'student']))
            ->post(route('checkout.confirm.store', $order), ['success' => true])
            ->assertForbidden();

        $this->assertSame('pending', $order->fresh()->status);
    }

    public function test_guests_cannot_start_checkout(): void
    {
        $course = Course::firstOrFail();

        $this->get(route('checkout.show', ['type' => 'course', 'id' => $course->id]))
            ->assertRedirect(route('login'));
    }

    public function test_orders_page_lists_the_buyers_orders(): void
    {
        $course = $this->unownedCourse();
        $order = $this->pendingOrderFor(Course::class, $course->id);

        $this->actingAs($this->buyer)
            ->get(route('dashboard.orders'))
            ->assertOk()
            ->assertSee('دفع يدوي');

        $this->assertDatabaseHas('orders', ['id' => $order->id]);
    }

    /**
     * The demo student is enrolled in all four seeded courses, so checkout
     * tests need a course they don't own yet.
     */
    protected function unownedCourse(): Course
    {
        $teacher = Teacher::firstOrFail();

        return Course::create([
            'teacher_id' => $teacher->id,
            'title' => 'دورة للشراء',
            'subject' => $teacher->subject,
            'grade' => 'first',
            'description' => 'دورة تُنشأ داخل الاختبار.',
            'price' => 250,
            'rating' => 5,
            'students_count' => 0,
            'lessons_count' => 3,
            'hours_count' => 2,
        ]);
    }

    protected function pendingOrderFor(string $orderableType, int $orderableId): Order
    {
        return $this->buyer->orders()->create([
            'orderable_type' => $orderableType,
            'orderable_id' => $orderableId,
            'title' => 'طلب اختباري',
            'amount' => 100,
            'currency' => 'EGP',
            'status' => 'pending',
            'payment_method' => 'manual',
        ]);
    }
}
