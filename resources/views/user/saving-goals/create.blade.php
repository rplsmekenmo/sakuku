@extends('layouts.app')

@section('title', 'Tambah Target Tabungan')

@section('page-heading', 'Saving Goals')

@section('content')
<div class="saving-goals-page">

    {{-- PAGE HEADER --}}
    <div class="page-title">
        <div>
            <h1>Tambah Target Tabungan</h1>
            <p>Buat target baru dan rencanakan tabunganmu.</p>
        </div>

        <a href="{{ route('user.saving-goals.index') }}" class="btn-secondary">
            <i data-lucide="arrow-left"></i>
            Kembali
        </a>
    </div>

    {{-- VALIDATION ERRORS --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- FORM --}}
    <div class="card goal-form-card">

        <div class="goal-form-heading">
            <div class="saving-goal-icon">
                <i data-lucide="target"></i>
            </div>

            <div>
                <h3>Informasi Target</h3>
                <p>Lengkapi informasi target tabunganmu.</p>
            </div>
        </div>

        <form action="{{ route('user.saving-goals.store') }}" method="POST">
            @csrf

            <div class="goal-form-group">
                <label for="name">Nama Target</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Contoh: Beli Laptop"
                    required>

                @error('name')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="goal-form-group">
                <label for="description">Deskripsi</label>

                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    placeholder="Ceritakan tujuan tabunganmu...">{{ old('description') }}</textarea>

                @error('description')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="goal-form-group">
                <label for="target_amount">Jumlah Target (Rp)</label>

                <input
                    type="number"
                    id="target_amount"
                    name="target_amount"
                    value="{{ old('target_amount') }}"
                    min="1"
                    step="0.01"
                    placeholder="Contoh: 5000000"
                    required>

                @error('target_amount')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="goal-form-group">
                <label for="target_date">Tanggal Target</label>

                <input
                    type="date"
                    id="target_date"
                    name="target_date"
                    value="{{ old('target_date') }}"
                    min="{{ date('Y-m-d') }}">

                <small class="field-hint">
                    Tanggal ini bersifat opsional.
                </small>

                @error('target_date')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="goal-form-actions">
                <a href="{{ route('user.saving-goals.index') }}" class="btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn-primary">
                    <i data-lucide="save"></i>
                    Simpan Target
                </button>
            </div>

        </form>
    </div>

</div>
@endsection