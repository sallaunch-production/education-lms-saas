<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quiz_attempts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('quiz_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->unsignedInteger('attempt_number');

            // in_progress, submitted, graded, expired
            $table->string('status', 20)->default('in_progress');

            $table->timestamp('started_at')->useCurrent();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('graded_at')->nullable();

            $table->decimal('total_points', 10, 2)->default(0);
            $table->decimal('earned_points', 10, 2)->default(0);
            $table->decimal('score_percentage', 5, 2)->default(0);

            $table->boolean('is_passed')->nullable();

            $table->timestamps();

            $table->unique(
                ['quiz_id', 'user_id', 'attempt_number'],
                'quiz_attempts_quiz_user_number_unique'
            );

            $table->index(['user_id', 'status']);
            $table->index(['quiz_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_attempts');
    }
};
