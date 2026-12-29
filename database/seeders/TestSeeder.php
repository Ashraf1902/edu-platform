<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Test;
use Illuminate\Database\Seeder;

class TestSeeder extends Seeder
{
    protected array $questionBankBySubject = [
        'الرياضيات' => [
            ['q' => 'ما هو ناتج حل المعادلة: 2س + 4 = 10؟', 'options' => ['س = 2', 'س = 3', 'س = 4', 'س = 6'], 'correct' => 1],
            ['q' => 'مجموع زوايا المثلث يساوي؟', 'options' => ['90°', '180°', '270°', '360°'], 'correct' => 1],
            ['q' => 'ما هو الجذر التربيعي للعدد 81؟', 'options' => ['7', '8', '9', '11'], 'correct' => 2],
            ['q' => 'أي مما يلي معادلة من الدرجة الثانية؟', 'options' => ['س + 2 = 0', 'س² - 4 = 0', '2س = 8', 'س/2 = 4'], 'correct' => 1],
            ['q' => 'حجم المكعب الذي طول ضلعه 3 وحدات يساوي؟', 'options' => ['9', '18', '27', '81'], 'correct' => 2],
        ],
        'الفيزياء' => [
            ['q' => 'قانون نيوتن الأول يصف؟', 'options' => ['التسارع', 'القصور الذاتي', 'الطاقة', 'الشغل'], 'correct' => 1],
            ['q' => 'وحدة قياس القوة في النظام الدولي هي؟', 'options' => ['الجول', 'الواط', 'النيوتن', 'الباسكال'], 'correct' => 2],
            ['q' => 'الشغل يساوي القوة مضروبة في؟', 'options' => ['الزمن', 'الإزاحة', 'الكتلة', 'التسارع'], 'correct' => 1],
            ['q' => 'أي مما يلي كمية متجهة؟', 'options' => ['الكتلة', 'السرعة', 'الزمن', 'درجة الحرارة'], 'correct' => 1],
            ['q' => 'الطاقة الحركية تعتمد على؟', 'options' => ['الكتلة والسرعة', 'الزمن فقط', 'اللون', 'الحجم فقط'], 'correct' => 0],
        ],
        'الكيمياء' => [
            ['q' => 'الهيدروكربونات المشبعة تحتوي فقط على روابط؟', 'options' => ['أحادية', 'ثنائية', 'ثلاثية', 'أيونية'], 'correct' => 0],
            ['q' => 'الصيغة العامة للألكانات هي؟', 'options' => ['CnH2n', 'CnH2n+2', 'CnH2n-2', 'CnHn'], 'correct' => 1],
            ['q' => 'المجموعة الوظيفية للكحولات هي؟', 'options' => ['-COOH', '-OH', '-CHO', '-NH2'], 'correct' => 1],
            ['q' => 'أي غاز ينتج عن احتراق الهيدروكربونات الكامل؟', 'options' => ['الأكسجين', 'ثاني أكسيد الكربون', 'النيتروجين', 'الهيدروجين'], 'correct' => 1],
            ['q' => 'البوليمرات تتكون من تكرار وحدات تسمى؟', 'options' => ['أيونات', 'مونومرات', 'ذرات حرة', 'عناصر'], 'correct' => 1],
        ],
        'اللغة الإنجليزية' => [
            ['q' => 'Choose the correct past tense of "go":', 'options' => ['goed', 'went', 'gone', 'going'], 'correct' => 1],
            ['q' => 'Which modal verb expresses ability?', 'options' => ['must', 'can', 'should', 'will'], 'correct' => 1],
            ['q' => 'Complete: "If it rains, I ___ stay home."', 'options' => ['will', 'would', 'am', 'was'], 'correct' => 0],
            ['q' => 'Which sentence is in the present perfect?', 'options' => ['I eat lunch.', 'I have eaten lunch.', 'I ate lunch.', 'I am eating lunch.'], 'correct' => 1],
            ['q' => 'Choose the correct article: "___ apple a day"', 'options' => ['A', 'An', 'The', 'No article'], 'correct' => 1],
        ],
    ];

    protected function seedQuestions(Test $test, int $count): void
    {
        $bank = $this->questionBankBySubject[$test->course->subject] ?? [];

        foreach (array_slice($bank, 0, $count) as $i => $item) {
            $question = $test->questions()->create([
                'question' => $item['q'],
                'order_index' => $i + 1,
                'points' => 1,
            ]);

            foreach ($item['options'] as $optionIndex => $optionText) {
                $question->options()->create([
                    'option_text' => $optionText,
                    'is_correct' => $optionIndex === $item['correct'],
                    'order_index' => $optionIndex + 1,
                ]);
            }
        }
    }

    public function run(): void
    {
        $offsets = [3, 5, 9, 12]; // days from now for the upcoming test, staggered per course

        Course::with('lessons')->get()->values()->each(function (Course $course, $i) use ($offsets) {
            $firstLesson = $course->lessons->sortBy('order_index')->first();

            // A short quiz tied to the first lesson — already available, already taken by the demo student.
            $quiz = $course->tests()->create([
                'lesson_id' => $firstLesson?->id,
                'title' => 'اختبار قصير — '.$course->subject,
                'type' => 'quiz',
                'scheduled_at' => now()->subDays(10 + $i * 3),
                'duration_minutes' => 15,
                'total_marks' => 20,
            ]);
            $quiz->load('course');
            $this->seedQuestions($quiz, 3);

            // A bigger unit exam, upcoming, course-wide (not tied to a specific lesson).
            $exam = $course->tests()->create([
                'title' => 'اختبار الوحدة — '.$course->title,
                'type' => 'exam',
                'scheduled_at' => now()->addDays($offsets[$i] ?? 7)->setTime(10, 0),
                'duration_minutes' => 60,
                'total_marks' => 40,
            ]);
            $exam->load('course');
            $this->seedQuestions($exam, 5);
        });
    }
}
