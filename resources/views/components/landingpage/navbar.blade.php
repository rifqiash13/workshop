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
                        @click="open = !open"
                        class="flex items-center gap-2.5 rounded-xl px-2.5 py-1.5 transition-all duration-200 focus:outline-none cursor-pointer border-none"
                        style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.08); display: flex; align-items: center; gap: 10px; border-radius: 12px; padding: 6px 10px; cursor: pointer; outline: none;"
                        :style="open ? 'background: rgba(249,115,22,0.12); border-color: rgba(249,115,22,0.3);' : ''"
                    >
                        {{-- Avatar --}}
                        @if(auth()->user()->avatar_url)
                            <div class="relative flex" style="width: 32px; height: 32px; flex-shrink: 0; position: relative;">
                                <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" referrerpolicy="no-referrer" class="shadow-sm border border-[rgba(255,255,255,0.07)]" style="width: 32px; height: 32px; min-width: 32px; min-height: 32px; flex-shrink: 0; object-fit: cover; border-radius: 8px; display: block;">
                                <span class="absolute -bottom-0.5 -right-0.5 flex h-2.5 w-2.5 rounded-full bg-emerald-400 ring-2" style="ring-color: #0a0c10; width: 10px; height: 10px; border-radius: 50%; background-color: #10b981; position: absolute; bottom: -2px; right: -2px; border: 2px solid #0a0c10;"></span>
                            </div>
                        @else
                            <div class="relative flex" style="width: 32px; height: 32px; flex-shrink: 0; position: relative;">
                                <div class="flex items-center justify-center font-semibold text-sm text-white shadow-sm"
                                     style="background: linear-gradient(135deg, #f97316, #ea580c); width: 32px; height: 32px; min-width: 32px; min-height: 32px; flex-shrink: 0; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                    {{ auth()->user()->initials() ?? '?' }}
                                </div>
                                <span class="absolute -bottom-0.5 -right-0.5 flex h-2.5 w-2.5 rounded-full bg-emerald-400 ring-2" style="ring-color: #0a0c10; width: 10px; height: 10px; border-radius: 50%; background-color: #10b981; position: absolute; bottom: -2px; right: -2px; border: 2px solid #0a0c10;"></span>
                            </div>
                        @endif
                        {{-- Name + role --}}
                        <div class="hidden sm:block text-left" style="text-align: left; line-height: 1.25; display: flex; flex-direction: column;">
                            <div class="text-sm font-medium text-white truncate" style="font-size: 14px; font-weight: 500; color: #ffffff; max-width: 100px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ auth()->user()->name }}</div>
                            <div class="text-[10px] font-medium" style="font-size: 10px; font-weight: 500; color: rgba(249,115,22,0.85);">
                                {{ auth()->user()->isAdmin() ? 'Administrator' : 'Member' }}
                            </div>
                        </div>
                        {{-- Chevron --}}
                        <svg class="hidden sm:block h-3.5 w-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : 'rotate-0'"
                             style="color: #64748b; width: 14px; height: 14px; transition: transform 0.2s;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    {{-- Dropdown Panel --}}
                    <div
                        x-show="open"
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                        x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                        class="absolute right-0 z-50 mt-3 w-72 origin-top-right overflow-hidden rounded-2xl border border-[rgba(255,255,255,0.07)] bg-[#0D1018] shadow-[0_20px_40px_rgba(0,0,0,0.5)]"
                        style="display: none; position: absolute; right: 0; z-index: 50; margin-top: 12px; width: 288px; border-radius: 16px; border: 1px solid rgba(255,255,255,0.07); background-color: #0D1018; box-shadow: 0 20px 40px rgba(0,0,0,0.5); overflow: hidden;"
                    >
                        {{-- User identity header --}}
                        <div class="border-b border-[rgba(255,255,255,0.07)] px-5 py-5 bg-[#111520] flex items-center gap-4" style="border-bottom: 1px solid rgba(255,255,255,0.07); padding: 20px; background-color: #111520; display: flex; align-items: center; gap: 16px;">
                            @if(auth()->user()->avatar_url)
                                <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" referrerpolicy="no-referrer" class="shrink-0 shadow-[0_2px_8px_rgba(0,0,0,0.3)] border border-[rgba(255,255,255,0.07)]" style="width: 48px; height: 48px; min-width: 48px; min-height: 48px; flex-shrink: 0; object-fit: cover; border-radius: 12px; display: block;">
                            @else
                                <div class="flex shrink-0 items-center justify-center text-[16px] font-bold text-white shadow-[0_2px_8px_rgba(255,92,26,0.3)]" style="background: linear-gradient(to bottom right, #FF5C1A, #FF7A3D); width: 48px; height: 48px; min-width: 48px; min-height: 48px; flex-shrink: 0; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                    {{ auth()->user()->initials() ?? '?' }}
                                </div>
                            @endif
                            <div class="overflow-hidden" style="overflow: hidden; display: flex; flex-direction: column;">
                                <div class="truncate text-[15px] font-bold text-[#F0F2F7] leading-tight" style="font-size: 15px; font-weight: 700; color: #F0F2F7; line-height: 1.25; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ auth()->user()->name }}</div>
                                <div class="truncate text-[13px] text-[#7A8099] mt-1" style="font-size: 13px; color: #7A8099; margin-top: 4px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ auth()->user()->email }}</div>
                            </div>
                        </div>

                        {{-- Menu items --}}
                        <div class="p-2.5">
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}"
                                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-semibold text-[#7A8099] hover:bg-[rgba(255,255,255,0.03)] hover:text-[#F0F2F7] transition-colors no-underline">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                                    <span>Dashboard Utama</span>
                                </a>
                                <a href="{{ route('admin.settings.index') }}"
                                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-semibold text-[#7A8099] hover:bg-[rgba(255,255,255,0.03)] hover:text-[#F0F2F7] transition-colors no-underline">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                    <span>Profil Saya</span>
                                </a>
                            @else
                                <a href="{{ route('user.dashboard') }}"
                                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-semibold text-[#7A8099] hover:bg-[rgba(255,255,255,0.03)] hover:text-[#F0F2F7] transition-colors no-underline">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                                    <span>Dashboard Saya</span>
                                </a>
                                <a href="{{ route('user.page', 'settings') }}"
                                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-semibold text-[#7A8099] hover:bg-[rgba(255,255,255,0.03)] hover:text-[#F0F2F7] transition-colors no-underline">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                    <span>Profil Saya</span>
                                </a>
                                <a href="{{ route('user.booking.create') }}"
                                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-semibold text-[#7A8099] hover:bg-[rgba(255,255,255,0.03)] hover:text-[#F0F2F7] transition-colors no-underline">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                    <span>Booking Service</span>
                                </a>
                                <a href="{{ route('booking.track.search') }}"
                                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-semibold text-[#7A8099] hover:bg-[rgba(255,255,255,0.03)] hover:text-[#F0F2F7] transition-colors no-underline">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                    <span>Lacak Booking</span>
                                </a>
                            @endif

                            <div class="my-2 border-t border-[rgba(255,255,255,0.05)] mx-2"></div>

                            {{-- Logout --}}
                            <form method="POST" action="{{ route('logout') }}" class="m-0">
                                @csrf
                                <button type="submit"
                                    class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-[14px] font-semibold text-[#f87171] hover:bg-[rgba(239,68,68,0.08)] transition-colors border-none cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                                    <span>Logout</span>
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
                        <a href="{{ route('admin.dashboard') }}"
                           style="display: block; width: 100%; padding: 13px 16px; border-radius: 12px; background: #FF5C1A; color: white; font-size: 15px; font-weight: 700; text-decoration: none; text-align: center; box-shadow: 0 6px 20px rgba(255,92,26,0.3);">
                            Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('user.dashboard') }}"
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
