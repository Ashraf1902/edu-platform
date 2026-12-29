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

        config(['paymob.mock' => true]);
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

    public function test_paying_creates_a_pending_order(): void
    {
        $course = $this->unownedCourse();

        $this->actingAs($this->buyer)
            ->post(route('checkout.pay', ['type' => 'course', 'id' => $course->id]), [
                'payment_method' => 'card',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'user_id' => $this->buyer->id,
            'orderable_type' => Course::class,
            'orderable_id' => $course->id,
            'status' => 'pending',
            'payment_method' => 'card',
        ]);
    }

    public function test_paying_requires_a_valid_payment_method(): void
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

    public function test_confirming_a_mock_course_payment_enrolls_the_buyer(): void
    {
        $course = $this->unownedCourse();
        $order = $this->pendingOrderFor(Course::class, $course->id);

        $this->actingAs($this->buyer)
            ->post(route('checkout.mock.confirm', $order), ['success' => true])
            ->assertRedirect(route('checkout.success'));

        $this->assertSame('paid', $order->fresh()->status);
        $this->assertDatabaseHas('enrollments', [
            'user_id' => $this->buyer->id,
            'course_id' => $course->id,
        ]);
    }

    public function test_confirming_a_mock_plan_payment_creates_a_subscription_and_enrolls_in_every_course(): void
    {
        $plan = Plan::firstOrFail();
        $order = $this->pendingOrderFor(Plan::class, $plan->id);

        $this->actingAs($this->buyer)
            ->post(route('checkout.mock.confirm', $order), ['success' => true])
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

    public function test_a_failed_mock_payment_marks_the_order_failed_and_enrolls_nobody(): void
    {
        $course = $this->unownedCourse();
        $order = $this->pendingOrderFor(Course::class, $course->id);

        $this->actingAs($this->buyer)
            ->post(route('checkout.mock.confirm', $order), [])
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

        $this->actingAs($this->buyer)->post(route('checkout.mock.confirm', $order), ['success' => true]);

        $this->actingAs($this->buyer)
            ->post(route('checkout.mock.confirm', $order), ['success' => true])
            ->assertForbidden();
    }

    public function test_a_buyer_cannot_touch_someone_elses_order(): void
    {
        $course = $this->unownedCourse();
        $order = $this->pendingOrderFor(Course::class, $course->id);

        $this->actingAs(User::factory()->create(['role' => 'student']))
            ->get(route('checkout.mock', $order))
            ->assertForbidden();

        $this->actingAs(User::factory()->create(['role' => 'student']))
            ->post(route('checkout.mock.confirm', $order), ['success' => true])
            ->assertForbidden();

        $this->assertSame('pending', $order->fresh()->status);
    }

    public function test_the_mock_checkout_is_unreachable_when_mocking_is_off(): void
    {
        config(['paymob.mock' => false]);

        $course = $this->unownedCourse();
        $order = $this->pendingOrderFor(Course::class, $course->id);

        $this->actingAs($this->buyer)->get(route('checkout.mock', $order))->assertNotFound();
    }

    public function test_guests_cannot_start_checkout(): void
    {
        $course = Course::firstOrFail();

        $this->get(route('checkout.show', ['type' => 'course', 'id' => $course->id]))
            ->assertRedirect(route('login'));
    }

    public function test_a_webhook_with_a_bad_hmac_is_ignored(): void
    {
        $course = $this->unownedCourse();
        $order = $this->pendingOrderFor(Course::class, $course->id);

        config(['paymob.hmac_secret' => 'test-secret']);

        $this->post(route('payment.webhook', ['hmac' => 'not-the-right-hmac']), [
            'obj' => [
                'id' => 'TX-1',
                'success' => true,
                'amount_cents' => $order->amount * 100,
                'currency' => 'EGP',
                'order' => ['merchant_order_id' => "ORDER-{$order->id}-1234567890"],
            ],
        ])
            ->assertOk()
            ->assertExactJson(['status' => 'ignored']);

        $this->assertSame('pending', $order->fresh()->status);
        $this->assertDatabaseMissing('enrollments', [
            'user_id' => $this->buyer->id,
            'course_id' => $course->id,
        ]);
    }

    public function test_a_webhook_with_a_valid_hmac_fulfils_the_order(): void
    {
        $secret = 'test-secret';
        config(['paymob.hmac_secret' => $secret]);

        $course = $this->unownedCourse();
        $order = $this->pendingOrderFor(Course::class, $course->id);

        $transaction = [
            'amount_cents' => $order->amount * 100,
            'created_at' => '2026-01-01T00:00:00.000000',
            'currency' => 'EGP',
            'error_occured' => false,
            'has_parent_transaction' => false,
            'id' => 'TX-9',
            'integration_id' => 5814805,
            'is_3d_secure' => false,
            'is_auth' => false,
            'is_capture' => false,
            'is_refunded' => false,
            'is_standalone_payment' => true,
            'is_voided' => false,
            'order' => ['id' => 123, 'merchant_order_id' => "ORDER-{$order->id}-1234567890"],
            'owner' => 7654321,
            'pending' => false,
            'source_data' => ['pan' => '234567******1234', 'sub_type' => 'MasterCard', 'type' => 'card'],
            'success' => true,
        ];

        $hmac = hash_hmac('sha512', $this->concatHmacFields($transaction), $secret);

        $this->post(route('payment.webhook', ['hmac' => $hmac]), ['obj' => $transaction])
            ->assertOk()
            ->assertExactJson(['status' => 'ok']);

        $this->assertSame('paid', $order->fresh()->status);
        $this->assertSame('TX-9', $order->fresh()->paymob_transaction_id);
        $this->assertDatabaseHas('enrollments', [
            'user_id' => $this->buyer->id,
            'course_id' => $course->id,
        ]);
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
            'payment_method' => 'card',
        ]);
    }

    /**
     * Rebuild Paymob's HMAC string. Field order is fixed by Paymob's docs and
     * must match PaymobService::verifyHmac() exactly.
     */
    protected function concatHmacFields(array $transaction): string
    {
        $fields = [
            'amount_cents', 'created_at', 'currency', 'error_occured', 'has_parent_transaction',
            'id', 'integration_id', 'is_3d_secure', 'is_auth', 'is_capture', 'is_refunded',
            'is_standalone_payment', 'is_voided', 'order.id', 'owner', 'pending',
            'source_data.pan', 'source_data.sub_type', 'source_data.type', 'success',
        ];

        $concatenated = '';

        foreach ($fields as $field) {
            $value = data_get($transaction, $field);

            $concatenated .= is_bool($value) ? ($value ? 'true' : 'false') : (string) ($value ?? '');
        }

        return $concatenated;
    }
}
