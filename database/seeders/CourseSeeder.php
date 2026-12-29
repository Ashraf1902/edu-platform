<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $ahmed = Teacher::where('subject', 'الرياضيات')->first();
        $maya = Teacher::where('subject', 'الفيزياء')->first();
        $tarek = Teacher::where('subject', 'الكيمياء')->first();
        $sara = Teacher::where('subject', 'اللغة الإنجليزية')->first();

        $courses = [
            [
                'teacher_id' => $ahmed->id,
                'title' => 'الرياضيات — الجبر والهندسة',
                'subject' => 'الرياضيات',
                'grade' => 'third',
                'description' => 'دورة شاملة تغطي الجبر والهندسة الفراغية لطلاب الثالث الثانوي.',
                'price' => 599,
                'rating' => 4.9,
                'students_count' => 3200,
                'lessons_count' => 42,
                'hours_count' => 35,
            ],
            [
                'teacher_id' => $maya->id,
                'title' => 'الفيزياء الحديثة',
                'subject' => 'الفيزياء',
                'grade' => 'second',
                'description' => 'شرح مبسط للفيزياء الحديثة والميكانيكا مع حل مسائل تطبيقية.',
                'price' => 549,
                'rating' => 4.8,
                'students_count' => 2800,
                'lessons_count' => 38,
                'hours_count' => 28,
            ],
            [
                'teacher_id' => $tarek->id,
                'title' => 'الكيمياء العضوية',
                'subject' => 'الكيمياء',
                'grade' => 'third',
                'description' => 'دورة متكاملة في الكيمياء العضوية مع مراجعات وامتحانات دورية.',
                'price' => 549,
                'rating' => 4.7,
                'students_count' => 2450,
                'lessons_count' => 34,
                'hours_count' => 26,
            ],
            [
                'teacher_id' => $sara->id,
                'title' => 'الإنجليزية — القواعد والمحادثة',
                'subject' => 'اللغة الإنجليزية',
                'grade' => 'first',
                'description' => 'إتقان قواعد اللغة الإنجليزية ومهارات المحادثة من الصفر.',
                'price' => 499,
                'rating' => 4.9,
                'students_count' => 4100,
                'lessons_count' => 48,
                'hours_count' => 40,
            ],
        ];

        foreach ($courses as $course) {
            Course::create($course);
        }
    }
}
