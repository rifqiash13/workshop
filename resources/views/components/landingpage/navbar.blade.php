<header class="site-header z-[1000]" :class="{ 'scrolled': scrolled }">
    <nav class="navbar">
        @php
            $workshopName = \App\Models\Setting::get('workshop_name', 'Ari Motor');
            $workshopLogo = \App\Models\Setting::get('workshop_logo');
            $nameParts = explode(' ', $workshopName, 2);
            $firstName = $nameParts[0] ?? '';
            $restName = $nameParts[1] ?? '';
        @endphp
        <a href="{{ route('home') }}" class="nav-logo" style="display: flex; align-items: center; gap: 8px; text-decoration: none;">
            @if($workshopLogo)
                <img src="{{ Storage::url($workshopLogo) }}" alt="{{ $workshopName }}" style="height: 32px; width: auto; object-fit: contain;">
            @endif
            <span>
                <span style="color:var(--primary)">{{ $firstName }}</span>{{ $restName }}
            </span>
        </a>

        <ul class="nav-links">
            <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a></li>
            <li><a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}">Layanan</a></li>
            <li><a href="{{ route('booking.track.search') }}" class="{{ request()->routeIs('booking.track.*') ? 'active' : '' }}">Tracking</a></li>
            <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Kontak</a></li>
            @auth
                {{-- Profile Trigger --}}
                <li class="relative ml-1" x-data="{ open: false }" @click.away="open = false" style="list-style: none;">
                    <button
                        type="button"
                        @click="open = !open"
                        class="flex items-center gap-3 rounded-xl border border-[rgba(255,255,255,0.07)] bg-[#111520] px-3 py-2 hover:border-[rgba(255,92,26,0.25)] transition-colors"
                    >
                        @if(auth()->user()->avatar_url)
                            <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" referrerpolicy="no-referrer" class="h-8 w-8 shrink-0 rounded-lg object-cover shadow-[0_2px_8px_rgba(0,0,0,0.3)] border border-[rgba(255,255,255,0.07)]">
                        @else
                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] text-[13px] font-bold text-white shadow-[0_2px_8px_rgba(255,92,26,0.3)]">
                                {{ auth()->user()?->initials() ?? '?' }}
                            </div>
                        @endif
                        <div class="hidden text-left md:block">
                            <div class="text-[13px] font-bold text-[#F0F2F7] leading-tight">{{ auth()->user()?->name }}</div>
                            <div class="text-[10px] font-bold text-[#FF5C1A] uppercase tracking-[0.1em] leading-tight mt-0.5">{{ str_replace('_', ' ', auth()->user()?->role) }}</div>
                        </div>
                        <svg class="h-4 w-4 text-[#7A8099] hidden md:block transition-transform duration-200" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    {{-- Dropdown Panel --}}
                    <div
                        x-show="open"
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-2"
                        class="absolute right-0 mt-3 w-72 overflow-hidden rounded-2xl border border-[rgba(255,255,255,0.07)] bg-[#0D1018] shadow-[0_20px_60px_rgba(0,0,0,0.4)] z-50"
                        style="display:none; min-width: 288px;"
                    >
                        {{-- Header: Avatar + Name + Email --}}
                        <div class="border-b border-[rgba(255,255,255,0.07)] px-5 py-5 bg-[#111520] flex items-center gap-4">
                            @if(auth()->user()->avatar_url)
                                <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" referrerpolicy="no-referrer" class="h-14 w-14 shrink-0 rounded-2xl object-cover shadow-[0_4px_12px_rgba(0,0,0,0.3)] border-2 border-[rgba(255,255,255,0.1)]">
                            @else
                                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] text-[20px] font-bold text-white shadow-[0_4px_12px_rgba(255,92,26,0.35)]">
                                    {{ auth()->user()?->initials() ?? '?' }}
                                </div>
                            @endif
                            <div class="overflow-hidden flex-1">
                                <div class="text-[15px] font-bold text-[#F0F2F7] truncate leading-tight">{{ auth()->user()->name }}</div>
                                <div class="text-[12px] text-[#7A8099] truncate mt-0.5">{{ auth()->user()->email }}</div>
                                <div class="mt-1.5">
                                    <span class="inline-flex items-center rounded-full bg-[rgba(255,92,26,0.1)] px-2 py-0.5 text-[10px] font-bold text-[#FF5C1A] uppercase tracking-wider border border-[rgba(255,92,26,0.2)]">
                                        {{ str_replace('_', ' ', auth()->user()->role) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Menu Items --}}
                        <div class="p-3 space-y-0.5">
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('dashboard') }}"
                                   class="flex items-center gap-3.5 rounded-xl px-4 py-3 text-[14px] font-semibold text-[#7A8099] hover:bg-[rgba(255,255,255,0.04)] hover:text-[#F0F2F7] transition-colors group">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[rgba(255,255,255,0.05)] text-[#7A8099] group-hover:bg-[rgba(255,92,26,0.1)] group-hover:text-[#FF5C1A] transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                                    </div>
                                    <span>Dashboard Utama</span>
                                </a>
                                <a href="{{ route('admin.settings.index') }}"
                                   class="flex items-center gap-3.5 rounded-xl px-4 py-3 text-[14px] font-semibold text-[#7A8099] hover:bg-[rgba(255,255,255,0.04)] hover:text-[#F0F2F7] transition-colors group">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[rgba(255,255,255,0.05)] text-[#7A8099] group-hover:bg-[rgba(255,92,26,0.1)] group-hover:text-[#FF5C1A] transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                    </div>
                                    <span>Pengaturan Akun</span>
                                </a>
                            @else
                                <a href="{{ route('dashboard') }}"
                                   class="flex items-center gap-3.5 rounded-xl px-4 py-3 text-[14px] font-semibold text-[#7A8099] hover:bg-[rgba(255,255,255,0.04)] hover:text-[#F0F2F7] transition-colors group">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[rgba(255,255,255,0.05)] text-[#7A8099] group-hover:bg-[rgba(255,92,26,0.1)] group-hover:text-[#FF5C1A] transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                                    </div>
                                    <span>Dashboard Saya</span>
                                </a>
                                <a href="{{ route('dashboard.page', 'settings') }}"
                                   class="flex items-center gap-3.5 rounded-xl px-4 py-3 text-[14px] font-semibold text-[#7A8099] hover:bg-[rgba(255,255,255,0.04)] hover:text-[#F0F2F7] transition-colors group">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[rgba(255,255,255,0.05)] text-[#7A8099] group-hover:bg-[rgba(255,92,26,0.1)] group-hover:text-[#FF5C1A] transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                    </div>
                                    <span>Profil Saya</span>
                                </a>
                                <a href="{{ route('user.booking.create') }}"
                                   class="flex items-center gap-3.5 rounded-xl px-4 py-3 text-[14px] font-semibold text-[#7A8099] hover:bg-[rgba(255,255,255,0.04)] hover:text-[#F0F2F7] transition-colors group">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[rgba(255,255,255,0.05)] text-[#7A8099] group-hover:bg-[rgba(255,92,26,0.1)] group-hover:text-[#FF5C1A] transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                    </div>
                                    <span>Booking Service</span>
                                </a>
                                <a href="{{ route('booking.track.search') }}"
                                   class="flex items-center gap-3.5 rounded-xl px-4 py-3 text-[14px] font-semibold text-[#7A8099] hover:bg-[rgba(255,255,255,0.04)] hover:text-[#F0F2F7] transition-colors group">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[rgba(255,255,255,0.05)] text-[#7A8099] group-hover:bg-[rgba(255,92,26,0.1)] group-hover:text-[#FF5C1A] transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                    </div>
                                    <span>Lacak Booking</span>
                                </a>
                            @endif

                            <div class="my-2 border-t border-[rgba(255,255,255,0.06)] mx-1"></div>

                            <form method="POST" action="{{ route('logout') }}" class="m-0">
                                @csrf
                                <button type="submit"
                                    class="flex w-full items-center gap-3.5 rounded-xl px-4 py-3 text-[14px] font-semibold text-red-500 hover:bg-[rgba(239,68,68,0.08)] transition-colors border-none cursor-pointer group">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[rgba(239,68,68,0.08)] text-red-400 group-hover:bg-[rgba(239,68,68,0.15)] transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                                    </div>
                                    <span>Keluar</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </li>
            @else
                <li><a href="{{ route('login') }}" class="nav-outline">Masuk</a></li>
                <li><a href="{{ route('register') }}" class="nav-cta">Daftar</a></li>
            @endauth
        </ul>

        <button class="nav-menu-btn" @click="mobileMenuOpen = !mobileMenuOpen">
            <svg x-show="!mobileMenuOpen" class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
            <svg x-show="mobileMenuOpen" style="display: none;" class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </nav>

    <!-- Mobile Menu Dropdown Panel -->
    <div x-show="mobileMenuOpen"
         x-collapse
         class="lg:hidden absolute left-0 right-0 top-[100%] z-[1010]"
         style="display: none;">
        <div style="
            background: #0D1018;
            border-top: 1px solid rgba(255,255,255,0.06);
            border-bottom: 1px solid rgba(255,255,255,0.06);
            padding: 16px 20px 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.5);
        ">
            <!-- Nav Links -->
            <nav style="display: flex; flex-direction: column; gap: 4px; margin-bottom: 16px;">
                <a href="{{ route('home') }}"
                   @click="mobileMenuOpen = false"
                   style="display: block; padding: 12px 16px; border-radius: 12px; font-size: 15px; font-weight: 600; text-decoration: none; transition: all 0.2s;
                          {{ request()->routeIs('home') ? 'background: rgba(255,92,26,0.12); color: #FF5C1A;' : 'color: #F0F2F7;' }}"
                   onmouseover="if(!this.style.background.includes('FF5C1A')) { this.style.background='rgba(255,255,255,0.05)'; }"
                   onmouseout="if(!this.style.background.includes('FF5C1A')) { this.style.background=''; }">
                    Beranda
                </a>
                <a href="{{ route('services') }}"
                   @click="mobileMenuOpen = false"
                   style="display: block; padding: 12px 16px; border-radius: 12px; font-size: 15px; font-weight: 600; text-decoration: none; transition: all 0.2s;
                          {{ request()->routeIs('services') ? 'background: rgba(255,92,26,0.12); color: #FF5C1A;' : 'color: #F0F2F7;' }}">
                    Layanan
                </a>
                <a href="{{ route('booking.track.search') }}"
                   @click="mobileMenuOpen = false"
                   style="display: block; padding: 12px 16px; border-radius: 12px; font-size: 15px; font-weight: 600; text-decoration: none; transition: all 0.2s;
                          {{ request()->routeIs('booking.track.*') ? 'background: rgba(255,92,26,0.12); color: #FF5C1A;' : 'color: #F0F2F7;' }}">
                    Tracking
                </a>
                <a href="{{ route('contact') }}"
                   @click="mobileMenuOpen = false"
                   style="display: block; padding: 12px 16px; border-radius: 12px; font-size: 15px; font-weight: 600; text-decoration: none; transition: all 0.2s;
                          {{ request()->routeIs('contact') ? 'background: rgba(255,92,26,0.12); color: #FF5C1A;' : 'color: #F0F2F7;' }}">
                    Kontak
                </a>
            </nav>

            <!-- Divider -->
            <div style="height: 1px; background: rgba(255,255,255,0.07); margin-bottom: 16px;"></div>

            <!-- Auth Actions -->
            <div style="display: flex; flex-direction: column; gap: 10px;">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('dashboard') }}"
                           style="display: block; width: 100%; padding: 13px 16px; border-radius: 12px; background: #FF5C1A; color: white; font-size: 15px; font-weight: 700; text-decoration: none; text-align: center; box-shadow: 0 6px 20px rgba(255,92,26,0.3);">
                            Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}"
                           style="display: block; width: 100%; padding: 13px 16px; border-radius: 12px; background: #FF5C1A; color: white; font-size: 15px; font-weight: 700; text-decoration: none; text-align: center; box-shadow: 0 6px 20px rgba(255,92,26,0.3);">
                            Dashboard Saya
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                        @csrf
                        <button type="submit" style="width: 100%; padding: 13px 16px; border-radius: 12px; background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.2); color: #f87171; font-size: 15px; font-weight: 700; cursor: pointer; transition: all 0.2s;">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       style="display: block; width: 100%; padding: 13px 16px; border-radius: 12px; background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1); color: #F0F2F7; font-size: 15px; font-weight: 600; text-decoration: none; text-align: center;">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       style="display: block; width: 100%; padding: 13px 16px; border-radius: 12px; background: #FF5C1A; color: white; font-size: 15px; font-weight: 700; text-decoration: none; text-align: center; box-shadow: 0 6px 20px rgba(255,92,26,0.3);">
                        Daftar Sekarang
                    </a>
                @endauth
            </div>
        </div>
    </div>
</header>
