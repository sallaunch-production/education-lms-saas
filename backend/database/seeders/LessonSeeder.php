<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Database\Seeder;

class LessonSeeder extends Seeder
{
    public function run(): void
    {
        $course = Course::first();

        $lessons = [

            [1, 'Knowing Yourself'],
            [2, 'Respect and Good Manners'],
            [3, 'Honesty'],
            [4, 'Discipline'],
            [5, 'Responsibility'],
            [6, 'Empathy'],
            [7, 'Teamwork'],
            [8, 'Midterm Examination'],
            [9, 'Managing Emotions'],
            [10, 'Tolerance'],
            [11, 'Respecting Parents'],
            [12, 'Caring for the Environment'],
            [13, 'Leadership'],
            [14, 'Self Reflection'],
            [15, 'Final Examination'],

        ];

        foreach ($lessons as [$week, $title]) {

            Lesson::create([
                'course_id' => $course->id,
                'week' => $week,
                'position' => $week,
                'title' => $title,
                'content' => "Learning material for week {$week}.",
                'is_published' => true,
                'published_at' => now(),
            ]);

        }
    }
}
