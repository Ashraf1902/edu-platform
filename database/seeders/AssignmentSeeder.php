<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class AssignmentSeeder extends Seeder
{
    public function run(): void
    {
        $dueOffsets = [2, 4, 6, 8]; // days from now, staggered per course

        Course::all()->values()->each(function (Course $course, $i) use ($dueOffsets) {
            // Already-graded assignment.
            $course->assignments()->create([
                'title' => 'واجب '.$course->subject.' — الوحدة الأولى',
                'description' => 'حل التمارين المرفقة وأرسل الحل قبل الموعد النهائي.',
                'due_at' => now()->subDays(5 + $i),
                'max_score' => 20,
            ]);

            // Upcoming assignment.
            $course->assignments()->create([
                'title' => 'واجب '.$course->subject.' — مراجعة عامة',
                'description' => 'مراجعة شاملة على الوحدة الحالية مع حل نموذج امتحان.',
                'due_at' => now()->addDays($dueOffsets[$i] ?? 5)->setTime(23, 59),
                'max_score' => 20,
            ]);
        });
    }
}
