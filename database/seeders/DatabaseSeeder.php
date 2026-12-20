<?php

namespace Database\Seeders;

use App\Models\AppNotification;
use App\Models\DemoTransaction;
use App\Models\User;
use App\Models\VirtualCard;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AppSettingSeeder::class);

        // Local Admin Account — change password immediately before production!
        $admin = User::firstOrCreate(
            ['email' => env('INANA_ADMIN_EMAIL', 'admin@inana.local')],
            [
                'name' => 'Inana Administrator',
                'password' => Hash::make(env('INANA_ADMIN_PASSWORD', 'ChangeMeAdmin!2026')),
                'referral_code' => 'ADMIN1',
                'terms_accepted_at' => now(),
            ]
        );
        // Set privileged columns explicitly (excluded from $fillable for security)
        if ($admin->role !== 'admin' || ! $admin->email_verified_at) {
            $admin->forceFill([
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ])->save();
        }

        // Seeded Sample Demo User matching reference PDF data
        $demoUser = User::firstOrCreate(
            ['email' => 'demo@inana.app'],
            [
                'name' => 'Paul John Chima',
                'password' => Hash::make(env('INANA_DEMO_PASSWORD', 'DemoInana!2026')),
                'referral_code' => '5410',
                'terms_accepted_at' => now(),
            ]
        );
        if (! $demoUser->email_verified_at) {
            $demoUser->forceFill([
                'role' => 'user',
                'is_active' => true,
                'demo_balance_usd' => 6.00,
                'email_verified_at' => now(),
            ])->save();
        }

        if ($demoUser->virtualCards()->count() === 0) {
            $card = VirtualCard::create([
                'user_id' => $demoUser->id,
                'holder_name' => 'PAUL JOHN CHIMA',
                'color' => 'black',
                'network' => 'Mastercard',
                'balance_usd' => 6.00,
                'last4' => '3244',
                'card_number' => '5399482071423244',
                'expiry' => '06/29',
                'cvv' => '482',
                'billing_address' => '1209 Orange St, Wilmington, DE 19801, US',
                'is_frozen' => false,
                'is_demo' => true,
            ]);

            $seedTxs = [
                ['reference' => 'INN-NG-89412093', 'type' => 'received', 'title' => 'Paul John Chima', 'subtitle' => 'Received (Demo)', 'flag' => 'ng', 'currency' => 'NGN', 'amount' => 452475, 'fee' => 0, 'status' => 'Successful', 'days_ago' => 0],
                ['reference' => 'INN-US-89411955', 'type' => 'card_payment', 'title' => 'Upwork Card Payment', 'subtitle' => 'Card Payment (Demo)', 'flag' => 'us', 'currency' => 'USD', 'amount' => 4620, 'fee' => 0, 'status' => 'Successful', 'days_ago' => 1],
                ['reference' => 'INN-NG-89411812', 'type' => 'received', 'title' => 'Esther John', 'subtitle' => 'Received (Demo)', 'flag' => 'ng', 'currency' => 'NGN', 'amount' => 452475, 'fee' => 0, 'status' => 'Successful', 'days_ago' => 2],
                ['reference' => 'INN-US-89411744', 'type' => 'card_payment', 'title' => 'Netflix', 'subtitle' => 'Card Payment (Demo)', 'flag' => 'us', 'currency' => 'USD', 'amount' => 4620, 'fee' => 0.50, 'status' => 'Successful', 'days_ago' => 3],
                ['reference' => 'INN-NG-89411608', 'type' => 'funding', 'title' => 'Card Funding', 'subtitle' => 'Received (Demo)', 'flag' => 'ng', 'currency' => 'NGN', 'amount' => 452475, 'fee' => 0, 'status' => 'Successful', 'days_ago' => 4],
                ['reference' => 'INN-US-89411521', 'type' => 'card_payment', 'title' => 'Google Pay', 'subtitle' => 'Card Payment (Demo)', 'flag' => 'us', 'currency' => 'USD', 'amount' => 4620, 'fee' => 0.50, 'status' => 'Successful', 'days_ago' => 5],
                ['reference' => 'INN-NG-89411490', 'type' => 'withdrawal', 'title' => 'Card Withdrawal', 'subtitle' => 'Received (Demo)', 'flag' => 'ng', 'currency' => 'NGN', 'amount' => 452475, 'fee' => 100, 'status' => 'Successful', 'days_ago' => 6],
                ['reference' => 'INN-US-89411377', 'type' => 'card_payment', 'title' => 'Facebook', 'subtitle' => 'Card Payment (Demo)', 'flag' => 'us', 'currency' => 'USD', 'amount' => 4620, 'fee' => 0, 'status' => 'Successful', 'days_ago' => 7],
                ['reference' => 'INN-SW-89411203', 'type' => 'swap', 'title' => 'NGN to USD SWAP', 'subtitle' => 'Card Payment (Demo)', 'flag' => 'ng', 'currency' => 'NGN', 'amount' => 452475, 'fee' => 0.50, 'status' => 'Successful', 'days_ago' => 8],
            ];

            foreach ($seedTxs as $tx) {
                $daysAgo = $tx['days_ago'];
                unset($tx['days_ago']);
                $record = DemoTransaction::create(array_merge($tx, [
                    'user_id' => $demoUser->id,
                    'virtual_card_id' => $card->id,
                    'is_demo' => true,
                ]));
                $record->timestamps = false;
                $record->created_at = now()->subDays($daysAgo);
                $record->updated_at = now()->subDays($daysAgo);
                $record->save();
            }
        }

        if ($demoUser->appNotifications()->count() === 0) {
            AppNotification::create([
                'user_id' => $demoUser->id,
                'title' => 'Welcome to Inana Dollar App',
                'body' => 'All balances, cards, and transfers in this workspace are clearly labelled demonstrations.',
                'is_read' => false,
            ]);
            AppNotification::create([
                'user_id' => $demoUser->id,
                'title' => 'Demo Card Ready',
                'body' => 'Your sample virtual card ending in 3244 is active and ready to inspect.',
                'is_read' => false,
            ]);
        }
    }
}
