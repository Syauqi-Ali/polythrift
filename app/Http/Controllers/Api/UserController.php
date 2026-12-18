<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return User::all()->toResourceCollection();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'avatar' => ['sometimes', 'nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'nic_photo' => ['sometimes', 'nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $data = $request->only('name', 'username', 'email', 'phone', 'avatar', 'password', 'nic', 'nic_photo', 'banned');
        foreach (['avatar' => 'avatars', 'nic_photo' => 'nic-photos'] as $field => $directory) {
            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)->store($directory, 'public');
            }
        }

        $user = User::create($data);

        return $user->toResource();
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return $user->toResource();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'avatar' => ['sometimes', 'nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'nic_photo' => ['sometimes', 'nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $data = $request->only('name', 'username', 'email', 'phone', 'nic', 'banned');
        $oldImages = ['avatar' => $user->avatar, 'nic_photo' => $user->nic_photo];
        foreach (['avatar' => 'avatars', 'nic_photo' => 'nic-photos'] as $field => $directory) {
            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)->store($directory, 'public');
            }
        }

        $user->update($data);
        foreach ($oldImages as $field => $oldImage) {
            if (isset($data[$field]) && $oldImage) {
                Storage::disk('public')->delete($oldImage);
            }
        }

        return $user->toResource();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        foreach ([$user->avatar, $user->nic_photo] as $image) {
            if ($image) {
                Storage::disk('public')->delete($image);
            }
        }

        $user->delete();

        return response()->noContent();
    }
}
