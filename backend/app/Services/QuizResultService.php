<?php

namespace App\Services;

use App\Models\QuizAttempt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
// 04-12-2026
class QuizResultService
{
    // Tipe soal yang bisa dinilai otomatis oleh Go saat ini.
    private const AUTO_GRADED_TYPES = ['single_choice', 'multiple_choice', 'true_false'];

    public function __construct(private GradingClient $grader)
    {
    }

    public function finalize(QuizAttempt $attempt): QuizAttempt
    {
        return DB::transaction(function () use ($attempt) {
            $attempt = QuizAttempt::whereKey($attempt->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($attempt->status === 'graded') {
                return $attempt; // jangan menilai dua kali
            }

            $attempt->load(['answers.question.options', 'answers.selectedOption']);

            // Bobot soal per quiz (fallback jika answers.points masih 0)
            $quizPoints = DB::table('quiz_questions')
                ->where('quiz_id', $attempt->quiz_id)
                ->pluck('points', 'question_id');

            $total  = 0.0;
            $earned = 0.0;

            foreach ($attempt->answers as $answer) {
                $question = $answer->question;

                $points = (float) $answer->points;
                if ($points <= 0) {
                    $points = (float) ($quizPoints[$question->id] ?? $question->default_points);
                }
                $total += $points;

                // Tipe soal yang belum didukung: dinilai manual nanti
                if (!in_array($question->type, self::AUTO_GRADED_TYPES, true)) {
                    Log::info('Question type not auto-graded', [
                        'question_id' => $question->id,
                        'type'        => $question->type,
                    ]);
                    $answer->update(['points' => $points, 'is_correct' => null, 'awarded_points' => 0]);
                    continue;
                }

                // Tidak dijawab: 0 tanpa memanggil Go (Go menolak jawaban kosong)
                if ($answer->selectedOption === null) {
                    $answer->update(['points' => $points, 'is_correct' => false, 'awarded_points' => 0]);
                    continue;
                }

                $correctOption = $question->options->firstWhere('is_correct', true);

                if ($correctOption === null) {
                    throw new \RuntimeException("Question {$question->id} has no correct option.");
                }

                $result = $this->grader->grade([
                    'submission_id'   => (int) $attempt->id,
                    'question_id'     => (int) $question->id,
                    'topic'           => '',
                    'expected_answer' => (string) $correctOption->option_label,
                    'student_answer'  => (string) $answer->selectedOption->option_label,
                ]);

                $awarded = round($points * $result['score'] / 100, 2);
                $earned += $awarded;

                $answer->update([
                    'points'         => $points,
                    'is_correct'     => $result['is_correct'],
                    'awarded_points' => $awarded,
                ]);
            }

        $attempt->loadMissing('quiz');
        $percentage = $total > 0 ? round($earned / $total * 100, 2) : 0;

        $attempt->update([
            'total_points'     => $total,
            'earned_points'    => $earned,
            'score_percentage' => $percentage,
            'is_passed'        => $percentage >= (float) $attempt->quiz->passing_score,
            'status'           => 'graded',
            'submitted_at'     => $attempt->submitted_at ?? now(),
            'graded_at'        => now(),
        ]);

            return $attempt->fresh();
        });
    }
}