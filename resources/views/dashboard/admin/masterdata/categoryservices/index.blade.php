<div x-data="{
    deleteTarget: null,
    searchQuery: '',
    confirmDelete(id, name) {
        this.deleteTarget = { id, name };
        this.$dispatch('open-modal','category-delete-confirm');
    }
}" class="space-y-8 animate-in fade-in duration-700">

    @if(session('success'))
        <div class="flex items-center gap-3 rounded-2xl border border-emerald-500/20 bg-emerald-500/10 px-5 py-4 text-sm font-semibold text-emerald-700 dark:text-emerald-400">
            <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- Stats --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
        <div class="relative overflow-hidden rounded-[28px] border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400">Total Kategori</p>
            <h3 class="mt-2 text-4xl font-black text-zinc-900 dark:text-white">{{ $serviceCategories->count() }}</h3>
            <div class="mt-3 text-xs font-bold text-zinc-500">Kategori Terdaftar</div>
        </div>
        
        <div class="flex flex-col justify-center">
            <a href="{{ route('admin.service-categories.create') }}" class="group flex h-full items-center justify-center gap-3 overflow-hidden rounded-[28px] bg-zinc-900 p-6 transition hover:bg-orange-600 active:scale-95 dark:bg-white no-underline">
                <svg class="h-7 w-7 text-white dark:text-zinc-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span class="text-sm font-black uppercase tracking-widest text-white dark:text-zinc-900">Tambah Kategori</span>
            </a>
        </div>
    </div>

    {{-- Search --}}
    <div class="flex items-center gap-4">
        <div class="relative flex-1 max-w-sm">
            <svg class="absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" x-model="searchQuery" placeholder="Cari kategori..." class="w-full rounded-2xl border border-zinc-200 bg-white py-2.5 pl-11 pr-4 text-sm font-medium outline-none focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-900">
        </div>
    </div>

    {{-- Categories Grid --}}
    @if($serviceCategories->isEmpty())
        <div class="flex flex-col items-center justify-center rounded-[40px] border-2 border-dashed border-zinc-200 py-24 text-center dark:border-zinc-700">
            <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-zinc-100 dark:bg-zinc-800">
                <svg class="h-8 w-8 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
            </div>
            <h3 class="mt-4 text-lg font-bold text-zinc-700 dark:text-zinc-300">Belum ada kategori</h3>
            <p class="mt-1 text-sm text-zinc-400">Tambahkan kategori untuk mulai mengelompokkan layanan bengkel.</p>
            <a href="{{ route('admin.service-categories.create') }}" class="mt-6 inline-block rounded-2xl bg-orange-600 px-6 py-3 text-sm font-bold text-white transition hover:bg-orange-700 no-underline">Tambah Kategori Pertama</a>
        </div>
    @else
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach($serviceCategories as $category)
                <div x-show="searchQuery === '' || '{{ strtolower($category->name) }}'.includes(searchQuery.toLowerCase())"
                    class="group relative overflow-hidden rounded-[32px] border border-zinc-200 bg-white shadow-sm transition hover:shadow-lg dark:border-zinc-800 dark:bg-zinc-900">

                    <div class="p-6">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-2xl bg-zinc-100 dark:bg-zinc-800">
                                    <svg class="h-6 w-6 text-zinc-600 dark:text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                </div>
                                <div>
                                    <h3 class="font-black text-zinc-900 dark:text-white">{{ $category->name }}</h3>
                                    <code class="text-[10px] font-bold tracking-widest text-orange-500">{{ $category->slug }}</code>
                                </div>
                            </div>
                            <div class="flex gap-1.5">
                                <a href="{{ route('admin.service-categories.edit', $category->id) }}" class="flex h-8 w-8 items-center justify-center rounded-xl bg-blue-50 text-blue-600 transition hover:bg-blue-600 hover:text-white dark:bg-blue-900/20 dark:text-blue-400 no-underline">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </a>
                                <button @click="confirmDelete({{ $category->id }}, '{{ addslashes($category->name) }}')" class="flex h-8 w-8 items-center justify-center rounded-xl bg-red-50 text-red-600 transition hover:bg-red-600 hover:text-white dark:bg-red-900/20 dark:text-red-400">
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
