@extends('layouts.app')

@section('title', 'Daftar Pengeluaran')
@section('page-heading', 'Transactions')

@section('content')

<div class="page-intro expense-index-intro">
    <div>
        <h2>Daftar Pengeluaran</h2>
        <p>Kelola seluruh pengeluaran keuangan kamu.</p>
    </div>

    <a href="{{ route('user.expense.create') }}" class="expense-index-add-btn">
        <i data-lucide="plus"></i>
        Tambah Pengeluaran
    </a>
</div>

@if(session('success'))
    <div class="expense-index-alert success">
        <i data-lucide="check-circle"></i>
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="expense-index-alert error">
        <i data-lucide="alert-circle"></i>
        {{ session('error') }}
    </div>
@endif

<div class="expense-index-card">

    <div class="expense-index-heading">
        <h3>Riwayat Pengeluaran</h3>
        <span>{{ number_format($transactions->total()) }} Pengeluaran</span>
    </div>

    <div class="expense-index-table-wrapper">
        <table class="expense-index-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Wallet</th>
                    <th>Kategori</th>
                    <th>Nominal</th>
                    <th>Tanggal</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($transactions as $transaction)
                    <tr>
                        <td>{{ $transactions->firstItem() + $loop->index }}</td>
                        <td>
                            <strong>{{ $transaction->title }}</strong>
                        </td>
                        <td>{{ $transaction->wallet?->name ?? '-' }}</td>
                        <td>{{ $transaction->category?->name ?? '-' }}</td>
                        <td>
                            <strong class="expense-index-amount">
                                - Rp{{ number_format((float) $transaction->amount, 0, ',', '.') }}
                            </strong>
                        </td>
                        <td>{{ $transaction->transaction_date->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="expense-index-empty">
                                <i data-lucide="wallet"></i>
                                <strong>Belum Ada Pengeluaran</strong>
                                <span>Catat pengeluaran pertama kamu.</span>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($transactions->hasPages())
        <div class="expense-index-pagination">
            {{ $transactions->links() }}
        </div>
    @endif

</div>

<div class="expense-index-back">
    <a href="{{ route('user.transactions.history') }}">
        <i data-lucide="arrow-left"></i>
        Kembali ke Riwayat Transaksi
    </a>
</div>

@endsection

@push('styles')
<style>
.expense-index-intro {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
}

.expense-index-add-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 17px;
    border-radius: 10px;
    background: #F43F5E;
    color: #fff;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
}

.expense-index-card {
    overflow: hidden;
    border: 1px solid var(--border);
    border-radius: 16px;
    background: var(--surface);
}

.expense-index-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    border-bottom: 1px solid var(--border);
}

.expense-index-heading h3 {
    margin: 0;
    color: var(--text-primary);
    font-size: 16px;
}

.expense-index-heading span {
    color: var(--text-muted);
    font-size: 12px;
}

.expense-index-table-wrapper {
    overflow-x: auto;
}

.expense-index-table {
    width: 100%;
    min-width: 650px;
    border-collapse: collapse;
}

.expense-index-table th {
    padding: 15px;
    text-align: left;
    background: var(--surface-secondary);
    color: var(--text-muted);
    font-size: 12px;
}

.expense-index-table td {
    padding: 15px;
    border-bottom: 1px solid var(--border);
    color: var(--text-secondary);
    font-size: 13px;
}

.expense-index-table tbody tr:last-child td {
    border-bottom: none;
}

.expense-index-table strong {
    color: var(--text-primary);
}

.expense-index-amount {
    color: #F43F5E !important;
    white-space: nowrap;
}

.expense-index-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 9px;
    padding: 35px;
    color: var(--text-muted);
}

.expense-index-empty i {
    width: 30px;
    height: 30px;
}

.expense-index-empty strong {
    color: var(--text-primary);
}

.expense-index-alert {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 13px 16px;
    margin-bottom: 18px;
    border-radius: 10px;
    font-size: 13px;
}

.expense-index-alert.success {
    color: #10B981;
    background: #10B98118;
}

.expense-index-alert.error {
    color: #F43F5E;
    background: #F43F5E18;
}

.expense-index-pagination {
    padding: 18px;
    border-top: 1px solid var(--border);
}

.expense-index-back {
    margin-top: 20px;
}

.expense-index-back a {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--primary);
    font-size: 13px;
    text-decoration: none;
}

.expense-index-table tbody tr:hover {
    background: var(--surface-secondary);
}

@media(max-width: 600px) {
    .expense-index-heading {
        align-items: flex-start;
        gap: 10px;
    }

    .expense-index-add-btn {
        width: 100%;
        justify-content: center;
    }
}
</style>
@endpush
