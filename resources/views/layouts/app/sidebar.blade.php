<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head')
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Syne:wght@700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --orange:      #FF5C1A;
            --orange-glow: #FF7A3D;
            --orange-dim:  rgba(255,92,26,0.12);
            --orange-mid:  rgba(255,92,26,0.3);
            --bg:          #080A0F;
            --bg2:         #0D1018;
            --bg3:         #111520;
            --text:        #F0F2F7;
            --text-muted:  #7A8099;
            --text-dim:    #4A5068;
            --border:      rgba(255,255,255,0.07);
            --border2:     rgba(255,92,26,0.25);
            --green:       #4ade80;
            --sidebar-w:   260px;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        h1,h2,h3,h4,h5,h6 { font-family: 'Syne', sans-serif; }

        /* ── Sidebar ── */
        #admin-sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--bg2);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            z-index: 50;
            transition: transform 0.3s ease;
            overflow: hidden;
        }

        /* Brand */
        .sidebar-brand {
            padding: 20px 20px 16px;
            border-bottom: 1px solid var(--border);
            flex-shrink: 0;
        }
        .sidebar-brand a {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }
        .brand-icon {
            width: 40px; height: 40px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--orange), var(--orange-glow));
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 4px 16px var(--orange-mid);
            flex-shrink: 0;
        }
        .brand-icon svg { width: 20px; height: 20px; fill: white; }
        .brand-name { font-family: 'Syne', sans-serif; font-size: 18px; font-weight: 800; color: var(--text); }
        .brand-name span { color: var(--orange); }
        .brand-sub { font-size: 10px; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; color: var(--text-dim); margin-top: 1px; }

        /* Status pill */
        .sidebar-status {
            margin: 12px 20px 0;
            padding: 8px 12px;
            border-radius: 10px;
            background: rgba(74,222,128,0.06);
            border: 1px solid rgba(74,222,128,0.15);
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            color: var(--green);
            font-weight: 600;
        }
        .status-dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            background: var(--green);
            animation: pulse-dot 2s infinite;
            flex-shrink: 0;
        }
        @keyframes pulse-dot {
            0%,100% { opacity:1; transform:scale(1); }
            50% { opacity:0.5; transform:scale(0.75); }
        }

        /* Navigation */
        .sidebar-nav { flex: 1; overflow-y: auto; padding: 16px 12px; scrollbar-width: none; }
        .sidebar-nav::-webkit-scrollbar { display: none; }

        .nav-section { margin-bottom: 20px; }
        .nav-label {
            font-size: 10px; font-weight: 700;
            letter-spacing: 0.18em; text-transform: uppercase;
            color: var(--text-dim);
            padding: 0 8px;
            margin-bottom: 6px;
        }

        .nav-item {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px;
            border-radius: 10px;
            color: var(--text-muted);
            font-size: 14px; font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
            position: relative;
        }
        .nav-item:hover {
            background: var(--orange-dim);
            color: var(--text);
        }
        .nav-item.active {
            background: var(--orange-dim);
            color: var(--orange);
            border: 1px solid var(--border2);
        }
        .nav-item.active::before {
            content: '';
            position: absolute;
            left: 0; top: 50%;
            transform: translateY(-50%);
            width: 3px; height: 60%;
            background: var(--orange);
            border-radius: 0 4px 4px 0;
        }
        .nav-item svg { width: 18px; height: 18px; flex-shrink: 0; }

        /* Divider */
        .nav-divider { height: 1px; background: var(--border); margin: 8px 0; }

        /* Back to website link */
        .nav-back {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px;
            border-radius: 10px;
            color: var(--text-dim);
            font-size: 13px; font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .nav-back:hover { color: var(--text-muted); background: var(--bg3); }
        .nav-back svg { width: 16px; height: 16px; flex-shrink: 0; }

        /* User footer */
        .sidebar-footer {
            padding: 12px;
            border-top: 1px solid var(--border);
            flex-shrink: 0;
        }
        .user-card {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px;
            border-radius: 10px;
            background: var(--bg3);
            border: 1px solid var(--border);
            cursor: pointer;
            position: relative;
            transition: all 0.2s;
        }
        .user-card:hover { border-color: var(--border2); }
        .user-avatar {
            width: 36px; height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--orange), var(--orange-glow));
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 800; color: white;
            flex-shrink: 0;
        }
        .user-info { flex: 1; min-width: 0; }
        .user-name { font-size: 13px; font-weight: 700; color: var(--text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .user-role { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; color: var(--orange); margin-top: 1px; }

        /* Dropdown */
        .user-dropdown {
            display: none;
            position: absolute;
            bottom: calc(100% + 8px);
            left: 0; right: 0;
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.5);
            z-index: 60;
        }
        .user-dropdown.open { display: block; }
        .dropdown-item {
            display: flex; align-items: center; gap: 10px;
            padding: 11px 16px;
            color: var(--text-muted);
            font-size: 13px; font-weight: 600;
            text-decoration: none;
            transition: all 0.15s;
            cursor: pointer; border: none; background: none; width: 100%;
        }
        .dropdown-item:hover { background: var(--bg3); color: var(--text); }
        .dropdown-item.danger:hover { color: #f87171; background: rgba(239,68,68,0.08); }
        .dropdown-item svg { width: 16px; height: 16px; flex-shrink: 0; }
        .dropdown-sep { height: 1px; background: var(--border); }

        /* ── Mobile Overlay ── */
        #sidebar-overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0,0,0,0.6);
            z-index: 40;
            backdrop-filter: blur(4px);
        }
        #sidebar-overlay.show { display: block; }

        /* ── Main content ── */
        #admin-main {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ── Topbar ── */
        #admin-topbar {
            position: sticky; top: 0; z-index: 30;
            background: rgba(8,10,15,0.85);
            border-bottom: 1px solid var(--border);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 0 24px;
            height: 64px;
            display: flex; align-items: center; justify-content: space-between;
            gap: 16px;
        }
        .topbar-left { display: flex; align-items: center; gap: 16px; }
        .topbar-title { font-family: 'Syne', sans-serif; font-size: 20px; font-weight: 800; color: var(--text); }
        .topbar-subtitle { font-size: 13px; color: var(--text-dim); margin-top: 1px; display: none; }
        .topbar-right { display: flex; align-items: center; gap: 10px; }

        /* Mobile menu toggle */
        .menu-toggle {
            display: none;
            width: 36px; height: 36px;
            border-radius: 10px;
            background: var(--bg3);
            border: 1px solid var(--border);
            align-items: center; justify-content: center;
            cursor: pointer; color: var(--text-muted);
            transition: all 0.2s;
        }
        .menu-toggle:hover { border-color: var(--border2); color: var(--orange); }
        .menu-toggle svg { width: 20px; height: 20px; }

        /* Notification bell */
        .topbar-btn {
            width: 36px; height: 36px;
            border-radius: 10px;
            background: var(--bg3);
            border: 1px solid var(--border);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; color: var(--text-muted);
            transition: all 0.2s;
            text-decoration: none;
        }
        .topbar-btn:hover { border-color: var(--border2); color: var(--orange); }
        .topbar-btn svg { width: 18px; height: 18px; }

        /* Topbar user mini */
        .topbar-user {
            display: flex; align-items: center; gap: 8px;
            padding: 6px 10px;
            border-radius: 10px;
            background: var(--bg3);
            border: 1px solid var(--border);
            cursor: pointer;
            font-size: 13px; font-weight: 600; color: var(--text);
        }
        .topbar-user:hover { border-color: var(--border2); }
        .topbar-avatar {
            width: 28px; height: 28px;
            border-radius: 8px;
            background: linear-gradient(135deg, var(--orange), var(--orange-glow));
            display: flex; align-items: center; justify-content: center;
            font-size: 11px; font-weight: 800; color: white;
        }

        /* ── Page content ── */
        #admin-content {
            flex: 1;
            padding: 28px 28px;
        }

        /* ── Responsive ── */
        @media (max-width: 1024px) {
            #admin-sidebar { transform: translateX(-100%); }
            #admin-sidebar.open { transform: translateX(0); }
            #admin-main { margin-left: 0; }
            .menu-toggle { display: flex; }
            .topbar-subtitle { display: block; }
        }

        @media (max-width: 640px) {
            #admin-content { padding: 16px; }
            #admin-topbar { padding: 0 16px; }
        }
    </style>
