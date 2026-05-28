@props(['menuConfig', 'current'])

<!-- Sidebar -->
<aside
    class="fixed inset-y-0 left-0 z-40 flex w-[300px] shrink-0 flex-col border-r border-zinc-200 bg-white text-zinc-900 transition-transform dark:border-white/10 dark:bg-[#0d1117] dark:text-white lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
    :class="mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
>
    <!-- Fixed Header Sidebar -->
    <div class="flex h-[84px] items-center justify-between border-b border-zinc-200 px-5 dark:border-white/10">
        <div class="flex items-center gap-3">
            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-orange-500 to-orange-600 text-white shadow-lg shadow-orange-500/25">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
            </div>
            <div>
                <div class="text-lg font-extrabold tracking-tight text-zinc-900 dark:text-white">
                    Ari<span class="text-orange-500">Motor</span>
                </div>
                <div class="text-[10px] uppercase tracking-[0.24em] text-zinc-500 dark:text-zinc-400">Workshop Admin</div>
            </div>
        </div>
        <button
            type="button"
            class="flex h-8 w-8 items-center justify-center rounded-xl border border-zinc-200 text-zinc-500 dark:border-white/10 dark:text-zinc-300 lg:hidden"
            @click="mobileOpen = false"
        >
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
    </div>

    <!-- Scrollable Content Sidebar -->
    <div class="flex-1 overflow-y-auto overscroll-contain custom-scrollbar">
        <div class="space-y-6 px-4 pb-4 pt-6">
            @foreach($menuConfig as $group)
                <div>
                    <div class="mb-3 px-2 text-[10px] font-extrabold uppercase tracking-[0.22em] text-zinc-400 dark:text-zinc-500">
                        {{ $group['title'] }}
                    </div>

                    <div class="rounded-3xl border border-zinc-200 bg-zinc-50/50 p-2 dark:border-white/8 dark:bg-white/[0.03]">
                        @foreach($group['items'] as $item)
                            <a
                                href="{{ route('dashboard.page', $item['key']) }}"
                                class="mb-1 flex w-full items-center gap-3 rounded-2xl px-4 py-3 text-left text-sm font-semibold transition {{ $current === $item['key'] ? 'bg-gradient-to-r from-orange-500 to-orange-600 text-white shadow-lg shadow-orange-500/20' : 'text-zinc-600 hover:bg-zinc-200/50 hover:text-zinc-900 dark:text-zinc-300 dark:hover:bg-white/[0.06] dark:hover:text-white' }}"
                            >
                                <span class="flex w-[18px] shrink-0 items-center justify-center">
                                    {!! iconSymbol($item['icon']) !!}
                                </span>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Fixed Bottom Sidebar -->
    <div class="space-y-4 border-t border-zinc-200 p-4 dark:border-white/10">
        <!-- Theme Switcher -->
        <div class="rounded-3xl border border-zinc-200 bg-zinc-50/50 p-1.5 dark:border-white/10 dark:bg-white/[0.04]">
            <div class="grid grid-cols-3 gap-1">
                <button
                    @click="setTheme('light')"
                    class="flex items-center justify-center rounded-2xl py-2 transition"
                    :class="theme === 'light' ? 'bg-white text-zinc-900 shadow-sm dark:bg-orange-500 dark:text-white' : 'text-zinc-500 hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-white/[0.05]'"
                    title="Light"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
                </button>
                <button
                    @click="setTheme('dark')"
                    class="flex items-center justify-center rounded-2xl py-2 transition"
                    :class="theme === 'dark' ? 'bg-white text-zinc-900 shadow-sm dark:bg-orange-500 dark:text-white' : 'text-zinc-500 hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-white/[0.05]'"
                    title="Dark"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                </button>
                <button
                    @click="setTheme('system')"
                    class="flex items-center justify-center rounded-2xl py-2 transition"
                    :class="theme === 'system' ? 'bg-white text-zinc-900 shadow-sm dark:bg-orange-500 dark:text-white' : 'text-zinc-500 hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-white/[0.05]'"
                    title="System"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                </button>
            </div>
        </div>
    </div>
</aside>
