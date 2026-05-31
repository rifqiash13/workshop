@php
    $isAdmin = auth()->check() && auth()->user()->isAdmin();
    
    if ($isAdmin) {
        $adminReadBookings = session('admin_read_bookings', []);
        $newBookings = \App\Models\Booking::where('status', 'pending')
            ->whereNotIn('id', $adminReadBookings)
            ->latest()->take(5)->get();
            
        $newMessages = \App\Models\ContactMessage::where('status', 'unread')
            ->latest()->take(5)->get();

        $newBookingChats = \App\Models\BookingMessage::where('sender_type', 'user')
            ->whereNull('read_at')
            ->with(['booking', 'sender'])
            ->latest()->take(5)->get();

        $adminReadUsers = session('admin_read_users', []);
        $newUsers = \App\Models\User::where('role', 'user')
            ->whereNotIn('id', $adminReadUsers)
            ->where('created_at', '>=', now()->subDays(3))
            ->latest()->take(5)->get();
            
        $totalNotifCount = $newBookings->count() + $newMessages->count() + $newBookingChats->count() + $newUsers->count();
    } else {
        // Regular user: unread messages from admin on their bookings
        $newMessages = \App\Models\BookingMessage::where('sender_type', 'admin')
            ->whereNull('read_at')
            ->whereHas('booking', function($q) {
                $q->where('user_id', auth()->id());
            })->with('booking')->latest()->take(5)->get();
            
        // Status changes on their bookings in the last 3 days (exclude session read status changes)
        $userReadBookings = session('user_read_bookings', []);
        $statusChanges = \App\Models\Booking::where('user_id', auth()->id())
            ->where('status', '!=', 'pending')
            ->whereNotIn('id', $userReadBookings)
            ->where('updated_at', '>=', now()->subDays(3))
            ->latest()->take(5)->get();
            
        $newBookings = collect();
        $totalNotifCount = $newMessages->count() + $statusChanges->count();
    }
