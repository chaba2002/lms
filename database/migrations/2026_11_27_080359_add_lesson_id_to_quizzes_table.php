<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::table('quizzes', function (Blueprint $t) {
            $t->foreignId('lesson_id')->nullable()->after('course_id')->constrained()->nullOnDelete();
            $t->index(['course_id', 'lesson_id']);
        });
    }

    public function down(): void
    {
        Schema::table('quizzes', function (Blueprint $t) {
            $t->dropConstrainedForeignId('lesson_id');
        });
    }
};
