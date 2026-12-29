<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class LessonSeeder extends Seeder
{
    protected array $titlesBySubject = [
        'الرياضيات' => [
            'مقدمة في الجبر', 'المعادلات من الدرجة الأولى', 'المعادلات التربيعية',
            'الهندسة الفراغية', 'المتجهات', 'مراجعة شاملة على الوحدة',
        ],
        'الفيزياء' => [
            'قوانين نيوتن — الجزء الأول', 'قوانين نيوتن — الجزء الثاني', 'الشغل والطاقة',
            'الحركة الدورانية', 'الديناميكا الحرارية', 'مراجعة الميكانيكا',
        ],
        'الكيمياء' => [
            'الهيدروكربونات المشبعة', 'الهيدروكربونات غير المشبعة', 'الكحولات والفينولات',
            'الأحماض الكربوكسيلية', 'البوليمرات', 'مراجعة الكيمياء العضوية',
        ],
        'اللغة الإنجليزية' => [
            'Present & Past Tenses', 'Modal Verbs', 'Conditional Sentences',
            'Reading Comprehension', 'Essay Writing', 'Full Grammar Review',
        ],
    ];

    public function run(): void
    {
        // Placeholder embed/PDF for demo purposes — swap for real Vimeo/Bunny/Mux
        // embed URLs and hosted PDFs per lesson in production.
        $sampleVideoEmbed = 'https://player.vimeo.com/video/76979871?title=0&byline=0&portrait=0';
        $samplePdf = 'https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf';

        Course::with('teacher')->get()->each(function (Course $course) use ($sampleVideoEmbed, $samplePdf) {
            $titles = $this->titlesBySubject[$course->subject] ?? ['مقدمة', 'الدرس الثاني', 'الدرس الثالث'];

            foreach ($titles as $i => $title) {
                $course->lessons()->create([
                    'title' => $title,
                    'order_index' => $i + 1,
                    'duration_minutes' => [25, 30, 35, 20, 40, 45][$i] ?? 30,
                    'video_url' => $sampleVideoEmbed,
                    'pdf_url' => in_array($i, [0, 2]) ? $samplePdf : null,
                    'is_preview' => $i === 0,
                ]);
            }
        });
    }
}
