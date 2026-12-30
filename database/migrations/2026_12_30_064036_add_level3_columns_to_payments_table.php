<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // Store payment method and Level 2/3 invoice summary
            $table->string('payment_method', 20)->default('token')->after('currency');
            $table->boolean('is_level3')->default(false)->after('payment_method');
            $table->string('invoice_number', 64)->nullable()->after('is_level3');
            $table->string('purchase_order', 64)->nullable()->after('invoice_number');
            // Encrypted JSON columns for detailed L3 line items and metadata
            $table->longText('invoice_payload')->nullable()->after('purchase_order');
            $table->longText('metadata')->nullable()->after('invoice_payload');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn([
                'payment_method',
                'is_level3',
                'invoice_number',
                'purchase_order',
                'invoice_payload',
                'metadata',
            ]);
        });
    }
};