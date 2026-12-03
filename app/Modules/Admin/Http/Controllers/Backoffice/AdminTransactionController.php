<?php

namespace App\Modules\Admin\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\TransactionOrder;
use Illuminate\Http\Request;

class AdminTransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $transactions = TransactionOrder::query()
            ->with(['user', 'order.product.userstore'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->trim();

                $query->where(function ($query) use ($search) {
                    $query->where('reference_id', 'like', '%'.$search.'%')
                        ->orWhere('transaction_id', 'like', '%'.$search.'%')
                        ->orWhere('payment_method', 'like', '%'.$search.'%')
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', '%'.$search.'%')
                                ->orWhere('email', 'like', '%'.$search.'%');
                        });
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                if (in_array($request->input('status'), ['UNPAID', 'PAID', 'REFUND', 'EXPIRED', 'FAILED'], true)) {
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

        return view('admin.pages.transaction', compact('transactions'));
    }
}
