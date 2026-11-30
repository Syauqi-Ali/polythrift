<?php

namespace App\Modules\Admin\Http\Controllers\Backoffice;

use App\Enums\WithdrawalStatusEnum;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Withdrawal;
use App\Notifications\CustomMessageNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminWithdrawController extends Controller {
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) {
        $withdrawals = Withdrawal::query()
            ->with(['user', 'store', 'bank'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->trim();

                $query->where(function ($query) use ($search) {
                    $query->where('bank_number', 'like', '%'.$search.'%')
                        ->orWhere('transaction_id', 'like', '%'.$search.'%')
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', '%'.$search.'%')
                                ->orWhere('email', 'like', '%'.$search.'%');
                        })
                        ->orWhereHas('bank', function ($bankQuery) use ($search) {
                            $bankQuery->where('name', 'like', '%'.$search.'%');
                        });
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                if (in_array($request->input('status'), ['pending', 'processed', 'complete', 'failed'], true)) {
                    $query->where('status', $request->input('status'));
                }
            })
            ->when($request->filled('dateBefore'), function ($query) use ($request) {
                $query->whereDate('created_at', '>=', $request->input('dateBefore'));
            })
            ->when($request->filled('dateAfter'), function ($query) use ($request) {
                $query->whereDate('created_at', '<=', $request->input('dateAfter'));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pages.withdraw', compact('withdrawals'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Withdrawal $withdraw) {
        $request->validate([
            'status' => ['nullable', 'in:pending,processed,complete,failed'],
            'message' => ['required_if:status,failed', 'nullable', 'string', 'max:1000'],
            'image' => ['required_if:status,complete', 'nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        if ($request->filled('status') && $request->input('status') === 'processed') {
            $withdraw->update([
                'status' => WithdrawalStatusEnum::PROCESS->value,
            ]);
        } elseif ($request->hasFile('image')) {
            $withdraw->update([
                'status' => WithdrawalStatusEnum::COMPLETED->value,
                'reimbursement_proof' => $request->file('image')->store('withdraw-proof', 'public'),
            ]);
        } elseif ($request->filled('message')) {
            $withdraw->update([
                'status' => WithdrawalStatusEnum::FAILED->value,
                'reason' => $request->input('message'),
            ]);
        } elseif ($request->filled('status') && in_array($request->input('status'), ['failed', 'complete'], true)) {
            $withdraw->update([
                'status' => WithdrawalStatusEnum::from($request->input('status'))->value,
            ]);
        }

        return redirect()
            ->route('admin.withdraw.index')
            ->with('success', 'Status penarikan berhasil diperbarui.');
    }
}
