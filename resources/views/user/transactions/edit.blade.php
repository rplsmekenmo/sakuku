@extends('layouts.app')

@section('title', 'Edit Transaksi')
@section('page-heading', 'Transactions')

@section('content')

@php
    $typeConfig = [
        'income' => [
            'label' => 'Pemasukan',
            'icon' => 'trending-up',
            'class' => 'income',
        ],
        'expense' => [
            'label' => 'Pengeluaran',
            'icon' => 'trending-down',
            'class' => 'expense',
        ],
    ];

    $config = $typeConfig[$transaction->type];
@endphp

<div class="page-intro">
    <div>
        <h2>Edit Transaksi</h2>
        <p>Perbarui informasi transaksi keuangan kamu.</p>
    </div>

    <a href="{{ route('user.transactions.show', $transaction->id) }}" class="edit-transaction-back">
        <i data-lucide="arrow-left"></i>
        Kembali
    </a>
</div>

<div class="edit-transaction-card">

    <div class="edit-transaction-header">
        <div class="edit-transaction-icon edit-transaction-icon-{{ $config['class'] }}">
            <i data-lucide="{{ $config['icon'] }}"></i>
        </div>

        <div>
            <h3>Informasi Transaksi</h3>
            <p>Ubah informasi transaksi sesuai kebutuhan.</p>
        </div>
    </div>

    <div class="edit-transaction-type">
        <span>Jenis Transaksi</span>

        <strong class="edit-transaction-badge edit-transaction-badge-{{ $config['class'] }}">
            {{ $config['label'] }}
        </strong>
    </div>

    @if ($errors->any())
        <div class="edit-transaction-error">
            <i data-lucide="alert-circle"></i>

            <div>
                <strong>Transaksi belum dapat diperbarui.</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form action="{{ route('user.transactions.update', $transaction->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="edit-transaction-grid">

            <div class="edit-transaction-group full-width">
                <label for="title">Judul Transaksi</label>

                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title', $transaction->title) }}"
                    placeholder="Masukkan judul transaksi"
                    required
                >

                @error('title')
                    <small class="edit-transaction-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="edit-transaction-group">
                <label for="wallet_id">Wallet</label>

                <select name="wallet_id" id="wallet_id" required>
                    <option value="">Pilih Wallet</option>

                    @foreach ($wallets as $wallet)
                        <option
                            value="{{ $wallet->id }}"
                            @selected(old('wallet_id', $transaction->wallet_id) == $wallet->id)
                        >
                            {{ $wallet->name }}
                        </option>
                    @endforeach
                </select>

                @error('wallet_id')
                    <small class="edit-transaction-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="edit-transaction-group">
                <label for="category_id">Kategori</label>

                <select name="category_id" id="category_id" required>
                    <option value="">Pilih Kategori</option>

                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            @selected(old('category_id', $transaction->category_id) == $category->id)
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                @error('category_id')
                    <small class="edit-transaction-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="edit-transaction-group">
                <label for="amount">Nominal Transaksi</label>

                <div class="edit-transaction-amount">
                    <span>Rp</span>

                    <input
                        type="number"
                        id="amount"
                        name="amount"
                        value="{{ old('amount', $transaction->amount) }}"
                        placeholder="0"
                        min="0.01"
                        step="0.01"
                        required
                    >
                </div>

                @error('amount')
                    <small class="edit-transaction-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="edit-transaction-group">
                <label for="transaction_date">Tanggal Transaksi</label>

                <input
                    type="date"
                    id="transaction_date"
                    name="transaction_date"
                    value="{{ old('transaction_date', $transaction->transaction_date->format('Y-m-d')) }}"
                    required
                >

                @error('transaction_date')
                    <small class="edit-transaction-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="edit-transaction-group full-width">
                <label for="note">
                    Catatan <span>(Opsional)</span>
                </label>

                <textarea
                    id="note"
                    name="note"
                    rows="4"
                    placeholder="Tambahkan catatan jika diperlukan..."
                >{{ old('note', $transaction->note) }}</textarea>

                @error('note')
                    <small class="edit-transaction-field-error">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <div class="edit-transaction-info">
            <i data-lucide="info"></i>

            <p>
                Pastikan seluruh informasi sudah benar sebelum menyimpan perubahan.
                Perubahan nominal, wallet, dan tanggal akan memengaruhi perhitungan saldo.
            </p>
        </div>

        <div class="edit-transaction-actions">

            <a
                href="{{ route('user.transactions.show', $transaction->id) }}"
                class="edit-transaction-cancel"
            >
                Batal
            </a>

            <button type="submit" class="edit-transaction-submit">
                <i data-lucide="save"></i>
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>

@endsection

