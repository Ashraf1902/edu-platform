<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Order;
use App\Models\Plan;
use App\Models\Subscription;
use App\Services\PaymobService;
use App\Services\ProgressService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class CheckoutController extends Controller
{
    public function __construct(protected PaymobService $paymob) {}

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
            'payment_method' => ['required', 'in:card,wallet'],
        ]);

        $orderable = $this->resolveOrderable($type, $id);
        $user = Auth::user();

        $order = $user->orders()->create([
            'orderable_type' => get_class($orderable),
            'orderable_id' => $orderable->id,
            'title' => $type === 'plan' ? "اشتراك {$orderable->name}" : $orderable->title,
            'amount' => $orderable->price,
            'currency' => config('paymob.currency', 'EGP'),
            'status' => 'pending',
            'payment_method' => $request->payment_method,
        ]);

        if (config('paymob.mock')) {
            return redirect()->route('checkout.mock', $order);
        }

        try {
            $iframeUrl = $this->paymob->getIframeUrl($order, $user, $request->payment_method);

            return redirect()->away($iframeUrl);
        } catch (RuntimeException $e) {
            $order->update(['status' => 'failed']);

            return back()->withErrors(['payment' => $e->getMessage()]);
        }
    }

    public function mockShow(Order $order)
    {
        abort_unless($order->user_id === Auth::id(), 403);
        abort_unless(config('paymob.mock'), 404);
        abort_unless($order->status === 'pending', 403, 'هذا الطلب تم معالجته بالفعل.');

        return view('checkout.mock', compact('order'));
    }

    public function mockConfirm(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === Auth::id(), 403);
        abort_unless(config('paymob.mock'), 404);
        abort_unless($order->status === 'pending', 403, 'هذا الطلب تم معالجته بالفعل.');

        if ($request->boolean('success')) {
            $this->fulfillOrder($order, 'MOCK-'.uniqid());

            return redirect()->route('checkout.success');
        }

        $order->update(['status' => 'failed']);

        return redirect()->route('checkout.failed');
    }

    /**
     * Paymob redirects the customer's browser here after they finish paying
     * in the iframe. This is a GET request with the transaction data flattened
     * into the query string, including an `hmac` param we must verify.
     */
    public function callback(Request $request)
    {
        $data = $request->query();
        $verified = $this->paymob->verifyHmac($data, $data['hmac'] ?? null);

        $order = $this->findOrderFromMerchantId($data['merchant_order_id'] ?? null);

        if (! $verified || ! $order) {
            Log::warning('Paymob callback failed verification or order lookup', ['data' => $data]);

            return redirect()->route('checkout.failed');
        }

        $success = filter_var($data['success'] ?? false, FILTER_VALIDATE_BOOLEAN);

        if ($success) {
            $this->fulfillOrder($order, $data['id'] ?? null);

            return redirect()->route('checkout.success');
        }

        $order->update(['status' => 'failed']);

        return redirect()->route('checkout.failed');
    }

    /**
     * Paymob's server-to-server webhook (more reliable than the browser
     * callback, since it doesn't depend on the customer's browser). The
     * transaction data arrives as JSON under `obj`; the `hmac` is a query param.
     */
    public function webhook(Request $request)
    {
        $data = $request->input('obj', []);
        $hmac = $request->query('hmac');

        $verified = $this->paymob->verifyHmac($data, $hmac);
        $merchantOrderId = data_get($data, 'order.merchant_order_id');
        $order = $this->findOrderFromMerchantId($merchantOrderId);

        if (! $verified || ! $order) {
            Log::warning('Paymob webhook failed verification or order lookup', ['data' => $data]);

            return response()->json(['status' => 'ignored'], 200);
        }

        $success = filter_var(data_get($data, 'success', false), FILTER_VALIDATE_BOOLEAN);

        if ($success) {
            $this->fulfillOrder($order, data_get($data, 'id'));
        } else {
            $order->update(['status' => 'failed']);
        }

        return response()->json(['status' => 'ok'], 200);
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

    protected function findOrderFromMerchantId(?string $merchantOrderId): ?Order
    {
        if (! $merchantOrderId || ! preg_match('/^ORDER-(\d+)-/', $merchantOrderId, $matches)) {
            return null;
        }

        return Order::find((int) $matches[1]);
    }

    protected function fulfillOrder(Order $order, ?string $paymobTransactionId): void
    {
        if ($order->isPaid()) {
            return; // already fulfilled, e.g. callback + webhook both fired
        }

        $order->update([
            'status' => 'paid',
            'paid_at' => now(),
            'paymob_transaction_id' => $paymobTransactionId,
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

        $order->user->notifyPlatform('💳', 'تم الدفع بنجاح', "تم تأكيد اشتراكك في {$order->title}");
    }
}
