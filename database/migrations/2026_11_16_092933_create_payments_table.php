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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('reference', 30)->unique();            // inatumwa ClickPesa kama orderReference
            $table->string('provider', 20)->default('clickpesa');
            $table->string('phone', 15)->nullable();
            $table->unsignedInteger('amount');
            $table->string('currency', 3)->default('TZS');
            $table->string('status', 20)->default('pending');     // pending|successful|failed|review|refunded
            $table->string('provider_reference')->nullable()->index();
            $table->string('failure_reason')->nullable();
            $table->json('response_payload')->nullable();
            $table->text('note')->nullable();
            $table->foreignId('actioned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('refunded_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
