<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Budget;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaction;
use Carbon\Carbon;

class BudgetController extends Controller
{
    // Menampilkan daftar budget beserta progress pengeluaran
    public function index()
    {
        $budgets = Budget::where('user_id', Auth::id())
            ->with('category')
            ->latest()
            ->paginate(10);

        $today = Carbon::today();
        $activeWindows = [];
        $minDate = null;
        $maxDate = null;

        foreach ($budgets as $budget) {
            // Default progress
            $budget->spent = 0;
            $budget->remaining = $budget->amount;
            $budget->percentage = 0;
            $budget->budget_condition = 'Belum Berlaku';

            // Periksa status dan masa berlaku
            if (
                !$budget->is_active ||
                $today->lt($budget->start_date) ||
                ($budget->end_date && $today->gt($budget->end_date))
            ) {
                $budget->budget_condition = $budget->is_active
                    ? 'Tidak Berlaku'
                    : 'Nonaktif';

                continue;
            }

            // Tentukan periode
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

            // Sesuaikan dengan masa berlaku budget
            $periodStart = $periodStart->max($budget->start_date);

            if ($budget->end_date) {
                $periodEnd = $periodEnd->min($budget->end_date);
            }

            $startStr = $periodStart->toDateString();
            $endStr = $periodEnd->toDateString();

            $activeWindows[$budget->id] = [$startStr, $endStr];
            $minDate = $minDate === null || $startStr < $minDate ? $startStr : $minDate;
            $maxDate = $maxDate === null || $endStr > $maxDate ? $endStr : $maxDate;
        }

        if (!empty($activeWindows)) {
            $expenses = Transaction::where('user_id', Auth::id())
                ->where('type', 'expense')
                ->whereBetween('transaction_date', [$minDate, $maxDate])
                ->select(['category_id', 'transaction_date', 'amount'])
                ->get();

            foreach ($budgets as $budget) {
                if (!isset($activeWindows[$budget->id])) {
                    continue;
                }

                [$startStr, $endStr] = $activeWindows[$budget->id];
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

                // Hitung progress
                $budget->spent = $spent;
                $budget->remaining = $budget->amount - $spent;
                $budget->percentage = $budget->amount > 0 ? ($spent / $budget->amount) * 100 : 0;

                if ($budget->percentage >= 100) {
                    $budget->budget_condition = 'Over Budget';
                } elseif ($budget->percentage >= 80) {
                    $budget->budget_condition = 'Hampir Habis';
                } else {
                    $budget->budget_condition = 'Aman';
                }
            }
        }

        return view('user.budgets.index', compact('budgets'));
    }

    // Menampilkan form tambah budget
    public function create()
    {
        $categories = Category::where('type', 'expense')
            ->where(function ($query) {
                $query->where(function ($q) {
                    $q->whereNull('user_id')
                        ->where('is_default', true);
                })
                    ->orWhere('user_id', Auth::id());
            })
            ->get();

        return view('user.budgets.create', compact('categories'));
    }

    // Menyimpan budget
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'nullable|integer',
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|gt:0',
            'period' => 'required|in:weekly,monthly,yearly',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        if (!empty($validated['category_id'])) {
            Category::where('type', 'expense')
                ->where(function ($query) {
                    $query->where(function ($q) {
                        $q->whereNull('user_id')
                            ->where('is_default', true);
                    })
                        ->orWhere('user_id', Auth::id());
                })
                ->findOrFail($validated['category_id']);
        }

        Budget::create([
            ...$validated,
            'user_id' => Auth::id(),
            'is_active' => true,
        ]);

        return redirect()
            ->route('user.budgets.index')
            ->with('success', 'Budget berhasil ditambahkan.');
    }

    // Menampilkan form edit
    public function edit(Budget $budget)
    {
        $budget = Budget::where('user_id', Auth::id())
            ->findOrFail($budget->id);

        $categories = Category::where('type', 'expense')
            ->where(function ($query) {
                $query->where(function ($q) {
                    $q->whereNull('user_id')
                        ->where('is_default', true);
                })
                    ->orWhere('user_id', Auth::id());
            })
            ->get();

        return view('user.budgets.edit', compact(
            'budget',
            'categories'
        ));
    }

    // Memperbarui budget
    public function update(Request $request, Budget $budget)
    {
        $budget = Budget::where('user_id', Auth::id())
            ->findOrFail($budget->id);

        $validated = $request->validate([
            'category_id' => 'nullable|integer',
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|gt:0',
            'period' => 'required|in:weekly,monthly,yearly',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        if (!empty($validated['category_id'])) {
            Category::where('type', 'expense')
                ->where(function ($query) {
                    $query->where(function ($q) {
                        $q->whereNull('user_id')
                            ->where('is_default', true);
                    })
                        ->orWhere('user_id', Auth::id());
                })
                ->findOrFail($validated['category_id']);
        }

        $budget->update($validated);

        return redirect()
            ->route('user.budgets.index')
            ->with('success', 'Budget berhasil diperbarui.');
    }

    // Menghapus budget
    public function destroy(Budget $budget)
    {
        $budget = Budget::where('user_id', Auth::id())
            ->findOrFail($budget->id);

        $budget->delete();

        return redirect()
            ->route('user.budgets.index')
            ->with('success', 'Budget berhasil dihapus.');
    }

    // Mengubah status budget
    public function toggleStatus(Budget $budget)
    {
        $budget = Budget::where('user_id', Auth::id())
            ->findOrFail($budget->id);

        $budget->update([
            'is_active' => !$budget->is_active,
        ]);

        return redirect()
            ->route('user.budgets.index')
            ->with('success', 'Status budget berhasil diperbarui.');
    }
}
