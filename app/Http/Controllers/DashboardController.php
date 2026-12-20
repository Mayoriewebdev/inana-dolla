<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $recentTransactions = $user->demoTransactions()
            ->latest()
            ->limit(2)
            ->get();

        $cardCount = $user->virtualCards()->count();
        $totalCardBalance = (float) $user->virtualCards()->sum('balance_usd');
        $unreadNotifications = $user->appNotifications()->where('is_read', false)->count();
        $notifications = $user->appNotifications()->latest()->limit(8)->get();
        $financialConfig = AppSetting::financialConfig();

        return view('dashboard.index', compact(
            'user',
            'recentTransactions',
            'cardCount',
            'totalCardBalance',
            'unreadNotifications',
            'notifications',
            'financialConfig'
        ));
    }
}
