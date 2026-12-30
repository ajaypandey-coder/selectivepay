<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Link each login user account to a partner record
            if (!Schema::hasColumn('users', 'partner_id')) {
                $table->foreignId('partner_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('partners')
                    ->nullOnDelete();
                    $table->enum('status', ['0', '1'])
                    ->default('1')
                    ->comment('1 = Active, 0 = Inactive')->after('password');
                    $table->enum('type', ['0', '1'])
                    ->default('0')
                    ->comment('0 = User 1 = Admin')->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('partner_id');
        });
    }
};