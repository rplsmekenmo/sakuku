@extends('layouts.admin')

@section('title', 'Category Management')
@section('page-heading', 'Category Management')

@section('content')

{{-- PAGE INTRO --}}
<div class="page-intro">
    <h2>Category Management</h2>
    <p>Kelola seluruh kategori transaksi yang tersedia di SakuKu.</p>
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

{{-- CATEGORY STATISTICS --}}
<div class="admin-stats-grid">

    <div class="admin-stat-card">
        <div class="admin-stat-info">
            <span>Total Categories</span>
            <h2>{{ number_format($categories->total()) }}</h2>
            <small>Jumlah kategori sesuai filter</small>
        </div>

        <div class="admin-stat-icon categories-icon">
            <i data-lucide="tags"></i>
        </div>
    </div>

</div>

{{-- CATEGORY TABLE --}}
<div class="admin-panel">

    <div class="admin-panel-header">
        <div>
            <h3>Available Categories</h3>
            <p>Daftar seluruh kategori transaksi SakuKu.</p>
        </div>

        <a href="{{ route('admin.categories.create') }}"
            class="admin-submit-btn">
            <i data-lucide="plus"></i>
            Tambah Kategori
        </a>
    </div>

    {{-- FILTER --}}
    <form action="{{ route('admin.categories.index') }}"
        method="GET"
        class="admin-filter-form">

        <div class="admin-form-group">
            <label for="type">Filter Tipe Kategori</label>

            <select name="type" id="type" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>

                <option value="income"
                    {{ request('type') == 'income' ? 'selected' : '' }}>
                    Income
                </option>

                <option value="expense"
                    {{ request('type') == 'expense' ? 'selected' : '' }}>
                    Expense
                </option>
            </select>
        </div>

        <a href="{{ route('admin.categories.index') }}"
            class="admin-cancel-btn">
            <i data-lucide="rotate-ccw"></i>
            Reset
        </a>

    </form>

    {{-- TABLE --}}
    <div class="admin-table-wrapper">

        <table class="admin-table">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Category</th>
                    <th>Type</th>
                    <th>Icon</th>
                    <th>Color</th>
                    <th>Default</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($categories as $category)

                <tr>
                    {{-- NUMBER --}}
                    <td>
                        {{ $categories->firstItem() + $loop->index }}
                    </td>

                    {{-- CATEGORY NAME --}}
                    <td>
                        <div class="admin-user-cell">

                            <div class="admin-category-icon"
                                 style="{{ $category->color ? 'background: ' . $category->color . '20; color: ' . $category->color . ';' : '' }}">
                                <i data-lucide="{{ $category->icon ?: 'tag' }}"></i>
                            </div>

                            <strong>{{ $category->name }}</strong>

                        </div>
                    </td>

                    {{-- TYPE --}}
                    <td>
                        <span class="admin-role-badge {{ $category->type === 'income' ? 'role-admin' : 'role-user' }}">
                            {{ ucfirst($category->type) }}
                        </span>
                    </td>

                    {{-- ICON --}}
                    <td>
                        <span class="admin-category-icon-text">
                            {{ $category->icon ?? '-' }}
                        </span>
                    </td>

                    {{-- COLOR --}}
                    <td>
                        <div class="admin-color-cell">

                            @if ($category->color)
                                <span class="admin-color-swatch"
                                    style="background-color: {{ $category->color }};">
                                </span>

                                <span>{{ $category->color }}</span>
                            @else
                                -
                            @endif

                        </div>
                    </td>

                    {{-- DEFAULT --}}
                    <td>
                        @if ($category->is_default)
                            <span class="admin-status status-active">
                                Default
                            </span>
                        @else
                            <span class="admin-status status-inactive">
                                Personal
                            </span>
                        @endif
                    </td>

                    {{-- ACTIONS --}}
                    <td>
                        <div class="admin-action-group">

                            {{-- EDIT --}}
                            <a href="{{ route('admin.categories.edit', $category->id) }}"
                                class="admin-action-btn action-detail"
                                title="Edit">
                                <i data-lucide="pencil"></i>
                            </a>

                            {{-- DELETE --}}
                            <form
                                action="{{ route('admin.categories.destroy', $category->id) }}"
                                method="POST"
                                data-confirm="Yakin ingin menghapus kategori '{{ $category->name }}'? Tindakan ini tidak dapat dibatalkan!">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="admin-action-btn action-danger"
                                    title="Delete">
                                    <i data-lucide="trash-2"></i>
                                </button>

                            </form>

                        </div>
                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="7" class="admin-empty-state">
                        <i data-lucide="tags"></i>
                        <p>Belum ada kategori tersedia.</p>
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- PAGINATION --}}
    <div class="admin-pagination">
        {{ $categories->withQueryString()->links() }}
    </div>

</div>

@endsection