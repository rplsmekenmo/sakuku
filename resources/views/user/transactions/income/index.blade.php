@extends('layouts.app')

@section('title', 'Daftar Pemasukan')
@section('page-heading', 'Transactions')

@section('content')

<div class="page-intro income-index-intro">
    <div>
        <h2>Daftar Pemasukan</h2>
        <p>Kelola seluruh pemasukan keuangan kamu.</p>
    </div>

    <a href="{{ route('user.income.create') }}" class="income-index-add-btn">
        <i data-lucide="plus"></i>
        Tambah Pemasukan
    </a>
</div>

@if(session('success'))
    <div class="income-index-alert success">
        <i data-lucide="check-circle"></i>
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="income-index-alert error">
        <i data-lucide="alert-circle"></i>
        {{ session('error') }}
    </div>
@endif

<div class="income-index-card">

    <div class="income-index-heading">
        <h3>Riwayat Pemasukan</h3>
        <span>{{ number_format($transactions->total()) }} Pemasukan</span>
    </div>

    <div class="income-index-table-wrapper">
        <table class="income-index-table">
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
                            <strong class="income-index-amount">
                                + Rp{{ number_format((float) $transaction->amount, 0, ',', '.') }}
                            </strong>
                        </td>
                        <td>{{ $transaction->transaction_date->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="income-index-empty">
                                <i data-lucide="wallet"></i>
                                <strong>Belum Ada Pemasukan</strong>
                                <span>Catat pemasukan pertama kamu.</span>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($transactions->hasPages())
        <div class="income-index-pagination">
            {{ $transactions->links() }}
        </div>
    @endif

</div>

<div class="income-index-back">
    <a href="{{ route('user.transactions.history') }}">
        <i data-lucide="arrow-left"></i>
        Kembali ke Riwayat Transaksi
    </a>
</div>

@endsection

@push('styles')
<style>
.income-index-intro {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
}

.income-index-add-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 17px;
    border-radius: 10px;
    background: var(--primary);
    color: #fff;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
}

.income-index-card {
    overflow: hidden;
    border: 1px solid var(--border);
    border-radius: 16px;
    background: var(--surface);
}

.income-index-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    border-bottom: 1px solid var(--border);
}

.income-index-heading h3 {
    margin: 0;
    color: var(--text-primary);
    font-size: 16px;
}

.income-index-heading span {
    color: var(--text-muted);
    font-size: 12px;
}

.income-index-table-wrapper {
    overflow-x: auto;
}

.income-index-table {
    width: 100%;
    min-width: 650px;
    border-collapse: collapse;
}

.income-index-table th {
    padding: 15px;
    text-align: left;
    background: var(--surface-secondary);
    color: var(--text-muted);
    font-size: 12px;
}

.income-index-table td {
    padding: 15px;
    border-bottom: 1px solid var(--border);
    color: var(--text-secondary);
    font-size: 13px;
}

.income-index-table tbody tr:last-child td {
    border-bottom: none;
}

.income-index-table strong {
    color: var(--text-primary);
}

.income-index-amount {
    color: #10B981 !important;
    white-space: nowrap;
}

.income-index-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 9px;
    padding: 35px;
    color: var(--text-muted);
}

.income-index-empty i {
    width: 30px;
    height: 30px;
}

.income-index-empty strong {
    color: var(--text-primary);
}

.income-index-alert {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 13px 16px;
    margin-bottom: 18px;
    border-radius: 10px;
    font-size: 13px;
}

.income-index-alert.success {
    color: #10B981;
    background: #10B98118;
}

.income-index-alert.error {
    color: #F43F5E;
    background: #F43F5E18;
}

.income-index-pagination {
    padding: 18px;
    border-top: 1px solid var(--border);
}

.income-index-back {
    margin-top: 20px;
}

.income-index-back a {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--primary);
    font-size: 13px;
    text-decoration: none;
}

.income-index-table tbody tr:hover {
    background: var(--surface-secondary);
}

@media(max-width: 600px) {
    .income-index-heading {
        align-items: flex-start;
        gap: 10px;
    }

    .income-index-add-btn {
        width: 100%;
        justify-content: center;
    }
}
</style>
@endpush