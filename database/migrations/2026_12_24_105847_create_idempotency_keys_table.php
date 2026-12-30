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
    Schema::create('idempotency_keys', function (Blueprint $table) {
        $table->id();
        $table->foreignId('partner_id')->constrained()->cascadeOnDelete();
        $table->string('key', 128);
        $table->string('request_hash', 64);
        $table->unsignedSmallInteger('response_status');
        $table->json('response_body');
        $table->timestamps();

        $table->unique(['partner_id', 'key']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('idempotency_keys');
    }
};
