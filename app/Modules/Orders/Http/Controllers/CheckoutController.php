<?php

namespace App\Modules\Orders\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AdminFee;
use App\Models\Cart;
use App\Models\Favorite;
use App\Models\Product;
use App\Models\UserAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $products = session('checkouted_product', []);
        $biaya_admin = AdminFee::first();
        $users = Auth::user();
        $addresses = UserAddress::where('user_id', $users->id)->get();
        $product = Product::whereIn('id', $products)->get();
        $countFavorite = Favorite::where('user_id', auth()->id())->count();
        $carts = cart::where('user_id', auth()->id())
            ->whereNotNull('product_id')
            ->orderBy('created_at')
            ->get();
        $countcart = cart::where('user_id', auth()->id())->count();

        return view(
            'user.pages.checkout',
            compact(
                'users',
                'addresses',
                'product',
                'countFavorite',
                'carts',
                'countcart',
                'biaya_admin'
            )
        );
    }

    public function processCheckout(Request $request)
    {
        session(['checkouted_product' => $request->product_id]);

        return redirect()->route('user.checkout');
    }
}
