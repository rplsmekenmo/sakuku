@extends('layouts.admin')

@section('title', 'User Details')
@section('page-heading', 'User Details')

@section('content')

{{-- PAGE INTRO --}}
<div class="page-intro">
    <h2>User Details</h2>
    <p>Informasi lengkap akun pengguna SakuKu.</p>
</div>

{{-- NOTIFICATION --}}
@if (session('success'))
<div class="admin-alert alert-success">
    <i data-lucide="check-circle"></i>
    {{ session('success') }}
</div>
@endif

{{-- USER PROFILE --}}
<div class="admin-user-detail-card">

    <div class="admin-user-detail-header">

        <div class="admin-user-profile">
            <div class="admin-user-avatar large">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>

            <div>
                <h3>{{ $user->name }}</h3>
                <p>{{ $user->email }}</p>

                <div class="admin-profile-badges">
                    <span class="admin-role-badge {{ $user->role === 'admin' ? 'role-admin' : 'role-user' }}">
                        {{ ucfirst($user->role) }}
                    </span>

                    <span class="admin-status {{ $user->is_active ? 'status-active' : 'status-inactive' }}">
                        {{ $user->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="admin-detail-actions">

            <a href="{{ route('admin.users.index') }}" class="admin-secondary-btn">
                <i data-lucide="arrow-left"></i>
                Back
            </a>

            <a href="{{ route('admin.users.edit', $user->id) }}" class="admin-primary-btn">
                <i data-lucide="edit"></i>
                Edit User
            </a>

        </div>

    </div>

    {{-- ACCOUNT INFORMATION --}}
    <div class="admin-detail-section">

        <div class="admin-detail-section-heading">
            <i data-lucide="user-round"></i>
            <h3>Account Information</h3>
        </div>

        <div class="admin-detail-grid">

            <div class="admin-detail-item">
                <span>User ID</span>
                <strong>#{{ $user->id }}</strong>
            </div>

            <div class="admin-detail-item">
                <span>Public ID (10 Digit)</span>
                <strong>#{{ $user->public_id ?? '-' }}</strong>
            </div>

            <div class="admin-detail-item">
                <span>Full Name</span>
                <strong>{{ $user->name }}</strong>
            </div>

            <div class="admin-detail-item">
                <span>Email Address</span>
                <strong>{{ $user->email }}</strong>
            </div>

            <div class="admin-detail-item">
                <span>Account Role</span>
                <strong>{{ ucfirst($user->role) }}</strong>
            </div>

            <div class="admin-detail-item">
                <span>Account Status</span>
                <strong>{{ $user->is_active ? 'Active' : 'Inactive' }}</strong>
            </div>

        </div>

    </div>

    {{-- ACCOUNT ACTIVITY --}}
    <div class="admin-detail-section">

        <div class="admin-detail-section-heading">
            <i data-lucide="clock"></i>
            <h3>Account Activity</h3>
        </div>

        <div class="admin-detail-grid">

            <div class="admin-detail-item">
                <span>Registration Date</span>
                <strong>
                    {{ $user->created_at?->format('d M Y, H:i') ?? '-' }}
                </strong>
            </div>

            <div class="admin-detail-item">
                <span>Last Updated</span>
                <strong>
                    {{ $user->updated_at?->format('d M Y, H:i') ?? '-' }}
                </strong>
            </div>

        </div>

    </div>

</div>

@endsection