@extends('layouts.app')

@section('title', 'Tambah Pemasukan')
@section('page-heading', 'Transactions')

@section('content')

<div class="page-intro">
    <h2>Tambah Pemasukan</h2>
    <p>Catat pemasukan keuangan kamu.</p>
</div>

<div class="income-form-card">

    <div class="income-form-header">
        <div class="income-form-icon">
            <i data-lucide="trending-up"></i>
        </div>
        <div>
            <h3>Informasi Pemasukan</h3>
            <p>Lengkapi informasi pemasukan kamu.</p>
        </div>
    </div>

    @if ($errors->any())
    <div class="income-error-alert">
        <i data-lucide="alert-circle"></i>
        <div>
            <strong>Periksa kembali data kamu.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    <form action="{{ route('user.income.store') }}" method="POST">
        @csrf

        <div class="income-form-grid">

            <div class="income-form-group full-width">
                <label for="title">Judul Pemasukan</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    placeholder="Contoh: Gaji bulanan"
                    value="{{ old('title') }}"
                    required>
                @error('title')
                <small class="income-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="income-form-group">
                <label for="wallet_id">Wallet</label>
                <select name="wallet_id" id="wallet_id" required>
                    <option value="">Pilih Wallet</option>

                    @foreach ($wallets as $wallet)
                    <option
                        value="{{ $wallet->id }}"
                        @selected(old('wallet_id')==$wallet->id)
                        >
                        {{ $wallet->name }}
                    </option>
                    @endforeach
                </select>
                @error('wallet_id')
                <small class="income-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="income-form-group">
                <label for="category_id">Kategori</label>
                <select name="category_id" id="category_id" required>
                    <option value="">Pilih Kategori</option>

                    @foreach ($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        @selected(old('category_id')==$category->id)
                        >
                        {{ $category->name }}
                    </option>
                    @endforeach
                </select>
                @error('category_id')
                <small class="income-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="income-form-group">
                <label for="amount">Nominal Pemasukan</label>
                <div class="income-amount-wrapper">
                    <span>Rp</span>
                    <input
                        type="number"
                        id="amount"
                        name="amount"
                        placeholder="0"
                        value="{{ old('amount') }}"
                        min="0.01"
                        step="0.01"
                        required>
                </div>
                @error('amount')
                <small class="income-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="income-form-group">
                <label for="transaction_date">Tanggal Pemasukan</label>
                <input
                    type="date"
                    id="transaction_date"
                    name="transaction_date"
                    value="{{ old('transaction_date', now()->toDateString()) }}"
                    required>
                @error('transaction_date')
                <small class="income-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="income-form-group full-width">
                <label for="note">Catatan <span>(Opsional)</span></label>
                <textarea
                    id="note"
                    name="note"
                    rows="4"
                    placeholder="Tambahkan catatan jika diperlukan...">{{ old('note') }}</textarea>
                @error('note')
                <small class="income-field-error">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <div class="income-form-actions">
            <a href="{{ route('user.transactions.history') }}" class="income-cancel-btn">
                Batal
            </a>

            <button type="submit" class="income-submit-btn">
                <i data-lucide="save"></i>
                Simpan Pemasukan
            </button>
        </div>

    </form>

</div>

@endsection

@push('styles')

<style>
    .income-form-card {
        max-width: 850px;
        padding: 26px;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 16px;
    }

    .income-form-header {
        display: flex;
        align-items: center;
        gap: 14px;
        padding-bottom: 22px;
        margin-bottom: 24px;
        border-bottom: 1px solid var(--border);
    }

    .income-form-icon {
        width: 46px;
        height: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        color: #10B981;
        background: #10B98118;
    }

    .income-form-header h3 {
        margin: 0 0 5px;
        color: var(--text-primary);
        font-size: 17px;
    }

    .income-form-header p {
        margin: 0;
        color: var(--text-secondary);
        font-size: 12px;
    }

    .income-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px 18px;
    }

    .income-form-group {
        display: flex;
        flex-direction: column;
        gap: 9px;
        min-width: 0;
    }

    .income-form-group.full-width {
        grid-column: 1 / -1;
    }

    .income-form-group label {
        color: var(--text-secondary);
        font-size: 13px;
        font-weight: 600;
    }

    .income-form-group label span {
        color: var(--text-muted);
        font-weight: 400;
    }

    .income-form-group input,
    .income-form-group select,
    .income-form-group textarea {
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
        transition: .2s ease;
    }

    .income-form-group input:focus,
    .income-form-group select:focus,
    .income-form-group textarea:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, .12);
    }

    .income-form-group textarea {
        resize: vertical;
        min-height: 100px;
    }

    .income-amount-wrapper {
        display: flex;
        align-items: center;
        border: 1px solid var(--border);
        border-radius: 10px;
        background: var(--surface-secondary);
        overflow: hidden;
    }

    .income-amount-wrapper span {
        padding-left: 14px;
        color: var(--text-muted);
        font-size: 13px;
        font-weight: 600;
    }

    .income-amount-wrapper input {
        border: none;
        background: transparent;
        box-shadow: none !important;
    }

    .income-error-alert {
        display: flex;
        gap: 12px;
        padding: 14px;
        margin-bottom: 22px;
        border: 1px solid #F43F5E55;
        border-radius: 10px;
        background: #F43F5E12;
        color: #F43F5E;
        font-size: 13px;
    }

    .income-error-alert ul {
        margin: 8px 0 0;
        padding-left: 18px;
    }

    .income-field-error {
        color: #F43F5E;
        font-size: 11px;
    }

    .income-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 28px;
        padding-top: 22px;
        border-top: 1px solid var(--border);
    }

    .income-submit-btn,
    .income-cancel-btn {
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
        transition: .2s ease;
    }

    .income-submit-btn {
        border: none;
        background: var(--aurora-gradient);
        color: #fff;
    }

    .income-cancel-btn {
        border: 1px solid var(--border);
        background: var(--surface-secondary);
        color: var(--text-primary);
    }

    .income-submit-btn:hover,
    .income-cancel-btn:hover {
        transform: translateY(-2px);
    }

    @media(max-width: 600px) {
        .income-form-card {
            padding: 18px;
        }

        .income-form-grid {
            grid-template-columns: 1fr;
        }

        .income-form-group.full-width {
            grid-column: auto;
        }

        .income-form-actions {
            flex-direction: column-reverse;
        }

        .income-submit-btn,
        .income-cancel-btn {
            width: 100%;
        }
    }
</style>

@endpush