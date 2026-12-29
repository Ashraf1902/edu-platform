<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\PlatformNotificationMail;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactMessageController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');

        $messages = ContactMessage::when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.messages.index', compact('messages', 'status'));
    }

    public function show(ContactMessage $message)
    {
        if ($message->status === 'new') {
            $message->update(['status' => 'read', 'read_at' => now()]);
        }

        return view('admin.messages.show', compact('message'));
    }

    public function reply(Request $request, ContactMessage $message): RedirectResponse
    {
        $request->validate([
            'reply' => ['required', 'string', 'max:2000'],
        ], [], ['reply' => 'الرد']);

        Mail::to($message->email)->send(new PlatformNotificationMail(
            'رد على رسالتك: '.$message->subject,
            $request->reply
        ));

        $message->update(['status' => 'replied']);

        return back()->with('status', 'تم إرسال الرد بنجاح.');
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return redirect()->route('admin.messages')->with('status', 'تم حذف الرسالة.');
    }
}
