<div x-data="{ 
    searchQuery: '',
    categoryFilter: 'all',
    deleteTarget: null,
    confirmDelete(id, name) {
        this.deleteTarget = { id, name };
        this.$dispatch('open-modal', 'service-delete-confirm');
    }
}" class="space-y-8 animate-in fade-in duration-700">
    
    <!-- Top Stats Section -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-4">
        <div class="relative overflow-hidden rounded-[32px] border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <div class="relative z-10">
                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400">Total Layanan</p>
                <h3 class="mt-2 text-4xl font-black text-zinc-900 dark:text-white">{{ count($services) }}</h3>
                <div class="mt-4 flex items-center gap-2 text-xs font-bold text-zinc-500">
                    <span class="flex h-5 items-center rounded-full bg-zinc-100 px-2 dark:bg-zinc-800">Master Data</span>
                </div>
            </div>
            <div class="absolute -right-4 -top-4 h-24 w-24 rounded-full bg-zinc-50 dark:bg-zinc-800/30"></div>
        </div>

        <div class="relative overflow-hidden rounded-[32px] border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <div class="relative z-10">
                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-emerald-500">Status Aktif</p>
                <h3 class="mt-2 text-4xl font-black text-zinc-900 dark:text-white">{{ $services->where('is_active', true)->count() }}</h3>
                <div class="mt-4 flex items-center gap-2 text-xs font-bold text-emerald-600">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Tersedia untuk Booking
                </div>
            </div>
        </div>

        <div class="relative overflow-hidden rounded-[32px] border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <div class="relative z-10">
                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-orange-500">Homepage</p>
                <h3 class="mt-2 text-4xl font-black text-zinc-900 dark:text-white">{{ $services->where('show_on_homepage', true)->count() }}</h3>
                <div class="mt-4 flex items-center gap-2 text-xs font-bold text-orange-600">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    Tampil di halaman depan
                </div>
            </div>
        </div>

        <div class="flex flex-col justify-center">
            <a href="{{ route('admin.services.create') }}" class="group relative flex h-full items-center justify-center overflow-hidden rounded-[32px] bg-zinc-900 p-6 transition-all hover:bg-orange-600 active:scale-95 dark:bg-white no-underline">
                <div class="relative z-10 flex flex-col items-center gap-2 text-white transition-colors group-hover:text-white dark:text-zinc-900">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    <span class="text-sm font-black uppercase tracking-widest">Tambah Layanan</span>
                </div>
            </a>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="rounded-[40px] border border-zinc-200 bg-white p-2 shadow-xl dark:border-zinc-800 dark:bg-zinc-900">
        
        <!-- Filter Bar -->
        <div class="p-6 border-b border-zinc-100 dark:border-zinc-800">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-4">
                <h2 class="text-xl font-bold tracking-tight text-zinc-900 dark:text-white">Semua Layanan</h2>
                
                <div class="relative w-full max-w-xs md:w-72">
                    <svg class="absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" x-model="searchQuery" placeholder="Cari layanan..." class="w-full rounded-2xl border border-zinc-100 bg-zinc-50 py-2.5 pl-11 pr-4 text-sm font-medium outline-none focus:border-orange-500 dark:border-zinc-800 dark:bg-zinc-800/50">
                </div>
            </div>
            
            <div class="flex flex-wrap gap-2 pt-2 border-t border-zinc-100 dark:border-zinc-800/40">
                <button @click="categoryFilter = 'all'" :class="categoryFilter === 'all' ? 'bg-zinc-900 text-white dark:bg-white dark:text-zinc-900 shadow-sm' : 'text-zinc-500 hover:bg-zinc-100 dark:hover:bg-zinc-800 bg-zinc-50 dark:bg-zinc-900/50'" class="rounded-xl px-4 py-1.5 text-xs font-semibold transition">Semua</button>
                @foreach(\App\Models\ServiceCategory::orderBy('name')->get() as $cat)
                    <button @click="categoryFilter = '{{ $cat->slug }}'" :class="categoryFilter === '{{ $cat->slug }}' ? 'bg-orange-600 text-white shadow-sm' : 'text-zinc-500 hover:bg-zinc-100 dark:hover:bg-zinc-800 bg-zinc-50 dark:bg-zinc-900/50'" class="rounded-xl px-4 py-1.5 text-xs font-semibold transition">{{ $cat->name }}</button>
                @endforeach
            </div>
        </div>

        <!-- Table Container -->
        <div class="overflow-x-auto rounded-[32px] border border-zinc-100 dark:border-zinc-800">
            <table class="w-full text-left text-sm block md:table md:min-w-[900px]">
                <thead class="hidden md:table-header-group">
                    <tr class="bg-zinc-50/50 text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400 dark:bg-zinc-800/50">
                        <th class="px-8 py-5">Info Layanan</th>
                        <th class="px-8 py-5 text-center">Estimasi</th>
                        <th class="px-8 py-5">Harga Jasa</th>
                        <th class="px-8 py-5">Visibilitas</th>
                        <th class="px-8 py-5 text-right">Kelola</th>
                    </tr>
                </thead>
                <tbody class="block md:table-row-group divide-y divide-zinc-100 dark:divide-zinc-800">
                    @foreach($services as $service)
                        <tr x-show="(categoryFilter === 'all' || categoryFilter === '{{ $service->category }}') && ('{{ strtolower($service->name) }}'.includes(searchQuery.toLowerCase()))" 
                            class="flex flex-col md:table-row group transition-all hover:bg-zinc-50/80 dark:hover:bg-zinc-800/40 p-4 md:p-0 relative">
                            <td class="block md:table-cell px-2 py-3 md:px-8 md:py-6 border-b md:border-none border-zinc-100 dark:border-zinc-800/50">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-zinc-100 text-zinc-600 transition-colors group-hover:bg-orange-100 group-hover:text-orange-600 dark:bg-zinc-800 dark:text-zinc-400 shrink-0">
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    </div>
                                    <div>
                                        <div class="font-black text-zinc-900 dark:text-white">{{ $service->name }}</div>
                                        <div class="mt-1 flex items-center gap-2 flex-wrap">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-zinc-400">{{ \App\Models\ServiceCategory::where('slug', $service->category)->value('name') ?? $service->category }}</span>
                                            <span class="h-1 w-1 rounded-full bg-zinc-300 dark:bg-zinc-700"></span>
                                            <span class="text-[10px] font-bold text-zinc-400 italic">Order #{{ $service->sort_order }}</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="flex justify-between items-center md:table-cell px-2 py-3 md:px-8 md:py-6 text-left md:text-center border-b md:border-none border-zinc-100 dark:border-zinc-800/50">
                                <span class="md:hidden text-xs font-bold text-zinc-500 uppercase tracking-widest">Estimasi:</span>
                                <span class="rounded-full bg-zinc-100 px-3 py-1 text-[11px] font-black tracking-tight text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400">
                                    {{ $service->estimated_duration ?? '-' }}
                                </span>
                            </td>
                            <td class="flex justify-between items-center md:table-cell px-2 py-3 md:px-8 md:py-6 border-b md:border-none border-zinc-100 dark:border-zinc-800/50">
                                <span class="md:hidden text-xs font-bold text-zinc-500 uppercase tracking-widest">Harga Jasa:</span>
                                <div class="font-mono text-lg font-black text-orange-600">
                                    Rp {{ number_format($service->price, 0, ',', '.') }}
                                </div>
                            </td>
                            <td class="flex flex-col md:table-cell px-2 py-3 md:px-8 md:py-6 border-b md:border-none border-zinc-100 dark:border-zinc-800/50 gap-2 md:gap-0">
                                <div class="flex items-center justify-between md:hidden">
                                    <span class="text-xs font-bold text-zinc-500 uppercase tracking-widest">Visibilitas:</span>
                                </div>
                                <div class="flex flex-row md:flex-col gap-3 md:gap-1.5 flex-wrap">
                                    @if($service->is_active)
                                        <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-emerald-600">
                                            <div class="h-2 w-2 animate-pulse rounded-full bg-emerald-500"></div> Booking Aktif
                                        </div>
                                    @else
                                        <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-zinc-400">
                                            <div class="h-2 w-2 rounded-full bg-zinc-300"></div> Nonaktif
                                        </div>
                                    @endif
                                    
                                    @if($service->show_on_homepage)
                                        <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-orange-600">
                                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg> Featured Home
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="flex justify-end items-center md:table-cell px-2 py-3 md:px-8 md:py-6 text-right mt-2 md:mt-0">
                                <div class="flex items-center justify-end gap-2 md:opacity-0 transition-opacity group-hover:opacity-100">
                                    <a href="{{ route('admin.services.edit', $service->id) }}" class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-blue-600 transition-colors hover:bg-blue-600 hover:text-white dark:bg-blue-900/20 dark:text-blue-400 no-underline">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </a>
                                    <button @click="confirmDelete({{ $service->id }}, '{{ addslashes($service->name) }}')" class="flex h-9 w-9 items-center justify-center rounded-xl bg-red-50 text-red-600 transition-colors hover:bg-red-600 hover:text-white dark:bg-red-900/20 dark:text-red-400">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>


    <!-- Delete Confirm Modal -->
    <x-ui.modal name="service-delete-confirm" icon="trash" accent="red" maxWidth="sm">
        <x-slot:body>
            <div class="mb-1">
                <h3 class="text-lg font-bold tracking-tight text-zinc-900 dark:text-white">Hapus Layanan?</h3>
                <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                    Tindakan ini tidak dapat dibatalkan. Layanan 
                    <strong x-text="deleteTarget?.name" class="text-zinc-800 dark:text-zinc-200"></strong>
                    akan dihapus secara permanen dari database.
                </p>
            </div>
        </x-slot:body>

        <x-slot:footer>
            <button type="button" @click="$dispatch('close-modal', 'service-delete-confirm')"
                class="rounded-xl border border-zinc-200 bg-white px-5 py-2.5 text-sm font-semibold text-zinc-600 transition hover:bg-zinc-50 active:scale-95 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-700">
                Batal
            </button>
            <form :action="`/admin/services/${deleteTarget?.id}`" method="POST" x-ref="deleteServiceForm">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="flex items-center gap-2 rounded-xl bg-red-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 active:scale-95">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    Ya, Hapus Permanen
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