@push('styles')
<style>
    .edit-transaction-back {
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

    .edit-transaction-back:hover {
        border-color: var(--primary);
        color: var(--primary);
    }

    .edit-transaction-card {
        max-width: 850px;
        padding: 26px;
        border: 1px solid var(--border);
        border-radius: 16px;
        background: var(--surface);
    }

    .edit-transaction-header {
        display: flex;
        align-items: center;
        gap: 14px;
        padding-bottom: 22px;
        margin-bottom: 22px;
        border-bottom: 1px solid var(--border);
    }

    .edit-transaction-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        border-radius: 12px;
    }

    .edit-transaction-icon-income {
        color: #10B981;
        background: #10B98118;
    }

    .edit-transaction-icon-expense {
        color: #F43F5E;
        background: #F43F5E18;
    }

    .edit-transaction-header h3 {
        margin: 0 0 5px;
        color: var(--text-primary);
        font-size: 17px;
    }

    .edit-transaction-header p {
        margin: 0;
        color: var(--text-secondary);
        font-size: 12px;
    }

    .edit-transaction-type {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px;
        margin-bottom: 22px;
        border: 1px solid var(--border);
        border-radius: 10px;
        background: var(--surface-secondary);
    }

    .edit-transaction-type > span {
        color: var(--text-secondary);
        font-size: 13px;
    }

    .edit-transaction-badge {
        padding: 6px 11px;
        border-radius: 8px;
        font-size: 12px;
    }

    .edit-transaction-badge-income {
        color: #10B981;
        background: #10B98118;
    }

    .edit-transaction-badge-expense {
        color: #F43F5E;
        background: #F43F5E18;
    }

    .edit-transaction-error {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px;
        margin-bottom: 22px;
        border: 1px solid #F43F5E55;
        border-radius: 10px;
        background: #F43F5E12;
        color: #F43F5E;
        font-size: 13px;
    }

    .edit-transaction-error ul {
        margin: 8px 0 0;
        padding-left: 18px;
    }

    .edit-transaction-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px 18px;
    }

    .edit-transaction-group {
        display: flex;
        flex-direction: column;
        gap: 9px;
        min-width: 0;
    }

    .edit-transaction-group.full-width {
        grid-column: 1 / -1;
    }

    .edit-transaction-group label {
        color: var(--text-secondary);
        font-size: 13px;
        font-weight: 600;
    }

    .edit-transaction-group label span {
        color: var(--text-muted);
        font-weight: 400;
    }

    .edit-transaction-group input,
    .edit-transaction-group select,
    .edit-transaction-group textarea {
        width: 100%;
        box-sizing: border-box;
        padding: 12px 14px;
        border: 1px solid var(--border);
        border-radius: 10px;
        outline: none;
        background: var(--surface-secondary);
        color: var(--text-primary);
        font-family: inherit;
        font-size: 13px;
        transition: 0.2s ease;
    }

    .edit-transaction-group input:focus,
    .edit-transaction-group select:focus,
    .edit-transaction-group textarea:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
    }

    .edit-transaction-group textarea {
        min-height: 100px;
        resize: vertical;
    }

    .edit-transaction-amount {
        display: flex;
        align-items: center;
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 10px;
        background: var(--surface-secondary);
    }

    .edit-transaction-amount span {
        padding-left: 14px;
        color: var(--text-muted);
        font-size: 13px;
        font-weight: 600;
    }

    .edit-transaction-amount input {
        border: none;
        background: transparent;
        box-shadow: none !important;
    }

    .edit-transaction-field-error {
        color: #F43F5E;
        font-size: 11px;
    }

    .edit-transaction-info {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 14px;
        margin-top: 24px;
        border: 1px solid #3B82F644;
        border-radius: 10px;
        background: #3B82F610;
        color: #60A5FA;
    }

    .edit-transaction-info i {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
    }

    .edit-transaction-info p {
        margin: 0;
        font-size: 12px;
        line-height: 1.6;
    }

    .edit-transaction-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 28px;
        padding-top: 22px;
        border-top: 1px solid var(--border);
    }

    .edit-transaction-submit,
    .edit-transaction-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 18px;
        border-radius: 10px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: 0.2s ease;
    }

    .edit-transaction-submit {
        border: none;
        background: var(--aurora-gradient);
        color: #FFFFFF;
    }

    .edit-transaction-submit:hover {
        background: var(--primary-hover);
        transform: translateY(-2px);
    }

    .edit-transaction-cancel {
        border: 1px solid var(--border);
        background: var(--surface-secondary);
        color: var(--text-primary);
    }

    .edit-transaction-cancel:hover {
        border-color: var(--primary);
        color: var(--primary);
    }

    @media (max-width: 600px) {
        .edit-transaction-card {
            padding: 18px;
        }

        .edit-transaction-grid {
            grid-template-columns: 1fr;
        }

        .edit-transaction-group.full-width {
            grid-column: auto;
        }

        .edit-transaction-actions {
            flex-direction: column-reverse;
        }

        .edit-transaction-submit,
        .edit-transaction-cancel {
            width: 100%;
            box-sizing: border-box;
        }
    }
</style>
@endpush