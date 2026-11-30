<?php

namespace App\Modules\Admin\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserStore;

class AdminStoreController extends Controller {
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) {
        $stores = UserStore::query()
            ->with('user')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->trim();

                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('address', 'like', '%'.$search.'%')
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', '%'.$search.'%')
                                ->orWhere('phone', 'like', '%'.$search.'%');
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pages.store', compact('stores'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id) {
        $validated = $request->validate([
            'status' => ['required', 'in:0,1'],
        ]);

        $store = UserStore::findOrFail($id);
        $store->user()->update([
            'banned' => (bool) $validated['status'],
        ]);

        return redirect()
            ->back()
            ->with('success', 'Status toko berhasil diperbarui.');
    }
}