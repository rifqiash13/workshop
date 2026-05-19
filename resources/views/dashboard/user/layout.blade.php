@include('dashboard.components.helpers')

<!DOCTYPE html>
<html lang="id" x-data="appDashboard()" x-init="init()" :class="{ 'dark': resolvedTheme === 'dark' }">
<head>
    <meta charset="UTF-8">
    <script>
        // Suppress browser extension and external content.js errors from console
        window.addEventListener('error', function(e) {
            if (e.filename && (e.filename.includes('content.js') || e.filename.includes('chrome-extension:'))) {
                e.preventDefault();
            }
        }, true);
    </script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('AM.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('AM.png') }}">
    <title>{{ $pageMeta[$current]['title'] ?? 'Dashboard' }} — AriMotor</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    @stack('styles')

    <style>
        * { font-family: 'Inter', sans-serif; }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.10); border-radius: 10px; }
        .dark .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.08); }

        @media (max-width: 767px) {
            .dash-page-title   { font-size: 1.1rem !important; }
            .dash-page-desc    { font-size: 0.75rem !important; }
            .dash-stat-value   { font-size: 1.75rem !important; }
            .dash-card-title   { font-size: 0.875rem !important; }
            .dash-table-text   { font-size: 0.75rem !important; }
        }
    </style>
</head>
<body class="overflow-hidden bg-zinc-100 text-zinc-900 dark:bg-zinc-950 dark:text-zinc-100" style="height: 100vh; height: 100dvh;">
<div class="flex overflow-hidden" style="height: 100vh; height: 100dvh;">

    {{-- Mobile overlay --}}
    <div x-show="mobileOpen" x-transition class="fixed inset-0 z-30 bg-black/40 backdrop-blur-sm lg:hidden" @click="mobileOpen = false" style="display:none;"></div>

    {{-- Sidebar (user role) --}}
    @include('dashboard.components.sidebar', ['menuConfig' => $menuConfig, 'current' => $current, 'role' => 'user'])

    {{-- Main --}}
    <main class="flex min-w-0 flex-1 flex-col overflow-hidden" style="height: 100vh; height: 100dvh;">

        @include('dashboard.components.topbar')

        <div class="flex-1 overflow-y-auto overflow-x-hidden px-4 py-4 pb-24 md:px-6 md:py-8 lg:px-8 lg:py-8 custom-scrollbar">
            @if(isset($pageMeta[$current]))
                <div class="mb-6">
                    <h1 class="dash-page-title text-xl font-bold tracking-tight text-zinc-900 dark:text-white md:text-2xl">
                        {{ $pageMeta[$current]['title'] }}
                    </h1>
                    <p class="dash-page-desc mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                        {{ $pageMeta[$current]['desc'] }}
                    </p>
                </div>
            @endif

            @if(session('success'))
                <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-400">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700 dark:border-red-500/20 dark:bg-red-500/10 dark:text-red-400">{{ session('error') }}</div>
            @endif

            @include($currentView)
        </div>
    </main>
</div>

<script>
function appDashboard() {
    return {
        mobileOpen: false,
        profileOpen: false,
        theme: localStorage.getItem('theme') || 'system',
        init() { this.applyTheme(); },
        get resolvedTheme() {
            return this.theme === 'system'
                ? (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
                : this.theme;
        },
        setTheme(v) { this.theme = v; localStorage.setItem('theme', v); this.applyTheme(); },
        applyTheme() {
            document.documentElement.classList.toggle('dark', this.resolvedTheme === 'dark');
        }
    };
}
</script>

@stack('scripts')
@livewireScripts
</body>
</html>
