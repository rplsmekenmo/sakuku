@extends('layouts.admin')

@section('title', 'Edit User')
@section('page-heading', 'Edit User')

@section('content')

{{-- PAGE INTRO --}}
<div class="page-intro">
    <h2>Edit User</h2>
    <p>Perbarui informasi akun pengguna SakuKu.</p>
</div>

{{-- VALIDATION ERRORS --}}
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

{{-- EDIT FORM --}}
<div class="admin-edit-card">

    <div class="admin-edit-header">
        <div>
            <h3>User Information</h3>
            <p>Ubah informasi dasar akun pengguna.</p>
        </div>

        <div class="admin-user-avatar large">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>
    </div>

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="admin-form-grid">

            {{-- USER ID --}}
            <div class="admin-form-group">
                <label>User ID</label>
                <input type="text" value="#{{ $user->id }}" disabled>
                <small>ID pengguna tidak dapat diubah.</small>
            </div>

            {{-- ROLE --}}
            <div class="admin-form-group">
                <label>Account Role</label>
                <input type="text" value="{{ ucfirst($user->role) }}" disabled>
                <small>Role akun tidak dapat diubah melalui form ini.</small>
            </div>

            {{-- NAME --}}
            <div class="admin-form-group full-width">
                <label for="name">Full Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    placeholder="Masukkan nama pengguna"
                    required
                    maxlength="255"
                    class="@error('name') input-error @enderror">

                @error('name')
                <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- EMAIL --}}
            <div class="admin-form-group full-width">
                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    placeholder="Masukkan email pengguna"
                    required
                    maxlength="255"
                    class="@error('email') input-error @enderror">

                @error('email')
                <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

        </div>

        {{-- FORM ACTIONS --}}
        <div class="admin-form-actions">

            <a href="{{ route('admin.users.show', $user->id) }}"
                class="admin-secondary-btn">
                <i data-lucide="x"></i>
                Cancel
            </a>

            <button type="submit" class="admin-primary-btn">
                <i data-lucide="save"></i>
                Save Changes
            </button>

        </div>

    </form>

</div>

@endsection