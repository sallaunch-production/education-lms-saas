<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('quiz_attempt_answers', function (Blueprint $table) {
            $table->id();

            // Relation to quiz attempt
            $table->foreignId('quiz_attempt_id')
                ->constrained()
                ->cascadeOnDelete();

            // Relation to question bank
            $table->foreignId('question_id')
                ->constrained()
                ->restrictOnDelete();

            // Student's selected answer option
            $table->foreignId('selected_option_id')
                ->nullable()
                ->constrained('question_options')
                ->nullOnDelete();

            // Snapshot question if quiz try out
            $table->jsonb('question_snapshot')->nullable();

            // number question in the quiz attempt
            $table->unsignedInteger('position')->default(1);

            // Assessment
            $table->decimal('points', 10, 2)->default(0);
            $table->decimal('awarded_points', 10, 2)->default(0);

            // Result of answer evaluation
            $table->boolean('is_correct')->nullable();

            // Time student answered
            $table->timestamp('answered_at')->nullable();

            $table->timestamps();

            // One question can only have one answer per attempt
            $table->unique(
                ['quiz_attempt_id', 'question_id'],
                'quiz_attempt_answers_attempt_question_unique'
            );

            // Optimation for searching answers based on question order   
            $table->index(['quiz_attempt_id', 'position']);
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('quiz_attempt_answers');
    }
};