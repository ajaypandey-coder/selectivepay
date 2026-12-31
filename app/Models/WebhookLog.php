<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebhookLog extends Model
{
    protected $guarded = [];

    protected $casts = [
        'payload'      => 'encrypted:array',
        'delivered_at' => 'datetime',
    ];
}