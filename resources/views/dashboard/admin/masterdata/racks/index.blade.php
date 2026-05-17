<div x-data="{
    searchQuery: '',
    deleteTarget: null,
    confirmDelete(id, name) {
        this.deleteTarget = { id, name };
        this.$dispatch('open-modal','rack-delete-confirm');
    }
}" class="space-y-8 animate-in fade-in duration-700">

    @if(session('success'))
        <div class="flex items-center gap-3 rounded-2xl border border-emerald-500/20 bg-emerald-500/10 px-5 py-4 text-sm font-semibold text-emerald-700 dark:text-emerald-400">
            <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="flex flex-col gap-1 rounded-2xl border border-red-500/20 bg-red-500/10 px-5 py-4 text-sm font-semibold text-red-700 dark:text-red-400">
            <div class="flex items-center gap-3">
                <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    {{-- Stats --}}
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        <div class="relative overflow-hidden rounded-[28px] border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400">Total Rak</p>
            <h3 class="mt-2 text-4xl font-black text-zinc-900 dark:text-white">{{ $racks->count() }}</h3>
            <div class="mt-3 text-xs font-bold text-zinc-500">Unit Penyimpanan</div>
        </div>
        <div class="relative overflow-hidden rounded-[28px] border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-emerald-500">Rak Aktif</p>
            <h3 class="mt-2 text-4xl font-black text-zinc-900 dark:text-white">{{ $racks->where('is_active', true)->count() }}</h3>
            <div class="mt-3 text-xs font-bold text-emerald-600">Siap Digunakan</div>
        </div>
        <div class="relative overflow-hidden rounded-[28px] border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-orange-500">Total Item</p>
            <h3 class="mt-2 text-4xl font-black text-zinc-900 dark:text-white">{{ $racks->sum('spareparts_count') }}</h3>
            <div class="mt-3 text-xs font-bold text-orange-600">Jenis Sparepart</div>
        </div>
        <div class="flex flex-col justify-center">
            <a href="{{ route('admin.racks.create') }}" class="group flex h-full items-center justify-center gap-3 overflow-hidden rounded-[28px] bg-zinc-900 p-6 transition hover:bg-orange-600 active:scale-95 dark:bg-white no-underline">
                <svg class="h-7 w-7 text-white dark:text-zinc-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span class="text-sm font-black uppercase tracking-widest text-white dark:text-zinc-900">Tambah Rak</span>
            </a>
        </div>
    </div>

    {{-- Search --}}
    <div class="flex items-center gap-4">
        <div class="relative flex-1 max-w-sm">
            <svg class="absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" x-model="searchQuery" placeholder="Cari rak..." class="w-full rounded-2xl border border-zinc-200 bg-white py-2.5 pl-11 pr-4 text-sm font-medium outline-none focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-900">
        </div>
        <span class="text-sm text-zinc-400">{{ $racks->count() }} rak terdaftar</span>
    </div>

    {{-- Racks Grid --}}
    @if($racks->isEmpty())
        <div class="flex flex-col items-center justify-center rounded-[40px] border-2 border-dashed border-zinc-200 py-24 text-center dark:border-zinc-700">
            <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-zinc-100 dark:bg-zinc-800">
                <svg class="h-8 w-8 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8l1 12a2 2 0 002 2h8a2 2 0 002-2L19 8m-9 4h4"/></svg>
            </div>
            <h3 class="mt-4 text-lg font-bold text-zinc-700 dark:text-zinc-300">Belum ada rak terdaftar</h3>
            <p class="mt-1 text-sm text-zinc-400">Tambahkan rak pertama untuk mulai mengorganisir sparepart.</p>
            <a href="{{ route('admin.racks.create') }}" class="mt-6 inline-flex rounded-2xl bg-orange-600 px-6 py-3 text-sm font-bold text-white transition hover:bg-orange-700 no-underline">Tambah Rak Pertama</a>
        </div>
    @else
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach($racks as $rack)
                <div x-show="searchQuery === '' || '{{ strtolower($rack->name . ' ' . $rack->code) }}'.includes(searchQuery.toLowerCase())"
                    class="group relative overflow-hidden rounded-[32px] border border-zinc-200 bg-white shadow-sm transition hover:shadow-lg dark:border-zinc-800 dark:bg-zinc-900">

                    {{-- Accent bar --}}
                    <div class="h-1 w-full {{ $rack->is_active ? 'bg-gradient-to-r from-orange-500 to-orange-400' : 'bg-zinc-200 dark:bg-zinc-700' }}"></div>

                    <div class="p-6">
                        {{-- Header --}}
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-2xl bg-zinc-100 dark:bg-zinc-800">
                                    <svg class="h-6 w-6 text-zinc-600 dark:text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8l1 12a2 2 0 002 2h8a2 2 0 002-2L19 8m-9 4h4"/></svg>
                                </div>
                                <div>
                                    <h3 class="font-black text-zinc-900 dark:text-white">{{ $rack->name }}</h3>
                                    <code class="text-[10px] font-bold tracking-widest text-orange-500">{{ $rack->code }}</code>
                                </div>
                            </div>
                            <div class="flex gap-1.5">
                                <a href="{{ route('admin.racks.edit', $rack->id) }}" class="flex h-8 w-8 items-center justify-center rounded-xl bg-blue-50 text-blue-600 transition hover:bg-blue-600 hover:text-white dark:bg-blue-900/20 dark:text-blue-400 no-underline">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </a>
                                <button @click="confirmDelete({{ $rack->id }}, '{{ addslashes($rack->name) }}')" class="flex h-8 w-8 items-center justify-center rounded-xl bg-red-50 text-red-600 transition hover:bg-red-600 hover:text-white dark:bg-red-900/20 dark:text-red-400">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </div>

                        {{-- Position Info --}}
                        <div class="mt-4 grid grid-cols-2 gap-2">
                            <div class="rounded-xl bg-zinc-50 p-3 text-center dark:bg-zinc-800">
                                <p class="text-[9px] font-black uppercase tracking-widest text-zinc-400">Kolom</p>
                                <p class="mt-0.5 text-lg font-black text-zinc-900 dark:text-white">{{ strtoupper($rack->column) }}</p>
                            </div>
                            <div class="rounded-xl bg-zinc-50 p-3 text-center dark:bg-zinc-800">
                                <p class="text-[9px] font-black uppercase tracking-widest text-zinc-400">Tingkat</p>
                                <p class="mt-0.5 text-lg font-black text-zinc-900 dark:text-white">{{ $rack->level }}</p>
                            </div>
                        </div>

                        {{-- Status & Items --}}
                        <div class="mt-3 flex items-center justify-between gap-2">
                            <span class="text-[10px] font-bold text-zinc-500">{{ $rack->spareparts_count }} item tersimpan</span>
                            <span class="rounded-full px-3 py-1 text-[10px] font-black uppercase tracking-widest {{ $rack->is_active ? 'bg-emerald-50 text-emerald-600 dark:bg-emerald-900/20 dark:text-emerald-400' : 'bg-zinc-100 text-zinc-400 dark:bg-zinc-800' }}">
                                {{ $rack->is_active ? '● Aktif' : '○ Nonaktif' }}
                            </span>
                        </div>

                        <div class="mt-6">
                            <a href="{{ route('admin.racks.show', $rack->id) }}" class="flex w-full items-center justify-center gap-2 rounded-xl border border-zinc-200 bg-white py-2.5 text-sm font-semibold text-zinc-700 transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-700 no-underline">
                                <span>Lihat Detail</span>
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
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
            <button type="button" @click="$dispatch('close-modal','rack-delete-confirm')" class="rounded-xl border border-zinc-200 bg-white px-5 py-2.5 text-sm font-semibold text-zinc-600 transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300">Batal</button>
            <form :action="`/admin/racks/${deleteTarget?.id}`" method="POST">
                @csrf @method('DELETE')
                <button type="submit" class="flex items-center gap-2 rounded-xl bg-red-600 px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700 active:scale-95">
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
