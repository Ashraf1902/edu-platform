<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');

        $orders = Order::with(['user', 'orderable'])
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', compact('orders', 'status'));
    }

    public function markRefunded(Order $order): RedirectResponse
    {
        abort_unless($order->status === 'paid', 403, 'لا يمكن استرداد طلب لم يُدفع بعد.');

        $order->update(['status' => 'refunded']);

        return back()->with('status', 'تم تحديث حالة الطلب إلى مسترد.');
    }
}
