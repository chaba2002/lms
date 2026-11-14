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
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_module_id')->constrained('course_modules')->cascadeOnDelete();

            $table->string('title');
            $table->string('description', 500)->nullable();
            $table->string('content_type', 20)->default('video'); // video | text | pdf

            $table->string('video_provider', 20)->nullable();     // bunny | youtube
            $table->string('video_id')->nullable();
            $table->string('video_status', 20)->nullable();       // uploading | processing | ready | failed
            $table->unsignedInteger('video_duration')->nullable(); // sekunde

            $table->longText('text_content')->nullable();

            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_preview')->default(false);
            $table->boolean('is_published')->default(false);
            $table->timestamps();

            $table->index(['course_module_id', 'sort_order']);
            $table->index(['course_id', 'is_published']);
        });
    }

         public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};
