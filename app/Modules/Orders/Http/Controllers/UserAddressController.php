<?php

namespace App\Modules\Orders\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\UserAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserAddressController extends Controller
{
    public function store(Request $request, $user)
    {
        $request->validate(['address' => 'required']);
        UserAddress::create([
            'user_id' => Auth::id(),
            'address' => $request->address,
            'status' => false
        ]);
        return back();
    }

    public function edit(Request $request, $user, $address)
    {
        $addr = UserAddress::findOrFail($address);
        $addr->update(['address' => $request->address_update]);
        return back();
    }

    public function destroy($address)
    {
        UserAddress::findOrFail($address)->delete();
        return back();
    }

    public function main(Request $request, $user, $address)
    {
        UserAddress::where('user_id', Auth::id())->update(['status' => false]);
        UserAddress::where('id', $address)->update(['status' => true]);
        return back();
    }
}
