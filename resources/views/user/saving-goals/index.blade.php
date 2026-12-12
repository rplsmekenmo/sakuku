@extends('layouts.app')

@section('title', 'Saving Goals')

@section('page-heading', 'Saving Goals')

@section('content')
<div class="saving-goals-page">

    {{-- PAGE HEADER --}}
    <div class="page-title">
        <div>
            <h1>Target Tabungan</h1>
            <p>Rencanakan dan pantau perjalanan tabunganmu.</p>
        </div>

        <a href="{{ route('user.saving-goals.create') }}" class="btn-primary">
            <i data-lucide="plus"></i>
            Tambah Target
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

    @if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
        <p>{{ $error }}</p>
        @endforeach
    </div>
    @endif

    {{-- GOALS LIST --}}
    <div class="saving-goals-section">

        <div class="section-heading">
            <h3>Daftar Target Tabungan</h3>
            <span>{{ $savingGoals->total() }} Target</span>
        </div>

        @if ($savingGoals->count() > 0)

        <div class="saving-goals-grid">

            @foreach ($savingGoals as $goal)

            @php
            $percentage = $goal->target_amount > 0
            ? round(($goal->current_amount / $goal->target_amount) * 100, 1)
            : 0;

            $progressWidth = min(max($percentage, 0), 100);
            @endphp

            <div class="card saving-goal-card">

                {{-- CARD HEADER --}}
                <div class="saving-goal-header">

                    <div class="saving-goal-icon">
                        <i data-lucide="target"></i>
                    </div>

                    <div class="saving-goal-actions">

                        <a href="{{ route('user.saving-goals.edit', $goal->id) }}"
                            class="action-icon edit"
                            title="Edit">
                            <i data-lucide="pencil"></i>
                        </a>

                        <form
                            action="{{ route('user.saving-goals.destroy', $goal->id) }}"
                            method="POST"
                            data-confirm="Yakin ingin menghapus target tabungan '{{ $goal->name }}'?">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="action-icon delete"
                                title="Hapus">
                                <i data-lucide="trash-2"></i>
                            </button>
                        </form>

                    </div>
                </div>

                {{-- GOAL INFORMATION --}}
                <div class="saving-goal-info">

                    <h3>{{ $goal->name }}</h3>

                    @if ($goal->description)
                    <p>{{ $goal->description }}</p>
                    @endif

                </div>

                {{-- TARGET AMOUNT --}}
                <div class="saving-goal-target">
                    <span>Total Target</span>

                    <h2>
                        Rp {{ number_format($goal->target_amount, 0, ',', '.') }}
                    </h2>
                </div>

                {{-- PROGRESS --}}
                <div class="saving-goal-progress">

                    <div class="progress-info">
                        <span>Terkumpul</span>
                        <strong>{{ $percentage }}%</strong>
                    </div>

                    <div class="progress-track">
                        <div
                            class="progress-bar"
                            role="progressbar"
                            data-progress="{{ $progressWidth }}"
                            aria-valuenow="{{ $progressWidth }}"
                            aria-valuemin="0"
                            aria-valuemax="100">
                        </div>
                    </div>

                    <div class="saving-goal-amounts">
                        <span>
                            Rp {{ number_format($goal->current_amount, 0, ',', '.') }}
                        </span>

                        <span>
                            Target Rp {{ number_format($goal->target_amount, 0, ',', '.') }}
                        </span>
                    </div>

                </div>

                {{-- STATUS AND DEADLINE --}}
                <div class="saving-goal-details">

                    <div>
                        <i data-lucide="calendar"></i>

                        <span>
                            {{ $goal->target_date
                                        ? $goal->target_date->format('d-m-Y')
                                        : 'Tanpa deadline' }}
                        </span>
                    </div>

                    <span class="goal-status {{ $goal->status }}">
                        {{ ucfirst($goal->status) }}
                    </span>

                </div>

                @if ($goal->status !== 'completed')
                <div class="saving-goal-status-action">
                    <form
                        action="{{ route('user.saving-goals.toggle-status', $goal->id) }}"
                        method="POST">
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="action-toggle">
                            {{ $goal->status === 'active' ? 'Jeda Target' : 'Aktifkan Target' }}
                        </button>
                    </form>
                </div>
                @endif

                {{-- UPDATE PROGRESS --}}
                @if ($goal->status !== 'completed')

                <div class="saving-goal-form">

                    <h4>Update Tabungan</h4>

                    <form
                        action="{{ route('user.saving-goals.progress', $goal->id) }}"
                        method="POST">

                        @csrf
                        @method('PATCH')

                        <div class="form-group">
                            <label>Jumlah (Rp)</label>

                            <input
                                type="number"
                                name="amount"
                                min="0.01"
                                step="0.01"
                                placeholder="Masukkan jumlah"
                                required>
                        </div>

                        <div class="form-group">
                            <label>Aksi</label>

                            <select name="action" required>
                                <option value="add">Tambah Tabungan</option>
                                <option value="subtract">Kurangi Tabungan</option>
                            </select>
                        </div>

                        <button type="submit" class="btn-primary btn-update">
                            <i data-lucide="refresh-cw"></i>
                            Update Progress
                        </button>

                    </form>

                </div>

                @else

                <div class="goal-completed-message">
                    <i data-lucide="check-circle"></i>
                    Target tabungan berhasil dicapai!
                </div>

                @endif

            </div>

            @endforeach

        </div>

        {{-- PAGINATION --}}
        <div class="transaction-pagination">
            {{ $savingGoals->links() }}
        </div>

        @else

        <div class="card saving-goal-empty">
            <i data-lucide="piggy-bank"></i>

            <h3>Belum Ada Target Tabungan</h3>

            <p>
                Mulai buat target tabungan pertamamu dan wujudkan rencana keuanganmu.
            </p>

            <a href="{{ route('user.saving-goals.create') }}" class="btn-primary">
                <i data-lucide="plus"></i>
                Buat Target
            </a>
        </div>

        @endif

    </div>

</div>
@endsection