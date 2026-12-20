<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\DemoTransaction;
use App\Models\DemoTransfer;
use App\Models\User;
use App\Models\VirtualCard;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $metrics = [
            'users' => User::count(),
            'verified_users' => User::whereNotNull('email_verified_at')->count(),
            'cards' => VirtualCard::count(),
            'transactions' => DemoTransaction::count(),
            'pending_transfers' => DemoTransfer::where('status', 'pending')->count(),
            'total_demo_card_usd' => (float) VirtualCard::sum('balance_usd'),
        ];

        $recentUsers = User::latest()->limit(8)->get();
        $recentTransactions = DemoTransaction::with('user')->latest()->limit(10)->get();

        return view('admin.dashboard', compact('metrics', 'recentUsers', 'recentTransactions'));
    }

    public function users(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $query = User::withCount(['virtualCards', 'demoTransactions'])->latest();

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('referral_code', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(20)->withQueryString();

        return view('admin.users', compact('users', 'search'));
    }

    public function toggleUserStatus(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['user' => 'You cannot deactivate your own administrator account.']);
        }

        $user->forceFill(['is_active' => ! $user->is_active])->save();

        return back()->with('status', $user->is_active
            ? "User {$user->email} reactivated."
            : "User {$user->email} suspended.");
    }

    public function transactions(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $query = DemoTransaction::with('user')->latest();

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('reference', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($u) => $u->where('email', 'like', "%{$search}%")->orWhere('name', 'like', "%{$search}%"));
            });
        }

        $transactions = $query->paginate(25)->withQueryString();

        return view('admin.transactions', compact('transactions', 'search'));
    }

    public function settings(): View
    {
        $settings = AppSetting::orderBy('group')->orderBy('id')->get();
        return view('admin.settings', compact('settings'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $allowedKeys = [
            'exchange_rate' => ['required', 'numeric', 'min:1'],
            'card_creation_fee_usd' => ['required', 'numeric', 'min:0'],
            'funding_fee_usd' => ['required', 'numeric', 'min:0'],
            'referral_reward_usd' => ['required', 'numeric', 'min:0'],
            'min_referrals_to_withdraw' => ['required', 'integer', 'min:1'],
            'bank_account_holder' => ['required', 'string', 'max:120'],
            'bank_account_number' => ['required', 'string', 'max:32'],
            'transfer_window_minutes' => ['required', 'integer', 'min:5', 'max:180'],
            'demo_banner_text' => ['required', 'string', 'max:200'],
        ];

        $validated = $request->validate($allowedKeys);

        foreach ($validated as $key => $value) {
            AppSetting::setValue($key, $value);
        }

        return back()->with('status', 'Application settings updated successfully.');
    }
}
