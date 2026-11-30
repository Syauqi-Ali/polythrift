<?php

namespace App\Modules\Admin\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Enums\WithdrawalStatusEnum;
use App\Models\Order;
use App\Models\TransactionOrder;
use App\Models\Withdrawal;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AdminIncomeController extends Controller {
    private TransactionOrder $_transactions;
    private Withdrawal $_withdrawal;

    public function __construct(TransactionOrder $transactions, Withdrawal $withdrawal) {
        $this->_transactions = $transactions;
        $this->_withdrawal = $withdrawal;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $currentDate = now();

        $filteredQuery = $this->_transactions
            ->query()
            ->with(['user', 'userstore'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->trim();

                $query->where(function ($query) use ($search) {
                    $query->where('transaction_id', 'like', '%'.$search.'%')
                        ->orWhere('reference_id', 'like', '%'.$search.'%')
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', '%'.$search.'%')
                                ->orWhere('email', 'like', '%'.$search.'%');
                        })
                        ->orWhereHas('userstore', function ($storeQuery) use ($search) {
                            $storeQuery->where('name', 'like', '%'.$search.'%');
                        });
                });
            })
            ->when($request->filled('dateBefore'), function ($query) use ($request) {
                $query->whereDate('created_at', '>=', $request->input('dateBefore'));
            })
            ->when($request->filled('dateAfter'), function ($query) use ($request) {
                $query->whereDate('created_at', '<=', $request->input('dateAfter'));
            })
            ->latest();

        $transactions = (clone $filteredQuery)->paginate(12)->withQueryString();

        $paidQuery = $this->_transactions->query()->where('status', 'PAID');
        $transactionTotal = (clone $paidQuery)->sum('total');

        $completedPaidQuery = (clone $paidQuery)
            ->where('delivery_status', 'selesai');

        $netIncome = (clone $completedPaidQuery)->sum('biaya_admin');

        $withdrawalTotal = $this->_withdrawal
            ->where('status', WithdrawalStatusEnum::COMPLETED)
            ->where('user_id', $user->id)
            ->sum('amount');

        $accountBalance = $netIncome - $withdrawalTotal;

        $lastOfMonth = $currentDate->copy()->endOfMonth();

        $rawDailySales = (clone $completedPaidQuery)
            ->selectRaw('DATE(created_at) as date, SUM(total) as total, SUM(biaya_admin) as biaya')
            ->whereYear('created_at', $currentDate->year)
            ->whereMonth('created_at', $currentDate->month)
            ->groupByRaw('DATE(created_at)')
            ->get()
            ->keyBy('date');

        $dailySales = collect(range(1, (int) $lastOfMonth->format('d')))
            ->map(function ($day) use ($rawDailySales, $currentDate) {
                $date = $currentDate->format('Y-m-').str_pad($day, 2, '0', STR_PAD_LEFT);
                return (float) ($rawDailySales->get($date)?->biaya ?? 0);
            });

        $dailyGrossSales = collect(range(1, (int) $lastOfMonth->format('d')))
            ->map(function ($day) use ($rawDailySales, $currentDate) {
                $date = $currentDate->format('Y-m-').str_pad($day, 2, '0', STR_PAD_LEFT);
                return (float) ($rawDailySales->get($date)?->total ?? 0);
            });

        $months = collect(range(1, 12))->map(function ($month) use ($currentDate) {
            return $currentDate->format('Y-').str_pad($month, 2, '0', STR_PAD_LEFT);
        });

        $monthlySales = (clone $completedPaidQuery)
            ->selectRaw('MONTH(created_at) as month, SUM(total) as total, SUM(biaya_admin) as biaya')
            ->whereYear('created_at', $currentDate->year)
            ->groupByRaw('MONTH(created_at)')
            ->get()
            ->keyBy(fn ($row) => (int) $row->month);

        $monthlyNetIncome = collect(range(1, 12))->map(function ($month) use ($monthlySales) {
            return (float) ($monthlySales->get($month)?->biaya ?? 0);
        });

        $monthlyGrossSales = collect(range(1, 12))->map(function ($month) use ($monthlySales) {
            return (float) ($monthlySales->get($month)?->total ?? 0);
        });

        return view('admin.pages.income', compact(
            'transactions',
            'transactionTotal',
            'netIncome',
            'monthlyNetIncome',
            'dailySales',
            'dailyGrossSales',
            'months',
            'monthlyGrossSales',
            'accountBalance'
        ));
    }
}
