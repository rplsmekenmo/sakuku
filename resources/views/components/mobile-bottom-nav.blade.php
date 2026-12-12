<nav class="mobile-bottom-nav" aria-label="Navigasi Mobile">
    @if (auth()->user()?->role === 'admin')
        <a href="{{ route('admin.dashboard') }}"
            class="mobile-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i data-lucide="layout-dashboard"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.users.index') }}"
            class="mobile-nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i data-lucide="users"></i>
            <span>Users</span>
        </a>

        <a href="{{ route('admin.categories.index') }}"
            class="mobile-nav-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <i data-lucide="tags"></i>
            <span>Kategori</span>
        </a>

        <button type="button" class="mobile-nav-item" data-drawer-open>
            <i data-lucide="menu"></i>
            <span>Menu</span>
        </button>
    @else
        <a href="{{ route('user.dashboard') }}"
            class="mobile-nav-item {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
            <i data-lucide="layout-dashboard"></i>
            <span>Home</span>
        </a>

        <a href="{{ route('user.wallets.index') }}"
            class="mobile-nav-item {{ request()->routeIs('user.wallets.*') ? 'active' : '' }}">
            <i data-lucide="wallet"></i>
            <span>Wallet</span>
        </a>

        <div class="mobile-nav-fab-wrap">
            <button type="button" class="mobile-nav-fab" id="mobileQuickAddBtn" aria-label="Tambah transaksi cepat" aria-expanded="false">
                <i data-lucide="plus"></i>
            </button>

            <div class="mobile-quick-add-menu" id="mobileQuickAddMenu" hidden>
                <a href="{{ route('user.income.create') }}">
                    <i data-lucide="trending-up"></i>
                    <span>Pemasukan</span>
                </a>
                <a href="{{ route('user.expense.create') }}">
                    <i data-lucide="trending-down"></i>
                    <span>Pengeluaran</span>
                </a>
                <a href="{{ route('user.transfer.create') }}">
                    <i data-lucide="arrow-left-right"></i>
                    <span>Transfer</span>
                </a>
            </div>
        </div>

        <a href="{{ route('user.transactions.history') }}"
            class="mobile-nav-item {{ request()->routeIs('user.transactions.*', 'user.income.*', 'user.expense.*', 'user.transfer.*') ? 'active' : '' }}">
            <i data-lucide="arrow-left-right"></i>
            <span>Transaksi</span>
        </a>

        <button type="button" class="mobile-nav-item" data-drawer-open>
            <i data-lucide="menu"></i>
            <span>Menu</span>
        </button>
    @endif
</nav>
