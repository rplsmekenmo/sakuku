@extends('layouts.app')

@section('title', 'Kategori Saya')
@section('page-heading', 'Categories')

@section('content')

<div class="wallet-page">

    {{-- PAGE HEADER --}}
    <div class="page-title">
        <div>
            <h1>Kategori Saya</h1>
            <p>Daftar kategori bawaan SakuKu dan kategori pribadi kamu.</p>
        </div>

        <a href="{{ route('user.categories.create') }}" class="btn-primary">
            <i data-lucide="plus"></i>
            Tambah Kategori Personal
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

    {{-- CATEGORY TABLE --}}
    <div class="wallet-section">

        <div class="section-header">
            <h3>Daftar Kategori</h3>
            <span class="transaction-count">
                {{ $categories->total() }} Kategori
            </span>
        </div>

        @if ($categories->count() > 0)

        <div class="transaction-table-wrapper">

            <table class="transaction-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Tipe</th>
                        <th>Ikon</th>
                        <th>Warna</th>
                        <th>Kepemilikan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($categories as $category)

                    <tr>
                        <td>{{ $categories->firstItem() + $loop->index }}</td>

                        <td class="wallet-name">
                            <span style="display: inline-flex; align-items: center; gap: 9px;">
                                <span style="width: 30px; height: 30px; border-radius: 9px; display: inline-flex; align-items: center; justify-content: center; background: {{ $category->color ? $category->color . '20' : 'var(--primary-light)' }}; color: {{ $category->color ?: 'var(--primary)' }};">
                                    <i data-lucide="{{ $category->icon ?: 'tag' }}" style="width: 15px; height: 15px;"></i>
                                </span>
                                {{ $category->name }}
                            </span>
                        </td>

                        <td>
                            <span class="transaction-type-badge {{ $category->type }}">
                                {{ $category->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                            </span>
                        </td>

                        <td>{{ $category->icon ?? '-' }}</td>

                        <td>
                            @if ($category->color)
                                <div class="admin-color-cell">
                                    <span class="admin-color-swatch" style="background-color: {{ $category->color }};"></span>
                                    <span>{{ $category->color }}</span>
                                </div>
                            @else
                                -
                            @endif
                        </td>

                        <td>
                            @if ($category->is_default)
                                <span class="wallet-status active">Global</span>
                            @else
                                <span class="wallet-status inactive">Personal</span>
                            @endif
                        </td>

                        <td>
                            @if (!$category->is_default)
                                <div class="transaction-actions">
                                    <a href="{{ route('user.categories.edit', $category->id) }}" class="action-edit">
                                        <i data-lucide="pencil"></i>
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('user.categories.destroy', $category->id) }}"
                                        method="POST"
                                        data-confirm="Yakin ingin menghapus kategori '{{ $category->name }}'?">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="action-delete">
                                            <i data-lucide="trash-2"></i>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span class="transaction-muted">-</span>
                            @endif
                        </td>
                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <div class="transaction-pagination">
            {{ $categories->links() }}
        </div>

        @else

        <div class="card wallet-empty">
            <i data-lucide="tags" class="empty-icon"></i>
            <h3>Belum Ada Kategori</h3>
            <p>Tambahkan kategori personal pertamamu untuk mengelompokkan transaksi.</p>
        </div>

        @endif

    </div>

</div>

@endsection
