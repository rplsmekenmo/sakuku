@extends('layouts.app')

@section('title', 'Tambah Budget')
@section('page-heading', 'Budgets')

@section('content')

<div class="page-intro">
    <div>
        <h2>Tambah Budget</h2>
        <p>Buat anggaran pengeluaran baru untuk mengontrol keuanganmu.</p>
    </div>
</div>

<div class="card">

    <div class="admin-panel-header">
        <div>
            <h3>Informasi Budget</h3>
            <p>Lengkapi detail anggaran yang ingin kamu buat.</p>
        </div>

        <a href="{{ route('user.budgets.index') }}" class="admin-back-btn">
            <i data-lucide="arrow-left"></i>
            Kembali
        </a>
    </div>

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

    <form action="{{ route('user.budgets.store') }}" method="POST">
        @csrf

        <div class="admin-form-grid">

            <div class="admin-form-group">
                <label for="name">Nama Budget <span>*</span></label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Contoh: Anggaran Makan"
                    maxlength="255"
                    required
                >
                @error('name')
                    <small class="admin-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="admin-form-group">
                <label for="category_id">Kategori (Opsional)</label>
                <select id="category_id" name="category_id">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <small class="admin-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="admin-form-group">
                <label for="amount">Nominal Budget (Rp) <span>*</span></label>
                <input
                    type="number"
                    id="amount"
                    name="amount"
                    min="1"
                    step="0.01"
                    value="{{ old('amount') }}"
                    placeholder="Contoh: 1500000"
                    required
                >
                @error('amount')
                    <small class="admin-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="admin-form-group">
                <label for="period">Periode <span>*</span></label>
                <select id="period" name="period" required>
                    <option value="">-- Pilih Periode --</option>
                    <option value="weekly" {{ old('period') == 'weekly' ? 'selected' : '' }}>Mingguan</option>
                    <option value="monthly" {{ old('period') == 'monthly' ? 'selected' : '' }}>Bulanan</option>
                    <option value="yearly" {{ old('period') == 'yearly' ? 'selected' : '' }}>Tahunan</option>
                </select>
                @error('period')
                    <small class="admin-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="admin-form-group">
                <label for="start_date">Tanggal Mulai <span>*</span></label>
                <input
                    type="date"
                    id="start_date"
                    name="start_date"
                    value="{{ old('start_date', now()->toDateString()) }}"
                    required
                >
                @error('start_date')
                    <small class="admin-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="admin-form-group">
                <label for="end_date">Tanggal Selesai (Opsional)</label>
                <input
                    type="date"
                    id="end_date"
                    name="end_date"
                    value="{{ old('end_date') }}"
                >
                @error('end_date')
                    <small class="admin-field-error">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <div class="admin-form-actions">
            <a href="{{ route('user.budgets.index') }}" class="admin-cancel-btn">
                <i data-lucide="x"></i>
                Batal
            </a>

            <button type="submit" class="admin-submit-btn">
                <i data-lucide="save"></i>
                Simpan Budget
            </button>
        </div>

    </form>

</div>

@endsection
