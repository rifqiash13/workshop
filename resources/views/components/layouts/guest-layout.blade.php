<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Ari Motor - Bengkel motor terpercaya sejak 2006 di Jakarta Barat. Melayani semua jenis perbaikan motor.">
    <title>{{ $title ?? 'Ari Motor - Bengkel Motor Terpercaya Sejak 2006' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Manrope:wght@700;800&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { font-family: 'Inter', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Manrope', sans-serif; }
        :root {
            --primary: #f97316;
            --primary-dark: #ea580c;
            --primary-light: #fff7ed;
            --black: #0b0f19;
            --black-soft: #111827;
            --dark-surface: #161f2d;
            --text-dark: #0f172a;
            --text-body: #475569;
            --text-muted: #94a3b8;
            --border: #e2e8f0;
            --bg-light: #f8fafc;
            --bg-white: #ffffff;
            --bg-orange: #fff7ed;
            --container: 1200px;
            --radius-md: 16px;
            --radius-lg: 24px;
            --shadow-sm: 0 8px 24px rgba(15, 23, 42, 0.06);
            --shadow-md: 0 18px 48px rgba(15, 23, 42, 0.10);
            --shadow-lg: 0 24px 70px rgba(2, 6, 23, 0.20);
        }

        body { background: var(--bg-white); color: var(--text-dark); line-height: 1.6; font-family: 'Inter', sans-serif !important; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Manrope', sans-serif !important; }

        .lp-container { max-width: var(--container); margin: 0 auto; padding: 0 24px; }
        .lp-section { padding: 100px 0; }
        .lp-hero { 
            background: linear-gradient(135deg, #0b1120 0%, #0f172a 45%, #111827 100%);
            color: white;
            padding: 120px 0 80px;
            position: relative;
            overflow: hidden;
        }
        .lp-hero::after {
            content: ''; position: absolute; top: -50%; right: -20%; width: 60%; height: 150%;
            background: radial-gradient(circle, rgba(249, 115, 22, 0.12) 0%, transparent 70%);
            pointer-events: none;
        }

        .lp-badge {
            display: inline-block; padding: 8px 20px; background: rgba(249, 115, 22, 0.12);
            color: var(--primary); border-radius: 99px; font-weight: 700; font-size: 13px;
            text-transform: uppercase; letter-spacing: 1px; margin-bottom: 24px;
        }
        .lp-hero h1 { font-size: clamp(36px, 6vw, 64px); line-height: 1.1; margin-bottom: 32px; letter-spacing: -0.04em; }

        /* Navbar */
        .site-header { position: sticky; top: 0; z-index: 1000; backdrop-filter: blur(14px); background: rgba(11, 15, 25, 0.88); border-bottom: 1px solid rgba(255, 255, 255, 0.06); }
        .navbar { max-width: var(--container); margin: 0 auto; padding: 14px 24px; display: flex; align-items: center; justify-content: space-between; gap: 24px; }
        .nav-logo { text-decoration: none; font-size: 20px; font-weight: 700; color: #ffffff; font-family: 'Manrope', sans-serif !important; }
        .nav-links { list-style: none; display: flex; align-items: center; gap: 8px; }
        .nav-links > li > a { text-decoration: none; color: #cbd5e1; font-size: 14px; font-weight: 500; padding: 8px 14px; border-radius: 999px; transition: all .25s ease; white-space: nowrap; }
        .nav-links > li > a:hover, .nav-links > li > a.active { color: white; background: rgba(255, 255, 255, 0.06); }

        /* Buttons */
        .btn-primary, .lp-btn-primary { 
            background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: white;
            padding: 12px 28px; border-radius: 999px; font-weight: 600; transition: all .25s ease;
            display: inline-flex; align-items: center; gap: 8px; text-decoration: none; border: none; font-size: 14px;
            box-shadow: 0 12px 32px rgba(249, 115, 22, 0.28); cursor: pointer;
        }
        .btn-primary:hover, .lp-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 16px 38px rgba(249, 115, 22, 0.32); }
        .nav-outline { border: 1px solid rgba(255,255,255,0.12); color: white; padding: 7px 16px; border-radius: 999px; font-size: 14px; font-weight: 500; text-decoration: none; transition: .25s; }
        .nav-outline:hover { background: rgba(255,255,255,0.06); border-color: rgba(255,255,255,0.2); }
        .nav-cta { background: var(--primary); color: white; padding: 8px 18px; border-radius: 999px; font-size: 14px; font-weight: 600; text-decoration: none; box-shadow: 0 6px 18px rgba(249,115,22,0.22); transition: .25s; }
        .nav-cta:hover { background: var(--primary-dark); transform: scale(1.02); }
        .nav-logout-btn { background: none; border: none; color: #ef4444; font-size: 14px; font-weight: 600; padding: 10px 14px; cursor: pointer; border-radius: 999px; }
        .nav-logout-btn:hover { background: rgba(239, 68, 68, 0.08); }

        /* Cards */
        .lp-card { background: white; border-radius: 24px; padding: 32px; border: 1px solid var(--border); box-shadow: var(--shadow-sm); transition: .3s ease; height: 100%; }
        .lp-card:hover { transform: translateY(-8px); border-color: var(--primary-light); box-shadow: var(--shadow-md); }

        /* Alerts */
        .alert-success { background: #f0fdf4; border-left: 4px solid #22c55e; color: #166534; padding: 12px 20px; border-radius: 8px; font-size: 14px; font-weight: 500; }
        .alert-error { background: #fef2f2; border-left: 4px solid #ef4444; color: #991b1b; padding: 12px 20px; border-radius: 8px; font-size: 14px; font-weight: 500; }

        /* Footer */
        .footer { background: #0f172a; color: #94a3b8; padding: 80px 0 40px; border-top: 1px solid rgba(255,255,255,0.06); }
        .footer a { color: #94a3b8; text-decoration: none; transition: .2s; }
        .footer a:hover { color: white; }

        /* Mobile Menu */
        .nav-menu-btn { display: none; background: none; border: none; color: white; font-size: 28px; cursor: pointer; }
        .mobile-menu { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: #0b1120; z-index: 2000; padding: 80px 24px; }
        .mobile-menu.active { display: block; }
        .mobile-menu-inner { display: flex; flex-direction: column; gap: 24px; align-items: center; }
        .mobile-menu a { color: white; font-size: 20px; text-decoration: none; font-weight: 600; width: 100%; text-align: center; padding: 15px; border-radius: 12px; }
        .mobile-menu a.active { background: rgba(249, 115, 22, 0.1); color: var(--primary); }
        .mobile-cta { background: var(--primary); color: white !important; font-weight: 700; box-shadow: 0 10px 25px rgba(249,115,22,0.3); }

        @media (max-width: 900px) {
            .nav-links { display: none; }
            .nav-menu-btn { display: block; }
        }

        /* Mobile font normalization */
        @media (max-width: 640px) {
            .lp-hero { padding: 80px 0 60px; }
            .lp-badge { font-size: 11px; padding: 6px 14px; }
            .lp-section { padding: 60px 0; }
            .mobile-menu a { font-size: 16px; padding: 12px; }
            footer h3 { font-size: 18px !important; }
            footer h4 { font-size: 13px !important; }
            footer p  { font-size: 13px !important; }
        }

        /* Profile Dropdown Item Hover */
        .nav-dropdown-item:hover {
            background: rgba(255, 255, 255, 0.06) !important;
            color: #ffffff !important;
        }
        .nav-dropdown-item:hover span:first-child {
            opacity: 0.9;
        }

    </style>
    @stack('styles')
</head>
<body>
    <header class="site-header">
        <nav class="navbar">
            <a href="{{ route('home') }}" class="nav-logo">
                <span style="color:var(--primary)">Ari</span>Motor
            </a>

            <ul class="nav-links">
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a></li>
                <li><a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}">Layanan</a></li>
                <li><a href="{{ route('booking.track.search') }}" class="{{ request()->routeIs('booking.track.*') ? 'active' : '' }}">Tracking</a></li>
                <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Kontak</a></li>
                @auth
                    {{-- Profile Trigger --}}
                    <li class="relative ml-1" x-data="{ open: false }" @click.away="open = false">
                        <button
                            @click="open = !open"
                            class="flex items-center gap-2.5 rounded-xl px-2.5 py-1.5 transition-all duration-200 focus:outline-none cursor-pointer border-none"
                            style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.08);"
                            :style="open ? 'background: rgba(249,115,22,0.12); border-color: rgba(249,115,22,0.3);' : ''"
                        >
                            {{-- Avatar --}}
                            <div class="relative flex h-8 w-8 shrink-0 items-center justify-center rounded-lg font-semibold text-sm text-white shadow-sm"
                                 style="background: linear-gradient(135deg, #f97316, #ea580c);">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                <span class="absolute -bottom-0.5 -right-0.5 flex h-2.5 w-2.5 rounded-full bg-emerald-400 ring-2" style="ring-color: #0b1120;"></span>
                            </div>
                            {{-- Name + role --}}
                            <div class="hidden sm:block text-left leading-tight">
                                <div class="text-sm font-medium text-white max-w-[100px] truncate">{{ auth()->user()->name }}</div>
                                <div class="text-[10px] font-medium" style="color: rgba(249,115,22,0.85);">
                                    {{ auth()->user()->isAdmin() ? 'Administrator' : 'Member' }}
                                </div>
                            </div>
                            {{-- Chevron --}}
                            <svg class="hidden sm:block h-3.5 w-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : 'rotate-0'"
                                 style="color: #64748b;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        {{-- Dropdown Panel --}}
                        <div
                            x-show="open"
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                            x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                            class="absolute right-0 z-50 mt-2.5 w-64 origin-top-right overflow-hidden rounded-2xl shadow-2xl"
                            style="background: #0f172a; border: 1px solid rgba(255,255,255,0.08); display: none;"
                        >
                            {{-- User identity header --}}
                            <div class="flex items-center gap-3 px-4 py-4" style="border-bottom: 1px solid rgba(255,255,255,0.06);">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-base font-bold text-white shadow-md"
                                     style="background: linear-gradient(135deg, #f97316, #ea580c);">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <div class="truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</div>
                                    <div class="truncate text-xs mt-0.5" style="color: #64748b;">{{ auth()->user()->email }}</div>
                                    <span class="mt-1.5 inline-flex items-center rounded-md px-1.5 py-0.5 text-[10px] font-semibold uppercase tracking-wider"
                                          style="{{ auth()->user()->isAdmin() ? 'background:rgba(249,115,22,0.15);color:#f97316;' : 'background:rgba(99,102,241,0.15);color:#818cf8;' }}">
                                        {{ auth()->user()->isAdmin() ? 'Admin' : 'Member' }}
                                    </span>
                                </div>
                            </div>

                            {{-- Menu items --}}
                            <div class="p-1.5">
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}"
                                       class="nav-dropdown-item flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium no-underline transition-all duration-150"
                                       style="color: #cbd5e1;">
                                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg" style="background:rgba(249,115,22,0.12); color:#f97316;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                                        </span>
                                        <span>Dashboard Admin</span>
                                        <svg class="ml-auto h-3.5 w-3.5 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                    <a href="{{ route('admin.page', 'profile') }}"
                                       class="nav-dropdown-item flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium no-underline transition-all duration-150"
                                       style="color: #cbd5e1;">
                                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg" style="background:rgba(255,255,255,0.05); color:#94a3b8;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                        </span>
                                        <span>Profil Saya</span>
                                        <svg class="ml-auto h-3.5 w-3.5 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                @else
                                    <a href="{{ route('user.dashboard') }}"
                                       class="nav-dropdown-item flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium no-underline transition-all duration-150"
                                       style="color: #cbd5e1;">
                                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg" style="background:rgba(249,115,22,0.12); color:#f97316;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                                        </span>
                                        <span>Dashboard Saya</span>
                                        <svg class="ml-auto h-3.5 w-3.5 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                    <a href="{{ route('user.booking.create') }}"
                                       class="nav-dropdown-item flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium no-underline transition-all duration-150"
                                       style="color: #cbd5e1;">
                                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg" style="background:rgba(255,255,255,0.05); color:#94a3b8;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                        </span>
                                        <span>Booking Service</span>
                                        <svg class="ml-auto h-3.5 w-3.5 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                    <a href="{{ route('booking.track.search') }}"
                                       class="nav-dropdown-item flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium no-underline transition-all duration-150"
                                       style="color: #cbd5e1;">
                                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg" style="background:rgba(255,255,255,0.05); color:#94a3b8;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                        </span>
                                        <span>Lacak Booking</span>
                                        <svg class="ml-auto h-3.5 w-3.5 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                @endif

                                {{-- Divider --}}
                                <div class="my-1.5 mx-1" style="border-top: 1px solid rgba(255,255,255,0.06);"></div>

                                {{-- Logout --}}
                                <form method="POST" action="{{ route('logout') }}" class="m-0">
                                    @csrf
                                    <button type="submit"
                                            class="nav-dropdown-item w-full flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium border-none cursor-pointer transition-all duration-150"
                                            style="background:transparent; color:#f87171;">
                                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg" style="background:rgba(239,68,68,0.12); color:#f87171;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                                        </span>
                                        <span>Logout</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </li>
                @else
                    <li><a href="{{ route('login') }}" class="nav-outline">Masuk</a></li>
                    <li><a href="{{ route('register') }}" class="nav-cta">Daftar</a></li>
                @endauth
            </ul>

            <button class="nav-menu-btn" onclick="toggleMobileMenu()">&#9776;</button>
        </nav>

        <div class="mobile-menu" id="mobileMenu">
            <div class="mobile-menu-inner">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}">Layanan</a>
                <a href="{{ route('booking.track.search') }}" class="{{ request()->routeIs('booking.track.*') ? 'active' : '' }}">Tracking</a>
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Kontak</a>
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="mobile-cta">Dashboard Admin</a>
                    @else
                        <a href="{{ route('user.dashboard') }}" class="mobile-cta">Dashboard Saya</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" style="width:100%;">
                        @csrf
                        <button type="submit" class="mobile-menu" style="background:none; border:1px solid #ef4444; color:#ef4444; display:block; width:100%; padding:15px; border-radius:12px; font-weight:600; cursor:pointer;">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Masuk</a>
                    <a href="{{ route('register') }}" class="mobile-cta">Daftar</a>
                @endauth
                <button onclick="toggleMobileMenu()" style="margin-top:20px; color:#64748b; background:none; border:none; font-size:16px; font-weight:600;">Tutup Menu</button>
            </div>
        </div>
    </header>

    <main>
        @if(session('success'))
            <div class="lp-container" style="margin-top: 24px;"><div class="alert-success">{{ session('success') }}</div></div>
        @endif
        @if(session('error'))
            <div class="lp-container" style="margin-top: 24px;"><div class="alert-error">{{ session('error') }}</div></div>
        @endif
        {{ $slot }}
    </main>

    <footer class="footer">
        <div class="lp-container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 60px;">
                <div>
                    <h3 style="color:white; font-size: 24px; font-weight: 800; margin-bottom: 24px;"><span style="color:var(--primary)">Ari</span>Motor</h3>
                    <p style="line-height: 1.8; margin-bottom: 24px;">Bengkel spesialis motor terpercaya sejak 2006. Kami berikan layanan servis terbaik untuk menjaga performa kendaraan Anda tetap prima.</p>
                </div>
                <div>
                    <h4 style="color:white; font-size: 16px; font-weight: 700; margin-bottom: 24px; text-transform: uppercase;">Navigasi</h4>
                    <div style="display: grid; gap: 12px;">
                        <a href="{{ route('home') }}">Beranda</a>
                        <a href="{{ route('services') }}">Layanan</a>
                        <a href="{{ route('booking.track.search') }}">Tracking</a>
                        <a href="{{ route('contact') }}">Kontak</a>
                    </div>
                </div>
                <div>
                    <h4 style="color:white; font-size: 16px; font-weight: 700; margin-bottom: 24px; text-transform: uppercase;">Kontak</h4>
                    <p style="margin-bottom: 12px;">Jl. Basmol Raya No.23, Kembangan Utara, Jakarta Barat 11610</p>
                    <p style="margin-bottom: 12px;">021-12345678</p>
                    <p>info@arimotor.com</p>
                </div>
            </div>
            <div style="margin-top: 60px; padding-top: 30px; border-top: 1px solid rgba(255,255,255,0.06); text-align: center; font-size: 14px;">
                &copy; {{ date('Y') }} Ari Motor Workshop. All rights reserved.
            </div>
        </div>
    </footer>

    <script>
        function toggleMobileMenu() {
            document.getElementById('mobileMenu').classList.toggle('active');
        }
    </script>
    @stack('scripts')
</body>
</html>
