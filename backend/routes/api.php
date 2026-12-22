<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\QuizAttemptController;


Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toIso8601String(),
    ]);
});

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    
    Route::get('/me', function(){
        return response()->json([
            'authenticated' => true,
            'user' => request()->user(), 
        ]);
    });
    
    Route::post('quizzes/{quiz}/attempts', [QuizAttemptController::class, 'start']);
    Route::put('quiz-attempts/{quizAttempt}/answers/{questionId}', [QuizAttemptController::class, 'answer']);
    Route::post('quiz-attempts/{quizAttempt}/submit', [QuizAttemptController::class, 'submit']);

    });