<div x-data="{
    searchQuery: new URLSearchParams(window.location.search).get('search') || '',
    deleteTarget: null,
    confirmDelete(id, name) {
        this.deleteTarget = { id, name };
        this.$dispatch('open-modal', 'delete-confirm');
    }
}" class="space-y-6 sm:space-y-8 animate-in fade-in duration-700">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3.5">
        <div class="flex items-center justify-between w-full sm:w-auto">
            <h3 class="text-base sm:text-lg md:text-xl font-black text-zinc-900 dark:text-white">Daftar Model Motor</h3>
            <a href="{{ route('admin.vehicle-models.create') }}" class="sm:hidden rounded-xl bg-orange-600 px-3.5 py-2 text-[11px] font-extrabold text-zinc-900 dark:text-white transition hover:bg-orange-700 no-underline">+ Tambah Model</a>
        </div>
        <a href="{{ route('admin.vehicle-models.create') }}" class="hidden sm:inline-block rounded-xl bg-orange-600 px-5 py-2.5 text-sm font-bold text-zinc-900 dark:text-white transition hover:bg-orange-700 no-underline">+ Tambah Model</a>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="relative w-full sm:max-w-xs">
            <svg class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-500 dark:text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" x-model="searchQuery" placeholder="Cari model..." class="w-full rounded-xl border border-zinc-200 bg-white py-2 pl-9 pr-4 text-xs sm:text-sm font-medium outline-none focus:border-orange-500 dark:border-zinc-700 dark:bg-zinc-900">
        </div>
        <span class="text-xs sm:text-sm text-zinc-500 dark:text-zinc-400">{{ $models->count() }} model terdaftar</span>
    </div>

    <div class="grid grid-cols-1 gap-3.5 sm:gap-4 md:grid-cols-2 lg:grid-cols-3">
        @forelse($models as $model)
        <div x-show="searchQuery === '' || '{{ strtolower($model->name) }}'.includes(searchQuery.toLowerCase())" class="relative overflow-hidden rounded-xl sm:rounded-2xl border border-zinc-200 bg-white p-4 sm:p-5 shadow-sm transition hover:border-orange-500 dark:border-zinc-800 dark:bg-zinc-900">
            <div class="flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <h4 class="text-sm sm:text-base font-extrabold text-zinc-900 dark:text-white truncate">{{ $model->name }}</h4>
                    <div class="mt-0.5 flex items-center gap-1.5 text-[10px] sm:text-xs font-bold text-zinc-500 flex-wrap">
                        <span>{{ $model->brand->name ?? '-' }}</span>
                        <span class="h-0.5 w-0.5 rounded-full bg-zinc-300 dark:bg-zinc-650"></span>
                        <span class="text-orange-500">{{ $model->type->name ?? '-' }}</span>
                    </div>
                </div>
                <div class="flex gap-1.5 shrink-0">
                    <a href="{{ route('admin.vehicle-models.edit', $model->id) }}" class="rounded-lg bg-blue-50 p-1.5 text-blue-500 hover:bg-blue-100 hover:text-blue-600 dark:bg-blue-900/20 dark:text-blue-400 dark:hover:bg-blue-900/40 no-underline"><svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg></a>
                    <button @click="confirmDelete({{ $model->id }}, '{{ addslashes($model->name) }}')" class="rounded-lg bg-red-50 p-1.5 text-red-500 hover:bg-red-100 hover:text-red-600 dark:bg-red-900/20 dark:text-red-400 dark:hover:bg-red-900/40"><svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                </div>
            </div>
        </div>
        @empty
            <div class="col-span-full py-12 text-center text-zinc-500 text-xs sm:text-sm">
                Belum ada data model kendaraan.
            </div>
        @endforelse
    </div>

    <!-- Delete Confirm Modal -->
    <x-ui.modal name="delete-confirm" icon="trash" accent="red" maxWidth="sm">
        <x-slot:body>
            <h3 class="text-lg font-bold text-zinc-900 dark:text-white">Hapus Data?</h3>
            <p class="mt-1 text-sm text-zinc-500">Data <strong x-text="deleteTarget?.name" class="text-zinc-800 dark:text-zinc-200"></strong> akan dihapus selamanya. Apakah Anda yakin?</p>
        </x-slot:body>
        <x-slot:footer>
            <button type="button" @click="$dispatch('close-modal','delete-confirm')" class="rounded-xl border border-zinc-200 bg-white px-5 py-2.5 text-sm font-semibold text-zinc-650 transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300">Batal</button>
            <form :action="`/admin/vehicle-models/${deleteTarget?.id}`" method="POST">
                @csrf @method('DELETE')
                <button type="submit" class="flex items-center gap-2 rounded-xl bg-red-600 px-6 py-2.5 text-sm font-semibold text-zinc-900 dark:text-white transition hover:bg-red-700 active:scale-95">
                    Ya, Hapus
                </button>
            </form>
        </x-slot:footer>
    </x-ui.modal>
</div>
