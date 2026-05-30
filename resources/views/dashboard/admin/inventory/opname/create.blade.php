<div class="space-y-6 sm:space-y-8 animate-in fade-in duration-700 w-full max-w-full mx-auto" x-data="{
    spareparts: {{ Js::from($spareparts->map(fn($s) => ['id' => $s->id, 'name' => $s->name, 'sku' => $s->sku, 'stock' => $s->stock, 'unit' => $s->unit])) }},
    selectedId: '{{ old('sparepart_id') }}',
    selectedName: '',
    searchQuery: '',
    showDropdown: false,
    currentStock: 0,
    unit: '',
    actualStock: '{{ old('actual_stock') }}',
    
    get filteredSpareparts() {
        if (this.searchQuery === '') return this.spareparts;
        return this.spareparts.filter(s => 
            s.name.toLowerCase().includes(this.searchQuery.toLowerCase()) || 
            (s.sku && s.sku.toLowerCase().includes(this.searchQuery.toLowerCase()))
        ).slice(0, 50);
    },

    selectItem(item) {
        this.selectedId = item.id;
        this.selectedName = item.name + (item.sku ? ' - SKU: ' + item.sku : '');
        this.currentStock = item.stock;
        this.unit = item.unit;
        this.showDropdown = false;
        this.searchQuery = '';
    },
    
    get difference() {
        if (!this.actualStock || this.actualStock === '') return 0;
        return parseInt(this.actualStock) - this.currentStock;
    },
    
    init() {
        if (this.selectedId) {
            let item = this.spareparts.find(s => s.id == this.selectedId);
            if (item) this.selectItem(item);
        }
    }
}">
    <div class="flex items-center gap-3 sm:gap-4 w-full">
        <a href="{{ route('admin.inventory.opname.index') }}" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-zinc-100 text-zinc-600 transition hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-400 dark:hover:bg-zinc-700 dark:hover:text-zinc-900 dark:text-white no-underline">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <div>
            <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight text-zinc-900 dark:text-white">Lakukan Penyesuaian Stok</h2>
        </div>
    </div>

    <form action="{{ route('admin.inventory.opname.store') }}" method="POST" class="dash-card rounded-[32px] md:rounded-[40px] p-6 sm:p-8 md:p-10 shadow-xl overflow-hidden relative">
        @csrf

        @if($errors->any())
        <div class="mb-6 rounded-2xl bg-red-50 p-4 border border-red-200 dark:bg-red-900/20 dark:border-red-900/50">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-bold text-red-800 dark:text-red-200">Terdapat kesalahan pengisian form:</h3>
                    <ul class="mt-2 text-sm text-red-700 dark:text-red-300 list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @endif

        <div class="space-y-6">
            {{-- Sparepart Selection --}}
            <div>
                <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Pilih Sparepart *</label>
                <div class="relative w-full" @click.away="showDropdown = false">
                    <input type="hidden" name="sparepart_id" :value="selectedId" required>
                    
                    <button type="button" @click="showDropdown = !showDropdown; $nextTick(() => { if(showDropdown) $refs.searchInput.focus(); })" class="w-full text-left rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white box-border flex justify-between items-center">
                        <span x-text="selectedName || '— Cari dan Pilih Barang —'" :class="!selectedName ? 'text-zinc-500' : ''"></span>
                        <svg class="h-4 w-4 text-zinc-500 dark:text-zinc-400 transition-transform" :class="showDropdown ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>

                    <div x-show="showDropdown" x-transition class="absolute z-50 w-full mt-2 bg-white rounded-xl shadow-lg border border-zinc-200 overflow-hidden dark:bg-zinc-800 dark:border-zinc-700" style="display: none;">
                        <div class="p-2 border-b border-zinc-100 dark:border-zinc-700">
                            <input type="text" x-model="searchQuery" x-ref="searchInput" placeholder="Ketik nama atau scan barcode SKU..." class="w-full bg-zinc-50 border border-zinc-200 rounded-lg px-3 py-2 text-sm outline-none focus:border-orange-500 dark:bg-zinc-900 dark:border-zinc-700 dark:text-white">
                        </div>
                        <ul class="max-h-60 overflow-y-auto custom-scrollbar">
                            <template x-for="item in filteredSpareparts" :key="item.id">
                                <li @click="selectItem(item)" class="px-4 py-2 hover:bg-orange-50 cursor-pointer text-sm border-b border-zinc-50 last:border-0 dark:border-zinc-700/50 dark:hover:bg-zinc-700">
                                    <div class="font-bold text-zinc-900 dark:text-white" x-text="item.name"></div>
                                    <div class="text-[10px] text-zinc-500 font-medium" x-text="'SKU: ' + (item.sku ? item.sku : '-')"></div>
                                </li>
                            </template>
                            <li x-show="filteredSpareparts.length === 0" class="px-4 py-3 text-sm text-zinc-500 text-center">
                                Barang tidak ditemukan.
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Current System Stock (Readonly) --}}
                <div class="md:col-span-1 opacity-70">
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Stok Sistem</label>
                    <div class="flex items-center gap-2">
                        <input type="text" x-model="currentStock" readonly class="w-full rounded-xl border border-zinc-200 bg-zinc-100 px-4 py-3 text-sm font-bold outline-none cursor-not-allowed dark:border-zinc-800 dark:bg-zinc-800/50 dark:text-zinc-300 box-border">
                        <span x-text="unit" class="text-xs font-bold text-zinc-500"></span>
                    </div>
                </div>

                {{-- Actual Physical Stock --}}
                <div class="md:col-span-1">
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Stok Fisik Asli *</label>
                    <div class="flex items-center gap-2">
                        <input type="number" name="actual_stock" x-model="actualStock" required min="0" placeholder="0" class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white box-border">
                    </div>
                </div>

                {{-- Difference Indicator --}}
                <div class="md:col-span-1">
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Selisih</label>
                    <div class="flex items-center h-[46px]">
                        <span x-show="selectedId && difference > 0" class="inline-flex items-center rounded-lg bg-emerald-50 px-3 py-1.5 text-sm font-bold text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400">
                            Lebih +<span x-text="difference"></span>
                        </span>
                        <span x-show="selectedId && difference < 0" class="inline-flex items-center rounded-lg bg-red-50 px-3 py-1.5 text-sm font-bold text-red-600 dark:bg-red-900/30 dark:text-red-400">
                            Kurang <span x-text="difference"></span>
                        </span>
                        <span x-show="selectedId && difference === 0" class="inline-flex items-center rounded-lg bg-zinc-100 px-3 py-1.5 text-sm font-bold text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400">
                            Sama (0)
                        </span>
                        <span x-show="!selectedId" class="text-sm text-zinc-500 dark:text-zinc-400">-</span>
                    </div>
                </div>
            </div>

            {{-- Notes --}}
            <div>
                <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Alasan Penyesuaian *</label>
                <textarea name="notes" required rows="3" placeholder="Contoh: 2 botol tumpah saat dipindahkan, atau Ditemukan 1 box lebih di rak belakang." class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white box-border custom-scrollbar resize-none">{{ old('notes') }}</textarea>
            </div>
        </div>

        <div class="mt-8 flex items-center justify-end gap-3 pt-6 border-t border-zinc-150/70 dark:border-zinc-800/80">
            <a href="{{ route('admin.inventory.opname.index') }}" class="rounded-xl px-5 py-2.5 text-sm font-bold text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-white dark:bg-zinc-800 dark:hover:text-zinc-900 dark:text-white">Batal</a>
            <button type="submit" class="rounded-xl bg-orange-600 px-6 py-2.5 text-sm font-bold text-zinc-900 dark:text-white shadow-sm transition hover:bg-orange-750 active:scale-95 shadow-orange-600/20">Simpan Penyesuaian</button>
        </div>
    </form>
</div>
