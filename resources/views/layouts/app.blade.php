<x-layouts::app.sidebar :title="$title ?? null">
    <div class="min-h-screen bg-zinc-100 dark:bg-zinc-950 px-0 lg:ps-[290px] xl:ps-[310px]">
        <div class="flex min-h-screen flex-col">
            <!-- Topbar -->
            <header class="sticky top-0 z-30 border-b border-zinc-200/80 bg-white/90 backdrop-blur-xl dark:border-zinc-800 dark:bg-zinc-950/90">
                <div class="flex h-20 items-center justify-between px-6 lg:px-8">
                    <div>
                        <h1 class="text-2xl font-extrabold tracking-tight text-zinc-950 dark:text-white">
                            {{ $title ?? 'Dashboard' }}
                        </h1>
                        <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                            Kelola operasional bengkel secara efisien.
                        </p>
                    </div>

                    <div class="flex items-center gap-3">
                        <button class="inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-zinc-200 bg-white text-zinc-600 shadow-sm transition hover:bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300">
                            <flux:icon.bell variant="mini" />
                        </button>

                        <div class="hidden sm:block">
                            <x-desktop-user-menu :name="auth()->user()->name" />
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="flex-1 p-6 lg:p-8">
                {{ $slot ?? '' }}
            </main>
        </div>
    </div>
</x-layouts::app.sidebar>
