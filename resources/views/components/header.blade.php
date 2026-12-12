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
            <h3>@yield('page-heading', 'Dashboard')</h3>
            <p>Welcome back! Here's your financial overview.</p>
        </div>
    </div>

    <div class="header-right">

        {{-- Theme Toggle --}}
        <button
            type="button"
            class="theme-toggle-btn"
            id="themeToggle"
            aria-label="Switch theme"
            title="Switch theme"
        >
            <i data-lucide="moon"></i>
        </button>

        {{-- Functional Notification Dropdown --}}
        @php
            $notifications = $headerNotifications ?? [];
        @endphp
        <div class="notification-wrapper" id="notificationWrapper">
            <button
                class="notification-btn"
                id="notificationToggle"
                type="button"
                aria-label="Notifikasi"
                aria-expanded="false"
                data-notification-ids='@json(collect($notifications)->pluck("id")->values())'
            >
                <i data-lucide="bell"></i>
                @if (count($notifications) > 0)
                    <span class="notification-badge" id="notificationBadge">{{ count($notifications) }}</span>
                @endif
            </button>

            <div class="notification-dropdown" id="notificationDropdown" hidden>
                <div class="notification-dropdown-header">
                    <div>
                        <strong>Notifikasi</strong>
                        <span>{{ count($notifications) }} pengingat</span>
                    </div>

                    @if (count($notifications) > 0)
                        <button type="button" class="notification-read-all" id="notificationReadAll">
                            Tandai dibaca
                        </button>
                    @endif
                </div>

                <div class="notification-dropdown-list">
                    @forelse ($notifications as $notification)
                        <a href="{{ $notification['url'] }}" class="notification-item notification-{{ $notification['type'] }}">
                            <div class="notification-item-icon">
                                <i data-lucide="{{ $notification['icon'] }}"></i>
                            </div>
                            <div class="notification-item-body">
                                <strong>{{ $notification['title'] }}</strong>
                                <p>{{ $notification['message'] }}</p>
                            </div>
                        </a>
                    @empty
                        <div class="notification-empty">
                            <i data-lucide="bell-off"></i>
                            <p>Semua keuanganmu terkendali. Belum ada notifikasi baru.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- User Profile --}}
        <a href="{{ route('user.settings.index') }}" class="user-profile" title="Pengaturan Akun">
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
            </div>

            <div class="user-info">
                <strong>{{ auth()->user()->name ?? 'User' }}</strong>
                <small>ID #{{ auth()->user()->public_id ?? ucfirst(auth()->user()->role ?? 'user') }}</small>
            </div>
        </a>

    </div>

</header>
