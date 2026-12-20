<?php

namespace App\Http\Controllers;

use App\Models\DemoTransaction;
use App\Models\ReferralPayout;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ReferralController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $stats = $user->referralStats();
        $referralLink = route('register', ['ref' => $user->referral_code]);
        $recentPayouts = $user->referralPayouts()->latest()->limit(5)->get();

        return view('referral.index', compact('user', 'stats', 'referralLink', 'recentPayouts'));
    }

    public function payout(Request $request): RedirectResponse
    {
        $user = $request->user();

        $result = DB::transaction(function () use ($user) {
            $stats = $user->referralStats();

            if ($stats['count'] < $stats['min_referrals']) {
                return ['ok' => false, 'message' => "Invite at least {$stats['min_referrals']} friends before requesting a demo payout."];
            }

            if ($stats['available'] <= 0) {
                return ['ok' => false, 'message' => 'No available referral bonus to withdraw right now.'];
            }

            $reference = 'INN-RF-' . Str::upper(Str::random(10));

            ReferralPayout::create([
                'user_id' => $user->id,
                'amount_usd' => $stats['available'],
                'status' => 'completed',
                'reference' => $reference,
                'is_demo' => true,
            ]);

            DemoTransaction::create([
                'user_id' => $user->id,
                'reference' => $reference,
                'type' => 'referral_payout',
                'title' => 'Referral Payout',
                'subtitle' => 'Received (Demo)',
                'flag' => 'us',
                'currency' => 'USD',
                'amount' => $stats['available'],
                'fee' => 0,
                'status' => 'Successful',
                'is_demo' => true,
            ]);

            $user->increment('demo_balance_usd', $stats['available']);

            return ['ok' => true, 'message' => '$' . number_format($stats['available'], 2) . ' demo referral payout recorded!'];
        });

        if (! $result['ok']) {
            return back()->withErrors(['payout' => $result['message']]);
        }

        return back()->with('status', $result['message']);
    }
}
