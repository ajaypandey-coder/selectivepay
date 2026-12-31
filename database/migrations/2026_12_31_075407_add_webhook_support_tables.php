<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // Blind index hash to look up encrypted valor_txn_id on incoming webhooks
            if (!Schema::hasColumn('payments', 'valor_txn_hash')) {
                $table->string('valor_txn_hash', 64)->nullable()->index()->after('valor_txn_id');
            }
        });

        Schema::create('webhook_logs', function (Blueprint $table) {
            $table->id();
            $table->string('direction', 30); // incoming_valor or outgoing_client
            $table->string('event_id', 100)->unique();
            $table->foreignId('payment_id')->nullable()->constrained('payments')->nullOnDelete();
            $table->foreignId('partner_id')->nullable()->constrained('partners')->nullOnDelete();
            $table->string('event_type', 64);
            $table->longText('payload')->nullable(); // AES-256 encrypted JSON
            $table->string('delivery_status', 30)->default('pending');
            $table->unsignedSmallInteger('http_status')->nullable();
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('webhook_logs');

        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn('valor_txn_hash');
        });
    }
};