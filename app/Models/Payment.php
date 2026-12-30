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
}