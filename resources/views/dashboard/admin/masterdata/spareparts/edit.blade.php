<div x-data="{
    priceDisplay: '{{ old('price', number_format($sparepart->price, 0, '', '')) }}' ? new Intl.NumberFormat('id-ID').format('{{ old('price', number_format($sparepart->price, 0, '', '')) }}') : '',
    price: '{{ old('price', number_format($sparepart->price, 0, '', '')) }}',
    is_active: {{ old('is_active', $sparepart->is_active) ? 'true' : 'false' }},
    allRacks: {{ Js::from($racks) }},
    selectedRackName: '{{ old('rack_name', $sparepart->rack ? $sparepart->rack->name : '') }}',
    selectedRackLevel: '{{ old('rack_level', $sparepart->rack ? $sparepart->rack->level : '') }}',
    selectedRackColumn: '{{ old('rack_column', $sparepart->rack ? $sparepart->rack->column : '') }}',
    rack_id: '{{ old('rack_id', $sparepart->rack_id) }}',
    formatPrice(e) {
        const raw = e.target.value.replace(/\D/g, '');
        this.price = raw;
        this.priceDisplay = raw ? new Intl.NumberFormat('id-ID').format(raw) : '';
        this.$nextTick(() => { e.target.value = this.priceDisplay; });
    },
    get uniqueRackNames() {
        return [...new Set(this.allRacks.map(r => r.name))];
    },
    get availableLevels() {
        if (!this.selectedRackName) return [];
        return [...new Set(this.allRacks.filter(r => r.name === this.selectedRackName).map(r => r.level))];
    },
    get availableColumns() {
        if (!this.selectedRackName || !this.selectedRackLevel) return [];
        return this.allRacks.filter(r => r.name === this.selectedRackName && r.level == this.selectedRackLevel).map(r => r.column);
    },
    updateRackId() {
        const r = this.allRacks.find(r => r.name === this.selectedRackName && r.level == this.selectedRackLevel && r.column === this.selectedRackColumn);
        this.rack_id = r ? r.id : '';
    },
    init() {
        if(this.rack_id && !this.selectedRackName) {
            const rack = this.allRacks.find(r => r.id == this.rack_id);
            if(rack) {
                this.selectedRackName = rack.name;
                this.selectedRackLevel = rack.level;
                this.selectedRackColumn = rack.column;
            }
        }
    }
}" class="space-y-8 animate-in fade-in duration-700 w-full">

    <div class="flex items-center gap-4">
        <a href="{{ route('admin.spareparts.index') }}" class="flex h-10 w-10 items-center justify-center rounded-xl bg-zinc-100 text-zinc-600 transition hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-400 dark:hover:bg-zinc-700 dark:hover:text-white no-underline">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <h2 class="text-xl font-bold text-zinc-900 dark:text-white">Edit Sparepart: <span class="text-orange-500">{{ $sparepart->name }}</span></h2>
    </div>

    @if($errors->any())
        <div class="flex flex-col gap-1 rounded-2xl border border-red-500/20 bg-red-500/10 px-5 py-4 text-sm font-semibold text-red-700 dark:text-red-400">
            <div class="flex items-center gap-3">
                <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>Terdapat kesalahan pengisian form:</span>
            </div>
            <ul class="ml-8 list-disc text-xs mt-1 font-medium">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="rounded-[32px] border border-zinc-200 bg-white p-6 md:p-8 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        <form action="{{ route('admin.spareparts.update', $sparepart->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="grid gap-6 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Nama Barang *</label>
                    <input type="text" name="name" value="{{ old('name', $sparepart->name) }}" required placeholder="Contoh: Kampas Rem Depan Vario"
                        class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                </div>
                
                <div>
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Part Number / SKU (Unik) *</label>
                    <input type="text" name="sku" value="{{ old('sku', $sparepart->sku) }}" required placeholder="Contoh: 06455-KVB-T01"
                        class="w-full rounded-xl border border-orange-200 bg-orange-50/50 px-4 py-3 text-sm font-bold text-orange-600 outline-none transition focus:border-orange-500 focus:bg-white dark:border-orange-800/40 dark:bg-orange-500/5">
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Satuan (Unit) *</label>
                    <input type="text" name="unit" value="{{ old('unit', $sparepart->unit) }}" required placeholder="Contoh: Pcs, Set, Liter"
                        class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                </div>
                
                <div>
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Harga Jual (Rp) *</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-bold text-zinc-400">Rp</span>
                        <input type="text" inputmode="numeric" :value="priceDisplay" @input="formatPrice($event)" @focus="$event.target.select()" required placeholder="0" autocomplete="off"
                            class="w-full rounded-xl border border-zinc-200 bg-zinc-50 py-3 pl-11 pr-4 text-sm font-bold text-emerald-600 outline-none transition focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800">
                        <input type="hidden" name="price" :value="price">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Stok Barang *</label>
                        <input type="number" name="stock" value="{{ old('stock', $sparepart->stock) }}" required min="0"
                            class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Min. Stok *</label>
                        <input type="number" name="min_stock" value="{{ old('min_stock', $sparepart->min_stock) }}" required min="0"
                            class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                    </div>
                </div>

                {{-- Rack Integration --}}
                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-4 border-t border-zinc-100 pt-6 dark:border-zinc-800 mt-2">
                    <div class="md:col-span-3 mb-1">
                        <label class="block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Pilih Lokasi Rak (Opsional)</label>
                        <input type="hidden" name="rack_id" x-model="rack_id">
                        <input type="hidden" name="rack_name" x-model="selectedRackName">
                        <input type="hidden" name="rack_level" x-model="selectedRackLevel">
                        <input type="hidden" name="rack_column" x-model="selectedRackColumn">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Nama Rak</label>
                        <select x-model="selectedRackName" @change="selectedRackLevel = ''; selectedRackColumn = ''; updateRackId()"
                            class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white appearance-none">
                            <option value="">— Pilih Rak —</option>
                            <template x-for="name in uniqueRackNames" :key="name">
                                <option :value="name" x-text="name"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Tingkat</label>
                        <select x-model="selectedRackLevel" @change="selectedRackColumn = ''; updateRackId()" :disabled="!selectedRackName"
                            class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition disabled:opacity-50 focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white appearance-none">
                            <option value="">— Tingkat —</option>
                            <template x-for="lvl in availableLevels" :key="lvl">
                                <option :value="lvl" x-text="'L' + lvl"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Kolom</label>
                        <select x-model="selectedRackColumn" @change="updateRackId()" :disabled="!selectedRackLevel"
                            class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition disabled:opacity-50 focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white appearance-none">
                            <option value="">— Kolom —</option>
                            <template x-for="col in availableColumns" :key="col">
                                <option :value="col" x-text="col"></option>
                            </template>
                        </select>
                    </div>
                </div>

                <div class="md:col-span-2">
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Keterangan / Deskripsi</label>
                    <textarea name="description" rows="3" class="w-full resize-none rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300">{{ old('description', $sparepart->description) }}</textarea>
                </div>
                
                <div class="md:col-span-2 flex items-center gap-3 bg-zinc-50 dark:bg-zinc-800/50 p-4 rounded-xl">
                    <div class="relative flex h-6 w-11 flex-shrink-0 cursor-pointer items-center rounded-full transition-colors" :class="is_active ? 'bg-emerald-500' : 'bg-zinc-300 dark:bg-zinc-600'">
                        <input type="checkbox" name="is_active" value="1" class="hidden" x-model="is_active">
                        <div class="h-4 w-4 transform rounded-full bg-white shadow transition-transform" :class="is_active ? 'translate-x-6' : 'translate-x-1'"></div>
                    </div>
                    <span class="text-sm font-bold text-zinc-700 dark:text-zinc-300">Barang Aktif (Tersedia)</span>
                </div>
            </div>

            <div class="mt-8 flex items-center justify-end gap-4 border-t border-zinc-100 dark:border-zinc-800 pt-6">
                <a href="{{ route('admin.spareparts.index') }}"
                    class="rounded-xl border border-zinc-200 bg-white px-6 py-3 text-sm font-bold text-zinc-600 transition hover:bg-zinc-50 active:scale-95 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-700 no-underline">
                    Batal
                </a>
                <button type="submit"
                    class="flex items-center gap-2 rounded-xl bg-orange-600 px-8 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-orange-700 active:scale-95 cursor-pointer border-none">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
