<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('instructor_id')->constrained('users')->restrictOnDelete();

            $table->string('title');
            $table->string('slug')->unique();
            $table->string('short_description', 300)->nullable();
            $table->longText('description')->nullable();

            // Bei kwa TSh nzima (integer), si float
            $table->unsignedInteger('price')->default(0);
            $table->unsignedInteger('discount_price')->nullable();
            $table->string('currency', 3)->default('TZS');
            $table->boolean('is_free')->default(false);

            $table->string('level', 20)->default('beginner');
            $table->string('language', 5)->default('sw');
            $table->unsignedInteger('duration_minutes')->default(0);
            $table->unsignedSmallInteger('access_days')->nullable(); // null = maisha yote

            $table->string('status', 20)->default('draft');
            $table->boolean('is_featured')->default(false);
            $table->timestamp('published_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
