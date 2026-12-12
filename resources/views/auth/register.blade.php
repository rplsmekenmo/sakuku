@extends('layouts.auth')

@section('title', 'Register')

@section('content')

<div class="auth-form-box">

    <div class="form-heading">
        <span class="welcome-text">GET STARTED!</span>
        <h2>Create Account</h2>
        <p>Daftar menggunakan akun Gmail untuk mulai mengelola keuanganmu.</p>
    </div>

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <div class="auth-form-group">
            <label for="name">Full Name</label>
            <input
                type="text"
                id="name"
                name="name"
                placeholder="Masukkan nama lengkap"
                value="{{ old('name') }}"
                required>

            @error('name')
                <small class="error-message">{{ $message }}</small>
            @enderror
        </div>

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
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Buat password minimal 8 karakter"
                required>

            @error('password')
                <small class="error-message">{{ $message }}</small>
            @enderror
        </div>

        <div class="auth-form-group">
            <label for="password_confirmation">Confirm Password</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                placeholder="Konfirmasi password kamu"
                required>
        </div>

        <button type="submit" class="auth-submit-button">
            Create Account
        </button>

    </form>

    <div class="auth-switch-link">
        Sudah punya akun?
        <a href="{{ route('login') }}">Sign in</a>
    </div>

</div>

@endsection
