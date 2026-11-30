<?php

namespace App\Modules\Admin\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\AdminFee;
use App\Http\Requests\StoreAdminFeeRequest;
use App\Http\Requests\UpdateAdminFeeRequest;

class AdminFeeController extends Controller
{

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAdminFeeRequest $request, AdminFee $adminfee)
    {
        try {
            $dataToUpdate = [
                'biaya_admin' => $request->input('biaya_admin'),
            ];

            $adminfee->update($dataToUpdate);

            return redirect()->back()->with('success', 'biaya admin berhasil di ubah');
        } catch (\Throwable $th) {
            return redirect()->back()->withInput()->withErrors(['error' => $th->getMessage()]);
        }
    }
}
