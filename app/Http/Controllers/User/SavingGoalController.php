<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\SavingGoal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SavingGoalController extends Controller
{
    // Menampilkan daftar target tabungan
    public function index()
    {
        $savingGoals = SavingGoal::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('user.saving-goals.index', compact('savingGoals'));
    }

    // Menampilkan form tambah target
    public function create()
    {
        return view('user.saving-goals.create');
    }

    // Menyimpan target tabungan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'target_amount' => 'required|numeric|gt:0',
            'target_date' => 'nullable|date|after_or_equal:today',
        ]);

        SavingGoal::create([
            ...$validated,
            'user_id' => Auth::id(),
            'current_amount' => 0,
            'status' => 'active',
        ]);

        return redirect()
            ->route('user.saving-goals.index')
            ->with('success', 'Target tabungan berhasil dibuat.');
    }

    // Menampilkan form edit
    public function edit(SavingGoal $savingGoal)
    {
        if ($savingGoal->user_id !== Auth::id()) {
            abort(403);
        }

        return view('user.saving-goals.edit', compact('savingGoal'));
    }

    // Memperbarui target
    public function update(Request $request, SavingGoal $savingGoal)
    {
        $goal = SavingGoal::where('user_id', Auth::id())
            ->findOrFail($savingGoal->id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'target_amount' => 'required|numeric|gt:0',
            'target_date' => 'nullable|date',
        ]);

        $goal->update($validated);

        if ($goal->current_amount >= $goal->target_amount) {
            $goal->update(['status' => 'completed']);
        } elseif ($goal->status === 'completed') {
            $goal->update(['status' => 'active']);
        }

        return redirect()
            ->route('user.saving-goals.index')
            ->with('success', 'Target tabungan berhasil diperbarui.');
    }

    // Menghapus target
    public function destroy(SavingGoal $savingGoal)
    {
        $goal = SavingGoal::where('user_id', Auth::id())
            ->findOrFail($savingGoal->id);

        DB::transaction(function () use ($goal) {
            $goal->delete();
        });

        return redirect()
            ->route('user.saving-goals.index')
            ->with('success', 'Target tabungan berhasil dihapus.');
    }

    // Menambah atau mengurangi progres tabungan
    public function updateProgress(Request $request, SavingGoal $savingGoal)
    {
        $goal = SavingGoal::where('user_id', Auth::id())
            ->findOrFail($savingGoal->id);

        $validated = $request->validate([
            'amount' => 'required|numeric|gt:0',
            'action' => 'required|in:add,subtract',
        ]);

        DB::transaction(function () use ($goal, $validated) {
            $goal = SavingGoal::where('user_id', Auth::id())
                ->lockForUpdate()
                ->findOrFail($goal->id);

            $currentAmount = (float) $goal->current_amount;
            $amount = (float) $validated['amount'];

            if ($validated['action'] === 'subtract' && $amount > $currentAmount) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'amount' => 'Jumlah pengurangan melebihi progres tabungan.',
                ]);
            }

            $newAmount = $validated['action'] === 'add'
                ? $currentAmount + $amount
                : $currentAmount - $amount;

            $goal->update([
                'current_amount' => $newAmount,
                'status' => $newAmount >= (float) $goal->target_amount
                    ? 'completed'
                    : 'active',
            ]);
        });

        return redirect()
            ->route('user.saving-goals.index')
            ->with('success', 'Progres tabungan berhasil diperbarui.');
    }

    // Mengubah status target
    public function toggleStatus(SavingGoal $savingGoal)
    {
        $goal = SavingGoal::where('user_id', Auth::id())
            ->findOrFail($savingGoal->id);

        if ($goal->status === 'completed') {
            return back()->with('error', 'Target yang sudah tercapai tidak dapat dinonaktifkan.');
        }

        $goal->update([
            'status' => $goal->status === 'active' ? 'paused' : 'active',
        ]);

        return back()->with('success', 'Status target berhasil diperbarui.');
    }
}
