<div x-data="{
    deleteTarget: null,
    searchQuery: '',
    confirmDelete(id, name) {
        this.deleteTarget = { id, name };
        this.$dispatch('open-modal','category-delete-confirm');
    }
}" class="space-y-6 sm:space-y-8 animate-in fade-in duration-700">

    {{-- Top Stats Section --}}
    <div class="grid grid-cols-2 gap-3.5 md:gap-5 xl:grid-cols-3">
        {{-- Card 1: Total Kategori --}}
        <div class="relative overflow-hidden rounded-2xl md:rounded-[28px] border border-zinc-200 bg-white p-3.5 sm:p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 md:p-6 flex flex-col justify-between">
            <div class="relative z-10">
                <p class="text-[9px] min-[360px]:text-[10px] sm:text-xs font-black uppercase tracking-wider text-zinc-400">Total Kategori</p>
                <h3 class="mt-1 text-xl sm:text-2xl md:text-4xl font-extrabold text-zinc-900 dark:text-white">{{ $serviceCategories->count() }}</h3>
            </div>
            <div class="mt-2.5 sm:mt-4 text-[9px] min-[360px]:text-[10px] sm:text-xs font-bold text-zinc-500">Kategori Terdaftar</div>
        </div>
        
        {{-- Card 2: Tambah Kategori Button Card --}}
        <a href="{{ route('admin.service-categories.create') }}" class="group relative flex flex-col justify-between rounded-2xl md:rounded-[28px] bg-zinc-950 p-3.5 sm:p-5 shadow-sm transition-all hover:bg-orange-600 active:scale-95 dark:bg-white no-underline">
            <div class="flex h-7 w-7 sm:h-8 sm:w-8 items-center justify-center rounded-lg bg-white/10 dark:bg-zinc-150 text-white dark:text-zinc-900 group-hover:bg-white/20">
                <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            </div>
            <div class="mt-4 sm:mt-6">
                <span class="text-[9px] min-[360px]:text-[10px] sm:text-xs font-black uppercase tracking-wider text-white/50 dark:text-zinc-500 group-hover:text-white/80">Kategori Baru</span>
                <div class="text-xs sm:text-sm font-extrabold text-white dark:text-zinc-900 group-hover:text-white mt-0.5">Tambah Kategori</div>
            </div>
        </a>
    </div>

    {{-- Search Bar --}}
    <div class="flex items-center gap-4">
        <div class="relative flex-1 max-w-sm">
            <svg class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" x-model="searchQuery" placeholder="Cari kategori..." class="w-full rounded-xl border border-zinc-200 bg-white py-2 pl-9 pr-4 text-xs sm:text-sm font-medium outline-none focus:border-orange-500 dark:border-zinc-700 dark:bg-zinc-900">
        </div>
    </div>

    {{-- Categories List Grid --}}
    @if($serviceCategories->isEmpty())
        <div class="flex flex-col items-center justify-center rounded-[32px] border-2 border-dashed border-zinc-200 py-16 px-4 text-center dark:border-zinc-700">
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-zinc-100 dark:bg-zinc-800">
                <svg class="h-6 w-6 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
            </div>
            <h3 class="mt-4 text-sm sm:text-base font-bold text-zinc-700 dark:text-zinc-300">Belum ada kategori</h3>
            <p class="mt-1 text-xs text-zinc-400 max-w-xs">Tambahkan kategori untuk mulai mengelompokkan layanan bengkel.</p>
            <a href="{{ route('admin.service-categories.create') }}" class="mt-4 inline-block rounded-xl bg-orange-600 px-5 py-2.5 text-xs font-bold text-white transition hover:bg-orange-700 no-underline">Tambah Kategori Pertama</a>
        </div>
    @else
        <div class="grid grid-cols-1 gap-3.5 sm:gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach($serviceCategories as $category)
                <div x-show="searchQuery === '' || '{{ strtolower($category->name) }}'.includes(searchQuery.toLowerCase())"
                    class="group relative overflow-hidden rounded-2xl sm:rounded-[32px] border border-zinc-200 bg-white shadow-sm transition hover:shadow-lg dark:border-zinc-800 dark:bg-zinc-900">

                    <div class="p-4 sm:p-6">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="flex h-10 w-10 sm:h-12 sm:w-12 flex-shrink-0 items-center justify-center rounded-xl sm:rounded-2xl bg-zinc-100 dark:bg-zinc-800">
                                    <svg class="h-5 w-5 sm:h-6 sm:w-6 text-zinc-650 dark:text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="font-extrabold text-sm sm:text-base text-zinc-900 dark:text-white truncate">{{ $category->name }}</h3>
                                    <code class="text-[9px] sm:text-[10px] font-bold tracking-widest text-orange-500 truncate block mt-0.5">{{ $category->slug }}</code>
                                </div>
                            </div>
                            
                            <div class="flex gap-1 sm:gap-1.5 shrink-0">
                                <a href="{{ route('admin.service-categories.edit', $category->id) }}" class="flex h-7.5 w-7.5 sm:h-8 sm:w-8 items-center justify-center rounded-lg sm:rounded-xl bg-blue-50 text-blue-600 transition hover:bg-blue-600 hover:text-white dark:bg-blue-900/20 dark:text-blue-400 no-underline">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </a>
                                <button @click="confirmDelete({{ $category->id }}, '{{ addslashes($category->name) }}')" class="flex h-7.5 w-7.5 sm:h-8 sm:w-8 items-center justify-center rounded-lg sm:rounded-xl bg-red-50 text-red-600 transition hover:bg-red-600 hover:text-white dark:bg-red-900/20 dark:text-red-400">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Delete Modal --}}
    <x-ui.modal name="category-delete-confirm" icon="trash" accent="red" maxWidth="sm">
        <x-slot:body>
            <h3 class="text-lg font-bold text-zinc-900 dark:text-white">Hapus Kategori?</h3>
            <p class="mt-1 text-sm text-zinc-500">Kategori <strong x-text="deleteTarget?.name" class="text-zinc-800 dark:text-zinc-200"></strong> akan dihapus selamanya.</p>
        </x-slot:body>
        <x-slot:footer>
            <button type="button" @click="$dispatch('close-modal','category-delete-confirm')" class="rounded-xl border border-zinc-200 bg-white px-5 py-2.5 text-sm font-semibold text-zinc-600 transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300">Batal</button>
            <form :action="`/admin/service-categories/${deleteTarget?.id}`" method="POST">
                @csrf @method('DELETE')
                <button type="submit" class="flex items-center gap-2 rounded-xl bg-red-600 px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700 active:scale-95">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    Ya, Hapus
                </button>
            </form>
        </x-slot:footer>
    </x-ui.modal>
</div>
