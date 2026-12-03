<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasAnyRole(['admin', 'Super Admin'])) {
            return redirect()->route('admin.index');
        }

        if ($user->hasAnyRole(['toko', 'seller', 'tenant'])) {
            return redirect()->route('store.dashboard');
        }

        return redirect()->route('home');
    }
}
