<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Services\QuizAttemptService;
use App\Services\QuizResultService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class QuizAttemptController extends Controller
{
    public function __construct(
        private QuizAttemptService $attempts,
        private QuizResultService $results,
    ) {

    }

    
     // Start a quiz attempt and return the questions to the client (Flutter).
    
     // Security: the response is built from an explicit whitelist, so only fields
     // the client needs to render a question are exposed. The answer key
     // (is_correct) and internal metadata (created_by, is_active, category, etc.)
     // never leave the server, even if the stored snapshot contains them later.
    
    public function start(Request $request, Quiz $quiz): JsonResponse
    {
        // Create (or resume) the attempt for the authenticated user.
        $attempt = $this->attempts->start($quiz->id, $request->user()->id);

        return response()->json([
            'data' => [
                'attempt_id' => $attempt->id,
                'started_at' => $attempt->started_at,
                'questions' => $attempt->answers->sortBy('position')->values()->map(fn ($a) => [
                    'question_id' => $a->question_id,
                    'position' => $a->position,
                    'points' => $a->points,

                    // Whitelist: copy only display fields from the stored snapshot.
                    // Never return $a->question_snapshot directly, because any new
                    // field added to the snapshot would leak to the client.
                    'question_snapshot' => [
                        'question' => [
                            'id' => $a->question_snapshot['question']['id'] ?? null,
                            'type' => $a->question_snapshot['question']['type'] ?? null,
                            'content' => $a->question_snapshot['question']['content'] ?? null,
                        ],
                        'options' => collect($a->question_snapshot['options'] ?? [])
                            ->map(fn ($o) => [
                                'id' => $o['id'],
                                'content' => $o['content'],
                                'option_label' => $o['option_label'],
                                'sort_order' => $o['sort_order'],
                                // is_correct is intentionally NOT included.
                            ])->values(),
                    ],
                ]),
            ],
        ], 201);
    }

    public function answer(Request $request, QuizAttempt $quizAttempt, int $questionId): JsonResponse
    {
        $this->authorizeOwner($request, $quizAttempt);

        $data = $request->validate([
            'selected_option_id' => ['nullable', 'integer'],
        ]);

        $answer = $this->attempts->saveAnswer(
            $quizAttempt,
            $questionId,
            $data['selected_option_id'] ?? null
        );

        return response()->json([
            'data' => [
                'question_id' => $answer->question_id,
                'selected_option_id' => $answer->selected_option_id,
            ]
        ]);
    }

    public function submit(Request $request, QuizAttempt $quizAttempt): JsonResponse
    {
        $this->authorizeOwner($request, $quizAttempt);

        $graded = $this->results->finalize($quizAttempt)->load('answers');

        return response()->json([
            'data' => [
                'attempt_id' => $graded->id,
                'status' => $graded->status,
                'earned_points' => $graded->earned_points,
                'total_points' => $graded->total_points,
                'score_percentage' => $graded->score_percentage,
                'is_passed' => $graded->is_passed,
                'answers' => $graded->answers
                            ->sortBy('position')
                            ->values()
                            ->map(fn ($a) => [  
                                'question_id' => $a->question_id,
                                'is_correct' => $a->is_correct,
                                'awarded_points' => $a->awarded_points,
                            ]),
            ]   
        ]);
    }

    private function authorizeOwner(Request $request, QuizAttempt $attempt): void
    {
        abort_unless($attempt->user_id === $request->user()->id, 403);
    }

}