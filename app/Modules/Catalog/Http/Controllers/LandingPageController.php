<?php

namespace App\Modules\Catalog\Http\Controllers;

use App\Models\AboutUs;
use App\Models\Cart;
use App\Models\Favorite;
use Illuminate\Http\Request;

use App\Models\Brand;
use App\Models\Event;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Support\Str;

class LandingPageController
{
    public function index() {
        $brands = Brand::all();
        $events = Event::all();
        $product = Product::where('status', 'active')->get();
        $productCategories = ProductCategory::all();

        return view('landing.pages.index', compact(
            'events',
            'brands',
            'product',
            'productCategories',
        ));
    }

    public function brand() {
        $brands = Brand::all();
        $countFavorite = Favorite::where('user_id', auth()->id())->count();
        $countcart = Cart::where('user_id', auth()->id())->count();
        $carts = Cart::where('user_id', auth()->id())
            ->whereNotNull('product_id')
            ->orderBy('created_at')
            ->get();
        $productCategories = ProductCategory::all();

        return view('landing.pages.brand', compact('brands', 'countFavorite', 'carts', 'countcart', 'productCategories'));
    }


    public function aboutUs() {
        $aboutUs = AboutUs::all();
        $productCategories = ProductCategory::all();

        return view('landing.pages.about', compact('aboutUs', 'productCategories'));
    }


    // public function store() {
    //     $store = UserStore::all();
    //     return view('Landing.toko', compact('store'));
    // }

    // public function wishlist(Request $request) {
    //     $categories = ProductCategory::all();
    //     $brands = Brand::all();
    //     $product = Product::all();
    //     $favorite = Favorite::all();
    //     $countFavorite = Favorite::where('user_id', auth()->id())->count();
    //     $product_favorite = Favorite::whereNotNull('product_id')->where('user_id', auth()->id());

    //     if ($request->ajax()) {
    //         if (isset($request->filter)) {
    //             if ($request->filter == 'newest') {
    //                 $product_favorite = $product_favorite->orderByDesc('created_at');
    //             } elseif ($request->filter == 'oldest') {
    //                 $product_favorite = $product_favorite->orderBy('created_at');
    //             }
    //         }
    //         $product_favorite = $product_favorite->paginate(24);
    //         if ($product_favorite->currentPage() > $product_favorite->lastPage()) {
    //             return response()->json(['lastPage' => true]);
    //         }

    //         // dd($product_favorite);
    //         return view('Landing.components.wishlist-product', compact('product_favorite'))->render();
    //     }

    //     $countcart = cart::where('user_id', auth()->id())->count();
    //     $carts = cart::where('user_id', auth()->id())
    //         ->whereNotNull('product_id')
    //         ->orderBy('created_at')
    //         ->get();

    //     $product_favorite = $product_favorite->get();

    //     return view('user.wishlist', compact('categories', 'brands', 'product', 'favorite', 'countFavorite', 'product_favorite', 'countcart', 'carts'));
    // }

    // public function cart() {
    //     $cart = cart::all();
    //     $product_category_pivots = ProductCategoryPivot::all();

    //     return view('user.keranjang', compact('cart', 'product_category_pivots'));
    // }

    public function productRegular(Request $request) {
        $products = Product::with(["userStore"])->where('status', 'active');
        $colors = $products->pluck('color')->map('strtolower')->unique();
        $sizes = $products->pluck('size')->map('strtolower')->unique();

        if ($request->ajax()) {
            if (isset($request->search)) {
                $products = $products->where('title', 'like', "%$request->search%");
            }
            if (isset($request->categories)) {
                $products = $products->whereHas('categories', function ($q) use ($request) {
                    $q->whereIn('slug', explode(',', $request->categories));
                });
            }
            if (isset($request->brands)) {
                $products = $products->whereHas('brand', function ($q) use ($request) {
                    $q->whereIn('slug', explode(',', $request->brands));
                });
            }
            if (isset($request->colors)) {
                $products = $products->whereIn('color', explode(',', $request->colors));
            }
            if (isset($request->sizes)) {
                $products = $products->whereIn('size', explode(',', $request->sizes));
            }
            if (isset($request->price)) {
                $products = $products->where('price', '>=', explode('-', $request->price)[0])->where('price', '<=', explode('-', $request->price)[1]);
            }
            if (isset($request->sortBy)) {
                if ($request->sortBy == 'asc') {
                    $products = $products->sortBy('created_at');
                } elseif ($request->sortBy == 'desc') {
                    $products = $products->sortByDesc('created_at');
                }
            }
            $products = $products->paginate(24);
            if ($products->currentPage() > $products->lastPage()) {
                return response()->json(['lastPage' => true]);
            }
            return view('landing.pages.components.product-regular', compact('products'))->render();
        }

        $products = $products->paginate(24);
        $brands = Brand::all();
        $categories = ProductCategory::all();
        $productCategories = $categories;

        return view('landing.pages.produk-regular', compact('products', 'brands', 'categories', 'colors', 'sizes', 'productCategories'));
    }

    public function productSearch(Request $request) {
        $allRequest = $request->all();
        $search = $request->search;
        if (Str::startsWith(strtolower($search), ['/product', '/products', '/produk'])) {
            $search = Str::replaceMatches('(^[^\s]+)', '', $search);
            $allRequest['type'] = 'reguler';
            $commandSearch = true;
        }
        $products = Product::with('userStore')->where('status', 'active')->where('title', 'like', "%$search%");
        $colors = $products->pluck('color')->map('strtolower')->unique();
        $sizes = $products->pluck('size')->map('strtolower')->unique();
        $maxPrice = $products->pluck('price')->max() ?? 1000;

        if ($request->ajax()) {
            $productResults = null;

            if (isset($allRequest['type'])) {
                $types = explode(',', $allRequest['type']);
                if (in_array('reguler', $types)) {
                    $productResults = $products;
                }
            } else {
                $productResults = $products;
            }

            if ($productResults) {
                if (isset($request->categories)) {
                    $productResults = $productResults->whereHas('categories', function ($q) use ($request) {
                        $q->whereIn('slug', explode(',', $request->categories));
                    });
                }
                if (isset($request->brands)) {
                    $productResults = $productResults->whereHas('brand', function ($q) use ($request) {
                        $q->whereIn('slug', explode(',', $request->brands));
                    });
                }
                if (isset($request->colors)) {
                    $productResults = $productResults->whereIn('color', explode(',', $request->colors));
                }
                if (isset($request->sizes)) {
                    $productResults = $productResults->whereIn('size', explode(',', $request->sizes));
                }
                if (isset($request->price)) {
                    $priceRange = explode('-', $request->price);
                    $productResults = $productResults->whereBetween('price', [$priceRange[0], $priceRange[1]]);
                }
                if (isset($request->sortBy)) {
                    $sortBy = $request->sortBy == 'asc' ? 'asc' : 'desc';
                    $productResults = $productResults->orderBy('created_at', $sortBy);
                }
                $productResults = $productResults->paginate(24);
            }

            if (($productResults && $productResults->currentPage() > $productResults->lastPage())) {
                return response()->json(['lastPage' => true]);
            }

            $products = $productResults ?? [];

            return view('landing.pages.components.products', compact('products'))->render();
        }

        $products = $products->paginate(24) ?? [];

        if (isset($allRequest['type'])) {
            $types = explode(',', $allRequest['type']);
        }
        $brands = Brand::all();
        $categories = ProductCategory::all();
        $productCategories = $categories;

        return view('landing.pages.allProduct', compact('products', 'brands', 'categories', 'colors', 'sizes', 'maxPrice', 'search', 'productCategories'));
    }
}
