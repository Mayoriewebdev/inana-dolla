<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\EmailVerificationService;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailVerificationController extends Controller
{
    public function __construct(
        private readonly EmailVerificationService $verificationService
    ) {
    }

    public function notice(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'dashboard');
        }

        $state = $this->verificationService->pageState($user);

        return view('auth.verify-email', [
            'user' => $user,
            'expiresInSeconds' => $state['expires_in_seconds'],
            'cooldownSeconds' => $state['cooldown_seconds'],
            'isExpired' => $state['is_expired'],
            'isExhausted' => $state['is_exhausted'],
            'remainingAttempts' => $state['remaining_attempts'],
            'hasCode' => $state['has_code'],
        ]);
    }

    public function verifyCode(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'dashboard');
        }

        // Accept either 4 individual digit inputs (`digits[]`) or a single `code` field
        $rawCode = $request->has('digits') && is_array($request->input('digits'))
            ? implode('', array_map('strval', $request->input('digits')))
            : (string) $request->input('code', '');

        $normalized = preg_replace('/\D+/', '', $rawCode);

        $request->merge(['code' => $normalized]);
        $request->validate([
            'code' => ['required', 'digits:4'],
        ], [
            'code.required' => 'Please enter the 4-digit verification code sent to your email.',
            'code.digits' => 'The verification code must be exactly 4 digits.',
        ]);

        $result = $this->verificationService->verify($user, $normalized, (string) $request->ip());

        if (! $result['ok']) {
            return back()->withErrors([
                'code' => $result['message'] ?? 'Invalid verification code.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'dashboard')
            ->with('status', 'Email verified successfully! Welcome to Inana Dollar App.');
    }

    public function verify(EmailVerificationRequest $request): RedirectResponse
    {
        $request->fulfill();

        return redirect()->route('dashboard')
            ->with('status', 'Email verified successfully! Welcome to Inana Dollar App.');
    }

    public function resend(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'dashboard');
        }

        $result = $this->verificationService->issueAndSend($user, enforceCooldown: true);

        if (! $result['sent']) {
            if (($result['reason'] ?? null) === 'cooldown') {
                $seconds = (int) ($result['retry_after'] ?? 60);
                return back()->withErrors([
                    'resend' => "Please wait {$seconds} second" . ($seconds === 1 ? '' : 's') . ' before requesting a new code.',
                ]);
            }

            if (($result['reason'] ?? null) === 'rate_limited') {
                $minutes = max(1, (int) ceil(($result['retry_after'] ?? 300) / 60));
                return back()->withErrors([
                    'resend' => "Too many code requests. Please try again in {$minutes} minute" . ($minutes === 1 ? '' : 's') . '.',
                ]);
            }

            return back()->withErrors([
                'resend' => 'Unable to send the verification email right now. Please try again shortly.',
            ]);
        }

        return back()->with('status', 'A new 4-digit verification code has been sent to your email. Previous codes are now invalid.');
    }
}
