<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Brand::all()->toResourceCollection();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'logo' => ['sometimes', 'nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $data = $request->only('title', 'logo');
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('brand-logo', 'public');
        }

        $brand = Brand::create($data);

        return $brand->toResource();
    }

    /**
     * Display the specified resource.
     */
    public function show(Brand $brand)
    {
        return $brand->toResource();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Brand $brand)
    {
        $request->validate([
            'logo' => ['sometimes', 'nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $data = $request->only('title');
        $oldLogo = $brand->logo;
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('brand-logo', 'public');
        }

        $brand->update($data);
        if (isset($data['logo']) && $oldLogo) {
            Storage::disk('public')->delete($oldLogo);
        }

        return $brand->toResource();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Brand $brand)
    {
        if ($brand->logo) {
            Storage::disk('public')->delete($brand->logo);
        }

        $brand->delete();

        return response()->noContent();
    }
}
