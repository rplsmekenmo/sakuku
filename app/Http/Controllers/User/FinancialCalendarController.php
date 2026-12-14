<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class FinancialCalendarController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'month' => 'nullable|integer|between:1,12',
            'year' => 'nullable|integer|between:2000,2100',
        ]);

        $month = $validated['month'] ?? now()->month;
        $year = $validated['year'] ?? now()->year;

        $date = Carbon::createFromDate($year, $month, 1);

        $transactions = Transaction::where('user_id', Auth::id())
            ->whereBetween('transaction_date', [
                $date->copy()->startOfMonth()->toDateString(),
                $date->copy()->endOfMonth()->toDateString(),
            ])
            ->with(['wallet', 'category', 'destinationWallet'])
            ->orderBy('transaction_date')
            ->get();

        $calendarTransactions = $transactions->groupBy(function ($transaction) {
            return $transaction->transaction_date->format('Y-m-d');
        });

        $totalIncome = $transactions
            ->where('type', 'income')
            ->sum('amount');

        $totalExpense = $transactions
            ->where('type', 'expense')
            ->sum('amount');

        $totalTransfer = $transactions
            ->where('type', 'transfer')
            ->sum('amount');

        return view('user.financial-calendar.index', compact(
            'date',
            'month',
            'year',
            'transactions',
            'calendarTransactions',
            'totalIncome',
            'totalExpense',
            'totalTransfer'
        ));
    }
}
