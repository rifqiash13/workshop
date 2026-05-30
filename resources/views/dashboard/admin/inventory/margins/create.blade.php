<div class="space-y-6 sm:space-y-8 animate-in fade-in duration-700 w-full max-w-full mx-auto" x-data="marginCart({{ Js::from($spareparts->map(fn($s) => ['id' => $s->id, 'name' => $s->name, 'sku' => $s->sku ?? $s->part_number, 'cost_price' => $s->cost_price, 'margin_percentage' => $s->margin_percentage ?? 0, 'price' => $s->price])) }})">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 w-full">
        <div class="flex items-center gap-3 sm:gap-4">
            <a href="{{ route('admin.inventory.margins.index') }}" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-zinc-100 text-zinc-600 transition hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-400 dark:hover:bg-zinc-700 dark:hover:text-zinc-900 dark:text-white no-underline">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-zinc-900 dark:text-white tracking-tight">Set Margin Profit</h2>
                <p class="mt-1 text-xs sm:text-sm text-zinc-500 dark:text-zinc-400 font-medium">Cari dan pilih sparepart untuk diatur margin-nya secara serentak.</p>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="rounded-2xl bg-red-50 p-4 border border-red-100 dark:bg-red-500/10 dark:border-red-500/20">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800 dark:text-red-200">Terjadi kesalahan:</h3>
                    <ul class="mt-2 text-sm text-red-700 dark:text-red-300 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- Area Kiri: Pencarian & Keranjang --}}
        <div class="lg:col-span-2 space-y-6">
            
            {{-- Search / Scan Input --}}
            <div class="rounded-3xl md:rounded-[40px] border border-zinc-200 bg-white p-4 sm:p-6 md:p-8 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 relative">
                <div class="relative flex items-center">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="h-6 w-6 text-zinc-500 dark:text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input 
                        type="text" 
                        x-model="searchQuery" 
                        @input="filterItems"
                        @keydown.enter.prevent="handleEnter"
                        x-ref="searchInput"
                        placeholder="Ketik Nama Barang / SKU / Part Number..." 
                        class="w-full rounded-2xl border-2 border-zinc-200 bg-zinc-50 pl-12 pr-4 py-4 text-base font-bold outline-none transition focus:border-orange-500 focus:bg-white dark:border-zinc-800 dark:bg-zinc-800/50 dark:text-white dark:focus:bg-white dark:bg-zinc-800"
                    >
                    <button type="button" @click="focusSearch" class="absolute inset-y-0 right-2 flex items-center px-3 text-zinc-500 dark:text-zinc-400 hover:text-orange-500 transition">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                        </svg>
                    </button>
                </div>

                {{-- Search Results Dropdown --}}
                <div x-show="showResults && filteredItems.length > 0" @click.away="showResults = false" class="absolute z-50 w-full left-0 mt-2 rounded-2xl border border-zinc-200 bg-white shadow-xl dark:border-zinc-700 dark:bg-zinc-800 max-h-60 overflow-y-auto custom-scrollbar" style="display: none;">
                    {{-- Bulk Add Option --}}
                    <div x-show="filteredItems.length > 1" @click="addAllFilteredToCart()" class="cursor-pointer px-6 py-3 bg-orange-50 hover:bg-orange-100 dark:bg-orange-900/20 dark:hover:bg-orange-900/40 transition border-b border-zinc-200 dark:border-zinc-700 flex justify-between items-center">
                        <div>
                            <div class="font-bold text-orange-700 dark:text-orange-400">Pilih Semua Hasil Pencarian</div>
                            <div class="text-[10px] text-orange-600/70 font-medium" x-text="`Tambahkan ${filteredItems.length} barang ini ke daftar margin`"></div>
                        </div>
                        <div class="text-xs font-bold text-orange-500">Pilih Semua &rarr;</div>
                    </div>
                    
                    <template x-for="item in filteredItems" :key="item.id">
                        <div @click="addToCart(item)" class="cursor-pointer px-6 py-3 hover:bg-orange-50 dark:hover:bg-zinc-700 transition border-b border-zinc-100 dark:border-zinc-700/50 last:border-0 flex justify-between items-center">
                            <div>
                                <div class="font-bold text-zinc-900 dark:text-white" x-text="item.name"></div>
                                <div class="text-[10px] text-zinc-500 font-medium" x-text="'SKU: ' + (item.sku ? item.sku : '-')"></div>
                            </div>
                            <div class="text-xs font-bold text-zinc-500 dark:text-zinc-400">Pilih &rarr;</div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Cart Table --}}
            <div class="rounded-3xl md:rounded-[40px] border border-zinc-200 bg-white p-4 sm:p-6 md:p-8 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-sm font-black uppercase tracking-widest text-zinc-500">Daftar Sparepart Terpilih (<span x-text="cart.length"></span>)</h3>
                    <button type="button" @click="clearCart" x-show="cart.length > 0" class="text-xs font-bold text-red-500 hover:text-red-600 transition">Kosongkan Daftar</button>
                </div>

                <div class="overflow-x-auto custom-scrollbar">
                    <form id="marginForm" action="{{ route('admin.inventory.margins.update') }}" method="POST">
                        @csrf
                        <table class="w-full text-left text-sm min-w-[500px]">
                            <thead>
                                <tr class="border-b-2 border-zinc-100 dark:border-zinc-800 text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-400">
                                    <th class="pb-3">Barang</th>
                                    <th class="pb-3 w-32 text-center">Harga Modal</th>
                                    <th class="pb-3 w-32 text-center">Margin (%)</th>
                                    <th class="pb-3 w-32 text-right">Harga Jual</th>
                                    <th class="pb-3 w-12 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-100 dark:border-zinc-800 dark:divide-zinc-800">
                                <template x-for="(item, index) in cart" :key="item.id">
                                    <tr class="group">
                                        <td class="py-4">
                                            <div class="font-bold text-zinc-900 dark:text-white" x-text="item.name"></div>
                                            <div class="text-[10px] font-medium text-zinc-500" x-text="'SKU: ' + (item.sku ? item.sku : '-')"></div>
                                        </td>
                                        <td class="py-4 text-center">
                                            <div class="font-bold text-zinc-700 dark:text-zinc-300">
                                                Rp <span x-text="formatNumber(item.cost_price)"></span>
                                            </div>
                                        </td>
                                        <td class="py-4">
                                            <div class="relative w-24 mx-auto">
                                                <input type="number" :name="'margins[' + item.id + ']'" x-model.number="item.margin_percentage" step="0.01" min="0"
                                                    class="w-full rounded-xl border border-zinc-200 bg-white py-2 pl-3 pr-8 text-center text-sm font-extrabold text-orange-600 outline-none transition focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-900 dark:text-orange-400">
                                                <div class="pointer-events-none absolute inset-y-0 right-3 flex items-center">
                                                    <span class="text-sm font-bold text-zinc-500 dark:text-zinc-400">%</span>
                                                </div>
                                            </div>
                                            <div class="mt-1.5 text-center text-[10px] font-bold text-emerald-600 dark:text-emerald-400" x-show="item.margin_percentage > 0">
                                                + Rp <span x-text="formatNumber(calculateNominalMargin(item))"></span>
                                            </div>
                                        </td>
                                        <td class="py-4 text-right">
                                            <div class="font-black text-emerald-600 dark:text-emerald-400 text-lg">
                                                Rp <span x-text="formatNumber(calculateSellingPrice(item))"></span>
                                            </div>
                                        </td>
                                        <td class="py-4 text-center">
                                            <button type="button" @click="removeFromCart(index)" class="text-zinc-500 dark:text-zinc-400 hover:text-red-500 transition mx-auto flex items-center justify-center h-8 w-8 rounded-lg hover:bg-red-50 dark:hover:bg-red-500/10">
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="cart.length === 0">
                                    <td colspan="5" class="py-12 text-center text-zinc-500 dark:text-zinc-400 dark:text-zinc-500">
                                        <div class="flex flex-col items-center justify-center gap-2">
                                            <svg class="h-12 w-12 opacity-20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                                            <span class="text-sm font-medium">Belum ada barang yang dipilih. Cari dan pilih barang di atas!</span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </form>
                </div>
            </div>

        </div>

        {{-- Area Kanan: Form Simpan --}}
        <div class="lg:col-span-1">
            <div class="sticky top-6 rounded-3xl md:rounded-[40px] border border-zinc-200 bg-white p-4 sm:p-6 md:p-8 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                <h3 class="mb-6 text-sm font-black uppercase tracking-widest text-zinc-500">Global Margin Set</h3>

                <div class="space-y-4">
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 font-medium">Terapkan besaran margin secara serentak ke semua barang yang telah Anda pilih ke daftar.</p>
                    
                    <div class="flex items-center gap-2 rounded-2xl border border-zinc-200 bg-white p-1.5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                        <div class="relative flex-1">
                            <input type="number" x-model="globalMargin" placeholder="Nilai Margin" class="w-full rounded-xl border-none bg-zinc-50 pl-4 pr-8 py-2 text-sm font-bold text-zinc-900 outline-none focus:ring-0 dark:bg-zinc-800 dark:text-white" min="0" step="0.01">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-sm font-bold text-zinc-500 dark:text-zinc-400">%</span>
                        </div>
                        <button type="button" @click="applyGlobalMargin" class="rounded-xl bg-orange-100 px-4 py-2 text-sm font-bold text-orange-600 transition hover:bg-orange-200 dark:bg-orange-900/30 dark:text-orange-400 dark:hover:bg-orange-900/50 whitespace-nowrap border-none cursor-pointer">
                            Terapkan
                        </button>
                    </div>
                </div>

                <div class="mt-8 space-y-3 pt-6 border-t border-zinc-100 dark:border-zinc-800">
                    <button type="button" @click="submitForm" :disabled="cart.length === 0" class="w-full rounded-2xl bg-orange-600 px-6 py-4 text-sm font-bold text-zinc-900 dark:text-white transition hover:bg-orange-700 active:scale-95 shadow-lg shadow-orange-600/30 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2 border-none cursor-pointer">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                        Simpan Margin Massal
                    </button>
                    <a href="{{ route('admin.inventory.margins.index') }}" class="w-full rounded-2xl bg-zinc-100 px-6 py-4 text-sm font-bold text-zinc-600 transition hover:bg-zinc-200 text-center block dark:bg-zinc-800 dark:text-zinc-400 dark:hover:bg-zinc-700 no-underline">
                        Batal
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('marginCart', (masterSpareparts) => ({
            master: masterSpareparts.map(i => ({
                id: i.id,
                name: i.name,
                sku: i.sku,
                cost_price: parseFloat(i.cost_price) || 0,
                margin_percentage: parseFloat(i.margin_percentage) || 0,
                price: parseFloat(i.price) || 0
            })),
            cart: [],
            searchQuery: '',
            filteredItems: [],
            showResults: false,
            globalMargin: '',

            init() {
                this.$nextTick(() => {
                    this.focusSearch();
                });
            },

            formatNumber(val) {
                if (!val && val !== 0) return '';
                return new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(val);
            },

            calculateSellingPrice(item) {
                let cp = item.cost_price;
                let marg = item.margin_percentage || 0;
                return Math.round(cp + (cp * (marg / 100)));
            },

            calculateNominalMargin(item) {
                let cp = item.cost_price;
                let marg = item.margin_percentage || 0;
                return Math.round(cp * (marg / 100));
            },

            focusSearch() {
                if(this.$refs.searchInput) {
                    this.$refs.searchInput.focus();
                }
            },

            filterItems() {
                if (this.searchQuery.trim() === '') {
                    this.filteredItems = [];
                    this.showResults = false;
                    return;
                }

                const query = this.searchQuery.toLowerCase();
                this.filteredItems = this.master.filter(item => {
                    // Check if not already in cart
                    if(this.cart.find(c => c.id === item.id)) return false;

                    return item.name.toLowerCase().includes(query) || 
                           (item.sku && item.sku.toLowerCase().includes(query));
                }).slice(0, 50); // Limit results to prevent lag, 50 is enough for bulk add

                this.showResults = this.filteredItems.length > 0;
            },

            handleEnter() {
                const query = this.searchQuery.trim().toLowerCase();
                if(query === '') return;

                const exactMatch = this.master.find(item => item.sku && item.sku.toLowerCase() === query);
                
                if (exactMatch && !this.cart.find(c => c.id === exactMatch.id)) {
                    this.addToCart(exactMatch);
                } else if (this.filteredItems.length > 0) {
                    // Just add the first one
                    this.addToCart(this.filteredItems[0]);
                }
            },

            addToCart(item) {
                this.cart.push({
                    id: item.id,
                    name: item.name,
                    sku: item.sku,
                    cost_price: item.cost_price,
                    margin_percentage: item.margin_percentage
                });

                // Reset search
                this.searchQuery = '';
                this.filteredItems = [];
                this.showResults = false;
                
                this.focusSearch();
            },

            addAllFilteredToCart() {
                this.filteredItems.forEach(item => {
                    this.cart.push({
                        id: item.id,
                        name: item.name,
                        sku: item.sku,
                        cost_price: item.cost_price,
                        margin_percentage: item.margin_percentage
                    });
                });

                this.searchQuery = '';
                this.filteredItems = [];
                this.showResults = false;
                
                this.focusSearch();
            },

            removeFromCart(index) {
                this.cart.splice(index, 1);
            },

            clearCart() {
                if(confirm('Yakin ingin mengosongkan daftar?')) {
                    this.cart = [];
                }
            },

            applyGlobalMargin() {
                const margin = parseFloat(this.globalMargin);
                if (!isNaN(margin) && margin >= 0) {
                    this.cart.forEach(item => {
                        item.margin_percentage = margin;
                    });
                }
            },

            submitForm() {
                document.getElementById('marginForm').submit();
            }
        }));
    });
</script>
