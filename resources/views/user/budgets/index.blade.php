@extends('layouts.app')

@section('title', 'Budget Saya')

@section('page-heading', 'Budgets')

@section('content')

<div class="budget-page">

    {{-- PAGE HEADER --}}
    <div class="page-title">
        <div>
            <h1>Budget Saya</h1>
            <p>Kelola anggaran dan pantau pengeluaranmu.</p>
        </div>

        <a href="{{ route('user.budgets.create') }}" class="btn-primary">
            <i data-lucide="plus"></i>
            Tambah Budget
        </a>
    </div>

    {{-- NOTIFICATIONS --}}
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

    {{-- BUDGET LIST --}}
    <div class="budget-section">

        <div class="section-header">
            <h3>Daftar Budget</h3>
            <span class="transaction-count">
                {{ $budgets->total() }} Budget
            </span>
        </div>

        @if ($budgets->count() > 0)

        <div class="budget-grid">

            @foreach ($budgets as $budget)

            @php
            $progress = min(100, max(0, $budget->percentage));

            $conditionClass = match ($budget->budget_condition) {
            'Aman' => 'safe',
            'Hampir Habis' => 'warning',
            'Over Budget' => 'danger',
            default => 'neutral',
            };

            $conditionIcon = match ($budget->budget_condition) {
            'Aman' => 'shield-check',
            'Hampir Habis' => 'alert-triangle',
            'Over Budget' => 'alert-circle',
            default => 'calendar-clock',
            };
            @endphp

            <div class="card budget-card">

                {{-- CARD HEADER --}}
                <div class="budget-card-header">

                    <div class="budget-icon">
                        <i data-lucide="wallet"></i>
                    </div>

                    <div class="budget-card-actions">

                        <a href="{{ route('user.budgets.edit', $budget->id) }}"
                            class="action-edit"
                            title="Edit Budget">
                            <i data-lucide="pencil"></i>
                        </a>

                        <form
                            action="{{ route('user.budgets.destroy', $budget->id) }}"
                            method="POST"
                            data-confirm="Yakin ingin menghapus budget '{{ $budget->name }}'?">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="action-delete"
                                title="Hapus Budget">
                                <i data-lucide="trash-2"></i>
                            </button>

                        </form>

                    </div>

                </div>

                {{-- BUDGET NAME --}}
                <h3 class="budget-name">
                    {{ $budget->name }}
                </h3>

                <p class="budget-category">
                    <i data-lucide="tag"></i>
                    {{ $budget->category->name ?? 'Semua Kategori' }}
                </p>

                {{-- BUDGET AMOUNT --}}
                <div class="budget-amount">
                    <span>Total Anggaran</span>

                    <h2>
                        Rp {{ number_format($budget->amount, 0, ',', '.') }}
                    </h2>
                </div>

                {{-- PROGRESS --}}
                <div class="budget-progress-section">

                    <div class="budget-progress-info">
                        <span>Terpakai</span>

                        <strong>
                            {{ number_format($budget->percentage, 1) }}%
                        </strong>
                    </div>

                    <div class="budget-progress-track">
                        <div
                            class="budget-progress-bar {{ $conditionClass }}"
                            data-progress="{{ $progress }}">
                        </div>
                    </div>

                    <div class="budget-spending-info">

                        <span>
                            Rp {{ number_format($budget->spent, 0, ',', '.') }}
                            terpakai
                        </span>

                        <span>
                            Rp {{ number_format($budget->remaining, 0, ',', '.') }}
                            tersisa
                        </span>

                    </div>

                </div>

                {{-- CONDITION --}}
                <div class="budget-condition {{ $conditionClass }}">

                    <i data-lucide="{{ $conditionIcon }}"></i>

                    <span>{{ $budget->budget_condition }}</span>

                </div>

                {{-- DETAILS --}}
                <div class="budget-details">

                    <div>
                        <i data-lucide="calendar-days"></i>
                        <span>{{ ucfirst($budget->period) }}</span>
                    </div>

                    <div>
                        <i data-lucide="calendar"></i>
                        <span>
                            {{ $budget->start_date->format('d-m-Y') }}
                            –
                            {{ $budget->end_date?->format('d-m-Y') ?? 'Tanpa batas' }}
                        </span>
                    </div>

                </div>

                {{-- STATUS AND TOGGLE --}}
                <div class="budget-card-footer">

                    @if ($budget->is_active)
                    <span class="wallet-status active">
                        Aktif
                    </span>
                    @else
                    <span class="wallet-status inactive">
                        Nonaktif
                    </span>
                    @endif

                    <form
                        action="{{ route('user.budgets.toggle-status', $budget->id) }}"
                        method="POST">

                        @csrf
                        @method('PATCH')

                        <button type="submit" class="action-toggle">
                            {{ $budget->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>

                    </form>

                </div>

            </div>

            @endforeach

        </div>

        {{-- PAGINATION --}}
        <div class="transaction-pagination">
            {{ $budgets->links() }}
        </div>

        @else

        {{-- EMPTY STATE --}}
        <div class="card budget-empty">

            <i data-lucide="wallet" class="empty-icon"></i>

            <h3>Belum Ada Budget</h3>

            <p>
                Buat budget pertamamu untuk mulai mengontrol pengeluaran.
            </p>

            <a href="{{ route('user.budgets.create') }}" class="btn-primary">
                <i data-lucide="plus"></i>
                Buat Budget
            </a>

        </div>

        @endif

    </div>

</div>

@endsection