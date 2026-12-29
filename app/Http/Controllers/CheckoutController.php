<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Order;
use App\Models\Plan;
use App\Models\Subscription;
use App\Services\ProgressService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    protected function resolveOrderable(string $type, int $id): Plan|Course
    {
        return match ($type) {
            'plan' => Plan::findOrFail($id),
            'course' => Course::findOrFail($id),
            default => abort(404),
        };
    }

    public function show(string $type, int $id)
    {
        $orderable = $this->resolveOrderable($type, $id);
        $user = Auth::user();

        if ($type === 'course' && $orderable->isEnrolledBy($user)) {
            return redirect()->route('dashboard.courses')->with('status', 'أنت مشترك بالفعل في هذه الدورة.');
        }

        if ($type === 'plan' && $user->hasActiveSubscription()) {
            return redirect()->route('pricing')->with('status', 'لديك اشتراك نشط بالفعل.');
        }

        return view('checkout.show', [
            'type' => $type,
            'orderable' => $orderable,
            'title' => $type === 'plan' ? "اشتراك {$orderable->name}" : $orderable->title,
            'amount' => $orderable->price,
        ]);
    }

    public function pay(Request $request, string $type, int $id): RedirectResponse
    {
        $request->validate([
            'payment_method' => ['required', 'in:manual,demo'],
        ]);

        $orderable = $this->resolveOrderable($type, $id);
        $user = Auth::user();

        $order = $user->orders()->create([
            'orderable_type' => get_class($orderable),
            'orderable_id' => $orderable->id,
            'title' => $type === 'plan' ? "اشتراك {$orderable->name}" : $orderable->title,
            'amount' => $orderable->price,
            'currency' => 'EGP',
            'status' => 'pending',
            'payment_method' => $request->payment_method,
        ]);

        return redirect()->route('checkout.confirm', $order);
    }

    /**
     * Self-contained confirmation step: no external gateway is involved.
     * The student either confirms completion (manual transfer / demo) or cancels.
     */
    public function confirmShow(Order $order)
    {
        abort_unless($order->user_id === Auth::id(), 403);
        abort_unless($order->status === 'pending', 403, 'هذا الطلب تم معالجته بالفعل.');

        return view('checkout.confirm', compact('order'));
    }

    public function confirm(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === Auth::id(), 403);
        abort_unless($order->status === 'pending', 403, 'هذا الطلب تم معالجته بالفعل.');

        if ($request->boolean('success')) {
            $this->fulfillOrder($order, 'MANUAL-'.strtoupper(uniqid()));

            return redirect()->route('checkout.success');
        }

        $order->update(['status' => 'failed']);

        return redirect()->route('checkout.failed');
    }

    public function success()
    {
        return view('checkout.success');
    }

    public function failed()
    {
        return view('checkout.failed');
    }

    public function orders()
    {
        $orders = Auth::user()->orders()->with('orderable')->paginate(10);

        return view('dashboard.orders', compact('orders'));
    }

    protected function fulfillOrder(Order $order, string $reference): void
    {
        if ($order->isPaid()) {
            return; // idempotent: never fulfil the same order twice
        }

        $order->update([
            'status' => 'paid',
            'paid_at' => now(),
            'reference' => $reference,
        ]);

        if ($order->orderable_type === Course::class) {
            $course = $order->orderable;

            $enrollment = Enrollment::firstOrCreate(
                ['user_id' => $order->user_id, 'course_id' => $course->id],
                ['progress' => 0, 'next_lesson' => optional($course->lessons()->orderBy('order_index')->first())->title ?? 'الدرس الأول']
            );

            (new ProgressService)->recalculate($enrollment);
        }

        if ($order->orderable_type === Plan::class) {
            $plan = $order->orderable;

            Subscription::create([
                'user_id' => $order->user_id,
                'plan_id' => $plan->id,
                'status' => 'active',
                'starts_at' => now(),
                'ends_at' => now()->addMonths($plan->period_months),
            ]);

            // A subscription grants access to every course on the platform.
            $progressService = new ProgressService;
            Course::all()->each(function (Course $course) use ($order, $progressService) {
                $enrollment = Enrollment::firstOrCreate(
                    ['user_id' => $order->user_id, 'course_id' => $course->id],
                    ['progress' => 0, 'next_lesson' => optional($course->lessons()->orderBy('order_index')->first())->title ?? 'الدرس الأول']
                );

                $progressService->recalculate($enrollment);
            });
        }

        $order->user->notifyPlatform('💳', 'تم تأكيد الطلب بنجاح', "تم تفعيل اشتراكك في {$order->title}");
    }
}
