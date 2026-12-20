<?php

namespace Tests\Feature;

use App\Mail\EmailVerificationCodeMail;
use App\Models\DemoTransaction;
use App\Models\DemoTransfer;
use App\Models\EmailVerificationCode;
use App\Models\User;
use App\Models\VirtualCard;
use App\Services\EmailVerificationService;
use Database\Seeders\AppSettingSeeder;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class InanaAppTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AppSettingSeeder::class);
    }

    public function test_public_onboarding_pages_render_correctly(): void
    {
        $this->get('/')->assertOk()->assertSee('inana');
        $this->get('/onboarding')->assertOk()->assertSee('Secured');
        $this->get('/welcome')->assertOk()->assertSee('welcome!');
        $this->get('/login')->assertOk()->assertSee('Login with');
        $this->get('/register')->assertOk()->assertSee('Signup');
        $this->get('/forgot-password/intro')->assertOk()->assertSee('Reset Password');
        $this->get('/forgot-password')->assertOk()->assertSee('Send Reset Link');
    }

    public function test_registration_sends_hashed_four_digit_code_and_blocks_unverified_dashboard(): void
    {
        Mail::fake();

        $response = $this->post('/register', [
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.com',
            'password' => 'StrongPass123!',
            'password_confirmation' => 'StrongPass123!',
            'terms' => '1',
            'role' => 'admin',
            'demo_balance_usd' => 999999,
        ]);

        $response->assertRedirect(route('verification.notice'));

        $user = User::where('email', 'ada@example.com')->firstOrFail();
        $this->assertSame('user', $user->role);
        $this->assertEquals(0.0, (float) $user->demo_balance_usd);
        $this->assertNull($user->email_verified_at);
        $this->assertNotNull($user->terms_accepted_at);
        $this->assertTrue(Hash::check('StrongPass123!', $user->password));

        $sentCode = null;
        Mail::assertSent(EmailVerificationCodeMail::class, function (EmailVerificationCodeMail $mail) use ($user, &$sentCode) {
            $sentCode = $mail->code;
            return $mail->hasTo($user->email)
                && preg_match('/^\d{4}$/', $mail->code) === 1
                && $mail->expiresMinutes === 10;
        });

        // Code must be stored hashed in DB, never plaintext
        $record = EmailVerificationCode::where('user_id', $user->id)->firstOrFail();
        $this->assertNotSame($sentCode, $record->code_hash);
        $this->assertTrue(Hash::check($sentCode, $record->code_hash));

        // Plaintext code must never appear on the verification page HTML / JS
        $this->get(route('verification.notice'))
            ->assertOk()
            ->assertSee('Verify Your Email')
            ->assertDontSee($sentCode);

        // Unverified user is blocked from protected dashboard and cards
        $this->get('/dashboard')->assertRedirect(route('verification.notice'));
        $this->get('/cards')->assertRedirect(route('verification.notice'));

        // Duplicate email rejected
        $this->post('/logout');
        $this->post('/register', [
            'name' => 'Duplicate Ada',
            'email' => 'ada@example.com',
            'password' => 'StrongPass123!',
            'password_confirmation' => 'StrongPass123!',
            'terms' => '1',
        ])->assertSessionHasErrors('email');
    }

    public function test_correct_four_digit_code_verifies_email_and_rejects_reuse(): void
    {
        Mail::fake();

        $this->post('/register', [
            'name' => 'Grace Hopper',
            'email' => 'grace@example.com',
            'password' => 'StrongPass123!',
            'password_confirmation' => 'StrongPass123!',
            'terms' => '1',
        ])->assertRedirect(route('verification.notice'));

        $user = User::where('email', 'grace@example.com')->firstOrFail();
        $code = null;
        Mail::assertSent(EmailVerificationCodeMail::class, function ($mail) use (&$code) {
            $code = $mail->code;
            return true;
        });

        // Verify using the 4 individual circular input fields
        $this->actingAs($user)
            ->post(route('verification.code'), ['digits' => str_split($code)])
            ->assertRedirect(route('dashboard'));

        $this->assertTrue($user->fresh()->hasVerifiedEmail());

        $record = EmailVerificationCode::where('user_id', $user->id)->firstOrFail();
        $this->assertNotNull($record->used_at);

        // Verified user can access dashboard
        $this->actingAs($user->fresh())
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Grace');

        // Re-verifying the same used code via service must fail
        $service = app(EmailVerificationService::class);
        $reuseResult = $service->verify($user->fresh(), $code, '127.0.0.1');
        $this->assertFalse($reuseResult['ok']);
        $this->assertSame('used', $reuseResult['reason']);
    }

    public function test_incorrect_code_and_too_many_attempts_invalidate_code(): void
    {
        Mail::fake();

        $user = User::factory()->unverified()->create();
        $service = app(EmailVerificationService::class);
        $service->issueAndSend($user, enforceCooldown: false);

        $realCode = null;
        Mail::assertSent(EmailVerificationCodeMail::class, function ($mail) use (&$realCode) {
            $realCode = $mail->code;
            return true;
        });

        $wrongCode = $realCode === '0000' ? '1111' : '0000';

        // 4 incorrect attempts decrement remaining attempts
        for ($i = 1; $i <= 4; $i++) {
            $this->actingAs($user)
                ->post(route('verification.code'), ['digits' => str_split($wrongCode)])
                ->assertSessionHasErrors('code');

            $this->assertFalse($user->fresh()->hasVerifiedEmail());
        }

        // 5th incorrect attempt invalidates the code
        $this->actingAs($user)
            ->post(route('verification.code'), ['digits' => str_split($wrongCode)])
            ->assertSessionHasErrors('code');

        $record = EmailVerificationCode::where('user_id', $user->id)->latest('id')->firstOrFail();
        $this->assertSame(5, $record->attempts);
        $this->assertNotNull($record->invalidated_at);

        // Even the real code must now be rejected because code was invalidated
        $this->actingAs($user)
            ->post(route('verification.code'), ['digits' => str_split($realCode)])
            ->assertSessionHasErrors('code');

        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }

    public function test_expired_code_is_rejected_with_clear_error(): void
    {
        Mail::fake();

        $user = User::factory()->unverified()->create();
        $service = app(EmailVerificationService::class);
        $service->issueAndSend($user, enforceCooldown: false);

        $code = null;
        Mail::assertSent(EmailVerificationCodeMail::class, function ($mail) use (&$code) {
            $code = $mail->code;
            return true;
        });

        // Fast-forward 11 minutes past 10-minute expiry
        $this->travel(11)->minutes();

        $this->actingAs($user)
            ->post(route('verification.code'), ['digits' => str_split($code)])
            ->assertSessionHasErrors('code');

        $errors = session('errors')->get('code');
        $this->assertStringContainsString('expired', strtolower($errors[0]));
        $this->assertFalse($user->fresh()->hasVerifiedEmail());

        $this->actingAs($user)
            ->get(route('verification.notice'))
            ->assertOk()
            ->assertSee('Code expired');
    }

    public function test_resend_cooldown_and_previous_code_invalidation(): void
    {
        Mail::fake();

        $user = User::factory()->unverified()->create();
        $service = app(EmailVerificationService::class);
        $service->issueAndSend($user, enforceCooldown: false);

        $firstCode = null;
        Mail::assertSent(EmailVerificationCodeMail::class, function ($mail) use (&$firstCode) {
            $firstCode = $mail->code;
            return true;
        });

        // Immediate resend within 60-second cooldown must be rejected
        $this->actingAs($user)
            ->post(route('verification.send'))
            ->assertSessionHasErrors('resend');

        // Advance past 60-second cooldown and resend
        $this->travel(61)->seconds();

        $this->actingAs($user)
            ->post(route('verification.send'))
            ->assertSessionHas('status');

        $allSent = Mail::sent(EmailVerificationCodeMail::class);
        $this->assertCount(2, $allSent);
        $secondCode = $allSent->last()->code;

        $firstRecord = EmailVerificationCode::where('user_id', $user->id)->oldest('id')->firstOrFail();
        $this->assertNotNull($firstRecord->invalidated_at);

        // Using the second (latest) code must succeed
        $this->actingAs($user)
            ->post(route('verification.code'), ['digits' => str_split($secondCode)])
            ->assertRedirect(route('dashboard'));

        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    public function test_strict_rate_limiting_blocks_rapid_verification_guesses(): void
    {
        Mail::fake();
        RateLimiter::clear('email-verify-attempt:999|127.0.0.1');

        $user = User::factory()->unverified()->create();
        $service = app(EmailVerificationService::class);
        $service->issueAndSend($user, enforceCooldown: false);

        $rateLimitKey = 'email-verify-attempt:' . $user->id . '|127.0.0.1';
        for ($i = 0; $i < EmailVerificationService::VERIFY_LIMIT_PER_USER_IP; $i++) {
            RateLimiter::hit($rateLimitKey, 900);
        }

        $result = $service->verify($user, '1234', '127.0.0.1');
        $this->assertFalse($result['ok']);
        $this->assertSame('rate_limited', $result['reason']);
    }

    public function test_login_logout_and_guest_protection(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/profile')->assertRedirect(route('login'));
        $this->get('/cards')->assertRedirect(route('login'));
        $this->get('/admin')->assertRedirect(route('login'));

        $user = User::factory()->create([
            'password' => Hash::make('MySecretPass1!'),
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'WrongPassword',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'MySecretPass1!',
            'remember' => '1',
        ])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect(route('welcome'));
        $this->assertGuest();
    }

    public function test_forgot_password_and_reset_flow(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'password' => Hash::make('OldPassword1!'),
        ]);

        $this->post('/forgot-password', ['email' => $user->email])
            ->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class);

        $token = Password::createToken($user);

        $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->assertOk()
            ->assertSee('Choose New Password');

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!',
        ])->assertRedirect(route('password.success'));

        $this->assertTrue(Hash::check('NewPassword123!', $user->fresh()->password));
    }

    public function test_profile_update_and_password_change_prevent_privilege_escalation(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('InitialPass1!'),
        ]);

        $this->actingAs($user)
            ->put('/profile', [
                'name' => 'Updated Name',
                'phone' => '+2348012345678',
                'role' => 'admin',
                'demo_balance_usd' => 50000,
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('status');

        $fresh = $user->fresh();
        $this->assertSame('Updated Name', $fresh->name);
        $this->assertSame('+2348012345678', $fresh->phone);
        $this->assertSame('user', $fresh->role);
        $this->assertEquals(0.0, (float) $fresh->demo_balance_usd);

        $this->actingAs($fresh)
            ->put('/profile/password', [
                'current_password' => 'InitialPass1!',
                'password' => 'ChangedPass2!',
                'password_confirmation' => 'ChangedPass2!',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('status');

        $this->assertTrue(Hash::check('ChangedPass2!', $fresh->fresh()->password));
    }

    public function test_server_side_transfer_calculation_and_card_creation(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/transfers', [
            'mode' => 'create',
            'amount_usd' => 4,
            'holder_name' => 'Ada Lovelace',
            'card_color' => 'gold',
            'card_network' => 'Visa',
            'total_ngn' => 1,
        ]);

        $transfer = DemoTransfer::where('user_id', $user->id)->firstOrFail();
        $response->assertRedirect(route('transfers.show', $transfer));
        $this->assertEquals(10575.00, (float) $transfer->total_ngn);
        $this->assertEquals(3.00, (float) $transfer->creation_fee_usd);
        $this->assertEquals(0.50, (float) $transfer->funding_fee_usd);

        $this->actingAs($user)
            ->post(route('transfers.confirm', $transfer))
            ->assertRedirect();

        $this->assertSame('completed', $transfer->fresh()->status);
        $this->assertSame(1, $user->virtualCards()->count());
        $this->assertSame(1, $user->demoTransactions()->count());
    }

    public function test_user_data_isolation_prevents_accessing_other_users_records(): void
    {
        $alice = User::factory()->create();
        $bob = User::factory()->create();

        $aliceCard = VirtualCard::create([
            'user_id' => $alice->id,
            'holder_name' => 'ALICE',
            'color' => 'black',
            'network' => 'Mastercard',
            'balance_usd' => 50,
            'last4' => '1111',
            'card_number' => '5399111122221111',
            'expiry' => '06/29',
            'cvv' => '123',
            'is_demo' => true,
        ]);

        $aliceTx = DemoTransaction::create([
            'user_id' => $alice->id,
            'virtual_card_id' => $aliceCard->id,
            'reference' => 'INN-ALICE-001',
            'type' => 'received',
            'title' => 'Alice Private Tx',
            'subtitle' => 'Received (Demo)',
            'flag' => 'ng',
            'currency' => 'NGN',
            'amount' => 10000,
            'fee' => 0,
            'status' => 'Successful',
            'is_demo' => true,
        ]);

        $aliceTransfer = DemoTransfer::create([
            'user_id' => $alice->id,
            'reference' => 'INN-ALICE-TR-1',
            'mode' => 'deposit',
            'amount_usd' => 10,
            'creation_fee_usd' => 0,
            'funding_fee_usd' => 0.5,
            'exchange_rate' => 1410,
            'total_ngn' => 14805,
            'bank_holder' => 'Safehave MFB (DEMO)',
            'bank_number' => '60211586859',
            'status' => 'pending',
            'expires_at' => now()->addMinutes(30),
            'is_demo' => true,
        ]);

        $this->actingAs($bob)->get(route('cards.details', $aliceCard))->assertForbidden();
        $this->actingAs($bob)->post(route('cards.freeze', $aliceCard))->assertForbidden();
        $this->actingAs($bob)->get(route('transactions.show', $aliceTx))->assertForbidden();
        $this->actingAs($bob)->get(route('transfers.show', $aliceTransfer))->assertForbidden();
        $this->actingAs($bob)->post(route('transfers.confirm', $aliceTransfer))->assertForbidden();

        $this->actingAs($bob)
            ->get(route('transactions.index'))
            ->assertOk()
            ->assertDontSee('Alice Private Tx');
    }

    public function test_admin_rbac_and_settings_management(): void
    {
        $regularUser = User::factory()->create();
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $this->actingAs($regularUser)->get('/admin')->assertForbidden();
        $this->actingAs($regularUser)->get('/admin/users')->assertForbidden();
        $this->actingAs($regularUser)->get('/admin/settings')->assertForbidden();

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Overview');
        $this->actingAs($admin)->get('/admin/users')->assertOk()->assertSee($regularUser->email);
        $this->actingAs($admin)->get('/admin/transactions')->assertOk();
        $this->actingAs($admin)->get('/admin/settings')->assertOk();

        $this->actingAs($admin)
            ->put('/admin/settings', [
                'exchange_rate' => '1500',
                'card_creation_fee_usd' => '3.50',
                'funding_fee_usd' => '0.50',
                'referral_reward_usd' => '2.50',
                'min_referrals_to_withdraw' => '5',
                'bank_account_holder' => 'Safehave MFB (DEMO)',
                'bank_account_number' => '60211586859',
                'transfer_window_minutes' => '30',
                'demo_banner_text' => 'Updated Demo Banner',
            ])
            ->assertSessionHas('status');

        $this->assertDatabaseHas('app_settings', [
            'key' => 'exchange_rate',
            'value' => '1500',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.users.toggle', $regularUser))
            ->assertSessionHas('status');

        $this->assertFalse($regularUser->fresh()->is_active);
    }
}
