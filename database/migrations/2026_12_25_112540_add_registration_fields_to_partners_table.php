<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('partners', function (Blueprint $table) {
            // Safely add partner registration and webhook columns
            if (!Schema::hasColumn('partners', 'email')) {
                $table->string('email', 150)->nullable()->unique()->after('name');
            }
            if (!Schema::hasColumn('partners', 'phone')) {
                $table->string('phone', 25)->nullable()->after('email');
            }
            if (!Schema::hasColumn('partners', 'webhook_url')) {
                $table->string('webhook_url')->nullable()->after('phone');
            }
            if (!Schema::hasColumn('partners', 'webhook_secret')) {
                $table->text('webhook_secret')->nullable()->after('hmac_secret');
            }
        });
    }

    public function down(): void
    {
        Schema::table('partners', function (Blueprint $table) {
            $table->dropColumn(['email', 'phone', 'webhook_url', 'webhook_secret']);
        });
    }
};