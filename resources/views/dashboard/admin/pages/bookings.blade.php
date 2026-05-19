<div class="space-y-4 sm:space-y-6">

    {{-- Filter & Search Bar --}}
    <div class="rounded-2xl border border-zinc-200 bg-white p-3.5 sm:p-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        <form method="GET" action="{{ route('admin.bookings') }}" class="flex flex-col sm:flex-row gap-2.5 sm:gap-3">
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode, pelanggan, plat nomor..." class="w-full pl-9 pr-4 py-2 bg-zinc-50 border border-zinc-200 rounded-xl text-xs sm:text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white transition-all">
            </div>
            <select name="status" class="px-3 py-2 bg-zinc-50 border border-zinc-200 rounded-xl text-xs sm:text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white transition-all">
                <option value="">Semua Status</option>
                <option value="pending"        {{ request('status') === 'pending'        ? 'selected' : '' }}>Menunggu</option>
                <option value="confirmed"      {{ request('status') === 'confirmed'      ? 'selected' : '' }}>Dikonfirmasi</option>
                <option value="in_progress"    {{ request('status') === 'in_progress'    ? 'selected' : '' }}>Dikerjakan</option>
                <option value="waiting_sparepart" {{ request('status') === 'waiting_sparepart' ? 'selected' : '' }}>Menunggu Sparepart</option>
                <option value="almost_done"    {{ request('status') === 'almost_done'    ? 'selected' : '' }}>Hampir Selesai</option>
                <option value="completed"      {{ request('status') === 'completed'      ? 'selected' : '' }}>Selesai</option>
                <option value="cancelled"      {{ request('status') === 'cancelled'      ? 'selected' : '' }}>Dibatalkan</option>
            </select>
            <input type="date" name="date" value="{{ request('date') }}" class="px-3 py-2 bg-zinc-50 border border-zinc-200 rounded-xl text-xs sm:text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white transition-all">
            <button type="submit" class="px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white rounded-xl text-xs sm:text-sm font-bold transition-colors shrink-0">Filter</button>
            @if(request()->hasAny(['search', 'status', 'date']))
                <a href="{{ route('admin.bookings') }}" class="px-4 py-2 border border-zinc-200 text-zinc-600 hover:bg-zinc-50 rounded-xl text-xs sm:text-sm font-semibold transition-colors shrink-0 dark:border-zinc-700 dark:text-zinc-400 text-center">Reset</a>
            @endif
        </form>
    </div>

    {{-- Status Summary Chips --}}
    <div class="flex flex-wrap gap-1.5 sm:gap-2">
        @php
            $chips = [
                'pending'          => ['label' => 'Menunggu',    'color' => 'bg-amber-550/10 text-amber-600 dark:text-amber-400'],
                'confirmed'        => ['label' => 'Dikonfirmasi','color' => 'bg-blue-500/10 text-blue-600 dark:text-blue-400'],
                'in_progress'      => ['label' => 'Dikerjakan',  'color' => 'bg-orange-500/10 text-orange-500'],
                'completed'        => ['label' => 'Selesai',     'color' => 'bg-emerald-500/10 text-emerald-500'],
                'cancelled'        => ['label' => 'Dibatalkan',  'color' => 'bg-zinc-500/10 text-zinc-400'],
            ];
        @endphp
        @foreach($chips as $key => $chip)
            @if(($statusCounts[$key] ?? 0) > 0)
            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] sm:text-xs font-bold {{ $chip['color'] }}">
                {{ $chip['label'] }}
                <span class="bg-black/5 dark:bg-white/10 rounded-full px-1.5 py-0.25 text-[9px] font-extrabold">{{ $statusCounts[$key] }}</span>
            </span>
            @endif
        @endforeach
    </div>

    {{-- Bookings Container --}}
    <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        @if($bookings->isEmpty())
            <div class="p-16 text-center">
                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-orange-50 text-orange-500 dark:bg-orange-950/20">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <p class="font-semibold text-zinc-700 dark:text-zinc-300">Tidak ada booking ditemukan</p>
                <p class="text-sm text-zinc-500 mt-1">Coba ubah filter atau kata kunci pencarian</p>
            </div>
        @else
        {{-- Desktop and Tablet Table View --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-sm text-zinc-600 dark:text-zinc-400 min-w-[1100px]">
                <thead class="bg-zinc-50 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:bg-zinc-800/50 dark:text-zinc-500">
                    <tr>
                        <th class="px-6 py-4">Booking</th>
                        <th class="px-6 py-4">Pelanggan</th>
                        <th class="px-6 py-4">Kendaraan</th>
                        <th class="px-6 py-4">Jadwal</th>
                        <th class="px-6 py-4">Montir</th>
                        <th class="px-6 py-4">Total</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @foreach($bookings as $booking)
                    @php
                        $statusConfig = [
                            'pending'          => ['bg' => 'bg-amber-500/10', 'text' => 'text-amber-500', 'label' => 'Menunggu'],
                            'confirmed'        => ['bg' => 'bg-blue-500/10',   'text' => 'text-blue-500',   'label' => 'Dikonfirmasi'],
                            'pickup_on_the_way'=> ['bg' => 'bg-violet-500/10', 'text' => 'text-violet-500', 'label' => 'Penjemputan'],
                            'vehicle_picked_up'=> ['bg' => 'bg-indigo-500/10', 'text' => 'text-indigo-500', 'label' => 'Motor Dijemput'],
                            'checking'         => ['bg' => 'bg-cyan-500/10',   'text' => 'text-cyan-500',   'label' => 'Pengecekan'],
                            'in_progress'      => ['bg' => 'bg-orange-500/10', 'text' => 'text-orange-500', 'label' => 'Dikerjakan'],
                            'waiting_sparepart'=> ['bg' => 'bg-red-500/10',    'text' => 'text-red-500',    'label' => 'Tung. Sparepart'],
                            'almost_done'      => ['bg' => 'bg-teal-500/10',   'text' => 'text-teal-500',   'label' => 'Hampir Selesai'],
                            'completed'        => ['bg' => 'bg-emerald-500/10','text' => 'text-emerald-500','label' => 'Selesai'],
                            'delivery_on_the_way' => ['bg' => 'bg-purple-500/10','text' => 'text-purple-500','label' => 'Diantar'],
                            'delivered'        => ['bg' => 'bg-emerald-500/10','text' => 'text-emerald-500','label' => 'Terkirim'],
                            'cancelled'        => ['bg' => 'bg-zinc-500/10',   'text' => 'text-zinc-400',   'label' => 'Dibatalkan'],
                        ];
                        $conf = $statusConfig[$booking->status] ?? $statusConfig['pending'];
                    @endphp
                    <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-bold text-zinc-900 dark:text-white font-mono text-xs">{{ $booking->booking_code }}</div>
                            <div class="text-xs text-zinc-400 mt-0.5">{{ $booking->created_at->diffForHumans() }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-zinc-900 dark:text-white">{{ $booking->user->name }}</div>
                            <div class="text-xs text-zinc-400 mt-0.5">{{ $booking->user->phone ?? $booking->user->email }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-zinc-900 dark:text-white">{{ $booking->vehicle_brand }} {{ $booking->vehicle_type }}</div>
                            <div class="text-xs uppercase text-zinc-400 mt-0.5">{{ $booking->license_plate }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-zinc-900 dark:text-white">{{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}</div>
                            <div class="text-xs text-zinc-400 mt-0.5">{{ \Carbon\Carbon::parse($booking->booking_time)->format('H:i') }} WIB</div>
                        </td>
                        <td class="px-6 py-4">
                            @if($booking->mechanic)
                                <div class="inline-flex items-center gap-1.5">
                                    <div class="w-6 h-6 rounded-full bg-orange-500 flex items-center justify-center text-white text-xs font-bold">
                                        {{ substr($booking->mechanic->name, 0, 1) }}
                                    </div>
                                    <span class="text-sm font-medium text-zinc-700 dark:text-zinc-300">{{ $booking->mechanic->name }}</span>
                                </div>
                            @else
                                <span class="text-xs text-zinc-400 italic">Belum ditugaskan</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-orange-500">
                                Rp {{ number_format($booking->grand_total, 0, ',', '.') }}
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-bold {{ $conf['bg'] }} {{ $conf['text'] }}">
                                {{ $conf['label'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.bookings.show', $booking) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-white bg-orange-500 hover:bg-orange-600 rounded-lg transition-colors">
                                Detail
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Mobile Beautiful List Card View --}}
        <div class="block md:hidden divide-y divide-zinc-100 dark:divide-zinc-800/60">
            @foreach($bookings as $booking)
            @php
                $statusConfig = [
                    'pending'          => ['bg' => 'bg-amber-500/10', 'text' => 'text-amber-500', 'label' => 'Menunggu'],
                    'confirmed'        => ['bg' => 'bg-blue-500/10',   'text' => 'text-blue-500',   'label' => 'Dikonfirmasi'],
                    'pickup_on_the_way'=> ['bg' => 'bg-violet-500/10', 'text' => 'text-violet-500', 'label' => 'Penjemputan'],
                    'vehicle_picked_up'=> ['bg' => 'bg-indigo-500/10', 'text' => 'text-indigo-500', 'label' => 'Motor Dijemput'],
                    'checking'         => ['bg' => 'bg-cyan-500/10',   'text' => 'text-cyan-500',   'label' => 'Pengecekan'],
                    'in_progress'      => ['bg' => 'bg-orange-500/10', 'text' => 'text-orange-500', 'label' => 'Dikerjakan'],
                    'waiting_sparepart'=> ['bg' => 'bg-red-500/10',    'text' => 'text-red-500',    'label' => 'Tung. Sparepart'],
                    'almost_done'      => ['bg' => 'bg-teal-500/10',   'text' => 'text-teal-500',   'label' => 'Hampir Selesai'],
                    'completed'        => ['bg' => 'bg-emerald-500/10','text' => 'text-emerald-500','label' => 'Selesai'],
                    'delivery_on_the_way' => ['bg' => 'bg-purple-500/10','text' => 'text-purple-500','label' => 'Diantar'],
                    'delivered'        => ['bg' => 'bg-emerald-500/10','text' => 'text-emerald-500','label' => 'Terkirim'],
                    'cancelled'        => ['bg' => 'bg-zinc-500/10',   'text' => 'text-zinc-400',   'label' => 'Dibatalkan'],
                ];
                $conf = $statusConfig[$booking->status] ?? $statusConfig['pending'];
            @endphp
            <a href="{{ route('admin.bookings.show', $booking) }}" class="block p-4 hover:bg-zinc-50 dark:hover:bg-zinc-800/10 transition-colors relative">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="font-mono font-bold text-xs text-zinc-900 dark:text-white bg-zinc-100 dark:bg-zinc-800 px-2 py-0.5 rounded-lg border border-zinc-200 dark:border-zinc-700">
                            {{ $booking->booking_code }}
                        </span>
                        <span class="text-[10px] text-zinc-400 dark:text-zinc-500">
                            {{ $booking->created_at->diffForHumans() }}
                        </span>
                    </div>
                    <span class="inline-flex items-center rounded-lg px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider {{ $conf['bg'] }} {{ $conf['text'] }}">
                        {{ $conf['label'] }}
                    </span>
                </div>
                
                <div class="mt-3 grid grid-cols-2 gap-3 text-xs">
                    <div class="min-w-0">
                        <div class="text-[10px] font-bold text-zinc-400 dark:text-zinc-500 uppercase tracking-widest">Pelanggan</div>
                        <div class="font-bold text-zinc-800 dark:text-zinc-200 truncate mt-0.5">{{ $booking->user->name }}</div>
                        <div class="text-[10px] text-zinc-400 dark:text-zinc-500 truncate mt-0.5">{{ $booking->user->phone ?? $booking->user->email }}</div>
                    </div>
                    <div class="min-w-0">
                        <div class="text-[10px] font-bold text-zinc-400 dark:text-zinc-500 uppercase tracking-widest">Kendaraan</div>
                        <div class="font-bold text-zinc-800 dark:text-zinc-200 truncate mt-0.5">{{ $booking->vehicle_brand }} {{ $booking->vehicle_type }}</div>
                        <div class="text-[10px] text-zinc-450 dark:text-zinc-500 uppercase truncate mt-0.5 font-semibold">{{ $booking->license_plate }}</div>
                    </div>
                </div>
                
                <div class="mt-3 pt-3 border-t border-dashed border-zinc-150 dark:border-zinc-800/80 flex items-center justify-between text-xs text-zinc-500 dark:text-zinc-400">
                    <div class="flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-zinc-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <span>{{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }} • {{ \Carbon\Carbon::parse($booking->booking_time)->format('H:i') }}</span>
                    </div>
                    <div class="font-extrabold text-orange-500">
                        Rp {{ number_format($booking->grand_total, 0, ',', '.') }}
                    </div>
                </div>
            </a>
            @endforeach
        </div>
        @endif
    </div>

    {{-- Pagination --}}
    @if(!$bookings->isEmpty())
        <div class="p-2 sm:p-0">
            {{ $bookings->links() }}
        </div>
    @endif
</div>
