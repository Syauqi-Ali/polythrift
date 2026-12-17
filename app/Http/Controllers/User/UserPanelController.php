<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\TransactionOrder;
use App\Models\Ulasan;
use App\Models\UserAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserPanelController extends Controller
{
    public function profile()
    {
        return view('user.pages.profil');
    }

    public function profileUpdate(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'username' => ['nullable', 'string', 'max:50', 'unique:users,username,' . $user->id],
            'name'     => ['required', 'string', 'max:100'],
            'phone'    => ['nullable', 'string', 'max:20'],
            'pbirth'   => ['nullable', 'string', 'max:100'],
            'dbirth'   => ['nullable', 'date'],
            'avatar'   => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        } else {
            unset($data['avatar']);
        }

        $user->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function location()
    {
        $addresses = UserAddress::where('user_id', Auth::id())->get();

        return view('user.pages.location', compact('addresses'));
    }

    public function order(Request $request)
    {
        $orders = Order::with(['product.brand', 'transaction_order'])
            ->whereHas('product')
            ->whereHas('transaction_order', function ($q) use ($request) {
                $q->where('user_id', Auth::id());
                if ($request->filled('delivery_status')) {
                    $q->where('delivery_status', $request->delivery_status);
                }
            })
            ->latest()
            ->get();

        if ($request->ajax()) {
            return response()->json([
                'orderHTML' => view('user.pages.filter', compact('orders'))->render(),
            ]);
        }

        return view('user.pages.order', compact('orders'));
    }

    public function orderUpdate(Request $request, TransactionOrder $transactionOrder)
    {
        abort_unless($transactionOrder->user_id === Auth::id(), 403);
        $request->validate(['status' => ['required', 'in:selesai']]);

        if ($transactionOrder->delivery_status !== 'diterima') {
            return back()->withErrors(['error' => 'Pesanan belum berstatus diterima.']);
        }

        $transactionOrder->update(['delivery_status' => 'selesai']);

        return back()->with('success', 'Pesanan ditandai selesai.');
    }

    public function history()
    {
        $orders = Order::with('product')
            ->whereHas('product')
            ->whereHas('transaction_order', fn ($q) => $q
                ->where('user_id', Auth::id())
                ->where('delivery_status', 'selesai'))
            ->latest()
            ->get();

        $reviews = Ulasan::with('product')->where('user_id', Auth::id())->get();

        return view('user.pages.history', compact('orders', 'reviews'));
    }

    public function ulasan(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'star'       => ['required', 'integer', 'between:1,5'],
            'comment'    => ['required', 'string', 'max:1000'],
        ]);

        if (Ulasan::where('user_id', Auth::id())->where('product_id', $data['product_id'])->exists()) {
            return back()->withErrors(['error' => 'Kamu sudah memberi ulasan untuk produk ini.']);
        }

        Ulasan::create($data + ['user_id' => Auth::id()]);

        return back()->with('success', 'Ulasan terkirim.');
    }

    public function passwordIndex()
    {
        return view('user.pages.update-password');
    }

    public function passwordUpdate(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'min:8', 'confirmed'],
        ]);

        Auth::user()->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Kata sandi berhasil diganti.');
    }
}