<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Ari Motor - Bengkel motor terpercaya sejak 2006 di Jakarta Barat. Melayani semua jenis perbaikan motor.">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('AM.png') }}?v=2">
    <link rel="shortcut icon" type="image/png" href="{{ asset('AM.png') }}?v=2">

    <!-- Open Graph / Facebook / LinkedIn / WhatsApp -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ request()->url() }}">
    <meta property="og:title" content="{{ $title ?? 'Ari Motor - Bengkel Motor Terpercaya Sejak 2006' }}">
    <meta property="og:description" content="Ari Motor - Bengkel motor terpercaya sejak 2006 di Jakarta Barat. Melayani semua jenis perbaikan motor.">
    <meta property="og:image" content="{{ asset('AM.png') }}">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ request()->url() }}">
    <meta name="twitter:title" content="{{ $title ?? 'Ari Motor - Bengkel Motor Terpercaya Sejak 2006' }}">
    <meta name="twitter:description" content="Ari Motor - Bengkel motor terpercaya sejak 2006 di Jakarta Barat. Melayani semua jenis perbaikan motor.">
    <meta name="twitter:image" content="{{ asset('AM.png') }}">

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
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: transparent;
            border-bottom: 1px solid transparent;
        }
        .site-header.scrolled {
            background: rgba(10, 12, 16, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.5);
        }
        .navbar {
            max-width: 1200px;
            margin: 0 auto;
            padding: 24px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            transition: padding 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .site-header.scrolled .navbar {
            padding: 16px 24px;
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

        /* === ALERTS (MAC-STYLE TOAST) === */
        .toast-container {
            position: fixed;
            top: 96px; /* Just below the navbar */
            right: 24px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 12px;
            pointer-events: none;
        }
        .mac-toast {
            pointer-events: auto;
            background: rgba(30, 30, 30, 0.65);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
            border-radius: 12px;
            padding: 14px 18px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            min-width: 300px;
            max-width: 400px;
            color: #f1f5f9;
            animation: slideInRight 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .mac-toast.success .toast-icon { color: #4ade80; }
        .mac-toast.error .toast-icon { color: #f87171; }
        .toast-icon { flex-shrink: 0; margin-top: 1px; }
        .toast-content { font-size: 14px; line-height: 1.5; flex: 1; font-weight: 500; }
        .toast-close {
            background: none; border: none; color: #94a3b8; font-size: 20px; cursor: pointer; padding: 0; line-height: 1; margin-top: -2px; transition: color 0.2s;
        }
        .toast-close:hover { color: #fff; }
        
        @keyframes slideInRight {
            from { transform: translateX(120%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        /* Optional fade-out animation triggered by Alpine */
        .toast-leave {
            transition: all 0.3s ease-in;
            opacity: 0;
            transform: translateY(-10px);
        }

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
<body class="antialiased" style="background: #0a0c10; color: #f1f5f9;" x-data="{ mobileMenuOpen: false, scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 20)">
    
    <x-landingpage.navbar />

    <main>
        <!-- MAC-STYLE TOAST CONTAINER -->
        <div class="toast-container">
            @if(session('success'))
                <div class="mac-toast success" x-data="{ show: true }" x-show="show" x-transition:leave="toast-leave" x-init="setTimeout(() => show = false, 5000)">
                    <div class="toast-icon">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <div class="toast-content">{{ session('success') }}</div>
                    <button @click="show = false" class="toast-close">&times;</button>
                </div>
            @endif
            @if(session('error'))
                <div class="mac-toast error" x-data="{ show: true }" x-show="show" x-transition:leave="toast-leave" x-init="setTimeout(() => show = false, 5000)">
                    <div class="toast-icon">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </div>
                    <div class="toast-content">{{ session('error') }}</div>
                    <button @click="show = false" class="toast-close">&times;</button>
                </div>
            @endif
        </div>
        {{ $slot }}
    </main>

    <x-landingpage.footer />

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
