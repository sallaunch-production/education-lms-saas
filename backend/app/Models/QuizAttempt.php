<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuizAttempt extends Model
{
    protected $fillable = [
        'quiz_id',
        'user_id',
        'attempt_number',
        'status',
        'started_at',
        'submitted_at',
        'graded_at',
        'total_points',
        'earned_points',
        'score_percentage',
        'is_passed',
    ];

    protected function casts(): array
    {
        return [
            'attempt_number' => 'integer',
            'started_at' => 'datetime',
            'submitted_at' => 'datetime',
            'graded_at' => 'datetime',
            'total_points' => 'decimal:2',
            'earned_points' => 'decimal:2',
            'score_percentage' => 'decimal:2',
            'is_passed' => 'boolean',
        ];
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }


    public function isExpired(?Quiz $quiz = null): bool
    {
        $quiz ??= $this->quiz;
        $minutes = $quiz?->duration_minutes;

        if (! $minutes) {
            return false;
        }

        // 30 seconds tolerance for network latency
        return now()->gt(
            $this->started_at->copy()->addMinutes($minutes)->addSeconds(30)
        );
    }

    
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(QuizAttemptAnswer::class);
    }
}