@endphp
<header class="sticky top-0 z-20 border-b border-zinc-200 dark:border-[rgba(255,255,255,0.07)] bg-white dark:bg-[#0D1018]/90 backdrop-blur-xl">
    <div class="flex h-20 items-center justify-between gap-4 px-6 lg:px-8">

        {{-- Left: mobile menu toggle + search --}}
        <div class="flex flex-1 items-center gap-4">
            {{-- Hamburger (mobile) --}}
            <button
                type="button"
                class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] bg-zinc-50 dark:bg-[#111520] text-zinc-500 dark:text-[#7A8099] hover:border-[rgba(255,92,26,0.25)] hover:text-[#FF5C1A] lg:hidden transition-colors"
                @click="mobileOpen = !mobileOpen"
            >
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="6"  x2="21" y2="6"/>
                    <line x1="3" y1="12" x2="21" y2="12"/>
                    <line x1="3" y1="18" x2="21" y2="18"/>
                </svg>
            </button>
            
            {{-- Sidebar Toggle (desktop) --}}
            <button
                type="button"
                class="hidden lg:inline-flex h-10 w-10 items-center justify-center rounded-xl border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] bg-zinc-50 dark:bg-[#111520] text-zinc-500 dark:text-[#7A8099] hover:border-[rgba(255,92,26,0.25)] hover:text-[#FF5C1A] transition-colors"
                @click="sidebarCollapsed = !sidebarCollapsed"
            >
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="6"  x2="21" y2="6"/>
                    <line x1="3" y1="12" x2="21" y2="12"/>
                    <line x1="3" y1="18" x2="21" y2="18"/>
                </svg>
            </button>

            {{-- Global Search --}}
            <div x-data="globalSearch()" class="relative hidden max-w-sm flex-1 sm:block" @click.outside="isOpen = false">
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-zinc-500 dark:text-[#7A8099]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                    </span>
                    <input
                        type="text"
                        x-model="query"
                        @input.debounce.300ms="performSearch"
                        @focus="if(query.length > 0) isOpen = true"
                        placeholder="Cari sparepart, layanan, pengguna..."
                        autocomplete="off"
                        class="h-10 w-full rounded-xl border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] bg-zinc-50 dark:bg-[#111520] pl-10 pr-10 text-[14px] text-zinc-900 dark:text-[#F0F2F7] placeholder:text-zinc-400 dark:text-[#4A5068] focus:border-[#FF5C1A] focus:outline-none focus:ring-1 focus:ring-[#FF5C1A] transition-all"
                    >
                    <div x-show="isLoading" class="absolute inset-y-0 right-3 flex items-center pointer-events-none">
                        <svg class="animate-spin h-4 w-4 text-[#FF5C1A]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    </div>
                </div>

                {{-- Dropdown Results --}}
                <div x-show="isOpen" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 translate-y-2"
                     class="absolute top-full left-0 right-0 mt-2 max-h-[70vh] overflow-y-auto rounded-2xl border border-zinc-200 bg-white shadow-[0_20px_40px_rgba(0,0,0,0.5)] dark:border-[rgba(255,255,255,0.07)] dark:bg-[#0D1018] z-50 custom-scrollbar"
                     style="display: none;">
                    
                    <template x-if="results.length > 0">
                        <div class="py-2">
                            <template x-for="(group, index) in results" :key="index">
                                <div class="px-2 mb-2">
                                    <div class="px-3 py-1.5 text-[11px] font-bold uppercase tracking-widest text-[#FF5C1A] bg-[rgba(255,92,26,0.08)] rounded-md inline-block mb-1 mx-3" x-text="group.group"></div>
                                    <template x-for="(item, i) in group.items" :key="i">
                                        <a :href="item.url" class="block rounded-xl px-3 py-2.5 mx-1 hover:bg-zinc-100 dark:hover:bg-[rgba(255,255,255,0.03)] transition-colors">
                                            <div class="text-[13px] font-bold text-zinc-900 dark:text-[#F0F2F7]" x-text="item.title"></div>
                                            <div x-show="item.subtitle" class="text-[11.5px] text-zinc-500 dark:text-[#7A8099] mt-0.5 truncate" x-text="item.subtitle"></div>
                                        </a>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </template>
                    
                    <template x-if="!isLoading && query.length > 0 && results.length === 0">
                        <div class="px-4 py-8 text-center">
                            <div class="text-[14px] font-bold text-zinc-900 dark:text-[#F0F2F7]">Tidak ada hasil ditemukan</div>
                            <div class="text-[13px] text-zinc-500 dark:text-[#7A8099] mt-1">Coba gunakan kata kunci lain.</div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        {{-- Right: notification + profile --}}
        <div class="flex items-center gap-3">

            {{-- Notification Bell --}}
            <div class="relative" x-data="{ notifOpen: false }" @click.outside="notifOpen = false">
                <button
                    type="button"
                    @click="notifOpen = !notifOpen"
                    class="relative inline-flex h-10 w-10 items-center justify-center rounded-xl border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] bg-zinc-50 dark:bg-[#111520] text-zinc-500 dark:text-[#7A8099] hover:border-[rgba(255,92,26,0.25)] hover:text-[#FF5C1A] transition-colors"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                    @if($totalNotifCount > 0)
                        <span id="notif-bell-dot" class="absolute right-[9px] top-[9px] flex h-2 w-2 rounded-full bg-[#FF5C1A] ring-2 ring-[#0D1018]"></span>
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
                     class="fixed left-4 right-4 sm:absolute sm:left-auto sm:right-0 mt-3 sm:w-80 z-50 overflow-hidden rounded-2xl border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] bg-white dark:bg-[#0D1018] shadow-[0_20px_40px_rgba(0,0,0,0.5)]"
                     style="display:none;"
                 >
                     <div class="border-b border-zinc-200 dark:border-[rgba(255,255,255,0.07)] px-5 py-4 bg-zinc-50 dark:bg-[#111520] flex items-center justify-between">
                         <div class="flex items-center gap-2">
                             <span class="text-[14px] font-bold text-zinc-900 dark:text-[#F0F2F7]">Notifikasi</span>
                             <span id="notif-header-count" class="text-[11px] font-bold text-[#FF5C1A] bg-[rgba(255,92,26,0.12)] px-2 py-0.5 rounded-full" style="{{ $totalNotifCount == 0 ? 'display: none;' : '' }}">{{ $totalNotifCount }} Baru</span>
                         </div>
                         <button
                             id="notif-mark-all-btn"
                             type="button"
                             @click.stop.prevent="markAllAsRead($event, '{{ $isAdmin ? route('admin.notifications.mark_all_read') : route('user.notifications.mark_all_read') }}')"
                             class="text-[11px] font-bold text-[#FF5C1A] hover:text-[#FF7A3D] transition-colors flex items-center gap-1 focus:outline-none bg-[rgba(255,92,26,0.08)] px-2.5 py-1 rounded-lg border border-[rgba(255,92,26,0.2)]"
                             style="{{ $totalNotifCount == 0 ? 'display: none;' : '' }}"
                         >
                             <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="inline">
                                 <polyline points="20 6 9 17 4 12"/>
                                 <polyline points="12 17 21 8"/>
                             </svg>
                             Tandai Semua
                         </button>
                     </div>
 
                     <div id="notif-items-container" class="max-h-80 overflow-y-auto custom-scrollbar">
                         @if($totalNotifCount == 0)
                             <div class="px-5 py-6 text-center text-[13px] text-zinc-500 dark:text-[#7A8099]">
                                 Tidak ada notifikasi baru.
                             </div>
                         @else
                             @if($isAdmin)
                                 @foreach($newBookings as $booking)
                                     <a href="{{ route('admin.bookings.show', $booking->id) }}" id="notif-item-booking-{{ $booking->id }}" class="block border-b border-zinc-100 dark:border-[rgba(255,255,255,0.03)] p-4 hover:bg-zinc-50 dark:hover:bg-[rgba(255,255,255,0.02)] transition-colors">
                                         <div class="flex items-center gap-3">
                                             <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[rgba(255,92,26,0.1)] text-[#FF5C1A]">
                                                 <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                                             </div>
                                             <div class="flex-1 min-w-0">
                                                 <div class="text-[13px] font-semibold text-zinc-900 dark:text-[#F0F2F7] leading-tight">Booking Baru Masuk</div>
                                                 <div class="text-[12px] text-zinc-500 dark:text-[#7A8099] mt-0.5 truncate">{{ $booking->vehicle_brand }} ({{ $booking->license_plate }})</div>
                                                 <div class="text-[11px] font-semibold text-[#FF5C1A] mt-1">{{ $booking->created_at->diffForHumans() }}</div>
                                             </div>
                                             <button 
                                                 type="button" 
                                                 title="Tandai telah dibaca"
                                                 @click.stop.prevent="markAsRead($event, 'booking', '{{ $booking->id }}', '{{ route('admin.notifications.mark_booking_read', $booking->id) }}')" 
                                                 class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] text-zinc-500 dark:text-[#7A8099] hover:bg-[#FF5C1A] hover:text-white hover:border-[#FF5C1A] transition-all"
                                             >
                                                 <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                     <polyline points="20 6 9 17 4 12"/>
                                                 </svg>
                                             </button>
                                         </div>
                                     </a>
                                 @endforeach
 
                                 @foreach($newMessages as $msg)
                                     <a href="{{ route('admin.messages', ['contact' => $msg->id]) }}" id="notif-item-message-{{ $msg->id }}" class="block border-b border-zinc-100 dark:border-[rgba(255,255,255,0.03)] p-4 hover:bg-zinc-50 dark:hover:bg-[rgba(255,255,255,0.02)] transition-colors">
                                         <div class="flex items-center gap-3">
                                             <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[rgba(74,222,128,0.1)] text-[#4ade80]">
                                                 <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                             </div>
                                             <div class="flex-1 min-w-0">
                                                 <div class="text-[13px] font-semibold text-zinc-900 dark:text-[#F0F2F7] leading-tight">Pesan Baru Masuk</div>
                                                 <div class="text-[12px] text-zinc-500 dark:text-[#7A8099] mt-0.5 truncate">Dari: {{ $msg->name }}</div>
                                                 <div class="text-[11px] font-semibold text-[#4ade80] mt-1">{{ $msg->created_at->diffForHumans() }}</div>
                                             </div>
                                             <button 
                                                 type="button" 
                                                 title="Tandai telah dibaca"
                                                 @click.stop.prevent="markAsRead($event, 'message', '{{ $msg->id }}', '{{ route('admin.notifications.mark_message_read', $msg->id) }}')" 
                                                 class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] text-zinc-500 dark:text-[#7A8099] hover:bg-[#4ade80] hover:text-white hover:border-[#4ade80] transition-all"
                                             >
                                                 <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                     <polyline points="20 6 9 17 4 12"/>
                                                 </svg>
                                             </button>
                                         </div>
                                     </a>
                                 @endforeach

                                 @foreach($newBookingChats as $chat)
                                     <a href="{{ route('admin.bookings.show', $chat->booking_id) }}" id="notif-item-bookingchat-{{ $chat->id }}" class="block border-b border-zinc-100 dark:border-[rgba(255,255,255,0.03)] p-4 hover:bg-zinc-50 dark:hover:bg-[rgba(255,255,255,0.02)] transition-colors">
                                         <div class="flex items-center gap-3">
                                             <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[rgba(58,134,255,0.1)] text-[#3A86FF]">
                                                 <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                             </div>
                                             <div class="flex-1 min-w-0">
                                                 <div class="text-[13px] font-semibold text-zinc-900 dark:text-[#F0F2F7] leading-tight">Pesan Chat Booking</div>
                                                 <div class="text-[12px] text-zinc-500 dark:text-[#7A8099] mt-0.5 truncate">Dari: {{ $chat->sender->name }} ({{ $chat->booking->vehicle_brand }})</div>
                                                 <div class="text-[12px] text-zinc-500 dark:text-[#7A8099] italic truncate mt-0.5">"{{ $chat->message }}"</div>
                                                 <div class="text-[11px] font-semibold text-[#3A86FF] mt-1">{{ $chat->created_at->diffForHumans() }}</div>
                                             </div>
                                             <button 
                                                 type="button" 
                                                 title="Tandai telah dibaca"
                                                 @click.stop.prevent="markAsRead($event, 'bookingchat', '{{ $chat->id }}', '{{ route('admin.notifications.mark_booking_chat_read', $chat->id) }}')" 
                                                 class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] text-zinc-500 dark:text-[#7A8099] hover:bg-[#3A86FF] hover:text-white hover:border-[#3A86FF] transition-all"
                                             >
                                                 <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                     <polyline points="20 6 9 17 4 12"/>
                                                 </svg>
                                             </button>
                                         </div>
                                     </a>
                                 @endforeach

                                 @foreach($newUsers as $u)
                                     <a href="#" id="notif-item-userreg-{{ $u->id }}" class="block border-b border-zinc-100 dark:border-[rgba(255,255,255,0.03)] p-4 hover:bg-zinc-50 dark:hover:bg-[rgba(255,255,255,0.02)] transition-colors">
                                         <div class="flex items-center gap-3">
                                             <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[rgba(244,63,94,0.1)] text-[#f43f5e]">
                                                 <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6"/><path d="M16 11h6"/></svg>
                                             </div>
                                             <div class="flex-1 min-w-0">
                                                 <div class="text-[13px] font-semibold text-zinc-900 dark:text-[#F0F2F7] leading-tight">Pengguna Baru Terdaftar</div>
                                                 <div class="text-[12px] text-zinc-500 dark:text-[#7A8099] mt-0.5 truncate">{{ $u->name }} ({{ $u->email }})</div>
                                                 <div class="text-[11px] font-semibold text-[#f43f5e] mt-1">{{ $u->created_at->diffForHumans() }}</div>
                                             </div>
                                             <button 
                                                 type="button" 
                                                 title="Tandai telah dibaca"
                                                 @click.stop.prevent="markAsRead($event, 'userreg', '{{ $u->id }}', '{{ route('admin.notifications.mark_user_read', $u->id) }}')" 
                                                 class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] text-zinc-500 dark:text-[#7A8099] hover:bg-[#f43f5e] hover:text-white hover:border-[#f43f5e] transition-all"
                                             >
                                                 <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                     <polyline points="20 6 9 17 4 12"/>
                                                 </svg>
                                             </button>
                                         </div>
                                     </a>
                                 @endforeach
                             @else
                                 {{-- User Notifications --}}
                                 @foreach($newMessages as $msg)
                                     <a href="{{ route('user.booking.track', $msg->booking->booking_code) }}" id="notif-item-message-{{ $msg->id }}" class="block border-b border-zinc-100 dark:border-[rgba(255,255,255,0.03)] p-4 hover:bg-zinc-50 dark:hover:bg-[rgba(255,255,255,0.02)] transition-colors">
                                         <div class="flex items-center gap-3">
                                             <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[rgba(74,222,128,0.1)] text-[#4ade80]">
                                                 <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                             </div>
                                             <div class="flex-1 min-w-0">
                                                 <div class="text-[13px] font-semibold text-zinc-900 dark:text-[#F0F2F7] leading-tight">Pesan Baru dari Bengkel</div>
                                                 <div class="text-[12px] text-zinc-500 dark:text-[#7A8099] mt-0.5 truncate">{{ \Illuminate\Support\Str::limit($msg->message, 50) }}</div>
                                                 <div class="text-[11px] font-semibold text-[#4ade80] mt-1">{{ $msg->created_at->diffForHumans() }}</div>
                                             </div>
                                             <button 
                                                 type="button" 
                                                 title="Tandai telah dibaca"
                                                 @click.stop.prevent="markAsRead($event, 'message', '{{ $msg->id }}', '{{ route('user.notifications.mark_message_read', $msg->id) }}')" 
                                                 class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] text-zinc-500 dark:text-[#7A8099] hover:bg-[#4ade80] hover:text-white hover:border-[#4ade80] transition-all"
                                             >
                                                 <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                     <polyline points="20 6 9 17 4 12"/>
                                                 </svg>
                                             </button>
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
                                     <a href="{{ route('user.booking.track', $booking->booking_code) }}" id="notif-item-booking-{{ $booking->id }}" class="block border-b border-zinc-100 dark:border-[rgba(255,255,255,0.03)] p-4 hover:bg-zinc-50 dark:hover:bg-[rgba(255,255,255,0.02)] transition-colors">
                                         <div class="flex items-center gap-3">
                                             <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[rgba(255,92,26,0.1)] text-[#FF5C1A]">
                                                 <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                             </div>
                                             <div class="flex-1 min-w-0">
                                                 <div class="text-[13px] font-semibold text-zinc-900 dark:text-[#F0F2F7] leading-tight">Status Booking Diperbarui</div>
                                                 <div class="text-[12px] text-zinc-500 dark:text-[#7A8099] mt-0.5 truncate">Motor: {{ $booking->vehicle_brand }} ({{ $booking->license_plate }})</div>
                                                 <div class="text-[12px] font-semibold {{ $st['color'] }} mt-0.5 truncate">Sekarang: {{ $st['text'] }}</div>
                                                 <div class="text-[11px] font-semibold text-[#FF5C1A] mt-1">{{ $booking->updated_at->diffForHumans() }}</div>
                                             </div>
                                             <button 
                                                 type="button" 
                                                 title="Tandai telah dibaca"
                                                 @click.stop.prevent="markAsRead($event, 'booking', '{{ $booking->id }}', '{{ route('user.notifications.mark_booking_read', $booking->id) }}')" 
                                                 class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] text-zinc-500 dark:text-[#7A8099] hover:bg-[#FF5C1A] hover:text-white hover:border-[#FF5C1A] transition-all"
                                             >
                                                 <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                     <polyline points="20 6 9 17 4 12"/>
                                                 </svg>
                                             </button>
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
                    class="flex items-center gap-3 rounded-xl border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] bg-zinc-50 dark:bg-[#111520] px-3 py-2 hover:border-[rgba(255,92,26,0.25)] transition-colors"
                >
                    @if(auth()->user()->avatar_url)
                        <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" referrerpolicy="no-referrer" class="h-8 w-8 shrink-0 rounded-lg object-cover shadow-[0_2px_8px_rgba(0,0,0,0.3)] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)]">
                    @else
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] text-[13px] font-bold text-white shadow-[0_2px_8px_rgba(255,92,26,0.3)]">
                            {{ auth()->user()?->initials() ?? '?' }}
                        </div>
                    @endif
                    <div class="hidden text-left md:block">
                        <div class="text-[13px] font-bold text-zinc-900 dark:text-[#F0F2F7] leading-tight">{{ auth()->user()?->name }}</div>
                        <div class="text-[10px] font-bold text-[#FF5C1A] uppercase tracking-[0.1em] leading-tight mt-0.5">{{ str_replace('_', ' ', auth()->user()?->role) }}</div>
                    </div>
                    <svg class="h-4 w-4 text-zinc-500 dark:text-[#7A8099] hidden md:block transition-transform duration-200" :class="{'rotate-180': profileOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                    class="absolute right-0 mt-3 w-64 overflow-hidden rounded-2xl border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] bg-white dark:bg-[#0D1018] shadow-[0_20px_40px_rgba(0,0,0,0.5)]"
                    style="display:none;"
                >
                    <div class="border-b border-zinc-200 dark:border-[rgba(255,255,255,0.07)] px-5 py-4 bg-zinc-50 dark:bg-[#111520] flex items-center gap-4">
                        @if(auth()->user()->avatar_url)
                            <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" referrerpolicy="no-referrer" class="h-10 w-10 shrink-0 rounded-xl object-cover shadow-[0_2px_8px_rgba(0,0,0,0.3)] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)]">
                        @else
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] text-[15px] font-bold text-white shadow-[0_2px_8px_rgba(255,92,26,0.3)]">
                                {{ auth()->user()?->initials() ?? '?' }}
                            </div>
                        @endif
                        <div class="overflow-hidden">
                            <div class="text-[14px] font-bold text-zinc-900 dark:text-[#F0F2F7] truncate">{{ auth()->user()->name }}</div>
                            <div class="text-[12px] text-zinc-500 dark:text-[#7A8099] truncate">{{ auth()->user()->email }}</div>
                        </div>
                    </div>

                    <div class="p-2">
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.settings.index') }}"
                               class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-[13px] font-semibold text-zinc-500 dark:text-[#7A8099] hover:bg-zinc-100 dark:hover:bg-[rgba(255,255,255,0.03)] hover:text-zinc-900 dark:text-[#F0F2F7] transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                <span>Pengaturan Akun</span>
                            </a>
                            <a href="{{ route('admin.workshop.index') }}"
                               class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-[13px] font-semibold text-zinc-500 dark:text-[#7A8099] hover:bg-zinc-100 dark:hover:bg-[rgba(255,255,255,0.03)] hover:text-zinc-900 dark:text-[#F0F2F7] transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/><path d="M10 6h4"/><path d="M10 10h4"/><path d="M10 14h4"/><path d="M10 18h4"/></svg>
                                <span>Profil Bengkel</span>
                            </a>
                        @else
                            <a href="{{ route('dashboard.page', 'settings') }}"
                               class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-[13px] font-semibold text-zinc-500 dark:text-[#7A8099] hover:bg-zinc-100 dark:hover:bg-[rgba(255,255,255,0.03)] hover:text-zinc-900 dark:text-[#F0F2F7] transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                <span>Pengaturan Akun</span>
                            </a>
                        @endif

                        <div class="my-1.5 border-t border-zinc-100 dark:border-[rgba(255,255,255,0.05)]"></div>

                        {{-- Back to home --}}
                        <a href="{{ route('home') }}"
                           class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-[13px] font-semibold text-zinc-500 dark:text-[#7A8099] hover:bg-zinc-100 dark:hover:bg-[rgba(255,255,255,0.03)] hover:text-zinc-900 dark:text-[#F0F2F7] transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                            <span>Kembali ke Website</span>
                        </a>

                        <div class="my-1.5 border-t border-zinc-100 dark:border-[rgba(255,255,255,0.05)]"></div>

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

<script>
function markAsRead(event, type, id, url) {
    event.stopPropagation();
    event.preventDefault();
    
    const itemId = `notif-item-${type}-${id}`;
    const element = document.getElementById(itemId);
    if (!element) return;
    
    // Animate item exit smoothly
    element.style.transition = 'all 0.35s cubic-bezier(0.4, 0, 0.2, 1)';
    element.style.opacity = '0';
    element.style.transform = 'translateX(30px)';
    element.style.maxHeight = '0px';
    element.style.paddingTop = '0px';
    element.style.paddingBottom = '0px';
    element.style.borderBottomWidth = '0px';
    element.style.overflow = 'hidden';
    
    // Perform dynamic POST request
    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            setTimeout(() => {
                element.remove();
                
                // Update badge and bell counters dynamically
                const headerCount = document.getElementById('notif-header-count');
                const bellDot = document.getElementById('notif-bell-dot');
                const container = document.getElementById('notif-items-container');
                
                if (headerCount) {
                    let currentText = headerCount.textContent;
                    let currentCount = parseInt(currentText.replace(/\D/g, '')) || 0;
                    if (currentCount > 0) {
                        currentCount--;
                        headerCount.textContent = `${currentCount} Baru`;
                    }
                    
                    if (currentCount === 0) {
                        if (bellDot) bellDot.remove();
                        if (headerCount) headerCount.style.display = 'none';
                        const markAllBtn = document.getElementById('notif-mark-all-btn');
                        if (markAllBtn) markAllBtn.remove();
                        if (container) {
                            container.innerHTML = `
                                <div class="px-5 py-6 text-center text-[13px] text-zinc-500 dark:text-[#7A8099]">
                                    Tidak ada notifikasi baru.
                                </div>
                            `;
                        }
                    }
                }
            }, 350);
        } else {
            // Restore styling if the request failed
            element.style.opacity = '1';
            element.style.transform = 'none';
            element.style.maxHeight = '';
            element.style.paddingTop = '';
            element.style.paddingBottom = '';
            element.style.borderBottomWidth = '';
            element.style.overflow = '';
        }
    })
    .catch(err => {
        console.error('Failed to mark notification as read:', err);
        element.style.opacity = '1';
        element.style.transform = 'none';
        element.style.maxHeight = '';
        element.style.paddingTop = '';
        element.style.paddingBottom = '';
        element.style.borderBottomWidth = '';
        element.style.overflow = '';
    });
}

function markAllAsRead(event, url) {
    event.stopPropagation();
    event.preventDefault();
    
    const container = document.getElementById('notif-items-container');
    if (!container) return;
    
    const items = container.querySelectorAll('a');
    if (items.length === 0) return;
    
    // Smooth transition
    items.forEach(element => {
        element.style.transition = 'all 0.35s cubic-bezier(0.4, 0, 0.2, 1)';
        element.style.opacity = '0';
        element.style.transform = 'translateX(30px)';
        element.style.maxHeight = '0px';
        element.style.paddingTop = '0px';
        element.style.paddingBottom = '0px';
        element.style.borderBottomWidth = '0px';
        element.style.overflow = 'hidden';
    });
    
    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            setTimeout(() => {
                container.innerHTML = `
                    <div class="px-5 py-6 text-center text-[13px] text-zinc-500 dark:text-[#7A8099]">
                        Tidak ada notifikasi baru.
                    </div>
                `;
                
                const headerCount = document.getElementById('notif-header-count');
                const bellDot = document.getElementById('notif-bell-dot');
                const markAllBtn = document.getElementById('notif-mark-all-btn');
                
                if (headerCount) headerCount.style.display = 'none';
                if (bellDot) bellDot.remove();
                if (markAllBtn) markAllBtn.remove();
            }, 350);
        } else {
            // Restore styling if failed
            items.forEach(element => {
                element.style.opacity = '1';
                element.style.transform = 'none';
                element.style.maxHeight = '';
                element.style.paddingTop = '';
                element.style.paddingBottom = '';
                element.style.borderBottomWidth = '';
                element.style.overflow = '';
            });
        }
    })
    .catch(err => {
        console.error('Failed to mark all notifications as read:', err);
        items.forEach(element => {
            element.style.opacity = '1';
            element.style.transform = 'none';
            element.style.maxHeight = '';
            element.style.paddingTop = '';
            element.style.paddingBottom = '';
            element.style.borderBottomWidth = '';
            element.style.overflow = '';
        });
    });
}

function globalSearch() {
    return {
        query: '',
        results: [],
        isOpen: false,
        isLoading: false,
        performSearch() {
            if (this.query.trim().length < 2) {
                this.results = [];
                this.isOpen = false;
                return;
            }
            this.isLoading = true;
            
            fetch(`{{ route('admin.global_search') }}?q=${encodeURIComponent(this.query)}`, {
                headers: {
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                this.results = data;
                this.isOpen = true;
            })
            .catch(err => console.error('Global search error:', err))
            .finally(() => {
                this.isLoading = false;
            });
        }
    }
}
</script>
