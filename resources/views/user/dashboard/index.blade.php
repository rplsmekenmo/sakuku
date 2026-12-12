@extends('layouts.app')

@section('title', 'Dashboard')

@section('page-heading', 'Dashboard')

@section('content')
@php
    $formatCurrency = function ($amount, $currency = 'IDR') {
        $prefix = $currency === 'USD' ? '$ ' : ($currency === 'IDR' ? 'Rp ' : $currency . ' ');
        return $prefix . number_format((float) $amount, 0, ',', '.');
    };
@endphp

<div class="aurora-dashboard">

    {{-- WELCOME --}}
    <section class="aurora-welcome">
        <div>
            <span class="aurora-greeting">
                {{ now()->translatedFormat('l, d F Y') }}
            </span>

            <h1>
                Halo, {{ Auth::user()->name }}
            </h1>

            <p>Kelola keuanganmu dengan lebih mudah hari ini.</p>
        </div>

        <div class="aurora-welcome-actions">
            <button type="button" class="aurora-pwa-install-btn" id="pwaInstallBtn">
                <i data-lucide="download"></i>
                <span>Pasang Aplikasi</span>
            </button>

            <div class="aurora-welcome-badge">
                <i data-lucide="sparkles"></i>
                <span>Financial Overview</span>
            </div>
        </div>
    </section>


    {{-- MAIN BALANCE --}}
    <section class="aurora-balance-card">

        <div class="aurora-balance-top">
            <div>
                <span class="aurora-balance-label">Total Saldo</span>
                <h2>{{ $formatCurrency($totalBalance) }}</h2>
            </div>

            <div class="aurora-balance-icon">
                <i data-lucide="wallet"></i>
            </div>
        </div>

        <div class="aurora-balance-bottom">
            <div>
                <span>Total Dompet Aktif</span>
                <strong>{{ $wallets->count() }} Dompet</strong>
            </div>

            <a href="{{ route('user.wallets.index') }}">
                Kelola Dompet
                <i data-lucide="arrow-up-right"></i>
            </a>
        </div>

        <div class="aurora-decoration aurora-decoration-one"></div>
        <div class="aurora-decoration aurora-decoration-two"></div>
    </section>


    {{-- QUICK ACTIONS --}}
    <section class="aurora-quick-actions">

        <a href="{{ route('user.income.create') }}" class="aurora-action">
            <div class="aurora-action-icon income">
                <i data-lucide="plus"></i>
            </div>
            <span>Pemasukan</span>
        </a>

        <a href="{{ route('user.expense.create') }}" class="aurora-action">
            <div class="aurora-action-icon expense">
                <i data-lucide="arrow-up-right"></i>
            </div>
            <span>Pengeluaran</span>
        </a>

        <a href="{{ route('user.transfer.create') }}" class="aurora-action">
            <div class="aurora-action-icon transfer">
                <i data-lucide="send"></i>
            </div>
            <span>Transfer</span>
        </a>

        <a href="{{ route('user.transactions.history') }}" class="aurora-action">
            <div class="aurora-action-icon history">
                <i data-lucide="history"></i>
            </div>
            <span>Riwayat</span>
        </a>

    </section>


    {{-- MONTHLY SUMMARY --}}
    <section class="aurora-summary-grid">

        <div class="aurora-summary-card">
            <div class="aurora-summary-heading">
                <div class="aurora-summary-icon income">
                    <i data-lucide="trending-up"></i>
                </div>
                <span>Pemasukan Bulan Ini</span>
            </div>

            <h3>{{ $formatCurrency($monthIncome) }}</h3>
            <small>Akumulasi pemasukan bulan ini</small>
        </div>

        <div class="aurora-summary-card">
            <div class="aurora-summary-heading">
                <div class="aurora-summary-icon expense">
                    <i data-lucide="trending-down"></i>
                </div>
                <span>Pengeluaran Bulan Ini</span>
            </div>

            <h3>{{ $formatCurrency($monthExpense) }}</h3>
            <small>Akumulasi pengeluaran bulan ini</small>
        </div>

        <div class="aurora-summary-card">
            <div class="aurora-summary-heading">
                <div class="aurora-summary-icon goals">
                    <i data-lucide="target"></i>
                </div>
                <span>Saving Goals Aktif</span>
            </div>

            <h3>{{ $activeSavingGoalsCount }} Target</h3>
            <small>Target tabungan yang sedang berjalan</small>
        </div>

    </section>


    {{-- MAIN CONTENT --}}
    <section class="aurora-content-grid">

        {{-- WALLETS --}}
        <div class="aurora-panel">

            <div class="aurora-panel-header">
                <div>
                    <h3>Dompet Saya</h3>
                    <p>Ringkasan seluruh dompet aktif</p>
                </div>

                <a href="{{ route('user.wallets.index') }}">
                    Lihat Semua
                    <i data-lucide="arrow-right"></i>
                </a>
            </div>

            @forelse ($wallets as $wallet)
                <a href="{{ route('user.wallets.show', $wallet->id) }}" class="aurora-wallet-item">

                    <div class="aurora-wallet-icon"
                         style="--wallet-color: {{ $wallet->color ?? '#7C4DFF' }}">
                        <i data-lucide="{{ $wallet->icon ?: 'wallet' }}"></i>
                    </div>

                    <div class="aurora-wallet-info">
                        <strong>{{ $wallet->name }}</strong>
                        <span>{{ ucfirst(str_replace('_', ' ', $wallet->type)) }}</span>
                    </div>

                    <div class="aurora-wallet-balance">
                        {{ $formatCurrency($wallet->current_balance, $wallet->currency) }}
                    </div>

                </a>
            @empty
                <div class="aurora-empty">
                    <i data-lucide="wallet"></i>
                    <strong>Belum ada dompet</strong>
                    <p>Tambahkan dompet pertamamu untuk mulai mengelola keuangan.</p>

                    <a href="{{ route('user.wallets.create') }}">
                        Tambah Dompet
                    </a>
                </div>
            @endforelse

        </div>


        {{-- RECENT TRANSACTIONS --}}
        <div class="aurora-panel">

            <div class="aurora-panel-header">
                <div>
                    <h3>Transaksi Terbaru</h3>
                    <p>Aktivitas keuangan terakhirmu</p>
                </div>

                <a href="{{ route('user.transactions.history') }}">
                    Lihat Semua
                    <i data-lucide="arrow-right"></i>
                </a>
            </div>

            @forelse ($recentTransactions as $transaction)

                @php
                    $transactionIcon = match ($transaction->type) {
                        'income' => 'trending-up',
                        'expense' => 'trending-down',
                        'transfer' => 'repeat',
                        default => 'wallet'
                    };

                    $transactionClass = $transaction->type;
                @endphp

                <a href="{{ route('user.transactions.show', $transaction->id) }}"
                   class="aurora-transaction-item">

                    <div class="aurora-transaction-icon {{ $transactionClass }}">
                        <i data-lucide="{{ $transactionIcon }}"></i>
                    </div>

                    <div class="aurora-transaction-info">
                        <strong>{{ $transaction->title }}</strong>

                        <span>
                            {{ $transaction->transaction_date->format('d M Y') }}
                            ·
                            {{ $transaction->wallet?->name ?? 'Dompet' }}
                        </span>
                    </div>

                    <div class="aurora-transaction-amount {{ $transactionClass }}">
                        {{ $transaction->type === 'income' ? '+' : ($transaction->type === 'expense' ? '-' : '') }}
                        {{ $formatCurrency($transaction->amount, $transaction->wallet?->currency ?? 'IDR') }}
                    </div>

                </a>

            @empty

                <div class="aurora-empty">
                    <i data-lucide="receipt"></i>
                    <strong>Belum ada transaksi</strong>
                    <p>Transaksi yang kamu buat akan muncul di sini.</p>
                </div>

            @endforelse

        </div>

    </section>


    {{-- FINANCIAL OVERVIEW & SAVING GOALS --}}
    <section class="aurora-content-grid">

        {{-- FINANCIAL OVERVIEW CHART --}}
        <div class="aurora-panel">
            <div class="aurora-panel-header">
                <div>
                    <h3>Financial Overview</h3>
                    <p>Tren pemasukan dan pengeluaran</p>
                </div>

                <div class="aurora-range-pills" aria-label="Pilih rentang grafik">
                    @foreach (['day' => 'Day', 'week' => 'Week', 'month' => 'Month', 'year' => 'Year'] as $key => $label)
                        <a href="{{ route('user.dashboard', ['range' => $key]) }}"
                           class="aurora-range-pill {{ ($range ?? 'week') === $key ? 'active' : '' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="aurora-chart-box">
                <canvas
                    id="dashboardOverviewChart"
                    data-labels='@json($chartLabels)'
                    data-income='@json($chartIncome)'
                    data-expense='@json($chartExpense)'></canvas>
            </div>

            @if (isset($topCategories) && $topCategories->count() > 0)
                <div class="aurora-top-categories">
                    @foreach ($topCategories as $catName => $catAmount)
                        <div class="aurora-top-cat-item">
                            <span>{{ $catName }}</span>
                            <strong>{{ $formatCurrency($catAmount) }}</strong>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- SAVING GOALS SUMMARY --}}
        <div class="aurora-panel">
            <div class="aurora-panel-header">
                <div>
                    <h3>Ringkasan Saving Goals</h3>
                    <p>Progres target tabunganmu</p>
                </div>

                <a href="{{ route('user.saving-goals.index') }}">
                    Lihat Semua
                    <i data-lucide="arrow-right"></i>
                </a>
            </div>

            @forelse ($savingGoals as $goal)
                @php
                    $goalPercent = $goal->target_amount > 0
                        ? min(100, round(($goal->current_amount / $goal->target_amount) * 100, 1))
                        : 0;
                @endphp

                <div class="aurora-goal-item">
                    <div class="aurora-goal-top">
                        <strong>{{ $goal->name }}</strong>
                        <span>{{ $goalPercent }}%</span>
                    </div>

                    <div class="aurora-goal-track">
                        <div class="progress-bar aurora-goal-bar" data-progress="{{ $goalPercent }}"></div>
                    </div>

                    <div class="aurora-goal-meta">
                        <small>{{ $formatCurrency($goal->current_amount) }} / {{ $formatCurrency($goal->target_amount) }}</small>
                        <small class="aurora-goal-status {{ $goal->status }}">{{ ucfirst($goal->status) }}</small>
                    </div>
                </div>
            @empty
                <div class="aurora-empty">
                    <i data-lucide="target"></i>
                    <strong>Belum ada saving goal</strong>
                    <p>Mulai rencanakan target tabungan untuk tujuan keuanganmu.</p>

                    <a href="{{ route('user.saving-goals.create') }}">
                        Buat Target
                    </a>
                </div>
            @endforelse
        </div>

    </section>

</div>
@endsection
