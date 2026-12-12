<?php

namespace App\Http\Controllers\User;

use App\Exports\FinancialReportExport;
use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $data = $this->buildReportData($request);

        return view('user.reports.index', $data);
    }

    public function exportPdf(Request $request)
    {
        $data = $this->buildReportData($request);
        $data['user'] = Auth::user();

        $pdf = Pdf::loadView('user.reports.pdf', $data)->setPaper('a4', 'portrait');

        $filename = 'laporan-keuangan-sakuku-' . $data['period'] . '-' . $data['selectedMonth'] . '.pdf';

        return $pdf->download($filename);
    }

    public function exportExcel(Request $request)
    {
        $data = $this->buildReportData($request);

        $export = new FinancialReportExport(
            $data['transactions'],
            $data['periodLabel'],
            (float) $data['totalIncome'],
            (float) $data['totalExpense'],
            (float) $data['totalTransfer'],
            (float) $data['balance'],
        );

        $filename = 'laporan-keuangan-sakuku-' . $data['period'] . '-' . $data['selectedMonth'] . '.xlsx';

        return Excel::download($export, $filename);
    }

    /**
     * Build report metrics for day, week, month, or year while preserving month compatibility.
     */
    private function buildReportData(Request $request): array
    {
        $period = in_array($request->input('period'), ['day', 'week', 'month', 'year'], true)
            ? $request->input('period')
            : 'month';

        $selectedMonth = $request->input('month', now()->format('Y-m'));

        try {
            $date = Carbon::createFromFormat('!Y-m', $selectedMonth);

            if (!$date || $date->format('Y-m') !== $selectedMonth) {
                throw new \Exception('Invalid month');
            }
        } catch (\Exception $e) {
            $date = now();
            $selectedMonth = $date->format('Y-m');
        }

        $today = now();

        if ($period === 'day') {
            $rangeStart = $today->copy()->startOfDay();
            $rangeEnd = $today->copy()->endOfDay();
            $periodLabel = 'Hari Ini (' . $today->translatedFormat('d F Y') . ')';
        } elseif ($period === 'week') {
            $rangeStart = $today->copy()->startOfWeek();
            $rangeEnd = $today->copy()->endOfWeek();
            $periodLabel = 'Minggu Ini (' . $rangeStart->format('d M') . ' - ' . $rangeEnd->format('d M Y') . ')';
        } elseif ($period === 'year') {
            $rangeStart = $date->copy()->startOfYear();
            $rangeEnd = $date->copy()->endOfYear();
            $periodLabel = 'Tahun ' . $date->year;
        } else {
            $rangeStart = $date->copy()->startOfMonth();
            $rangeEnd = $date->copy()->endOfMonth();
            $periodLabel = $date->translatedFormat('F Y');
        }

        $transactions = Transaction::where('user_id', Auth::id())
            ->whereBetween('transaction_date', [
                $rangeStart->toDateString(),
                $rangeEnd->toDateString(),
            ])
            ->with(['category', 'wallet', 'destinationWallet'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->get();

        $totalIncome = $transactions->where('type', 'income')->sum('amount');
        $totalExpense = $transactions->where('type', 'expense')->sum('amount');
        $totalTransfer = $transactions->where('type', 'transfer')->sum('amount');
        $balance = $totalIncome - $totalExpense;

        $expenseByCategory = $transactions
            ->where('type', 'expense')
            ->groupBy(fn ($transaction) => $transaction->category->name ?? 'Tanpa Kategori')
            ->map(fn ($items) => $items->sum('amount'))
            ->sortDesc();

        $topExpenseCategories = $expenseByCategory->map(function ($amount, $name) use ($totalExpense) {
            return [
                'name' => $name,
                'amount' => (float) $amount,
                'percentage' => $totalExpense > 0 ? round(((float) $amount / (float) $totalExpense) * 100, 1) : 0,
            ];
        })->values();

        $savingsRate = $totalIncome > 0
            ? round((($totalIncome - $totalExpense) / $totalIncome) * 100, 1)
            : 0;

        $daysSpan = max(1, (int) $rangeStart->copy()->startOfDay()->diffInDays($rangeEnd->copy()->startOfDay()) + 1);
        $averageDailyExpense = round((float) $totalExpense / $daysSpan, 0);

        // Chart data per period
        $daysInMonth = $date->daysInMonth;
        $dailyIncome = [];
        $dailyExpense = [];
        $chartLabels = [];

        if ($period === 'day') {
            $chartLabels = [$today->translatedFormat('d M Y')];
            $dailyIncome = [(float) $totalIncome];
            $dailyExpense = [(float) $totalExpense];
        } elseif ($period === 'week') {
            for ($i = 0; $i < 7; $i++) {
                $cursor = $rangeStart->copy()->addDays($i);
                $chartLabels[] = $cursor->translatedFormat('D, d');
                $dailyIncome[$i] = 0;
                $dailyExpense[$i] = 0;
            }

            foreach ($transactions as $transaction) {
                $idx = (int) $rangeStart->copy()->startOfDay()->diffInDays(Carbon::parse($transaction->transaction_date)->startOfDay());
                if ($idx >= 0 && $idx < 7) {
                    if ($transaction->type === 'income') {
                        $dailyIncome[$idx] += (float) $transaction->amount;
                    } elseif ($transaction->type === 'expense') {
                        $dailyExpense[$idx] += (float) $transaction->amount;
                    }
                }
            }
        } elseif ($period === 'year') {
            for ($m = 1; $m <= 12; $m++) {
                $chartLabels[] = Carbon::create($date->year, $m, 1)->translatedFormat('M');
                $dailyIncome[$m] = 0;
                $dailyExpense[$m] = 0;
            }

            foreach ($transactions as $transaction) {
                $m = Carbon::parse($transaction->transaction_date)->month;
                if ($transaction->type === 'income') {
                    $dailyIncome[$m] += (float) $transaction->amount;
                } elseif ($transaction->type === 'expense') {
                    $dailyExpense[$m] += (float) $transaction->amount;
                }
            }
        } else {
            for ($day = 1; $day <= $daysInMonth; $day++) {
                $chartLabels[] = 'Tgl ' . $day;
                $dailyIncome[$day] = 0;
                $dailyExpense[$day] = 0;
            }

            foreach ($transactions as $transaction) {
                $day = Carbon::parse($transaction->transaction_date)->day;

                if ($transaction->type === 'income') {
                    $dailyIncome[$day] += (float) $transaction->amount;
                } elseif ($transaction->type === 'expense') {
                    $dailyExpense[$day] += (float) $transaction->amount;
                }
            }
        }

        return compact(
            'period',
            'periodLabel',
            'selectedMonth',
            'transactions',
            'totalIncome',
            'totalExpense',
            'totalTransfer',
            'balance',
            'expenseByCategory',
            'topExpenseCategories',
            'savingsRate',
            'averageDailyExpense',
            'dailyIncome',
            'dailyExpense',
            'chartLabels',
            'daysInMonth'
        );
    }
}
