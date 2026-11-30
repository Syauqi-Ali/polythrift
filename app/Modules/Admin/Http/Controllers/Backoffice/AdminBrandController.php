<?php

namespace App\Modules\Admin\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Http\Requests\StoreBrandRequest;
use App\Http\Requests\UpdateBrandRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminBrandController extends Controller {
    private Brand $brands;

    public function __construct() {
        $this->brands = new Brand();
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) {
        $brands = Brand::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->trim();
                $query->where('title', 'like', '%'.$search.'%');
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pages.brand', compact('brands'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBrandRequest $request) {
        $data = $request->validated();
        $data['logo'] = $request->file('logo')->store('brand-logo', 'public');

        Brand::create($data);

        return redirect()
            ->route('admin.brand.index')
            ->with('success', 'Brand berhasil ditambahkan');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBrandRequest $request, Brand $brand) {
        $data = $request->validated();
        $oldLogo = $brand->logo;

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('brand-logo', 'public');
        }

        $brand->update($data);

        if (isset($data['logo']) && $oldLogo) {
            Storage::disk('public')->delete($oldLogo);
        }

        return redirect()
            ->route('admin.brand.index')
            ->with('success', 'Brand berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Brand $brand) {
        if ($brand->logo) {
            Storage::disk('public')->delete($brand->logo);
        }

        $brand->delete();

        return redirect()
            ->route('admin.brand.index')
            ->with('success', 'Brand berhasil dihapus');
    }
}
