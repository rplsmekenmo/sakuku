<div class="sidebar-header-row">
    <div class="sidebar-brand">
        <h2>
            <img src="{{ asset('icons/icon-192.png') }}" alt="SakuKu" class="brand-logo">
            <span>SakuKu</span>
        </h2>
        <p>Administrator Panel</p>
    </div>

    <button type="button" class="sidebar-close-btn" data-drawer-close aria-label="Tutup menu">
        <i data-lucide="x"></i>
    </button>
</div>

<div class="sidebar-menu">

    <p class="menu-label">ADMINISTRATOR</p>

    {{-- Dashboard --}}
    <a href="{{ route('admin.dashboard') }}"
        class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
        @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>
        <i data-lucide="layout-dashboard" class="menu-icon"></i>
        <span>Dashboard</span>
    </a>

    {{-- Users --}}
    <a href="{{ route('admin.users.index') }}"
        class="menu-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
        @if(request()->routeIs('admin.users.*')) aria-current="page" @endif>
        <i data-lucide="users" class="menu-icon"></i>
        <span>Users</span>
    </a>

    {{-- Categories --}}
    <a href="{{ route('admin.categories.index') }}"
        class="menu-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
        @if(request()->routeIs('admin.categories.*')) aria-current="page" @endif>
        <i data-lucide="tags" class="menu-icon"></i>
        <span>Categories</span>
    </a>

    <p class="menu-label">ACCOUNT</p>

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
    <small>Administrator Panel</small>
</div>
