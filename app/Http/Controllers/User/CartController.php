<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
   public function index()
    {
    $carts = Cart::with(['product.userStore', 'product.brand', 'product.categories'])
        ->where('user_id', Auth::id())
        ->whereHas('product')
        ->latest()
        ->get();

    $cartStoreGroups = $carts->groupBy(fn ($c) => $c->product->store_id)
        ->map(fn ($items) => [
            'store' => $items->first()->product->userStore,
            'products' => $items,
        ]);

    $productCategories = ProductCategory::all();

    return view('user.pages.keranjang', compact('carts', 'cartStoreGroups', 'productCategories'));
    }

    /**
     * Add product to cart.
     */
    public function storecart(Request $request, Product $product)
    {
        $user = Auth::user();

        if ($product->status !== 'active') {
        return response()->json(['error' => 'Produk ini sudah tidak tersedia.']);
    }

        if (Cart::where('user_id', $user->id)->where('product_id', $product->id)->exists()) {
        return response()->json(['error' => 'Produk sudah ada di keranjang.']);
    }

        Cart::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);

        $count = Cart::where('user_id', $user->id)->count();

        return response()->json([
            'success' => 'Produk ditambahkan ke keranjang.',
            'type' => 'cart',
            'data' => ['cart_count' => Cart::where('user_id', $user->id)->count()],
        ]);
    }

    /**
     * Remove product from cart.
     */
    public function deletecart(Cart $cart)
    {
        $user = Auth::user();

        if ($cart->user_id !== $user->id) {
            return response()->json([
                'error' => 'Tidak memiliki akses ke keranjang ini.',
            ], 403);
        }

        $cart->delete();

        $count = Cart::where('user_id', $user->id)->count();

        return response()->json([
            'success' => 'Produk dihapus dari keranjang.',
            'type' => 'cart',
            'data' => ['cart_count' => $count],
        ]);
    }
}
