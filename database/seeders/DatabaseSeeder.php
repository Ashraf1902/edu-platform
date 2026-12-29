<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            TeacherSeeder::class,
            CourseSeeder::class,
            LessonSeeder::class,
            TestSeeder::class,
            AssignmentSeeder::class,
            PlanSeeder::class,
            DemoStudentSeeder::class,
        ]);
    }
}