</head>
<body>

{{-- Mobile overlay --}}
<div id="sidebar-overlay" onclick="closeSidebar()"></div>

{{-- Sidebar --}}
<aside id="admin-sidebar">
    {{-- Brand --}}
    <div class="sidebar-brand">
        <a href="{{ route('admin.dashboard') }}">
            <div class="brand-icon">
                <svg viewBox="0 0 24 24"><path d="M22.7 19l-9.1-9.1c.9-2.3.4-5-1.5-6.9-2-2-5-2.4-7.4-1.3L9 6 6 9 1.6 4.7C.4 7.1.9 10.1 2.9 12.1c1.9 1.9 4.6 2.4 6.9 1.5l9.1 9.1c.4.4 1 .4 1.4 0l2.3-2.3c.5-.4.5-1.1.1-1.4z"/></svg>
            </div>
            <div>
                <div class="brand-name">Ari<span>Motor</span></div>
                <div class="brand-sub">Workshop Admin</div>
            </div>
        </a>
        <div class="sidebar-status">
            <span class="status-dot"></span>
            Sistem aktif
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="sidebar-nav">
        {{-- Overview --}}
        <div class="nav-section">
            <div class="nav-label">Overview</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->is('admin') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                Dashboard
            </a>
        </div>

        {{-- Transaksi --}}
        <div class="nav-section">
            <div class="nav-label">Transaksi</div>
            <a href="{{ route('admin.bookings') }}" class="nav-item {{ request()->is('admin/bookings*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                Booking
            </a>
            <a href="{{ route('admin.messages') }}" class="nav-item {{ request()->is('admin/messages*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                Pesan Masuk
            </a>
        </div>

        {{-- Master Data --}}
        <div class="nav-section">
            <div class="nav-label">Master Data</div>
            <a href="{{ route('admin.services.index') }}" class="nav-item {{ request()->is('admin/services*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/></svg>
                Layanan
            </a>
            <a href="{{ route('admin.spareparts.index') }}" class="nav-item {{ request()->is('admin/spareparts*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"/></svg>
                Sparepart
            </a>
            <a href="{{ route('admin.racks.index') }}" class="nav-item {{ request()->is('admin/racks*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                Rak Gudang
            </a>
            <a href="{{ route('admin.mechanics.index') }}" class="nav-item {{ request()->is('admin/mechanics*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
                Daftar Montir
            </a>
        </div>

        {{-- Manajemen --}}
        <div class="nav-section">
            <div class="nav-label">Manajemen</div>
            <a href="{{ route('admin.financials.index') }}" class="nav-item {{ request()->is('admin/financials*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
                Keuangan
            </a>
            <a href="{{ route('admin.users.index') }}" class="nav-item {{ request()->is('admin/users*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
                Pengguna
            </a>
            <a href="{{ route('admin.settings.index') }}" class="nav-item {{ request()->is('admin/settings*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83 0 2 2 0 010-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 010-2.83 2 2 0 012.83 0l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 0 2 2 0 010 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg>
                Pengaturan
            </a>
        </div>

        <div class="nav-divider"></div>

        <a href="{{ route('home') }}" class="nav-back">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            Kembali ke Website
        </a>
    </nav>

    {{-- User footer --}}
    <div class="sidebar-footer">
        <div class="user-card" id="sidebar-user-btn" onclick="toggleUserMenu()">
            <div class="user-avatar">{{ auth()->user()->initials() }}</div>
            <div class="user-info">
                <div class="user-name">{{ auth()->user()->name }}</div>
                <div class="user-role">{{ auth()->user()->role }}</div>
            </div>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="color: var(--text-dim); flex-shrink:0;"><path d="M8 9l4-4 4 4M16 15l-4 4-4-4"/></svg>

            {{-- Dropdown --}}
            <div class="user-dropdown" id="user-dropdown">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item danger">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</aside>

