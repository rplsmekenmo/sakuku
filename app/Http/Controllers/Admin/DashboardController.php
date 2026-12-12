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
        // Statistik Pengguna
        $totalUsers = User::where('role', 'user')->count();

        $activeUsers = User::where('role', 'user')
            ->where('is_active', true)
            ->count();

        $inactiveUsers = User::where('role', 'user')
            ->where('is_active', false)
            ->count();

        // Statistik Kategori
        $totalCategories = Category::count();

        // Statistik Transaksi
        $totalTransactions = Transaction::count();

        $totalIncome = Transaction::where('type', 'income')
            ->sum('amount');

        $totalExpense = Transaction::where('type', 'expense')
            ->sum('amount');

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
