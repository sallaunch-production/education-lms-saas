<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();

            $table->foreignId('course_id')
                ->constrained()
                ->cascadeOnDelete();

            // The order of week and lesson in the course
            $table->unsignedInteger('week')->nullable();
            $table->unsignedInteger('position')->default(1);

            $table->string('title');
            $table->longText('content')->nullable();

            // Support Zoom, Google Meet, dan platform other for online meetings.
            $table->string('meeting_url')->nullable();

            $table->unsignedInteger('duration_minutes')->nullable();

            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(
                ['course_id', 'is_published', 'position'],
                'lessons_course_published_position_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};
