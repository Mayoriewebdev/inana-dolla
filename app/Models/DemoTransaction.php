<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DemoTransaction extends Model
{
    protected $fillable = [
        'user_id',
        'virtual_card_id',
        'reference',
        'type',
        'title',
        'subtitle',
        'flag',
        'currency',
        'amount',
        'fee',
        'status',
        'metadata',
        'is_demo',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'fee' => 'decimal:2',
            'metadata' => 'array',
            'is_demo' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function virtualCard(): BelongsTo
    {
        return $this->belongsTo(VirtualCard::class);
    }

    public function formattedAmount(): string
    {
        $val = (float) $this->amount;
        $decimals = fmod($val, 1.0) === 0.0 ? 0 : 2;
        $symbol = $this->currency === 'USD' ? '$' : '₦';
        return $symbol . number_format($val, $decimals);
    }

    public function formattedFee(): string
    {
        $symbol = $this->currency === 'USD' ? '$' : '₦';
        return $symbol . number_format((float) $this->fee, 2);
    }

    public function isIncoming(): bool
    {
        return in_array($this->type, ['received', 'funding', 'referral_payout'], true);
    }
}
