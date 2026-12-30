<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Safely drop existing unique index on email before changing column type to TEXT
        if (Schema::hasIndex('partners', ['email'], 'unique')) {
            Schema::table('partners', function (Blueprint $table) {
                $table->dropUnique(['email']);
            });
        }

        Schema::table('partners', function (Blueprint $table) {
            $table->text('email')->nullable()->change();

            if (!Schema::hasColumn('partners', 'email_hash')) {
                $table->string('email_hash', 64)->nullable()->unique()->after('email');
            }

            $table->text('phone')->nullable()->change();
            $table->text('webhook_url')->nullable()->change();
            $table->text('allowed_ips')->nullable()->change();
        });

        Schema::table('merchants', function (Blueprint $table) {
            $table->text('valor_epi')->nullable()->change();
            $table->text('valor_channel_id')->nullable()->change();
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->text('valor_txn_id')->nullable()->change();
        });

        Schema::table('idempotency_keys', function (Blueprint $table) {
            $table->longText('response_body')->change();
        });

        // Backfill existing plaintext rows into encrypted format and populate email_hash
        DB::transaction(function () {
            $partners = DB::table('partners')->get();
            foreach ($partners as $row) {
                $updates = [];

                if (!empty($row->email)) {
                    $plainEmail = $this->decryptOrReturn($row->email);
                    $normalized = strtolower(trim($plainEmail));

                    $updates['email']      = $this->encryptIfPlain($row->email, $normalized);
                    $updates['email_hash'] = hash_hmac('sha256', $normalized, (string) config('app.key'));
                }

                foreach (['phone', 'webhook_url', 'allowed_ips'] as $col) {
                    if (!empty($row->{$col})) {
                        $updates[$col] = $this->encryptIfPlain($row->{$col}, $row->{$col});
                    }
                }

                if (!empty($updates)) {
                    DB::table('partners')->where('id', $row->id)->update($updates);
                }
            }

            $merchants = DB::table('merchants')->get();
            foreach ($merchants as $row) {
                $updates = [];
                foreach (['valor_epi', 'valor_channel_id'] as $col) {
                    if (!empty($row->{$col})) {
                        $updates[$col] = $this->encryptIfPlain($row->{$col}, $row->{$col});
                    }
                }
                if (!empty($updates)) {
                    DB::table('merchants')->where('id', $row->id)->update($updates);
                }
            }

            $payments = DB::table('payments')->get();
            foreach ($payments as $row) {
                if (!empty($row->valor_txn_id)) {
                    DB::table('payments')->where('id', $row->id)->update([
                        'valor_txn_id' => $this->encryptIfPlain($row->valor_txn_id, $row->valor_txn_id),
                    ]);
                }
            }

            $keys = DB::table('idempotency_keys')->get();
            foreach ($keys as $row) {
                if (!empty($row->response_body)) {
                    DB::table('idempotency_keys')->where('id', $row->id)->update([
                        'response_body' => $this->encryptIfPlain($row->response_body, $row->response_body),
                    ]);
                }
            }
        });
    }

    public function down(): void
    {
        // Intentionally left empty to protect encrypted data
    }

    private function decryptOrReturn(string $value): string
    {
        try {
            return Crypt::decryptString($value);
        } catch (\Throwable $e) {
            return $value;
        }
    }

    private function encryptIfPlain(string $rawValue, string $plainFallback): string
    {
        try {
            Crypt::decryptString($rawValue);
            return $rawValue;
        } catch (\Throwable $e) {
            return Crypt::encryptString($plainFallback);
        }
    }
};