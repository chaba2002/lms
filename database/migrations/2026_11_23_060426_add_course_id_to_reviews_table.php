<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            if (! Schema::hasColumn('reviews', 'course_id')) {
                $table->foreignId('course_id')->after('id')->constrained()->cascadeOnDelete();
            }
            if (! Schema::hasColumn('reviews', 'rating')) {
                $table->unsignedTinyInteger('rating')->default(5)->after('course_id');
            }
            if (! Schema::hasColumn('reviews', 'status')) {
                $table->string('status')->default('published')->after('rating');
            }
        });
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            if (Schema::hasColumn('reviews', 'course_id')) {
                $table->dropConstrainedForeignId('course_id');
            }
            $columnsToDrop = array_filter(['rating', 'status'], fn ($col) => Schema::hasColumn('reviews', $col));
            if ($columnsToDrop !== []) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
