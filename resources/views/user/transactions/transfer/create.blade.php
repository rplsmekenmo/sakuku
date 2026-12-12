@extends('layouts.app')

@section('title', 'Transfer Antar Wallet')
@section('page-heading', 'Transactions')

@section('content')

<div class="page-intro">
    <h2>Transfer Antar Wallet</h2>
    <p>Pindahkan saldo dari satu wallet ke wallet lainnya.</p>
</div>

<div class="transfer-form-card">

    <div class="transfer-form-header">
        <div class="transfer-form-icon">
            <i data-lucide="arrow-left-right"></i>
        </div>

        <div>
            <h3>Informasi Transfer</h3>
            <p>Lengkapi informasi pemindahan saldo kamu.</p>
        </div>
    </div>

    @if ($errors->any())
    <div class="transfer-error-alert">
        <i data-lucide="alert-circle"></i>

        <div>
            <strong>Transfer belum dapat diproses.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    <form action="{{ route('user.transfer.store') }}" method="POST">
        @csrf

        <div class="transfer-form-grid">

            <div class="transfer-form-group full-width">
                <label for="title">Judul Transfer</label>

                <input
                    type="text"
                    id="title"
                    name="title"
                    placeholder="Contoh: Transfer ke tabungan"
                    value="{{ old('title') }}"
                    required>

                @error('title')
                <small class="transfer-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="transfer-form-group">
                <label for="wallet_id">Dari Wallet</label>

                <select name="wallet_id" id="wallet_id" required>
                    <option value="">Pilih Wallet Sumber</option>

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
                <small class="transfer-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="transfer-form-group">
                <label for="destination_wallet_id">Ke Wallet</label>

                <select
                    name="destination_wallet_id"
                    id="destination_wallet_id"
                    required>
                    <option value="">Pilih Wallet Tujuan</option>

                    @foreach ($wallets as $wallet)
                    <option
                        value="{{ $wallet->id }}"
                        @selected(old('destination_wallet_id')==$wallet->id)
                        >
                        {{ $wallet->name }}
                    </option>
                    @endforeach
                </select>

                @error('destination_wallet_id')
                <small class="transfer-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="transfer-form-group">
                <label for="amount">Nominal Transfer</label>

                <div class="transfer-amount-wrapper">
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
                <small class="transfer-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="transfer-form-group">
                <label for="transaction_date">Tanggal Transfer</label>

                <input
                    type="date"
                    id="transaction_date"
                    name="transaction_date"
                    value="{{ old('transaction_date', now()->toDateString()) }}"
                    required>

                @error('transaction_date')
                <small class="transfer-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="transfer-form-group full-width">
                <label for="note">
                    Catatan <span>(Opsional)</span>
                </label>

                <textarea
                    id="note"
                    name="note"
                    rows="4"
                    placeholder="Tambahkan catatan jika diperlukan...">{{ old('note') }}</textarea>

                @error('note')
                <small class="transfer-field-error">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <div class="transfer-info-box">
            <i data-lucide="info"></i>
            <p>
                Pastikan wallet sumber dan tujuan berbeda.
                Transfer hanya dapat dilakukan jika saldo wallet sumber mencukupi.
            </p>
        </div>

        <div class="transfer-form-actions">

            <a
                href="{{ route('user.transactions.history') }}"
                class="transfer-cancel-btn">
                Batal
            </a>

            <button type="submit" class="transfer-submit-btn">
                <i data-lucide="arrow-left-right"></i>
                Transfer Sekarang
            </button>

        </div>

    </form>

</div>

@endsection

@push('styles')

<style>
    .transfer-form-card {
        max-width: 850px;
        padding: 26px;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 16px;
    }

    .transfer-form-header {
        display: flex;
        align-items: center;
        gap: 14px;
        padding-bottom: 22px;
        margin-bottom: 24px;
        border-bottom: 1px solid var(--border);
    }

    .transfer-form-icon {
        width: 46px;
        height: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        color: #3B82F6;
        background: #3B82F618;
    }

    .transfer-form-header h3 {
        margin: 0 0 5px;
        color: var(--text-primary);
        font-size: 17px;
    }

    .transfer-form-header p {
        margin: 0;
        color: var(--text-secondary);
        font-size: 12px;
    }

    .transfer-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px 18px;
    }

    .transfer-form-group {
        display: flex;
        flex-direction: column;
        gap: 9px;
        min-width: 0;
    }

    .transfer-form-group.full-width {
        grid-column: 1 / -1;
    }

    .transfer-form-group label {
        color: var(--text-secondary);
        font-size: 13px;
        font-weight: 600;
    }

    .transfer-form-group label span {
        color: var(--text-muted);
        font-weight: 400;
    }

    .transfer-form-group input,
    .transfer-form-group select,
    .transfer-form-group textarea {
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

    .transfer-form-group input:focus,
    .transfer-form-group select:focus,
    .transfer-form-group textarea:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, .12);
    }

    .transfer-form-group textarea {
        resize: vertical;
        min-height: 100px;
    }

    .transfer-amount-wrapper {
        display: flex;
        align-items: center;
        border: 1px solid var(--border);
        border-radius: 10px;
        background: var(--surface-secondary);
        overflow: hidden;
    }

    .transfer-amount-wrapper span {
        padding-left: 14px;
        color: var(--text-muted);
        font-size: 13px;
        font-weight: 600;
    }

    .transfer-amount-wrapper input {
        border: none;
        background: transparent;
        box-shadow: none !important;
    }

    .transfer-error-alert {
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

    .transfer-error-alert ul {
        margin: 8px 0 0;
        padding-left: 18px;
    }

    .transfer-field-error {
        color: #F43F5E;
        font-size: 11px;
    }

    .transfer-info-box {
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

    .transfer-info-box i {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
    }

    .transfer-info-box p {
        margin: 0;
        font-size: 12px;
        line-height: 1.6;
    }

    .transfer-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 28px;
        padding-top: 22px;
        border-top: 1px solid var(--border);
    }

    .transfer-submit-btn,
    .transfer-cancel-btn {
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

    .transfer-submit-btn {
        border: none;
        background: var(--aurora-gradient);
        color: #fff;
    }

    .transfer-cancel-btn {
        border: 1px solid var(--border);
        background: var(--surface-secondary);
        color: var(--text-primary);
    }

    .transfer-submit-btn:hover,
    .transfer-cancel-btn:hover {
        transform: translateY(-2px);
    }

    @media(max-width: 600px) {
        .transfer-form-card {
            padding: 18px;
        }

        .transfer-form-grid {
            grid-template-columns: 1fr;
        }

        .transfer-form-group.full-width {
            grid-column: auto;
        }

        .transfer-form-actions {
            flex-direction: column-reverse;
        }

        .transfer-submit-btn,
        .transfer-cancel-btn {
            width: 100%;
        }
    }
</style>

@endpush