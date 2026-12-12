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
            ->get();

        $totalBalance = $wallets->sum(fn ($wallet) => $wallet->current_balance);

        $recentTransactions = Transaction::where('user_id', $userId)
            ->with(['wallet', 'category', 'destinationWallet'])
            ->latest('transaction_date')
            ->latest('id')
            ->take(5)
            ->get();

        $monthIncome = Transaction::where('user_id', $userId)
            ->where('type', 'income')
            ->whereMonth('transaction_date', now()->month)
            ->whereYear('transaction_date', now()->year)
            ->sum('amount');

        $monthExpense = Transaction::where('user_id', $userId)
            ->where('type', 'expense')
            ->whereMonth('transaction_date', now()->month)
            ->whereYear('transaction_date', now()->year)
            ->sum('amount');

        $activeSavingGoalsCount = SavingGoal::where('user_id', $userId)
            ->where('status', 'active')
            ->count();

        $savingGoals = SavingGoal::where('user_id', $userId)
            ->whereIn('status', ['active', 'paused'])
            ->latest()
            ->take(3)
            ->get();

        // Financial Overview data by selected range
        $today = now();
        $chartLabels = [];
        $chartIncome = [];
        $chartExpense = [];

        if ($range === 'day') {
            $rangeStart = $today->copy()->startOfDay();
            $rangeEnd = $today->copy()->endOfDay();

            $dayItems = Transaction::where('user_id', $userId)
                ->whereIn('type', ['income', 'expense'])
                ->whereDate('transaction_date', $today->toDateString())
                ->get();

            $chartLabels = [$today->translatedFormat('d M')];
            $chartIncome = [(float) $dayItems->where('type', 'income')->sum('amount')];
            $chartExpense = [(float) $dayItems->where('type', 'expense')->sum('amount')];
        } elseif ($range === 'month') {
            $rangeStart = $today->copy()->startOfMonth();
            $rangeEnd = $today->copy()->endOfMonth();

            $monthItems = Transaction::where('user_id', $userId)
                ->whereIn('type', ['income', 'expense'])
                ->whereBetween('transaction_date', [$rangeStart->toDateString(), $rangeEnd->toDateString()])
                ->get();

            for ($day = 1; $day <= $today->daysInMonth; $day++) {
                $chartLabels[] = (string) $day;
                $items = $monthItems->filter(fn ($t) => Carbon::parse($t->transaction_date)->day === $day);
                $chartIncome[] = (float) $items->where('type', 'income')->sum('amount');
                $chartExpense[] = (float) $items->where('type', 'expense')->sum('amount');
            }
        } elseif ($range === 'year') {
            $rangeStart = $today->copy()->startOfYear();
            $rangeEnd = $today->copy()->endOfYear();

            $yearItems = Transaction::where('user_id', $userId)
                ->whereIn('type', ['income', 'expense'])
                ->whereBetween('transaction_date', [$rangeStart->toDateString(), $rangeEnd->toDateString()])
                ->get();

            for ($m = 1; $m <= 12; $m++) {
                $chartLabels[] = Carbon::create($today->year, $m, 1)->translatedFormat('M');
                $items = $yearItems->filter(fn ($t) => Carbon::parse($t->transaction_date)->month === $m);
                $chartIncome[] = (float) $items->where('type', 'income')->sum('amount');
                $chartExpense[] = (float) $items->where('type', 'expense')->sum('amount');
            }
        } else {
            // Week (last 7 days)
            $rangeStart = $today->copy()->subDays(6)->startOfDay();
            $rangeEnd = $today->copy()->endOfDay();

            $dailyTransactions = Transaction::where('user_id', $userId)
                ->whereIn('type', ['income', 'expense'])
                ->whereBetween('transaction_date', [$rangeStart->toDateString(), $rangeEnd->toDateString()])
                ->get();

            for ($i = 6; $i >= 0; $i--) {
                $day = $today->copy()->subDays($i);
                $dateKey = $day->toDateString();

                $chartLabels[] = $day->translatedFormat('D');

                $dayItems = $dailyTransactions->filter(
                    fn ($t) => Carbon::parse($t->transaction_date)->toDateString() === $dateKey
                );

                $chartIncome[] = (float) $dayItems->where('type', 'income')->sum('amount');
                $chartExpense[] = (float) $dayItems->where('type', 'expense')->sum('amount');
            }
        }

        // Top categories for selected range
        $topCategories = Transaction::where('user_id', $userId)
            ->where('type', 'expense')
            ->whereBetween('transaction_date', [$rangeStart->toDateString(), $rangeEnd->toDateString()])
            ->with('category')
            ->get()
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
