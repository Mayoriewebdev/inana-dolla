<?php

namespace App\Services;

use App\Mail\EmailVerificationCodeMail;
use App\Models\EmailVerificationCode;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

class EmailVerificationService
{
    public const CODE_LENGTH = 4;
    public const EXPIRES_MINUTES = 10;
    public const RESEND_COOLDOWN_SECONDS = 60;
    public const MAX_ATTEMPTS = 5;
    public const MAX_RESENDS_PER_HOUR = 5;
    public const VERIFY_LIMIT_PER_USER_IP = 10;
    public const VERIFY_LIMIT_PER_IP = 20;
    public const VERIFY_DECAY_SECONDS = 900; // 15 minutes

    /**
     * Issue a new hashed 4-digit code, invalidate any previous active codes,
     * and email the code to the user via the configured SMTP mailer.
     * Never logs or returns the plaintext code.
     *
     * @return array{sent: bool, reason?: string, retry_after?: int, expires_in?: int}
     */
    public function issueAndSend(User $user, bool $enforceCooldown = true): array
    {
        $resendKey = 'email-verify-resend:' . $user->id;

        if ($enforceCooldown) {
            $cooldown = $this->cooldownRemaining($user);
            if ($cooldown > 0) {
                return [
                    'sent' => false,
                    'reason' => 'cooldown',
                    'retry_after' => $cooldown,
                ];
            }

            if (RateLimiter::tooManyAttempts($resendKey, self::MAX_RESENDS_PER_HOUR)) {
                return [
                    'sent' => false,
                    'reason' => 'rate_limited',
                    'retry_after' => RateLimiter::availableIn($resendKey),
                ];
            }
        }

        // Generate cryptographically secure 4-digit code (0000–9999)
        $plainCode = str_pad((string) random_int(0, 9999), self::CODE_LENGTH, '0', STR_PAD_LEFT);

        $record = DB::transaction(function () use ($user, $plainCode): EmailVerificationCode {
            // Invalidate all previously active codes for this user
            EmailVerificationCode::where('user_id', $user->id)
                ->whereNull('used_at')
                ->whereNull('invalidated_at')
                ->update(['invalidated_at' => now()]);

            return EmailVerificationCode::create([
                'user_id' => $user->id,
                'code_hash' => Hash::make($plainCode),
                'attempts' => 0,
                'max_attempts' => self::MAX_ATTEMPTS,
                'expires_at' => now()->addMinutes(self::EXPIRES_MINUTES),
            ]);
        });

        try {
            Mail::to($user->email)->send(
                new EmailVerificationCodeMail($user, $plainCode, self::EXPIRES_MINUTES)
            );
        } catch (\Throwable $e) {
            // Do NOT leave an undelivered code active
            $record->forceFill(['invalidated_at' => now()])->save();
            // Do NOT log $plainCode
            report($e);

            return [
                'sent' => false,
                'reason' => 'mail_failed',
            ];
        }

        if ($enforceCooldown) {
            RateLimiter::hit($resendKey, 3600);
        }

        return [
            'sent' => true,
            'expires_in' => self::EXPIRES_MINUTES * 60,
        ];
    }

