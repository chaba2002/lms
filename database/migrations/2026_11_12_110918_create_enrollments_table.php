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
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();

            $table->string('source', 20)->default('manual'); // manual | free | purchase
            $table->string('status', 20)->default('active'); // active | cancelled
            $table->timestamp('enrolled_at')->nullable();
            $table->timestamp('expires_at')->nullable();      // null = maisha yote
            $table->timestamp('completed_at')->nullable();
            $table->foreignId('last_lesson_id')->nullable()->constrained('lessons')->nullOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'course_id']);
        });
    }

        public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