{{-- Main wrapper --}}
<div id="admin-main">
    {{-- Topbar --}}
    <header id="admin-topbar">
        <div class="topbar-left">
            <button class="menu-toggle" onclick="openSidebar()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
            <div>
                <div class="topbar-title">{{ $title ?? 'Dashboard' }}</div>
            </div>
        </div>
        <div class="topbar-right">
            <a href="{{ route('home') }}" class="topbar-btn" title="Lihat Website">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>
            </a>
            <div class="topbar-user">
                <div class="topbar-avatar">{{ auth()->user()->initials() }}</div>
                <span class="hidden sm:inline">{{ auth()->user()->name }}</span>
            </div>
        </div>
    </header>

    {{-- Content --}}
    <main id="admin-content">
        {{ $slot ?? '' }}
    </main>
</div>

<script>
    function openSidebar() {
        document.getElementById('admin-sidebar').classList.add('open');
        document.getElementById('sidebar-overlay').classList.add('show');
        document.body.style.overflow = 'hidden';
    }
    function closeSidebar() {
        document.getElementById('admin-sidebar').classList.remove('open');
        document.getElementById('sidebar-overlay').classList.remove('show');
        document.body.style.overflow = '';
    }
    function toggleUserMenu() {
        document.getElementById('user-dropdown').classList.toggle('open');
    }
    document.addEventListener('click', function(e) {
        const btn = document.getElementById('sidebar-user-btn');
        if (btn && !btn.contains(e.target)) {
            document.getElementById('user-dropdown').classList.remove('open');
        }
    });
</script>

@fluxScripts
</body>
</html>
