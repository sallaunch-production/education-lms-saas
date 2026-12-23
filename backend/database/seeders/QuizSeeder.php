<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuizSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $now = now();
            $quizzes = DB::table('quizzes')->whereNotNull('question_category_id')->get();

            foreach ($quizzes as $quiz) {
                $questions = DB::table('questions')
                    ->where('question_category_id', $quiz->question_category_id)
                    ->where('is_active', true)
                    ->whereNull('deleted_at')
                    ->orderBy('code')
                    ->get(['id', 'default_points']);

                foreach ($questions as $i => $question) {
                    DB::table('quiz_questions')->updateOrInsert(
                        ['quiz_id' => $quiz->id, 'question_id' => $question->id],
                        [
                            'position' => $i + 1,
                            'points' => $question->default_points,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]
                    );
                }
            }
        });
    }
}
