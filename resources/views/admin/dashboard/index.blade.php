@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page-heading', 'Dashboard')

@section('content')

<div class="page-intro">
    <h2>Overview</h2>
    <p>Ringkasan aktivitas dan statistik aplikasi SakuKu.</p>
</div>

{{-- STATISTICS --}}
<div class="admin-stats-grid">

    <div class="admin-stat-card">
        <div class="admin-stat-info">
            <span>Total Users</span>
            <h2>{{ number_format($totalUsers) }}</h2>
            <small>{{ $activeUsers }} pengguna aktif</small>
        </div>
        <div class="admin-stat-icon users-icon">
            <i data-lucide="users"></i>
        </div>
    </div>

    <div class="admin-stat-card">
        <div class="admin-stat-info">
            <span>Inactive Users</span>
            <h2>{{ number_format($inactiveUsers) }}</h2>
            <small>Pengguna tidak aktif</small>
        </div>
        <div class="admin-stat-icon inactive-icon">
            <i data-lucide="user-x"></i>
        </div>
    </div>

    <div class="admin-stat-card">
        <div class="admin-stat-info">
            <span>Total Categories</span>
            <h2>{{ number_format($totalCategories) }}</h2>
            <small>Kategori tersedia</small>
        </div>
        <div class="admin-stat-icon category-icon">
            <i data-lucide="tags"></i>
        </div>
    </div>

    <div class="admin-stat-card">
        <div class="admin-stat-info">
            <span>Total Transactions</span>
            <h2>{{ number_format($totalTransactions) }}</h2>
            <small>Seluruh transaksi</small>
        </div>
        <div class="admin-stat-icon transaction-icon">
            <i data-lucide="arrow-left-right"></i>
        </div>
    </div>

</div>

{{-- FINANCIAL OVERVIEW --}}
<div class="admin-dashboard-grid">

    <div class="admin-panel">
        <div class="admin-panel-header">
            <div>
                <h3>Financial Overview</h3>
                <p>Ringkasan seluruh transaksi pengguna.</p>
            </div>
        </div>

        <div class="admin-financial-summary">
            <div>
                <span>Total Income</span>
                <h3 class="income-text">
                    Rp {{ number_format($totalIncome, 0, ',', '.') }}
                </h3>
            </div>

            <div>
                <span>Total Expense</span>
                <h3 class="expense-text">
                    Rp {{ number_format($totalExpense, 0, ',', '.') }}
                </h3>
            </div>
        </div>
    </div>

    {{-- TRANSACTION CHART --}}
    <div class="admin-panel">
        <div class="admin-panel-header">
            <div>
                <h3>Transaction Activity</h3>
                <p>Aktivitas transaksi bulan ini.</p>
            </div>
        </div>

        <div class="admin-chart-container">
            <canvas
                id="adminTransactionChart"
                data-labels='@json($chartLabels)'
                data-values='@json($chartData)'>
            </canvas>
        </div>
    </div>

</div>

{{-- LATEST USERS --}}
<div class="admin-panel latest-users-panel">

    <div class="admin-panel-header">
        <div>
            <h3>Latest Registered Users</h3>
            <p>Lima pengguna yang terakhir mendaftar.</p>
        </div>

        <a href="{{ route('admin.users.index') }}" class="admin-view-all">
            View All
            <i data-lucide="arrow-up-right"></i>
        </a>
    </div>

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Registered</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($latestUsers as $user)
                <tr>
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
                        <span class="admin-status {{ $user->is_active ? 'status-active' : 'status-inactive' }}">
                            {{ $user->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>

                    <td>{{ $user->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="admin-empty-state">
                        Belum ada pengguna terdaftar.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection