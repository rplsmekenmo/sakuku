@extends('layouts.app')

@section('title', 'Financial Reports & Insights')
@section('page-heading', 'Financial Reports')

@section('content')

<div class="reports-page">

    <div class="reports-header-bar">
        <div class="page-heading">
            <h1>Laporan &amp; Insights</h1>
            <p>Ringkasan kondisi dan analitik keuanganmu — {{ $periodLabel }}.</p>
        </div>

        <div class="report-export-actions">
            <a href="{{ route('user.reports.export.pdf', ['period' => $period, 'month' => $selectedMonth]) }}"
               class="report-export-btn pdf">
                <i data-lucide="file-text"></i>
                Export PDF
            </a>

            <a href="{{ route('user.reports.export.excel', ['period' => $period, 'month' => $selectedMonth]) }}"
               class="report-export-btn excel">
                <i data-lucide="file-spreadsheet"></i>
                Export Excel
            </a>
        </div>
    </div>

    {{-- Filter Periode & Rentang Insights --}}
    <div class="report-filter-card">
        <form action="{{ route('user.reports.index') }}" method="GET">
            <input type="hidden" name="period" value="{{ $period }}">

            <div class="report-filter-input">
                <label for="month">Pilih Bulan / Tahun Acuan</label>
                <input
                    type="month"
                    id="month"
                    name="month"
                    value="{{ $selectedMonth }}"
                    required>
            </div>

            <div class="report-period-pills" role="group" aria-label="Rentang laporan">
                @foreach (['day' => 'Day', 'week' => 'Week', 'month' => 'Month', 'year' => 'Year'] as $key => $label)
                    <a href="{{ route('user.reports.index', ['period' => $key, 'month' => $selectedMonth]) }}"
                       class="report-period-pill {{ $period === $key ? 'active' : '' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <button type="submit" class="report-filter-button">
                <i data-lucide="filter"></i>
                Tampilkan
            </button>
        </form>
    </div>

    {{-- Ringkasan Keuangan --}}
    <div class="report-section">
        <div class="section-heading">
            <h2>Ringkasan Keuangan</h2>
            <p>Performa keuangan pada periode {{ $periodLabel }}.</p>
        </div>

        <div class="report-summary-grid">

            <div class="report-summary-card income">
                <div class="report-card-icon">
                    <i data-lucide="trending-up"></i>
                </div>
                <p>Total Pemasukan</p>
                <h3 class="financial-number">Rp {{ number_format($totalIncome, 0, ',', '.') }}</h3>
            </div>

            <div class="report-summary-card expense">
                <div class="report-card-icon">
                    <i data-lucide="trending-down"></i>
                </div>
                <p>Total Pengeluaran</p>
                <h3 class="financial-number">Rp {{ number_format($totalExpense, 0, ',', '.') }}</h3>
            </div>

            <div class="report-summary-card transfer">
                <div class="report-card-icon">
                    <i data-lucide="arrow-left-right"></i>
                </div>
                <p>Total Transfer</p>
                <h3 class="financial-number">Rp {{ number_format($totalTransfer, 0, ',', '.') }}</h3>
            </div>

            <div class="report-summary-card balance">
                <div class="report-card-icon">
                    <i data-lucide="wallet"></i>
                </div>
                <p>Selisih Pemasukan &amp; Pengeluaran</p>
                <h3 class="financial-number">Rp {{ number_format($balance, 0, ',', '.') }}</h3>
            </div>

        </div>
    </div>

    {{-- Analitik Lanjutan / Insights --}}
    <div class="report-section">
        <div class="section-heading">
            <h2>Analitik &amp; Insights</h2>
            <p>Indikator kesehatan arus kas pada periode terpilih.</p>
        </div>

        <div class="insight-kpi-grid">
            <div class="insight-kpi-card">
                <span>Tingkat Tabungan (Savings Rate)</span>
                <strong style="color: {{ $savingsRate >= 20 ? 'var(--income)' : ($savingsRate < 0 ? 'var(--expense)' : 'var(--primary)') }}">
                    {{ $savingsRate }}%
                </strong>
            </div>

            <div class="insight-kpi-card">
                <span>Rata-rata Pengeluaran / Hari</span>
                <strong class="financial-number">Rp {{ number_format($averageDailyExpense, 0, ',', '.') }}</strong>
            </div>

            <div class="insight-kpi-card">
                <span>Kategori Pengeluaran Terbesar</span>
                <strong>{{ $topExpenseCategories->first()['name'] ?? 'Belum ada data' }}</strong>
            </div>
        </div>
    </div>

    {{-- Grafik Pemasukan vs Pengeluaran --}}
    <div class="report-section">
        <div class="section-heading">
            <h2>Pemasukan vs Pengeluaran</h2>
            <p>Perbandingan tren aktivitas keuangan.</p>
        </div>

        <div class="report-content-card">
            <div class="report-chart-wrapper">
                <canvas
                    id="incomeExpenseChart"
                    data-labels='@json($chartLabels)'
                    data-income='@json(array_values($dailyIncome))'
                    data-expense='@json(array_values($dailyExpense))'></canvas>
            </div>
        </div>
    </div>

    {{-- Pengeluaran Berdasarkan Kategori --}}
    <div class="report-section">
        <div class="section-heading">
            <h2>Pengeluaran Berdasarkan Kategori</h2>
            <p>Distribusi &amp; persentase pengeluaran pada periode terpilih.</p>
        </div>

        <div class="report-content-card">

            @if ($expenseByCategory->count() > 0)

            <div class="category-chart-wrapper">
                <canvas
                    id="expenseCategoryChart"
                    data-labels='@json($expenseByCategory->keys()->values())'
                    data-values='@json($expenseByCategory->values()->values())'></canvas>
            </div>

            <div class="category-report-list">
                @foreach ($topExpenseCategories as $item)
                <div class="category-report-item">
                    <div class="category-report-info">
                        <span>{{ $item['name'] }} ({{ $item['percentage'] }}%)</span>
                        <strong class="financial-number">
                            Rp {{ number_format($item['amount'], 0, ',', '.') }}
                        </strong>
                    </div>
                    <div class="category-report-bar-track">
                        <div class="category-report-bar-fill" style="width: {{ min(100, $item['percentage']) }}%;"></div>
                    </div>
                </div>
                @endforeach
            </div>

            @else

            <div class="report-empty">
                <i data-lucide="chart-no-axes-column"></i>
                <p>Belum ada pengeluaran pada periode ini.</p>
            </div>

            @endif

        </div>
    </div>

    {{-- Riwayat Transaksi --}}
    <div class="report-section">
        <div class="section-heading">
            <h2>Riwayat Transaksi Periode Ini</h2>
            <p>Seluruh transaksi pada periode terpilih ({{ $transactions->count() }} transaksi).</p>
        </div>

        <div class="transaction-table-wrapper">

            @if ($transactions->count() > 0)

            <table class="transaction-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Jenis</th>
                        <th class="amount">Nominal</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($transactions as $transaction)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $transaction->transaction_date->format('d-m-Y') }}
                        </td>

                        <td><strong>{{ $transaction->title }}</strong></td>

                        <td>
                            {{ $transaction->category->name ?? '-' }}
                        </td>

                        <td>
                            @php
                            $typeClass = match($transaction->type) {
                                'income' => 'income',
                                'expense' => 'expense',
                                'transfer' => 'transfer',
                                default => 'other',
                            };
                            @endphp

                            <span class="transaction-type-badge {{ $typeClass }}">
                                {{ ucfirst($transaction->type) }}
                            </span>
                        </td>

                        <td class="amount">
                            <strong>
                                Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                            </strong>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            @else
            <div class="report-empty">
                <i data-lucide="receipt"></i>
                <p>Belum ada transaksi pada periode ini.</p>
            </div>
            @endif

        </div>
    </div>

</div>

@endsection
