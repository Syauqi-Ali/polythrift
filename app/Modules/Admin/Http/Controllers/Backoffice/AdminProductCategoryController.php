<?php

namespace App\Modules\Admin\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreProductCategoryRequest;
use App\Http\Requests\UpdateProductCategoryRequest;

class AdminProductCategoryController extends Controller {
    private ProductCategory $productCategories;
    public function __construct() {
        $this->productCategories = new ProductCategory();
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) {
        $category = ProductCategory::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->trim();
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', '%'.$search.'%')
                        ->orWhere('type', 'like', '%'.$search.'%');
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pages.productcategory', compact('category'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductCategoryRequest $request) {
        $data = $request->validated();
        $data['icon'] = $request->file('icon')->store('category-icon', 'public');
        $this->productCategories->create($data);

        return redirect()->back()->with('success', 'Kategori berhasil ditambahkan');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductCategoryRequest $request, ProductCategory $productCategory) {
        // dd($request->all());
        $data = collect($request->validated());

        if ($request->hasFile('icon')) {
            $oldIcon = $productCategory->getAttribute('icon');
            $newIcon = $request->file('icon')->store('category-icon', 'public');

            $data->put('icon', $newIcon);
            $productCategory->update($data->toArray());

            if ($oldIcon && $oldIcon !== $newIcon && Storage::disk('public')->exists($oldIcon)) {
                Storage::disk('public')->delete($oldIcon);
            }

            return redirect()->back()->with('success', 'Kategori berhasil di ubah');
        }

        $productCategory->update($data->toArray());

        return redirect()->back()->with('success', 'Kategori berhasil di ubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, ProductCategory $productCategory) {
        $productCategory->delete();
        
        if (Storage::disk('public')->exists($productCategory->getAttribute('icon'))) {
            Storage::disk('public')->delete($productCategory->getAttribute('icon'));
        }

        return redirect()->back()->with('success', 'Kategori berhasil di hapus');
    }
}