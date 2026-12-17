<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\TransactionOrder;
use App\Models\UserStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerPanelController extends Controller
{
    private const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    private function store(): UserStore
    {
        $store = Auth::user()->store;
        abort_unless($store, 403, 'Kamu belum memiliki toko.');

        return $store;
    }

    /** Order (item produk) milik toko ini yang transaksinya sudah dibayar */
    private function paidOrders(UserStore $store)
    {
        return Order::with(['product', 'transaction_order.user'])
            ->whereHas('product', fn ($q) => $q->where('store_id', $store->id))
            ->whereHas('transaction_order', fn ($q) => $q->where('status', 'PAID'));
    }

    private function monthlyIncome($paid): array
    {
        $perMonth = $paid
            ->filter(fn ($o) => $o->transaction_order->created_at->year === now()->year)
            ->groupBy(fn ($o) => $o->transaction_order->created_at->month)
            ->map(fn ($g) => (int) $g->sum(fn ($o) => $o->product->price));

        return collect(range(1, 12))->map(fn ($m) => $perMonth->get($m, 0))->all();
    }

    public function home()
    {
        $store = $this->store();
        $paid = $this->paidOrders($store)->get();

        $countProducts = Product::where('store_id', $store->id)->count();
        $countNew = $paid->filter(fn ($o) => $o->transaction_order->delivery_status === 'selesaikan pesanan')->count();
        $countDone = $paid->filter(fn ($o) => $o->transaction_order->delivery_status === 'selesai')->count();
        $income = (int) $paid->sum(fn ($o) => $o->product->price);

        $recent = $paid->sortByDesc(fn ($o) => $o->transaction_order->created_at)->take(5);
        $months = self::MONTHS;
        $monthlyData = $this->monthlyIncome($paid);

        return view('seller.pages.dashboard', compact(
            'store', 'countProducts', 'countNew', 'countDone', 'income', 'recent', 'months', 'monthlyData'
        ));
    }

    public function products()
    {
        $store = $this->store();
        $products = Product::with('brand')->where('store_id', $store->id)->latest()->get();

        return view('seller.pages.product-list', compact('store', 'products'));
    }

    public function transactions()
    {
        $store = $this->store();

        $transactions = TransactionOrder::with(['user', 'order.product'])
            ->whereHas('order.product', fn ($q) => $q->where('store_id', $store->id))
            ->latest()
            ->get();

        return view('seller.pages.transaction', compact('store', 'transactions'));
    }

    public function updateDelivery(Request $request, TransactionOrder $transactionOrder)
    {
        $store = $this->store();
        $request->validate(['delivery_status' => ['required', 'in:dikemas,diantar']]);

        $owns = $transactionOrder->order()
            ->whereHas('product', fn ($q) => $q->where('store_id', $store->id))
            ->exists();
        abort_unless($owns, 403);

        if ($transactionOrder->status !== 'PAID') {
            return back()->withErrors(['error' => 'Pesanan ini belum dibayar pembeli.']);
        }

        $transactionOrder->update(['delivery_status' => $request->delivery_status]);

        return back()->with('success', 'Status pengiriman diperbarui.');
    }

    public function income()
    {
        $store = $this->store();
        $paid = $this->paidOrders($store)->get();

        $income = (int) $paid->sum(fn ($o) => $o->product->price);
        $months = self::MONTHS;
        $monthlyData = $this->monthlyIncome($paid);
        $orders = $paid->sortByDesc(fn ($o) => $o->transaction_order->created_at);

        return view('seller.pages.income', compact('store', 'income', 'months', 'monthlyData', 'orders'));
    }

    public function withdraw()
    {
        $store = $this->store();
        $income = (int) $this->paidOrders($store)->get()->sum(fn ($o) => $o->product->price);

        return view('seller.pages.withdraw', compact('store', 'income'));
    }

    public function profile()
    {
        $store = $this->store();

        return view('seller.pages.store-profile', compact('store'));
    }

    public function profileUpdate(Request $request)
    {
        $store = $this->store();

        $data = $request->validate([
            'name'       => ['required', 'string', 'max:100'],
            'address'    => ['nullable', 'string', 'max:255'],
            'store_logo' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('store_logo')) {
            $data['store_logo'] = $request->file('store_logo')->store('store-logos', 'public');
        } else {
            unset($data['store_logo']);
        }

        $store->update($data);

        return back()->with('success', 'Profil lapak diperbarui.');
    }
}