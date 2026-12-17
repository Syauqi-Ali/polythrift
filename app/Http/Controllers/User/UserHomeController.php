<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Favorite;
use App\Models\Order;
use App\Models\TransactionOrder;
use Illuminate\Support\Facades\Auth;

class UserHomeController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $countUnpaid = TransactionOrder::where('user_id', $userId)
            ->where('status', 'UNPAID')->count();
        $countDelivery = TransactionOrder::where('user_id', $userId)
            ->where('delivery_status', 'selesai')->count();
        $countFavorite = Favorite::where('user_id', $userId)->count();
        $countcart = Cart::where('user_id', $userId)->count();

        $order = Order::with(['product.brand', 'transaction_order'])
            ->whereHas('transaction_order', fn ($q) => $q->where('user_id', $userId))
            ->latest()
            ->get();

        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        $perMonth = TransactionOrder::where('user_id', $userId)
            ->where('status', 'PAID')
            ->whereYear('created_at', now()->year)
            ->get()
            ->groupBy(fn ($t) => $t->created_at->month)
            ->map(fn ($group) => (int) $group->sum('total'));

        $monthlyGrossData = collect(range(1, 12))
            ->map(fn ($m) => $perMonth->get($m, 0))
            ->all();

        return view('user.pages.user', compact(
            'countUnpaid',
            'countDelivery',
            'countFavorite',
            'countcart',
            'order',
            'months',
            'monthlyGrossData',
        ));
    }
}