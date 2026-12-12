<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Wallet;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    // Menampilkan daftar pemasukan
    public function index()
    {
        $transactions = Transaction::where('user_id', Auth::id())
            ->where('type', 'income')
            ->with(['wallet', 'category'])
            ->latest('transaction_date')
            ->paginate(10);

        return view('user.transactions.income.index', compact('transactions'));
    }

    // Helper query kategori yang dapat diakses user
    private function accessibleCategoriesQuery(?string $type = null)
    {
        return Category::when($type, fn ($q) => $q->where('type', $type))
            ->where(function ($query) {
                $query->where(function ($q) {
                    $q->whereNull('user_id')
                        ->where('is_default', true);
                })
                    ->orWhere('user_id', Auth::id());
            });
    }

    // Menampilkan form pemasukan
    public function create()
    {
        $wallets = Wallet::where('user_id', Auth::id())
            ->where('is_active', true)
            ->get();

        $categories = $this->accessibleCategoriesQuery('income')->get();

        return view('user.transactions.income.create', compact(
            'wallets',
            'categories'
        ));
    }

    // Menyimpan pemasukan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'wallet_id' => 'required|integer',
            'category_id' => 'required|integer',
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|gt:0',
            'transaction_date' => 'required|date',
            'note' => 'nullable|string',
        ]);

        // Memastikan Wallet milik User yang sedang login
        $wallet = Wallet::where('user_id', Auth::id())
            ->where('is_active', true)
            ->findOrFail($validated['wallet_id']);

        // Memastikan kategori merupakan kategori income
        // dan termasuk kategori global atau milik User
        $category = $this->accessibleCategoriesQuery('income')
            ->findOrFail($validated['category_id']);

        Transaction::create([
            'user_id' => Auth::id(),
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
            'type' => 'income',
            'title' => $validated['title'],
            'amount' => $validated['amount'],
            'transaction_date' => $validated['transaction_date'],
            'note' => $validated['note'] ?? null,
        ]);

        return redirect()
            ->route('user.transactions.history')
            ->with('success', 'Pemasukan berhasil ditambahkan.');
    }

    // Menampilkan form pengeluaran
    public function expenseCreate()
    {
        $wallets = Wallet::where('user_id', Auth::id())
            ->where('is_active', true)
            ->get();

        $categories = $this->accessibleCategoriesQuery('expense')->get();

        return view('user.transactions.expense.create', compact(
            'wallets',
            'categories'
        ));
    }

    // Menyimpan pengeluaran
    public function expenseStore(Request $request)
    {
        $validated = $request->validate([
            'wallet_id' => 'required|integer',
            'category_id' => 'required|integer',
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|gt:0',
            'transaction_date' => 'required|date',
            'note' => 'nullable|string',
        ]);

        // Memastikan Wallet milik User dan aktif
        $wallet = Wallet::where('user_id', Auth::id())
            ->where('is_active', true)
            ->findOrFail($validated['wallet_id']);

        // Memastikan kategori merupakan kategori expense
        $category = $this->accessibleCategoriesQuery('expense')
            ->findOrFail($validated['category_id']);

        Transaction::create([
            'user_id' => Auth::id(),
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
            'type' => 'expense',
            'title' => $validated['title'],
            'amount' => $validated['amount'],
            'transaction_date' => $validated['transaction_date'],
            'note' => $validated['note'] ?? null,
        ]);

        return redirect()
            ->route('user.transactions.history')
            ->with('success', 'Pengeluaran berhasil ditambahkan.');
    }

    // Menampilkan daftar pengeluaran
    public function expenseIndex()
    {
        $transactions = Transaction::where('user_id', Auth::id())
            ->where('type', 'expense')
            ->with(['wallet', 'category'])
            ->latest('transaction_date')
            ->paginate(10);

        return view('user.transactions.expense.index', compact('transactions'));
    }

    // Menampilkan seluruh riwayat transaksi
    public function history(Request $request)
    {
        $validated = $request->validate([
            'search' => 'nullable|string|max:255',
            'type' => 'nullable|in:income,expense,transfer',
            'wallet_id' => 'nullable|integer',
            'category_id' => 'nullable|integer',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'sort_by' => 'nullable|in:transaction_date,amount',
            'sort_order' => 'nullable|in:asc,desc',
        ]);

        $query = Transaction::where('user_id', Auth::id())
            ->with(['wallet', 'category', 'destinationWallet']);

        // Search berdasarkan judul (case-insensitive di PostgreSQL, MySQL, dan SQLite)
        if (!empty($validated['search'])) {
            $query->whereLike('title', '%' . $validated['search'] . '%', caseSensitive: false);
        }

        // Filter jenis transaksi
        if (!empty($validated['type'])) {
            $query->where('type', $validated['type']);
        }

        // Filter wallet
        if (!empty($validated['wallet_id'])) {
            $query->where(function ($q) use ($validated) {
                $q->where('wallet_id', $validated['wallet_id'])
                    ->orWhere('destination_wallet_id', $validated['wallet_id']);
            });
        }

        // Filter kategori
        if (!empty($validated['category_id'])) {
            $query->where('category_id', $validated['category_id']);
        }

        // Filter rentang tanggal
        if (!empty($validated['start_date'])) {
            $query->whereDate('transaction_date', '>=', $validated['start_date']);
        }

        if (!empty($validated['end_date'])) {
            $query->whereDate('transaction_date', '<=', $validated['end_date']);
        }

        // Sorting
        $sortBy = $validated['sort_by'] ?? 'transaction_date';
        $sortOrder = $validated['sort_order'] ?? 'desc';

        $transactions = $query
            ->orderBy($sortBy, $sortOrder)
            ->paginate(10)
            ->withQueryString();

        // Data pilihan filter
        $wallets = Wallet::where('user_id', Auth::id())->get();

        $categories = $this->accessibleCategoriesQuery()->get();

        return view('user.transactions.history', compact(
            'transactions',
            'wallets',
            'categories'
        ));
    }

    // Menampilkan detail transaksi
    public function show(Transaction $transaction)
    {
        $transaction = Transaction::where('user_id', Auth::id())
            ->with(['wallet', 'category', 'destinationWallet'])
            ->findOrFail($transaction->id);

        return view('user.transactions.show', compact('transaction'));
    }

    // Menampilkan form edit transaksi
    public function edit(Transaction $transaction)
    {
        $transaction = Transaction::where('user_id', Auth::id())
            ->findOrFail($transaction->id);

        if ($transaction->type === 'transfer') {
            return redirect()
                ->route('user.transactions.history')
                ->with('error', 'Transaksi transfer tidak dapat diedit melalui menu ini.');
        }

        $wallets = Wallet::where('user_id', Auth::id())
            ->where('is_active', true)
            ->get();

        $categories = $this->accessibleCategoriesQuery($transaction->type)->get();

        return view('user.transactions.edit', compact(
            'transaction',
            'wallets',
            'categories'
        ));
    }

    // Memperbarui transaksi
    public function update(Request $request, Transaction $transaction)
    {
        // Memastikan transaksi milik User yang login
        $transaction = Transaction::where('user_id', Auth::id())
            ->findOrFail($transaction->id);

        if ($transaction->type === 'transfer') {
            return redirect()
                ->route('user.transactions.history')
                ->with('error', 'Transaksi transfer tidak dapat diedit melalui menu ini.');
        }

        $validated = $request->validate([
            'wallet_id' => 'required|integer',
            'category_id' => 'required|integer',
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|gt:0',
            'transaction_date' => 'required|date',
            'note' => 'nullable|string',
        ]);

        // Memastikan wallet milik User dan aktif
        $wallet = Wallet::where('user_id', Auth::id())
            ->where('is_active', true)
            ->findOrFail($validated['wallet_id']);

        // Memastikan kategori sesuai jenis transaksi
        $category = $this->accessibleCategoriesQuery($transaction->type)
            ->findOrFail($validated['category_id']);

        $transaction->update([
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
            'title' => $validated['title'],
            'amount' => $validated['amount'],
            'transaction_date' => $validated['transaction_date'],
            'note' => $validated['note'] ?? null,
        ]);

        return redirect()
            ->route('user.transactions.history')
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    // Menampilkan form transfer
    public function transferCreate()
    {
        $wallets = Wallet::where('user_id', Auth::id())
            ->where('is_active', true)
            ->get();

        return view('user.transactions.transfer.create', compact('wallets'));
    }

    // Menyimpan transfer
    public function transferStore(Request $request)
    {
        $validated = $request->validate([
            'wallet_id' => 'required|integer|different:destination_wallet_id',
            'destination_wallet_id' => 'required|integer',
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|gt:0',
            'transaction_date' => 'required|date',
            'note' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {

            $wallet = Wallet::where('user_id', Auth::id())
                ->where('is_active', true)
                ->lockForUpdate()
                ->findOrFail($validated['wallet_id']);

            $destinationWallet = Wallet::where('user_id', Auth::id())
                ->where('is_active', true)
                ->findOrFail($validated['destination_wallet_id']);

            if ($wallet->current_balance < $validated['amount']) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'amount' => 'Saldo wallet tidak mencukupi.',
                ]);
            }

            Transaction::create([
                'user_id' => Auth::id(),
                'wallet_id' => $wallet->id,
                'destination_wallet_id' => $destinationWallet->id,
                'category_id' => null,
                'type' => 'transfer',
                'title' => $validated['title'],
                'amount' => $validated['amount'],
                'transaction_date' => $validated['transaction_date'],
                'note' => $validated['note'] ?? null,
            ]);
        });

        return redirect()
            ->route('user.transactions.history')
            ->with('success', 'Transfer berhasil dilakukan.');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction = Transaction::where('user_id', Auth::id())
            ->findOrFail($transaction->id);

        DB::transaction(function () use ($transaction) {
            $transaction->delete();
        });

        return redirect()
            ->route('user.transactions.history')
            ->with('success', 'Transaksi berhasil dihapus.');
    }
}
