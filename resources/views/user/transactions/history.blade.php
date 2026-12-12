@extends('layouts.app')

@section('title', 'Transactions')
@section('page-heading', 'Transactions')

@section('content')

<div class="page-intro transaction-page-intro">
    <div>
        <h2>Riwayat Transaksi</h2>
        <p>Seluruh riwayat pemasukan dan pengeluaran kamu.</p>
    </div>

    <div class="transaction-add-actions">
        <a href="{{ route('user.income.create') }}" class="transaction-add-btn">
            <i data-lucide="plus"></i>
            <span>Pemasukan</span>
        </a>

        <a href="{{ route('user.expense.create') }}" class="transaction-expense-btn">
            <i data-lucide="minus"></i>
            <span>Pengeluaran</span>
        </a>

        <a href="{{ route('user.transfer.create') }}" class="transaction-transfer-btn">
            <i data-lucide="arrow-left-right"></i>
            <span>Transfer</span>
        </a>
    </div>

</div>

@if(session('success'))
<div class="alert-success transaction-alert">
    <i data-lucide="check-circle"></i>
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert-danger transaction-alert">
    <i data-lucide="alert-circle"></i>
    {{ session('error') }}
</div>
@endif

{{-- FILTER TRANSAKSI --}}

<div class="card transaction-filter-card">

    <form action="{{ route('user.transactions.history') }}" method="GET">

        <div class="transaction-filter-grid">

            <div class="admin-form-group">
                <label for="search">Cari Transaksi</label>
                <input
                    type="text"
                    id="search"
                    name="search"
                    placeholder="Cari judul transaksi..."
                    value="{{ request('search') }}">
            </div>

            <div class="admin-form-group">
                <label for="type">Jenis Transaksi</label>
                <select name="type" id="type">
                    <option value="">Semua Jenis</option>
                    <option value="income" @selected(request('type')==='income' )>
                        Pemasukan
                    </option>
                    <option value="expense" @selected(request('type')==='expense' )>
                        Pengeluaran
                    </option>
                    <option value="transfer" @selected(request('type')==='transfer' )>
                        Transfer
                    </option>
                </select>
            </div>

            <div class="admin-form-group">
                <label for="wallet_id">Wallet</label>
                <select name="wallet_id" id="wallet_id">
                    <option value="">Semua Wallet</option>

                    @foreach($wallets as $wallet)
                    <option
                        value="{{ $wallet->id }}"
                        @selected((string) request('wallet_id')===(string) $wallet->id)
                        >
                        {{ $wallet->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="admin-form-group">
                <label for="category_id">Kategori</label>
                <select name="category_id" id="category_id">
                    <option value="">Semua Kategori</option>

                    @foreach($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        @selected((string) request('category_id')===(string) $category->id)
                        >
                        {{ $category->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="admin-form-group">
                <label for="start_date">Dari Tanggal</label>
                <input
                    type="date"
                    name="start_date"
                    id="start_date"
                    value="{{ request('start_date') }}">
            </div>

            <div class="admin-form-group">
                <label for="end_date">Sampai Tanggal</label>
                <input
                    type="date"
                    name="end_date"
                    id="end_date"
                    value="{{ request('end_date') }}">
            </div>

            <div class="admin-form-group">
                <label for="sort_by">Urutkan Berdasarkan</label>
                <select name="sort_by" id="sort_by">
                    <option value="transaction_date"
                        @selected(request('sort_by', 'transaction_date' )==='transaction_date' )>
                        Tanggal
                    </option>
                    <option value="amount"
                        @selected(request('sort_by')==='amount' )>
                        Nominal
                    </option>
                </select>
            </div>

            <div class="admin-form-group">
                <label for="sort_order">Urutan</label>
                <select name="sort_order" id="sort_order">
                    <option value="desc"
                        @selected(request('sort_order', 'desc' )==='desc' )>
                        Terbaru / Terbesar
                    </option>
                    <option value="asc"
                        @selected(request('sort_order')==='asc' )>
                        Terlama / Terkecil
                    </option>
                </select>
            </div>

        </div>

        <div class="transaction-filter-actions">
            <button type="submit" class="transaction-search-btn">
                <i data-lucide="search"></i>
                Search
            </button>

            <a href="{{ route('user.transactions.history') }}"
                class="transaction-reset-btn">
                Reset Filter
            </a>
        </div>

    </form>

</div>

{{-- DAFTAR TRANSAKSI --}}

<div class="transaction-list-section">

    <div class="transaction-list-heading">
        <h3>Daftar Transaksi</h3>
        <span>{{ number_format($transactions->total()) }} Transaksi</span>
    </div>

    <div class="card transaction-table-card">

        @if($transactions->count() > 0)

        <div class="transaction-table-wrapper">
            <table class="transaction-table">

                <thead>
                    <tr>
                        <th>Transaksi</th>
                        <th>Kategori</th>
                        <th>Wallet</th>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Nominal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($transactions as $transaction)

                    <tr>
                        <td>
                            <div class="transaction-title-cell">
                                <div class="transaction-icon
                                        {{ $transaction->type }}">
                                    @if($transaction->type === 'income')
                                    <i data-lucide="arrow-down-left"></i>
                                    @elseif($transaction->type === 'expense')
                                    <i data-lucide="arrow-up-right"></i>
                                    @else
                                    <i data-lucide="arrow-left-right"></i>
                                    @endif
                                </div>

                                <div>
                                    <strong>{{ $transaction->title }}</strong>

                                    @if($transaction->note)
                                    <small>{{ $transaction->note }}</small>
                                    @endif
                                </div>
                            </div>
                        </td>

                        <td>
                            @if($transaction->category)
                            {{ $transaction->category->name }}
                            @else
                            <span class="transaction-muted">Transfer</span>
                            @endif
                        </td>

                        <td>
                            <div>{{ $transaction->wallet?->name ?? '-' }}</div>

                            @if($transaction->type === 'transfer')
                            <small class="transaction-destination">
                                <i data-lucide="arrow-right"></i>
                                {{ $transaction->destinationWallet?->name ?? '-' }}
                            </small>
                            @endif
                        </td>

                        <td>
                            {{ $transaction->transaction_date?->format('d M Y') ?? '-' }}
                        </td>

                        <td>
                            <span class="transaction-type-badge {{ $transaction->type }}">
                                @if($transaction->type === 'income')
                                Pemasukan
                                @elseif($transaction->type === 'expense')
                                Pengeluaran
                                @else
                                Transfer
                                @endif
                            </span>
                        </td>

                        <td>
                            <strong class="transaction-amount {{ $transaction->type }}">
                                @if($transaction->type === 'income')
                                +
                                @elseif($transaction->type === 'expense')
                                -
                                @else
                                -
                                @endif

                                Rp{{ number_format((float) $transaction->amount, 0, ',', '.') }}
                            </strong>
                        </td>

                        <td>
                            <div class="transaction-row-actions">

                                <a
                                    href="{{ route('user.transactions.show', $transaction->id) }}"
                                    class="transaction-action-btn"
                                    title="Detail">
                                    <i data-lucide="eye"></i>
                                </a>

                                @if($transaction->type !== 'transfer')
                                <a
                                    href="{{ route('user.transactions.edit', $transaction->id) }}"
                                    class="transaction-action-btn"
                                    title="Edit">
                                    <i data-lucide="pencil"></i>
                                </a>
                                @endif

                                <form
                                    action="{{ route('user.transactions.destroy', $transaction->id) }}"
                                    method="POST"
                                    data-confirm="Yakin ingin menghapus transaksi '{{ $transaction->title }}'?">
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="transaction-action-btn delete"
                                        title="Hapus">
                                        <i data-lucide="trash-2"></i>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                    @endforeach
                </tbody>

            </table>
        </div>

        <div class="transaction-pagination">
            {{ $transactions->links() }}
        </div>

        @else

        <div class="transaction-empty-state">
            <div class="transaction-empty-icon">
                <i data-lucide="receipt"></i>
            </div>

            <h3>Belum Ada Transaksi</h3>

            <p>
                Transaksi yang sesuai dengan filter kamu belum ditemukan.
            </p>

            @if(request()->hasAny([
            'search',
            'type',
            'wallet_id',
            'category_id',
            'start_date',
            'end_date'
            ]))
            <a href="{{ route('user.transactions.history') }}"
                class="transaction-reset-btn">
                Reset Filter
            </a>
            @endif
        </div>

        @endif

    </div>

</div>

@endsection

@push('styles')

<style>
    .transaction-page-intro {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    .transaction-add-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .transaction-add-btn,
    .transaction-expense-btn,
    .transaction-transfer-btn,
    .transaction-search-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 17px;
        border-radius: 10px;
        border: none;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s ease;
    }

    .transaction-add-btn,
    .transaction-search-btn {
        background: var(--aurora-gradient);
        color: #fff;
    }

    .transaction-expense-btn {
        background: #F43F5E;
        color: #fff;
    }

    .transaction-transfer-btn {
        background: var(--surface-secondary, #F1F5F9);
        color: var(--text-primary, #0F172A);
        border: 1px solid var(--border, #E2E8F0);
    }

    .transaction-add-btn:hover,
    .transaction-expense-btn:hover,
    .transaction-search-btn:hover,
    .transaction-transfer-btn:hover {
        transform: translateY(-2px);
    }

    .transaction-filter-card,
    .transaction-table-card {
        padding: 22px;
        border: 1px solid var(--border, #E2E8F0);
        border-radius: 16px;
        background: var(--surface, #fff);
    }

    .transaction-filter-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    @media (max-width: 1024px) {
        .transaction-filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 580px) {
        .transaction-filter-grid {
            grid-template-columns: 1fr;
        }

        .transaction-filter-card,
        .transaction-table-card {
            padding: 16px;
        }

        .transaction-table-card {
            padding: 0;
        }

        .transaction-add-actions {
            width: 100%;
        }

        .transaction-add-btn,
        .transaction-expense-btn,
        .transaction-transfer-btn {
            flex: 1;
        }
    }

    .transaction-filter-grid .admin-form-group {
        min-width: 0;
    }

    .transaction-filter-grid input,
    .transaction-filter-grid select {
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
        background: var(--surface-secondary);
        color: var(--text-primary);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 10px 12px;
        min-height: 44px;
    }

    .transaction-filter-actions {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-top: 20px;
    }

    .transaction-reset-btn {
        color: var(--primary, #4F46E5);
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
    }

    .transaction-list-section {
        margin-top: 26px;
    }

    .transaction-list-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }

    .transaction-list-heading h3 {
        margin: 0;
        color: var(--text-primary, #0F172A);
        font-size: 17px;
    }

    .transaction-list-heading span {
        color: var(--text-muted, #94A3B8);
        font-size: 12px;
    }

    .transaction-table-card {
        padding: 0;
        overflow: hidden;
    }

    .transaction-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .transaction-table {
        width: 100%;
        min-width: 900px;
        border-collapse: collapse;
    }

    .transaction-table th {
        padding: 16px;
        text-align: left;
        font-size: 12px;
        color: var(--text-muted, #94A3B8);
        background: var(--surface-secondary, #F1F5F9);
        border-bottom: 1px solid var(--border, #E2E8F0);
    }

    .transaction-table td {
        padding: 16px;
        color: var(--text-secondary, #64748B);
        font-size: 13px;
        border-bottom: 1px solid var(--border, #E2E8F0);
    }

    .transaction-table tbody tr:last-child td {
        border-bottom: none;
    }

    .transaction-table tbody tr:hover {
        background: var(--surface-secondary, #F1F5F9);
    }

    .transaction-title-cell {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 180px;
    }

    .transaction-title-cell strong {
        display: block;
        color: var(--text-primary, #0F172A);
    }

    .transaction-title-cell small,
    .transaction-destination {
        display: block;
        margin-top: 5px;
        color: var(--text-muted, #94A3B8);
        font-size: 11px;
    }

    .transaction-icon,
    .transaction-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        border-radius: 11px;
        background: var(--surface-secondary, #F1F5F9);
    }

    .transaction-icon.income {
        color: #10B981;
        background: #10B98118;
    }

    .transaction-icon.expense {
        color: #F43F5E;
        background: #F43F5E18;
    }

    .transaction-icon.transfer {
        color: #3B82F6;
        background: #3B82F618;
    }

    .transaction-type-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .transaction-type-badge.income {
        color: #10B981;
        background: #10B98118;
    }

    .transaction-type-badge.expense {
        color: #F43F5E;
        background: #F43F5E18;
    }

    .transaction-type-badge.transfer {
        color: #3B82F6;
        background: #3B82F618;
    }

    .transaction-amount {
        white-space: nowrap;
    }

    .transaction-amount.income {
        color: #10B981;
    }

    .transaction-amount.expense {
        color: #F43F5E;
    }

    .transaction-amount.transfer {
        color: #3B82F6;
    }

    .transaction-muted {
        color: var(--text-muted, #94A3B8);
    }

    .transaction-destination {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .transaction-row-actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .transaction-row-actions form {
        margin: 0;
    }

    .transaction-action-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: 1px solid var(--border, #E2E8F0);
        background: var(--surface-secondary, #F1F5F9);
        color: var(--text-secondary, #64748B);
        cursor: pointer;
        text-decoration: none;
        transition: .2s ease;
    }

    .transaction-action-btn:hover {
        color: var(--primary, #4F46E5);
        transform: translateY(-2px);
    }

    .transaction-action-btn.delete:hover {
        color: #F43F5E;
    }

    .transaction-pagination {
        padding: 18px 22px;
        border-top: 1px solid var(--border, #E2E8F0);
    }

    .transaction-empty-state {
        min-height: 215px;
        padding: 35px 20px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
    }

    .transaction-empty-icon {
        width: 50px;
        height: 50px;
        color: var(--text-muted, #94A3B8);
        margin-bottom: 14px;
    }

    .transaction-empty-state h3 {
        margin: 0 0 8px;
        color: var(--text-primary, #0F172A);
        font-size: 16px;
    }

    .transaction-empty-state p {
        margin: 0 0 15px;
        color: var(--text-secondary, #64748B);
        font-size: 13px;
    }

    .transaction-alert {
        margin-bottom: 18px;
    }

    [data-theme="dark"] .transaction-filter-card,
    [data-theme="dark"] .transaction-table-card {
        background: var(--surface);
        border-color: var(--border);
    }

    [data-theme="dark"] .transaction-table th {
        background: var(--surface-secondary);
        color: var(--text-muted);
    }

    [data-theme="dark"] .transaction-table td {
        border-color: var(--border);
    }

    [data-theme="dark"] .transaction-table tbody tr:hover {
        background: var(--surface-secondary);
    }

    [data-theme="dark"] .transaction-transfer-btn,
    [data-theme="dark"] .transaction-action-btn {
        background: var(--surface-secondary);
        color: var(--text-primary);
        border-color: var(--border);
    }

    [data-theme="dark"] .transaction-type-badge.income,
    [data-theme="dark"] .transaction-icon.income {
        background: #123D35;
    }

    [data-theme="dark"] .transaction-type-badge.expense,
    [data-theme="dark"] .transaction-icon.expense {
        background: #482332;
    }

    [data-theme="dark"] .transaction-type-badge.transfer,
    [data-theme="dark"] .transaction-icon.transfer {
        background: #1D3456;
    }
</style>

@endpush