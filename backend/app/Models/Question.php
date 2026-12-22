<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Question extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'question_category_id',
        'created_by',
        'code',
        'type',
        'content',
        'explanation',
        'difficulty_level',
        'cognitive_level',
        'default_points',
        'is_active',
    ];

    protected $casts = [
        'default_points' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(
            QuestionCategory::class,
            'question_category_id'
        );
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function options(): HasMany
    {
        return $this->hasMany(QuestionOption::class)
            ->orderBy('sort_order');
    }

    public function media(): HasMany
    {
        return $this->hasMany(QuestionMedia::class)
            ->orderBy('sort_order');
    }

    public function versions(): HasMany
    {
        return $this->hasMany(QuestionVersion::class)
            ->orderByDesc('version_number');
    }

    public function quizzes(): BelongsToMany
    {
        return $this->belongsToMany(Quiz::class, 'quiz_questions')
            ->withPivot(['points', 'position'])
            ->withTimestamps();
    }

    public function attemptAnswers(): HasMany
    {
        return $this->hasMany(QuizAttemptAnswer::class);
    }

}