<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CertificateController extends Controller
{
    public function index()
    {
        $certificates = Certificate::with(['user', 'course.teacher'])->latest('issued_at')->paginate(15);

        return view('admin.certificates.index', compact('certificates'));
    }

    public function create()
    {
        $students = User::where('role', 'student')->orderBy('name')->get();
        $courses = Course::with('teacher')->orderBy('title')->get();

        return view('admin.certificates.form', compact('students', 'courses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'course_id' => ['required', 'exists:courses,id'],
            'score' => ['required', 'integer', 'min:0', 'max:100'],
        ], [], ['user_id' => 'الطالب', 'course_id' => 'الدورة', 'score' => 'النتيجة']);

        $exists = Certificate::where('user_id', $data['user_id'])->where('course_id', $data['course_id'])->exists();
        abort_if($exists, 403, 'هذا الطالب حاصل على شهادة لهذه الدورة بالفعل.');

        $certificate = Certificate::create([
            'user_id' => $data['user_id'],
            'course_id' => $data['course_id'],
            'certificate_number' => 'MNS-'.now()->year.'-'.Str::upper(Str::random(6)),
            'score' => $data['score'],
            'issued_at' => now(),
        ]);

        $certificate->user->notifyPlatform('🎓', 'حصلت على شهادة جديدة', "تم إصدار شهادة دورة {$certificate->course->title} لك.");

        return redirect()->route('admin.certificates')->with('status', 'تم إصدار الشهادة بنجاح.');
    }

    public function destroy(Certificate $certificate): RedirectResponse
    {
        $certificate->delete();

        return back()->with('status', 'تم حذف الشهادة.');
    }
}
