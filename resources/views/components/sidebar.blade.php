<div class="sidebar-header-row">
    <div class="sidebar-brand">
        <h2>
            <img src="{{ asset('icons/icon-192.png') }}" alt="SakuKu" class="brand-logo">
            <span>SakuKu</span>
        </h2>
        <p>Personal Finance Manager</p>
    </div>

    <button type="button" class="sidebar-close-btn" data-drawer-close aria-label="Tutup menu">
        <i data-lucide="x"></i>
    </button>
</div>

<div class="sidebar-menu">

    <p class="menu-label">MENU UTAMA</p>

    {{-- Dashboard --}}
    <a href="{{ route('user.dashboard') }}"
        class="menu-item {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
        <i data-lucide="layout-dashboard" class="menu-icon"></i>
        <span>Dashboard</span>
    </a>

    {{-- Wallet --}}
    <a href="{{ route('user.wallets.index') }}"
        class="menu-item {{ request()->routeIs('user.wallets.*') ? 'active' : '' }}">
        <i data-lucide="wallet" class="menu-icon"></i>
        <span>Wallet</span>
    </a>

    {{-- Transactions --}}
    <a href="{{ route('user.transactions.history') }}"
        class="menu-item {{ request()->routeIs('user.transactions.*', 'user.income.*', 'user.expense.*', 'user.transfer.*') ? 'active' : '' }}">
        <i data-lucide="arrow-left-right" class="menu-icon"></i>
        <span>Transactions</span>
    </a>

    {{-- Categories --}}
    <a href="{{ route('user.categories.index') }}"
        class="menu-item {{ request()->routeIs('user.categories.*') ? 'active' : '' }}">
        <i data-lucide="tags" class="menu-icon"></i>
        <span>Categories</span>
    </a>

    {{-- Budgets --}}
    <a href="{{ route('user.budgets.index') }}"
        class="menu-item {{ request()->routeIs('user.budgets.*') ? 'active' : '' }}">
        <i data-lucide="chart-pie" class="menu-icon"></i>
        <span>Budgets</span>
    </a>

    {{-- Saving Goals --}}
    <a href="{{ route('user.saving-goals.index') }}"
        class="menu-item {{ request()->routeIs('user.saving-goals.*') ? 'active' : '' }}">
        <i data-lucide="target" class="menu-icon"></i>
        <span>Saving Goals</span>
    </a>

    {{-- Financial Calendar --}}
    <a href="{{ route('user.financial-calendar.index') }}"
        class="menu-item {{ request()->routeIs('user.financial-calendar.*') ? 'active' : '' }}">
        <i data-lucide="calendar-days" class="menu-icon"></i>
        <span>Financial Calendar</span>
    </a>

    {{-- Reports --}}
    <a href="{{ route('user.reports.index') }}"
        class="menu-item {{ request()->routeIs('user.reports.*') ? 'active' : '' }}">
        <i data-lucide="chart-no-axes-column-increasing" class="menu-icon"></i>
        <span>Reports</span>
    </a>

    <p class="menu-label">AKUN</p>

    {{-- Settings --}}
    <a href="{{ route('user.settings.index') }}"
        class="menu-item {{ request()->routeIs('user.settings.*') ? 'active' : '' }}">
        <i data-lucide="settings" class="menu-icon"></i>
        <span>Settings</span>
    </a>

    {{-- Logout --}}
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="menu-item menu-logout-btn">
            <i data-lucide="log-out" class="menu-icon"></i>
            <span>Logout</span>
        </button>
    </form>

</div>

<div class="sidebar-footer">
    <p>© 2026 SakuKu</p>
    <small>Manage your money wisely.</small>
</div>
