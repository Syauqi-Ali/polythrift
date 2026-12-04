<?php

namespace App\Modules\Admin\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Cart;
use App\Models\Favorite;

class AdminUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, User $user)
    {
        $users = User::query()
            ->with('roles')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->trim();

                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('username', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%')
                        ->orWhereHas('roles', function ($query) use ($search) {
                            $query->where('name', 'like', '%'.$search.'%');
                        });
                });
            })
            ->when($request->filled('role'), function ($query) use ($request) {
                if (in_array($request->input('role'), ['admin', 'user'], true)) {
                    $query->whereHas('roles', function ($roleQuery) use ($request) {
                        $roleQuery->where('name', $request->input('role'));
                    });
                }
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pages.user', compact('users'));
    }

    /**
     * update user
     *
     * @param UpdateUserRequest $request [explicite description]
     * @param string $id [explicite description]
     *
     * @return RedirectResponse
     */
    public function update(UpdateUserRequest $request, string $id): RedirectResponse
    {
        $user = User::findOrFail($id);
        $avatarPath = auth()->user()->avatar;
        if ($request->hasFile('avatar')) {
            if ($user->avatar) Storage::disk('public')->delete($user->avatar);
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $avatarPath;
        }
        $user->update([
            'username' => $request->username,
            'name' => $request->name,
            'phone' => $request->phone,
            'avatar' => $avatarPath,
            'pbirth' => $request->pbirth,
            'dbirth' => $request->dbirth,
        ]);

        return redirect()->back()->with("success", "Berhasil Memperbarui Profil");
    }

    /**
     * Method Hapus
     *
     * @param User $user [explicite description]
     *
     * @return RedirectResponse
     */
    public function destroy(Request $request, User $user)
    {
        if ($user->nic_photo && Storage::disk('public')->exists($user->nic_photo)) {
            Storage::disk('public')->delete($user->nic_photo);
        }

        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->delete();

        return redirect()
            ->route('admin.user.index')
            ->with('success', 'Pengguna berhasil dihapus');
    }
}
