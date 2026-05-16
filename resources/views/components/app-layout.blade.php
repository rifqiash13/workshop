@props(['menuConfig', 'current', 'pageMeta', 'title' => null])

<!DOCTYPE html>
<html lang="id" x-data="appDashboard()" x-init="init()" :class="{ 'dark': resolvedTheme === 'dark' }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? ($pageMeta[$current]['title'] ?? 'Dashboard') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }
        .dark .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="h-screen overflow-hidden bg-zinc-100 text-zinc-900 dark:bg-zinc-950 dark:text-zinc-100">
    <div class="flex h-screen overflow-hidden">
        <!-- Overlay mobile -->
        <div
            x-show="mobileOpen"
            x-transition
            class="fixed inset-0 z-30 bg-black/40 backdrop-blur-sm lg:hidden"
            @click="mobileOpen = false"
            style="display: none;"
        ></div>

        <!-- Sidebar Component -->
        <x-app.sidebar :menuConfig="$menuConfig" :current="$current" />

        <!-- Main Content -->
        <main class="flex h-screen min-w-0 flex-1 flex-col overflow-hidden">
            <!-- Topbar Component -->
            <x-app.topbar />

            <!-- Content Area Area -->
            <div class="flex-1 overflow-y-auto px-5 py-5 md:px-6 md:py-6 lg:px-8 lg:py-8 custom-scrollbar">
                @if(isset($pageMeta[$current]))
                    <div class="mb-8">
                        <h1 class="text-2xl font-extrabold tracking-tight text-zinc-950 dark:text-white md:text-3xl">
                            {{ $pageMeta[$current]['title'] }}
                        </h1>
                        <p class="mt-1.5 text-sm text-zinc-500 dark:text-zinc-400">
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
                mobileOpen: false,
                profileOpen: false,
                theme: localStorage.getItem('theme') || 'system',

                init() {
                    this.applyTheme();
                },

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
            }
        }
    </script>
</body>
</html>
