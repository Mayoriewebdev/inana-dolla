<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Intentionally EXCLUDES `role`, `is_active`, `demo_balance_usd`, and `email_verified_at`
     * so ordinary users can never escalate privileges or alter balances via mass assignment.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'referral_code',
        'referred_by_id',
        'terms_accepted_at',
    ];

    /**
     * Default attribute values matching DB schema so freshly created models
     * behave identically in-memory before a database refresh.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'role' => 'user',
        'is_active' => true,
        'demo_balance_usd' => 0.00,
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'terms_accepted_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'demo_balance_usd' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (User $user): void {
            if (empty($user->referral_code)) {
                do {
                    $code = Str::upper(Str::random(6));
                } while (self::where('referral_code', $code)->exists());
                $user->referral_code = $code;
            }
        });
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function virtualCards(): HasMany
    {
        return $this->hasMany(VirtualCard::class);
    }

    public function demoTransactions(): HasMany
    {
        return $this->hasMany(DemoTransaction::class);
    }

    public function demoTransfers(): HasMany
    {
        return $this->hasMany(DemoTransfer::class);
    }

    public function referralPayouts(): HasMany
    {
        return $this->hasMany(ReferralPayout::class);
    }

    public function appNotifications(): HasMany
    {
        return $this->hasMany(AppNotification::class);
    }

    public function emailVerificationCodes(): HasMany
    {
        return $this->hasMany(EmailVerificationCode::class);
    }

    public function referrer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'referred_by_id');
    }

    public function referrals(): HasMany
    {
        return $this->hasMany(User::class, 'referred_by_id');
    }

    public function referralStats(): array
    {
        $rewardPerFriend = (float) AppSetting::getValue('referral_reward_usd', 2.00);
        $count = $this->referrals()->count();
        $totalEarnings = round($count * $rewardPerFriend, 2);
        $totalWithdrawn = round((float) $this->referralPayouts()->sum('amount_usd'), 2);
        $available = max(0, round($totalEarnings - $totalWithdrawn, 2));

        return [
            'count' => $count,
            'reward_per_friend' => $rewardPerFriend,
            'total_earnings' => $totalEarnings,
            'total_withdrawn' => $totalWithdrawn,
            'available' => $available,
            'min_referrals' => (int) AppSetting::getValue('min_referrals_to_withdraw', 5),
        ];
    }
}
