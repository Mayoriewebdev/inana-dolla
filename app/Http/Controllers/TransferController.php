<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\AppSetting;
use App\Models\DemoTransaction;
use App\Models\DemoTransfer;
use App\Models\VirtualCard;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TransferController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'mode' => ['required', 'in:create,topup,deposit'],
            'amount_usd' => ['required', 'numeric', 'min:1', 'max:5000'],
            'target_card_id' => ['nullable', 'integer'],
            'holder_name' => ['nullable', 'string', 'max:100'],
            'card_color' => ['nullable', 'in:black,gold'],
            'card_network' => ['nullable', 'in:Mastercard,Visa'],
        ]);

        $targetCard = null;
        if ($validated['mode'] === 'topup') {
            if (! empty($validated['target_card_id'])) {
                $targetCard = $user->virtualCards()->findOrFail($validated['target_card_id']);
            } else {
                $targetCard = $user->virtualCards()->latest()->first();
            }
            if (! $targetCard) {
                return redirect()->route('cards.intro')
                    ->withErrors(['amount_usd' => 'Create a demo card first before topping up.']);
            }
        }

        // Server-side rate & fee calculation (never trust client-submitted totals)
        $config = AppSetting::financialConfig();
        $amountUsd = round((float) $validated['amount_usd'], 2);
        $creationFee = $validated['mode'] === 'create' ? $config['card_creation_fee_usd'] : 0.00;
        $fundingFee = $config['funding_fee_usd'];
        $rate = $config['exchange_rate'];
        $totalNgn = round(($amountUsd + $creationFee + $fundingFee) * $rate, 2);

        $transfer = DemoTransfer::create([
            'user_id' => $user->id,
            'reference' => 'INN-TR-' . Str::upper(Str::random(10)),
            'mode' => $validated['mode'],
            'target_card_id' => $targetCard?->id,
            'holder_name' => strtoupper(trim((string) ($validated['holder_name'] ?: $user->name))),
            'card_color' => $validated['card_color'] ?? 'black',
            'card_network' => $validated['card_network'] ?? 'Mastercard',
            'amount_usd' => $amountUsd,
            'creation_fee_usd' => $creationFee,
            'funding_fee_usd' => $fundingFee,
            'exchange_rate' => $rate,
            'total_ngn' => $totalNgn,
            'bank_holder' => $config['bank_account_holder'],
            'bank_number' => $config['bank_account_number'],
            'status' => 'pending',
            'expires_at' => now()->addMinutes($config['transfer_window_minutes']),
            'is_demo' => true,
        ]);

        return redirect()->route('transfers.show', $transfer);
    }

    public function show(Request $request, DemoTransfer $transfer): View
    {
        abort_unless($transfer->user_id === $request->user()->id, 403);

        if ($transfer->isExpired()) {
            $transfer->update(['status' => 'expired']);
        }

        return view('transfers.show', compact('transfer'));
    }

    public function confirm(Request $request, DemoTransfer $transfer): RedirectResponse
    {
        abort_unless($transfer->user_id === $request->user()->id, 403);

        if ($transfer->status === 'completed') {
            return redirect()->route('cards.index')
                ->with('status', 'This demonstration transfer was already confirmed.');
        }

        if ($transfer->isExpired() || $transfer->status === 'expired') {
            $transfer->update(['status' => 'expired']);
            return back()->withErrors(['transfer' => 'This checkout window has expired. Please start a new demo order.']);
        }

        $resultCard = DB::transaction(function () use ($request, $transfer) {
            $user = $request->user();
            $lockedTransfer = DemoTransfer::where('id', $transfer->id)
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedTransfer->status !== 'pending') {
                return null;
            }

            $card = null;
            if ($lockedTransfer->mode === 'create') {
                $prefix = $lockedTransfer->card_network === 'Visa' ? '4532' : '5399';
                $last4 = (string) random_int(1000, 9999);
                $fullNumber = $prefix . random_int(1000, 9999) . random_int(1000, 9999) . $last4;

                $card = VirtualCard::create([
                    'user_id' => $user->id,
                    'holder_name' => $lockedTransfer->holder_name ?: strtoupper($user->name),
                    'color' => $lockedTransfer->card_color,
                    'network' => $lockedTransfer->card_network,
                    'balance_usd' => $lockedTransfer->amount_usd,
                    'last4' => $last4,
                    'card_number' => $fullNumber,
                    'expiry' => now()->addYears(3)->format('m/y'),
                    'cvv' => (string) random_int(100, 999),
                    'billing_address' => '1209 Orange St, Wilmington, DE 19801, US',
                    'is_frozen' => false,
                    'is_demo' => true,
                ]);
            } elseif ($lockedTransfer->mode === 'topup' && $lockedTransfer->target_card_id) {
                $card = $user->virtualCards()->lockForUpdate()->find($lockedTransfer->target_card_id);
                if ($card) {
                    $card->increment('balance_usd', $lockedTransfer->amount_usd);
                }
            } else {
                // Deposit into user's server-controlled demo balance
                $user->increment('demo_balance_usd', $lockedTransfer->amount_usd);
                $card = $user->virtualCards()->latest()->first();
            }

            DemoTransaction::create([
                'user_id' => $user->id,
                'virtual_card_id' => $card?->id,
                'reference' => 'INN-NG-' . Str::upper(Str::random(10)),
                'type' => 'funding',
                'title' => match ($lockedTransfer->mode) {
                    'create' => 'New Card Funding',
                    'topup' => 'Card Topup',
                    default => 'Demo Wallet Deposit',
                },
                'subtitle' => 'Received (Demo)',
                'flag' => 'ng',
                'currency' => 'NGN',
                'amount' => $lockedTransfer->total_ngn,
                'fee' => $lockedTransfer->funding_fee_usd,
                'status' => 'Successful',
                'metadata' => [
                    'transfer_reference' => $lockedTransfer->reference,
                    'amount_usd' => (float) $lockedTransfer->amount_usd,
                    'mode' => $lockedTransfer->mode,
                ],
                'is_demo' => true,
            ]);

            AppNotification::create([
                'user_id' => $user->id,
                'title' => 'Demo Transfer Confirmed',
                'body' => sprintf(
                    'Simulated transfer %s for $%s (₦%s) has been recorded.',
                    $lockedTransfer->reference,
                    number_format((float) $lockedTransfer->amount_usd, 2),
                    number_format((float) $lockedTransfer->total_ngn, 0)
                ),
                'is_read' => false,
            ]);

            $lockedTransfer->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);

            return $card;
        });

        if ($transfer->mode === 'deposit') {
            return redirect()->route('dashboard')
                ->with('status', 'Demo deposit recorded! Simulated funds added to your account.');
        }

        return redirect()->route('cards.index', $resultCard ? ['card' => $resultCard->id] : [])
            ->with('status', $transfer->mode === 'create'
                ? 'Demo virtual card created successfully!'
                : 'Demo card topped up successfully!');
    }
}
