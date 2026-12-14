<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function index()
    {
        return view('user.wishlist');
    }

    /**
     * Add product to favorites/wishlist.
     */
    public function storesproduct(Request $request, Product $product)
    {
        $user = Auth::user();

        $existing = Favorite::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->first();

        if ($existing) {
            $existing->delete();
            return response()->json([
                'success' => 'Produk dihapus dari favorit.',
                'type' => 'wishlist',
                'data' => ['is_favorited' => false],
            ]);
        }

        Favorite::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);

        return response()->json([
            'success' => 'Produk ditambahkan ke favorit.',
            'type' => 'wishlist',
            'data' => ['is_favorited' => true],
        ]);
    }
}
