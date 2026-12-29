<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->load('profile');

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard')->send();
        }

        $stats = [
            'products_count' => Schema::hasTable('products') ? $user->products()->count() : 0,
            'offers_sent' => Schema::hasTable('offers') ? $user->sentOffers()->count() : 0,
            'offers_received' => Schema::hasTable('offers') ? $user->receivedOffers()->count() : 0,
            'orders_count' => Schema::hasTable('orders')
                ? \App\Models\Order::where('seller_id', $user->id)->orWhere('buyer_id', $user->id)->count()
                : 0,
        ];

        $recentNotifications = Schema::hasTable('notifications')
            ? $user->appNotifications()->latest()->limit(5)->get()
            : collect();

        return view('dashboard.index', [
            'user' => $user,
            'stats' => $stats,
            'recentNotifications' => $recentNotifications,
        ]);
    }
}
