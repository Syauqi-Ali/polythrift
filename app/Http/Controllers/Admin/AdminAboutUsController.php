<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAboutRequest;
use App\Http\Requests\UpdateAboutRequest;
use App\Models\AboutUs;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class AdminAboutUsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $aboutUs = AboutUs::first();

        return view('admin.pages.about', compact('aboutUs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAboutRequest $request, AboutUs $about)
    {

        $oldPhotoPath = $about->image;

        $dataToUpdate = [
            'title' => $request->input('title'),
            'description' => $request->input('description'),
        ];

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $path = $image->store('about', 'public');
            $dataToUpdate['image'] = $path;
        }

        $about->update($dataToUpdate);

        if ($about->wasChanged('image') && $oldPhotoPath) {
            Storage::disk('public')->delete($oldPhotoPath);
            $localFilePath = public_path('storage/' . $oldPhotoPath);
            if (File::exists($localFilePath)) {
                File::delete($localFilePath);
            }
        }

        return redirect()->route('admin.about.index')->with('success', 'About Us berhasil di ubah');
    }
}
