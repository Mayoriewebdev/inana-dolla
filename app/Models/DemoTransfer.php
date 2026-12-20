<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DemoTransfer extends Model
{
    protected $fillable = [
        'user_id',
        'reference',
        'mode',
        'target_card_id',
        'holder_name',
        'card_color',
        'card_network',
        'amount_usd',
        'creation_fee_usd',
        'funding_fee_usd',
        'exchange_rate',
        'total_ngn',
        'bank_holder',
        'bank_number',
        'status',
        'expires_at',
        'completed_at',
        'is_demo',
    ];

    protected function casts(): array
    {
        return [
            'amount_usd' => 'decimal:2',
            'creation_fee_usd' => 'decimal:2',
            'funding_fee_usd' => 'decimal:2',
            'exchange_rate' => 'decimal:2',
            'total_ngn' => 'decimal:2',
            'expires_at' => 'datetime',
            'completed_at' => 'datetime',
            'is_demo' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function targetCard(): BelongsTo
    {
        return $this->belongsTo(VirtualCard::class, 'target_card_id');
    }

    public function isExpired(): bool
    {
        return $this->status === 'pending' && $this->expires_at->isPast();
    }
}
