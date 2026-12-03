<?php

namespace App\Modules\Store\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\Cart;
use App\Models\Order;
use App\Models\ProductCategory;
use App\Models\UserStore;
use App\Models\Product;
use App\Models\Ulasan;
use Auth;


class StoreProfileController extends Controller
{
    /**
     * Showing index of Store Information
     */
    public function index(UserStore $store)
    {
        $productCategories = ProductCategory::all();
        $products = Product::query()
            ->where('store_id', $store->id)
            ->where('status', 'active')
            ->latest()
            ->get();
        $reviews = Ulasan::with(['product', 'user'])
            ->whereHas('product', function ($query) use ($store) {
                $query->where('store_id', $store->id);
            })
            ->latest()
            ->get();

        return view('store.index', compact('store', 'products', 'productCategories', 'reviews'));
    }

    public function productDetail(UserStore $store, string $slug)
    {
        $isProduct = Product::where('slug', $slug)->first();
        $similarProduct = $isProduct
            ? Product::whereHas('categories', function ($query) use ($isProduct) {
                $query->where('product_category_pivots.product_category_id', $isProduct->categories->first()->id);
            })
                ->where('brand_id', $isProduct->brand_id)
                ->where('id', '!=', $isProduct->id)
                ->where('status', 'active')
                ->limit(4)
                ->get()
            : collect();

        $Carts = Cart::where('user_id', auth()->id())
            ->whereNotNull('product_id')
            ->orderBy('created_at')
            ->get();
        $countCart = Cart::where('user_id', auth()->id())->count();
        $countFavorite = Favorite::where('user_id', auth()->id())->count();
        $user = Auth::user();
        $ulasan = Ulasan::where('product_id', $isProduct->id)->get();

        $countFavoriteProduct = Favorite::whereHas('product', function ($query) use ($isProduct) {
            $query->where('id', $isProduct->id);
        })->count();

        return view('user.pages.detailproduct', compact('store', 'isProduct', 'user', 'Carts', 'countCart', 'countFavorite', 'ulasan', 'countFavoriteProduct', 'similarProduct'));
    }


    public function showStore()
    {
        $stores = UserStore::all();
        $productCategories = ProductCategory::all();
        $storeOrders = [];
        foreach ($stores as $store) {
            $orders = Order::with(["product"])
                ->whereHas('product', function ($query) use ($store) {
                    $query->where('store_id', $store->id);
                })
                ->get();
            $storeOrders[$store->id] = $orders;
        }
        return view('user.pages.store', compact('stores', "storeOrders", "productCategories"));
    }
}