@extends('layouts.admin')

@section('title', 'Edit Kategori')
@section('page-heading', 'Edit Kategori')

@section('content')

<div class="page-intro">
    <h2>Edit Kategori</h2>
    <p>Perbarui informasi kategori transaksi bawaan SakuKu.</p>
</div>

@if ($errors->any())
<div class="admin-alert alert-error">
    <i data-lucide="alert-circle"></i>
    <div>
        <strong>Terjadi kesalahan!</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
</div>
@endif

<div class="admin-panel">

    <div class="admin-panel-header">
        <div>
            <h3>Informasi Kategori</h3>
            <p>Ubah informasi kategori sesuai kebutuhan.</p>
        </div>

        <a href="{{ route('admin.categories.index') }}"
            class="admin-back-btn">
            <i data-lucide="arrow-left"></i>
            Kembali
        </a>
    </div>

    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="admin-form-grid">

            <div class="admin-form-group">
                <label for="name">Nama Kategori <span>*</span></label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $category->name) }}"
                    placeholder="Contoh: Gaji Bulanan"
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
                    <option value="">Pilih tipe kategori</option>

                    <option value="income" {{ old('type', $category->type) == 'income' ? 'selected' : '' }}>
                        Income (Pemasukan)
                    </option>

                    <option value="expense" {{ old('type', $category->type) == 'expense' ? 'selected' : '' }}>
                        Expense (Pengeluaran)
                    </option>
                </select>

                @error('type')
                    <small class="admin-field-error">{{ $message }}</small>
                @enderror
            </div>

            <x-icon-color-picker
                :icon-value="old('icon', $category->icon ?: 'tag')"
                :color-value="old('color', $category->color ?: '#7C4DFF')"
            />

        </div>

        <div class="admin-form-actions">

            <a href="{{ route('admin.categories.index') }}"
                class="admin-cancel-btn">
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
