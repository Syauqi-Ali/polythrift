<?php

namespace App\Modules\Admin\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminProductController extends Controller {
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) {
        $products = Product::query()
            ->with(['userstore', 'brand', 'categories'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->trim();

                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', '%'.$search.'%')
                        ->orWhere('size', 'like', '%'.$search.'%')
                        ->orWhere('color', 'like', '%'.$search.'%')
                        ->orWhereHas('userstore', function ($storeQuery) use ($search) {
                            $storeQuery->where('name', 'like', '%'.$search.'%');
                        })
                        ->orWhereHas('brand', function ($brandQuery) use ($search) {
                            $brandQuery->where('title', 'like', '%'.$search.'%');
                        })
                        ->orWhereHas('categories', function ($categoryQuery) use ($search) {
                            $categoryQuery->where('title', 'like', '%'.$search.'%');
                        });
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                if (in_array($request->input('status'), ['active', 'inactive', 'sold'], true)) {
                    $query->where('status', $request->input('status'));
                }
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pages.produk', compact('products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id) {
        $request->validate([
            'status' => 'required|in:active,inactive,sold',
        ], [
            'status.required' => 'Kolom STATUS wajib diisi.',
        ]);

        $product = Product::find($id);

        if ($product) {
            $product->status = $request->status;
            $product->save();
            return redirect()->back()->with('success', 'Status produk berhasil diperbarui.');
        } else {
            return redirect()->route('admin.produk.index')->with('error', 'Produk tidak ditemukan');
        }
    }
}