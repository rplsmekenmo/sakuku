@extends('layouts.app')

@section('title', 'Edit Wallet')

@section('page-heading', 'Wallet')

@section('content')

<div class="page-intro">
    <div>
        <h2>Edit Wallet</h2>
        <p>Perbarui informasi wallet keuanganmu.</p>
    </div>
</div>

<div class="card">

    {{-- PANEL HEADER --}}
    <div class="admin-panel-header">
        <div>
            <h3>Informasi Wallet</h3>
            <p>Ubah informasi wallet sesuai kebutuhanmu.</p>
        </div>

        <a href="{{ route('user.wallets.index') }}"
           class="admin-back-btn">
            <i data-lucide="arrow-left"></i>
            Kembali
        </a>
    </div>

    {{-- VALIDATION ERRORS --}}
    @if ($errors->any())
        <div class="admin-alert alert-error">
            <div>
                <strong>Terjadi kesalahan:</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form action="{{ route('user.wallets.update', $wallet->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="admin-form-grid">

            {{-- NAMA WALLET --}}
            <div class="admin-form-group">
                <label for="name">
                    Nama Wallet <span>*</span>
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $wallet->name) }}"
                    maxlength="100"
                    required
                >

                @error('name')
                    <small class="admin-field-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- TIPE WALLET --}}
            <div class="admin-form-group">
                <label for="type">
                    Tipe Wallet <span>*</span>
                </label>

                <select id="type" name="type" required>

                    <option value="cash"
                        {{ old('type', $wallet->type) == 'cash' ? 'selected' : '' }}>
                        Cash (Tunai)
                    </option>

                    <option value="bank"
                        {{ old('type', $wallet->type) == 'bank' ? 'selected' : '' }}>
                        Bank
                    </option>

                    <option value="e_wallet"
                        {{ old('type', $wallet->type) == 'e_wallet' ? 'selected' : '' }}>
                        E-Wallet
                    </option>

                    <option value="other"
                        {{ old('type', $wallet->type) == 'other' ? 'selected' : '' }}>
                        Other (Lainnya)
                    </option>

                </select>

                @error('type')
                    <small class="admin-field-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- MATA UANG --}}
            <div class="admin-form-group">
                <label for="currency">
                    Mata Uang <span>*</span>
                </label>

                <select id="currency" name="currency" required>

                    <option value="IDR"
                        {{ old('currency', $wallet->currency) == 'IDR' ? 'selected' : '' }}>
                        IDR - Rupiah
                    </option>

                    <option value="USD"
                        {{ old('currency', $wallet->currency) == 'USD' ? 'selected' : '' }}>
                        USD - US Dollar
                    </option>

                </select>

                @error('currency')
                    <small class="admin-field-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- IKON & WARNA VISUAL PICKER --}}
            <x-icon-color-picker
                :icon-value="old('icon', $wallet->icon ?: 'wallet')"
                :color-value="old('color', $wallet->color ?: '#7C4DFF')"
            />

        </div>

        {{-- FORM ACTIONS --}}
        <div class="admin-form-actions">

            <a href="{{ route('user.wallets.index') }}"
               class="admin-cancel-btn">
                <i data-lucide="x"></i>
                Batal
            </a>

            <button type="submit" class="admin-submit-btn">
                <i data-lucide="save"></i>
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>

@endsection