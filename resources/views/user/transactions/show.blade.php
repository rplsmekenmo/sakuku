@extends('layouts.app')

@section('title', 'Detail Transaksi')
@section('page-heading', 'Transactions')

@section('content')

@php
    $typeConfig = [
        'income' => [
            'label' => 'Pemasukan',
            'icon' => 'trending-up',
            'prefix' => '+',
        ],
        'expense' => [
            'label' => 'Pengeluaran',
            'icon' => 'trending-down',
            'prefix' => '-',
        ],
        'transfer' => [
            'label' => 'Transfer',
            'icon' => 'arrow-left-right',
            'prefix' => '',
        ],
    ];

    $config = $typeConfig[$transaction->type];
@endphp

<div class="page-intro transaction-detail-intro">
    <div>
        <h2>Detail Transaksi</h2>
        <p>Lihat informasi lengkap transaksi keuangan kamu.</p>
    </div>

    <a href="{{ route('user.transactions.history') }}" class="transaction-detail-back">
        <i data-lucide="arrow-left"></i>
        Kembali
    </a>
</div>

<div class="transaction-detail-card">

    <div class="transaction-detail-top">
        <div class="transaction-detail-icon transaction-detail-icon-{{ $transaction->type }}">
            <i data-lucide="{{ $config['icon'] }}"></i>
        </div>

        <div>
            <span class="transaction-detail-type">
                {{ $config['label'] }}
            </span>

            <h3>{{ $transaction->title }}</h3>

            <span class="transaction-detail-date">
                {{ $transaction->transaction_date->format('d F Y') }}
            </span>
        </div>
    </div>

    <div class="transaction-detail-amount transaction-detail-amount-{{ $transaction->type }}">
        {{ $config['prefix'] }}Rp{{ number_format((float) $transaction->amount, 0, ',', '.') }}
    </div>

    <div class="transaction-detail-divider"></div>

    <div class="transaction-detail-information">

        <div class="transaction-detail-item">
            <span>Jenis Transaksi</span>
            <strong>{{ $config['label'] }}</strong>
        </div>

        <div class="transaction-detail-item">
            <span>Judul Transaksi</span>
            <strong>{{ $transaction->title }}</strong>
        </div>

        <div class="transaction-detail-item">
            <span>Tanggal</span>
            <strong>{{ $transaction->transaction_date->format('d-m-Y') }}</strong>
        </div>

        @if ($transaction->type === 'transfer')

            <div class="transaction-detail-item">
                <span>Dari Wallet</span>
                <strong>{{ $transaction->wallet?->name ?? '-' }}</strong>
            </div>

            <div class="transaction-detail-item">
                <span>Ke Wallet</span>
                <strong>{{ $transaction->destinationWallet?->name ?? '-' }}</strong>
            </div>

        @else

            <div class="transaction-detail-item">
                <span>Wallet</span>
                <strong>{{ $transaction->wallet?->name ?? '-' }}</strong>
            </div>

            <div class="transaction-detail-item">
                <span>Kategori</span>
                <strong>{{ $transaction->category?->name ?? '-' }}</strong>
            </div>

        @endif

        <div class="transaction-detail-item full-width">
            <span>Catatan</span>
            <strong>{{ $transaction->note ?: 'Tidak ada catatan.' }}</strong>
        </div>

        <div class="transaction-detail-item">
            <span>ID Transaksi</span>
            <strong>#{{ $transaction->id }}</strong>
        </div>

        <div class="transaction-detail-item">
            <span>Dibuat Pada</span>
            <strong>{{ $transaction->created_at->format('d-m-Y H:i') }}</strong>
        </div>

    </div>

    <div class="transaction-detail-actions">

        @if ($transaction->type !== 'transfer')
            <a href="{{ route('user.transactions.edit', $transaction->id) }}" class="transaction-detail-edit">
                <i data-lucide="pencil"></i>
                Edit Transaksi
            </a>
        @endif

        <form
            action="{{ route('user.transactions.destroy', $transaction->id) }}"
            method="POST"
            data-confirm="Apakah kamu yakin ingin menghapus transaksi ini?"
        >
            @csrf
            @method('DELETE')

            <button type="submit" class="transaction-detail-delete">
                <i data-lucide="trash-2"></i>
                Hapus Transaksi
            </button>
        </form>

    </div>

