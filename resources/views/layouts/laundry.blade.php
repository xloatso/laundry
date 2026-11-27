<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') · Fachri Laundry</title>
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar" id="app-sidebar" aria-label="Navigasi utama">
        <a class="brand" href="{{ route('dashboard') }}">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24"><rect x="4" y="4" width="16" height="16" rx="2"></rect><path d="M4 8h16"></path><circle cx="12" cy="14" r="3.5"></circle><path d="M7 6h.01M9 6h.01"></path></svg>
            </span>
            <span class="brand-copy"><span class="brand-name">Fachri Laundry</span><span class="brand-caption">Operasional harian</span></span>
        </a>

        <p class="nav-label">Ruang kerja</p>
        <nav class="sidebar-nav">
            <a class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="3.5" width="7" height="7" rx="1"></rect><rect x="13.5" y="3.5" width="7" height="7" rx="1"></rect><rect x="3.5" y="13.5" width="7" height="7" rx="1"></rect><rect x="13.5" y="13.5" width="7" height="7" rx="1"></rect></svg>
                <span>Ringkasan</span>
            </a>
            <a class="menu-link {{ request()->routeIs('transaksi.*') ? 'active' : '' }}" href="{{ route('transaksi.index') }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3.5h9l3 3v14H6z"></path><path d="M14.5 3.5v4h4M9 12h6M9 16h6"></path></svg>
                <span>Transaksi</span>
            </a>
            @if (auth()->user()->role === 'admin')
                <a class="menu-link {{ request()->routeIs('layanan.*') ? 'active' : '' }}" href="{{ route('layanan.index') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7.5h16M6 4.5h12l1 16H5z"></path><path d="M9 10.5v2M15 10.5v2"></path></svg>
                    <span>Layanan</span>
                </a>
                <a class="menu-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}" href="{{ route('laporan.index') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 19.5V12M10 19.5V5M16 19.5V9M22 19.5V3"></path></svg>
                    <span>Laporan</span>
                </a>
            @endif
        </nav>

        <div class="sidebar-bottom">
            <div class="sidebar-note"><strong>Fachri Laundry</strong>Data operasional toko dalam satu tempat.</div>
            <div class="account">
                <span class="account-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                <div class="account-copy"><div class="account-name">{{ auth()->user()->name }}</div><div class="account-role">{{ ucfirst(auth()->user()->role) }}</div></div>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="logout-button" type="submit" aria-label="Keluar">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 4H5v16h5M14 8l4 4-4 4M18 12H9"></path></svg>
                </button></form>
            </div>
        </div>
    </aside>

    <button class="sidebar-backdrop" type="button" data-sidebar-close aria-label="Tutup menu"></button>
    <main class="main-area">
        <header class="topbar">
            <button class="mobile-menu-button" type="button" data-sidebar-toggle aria-controls="app-sidebar" aria-expanded="false" aria-label="Buka menu">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"></path></svg>
            </button>
            <div class="topbar-context">Fachri Laundry <span>/</span> @yield('title')</div>
            <time class="topbar-date" datetime="{{ now()->toDateString() }}">{{ now()->format('d.m.Y') }}</time>
        </header>
        <section class="content">
            <header class="page-header">
                <div>
                    <p class="page-kicker">@yield('kicker', 'Operasional')</p>
                    <h1 class="page-heading">@yield('heading')</h1>
                    @hasSection('description')<p class="page-description">@yield('description')</p>@endif
                </div>
                @hasSection('header-action')<div class="page-header-action">@yield('header-action')</div>@endif
            </header>

            @if (session('success'))<div class="alert alert-success" role="status">{{ session('success') }}</div>@endif
            @if (session('error'))<div class="alert alert-danger" role="alert">{{ session('error') }}</div>@endif
            @if ($errors->any())<div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>@endif

            @yield('content')
        </section>
    </main>
</div>
<script>
    (() => {
        const sidebar = document.getElementById('app-sidebar');
        const toggle = document.querySelector('[data-sidebar-toggle]');
        const backdrop = document.querySelector('[data-sidebar-close]');

        if (!sidebar || !toggle || !backdrop) {
            return;
        }

        const closeSidebar = () => {
            sidebar.classList.remove('is-open');
            backdrop.classList.remove('is-visible');
            toggle.setAttribute('aria-expanded', 'false');
        };

        toggle.addEventListener('click', () => {
            const isOpen = sidebar.classList.toggle('is-open');
            backdrop.classList.toggle('is-visible', isOpen);
            toggle.setAttribute('aria-expanded', String(isOpen));
        });
        backdrop.addEventListener('click', closeSidebar);
    })();
</script>
</body>
</html>
