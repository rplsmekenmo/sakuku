<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Dashboard') | SakuKu</title>

    <link rel="manifest" href="/manifest.webmanifest">
    <meta name="theme-color" content="#7C4DFF" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#0E0A1F" media="(prefers-color-scheme: dark)">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">

    <script>
        (function() {
            try {
                const savedTheme = localStorage.getItem('sakuku-theme');
                const theme = savedTheme === 'dark' ? 'dark' : 'light';
                document.documentElement.setAttribute('data-theme', theme);
            } catch (error) {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link rel="preload" as="style"
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
        media="print"
        onload="this.media='all'">
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
            rel="stylesheet">
    </noscript>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body>

    @include('components.aurora-background')

    <div class="app-container">

        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        {{-- Admin Sidebar --}}
        <aside class="sidebar" id="appSidebar">
            @include('components.admin-sidebar')
        </aside>

        {{-- Main Content --}}
        <main class="main-content">

            {{-- Admin Header --}}
            @include('components.admin-header')

            {{-- Page Content --}}
            <section class="page-content">
                @yield('content')
            </section>

        </main>

    </div>

    @include('components.mobile-bottom-nav')
    @include('components.confirm-modal')

    @stack('scripts')

</body>

</html>
