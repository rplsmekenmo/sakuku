@extends('layouts.app')

@section('title', 'Detail Wallet - ' . $wallet->name)

@section('page-heading', 'Detail Wallet')

@section('content')
@php
    $currencyPrefix = $wallet->currency === 'USD' ? '$' : ($wallet->currency === 'IDR' ? 'Rp' : $wallet->currency);
    $typeLabel = match ($wallet->type) {
        'cash' => 'Tunai',
        'bank' => 'Bank',
        'e_wallet' => 'E-Wallet',
        default => ucfirst($wallet->type),
    };
@endphp

<div class="wallet-page">

    <div class="page-title">
        <div>
            <h1>{{ $wallet->name }}</h1>
            <p>Informasi saldo dan aktivitas transaksi untuk wallet ini.</p>
        </div>

        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="{{ route('user.wallets.index') }}" class="btn-secondary">
                <i data-lucide="arrow-left"></i>
                Kembali
            </a>

            <a href="{{ route('user.wallets.edit', $wallet->id) }}" class="btn-primary">
                <i data-lucide="pencil"></i>
                Edit Wallet
            </a>
        </div>
    </div>

    <div class="wallet-detail-grid">

        <div class="aurora-wallet-card {{ $wallet->is_active ? '' : 'is-inactive' }}"
             style="--card-accent: {{ $wallet->color ?? '#7C4DFF' }}">
            <div class="aurora-wallet-card-top">
                <span class="aurora-wallet-chip">
                    <i data-lucide="{{ $wallet->icon ?: 'wallet' }}"></i>
                    {{ $typeLabel }} · {{ $wallet->currency }}
                </span>

                <span class="aurora-wallet-status-pill">
                    {{ $wallet->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>

            <div class="aurora-wallet-card-body">
                <span>Saldo Saat Ini</span>
                <h2 class="financial-number">
                    {{ $currencyPrefix }} {{ number_format($wallet->current_balance, 0, ',', '.') }}
                </h2>
            </div>

            <div class="aurora-wallet-card-footer">
                <span style="font-size: 12px; opacity: 0.9;">
                    Saldo Awal: {{ $currencyPrefix }} {{ number_format($wallet->initial_balance, 0, ',', '.') }}
                </span>
                <span style="font-size: 12px; opacity: 0.9;">
                    Dibuat {{ $wallet->created_at?->format('d M Y') }}
                </span>
            </div>
        </div>

        <div class="wallet-stat-stack">
            <div class="card">
                <div class="report-card-icon" style="background: var(--income-light); color: var(--income);">
                    <i data-lucide="trending-up"></i>
                </div>
                <p style="font-size: 12.5px; margin-bottom: 6px;">Total Pemasukan</p>
                <h3 class="financial-number" style="color: var(--income);">
                    + {{ $currencyPrefix }} {{ number_format($incomeTotal, 0, ',', '.') }}
                </h3>
            </div>

            <div class="card">
                <div class="report-card-icon" style="background: var(--expense-light); color: var(--expense);">
                    <i data-lucide="trending-down"></i>
                </div>
                <p style="font-size: 12.5px; margin-bottom: 6px;">Total Pengeluaran</p>
                <h3 class="financial-number" style="color: var(--expense);">
                    - {{ $currencyPrefix }} {{ number_format($expenseTotal, 0, ',', '.') }}
                </h3>
            </div>
        </div>

    </div>

    <div class="wallet-section">
        <div class="section-header">
            <h3>Riwayat Transaksi Wallet</h3>
            <span class="transaction-count">{{ $transactions->total() }} Transaksi</span>
        </div>

        @if ($transactions->count() > 0)
            <div class="transaction-table-wrapper">
                <table class="transaction-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Jenis</th>
                            <th class="amount">Nominal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transactions as $transaction)
                            <tr>
                                <td>{{ $transaction->transaction_date?->format('d M Y') }}</td>
                                <td><strong>{{ $transaction->title }}</strong></td>
                                <td>
                                    @if ($transaction->type === 'transfer')
                                        Transfer ({{ $transaction->wallet_id === $wallet->id ? 'Keluar' : 'Masuk' }})
                                    @else
                                        {{ $transaction->category?->name ?? '-' }}
                                    @endif
                                </td>
                                <td>
                                    <span class="transaction-type-badge {{ $transaction->type }}">
                                        {{ ucfirst($transaction->type) }}
                                    </span>
                                </td>
                                <td class="amount">
                                    {{ $currencyPrefix }} {{ number_format((float) $transaction->amount, 0, ',', '.') }}
                                </td>
                                <td>
                                    <a href="{{ route('user.transactions.show', $transaction->id) }}" class="action-detail">
                                        Detail
                                    </a>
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
            <div class="card wallet-empty">
                <i data-lucide="receipt" class="empty-icon"></i>
                <h3>Belum Ada Transaksi</h3>
                <p>Transaksi yang menggunakan wallet ini akan tampil di sini.</p>
            </div>
        @endif
    </div>

</div>

@endsection
