<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VirtualCard extends Model
{
    protected $fillable = [
        'user_id',
        'holder_name',
        'color',
        'network',
        'balance_usd',
        'last4',
        'card_number',
        'expiry',
        'cvv',
        'billing_address',
        'is_frozen',
        'is_demo',
    ];

    protected $hidden = [
        'card_number',
        'cvv',
    ];

    protected function casts(): array
    {
        return [
            'balance_usd' => 'decimal:2',
            'card_number' => 'encrypted',
            'cvv' => 'encrypted',
            'is_frozen' => 'boolean',
            'is_demo' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(DemoTransaction::class);
    }

    public function formattedBalance(): string
    {
        $val = (float) $this->balance_usd;
        return fmod($val, 1.0) === 0.0 ? '$' . number_format($val, 0) : '$' . number_format($val, 2);
    }

    public function maskedNumber(): string
    {
        return '•••• •••• •••• ' . $this->last4;
    }

    public function formattedFullNumber(): string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->card_number);
        return trim(chunk_split($digits, 4, ' '));
    }
}
