<div x-data="{
    createModal: false,
    editModal: false,
    editData: {},
    createMode: 'single',
    searchQuery: new URLSearchParams(window.location.search).get('search') || '',
    deleteTarget: null,
    confirmDelete(id, name) {
        this.deleteTarget = { id, name };
        this.$dispatch('open-modal', 'delete-confirm');
    }
}" class="space-y-6 sm:space-y-8 animate-in fade-in duration-700">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <h3 class="text-lg md:text-xl font-bold text-zinc-900 dark:text-white leading-tight">Daftar Model Motor</h3>
        <button type="button" @click="createModal = true" class="inline-flex rounded-xl bg-[#FF5C1A] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#FF7A3D] shadow-[0_4px_16px_rgba(255,92,26,0.2)] items-center justify-center whitespace-nowrap border-none self-start sm:self-auto cursor-pointer">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="mr-2"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Tambah Model
        </button>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mt-6">
        <div class="relative w-full sm:max-w-xs">
            <svg class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-500 dark:text-[#7A8099]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" x-model="searchQuery" placeholder="Cari model..." class="w-full rounded-xl border border-zinc-200 bg-white py-2.5 pl-10 pr-4 text-sm font-medium outline-none focus:border-[#FF5C1A] dark:border-[rgba(255,255,255,0.07)] dark:bg-[#111520] transition-colors text-zinc-900 dark:text-[#F0F2F7]">
        </div>
        <span class="text-sm text-zinc-500 dark:text-[#7A8099] font-medium">{{ $models->count() }} model terdaftar</span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4 mt-6">
        @forelse($models as $model)
        <div x-show="searchQuery === '' || '{{ strtolower($model->name) }}'.includes(searchQuery.toLowerCase())" class="dashboard-card relative overflow-hidden sm:rounded-2xl p-4 sm:p-5 hover:border-orange-500">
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
                    <button type="button" @click='editData = @json($model); editModal = true' class="rounded-lg bg-blue-50 p-1.5 text-blue-500 hover:bg-blue-100 hover:text-blue-600 dark:bg-blue-900/20 dark:text-blue-400 dark:hover:bg-blue-900/40 border-none cursor-pointer"><svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg></button>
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

    {{-- Create Modal --}}
    <div x-show="createModal" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm" style="display:none">
        <div @click.outside="createModal = false" class="dashboard-card w-full max-w-lg p-6 max-h-[90vh] overflow-y-auto">
            <h3 class="font-black text-zinc-900 dark:text-white mb-4">Tambah Model Motor Baru</h3>
            
            {{-- Mode Switcher --}}
            <div class="flex p-1 mb-4 bg-zinc-150 dark:bg-zinc-800 rounded-xl w-full border border-zinc-200/55 dark:border-zinc-700/50">
                <button type="button" @click="createMode = 'single'" :class="createMode === 'single' ? 'bg-white text-zinc-950 shadow-sm dark:bg-zinc-700 dark:text-white' : 'text-zinc-500'" class="flex-1 py-2 text-xs font-bold rounded-lg transition border-none cursor-pointer">
                    Single Entry
                </button>
                <button type="button" @click="createMode = 'bulk'" :class="createMode === 'bulk' ? 'bg-white text-zinc-950 shadow-sm dark:bg-zinc-700 dark:text-white' : 'text-zinc-500'" class="flex-1 py-2 text-xs font-bold rounded-lg transition border-none cursor-pointer">
                    Bulk
                </button>
            </div>

            <form method="POST" action="{{ route('admin.vehicle-models.store') }}" class="space-y-4">
                @csrf
                
                {{-- Single Mode --}}
                <div x-show="createMode === 'single'">
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5 uppercase tracking-widest">Nama Model *</label>
                    <input type="text" name="name" :required="createMode === 'single'" placeholder="Contoh: Vario 150" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-4 focus:ring-[#FF5C1A]/10 focus:border-[#FF5C1A] dark:bg-zinc-800 dark:border-zinc-700 dark:text-white outline-none transition">
                </div>

                {{-- Bulk Mode --}}
                <div x-show="createMode === 'bulk'" style="display: none;">
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5 uppercase tracking-widest">Daftar Model (Bulk) *</label>
                    <textarea name="names_bulk" :required="createMode === 'bulk'" rows="6" placeholder="Contoh:&#10;Vario 150&#10;Beat Street&#10;Scoopy" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-4 focus:ring-[#FF5C1A]/10 focus:border-[#FF5C1A] dark:bg-zinc-800 dark:border-zinc-700 dark:text-white outline-none transition font-mono"></textarea>
                    <p class="mt-2 text-[11px] font-medium text-zinc-500 dark:text-zinc-400 leading-relaxed">
                        * Masukkan beberapa model sekaligus dipisahkan dengan baris baru (Enter) atau tanda koma (,). Duplikat akan otomatis dilewati.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5 uppercase tracking-widest">Merek *</label>
                        <select name="vehicle_brand_id" required class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-4 focus:ring-[#FF5C1A]/10 focus:border-[#FF5C1A] dark:bg-zinc-800 dark:border-zinc-700 dark:text-white outline-none transition appearance-none">
                            <option value="">Pilih Merek</option>
                            @foreach($vehicleBrands as $brand)
                                <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5 uppercase tracking-widest">Jenis *</label>
                        <select name="vehicle_type_id" required class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-4 focus:ring-[#FF5C1A]/10 focus:border-[#FF5C1A] dark:bg-zinc-800 dark:border-zinc-700 dark:text-white outline-none transition appearance-none">
                            <option value="">Pilih Jenis</option>
                            @foreach($vehicleTypes as $type)
                                <option value="{{ $type->id }}">{{ $type->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-4">
                    <button type="button" @click="createModal = false" class="w-full py-2.5 rounded-xl border border-zinc-200 dark:border-white/10 text-sm font-bold text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-white/5 transition cursor-pointer bg-transparent">Batal</button>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#FF5C1A] text-sm font-bold text-white hover:bg-orange-600 transition border-none cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Modal --}}
    <div x-show="editModal" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm" style="display:none">
        <div @click.outside="editModal = false" class="dashboard-card w-full max-w-lg p-6 max-h-[90vh] overflow-y-auto">
            <h3 class="font-black text-zinc-900 dark:text-white mb-4">Edit Model Motor</h3>
            <form method="POST" :action="editData ? '{{ route('admin.vehicle-models.update', 'ID_PLACEHOLDER') }}'.replace('ID_PLACEHOLDER', editData.id) : '#'" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5 uppercase tracking-widest">Nama Model *</label>
                    <input type="text" name="name" x-model="editData.name" required class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-4 focus:ring-[#FF5C1A]/10 focus:border-[#FF5C1A] dark:bg-zinc-800 dark:border-zinc-700 dark:text-white outline-none transition">
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5 uppercase tracking-widest">Merek *</label>
                        <select name="vehicle_brand_id" x-model="editData.vehicle_brand_id" required class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-4 focus:ring-[#FF5C1A]/10 focus:border-[#FF5C1A] dark:bg-zinc-800 dark:border-zinc-700 dark:text-white outline-none transition appearance-none">
                            <option value="">Pilih Merek</option>
                            @foreach($vehicleBrands as $brand)
                                <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5 uppercase tracking-widest">Jenis *</label>
                        <select name="vehicle_type_id" x-model="editData.vehicle_type_id" required class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-4 focus:ring-[#FF5C1A]/10 focus:border-[#FF5C1A] dark:bg-zinc-800 dark:border-zinc-700 dark:text-white outline-none transition appearance-none">
                            <option value="">Pilih Jenis</option>
                            @foreach($vehicleTypes as $type)
                                <option value="{{ $type->id }}">{{ $type->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-4">
                    <button type="button" @click="editModal = false" class="w-full py-2.5 rounded-xl border border-zinc-200 dark:border-white/10 text-sm font-bold text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-white/5 transition cursor-pointer bg-transparent">Batal</button>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#FF5C1A] text-sm font-bold text-white hover:bg-orange-600 transition border-none cursor-pointer">Perbarui</button>
                </div>
            </form>
        </div>
    </div>
</div>
