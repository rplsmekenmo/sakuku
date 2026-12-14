<?php

namespace App\Services;

use App\Models\Budget;
use App\Models\SavingGoal;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Carbon\Carbon;

class NotificationService
{
    /**
     * Compute real-time financial notifications for the given user.
     *
     * @return array<int, array<string, mixed>>
     */
    public function forUser(?User $user): array
    {
        if (!$user || $user->role !== 'user') {
            return [];
        }

        $notifications = [];
        $today = Carbon::today();

        // 1. Wallet reminders (single aggregate query)
        $walletStats = Wallet::where('user_id', $user->id)
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN is_active = true THEN 1 ELSE 0 END) as active_count')
            ->first();

        $walletCount = (int) ($walletStats->total ?? 0);
        if ($walletCount === 0) {
            $notifications[] = [
                'id' => 'wallet-empty',
                'type' => 'info',
                'icon' => 'wallet',
                'title' => 'Belum Ada Dompet',
                'message' => 'Tambahkan dompet pertamamu untuk mulai mencatat transaksi.',
                'url' => route('user.wallets.create'),
            ];
        } else {
            $activeWalletCount = (int) ($walletStats->active_count ?? 0);
            if ($activeWalletCount === 0) {
                $notifications[] = [
                    'id' => 'wallet-inactive-all',
                    'type' => 'warning',
                    'icon' => 'alert-triangle',
                    'title' => 'Semua Dompet Nonaktif',
                    'message' => 'Aktifkan minimal satu dompet agar bisa mencatat transaksi baru.',
                    'url' => route('user.wallets.index'),
                ];
            }
        }

        // 2. Budget alerts (Over Budget or >= 80%) — batched in a single expense query
        $activeBudgets = Budget::where('user_id', $user->id)
            ->where('is_active', true)
            ->whereDate('start_date', '<=', $today)
            ->where(function ($q) use ($today) {
                $q->whereNull('end_date')->orWhereDate('end_date', '>=', $today);
            })
            ->get();

        if ($activeBudgets->isNotEmpty()) {
            $budgetWindows = [];
            $minDate = null;
            $maxDate = null;

            foreach ($activeBudgets as $budget) {
                if ($budget->period === 'weekly') {
                    $periodStart = $today->copy()->startOfWeek();
                    $periodEnd = $today->copy()->endOfWeek();
                } elseif ($budget->period === 'monthly') {
                    $periodStart = $today->copy()->startOfMonth();
                    $periodEnd = $today->copy()->endOfMonth();
                } else {
                    $periodStart = $today->copy()->startOfYear();
                    $periodEnd = $today->copy()->endOfYear();
                }

                $periodStart = $periodStart->max($budget->start_date);
                if ($budget->end_date) {
                    $periodEnd = $periodEnd->min($budget->end_date);
                }

                $startStr = $periodStart->toDateString();
                $endStr = $periodEnd->toDateString();

                $budgetWindows[$budget->id] = [$startStr, $endStr];
                $minDate = $minDate === null || $startStr < $minDate ? $startStr : $minDate;
                $maxDate = $maxDate === null || $endStr > $maxDate ? $endStr : $maxDate;
            }

            $expenses = Transaction::where('user_id', $user->id)
                ->where('type', 'expense')
                ->whereBetween('transaction_date', [$minDate, $maxDate])
                ->select(['category_id', 'transaction_date', 'amount'])
                ->get();

            foreach ($activeBudgets as $budget) {
                [$startStr, $endStr] = $budgetWindows[$budget->id];
                $spent = 0.0;

                foreach ($expenses as $expense) {
                    $txDate = $expense->transaction_date instanceof Carbon
                        ? $expense->transaction_date->toDateString()
                        : (string) $expense->transaction_date;

                    if ($txDate < $startStr || $txDate > $endStr) {
                        continue;
                    }

                    if ($budget->category_id && (int) $expense->category_id !== (int) $budget->category_id) {
                        continue;
                    }

                    $spent += (float) $expense->amount;
                }

                $percentage = $budget->amount > 0 ? ($spent / (float) $budget->amount) * 100 : 0;

                if ($percentage >= 100) {
                    $notifications[] = [
                        'id' => 'budget-over-' . $budget->id,
                        'type' => 'danger',
                        'icon' => 'alert-circle',
                        'title' => 'Over Budget: ' . $budget->name,
                        'message' => 'Pengeluaran mencapai ' . number_format($percentage, 0) . '% dari anggaran.',
                        'url' => route('user.budgets.index'),
                    ];
                } elseif ($percentage >= 80) {
                    $notifications[] = [
                        'id' => 'budget-warn-' . $budget->id,
                        'type' => 'warning',
                        'icon' => 'alert-triangle',
                        'title' => 'Budget Hampir Habis: ' . $budget->name,
                        'message' => 'Terpakai ' . number_format($percentage, 0) . '% dari batas anggaran.',
                        'url' => route('user.budgets.index'),
                    ];
                }
            }
        }

        // 3. Saving Goals nearing deadline (<= 7 days) or completed
        $goals = SavingGoal::where('user_id', $user->id)
            ->whereIn('status', ['active', 'completed'])
            ->get();

        foreach ($goals as $goal) {
            if ($goal->status === 'completed') {
                $notifications[] = [
                    'id' => 'goal-done-' . $goal->id,
                    'type' => 'success',
                    'icon' => 'check-circle',
                    'title' => 'Target Tercapai: ' . $goal->name,
                    'message' => 'Selamat! Target tabungan sebesar Rp ' . number_format((float) $goal->target_amount, 0, ',', '.') . ' tercapai.',
                    'url' => route('user.saving-goals.index'),
                ];
            } elseif ($goal->target_date && $goal->target_date->between($today, $today->copy()->addDays(7))) {
                $daysLeft = $today->diffInDays($goal->target_date, false);
                $notifications[] = [
                    'id' => 'goal-due-' . $goal->id,
                    'type' => 'warning',
                    'icon' => 'clock',
                    'title' => 'Deadline Dekat: ' . $goal->name,
                    'message' => $daysLeft === 0 ? 'Target jatuh tempo hari ini.' : "Sisa {$daysLeft} hari menuju tanggal target.",
                    'url' => route('user.saving-goals.index'),
                ];
            }
        }

        return array_slice($notifications, 0, 8);
    }
}
