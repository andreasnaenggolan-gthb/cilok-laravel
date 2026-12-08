<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $setting = StoreSetting::current();
        $totalOrders = Order::count();
        $activeOrders = Order::whereIn('status', ['pending', 'preparing', 'ready_pickup'])->count();
        $completedRevenue = Order::where('status', 'completed')->sum('total_amount');
        $totalStockPacks = Product::where('is_active', true)->sum('stock_packs');
        $totalCustomers = User::where('role', 'customer')->count();
        $latestOrders = Order::with(['user', 'items.product'])->latest()->take(10)->get();

        return view('admin.dashboard', compact(
            'setting',
            'totalOrders',
            'activeOrders',
            'completedRevenue',
            'totalStockPacks',
            'totalCustomers',
            'latestOrders'
        ));
    }
}