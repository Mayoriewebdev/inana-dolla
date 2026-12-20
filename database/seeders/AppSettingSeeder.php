<?php

namespace Database\Seeders;

use App\Models\AppSetting;
use Illuminate\Database\Seeder;

class AppSettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            ['key' => 'exchange_rate', 'value' => '1410', 'label' => 'USD to NGN Exchange Rate (₦)', 'group' => 'financial'],
            ['key' => 'card_creation_fee_usd', 'value' => '3.00', 'label' => 'Card Creation Fee (USD)', 'group' => 'financial'],
            ['key' => 'funding_fee_usd', 'value' => '0.50', 'label' => 'Card Funding Fee (USD)', 'group' => 'financial'],
            ['key' => 'referral_reward_usd', 'value' => '2.00', 'label' => 'Referral Reward per Friend (USD)', 'group' => 'referral'],
            ['key' => 'min_referrals_to_withdraw', 'value' => '5', 'label' => 'Minimum Referrals to Withdraw', 'group' => 'referral'],
            ['key' => 'bank_account_holder', 'value' => 'Safehave MFB (DEMO)', 'label' => 'Demo Transfer Account Holder', 'group' => 'checkout'],
            ['key' => 'bank_account_number', 'value' => '60211586859', 'label' => 'Demo Transfer Account Number', 'group' => 'checkout'],
            ['key' => 'transfer_window_minutes', 'value' => '30', 'label' => 'Transfer Checkout Window (Minutes)', 'group' => 'checkout'],
            ['key' => 'demo_banner_text', 'value' => 'Demonstration Mode — All balances and transactions are simulated.', 'label' => 'Demo Notice Banner', 'group' => 'general'],
        ];

        foreach ($defaults as $item) {
            AppSetting::updateOrCreate(
                ['key' => $item['key']],
                [
                    'value' => $item['value'],
                    'label' => $item['label'],
                    'group' => $item['group'],
                ]
            );
        }
    }
}
