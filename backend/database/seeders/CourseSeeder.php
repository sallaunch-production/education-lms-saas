<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Seed the application's course data.
     */
    public function run(): void
    {
        // Master course data for Elementary School LMS.
        $courses = [

            [
                'title' => 'Basic Reading and Writing',
                'slug' => 'basic-reading-and-writing',
                'description' => 'Learn letters, syllables, simple words, and short sentence writing through fun and engaging activities.',
                'level' => 'beginner',
                'price' => 0,
                'is_published' => true,
            ],

            [
                'title' => 'Basic Mathematics',
                'slug' => 'basic-mathematics',
                'description' => 'Learn numbers, addition, subtraction, basic multiplication, and interactive practice exercises.',
                'level' => 'beginner',
                'price' => 0,
                'is_published' => true,
            ],

            [
                'title' => 'English for Kids',
                'slug' => 'english-for-kids',
                'description' => 'Build English vocabulary through pictures, songs, games, and pronunciation practice.',
                'level' => 'beginner',
                'price' => 0,
                'is_published' => true,
            ],

            [
                'title' => 'Natural Science',
                'slug' => 'natural-science',
                'description' => 'Explore plants, animals, the human body, weather, and the surrounding environment through interactive learning.',
                'level' => 'beginner',
                'price' => 0,
                'is_published' => true,
            ],

            [
                'title' => 'Pancasila Education',
                'slug' => 'pancasila-education',
                'description' => 'Introduce the values of Pancasila, discipline, responsibility, cooperation, and tolerance from an early age.',
                'level' => 'beginner',
                'price' => 0,
                'is_published' => true,
            ],

            [
                'title' => 'Arts, Culture, and Crafts',
                'slug' => 'arts-culture-and-crafts',
                'description' => 'Develop creativity through drawing, coloring, crafting, and other simple artistic activities.',
                'level' => 'beginner',
                'price' => 0,
                'is_published' => true,
            ],

            [
                'title' => 'Physical Education',
                'slug' => 'physical-education',
                'description' => 'Learn the importance of exercise, physical fitness, educational games, and maintaining a healthy lifestyle.',
                'level' => 'beginner',
                'price' => 0,
                'is_published' => true,
            ],

        ];

        // Assign every course to every teacher.
        User::role('teacher')
            ->get()
            ->each(function (User $teacher) use ($courses) {

                foreach ($courses as $course) {

                    Course::factory()
                        ->for($teacher, 'teacher')
                        ->create($course);

                }

            });
    }
}
