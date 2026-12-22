<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->foreignId('question_category_id')
                ->nullable()
                ->constrained('question_categories')
                ->restrictOnDelete();

            $table->index('question_category_id');
        });
    }


    public function down(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropForeign(['question_category_id']);
            $table->dropIndex(['question_category_id']);
            $table->dropColumn('question_category_id');
        });
    }

};