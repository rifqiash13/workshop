<div x-data="{
    searchQuery: new URLSearchParams(window.location.search).get('search') || '',
    sortPrice: '',
    deleteTarget: null,
    confirmDelete(id, name) {
        this.deleteTarget = { id, name };
        this.$dispatch('open-modal','sparepart-delete-confirm');
    },
    matchesSearch(name, partNumber, brand) {
        if (!this.searchQuery) return true;
        const q = this.searchQuery.toLowerCase();
        return name.toLowerCase().includes(q) || partNumber.toLowerCase().includes(q) || brand.toLowerCase().includes(q);
    }
}" class="space-y-8 animate-in fade-in duration-700">

    {{-- Stats --}}
    <div class="grid grid-cols-2 gap-3.5 lg:grid-cols-4">
        <div class="col-span-2 relative overflow-hidden rounded-2xl md:rounded-[40px] border border-zinc-200 bg-white p-4 sm:p-6 md:p-8 shadow-xl dark:border-zinc-800 dark:bg-zinc-900">
            <div class="relative z-10 flex h-full flex-col justify-between">
                <div>
                    <h3 class="flex items-center gap-2 text-sm sm:text-base md:text-xl font-black tracking-tight text-zinc-900 dark:text-white">
                        <span class="flex h-6.5 w-6.5 sm:h-8 sm:w-8 items-center justify-center rounded-lg bg-orange-100 text-orange-600 dark:bg-orange-900/30">
                            <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1l-3 3h2v5h2V8h2l-3-3V4zM8 4h8a2 2 0 012 2v12a2 2 0 01-2 2H8a2 2 0 01-2-2V6a2 2 0 012-2z"/></svg>
                        </span>
                        Quick Stock Entry (Barcode)
                    </h3>
                    <p class="mt-1.5 text-xs sm:text-sm font-medium text-zinc-500">Scan barcode atau masukkan Part Number untuk menambah stok instan.</p>
                </div>
                <form action="{{ route('admin.spareparts.quick_update') }}" method="POST" class="mt-4 sm:mt-6 flex gap-2.5">
                    @csrf
                    <div class="relative flex-1">
                        <input type="text" id="part_number_input" name="part_number" placeholder="Scan Barcode / SKU..." class="w-full rounded-xl border border-zinc-150 bg-zinc-50 pl-4 pr-12 py-3 text-xs sm:text-sm font-bold text-zinc-900 outline-none transition-all focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 dark:border-zinc-800 dark:bg-zinc-800/50 dark:text-white">
                        {{-- Scan Button (Mobile Camera) --}}
                        <button type="button" @click="$dispatch('open-modal', 'camera-scanner-modal')" class="absolute right-2.5 top-1/2 -translate-y-1/2 flex h-8 w-8 items-center justify-center rounded-lg bg-orange-100 text-orange-600 transition hover:bg-orange-600 hover:text-zinc-900 dark:text-white dark:bg-orange-950/40 dark:text-orange-400">
                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </button>
                    </div>
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="rounded-xl bg-zinc-100 dark:bg-zinc-900 px-5 py-3 text-xs sm:text-sm font-black text-zinc-900 dark:text-white transition-all hover:bg-orange-600 active:scale-95 dark:bg-white dark:text-zinc-900">Tambah</button>
                </form>
            </div>
        </div>

        <div class="col-span-1 rounded-2xl md:rounded-[40px] border border-zinc-200 bg-white p-4 sm:p-6 md:p-8 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 flex flex-col justify-between">
            <div>
                <p class="text-[9px] min-[360px]:text-[10px] sm:text-xs font-black uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Total Item</p>
                <h3 class="mt-1 text-xl sm:text-2xl md:text-4xl font-extrabold text-zinc-900 dark:text-white">{{ count($spareparts) }}</h3>
            </div>
            <div class="mt-2.5 sm:mt-4 text-[9px] min-[360px]:text-[10px] sm:text-xs font-bold text-emerald-600 truncate">
                Rp {{ number_format($spareparts->sum(fn($s) => $s->price * $s->stock), 0, ',', '.') }}
            </div>
        </div>

        <div class="col-span-1 rounded-2xl md:rounded-[40px] border border-zinc-200 bg-white p-4 sm:p-6 md:p-8 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 flex flex-col justify-between">
            <div>
                <p class="text-[9px] min-[360px]:text-[10px] sm:text-xs font-black uppercase tracking-wider text-red-500">Stok Menipis</p>
                <h3 class="mt-1 text-xl sm:text-2xl md:text-4xl font-extrabold text-zinc-900 dark:text-white">{{ $spareparts->filter(fn($s) => $s->stock < $s->min_stock)->count() }}</h3>
            </div>
            <div class="mt-2.5 sm:mt-4 flex items-center gap-1 text-[9px] min-[360px]:text-[10px] sm:text-xs font-bold text-red-500 truncate">
                <svg class="h-3 w-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>Restock</span>
            </div>
        </div>
    </div>

    {{-- Table Section --}}
    <div class="rounded-3xl md:rounded-[48px] border border-zinc-200 bg-white p-1.5 sm:p-2 shadow-2xl dark:border-zinc-800 dark:bg-zinc-900">

        {{-- Toolbar --}}
        <div class="p-4 sm:p-6 border-b border-zinc-150/70 dark:border-zinc-800/80">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3.5 mb-4">
                <div class="flex items-center justify-between w-full sm:w-auto gap-3">
                    <h2 class="text-base sm:text-lg md:text-xl font-extrabold tracking-tight text-zinc-900 dark:text-white">Inventory Sparepart</h2>
                    <a href="{{ route('admin.spareparts.create') }}" class="rounded-xl bg-orange-600 px-3 py-1.5 text-[11px] font-bold text-zinc-900 dark:text-white transition hover:bg-orange-750 active:scale-95 no-underline flex items-center gap-1">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                        <span>Daftar</span>
                    </a>
                </div>
            </div>
            
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-3 border-t border-zinc-100 dark:border-zinc-800/40">
                {{-- Price Filter --}}
                <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar -mx-4 px-4 sm:mx-0 sm:px-0">
                    <div class="flex rounded-xl border border-zinc-200 bg-zinc-50 p-1 dark:border-zinc-700 dark:bg-zinc-800 shrink-0">
                        <button @click="sortPrice = ''" :class="sortPrice === '' ? 'bg-white shadow-sm dark:bg-zinc-700 text-zinc-900 dark:text-white' : 'text-zinc-500'" class="rounded-lg px-3 py-1 text-[10px] sm:text-xs font-bold transition">Semua</button>
                        <button @click="sortPrice = 'asc'" :class="sortPrice === 'asc' ? 'bg-white shadow-sm dark:bg-zinc-700 text-emerald-600' : 'text-zinc-500'" class="flex items-center gap-1 rounded-lg px-2.5 py-1 text-[10px] sm:text-xs font-bold transition">
                            <svg class="h-3 w-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/></svg>
                            <span class="truncate">Termurah</span>
                        </button>
                        <button @click="sortPrice = 'desc'" :class="sortPrice === 'desc' ? 'bg-white shadow-sm dark:bg-zinc-700 text-orange-600' : 'text-zinc-500'" class="flex items-center gap-1 rounded-lg px-2.5 py-1 text-[10px] sm:text-xs font-bold transition">
                            <svg class="h-3 w-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                            <span class="truncate">Termahal</span>
                        </button>
                    </div>
                </div>

                {{-- Search --}}
                <div class="relative w-full sm:max-w-xs">
                    <svg class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-500 dark:text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" x-model="searchQuery" placeholder="Cari nama, brand, SKU..." class="w-full rounded-xl border border-zinc-200 bg-zinc-100 py-2 pl-9 pr-4 text-xs font-bold outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-white">
                </div>
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-hidden rounded-2xl sm:rounded-[32px] border border-zinc-100 dark:border-zinc-800">
            <table class="hidden md:table w-full text-left text-sm min-w-[1000px]">
                <thead>
                    <tr class="bg-zinc-50/50 text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-400 dark:bg-zinc-800/50">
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
                        x-show="matchesSearch('{{ strtolower($item->name) }}', '{{ strtolower($item->sku) }}', '{{ strtolower($item->brand) }}')"
                        data-price="{{ $item->price }}"
                        class="sp-row group transition-all hover:bg-zinc-50/80 dark:hover:bg-white dark:bg-zinc-800/40">
                        <td class="px-8 py-6">
                            <div class="font-black text-zinc-900 dark:text-white flex items-center gap-2">
                                {{ $item->name }}
                                @if(!$item->is_active)
                                    <span class="rounded bg-zinc-200 px-1.5 py-0.5 text-[9px] font-black tracking-widest text-zinc-600 dark:bg-zinc-700/50 dark:text-zinc-400">NONAKTIF</span>
                                @endif
                            </div>
                            <div class="mt-1 flex items-center gap-2">
                                <span class="rounded bg-zinc-100 px-1.5 py-0.5 text-[9px] font-black tracking-widest text-zinc-500 dark:bg-zinc-800">SKU: {{ $item->sku }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <span class="font-bold text-zinc-650 dark:text-zinc-400">{{ $item->brand ?? '-' }}</span>
                        </td>
                        <td class="px-6 py-6">
                            @if($item->rack)
                                <div class="flex flex-col gap-0.5">
                                    <span class="rounded-lg bg-orange-50 px-2.5 py-1 text-[10px] font-black text-orange-600 dark:bg-orange-900/20 dark:text-orange-400">
                                        {{ $item->rack->name }} (L{{ $item->rack->level }}-{{ $item->rack->column }})
                                    </span>
                                </div>
                            @else
                                <span class="text-[10px] text-zinc-600 dark:text-zinc-300 dark:text-zinc-650">—</span>
                            @endif
                        </td>
                        <td class="px-8 py-6">
                            <div class="font-mono font-black text-zinc-900 dark:text-white">Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                            <div class="text-[10px] font-extrabold text-[#FF5C1A] mt-0.5 flex items-center gap-0.5">
                                <svg class="w-3.5 h-3.5 text-[#FF5C1A]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                                +{{ number_format(floor($item->price / 2000), 0, ',', '.') }} Poin
                            </div>
                        </td>
                        <td class="px-8 py-6 text-center">
                            <div class="flex flex-col items-center">
                                <div class="text-xl font-black {{ $item->stock < $item->min_stock ? 'text-red-500' : 'text-emerald-500' }}">{{ $item->stock }}</div>
                                <span class="text-[9px] font-black uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Tersedia</span>
                            </div>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex items-center justify-end gap-2 md:opacity-0 transition-opacity group-hover:opacity-100">
                                <a href="{{ route('admin.spareparts.edit', $item->id) }}" class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-blue-600 transition hover:bg-blue-600 hover:text-zinc-900 dark:text-white dark:bg-blue-900/20 dark:text-blue-400 no-underline">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <button @click="confirmDelete({{ $item->id }}, '{{ addslashes($item->name) }}')" class="flex h-9 w-9 items-center justify-center rounded-xl bg-red-50 text-red-600 transition hover:bg-red-600 hover:text-zinc-900 dark:text-white dark:bg-red-900/20 dark:text-red-400">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- Mobile Beautiful Grid Cards --}}
            <div class="block md:hidden divide-y divide-zinc-150/80 dark:divide-zinc-800/60"
                x-sort-price="sortPrice"
                x-bind:data-sort="sortPrice">
                @foreach($spareparts as $item)
                    <div x-show="matchesSearch('{{ strtolower($item->name) }}', '{{ strtolower($item->sku) }}', '{{ strtolower($item->brand) }}')"
                        data-price="{{ $item->price }}"
                        class="sp-row p-4 flex flex-col justify-between gap-3 hover:bg-zinc-50/50 dark:hover:bg-zinc-50 dark:bg-zinc-850/10 transition-colors">
                        
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="font-extrabold text-sm text-zinc-900 dark:text-white truncate flex items-center gap-2">
                                    {{ $item->name }}
                                    @if(!$item->is_active)
                                        <span class="rounded bg-zinc-200 px-1.5 py-0.5 text-[9px] font-black tracking-widest text-zinc-600 dark:bg-zinc-700/50 dark:text-zinc-400">NONAKTIF</span>
                                    @endif
                                </div>
                                <div class="mt-1 flex items-center gap-1.5 flex-wrap">
                                    <span class="rounded bg-zinc-100 px-1.5 py-0.5 text-[9px] font-bold tracking-wider text-zinc-500 dark:bg-zinc-800">SKU: {{ $item->sku }}</span>
                                    <span class="h-0.5 w-0.5 rounded-full bg-zinc-300 dark:bg-zinc-700"></span>
                                    <span class="text-[10px] font-bold text-zinc-500 dark:text-zinc-400">{{ $item->brand ?? '-' }}</span>
                                </div>
                            </div>
                            
                            @if($item->rack)
                                <span class="shrink-0 rounded-lg bg-orange-50 px-2 py-0.5 text-[9px] font-extrabold tracking-tight text-orange-600 dark:bg-orange-950 dark:text-orange-400">
                                    Rak {{ $item->rack->name }}
                                </span>
                            @endif
                        </div>

                        <div class="flex items-center justify-between border-t border-dashed border-zinc-150/70 dark:border-zinc-800/80 pt-2.5 mt-0.5">
                            <div>
                                <div class="text-[9px] font-bold text-zinc-500 dark:text-zinc-400 dark:text-zinc-500 uppercase tracking-widest">Harga & Stok</div>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <div class="font-mono text-sm font-extrabold text-zinc-900 dark:text-white">
                                        Rp {{ number_format($item->price, 0, ',', '.') }}
                                    </div>
                                    <span class="h-1.5 w-1.5 rounded-full bg-zinc-300 dark:bg-zinc-700"></span>
                                    <div class="text-xs font-black {{ $item->stock < $item->min_stock ? 'text-red-500' : 'text-emerald-500' }}">
                                        {{ $item->stock }} <span class="text-[9px] font-normal text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">stok</span>
                                    </div>
                                </div>
                                <div class="text-[9px] font-bold text-[#FF5C1A] mt-0.5 flex items-center gap-0.5">
                                    <svg class="w-3.5 h-3.5 text-[#FF5C1A]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                    +{{ number_format(floor($item->price / 2000), 0, ',', '.') }} Poin
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-1.5 ml-1">
                                <a href="{{ route('admin.spareparts.edit', $item->id) }}" class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-600 transition hover:bg-blue-600 hover:text-zinc-900 dark:text-white dark:bg-blue-900/20 dark:text-blue-400">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <button @click="confirmDelete({{ $item->id }}, '{{ addslashes($item->name) }}')" class="flex h-8 w-8 items-center justify-center rounded-lg bg-red-50 text-red-600 transition hover:bg-red-600 hover:text-zinc-900 dark:text-white dark:bg-red-900/20 dark:text-red-400">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>
        </div>
    </div>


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
                <button type="submit" class="flex items-center gap-2 rounded-xl bg-red-600 px-6 py-2.5 text-sm font-semibold text-zinc-900 dark:text-white transition hover:bg-red-700 active:scale-95">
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