    /**
     * Strictly validate a submitted 4-digit code against the user's latest record.
     *
     * @return array{ok: bool, reason?: string, message?: string, retry_after?: int}
     */
    public function verify(User $user, string $submittedCode, string $ip): array
    {
        $userIpKey = 'email-verify-attempt:' . $user->id . '|' . $ip;
        $ipKey = 'email-verify-ip:' . $ip;

        if (RateLimiter::tooManyAttempts($userIpKey, self::VERIFY_LIMIT_PER_USER_IP)) {
            $seconds = RateLimiter::availableIn($userIpKey);
            return [
                'ok' => false,
                'reason' => 'rate_limited',
                'retry_after' => $seconds,
                'message' => "Too many verification attempts. Please wait {$this->formatSeconds($seconds)} before trying again.",
            ];
        }

        if (RateLimiter::tooManyAttempts($ipKey, self::VERIFY_LIMIT_PER_IP)) {
            $seconds = RateLimiter::availableIn($ipKey);
            return [
                'ok' => false,
                'reason' => 'rate_limited',
                'retry_after' => $seconds,
                'message' => "Too many verification attempts from this network. Please wait {$this->formatSeconds($seconds)} before trying again.",
            ];
        }

        $normalized = preg_replace('/\D+/', '', $submittedCode);
        if (strlen($normalized) !== self::CODE_LENGTH) {
            return [
                'ok' => false,
                'reason' => 'invalid_format',
                'message' => 'Please enter a valid 4-digit verification code.',
            ];
        }

        return DB::transaction(function () use ($user, $normalized, $userIpKey, $ipKey): array {
            $record = EmailVerificationCode::where('user_id', $user->id)
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if (! $record) {
                return [
                    'ok' => false,
                    'reason' => 'missing',
                    'message' => 'No verification code was found for your account. Please request a new code.',
                ];
            }

            if ($record->isUsed()) {
                return [
                    'ok' => false,
                    'reason' => 'used',
                    'message' => 'This verification code has already been used.',
                ];
            }

            if ($record->isInvalidated()) {
                $message = $record->isExhausted()
                    ? 'Too many incorrect attempts. This code has been invalidated — please request a new code.'
                    : 'This verification code is no longer valid. Please enter the most recent code or request a new one.';

                return [
                    'ok' => false,
                    'reason' => $record->isExhausted() ? 'exhausted' : 'invalidated',
                    'message' => $message,
                ];
            }

            if ($record->isExpired()) {
                return [
                    'ok' => false,
                    'reason' => 'expired',
                    'message' => 'Your verification code has expired. Please request a new 4-digit code.',
                ];
            }

            if ($record->isExhausted()) {
                $record->forceFill(['invalidated_at' => now()])->save();

                return [
                    'ok' => false,
                    'reason' => 'exhausted',
                    'message' => 'Too many incorrect attempts. This code has been invalidated — please request a new code.',
                ];
            }

            if (! Hash::check($normalized, $record->code_hash)) {
                RateLimiter::hit($userIpKey, self::VERIFY_DECAY_SECONDS);
                RateLimiter::hit($ipKey, self::VERIFY_DECAY_SECONDS);

                $record->increment('attempts');
                $record->refresh();

                if ($record->isExhausted()) {
                    $record->forceFill(['invalidated_at' => now()])->save();

                    return [
                        'ok' => false,
                        'reason' => 'exhausted',
                        'message' => 'Too many incorrect attempts. This code has been invalidated — please request a new code.',
                    ];
                }

                $remaining = $record->remainingAttempts();

                return [
                    'ok' => false,
                    'reason' => 'incorrect',
                    'message' => "Incorrect verification code. {$remaining} " . ($remaining === 1 ? 'attempt' : 'attempts') . ' remaining.',
                ];
            }

            // Code is valid — mark used, invalidate any other active codes, and verify user email
            $record->forceFill(['used_at' => now()])->save();

            EmailVerificationCode::where('user_id', $user->id)
                ->where('id', '!=', $record->id)
                ->whereNull('used_at')
                ->whereNull('invalidated_at')
                ->update(['invalidated_at' => now()]);

            $user->forceFill(['email_verified_at' => now()])->save();

            RateLimiter::clear($userIpKey);

            return ['ok' => true];
        });
    }

    /**
     * Safe metadata passed to the verification Blade view (never includes any code).
     *
     * @return array{has_code: bool, expires_in_seconds: int, cooldown_seconds: int, is_expired: bool, is_exhausted: bool, remaining_attempts: int}
     */
    public function pageState(User $user): array
    {
        $latest = EmailVerificationCode::where('user_id', $user->id)
            ->latest('id')
            ->first();

        $cooldown = $this->cooldownRemaining($user);

        if (! $latest) {
            return [
                'has_code' => false,
                'expires_in_seconds' => 0,
                'cooldown_seconds' => $cooldown,
                'is_expired' => false,
                'is_exhausted' => false,
                'remaining_attempts' => self::MAX_ATTEMPTS,
            ];
        }

        $activeUnexpired = ! $latest->isUsed() && ! $latest->isInvalidated() && ! $latest->isExpired();
        $expiresIn = $activeUnexpired ? max(0, (int) now()->diffInSeconds($latest->expires_at, false)) : 0;

        return [
            'has_code' => true,
            'expires_in_seconds' => $expiresIn,
            'cooldown_seconds' => $cooldown,
            'is_expired' => ! $latest->isUsed() && ! $latest->isInvalidated() && $latest->isExpired(),
            'is_exhausted' => $latest->isExhausted(),
            'remaining_attempts' => $latest->remainingAttempts(),
        ];
    }

    public function cooldownRemaining(User $user): int
    {
        $latest = EmailVerificationCode::where('user_id', $user->id)
            ->latest('id')
            ->first();

        if (! $latest) {
            return 0;
        }

        $availableAt = $latest->created_at->copy()->addSeconds(self::RESEND_COOLDOWN_SECONDS);

        return $availableAt->isFuture()
            ? max(0, (int) now()->diffInSeconds($availableAt, false))
            : 0;
    }

    private function formatSeconds(int $seconds): string
    {
        if ($seconds < 60) {
            return "{$seconds}s";
        }
        $minutes = (int) ceil($seconds / 60);

        return "{$minutes} minute" . ($minutes === 1 ? '' : 's');
    }
}
