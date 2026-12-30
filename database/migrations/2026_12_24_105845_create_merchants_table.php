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
    Schema::create('merchants', function (Blueprint $table) {
        $table->id();
        $table->foreignId('partner_id')->constrained()->cascadeOnDelete();
        $table->uuid('public_uuid')->unique();
        $table->string('name');
        $table->text('valor_appid')->nullable();
        $table->text('valor_appkey')->nullable();
        $table->string('valor_epi')->nullable();
        $table->string('valor_channel_id')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('merchants');
    }
};
