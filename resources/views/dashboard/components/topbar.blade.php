@php
    $isAdmin = auth()->check() && auth()->user()->role === 'admin';
    
    if ($isAdmin) {
        $newBookings = \App\Models\Booking::where('status', 'pending')->latest()->take(5)->get();
        $newMessages = \App\Models\ContactMessage::where('status', 'unread')->latest()->take(5)->get();
        $totalNotifCount = $newBookings->count() + $newMessages->count();
    } else {
        // Regular user: unread messages from admin on their bookings
        $newMessages = \App\Models\BookingMessage::where('sender_type', 'admin')
            ->whereNull('read_at')
            ->whereHas('booking', function($q) {
                $q->where('user_id', auth()->id());
            })->with('booking')->latest()->take(5)->get();
            
        // Status changes on their bookings in the last 3 days
        $statusChanges = \App\Models\Booking::where('user_id', auth()->id())
            ->where('status', '!=', 'pending')
            ->where('updated_at', '>=', now()->subDays(3))
            ->latest()->take(5)->get();
            
        $newBookings = collect();
        $totalNotifCount = $newMessages->count() + $statusChanges->count();
    }
@endphp
<header class="sticky top-0 z-20 border-b border-[rgba(255,255,255,0.07)] bg-[#0D1018]/90 backdrop-blur-xl">
    <div class="flex h-20 items-center justify-between gap-4 px-6 lg:px-8">

        {{-- Left: mobile menu toggle + search --}}
        <div class="flex flex-1 items-center gap-4">
            {{-- Hamburger (mobile) --}}
            <button
                type="button"
                class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-[rgba(255,255,255,0.07)] bg-[#111520] text-[#7A8099] hover:border-[rgba(255,92,26,0.25)] hover:text-[#FF5C1A] lg:hidden transition-colors"
                @click="mobileOpen = !mobileOpen"
            >
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="6"  x2="21" y2="6"/>
                    <line x1="3" y1="12" x2="21" y2="12"/>
                    <line x1="3" y1="18" x2="21" y2="18"/>
                </svg>
            </button>

            {{-- Search --}}
            <div class="relative hidden max-w-sm flex-1 sm:block">
                <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-[#7A8099]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                </span>
                <input
                    type="text"
                    placeholder="Cari..."
                    class="h-10 w-full rounded-xl border border-[rgba(255,255,255,0.07)] bg-[#111520] pl-10 pr-4 text-[14px] text-[#F0F2F7] placeholder:text-[#4A5068] focus:border-[#FF5C1A] focus:outline-none focus:ring-1 focus:ring-[#FF5C1A] transition-all"
                >
            </div>
        </div>

        {{-- Right: notification + profile --}}
        <div class="flex items-center gap-3">

            {{-- Notification Bell --}}
            <div class="relative" x-data="{ notifOpen: false }" @click.outside="notifOpen = false">
                <button
                    type="button"
                    @click="notifOpen = !notifOpen"
                    class="relative inline-flex h-10 w-10 items-center justify-center rounded-xl border border-[rgba(255,255,255,0.07)] bg-[#111520] text-[#7A8099] hover:border-[rgba(255,92,26,0.25)] hover:text-[#FF5C1A] transition-colors"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                    @if($totalNotifCount > 0)
                        <span class="absolute right-[9px] top-[9px] flex h-2 w-2 rounded-full bg-[#FF5C1A] ring-2 ring-[#0D1018]"></span>
                    @endif
                </button>

                 {{-- Notification Dropdown --}}
                 <div
                     x-show="notifOpen"
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 translate-y-2"
                     class="fixed left-4 right-4 sm:absolute sm:left-auto sm:right-0 mt-3 sm:w-80 z-50 overflow-hidden rounded-2xl border border-[rgba(255,255,255,0.07)] bg-[#0D1018] shadow-[0_20px_40px_rgba(0,0,0,0.5)]"
                     style="display:none;"
                 >
                     <div class="border-b border-[rgba(255,255,255,0.07)] px-5 py-4 bg-[#111520] flex items-center justify-between">
                         <div class="text-[14px] font-bold text-[#F0F2F7]">Notifikasi</div>
                         <div class="text-[11px] font-bold text-[#FF5C1A] bg-[rgba(255,92,26,0.12)] px-2 py-0.5 rounded-full">{{ $totalNotifCount }} Baru</div>
                     </div>
 
                     <div class="max-h-80 overflow-y-auto custom-scrollbar">
                         @if($totalNotifCount == 0)
                             <div class="px-5 py-6 text-center text-[13px] text-[#7A8099]">
                                 Tidak ada notifikasi baru.
                             </div>
                         @else
                             @if($isAdmin)
                                 @foreach($newBookings as $booking)
                                     <a href="{{ route('admin.bookings.show', $booking->id) }}" class="block border-b border-[rgba(255,255,255,0.03)] p-4 hover:bg-[rgba(255,255,255,0.02)] transition-colors">
                                         <div class="flex items-start gap-3">
                                             <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[rgba(255,92,26,0.1)] text-[#FF5C1A]">
                                                 <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                                             </div>
                                             <div>
                                                 <div class="text-[13px] font-semibold text-[#F0F2F7] leading-tight">Booking Baru Masuk</div>
                                                 <div class="text-[12px] text-[#7A8099] mt-0.5">{{ $booking->vehicle_brand }} ({{ $booking->license_plate }})</div>
                                                 <div class="text-[11px] font-semibold text-[#FF5C1A] mt-1">{{ $booking->created_at->diffForHumans() }}</div>
                                             </div>
                                         </div>
                                     </a>
                                 @endforeach
 
                                 @foreach($newMessages as $msg)
                                     <a href="{{ route('admin.messages', ['contact' => $msg->id]) }}" class="block border-b border-[rgba(255,255,255,0.03)] p-4 hover:bg-[rgba(255,255,255,0.02)] transition-colors">
                                         <div class="flex items-start gap-3">
                                             <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[rgba(74,222,128,0.1)] text-[#4ade80]">
                                                 <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                             </div>
                                             <div>
                                                 <div class="text-[13px] font-semibold text-[#F0F2F7] leading-tight">Pesan Baru Masuk</div>
                                                 <div class="text-[12px] text-[#7A8099] mt-0.5">Dari: {{ $msg->name }}</div>
                                                 <div class="text-[11px] font-semibold text-[#4ade80] mt-1">{{ $msg->created_at->diffForHumans() }}</div>
                                             </div>
                                         </div>
                                     </a>
                                 @endforeach
                             @else
                                 {{-- User Notifications --}}
                                 @foreach($newMessages as $msg)
                                     <a href="{{ route('user.booking.track', $msg->booking->booking_code) }}" class="block border-b border-[rgba(255,255,255,0.03)] p-4 hover:bg-[rgba(255,255,255,0.02)] transition-colors">
                                         <div class="flex items-start gap-3">
                                             <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[rgba(74,222,128,0.1)] text-[#4ade80]">
                                                 <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                             </div>
                                             <div>
                                                 <div class="text-[13px] font-semibold text-[#F0F2F7] leading-tight">Pesan Baru dari Bengkel</div>
                                                 <div class="text-[12px] text-[#7A8099] mt-0.5">{{ \Illuminate\Support\Str::limit($msg->message, 50) }}</div>
                                                 <div class="text-[11px] font-semibold text-[#4ade80] mt-1">{{ $msg->created_at->diffForHumans() }}</div>
                                             </div>
                                         </div>
                                     </a>
                                 @endforeach
 
                                 @foreach($statusChanges as $booking)
                                     @php
                                         $statusConfig = [
                                             'confirmed'        => ['text' => 'Dikonfirmasi', 'color' => 'text-[#4ade80]'],
                                             'pickup_on_the_way'=> ['text' => 'Penjemputan Motor', 'color' => 'text-[#FF9F1C]'],
                                             'vehicle_picked_up'=> ['text' => 'Motor Telah Dijemput', 'color' => 'text-[#FF9F1C]'],
                                             'checking'         => ['text' => 'Pengecekan Kendaraan', 'color' => 'text-[#3A86FF]'],
                                             'in_progress'      => ['text' => 'Pekerjaan Dimulai', 'color' => 'text-[#FF9F1C]'],
                                             'waiting_sparepart'=> ['text' => 'Menunggu Sparepart', 'color' => 'text-[#e63946]'],
                                             'almost_done'      => ['text' => 'Hampir Selesai', 'color' => 'text-[#4ade80]'],
                                             'completed'        => ['text' => 'Selesai & Siap Diambil', 'color' => 'text-[#4ade80]'],
                                             'delivery_on_the_way' => ['text' => 'Motor Sedang Diantar', 'color' => 'text-[#3A86FF]'],
                                             'delivered'        => ['text' => 'Motor Selesai Diantar', 'color' => 'text-[#4ade80]'],
                                             'cancelled'        => ['text' => 'Booking Dibatalkan', 'color' => 'text-[#e63946]'],
                                         ];
                                         $st = $statusConfig[$booking->status] ?? ['text' => 'Status Diperbarui', 'color' => 'text-[#FF9F1C]'];
                                     @endphp
                                     <a href="{{ route('user.booking.track', $booking->booking_code) }}" class="block border-b border-[rgba(255,255,255,0.03)] p-4 hover:bg-[rgba(255,255,255,0.02)] transition-colors">
                                         <div class="flex items-start gap-3">
                                             <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[rgba(255,92,26,0.1)] text-[#FF5C1A]">
                                                 <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                             </div>
                                             <div>
                                                 <div class="text-[13px] font-semibold text-[#F0F2F7] leading-tight">Status Booking Diperbarui</div>
                                                 <div class="text-[12px] text-[#7A8099] mt-0.5">Motor: {{ $booking->vehicle_brand }} ({{ $booking->license_plate }})</div>
                                                 <div class="text-[12px] font-semibold {{ $st['color'] }} mt-0.5">Sekarang: {{ $st['text'] }}</div>
                                                 <div class="text-[11px] font-semibold text-[#FF5C1A] mt-1">{{ $booking->updated_at->diffForHumans() }}</div>
                                             </div>
                                         </div>
                                     </a>
                                 @endforeach
                             @endif
                         @endif
                     </div>
                 </div>
            </div>

            {{-- Profile Dropdown --}}
            <div class="relative" x-data="{ profileOpen: false }" @click.outside="profileOpen = false">
                <button
                    type="button"
                    @click="profileOpen = !profileOpen"
                    class="flex items-center gap-3 rounded-xl border border-[rgba(255,255,255,0.07)] bg-[#111520] px-3 py-2 hover:border-[rgba(255,92,26,0.25)] transition-colors"
                >
                    @if(auth()->user()->avatar)
                        @php
                            $topbarAvatarUrl = Str::startsWith(auth()->user()->avatar, ['http://', 'https://']) 
                                ? auth()->user()->avatar 
                                : Storage::url(auth()->user()->avatar);
                        @endphp
                        <img src="{{ $topbarAvatarUrl }}" alt="{{ auth()->user()->name }}" class="h-8 w-8 shrink-0 rounded-lg object-cover shadow-[0_2px_8px_rgba(0,0,0,0.3)] border border-[rgba(255,255,255,0.07)]">
                    @else
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] text-[13px] font-bold text-white shadow-[0_2px_8px_rgba(255,92,26,0.3)]">
                            {{ auth()->user()?->initials() ?? '?' }}
                        </div>
                    @endif
                    <div class="hidden text-left md:block">
                        <div class="text-[13px] font-bold text-[#F0F2F7] leading-tight">{{ auth()->user()?->name }}</div>
                        <div class="text-[10px] font-bold text-[#FF5C1A] uppercase tracking-[0.1em] leading-tight mt-0.5">{{ auth()->user()?->role }}</div>
                    </div>
                    <svg class="h-4 w-4 text-[#7A8099] hidden md:block transition-transform duration-200" :class="{'rotate-180': profileOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                {{-- Dropdown --}}
                <div
                    x-show="profileOpen"
                    x-transition:enter="transition ease-out duration-150"
                    x-transition:enter-start="opacity-0 translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-100"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 translate-y-2"
                    class="absolute right-0 mt-3 w-64 overflow-hidden rounded-2xl border border-[rgba(255,255,255,0.07)] bg-[#0D1018] shadow-[0_20px_40px_rgba(0,0,0,0.5)]"
                    style="display:none;"
                >
                    <div class="border-b border-[rgba(255,255,255,0.07)] px-5 py-4 bg-[#111520] flex items-center gap-4">
                        @if(auth()->user()->avatar)
                            @php
                                $dropdownAvatarUrl = Str::startsWith(auth()->user()->avatar, ['http://', 'https://']) 
                                    ? auth()->user()->avatar 
                                    : Storage::url(auth()->user()->avatar);
                            @endphp
                            <img src="{{ $dropdownAvatarUrl }}" alt="{{ auth()->user()->name }}" class="h-10 w-10 shrink-0 rounded-xl object-cover shadow-[0_2px_8px_rgba(0,0,0,0.3)] border border-[rgba(255,255,255,0.07)]">
                        @else
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] text-[15px] font-bold text-white shadow-[0_2px_8px_rgba(255,92,26,0.3)]">
                                {{ auth()->user()?->initials() ?? '?' }}
                            </div>
                        @endif
                        <div class="overflow-hidden">
                            <div class="text-[14px] font-bold text-[#F0F2F7] truncate">{{ auth()->user()->name }}</div>
                            <div class="text-[12px] text-[#7A8099] truncate">{{ auth()->user()->email }}</div>
                        </div>
                    </div>

                    <div class="p-2">
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.settings.index') }}"
                               class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-[13px] font-semibold text-[#7A8099] hover:bg-[rgba(255,255,255,0.03)] hover:text-[#F0F2F7] transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                <span>Pengaturan Akun</span>
                            </a>
                            <a href="{{ route('admin.workshop.index') }}"
                               class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-[13px] font-semibold text-[#7A8099] hover:bg-[rgba(255,255,255,0.03)] hover:text-[#F0F2F7] transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/><path d="M10 6h4"/><path d="M10 10h4"/><path d="M10 14h4"/><path d="M10 18h4"/></svg>
                                <span>Profil Bengkel</span>
                            </a>
                        @else
                            <a href="{{ route('user.page', 'settings') }}"
                               class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-[13px] font-semibold text-[#7A8099] hover:bg-[rgba(255,255,255,0.03)] hover:text-[#F0F2F7] transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                <span>Pengaturan Akun</span>
                            </a>
                        @endif

                        <div class="my-1.5 border-t border-[rgba(255,255,255,0.05)]"></div>

                        {{-- Back to home --}}

                        <div class="my-1.5 border-t border-[rgba(255,255,255,0.05)]"></div>

                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit"
                                class="flex w-full items-center gap-3 rounded-xl px-4 py-2.5 text-[13px] font-semibold text-[#f87171] hover:bg-[rgba(239,68,68,0.08)] transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</header>
