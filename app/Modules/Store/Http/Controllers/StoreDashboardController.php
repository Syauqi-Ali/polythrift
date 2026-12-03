<?php

namespace App\Modules\Store\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use App\Models\TransactionOrder;
use App\Models\UserStore;
use Illuminate\Http\Request;

class StoreDashboardController extends Controller
{
    public function index(Request $request)
    {
        $store = UserStore::query()
            ->where('user_id', $request->user()->id)
            ->firstOrFail();
        $productCategories = ProductCategory::query()->get();

        $storeTransactions = TransactionOrder::query()
            ->whereHas('order.product', fn ($query) => $query->where('store_id', $store->id));

        $completedTransactions = (clone $storeTransactions)
            ->where('status', 'PAID')
            ->where('delivery_status', 'selesai');

        $today = now();
        $dailyRevenue = (clone $completedTransactions)
            ->whereDate('created_at', $today->toDateString())
            ->sum('total');
        $weeklyRevenue = (clone $completedTransactions)
            ->whereBetween('created_at', [$today->copy()->startOfWeek(), $today->copy()->endOfWeek()])
            ->sum('total');
        $monthlyRevenue = (clone $completedTransactions)
            ->whereBetween('created_at', [$today->copy()->startOfMonth(), $today->copy()->endOfMonth()])
            ->sum('total');

        $newOrders = (clone $storeTransactions)
            ->where('status', 'PAID')
            ->where('delivery_status', 'selesaikan pesanan')
            ->count();

        $productsSold = $store->products()->where('status', 'sold')->count();
        $commissionTotal = (clone $completedTransactions)->sum('biaya_admin');
        $recentTransactions = (clone $storeTransactions)
            ->with(['user', 'order.product'])
            ->latest()
            ->limit(8)
            ->get();

        return view('store.dashboard', compact(
            'store',
            'productCategories',
            'dailyRevenue',
            'weeklyRevenue',
            'monthlyRevenue',
            'newOrders',
            'productsSold',
            'commissionTotal',
            'recentTransactions',
        ));
    }
}
