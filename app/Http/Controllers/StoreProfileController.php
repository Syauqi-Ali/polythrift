<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Cart;
use App\Models\Order;
use App\Models\ProductCategory;
use App\Models\UserStore;
use App\Models\Product;
use App\Models\Ulasan;
use Auth;
use Carbon\Carbon;


class StoreProfileController extends Controller
{
    /**
     * Showing index of Store Information
     */
    public function index(UserStore $store)
    {
        $time = Carbon::now()->format('H:i');
        $isProduct = Product::query()
            ->where('store_id', $store->id)
            ->get();
        $reviews = Ulasan::whereHas('product', function ($query) use ($store) {
            $query->where('store_id', $store->id);
        })->get();
        $productCategories = ProductCategory::all();

        return view('store.index', compact('store', 'isProduct', 'time', 'reviews',
            'productCategories'));
    }

    public function productDetail(UserStore $store, string $slug)
    {
        $isProduct = Product::with(['gallery', 'brand', 'categories', 'userstore'])
        ->where('store_id', $store->id)
        ->where('slug', $slug)
        ->firstOrFail();

        $categoryId = $isProduct->categories->first()?->id;

        $similarProduct = Product::with('userstore')
        ->where('id', '!=', $isProduct->id)
        ->where('status', 'active')
        ->when($categoryId, fn ($q) => $q->whereHas('categories',
        fn ($c) => $c->where('product_category_pivots.product_category_id', $categoryId)))
        ->latest()
        ->limit(4)
        ->get();

        $Carts = Cart::where('user_id', Auth()->id())
        ->whereNotNull('product_id')
        ->orderBy('created_at')
        ->get();

        $countCart = Cart::where('user_id', Auth()->id())->count();
        $countFavorite = Favorite::where('user_id', Auth()->id())->count();
        $user = Auth::user();
        $ulasan = Ulasan::with('user')->where('product_id', $isProduct->id)->get();
        $countFavoriteProduct = Favorite::where('product_id', $isProduct->id)->count();
        $productCategories = ProductCategory::all();

        return view('user.pages.detailproduct', compact('store', 'isProduct', 'user', 'Carts', 'countCart','countFavorite', 'ulasan', 'countFavoriteProduct','similarProduct', 'productCategories'));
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