<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

class LessonFactory extends Factory
{
    public function definition(): array
    {
        return [

            'course_id' => Course::factory(),

            'week' => fake()->numberBetween(1, 15),

            'title' => fake()->sentence(),

            'content' => fake()->paragraph(5),

            'zoom_link' => 'https://meet.google.com',

            'is_exam' => false,

        ];
    }
}
