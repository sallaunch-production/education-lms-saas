<?php

namespace App\Services;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizAttemptAnswer;
use App\Models\QuestionOption;
use App\Models\User;
use App\Models\CourseEnrollment; //exist
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class QuizAttemptService
{

    public function __construct(private QuizResultService $results)
    {
    }

    public function start(int $quizId, int $userId): QuizAttempt
    {
        return DB::transaction(function () use ($quizId, $userId) {

            // 1. Lock quiz to prevent concurrent attempt creation.
            $quiz = Quiz::query()
                ->whereKey($quizId)
                ->lockForUpdate()
                ->firstOrFail();

            // 2. Validate quiz availability.
            $this->validateQuizAvailability($quiz);

            // 3. Validate student existence.
            User::query()->findOrFail($userId);

            // 4. Validate active course enrollment when applicable.
            $this->validateStudentEnrollment(
                $quiz->course_id,
                $userId
            );

            // 4b. Close stale attempts whose time limit has passed.
            $stale = QuizAttempt::query()
                ->where('quiz_id', $quiz->id)
                ->where('user_id', $userId)
                ->where('status', 'in_progress')
                ->get()
                ->filter(fn ($a) => $a->isExpired($quiz));
        
                foreach ($stale as $staleAttempt) {
                    try {
                        $this->results->finalize($staleAttempt); // auto-submit and grade
                    } catch (\Throwable $e) {
                        // Grading service is down: do not block the student.
                        // Mark the attempt as expired; it can be graded later.
                        Log::warning('Auto-grade failed for stale attempt', [
                            'attempt_id' => $staleAttempt->id,
                            'error' => $e->getMessage(),
                        ]);

                        $staleAttempt->update([
                            'status' => 'expired',
                            'submitted_at' => $staleAttempt->submitted_at ?? now(),
                        ]);
                    }
                }

            // 5. Prevent duplicate active attempts.
            $existingAttempt = QuizAttempt::query()
                ->where('quiz_id', $quiz->id)
                ->where('user_id', $userId)
                ->where('status', 'in_progress')
                ->exists();

            if ($existingAttempt) {
                throw ValidationException::withMessages([
                    'attempt' => 'You already have an active quiz attempt.',
                ]);
            }

            // 6. Calculate the next attempt number.
            $lastAttemptNumber = QuizAttempt::query()
                ->where('quiz_id', $quiz->id)
                ->where('user_id', $userId)
                ->max('attempt_number') ?? 0;

            $attemptNumber = $lastAttemptNumber + 1;

            // 7. Validate maximum attempts.
            if (
                $quiz->max_attempts > 0 &&
                $attemptNumber > $quiz->max_attempts
            ) {
                throw ValidationException::withMessages([
                    'attempt' => 'Maximum quiz attempts reached.',
                ]);
            }

            // 8. Fetch questions and their options.
            $questions = $quiz->questions()
                ->where('questions.is_active', true)
                ->with([
                    'options' => fn($query) => $query->orderBy('sort_order'),
                ])
                ->orderByPivot('position')
                ->get();

            if ($questions->isEmpty()) {
                throw ValidationException::withMessages([
                    'quiz' => 'This quiz does not have any questions.',
                ]);
            }

            // 9. Shuffle questions when enabled.
            if ($quiz->shuffle_questions) {
                $questions = $questions->shuffle()->values();
            }

            // 10. Calculate total points.
            $totalPoints = $questions->sum(
                fn($question) => (float) $question->pivot->points
            );

            // 11. Create quiz attempt.
            $attempt = QuizAttempt::create([
                'quiz_id' => $quiz->id,
                'user_id' => $userId,
                'attempt_number' => $attemptNumber,
                'status' => 'in_progress',
                'started_at' => now(),
                'total_points' => $totalPoints,
            ]);

            // 12. Create immutable question snapshots.
            foreach ($questions as $index => $question) {

                $questionSnapshot = [
                    'question' => Arr::except(
                        $question->attributesToArray(),
                        [
                            'created_at',
                            'updated_at',
                            'deleted_at',
                            'correct_answer',
                            'answer_key',
                            'explanation',
                        ]
                    ),

                    'options' => $question->options
                        ->map(fn($option) => Arr::except(
                            $option->attributesToArray(),
                            [
                                'created_at',
                                'updated_at',
                                'deleted_at',
                                'is_correct',
                                'correct_answer',
                                'answer_key',
                                'explanation',
                            ]
                        ))
                        ->values()
                        ->all(),

                    'original_position' => $question->pivot->position,
                ];

                QuizAttemptAnswer::create([
                    'quiz_attempt_id' => $attempt->id,
                    'question_id' => $question->id,
                    'question_snapshot' => $questionSnapshot,
                    'position' => $index + 1,
                    'points' => $question->pivot->points,
                    'awarded_points' => 0,
                    'is_correct' => null,
                ]);
            }

            return $attempt->load('answers');

        }, attempts: 3);
    }

    /**
     * Validate quiz publication and availability.
     */
    private function validateQuizAvailability(Quiz $quiz): void
    {
        if ($quiz->status !== 'published') {
            throw ValidationException::withMessages([
                'quiz' => 'This quiz is not published.',
            ]);
        }

        if (
            $quiz->available_from &&
            now()->lt($quiz->available_from)
        ) {
            throw ValidationException::withMessages([
                'quiz' => 'This quiz is not available yet.',
            ]);
        }

        if (
            $quiz->available_until &&
            now()->gte($quiz->available_until)
        ) {
            throw ValidationException::withMessages([
                'quiz' => 'This quiz is no longer available.',
            ]);
        }
    }

    /**
     * Validate active student enrollment.
     */
    private function validateStudentEnrollment(
        ?int $courseId,
        int $userId
    ): void {
        if ($courseId === null) {
            return;
        }

        $isEnrolled = CourseEnrollment::query()
            ->where('course_id', $courseId)
            ->where('user_id', $userId)
            ->where('status', 'active')
            ->exists();

        if (!$isEnrolled) {
            throw ValidationException::withMessages([
                'enrollment' => 'You are not actively enrolled in the course.',
            ]);
        }
    }

    public function saveAnswer(QuizAttempt $attempt, int $questionId, ?int $optionId): QuizAttemptAnswer
    {
        $this->ensureOpen($attempt);

        $answer = $attempt->answers()
            ->where('question_id', $questionId)
            ->firstOrFail();

        if ($optionId !== null) {
            $belongs = QuestionOption::query()
                ->whereKey($optionId)
                ->where('question_id', $questionId)
                ->exists();

            if (!$belongs) {
                throw ValidationException::withMessages([
                    'selected_option_id' => 'Option does not belong to this question.',
                ]);
            }
        }

        $answer->update([
            'selected_option_id' => $optionId,
            'answered_at' => $optionId ? now() : null,
        ]);

        return $answer;
    }

    private function ensureOpen(QuizAttempt $attempt): void
    {
        if ($attempt->status !== 'in_progress') {
            throw ValidationException::withMessages([
                'attempt' => 'This attempt is no longer open.',
            ]);
        }


        // toleransi 30 detik untuk latensi jaringan
        if ($attempt->isExpired()) {
            throw ValidationException::withMessages([
                'attempt' => 'Time limit exceeded.',
            ]);
        }
    }
    
}