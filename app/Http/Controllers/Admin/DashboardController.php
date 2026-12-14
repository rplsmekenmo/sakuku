<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Category;
use App\Models\Transaction;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik Pengguna (single aggregate query)
        $userStats = User::where('role', 'user')
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN is_active = true THEN 1 ELSE 0 END) as active_count, SUM(CASE WHEN is_active = false THEN 1 ELSE 0 END) as inactive_count')
            ->first();

        $totalUsers = (int) ($userStats->total ?? 0);
        $activeUsers = (int) ($userStats->active_count ?? 0);
        $inactiveUsers = (int) ($userStats->inactive_count ?? 0);

        // Statistik Kategori
        $totalCategories = Category::count();

        // Statistik Transaksi (single aggregate query)
        $txStats = Transaction::selectRaw("COUNT(*) as total, COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END), 0) as total_income, COALESCE(SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END), 0) as total_expense")
            ->first();

        $totalTransactions = (int) ($txStats->total ?? 0);
        $totalIncome = (float) ($txStats->total_income ?? 0);
        $totalExpense = (float) ($txStats->total_expense ?? 0);

        // Pengguna Terbaru
        $latestUsers = User::where('role', 'user')
            ->latest()
            ->take(5)
            ->get();

        // Grafik Aktivitas Transaksi Bulan Ini
        $startOfMonth = now()->startOfMonth();
        $daysInMonth = now()->daysInMonth;

        $dailyTransactions = Transaction::whereBetween(
            'transaction_date',
            [$startOfMonth, now()->endOfMonth()]
        )
            ->selectRaw('DATE(transaction_date) as date, COUNT(*) as total')
            ->groupByRaw('DATE(transaction_date)')
            ->pluck('total', 'date');

        $chartLabels = [];
        $chartData = [];

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = Carbon::create(
                now()->year,
                now()->month,
                $day
            )->format('Y-m-d');

            $chartLabels[] = $day;
            $chartData[] = $dailyTransactions[$date] ?? 0;
        }

        return view('admin.dashboard.index', compact(
            'totalUsers',
            'activeUsers',
            'inactiveUsers',
            'totalCategories',
            'totalTransactions',
            'totalIncome',
            'totalExpense',
            'latestUsers',
            'chartLabels',
            'chartData'
        ));
    }
}
