<?php

namespace Database\Seeders;

use App\Models\QuestionCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuestionCategorySeeder extends Seeder
{
    public function run(): void
    {
        $subjects = [
            [
                'name' => 'Mathematics',
                'slug' => 'mathematics',
                'description' => 'General mathematics category for learning and assessment.',
                'children' => [
                    ['Arithmetic', 'arithmetic', 'Addition, subtraction, multiplication, and division.'],
                    ['Fractions', 'fractions', 'Fractions, decimals, and percentages.'],
                    ['Algebra', 'algebra', 'Variables, expressions, and linear equations.'],
                    ['Geometry', 'geometry', 'Shapes, angles, area, perimeter, and volume.'],
                    ['Statistics', 'statistics', 'Basic statistics, data interpretation, and probability.'],
                ],
            ],
            [
                'name' => 'Reading and Writing',
                'slug' => 'reading-and-writing',
                'description' => 'Basic literacy: letters, words, and sentences.',
                'children' => [
                    ['Letters and Syllables', 'letters-and-syllables', 'Recognizing letters and forming syllables.'],
                    ['Simple Words', 'simple-words', 'Reading and spelling simple words.'],
                    ['Sentence Writing', 'sentence-writing', 'Writing short and simple sentences.'],
                    ['Reading Comprehension', 'reading-comprehension', 'Understanding short reading passages.'],
                ],
            ],
            [
                'name' => 'English for Kids',
                'slug' => 'english-for-kids',
                'description' => 'Basic English for young learners.',
                'children' => [
                    ['English Vocabulary', 'english-vocabulary', 'Everyday words with pictures.'],
                    ['English Pronunciation', 'english-pronunciation', 'Pronouncing common words correctly.'],
                    ['Simple Phrases', 'simple-phrases', 'Greetings and simple daily expressions.'],
                ],
            ],
            [
                'name' => 'Natural Science',
                'slug' => 'natural-science',
                'description' => 'Plants, animals, the human body, and the environment.',
                'children' => [
                    ['Plants', 'plants', 'Parts and needs of plants.'],
                    ['Animals', 'animals', 'Kinds of animals and their habitats.'],
                    ['Human Body', 'human-body', 'Body parts and their functions.'],
                    ['Weather and Environment', 'weather-and-environment', 'Weather, seasons, and caring for the environment.'],
                ],
            ],
            [
                'name' => 'Pancasila Education',
                'slug' => 'pancasila-education',
                'description' => 'Values of Pancasila and good character.',
                'children' => [
                    ['Pancasila Values', 'pancasila-values', 'Introduction to the five principles.'],
                    ['Discipline and Responsibility', 'discipline-and-responsibility', 'Daily discipline and responsibility.'],
                    ['Cooperation and Tolerance', 'cooperation-and-tolerance', 'Working together and respecting differences.'],
                ],
            ],
            [
                'name' => 'Arts, Culture, and Crafts',
                'slug' => 'arts-culture-and-crafts',
                'description' => 'Creativity through art, culture, and crafts.',
                'children' => [
                    ['Drawing and Coloring', 'drawing-and-coloring', 'Basic drawing and coloring skills.'],
                    ['Crafts', 'crafts', 'Simple handmade crafts.'],
                    ['Culture and Traditions', 'culture-and-traditions', 'Local culture and traditions.'],
                ],
            ],
            [
                'name' => 'Physical Education',
                'slug' => 'physical-education',
                'description' => 'Exercise, fitness, and healthy living.',
                'children' => [
                    ['Exercise and Fitness', 'exercise-and-fitness', 'Basic movements and physical fitness.'],
                    ['Educational Games', 'educational-games', 'Games that build teamwork and skills.'],
                    ['Healthy Lifestyle', 'healthy-lifestyle', 'Healthy habits and hygiene.'],
                ],
            ],
        ];

        DB::transaction(function () use ($subjects) {
            foreach ($subjects as $subject) {
                $parent = QuestionCategory::updateOrCreate(
                    ['slug' => $subject['slug']],
                    [
                        'parent_id' => null,
                        'name' => $subject['name'],
                        'description' => $subject['description'],
                        'is_active' => true,
                    ]
                );

                foreach ($subject['children'] as [$name, $slug, $description]) {
                    QuestionCategory::updateOrCreate(
                        ['slug' => $slug],
                        [
                            'parent_id' => $parent->id,
                            'name' => $name,
                            'description' => $description,
                            'is_active' => true,
                        ]
                    );
                }
            }
        });
    }
}
