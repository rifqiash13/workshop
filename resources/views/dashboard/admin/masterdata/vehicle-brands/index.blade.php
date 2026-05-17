<div x-data="{
    searchQuery: '',
    deleteTarget: null,
    confirmDelete(id, name) {
        this.deleteTarget = { id, name };
        this.$dispatch('open-modal', 'delete-confirm');
    }
}" class="space-y-8 animate-in fade-in duration-700">

    @if(session('success'))
        <div class="flex items-center gap-3 rounded-2xl border border-emerald-500/20 bg-emerald-500/10 px-5 py-4 text-sm font-semibold text-emerald-700 dark:text-emerald-400">
            <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="flex items-center justify-between">
        <h3 class="text-xl font-black text-zinc-900 dark:text-white">Daftar Merek Motor</h3>
        <a href="{{ route('admin.vehicle-brands.create') }}" class="rounded-xl bg-zinc-900 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-orange-600 dark:bg-white dark:text-zinc-900 dark:hover:bg-orange-500 no-underline">+ Tambah Merek</a>
    </div>

    <div class="flex items-center gap-4">
        <div class="relative flex-1 max-w-sm">
            <svg class="absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" x-model="searchQuery" placeholder="Cari merek..." class="w-full rounded-2xl border border-zinc-200 bg-white py-2.5 pl-11 pr-4 text-sm font-medium outline-none focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-900">
        </div>
        <span class="text-sm text-zinc-400">{{ $brands->count() }} merek terdaftar</span>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-3 lg:grid-cols-4">
        @forelse($brands as $brand)
        <div x-show="searchQuery === '' || '{{ strtolower($brand->name) }}'.includes(searchQuery.toLowerCase())" class="flex items-center justify-between rounded-2xl border border-zinc-200 bg-white p-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <div class="font-bold text-zinc-900 dark:text-white">{{ $brand->name }}</div>
            <div class="flex gap-2">
                <a href="{{ route('admin.vehicle-brands.edit', $brand->id) }}" class="text-blue-500 hover:text-blue-600 dark:text-blue-400 no-underline"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg></a>
                <button @click="confirmDelete({{ $brand->id }}, '{{ addslashes($brand->name) }}')" class="text-red-500 hover:text-red-600"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
            </div>
        </div>
        @empty
            <div class="col-span-full py-12 text-center text-zinc-500">
                Belum ada data merek kendaraan.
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
            <button type="button" @click="$dispatch('close-modal','delete-confirm')" class="rounded-xl border border-zinc-200 bg-white px-5 py-2.5 text-sm font-semibold text-zinc-600 transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300">Batal</button>
            <form :action="`/admin/vehicle-brands/${deleteTarget?.id}`" method="POST">
                @csrf @method('DELETE')
                <button type="submit" class="flex items-center gap-2 rounded-xl bg-red-600 px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700 active:scale-95">
                    Ya, Hapus
                </button>
            </form>
        </x-slot:footer>
    </x-ui.modal>
</div>
