@include('components.dashboard.helpers')

<!DOCTYPE html>
<html lang="id" x-data="{ 
    isDark: localStorage.getItem('theme') === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches),
    toggleTheme() {
        this.isDark = !this.isDark;
        localStorage.setItem('theme', this.isDark ? 'dark' : 'light');
        if (this.isDark) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    }
}" x-init="$watch('isDark', val => {
    if (val) document.documentElement.classList.add('dark');
    else document.documentElement.classList.remove('dark');
})">
<head>
    <meta charset="UTF-8">
    <script>
        // Apply theme immediately to prevent flash and on Livewire navigation
        function applyTheme() {
            const theme = localStorage.getItem('theme');
            const isDark = theme === 'dark' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches);
            if (isDark) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        }
        applyTheme();
        document.addEventListener('livewire:navigated', applyTheme);

        // Suppress browser extension and external content.js errors from console
        window.addEventListener('error', function(e) {
            if (e.filename && (e.filename.includes('content.js') || e.filename.includes('chrome-extension:'))) {
                e.preventDefault();
            }
        }, true);
    </script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('AM.png') }}?v=2">
    <link rel="shortcut icon" type="image/png" href="{{ asset('AM.png') }}?v=2">
    <title>{{ $pageMeta[$current]['title'] ?? 'Dashboard' }} — AriMotor</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Syne:wght@700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    @stack('styles')

    <style>
        :root {
            --orange:       #FF5C1A;
            --bg:           #080A0F;
            --bg2:          #0D1018;
            --bg3:          #111520;
            --text:         #F0F2F7;
            --text-muted:   #7A8099;
            --border:       rgba(255, 255, 255, 0.07);
            --border2:      rgba(255, 92, 26, 0.25);
        }

        body { 
            font-family: 'DM Sans', sans-serif !important; 
            background-color: #f4f4f5;
            color: #18181b;
        }
        .dark body {
            background-color: var(--bg);
            color: var(--text);
        }

        h1, h2, h3, h4, h5, h6, .font-syne { 
            font-family: 'Syne', sans-serif !important; 
            letter-spacing: -0.02em;
        }

        .custom-scrollbar::-webkit-scrollbar { width: 5px; height: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(255,92,26,0.5); }

        /* General dashboard card overrides */
        .dash-card {
            background: #ffffff !important;
            border: 1px solid #e4e4e7 !important;
            box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1) !important;
        }
        .dash-card-hover:hover {
            border-color: #f97316 !important;
            background: #fafafa !important;
        }

        .dark .dash-card {
            background: var(--bg2) !important;
            border: 1px solid var(--border) !important;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.3) !important;
        }
        .dark .dash-card-hover:hover {
            border-color: var(--border2) !important;
            background: var(--bg3) !important;
        }

        @media (max-width: 767px) {
            .dash-page-title   { font-size: 1.25rem !important; }
            .dash-page-desc    { font-size: 0.8rem !important; }
        }


    </style>
</head>
<body class="overflow-hidden" style="height: 100vh; height: 100dvh;" x-data="{ mobileOpen: false, sidebarCollapsed: localStorage.getItem('sidebarCollapsed') === 'true' }" x-init="$watch('sidebarCollapsed', val => localStorage.setItem('sidebarCollapsed', val))">
<div class="flex overflow-hidden" style="height: 100vh; height: 100dvh;">

    {{-- Mobile overlay --}}
    <div x-show="mobileOpen" x-transition.opacity class="fixed inset-0 z-30 bg-black/60 backdrop-blur-sm lg:hidden" @click="mobileOpen = false" style="display:none;"></div>

    {{-- Sidebar (dynamic role) --}}
    @include('components.dashboard.sidebar', ['menuConfig' => $menuConfig, 'current' => $current, 'role' => auth()->user()->role ?? 'user'])

    {{-- Main --}}
    <main class="flex min-w-0 flex-1 flex-col overflow-hidden" style="height: 100vh; height: 100dvh;">

        @include('components.dashboard.topbar')

        <div class="flex-1 overflow-y-auto overflow-x-hidden {{ $currentView === 'dashboard.user.aktivitassaya.pesansaya' ? 'p-0 h-full' : 'px-4 py-4 pb-24 md:px-6 md:py-8 lg:px-8 lg:py-8' }} custom-scrollbar">
            @if(isset($pageMeta[$current]) && !in_array($currentView, ['dashboard.admin.pages.dashboard', 'dashboard.user.aktivitassaya.bookings-create', 'dashboard.user.aktivitassaya.bookings-track', 'dashboard.user.aktivitassaya.pesansaya']))
                <div class="mb-6 sm:mb-8">
                    <h1 class="dash-page-title text-xl sm:text-2xl md:text-3xl font-extrabold text-zinc-900 dark:text-[#F0F2F7] leading-tight">
                        {{ $pageMeta[$current]['title'] }}
                    </h1>
                    <p class="dash-page-desc mt-1.5 sm:mt-2 text-xs sm:text-sm md:text-base text-zinc-500 dark:text-[#7A8099] leading-relaxed max-w-3xl">
                        {{ $pageMeta[$current]['desc'] }}
                    </p>
                </div>
            @endif

            <x-dashboard.toast />
            <x-dashboard.confirm-modal />

            @include($currentView)
        </div>
    </main>
</div>

@stack('scripts')
@livewireScripts
</body>
</html>
