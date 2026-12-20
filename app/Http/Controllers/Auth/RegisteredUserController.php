<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\User;
use App\Services\EmailVerificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function __construct(
        private readonly EmailVerificationService $verificationService
    ) {
    }

    public function create(Request $request): View
    {
        $referralCode = $request->query('ref');
        return view('auth.register', compact('referralCode'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:150', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Password::defaults()],
            'terms' => ['accepted'],
            'referral_code' => ['nullable', 'string', 'max:24'],
        ], [
            'terms.accepted' => 'You must accept the terms and conditions to continue.',
            'email.unique' => 'An account with this email address already exists.',
        ]);

        $referredById = null;
        if (! empty($validated['referral_code'])) {
            $referrer = User::where('referral_code', strtoupper(trim($validated['referral_code'])))->first();
            if ($referrer) {
                $referredById = $referrer->id;
            }
        }

        $user = User::create([
            'name' => trim($validated['name']),
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'referred_by_id' => $referredById,
            'terms_accepted_at' => now(),
        ]);

        AppNotification::create([
            'user_id' => $user->id,
            'title' => 'Welcome to Inana Dollar App!',
            'body' => 'Please verify your email address using the 4-digit code sent to your inbox to activate your account.',
            'is_read' => false,
        ]);

        // Generate secure hashed 4-digit verification code and send via Gmail SMTP
        $result = $this->verificationService->issueAndSend($user, enforceCooldown: false);

        Auth::login($user);
        $request->session()->regenerate();

        if ($result['sent']) {
            return redirect()->route('verification.notice')
                ->with('status', 'A 4-digit verification code has been sent to your email address. It expires in 10 minutes.');
        }

        return redirect()->route('verification.notice')
            ->withErrors(['code' => 'Your account was created, but we could not send the verification email right now. Please click Resend Code shortly.']);
    }
}
