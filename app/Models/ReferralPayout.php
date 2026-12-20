<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReferralPayout extends Model
{
    protected $fillable = [
        'user_id',
        'amount_usd',
        'status',
        'reference',
        'is_demo',
    ];

    protected function casts(): array
    {
        return [
            'amount_usd' => 'decimal:2',
            'is_demo' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
