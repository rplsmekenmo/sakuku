@extends('layouts.auth')

@section('title', 'Login')

@section('content')

<div class="auth-form-box">

    <div class="form-heading">
        <span class="welcome-text">WELCOME BACK!</span>
        <h2>Sign In</h2>
        <p>Masuk untuk melanjutkan pengelolaan keuanganmu di SakuKu.</p>
    </div>

    <form action="{{ route('login.store') }}" method="POST">
        @csrf

        <div class="auth-form-group">
            <label for="email">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                placeholder="nama@gmail.com"
                value="{{ old('email') }}"
                required>

            @error('email')
                <small class="error-message">{{ $message }}</small>
            @enderror
        </div>

        <div class="auth-form-group">
            <label for="password">Password</label>
            <div class="password-input-wrapper">
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password kamu"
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
                <small class="error-message">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-options">
            <label class="remember-label">
                <input type="checkbox" name="remember" value="1">
                <span>Ingat saya</span>
            </label>
        </div>

        <button type="submit" class="auth-submit-button">
            Sign In
        </button>

    </form>

    <div class="auth-switch-link">
        Belum punya akun?
        <a href="{{ route('register') }}">Daftar sekarang</a>
    </div>

</div>

@endsection
