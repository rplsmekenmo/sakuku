<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WalletController extends Controller
{
    public function index()
    {
        $wallets = Wallet::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('user.wallets.index', compact('wallets'));
    }

    public function show(Wallet $wallet)
    {
        $wallet = Wallet::where('user_id', Auth::id())
            ->findOrFail($wallet->id);

        $transactions = Transaction::where('user_id', Auth::id())
            ->where(function ($query) use ($wallet) {
                $query->where('wallet_id', $wallet->id)
                    ->orWhere('destination_wallet_id', $wallet->id);
            })
            ->with(['wallet', 'destinationWallet', 'category'])
            ->latest('transaction_date')
            ->latest('id')
            ->paginate(10);

        $incomeTotal = (float) $wallet->transactions()->where('type', 'income')->sum('amount');
        $expenseTotal = (float) $wallet->transactions()->where('type', 'expense')->sum('amount');

        return view('user.wallets.show', compact(
            'wallet',
            'transactions',
            'incomeTotal',
            'expenseTotal'
        ));
    }

    public function create()
    {
        return view('user.wallets.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:cash,bank,e_wallet,other',
            'initial_balance' => 'required|numeric|min:0',
            'currency' => 'required|string|size:3',
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:20',
        ]);

        Wallet::create([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'type' => $validated['type'],
            'initial_balance' => $validated['initial_balance'],
            'currency' => strtoupper($validated['currency']),
            'icon' => $validated['icon'] ?? null,
            'color' => $validated['color'] ?? null,
            'is_active' => true,
        ]);

        return redirect()
            ->route('user.wallets.index')
            ->with('success', 'Wallet berhasil ditambahkan.');
    }

    public function edit(Wallet $wallet)
    {
        $wallet = Wallet::where('user_id', Auth::id())
            ->findOrFail($wallet->id);

        return view('user.wallets.edit', compact('wallet'));
    }

    public function update(Request $request, Wallet $wallet)
    {
        $wallet = Wallet::where('user_id', Auth::id())
            ->findOrFail($wallet->id);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:cash,bank,e_wallet,other',
            'currency' => 'required|string|size:3',
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:20',
        ]);

        $validated['currency'] = strtoupper($validated['currency']);

        $wallet->update($validated);

        return redirect()
            ->route('user.wallets.index')
            ->with('success', 'Wallet berhasil diperbarui.');
    }

    public function destroy(Wallet $wallet)
    {
        $wallet = Wallet::where('user_id', Auth::id())
            ->findOrFail($wallet->id);

        $hasTransactions = DB::table('transactions')
            ->where(function ($query) use ($wallet) {
                $query->where('wallet_id', $wallet->id)
                    ->orWhere('destination_wallet_id', $wallet->id);
            })
            ->exists();

        if ($hasTransactions) {
            return redirect()
                ->route('user.wallets.index')
                ->with('error', 'Wallet tidak dapat dihapus karena sudah digunakan dalam transaksi.');
        }

        $wallet->delete();

        return redirect()
            ->route('user.wallets.index')
            ->with('success', 'Wallet berhasil dihapus.');
    }

    public function toggleStatus(Wallet $wallet)
    {
        $wallet = Wallet::where('user_id', Auth::id())
            ->findOrFail($wallet->id);

        $wallet->update([
            'is_active' => !$wallet->is_active,
        ]);

        $message = $wallet->is_active
            ? 'Wallet berhasil diaktifkan.'
            : 'Wallet berhasil dinonaktifkan.';

        return redirect()
            ->route('user.wallets.index')
            ->with('success', $message);
    }
}
