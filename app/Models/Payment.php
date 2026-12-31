<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_level3'       => 'boolean',
        'valor_txn_id'    => 'encrypted',
        'invoice_payload' => 'encrypted:array',
        'metadata'        => 'encrypted:array',
        'processed_at'    => 'datetime',
    ];

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }

    public function merchant(): BelongsTo
    {
        // Include soft-deleted merchants so historical payments always keep store context
        return $this->belongsTo(Merchant::class)->withTrashed();
    }


    protected static function booted(): void
    {
        // Automatically maintain blind index hash whenever valor_txn_id changes
        static::saving(function (Payment $payment) {
            if ($payment->isDirty('valor_txn_id') && !empty($payment->valor_txn_id)) {
                $payment->valor_txn_hash = hash_hmac(
                    'sha256',
                    (string) $payment->valor_txn_id,
                    (string) config('app.key')
                );
            }
        });
    }
}
