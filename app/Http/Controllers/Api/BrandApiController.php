<?php

namespace App\Http\Controllers\ApiControllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBrandRequest;
use App\Http\Requests\UpdateBrandRequest;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class BrandApiController extends Controller
{
    //
    public function index(Request $request)
    {
        $data = Brand::all();
        return response()->json($data);
    }
    public function store(StoreBrandRequest $request)
    {
        $data = $request->validated();
        $data['logo'] = $request->file('logo')->store('brand-logo', 'public');

        Brand::create($data);

        return response("Sukses menambah data");
    }
    public function update(UpdateBrandRequest $request, Brand $brand)
    {
        $data = $request->validated();
        $oldPhotoPath = $brand->logo;

        if ($request->hasFile('logo')) {
            $foto = $request->file('logo');
            $path = $foto->store('logo', 'public');
            $data['logo'] = $path;
        }

        $brand->update($data);

        if ($brand->wasChanged('logo') && $oldPhotoPath) {
            Storage::disk('public')->delete($oldPhotoPath);
            $localFilePath = public_path('storage/' . $oldPhotoPath);
            if (File::exists($localFilePath)) {
                File::delete($localFilePath);
            }
        }

        return response("Sukses mengupdate data");
    }
    public function destroy(Request $request, Brand $brand)
    {
        if (Storage::disk('public')->exists($brand->logo)) {
            Storage::disk('public')->delete($brand->logo);
        }

        $brand->delete();

        return response("Sukses menghapus data");
    }
}