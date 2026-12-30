<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('merchants', function (Blueprint $table) {
            // Track whether Admin has configured real ValorPay credentials
            $table->string('gateway_status', 30)->default('pending_keys')->after('valor_channel_id');
            $table->string('surcharge_indicator', 1)->default('0')->after('gateway_status');
            $table->timestamp('configured_at')->nullable()->after('surcharge_indicator');
        });
    }

    public function down(): void
    {
        Schema::table('merchants', function (Blueprint $table) {
            $table->dropColumn(['gateway_status', 'surcharge_indicator', 'configured_at']);
        });
    }
};