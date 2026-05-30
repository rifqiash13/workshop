<div class="grid gap-3.5 md:gap-6 grid-cols-3 sm:grid-cols-2 lg:grid-cols-3">
    {{-- Welcome Card --}}
    <div class="col-span-full rounded-2xl border border-zinc-200 bg-white p-4 sm:p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 sm:h-12 sm:w-12 shrink-0 items-center justify-center rounded-xl sm:rounded-2xl bg-orange-500 text-white font-bold text-base sm:text-lg">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="min-w-0 flex-1">
                <h2 class="dash-card-title text-sm sm:text-base font-bold text-zinc-900 dark:text-white truncate">
                    Selamat datang, {{ auth()->user()->name }}!
                </h2>
                <p class="text-xs sm:text-sm text-zinc-500 dark:text-zinc-400 mt-0.5 truncate">
                    Kelola booking dan aktivitas motor Anda dari sini.
                </p>
            </div>
            <a href="{{ route('dashboard.page', 'rewards') }}" class="shrink-0 flex items-center gap-2 rounded-xl bg-orange-500/10 border border-orange-500/20 px-3 py-1.5 text-xs font-bold text-[#FF5C1A] hover:bg-orange-500 hover:text-white active:scale-95 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                <span>{{ number_format(auth()->user()->points) }} Poin</span>
            </a>
        </div>
    </div>

    {{-- Quick Stats --}}
    @php
        $totalBookings = $myBookings->count();
        $activeBookings = $myBookings->whereIn('status', ['pending', 'confirmed', 'in_progress'])->count();
        $doneBookings = $myBookings->where('status', 'completed')->count();
    @endphp

    <div class="rounded-xl sm:rounded-2xl border border-zinc-200 bg-white p-2.5 sm:p-4 md:p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 flex flex-col justify-between">
        <div class="text-[9px] min-[360px]:text-[10px] sm:text-xs font-semibold text-zinc-500 dark:text-zinc-400 dark:text-zinc-500 uppercase tracking-wider mb-1 truncate">Total Booking</div>
        <div class="dash-stat-value text-base sm:text-2xl md:text-3xl font-extrabold text-zinc-900 dark:text-white">{{ $totalBookings }}</div>
    </div>

    <div class="rounded-xl sm:rounded-2xl border border-zinc-200 bg-white p-2.5 sm:p-4 md:p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 flex flex-col justify-between">
        <div class="text-[9px] min-[360px]:text-[10px] sm:text-xs font-semibold text-zinc-500 dark:text-zinc-400 dark:text-zinc-500 uppercase tracking-wider mb-1 truncate">Sedang Aktif</div>
        <div class="dash-stat-value text-base sm:text-2xl md:text-3xl font-extrabold text-orange-500">{{ $activeBookings }}</div>
    </div>

    <div class="rounded-xl sm:rounded-2xl border border-zinc-200 bg-white p-2.5 sm:p-4 md:p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 flex flex-col justify-between">
        <div class="text-[9px] min-[360px]:text-[10px] sm:text-xs font-semibold text-zinc-500 dark:text-zinc-400 dark:text-zinc-500 uppercase tracking-wider mb-1 truncate">Selesai</div>
        <div class="dash-stat-value text-base sm:text-2xl md:text-3xl font-extrabold text-emerald-500 dark:text-emerald-400">{{ $doneBookings }}</div>
    </div>

    {{-- Recent Bookings --}}
    <div class="col-span-full rounded-2xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900 overflow-hidden">
        <div class="border-b border-zinc-100 px-4 py-3.5 sm:px-5 sm:py-4 dark:border-zinc-800 flex items-center justify-between">
            <h3 class="dash-card-title text-xs sm:text-sm font-bold text-zinc-900 dark:text-white">Booking Terbaru</h3>
            <a href="{{ route('dashboard.page', 'bookings') }}" class="text-[11px] sm:text-xs font-semibold text-orange-500 hover:underline">Lihat semua</a>
        </div>
        @if($myBookings->isEmpty())
            <div class="p-8 text-center text-sm text-zinc-500 dark:text-zinc-400">
                Belum ada booking. <a href="{{ route('user.booking.create') }}" class="text-orange-500 hover:underline font-medium">Buat booking sekarang</a>
            </div>
        @else
            {{-- Desktop and Tablet Table View --}}
            <div class="hidden md:block overflow-hidden">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-zinc-50/50 dark:bg-white/[0.02]">
                            <th class="dash-table-text px-5 py-3 text-xs font-semibold uppercase tracking-wider text-zinc-500">Kode</th>
                            <th class="dash-table-text px-5 py-3 text-xs font-semibold uppercase tracking-wider text-zinc-500">Kendaraan</th>
                            <th class="dash-table-text px-5 py-3 text-xs font-semibold uppercase tracking-wider text-zinc-500">Tanggal</th>
                            <th class="dash-table-text px-5 py-3 text-xs font-semibold uppercase tracking-wider text-zinc-500">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach($myBookings->take(5) as $b)
                            <tr class="hover:bg-zinc-50/50 dark:hover:bg-white/[0.01] transition-colors">
                                <td class="px-5 py-3 text-sm font-mono font-semibold text-zinc-900 dark:text-white">
                                    {{ $b->booking_code }}
                                </td>
                                <td class="px-5 py-3 text-sm text-zinc-600 dark:text-zinc-400">
                                    {{ $b->vehicle_brand }} {{ $b->vehicle_type }}
                                </td>
                                <td class="px-5 py-3 text-sm text-zinc-500">
                                    {{ \Carbon\Carbon::parse($b->booking_date)->format('d M Y') }}
                                </td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex rounded-lg px-2 py-0.5 text-xs font-medium
                                        {{ $b->status === 'completed' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400' :
                                           ($b->status === 'pending' ? 'bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400' :
                                           'bg-orange-50 text-orange-700 dark:bg-orange-500/10 dark:text-orange-400') }}">
                                        {{ ucfirst($b->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Beautiful List View --}}
            <div class="block md:hidden divide-y divide-zinc-100 dark:divide-zinc-800/50">
                @foreach($myBookings->take(5) as $b)
                    <a href="{{ route('user.booking.track', $b->booking_code) }}" class="p-4 flex items-center justify-between hover:bg-zinc-50/50 dark:hover:bg-white/[0.01] transition-colors">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-orange-500/10 text-orange-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124l-.09-1.427a3.375 3.375 0 0 0-.585-1.745l-1.396-1.92a2.25 2.25 0 0 0-1.815-.93H12m7.5 7.5V14.25m-7.5-6.562c.486 0 .977.062 1.453.187L18.75 9M12 7.688V4.5A1.5 1.5 0 0 0 10.5 3h-3a1.5 1.5 0 0 0-1.5 1.5v3.188M12 7.688c-.486 0-.977.062-1.453.187L6.75 9.375m12 0A10.97 10.97 0 0 1 12 9.75M6.75 9.375a10.97 10.97 0 0 0 5.25.375m3.75 5.25a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="text-sm font-bold text-zinc-900 dark:text-white truncate">
                                    {{ $b->vehicle_brand }} {{ $b->vehicle_type }}
                                </div>
                                <div class="flex items-center gap-2 mt-0.5 text-xs text-zinc-500 dark:text-zinc-400">
                                    <span class="font-mono font-semibold">{{ $b->booking_code }}</span>
                                    <span>•</span>
                                    <span>{{ \Carbon\Carbon::parse($b->booking_date)->format('d M Y') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="shrink-0 flex items-center gap-2">
                            <span class="inline-flex rounded-lg px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider
                                {{ $b->status === 'completed' ? 'bg-emerald-500/10 text-emerald-500' :
                                   ($b->status === 'pending' ? 'bg-zinc-500/10 text-zinc-500 dark:text-zinc-400' :
                                   'bg-orange-500/10 text-orange-500') }}">
                                {{ $b->status }}
                            </span>
                            <svg class="w-4 h-4 text-zinc-500 dark:text-zinc-400 dark:text-zinc-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</div>
