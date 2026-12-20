<?php

namespace App\Http\Controllers;

use App\Models\DemoTransaction;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $search = trim((string) $request->query('q', ''));
        $filter = in_array($request->query('filter'), ['all', 'in', 'card'], true)
            ? $request->query('filter')
            : 'all';

        $query = $user->demoTransactions()->latest();

        if ($filter === 'in') {
            $query->whereIn('type', ['received', 'funding', 'referral_payout']);
        } elseif ($filter === 'card') {
            $query->whereIn('type', ['card_payment', 'swap', 'withdrawal']);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('subtitle', 'like', "%{$search}%")
                    ->orWhere('reference', 'like', "%{$search}%")
                    ->orWhere('currency', 'like', "%{$search}%");
            });
        }

        $transactions = $query->paginate(20)->withQueryString();

        return view('transactions.index', compact('transactions', 'search', 'filter'));
    }

    public function show(Request $request, DemoTransaction $transaction): View
    {
        abort_unless($transaction->user_id === $request->user()->id, 403);
        return view('transactions.show', compact('transaction'));
    }
}
