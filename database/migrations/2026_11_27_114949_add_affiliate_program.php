<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::table('users', fn (Blueprint $t) => $t->string('affiliate_code', 12)->nullable()->unique());
    Schema::table('courses', fn (Blueprint $t) => $t->decimal('affiliate_percent', 5, 2)->nullable());
    Schema::table('orders', fn (Blueprint $t) => $t->foreignId('affiliate_id')->nullable()->constrained('users')->nullOnDelete());
    Schema::table('payouts', fn (Blueprint $t) => $t->string('type', 20)->default('instructor')->after('instructor_id'));

    Schema::create('affiliate_commissions', function (Blueprint $t) {
        $t->id();
        $t->foreignId('affiliate_id')->constrained('users')->restrictOnDelete();
        $t->foreignId('course_id')->constrained()->restrictOnDelete();
        $t->foreignId('order_id')->unique()->constrained()->restrictOnDelete();
        $t->unsignedBigInteger('gross_amount');
        $t->decimal('percent', 5, 2);
        $t->unsignedBigInteger('amount');
        $t->string('status', 20)->default('available'); // available|requested|paid|reversed
        $t->timestamp('available_at');
        $t->foreignId('payout_id')->nullable()->constrained()->nullOnDelete();
        $t->timestamps();
        $t->index(['affiliate_id', 'status']);
    });
}

public function down(): void
{
    Schema::dropIfExists('affiliate_commissions');
    Schema::table('payouts', fn (Blueprint $t) => $t->dropColumn('type'));
    Schema::table('orders', fn (Blueprint $t) => $t->dropConstrainedForeignId('affiliate_id'));
    Schema::table('courses', fn (Blueprint $t) => $t->dropColumn('affiliate_percent'));
    Schema::table('users', fn (Blueprint $t) => $t->dropColumn('affiliate_code'));
}
};
