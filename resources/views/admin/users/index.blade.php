@extends('layouts.admin')

@section('title', 'User Management')
@section('page-heading', 'User Management')

@section('content')

{{-- PAGE INTRO --}}
<div class="page-intro">
    <h2>User Management</h2>
    <p>Kelola seluruh pengguna yang terdaftar di SakuKu.</p>
</div>

{{-- NOTIFICATION --}}
@if (session('success'))
<div class="admin-alert alert-success">
    <i data-lucide="check-circle"></i>
    {{ session('success') }}
</div>
@endif

@if (session('error'))
<div class="admin-alert alert-error">
    <i data-lucide="alert-circle"></i>
    {{ session('error') }}
</div>
@endif

{{-- USER STATISTICS --}}
<div class="admin-stats-grid">

    <div class="admin-stat-card">
        <div class="admin-stat-info">
            <span>Total Registered Users</span>
            <h2>{{ number_format($users->total()) }}</h2>
            <small>Seluruh pengguna terdaftar</small>
        </div>

        <div class="admin-stat-icon users-icon">
            <i data-lucide="users"></i>
        </div>
    </div>

</div>

{{-- USER TABLE --}}
<div class="admin-panel">

    <div class="admin-panel-header">
        <div>
            <h3>Registered Users</h3>
            <p>Daftar seluruh akun pengguna SakuKu.</p>
        </div>
    </div>

    <div class="admin-table-wrapper">

        <table class="admin-table">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Public ID</th>
                    <th>User</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Registered</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($users as $index => $user)

                <tr>
                    <td>
                        {{ $users->firstItem() + $index }}
                    </td>

                    <td>
                        <code>#{{ $user->public_id ?? '-' }}</code>
                    </td>

                    <td>
                        <div class="admin-user-cell">
                            <div class="admin-user-avatar">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>

                            <strong>{{ $user->name }}</strong>
                        </div>
                    </td>

                    <td>{{ $user->email }}</td>

                    <td>
                        <span class="admin-role-badge {{ $user->role === 'admin' ? 'role-admin' : 'role-user' }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>

                    <td>
                        <span class="admin-status {{ $user->is_active ? 'status-active' : 'status-inactive' }}">
                            {{ $user->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>

                    <td>
                        {{ $user->created_at?->format('d M Y') ?? '-' }}
                    </td>

                    <td>
                        <div class="admin-action-group">

                            {{-- DETAIL --}}
                            <a href="{{ route('admin.users.show', $user->id) }}"
                                class="admin-action-btn action-detail"
                                title="Detail">
                                <i data-lucide="eye"></i>
                            </a>

                            @if ($user->role === 'user')

                            {{-- ACTIVATE / DEACTIVATE --}}
                            @if ($user->is_active)

                            <form
                                action="{{ route('admin.users.deactivate', $user->id) }}"
                                method="POST"
                                data-confirm="Yakin ingin menonaktifkan pengguna '{{ $user->name }}'?">

                                @csrf

                                <button type="submit"
                                    class="admin-action-btn action-warning"
                                    title="Deactivate">
                                    <i data-lucide="user-x"></i>
                                </button>

                            </form>

                            @else

                            <form
                                action="{{ route('admin.users.activate', $user->id) }}"
                                method="POST"
                                data-confirm="Yakin ingin mengaktifkan pengguna '{{ $user->name }}'?">

                                @csrf

                                <button type="submit"
                                    class="admin-action-btn action-success"
                                    title="Activate">
                                    <i data-lucide="user-check"></i>
                                </button>

                            </form>

                            @endif

                            {{-- DELETE --}}
                            <form
                                action="{{ route('admin.users.destroy', $user->id) }}"
                                method="POST"
                                data-confirm="Yakin ingin menghapus pengguna '{{ $user->name }}' beserta seluruh data keuangannya? Tindakan ini tidak dapat dibatalkan!">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="admin-action-btn action-danger"
                                    title="Delete">
                                    <i data-lucide="trash-2"></i>
                                </button>

                            </form>

                            @endif

                        </div>
                    </td>
                </tr>

                @empty

                <tr>
                    <td colspan="8" class="admin-empty-state">
                        <i data-lucide="users"></i>
                        <p>Belum ada pengguna terdaftar.</p>
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- PAGINATION --}}
    <div class="admin-pagination">
        {{ $users->links() }}
    </div>

</div>

@endsection