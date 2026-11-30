<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
{
    Schema::create('enrollment_extensions', function (Blueprint $t) {
        $t->id();
        $t->foreignId('enrollment_id')->constrained()->cascadeOnDelete();
        $t->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();
        $t->integer('days')->nullable();
        $t->timestamp('old_expires_at')->nullable();
        $t->timestamp('new_expires_at')->nullable();
        $t->string('note', 300);
        $t->timestamps();
    });
}

    public function down(): void 
    { 
    Schema::dropIfExists('enrollment_extensions'); 
    }
};
