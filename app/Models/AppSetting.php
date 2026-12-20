<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class AppSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'label',
        'group',
    ];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        return Cache::remember("app_setting_{$key}", 300, function () use ($key, $default) {
            $setting = self::where('key', $key)->first();
            return $setting ? $setting->value : $default;
        });
    }

    public static function setValue(string $key, mixed $value, ?string $label = null, string $group = 'general'): self
    {
        $setting = self::updateOrCreate(
            ['key' => $key],
            array_filter([
                'value' => (string) $value,
                'label' => $label,
                'group' => $group,
            ], fn ($v) => $v !== null)
        );
        Cache::forget("app_setting_{$key}");
        return $setting;
    }

    public static function financialConfig(): array
    {
        return [
            'exchange_rate' => (float) self::getValue('exchange_rate', 1410),
            'card_creation_fee_usd' => (float) self::getValue('card_creation_fee_usd', 3.00),
            'funding_fee_usd' => (float) self::getValue('funding_fee_usd', 0.50),
            'referral_reward_usd' => (float) self::getValue('referral_reward_usd', 2.00),
            'min_referrals_to_withdraw' => (int) self::getValue('min_referrals_to_withdraw', 5),
            'bank_account_holder' => (string) self::getValue('bank_account_holder', 'Safehave MFB (DEMO)'),
            'bank_account_number' => (string) self::getValue('bank_account_number', '60211586859'),
            'transfer_window_minutes' => (int) self::getValue('transfer_window_minutes', 30),
        ];
    }
}
