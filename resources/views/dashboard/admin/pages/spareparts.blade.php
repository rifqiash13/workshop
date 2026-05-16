<div x-data="{
    editMode: false,
    searchQuery: '',
    sortPrice: '',
    priceDisplay: '',
    deleteTarget: null,
    allRacks: {{ Js::from($racks) }},
    selectedRackName: '',
    selectedRackLevel: '',
    selectedRackColumn: '',
    formData: { id:'', name:'', brand:'', part_number:'', price:'', stock:'', description:'', is_active:true, rack_id:'', rack_position:'' },
    openCreate() {
        this.editMode = false;
        this.priceDisplay = '';
        this.selectedRackName = '';
        this.selectedRackLevel = '';
        this.selectedRackColumn = '';
        this.formData = { id:'', name:'', brand:'', part_number:'', price:'', stock:'', description:'', is_active:true, rack_id:'', rack_position:'' };
        this.$dispatch('open-modal','sparepart-modal');
    },
    openEdit(item) {
        this.editMode = true;
        this.formData = { ...item };
        this.priceDisplay = item.price ? new Intl.NumberFormat('id-ID').format(item.price) : '';
        if (item.rack_id) {
            const rack = this.allRacks.find(r => r.id === item.rack_id);
            if (rack) {
                this.selectedRackName = rack.name;
                this.selectedRackLevel = rack.level;
                this.selectedRackColumn = rack.column;
            }
        } else {
            this.selectedRackName = '';
            this.selectedRackLevel = '';
            this.selectedRackColumn = '';
        }
        this.$dispatch('open-modal','sparepart-modal');
    },
    confirmDelete(id, name) {
        this.deleteTarget = { id, name };
        this.$dispatch('open-modal','sparepart-delete-confirm');
    },
    formatPrice(e) {
        const raw = e.target.value.replace(/\D/g, '');
        this.formData.price = raw;
        this.priceDisplay = raw ? new Intl.NumberFormat('id-ID').format(raw) : '';
        this.$nextTick(() => { e.target.value = this.priceDisplay; });
    },
    matchesSearch(name, partNumber, brand) {
        if (!this.searchQuery) return true;
        const q = this.searchQuery.toLowerCase();
        return name.toLowerCase().includes(q) || partNumber.toLowerCase().includes(q) || brand.toLowerCase().includes(q);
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
        this.formData.rack_id = r ? r.id : '';
    }
}" class="space-y-8 animate-in fade-in duration-700">

    @if(session('success'))
        <div class="flex items-center gap-3 rounded-2xl border border-emerald-500/20 bg-emerald-500/10 px-5 py-4 text-sm font-semibold text-emerald-700 dark:text-emerald-400">
            <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- Stats --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-4">
        <div class="lg:col-span-2 relative overflow-hidden rounded-[40px] border border-zinc-200 bg-white p-8 shadow-xl dark:border-zinc-800 dark:bg-zinc-900">
            <div class="relative z-10 flex h-full flex-col justify-between">
                <div>
                    <h3 class="flex items-center gap-2 text-xl font-black tracking-tight text-zinc-900 dark:text-white">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-orange-100 text-orange-600 dark:bg-orange-900/30">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1l-3 3h2v5h2V8h2l-3-3V4zM8 4h8a2 2 0 012 2v12a2 2 0 01-2 2H8a2 2 0 01-2-2V6a2 2 0 012-2z"/></svg>
                        </span>
                        Quick Stock Entry (Barcode)
                    </h3>
                    <p class="mt-2 text-sm font-medium text-zinc-500">Scan barcode atau masukkan Part Number untuk menambah stok instan.</p>
                </div>
                <form action="{{ route('admin.spareparts.quick_update') }}" method="POST" class="mt-6 flex gap-3">
                    @csrf
                    <div class="relative flex-1">
                        <input type="text" name="part_number" placeholder="Scan Barcode / SKU..." class="w-full rounded-2xl border border-zinc-100 bg-zinc-50 px-5 py-4 text-sm font-bold outline-none transition-all focus:border-orange-500 focus:bg-white focus:ring-4 dark:border-zinc-800 dark:bg-zinc-800/50">
                    </div>
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="rounded-2xl bg-zinc-900 px-6 py-4 text-sm font-black text-white transition-all hover:bg-orange-600 active:scale-95 dark:bg-white dark:text-zinc-900">Tambah</button>
                </form>
            </div>
        </div>

        <div class="rounded-[40px] border border-zinc-200 bg-white p-8 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400">Total Item</p>
            <h3 class="mt-2 text-4xl font-black text-zinc-900 dark:text-white">{{ count($spareparts) }}</h3>
            <div class="mt-4 text-xs font-bold text-emerald-600">
                Rp {{ number_format($spareparts->sum(fn($s) => $s->price * $s->stock), 0, ',', '.') }}
            </div>
        </div>

        <div class="rounded-[40px] border border-zinc-200 bg-white p-8 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-red-500">Stok Menipis</p>
            <h3 class="mt-2 text-4xl font-black text-zinc-900 dark:text-white">{{ $spareparts->where('stock', '<', 10)->count() }}</h3>
            <div class="mt-4 flex items-center gap-2 text-xs font-bold text-red-500">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                Perlu Re-stock
            </div>
        </div>
    </div>

    {{-- Table Section --}}
    <div class="rounded-[48px] border border-zinc-200 bg-white p-2 shadow-2xl dark:border-zinc-800 dark:bg-zinc-900">

        {{-- Toolbar --}}
        <div class="flex flex-wrap items-center justify-between gap-3 p-6">
            <div class="flex items-center gap-3">
                <h2 class="text-xl font-black tracking-tight text-zinc-900 dark:text-white">Inventory Sparepart</h2>
                <div class="h-6 w-px bg-zinc-200 dark:bg-zinc-800"></div>
                <button @click="openCreate()" class="flex items-center gap-2 rounded-2xl bg-orange-600 px-4 py-2 text-xs font-black text-white transition hover:bg-orange-700 active:scale-95">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Daftarkan Barang
                </button>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                {{-- Price Filter --}}
                <div class="flex rounded-2xl border border-zinc-200 bg-zinc-50 p-1 dark:border-zinc-700 dark:bg-zinc-800">
                    <button @click="sortPrice = ''" :class="sortPrice === '' ? 'bg-white shadow-sm dark:bg-zinc-700 text-zinc-900 dark:text-white' : 'text-zinc-500'" class="rounded-xl px-3 py-1.5 text-xs font-bold transition">Semua</button>
                    <button @click="sortPrice = 'asc'" :class="sortPrice === 'asc' ? 'bg-white shadow-sm dark:bg-zinc-700 text-emerald-600' : 'text-zinc-500'" class="flex items-center gap-1 rounded-xl px-3 py-1.5 text-xs font-bold transition">
                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/></svg>
                        Harga Rendah
                    </button>
                    <button @click="sortPrice = 'desc'" :class="sortPrice === 'desc' ? 'bg-white shadow-sm dark:bg-zinc-700 text-orange-600' : 'text-zinc-500'" class="flex items-center gap-1 rounded-xl px-3 py-1.5 text-xs font-bold transition">
                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                        Harga Tinggi
                    </button>
                </div>

                {{-- Search --}}
                <div class="relative">
                    <svg class="absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" x-model="searchQuery" placeholder="Cari nama, brand, SKU..." class="w-64 rounded-2xl border border-zinc-100 bg-zinc-50 py-2.5 pl-11 pr-4 text-sm font-bold outline-none transition focus:border-orange-500 focus:bg-white dark:border-zinc-800 dark:bg-zinc-800/50">
                </div>
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-hidden rounded-[40px] border border-zinc-100 dark:border-zinc-800">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-zinc-50/50 text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400 dark:bg-zinc-800/50">
                        <th class="px-8 py-5">Item & SKU</th>
                        <th class="px-8 py-5">Brand</th>
                        <th class="px-6 py-5">Lokasi Rak</th>
                        <th class="px-8 py-5">Harga Satuan</th>
                        <th class="px-8 py-5 text-center">Stok</th>
                        <th class="px-8 py-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800"
                    x-sort-price="sortPrice"
                    x-bind:data-sort="sortPrice">

                    @php
                        $spareparts = $spareparts->values();
                    @endphp

                    @foreach($spareparts as $item)
                    <tr
                        x-show="matchesSearch('{{ strtolower($item->name) }}', '{{ strtolower($item->part_number) }}', '{{ strtolower($item->brand) }}')"
                        data-price="{{ $item->price }}"
                        class="sp-row group transition-all hover:bg-zinc-50/80 dark:hover:bg-zinc-800/40">
                        <td class="px-8 py-6">
                            <div class="font-black text-zinc-900 dark:text-white">{{ $item->name }}</div>
                            <div class="mt-1 flex items-center gap-2">
                                <span class="rounded bg-zinc-100 px-1.5 py-0.5 text-[9px] font-black tracking-widest text-zinc-500 dark:bg-zinc-800">SKU: {{ $item->part_number }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <span class="font-bold text-zinc-600 dark:text-zinc-400">{{ $item->brand }}</span>
                        </td>
                        <td class="px-6 py-6">
                            @if($item->rack)
                                <div class="flex flex-col gap-0.5">
                                    <span class="rounded-lg bg-orange-50 px-2.5 py-1 text-[10px] font-black text-orange-600 dark:bg-orange-900/20 dark:text-orange-400">
                                        {{ $item->rack->code }}
                                    </span>
                                    @if($item->rack_position)
                                        <span class="text-[9px] text-zinc-400">{{ $item->rack_position }}</span>
                                    @endif
                                </div>
                            @else
                                <span class="text-[10px] text-zinc-300 dark:text-zinc-600">—</span>
                            @endif
                        </td>
                        <td class="px-8 py-6">
                            <div class="font-mono font-black text-zinc-900 dark:text-white">Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                        </td>
                        <td class="px-8 py-6 text-center">
                            <div class="text-xl font-black {{ $item->stock < 10 ? 'text-red-500' : 'text-emerald-500' }}">{{ $item->stock }}</div>
                            <span class="text-[9px] font-black uppercase tracking-widest text-zinc-400">Tersedia</span>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex items-center justify-end gap-2 opacity-0 transition-opacity group-hover:opacity-100">
                                <button @click="openEdit({{ json_encode($item) }})" class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-blue-600 transition hover:bg-blue-600 hover:text-white dark:bg-blue-900/20 dark:text-blue-400">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <button @click="confirmDelete({{ $item->id }}, '{{ addslashes($item->name) }}')" class="flex h-9 w-9 items-center justify-center rounded-xl bg-red-50 text-red-600 transition hover:bg-red-600 hover:text-white dark:bg-red-900/20 dark:text-red-400">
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

    {{-- Form Modal --}}
    <x-ui.modal name="sparepart-modal" icon="package" accent="orange" maxWidth="xl">
        <x-slot:body>
            <div class="mb-5">
                <h3 class="text-lg font-bold text-zinc-900 dark:text-white" x-text="editMode ? 'Edit Sparepart' : 'Daftarkan Sparepart Baru'"></h3>
                <p class="mt-0.5 text-sm text-zinc-500">Master data barang untuk inventaris bengkel.</p>
            </div>
            <form id="sparepart-form" :action="editMode ? `/admin/spareparts/${formData.id}` : '/admin/spareparts'" method="POST">
                @csrf
                <template x-if="editMode"><input type="hidden" name="_method" value="PUT"></template>
                <div class="grid gap-4 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-400">Nama Barang</label>
                        <input type="text" name="name" x-model="formData.name" required placeholder="Contoh: Kampas Rem Depan Vario"
                            class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-400">Brand</label>
                        <input type="text" name="brand" x-model="formData.brand" required placeholder="AHM Oil, NGK, dll."
                            class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-400">Part Number / Barcode</label>
                        <input type="text" name="part_number" x-model="formData.part_number" required placeholder="SCAN DI SINI"
                            class="w-full rounded-xl border border-orange-200 bg-orange-50/50 px-4 py-3 text-sm font-bold text-orange-600 outline-none transition focus:border-orange-500 focus:bg-white dark:border-orange-800/40 dark:bg-orange-500/5">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-400">Harga Jual (Rp)</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-bold text-zinc-400">Rp</span>
                            <input type="text" inputmode="numeric" :value="priceDisplay" @input="formatPrice($event)" @focus="$event.target.select()" required placeholder="0" autocomplete="off"
                                class="w-full rounded-xl border border-zinc-200 bg-zinc-50 py-3 pl-11 pr-4 text-sm font-bold text-emerald-600 outline-none transition focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800">
                            <input type="hidden" name="price" :value="formData.price">
                        </div>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-400">Stok Awal</label>
                        <input type="number" name="stock" x-model="formData.stock" required min="0"
                            class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                    </div>

                    {{-- Rack Integration --}}
                    <div class="md:col-span-2 grid grid-cols-3 gap-4 border-t border-zinc-100 pt-4 dark:border-zinc-800">
                        <div class="col-span-3 mb-1">
                            <label class="block text-xs font-semibold uppercase tracking-widest text-zinc-400">Pilih Lokasi Rak</label>
                            <input type="hidden" name="rack_id" x-model="formData.rack_id">
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-400">Nama Rak</label>
                            <select x-model="selectedRackName" @change="selectedRackLevel = ''; selectedRackColumn = ''; updateRackId()"
                                class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white appearance-none">
                                <option value="">— Pilih Rak —</option>
                                <template x-for="name in uniqueRackNames" :key="name">
                                    <option :value="name" x-text="name"></option>
                                </template>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-400">Tingkat</label>
                            <select x-model="selectedRackLevel" @change="selectedRackColumn = ''; updateRackId()" :disabled="!selectedRackName"
                                class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition disabled:opacity-50 focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white appearance-none">
                                <option value="">— Tingkat —</option>
                                <template x-for="lvl in availableLevels" :key="lvl">
                                    <option :value="lvl" x-text="'L' + lvl"></option>
                                </template>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-400">Kolom</label>
                            <select x-model="selectedRackColumn" @change="updateRackId()" :disabled="!selectedRackLevel"
                                class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition disabled:opacity-50 focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white appearance-none">
                                <option value="">— Kolom —</option>
                                <template x-for="col in availableColumns" :key="col">
                                    <option :value="col" x-text="col"></option>
                                </template>
                            </select>
                        </div>
                    </div>
                    <div class="md:col-span-2 mt-2">
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-400">Posisi di Rak (Opsional)</label>
                        <input type="text" name="rack_position" x-model="formData.rack_position" placeholder="Contoh: Depan kiri, Slot 3A"
                            class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                    </div>

                    <div class="md:col-span-2">
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-400">Keterangan</label>
                        <textarea name="description" x-model="formData.description" rows="2" class="w-full resize-none rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300"></textarea>
                    </div>
                    <div class="md:col-span-2 flex items-center gap-3">
                        <div class="relative flex h-6 w-11 flex-shrink-0 cursor-pointer items-center rounded-full transition-colors" :class="formData.is_active ? 'bg-emerald-500' : 'bg-zinc-200 dark:bg-zinc-700'" @click="formData.is_active = !formData.is_active">
                            <input type="checkbox" name="is_active" value="1" class="hidden" x-model="formData.is_active">
                            <div class="h-4 w-4 transform rounded-full bg-white shadow transition-transform" :class="formData.is_active ? 'translate-x-6' : 'translate-x-1'"></div>
                        </div>
                        <span class="text-sm font-medium text-zinc-600 dark:text-zinc-400">Barang Aktif</span>
                    </div>
                </div>
            </form>
        </x-slot:body>
        <x-slot:footer>
            <button type="button" @click="$dispatch('close-modal','sparepart-modal')" class="rounded-xl border border-zinc-200 bg-white px-5 py-2.5 text-sm font-semibold text-zinc-600 transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300">Batal</button>
            <button type="submit" form="sparepart-form" class="flex items-center gap-2 rounded-xl bg-zinc-900 px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-orange-600 active:scale-95 dark:bg-white dark:text-zinc-900">
                <span x-text="editMode ? 'Simpan Perubahan' : 'Daftarkan Barang'"></span>
            </button>
        </x-slot:footer>
    </x-ui.modal>

    {{-- Delete Modal --}}
    <x-ui.modal name="sparepart-delete-confirm" icon="trash" accent="red" maxWidth="sm">
        <x-slot:body>
            <h3 class="text-lg font-bold text-zinc-900 dark:text-white">Hapus Sparepart?</h3>
            <p class="mt-1 text-sm text-zinc-500">Barang <strong x-text="deleteTarget?.name" class="text-zinc-800 dark:text-zinc-200"></strong> akan dihapus permanen dari inventaris.</p>
        </x-slot:body>
        <x-slot:footer>
            <button type="button" @click="$dispatch('close-modal','sparepart-delete-confirm')" class="rounded-xl border border-zinc-200 bg-white px-5 py-2.5 text-sm font-semibold text-zinc-600 transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300">Batal</button>
            <form :action="`/admin/spareparts/${deleteTarget?.id}`" method="POST">
                @csrf @method('DELETE')
                <button type="submit" class="flex items-center gap-2 rounded-xl bg-red-600 px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700 active:scale-95">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    Ya, Hapus
                </button>
            </form>
        </x-slot:footer>
    </x-ui.modal>

    <style>
        [x-cloak] { display: none !important; }
        @keyframes fade-in { from { opacity: 0; } to { opacity: 1; } }
        .animate-in { animation: fade-in 0.5s ease-out forwards; }
    </style>

    <script>
        // Price sort — runs when sortPrice changes
        document.addEventListener('alpine:init', () => {
            Alpine.effect(() => {
                // triggered by Alpine reactivity via DOM observation
            });
        });

        document.addEventListener('DOMContentLoaded', () => {
            const tbody = document.querySelector('tbody');
            if (!tbody) return;

            const observer = new MutationObserver(() => sortRows());

            document.querySelectorAll('[\\@click^="sortPrice"]').forEach(btn => {
                btn.addEventListener('click', () => setTimeout(sortRows, 50));
            });

            function sortRows() {
                const sortEl = document.querySelector('[data-sort]');
                const dir = sortEl ? sortEl.getAttribute('data-sort') : '';
                if (!dir) return;

                const rows = Array.from(tbody.querySelectorAll('tr.sp-row'));
                rows.sort((a, b) => {
                    const pa = parseFloat(a.dataset.price || 0);
                    const pb = parseFloat(b.dataset.price || 0);
                    return dir === 'asc' ? pa - pb : pb - pa;
                });
                rows.forEach(r => tbody.appendChild(r));
            }

            // Watch data-sort attribute
            const bindSort = new MutationObserver(() => {
                setTimeout(sortRows, 30);
            });
            const sortTarget = document.querySelector('[data-sort]');
            if (sortTarget) bindSort.observe(sortTarget, { attributes: true });
        });
    </script>
</div>
