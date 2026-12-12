@extends('layouts.app')

@section('title', 'Financial Calendar')

@section('page-heading', 'Financial Calendar')

@section('content')

@php
    $previousMonth = $date->copy()->subMonth();
    $nextMonth = $date->copy()->addMonth();

    $calendarStart = $date->copy()
        ->startOfMonth()
        ->startOfWeek(\Carbon\Carbon::MONDAY);

    $calendarEnd = $date->copy()
        ->endOfMonth()
        ->endOfWeek(\Carbon\Carbon::SUNDAY);

    $currentDay = $calendarStart->copy();

    $calendarPayload = [];
    foreach ($calendarTransactions as $dayKey => $dayItems) {
        $calendarPayload[$dayKey] = $dayItems->map(function ($t) {
            return [
                'id' => $t->id,
                'title' => $t->title,
                'type' => $t->type,
                'typeLabel' => ucfirst($t->type),
                'amount' => (float) $t->amount,
                'category' => $t->category?->name ?? ($t->type === 'transfer' ? 'Transfer' : 'Tanpa Kategori'),
                'wallet' => $t->wallet?->name ?? '-',
                'url' => route('user.transactions.show', $t->id),
            ];
        })->values()->all();
    }
@endphp

<div class="financial-calendar-page">

    {{-- PAGE HEADER --}}
    <div class="page-title">
        <div>
            <h1>Financial Calendar</h1>
            <p>Klik tanggal pada kalender untuk melihat ringkasan transaksi harian.</p>
        </div>
    </div>

    {{-- MONTH NAVIGATION --}}
    <div class="calendar-navigation card">

        <a href="{{ route('user.financial-calendar.index', [
            'month' => $previousMonth->month,
            'year' => $previousMonth->year
        ]) }}" class="calendar-nav-btn">
            <i data-lucide="chevron-left"></i>
            Sebelumnya
        </a>

        <h2>{{ $date->translatedFormat('F Y') }}</h2>

        <a href="{{ route('user.financial-calendar.index', [
            'month' => $nextMonth->month,
            'year' => $nextMonth->year
        ]) }}" class="calendar-nav-btn">
            Berikutnya
            <i data-lucide="chevron-right"></i>
        </a>

    </div>

    {{-- MONTHLY SUMMARY --}}
    <div class="calendar-summary-grid">

        <div class="card calendar-summary-card">
            <div class="summary-icon income">
                <i data-lucide="trending-up"></i>
            </div>

            <span>Total Pemasukan</span>

            <h3 class="financial-number">
                Rp {{ number_format($totalIncome, 0, ',', '.') }}
            </h3>
        </div>

        <div class="card calendar-summary-card">
            <div class="summary-icon expense">
                <i data-lucide="trending-down"></i>
            </div>

            <span>Total Pengeluaran</span>

            <h3 class="financial-number">
                Rp {{ number_format($totalExpense, 0, ',', '.') }}
            </h3>
        </div>

        <div class="card calendar-summary-card">
            <div class="summary-icon transfer">
                <i data-lucide="arrow-left-right"></i>
            </div>

            <span>Total Transfer</span>

            <h3 class="financial-number">
                Rp {{ number_format($totalTransfer, 0, ',', '.') }}
            </h3>
        </div>

    </div>

    {{-- CALENDAR --}}
    <div class="card calendar-main-card">

        <div class="calendar-heading">
            <h3>Aktivitas Bulanan</h3>

            <div class="calendar-legend">
                <span><i class="legend-dot income"></i> Pemasukan</span>
                <span><i class="legend-dot expense"></i> Pengeluaran</span>
                <span><i class="legend-dot transfer"></i> Transfer</span>
            </div>
        </div>

        <div class="calendar-table-wrapper">

            <table class="financial-calendar-table">

                <thead>
                    <tr>
                        <th>Sen</th>
                        <th>Sel</th>
                        <th>Rab</th>
                        <th>Kam</th>
                        <th>Jum</th>
                        <th>Sab</th>
                        <th>Min</th>
                    </tr>
                </thead>

                <tbody>

                    @while ($currentDay <= $calendarEnd)

                        <tr>

                            @for ($i = 0; $i < 7; $i++)

                                @php
                                    $dayKey = $currentDay->format('Y-m-d');
                                    $dayLabel = $currentDay->translatedFormat('l, d F Y');

                                    $dayTransactions = $calendarTransactions->get(
                                        $dayKey,
                                        collect()
                                    );

                                    $isCurrentMonth = $currentDay->month === $date->month;
                                @endphp

                                <td
                                    class="{{ $isCurrentMonth ? 'current-month-day' : 'other-month' }} {{ $dayTransactions->isNotEmpty() ? 'has-transactions' : '' }}"
                                    data-calendar-day="{{ $dayKey }}"
                                    data-calendar-label="{{ $dayLabel }}">

                                    <div class="calendar-day-number">
                                        {{ $currentDay->day }}
                                    </div>

                                    <div class="calendar-day-transactions">

                                        @foreach ($dayTransactions->take(3) as $transaction)

                                            <div class="calendar-transaction {{ $transaction->type }}">

                                                @if ($transaction->type === 'income')
                                                    <i data-lucide="trending-up"></i>
                                                @elseif ($transaction->type === 'expense')
                                                    <i data-lucide="trending-down"></i>
                                                @else
                                                    <i data-lucide="arrow-left-right"></i>
                                                @endif

                                                <span>
                                                    {{ $transaction->title }}
                                                </span>

                                            </div>

                                        @endforeach

                                        @if ($dayTransactions->count() > 3)
                                            <small style="font-size: 10px; color: var(--primary); font-weight: 700;">
                                                +{{ $dayTransactions->count() - 3 }} lainnya
                                            </small>
                                        @endif

                                    </div>

                                </td>

                                @php
                                    $currentDay->addDay();
                                @endphp

                            @endfor

                        </tr>

                    @endwhile

                </tbody>

            </table>

        </div>

    </div>

    {{-- INTERACTIVE SELECTED DATE DETAIL --}}
    <div class="card calendar-detail-panel" id="calendarDayDetail">
        <div class="calendar-detail-header">
            <div>
                <span style="font-size: 11.5px; color: var(--text-muted);">Ringkasan Tanggal Terpilih</span>
                <h3 id="calendarDetailDate" style="font-size: 17px;">Pilih tanggal pada kalender</h3>
            </div>

            <div class="calendar-detail-summary" id="calendarDetailSummary"></div>
        </div>

        <div class="calendar-detail-list" id="calendarDetailList">
            <p class="calendar-detail-empty">Klik salah satu tanggal di kalender untuk melihat detail transaksi.</p>
        </div>
    </div>

    <script type="application/json" id="calendarTransactionsData">@json($calendarPayload)</script>

    {{-- TRANSACTION LIST --}}
    <div class="calendar-transaction-section">

        <div class="section-header">
            <h3>Daftar Transaksi Bulan Ini</h3>
            <span class="transaction-count">{{ $transactions->count() }} Transaksi</span>
        </div>

        @if ($transactions->count() > 0)

            <div class="transaction-table-wrapper">

                <table class="transaction-table">

                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Judul</th>
                            <th class="amount">Nominal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($transactions as $transaction)

                            <tr>

                                <td>
                                    {{ $transaction->transaction_date->format('d-m-Y') }}
                                </td>

                                <td>
                                    <span class="transaction-type">

                                        @if ($transaction->type === 'income')
                                            <i data-lucide="trending-up" class="transaction-icon income"></i>
                                            Income
                                        @elseif ($transaction->type === 'expense')
                                            <i data-lucide="trending-down" class="transaction-icon expense"></i>
                                            Expense
                                        @else
                                            <i data-lucide="arrow-left-right" class="transaction-icon transfer"></i>
                                            Transfer
                                        @endif

                                    </span>
                                </td>

                                <td><strong>{{ $transaction->title }}</strong></td>

                                <td class="amount">
                                    Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                </td>

                                <td>
                                    <a href="{{ route('user.transactions.show', $transaction->id) }}" class="action-detail">
                                        Detail
                                    </a>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div class="card calendar-empty">
                <i data-lucide="calendar-days"></i>
                <p>Belum ada transaksi bulan ini.</p>
            </div>

        @endif

    </div>

</div>

@endsection
