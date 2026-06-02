<div x-data="{
    searchQuery: new URLSearchParams(window.location.search).get('search') || '',
    deleteTarget: null,
    confirmDelete(id, name) {
        this.deleteTarget = { id, name };
        this.$dispatch('open-modal','rack-delete-confirm');
    }
}" class="space-y-6 sm:space-y-8 animate-in fade-in duration-700">

    {{-- Stats --}}
    <div class="grid grid-cols-2 gap-3.5 md:gap-5 lg:grid-cols-4">
        {{-- Card 1: Total Rak --}}
        <div class="dashboard-card relative overflow-hidden md:rounded-[28px] p-3.5 sm:p-5 flex flex-col justify-between">
            <div>
                <p class="text-[9px] min-[360px]:text-[10px] sm:text-xs font-black uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Total Rak</p>
                <h3 class="mt-1 text-xl sm:text-2xl md:text-4xl font-extrabold text-zinc-900 dark:text-white">{{ $racks->count() }}</h3>
            </div>
            <div class="mt-2.5 sm:mt-4 text-[9px] min-[360px]:text-[10px] sm:text-xs font-bold text-zinc-500">Unit Penyimpanan</div>
        </div>

        {{-- Card 2: Rak Aktif --}}
        <div class="dashboard-card relative overflow-hidden md:rounded-[28px] p-3.5 sm:p-5 flex flex-col justify-between">
            <div>
                <p class="text-[9px] min-[360px]:text-[10px] sm:text-xs font-black uppercase tracking-wider text-emerald-500">Rak Aktif</p>
                <h3 class="mt-1 text-xl sm:text-2xl md:text-4xl font-extrabold text-zinc-900 dark:text-white">{{ $racks->where('is_active', true)->count() }}</h3>
            </div>
            <div class="mt-2.5 sm:mt-4 text-[9px] min-[360px]:text-[10px] sm:text-xs font-bold text-emerald-600">Siap Digunakan</div>
        </div>

        {{-- Card 3: Total Item --}}
        <div class="dashboard-card relative overflow-hidden md:rounded-[28px] p-3.5 sm:p-5 flex flex-col justify-between">
            <div>
                <p class="text-[9px] min-[360px]:text-[10px] sm:text-xs font-black uppercase tracking-wider text-orange-500">Total Item</p>
                <h3 class="mt-1 text-xl sm:text-2xl md:text-4xl font-extrabold text-zinc-900 dark:text-white">{{ $racks->sum('spareparts_count') }}</h3>
            </div>
            <div class="mt-2.5 sm:mt-4 text-[9px] min-[360px]:text-[10px] sm:text-xs font-bold text-orange-600">Jenis Sparepart</div>
        </div>

        {{-- Card 4: Tambah Rak --}}
        <a href="{{ route('admin.racks.create') }}" class="group relative flex flex-col justify-center items-center rounded-2xl md:rounded-[28px] border-2 border-dashed border-zinc-200 dark:border-zinc-700 bg-zinc-50/50 dark:bg-zinc-800/30 p-3.5 sm:p-5 transition-all hover:border-orange-500 hover:bg-orange-50 dark:hover:border-orange-500/50 dark:hover:bg-orange-500/10 active:scale-95 no-underline">
            <div class="flex h-10 w-10 sm:h-12 sm:w-12 items-center justify-center rounded-full bg-zinc-100 dark:bg-zinc-800 text-zinc-500 dark:text-zinc-400 group-hover:bg-orange-100 group-hover:text-orange-600 dark:group-hover:bg-orange-500/20 dark:group-hover:text-orange-400 transition-colors">
                <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            </div>
            <div class="mt-3 sm:mt-4 text-center">
                <div class="text-xs sm:text-sm font-extrabold text-zinc-900 dark:text-white group-hover:text-orange-600 dark:group-hover:text-orange-400 transition-colors">Tambah Rak</div>
                <div class="mt-0.5 text-[9px] min-[360px]:text-[10px] sm:text-xs font-bold text-zinc-500 dark:text-zinc-400">Tata Letak Baru</div>
            </div>
        </a>
    </div>

    {{-- Search --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="relative w-full sm:max-w-xs">
            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400 dark:text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" x-model="searchQuery" placeholder="Cari rak..." class="w-full rounded-xl border border-zinc-200 bg-white py-2 pl-9 pr-4 text-xs sm:text-sm font-medium text-zinc-900 placeholder-zinc-400 outline-none transition-all focus:border-orange-500 focus:ring-1 focus:ring-orange-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white dark:placeholder-zinc-500">
        </div>
        <span class="text-xs sm:text-sm font-medium text-zinc-500 dark:text-zinc-400">{{ $racks->count() }} rak terdaftar</span>
    </div>

    {{-- Racks Grid --}}
    @if($racks->isEmpty())
        <div class="flex flex-col items-center justify-center rounded-[32px] border-2 border-dashed border-zinc-200 py-16 px-4 text-center dark:border-zinc-700">
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-zinc-100 dark:bg-zinc-800">
                <svg class="h-6 w-6 text-zinc-500 dark:text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8l1 12a2 2 0 002 2h8a2 2 0 002-2L19 8m-9 4h4"/></svg>
            </div>
            <h3 class="mt-4 text-sm sm:text-base font-bold text-zinc-700 dark:text-zinc-300">Belum ada rak terdaftar</h3>
            <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400 max-w-xs">Tambahkan rak pertama untuk mulai mengorganisir sparepart.</p>
            <a href="{{ route('admin.racks.create') }}" class="mt-4 inline-flex rounded-xl bg-orange-600 px-5 py-2.5 text-xs font-bold text-zinc-900 dark:text-white transition hover:bg-orange-700 no-underline">Tambah Rak Pertama</a>
        </div>
    @else
        <div class="grid grid-cols-1 gap-3.5 sm:gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach($racks as $rack)
                <div x-show="searchQuery === '' || '{{ strtolower($rack->name . ' ' . $rack->code) }}'.includes(searchQuery.toLowerCase())"
                    class="dashboard-card group relative overflow-hidden sm:rounded-[32px] hover:shadow-lg">

                    {{-- Accent bar --}}
                    <div class="h-1 w-full {{ $rack->is_active ? 'bg-gradient-to-r from-orange-500 to-orange-400' : 'bg-zinc-200 dark:bg-zinc-700' }}"></div>

                    <div class="p-4 sm:p-6">
                        {{-- Header --}}
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="flex h-10 w-10 sm:h-12 sm:w-12 flex-shrink-0 items-center justify-center rounded-xl sm:rounded-2xl bg-zinc-100 dark:bg-zinc-800">
                                    <svg class="h-5 w-5 sm:h-6 sm:w-6 text-zinc-650 dark:text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8l1 12a2 2 0 002 2h8a2 2 0 002-2L19 8m-9 4h4"/></svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <h3 class="font-extrabold text-sm sm:text-base text-zinc-900 dark:text-white line-clamp-2 leading-tight">{{ $rack->name }}</h3>
                                    <code class="text-[9px] sm:text-[10px] font-bold tracking-widest text-orange-500 truncate block mt-0.5">{{ $rack->code }}</code>
                                </div>
                            </div>
                            
                            <div class="flex gap-1 sm:gap-1.5 shrink-0">
                                <a href="{{ route('admin.racks.edit', $rack->id) }}" class="flex h-7.5 w-7.5 sm:h-8 sm:w-8 items-center justify-center rounded-lg sm:rounded-xl bg-blue-50 text-blue-600 transition hover:bg-blue-600 hover:text-zinc-900 dark:text-white dark:bg-blue-900/20 dark:text-blue-400 no-underline">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </a>
                                <button @click="confirmDelete({{ $rack->id }}, '{{ addslashes($rack->name) }}')" class="flex h-7.5 w-7.5 sm:h-8 sm:w-8 items-center justify-center rounded-lg sm:rounded-xl bg-red-50 text-red-600 transition hover:bg-red-600 hover:text-zinc-900 dark:text-white dark:bg-red-900/20 dark:text-red-400">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </div>

                        {{-- Position Info --}}
                        <div class="mt-4 grid grid-cols-2 gap-2">
                            <div class="rounded-xl bg-zinc-50 p-2.5 text-center dark:bg-zinc-800">
                                <p class="text-[9px] font-black uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Kolom</p>
                                <p class="mt-0.5 text-sm sm:text-base font-extrabold text-zinc-900 dark:text-white">{{ strtoupper($rack->column) }}</p>
                            </div>
                            <div class="rounded-xl bg-zinc-50 p-2.5 text-center dark:bg-zinc-800">
                                <p class="text-[9px] font-black uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Tingkat</p>
                                <p class="mt-0.5 text-sm sm:text-base font-extrabold text-zinc-900 dark:text-white">{{ $rack->level }}</p>
                            </div>
                        </div>

                        {{-- Status & Items --}}
                        <div class="mt-4 flex items-center justify-between gap-2 border-t border-dashed border-zinc-150/80 dark:border-zinc-800/40 pt-3">
                            <span class="text-[10px] sm:text-xs font-bold text-zinc-450">{{ $rack->spareparts_count }} item tersimpan</span>
                            <span class="rounded-full px-2.5 py-0.5 text-[9px] font-black uppercase tracking-wider {{ $rack->is_active ? 'bg-emerald-50 text-emerald-600 dark:bg-emerald-900/20 dark:text-emerald-400' : 'bg-zinc-100 text-zinc-500 dark:text-zinc-400 dark:bg-zinc-800' }}">
                                {{ $rack->is_active ? '● Aktif' : '○ Nonaktif' }}
                            </span>
                        </div>

                        <div class="mt-4 pt-1">
                            <a href="{{ route('admin.racks.show', $rack->id) }}" class="flex w-full items-center justify-center gap-1.5 rounded-xl border border-zinc-200 bg-white py-2 text-xs sm:text-sm font-semibold text-zinc-700 transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-700 no-underline">
                                <span>Lihat Detail</span>
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Delete Modal --}}
    <x-ui.modal name="rack-delete-confirm" icon="trash" accent="red" maxWidth="sm">
        <x-slot:body>
            <h3 class="text-lg font-bold text-zinc-900 dark:text-white">Hapus Rak?</h3>
            <p class="mt-1 text-sm text-zinc-500">Rak <strong x-text="deleteTarget?.name" class="text-zinc-800 dark:text-zinc-200"></strong> akan dihapus. Perhatian: Anda hanya bisa menghapus rak jika kosong.</p>
        </x-slot:body>
        <x-slot:footer>
            <button type="button" @click="$dispatch('close-modal','rack-delete-confirm')" class="rounded-xl border border-zinc-200 bg-white px-5 py-2.5 text-sm font-semibold text-zinc-650 transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300">Batal</button>
            <form :action="`/admin/racks/${deleteTarget?.id}`" method="POST">
                @csrf @method('DELETE')
                <button type="submit" class="flex items-center gap-2 rounded-xl bg-red-600 px-6 py-2.5 text-sm font-semibold text-zinc-900 dark:text-white transition hover:bg-red-700 active:scale-95">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    Ya, Hapus
                </button>
            </form>
        </x-slot:footer>
    </x-ui.modal>

    <style>
        [x-cloak] { display: none !important; }
        @keyframes fade-in { from { opacity: 0; } to { opacity: 1; } }
        .animate-in { animation: fade-in 0.5s ease-out forwards; }
    </style>
</div>
