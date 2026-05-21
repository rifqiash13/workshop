<div class="w-full max-w-full box-border">
    <div class="flex items-center justify-between mb-5">
        <div class="text-sm font-bold text-zinc-550 dark:text-zinc-400">Total Pelanggan Terdaftar: {{ $customers->count() }}</div>
    </div>

    <div class="rounded-3xl border border-zinc-200 bg-white shadow-sm dark:border-white/10 dark:bg-zinc-900 overflow-hidden">
        {{-- Desktop Table View --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-zinc-100 dark:border-white/5 bg-zinc-50/50 dark:bg-white/[0.02]">
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Pelanggan</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Kontak</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Daftar Kendaraan</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400 text-center">Total Kunjungan / Booking</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400 text-right">Total Transaksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-white/5">
                    @forelse($customers as $c)
                        <tr class="hover:bg-zinc-50/50 dark:hover:bg-white/[0.01] transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if($c->avatar_url)
                                        <img src="{{ $c->avatar_url }}" alt="{{ $c->name }}" referrerpolicy="no-referrer" class="h-10 w-10 shrink-0 rounded-2xl object-cover border border-zinc-100 dark:border-white/5 shadow-sm">
                                    @else
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] text-xs font-bold text-white shadow-sm">
                                            {{ $c->initials() }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="text-sm font-bold text-zinc-900 dark:text-white">{{ $c->name }}</div>
                                        <div class="text-xs text-zinc-500 dark:text-zinc-400">Member sejak {{ $c->created_at->format('d M Y') }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-zinc-900 dark:text-white">{{ $c->email }}</div>
                                <div class="text-xs text-zinc-500 dark:text-zinc-400">{{ $c->phone ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @if(empty($c->vehicles))
                                    <span class="text-xs text-zinc-400 dark:text-zinc-600">Belum mendaftarkan kendaraan</span>
                                @else
                                    <div class="flex flex-wrap gap-1.5 max-w-[320px]">
                                        @foreach($c->vehicles as $vehicle)
                                            <span class="inline-flex items-center rounded-xl bg-orange-50 dark:bg-orange-500/10 border border-orange-100 dark:border-orange-500/10 text-orange-700 dark:text-orange-400 px-2 py-0.5 text-[11px] font-semibold">
                                                {{ $vehicle }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center text-sm font-bold text-zinc-900 dark:text-white">
                                {{ $c->bookings_count }}x
                            </td>
                            <td class="px-6 py-4 text-right text-sm font-black text-emerald-600 dark:text-[#4ade80]">
                                Rp {{ number_format($c->total_spent, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-zinc-450 dark:text-zinc-600">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <svg class="h-8 w-8 text-zinc-300 dark:text-zinc-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.109A2.31 2.31 0 0 1 12.69 21.5a2.31 2.31 0 0 1-2.31-2.263v-.11a9.308 9.308 0 0 0-2.622-.372 9.325 9.325 0 0 0-4.122.951 4.125 4.125 0 0 0 7.533 2.493M10.5 19.128v-.003c0-1.113.285-2.16.786-3.07M11.25 15.6a8.25 8.25 0 1 1 1.5 0M9.55 12.6h.008v.008H9.55v-.008Zm0-.008a.6.6 0 1 1 0 1.2.6.6 0 0 1 0-1.2Zm3 0h.008v.008h-.008v-.008Zm0-.008a.6.6 0 1 1 0 1.2.6.6 0 0 1 0-1.2Z" />
                                    </svg>
                                    <span class="text-sm font-semibold">Belum ada data pelanggan terdaftar</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile View --}}
        <div class="block md:hidden divide-y divide-zinc-150/80 dark:divide-zinc-800/60">
            @forelse($customers as $c)
                <div class="p-4 flex flex-col gap-3 hover:bg-zinc-50/50 dark:hover:bg-zinc-850/10 transition-colors">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            @if($c->avatar_url)
                                <img src="{{ $c->avatar_url }}" alt="{{ $c->name }}" referrerpolicy="no-referrer" class="h-10 w-10 shrink-0 rounded-xl object-cover border border-zinc-100 dark:border-white/5 shadow-sm">
                            @else
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] text-xs font-black text-white shadow-sm">
                                    {{ $c->initials() }}
                                </div>
                            @endif
                            <div class="min-w-0">
                                <div class="font-extrabold text-sm text-zinc-900 dark:text-white truncate">{{ $c->name }}</div>
                                <div class="text-[10px] text-zinc-550 dark:text-zinc-400">Sejak {{ $c->created_at->format('d M Y') }}</div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-xs font-bold text-[#FF5C1A]">{{ $c->bookings_count }}x Kunjungan</div>
                        </div>
                    </div>
                    
                    <div class="space-y-1 bg-zinc-50 dark:bg-white/[0.02] p-2.5 rounded-xl border border-zinc-100 dark:border-white/5">
                        <div class="text-xs text-zinc-550 dark:text-zinc-400 font-medium">
                            <span class="font-semibold text-zinc-700 dark:text-zinc-300">Email:</span> {{ $c->email }}
                        </div>
                        <div class="text-xs text-zinc-550 dark:text-zinc-400 font-medium">
                            <span class="font-semibold text-zinc-700 dark:text-zinc-300">Telp:</span> {{ $c->phone ?? '-' }}
                        </div>
                        @if(!empty($c->vehicles))
                            <div class="text-xs text-zinc-550 dark:text-zinc-400 font-medium mt-1">
                                <span class="font-semibold text-zinc-700 dark:text-zinc-300 block mb-1">Daftar Motor:</span>
                                <div class="flex flex-wrap gap-1">
                                    @foreach($c->vehicles as $vehicle)
                                        <span class="inline-block bg-orange-50 dark:bg-orange-500/10 text-orange-700 dark:text-orange-400 rounded-lg px-1.5 py-0.5 text-[10px] font-semibold border border-orange-100 dark:border-transparent">
                                            {{ $vehicle }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                    
                    <div class="flex items-center justify-between border-t border-dashed border-zinc-150/70 dark:border-zinc-800/80 pt-2.5 mt-0.5">
                        <div class="text-[11px] font-bold text-zinc-400 dark:text-zinc-500 uppercase tracking-wider">Total Belanja</div>
                        <div class="text-sm font-black text-emerald-600 dark:text-[#4ade80]">
                            Rp {{ number_format($c->total_spent, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-zinc-450 dark:text-zinc-650">
                    Belum ada data pelanggan terdaftar
                </div>
            @endforelse
        </div>
    </div>
</div>
