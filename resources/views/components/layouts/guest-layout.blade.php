<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Ari Motor - Bengkel motor terpercaya sejak 2006 di Jakarta Barat. Melayani semua jenis perbaikan motor.">
    <title>{{ $title ?? 'Ari Motor - Bengkel Motor Terpercaya Sejak 2006' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Syne:wght@700;800&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* === BASE RESET === */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'DM Sans', 'Inter', sans-serif; background: var(--bg); color: var(--text); line-height: 1.6; -webkit-font-smoothing: antialiased; overflow-x: hidden; }
        html { overflow-x: hidden; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Syne', 'Manrope', sans-serif; }
        img { max-width: 100%; }

        /* === CSS VARIABLES — AriMotor Color Palette === */
        :root {
            /* Accent / Brand */
            --orange:     #FF5C1A;
            --orange-glow:#FF7A3D;
            --orange-dim: rgba(255, 92, 26, 0.15);
            --orange-mid: rgba(255, 92, 26, 0.35);

            /* Backgrounds */
            --bg:         #080A0F;
            --bg2:        #0D1018;
            --bg3:        #111520;
            --surface:    rgba(255, 255, 255, 0.04);

            /* Typography */
            --text:       #F0F2F7;
            --text-muted: #7A8099;
            --text-dim:   #4A5068;

            /* Semantic */
            --green:      #4ade80;
            --whatsapp:   #25D366;

            /* Borders */
            --border:     rgba(255, 255, 255, 0.07);
            --border2:    rgba(255, 92, 26, 0.25);

            /* Aliases for backwards compat */
            --primary:     var(--orange);
            --primary-dark: var(--orange-glow);
            --container:  1200px;
        }

        /* === NAVBAR === */
        .site-header {
            position: sticky;
            top: 0;
            z-index: 1000;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            background: rgba(10, 12, 16, 0.92);
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        }
        .navbar {
            max-width: 1200px;
            margin: 0 auto;
            padding: 16px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }
        .nav-logo {
            text-decoration: none;
            font-family: 'Syne', sans-serif;
            font-size: 22px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.02em;
        }
        .nav-links {
            list-style: none;
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .nav-links > li > a {
            text-decoration: none;
            color: #94a3b8;
            font-size: 14px;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 999px;
            transition: all .2s ease;
            white-space: nowrap;
        }
        .nav-links > li > a:hover { color: white; background: rgba(255,255,255,0.06); }
        .nav-links > li > a.active { color: #f97316; background: rgba(249,115,22,0.1); }

        /* === NAV BUTTONS === */
        .nav-outline {
            border: 1px solid rgba(255,255,255,0.15);
            color: white;
            padding: 9px 20px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: .25s;
            white-space: nowrap;
        }
        .nav-outline:hover { background: rgba(255,255,255,0.06); border-color: rgba(255,255,255,0.25); }
        .nav-cta {
            background: var(--primary);
            color: white;
            padding: 9px 20px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 6px 20px rgba(249,115,22,0.3);
            transition: .25s;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .nav-cta:hover { background: #fb923c; transform: translateY(-1px); box-shadow: 0 8px 24px rgba(249,115,22,0.4); }

        /* Profile dropdown */
        .nav-dropdown-item:hover { background: rgba(255,255,255,0.06) !important; color: #fff !important; }
        .nav-logout-btn {
            background: none; border: none; color: #f87171; font-size: 14px;
            font-weight: 600; padding: 8px 16px; cursor: pointer; border-radius: 999px;
            transition: background 0.2s; width: 100%; text-align: left;
        }
        .nav-logout-btn:hover { background: rgba(239,68,68,0.08); }

        /* === SHARED UTILITIES === */
        .lp-container { max-width: var(--container); margin: 0 auto; padding: 0 24px; }
        .lp-section { padding: 96px 0; }
        .btn-primary, .lp-btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 12px 28px;
            border-radius: 999px;
            font-weight: 700;
            transition: all .25s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            border: none;
            font-size: 14px;
            box-shadow: 0 12px 32px rgba(249,115,22,0.28);
            cursor: pointer;
        }
        .btn-primary:hover, .lp-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 16px 38px rgba(249,115,22,0.35); }

        /* === ALERTS === */
        .alert-success { background: rgba(34,197,94,0.1); border-left: 3px solid #22c55e; color: #86efac; padding: 12px 20px; border-radius: 8px; font-size: 14px; font-weight: 500; }
        .alert-error { background: rgba(239,68,68,0.1); border-left: 3px solid #ef4444; color: #fca5a5; padding: 12px 20px; border-radius: 8px; font-size: 14px; font-weight: 500; }

        /* === FOOTER === */
        .footer { background: #090b0e; color: #64748b; padding: 72px 0 32px; border-top: 1px solid rgba(255,255,255,0.05); }
        .footer a { color: #64748b; text-decoration: none; transition: color .2s; }
        .footer a:hover { color: #f1f5f9; }

        /* === MOBILE MENU BUTTON === */
        .nav-menu-btn { display: none; background: none; border: none; color: white; cursor: pointer; padding: 8px; border-radius: 10px; transition: background 0.2s; }
        .nav-menu-btn:hover { background: rgba(255,255,255,0.08); }

        @media (max-width: 900px) {
            .nav-links { display: none; }
            .nav-menu-btn { display: flex; align-items: center; justify-content: center; }
        }
        @media (max-width: 768px) {
            .lp-section { padding: 64px 0; }
        }
    </style>
    @stack('styles')
</head>
<body class="antialiased" style="background: #0a0c10; color: #f1f5f9;" x-data="{ mobileMenuOpen: false }">
    <header class="site-header relative z-[1000]">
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

            <button class="nav-menu-btn" @click="mobileMenuOpen = !mobileMenuOpen">
                <svg x-show="!mobileMenuOpen" class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="mobileMenuOpen" style="display: none;" class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </nav>

        <!-- Mobile Menu Dropdown Panel -->
        <div x-show="mobileMenuOpen"
             x-collapse
             class="lg:hidden absolute left-0 right-0 top-[100%] z-[1010]"
             style="display: none;">
            <div style="
                background: #0D1018;
                border-top: 1px solid rgba(255,255,255,0.06);
                border-bottom: 1px solid rgba(255,255,255,0.06);
                padding: 16px 20px 20px;
                box-shadow: 0 20px 40px rgba(0,0,0,0.5);
            ">
                <!-- Nav Links -->
                <nav style="display: flex; flex-direction: column; gap: 4px; margin-bottom: 16px;">
                    <a href="{{ route('home') }}"
                       @click="mobileMenuOpen = false"
                       style="display: block; padding: 12px 16px; border-radius: 12px; font-size: 15px; font-weight: 600; text-decoration: none; transition: all 0.2s;
                              {{ request()->routeIs('home') ? 'background: rgba(255,92,26,0.12); color: #FF5C1A;' : 'color: #F0F2F7;' }}"
                       onmouseover="if(!this.style.background.includes('FF5C1A')) { this.style.background='rgba(255,255,255,0.05)'; }"
                       onmouseout="if(!this.style.background.includes('FF5C1A')) { this.style.background=''; }">
                        Beranda
                    </a>
                    <a href="{{ route('services') }}"
                       @click="mobileMenuOpen = false"
                       style="display: block; padding: 12px 16px; border-radius: 12px; font-size: 15px; font-weight: 600; text-decoration: none; transition: all 0.2s;
                              {{ request()->routeIs('services') ? 'background: rgba(255,92,26,0.12); color: #FF5C1A;' : 'color: #F0F2F7;' }}">
                        Layanan
                    </a>
                    <a href="{{ route('booking.track.search') }}"
                       @click="mobileMenuOpen = false"
                       style="display: block; padding: 12px 16px; border-radius: 12px; font-size: 15px; font-weight: 600; text-decoration: none; transition: all 0.2s;
                              {{ request()->routeIs('booking.track.*') ? 'background: rgba(255,92,26,0.12); color: #FF5C1A;' : 'color: #F0F2F7;' }}">
                        Tracking
                    </a>
                    <a href="{{ route('contact') }}"
                       @click="mobileMenuOpen = false"
                       style="display: block; padding: 12px 16px; border-radius: 12px; font-size: 15px; font-weight: 600; text-decoration: none; transition: all 0.2s;
                              {{ request()->routeIs('contact') ? 'background: rgba(255,92,26,0.12); color: #FF5C1A;' : 'color: #F0F2F7;' }}">
                        Kontak
                    </a>
                </nav>

                <!-- Divider -->
                <div style="height: 1px; background: rgba(255,255,255,0.07); margin-bottom: 16px;"></div>

                <!-- Auth Actions -->
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}"
                               style="display: block; width: 100%; padding: 13px 16px; border-radius: 12px; background: #FF5C1A; color: white; font-size: 15px; font-weight: 700; text-decoration: none; text-align: center; box-shadow: 0 6px 20px rgba(255,92,26,0.3);">
                                Dashboard Admin
                            </a>
                        @else
                            <a href="{{ route('user.dashboard') }}"
                               style="display: block; width: 100%; padding: 13px 16px; border-radius: 12px; background: #FF5C1A; color: white; font-size: 15px; font-weight: 700; text-decoration: none; text-align: center; box-shadow: 0 6px 20px rgba(255,92,26,0.3);">
                                Dashboard Saya
                            </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                            @csrf
                            <button type="submit" style="width: 100%; padding: 13px 16px; border-radius: 12px; background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.2); color: #f87171; font-size: 15px; font-weight: 700; cursor: pointer; transition: all 0.2s;">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                           style="display: block; width: 100%; padding: 13px 16px; border-radius: 12px; background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1); color: #F0F2F7; font-size: 15px; font-weight: 600; text-decoration: none; text-align: center;">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           style="display: block; width: 100%; padding: 13px 16px; border-radius: 12px; background: #FF5C1A; color: white; font-size: 15px; font-weight: 700; text-decoration: none; text-align: center; box-shadow: 0 6px 20px rgba(255,92,26,0.3);">
                            Daftar Sekarang
                        </a>
                    @endauth
                </div>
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
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 40px; margin-bottom: 48px;">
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
        // Scroll Reveal Animation — fires immediately for in-viewport elements
        document.addEventListener('DOMContentLoaded', function() {
            const revealEls = document.querySelectorAll('.reveal');

            const observer = new IntersectionObserver(
                function(entries) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            // Use delay if set via inline style transition-delay
                            entry.target.classList.add('visible');
                            observer.unobserve(entry.target);
                        }
                    });
                },
                { threshold: 0.08, rootMargin: '0px 0px -20px 0px' }
            );

            revealEls.forEach(function(el) {
                observer.observe(el);
            });

            // Immediate check for anything already in viewport
            setTimeout(function() {
                revealEls.forEach(function(el) {
                    const rect = el.getBoundingClientRect();
                    if (rect.top < window.innerHeight && rect.bottom > 0) {
                        el.classList.add('visible');
                    }
                });
            }, 50);
        });
    </script>
    @stack('scripts')
</body>
</html>

