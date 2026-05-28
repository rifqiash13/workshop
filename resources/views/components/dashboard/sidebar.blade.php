@include('components.dashboard.helpers')

@props(['menuConfig', 'current', 'role' => 'user'])

{{-- Lucide SVG helpers (inline) --}}
@php
$svgArrowLeft = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>';
$svgClose = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>';
$svgWrench = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>';
@endphp

<aside
    wire:persist="sidebar"
    x-data="{ 
        currentUrl: window.location.href,
        isRouteActive(href) {
            try {
                const currentPath = new URL(this.currentUrl).pathname.replace(/\/$/, '');
                const targetPath = new URL(href, window.location.origin).pathname.replace(/\/$/, '');
                if (targetPath === '/admin' || targetPath === '/dashboard' || targetPath === '/admin/dashboard' || targetPath === '/mechanic/dashboard') {
                    return currentPath === targetPath;
                }
                return currentPath === targetPath || currentPath.startsWith(targetPath + '/');
            } catch (e) {
                return false;
            }
        },
        init() {
            const container = document.getElementById('sidebar-scroll-container');
            if (container) {
                // Restore scroll position
                const scrollPos = localStorage.getItem('sidebar-scroll-position');
                if (scrollPos) {
                    container.scrollTop = parseInt(scrollPos, 10);
                }
                // Save scroll position on scroll
                container.addEventListener('scroll', () => {
                    localStorage.setItem('sidebar-scroll-position', container.scrollTop);
                });
            }

            // Scroll the active link into view on initial load
            this.$nextTick(() => {
                this.scrollToActive('auto');
            });

            // Listen for Livewire navigation events to update URL and handle scrolling
            document.addEventListener('livewire:navigated', () => {
                this.currentUrl = window.location.href;
                
                // Restore scroll position first
                if (container) {
                    const scrollPos = localStorage.getItem('sidebar-scroll-position');
                    if (scrollPos) {
                        container.scrollTop = parseInt(scrollPos, 10);
                    }
                }

                // Wait for Alpine reactive bindings to update, then scroll active item into view
                this.$nextTick(() => {
                    this.scrollToActive('smooth');
                });
            });
        },
        scrollToActive(behavior = 'smooth') {
            const container = document.getElementById('sidebar-scroll-container');
            if (container) {
                const activeEl = container.querySelector('.sidebar-active-link');
                if (activeEl) {
                    activeEl.scrollIntoView({ block: 'nearest', behavior: behavior });
                }
            }
        }
    }"
    class="fixed inset-y-0 left-0 z-40 flex shrink-0 flex-col border-r border-zinc-200 dark:border-[rgba(255,255,255,0.07)] bg-white dark:bg-[#0D1018] text-zinc-900 dark:text-[#F0F2F7] transition-all duration-300 lg:sticky lg:top-0 lg:h-[100dvh] lg:translate-x-0"
    :class="[mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0', sidebarCollapsed ? 'w-[84px]' : 'w-[260px]']"
