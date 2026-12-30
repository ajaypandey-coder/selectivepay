<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;


class Merchant extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'partner_id',
        'public_uuid',
        'name',
        'valor_appid',
        'valor_appkey',
        'valor_epi',
        'valor_channel_id',
        'gateway_status',
        'surcharge_indicator',
        'configured_at',
    ];

    protected $casts = [
        'valor_appid'   => 'encrypted',
        'valor_appkey'  => 'encrypted',
        'configured_at' => 'datetime',
    ];

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }
}