<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('question_versions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('question_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->unsignedInteger('version_number');

            $table->json('content_snapshot');

            $table->text('change_summary')->nullable();

            $table->timestamps();

            $table->unique(['question_id', 'version_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_versions');
    }
};
