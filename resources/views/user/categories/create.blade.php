@extends('layouts.app')

@section('title', 'Tambah Kategori')
@section('page-heading', 'Categories')

@section('content')

<div class="page-intro">
    <div>
        <h2>Tambah Kategori Personal</h2>
        <p>Buat kategori khusus untuk kebutuhan keuanganmu.</p>
    </div>
</div>

<div class="card">

    <div class="admin-panel-header">
        <div>
            <h3>Informasi Kategori</h3>
            <p>Lengkapi informasi kategori yang ingin kamu tambahkan.</p>
        </div>

        <a href="{{ route('user.categories.index') }}" class="admin-back-btn">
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

    <form action="{{ route('user.categories.store') }}" method="POST">
        @csrf

        <div class="admin-form-grid">

            <div class="admin-form-group">
                <label for="name">Nama Kategori <span>*</span></label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Contoh: Freelance"
                    maxlength="100"
                    required
                >
                @error('name')
                    <small class="admin-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="admin-form-group">
                <label for="type">Tipe Kategori <span>*</span></label>
                <select id="type" name="type" required>
                    <option value="">-- Pilih Tipe --</option>
                    <option value="income" {{ old('type') == 'income' ? 'selected' : '' }}>
                        Income (Pemasukan)
                    </option>
                    <option value="expense" {{ old('type') == 'expense' ? 'selected' : '' }}>
                        Expense (Pengeluaran)
                    </option>
                </select>
                @error('type')
                    <small class="admin-field-error">{{ $message }}</small>
                @enderror
            </div>

            <x-icon-color-picker
                :icon-value="old('icon', 'tag')"
                :color-value="old('color', '#7C4DFF')"
            />

        </div>

        <div class="admin-form-actions">
            <a href="{{ route('user.categories.index') }}" class="admin-cancel-btn">
                <i data-lucide="x"></i>
                Batal
            </a>

            <button type="submit" class="admin-submit-btn">
                <i data-lucide="save"></i>
                Simpan Kategori
            </button>
        </div>

    </form>

</div>

@endsection
