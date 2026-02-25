<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class License extends Model
{
    protected $fillable = [
        'token_hash',
        'token_last4',
        'customer_name',
        'customer_email',
        'product_name',
        'notes',
        'status',
        'max_activations',
        'activations_count',
        'installation_id',
        'installation_meta',
        'activated_at',
        'revoked_at',
    ];

    protected $casts = [
        'installation_meta' => 'array',
        'activated_at' => 'datetime',
        'revoked_at' => 'datetime',
    ];

    public function getCanActivateAttribute(): bool
    {
        return $this->status !== 'revoked';
    }
}
