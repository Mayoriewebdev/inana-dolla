<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\VirtualCard;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $cards = $user->virtualCards()->latest()->get();
        $requestedId = (int) $request->query('card');
        $activeCard = $cards->firstWhere('id', $requestedId) ?? $cards->first();

        return view('cards.index', compact('cards', 'activeCard'));
    }

    public function intro(): View
    {
        return view('cards.intro');
    }

    public function customize(Request $request): View
    {
        $user = $request->user();
        return view('cards.customize', [
            'defaultHolder' => strtoupper($user->name),
        ]);
    }

    public function fund(Request $request): View
    {
        $user = $request->user();
        $mode = in_array($request->query('mode'), ['create', 'topup', 'deposit'], true)
            ? $request->query('mode')
            : 'create';

        $card = null;
        if ($mode === 'topup' && $request->query('card')) {
            $card = $user->virtualCards()->findOrFail((int) $request->query('card'));
        }

        $holderName = strtoupper(trim((string) $request->query('holder', $card?->holder_name ?? $user->name)));
        $color = in_array($request->query('color'), ['black', 'gold'], true)
            ? $request->query('color')
            : ($card?->color ?? 'black');
        $network = in_array($request->query('network'), ['Mastercard', 'Visa'], true)
            ? $request->query('network')
            : ($card?->network ?? ($color === 'gold' ? 'Visa' : 'Mastercard'));

        $config = AppSetting::financialConfig();

        return view('cards.fund', compact(
            'mode',
            'card',
            'holderName',
            'color',
            'network',
            'config'
        ));
    }

    public function toggleFreeze(Request $request, VirtualCard $card): RedirectResponse
    {
        // Strict ownership check
        abort_unless($card->user_id === $request->user()->id, 403);

        $card->update([
            'is_frozen' => ! $card->is_frozen,
        ]);

        $msg = $card->is_frozen
            ? 'Demo card frozen successfully.'
            : 'Demo card unfrozen and active.';

        return redirect()->route('cards.index', ['card' => $card->id])->with('status', $msg);
    }

    public function revealDetails(Request $request, VirtualCard $card): JsonResponse
    {
        // Strict ownership check — never leak another user's card details
        abort_unless($card->user_id === $request->user()->id, 403);

        return response()->json([
            'holder_name' => $card->holder_name,
            'full_number' => $card->formattedFullNumber(),
            'masked_number' => $card->maskedNumber(),
            'expiry' => $card->expiry,
            'cvv' => (string) $card->cvv,
            'billing_address' => $card->billing_address,
            'is_demo' => true,
        ]);
    }
}
