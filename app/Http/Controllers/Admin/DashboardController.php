<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssignmentSubmission;
use App\Models\ContactMessage;
use App\Models\Course;
use App\Models\Order;
use App\Models\Subscription;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'students_count' => User::where('role', 'student')->count(),
            'teachers_count' => Teacher::count(),
            'courses_count' => Course::count(),
            'active_subscriptions' => Subscription::where('status', 'active')->where('ends_at', '>=', now())->count(),
            'revenue_month' => Order::where('status', 'paid')->whereMonth('paid_at', now()->month)->whereYear('paid_at', now()->year)->sum('amount'),
            'revenue_total' => Order::where('status', 'paid')->sum('amount'),
            'pending_grading' => AssignmentSubmission::where('status', 'submitted')->count(),
            'new_messages' => ContactMessage::unread()->count(),
        ];

        $recentOrders = Order::with('user')->latest()->take(6)->get();
        $recentMessages = ContactMessage::latest()->take(5)->get();
        $recentStudents = User::where('role', 'student')->latest()->take(5)->get();

        return view('admin.index', compact('stats', 'recentOrders', 'recentMessages', 'recentStudents'));
    }

    public function settings()
    {
        return view('admin.settings');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ], [], [
            'current_password' => 'كلمة المرور الحالية',
            'password' => 'كلمة المرور الجديدة',
        ]);

        Auth::user()->update(['password' => Hash::make($request->password)]);

        return back()->with('status', 'تم تغيير كلمة المرور بنجاح.');
    }
}
