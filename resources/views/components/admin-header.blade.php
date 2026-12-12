<header class="main-header">

    <div class="header-left-wrap">
        <button
            type="button"
            class="mobile-menu-trigger"
            data-drawer-open
            aria-label="Buka menu navigasi">
            <i data-lucide="menu"></i>
        </button>

        <div class="header-left">
            <h3>@yield('page-heading', 'Admin Dashboard')</h3>
            <p>Welcome to SakuKu Administrator Panel.</p>
        </div>
    </div>

    <div class="header-right">

        <button
            type="button"
            class="theme-toggle-btn"
            id="themeToggle"
            aria-label="Switch theme"
            title="Switch theme"
        >
            <i data-lucide="moon"></i>
        </button>

        <div class="user-profile">
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </div>

            <div class="user-info">
                <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>
                <small>Administrator</small>
            </div>
        </div>

    </div>

</header>
