<?php

namespace App\Modules\Payments\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AdminFee;
use App\Models\Cart;
use App\Models\Favorite;
use App\Models\Order;
use App\Models\Product;
use App\Models\TransactionOrder;
use App\Models\UserAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'addressOption' => ['required', 'integer'],
            ]);

            $productIds = session('checkouted_product', []);
            $products = Product::whereIn('id', $productIds)->get();
            $address = UserAddress::where('user_id', auth()->id())->findOrFail($validated['addressOption']);
            $user = auth()->user();

            if ($products->isEmpty()) {
                throw ValidationException::withMessages(['error' => 'Tidak ada produk untuk dibayar.']);
            }
            if (! $user->phone) {
                throw ValidationException::withMessages(['error' => 'Data diri anda belum lengkap.']);
            }

            $adminFee = (int) (AdminFee::first()?->biaya_admin ?? 0);
            $productTotal = (int) $products->sum('price');
            $amount = $productTotal + $adminFee;
            $orderId = 'PX-'.now()->format('YmdHis').'-'.Str::upper(Str::random(6));
            $items = $products->map(fn ($item) => [
                'id' => (string) $item->id,
                'price' => (int) $item->price,
                'quantity' => 1,
                'name' => Str::limit($item->title, 50, ''),
            ])->all();
            if ($adminFee > 0) {
                $items[] = ['id' => 'admin-fee', 'price' => $adminFee, 'quantity' => 1, 'name' => 'Biaya admin'];
            }

            $midtrans = new MidtransController;
            $payment = $midtrans->createTransaction(
                $orderId,
                $amount,
                ['name' => $user->name, 'email' => $user->email, 'phone' => $user->phone],
                $items,
                route('user.transaction.show', $orderId),
            );

            $transactions = TransactionOrder::create([
                'user_id' => $user->id,
                'user_address_id' => $address->id,
                'transaction_id' => $orderId,
                'reference_id' => $orderId,
                'total' => $amount,
                'expired_at' => now()->addDays(1),
                'paid_at' => null,
                'delivery_status' => 'selesaikan pesanan',
                'status' => 'UNPAID',
                'total_harga' => $productTotal,
                'biaya_transaction' => 0,
                'biaya_admin' => $adminFee,
                'payment_method' => 'Midtrans Snap',
                'payment_url' => $payment['redirect_url'],
            ]);

            $products->each(fn ($item) => Order::create([
                'product_id' => $item->id,
                'transaction_order_id' => $transactions->id,
            ]));

            cart::whereIn('product_id', $productIds)->delete();
            session()->forget('checkouted_product');

            return redirect()->away($payment['redirect_url']);
        } catch (ValidationException $exception) {
            return back()->withErrors($exception->errors())->withInput();
        } catch (\Throwable $th) {
            Log::error($th->getMessage(), $th->getTrace());

            return back()->withErrors(['error' => 'Pembayaran tidak dapat dibuat. Silakan coba lagi.']);
        }
    }

    public function show(string $reference)
    {
        $transaction_order = TransactionOrder::where('reference_id', $reference)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $detail = (new MidtransController)->transactionStatus($transaction_order->transaction_id);
        $biaya_admin = AdminFee::first();
        $order = Order::where('transaction_order_id', $transaction_order->id)->get();
        $countFavorite = Favorite::where('user_id', auth()->id())->count();
        $carts = cart::where('user_id', auth()->id())
            ->whereNotNull('product_id')
            ->orderBy('created_at')
            ->get();
        $countcart = cart::where('user_id', auth()->id())->count();

        return view('user.pages.transactiondetail', compact(
            'detail',
            'order',
            'countFavorite',
            'countcart',
            'carts',
            'transaction_order',
            'biaya_admin',
        ));
    }
}
