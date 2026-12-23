<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('question_category_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('code')->unique();

            $table->string('type');
            // single_choice, multiple_choice, true_false,
            // short_answer, essay, matching, fill_blank

            $table->longText('content');
            $table->longText('explanation')->nullable();

            $table->string('difficulty_level')->default('medium');
            // easy, medium, hard

            $table->string('cognitive_level')->nullable();
            // C1, C2, C3, C4, C5, C6

            $table->decimal('default_points', 8, 2)->default(1);

            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();

            $table->index([
                'question_category_id',
                'difficulty_level',
                'is_active',
            ]);

            $table->index(['type', 'cognitive_level']);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
