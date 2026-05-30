<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-base sm:text-lg md:text-xl font-black tracking-tight text-zinc-900 dark:text-white">Daftar Montir & Teknisi</h2>
            <p class="text-xs sm:text-sm text-zinc-505">{{ $mechanics->count() }} montir terdaftar dalam tim</p>
        </div>
        <a href="{{ route('admin.hrm.mechanics.create') }}" class="inline-flex items-center justify-center gap-1.5 px-5 py-2.5 bg-[#FF5C1A] hover:bg-[#FF7A3D] text-zinc-900 dark:text-white rounded-2xl text-xs font-bold transition-all active:scale-95 no-underline w-fit shadow-[0_4px_16px_rgba(255,92,26,0.3)]">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Tambah Montir
        </a>
    </div>

    {{-- Grid Cards --}}
    @if($mechanics->isEmpty())
        <div class="rounded-[24px] border border-dashed border-zinc-300 dark:border-zinc-700 p-16 text-center">
            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-orange-50 text-[#FF5C1A] dark:bg-orange-950/40 dark:text-orange-400">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </div>
            <p class="font-extrabold text-sm text-zinc-700 dark:text-zinc-300">Belum ada montir</p>
            <p class="text-xs text-zinc-450 mt-1 max-w-xs mx-auto">Tambahkan data montir bengkel Anda untuk melayani order service secara profesional.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 sm:gap-5">
            @foreach($mechanics as $mechanic)
            <div class="rounded-2xl border border-zinc-200 bg-white p-4 sm:p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 {{ !$mechanic->is_active ? 'opacity-65' : '' }} flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between gap-3 mb-3.5">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="h-12 w-12 rounded-2xl bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] text-zinc-900 dark:text-white flex items-center justify-center font-black text-xl shadow-lg shadow-[#FF5C1A]/20">
                                {{ substr($mechanic->name ?: $mechanic->email, 0, 1) }}
                            </div>
                            <div class="min-w-0">
                                <h3 class="font-black text-sm sm:text-base text-zinc-900 dark:text-white truncate pr-2">
                                    {{ $mechanic->name ?: $mechanic->email }}
                                </h3>
                                <div class="text-[11px] sm:text-xs text-zinc-500 dark:text-zinc-400 truncate">{{ $mechanic->specialization ?? 'Montir Umum' }}</div>
                            </div>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[9px] sm:text-[10px] font-black uppercase tracking-wider shrink-0 {{ $mechanic->is_active ? 'bg-emerald-50 text-emerald-600 dark:bg-emerald-950 dark:text-emerald-450' : 'bg-zinc-150 text-zinc-500 dark:bg-zinc-800' }}">
                            {{ $mechanic->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                    <div class="space-y-2 text-xs sm:text-sm text-zinc-505/90 dark:text-zinc-400/90 pt-1">
                        @if($mechanic->phone)
                            <div class="flex items-center gap-2">
                                <svg class="h-3.5 w-3.5 text-zinc-500 dark:text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                <span class="font-medium">{{ $mechanic->phone }}</span>
                            </div>
                        @endif
                        <div class="flex items-center gap-2">
                            <svg class="h-3.5 w-3.5 text-zinc-500 dark:text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            <span class="font-medium">{{ $mechanic->bookings_count }} Booking Dikerjakan</span>
                        </div>
                    </div>
                </div>
                <div class="mt-4 pt-3.5 border-t border-dashed border-zinc-150 dark:border-zinc-800 flex items-center gap-2">
                    <a href="{{ route('admin.hrm.mechanics.edit', $mechanic->id) }}" class="flex-1 py-2 text-center text-[11px] font-bold border border-zinc-200 dark:border-zinc-700 text-zinc-650 dark:text-zinc-300 hover:border-orange-500 hover:text-orange-655 rounded-xl transition-all no-underline">Edit</a>
                    <form method="POST" action="{{ route('admin.hrm.mechanics.toggle', $mechanic) }}" class="flex-1">
                        @csrf
                        <button type="submit" x-data @click.prevent="$dispatch('open-confirm', { message: '{{ $mechanic->is_active ? 'Nonaktifkan' : 'Aktifkan' }} montir ini?', form: $el.closest('form') })" class="w-full py-2 text-[11px] font-bold border {{ $mechanic->is_active ? 'border-amber-200 text-amber-500 hover:bg-amber-50 dark:border-amber-900/30 dark:hover:bg-amber-950/20' : 'border-emerald-200 text-emerald-500 hover:bg-emerald-50 dark:border-emerald-900/30 dark:hover:bg-emerald-950/20' }} rounded-xl transition-all bg-transparent">
                            {{ $mechanic->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.hrm.mechanics.destroy', $mechanic) }}" class="flex-1">
                        @csrf @method('DELETE')
                        <button type="submit" x-data @click.prevent="$dispatch('open-confirm', { message: 'Hapus permanen data montir ini?', form: $el.closest('form') })" class="w-full py-2 text-[11px] font-bold border border-red-150 text-red-500 hover:bg-red-50 dark:border-red-900/30 dark:hover:bg-red-950/20 rounded-xl transition-all bg-transparent">Hapus</button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
