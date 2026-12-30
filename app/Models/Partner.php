<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Partner extends Authenticatable
{
    use HasApiTokens;

    protected $fillable = [
        'name',
        'key_id',
        'hmac_secret',
        'scopes',
        'allowed_ips',
        'is_active',
        'webhook_url',
        'phone',
        'email',
        'email_hash'
    ];

    protected $casts = [
        'hmac_secret' => 'encrypted',
        'scopes'      => 'array',
        'allowed_ips' => 'array',
        'is_active'   => 'boolean',
        'email' => 'encrypted',
        'phone' => 'encrypted',
        'webhook_url' => 'encrypted',
        'allowed_ips' => 'encrypted:array'
    ];


    public function merchants()
    {
        return $this->hasMany(Merchant::class);
    }
}
