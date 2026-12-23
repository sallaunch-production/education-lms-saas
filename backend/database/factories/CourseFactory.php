<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CourseFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(3);

        return [

            'title' => $title,

            'slug' => Str::slug($title),

            'description' => fake()->paragraph(),

            'price' => fake()->numberBetween(0, 500000),

            'level' => fake()->randomElement([
                'beginner',
                'intermediate',
                'advanced',
            ]),

            'is_published' => true,

        ];
    }
}
