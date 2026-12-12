@extends('layouts.app')

@section('title', 'Wallet Saya')

@section('page-heading', 'Wallet')

@section('content')

<div class="wallet-page">

    {{-- PAGE HEADER --}}
    <div class="page-title">
        <div>
            <h1>Wallet Saya</h1>
            <p>Kelola seluruh wallet dan pantau saldo keuanganmu secara real-time.</p>
        </div>

        <a href="{{ route('user.wallets.create') }}" class="btn-primary">
            <i data-lucide="plus"></i>
            Tambah Wallet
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

    {{-- AURORA WALLET CARDS --}}
    <div class="wallet-section">

        <div class="section-header">
            <h3>Daftar Wallet</h3>
            <span class="transaction-count">
                {{ $wallets->total() }} Wallet
            </span>
        </div>

        @if ($wallets->count() > 0)

        <div class="aurora-wallet-cards-grid">

            @foreach ($wallets as $wallet)
                @php
                    $currencyPrefix = $wallet->currency === 'USD' ? '$' : ($wallet->currency === 'IDR' ? 'Rp' : $wallet->currency);
                    $typeLabel = match ($wallet->type) {
                        'cash' => 'Tunai',
                        'bank' => 'Bank',
                        'e_wallet' => 'E-Wallet',
                        default => ucfirst($wallet->type),
                    };
                @endphp

                <div class="aurora-wallet-card {{ $wallet->is_active ? '' : 'is-inactive' }}"
                     style="--card-accent: {{ $wallet->color ?? '#7C4DFF' }}">

                    <div class="aurora-wallet-card-top">
                        <span class="aurora-wallet-chip">
                            <i data-lucide="{{ $wallet->icon ?: 'wallet' }}"></i>
                            {{ $typeLabel }} · {{ $wallet->currency }}
                        </span>

                        <span class="aurora-wallet-status-pill">
                            {{ $wallet->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>

                    <div class="aurora-wallet-card-body">
                        <span>{{ $wallet->name }}</span>
                        <h2 class="financial-number">
                            {{ $currencyPrefix }} {{ number_format($wallet->current_balance, 0, ',', '.') }}
                        </h2>
                    </div>

                    <div class="aurora-wallet-card-footer">
                        <div class="aurora-wallet-card-actions">
                            <a href="{{ route('user.wallets.show', $wallet->id) }}" class="aurora-wallet-card-btn">
                                <i data-lucide="eye"></i>
                                Detail
                            </a>

                            <a href="{{ route('user.wallets.edit', $wallet->id) }}" class="aurora-wallet-card-btn">
                                <i data-lucide="pencil"></i>
                                Edit
                            </a>

                            <form action="{{ route('user.wallets.toggle-status', $wallet->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="aurora-wallet-card-btn">
                                    <i data-lucide="power"></i>
                                    {{ $wallet->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>

                            <form action="{{ route('user.wallets.destroy', $wallet->id) }}"
                                  method="POST"
                                  data-confirm="Yakin ingin menghapus Wallet '{{ $wallet->name }}'?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="aurora-wallet-card-btn" title="Hapus Wallet">
                                    <i data-lucide="trash-2"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                </div>

            @endforeach

        </div>

        <div class="transaction-pagination">
            {{ $wallets->links() }}
        </div>

        @else

        <div class="card wallet-empty">
            <i data-lucide="wallet" class="empty-icon"></i>
            <h3>Belum Ada Wallet</h3>
            <p>Tambahkan wallet pertamamu untuk mulai mengelola keuangan.</p>
        </div>

        @endif

    </div>

</div>

@endsection
