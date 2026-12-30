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
        $table->uuid('public_uuid')->unique();
        $table->foreignId('partner_id')->constrained();
        $table->foreignId('merchant_id')->constrained();
        $table->string('pos_transaction_id');
        $table->unsignedBigInteger('amount_minor');
        $table->string('currency', 3)->default('USD');
        $table->string('status')->default('processing');
        $table->string('valor_txn_id')->nullable();
        $table->string('failure_code')->nullable();
        $table->string('failure_message')->nullable();
        $table->timestamp('processed_at')->nullable();
        $table->timestamps();

        $table->unique(['partner_id', 'pos_transaction_id']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
