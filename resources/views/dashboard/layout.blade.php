@props(['menuConfig', 'current', 'pageMeta', 'title' => null])

<!DOCTYPE html>
<html lang="id" x-data="appDashboard()" x-init="init()" :class="{ 'dark': resolvedTheme === 'dark' }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? ($pageMeta[$current]['title'] ?? 'Dashboard') }} — AriMotor</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        * { font-family: 'Inter', sans-serif; }

        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.10); border-radius: 10px; }
        .dark .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.08); }

        @media (max-width: 767px) {
            .dash-page-title   { font-size: 1.125rem !important; }
            .dash-page-desc    { font-size: 0.75rem  !important; }
            .dash-stat-value   { font-size: 1.75rem  !important; }
            .dash-stat-label   { font-size: 0.75rem  !important; }
            .dash-card-title   { font-size: 0.875rem !important; }
            .dash-table-text   { font-size: 0.75rem  !important; }
        }
    </style>
</head>
<body class="overflow-hidden bg-zinc-100 text-zinc-900 dark:bg-zinc-950 dark:text-zinc-100" style="height: 100vh; height: 100dvh;">
<div class="flex overflow-hidden" style="height: 100vh; height: 100dvh;">

    {{-- Mobile overlay --}}
    <div
        x-show="mobileOpen"
        x-transition
        class="fixed inset-0 z-30 bg-black/40 backdrop-blur-sm lg:hidden"
        @click="mobileOpen = false"
        style="display: none;"
    ></div>

    {{-- Sidebar --}}
    @include('dashboard.components.sidebar')

    {{-- Main Area --}}
    <main class="flex min-w-0 flex-1 flex-col overflow-hidden" style="height: 100vh; height: 100dvh;">

        {{-- Topbar --}}
        @include('dashboard.components.topbar')

        {{-- Page Content --}}
        <div class="flex-1 overflow-y-auto px-4 pb-24 py-4 md:px-6 md:py-6 lg:px-8 lg:py-8 custom-scrollbar">

            {{-- Page header --}}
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

            {{ $slot }}
        </div>
    </main>
</div>

<script>
    function appDashboard() {
        return {
            mobileOpen:  false,
            profileOpen: false,
            theme:       localStorage.getItem('theme') || 'system',

            init() { this.applyTheme(); },

            get resolvedTheme() {
                if (this.theme === 'system') {
                    return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                }
                return this.theme;
            },

            setTheme(value) {
                this.theme = value;
                localStorage.setItem('theme', value);
                this.applyTheme();
            },

            applyTheme() {
                if (this.resolvedTheme === 'dark') {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            }
        };
    }
</script>
</body>
</html>
