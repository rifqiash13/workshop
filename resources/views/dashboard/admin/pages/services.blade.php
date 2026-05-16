<div x-data="{ 
    editMode: false,
    searchQuery: '',
    categoryFilter: 'all',
    deleteTarget: null,
    priceDisplay: '',
    formData: {
        id: '',
        name: '',
        category: '',
        price: '',
        estimated_duration: '',
        description: '',
        is_active: true,
        show_on_homepage: true,
        sort_order: 0
    },
    openCreate() {
        this.editMode = false;
        this.priceDisplay = '';
        this.formData = { id: '', name: '', category: '', price: '', estimated_duration: '', description: '', is_active: true, show_on_homepage: true, sort_order: 0 };
        this.$dispatch('open-modal', 'service-modal');
    },
    openEdit(service) {
        this.editMode = true;
        this.formData = { ...service };
        this.priceDisplay = service.price ? new Intl.NumberFormat('id-ID').format(service.price) : '';
        this.$dispatch('open-modal', 'service-modal');
    },
    formatPrice(e) {
        const raw = e.target.value.replace(/\D/g, '');
        this.formData.price = raw;
        this.priceDisplay = raw ? new Intl.NumberFormat('id-ID').format(raw) : '';
        this.$nextTick(() => { e.target.value = this.priceDisplay; });
    },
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
            <button @click="openCreate()" class="group relative flex h-full items-center justify-center overflow-hidden rounded-[32px] bg-zinc-900 p-6 transition-all hover:bg-orange-600 active:scale-95 dark:bg-white">
                <div class="relative z-10 flex flex-col items-center gap-2 text-white transition-colors group-hover:text-white dark:text-zinc-900">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    <span class="text-sm font-black uppercase tracking-widest">Tambah Layanan</span>
                </div>
            </button>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="rounded-[40px] border border-zinc-200 bg-white p-2 shadow-xl dark:border-zinc-800 dark:bg-zinc-900">
        
        <!-- Filter Bar -->
        <div class="flex flex-wrap items-center justify-between gap-4 p-6">
            <div class="flex items-center gap-4">
                <h2 class="text-xl font-black text-zinc-900 dark:text-white">Semua Layanan</h2>
                <div class="h-6 w-px bg-zinc-200 dark:bg-zinc-800"></div>
                <div class="flex gap-2">
                    <button @click="categoryFilter = 'all'" :class="categoryFilter === 'all' ? 'bg-zinc-900 text-white dark:bg-white dark:text-zinc-900' : 'text-zinc-500 hover:bg-zinc-100 dark:hover:bg-zinc-800'" class="rounded-full px-4 py-1.5 text-xs font-bold transition">Semua</button>
                    @foreach(App\Models\Service::CATEGORIES as $key => $label)
                        <button @click="categoryFilter = '{{ $key }}'" :class="categoryFilter === '{{ $key }}' ? 'bg-orange-600 text-white' : 'text-zinc-500 hover:bg-zinc-100 dark:hover:bg-zinc-800'" class="rounded-full px-4 py-1.5 text-xs font-bold transition">{{ $label }}</button>
                    @endforeach
                </div>
            </div>
            
            <div class="relative w-full max-w-xs md:w-72">
                <svg class="absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" x-model="searchQuery" placeholder="Cari layanan..." class="w-full rounded-2xl border border-zinc-100 bg-zinc-50 py-2.5 pl-11 pr-4 text-sm font-medium outline-none focus:border-orange-500 dark:border-zinc-800 dark:bg-zinc-800/50">
            </div>
        </div>

        <!-- Table Container -->
        <div class="overflow-hidden rounded-[32px] border border-zinc-100 dark:border-zinc-800">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-zinc-50/50 text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400 dark:bg-zinc-800/50">
                        <th class="px-8 py-5">Info Layanan</th>
                        <th class="px-8 py-5 text-center">Estimasi</th>
                        <th class="px-8 py-5">Harga Jasa</th>
                        <th class="px-8 py-5">Visibilitas</th>
                        <th class="px-8 py-5 text-right">Kelola</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @foreach($services as $service)
                        <tr x-show="(categoryFilter === 'all' || categoryFilter === '{{ $service->category }}') && ('{{ strtolower($service->name) }}'.includes(searchQuery.toLowerCase()))" 
                            class="group transition-all hover:bg-zinc-50/80 dark:hover:bg-zinc-800/40">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-zinc-100 text-zinc-600 transition-colors group-hover:bg-orange-100 group-hover:text-orange-600 dark:bg-zinc-800 dark:text-zinc-400">
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    </div>
                                    <div>
                                        <div class="font-black text-zinc-900 dark:text-white">{{ $service->name }}</div>
                                        <div class="mt-1 flex items-center gap-2">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-zinc-400">{{ App\Models\Service::CATEGORIES[$service->category] ?? $service->category }}</span>
                                            <span class="h-1 w-1 rounded-full bg-zinc-300 dark:bg-zinc-700"></span>
                                            <span class="text-[10px] font-bold text-zinc-400 italic">Order #{{ $service->sort_order }}</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6 text-center">
                                <span class="rounded-full bg-zinc-100 px-3 py-1 text-[11px] font-black tracking-tight text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400">
                                    {{ $service->estimated_duration ?? '-' }}
                                </span>
                            </td>
                            <td class="px-8 py-6">
                                <div class="font-mono text-lg font-black text-orange-600">
                                    Rp {{ number_format($service->price, 0, ',', '.') }}
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex flex-col gap-1.5">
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
                            <td class="px-8 py-6 text-right">
                                <div class="flex items-center justify-end gap-2 opacity-0 transition-opacity group-hover:opacity-100">
                                    <button @click="openEdit({{ json_encode($service) }})" class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-blue-600 transition-colors hover:bg-blue-600 hover:text-white dark:bg-blue-900/20 dark:text-blue-400">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </button>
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

    <!-- Form Modal -->
    <x-ui.modal name="service-modal" icon="wrench" accent="orange" maxWidth="xl">
        <x-slot:body>
            <div class="mb-5">
                <h3 class="text-lg font-bold tracking-tight text-zinc-900 dark:text-white" x-text="editMode ? 'Edit Layanan' : 'Tambah Layanan Baru'"></h3>
                <p class="mt-0.5 text-sm text-zinc-500 dark:text-zinc-400">Lengkapi detail penawaran jasa bengkel Anda.</p>
            </div>

            <form id="service-form" :action="editMode ? `/admin/services/${formData.id}` : '/admin/services'" method="POST">
                @csrf
                <template x-if="editMode"><input type="hidden" name="_method" value="PUT"></template>

                <div class="grid gap-5 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-400">Nama Layanan / Paket</label>
                        <input type="text" name="name" x-model="formData.name" required placeholder="Contoh: Paket Servis CVT Pro" 
                            class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium text-zinc-900 outline-none transition focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-orange-500 dark:focus:bg-zinc-800">
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-400">Kategori</label>
                        <select name="category" x-model="formData.category" required 
                            class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium text-zinc-900 outline-none transition focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white appearance-none">
                            <option value="">Pilih Kategori</option>
                            @foreach(App\Models\Service::CATEGORIES as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-400">Biaya Jasa (Rp)</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-bold text-zinc-400">Rp</span>
                            <input type="text" inputmode="numeric" :value="priceDisplay" @input="formatPrice($event)" @focus="$event.target.select()" required placeholder="0" autocomplete="off"
                                class="w-full rounded-xl border border-zinc-200 bg-zinc-50 py-3 pl-11 pr-4 text-sm font-bold text-orange-600 outline-none transition focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:focus:border-orange-500">
                            <input type="hidden" name="price" :value="formData.price">
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-400">Deskripsi Pengerjaan</label>
                        <textarea name="description" x-model="formData.description" rows="3" required placeholder="Jelaskan apa saja yang dikerjakan dalam layanan ini..." 
                            class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium text-zinc-700 outline-none transition focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:focus:border-orange-500 resize-none"></textarea>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-400">Estimasi Durasi</label>
                        <input type="text" name="estimated_duration" x-model="formData.estimated_duration" placeholder="Contoh: 1 Jam 30 Menit" 
                            class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium text-zinc-900 outline-none transition focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-orange-500">
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-400">Urutan Tampil</label>
                        <input type="number" name="sort_order" x-model="formData.sort_order" 
                            class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium text-zinc-900 outline-none transition focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-orange-500">
                    </div>

                    <div class="flex items-center gap-6 md:col-span-2">
                        <label class="group flex cursor-pointer items-center gap-3">
                            <div class="relative flex h-6 w-11 flex-shrink-0 items-center rounded-full transition-colors" :class="formData.is_active ? 'bg-emerald-500' : 'bg-zinc-200 dark:bg-zinc-700'">
                                <input type="checkbox" name="is_active" value="1" class="hidden" x-model="formData.is_active">
                                <div class="h-4 w-4 transform rounded-full bg-white shadow transition-transform" :class="formData.is_active ? 'translate-x-6' : 'translate-x-1'"></div>
                            </div>
                            <span class="text-sm font-medium text-zinc-600 dark:text-zinc-400">Layanan Aktif</span>
                        </label>

                        <label class="group flex cursor-pointer items-center gap-3">
                            <div class="relative flex h-6 w-11 flex-shrink-0 items-center rounded-full transition-colors" :class="formData.show_on_homepage ? 'bg-orange-500' : 'bg-zinc-200 dark:bg-zinc-700'">
                                <input type="checkbox" name="show_on_homepage" value="1" class="hidden" x-model="formData.show_on_homepage">
                                <div class="h-4 w-4 transform rounded-full bg-white shadow transition-transform" :class="formData.show_on_homepage ? 'translate-x-6' : 'translate-x-1'"></div>
                            </div>
                            <span class="text-sm font-medium text-zinc-600 dark:text-zinc-400">Tampil di Home</span>
                        </label>
                    </div>
                </div>
            </form>
        </x-slot:body>

        <x-slot:footer>
            <button type="button" @click="$dispatch('close-modal', 'service-modal')"
                class="rounded-xl border border-zinc-200 bg-white px-5 py-2.5 text-sm font-semibold text-zinc-600 transition hover:bg-zinc-50 active:scale-95 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-700">
                Batal
            </button>
            <button type="submit" form="service-form"
                class="flex items-center gap-2 rounded-xl bg-zinc-900 px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-orange-600 active:scale-95 dark:bg-white dark:text-zinc-900 dark:hover:bg-orange-600 dark:hover:text-white">
                <span x-text="editMode ? 'Simpan Perubahan' : 'Terbitkan Layanan'"></span>
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </button>
        </x-slot:footer>
    </x-ui.modal>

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
