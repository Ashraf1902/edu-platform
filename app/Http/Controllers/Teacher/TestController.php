<?php

namespace App\Http\Controllers\Teacher;

use App\Models\Lesson;
use App\Models\Question;
use App\Models\Test;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class TestController extends TeacherBaseController
{
    public function index()
    {
        $tests = Test::whereIn('course_id', $this->teacherCourseIds())
            ->with('course')
            ->withCount(['results', 'questions'])
            ->orderByDesc('scheduled_at')
            ->get();

        return view('teacher.tests.index', compact('tests'));
    }

    public function create()
    {
        return view('teacher.tests.form', [
            'test' => null,
            'courses' => $this->teacher()->courses,
            'lessons' => $this->lessonsForForm(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $test = Test::create($this->validated($request));

        return redirect()->route('teacher.tests.questions', $test)->with('status', 'تم إنشاء الاختبار — أضف الأسئلة الآن.');
    }

    public function edit(Test $test)
    {
        abort_unless($this->teacherCourseIds()->contains($test->course_id), 403);

        return view('teacher.tests.form', [
            'test' => $test,
            'courses' => $this->teacher()->courses,
            'lessons' => $this->lessonsForForm(),
        ]);
    }

    public function update(Request $request, Test $test): RedirectResponse
    {
        abort_unless($this->teacherCourseIds()->contains($test->course_id), 403);

        $test->update($this->validated($request));

        return redirect()->route('teacher.tests')->with('status', 'تم تحديث بيانات الاختبار.');
    }

    public function destroy(Test $test): RedirectResponse
    {
        abort_unless($this->teacherCourseIds()->contains($test->course_id), 403);

        $test->delete();

        return back()->with('status', 'تم حذف الاختبار.');
    }

    public function results(Test $test)
    {
        abort_unless($this->teacherCourseIds()->contains($test->course_id), 403);

        $test->load('course');
        $results = $test->results()->with('user')->orderByDesc('score')->get();

        $average = $results->isNotEmpty() ? round($results->avg('score'), 1) : null;
        $highest = $results->max('score');
        $lowest = $results->min('score');

        return view('teacher.tests.results', compact('test', 'results', 'average', 'highest', 'lowest'));
    }

    /**
     * The inline question/option builder page: shows existing questions and
     * a form to add a new one, all on a single page.
     */
    public function questions(Test $test)
    {
        abort_unless($this->teacherCourseIds()->contains($test->course_id), 403);

        $test->load(['course', 'questions.options']);

        return view('teacher.tests.questions', compact('test'));
    }

    public function storeQuestion(Request $request, Test $test): RedirectResponse
    {
        abort_unless($this->teacherCourseIds()->contains($test->course_id), 403);

        [$questionText, $points, $options, $correctIndex] = $this->validatedQuestion($request);

        $question = $test->questions()->create([
            'question' => $questionText,
            'order_index' => $test->questions()->max('order_index') + 1,
            'points' => $points,
        ]);

        foreach ($options as $i => $optionText) {
            $question->options()->create([
                'option_text' => $optionText,
                'is_correct' => $i === $correctIndex,
                'order_index' => $i + 1,
            ]);
        }

        return back()->with('status', 'تمت إضافة السؤال بنجاح.');
    }

    public function editQuestion(Question $question)
    {
        $question->load(['test.course', 'options']);

        abort_unless($this->teacherCourseIds()->contains($question->test->course_id), 403);

        return view('teacher.tests.question-edit', compact('question'));
    }

    public function updateQuestion(Request $request, Question $question): RedirectResponse
    {
        $question->load('test');

        abort_unless($this->teacherCourseIds()->contains($question->test->course_id), 403);

        [$questionText, $points, $options, $correctIndex] = $this->validatedQuestion($request);

        $question->update(['question' => $questionText, 'points' => $points]);

        // Simplest reliable way to keep options in sync: replace them entirely.
        $question->options()->delete();
        foreach ($options as $i => $optionText) {
            $question->options()->create([
                'option_text' => $optionText,
                'is_correct' => $i === $correctIndex,
                'order_index' => $i + 1,
            ]);
        }

        return redirect()->route('teacher.tests.questions', $question->test)->with('status', 'تم تحديث السؤال بنجاح.');
    }

    public function destroyQuestion(Question $question): RedirectResponse
    {
        $question->load('test');

        abort_unless($this->teacherCourseIds()->contains($question->test->course_id), 403);

        $question->delete();

        return back()->with('status', 'تم حذف السؤال.');
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'lesson_id' => ['nullable', 'exists:lessons,id'],
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:quiz,exam'],
            'scheduled_at' => ['required', 'date'],
            'duration_minutes' => ['required', 'integer', 'min:1'],
            'total_marks' => ['required', 'integer', 'min:1'],
        ], [], [
            'course_id' => 'الدورة', 'lesson_id' => 'الدرس المرتبط', 'title' => 'عنوان الاختبار',
            'type' => 'نوع الاختبار', 'scheduled_at' => 'موعد الاختبار',
            'duration_minutes' => 'المدة بالدقائق', 'total_marks' => 'الدرجة الكلية',
        ]);

        abort_unless($this->teacherCourseIds()->contains((int) $data['course_id']), 403);

        return $data;
    }

    protected function validatedQuestion(Request $request): array
    {
        $request->validate([
            'question' => ['required', 'string', 'max:1000'],
            'points' => ['required', 'integer', 'min:1', 'max:100'],
            'options' => ['required', 'array', 'min:2'],
            'options.*' => ['nullable', 'string', 'max:255'],
            'correct_option' => ['required', 'integer'],
        ], [], [
            'question' => 'نص السؤال', 'points' => 'الدرجة', 'options' => 'الخيارات', 'correct_option' => 'الإجابة الصحيحة',
        ]);

        $options = array_values(array_filter($request->options, fn ($opt) => trim((string) $opt) !== ''));

        if (count($options) < 2) {
            throw ValidationException::withMessages(['options' => 'يجب إدخال خيارين على الأقل.']);
        }

        $correctText = $request->options[$request->correct_option] ?? null;
        if (! $correctText || trim($correctText) === '') {
            throw ValidationException::withMessages(['correct_option' => 'يجب اختيار إجابة صحيحة من بين الخيارات المكتوبة.']);
        }

        $correctIndex = array_search($correctText, $options, true);

        return [$request->question, (int) $request->points, $options, $correctIndex];
    }

    protected function lessonsForForm()
    {
        return Lesson::whereIn('course_id', $this->teacherCourseIds())->with('course')->orderBy('course_id')->orderBy('order_index')->get();
    }
}