</div>

@endsection

@push('styles')
<style>
    .transaction-detail-intro {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .transaction-detail-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 15px;
        border: 1px solid var(--border);
        border-radius: 10px;
        background: var(--surface);
        color: var(--text-primary);
        font-size: 13px;
        text-decoration: none;
        transition: 0.2s ease;
    }

    .transaction-detail-back:hover {
        border-color: var(--primary);
        color: var(--primary);
    }

    .transaction-detail-card {
        max-width: 850px;
        padding: 28px;
        border: 1px solid var(--border);
        border-radius: 16px;
        background: var(--surface);
    }

    .transaction-detail-top {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .transaction-detail-icon {
        width: 54px;
        height: 54px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 14px;
    }

    .transaction-detail-icon-income {
        color: #10B981;
        background: #10B98118;
    }

    .transaction-detail-icon-expense {
        color: #F43F5E;
        background: #F43F5E18;
    }

    .transaction-detail-icon-transfer {
        color: #3B82F6;
        background: #3B82F618;
    }

    .transaction-detail-icon i {
        width: 25px;
        height: 25px;
    }

    .transaction-detail-type {
        color: var(--text-muted);
        font-size: 12px;
    }

    .transaction-detail-top h3 {
        margin: 5px 0;
        color: var(--text-primary);
        font-size: 18px;
    }

    .transaction-detail-date {
        color: var(--text-secondary);
        font-size: 12px;
    }

    .transaction-detail-amount {
        margin: 30px 0;
        font-size: 32px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .transaction-detail-amount-income {
        color: #10B981;
    }

    .transaction-detail-amount-expense {
        color: #F43F5E;
    }

    .transaction-detail-amount-transfer {
        color: #3B82F6;
    }

    .transaction-detail-divider {
        height: 1px;
        margin-bottom: 22px;
        background: var(--border);
    }

    .transaction-detail-information {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }

    .transaction-detail-item {
        display: flex;
        flex-direction: column;
        gap: 7px;
        min-width: 0;
    }

    .transaction-detail-item.full-width {
        grid-column: 1 / -1;
    }

    .transaction-detail-item span {
        color: var(--text-muted);
        font-size: 12px;
    }

    .transaction-detail-item strong {
        color: var(--text-primary);
        font-size: 13px;
        overflow-wrap: anywhere;
    }

    .transaction-detail-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 28px;
        padding-top: 22px;
        border-top: 1px solid var(--border);
    }

    .transaction-detail-actions form {
        margin: 0;
    }

    .transaction-detail-edit,
    .transaction-detail-delete {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 16px;
        border-radius: 10px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: 0.2s ease;
    }

    .transaction-detail-edit {
        border: none;
        background: var(--aurora-gradient);
        color: #FFFFFF;
    }

    .transaction-detail-edit:hover {
        background: var(--primary-hover);
        transform: translateY(-2px);
    }

    .transaction-detail-delete {
        border: 1px solid #F43F5E55;
        background: #F43F5E12;
        color: #F43F5E;
    }

    .transaction-detail-delete:hover {
        background: #F43F5E22;
        transform: translateY(-2px);
    }

    @media (max-width: 600px) {
        .transaction-detail-card {
            padding: 20px;
        }

        .transaction-detail-information {
            grid-template-columns: 1fr;
        }

        .transaction-detail-item.full-width {
            grid-column: auto;
        }

        .transaction-detail-amount {
            font-size: 26px;
        }

        .transaction-detail-actions {
            flex-direction: column;
        }

        .transaction-detail-actions form,
        .transaction-detail-edit,
        .transaction-detail-delete {
            width: 100%;
            box-sizing: border-box;
        }
    }
</style>
@endpush