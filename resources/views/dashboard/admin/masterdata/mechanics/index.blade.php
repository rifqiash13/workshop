<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-bold text-zinc-900 dark:text-white">Daftar Montir</h2>
            <p class="text-sm text-zinc-500">{{ $mechanics->count() }} montir terdaftar</p>
        </div>
        <a href="{{ route('admin.mechanics.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-orange-500 hover:bg-orange-600 text-white rounded-xl text-sm font-bold transition-colors no-underline">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Montir
        </a>
    </div>

    {{-- Grid Cards --}}
    @if($mechanics->isEmpty())
        <div class="rounded-2xl border border-dashed border-zinc-300 dark:border-zinc-700 p-16 text-center">
            <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-orange-50 text-orange-500">
                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </div>
            <p class="font-semibold text-zinc-600 dark:text-zinc-400">Belum ada montir</p>
            <p class="text-sm text-zinc-400 mt-1">Tambahkan data montir bengkel Anda</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($mechanics as $mechanic)
            <div class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 {{ !$mechanic->is_active ? 'opacity-60' : '' }}">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-orange-400 to-red-500 flex items-center justify-center text-white text-lg font-black shadow-sm">
                            {{ substr($mechanic->name, 0, 1) }}
                        </div>
                        <div>
                            <div class="font-bold text-zinc-900 dark:text-white">{{ $mechanic->name }}</div>
                            <div class="text-xs text-zinc-500">{{ $mechanic->specialization ?? 'Montir Umum' }}</div>
                        </div>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $mechanic->is_active ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400' : 'bg-zinc-100 text-zinc-500 dark:bg-zinc-800' }}">
                        {{ $mechanic->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
                <div class="space-y-1.5 text-sm">
                    @if($mechanic->phone)
                        <div class="flex items-center gap-2 text-zinc-500">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            {{ $mechanic->phone }}
                        </div>
                    @endif
                    <div class="flex items-center gap-2 text-zinc-500">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        {{ $mechanic->bookings_count }} Booking Dikerjakan
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-zinc-100 dark:border-zinc-800 flex gap-2">
                    <a href="{{ route('admin.mechanics.edit', $mechanic->id) }}" class="flex-1 py-2 text-center text-xs font-bold border border-zinc-200 dark:border-zinc-700 text-zinc-600 dark:text-zinc-400 hover:border-orange-400 hover:text-orange-500 rounded-xl transition-colors no-underline">Edit</a>
                    <form method="POST" action="{{ route('admin.mechanics.destroy', $mechanic) }}">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('Nonaktifkan montir ini?')" class="px-4 py-2 w-full text-xs font-bold border border-red-200 text-red-500 hover:bg-red-50 rounded-xl transition-colors">Nonaktifkan</button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
