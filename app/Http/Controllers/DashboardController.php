<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Lesson;
use App\Models\Test;
use App\Services\ProgressService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class DashboardController extends Controller
{
    protected function enrolledCourseIds()
    {
        return Auth::user()->enrollments()->pluck('course_id');
    }

    public function index()
    {
        $user = Auth::user();
        $enrollments = $user->enrollments()->with('course.teacher')->get();
        $courseIds = $enrollments->pluck('course_id');

        $averageGrade = $enrollments->isNotEmpty() ? (int) round($enrollments->avg('progress')) : 0;

        $upcomingTests = Test::whereIn('course_id', $courseIds)
            ->where('scheduled_at', '>=', now())
            ->with('course')
            ->orderBy('scheduled_at')
            ->take(3)
            ->get();

        $achievements = [
            ['icon' => '⭐', 'title' => 'تفوق دراسي', 'body' => "حصلت على {$averageGrade}% معدل عام"],
            ['icon' => '🏆', 'title' => 'طالب مجتهد', 'body' => 'أكملت دروساً هذا الأسبوع'],
        ];
        if ($user->certificates()->count() > 0) {
            $achievements[] = ['icon' => '🎓', 'title' => 'أول شهادة', 'body' => 'أنهيت دورة بنجاح'];
        }
        $achievements[] = ['icon' => '🔥', 'title' => 'الالتزام', 'body' => '7 أيام متتالية من الدراسة'];

        $stats = [
            'average_grade' => $averageGrade,
            'achievements' => count($achievements),
            'upcoming_tests' => Test::whereIn('course_id', $courseIds)->where('scheduled_at', '>=', now())->count(),
            'courses_count' => $enrollments->count(),
        ];

        $notifications = $user->appNotifications()->take(5)->get();

        return view('dashboard.index', compact('enrollments', 'stats', 'notifications', 'upcomingTests', 'achievements'));
    }

    public function courses()
    {
        $enrollments = Auth::user()->enrollments()->with('course.teacher')->get();

        return view('dashboard.courses', compact('enrollments'));
    }

    public function lessons(Request $request)
    {
        $filter = $request->get('filter', 'all');
        $user = Auth::user();
        $courseIds = $this->enrolledCourseIds();

        $lessonsByCourse = Lesson::whereIn('course_id', $courseIds)
            ->with('course')
            ->orderBy('order_index')
            ->get()
            ->map(function (Lesson $lesson) use ($user) {
                $lesson->completed = $lesson->isCompletedBy($user);

                return $lesson;
            })
            ->when($filter === 'completed', fn ($c) => $c->where('completed', true))
            ->when($filter === 'incomplete', fn ($c) => $c->where('completed', false))
            ->groupBy(fn (Lesson $lesson) => $lesson->course->title);

        return view('dashboard.lessons', compact('lessonsByCourse', 'filter'));
    }

    public function toggleLesson(Lesson $lesson): RedirectResponse
    {
        $user = Auth::user();

        abort_unless($this->enrolledCourseIds()->contains($lesson->course_id), 403);

        $existing = $user->lessonCompletions()->where('lesson_id', $lesson->id)->first();

        if ($existing) {
            $existing->delete();
        } else {
            $user->lessonCompletions()->create(['lesson_id' => $lesson->id, 'completed_at' => now()]);
        }

        $enrollment = $user->enrollments()->where('course_id', $lesson->course_id)->first();
        if ($enrollment) {
            (new ProgressService)->recalculate($enrollment);
        }

        return back();
    }

    public function lessonShow(Lesson $lesson)
    {
        $user = Auth::user();

        abort_unless($this->enrolledCourseIds()->contains($lesson->course_id), 403);

        $lesson->load('course');
        $courseLessons = Lesson::where('course_id', $lesson->course_id)->orderBy('order_index')->get();

        $currentIndex = $courseLessons->search(fn ($l) => $l->id === $lesson->id);
        $previousLesson = $currentIndex > 0 ? $courseLessons[$currentIndex - 1] : null;
        $nextLesson = $currentIndex < $courseLessons->count() - 1 ? $courseLessons[$currentIndex + 1] : null;

        $completed = $lesson->isCompletedBy($user);
        $quiz = Test::where('lesson_id', $lesson->id)->first();
        $quizResult = $quiz ? $quiz->resultFor($user) : null;

        return view('dashboard.lesson-show', compact(
            'lesson', 'courseLessons', 'previousLesson', 'nextLesson', 'completed', 'quiz', 'quizResult'
        ));
    }

    public function tests()
    {
        $user = Auth::user();
        $courseIds = $this->enrolledCourseIds();

        $tests = Test::whereIn('course_id', $courseIds)->with('course')->orderBy('scheduled_at')->get()
            ->map(function (Test $test) use ($user) {
                $test->my_result = $test->resultFor($user);

                return $test;
            });

        $upcoming = $tests->filter(fn (Test $t) => $t->scheduled_at->isFuture())->sortBy('scheduled_at');
        $past = $tests->filter(fn (Test $t) => $t->scheduled_at->isPast())->sortByDesc('scheduled_at');

        return view('dashboard.tests', compact('upcoming', 'past'));
    }

    public function testShow(Test $test)
    {
        $user = Auth::user();

        abort_unless($this->enrolledCourseIds()->contains($test->course_id), 403);

        $test->load(['course', 'questions.options', 'lesson']);
        $result = $test->resultFor($user);

        if ($result) {
            $result->load('answers.question.options', 'answers.selectedOption');
        }

        return view('dashboard.test-show', compact('test', 'result'));
    }

    public function testSubmit(Request $request, Test $test): RedirectResponse
    {
        $user = Auth::user();

        abort_unless($this->enrolledCourseIds()->contains($test->course_id), 403);
        abort_if($test->resultFor($user), 403, 'لقد أجريت هذا الاختبار بالفعل.');
        abort_unless($test->isAvailable(), 403, 'هذا الاختبار غير متاح بعد.');

        $test->load('questions.options');

        $result = $user->testResults()->create([
            'test_id' => $test->id,
            'score' => 0,
            'taken_at' => now(),
        ]);

        $earnedPoints = 0;
        $totalPoints = 0;

        foreach ($test->questions as $question) {
            $totalPoints += $question->points;
            $selectedOptionId = $request->input('answers.'.$question->id);
            $selectedOption = $question->options->firstWhere('id', (int) $selectedOptionId);
            $isCorrect = $selectedOption && $selectedOption->is_correct;

            if ($isCorrect) {
                $earnedPoints += $question->points;
            }

            $result->answers()->create([
                'question_id' => $question->id,
                'question_option_id' => $selectedOption?->id,
                'is_correct' => $isCorrect,
            ]);
        }

        $score = $totalPoints > 0 ? (int) round($test->total_marks * $earnedPoints / $totalPoints) : 0;
        $result->update(['score' => $score]);

        return redirect()->route('dashboard.tests.show', $test)->with('status', 'تم تسليم الاختبار بنجاح!');
    }

    public function assignments(Request $request)
    {
        $user = Auth::user();
        $courseIds = $this->enrolledCourseIds();
        $filter = $request->get('filter', 'all');

        $assignments = Assignment::whereIn('course_id', $courseIds)->with('course')->orderBy('due_at')->get()
            ->map(function (Assignment $a) use ($user) {
                $a->submission = $a->submissionFor($user);
                $a->status_key = match (true) {
                    $a->submission?->status === 'graded' => 'graded',
                    $a->submission?->status === 'submitted' => 'submitted',
                    default => 'pending',
                };

                return $a;
            })
            ->when($filter !== 'all', fn ($c) => $c->where('status_key', $filter));

        return view('dashboard.assignments', compact('assignments', 'filter'));
    }

    public function assignmentShow(Assignment $assignment)
    {
        $user = Auth::user();

        abort_unless($this->enrolledCourseIds()->contains($assignment->course_id), 403);

        $assignment->load('course');
        $submission = $assignment->submissionFor($user);

        return view('dashboard.assignment-show', compact('assignment', 'submission'));
    }

    public function assignmentSubmit(Request $request, Assignment $assignment): RedirectResponse
    {
        $user = Auth::user();

        abort_unless($this->enrolledCourseIds()->contains($assignment->course_id), 403);

        $existing = $assignment->submissionFor($user);
        abort_if($existing?->status === 'graded', 403, 'تم تصحيح هذا الواجب بالفعل، لا يمكن إعادة التسليم.');

        $request->validate([
            'notes' => ['nullable', 'string', 'max:2000'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:10240'],
        ], [], ['notes' => 'ملاحظات', 'file' => 'الملف']);

        if (! $request->hasFile('file') && ! $request->filled('notes') && ! $existing?->file_path) {
            return back()->withErrors(['file' => 'أرفق ملفاً أو اكتب ملاحظة على الأقل قبل التسليم.']);
        }

        $filePath = $existing?->file_path;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('submissions', 'public');
        }

        $assignment->submissions()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'status' => 'submitted',
                'file_path' => $filePath,
                'notes' => $request->notes,
                'submitted_at' => now(),
            ]
        );

        return redirect()->route('dashboard.assignments.show', $assignment)->with('status', 'تم تسليم الواجب بنجاح!');
    }

    public function results()
    {
        $user = Auth::user();

        $testResults = $user->testResults()->with('test.course')->get();
        $assignmentResults = $user->assignmentSubmissions()->where('status', 'graded')->with('assignment.course')->get();

        $byCourse = $user->enrollments()->with('course')->get()->map(function ($enrollment) use ($testResults, $assignmentResults) {
            $courseTestResults = $testResults->filter(fn ($r) => $r->test->course_id === $enrollment->course_id);
            $courseAssignmentResults = $assignmentResults->filter(fn ($r) => $r->assignment->course_id === $enrollment->course_id);

            $testAvg = $courseTestResults->isNotEmpty()
                ? (int) round($courseTestResults->avg(fn ($r) => $r->score / $r->test->total_marks * 100))
                : null;

            $assignmentAvg = $courseAssignmentResults->isNotEmpty()
                ? (int) round($courseAssignmentResults->avg(fn ($r) => $r->score / $r->assignment->max_score * 100))
                : null;

            return [
                'course' => $enrollment->course,
                'progress' => $enrollment->progress,
                'test_avg' => $testAvg,
                'assignment_avg' => $assignmentAvg,
                'test_results' => $courseTestResults,
                'assignment_results' => $courseAssignmentResults,
            ];
        });

        return view('dashboard.results', compact('byCourse'));
    }

    public function certificates()
    {
        $certificates = Auth::user()->certificates()->with('course.teacher')->get();
        $enrollments = Auth::user()->enrollments()->with('course')->get();

        return view('dashboard.certificates', compact('certificates', 'enrollments'));
    }

    public function profile()
    {
        return view('dashboard.profile', ['user' => Auth::user()]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'grade' => ['required', 'in:first,second,third'],
        ], [], [
            'name' => 'الاسم',
            'phone' => 'رقم الهاتف',
            'grade' => 'الصف الدراسي',
        ]);

        $user->update($request->only('name', 'phone', 'grade'));

        return back()->with('status', 'تم تحديث بياناتك بنجاح.');
    }

    public function settings()
    {
        return view('dashboard.settings', ['user' => Auth::user()]);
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

    public function updateNotificationPrefs(Request $request): RedirectResponse
    {
        Auth::user()->update([
            'notify_email' => $request->boolean('notify_email'),
            'notify_sms' => $request->boolean('notify_sms'),
        ]);

        return back()->with('status', 'تم تحديث تفضيلات الإشعارات.');
    }

    public function markNotificationsRead(): RedirectResponse
    {
        Auth::user()->appNotifications()->unread()->update(['read_at' => now()]);

        return back();
    }
}
