<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Authentication') | SakuKu</title>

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
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    </noscript>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .auth-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px 20px;
            position: relative;
            z-index: 1;
        }

        .auth-theme-bar {
            position: fixed;
            top: 18px;
            right: 18px;
            z-index: 50;
        }

        .auth-wrapper {
            width: 100%;
            max-width: 1040px;
            min-height: 620px;
            display: grid;
            grid-template-columns: 1fr 1.05fr;
            background: var(--surface-glass);
            border: 1px solid var(--border);
            border-radius: 28px;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
        }

        .auth-brand {
            position: relative;
            overflow: hidden;
            background: var(--aurora-sidebar-gradient);
            color: #FFFFFF;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            padding: 52px 46px;
        }

        .auth-brand::before,
        .auth-brand::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.14);
            pointer-events: none;
        }

        .auth-brand::before {
            width: 240px;
            height: 240px;
            right: -70px;
            top: -70px;
        }

        .auth-brand::after {
            width: 180px;
            height: 180px;
            left: -50px;
            bottom: -60px;
            background: rgba(255, 255, 255, 0.09);
        }

        .auth-brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 13px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.2);
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }

        .auth-brand-badge svg {
            width: 15px;
            height: 15px;
        }

        .auth-brand h1 {
            font-size: 42px;
            font-weight: 800;
            color: #FFFFFF;
            margin-bottom: 14px;
            position: relative;
            z-index: 1;
        }

        .auth-brand p {
            max-width: 360px;
            line-height: 1.7;
            color: rgba(255, 255, 255, 0.9);
            font-size: 14.5px;
            margin-bottom: 26px;
            position: relative;
            z-index: 1;
        }

        .auth-brand-highlights {
            display: flex;
            flex-direction: column;
            gap: 10px;
            position: relative;
            z-index: 1;
        }

        .auth-brand-highlights div {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.95);
        }

        .auth-brand-highlights svg {
            width: 16px;
            height: 16px;
        }

        .auth-content {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 46px 42px;
            background: var(--surface-card);
        }

        .auth-form-box {
            width: 100%;
            max-width: 390px;
        }

        .form-heading {
            margin-bottom: 28px;
        }

        .welcome-text {
            display: inline-block;
            color: var(--primary);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .form-heading h2 {
            font-size: 30px;
            font-weight: 800;
            margin: 8px 0 8px;
            color: var(--text-primary);
        }

        .form-heading p {
            color: var(--text-secondary);
            font-size: 13.5px;
        }

        .auth-form-group {
            margin-bottom: 18px;
        }

        .auth-form-group label {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-primary);
        }

        .auth-form-group input {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid var(--border);
            border-radius: 12px;
            outline: none;
            background: var(--surface-secondary);
            color: var(--text-primary);
            font-family: inherit;
            font-size: 13.5px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .auth-form-group input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(124, 77, 255, 0.15);
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            font-size: 13px;
        }

        .remember-label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--text-secondary);
            cursor: pointer;
        }

        .auth-submit-button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 14px;
            background: var(--aurora-gradient);
            color: #FFFFFF;
            font-weight: 700;
            font-size: 14.5px;
            box-shadow: 0 10px 24px rgba(124, 77, 255, 0.28);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .auth-submit-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(124, 77, 255, 0.36);
        }

        .auth-switch-link {
            text-align: center;
            margin-top: 24px;
            font-size: 13px;
            color: var(--text-secondary);
        }

        .auth-switch-link a {
            color: var(--primary);
            font-weight: 700;
        }

        .error-message {
            display: block;
            color: var(--expense);
            margin-top: 6px;
            font-size: 12px;
            font-weight: 500;
        }

        @media (max-width: 820px) {
            .auth-wrapper {
                grid-template-columns: 1fr;
                min-height: auto;
            }

            .auth-brand {
                padding: 36px 26px;
            }

            .auth-brand h1 {
                font-size: 32px;
            }

            .auth-brand-highlights {
                display: none;
            }

            .auth-content {
                padding: 32px 24px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    @include('components.aurora-background')

    <div class="auth-theme-bar">
        <button
            type="button"
            class="theme-toggle-btn"
            id="themeToggle"
            aria-label="Switch theme"
            title="Switch theme">
            <i data-lucide="moon"></i>
        </button>
    </div>

    <main class="auth-page">
        <div class="auth-wrapper">

            <section class="auth-brand">
                <div class="auth-brand-badge">
                    <i data-lucide="sparkles"></i>
                    <span>Personal Finance Manager</span>
                </div>

                <h1>SakuKu</h1>

                <p>
                    Kelola dompet, pantau anggaran, dan capai target tabunganmu dengan pengalaman keuangan yang modern dan teratur.
                </p>

                <div class="auth-brand-highlights">
                    <div>
                        <i data-lucide="shield-check"></i>
                        <span>Multi-wallet & kontrol anggaran real-time</span>
                    </div>
                    <div>
                        <i data-lucide="chart-no-axes-column"></i>
                        <span>Laporan analitik & ekspor PDF / Excel</span>
                    </div>
                    <div>
                        <i data-lucide="moon"></i>
                        <span>Mendukung Aurora Light & Dark Mode</span>
                    </div>
                </div>
            </section>

            <section class="auth-content">
                @yield('content')
            </section>

        </div>
    </main>

    @stack('scripts')

</body>
</html>
