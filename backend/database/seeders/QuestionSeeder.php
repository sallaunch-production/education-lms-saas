<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuestionSeeder extends Seeder
{


    public function run(): void
    {
        // [code, category slug, question, explanation, [A,B,C,D], correct label]
        $questions = [
            // Letters and Syllables
            ['LS-001', 'letters-and-syllables', 'What is the first letter of the word "BOOK"?', 'The word BOOK starts with the letter B.', ['B', 'O', 'K', 'A'], 'A'],
            ['LS-002', 'letters-and-syllables', 'How many syllables are in the word "TA-BLE"?', 'TA-BLE has 2 syllables.', ['1', '2', '3', '4'], 'B'],
            ['LS-003', 'letters-and-syllables', 'Putting the letters B and A together makes the syllable...', 'B + A is read as BA.', ['BA', 'BI', 'BU', 'BE'], 'A'],
            ['LS-004', 'letters-and-syllables', 'Which of these is a vowel?', 'The vowels are A, E, I, O, and U.', ['A', 'B', 'C', 'D'], 'A'],
            ['LS-005', 'letters-and-syllables', 'What is the first syllable of "PA-PER"?', 'PA-PER is read as PA, then PER.', ['PA', 'PER', 'PE', 'AP'], 'A'],

            // Arithmetic
            ['AR-001', 'arithmetic', '7 + 5 = ...', '7 plus 5 equals 12.', ['10', '11', '12', '13'], 'C'],
            ['AR-002', 'arithmetic', '15 - 8 = ...', '15 minus 8 equals 7.', ['6', '7', '8', '9'], 'B'],
            ['AR-003', 'arithmetic', '4 x 6 = ...', '4 times 6 equals 24.', ['20', '24', '28', '30'], 'B'],
            ['AR-004', 'arithmetic', '18 / 3 = ...', '18 divided by 3 equals 6.', ['5', '6', '7', '9'], 'B'],
            ['AR-005', 'arithmetic', '9 + 14 = ...', '9 plus 14 equals 23.', ['21', '22', '23', '24'], 'C'],
        ];

        $teacherId = User::role('teacher')->orderBy('id')->firstOrFail()->id;

        DB::transaction(function () use ($questions, $teacherId) {
            $now = now();

            foreach ($questions as [$code, $slug, $content, $explanation, $options, $correct]) {
                $categoryId = DB::table('question_categories')->where('slug', $slug)->value('id');

                if (!$categoryId) {
                    throw new \RuntimeException("Category '{$slug}' not found. Run QuestionCategorySeeder first.");
                }

                DB::table('questions')->updateOrInsert(
                    ['code' => $code],
                    [
                        'question_category_id' => $categoryId,
                        'created_by' => $teacherId,
                        'type' => 'multiple_choice',
                        'content' => $content,
                        'explanation' => $explanation,
                        'difficulty_level' => 'easy',
                        'default_points' => 10,
                        'is_active' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );

                $questionId = DB::table('questions')->where('code', $code)->value('id');

                foreach ($options as $i => $text) {
                    $label = chr(65 + $i); // A, B, C, D

                    DB::table('question_options')->updateOrInsert(
                        ['question_id' => $questionId, 'option_label' => $label],
                        [
                            'content' => $text,
                            'is_correct' => $label === $correct,
                            'sort_order' => $i + 1,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]
                    );
                }
            }
        });
    }
}