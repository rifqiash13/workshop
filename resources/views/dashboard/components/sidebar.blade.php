@include('dashboard.components.helpers')

@props(['menuConfig', 'current', 'role' => 'user'])

{{-- Lucide SVG helpers (inline) --}}
@php
$svgArrowLeft = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>';
$svgSun  = '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>';
$svgMoon = '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>';
$svgMonitor = '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>';
$svgClose = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>';
$svgWrench = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>';
@endphp

<aside
    class="fixed inset-y-0 left-0 z-40 flex w-[260px] shrink-0 flex-col border-r border-zinc-200 bg-white text-zinc-900 transition-transform dark:border-white/10 dark:bg-[#0d1117] dark:text-white lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
    :class="mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
>
    {{-- Header --}}
    <div class="flex h-16 items-center justify-between border-b border-zinc-200 px-4 dark:border-white/10">
        <div class="flex items-center gap-2.5">
            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-orange-500 to-orange-600 text-white shadow-md shadow-orange-500/20">
                {!! $svgWrench !!}
            </div>
            <div>
                <div class="text-base font-bold tracking-tight text-zinc-900 dark:text-white leading-tight">
                    Ari<span class="text-orange-500">Motor</span>
                </div>
                <div class="text-[10px] uppercase tracking-widest text-zinc-400 dark:text-zinc-500 leading-tight">
                    {{ $role === 'admin' ? 'Workshop Admin' : 'Member Area' }}
                </div>
            </div>
        </div>
        {{-- Close button (mobile) --}}
        <button
            type="button"
            class="flex h-8 w-8 items-center justify-center rounded-lg border border-zinc-200 text-zinc-400 hover:text-zinc-700 dark:border-white/10 dark:text-zinc-400 dark:hover:text-zinc-200 lg:hidden"
            @click="mobileOpen = false"
        >{!! $svgClose !!}</button>
    </div>

    {{-- Scrollable Nav --}}
    <div class="flex-1 overflow-y-auto overscroll-contain custom-scrollbar">
        <div class="space-y-5 px-3 pb-4 pt-5">
            @foreach($menuConfig as $group)
                <div>
                    <div class="mb-2 px-2 text-[10px] font-semibold uppercase tracking-widest text-zinc-400 dark:text-zinc-500">
                        {{ $group['title'] }}
                    </div>
                    <div class="space-y-0.5">
                        @foreach($group['items'] as $item)
                            @php
                                $isActive = $current === $item['key'];
                                if ($role === 'admin') {
                                    $href = $item['key'] === 'dashboard'
                                        ? route('admin.dashboard')
                                        : route('admin.page', $item['key']);
                                } else {
                                    $href = $item['key'] === 'dashboard'
                                        ? route('user.dashboard')
                                        : route('user.page', $item['key']);
                                }
                            @endphp
                            <a
                                href="{{ $href }}"
                                class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all {{ $isActive ? 'bg-gradient-to-r from-orange-500 to-orange-600 text-white shadow-sm shadow-orange-500/20' : 'text-zinc-600 hover:bg-zinc-100/80 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-white/[0.05] dark:hover:text-white' }}"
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

    {{-- Footer: theme + back to home --}}
    <div class="space-y-2 border-t border-zinc-200 p-3 dark:border-white/10">
        {{-- Back to Home --}}
        <a
            href="{{ route('home') }}"
            class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-medium text-zinc-500 transition-colors hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-500 dark:hover:bg-white/[0.05] dark:hover:text-white"
        >
            <span class="flex w-[18px] shrink-0 items-center justify-center">
                {!! $svgArrowLeft !!}
            </span>
            <span>Kembali ke Website</span>
        </a>

        {{-- Theme Switcher --}}
        <div class="rounded-xl border border-zinc-200 bg-zinc-50 p-1 dark:border-white/10 dark:bg-white/[0.03]">
            <div class="grid grid-cols-3 gap-1">
                <button @click="setTheme('light')"
                    class="flex items-center justify-center rounded-lg py-1.5 transition"
                    :class="theme === 'light' ? 'bg-white text-zinc-900 shadow-sm dark:bg-orange-500 dark:text-white' : 'text-zinc-500 hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-white/[0.05]'"
                    title="Light mode"
                >{!! $svgSun !!}</button>
                <button @click="setTheme('dark')"
                    class="flex items-center justify-center rounded-lg py-1.5 transition"
                    :class="theme === 'dark' ? 'bg-white text-zinc-900 shadow-sm dark:bg-orange-500 dark:text-white' : 'text-zinc-500 hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-white/[0.05]'"
                    title="Dark mode"
                >{!! $svgMoon !!}</button>
                <button @click="setTheme('system')"
                    class="flex items-center justify-center rounded-lg py-1.5 transition"
                    :class="theme === 'system' ? 'bg-white text-zinc-900 shadow-sm dark:bg-orange-500 dark:text-white' : 'text-zinc-500 hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-white/[0.05]'"
                    title="System default"
                >{!! $svgMonitor !!}</button>
            </div>
        </div>
    </div>
</aside>
