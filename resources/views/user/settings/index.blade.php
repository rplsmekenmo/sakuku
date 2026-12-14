@extends('layouts.app')

@section('title', 'Pengaturan Akun')
@section('page-heading', 'Settings')

@section('content')

<div class="page-intro">
    <h2>Pengaturan Akun</h2>
    <p>Kelola informasi profil, keamanan password, Public ID, dan preferensi tampilan SakuKu.</p>
</div>

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="settings-grid">

    {{-- PROFILE & PUBLIC ID --}}
    <div class="card settings-card">
        <div class="settings-card-header">
            <div class="settings-card-icon">
                <i data-lucide="user-round"></i>
            </div>
            <div>
                <h3>Profil &amp; Public ID</h3>
                <p>Identitas akun pribadimu di SakuKu.</p>
            </div>
        </div>

        <div class="public-id-box">
            <div>
                <span style="display: block; font-size: 11px; color: var(--text-muted);">Public ID (10 Digit)</span>
                <strong>#{{ $user->public_id ?? '----------' }}</strong>
            </div>

            @if ($user->public_id)
                <button type="button" class="btn-secondary" data-copy-text="{{ $user->public_id }}">
                    <i data-lucide="copy"></i>
                    Salin ID
                </button>
            @endif
        </div>

        <form action="{{ route('user.settings.profile') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="admin-form-group" style="margin-bottom: 16px;">
                <label for="name">Nama Lengkap <span>*</span></label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    maxlength="255"
                    required>
                @error('name')
                    <small class="admin-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="admin-form-group" style="margin-bottom: 20px;">
                <label>Email Terdaftar</label>
                <input type="email" value="{{ $user->email }}" disabled>
                <small>Domain email tidak dapat diubah demi keamanan autentikasi.</small>
            </div>

            <button type="submit" class="btn-primary">
                <i data-lucide="save"></i>
                Simpan Profil
            </button>
        </form>
    </div>

    {{-- PASSWORD SECURITY --}}
    <div class="card settings-card">
        <div class="settings-card-header">
            <div class="settings-card-icon">
                <i data-lucide="lock"></i>
            </div>
            <div>
                <h3>Keamanan Password</h3>
                <p>Perbarui password secara berkala untuk menjaga akun tetap aman.</p>
            </div>
        </div>

        <form action="{{ route('user.settings.password') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="admin-form-group" style="margin-bottom: 14px;">
                <label for="current_password">Password Saat Ini <span>*</span></label>
                <div class="password-input-wrapper">
                    <input
                        type="password"
                        id="current_password"
                        name="current_password"
                        required>
                    <button
                        type="button"
                        class="password-toggle-btn"
                        data-password-toggle
                        aria-label="Lihat password"
                        aria-pressed="false">
                        <i data-lucide="eye"></i>
                    </button>
                </div>
                @error('current_password')
                    <small class="admin-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="admin-form-group" style="margin-bottom: 14px;">
                <label for="password">Password Baru <span>*</span></label>
                <div class="password-input-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required>
                    <button
                        type="button"
                        class="password-toggle-btn"
                        data-password-toggle
                        aria-label="Lihat password"
                        aria-pressed="false">
                        <i data-lucide="eye"></i>
                    </button>
                </div>
                @error('password')
                    <small class="admin-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="admin-form-group" style="margin-bottom: 20px;">
                <label for="password_confirmation">Konfirmasi Password Baru <span>*</span></label>
                <div class="password-input-wrapper">
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        required>
                    <button
                        type="button"
                        class="password-toggle-btn"
                        data-password-toggle
                        aria-label="Lihat password"
                        aria-pressed="false">
                        <i data-lucide="eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-primary">
                <i data-lucide="key-round"></i>
                Perbarui Password
            </button>
        </form>
    </div>

    {{-- THEME PREFERENCE --}}
    <div class="card settings-card" style="grid-column: 1 / -1;">
        <div class="settings-card-header">
            <div class="settings-card-icon">
                <i data-lucide="palette"></i>
            </div>
            <div>
                <h3>Preferensi Tema Tampilan</h3>
                <p>Pilih mode terang Aurora Glass atau mode gelap Aurora Night sesuai kenyamananmu.</p>
            </div>
        </div>

        <div class="theme-choice-grid">
            <button type="button" class="theme-choice-btn" data-theme-choice="light">
                <span style="display: inline-flex; align-items: center; gap: 8px; font-weight: 700;">
                    <i data-lucide="sun"></i>
                    Aurora Light Mode
                </span>
                <small>Latar lavender lembut dengan kartu kaca cerah dan kontras bersih.</small>
            </button>

            <button type="button" class="theme-choice-btn" data-theme-choice="dark">
                <span style="display: inline-flex; align-items: center; gap: 8px; font-weight: 700;">
                    <i data-lucide="moon"></i>
                    Aurora Night Mode
                </span>
                <small>Latar ungu kosmik gelap yang nyaman di mata saat malam hari.</small>
            </button>
        </div>
    </div>

</div>

@endsection
