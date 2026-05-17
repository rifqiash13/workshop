<div class="space-y-6">

    {{-- Filter & Search Bar --}}
    <div class="rounded-2xl border border-zinc-200 bg-white p-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        <form method="GET" action="{{ route('admin.bookings') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode, pelanggan, plat nomor..." class="w-full pl-9 pr-4 py-2.5 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white transition-all">
            </div>
            <select name="status" class="px-3 py-2.5 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white transition-all">
                <option value="">Semua Status</option>
                <option value="pending"        {{ request('status') === 'pending'        ? 'selected' : '' }}>Menunggu</option>
                <option value="confirmed"      {{ request('status') === 'confirmed'      ? 'selected' : '' }}>Dikonfirmasi</option>
                <option value="in_progress"    {{ request('status') === 'in_progress'    ? 'selected' : '' }}>Dikerjakan</option>
                <option value="waiting_sparepart" {{ request('status') === 'waiting_sparepart' ? 'selected' : '' }}>Menunggu Sparepart</option>
                <option value="almost_done"    {{ request('status') === 'almost_done'    ? 'selected' : '' }}>Hampir Selesai</option>
                <option value="completed"      {{ request('status') === 'completed'      ? 'selected' : '' }}>Selesai</option>
                <option value="cancelled"      {{ request('status') === 'cancelled'      ? 'selected' : '' }}>Dibatalkan</option>
            </select>
            <input type="date" name="date" value="{{ request('date') }}" class="px-3 py-2.5 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white transition-all">
            <button type="submit" class="px-5 py-2.5 bg-orange-500 hover:bg-orange-600 text-white rounded-xl text-sm font-semibold transition-colors shrink-0">Filter</button>
            @if(request()->hasAny(['search', 'status', 'date']))
                <a href="{{ route('admin.bookings') }}" class="px-4 py-2.5 border border-zinc-200 text-zinc-600 hover:bg-zinc-50 rounded-xl text-sm font-semibold transition-colors shrink-0 dark:border-zinc-700 dark:text-zinc-400">Reset</a>
            @endif
        </form>
    </div>

    {{-- Status Summary Chips --}}
    <div class="flex flex-wrap gap-2">
        @php
            $chips = [
                'pending'          => ['label' => 'Menunggu',    'color' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400'],
                'confirmed'        => ['label' => 'Dikonfirmasi','color' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400'],
                'in_progress'      => ['label' => 'Dikerjakan',  'color' => 'bg-orange-100 text-orange-700 dark:bg-orange-900/30 dark:text-orange-400'],
                'completed'        => ['label' => 'Selesai',     'color' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400'],
                'cancelled'        => ['label' => 'Dibatalkan',  'color' => 'bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400'],
            ];
        @endphp
        @foreach($chips as $key => $chip)
            @if(($statusCounts[$key] ?? 0) > 0)
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold {{ $chip['color'] }}">
                {{ $chip['label'] }}
                <span class="bg-white/50 rounded-full px-1.5 py-0.5 text-xs font-black">{{ $statusCounts[$key] }}</span>
            </span>
            @endif
        @endforeach
    </div>

    {{-- Bookings Table --}}
    <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        @if($bookings->isEmpty())
            <div class="p-16 text-center">
                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-orange-50 text-orange-500">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <p class="font-semibold text-zinc-700 dark:text-zinc-300">Tidak ada booking ditemukan</p>
                <p class="text-sm text-zinc-500 mt-1">Coba ubah filter atau kata kunci pencarian</p>
            </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-zinc-600 dark:text-zinc-400 block md:table md:min-w-[1100px]">
                <thead class="hidden md:table-header-group bg-zinc-50 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:bg-zinc-800/50 dark:text-zinc-500">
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
                <tbody class="block md:table-row-group divide-y divide-zinc-100 dark:divide-zinc-800">
                    @foreach($bookings as $booking)
                    @php
                        $statusConfig = [
                            'pending'          => ['bg' => 'bg-amber-50 dark:bg-amber-900/20',   'text' => 'text-amber-600 dark:text-amber-400',   'label' => 'Menunggu'],
                            'confirmed'        => ['bg' => 'bg-blue-50 dark:bg-blue-900/20',     'text' => 'text-blue-600 dark:text-blue-400',     'label' => 'Dikonfirmasi'],
                            'pickup_on_the_way'=> ['bg' => 'bg-violet-50 dark:bg-violet-900/20', 'text' => 'text-violet-600 dark:text-violet-400', 'label' => 'Penjemputan'],
                            'vehicle_picked_up'=> ['bg' => 'bg-indigo-50 dark:bg-indigo-900/20', 'text' => 'text-indigo-600 dark:text-indigo-400', 'label' => 'Motor Dijemput'],
                            'checking'         => ['bg' => 'bg-cyan-50 dark:bg-cyan-900/20',     'text' => 'text-cyan-600 dark:text-cyan-400',     'label' => 'Pengecekan'],
                            'in_progress'      => ['bg' => 'bg-orange-50 dark:bg-orange-900/20', 'text' => 'text-orange-600 dark:text-orange-400', 'label' => 'Dikerjakan'],
                            'waiting_sparepart'=> ['bg' => 'bg-red-50 dark:bg-red-900/20',       'text' => 'text-red-600 dark:text-red-400',       'label' => 'Tung. Sparepart'],
                            'almost_done'      => ['bg' => 'bg-teal-50 dark:bg-teal-900/20',     'text' => 'text-teal-600 dark:text-teal-400',     'label' => 'Hampir Selesai'],
                            'completed'        => ['bg' => 'bg-emerald-50 dark:bg-emerald-900/20','text' => 'text-emerald-600 dark:text-emerald-400','label' => 'Selesai'],
                            'delivery_on_the_way' => ['bg' => 'bg-purple-50 dark:bg-purple-900/20','text' => 'text-purple-600 dark:text-purple-400','label' => 'Diantar'],
                            'delivered'        => ['bg' => 'bg-emerald-50 dark:bg-emerald-900/20','text' => 'text-emerald-600 dark:text-emerald-400','label' => 'Terkirim'],
                            'cancelled'        => ['bg' => 'bg-zinc-100 dark:bg-zinc-800',       'text' => 'text-zinc-500 dark:text-zinc-400',     'label' => 'Dibatalkan'],
                        ];
                        $conf = $statusConfig[$booking->status] ?? $statusConfig['pending'];
                    @endphp
                    <tr class="flex flex-col md:table-row hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors p-4 md:p-0 relative">
                        <td class="block md:table-cell px-2 py-3 md:px-6 md:py-4 border-b md:border-none border-zinc-100 dark:border-zinc-800/50">
                            <div class="font-bold text-zinc-900 dark:text-white font-mono text-xs">{{ $booking->booking_code }}</div>
                            <div class="text-xs text-zinc-400 mt-0.5">{{ $booking->created_at->diffForHumans() }}</div>
                        </td>
                        <td class="flex justify-between items-center md:table-cell px-2 py-3 md:px-6 md:py-4 border-b md:border-none border-zinc-100 dark:border-zinc-800/50">
                            <span class="md:hidden text-xs font-bold text-zinc-500 uppercase tracking-widest">Pelanggan:</span>
                            <div class="text-right md:text-left">
                                <div class="font-medium text-zinc-900 dark:text-white">{{ $booking->user->name }}</div>
                                <div class="text-xs text-zinc-400">{{ $booking->user->phone ?? $booking->user->email }}</div>
                            </div>
                        </td>
                        <td class="flex justify-between items-center md:table-cell px-2 py-3 md:px-6 md:py-4 border-b md:border-none border-zinc-100 dark:border-zinc-800/50">
                            <span class="md:hidden text-xs font-bold text-zinc-500 uppercase tracking-widest">Kendaraan:</span>
                            <div class="text-right md:text-left">
                                <div class="font-medium text-zinc-900 dark:text-white">{{ $booking->vehicle_brand }} {{ $booking->vehicle_type }}</div>
                                <div class="text-xs uppercase text-zinc-400">{{ $booking->license_plate }}</div>
                            </div>
                        </td>
                        <td class="flex justify-between items-center md:table-cell px-2 py-3 md:px-6 md:py-4 border-b md:border-none border-zinc-100 dark:border-zinc-800/50">
                            <span class="md:hidden text-xs font-bold text-zinc-500 uppercase tracking-widest">Jadwal:</span>
                            <div class="text-right md:text-left">
                                <div class="font-medium text-zinc-900 dark:text-white">{{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}</div>
                                <div class="text-xs text-zinc-400">{{ \Carbon\Carbon::parse($booking->booking_time)->format('H:i') }} WIB</div>
                            </div>
                        </td>
                        <td class="flex justify-between items-center md:table-cell px-2 py-3 md:px-6 md:py-4 border-b md:border-none border-zinc-100 dark:border-zinc-800/50">
                            <span class="md:hidden text-xs font-bold text-zinc-500 uppercase tracking-widest">Montir:</span>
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
                        <td class="flex justify-between items-center md:table-cell px-2 py-3 md:px-6 md:py-4 border-b md:border-none border-zinc-100 dark:border-zinc-800/50">
                            <span class="md:hidden text-xs font-bold text-zinc-500 uppercase tracking-widest">Total:</span>
                            <div class="font-bold text-orange-500">
                                Rp {{ number_format($booking->grand_total, 0, ',', '.') }}
                            </div>
                        </td>
                        <td class="flex justify-between items-center md:table-cell px-2 py-3 md:px-6 md:py-4 md:text-center border-b md:border-none border-zinc-100 dark:border-zinc-800/50">
                            <span class="md:hidden text-xs font-bold text-zinc-500 uppercase tracking-widest">Status:</span>
                            <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-bold {{ $conf['bg'] }} {{ $conf['text'] }}">
                                {{ $conf['label'] }}
                            </span>
                        </td>
                        <td class="flex justify-end items-center md:table-cell px-2 py-3 md:px-6 md:py-4 text-right mt-2 md:mt-0">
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
        <div class="border-t border-zinc-100 dark:border-zinc-800 p-4">
            {{ $bookings->links() }}
        </div>
        @endif
    </div>
</div>