>
    {{-- Header --}}
    <div class="flex h-20 items-center border-b border-zinc-200 dark:border-[rgba(255,255,255,0.07)] transition-all" :class="sidebarCollapsed ? 'justify-center px-0' : 'justify-between px-6'">
        <div class="flex items-center gap-3">
            @php
                $workshopName = \App\Models\Setting::get('workshop_name', 'Ari Motor');
                $workshopLogo = \App\Models\Setting::get('workshop_logo');
                $nameParts = explode(' ', $workshopName, 2);
                $firstName = $nameParts[0] ?? '';
                $restName = $nameParts[1] ?? '';
            @endphp
            @if($workshopLogo)
                <img src="{{ Storage::url($workshopLogo) }}" alt="{{ $workshopName }}" class="h-10 w-auto shrink-0 rounded-xl object-contain border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] shadow-sm max-w-[48px]">
            @else
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] text-white shadow-[0_4px_16px_rgba(255,92,26,0.3)] shrink-0">
                    {!! $svgWrench !!}
                </div>
            @endif
            <div x-show="!sidebarCollapsed" class="overflow-hidden transition-all whitespace-nowrap">
                <div class="font-syne text-lg font-bold tracking-tight text-zinc-900 dark:text-[#F0F2F7] leading-tight">
                    {{ $firstName }}<span class="text-[#FF5C1A]">{{ $restName }}</span>
                </div>
                <div class="text-[10px] font-bold uppercase tracking-[0.15em] text-zinc-500 dark:text-[#7A8099] leading-tight mt-0.5">
                    {{ $role === 'admin' ? 'Workshop Admin' : 'Member Area' }}
                </div>
            </div>
        </div>
        {{-- Close button (mobile) --}}
        <button
            type="button"
            class="flex h-8 w-8 items-center justify-center rounded-lg border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] text-zinc-500 dark:text-[#7A8099] hover:bg-zinc-100 dark:hover:bg-[#111520] hover:text-zinc-900 dark:hover:text-[#F0F2F7] lg:hidden"
            @click="mobileOpen = false"
        >{!! $svgClose !!}</button>
    </div>

    {{-- System Status (Like the landing page badge) --}}
    <div class="mt-4 flex items-center rounded-xl border border-[rgba(74,222,128,0.15)] bg-[rgba(74,222,128,0.06)] px-3 py-2 text-xs font-semibold text-[#4ade80] transition-all" :class="sidebarCollapsed ? 'justify-center mx-3 px-0 gap-0' : 'gap-2 mx-6'">
        <span class="flex h-2 w-2 shrink-0 animate-pulse rounded-full bg-[#4ade80]"></span>
        <span x-show="!sidebarCollapsed" class="whitespace-nowrap">Sistem Aktif</span>
    </div>

    {{-- Scrollable Nav --}}
    <div id="sidebar-scroll-container" class="flex-1 overflow-y-auto overscroll-contain custom-scrollbar">
        <div class="space-y-6 px-4 pb-4 pt-6">
            @foreach($menuConfig as $group)
                <div>
                    <div class="mb-3 px-2 text-[10px] font-bold uppercase tracking-[0.18em] text-zinc-500 dark:text-[#7A8099] whitespace-nowrap" x-show="!sidebarCollapsed">
                        {{ $group['title'] }}
                    </div>
                    <div class="space-y-1">
                        @foreach($group['items'] as $item)
                            @php
                                $isActive = $current === $item['key'];
                                if (isset($item['url'])) {
                                    $href = $item['url'];
                                } elseif (isset($item['route'])) {
                                    $href = route($item['route']);
                                } else {
                                    if ($role === 'admin') {
                                        $href = $item['key'] === 'dashboard'
                                            ? route('dashboard')
                                            : route('dashboard.page', $item['key']);
                                    } elseif ($role === 'mechanic') {
                                        $href = $item['key'] === 'dashboard'
                                            ? route('dashboard')
                                            : route('dashboard.page', $item['key']);
                                    } else {
                                        $href = $item['key'] === 'dashboard'
                                            ? route('dashboard')
                                            : route('dashboard.page', $item['key']);
                                    }
                                }
                            @endphp
                            <a
                                href="{{ $href }}"
                                title="{{ $item['label'] }}"
                                @if(isset($item['url'])) target="_blank" @else wire:navigate @endif
                                class="sidebar-link relative flex items-center rounded-xl py-2.5 text-[14px] font-semibold transition-all border"
                                :class="[
                                    isRouteActive('{{ $href }}') ? 'bg-[rgba(255,92,26,0.12)] text-[#FF5C1A] border-[rgba(255,92,26,0.25)] sidebar-active-link' : 'text-zinc-600 dark:text-[#7A8099] border-transparent hover:bg-orange-50 dark:hover:bg-[rgba(255,92,26,0.1)] hover:text-orange-600 dark:hover:text-[#F0F2F7]',
                                    sidebarCollapsed ? 'justify-center px-0 mx-2 gap-0' : 'gap-3 px-3'
                                ]"
                            >
                                <div 
                                    x-show="isRouteActive('{{ $href }}')" 
                                    class="absolute left-0 top-1/2 h-[60%] w-[3px] -translate-y-1/2 rounded-r bg-[#FF5C1A]"
                                ></div>
                                <span class="flex w-[18px] shrink-0 items-center justify-center">
                                    {!! iconSymbol($item['icon']) !!}
                                </span>
                                <span x-show="!sidebarCollapsed" class="whitespace-nowrap">{{ $item['label'] }}</span>
                                @if ($item['key'] === 'bookings' && ($role === 'admin' || (auth()->check() && auth()->user()->isAdmin())))
                                    @php
                                        $pendingCount = \App\Models\Booking::where('status', 'pending')->count();
                                    @endphp
                                    @if ($pendingCount > 0)
                                        <span x-show="!sidebarCollapsed" class="ml-auto flex h-5 min-w-[20px] items-center justify-center rounded-full bg-[#FF5C1A] px-1.5 text-[10px] font-bold text-white ring-1 ring-[rgba(255,92,26,0.2)]">
                                            {{ $pendingCount }}
                                        </span>
                                    @endif
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Footer: Theme Toggle --}}
    <div class="border-t border-zinc-200 dark:border-[rgba(255,255,255,0.07)] p-4">
        <button
            type="button"
            @click="toggleTheme()"
            title="Ganti Tema"
            class="w-full flex items-center justify-between rounded-xl border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] bg-zinc-50 dark:bg-[#111520] py-3 text-[13px] font-semibold text-zinc-600 dark:text-[#7A8099] transition-colors hover:border-orange-500 dark:hover:border-[rgba(255,92,26,0.25)] hover:text-orange-600 dark:hover:text-[#FF5C1A]"
            :class="sidebarCollapsed ? 'px-0 mx-2 justify-center' : 'px-4'"
        >
            <div class="flex items-center gap-3" :class="sidebarCollapsed ? 'justify-center w-full' : ''">
                <span class="flex w-[18px] shrink-0 items-center justify-center">
                    <template x-if="isDark">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                    </template>
                    <template x-if="!isDark">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
                    </template>
                </span>
                <span x-show="!sidebarCollapsed" class="whitespace-nowrap" x-text="isDark ? 'Mode Gelap' : 'Mode Terang'"></span>
            </div>
            <div x-show="!sidebarCollapsed" class="relative inline-flex h-5 w-9 items-center rounded-full transition-colors" :class="isDark ? 'bg-[#FF5C1A]' : 'bg-zinc-600'">
                <span class="inline-block h-3.5 w-3.5 transform rounded-full bg-white transition-transform" :class="isDark ? 'translate-x-4.5' : 'translate-x-1'"></span>
            </div>
        </button>
    </div>
</aside>

