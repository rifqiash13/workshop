<!-- Topbar -->
<header class="sticky top-0 z-20 border-b border-zinc-200/80 bg-white/90 backdrop-blur-xl dark:border-zinc-800 dark:bg-zinc-950/90">
    <div class="flex h-[84px] items-center justify-between gap-4 px-5 md:px-6 lg:px-8">
        <!-- Left Side: Mobile Menu & Search -->
        <div class="flex flex-1 items-center gap-4">
            <button
                type="button"
                class="inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-zinc-200 bg-white text-zinc-700 shadow-sm lg:hidden dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-200"
                @click="mobileOpen = !mobileOpen"
            >
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
            
            <form action="{{ url()->current() }}" method="GET" class="relative max-w-md flex-1 m-0">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-zinc-400">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </div>
                <input 
                    type="search" 
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari di halaman ini..." 
                    class="h-12 w-full rounded-2xl border border-zinc-200 bg-white pl-11 pr-4 text-sm text-zinc-700 placeholder:text-zinc-400 focus:border-orange-500 focus:outline-none focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-200 dark:placeholder:text-zinc-500"
                >
            </form>
        </div>

        <!-- Right Side: Notif & Profile -->
        <div class="flex items-center gap-3">
            <button
                type="button"
                class="relative inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-zinc-200 bg-white text-zinc-700 shadow-sm hover:bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-200 dark:hover:bg-zinc-800"
            >
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                <span class="absolute right-3 top-3 flex h-2 w-2 rounded-full bg-orange-500 ring-2 ring-white dark:ring-zinc-900"></span>
            </button>

            <!-- Profile Menu -->
            <div class="relative" @click.outside="profileOpen = false">
                <button
                    type="button"
                    @click="profileOpen = !profileOpen"
                    class="flex items-center gap-3 rounded-2xl border border-zinc-200 bg-white px-3 py-2 shadow-sm hover:bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-900 dark:hover:bg-zinc-800"
                >
                    @if(auth()->user()?->avatar_url)
                        <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" referrerpolicy="no-referrer" class="h-10 w-10 shrink-0 rounded-2xl object-cover shadow-sm border border-zinc-200 dark:border-zinc-800">
                    @else
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-zinc-800 text-sm font-bold text-white dark:bg-[#0d1117]">{{ auth()->user()?->initials() ?? '??' }}</div>
                    @endif
                    <div class="hidden text-left md:block">
                        <div class="text-sm font-bold text-zinc-900 dark:text-white leading-tight">{{ auth()->user()?->name ?? 'Guest' }}</div>
                        <div class="text-[10px] font-semibold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mt-0.5">{{ str_replace('_', ' ', auth()->user()?->role ?? 'User') }}</div>
                    </div>
                    <svg class="ml-1 h-3.5 w-3.5 text-zinc-400 transition-transform duration-200" :class="{'rotate-180': profileOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>

                <!-- Dropdown -->
                <div
                    x-show="profileOpen"
                    x-transition:enter="transition ease-out duration-150"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-100"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    class="absolute right-0 mt-3 w-64 overflow-hidden rounded-3xl border border-zinc-200 bg-white p-2 shadow-2xl dark:border-zinc-800 dark:bg-zinc-900"
                    style="display: none;"
                >
                    <div class="border-b border-zinc-200 px-3 py-3 dark:border-zinc-800">
                        <div class="text-sm font-bold text-zinc-900 dark:text-white">{{ auth()->user()->name }}</div>
                        <div class="text-[10px] font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-widest mt-0.5">{{ str_replace('_', ' ', auth()->user()->role) }}</div>
                    </div>

                    <div class="py-2">
                        @foreach([
                            ['Profil Saya', 'profile', false],
                            ['Keamanan Akun', 'security', false],
                            ['Pusat Bantuan', 'help', false],
                        ] as [$label, $key, $danger])
                            <a
                                href="{{ route('dashboard.page', $key) }}"
                                class="flex w-full items-center gap-3 rounded-2xl px-3 py-3 text-left text-sm font-semibold transition text-zinc-700 hover:bg-zinc-100 dark:text-zinc-200 dark:hover:bg-zinc-800"
                            >
                                <span>{{ $label }}</span>
                            </a>
                        @endforeach

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="flex w-full items-center gap-3 rounded-2xl px-3 py-3 text-left text-sm font-semibold transition text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-500/10"
                            >
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
