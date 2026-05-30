<div class="space-y-6 sm:space-y-8 animate-in fade-in duration-700 w-full max-w-full mx-auto" x-data="restockCart({{ Js::from($spareparts->map(fn($s) => ['id' => $s->id, 'name' => $s->name, 'sku' => $s->sku, 'cost_price' => $s->cost_price])) }})">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 w-full">
        <div class="flex items-center gap-3 sm:gap-4">
            <a href="{{ route('admin.inventory.restock.index') }}" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-zinc-100 text-zinc-600 transition hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-400 dark:hover:bg-zinc-700 dark:hover:text-zinc-900 dark:text-white no-underline">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-zinc-900 dark:text-white tracking-tight">Keranjang Restock</h2>
                <p class="mt-1 text-xs sm:text-sm text-zinc-500 dark:text-zinc-400 font-medium">Scan barcode atau cari barang untuk memasukkan ke keranjang.</p>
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
                        placeholder="Scan Barcode / Ketik Nama Barang (Tekan Enter)..." 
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
                    <h3 class="text-sm font-black uppercase tracking-widest text-zinc-500">Daftar Restock (<span x-text="cart.length"></span> Item)</h3>
                    <button type="button" @click="clearCart" x-show="cart.length > 0" class="text-xs font-bold text-red-500 hover:text-red-600 transition">Kosongkan Keranjang</button>
                </div>

                <div class="overflow-x-auto custom-scrollbar">
                    <table class="w-full text-left text-sm min-w-[600px]">
                        <thead>
                            <tr class="border-b-2 border-zinc-100 dark:border-zinc-800 text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-400">
                                <th class="pb-3">Barang</th>
                                <th class="pb-3 w-32 text-center">Jml (Qty)</th>
                                <th class="pb-3 w-40 text-right">HPP Baru (Opsional)</th>
                                <th class="pb-3 w-16 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                            <template x-for="(item, index) in cart" :key="item.id">
                                <tr class="group">
                                    <td class="py-4">
                                        <div class="font-bold text-zinc-900 dark:text-white" x-text="item.name"></div>
                                        <div class="text-[10px] font-medium text-zinc-500" x-text="'SKU: ' + (item.sku ? item.sku : '-')"></div>
                                    </td>
                                    <td class="py-4">
                                        <div class="flex items-center justify-center gap-1">
                                            <button type="button" @click="decreaseQty(index)" class="h-8 w-8 rounded-lg bg-zinc-100 flex items-center justify-center text-zinc-600 hover:bg-orange-100 hover:text-orange-600 transition dark:bg-zinc-800 dark:text-zinc-400 dark:hover:bg-zinc-700">-</button>
                                            <input type="number" x-model.number="item.qty" class="h-8 w-14 rounded-lg border border-zinc-200 bg-zinc-50 text-center text-sm font-bold text-zinc-900 outline-none focus:border-orange-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white" min="1">
                                            <button type="button" @click="increaseQty(index)" class="h-8 w-8 rounded-lg bg-zinc-100 flex items-center justify-center text-zinc-600 hover:bg-orange-100 hover:text-orange-600 transition dark:bg-zinc-800 dark:text-zinc-400 dark:hover:bg-zinc-700">+</button>
                                        </div>
                                    </td>
                                    <td class="py-4 text-right">
                                        <div class="flex items-center justify-end">
                                            <span class="mr-2 text-xs font-bold text-zinc-500 dark:text-zinc-400">Rp</span>
                                            <input type="number" x-model.number="item.cost_price" class="h-8 w-28 rounded-lg border border-zinc-200 bg-zinc-50 px-2 text-right text-sm font-bold text-zinc-900 outline-none focus:border-orange-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white" :placeholder="item.original_cost">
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
                                <td colspan="4" class="py-12 text-center text-zinc-500 dark:text-zinc-400 dark:text-zinc-500">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <svg class="h-12 w-12 opacity-20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                                        <span class="text-sm font-medium">Keranjang kosong. Mulai scan barang untuk menambah!</span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        {{-- Area Kanan: Form Simpan --}}
        <div class="lg:col-span-1">
            <div class="sticky top-6 rounded-3xl md:rounded-[40px] border border-zinc-200 bg-white p-4 sm:p-6 md:p-8 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                <form action="{{ route('admin.inventory.restock.store') }}" method="POST">
                    @csrf
                    
                    {{-- Hidden Cart Data Input --}}
                    <input type="hidden" name="cart_data" :value="JSON.stringify(cart)">

                    <h3 class="mb-6 text-sm font-black uppercase tracking-widest text-zinc-500">Informasi Tambahan</h3>

                    <div class="space-y-5">
                        <div>
                            <label class="mb-2 block text-xs font-black uppercase tracking-widest text-zinc-500">No. Referensi / Invoice <span class="text-zinc-500 dark:text-zinc-400 font-medium normal-case tracking-normal">(Opsional)</span></label>
                            <input type="text" name="reference_number" value="{{ old('reference_number') }}" placeholder="Cth: INV-SUP-001" class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-bold text-zinc-900 outline-none transition focus:border-orange-500 focus:bg-white dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-white dark:focus:bg-zinc-100 dark:bg-zinc-900">
                        </div>

                        <div>
                            <label class="mb-2 block text-xs font-black uppercase tracking-widest text-zinc-500">Catatan / Supplier <span class="text-zinc-500 dark:text-zinc-400 font-medium normal-case tracking-normal">(Opsional)</span></label>
                            <textarea name="notes" rows="3" placeholder="Contoh: Pembelian dari Toko A" class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-bold text-zinc-900 outline-none transition focus:border-orange-500 focus:bg-white dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-white dark:focus:bg-zinc-100 dark:bg-zinc-900">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <div class="mt-8 space-y-3 pt-6 border-t border-zinc-100 dark:border-zinc-800">
                        <button type="submit" :disabled="cart.length === 0" class="w-full rounded-2xl bg-orange-600 px-6 py-4 text-sm font-bold text-zinc-900 dark:text-white transition hover:bg-orange-700 active:scale-95 shadow-lg shadow-orange-600/30 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" /></svg>
                            Simpan Restock
                        </button>
                        <a href="{{ route('admin.inventory.restock.index') }}" class="w-full rounded-2xl bg-zinc-100 px-6 py-4 text-sm font-bold text-zinc-600 transition hover:bg-zinc-200 text-center block dark:bg-zinc-800 dark:text-zinc-400 dark:hover:bg-zinc-700">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('restockCart', (masterSpareparts) => ({
            master: masterSpareparts,
            cart: [],
            searchQuery: '',
            filteredItems: [],
            showResults: false,

            init() {
                this.$nextTick(() => {
                    this.focusSearch();
                });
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
                    return item.name.toLowerCase().includes(query) || 
                           (item.sku && item.sku.toLowerCase().includes(query));
                }).slice(0, 5); // Limit 5 results

                this.showResults = this.filteredItems.length > 0;
            },

            handleEnter() {
                // If there's exactly 1 item matching exactly the SKU, or just pick the first result if it exists.
                // In barcode scanning, the scanner types the exact SKU and hits Enter.
                const query = this.searchQuery.trim().toLowerCase();
                if(query === '') return;

                const exactMatch = this.master.find(item => item.sku && item.sku.toLowerCase() === query);
                
                if (exactMatch) {
                    this.addToCart(exactMatch);
                } else if (this.filteredItems.length > 0) {
                    // Pick the first one from filtered items
                    this.addToCart(this.filteredItems[0]);
                } else {
                    // Item not found, could trigger an alert
                    alert('Barang tidak ditemukan!');
                }
            },

            addToCart(item) {
                const existingIndex = this.cart.findIndex(i => i.id === item.id);
                
                if (existingIndex > -1) {
                    this.cart[existingIndex].qty += 1;
                } else {
                    this.cart.push({
                        id: item.id,
                        name: item.name,
                        sku: item.sku,
                        original_cost: item.cost_price,
                        cost_price: item.cost_price, // Initialize with master cost price
                        qty: 1
                    });
                }

                // Reset search
                this.searchQuery = '';
                this.filteredItems = [];
                this.showResults = false;
                
                // Refocus so user can scan next item immediately
                this.focusSearch();
            },

            increaseQty(index) {
                this.cart[index].qty++;
            },

            decreaseQty(index) {
                if (this.cart[index].qty > 1) {
                    this.cart[index].qty--;
                }
            },

            removeFromCart(index) {
                this.cart.splice(index, 1);
            },

            clearCart() {
                if(confirm('Yakin ingin mengosongkan keranjang?')) {
                    this.cart = [];
                }
            }
        }));
    });
</script>
