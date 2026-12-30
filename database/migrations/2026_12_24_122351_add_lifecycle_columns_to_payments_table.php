<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // Track captured and refunded amounts in minor units (cents)
            $table->unsignedBigInteger('captured_amount_minor')->default(0)->after('amount_minor');
            $table->unsignedBigInteger('refunded_amount_minor')->default(0)->after('captured_amount_minor');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['captured_amount_minor', 'refunded_amount_minor']);
        });
    }
};