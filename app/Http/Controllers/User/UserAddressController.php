<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\UserAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserAddressController extends Controller
{
    /**
     * Store a newly created address in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'address' => 'required|string|max:500',
        ]);

        $user = Auth::user();

        // If this is the first address or user wants it as main, set as default
        $isFirstAddress = $user->addresses()->count() === 0;
        $status = $isFirstAddress || $request->boolean('set_as_main');

        // If setting as main, unset other main addresses
        if ($status) {
            $user->addresses()->update(['status' => false]);
        }

        $address = $user->addresses()->create([
            'address' => $validated['address'],
            'status' => $status,
        ]);

        return redirect()
            ->route('user.checkout')
            ->with('success', 'Alamat berhasil ditambahkan.');
    }

    /**
     * Update the specified address in storage.
     */
    public function update(Request $request, $userId, UserAddress $address)
    {
        // Verify the address belongs to the user
        if ($address->user_id !== (int) $userId) {
            abort(403);
        }

        $validated = $request->validate([
            'address_update' => 'required|string|max:500',
        ]);

        $address->update([
            'address' => $validated['address_update'],
        ]);

        return redirect()
            ->route('user.checkout')
            ->with('success', 'Alamat berhasil diubah.');
    }

    /**
     * Set address as main/default.
     */
    public function main(UserAddress $address)
    {
        $user = Auth::user();

        if ($address->user_id !== $user->id) {
            abort(403);
        }

        $user->addresses()->update(['status' => false]);
        $address->update(['status' => true]);

        return redirect()
            ->route('user.checkout')
            ->with('success', 'Alamat utama berhasil diubah.');
    }

    /**
     * Soft delete the specified address.
     */
    public function destroy(UserAddress $address)
    {
        $user = Auth::user();

        if ($address->user_id !== $user->id) {
            abort(403);
        }

        $address->delete();

        return redirect()
            ->route('user.checkout')
            ->with('success', 'Alamat berhasil dihapus.');
    }
}