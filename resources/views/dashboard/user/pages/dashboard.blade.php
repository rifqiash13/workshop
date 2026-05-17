<div class="grid gap-3 md:gap-4 grid-cols-3 sm:grid-cols-2 lg:grid-cols-3">
    {{-- Welcome Card --}}
    <div class="col-span-full rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        <div class="flex items-center gap-3">
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-orange-500 text-white font-bold text-lg">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div>
                <h2 class="dash-card-title text-base font-semibold text-zinc-900 dark:text-white">
                    Selamat datang, {{ auth()->user()->name }}!
                </h2>
                <p class="text-sm text-zinc-500 dark:text-zinc-400">
                    Kelola booking dan aktivitas motor Anda dari sini.
                </p>
            </div>
        </div>
    </div>

    {{-- Quick Stats --}}
    @php
        $totalBookings = $myBookings->count();
        $activeBookings = $myBookings->whereIn('status', ['pending', 'confirmed', 'in_progress'])->count();
        $doneBookings = $myBookings->where('status', 'completed')->count();
    @endphp

    <div class="rounded-xl md:rounded-2xl border border-zinc-200 bg-white p-3 md:p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        <div class="text-[10px] md:text-sm font-medium text-zinc-500 dark:text-zinc-400 mb-1">Total Booking</div>
        <div class="dash-stat-value text-xl md:text-3xl font-bold text-zinc-900 dark:text-white">{{ $totalBookings }}</div>
    </div>

    <div class="rounded-xl md:rounded-2xl border border-zinc-200 bg-white p-3 md:p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        <div class="text-[10px] md:text-sm font-medium text-zinc-500 dark:text-zinc-400 mb-1">Sedang Aktif</div>
        <div class="dash-stat-value text-xl md:text-3xl font-bold text-orange-500">{{ $activeBookings }}</div>
    </div>

    <div class="rounded-xl md:rounded-2xl border border-zinc-200 bg-white p-3 md:p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        <div class="text-[10px] md:text-sm font-medium text-zinc-500 dark:text-zinc-400 mb-1">Selesai</div>
        <div class="dash-stat-value text-xl md:text-3xl font-bold text-emerald-600 dark:text-emerald-400">{{ $doneBookings }}</div>
    </div>

    {{-- Recent Bookings --}}
    <div class="col-span-full rounded-2xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900 overflow-hidden">
        <div class="border-b border-zinc-100 px-5 py-4 dark:border-zinc-800 flex items-center justify-between">
            <h3 class="dash-card-title text-sm font-semibold text-zinc-900 dark:text-white">Booking Terbaru</h3>
            <a href="{{ route('user.page', 'bookings') }}" class="text-xs font-medium text-orange-500 hover:underline">Lihat semua</a>
        </div>
        @if($myBookings->isEmpty())
            <div class="p-8 text-center text-sm text-zinc-400">
                Belum ada booking. <a href="{{ route('user.booking.create') }}" class="text-orange-500 hover:underline font-medium">Buat booking sekarang</a>
            </div>
        @else
            <div class="overflow-hidden">
                <table class="w-full text-left block md:table">
                    <thead class="hidden md:table-header-group">
                        <tr class="bg-zinc-50/50 dark:bg-white/[0.02]">
                            <th class="dash-table-text px-5 py-3 text-xs font-semibold uppercase tracking-wider text-zinc-500">Kode</th>
                            <th class="dash-table-text px-5 py-3 text-xs font-semibold uppercase tracking-wider text-zinc-500">Kendaraan</th>
                            <th class="dash-table-text px-5 py-3 text-xs font-semibold uppercase tracking-wider text-zinc-500">Tanggal</th>
                            <th class="dash-table-text px-5 py-3 text-xs font-semibold uppercase tracking-wider text-zinc-500">Status</th>
                        </tr>
                    </thead>
                    <tbody class="block md:table-row-group divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach($myBookings->take(5) as $b)
                            <tr class="flex flex-col md:table-row hover:bg-zinc-50/50 dark:hover:bg-white/[0.01] transition-colors p-3 md:p-0">
                                <td class="flex justify-between items-center md:table-cell px-2 py-2 md:px-5 md:py-3 border-b md:border-none border-zinc-100 dark:border-zinc-800/50 text-sm font-mono font-semibold text-zinc-900 dark:text-white">
                                    <span class="md:hidden text-xs font-bold text-zinc-500 uppercase tracking-widest">Kode:</span>
                                    {{ $b->booking_code }}
                                </td>
                                <td class="flex justify-between items-center md:table-cell px-2 py-2 md:px-5 md:py-3 border-b md:border-none border-zinc-100 dark:border-zinc-800/50 text-sm text-zinc-600 dark:text-zinc-400">
                                    <span class="md:hidden text-xs font-bold text-zinc-500 uppercase tracking-widest">Kendaraan:</span>
                                    <span class="text-right">{{ $b->vehicle_brand }} {{ $b->vehicle_type }}</span>
                                </td>
                                <td class="flex justify-between items-center md:table-cell px-2 py-2 md:px-5 md:py-3 border-b md:border-none border-zinc-100 dark:border-zinc-800/50 text-sm text-zinc-500">
                                    <span class="md:hidden text-xs font-bold text-zinc-500 uppercase tracking-widest">Tanggal:</span>
                                    {{ \Carbon\Carbon::parse($b->booking_date)->format('d M Y') }}
                                </td>
                                <td class="flex justify-between items-center md:table-cell px-2 py-2 md:px-5 md:py-3 mt-1 md:mt-0">
                                    <span class="md:hidden text-xs font-bold text-zinc-500 uppercase tracking-widest">Status:</span>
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
        @endif
    </div>
</div>
