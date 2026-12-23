<?php

namespace App\Actions\Quiz;

use App\Models\QuizAttempt;
use App\Services\QuizAttemptService;

class StartQuizAttemptAction
{
    public function __construct(
        private readonly QuizAttemptService $quizAttemptService
    ) {}

    public function execute(
        int $quizId,
        int $userId
    ): QuizAttempt {
        return $this->quizAttemptService->start(
            $quizId,
            $userId
        );
    }
}
