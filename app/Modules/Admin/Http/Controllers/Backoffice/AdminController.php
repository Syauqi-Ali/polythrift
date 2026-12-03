<?php

namespace App\Modules\Admin\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Enums\WithdrawalStatusEnum;
use App\Models\AdminFee;
use App\Models\Product;
use App\Models\TransactionOrder;
use App\Models\User;
use App\Models\UserStore;
use App\Models\Withdrawal;
use Auth;
use Illuminate\Support\Carbon;

class AdminController extends Controller
{
    private TransactionOrder $_transactions;
    private Withdrawal $_withdrawal;

    public function __construct(TransactionOrder $transactions, Withdrawal $withdrawal)
    {
        $this->_transactions = $transactions;
        $this->_withdrawal = $withdrawal;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $countproduct = Product::where('status', 'active')->count();
        $countseller = UserStore::count();
        $countuser = User::count();

        $biaya = AdminFee::all();
        $biayaAdmin = $biaya->first()?->biaya_admin ?? 0;

        $user = Auth::user();
        $currentDate = Carbon::now();

        $transactions = $this->_transactions
            ->with(['user', 'order.product.userstore'])
            ->latest()
            ->paginate(12);

        $paidQuery = TransactionOrder::query()->where('status', 'PAID');

        $transactionTotal = (clone $paidQuery)->sum('total');
        $transactionCount = (clone $paidQuery)->count();

        $completedPaidQuery = (clone $paidQuery)
            ->where('delivery_status', 'selesai');

        $netIncome = (clone $completedPaidQuery)->sum('biaya_admin');

        $withdrawalTotal = $this->_withdrawal
            ->where('status', WithdrawalStatusEnum::COMPLETED)
            ->where('user_id', $user->id)
            ->sum('amount');

        $accountBalance = $netIncome - $withdrawalTotal;

        $lastOfMonth = $currentDate->copy()->endOfMonth();
        $yearSales = (clone $completedPaidQuery)
            ->whereBetween('created_at', [
                $currentDate->copy()->startOfYear(),
                $currentDate->copy()->endOfYear(),
            ])
            ->get(['created_at', 'total', 'biaya_admin']);

        $monthlySales = $yearSales
            ->groupBy(fn ($transaction) => (int) $transaction->created_at->format('n'))
            ->map(fn ($sales) => [
                'total' => $sales->sum('total'),
                'biaya' => $sales->sum('biaya_admin'),
            ]);

        $rawDailySales = $yearSales
            ->filter(fn ($transaction) => $transaction->created_at->month === $currentDate->month)
            ->groupBy(fn ($transaction) => $transaction->created_at->toDateString())
            ->map(fn ($sales) => [
                'total' => $sales->sum('total'),
                'biaya' => $sales->sum('biaya_admin'),
            ]);

        $dailySales = collect(range(1, (int) $lastOfMonth->format('d')))
            ->map(function ($day) use ($rawDailySales, $currentDate) {
                $date = $currentDate->format('Y-m-')
                    . str_pad($day, 2, '0', STR_PAD_LEFT);

                return (float) ($rawDailySales->get($date)['biaya'] ?? 0);
            });

        $dailyLabels = collect(range(1, (int) $lastOfMonth->format('d')))
            ->map(fn ($day) => $currentDate->format('Y-m-').str_pad($day, 2, '0', STR_PAD_LEFT));

        $dailyGrossSales = collect(range(1, (int) $lastOfMonth->format('d')))
            ->map(function ($day) use ($rawDailySales, $currentDate) {
                $date = $currentDate->format('Y-m-')
                    . str_pad($day, 2, '0', STR_PAD_LEFT);

                return (float) ($rawDailySales->get($date)['total'] ?? 0);
            });

        $months = collect(range(1, 12))->map(function ($month) use ($currentDate) {
            return $currentDate->format('Y-')
                . str_pad($month, 2, '0', STR_PAD_LEFT);
        });

        $monthlyNetIncome = collect(range(1, 12))->map(function ($month) use ($monthlySales) {
            return (float) ($monthlySales->get($month)['biaya'] ?? 0);
        });

        $monthlyGrossSales = collect(range(1, 12))->map(function ($month) use ($monthlySales) {
            return (float) ($monthlySales->get($month)['total'] ?? 0);
        });

        return view('admin.pages.index', compact(
            'countproduct',
            'countseller',
            'countuser',
            'months',
            'transactions',
            'transactionTotal',
            'transactionCount',
            'dailyLabels',
            'netIncome',
            'monthlyNetIncome',
            'dailySales',
            'dailyGrossSales',
            'monthlyGrossSales',
            'accountBalance',
            'biayaAdmin',
            'biaya'
        ));
    }
}
