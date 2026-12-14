<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\SavingGoal;
use App\Models\Transaction;
use App\Models\Wallet;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();

        $range = in_array($request->input('range'), ['day', 'week', 'month', 'year'], true)
            ? $request->input('range')
            : 'week';

        $wallets = Wallet::where('user_id', $userId)
            ->where('is_active', true)
            ->withBalanceSums()
            ->get();

        $totalBalance = $wallets->sum(fn ($wallet) => $wallet->current_balance);

        $recentTransactions = Transaction::where('user_id', $userId)
            ->with(['wallet', 'category', 'destinationWallet'])
            ->latest('transaction_date')
            ->latest('id')
            ->take(5)
            ->get();

        $today = now();
        $monthTotals = Transaction::where('user_id', $userId)
            ->whereIn('type', ['income', 'expense'])
            ->whereBetween('transaction_date', [
                $today->copy()->startOfMonth()->toDateString(),
                $today->copy()->endOfMonth()->toDateString(),
            ])
            ->selectRaw('type, COALESCE(SUM(amount), 0) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        $monthIncome = (float) ($monthTotals['income'] ?? 0);
        $monthExpense = (float) ($monthTotals['expense'] ?? 0);

        $activeSavingGoalsCount = SavingGoal::where('user_id', $userId)
            ->where('status', 'active')
            ->count();

        $savingGoals = SavingGoal::where('user_id', $userId)
            ->whereIn('status', ['active', 'paused'])
            ->latest()
            ->take(3)
            ->get();

        // Financial Overview data by selected range
        $chartLabels = [];
        $chartIncome = [];
        $chartExpense = [];

        if ($range === 'day') {
            $rangeStart = $today->copy()->startOfDay();
            $rangeEnd = $today->copy()->endOfDay();
        } elseif ($range === 'month') {
            $rangeStart = $today->copy()->startOfMonth();
            $rangeEnd = $today->copy()->endOfMonth();
        } elseif ($range === 'year') {
            $rangeStart = $today->copy()->startOfYear();
            $rangeEnd = $today->copy()->endOfYear();
        } else {
            // Week (last 7 days)
            $rangeStart = $today->copy()->subDays(6)->startOfDay();
            $rangeEnd = $today->copy()->endOfDay();
        }

        // Single query for both chart overview and top categories
        $rangeItems = Transaction::where('user_id', $userId)
            ->whereIn('type', ['income', 'expense'])
            ->whereBetween('transaction_date', [
                $rangeStart->toDateString(),
                $rangeEnd->toDateString(),
            ])
            ->with('category:id,name')
            ->select(['type', 'amount', 'transaction_date', 'category_id'])
            ->get();

        if ($range === 'day') {
            $chartLabels = [$today->translatedFormat('d M')];
            $inc = 0.0;
            $exp = 0.0;
            foreach ($rangeItems as $item) {
                if ($item->type === 'income') {
                    $inc += (float) $item->amount;
                } elseif ($item->type === 'expense') {
                    $exp += (float) $item->amount;
                }
            }
            $chartIncome = [$inc];
            $chartExpense = [$exp];
        } elseif ($range === 'month') {
            $daysInMonth = $today->daysInMonth;
            $incomeByDay = array_fill(1, $daysInMonth, 0.0);
            $expenseByDay = array_fill(1, $daysInMonth, 0.0);

            foreach ($rangeItems as $item) {
                $day = ($item->transaction_date instanceof Carbon
                    ? $item->transaction_date
                    : Carbon::parse($item->transaction_date))->day;
                if ($item->type === 'income') {
                    $incomeByDay[$day] += (float) $item->amount;
                } elseif ($item->type === 'expense') {
                    $expenseByDay[$day] += (float) $item->amount;
                }
            }

            for ($day = 1; $day <= $daysInMonth; $day++) {
                $chartLabels[] = (string) $day;
                $chartIncome[] = $incomeByDay[$day];
                $chartExpense[] = $expenseByDay[$day];
            }
        } elseif ($range === 'year') {
            $incomeByMonth = array_fill(1, 12, 0.0);
            $expenseByMonth = array_fill(1, 12, 0.0);

            foreach ($rangeItems as $item) {
                $m = ($item->transaction_date instanceof Carbon
                    ? $item->transaction_date
                    : Carbon::parse($item->transaction_date))->month;
                if ($item->type === 'income') {
                    $incomeByMonth[$m] += (float) $item->amount;
                } elseif ($item->type === 'expense') {
                    $expenseByMonth[$m] += (float) $item->amount;
                }
            }

            for ($m = 1; $m <= 12; $m++) {
                $chartLabels[] = Carbon::create($today->year, $m, 1)->translatedFormat('M');
                $chartIncome[] = $incomeByMonth[$m];
                $chartExpense[] = $expenseByMonth[$m];
            }
        } else {
            $incomeByDate = [];
            $expenseByDate = [];

            foreach ($rangeItems as $item) {
                $dateKey = ($item->transaction_date instanceof Carbon
                    ? $item->transaction_date
                    : Carbon::parse($item->transaction_date))->toDateString();
                if ($item->type === 'income') {
                    $incomeByDate[$dateKey] = ($incomeByDate[$dateKey] ?? 0.0) + (float) $item->amount;
                } elseif ($item->type === 'expense') {
                    $expenseByDate[$dateKey] = ($expenseByDate[$dateKey] ?? 0.0) + (float) $item->amount;
                }
            }

            for ($i = 6; $i >= 0; $i--) {
                $day = $today->copy()->subDays($i);
                $dateKey = $day->toDateString();

                $chartLabels[] = $day->translatedFormat('D');
                $chartIncome[] = $incomeByDate[$dateKey] ?? 0.0;
                $chartExpense[] = $expenseByDate[$dateKey] ?? 0.0;
            }
        }

        // Top categories for selected range (computed from already-fetched rangeItems)
        $topCategories = $rangeItems
            ->where('type', 'expense')
            ->groupBy(fn ($t) => $t->category->name ?? 'Tanpa Kategori')
            ->map(fn ($items) => (float) $items->sum('amount'))
            ->sortDesc()
            ->take(4);

        return view('user.dashboard.index', compact(
            'range',
            'wallets',
            'totalBalance',
            'recentTransactions',
            'monthIncome',
            'monthExpense',
            'activeSavingGoalsCount',
            'savingGoals',
            'chartLabels',
            'chartIncome',
            'chartExpense',
            'topCategories'
        ));
    }
}
