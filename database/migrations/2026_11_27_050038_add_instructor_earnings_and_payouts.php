<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
{
    Schema::table('users', function (Blueprint $t) {
        $t->decimal('platform_fee_percent', 5, 2)->nullable()->after('status');
    });

    Schema::create('payouts', function (Blueprint $t) {
        $t->id();
        $t->foreignId('instructor_id')->constrained('users')->restrictOnDelete();
        $t->unsignedBigInteger('amount');
        $t->string('phone', 20);
        $t->string('status', 20)->default('requested'); // requested|paid|rejected
        $t->foreignId('actioned_by')->nullable()->constrained('users')->nullOnDelete();
        $t->timestamp('actioned_at')->nullable();
        $t->string('reference')->nullable();
        $t->text('note')->nullable();
        $t->timestamps();
    });

    Schema::create('instructor_earnings', function (Blueprint $t) {
        $t->id();
        $t->foreignId('instructor_id')->constrained('users')->restrictOnDelete();
        $t->foreignId('course_id')->constrained()->restrictOnDelete();
        $t->foreignId('order_id')->unique()->constrained()->restrictOnDelete();
        $t->unsignedBigInteger('gross_amount');
        $t->decimal('fee_percent', 5, 2);
        $t->unsignedBigInteger('fee_amount');
        $t->unsignedBigInteger('net_amount');
        $t->string('status', 20)->default('available'); // available|requested|paid|reversed
        $t->foreignId('payout_id')->nullable()->constrained()->nullOnDelete();
        $t->timestamps();
        $t->index(['instructor_id', 'status']);
    });
}

public function down(): void
{
    Schema::dropIfExists('instructor_earnings');
    Schema::dropIfExists('payouts');
    Schema::table('users', fn (Blueprint $t) => $t->dropColumn('platform_fee_percent'));
}
};
