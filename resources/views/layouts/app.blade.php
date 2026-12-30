<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#17243a">

    <title>@yield('title', 'SIK RT 04/11')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        :root {
            --sik-ink: #17243a;
            --sik-muted: #64748b;
            --sik-primary: #2563eb;
            --sik-primary-dark: #1d4ed8;
            --sik-primary-soft: #eff6ff;
            --sik-canvas: #f4f7fb;
            --sik-surface: #ffffff;
            --sik-border: #e4eaf2;
            --sik-sidebar: #142238;
            --sik-radius: 16px;
            --sik-shadow: 0 4px 20px rgba(24, 39, 62, .05);
            --sik-shadow-hover: 0 14px 32px rgba(21, 40, 72, .09);
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            background: var(--sik-canvas);
            color: var(--sik-ink);
            font-family: 'Inter', ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
            font-size: 15px;
            line-height: 1.55;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        h1, h2, h3, h4, h5, h6,
        .page-title,
        .topbar-title,
        .resident-title,
        .display-4,
        .display-5,
        .display-6 {
            font-family: 'Plus Jakarta Sans', 'Inter', ui-sans-serif, system-ui, sans-serif;
        }

        a,
        button {
            -webkit-tap-highlight-color: transparent;
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible {
            outline: 3px solid rgba(37, 99, 235, .28);
            outline-offset: 2px;
        }

        .app-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .app-wrapper-public,
        .app-wrapper-auth {
            display: block;
        }

        .sidebar {
            position: sticky;
            top: 0;
            display: flex;
            width: 264px;
            height: 100vh;
            min-height: 100vh;
            flex: 0 0 264px;
            flex-direction: column;
            padding: 24px 18px !important;
            overflow-y: auto;
            background: var(--sik-sidebar);
            color: #fff;
        }

        .sidebar-brand {
            min-width: 0;
            color: #fff;
            text-decoration: none;
        }

        .sidebar-brand:hover {
            color: #fff;
        }

        .sidebar-brand-mark {
            width: 42px;
            height: 42px;
            color: #fff;
            background: linear-gradient(145deg, #3b82f6, #1d4ed8) !important;
            box-shadow: 0 8px 18px rgba(37, 99, 235, .28);
        }

        .sidebar-nav {
            gap: 6px !important;
            margin-top: 6px;
        }

        .sidebar-link {
            display: flex;
            min-height: 44px;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border: 1px solid transparent;
            border-radius: 11px;
            color: #bdc9da;
            font-size: .91rem;
            font-weight: 550;
            text-align: left;
            text-decoration: none;
            transition: background-color .18s ease, color .18s ease, transform .18s ease;
        }

        .sidebar-link i {
            width: 20px;
            flex: 0 0 20px;
            font-size: 1rem;
            text-align: center;
        }

        .sidebar-link:hover {
            transform: translateX(2px);
            background: rgba(255, 255, 255, .08);
            color: #fff;
        }

        .sidebar-link.active {
            background: #2563eb;
            color: #fff;
            box-shadow: 0 8px 18px rgba(37, 99, 235, .22);
        }

        .sidebar-logout-link {
            border-color: rgba(248, 113, 113, .28);
            background: rgba(220, 38, 38, .13) !important;
            color: #fecaca;
        }

        .sidebar-logout-link:hover {
            border-color: #dc2626;
            background: #dc2626 !important;
            color: #fff;
            transform: translateX(2px);
        }

        .sidebar-toggle {
            display: none;
            width: 40px;
            height: 40px;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255, 255, 255, .18);
            border-radius: 10px;
            background: rgba(255, 255, 255, .08);
            color: #fff;
        }

        .sidebar-account {
            min-width: 0;
            padding-top: 18px;
            margin-top: auto;
            border-top: 1px solid rgba(255, 255, 255, .12);
        }

        .main-content {
            min-width: 0;
            min-height: 100vh;
            flex: 1;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 20;
            display: flex;
            min-height: 74px;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 12px clamp(18px, 3vw, 36px);
            border-bottom: 1px solid var(--sik-border);
            background: rgba(255, 255, 255, .94);
            backdrop-filter: blur(12px);
        }

        .topbar-title {
            overflow: hidden;
            color: var(--sik-ink);
            font-size: 1rem;
            font-weight: 700;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .topbar-user {
            display: flex;
            min-width: 0;
            align-items: center;
            gap: 10px;
        }

        .topbar-avatar {
            display: inline-flex;
            width: 40px;
            height: 40px;
            flex: 0 0 40px;
            align-items: center;
            justify-content: center;
            border: 1px solid #dbeafe;
            border-radius: 50%;
            background: #eff6ff;
            color: var(--sik-primary);
        }

        .main-content-body {
            width: 100%;
        }

        .min-w-0 {
            min-width: 0;
        }

        .min-vh-100.bg-light {
            min-height: 0 !important;
            background: var(--sik-canvas) !important;
        }

        .container-fluid.p-4 {
            max-width: 1600px;
            padding: clamp(18px, 3vw, 34px) !important;
            margin-right: auto;
            margin-left: auto;
        }

        .container.py-4 {
            padding-top: clamp(20px, 3vw, 34px) !important;
            padding-bottom: clamp(20px, 3vw, 34px) !important;
        }

        .page-content {
            width: 100%;
            max-width: 1500px;
            padding: clamp(18px, 3vw, 34px);
            margin: 0 auto;
        }

        .page-title {
            color: var(--sik-ink);
            font-size: clamp(1.35rem, 2vw, 1.8rem);
            font-weight: 750;
            letter-spacing: -.035em;
        }

        .page-description {
            color: var(--sik-muted);
        }

        .card {
            background: var(--sik-surface);
            border: 1px solid var(--sik-border) !important;
            border-radius: var(--sik-radius) !important;
            box-shadow: var(--sik-shadow);
            transition: box-shadow .2s ease, border-color .2s ease;
        }

        .card-body {
            padding: clamp(18px, 2.2vw, 24px);
        }

        .card-header,
        .card-footer {
            border-color: var(--sik-border);
        }

        .card-header:first-child {
            border-radius: var(--sik-radius) var(--sik-radius) 0 0;
        }

        .sik-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 11px;
            border-radius: 999px;
            background: var(--sik-primary-soft);
            color: var(--sik-primary);
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .07em;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .sik-page-header {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
        }

        .sik-page-title {
            color: var(--sik-ink);
            font-size: clamp(1.35rem, 2.2vw, 1.75rem);
            font-weight: 800;
            letter-spacing: -.03em;
            margin-bottom: 4px;
        }

        .sik-page-subtitle {
            color: var(--sik-muted);
            font-size: .92rem;
            margin-bottom: 0;
        }

        .sik-stat-card {
            position: relative;
            overflow: hidden;
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
        }

        .sik-stat-card:hover {
            transform: translateY(-3px);
            border-color: #c7d9fb !important;
            box-shadow: var(--sik-shadow-hover);
        }

        .sik-icon-box {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            flex: 0 0 48px;
            border-radius: 13px;
            font-size: 1.2rem;
        }

        .sik-icon-box-sm {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
            border-radius: 10px;
            font-size: 1rem;
        }

        .sik-avatar-initial {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            flex: 0 0 40px;
            border-radius: 50%;
            background: var(--sik-primary-soft);
            color: var(--sik-primary);
            border: 1px solid #dbeafe;
            font-weight: 700;
            font-size: .9rem;
        }

        .sik-kv-list {
            display: grid;
            gap: 10px;
        }

        .sik-kv-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: baseline;
            gap: 6px 16px;
            padding: 10px 14px;
            border-radius: 11px;
            background: #f8fafd;
            border: 1px solid #edf2f7;
        }

        .sik-kv-label {
            color: var(--sik-muted);
            font-size: .82rem;
            font-weight: 600;
        }

        .sik-kv-value {
            color: var(--sik-ink);
            font-size: .9rem;
            font-weight: 600;
            text-align: right;
        }

        .sik-empty-state {
            padding: 40px 20px;
            text-align: center;
            color: var(--sik-muted);
        }

        .sik-empty-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 56px;
            height: 56px;
            margin-bottom: 12px;
            border-radius: 16px;
            background: var(--sik-primary-soft);
            color: var(--sik-primary);
            font-size: 1.5rem;
        }

        .sik-back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px 6px 8px;
            border-radius: 999px;
            background: #fff;
            border: 1px solid var(--sik-border);
            color: var(--sik-ink);
            font-size: .85rem;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(24, 39, 62, .04);
            transition: transform .16s ease, border-color .16s ease, color .16s ease;
        }

        .sik-back-link:hover {
            transform: translateX(-2px);
            border-color: #bfdbfe;
            color: var(--sik-primary);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 40px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: transform .16s ease, box-shadow .16s ease, background-color .16s ease, border-color .16s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn-primary {
            border-color: var(--sik-primary);
            background-color: var(--sik-primary);
            box-shadow: 0 4px 12px rgba(37, 99, 235, .18);
        }

        .btn-primary:hover,
        .btn-primary:focus {
            border-color: var(--sik-primary-dark);
            background-color: var(--sik-primary-dark);
            box-shadow: 0 6px 16px rgba(29, 78, 216, .24);
        }

        .btn-sm {
            min-height: 34px;
            border-radius: 8px;
        }

        .form-label {
            color: #334155;
        }

        .form-control,
        .form-select,
        .input-group-text {
            min-height: 44px;
            border-color: #d7e0eb;
            border-radius: 10px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #7aa7ff;
            box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .12);
        }

        textarea.form-control {
            min-height: 110px;
        }

        .input-group {
            --bs-border-radius: 10px;
        }

        .table-responsive {
            border-radius: inherit;
        }

        .table {
            --bs-table-hover-bg: #f7faff;
            --bs-table-border-color: #edf1f6;
            margin-bottom: 0;
        }

        .table > :not(caption) > * > * {
            padding-top: .88rem;
            padding-bottom: .88rem;
        }

        .table thead th {
            background: #f8fafc;
            color: #526176;
            font-size: .74rem;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
            white-space: nowrap;
            border-bottom: 1px solid var(--sik-border);
        }

        .badge {
            font-weight: 600;
            letter-spacing: .01em;
        }

        .sik-glass-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 12px;
            background: rgba(255, 255, 255, .14);
            border: 1px solid rgba(255, 255, 255, .24);
            backdrop-filter: blur(8px);
            color: #fff;
        }

        .alert {
            border-radius: 12px;
        }

        .modal-content {
            border: 1px solid var(--sik-border);
            border-radius: 18px;
            box-shadow: 0 22px 60px rgba(15, 23, 42, .16);
        }

        .logout-modal .modal-content {
            overflow: hidden;
            border: 0 !important;
            border-radius: 22px !important;
            box-shadow: 0 24px 70px rgba(15, 23, 42, .2);
        }

        .logout-modal-icon {
            display: flex;
            width: 68px;
            height: 68px;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
            border: 1px solid #fee2e2;
            border-radius: 50%;
            background: #fff1f2;
            color: #dc2626;
            font-size: 1.65rem;
        }

        .logout-modal .modal-footer .btn {
            min-width: 124px;
        }

        .modal-header,
        .modal-footer {
            border-color: var(--sik-border);
        }

        .pagination {
            flex-wrap: wrap;
            gap: 4px;
        }

        .page-link {
            border-radius: 8px;
            color: var(--sik-primary);
        }

        .dashboard-hero {
            position: relative;
            overflow: hidden;
            padding: clamp(24px, 4vw, 36px);
            border-radius: 20px;
            background: linear-gradient(115deg, #172b4d 0%, #1d4f91 62%, #2563eb 100%);
            color: #fff;
        }

        .dashboard-hero::after {
            position: absolute;
            top: -90px;
            right: 7%;
            width: 260px;
            height: 260px;
            border: 1px solid rgba(255, 255, 255, .13);
            border-radius: 50%;
            box-shadow: 0 0 0 34px rgba(255, 255, 255, .045), 0 0 0 70px rgba(255, 255, 255, .035);
            content: "";
            pointer-events: none;
        }

        .dashboard-hero-content {
            position: relative;
            z-index: 1;
        }

        .resident-hero {
            position: relative;
            overflow: hidden;
            background: linear-gradient(125deg, #17345b, #2563eb);
        }

        .resident-hero::after {
            position: absolute;
            right: -34px;
            bottom: -76px;
            width: 220px;
            height: 220px;
            border: 1px solid rgba(255, 255, 255, .16);
            border-radius: 50%;
            box-shadow: 0 0 0 28px rgba(255, 255, 255, .05), 0 0 0 58px rgba(255, 255, 255, .035);
            content: "";
            pointer-events: none;
        }

        .resident-avatar {
            display: inline-flex;
            width: 76px;
            height: 76px;
            align-items: center;
            justify-content: center;
            border: 4px solid #fff;
            border-radius: 50%;
            background: #eff6ff;
            color: var(--sik-primary);
            box-shadow: 0 8px 24px rgba(24, 39, 62, .12);
        }

        .hover-card {
            transition: transform .18s ease, border-color .18s ease, box-shadow .18s ease;
        }

        .hover-card:hover {
            transform: translateY(-3px);
            border-color: #b7ceff !important;
            box-shadow: 0 12px 28px rgba(21, 40, 72, .09) !important;
        }

        .login-page {
            background:
                radial-gradient(ellipse at 14% 15%, rgba(37, 99, 235, .1), transparent 35%),
                radial-gradient(ellipse at 90% 86%, rgba(13, 148, 136, .08), transparent 32%),
                var(--sik-canvas);
        }

        .login-page .card {
            width: 100%;
            border: 1px solid rgba(255, 255, 255, .85) !important;
            background: rgba(255, 255, 255, .96);
            box-shadow: 0 24px 70px rgba(30, 55, 90, .12);
        }

        .auth-brand-mark {
            display: inline-flex;
            width: 44px;
            height: 44px;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            background: linear-gradient(145deg, #3b82f6, #1d4ed8);
            box-shadow: 0 8px 18px rgba(37, 99, 235, .2);
            color: #fff;
        }

        .public-nav {
            position: sticky;
            top: 0;
            z-index: 30;
            background: rgba(20, 34, 56, .96) !important;
            box-shadow: 0 6px 24px rgba(17, 33, 56, .12);
            backdrop-filter: blur(12px);
        }

        .public-nav .navbar-brand {
            color: #fff;
            font-weight: 750;
            letter-spacing: -.02em;
        }

        .public-nav .nav-link {
            color: rgba(255, 255, 255, .78);
            font-size: .92rem;
            font-weight: 550;
        }

        .public-nav .nav-link:hover,
        .public-nav .nav-link:focus {
            color: #fff;
        }

        .logout-trigger {
            border: 1px solid rgba(255, 255, 255, .58);
            background: #dc2626;
            color: #fff;
            box-shadow: 0 8px 20px rgba(127, 29, 29, .22);
        }

        .logout-trigger:hover,
        .logout-trigger:focus {
            border-color: #b91c1c;
            background: #b91c1c;
            color: #fff;
            box-shadow: 0 10px 24px rgba(127, 29, 29, .3);
        }

        .flash-stack {
            position: fixed;
            top: 18px;
            right: 18px;
            z-index: 1080;
            display: grid;
            width: min(440px, calc(100vw - 36px));
            gap: 10px;
        }

        .flash-stack .alert {
            margin: 0;
            box-shadow: 0 12px 32px rgba(15, 23, 42, .14);
        }

        .map-frame {
            min-height: 360px;
            overflow: hidden;
            border: 1px solid var(--sik-border);
            border-radius: 14px;
        }

        @media (max-width: 991.98px) {
            .app-wrapper:not(.app-wrapper-public):not(.app-wrapper-auth) {
                display: block;
            }

            .sidebar {
                position: sticky;
                z-index: 25;
                width: 100%;
                height: auto;
                min-height: 0;
                padding: 12px 16px !important;
                overflow: visible;
            }

            .sidebar-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
            }

            .sidebar-brand {
                margin-bottom: 0 !important;
            }

            .sidebar-toggle {
                display: inline-flex;
                flex: 0 0 40px;
            }

            .sidebar-nav {
                max-height: calc(100vh - 90px);
                padding-top: 14px;
                overflow-y: auto;
            }

            .sidebar-account {
                display: none !important;
            }

            .topbar {
                min-height: 64px;
            }
        }

        @media (max-width: 575.98px) {
            body {
                font-size: 14px;
            }

            .topbar {
                min-height: 60px;
                padding: 10px 14px;
            }

            .topbar-user-copy {
                display: none;
            }

            .container-fluid.p-4 {
                padding: 16px 12px !important;
            }

            .container.py-4 {
                padding-right: 14px;
                padding-left: 14px;
            }

            .card-body {
                padding: 18px;
            }

            .resident-hero .btn {
                width: 100%;
            }

            .table {
                font-size: .88rem;
            }

            .map-frame {
                min-height: 300px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
    @stack('style')
</head>
<body>
    @php
        $isGuestPage = request()->routeIs('login', 'register');
        $isHomePage = request()->routeIs('home');
    @endphp

    @if (session('success') || session('error'))
        <div class="flash-stack" aria-live="polite" aria-atomic="true">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="status">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif
        </div>
    @endif

    <div class="app-wrapper {{ $isGuestPage ? 'app-wrapper-auth' : '' }} {{ $isHomePage ? 'app-wrapper-public' : '' }}">
        @if (! $isGuestPage)
            @include('components.navbar')
        @endif

        <div class="main-content">
            @if (! $isGuestPage && ! $isHomePage)
                <header class="topbar">
                    <div class="min-w-0">
                        <div class="text-secondary small mb-1">SIK RT 04/11</div>
                        <h1 class="topbar-title mb-0">@yield('page-heading', 'Dashboard Utama')</h1>
                    </div>

                    <div class="topbar-user">
                        <span class="topbar-avatar" aria-hidden="true"><i class="bi bi-person-fill"></i></span>
                        <div class="topbar-user-copy text-end">
                            <div class="fw-semibold small">{{ Auth::user()->name ?? 'Pengguna' }}</div>
                            <small class="text-secondary">
                                @if (Auth::check() && Auth::user()->role === 'admin')
                                    {{ Auth::user()->jabatan ?? 'Administrator' }}
                                @elseif (Auth::check())
                                    Warga
                                @else
                                    Pengunjung
                                @endif
                            </small>
                        </div>
                    </div>
                </header>
            @endif

            <main class="main-content-body">
                @yield('content')
            </main>
        </div>
    </div>

    @auth
        <div class="modal fade logout-modal" id="logoutConfirmModal" tabindex="-1"
            aria-labelledby="logoutConfirmTitle" aria-describedby="logoutConfirmDescription" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body text-center px-4 px-md-5 pt-5 pb-3 position-relative">
                        <button type="button" class="btn-close position-absolute top-0 end-0 m-3"
                            data-bs-dismiss="modal" aria-label="Tutup"></button>
                        <div class="logout-modal-icon" aria-hidden="true">
                            <i class="bi bi-box-arrow-right"></i>
                        </div>
                        <h2 class="h4 fw-bold mb-2" id="logoutConfirmTitle">Keluar dari akun?</h2>
                        <p class="text-secondary mb-0" id="logoutConfirmDescription">
                            Apakah Anda yakin ingin keluar dari akun SIK RT 04/11?
                        </p>
                    </div>
                    <div class="modal-footer border-0 justify-content-center gap-2 pt-2 pb-4">
                        <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">
                            Batal
                        </button>
                        <form action="{{ route('logout.store') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-danger px-4">
                                <i class="bi bi-box-arrow-right me-1"></i>Ya, Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endauth

    @stack('script')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
