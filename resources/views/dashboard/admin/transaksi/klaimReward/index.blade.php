<div class="space-y-6" x-data="{
    activeTab: 'claims',
    showAddForm: false,
    editingRewardId: null,
    editingRewardName: '',
    editingRewardPoints: '',
    editingRewardDesc: '',
    editingRewardActive: true,

    // Linked items for add form
    addRewardPoints: '',
    get displayAddPoints() {
        return this.addRewardPoints ? Number(this.addRewardPoints).toLocaleString('id-ID') : '';
    },
    set displayAddPoints(val) {
        this.addRewardPoints = String(val).replace(/\D/g, '');
    },

    get displayEditPoints() {
        return this.editingRewardPoints ? Number(this.editingRewardPoints).toLocaleString('id-ID') : '';
    },
    set displayEditPoints(val) {
        this.editingRewardPoints = String(val).replace(/\D/g, '');
    },

    addLinkedItems: [],
    addSearch: '',
    addShowDropdown: false,

    // Linked items for edit form
    editLinkedItems: [],
    editSearch: '',
    editShowDropdown: false,

    // Combined list of all services + spareparts for search
    allItems: [
        @foreach($services as $svc)
        { value: 'App\\Models\\Service:{{ $svc->id }}', label: 'Layanan: {{ addslashes($svc->name) }}', price: {{ $svc->price }}, type: 'service' },
        @endforeach
        @foreach($spareparts as $sp)
        { value: 'App\\Models\\Sparepart:{{ $sp->id }}', label: 'Sparepart: {{ addslashes($sp->name) }}', price: {{ $sp->price }}, type: 'sparepart' },
        @endforeach
    ],

    get addFilteredItems() {
        if (!this.addSearch) return this.allItems;
        const q = this.addSearch.toLowerCase();
        return this.allItems.filter(i => i.label.toLowerCase().includes(q));
    },
    get editFilteredItems() {
        if (!this.editSearch) return this.allItems;
        const q = this.editSearch.toLowerCase();
        return this.allItems.filter(i => i.label.toLowerCase().includes(q));
    },

    addItemToAdd(item) {
        if (!this.addLinkedItems.find(i => i.value === item.value)) {
            this.addLinkedItems.push(item);
        }
        this.addSearch = '';
        this.addShowDropdown = false;
    },
    removeAddItem(val) {
        this.addLinkedItems = this.addLinkedItems.filter(i => i.value !== val);
    },

    addItemToEdit(item) {
        if (!this.editLinkedItems.find(i => i.value === item.value)) {
            this.editLinkedItems.push(item);
        }
        this.editSearch = '';
        this.editShowDropdown = false;
    },
    removeEditItem(val) {
        this.editLinkedItems = this.editLinkedItems.filter(i => i.value !== val);
    },

    formatPrice(p) { return 'Rp ' + Number(p).toLocaleString('id-ID'); },

    openEdit(reward) {
        this.editingRewardId     = reward.id;
        this.editingRewardName   = reward.name;
        this.editingRewardPoints = reward.points_required;
        this.editingRewardDesc   = reward.description || '';
        this.editingRewardActive = !!reward.is_active;
        this.editLinkedItems     = (reward.linked_items_data || []);
        this.editSearch          = '';
        this.editShowDropdown    = false;
        this.showAddForm         = false;
        $nextTick(() => {
            document.getElementById('editFormContainer').scrollIntoView({ behavior: 'smooth' });
        });
    },

    closeEdit() {
        this.editingRewardId = null;
    }
}">
    {{-- Tab Navigation --}}
    <div class="flex flex-col sm:flex-row border border-zinc-200 bg-white dark:border-[rgba(255,255,255,0.07)] dark:bg-[#0D1018] rounded-2xl p-1.5 gap-2 shadow-sm">
        <button type="button"
                @click="activeTab = 'claims'"
                :class="activeTab === 'claims' ? 'bg-[#FF5C1A] text-white shadow-lg' : 'text-zinc-500 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-white hover:bg-zinc-50 dark:hover:bg-[#111520]'"
                class="flex-1 py-3 text-xs font-bold rounded-xl transition-all duration-300">
            Daftar Klaim Voucher
        </button>
        <button type="button"
                @click="activeTab = 'catalog'"
                :class="activeTab === 'catalog' ? 'bg-[#FF5C1A] text-white shadow-lg' : 'text-zinc-500 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-white hover:bg-zinc-50 dark:hover:bg-[#111520]'"
                class="flex-1 py-3 text-xs font-bold rounded-xl transition-all duration-300">
            Katalog Poin Reward
        </button>
    </div>

    {{-- TAB 1: CLAIMS LIST --}}
    <div x-show="activeTab === 'claims'" class="space-y-6">
        <div class="rounded-3xl border border-zinc-200 bg-white shadow-sm dark:border-[rgba(255,255,255,0.07)] dark:bg-[#0D1018] p-4 sm:p-5">
            <form action="{{ route('admin.rewards') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1 relative">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari Kode Klaim atau Nama Pelanggan..."
                           class="block w-full px-4 py-2.5 rounded-xl border border-zinc-200 bg-zinc-50 dark:border-[rgba(255,255,255,0.07)] dark:bg-[#111520] text-zinc-900 dark:text-white placeholder-zinc-500 text-sm focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] transition-colors">
                </div>
                <div class="w-full sm:w-48">
                    <select name="status" onchange="this.form.submit()"
                            class="block w-full px-4 py-2.5 rounded-xl border border-zinc-200 bg-zinc-50 dark:border-[rgba(255,255,255,0.07)] dark:bg-[#111520] text-zinc-900 dark:text-white text-sm focus:border-[#FF5C1A] transition-colors">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Aktif / Belum Digunakan</option>
                        <option value="used" {{ request('status') === 'used' ? 'selected' : '' }}>Sudah Digunakan</option>
                    </select>
                </div>
                <button type="submit" class="w-full sm:w-auto rounded-xl bg-gradient-to-r from-[#FF5C1A] to-[#FF7A3D] text-white px-5 py-2.5 text-sm font-bold transition-all hover:opacity-90 active:scale-95">Cari</button>
                @if(request()->anyFilled(['search', 'status']))
                    <a href="{{ route('admin.rewards') }}" class="rounded-xl border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] hover:bg-zinc-50 dark:hover:bg-zinc-900 text-zinc-500 dark:text-zinc-400 px-4 py-2.5 text-sm font-bold flex items-center justify-center transition-all">Reset</a>
                @endif
            </form>
        </div>

        <div class="rounded-3xl border border-zinc-200 bg-white shadow-sm dark:border-[rgba(255,255,255,0.07)] dark:bg-[#0D1018] overflow-hidden">
            <div class="border-b border-zinc-100 dark:border-[rgba(255,255,255,0.05)] px-4 sm:px-5 py-4">
                <h3 class="font-bold text-zinc-900 dark:text-white text-sm">Daftar Klaim dan Penukaran Voucher</h3>
                <p class="text-[11px] text-zinc-500 dark:text-zinc-400 mt-1">Voucher dengan status Aktif siap digunakan oleh pelanggan di Kasir POS. Status akan berubah otomatis menjadi Sudah Digunakan setelah diproses di POS.</p>
            </div>

            @if($claims->isEmpty())
                <div class="flex flex-col items-center justify-center p-12 text-center">
                    <span class="text-xs text-zinc-500 dark:text-zinc-400 mt-3 font-semibold">Tidak Ada Data Penukaran</span>
                    <span class="text-[10px] text-zinc-500 mt-1">Data penukaran poin pelanggan akan muncul di sini.</span>
                </div>
            @else
                <div class="w-full">
                    {{-- Desktop Table View --}}
                    <div class="hidden md:block overflow-x-auto w-full">
                        <table class="w-full text-left border-collapse min-w-[600px]">
                            <thead>
                                <tr class="border-b border-zinc-100 dark:border-[rgba(255,255,255,0.05)] bg-zinc-50/50 dark:bg-white/[0.02] text-[10px] font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">
                                    <th class="px-5 py-3">Pelanggan</th>
                                    <th class="px-5 py-3">Jenis Hadiah</th>
                                    <th class="px-5 py-3">Poin Ditukar</th>
                                    <th class="px-5 py-3">Kode Klaim</th>
                                    <th class="px-5 py-3">Tanggal Pengajuan</th>
                                    <th class="px-5 py-3 text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-100 dark:divide-[rgba(255,255,255,0.05)] text-xs">
                                @foreach($claims as $item)
                                    <tr class="hover:bg-zinc-50/50 dark:hover:bg-white/[0.01] transition-colors">
                                        <td class="px-5 py-4">
                                            <div class="font-bold text-zinc-900 dark:text-white">{{ $item->user_name }}</div>
                                            <div class="text-[10px] text-zinc-500 mt-0.5">{{ $item->user_email }}</div>
                                        </td>
                                        <td class="px-5 py-4 font-bold text-zinc-600 dark:text-zinc-300">
                                            {{ $item->reward_type ?? \App\Models\Reward::find($item->reward_id)?->name ?? 'Reward' }}
                                        </td>
                                        <td class="px-5 py-4 font-mono font-bold text-[#FF5C1A]">
                                            -{{ number_format($item->points_redeemed) }} Poin
                                        </td>
                                        <td class="px-5 py-4">
                                            <span class="inline-flex items-center rounded-lg bg-white dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] px-3 py-1 text-xs font-bold text-zinc-900 dark:text-white font-mono uppercase shadow-sm">
                                                {{ $item->claim_code }}
                                            </span>
                                        </td>
                                        <td class="px-5 py-4 text-zinc-500 dark:text-zinc-400 whitespace-nowrap">
                                            {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y, H:i') }}
                                        </td>
                                        <td class="px-5 py-4 text-right">
                                            @if($item->status === 'pending')
                                                <div class="flex items-center justify-end gap-2">
                                                    <span class="inline-flex items-center rounded-full bg-orange-500/10 border border-orange-500/20 px-2.5 py-0.5 text-[11px] font-bold text-orange-400 animate-pulse">
                                                        Aktif / Belum Digunakan
                                                    </span>
                                                    <form action="{{ route('admin.rewards.claim.refund', $item->id) }}" method="POST" class="inline m-0">
                                                        @csrf
                                                        <button type="submit" x-data @click.prevent="$dispatch('open-confirm', { message: 'Apakah Anda yakin ingin membatalkan klaim ini dan mengembalikan {{ $item->points_redeemed }} poin ke pelanggan?', form: $el.closest('form') })" class="inline-flex items-center rounded-lg bg-red-500/10 hover:bg-red-500/20 text-red-500 px-2 py-1 text-[10px] font-bold transition-colors cursor-pointer border-none">
                                                            Batalkan & Refund
                                                        </button>
                                                    </form>
                                                </div>
                                            @else
                                                <span class="inline-flex items-center rounded-full bg-emerald-500/10 border border-emerald-500/20 px-2.5 py-0.5 text-[11px] font-bold text-emerald-400">
                                                    Sudah Digunakan
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Mobile Card View --}}
                    <div class="block md:hidden divide-y divide-zinc-100 dark:divide-[rgba(255,255,255,0.05)]">
                        @foreach($claims as $item)
                            <div class="p-4 space-y-3 hover:bg-zinc-50/50 dark:hover:bg-white/[0.01] transition-colors">
                                <div class="flex justify-between items-start gap-2">
                                    <div>
                                        <div class="font-bold text-zinc-900 dark:text-white text-sm">{{ $item->user_name }}</div>
                                        <div class="text-[10px] text-zinc-500 mt-0.5">{{ $item->user_email }}</div>
                                    </div>
                                    <div class="text-right">
                                        @if($item->status === 'pending')
                                            <span class="inline-flex items-center rounded-full bg-orange-500/10 border border-orange-500/20 px-2 py-0.5 text-[10px] font-bold text-orange-400 animate-pulse">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-emerald-500/10 border border-emerald-500/20 px-2 py-0.5 text-[10px] font-bold text-emerald-400">
                                                Selesai
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-2 text-xs bg-zinc-50 dark:bg-[#111520] p-3 rounded-xl border border-zinc-100 dark:border-[rgba(255,255,255,0.05)]">
                                    <div>
                                        <span class="block text-[10px] text-zinc-500 mb-0.5">Jenis Hadiah</span>
                                        <span class="font-bold text-zinc-700 dark:text-zinc-300">{{ $item->reward_type ?? \App\Models\Reward::find($item->reward_id)?->name ?? 'Reward' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[10px] text-zinc-500 mb-0.5">Poin Ditukar</span>
                                        <span class="font-mono font-bold text-[#FF5C1A]">-{{ number_format($item->points_redeemed) }}</span>
                                    </div>
                                    <div class="col-span-2">
                                        <span class="block text-[10px] text-zinc-500 mb-0.5">Kode Klaim</span>
                                        <span class="inline-flex items-center rounded-lg bg-white dark:bg-[#0D1018] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] px-2 py-1 text-[11px] font-bold text-zinc-900 dark:text-white font-mono uppercase shadow-sm">
                                            {{ $item->claim_code }}
                                        </span>
                                    </div>
                                </div>

                                <div class="flex justify-between items-center text-[10px] text-zinc-500">
                                    <span>{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y, H:i') }}</span>
                                    @if($item->status === 'pending')
                                        <form action="{{ route('admin.rewards.claim.refund', $item->id) }}" method="POST" class="m-0">
                                            @csrf
                                            <button type="submit" x-data @click.prevent="$dispatch('open-confirm', { message: 'Apakah Anda yakin ingin membatalkan klaim ini dan mengembalikan {{ $item->points_redeemed }} poin ke pelanggan?', form: $el.closest('form') })" class="inline-flex items-center rounded-lg bg-red-500/10 hover:bg-red-500/20 text-red-500 px-2 py-1 font-bold transition-colors cursor-pointer border-none">
                                                Batalkan & Refund
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @if($claims->hasPages())
                    <div class="border-t border-zinc-100 dark:border-[rgba(255,255,255,0.05)] px-5 py-4 bg-zinc-50 dark:bg-[#111520]">
                        {{ $claims->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>

    {{-- TAB 2: CATALOG MANAGEMENT --}}
    <div x-show="activeTab === 'catalog'" class="space-y-6" style="display: none;">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 sm:gap-0">
            <div>
                <h3 class="font-bold text-zinc-900 dark:text-white text-base">Katalog Pilihan Reward</h3>
                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Daftarkan reward yang bisa ditukarkan pelanggan beserta jumlah poin minimum dan item hadiah yang terhubung.</p>
            </div>
            <button type="button"
                    @click="showAddForm = !showAddForm; editingRewardId = null; addLinkedItems = []; addSearch = '';"
                    class="w-full sm:w-auto text-center rounded-xl bg-[#FF5C1A] hover:bg-[#e04b0f] text-white px-4 py-2 text-xs font-bold transition-all active:scale-95">
                Tambah Reward
            </button>
        </div>

        <div id="editFormContainer">
            {{-- ADD FORM MODAL --}}
            <div x-show="showAddForm" class="fixed inset-0 z-[100] overflow-y-auto" style="display: none;">
                <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
                    <div x-show="showAddForm" x-transition.opacity class="fixed inset-0 transition-opacity bg-zinc-900/40 backdrop-blur-sm dark:bg-black/40" @click="showAddForm = false"></div>
                    <div x-show="showAddForm" x-transition.scale.origin.bottom.duration.300ms class="relative inline-block w-full max-w-2xl p-5 sm:p-6 my-8 text-left align-middle transition-all transform bg-white dark:bg-[#0D1018] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-3xl shadow-xl">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="text-base font-bold text-zinc-900 dark:text-white">Tambah Hadiah Baru</h4>
                            <button type="button" @click="showAddForm = false" class="text-zinc-400 hover:text-zinc-500 dark:hover:text-zinc-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>
                <form action="{{ route('admin.rewards.catalog.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-zinc-500 dark:text-zinc-400 mb-1.5">Nama Reward / Hadiah <span class="text-red-500">*</span></label>
                            <input type="text" name="name" required placeholder="Contoh: Gratis Ganti Oli Mesin" class="block w-full px-4 py-2.5 rounded-xl border border-zinc-200 bg-zinc-50 dark:border-[rgba(255,255,255,0.07)] dark:bg-[#111520] text-zinc-900 dark:text-white text-xs focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-zinc-500 dark:text-zinc-400 mb-1.5">Jumlah Syarat Poin <span class="text-red-500">*</span></label>
                            <input type="text" x-model="displayAddPoints" required placeholder="Contoh: 1.200" class="block w-full px-4 py-2.5 rounded-xl border border-zinc-200 bg-zinc-50 dark:border-[rgba(255,255,255,0.07)] dark:bg-[#111520] text-zinc-900 dark:text-white text-xs focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] transition-colors">
                            <input type="hidden" name="points_required" x-model="addRewardPoints">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-zinc-500 dark:text-zinc-400 mb-1.5">Deskripsi Singkat</label>
                        <textarea name="description" rows="2" placeholder="Tuliskan syarat, ketentuan, atau kecocokan motor..." class="block w-full px-4 py-2.5 rounded-xl border border-zinc-200 bg-zinc-50 dark:border-[rgba(255,255,255,0.07)] dark:bg-[#111520] text-zinc-900 dark:text-white text-xs focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] transition-colors resize-none"></textarea>
                    </div>

                    {{-- Linked Items Multi-select with search --}}
                    <div>
                        <label class="block text-xs font-semibold text-zinc-500 dark:text-zinc-400 mb-1.5">
                            Item Hadiah Terkait (Sparepart / Jasa)
                            <span class="text-zinc-500 normal-case font-normal ml-1">— otomatis masuk keranjang POS saat voucher digunakan</span>
                        </label>

                        {{-- Selected items tags --}}
                        <div class="flex flex-wrap gap-2 mb-2">
                            <template x-for="item in addLinkedItems" :key="item.value">
                                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-bold bg-orange-50 dark:bg-[#111520] border-orange-200 dark:border-[rgba(255,92,26,0.3)] text-orange-600 dark:text-[#FF7A3D]">
                                    <span x-text="item.label"></span>
                                    <span class="text-orange-400 font-mono" x-text="formatPrice(item.price)"></span>
                                    <input type="hidden" name="linked_items[]" :value="item.value">
                                    <button type="button" @click="removeAddItem(item.value)"
                                            class="ml-1 text-zinc-500 hover:text-red-400 transition-colors font-black leading-none">x</button>
                                </div>
                            </template>
                        </div>

                        {{-- Search dropdown --}}
                        <div class="relative" @click.away="addShowDropdown = false">
                            <input type="text" x-model="addSearch"
                                   @focus="addShowDropdown = true"
                                   @input="addShowDropdown = true"
                                   placeholder="Cari jasa atau sparepart..."
                                   class="block w-full px-4 py-2.5 rounded-xl border border-zinc-200 bg-zinc-50 dark:border-[rgba(255,255,255,0.07)] dark:bg-[#111520] text-zinc-900 dark:text-white text-xs focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] transition-colors">

                            <div x-show="addShowDropdown && addFilteredItems.length > 0"
                                 class="absolute z-20 w-full mt-1 rounded-xl border border-zinc-200 bg-white dark:border-[rgba(255,255,255,0.07)] dark:bg-[#0D1018] shadow-2xl max-h-48 overflow-y-auto">
                                <template x-for="item in addFilteredItems.slice(0,30)" :key="item.value">
                                    <button type="button" @click="addItemToAdd(item)"
                                            class="w-full text-left px-4 py-2.5 text-xs hover:bg-zinc-100 dark:bg-zinc-900/60 transition-colors flex items-center justify-between gap-2"
                                            :class="addLinkedItems.find(i=>i.value===item.value) ? 'text-orange-400' : 'text-zinc-600 dark:text-zinc-300'">
                                        <span x-text="item.label"></span>
                                        <span class="text-zinc-500 font-mono shrink-0" x-text="formatPrice(item.price)"></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between py-2">
                        <label for="add_active" class="text-xs font-semibold text-zinc-600 dark:text-zinc-300 select-none">Aktifkan Langsung (Bisa langsung ditukar oleh pelanggan)</label>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="is_active" id="add_active" checked value="1" class="sr-only peer">
                            <div class="w-9 h-5 bg-zinc-200 peer-focus:outline-none rounded-full peer dark:bg-[#111520] peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-zinc-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all dark:border-zinc-600 peer-checked:bg-[#FF5C1A]"></div>
                        </label>
                    </div>
                    <div class="flex gap-3 justify-end pt-2">
                        <button type="button" @click="showAddForm = false" class="rounded-xl border border-zinc-200 hover:bg-zinc-50 dark:border-[rgba(255,255,255,0.07)] dark:hover:bg-zinc-900 text-zinc-500 dark:text-zinc-400 px-4 py-2 text-xs font-bold transition-all">Batal</button>
                        <button type="submit" class="rounded-xl bg-[#FF5C1A] hover:bg-[#e04b0f] text-white px-5 py-2 text-xs font-bold transition-all">Simpan Hadiah</button>
                    </div>
                </form>
                    </div>
                </div>
            </div>

            {{-- EDIT FORM MODAL --}}
            <div x-show="editingRewardId !== null" class="fixed inset-0 z-[100] overflow-y-auto" style="display: none;">
                <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
                    <div x-show="editingRewardId !== null" x-transition.opacity class="fixed inset-0 transition-opacity bg-zinc-900/40 backdrop-blur-sm dark:bg-black/40" @click="closeEdit()"></div>
                    <div x-show="editingRewardId !== null" x-transition.scale.origin.bottom.duration.300ms class="relative inline-block w-full max-w-2xl p-5 sm:p-6 my-8 text-left align-middle transition-all transform bg-white dark:bg-[#0D1018] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-3xl shadow-xl">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="text-base font-bold text-zinc-900 dark:text-white">Edit Detail Hadiah</h4>
                            <button type="button" @click="closeEdit()" class="text-zinc-400 hover:text-zinc-500 dark:hover:text-zinc-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>
                <form :action="'{{ url('admin/rewards/catalog') }}' + '/' + editingRewardId" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-zinc-500 dark:text-zinc-400 mb-1.5">Nama Reward / Hadiah <span class="text-red-500">*</span></label>
                            <input type="text" name="name" required x-model="editingRewardName" class="block w-full px-4 py-2.5 rounded-xl border border-zinc-200 bg-zinc-50 dark:border-[rgba(255,255,255,0.07)] dark:bg-[#111520] text-zinc-900 dark:text-white text-xs focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-zinc-500 dark:text-zinc-400 mb-1.5">Jumlah Syarat Poin <span class="text-red-500">*</span></label>
                            <input type="text" required x-model="displayEditPoints" class="block w-full px-4 py-2.5 rounded-xl border border-zinc-200 bg-zinc-50 dark:border-[rgba(255,255,255,0.07)] dark:bg-[#111520] text-zinc-900 dark:text-white text-xs focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] transition-colors">
                            <input type="hidden" name="points_required" x-model="editingRewardPoints">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-zinc-500 dark:text-zinc-400 mb-1.5">Deskripsi Singkat</label>
                        <textarea name="description" rows="2" x-model="editingRewardDesc" class="block w-full px-4 py-2.5 rounded-xl border border-zinc-200 bg-zinc-50 dark:border-[rgba(255,255,255,0.07)] dark:bg-[#111520] text-zinc-900 dark:text-white text-xs focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] transition-colors resize-none"></textarea>
                    </div>

                    {{-- Linked Items Multi-select with search --}}
                    <div>
                        <label class="block text-xs font-semibold text-zinc-500 dark:text-zinc-400 mb-1.5">
                            Item Hadiah Terkait (Sparepart / Jasa)
                            <span class="text-zinc-500 normal-case font-normal ml-1">— otomatis masuk keranjang POS saat voucher digunakan</span>
                        </label>

                        <div class="flex flex-wrap gap-2 mb-2">
                            <template x-for="item in editLinkedItems" :key="item.value">
                                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-bold bg-orange-50 dark:bg-[#111520] border-orange-200 dark:border-[rgba(255,92,26,0.3)] text-orange-600 dark:text-[#FF7A3D]">
                                    <span x-text="item.label"></span>
                                    <span class="text-orange-400 font-mono" x-text="formatPrice(item.price)"></span>
                                    <input type="hidden" name="linked_items[]" :value="item.value">
                                    <button type="button" @click="removeEditItem(item.value)"
                                            class="ml-1 text-zinc-500 hover:text-red-400 transition-colors font-black leading-none">x</button>
                                </div>
                            </template>
                        </div>

                        <div class="relative" @click.away="editShowDropdown = false">
                            <input type="text" x-model="editSearch"
                                   @focus="editShowDropdown = true"
                                   @input="editShowDropdown = true"
                                   placeholder="Cari jasa atau sparepart..."
                                   class="block w-full px-4 py-2.5 rounded-xl border border-zinc-200 bg-zinc-50 dark:border-[rgba(255,255,255,0.07)] dark:bg-[#111520] text-zinc-900 dark:text-white text-xs focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] transition-colors">

                            <div x-show="editShowDropdown && editFilteredItems.length > 0"
                                 class="absolute z-20 w-full mt-1 rounded-xl border border-zinc-200 bg-white dark:border-[rgba(255,255,255,0.07)] dark:bg-[#0D1018] shadow-2xl max-h-48 overflow-y-auto">
                                <template x-for="item in editFilteredItems.slice(0,30)" :key="item.value">
                                    <button type="button" @click="addItemToEdit(item)"
                                            class="w-full text-left px-4 py-2.5 text-xs hover:bg-zinc-100 dark:bg-zinc-900/60 transition-colors flex items-center justify-between gap-2"
                                            :class="editLinkedItems.find(i=>i.value===item.value) ? 'text-orange-400' : 'text-zinc-600 dark:text-zinc-300'">
                                        <span x-text="item.label"></span>
                                        <span class="text-zinc-500 font-mono shrink-0" x-text="formatPrice(item.price)"></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between py-2">
                        <label for="edit_active" class="text-xs font-semibold text-zinc-600 dark:text-zinc-300 select-none">Aktif (Tampilkan pilihan di menu pelanggan)</label>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="is_active" id="edit_active" value="1" x-model="editingRewardActive" class="sr-only peer">
                            <div class="w-9 h-5 bg-zinc-200 peer-focus:outline-none rounded-full peer dark:bg-[#111520] peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-zinc-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all dark:border-zinc-600 peer-checked:bg-[#FF5C1A]"></div>
                        </label>
                    </div>
                    <div class="flex gap-3 justify-end pt-2">
                        <button type="button" @click="closeEdit()" class="rounded-xl border border-zinc-200 hover:bg-zinc-50 dark:border-[rgba(255,255,255,0.07)] dark:hover:bg-zinc-900 text-zinc-500 dark:text-zinc-400 px-4 py-2 text-xs font-bold transition-all">Batal</button>
                        <button type="submit" class="rounded-xl bg-[#FF5C1A] hover:bg-[#e04b0f] text-white px-5 py-2 text-xs font-bold transition-all">Simpan Perubahan</button>
                    </div>
                </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- Catalog Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            @forelse($catalogRewards as $reward)
                @php
                    $linkedItemsData = $reward->linkedItems->map(function($li) {
                        $model = null;
                        $type  = null;
                        if (str_contains($li->linked_type, 'Sparepart')) {
                            $model = \App\Models\Sparepart::find($li->linked_id);
                            $type  = 'sparepart';
                        } elseif (str_contains($li->linked_type, 'Service')) {
                            $model = \App\Models\Service::find($li->linked_id);
                            $type  = 'service';
                        }
                        if (!$model) return null;
                        $prefix = $type === 'service' ? 'Layanan' : 'Sparepart';
                        return [
                            'value' => $li->linked_type . ':' . $li->linked_id,
                            'label' => $prefix . ': ' . $model->name,
                            'price' => $model->price,
                            'type'  => $type,
                        ];
                    })->filter()->values()->toArray();
                @endphp
                <div class="rounded-3xl border border-zinc-200 bg-white shadow-sm dark:border-[rgba(255,255,255,0.07)] dark:bg-[#0D1018] p-5 flex flex-col justify-between hover:border-[#FF5C1A]/20 transition-all duration-300">
                    <div>
                        <div class="flex justify-between items-start gap-4">
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider
                                {{ $reward->is_active ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-white dark:bg-[#111520] text-zinc-500 border border-zinc-200 dark:border-[rgba(255,255,255,0.07)]' }}">
                                {{ $reward->is_active ? 'Aktif' : 'Non-Aktif' }}
                            </span>
                            <span class="font-extrabold text-[#FF5C1A] text-sm font-mono">{{ number_format($reward->points_required, 0, ',', '.') }} Poin</span>
                        </div>
                        <h4 class="text-base font-bold text-zinc-900 dark:text-white mt-3">{{ $reward->name }}</h4>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-2 leading-relaxed">{{ $reward->description ?: 'Tidak ada deskripsi.' }}</p>

                        @if($reward->linkedItems->isNotEmpty())
                            <div class="mt-4">
                                <p class="text-[10px] font-bold text-zinc-500 uppercase tracking-wider mb-2">Item Hadiah Terkait</p>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach($linkedItemsData as $li)
                                        <span class="inline-flex items-center rounded-md bg-zinc-50 dark:bg-[#111520] border border-orange-500/20 px-2 py-1 text-[10px] font-semibold text-orange-400 max-w-full leading-tight">
                                            {{ $li['label'] }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="flex gap-2.5 mt-5 pt-4 border-t border-zinc-100 dark:border-[rgba(255,255,255,0.05)]">
                        <button type="button"
                                @click="openEdit({{ json_encode(array_merge($reward->toArray(), ['linked_items_data' => $linkedItemsData])) }})"
                                class="flex-1 flex items-center justify-center gap-1.5 rounded-lg border border-zinc-200 bg-zinc-50 dark:border-[rgba(255,255,255,0.07)] dark:bg-[#111520] text-zinc-600 dark:text-zinc-300 hover:text-zinc-900 dark:text-white hover:bg-zinc-100 dark:hover:bg-zinc-900 py-2 text-xs font-bold transition-all">
                            Edit
                        </button>
                        <form action="{{ route('admin.rewards.catalog.destroy', $reward->id) }}" method="POST" class="flex-1"
                              x-data @submit.prevent="$dispatch('open-confirm', { message: 'Apakah Anda yakin ingin menghapus reward ini dari katalog?', form: $el })">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full flex items-center justify-center gap-1.5 rounded-lg border border-red-500/20 bg-red-500/5 hover:bg-red-500/10 text-red-400 py-2 text-xs font-bold transition-all">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 rounded-3xl border border-zinc-200 bg-white shadow-sm dark:border-[rgba(255,255,255,0.07)] dark:bg-[#0D1018] text-zinc-500 text-sm">
                    Katalog reward masih kosong. Klik tombol Tambah Reward untuk menambahkan item pertama.
                </div>
            @endforelse
        </div>
    </div>
</div>
