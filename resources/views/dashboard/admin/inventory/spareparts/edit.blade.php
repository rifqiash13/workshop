<div x-data="{
    priceDisplay: '{{ old('price', number_format($sparepart->price, 0, '', '')) }}' ? new Intl.NumberFormat('id-ID').format('{{ old('price', number_format($sparepart->price, 0, '', '')) }}') : '',
    price: '{{ old('price', number_format($sparepart->price, 0, '', '')) }}',
    costPriceDisplay: '{{ old('cost_price', number_format($sparepart->cost_price, 0, '', '')) }}' ? new Intl.NumberFormat('id-ID').format('{{ old('cost_price', number_format($sparepart->cost_price, 0, '', '')) }}') : '',
    costPrice: '{{ old('cost_price', number_format($sparepart->cost_price, 0, '', '')) }}',
    marginPercentage: '{{ old('margin_percentage', $sparepart->margin_percentage ?? '') }}',
    is_active: {{ old('is_active', $sparepart->is_active) ? 'true' : 'false' }},
    allRacks: {{ Js::from($racks) }},
    selectedRackName: '{{ old('rack_name', $sparepart->rack ? $sparepart->rack->name : '') }}',
    selectedRackLevel: '{{ old('rack_level', $sparepart->rack ? $sparepart->rack->level : '') }}',
    selectedRackColumn: '{{ old('rack_column', $sparepart->rack ? $sparepart->rack->column : '') }}',
    rack_id: '{{ old('rack_id', $sparepart->rack_id) }}',
    
    formatNumber(val) {
        if (!val) return '';
        return new Intl.NumberFormat('id-ID').format(val);
    },
    onCostPriceChange(e) {
        const raw = e.target.value.replace(/\D/g, '');
        this.costPrice = raw;
        this.costPriceDisplay = this.formatNumber(raw);
        this.calcPriceFromMargin();
    },
    onMarginChange(e) {
        let val = e.target.value.replace(/[^0-9.]/g, '');
        this.marginPercentage = val;
        this.calcPriceFromMargin();
    },
    onPriceChange(e) {
        const raw = e.target.value.replace(/\D/g, '');
        this.price = raw;
        this.priceDisplay = this.formatNumber(raw);
        this.calcMarginFromPrice();
    },
    calcPriceFromMargin() {
        if (this.costPrice && this.marginPercentage !== '') {
            let cp = parseFloat(this.costPrice);
            let marg = parseFloat(this.marginPercentage) || 0;
            let p = cp + (cp * marg / 100);
            this.price = Math.round(p);
            this.priceDisplay = this.formatNumber(this.price);
        }
    },
    calcMarginFromPrice() {
        if (this.costPrice && this.price) {
            let cp = parseFloat(this.costPrice);
            let p = parseFloat(this.price);
            if (cp > 0) {
                let m = ((p - cp) / cp) * 100;
                this.marginPercentage = m.toFixed(2).replace(/\.00$/, '');
            }
        }
    },
    get nominalProfit() {
        if (!this.costPrice || !this.price) return 0;
        return parseFloat(this.price) - parseFloat(this.costPrice);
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
    onRackNameChange() {
        if (this.selectedRackName) {
            const levels = this.availableLevels;
            if (levels.length > 0) {
                this.selectedRackLevel = levels[0];
                const cols = this.availableColumns;
                if (cols.length > 0) {
                    this.selectedRackColumn = cols[0];
                } else {
                    this.selectedRackColumn = '';
                }
            } else {
                this.selectedRackLevel = '';
                this.selectedRackColumn = '';
            }
        } else {
            this.selectedRackLevel = '';
            this.selectedRackColumn = '';
        }
        this.updateRackId();
    },
    onRackLevelChange() {
        if (this.selectedRackLevel) {
            const cols = this.availableColumns;
            if (cols.length > 0) {
                this.selectedRackColumn = cols[0];
            } else {
                this.selectedRackColumn = '';
            }
        } else {
            this.selectedRackColumn = '';
        }
        this.updateRackId();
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
}" class="space-y-6 sm:space-y-8 animate-in fade-in duration-700 w-full max-w-full overflow-hidden">

    <div class="flex items-center gap-3 sm:gap-4 w-full">
        <a href="{{ route('admin.spareparts.index') }}" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-zinc-100 text-zinc-600 transition hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-400 dark:hover:bg-zinc-700 dark:hover:text-zinc-900 dark:text-white no-underline">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <h2 class="text-lg sm:text-xl font-bold text-zinc-900 dark:text-white truncate">Edit Sparepart: <span class="text-orange-500">{{ $sparepart->name }}</span></h2>
    </div>

    @if($errors->any())
        <div class="flex flex-col gap-1 rounded-2xl border border-red-500/20 bg-red-500/10 px-4 py-3 sm:px-5 sm:py-4 text-sm font-semibold text-red-700 dark:text-red-400 box-border w-full">
            <div class="flex items-center gap-3">
                <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>Terdapat kesalahan pengisian form:</span>
            </div>
            <ul class="ml-8 list-disc text-xs mt-1 font-medium leading-normal">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="rounded-2xl md:rounded-[32px] border border-zinc-200 bg-white p-4 sm:p-6 md:p-8 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 w-full max-w-full box-border overflow-hidden">
        <form action="{{ route('admin.spareparts.update', $sparepart->id) }}" method="POST" class="w-full max-w-full box-border">
            @csrf
            @method('PUT')
            
            <div class="grid gap-6 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Nama Barang *</label>
                    <input type="text" name="name" value="{{ old('name', $sparepart->name) }}" required placeholder="Contoh: Kampas Rem Depan Vario"
                        class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-orange-500 box-border">
                </div>
                
                <div>
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Part Number / SKU (Unik) (Opsional)</label>
                    <div class="relative w-full">
                        <input type="text" id="part_number_input" name="sku" value="{{ old('sku', $sparepart->sku) }}" placeholder="Contoh: 06455-KVB-T01"
                            class="w-full rounded-xl border border-zinc-200 bg-zinc-50 pl-4 pr-12 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-orange-500 box-border">
                        {{-- Scan Button (Mobile Camera) --}}
                        <button type="button" @click="$dispatch('open-modal', 'camera-scanner-modal')" class="absolute right-2 top-1/2 -translate-y-1/2 flex h-8 w-8 items-center justify-center rounded-lg bg-orange-100 text-orange-600 transition hover:bg-orange-650 hover:text-zinc-900 dark:text-white dark:bg-orange-950/40 dark:text-orange-400 border-none cursor-pointer">
                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Satuan (Unit) *</label>
                    <div class="relative w-full">
                        <select name="unit" required
                            class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white box-border">
                            @php $oldUnit = old('unit', $sparepart->unit); @endphp
                            <option value="Pcs" {{ $oldUnit == 'Pcs' ? 'selected' : '' }}>Pcs (Pieces)</option>
                            <option value="Set" {{ $oldUnit == 'Set' ? 'selected' : '' }}>Set</option>
                            <option value="Botol" {{ $oldUnit == 'Botol' ? 'selected' : '' }}>Botol</option>
                            <option value="Liter" {{ $oldUnit == 'Liter' ? 'selected' : '' }}>Liter</option>
                            <option value="Box" {{ $oldUnit == 'Box' ? 'selected' : '' }}>Box</option>
                            <option value="Pasang" {{ $oldUnit == 'Pasang' ? 'selected' : '' }}>Pasang</option>
                            <option value="Roll" {{ $oldUnit == 'Roll' ? 'selected' : '' }}>Roll</option>
                            <option value="Kaleng" {{ $oldUnit == 'Kaleng' ? 'selected' : '' }}>Kaleng</option>
                        </select>
                    </div>
                </div>
                
                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-4 border border-zinc-150/70 bg-zinc-50/50 p-4 rounded-2xl dark:border-zinc-800 dark:bg-zinc-800/30">
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Harga Modal (HPP) *</label>
                        <div class="relative w-full">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-bold text-zinc-500 dark:text-zinc-400">Rp</span>
                            <input type="text" inputmode="numeric" :value="costPriceDisplay" @input="onCostPriceChange($event)" @focus="$event.target.select()" required placeholder="0" autocomplete="off"
                                class="w-full rounded-xl border border-zinc-200 bg-white py-3 pl-11 pr-4 text-sm font-bold outline-none transition focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white dark:focus:border-orange-500 box-border">
                            <input type="hidden" name="cost_price" :value="costPrice">
                        </div>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Margin (%)</label>
                        <div class="relative w-full">
                            <input type="text" inputmode="decimal" x-model="marginPercentage" @input="onMarginChange($event)" @focus="$event.target.select()" placeholder="0" autocomplete="off"
                                class="w-full rounded-xl border border-zinc-200 bg-white py-3 pl-4 pr-10 text-sm font-bold text-blue-600 outline-none transition focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-900 dark:text-blue-400 dark:focus:border-orange-500 box-border">
                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-sm font-bold text-zinc-500 dark:text-zinc-400">%</span>
                            <input type="hidden" name="margin_percentage" :value="marginPercentage">
                        </div>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Harga Jual *</label>
                        <div class="relative w-full">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-bold text-zinc-500 dark:text-zinc-400">Rp</span>
                            <input type="text" inputmode="numeric" :value="priceDisplay" @input="onPriceChange($event)" @focus="$event.target.select()" required placeholder="0" autocomplete="off"
                                class="w-full rounded-xl border border-zinc-200 bg-white py-3 pl-11 pr-4 text-sm font-bold text-emerald-600 outline-none transition focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-900 dark:focus:border-orange-500 box-border">
                            <input type="hidden" name="price" :value="price">
                        </div>
                    </div>
                    
                    <div class="md:col-span-3 mt-1" x-show="nominalProfit !== 0" x-transition>
                        <div class="flex items-center gap-2 text-xs font-bold" :class="nominalProfit > 0 ? 'text-emerald-600' : 'text-red-500'">
                            <svg x-show="nominalProfit > 0" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 14-4-4-6 6"/></svg>
                            <svg x-show="nominalProfit < 0" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 17h8m0 0V9m0 8l-8-14-4 4-6-6"/></svg>
                            <span>Profit: Rp <span x-text="formatNumber(Math.abs(nominalProfit))"></span></span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 w-full">
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Stok Barang *</label>
                        <input type="number" name="stock" value="{{ old('stock', $sparepart->stock) }}" required min="0"
                            class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-orange-500 box-border">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Min. Stok *</label>
                        <input type="number" name="min_stock" value="{{ old('min_stock', $sparepart->min_stock) }}" required min="0"
                            class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-orange-500 box-border">
                    </div>
                </div>

                {{-- Rack Integration --}}
                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-4 border-t border-zinc-100 pt-6 dark:border-zinc-800 mt-2 w-full">
                    <div class="md:col-span-3 mb-1">
                        <label class="block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Pilih Lokasi Rak (Opsional)</label>
                        <input type="hidden" name="rack_id" x-model="rack_id">
                        <input type="hidden" name="rack_name" x-model="selectedRackName">
                        <input type="hidden" name="rack_level" x-model="selectedRackLevel">
                        <input type="hidden" name="rack_column" x-model="selectedRackColumn">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Nama Rak</label>
                        <div class="relative w-full">
                            <select x-model="selectedRackName" @change="onRackNameChange()"
                                class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white box-border">
                                <option value="">— Pilih Rak —</option>
                                <template x-for="name in uniqueRackNames" :key="name">
                                    <option :value="name" x-text="name"></option>
                                </template>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Tingkat</label>
                        <div class="relative w-full">
                            <select x-model="selectedRackLevel" @change="onRackLevelChange()" :disabled="!selectedRackName"
                                class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition disabled:opacity-50 focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white box-border">
                                <option value="">— Tingkat —</option>
                                <template x-for="lvl in availableLevels" :key="lvl">
                                    <option :value="lvl" x-text="'L' + lvl"></option>
                                </template>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Kolom</label>
                        <div class="relative w-full">
                            <select x-model="selectedRackColumn" @change="updateRackId()" :disabled="!selectedRackLevel"
                                class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition disabled:opacity-50 focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white box-border">
                                <option value="">— Kolom —</option>
                                <template x-for="col in availableColumns" :key="col">
                                    <option :value="col" x-text="col"></option>
                                </template>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="md:col-span-2 w-full">
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Keterangan / Deskripsi</label>
                    <textarea name="description" rows="3" class="w-full resize-none rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 box-border">{{ old('description', $sparepart->description) }}</textarea>
                </div>
                
                <div class="md:col-span-2 flex items-center gap-3 bg-zinc-50 dark:bg-zinc-800/50 p-4 rounded-xl w-full box-border">
                    <div class="relative flex h-6 w-11 flex-shrink-0 cursor-pointer items-center rounded-full transition-colors" :class="is_active ? 'bg-emerald-500' : 'bg-zinc-300 dark:bg-zinc-600'">
                        <input type="checkbox" name="is_active" value="1" class="hidden" x-model="is_active">
                        <div class="h-4 w-4 transform rounded-full bg-white shadow transition-transform" :class="is_active ? 'translate-x-6' : 'translate-x-1'"></div>
                    </div>
                    <span class="text-sm font-bold text-zinc-700 dark:text-zinc-300">Barang Aktif (Tersedia)</span>
                </div>
            </div>

            <div class="mt-8 flex flex-col-reverse sm:flex-row items-center justify-end gap-3 sm:gap-4 border-t border-zinc-100 dark:border-zinc-800 pt-6 w-full max-w-full box-border">
                <a href="{{ route('admin.spareparts.index') }}"
                    class="w-full sm:w-auto text-center rounded-xl border border-zinc-200 bg-white px-6 py-3 text-sm font-bold text-zinc-600 transition hover:bg-zinc-50 active:scale-95 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-700 no-underline box-border">
                    Batal
                </a>
                <button type="submit"
                    class="w-full sm:w-auto flex items-center justify-center gap-2 rounded-xl bg-orange-600 px-8 py-3 text-sm font-bold text-zinc-900 dark:text-white shadow-sm transition hover:bg-orange-700 active:scale-95 cursor-pointer border-none box-border">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    {{-- Barcode Scanner Modal --}}
    <x-ui.modal name="camera-scanner-modal" icon="camera" accent="orange" maxWidth="md">
        <x-slot:body>
            <h3 class="text-lg font-bold text-zinc-900 dark:text-white mb-2">Scan Barcode / SKU</h3>
            <p class="text-xs text-zinc-500 mb-4">Arahkan kamera HP Anda ke barcode produk atau tulisan SKU secara horizontal.</p>
            
            {{-- Mode Switcher --}}
            <div class="mb-4 flex p-1 bg-zinc-100 dark:bg-zinc-800 rounded-xl">
                <button type="button" id="btn-mode-barcode" onclick="setScanMode('barcode')" class="flex-1 py-2 text-xs font-bold rounded-lg bg-white dark:bg-zinc-700 text-zinc-950 dark:text-white shadow-sm border-none cursor-pointer transition">
                    📷 Pindai Barcode
                </button>
                <button type="button" id="btn-mode-sku" onclick="setScanMode('sku')" class="flex-1 py-2 text-xs font-bold rounded-lg text-zinc-500 dark:text-zinc-400 border-none cursor-pointer transition">
                    📝 Pindai Teks SKU (OCR)
                </button>
            </div>

            {{-- Camera Switch Button (WhatsApp style) --}}
            <div class="mb-4 flex items-center justify-between bg-zinc-50 dark:bg-zinc-800/50 p-3 rounded-xl border border-zinc-200/50 dark:border-zinc-700/50">
                <span class="text-xs font-bold text-zinc-500 dark:text-zinc-400">Arahkan ke Barcode / SKU</span>
                <button type="button" id="camera-switch-btn" onclick="toggleCamera()" class="flex items-center gap-2 rounded-lg bg-orange-600 px-3 py-1.5 text-xs font-bold text-zinc-900 dark:text-white shadow-sm transition hover:bg-orange-700 active:scale-95 cursor-pointer border-none">
                    <svg class="h-3.5 w-3.5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 7.89M9 11l3-3 3 3m-3-3v12"/></svg>
                    Balik Kamera
                </button>
            </div>

            {{-- OCR Loading / Live Status Indicator --}}
            <div id="ocr-loading-indicator" class="mb-4 hidden p-2.5 bg-orange-500/10 border border-orange-500/20 text-orange-500 dark:text-orange-400 text-xs font-bold rounded-xl text-center"></div>

            {{-- Camera Viewport --}}
            <div class="relative w-full overflow-hidden rounded-2xl bg-black aspect-video border border-zinc-200 dark:border-zinc-800">
                <div id="scanner-reader" class="w-full h-full"></div>
                <div class="absolute inset-0 border-2 border-dashed border-orange-500/50 pointer-events-none rounded-xl m-8 flex items-center justify-center">
                    <div class="w-full h-0.5 bg-red-500 animate-pulse"></div>
                </div>
            </div>
            
            <div id="scanner-success" class="mt-4 p-3.5 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-semibold rounded-2xl text-center hidden">
                ✓ SKU Terdeteksi: <span id="scanned-sku-val" class="font-bold text-zinc-900 dark:text-white underline"></span>
            </div>
            
            <div id="scanner-error" class="mt-2 text-xs text-red-500 hidden text-center"></div>
        </x-slot:body>
        <x-slot:footer>
            <button type="button" onclick="stopScanner()" class="rounded-xl border border-zinc-200 bg-white px-5 py-2.5 text-sm font-semibold text-zinc-600 transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300">Tutup</button>
        </x-slot:footer>
    </x-ui.modal>

    @push('scripts')
    @php
        $validSKUs = \App\Models\Sparepart::pluck('part_number')->filter()->unique()->values();
    @endphp
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script>
        const validSKUs = @json($validSKUs);
        let html5QrcodeScanner = null;
        let lastScannedCode = null;
        let lastScanTime = 0;
        let currentFacingMode = "environment";
        let ocrInterval = null;
        let isProcessingOCR = false;
        let scanMode = "barcode";

        function startScanner() {
            // Reset state
            lastScannedCode = null;
            lastScanTime = 0;
            
            const errorDiv = document.getElementById('scanner-error');
            if (errorDiv) {
                errorDiv.classList.add('hidden');
                errorDiv.innerText = '';
            }

            const successDiv = document.getElementById('scanner-success');
            if (successDiv) {
                successDiv.classList.add('hidden');
            }

            // Initialize scanner with prioritized 1D and 2D barcode formats
            html5QrcodeScanner = new Html5Qrcode("scanner-reader", {
                formatsToSupport: [
                    Html5QrcodeSupportedFormats.CODE_128,
                    Html5QrcodeSupportedFormats.CODE_39,
                    Html5QrcodeSupportedFormats.EAN_13,
                    Html5QrcodeSupportedFormats.EAN_8,
                    Html5QrcodeSupportedFormats.UPC_A,
                    Html5QrcodeSupportedFormats.UPC_E,
                    Html5QrcodeSupportedFormats.ITF,
                    Html5QrcodeSupportedFormats.QR_CODE
                ]
            });

            // Start scanner with active facing mode
            startScannerWithFacingMode(currentFacingMode);
        }

        function startScannerWithFacingMode(facingMode) {
            const config = { 
                fps: 30, 
                qrbox: (viewfinderWidth, viewfinderHeight) => {
                    const boxWidth = Math.floor(viewfinderWidth * 0.95);
                    const boxHeight = Math.floor(viewfinderHeight * 0.85);
                    return {
                        width: Math.max(boxWidth, 260),
                        height: Math.max(boxHeight, 180)
                    };
                },
                videoConstraints: {
                    facingMode: facingMode,
                    width: { ideal: 1920 },
                    height: { ideal: 1080 }
                },
                experimentalFeatures: {
                    useBarCodeDetectorIfSupported: true
                }
            };

            html5QrcodeScanner.start(
                { facingMode: facingMode },
                config,
                successCallback,
                errorCallback
            ).catch(err => {
                console.warn(`Failed HD start for ${facingMode}, retrying with basic constraints`, err);
                return html5QrcodeScanner.start(
                    { facingMode: facingMode },
                    { 
                        fps: 25, 
                        qrbox: { width: 320, height: 240 }
                    },
                    successCallback,
                    errorCallback
                );
            }).catch(err => {
                console.error("Scanner failed completely", err);
                const errorDiv = document.getElementById('scanner-error');
                if (errorDiv) {
                    errorDiv.classList.remove('hidden');
                    errorDiv.innerText = "Gagal mengakses kamera. Pastikan izin kamera telah diberikan dan gunakan HTTPS.";
                }
            });
        }

        function toggleCamera() {
            currentFacingMode = currentFacingMode === "environment" ? "user" : "environment";
            
            // Spin animation for switch button
            const btn = document.getElementById('camera-switch-btn');
            if (btn) {
                const svg = btn.querySelector('svg');
                if (svg) {
                    svg.classList.add('rotate-180');
                    setTimeout(() => svg.classList.remove('rotate-180'), 300);
                }
            }

            if (html5QrcodeScanner) {
                html5QrcodeScanner.stop().then(() => {
                    startScannerWithFacingMode(currentFacingMode);
                }).catch(err => {
                    console.error("Failed to stop scanner for toggle", err);
                    startScannerWithFacingMode(currentFacingMode);
                });
            } else {
                startScannerWithFacingMode(currentFacingMode);
            }
        }

        function setScanMode(mode) {
            scanMode = mode;
            const btnBarcode = document.getElementById('btn-mode-barcode');
            const btnSku = document.getElementById('btn-mode-sku');
            const ocrIndicator = document.getElementById('ocr-loading-indicator');

            if (mode === 'barcode') {
                btnBarcode.className = "flex-1 py-2 text-xs font-bold rounded-lg bg-white dark:bg-zinc-700 text-zinc-950 dark:text-white shadow-sm border-none cursor-pointer transition";
                btnSku.className = "flex-1 py-2 text-xs font-bold rounded-lg text-zinc-500 dark:text-zinc-400 border-none cursor-pointer transition";
                if (ocrIndicator) ocrIndicator.classList.add('hidden');
                stopOCR();
            } else {
                btnSku.className = "flex-1 py-2 text-xs font-bold rounded-lg bg-white dark:bg-zinc-700 text-zinc-950 dark:text-white shadow-sm border-none cursor-pointer transition";
                btnBarcode.className = "flex-1 py-2 text-xs font-bold rounded-lg text-zinc-500 dark:text-zinc-400 border-none cursor-pointer transition";
                startOCR();
            }
        }

        function startOCR() {
            if (ocrInterval) clearInterval(ocrInterval);
            
            const ocrIndicator = document.getElementById('ocr-loading-indicator');
            if (ocrIndicator) {
                ocrIndicator.classList.remove('hidden');
                ocrIndicator.innerText = "Menyiapkan sensor teks SKU...";
            }

            // Dynamically load Tesseract if not present
            if (typeof Tesseract === 'undefined') {
                const script = document.createElement('script');
                script.src = "https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js";
                script.onload = () => {
                    runOCRInterval();
                };
                document.head.appendChild(script);
            } else {
                runOCRInterval();
            }
        }

        function stopOCR() {
            if (ocrInterval) {
                clearInterval(ocrInterval);
                ocrInterval = null;
            }
            isProcessingOCR = false;
        }

        function runOCRInterval() {
            const ocrIndicator = document.getElementById('ocr-loading-indicator');
            if (ocrIndicator) {
                ocrIndicator.innerText = "📷 Arahkan kamera ke teks SKU (Sensor Teks Aktif)";
            }

            ocrInterval = setInterval(async () => {
                if (isProcessingOCR || scanMode !== "sku") return;
                
                const videoEl = document.querySelector('#scanner-reader video');
                if (!videoEl || videoEl.paused || videoEl.ended) return;

                isProcessingOCR = true;
                if (ocrIndicator) {
                    ocrIndicator.innerHTML = '<span class="inline-block animate-spin mr-1.5 h-3 w-3 rounded-full border-2 border-orange-500 border-t-transparent"></span> Membaca teks SKU...';
                }

                try {
                    const canvas = document.createElement('canvas');
                    canvas.width = videoEl.videoWidth || 640;
                    canvas.height = videoEl.videoHeight || 480;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(videoEl, 0, 0, canvas.width, canvas.height);

                    // Run Web OCR with Tesseract
                    const result = await Tesseract.recognize(canvas, 'eng');
                    const text = result.data.text || "";
                    console.log("OCR Text Detected:", text);

                    // Cross-reference OCR text with database spare part SKUs
                    let matchedSKU = null;
                    const normalizedText = text.replace(/[^a-zA-Z0-9]/g, '').toLowerCase();

                    if (normalizedText.length > 0) {
                        for (const rawSku of validSKUs) {
                            const normalizedSku = rawSku.replace(/[^a-zA-Z0-9]/g, '').toLowerCase();
                            if (normalizedSku.length >= 4 && normalizedText.includes(normalizedSku)) {
                                matchedSKU = rawSku;
                                break;
                            }
                        }
                    }

                    if (matchedSKU) {
                        successCallback(matchedSKU);
                        // Automagically return to barcode mode on success
                        setScanMode('barcode');
                    } else {
                        if (ocrIndicator) {
                            ocrIndicator.innerText = "📷 Arahkan kamera ke teks SKU (Sensor Teks Aktif)";
                        }
                    }
                } catch (err) {
                    console.error("OCR recognition error:", err);
                } finally {
                    isProcessingOCR = false;
                }
            }, 1800);
        }

        const successCallback = (decodedText, decodedResult) => {
            const now = Date.now();
            if (decodedText === lastScannedCode && (now - lastScanTime < 2000)) {
                return;
            }
            
            lastScannedCode = decodedText;
            lastScanTime = now;

            // Success callback: populate the outer page's input field
            document.getElementById('part_number_input').value = decodedText;
            
            // Audio feedback (beep)
            try {
                const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                const osc = audioCtx.createOscillator();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(800, audioCtx.currentTime);
                osc.connect(audioCtx.destination);
                osc.start();
                osc.stop(audioCtx.currentTime + 0.12);
            } catch (e) {
                console.log('Beep audio not supported or blocked');
            }

            // Show success notification inside modal
            const successDiv = document.getElementById('scanner-success');
            const skuVal = document.getElementById('scanned-sku-val');
            if (successDiv && skuVal) {
                skuVal.innerText = decodedText;
                successDiv.classList.remove('hidden');
            }
        };

        const errorCallback = (errorMessage) => {
            // Ignore verbose errors
        };

        function stopScanner() {
            stopOCR();
            if (html5QrcodeScanner) {
                html5QrcodeScanner.stop().then(() => {
                    html5QrcodeScanner = null;
                    // Close modal using dispatch
                    window.dispatchEvent(new CustomEvent('close-modal', { detail: 'camera-scanner-modal' }));
                }).catch(err => {
                    console.error("Failed to stop scanner", err);
                    html5QrcodeScanner = null;
                    window.dispatchEvent(new CustomEvent('close-modal', { detail: 'camera-scanner-modal' }));
                });
            } else {
                window.dispatchEvent(new CustomEvent('close-modal', { detail: 'camera-scanner-modal' }));
            }
        }

        // Connect Alpine Modal Event
        window.addEventListener('open-modal', (event) => {
            if (event.detail === 'camera-scanner-modal') {
                setTimeout(startScanner, 200);
            }
        });

        window.addEventListener('close-modal', (event) => {
            if (event.detail === 'camera-scanner-modal') {
                stopOCR();
                if (html5QrcodeScanner) {
                    html5QrcodeScanner.stop().then(() => { html5QrcodeScanner = null; }).catch(() => {});
                }
            }
        });
    </script>
    @endpush
</div>
