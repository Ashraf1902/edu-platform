<?php

namespace Database\Seeders;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        $teachers = [
            [
                'name' => 'أ. أحمد سليم',
                'email' => 'ahmed.saleem@teacher.demo',
                'subject' => 'الرياضيات',
                'bio' => 'خبرة 15 عاماً في تدريس الرياضيات لطلاب الثانوية العامة، متخصص في تبسيط الجبر والهندسة.',
                'experience_years' => 15,
                'rating' => 4.9,
                'students_count' => 3200,
                'color_from' => '#4f46e5',
                'color_to' => '#06b6d4',
            ],
            [
                'name' => 'أ. مى عبدالله',
                'email' => 'maya.abdullah@teacher.demo',
                'subject' => 'الفيزياء',
                'bio' => 'متخصصة في شرح الفيزياء الحديثة والميكانيكا بأسلوب تفاعلي مبسط.',
                'experience_years' => 12,
                'rating' => 4.8,
                'students_count' => 2800,
                'color_from' => '#7c3aed',
                'color_to' => '#4f46e5',
            ],
            [
                'name' => 'أ. طارق حسن',
                'email' => 'tarek.hassan@teacher.demo',
                'subject' => 'الكيمياء',
                'bio' => 'خبير في الكيمياء العضوية وغير العضوية، يركز على الربط بين المفاهيم والتطبيقات.',
                'experience_years' => 14,
                'rating' => 4.7,
                'students_count' => 2450,
                'color_from' => '#059669',
                'color_to' => '#0ea5e9',
            ],
            [
                'name' => 'أ. سارة يوسف',
                'email' => 'sara.youssef@teacher.demo',
                'subject' => 'اللغة الإنجليزية',
                'bio' => 'متخصصة في القواعد والمحادثة، تساعد الطلاب على إتقان اللغة الإنجليزية بثقة.',
                'experience_years' => 10,
                'rating' => 4.9,
                'students_count' => 4100,
                'color_from' => '#dc2626',
                'color_to' => '#f59e0b',
            ],
        ];

        foreach ($teachers as $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make('password'),
                'role' => 'teacher',
            ]);

            Teacher::create([
                'user_id' => $user->id,
                'name' => $data['name'],
                'subject' => $data['subject'],
                'bio' => $data['bio'],
                'experience_years' => $data['experience_years'],
                'rating' => $data['rating'],
                'students_count' => $data['students_count'],
                'color_from' => $data['color_from'],
                'color_to' => $data['color_to'],
            ]);
        }
    }
}
