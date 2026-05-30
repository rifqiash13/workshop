<script>
function posData() {
    return {
        // ── Catalog ─────────────────────────────────────────────
        allServices:   @json($services),
        allSpareparts: @json($spareparts),

        // ── Walk-In state ────────────────────────────────────────
        wiCustomerId:    '',
        wiCustomerName:  '',
        wiCustomerPhone: '',
        wiCustomerPoints: 0,
        wiCustomerFound: false,
        wiSearchQuery:   '',
        wiSearchResults: [],
        wiSearching:     false,
        wiLicensePlate:  '',
        wiVehicleBrand:  'Honda',
        wiVehicleType:   '',
        wiVehicleYear:   '',
        wiCustomerVehicles: [],
        wiSelectedCustomerVehicle: '',
        wiServices:      [],
        wiSpareparts:    [],
        wiPayMethod:     'cash',
        wiPaidAmount:    0,
        wiPaidAmountDisplay: '',
        wiAdminNotes:    '',
        wiServiceSearch:    '',
        wiSparepartSearch:  '',
        wiVouchers: [],
        wiSelectedVoucherId: '',
        wiSelectedLinkedItem: '',
        wiDiscountAmount: 0,
        wiDiscountAmountDisplay: '',

        // ── Checkout (existing booking) ───────────────────────────
        selectedBooking:   null,
        coPayMethod:       'cash',
        coPaidAmount:      0,
        coPaidAmountDisplay: '',
        coAdminNotes:      '',
        coVouchers: [],
        coSelectedVoucherId: '',
        coSelectedLinkedItem: '',
        coDiscountAmount: 0,
        coDiscountAmountDisplay: '',

        // ── UI state ─────────────────────────────────────────────
        paymentModalOpen: false,
        activeTab: 'walkin',
        walkInModalOpen:  false,

        init() {
            const savedDrafts = localStorage.getItem('pos_drafts');
            if (savedDrafts) {
                try { this.drafts = JSON.parse(savedDrafts); } catch (e) { this.drafts = []; }
            }
        },

        // ── Draft Transaction ─────────────────────────────────────
        drafts: [],
        
        saveDraft() {
            if (this.wiServices.length === 0 && this.wiSpareparts.length === 0 && !this.wiCustomerName && !this.wiLicensePlate) {
                window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'error', message: 'Keranjang masih kosong, tidak ada yang disimpan.' }}));
                return;
            }
            const draft = {
                id: Date.now(),
                label: this.wiCustomerName || this.wiLicensePlate || 'Draft Baru',
                wiCustomerId: this.wiCustomerId,
                wiCustomerName: this.wiCustomerName,
                wiCustomerPhone: this.wiCustomerPhone,
                wiCustomerPoints: this.wiCustomerPoints,
                wiCustomerFound: this.wiCustomerFound,
                wiSearchQuery: this.wiSearchQuery,
                wiLicensePlate: this.wiLicensePlate,
                wiVehicleBrand: this.wiVehicleBrand,
                wiVehicleType: this.wiVehicleType,
                wiVehicleYear: this.wiVehicleYear,
                wiServices: [...this.wiServices],
                wiSpareparts: [...this.wiSpareparts],
            };
            this.drafts.push(draft);
            localStorage.setItem('pos_drafts', JSON.stringify(this.drafts));
            this.resetWalkIn();
            window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'success', message: 'Transaksi ditunda dan disimpan sebagai draft.' }}));
        },

        loadDraft(id) {
            // Auto-save current if not empty
            if (this.wiServices.length > 0 || this.wiSpareparts.length > 0 || this.wiCustomerName || this.wiLicensePlate) {
                this.saveDraft();
            }
            
            const idx = this.drafts.findIndex(d => d.id === id);
            if (idx > -1) {
                const draft = this.drafts[idx];
                this.wiCustomerId     = draft.wiCustomerId || '';
                this.wiCustomerName   = draft.wiCustomerName || '';
                this.wiCustomerPhone  = draft.wiCustomerPhone || '';
                this.wiCustomerPoints = draft.wiCustomerPoints || 0;
                this.wiCustomerFound  = draft.wiCustomerFound || false;
                this.wiSearchQuery    = draft.wiSearchQuery || '';
                this.wiLicensePlate   = draft.wiLicensePlate || '';
                this.wiVehicleBrand   = draft.wiVehicleBrand || 'Honda';
                this.wiVehicleType    = draft.wiVehicleType || '';
                this.wiVehicleYear    = draft.wiVehicleYear || '';
                this.wiServices       = draft.wiServices || [];
                this.wiSpareparts     = draft.wiSpareparts || [];
                
                // Remove from drafts since it is now active
                this.drafts.splice(idx, 1);
                localStorage.setItem('pos_drafts', JSON.stringify(this.drafts));
                this.activeTab = 'walkin';
                window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'success', message: 'Draft berhasil dimuat.' }}));
            }
        },

        clearDraft() {
            // We no longer auto clear draft on success because the active transaction is NOT in drafts array
            // If they want to clear all drafts, they can clear localStorage.
        },

        confirmDeleteDraft(id) {
            window.dispatchEvent(new CustomEvent('open-confirm', {
                detail: {
                    message: 'Hapus draft transaksi ini? Data di dalamnya tidak dapat dikembalikan.',
                    actionEvent: 'delete-pos-draft',
                    actionData: { id: id }
                }
            }));
        },

        deleteDraft(id) {
            const idx = this.drafts.findIndex(d => d.id === id);
            if (idx > -1) {
                this.drafts.splice(idx, 1);
                localStorage.setItem('pos_drafts', JSON.stringify(this.drafts));
                window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'success', message: 'Draft berhasil dihapus.' }}));
            }
        },

        // ── Customer search (AJAX) ────────────────────────────────
        async searchCustomer() {
            if (this.wiSearchQuery.length < 2) {
                this.wiSearchResults = [];
                return;
            }
            this.wiSearching = true;
            try {
                const res  = await fetch('/admin/pos/search-customer?q=' + encodeURIComponent(this.wiSearchQuery));
                this.wiSearchResults = await res.json();
            } catch(e) {
                this.wiSearchResults = [];
            }
            this.wiSearching = false;
        },

        async selectCustomer(c) {
            this.wiCustomerId     = c.id;
            this.wiCustomerName   = c.name;
            this.wiCustomerPhone  = c.phone;
            this.wiCustomerPoints = c.points;
            this.wiCustomerFound  = true;
            this.wiSearchQuery    = c.name;
            this.wiSearchResults  = [];
            this.wiCustomerVehicles = c.vehicles || [];
            this.wiSelectedCustomerVehicle = '';
            
            // Fetch vouchers (with linked_item) for this customer
            try {
                const res = await fetch(`/admin/pos/customer-vouchers/${c.id}`);
                this.wiVouchers = await res.json();
            } catch(e) {
                this.wiVouchers = [];
            }
        },

        applySelectedCustomerVehicle() {
            if (!this.wiSelectedCustomerVehicle) {
                this.wiLicensePlate = '';
                this.wiVehicleBrand = 'Honda';
                this.wiVehicleType = '';
                this.wiVehicleYear = '';
                return;
            }
            const vehicle = this.wiCustomerVehicles.find(v => v.id == this.wiSelectedCustomerVehicle);
            if (vehicle) {
                this.wiLicensePlate = vehicle.license_plate || '';
                this.wiVehicleBrand = vehicle.brand || 'Honda';
                this.wiVehicleType = vehicle.model || '';
                this.wiVehicleYear = vehicle.year || '';
            }
        },

        // Apply linked items when a walk-in voucher is selected
        applyWiVoucher() {
            // Clear previously reward-injected items
            this.wiServices   = this.wiServices.filter(s => !s._fromReward);
            this.wiSpareparts = this.wiSpareparts.filter(p => !p._fromReward);
            this.wiDiscountAmount = 0;
            this.wiDiscountAmountDisplay = '';
            this.wiSelectedLinkedItem = '';

            if (!this.wiSelectedVoucherId) return;

            const voucher = this.wiVouchers.find(v => v.id == this.wiSelectedVoucherId);
            if (!voucher || !voucher.linked_items || voucher.linked_items.length === 0) return;

            if (voucher.linked_items.length === 1) {
                this.wiSelectedLinkedItem = voucher.linked_items[0].type + ':' + voucher.linked_items[0].id;
                this.applyWiSelectedLinkedItem();
            }
        },

        applyWiSelectedLinkedItem() {
            // Clear previously reward-injected items
            this.wiServices   = this.wiServices.filter(s => !s._fromReward);
            this.wiSpareparts = this.wiSpareparts.filter(p => !p._fromReward);
            this.wiDiscountAmount = 0;
            this.wiDiscountAmountDisplay = '';

            if (!this.wiSelectedVoucherId || !this.wiSelectedLinkedItem) return;

            const voucher = this.wiVouchers.find(v => v.id == this.wiSelectedVoucherId);
            if (!voucher) return;
            
            const [type, idStr] = this.wiSelectedLinkedItem.split(':');
            const id = parseInt(idStr);
            const item = voucher.linked_items.find(i => i.type === type && i.id === id);
            
            if (!item) return;

            if (item.type === 'service') {
                if (!this.wiServices.find(s => s.id === item.id)) {
                    this.wiServices.push({ id: item.id, name: item.name, price: item.price, _fromReward: true });
                }
            } else if (item.type === 'sparepart') {
                if (!this.wiSpareparts.find(p => p.id === item.id)) {
                    this.wiSpareparts.push({ id: item.id, name: item.name, price: item.price, stock: 99, qty: 1, _fromReward: true });
                }
            }
            this.wiDiscountAmount = item.price;
            this.wiDiscountAmountDisplay = new Intl.NumberFormat('id-ID').format(item.price);
        },

        // Apply linked items when a checkout voucher is selected
        applyCoVoucher() {
            this.coDiscountAmount = 0;
            this.coDiscountAmountDisplay = '';
            this.coSelectedLinkedItem = '';

            if (!this.coSelectedVoucherId) return;

            const voucher = this.coVouchers.find(v => v.id == this.coSelectedVoucherId);
            if (!voucher || !voucher.linked_items || voucher.linked_items.length === 0) return;

            if (voucher.linked_items.length === 1) {
                this.coSelectedLinkedItem = voucher.linked_items[0].type + ':' + voucher.linked_items[0].id;
                this.applyCoSelectedLinkedItem();
            }
        },

        applyCoSelectedLinkedItem() {
            this.coDiscountAmount = 0;
            this.coDiscountAmountDisplay = '';

            if (!this.coSelectedVoucherId || !this.coSelectedLinkedItem) return;

            const voucher = this.coVouchers.find(v => v.id == this.coSelectedVoucherId);
            if (!voucher) return;

            const [type, idStr] = this.coSelectedLinkedItem.split(':');
            const id = parseInt(idStr);
            const item = voucher.linked_items.find(i => i.type === type && i.id === id);
            
            if (!item) return;

            this.coDiscountAmount = item.price;
            this.coDiscountAmountDisplay = new Intl.NumberFormat('id-ID').format(item.price);
        },

        clearCustomer() {
            this.wiCustomerId     = '';
            this.wiCustomerName   = '';
            this.wiCustomerPhone  = '';
            this.wiCustomerPoints = 0;
            this.wiCustomerFound  = false;
            this.wiSearchQuery    = '';
            this.wiCustomerVehicles = [];
            this.wiSelectedCustomerVehicle = '';
            this.wiVouchers       = [];
            this.wiSelectedVoucherId = '';
            this.wiSelectedLinkedItem = '';
            this.wiDiscountAmount = 0;
            this.wiDiscountAmountDisplay = '';
        },

        // ── Walk-In cart ──────────────────────────────────────────
        addService(svc) {
            if (!this.wiServices.find(s => s.id === svc.id)) {
                this.wiServices.push({ id: svc.id, name: svc.name, price: parseFloat(svc.price) });
            }
        },
        removeService(id) {
            this.wiServices = this.wiServices.filter(s => s.id !== id);
        },
        addSparepart(sp) {
            let ex = this.wiSpareparts.find(p => p.id === sp.id);
            if (ex) {
                if (ex.qty < sp.stock) ex.qty++;
            } else {
                this.wiSpareparts.push({ id: sp.id, name: sp.name, price: parseFloat(sp.price), stock: sp.stock, qty: 1 });
            }
        },
        removeSparepart(id) {
            this.wiSpareparts = this.wiSpareparts.filter(p => p.id !== id);
        },

        // ── Walk-In totals ────────────────────────────────────────
        get wiSvcTotal()   { return this.wiServices.reduce((s, i) => s + i.price, 0); },
        get wiSpTotal()    { return this.wiSpareparts.reduce((s, i) => s + i.price * i.qty, 0); },
        get wiTotal()      { return Math.max(0, this.wiSvcTotal + this.wiSpTotal - this.wiDiscountAmount); },
        get wiChange()     { let c = this.wiPaidAmount - this.wiTotal; return c > 0 ? c : 0; },
        get wiPoints()     { 
            if (this.wiSelectedVoucherId) return 0;
            return Math.floor(this.wiSvcTotal / 1000) + Math.floor(this.wiSpTotal / 2000); 
        },

        // ── Checkout totals ───────────────────────────────────────
        get coTotal()      { return this.selectedBooking ? Math.max(0, parseFloat(this.selectedBooking.grand_total) - this.coDiscountAmount) : 0; },
        get coChange()     { let c = this.coPaidAmount - this.coTotal; return c > 0 ? c : 0; },
        get coPoints()     {
            if (!this.selectedBooking) return 0;
            if (this.coSelectedVoucherId || (this.selectedBooking.reward_claim_id)) return 0;
            return Math.floor(parseFloat(this.selectedBooking.service_total || 0) / 1000)
                 + Math.floor(parseFloat(this.selectedBooking.sparepart_total || 0) / 2000);
        },

        // ── Quick cash suggestions ────────────────────────────────
        quickCash(total) {
            if (total <= 0) return [];
            let s = new Set([total]);
            [50000, 100000, 150000, 200000, 300000, 500000, 1000000].forEach(v => { if (v > total) s.add(v); });
            let roundUp = Math.ceil(total / 10000) * 10000;
            if (roundUp > total) s.add(roundUp);
            return [...s].sort((a, b) => a - b).slice(0, 5);
        },

        // ── Open checkout modal ───────────────────────────────────
        async openCheckout(booking) {
            this.selectedBooking = booking;
            this.coPaidAmount    = parseFloat(booking.grand_total);
            this.coPaidAmountDisplay = new Intl.NumberFormat('id-ID').format(this.coPaidAmount);
            this.coPayMethod     = 'cash';
            this.coAdminNotes    = booking.admin_notes || '';
            this.coVouchers      = [];
            this.coSelectedVoucherId = '';
            this.coDiscountAmount = 0;
            this.coDiscountAmountDisplay = '';
            this.paymentModalOpen = true;

            if (booking.user_id) {
                try {
                    const res = await fetch(`/admin/pos/customer-vouchers/${booking.user_id}`);
                    this.coVouchers = await res.json();
                } catch(e) {
                    this.coVouchers = [];
                }
            }
        },

        // ── Reset walk-in ─────────────────────────────────────────
        resetWalkIn() {
            this.clearCustomer();
            this.wiLicensePlate   = '';
            this.wiVehicleBrand   = 'Honda';
            this.wiVehicleType    = '';
            this.wiServices       = [];
            this.wiSpareparts     = [];
            this.wiPayMethod      = 'cash';
            this.wiPaidAmount     = 0;
            this.wiPaidAmountDisplay = '';
            this.wiAdminNotes     = '';
            this.wiServiceSearch  = '';
            this.wiSparepartSearch = '';
        },

        // ── Rupiah formatter ──────────────────────────────────────
        rp(v) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(v);
        },
    };
}
</script>

<div x-data="posData()" @delete-pos-draft.window="deleteDraft($event.detail.id)" class="flex flex-col h-full space-y-4 pb-10">

    {{-- ═══════════════════════════════════════════════════════════════════ --}}
    {{-- TAB NAVIGATION                                                      --}}
    {{-- ═══════════════════════════════════════════════════════════════════ --}}
    <div class="flex p-1 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl w-full overflow-x-auto no-scrollbar shrink-0">
        <button @click="activeTab = 'walkin'" :class="activeTab === 'walkin' ? 'bg-[#FF5C1A] text-zinc-900 dark:text-white shadow-lg' : 'text-zinc-500 hover:text-zinc-900 dark:text-white'" class="px-6 py-2.5 rounded-lg text-sm font-bold transition-all flex items-center gap-2 shrink-0">
            Transaksi Baru
        </button>
        <button @click="activeTab = 'queue'" :class="activeTab === 'queue' ? 'bg-orange-500/20 text-orange-400 shadow-lg' : 'text-zinc-500 hover:text-zinc-900 dark:text-white'" class="px-6 py-2.5 rounded-lg text-sm font-bold transition-all flex items-center gap-2 shrink-0">
            Antrian Pembayaran
            @if($activeBookings->count() > 0)
                <span class="px-2 py-0.5 rounded-full bg-orange-500 text-white text-[10px]">{{ $activeBookings->count() }}</span>
            @endif
        </button>
        
        {{-- DRAFTS TABS --}}
        <template x-for="draft in drafts" :key="draft.id">
            <div class="flex items-center ml-2 pl-2 border-l border-zinc-200 dark:border-[rgba(255,255,255,0.07)] shrink-0">
                <button @click="loadDraft(draft.id)" class="pl-4 pr-2 py-2.5 rounded-l-lg text-sm font-bold transition-all flex items-center gap-2 text-zinc-500 dark:text-zinc-400 hover:text-zinc-900 dark:text-white hover:bg-zinc-100 dark:bg-white/5">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-orange-500"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    <span x-text="draft.label"></span>
                </button>
                <button @click="confirmDeleteDraft(draft.id)" class="pr-3 pl-2 py-2.5 rounded-r-lg text-zinc-600 hover:text-red-400 hover:bg-red-500/10 transition-colors" title="Hapus Draft">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
        </template>
    </div>

    {{-- TAB 1: WALK IN --}}
    <div x-show="activeTab === 'walkin'" x-cloak class="flex-1 flex flex-col">
        
        <div class="relative w-full rounded-3xl overflow-hidden shadow-2xl flex flex-col h-full bg-white dark:bg-[#0D1018] border-zinc-200 dark:border-[rgba(255,255,255,0.08)]">
            <div class="h-1 w-full shrink-0" style="background:linear-gradient(90deg,#FF5C1A,#ff8c5a)"></div>
            <div class="flex items-start justify-between px-6 pt-5 pb-4 shrink-0" style="border-bottom:1px solid rgba(255,255,255,0.06)">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-orange-500/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/>
                    </svg>
                </div>
                <div>
                    <h4 class="font-bold text-zinc-900 dark:text-white">Transaksi Walk-In (Langsung)</h4>
                    <p class="text-xs text-zinc-500">Pelanggan datang langsung tanpa booking online</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" @click="saveDraft()" class="px-4 py-2 text-xs font-bold rounded-xl bg-zinc-50 dark:bg-[#111520] text-zinc-600 dark:text-zinc-300 border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] hover:text-zinc-900 dark:text-white hover:bg-zinc-100 dark:bg-white/5 transition-all flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-orange-500"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    Tunda Transaksi (Simpan ke Draft)
                </button>
            </div>
        </div>

        {{-- Body --}}
        <form action="{{ route('admin.pos.walkin') }}" method="POST" class="flex-1 overflow-hidden flex flex-col">
            @csrf
            {{-- Hidden inputs for cart --}}
            <template x-for="(s, i) in wiServices" :key="s.id">
                <input type="hidden" name="services[]" :value="s.id">
            </template>
            <template x-for="(p, i) in wiSpareparts" :key="p.id">
                <div>
                    <input type="hidden" :name="'spareparts[' + i + '][id]'" :value="p.id">
                    <input type="hidden" :name="'spareparts[' + i + '][quantity]'" :value="p.qty">
                </div>
            </template>

            <div class="flex-1 overflow-y-auto custom-scrollbar">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-0">

                    {{-- LEFT 2/3: Form Sections --}}
                    <div class="lg:col-span-2 p-6 space-y-5" style="border-right:1px solid rgba(255,255,255,0.06)">

                        {{-- ── Section 1: Customer Search ─────────────────── --}}
                        <div class="rounded-2xl p-4 space-y-4 bg-zinc-50 dark:bg-[#111520] border-zinc-200 dark:border-[rgba(255,255,255,0.06)]">
                            <h5 class="text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-widest flex items-center gap-2">
                                <span class="w-5 h-5 rounded-full text-[9px] font-black flex items-center justify-center" style="background:#FF5C1A">1</span>
                                Data Pelanggan
                            </h5>

                            {{-- Customer search --}}
                            <div class="relative">
                                <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1">Cari Pelanggan (Nama / HP)</label>
                                <div class="relative">
                                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-zinc-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                                    </svg>
                                    <input type="text" x-model="wiSearchQuery"
                                           @input.debounce.400ms="searchCustomer()"
                                           @keydown.enter.prevent="searchCustomer()"
                                           :placeholder="wiCustomerFound ? wiCustomerName : 'Ketik nama atau no. HP...'"
                                           class="w-full pl-9 pr-10 py-2.5 rounded-xl text-sm text-zinc-900 dark:text-white placeholder-zinc-600 bg-white dark:bg-[#0D1018] border-zinc-200 dark:border-[rgba(255,255,255,0.08)]">
                                    <button x-show="wiCustomerFound" type="button" @click="clearCustomer()"
                                            class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-500 hover:text-red-400 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                    <div x-show="wiSearching" class="absolute right-3 top-1/2 -translate-y-1/2">
                                        <svg class="w-4 h-4 text-orange-500 animate-spin" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                        </svg>
                                    </div>
                                </div>

                                {{-- Search Results Dropdown --}}
                                <div x-show="wiSearchResults.length > 0 && !wiCustomerFound"
                                     class="absolute z-10 mt-1 w-full rounded-xl overflow-hidden shadow-xl bg-zinc-50 dark:bg-[#111520] border-zinc-300 dark:border-[rgba(255,255,255,0.1)]">
                                    <template x-for="c in wiSearchResults" :key="c.id">
                                        <button type="button" @click="selectCustomer(c)"
                                                class="w-full flex items-center gap-3 px-4 py-3 text-left transition-colors hover:bg-zinc-100 dark:bg-white/5">
                                            <div class="w-8 h-8 rounded-full bg-orange-500/15 flex items-center justify-center text-orange-400 text-xs font-black shrink-0"
                                                 x-text="c.name.charAt(0).toUpperCase()"></div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-bold text-zinc-900 dark:text-white truncate" x-text="c.name"></p>
                                                <p class="text-xs text-zinc-500" x-text="c.phone + ' • ' + c.points + ' poin'"></p>
                                            </div>
                                            <span class="text-[10px] text-orange-400 font-bold shrink-0">Pilih</span>
                                        </button>
                                    </template>
                                </div>
                            </div>

                            {{-- Customer Found Badge --}}
                            <div x-show="wiCustomerFound" x-transition class="flex items-center gap-3 p-3 rounded-xl" style="background:rgba(34,197,94,0.05);border:1px solid rgba(34,197,94,0.2)">
                                <div class="w-8 h-8 rounded-full bg-emerald-500/15 flex items-center justify-center text-emerald-400 text-xs font-black shrink-0"
                                     x-text="wiCustomerName.charAt(0).toUpperCase()"></div>
                                <div class="flex-1">
                                    <p class="text-sm font-bold text-zinc-900 dark:text-white" x-text="wiCustomerName"></p>
                                    <p class="text-xs text-zinc-500" x-text="wiCustomerPhone + ' • ' + wiCustomerPoints + ' poin aktif'"></p>
                                </div>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full text-emerald-400" style="background:rgba(34,197,94,0.1)">Terdeteksi</span>
                            </div>
                            <input type="hidden" name="customer_id" :value="wiCustomerId">

                            {{-- If no customer found: manual entry --}}
                            <div x-show="!wiCustomerFound" class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1">Nama Lengkap *</label>
                                    <input type="text" name="customer_name" x-model="wiCustomerName" required
                                           placeholder="Nama walk-in..."
                                           class="w-full px-3 py-2 rounded-lg text-sm text-zinc-900 dark:text-white placeholder-zinc-600 bg-white dark:bg-[#0D1018] border-zinc-200 dark:border-[rgba(255,255,255,0.08)]">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1">No. WhatsApp</label>
                                    <input type="text" name="customer_phone" x-model="wiCustomerPhone"
                                           placeholder="08xx..."
                                           class="w-full px-3 py-2 rounded-lg text-sm text-zinc-900 dark:text-white placeholder-zinc-600 bg-white dark:bg-[#0D1018] border-zinc-200 dark:border-[rgba(255,255,255,0.08)]">
                                </div>
                            </div>

                            {{-- Vehicle --}}
                            <div class="space-y-3">
                                <div x-show="wiCustomerFound && wiCustomerVehicles.length > 0" x-collapse>
                                    <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1">Pilih Dari Garasi Pelanggan</label>
                                    <select x-model="wiSelectedCustomerVehicle" @change="applySelectedCustomerVehicle()" class="w-full px-3 py-2 rounded-lg text-sm font-bold text-zinc-900 dark:text-white mb-2 bg-white dark:bg-[#0D1018] border-zinc-200 dark:border-[rgba(255,255,255,0.08)]">
                                        <option value="">-- Isi Manual Kendaraan --</option>
                                        <template x-for="v in wiCustomerVehicles" :key="v.id">
                                            <option :value="v.id" x-text="v.brand + ' ' + v.model + ' (' + v.license_plate + ')'"></option>
                                        </template>
                                    </select>
                                </div>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1">Plat Nomor *</label>
                                        <input type="text" name="license_plate" x-model="wiLicensePlate" required
                                               @input="wiLicensePlate = wiLicensePlate.toUpperCase()"
                                               placeholder="B 1234 ABC"
                                               class="w-full px-3 py-2 rounded-lg text-sm text-zinc-900 dark:text-white placeholder-zinc-600 font-mono font-bold tracking-widest uppercase bg-white dark:bg-[#0D1018] border-zinc-200 dark:border-[rgba(255,255,255,0.08)]">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1">Merek Motor *</label>
                                        <select name="vehicle_brand" x-model="wiVehicleBrand" required
                                                class="w-full px-3 py-2 rounded-lg text-sm text-zinc-900 dark:text-white bg-white dark:bg-[#0D1018] border-zinc-200 dark:border-[rgba(255,255,255,0.08)]">
                                            <option value="Honda">Honda</option>
                                            <option value="Yamaha">Yamaha</option>
                                            <option value="Suzuki">Suzuki</option>
                                            <option value="Kawasaki">Kawasaki</option>
                                            <option value="TVS">TVS</option>
                                            <option value="Lainnya">Lainnya</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1">Tipe / Model *</label>
                                        <input type="text" name="vehicle_type" x-model="wiVehicleType" required
                                               placeholder="Vario 150..."
                                               class="w-full px-3 py-2 rounded-lg text-sm text-zinc-900 dark:text-white placeholder-zinc-600 bg-white dark:bg-[#0D1018] border-zinc-200 dark:border-[rgba(255,255,255,0.08)]">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1">Tahun Motor *</label>
                                        <input type="text" name="vehicle_year" x-model="wiVehicleYear" required
                                               placeholder="2020..."
                                               class="w-full px-3 py-2 rounded-lg text-sm text-zinc-900 dark:text-white placeholder-zinc-600 bg-white dark:bg-[#0D1018] border-zinc-200 dark:border-[rgba(255,255,255,0.08)]">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ── Section 2: Services ─────────────────────────── --}}
                        <div class="rounded-2xl p-4 space-y-3 bg-zinc-50 dark:bg-[#111520] border-zinc-200 dark:border-[rgba(255,255,255,0.06)]">
                            <div class="flex items-center justify-between">
                                <h5 class="text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-widest flex items-center gap-2">
                                    <span class="w-5 h-5 rounded-full text-[9px] font-black flex items-center justify-center" style="background:#FF5C1A">2</span>
                                    Pilih Jasa Layanan
                                </h5>
                                <input type="text" x-model="wiServiceSearch" placeholder="Cari jasa..."
                                       @keydown.enter.prevent=""
                                       class="w-36 px-2.5 py-1 rounded-lg text-[11px] text-zinc-900 dark:text-white placeholder-zinc-600 bg-white dark:bg-[#0D1018] border-zinc-200 dark:border-[rgba(255,255,255,0.07)]">
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-44 overflow-y-auto custom-scrollbar pr-1">
                                <template x-for="svc in allServices" :key="svc.id">
                                    <div x-show="!wiServiceSearch || svc.name.toLowerCase().includes(wiServiceSearch.toLowerCase())"
                                         @click.prevent="addService(svc)"
                                         class="flex items-center justify-between p-2.5 rounded-xl cursor-pointer transition-all"
                                         :class="wiServices.find(s => s.id === svc.id) ? 'border-orange-500/50' : ''"
                                         :style="wiServices.find(s => s.id === svc.id) ? { backgroundColor: 'rgba(255,92,26,0.08)', border: '1px solid rgba(255,92,26,0.3)' } : { backgroundColor: '#0D1018', border: '1px solid rgba(255,255,255,0.06)' }">
                                        <div>
                                            <p class="text-xs font-bold text-zinc-900 dark:text-white" x-text="svc.name"></p>
                                            <p class="text-[10px] text-zinc-500" x-text="svc.category ? svc.category.replace(/_/g,' ') : ''"></p>
                                        </div>
                                        <div class="text-right shrink-0 ml-2">
                                            <p class="text-xs font-bold text-orange-400" x-text="'Rp ' + Number(svc.price).toLocaleString('id-ID')"></p>
                                            <svg x-show="wiServices.find(s => s.id === svc.id)" class="w-4 h-4 text-orange-500 ml-auto" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>

                        {{-- ── Section 3: Spareparts ────────────────────────── --}}
                        <div class="rounded-2xl p-4 space-y-3 bg-zinc-50 dark:bg-[#111520] border-zinc-200 dark:border-[rgba(255,255,255,0.06)]">
                            <div class="flex items-center justify-between">
                                <h5 class="text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-widest flex items-center gap-2">
                                    <span class="w-5 h-5 rounded-full text-[9px] font-black flex items-center justify-center" style="background:#FF5C1A">3</span>
                                    Pilih Sparepart
                                </h5>
                                <input type="text" x-model="wiSparepartSearch" placeholder="Cari sparepart..."
                                       @keydown.enter.prevent=""
                                       class="w-36 px-2.5 py-1 rounded-lg text-[11px] text-zinc-900 dark:text-white placeholder-zinc-600 bg-white dark:bg-[#0D1018] border-zinc-200 dark:border-[rgba(255,255,255,0.07)]">
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-44 overflow-y-auto custom-scrollbar pr-1">
                                <template x-for="sp in allSpareparts" :key="sp.id">
                                    <div x-show="!wiSparepartSearch || sp.name.toLowerCase().includes(wiSparepartSearch.toLowerCase())"
                                         @click.prevent="addSparepart(sp)"
                                         class="flex items-center justify-between p-2.5 rounded-xl cursor-pointer transition-all"
                                         :style="wiSpareparts.find(p => p.id === sp.id) ? { backgroundColor: 'rgba(255,92,26,0.08)', border: '1px solid rgba(255,92,26,0.3)' } : { backgroundColor: '#0D1018', border: '1px solid rgba(255,255,255,0.06)' }" >
                                        <div>
                                            <p class="text-xs font-bold text-zinc-900 dark:text-white" x-text="sp.name"></p>
                                            <p class="text-[10px] text-zinc-500" x-text="'Stok: ' + sp.stock + ' unit'"></p>
                                        </div>
                                        <div class="text-right shrink-0 ml-2">
                                            <p class="text-xs font-bold text-orange-400" x-text="'Rp ' + Number(sp.price).toLocaleString('id-ID')"></p>
                                            <p x-show="wiSpareparts.find(p => p.id === sp.id)" class="text-[10px] text-orange-500 font-bold"
                                               x-text="'x' + (wiSpareparts.find(p => p.id === sp.id) ? wiSpareparts.find(p => p.id === sp.id).qty : 0)"></p>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>

                        {{-- ── Section 4: Payment Method ────────────────────── --}}
                        <div class="rounded-2xl p-4 space-y-4 bg-zinc-50 dark:bg-[#111520] border-zinc-200 dark:border-[rgba(255,255,255,0.06)]">
                            <h5 class="text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-widest flex items-center gap-2">
                                <span class="w-5 h-5 rounded-full text-[9px] font-black flex items-center justify-center" style="background:#FF5C1A">4</span>
                                Pembayaran
                            </h5>
                            <div class="grid grid-cols-3 gap-2">
                                <label :class="wiPayMethod === 'cash' ? 'border-orange-500 text-orange-400' : 'text-zinc-500'"
                                       class="flex flex-col items-center gap-1.5 p-3 rounded-xl border cursor-pointer transition-all"
                                       style="border-color:rgba(255,255,255,0.08)">
                                    <input type="radio" name="payment_method" value="cash" x-model="wiPayMethod" class="hidden">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5h16.5c.621 0 1.125.504 1.125 1.125v12.75c0 .621-.504 1.125-1.125 1.125H3.75A1.125 1.125 0 0 1 2.5 18.25V5.625C2.5 5.004 3.004 4.5 3.75 4.5Z"/>
                                    </svg>
                                    <span class="text-[10px] font-bold">Cash</span>
                                </label>
                                <label :class="wiPayMethod === 'transfer' ? 'border-blue-500 text-blue-400' : 'text-zinc-500'"
                                       class="flex flex-col items-center gap-1.5 p-3 rounded-xl border cursor-pointer transition-all"
                                       style="border-color:rgba(255,255,255,0.08)">
                                    <input type="radio" name="payment_method" value="transfer" x-model="wiPayMethod" class="hidden">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5"/>
                                    </svg>
                                    <span class="text-[10px] font-bold">Transfer</span>
                                </label>
                                <label :class="wiPayMethod === 'qris' ? 'border-purple-500 text-purple-400' : 'text-zinc-500'"
                                       class="flex flex-col items-center gap-1.5 p-3 rounded-xl border cursor-pointer transition-all"
                                       style="border-color:rgba(255,255,255,0.08)">
                                    <input type="radio" name="payment_method" value="qris" x-model="wiPayMethod" class="hidden">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z"/>
                                    </svg>
                                    <span class="text-[10px] font-bold">QRIS</span>
                                </label>
                            </div>

                            {{-- Cash fields --}}
                            <div x-show="wiPayMethod === 'cash'" x-transition class="space-y-3">
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1">Uang Diterima</label>
                                        <div class="relative">
                                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-zinc-500 dark:text-zinc-400 text-sm font-bold">Rp</span>
                                            <input type="text" 
                                                   name="paid_amount" 
                                                   x-model="wiPaidAmountDisplay"
                                                   @input="
                                                       let raw = $event.target.value.replace(/\D/g, '');
                                                       wiPaidAmount = parseInt(raw) || 0;
                                                       wiPaidAmountDisplay = raw ? new Intl.NumberFormat('id-ID').format(raw) : '';
                                                   "
                                                   class="w-full pl-9 pr-3 py-2 rounded-lg text-sm font-bold text-zinc-900 dark:text-white bg-white dark:bg-[#0D1018] border-zinc-200 dark:border-[rgba(255,255,255,0.08)]">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1">Kembalian</label>
                                        <div class="relative">
                                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-zinc-500 dark:text-zinc-400 text-sm font-bold">Rp</span>
                                            <input type="text" readonly :value="wiChange.toLocaleString('id-ID')"
                                                   class="w-full pl-9 pr-3 py-2 rounded-lg text-sm font-bold text-orange-400 bg-white dark:bg-[#0D1018] border-zinc-200 dark:border-[rgba(255,255,255,0.05)]">
                                            <input type="hidden" name="change_amount" :value="wiChange">
                                        </div>
                                    </div>
                                </div>
                                <div class="flex flex-wrap gap-1.5">
                                    <template x-for="cash in quickCash(wiTotal)" :key="cash">
                                        <button type="button" @click="wiPaidAmount = cash; wiPaidAmountDisplay = new Intl.NumberFormat('id-ID').format(cash)"
                                                class="px-2.5 py-1 text-xs font-bold rounded-lg transition-all"
                                                :style="wiPaidAmount === cash ? 'background:#FF5C1A;border:1px solid #FF5C1A;color:white' : 'background:#0D1018;border:1px solid rgba(255,255,255,0.07);color:#71717a'"
                                                x-text="'Rp ' + cash.toLocaleString('id-ID')"></button>
                                    </template>
                                </div>
                            </div>

                            {{-- Transfer / QRIS hidden --}}
                            <div x-show="wiPayMethod !== 'cash'" x-transition>
                                <input type="hidden" name="paid_amount" :value="wiTotal">
                                <input type="hidden" name="change_amount" value="0">
                            </div>

                            {{-- Admin Notes --}}
                            <div>
                                <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1">Catatan Transaksi</label>
                                <textarea name="admin_notes" x-model="wiAdminNotes" rows="2"
                                          placeholder="Catatan tambahan..."
                                          class="w-full px-3 py-2 rounded-lg text-sm text-zinc-600 dark:text-zinc-300 resize-none placeholder-zinc-600 bg-white dark:bg-[#0D1018] border-zinc-200 dark:border-[rgba(255,255,255,0.07)]"></textarea>
                            </div>
                        </div>
                    </div>

                    {{-- RIGHT 1/3: Order Summary ──────────────────────── --}}
                    <div class="p-6 flex flex-col gap-4">
                        <h5 class="text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-widest">Ringkasan Order</h5>

                        {{-- Cart Items --}}
                        <div class="flex-1 space-y-2 min-h-0">
                            {{-- Services in cart --}}
                            <div x-show="wiServices.length > 0">
                                <p class="text-[9px] uppercase tracking-widest font-bold text-zinc-600 mb-1.5">Jasa Layanan</p>
                                <template x-for="svc in wiServices" :key="svc.id">
                                    <div class="flex items-center justify-between py-1.5 px-2.5 rounded-lg mb-1 bg-zinc-50 dark:bg-[#111520] border-zinc-200 dark:border-[rgba(255,255,255,0.05)]">
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs font-semibold text-zinc-900 dark:text-white truncate" x-text="svc.name"></p>
                                            <p class="text-[10px] text-zinc-500 font-mono" x-text="'Rp ' + svc.price.toLocaleString('id-ID')"></p>
                                        </div>
                                        <button type="button" @click="removeService(svc.id)" class="text-zinc-600 hover:text-red-400 transition-colors ml-2 shrink-0">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    </div>
                                </template>
                            </div>

                            {{-- Spareparts in cart --}}
                            <div x-show="wiSpareparts.length > 0">
                                <p class="text-[9px] uppercase tracking-widest font-bold text-zinc-600 mb-1.5 mt-2">Sparepart</p>
                                <template x-for="sp in wiSpareparts" :key="sp.id">
                                    <div class="flex items-center justify-between py-1.5 px-2.5 rounded-lg mb-1 bg-zinc-50 dark:bg-[#111520] border-zinc-200 dark:border-[rgba(255,255,255,0.05)]">
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs font-semibold text-zinc-900 dark:text-white truncate" x-text="sp.name"></p>
                                            <div class="flex items-center gap-2">
                                                <button type="button" @click="if(sp.qty>1) sp.qty--" class="text-zinc-500 hover:text-zinc-900 dark:text-white text-lg leading-none w-4 h-4 flex items-center justify-center">−</button>
                                                <span class="text-xs font-bold text-zinc-900 dark:text-white" x-text="sp.qty"></span>
                                                <button type="button" @click="if(sp.qty < sp.stock) sp.qty++" class="text-zinc-500 hover:text-zinc-900 dark:text-white text-lg leading-none w-4 h-4 flex items-center justify-center">+</button>
                                                <span class="text-[10px] text-zinc-500 font-mono ml-1" x-text="'Rp ' + (sp.price * sp.qty).toLocaleString('id-ID')"></span>
                                            </div>
                                        </div>
                                        <button type="button" @click="removeSparepart(sp.id)" class="text-zinc-600 hover:text-red-400 transition-colors ml-2 shrink-0">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    </div>
                                </template>
                            </div>

                            {{-- Empty state --}}
                            <div x-show="wiServices.length === 0 && wiSpareparts.length === 0"
                                 class="flex flex-col items-center justify-center py-12 text-center">
                                <svg class="w-10 h-10 text-zinc-700 mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/>
                                </svg>
                                <p class="text-xs text-zinc-600">Belum ada item dipilih</p>
                                <p class="text-[10px] text-zinc-700 mt-0.5">Pilih jasa atau sparepart di panel kiri</p>
                            </div>
                        </div>

                        {{-- Voucher Reward --}}
                        <div x-show="wiVouchers.length > 0" class="pt-4 space-y-3" style="border-top:1px solid rgba(255,255,255,0.06)">
                            <h5 class="text-xs font-bold text-orange-400 uppercase tracking-widest flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" /></svg>
                                Klaim Reward
                            </h5>
                            
                            <div>
                                <select x-model="wiSelectedVoucherId" @change="applyWiVoucher()" class="w-full px-3 py-2 rounded-lg text-sm font-bold text-zinc-900 dark:text-white mb-2 bg-white dark:bg-[#0D1018] border-zinc-200 dark:border-[rgba(255,255,255,0.08)]">
                                    <option value="">-- Pilih Voucher --</option>
                                    <template x-for="v in wiVouchers" :key="v.id">
                                        <option :value="v.id" x-text="v.reward_name + ' (' + v.claim_code + ')'"></option>
                                    </template>
                                </select>
                                {{-- Show linked items badges when voucher selected --}}
                                <template x-if="wiSelectedVoucherId !== ''">
                                    <div x-data="{ get items() { return (wiVouchers.find(v=>v.id==wiSelectedVoucherId)||{}).linked_items || []; } }">
                                        <template x-if="items.length === 1">
                                            <div class="space-y-1 mb-2">
                                                <div class="flex items-center justify-between px-3 py-1.5 rounded-lg" style="background:rgba(255,92,26,0.07);border:1px solid rgba(255,92,26,0.2)">
                                                    <span class="text-xs text-orange-300 font-bold" x-text="'Item gratis: ' + items[0].name"></span>
                                                    <span class="text-xs text-orange-400 font-mono" x-text="'Rp ' + items[0].price.toLocaleString('id-ID')"></span>
                                                </div>
                                            </div>
                                        </template>
                                        <template x-if="items.length > 1">
                                            <div class="mb-2">
                                                <select x-model="wiSelectedLinkedItem" @change="applyWiSelectedLinkedItem()" class="w-full px-3 py-2 rounded-lg text-sm font-bold text-orange-300 focus:outline-none focus:ring-1 focus:ring-orange-500" style="background:rgba(255,92,26,0.07);border:1px solid rgba(255,92,26,0.2)">
                                                    <option value="" class="text-black bg-white">-- Pilih Salah Satu Item Hadiah --</option>
                                                    <template x-for="item in items" :key="item.type + ':' + item.id">
                                                        <option :value="item.type + ':' + item.id" x-text="item.name + ' (Rp ' + item.price.toLocaleString('id-ID') + ')'" class="text-black bg-white"></option>
                                                    </template>
                                                </select>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                            </div>

                            <div x-show="wiSelectedVoucherId !== ''" class="flex items-center gap-2">
                                <div class="relative flex-1">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-zinc-500 dark:text-zinc-400 text-sm font-bold">Rp</span>
                                    <input type="text" x-model="wiDiscountAmountDisplay"
                                           placeholder="Nominal diskon"
                                           :readonly="((wiVouchers.find(v=>v.id==wiSelectedVoucherId)||{}).linked_items||[]).length > 0"
                                           @input="
                                               let raw = $event.target.value.replace(/\D/g, '');
                                               wiDiscountAmount = parseInt(raw) || 0;
                                               wiDiscountAmountDisplay = raw ? new Intl.NumberFormat('id-ID').format(raw) : '';
                                           "
                                           class="w-full pl-9 pr-3 py-2 rounded-lg text-sm font-bold text-orange-400 placeholder-zinc-600 focus:outline-none focus:ring-1 focus:ring-orange-500/50 bg-white dark:bg-[#0D1018] border-orange-200 dark:border-[rgba(255,92,26,0.3)]">
                                </div>
                                <input type="hidden" name="discount_amount" :value="wiDiscountAmount">
                                <input type="hidden" name="reward_claim_id" :value="wiSelectedVoucherId">
                            </div>
                        </div>

                        {{-- Totals --}}
                        <div style="border-top:1px solid rgba(255,255,255,0.06)" class="pt-4 space-y-2">
                            <div class="flex justify-between text-xs">
                                <span class="text-zinc-500">Subtotal Jasa</span>
                                <span class="text-zinc-600 dark:text-zinc-300 font-mono" x-text="'Rp ' + wiSvcTotal.toLocaleString('id-ID')"></span>
                            </div>
                            <div class="flex justify-between text-xs">
                                <span class="text-zinc-500">Subtotal Sparepart</span>
                                <span class="text-zinc-600 dark:text-zinc-300 font-mono" x-text="'Rp ' + wiSpTotal.toLocaleString('id-ID')"></span>
                            </div>
                            <div class="flex justify-between text-xs" x-show="wiDiscountAmount > 0">
                                <span class="text-orange-400">Diskon Reward</span>
                                <span class="text-orange-400 font-mono" x-text="'-Rp ' + wiDiscountAmount.toLocaleString('id-ID')"></span>
                            </div>
                            <div class="flex justify-between items-center pt-2" style="border-top:1px solid rgba(255,255,255,0.06)">
                                <span class="text-sm font-bold text-zinc-900 dark:text-white">Total</span>
                                <span class="text-xl font-extrabold text-orange-500 font-mono" x-text="'Rp ' + wiTotal.toLocaleString('id-ID')"></span>
                            </div>
                            <div class="flex justify-between text-xs" x-show="wiPoints > 0">
                                <span class="text-zinc-500">Poin didapat</span>
                                <span class="text-orange-400 font-bold">+<span x-text="wiPoints"></span> poin</span>
                            </div>
                        </div>

                        {{-- Submit --}}
                        <div class="space-y-2">
                            <button type="submit"
                                    :disabled="(wiServices.length === 0 && wiSpareparts.length === 0) || !wiLicensePlate || !wiVehicleType || !wiVehicleYear || (wiPayMethod === 'cash' && wiPaidAmount < wiTotal)"
                                    class="w-full py-3 rounded-xl text-sm font-bold text-zinc-900 dark:text-white transition-all disabled:opacity-40 disabled:cursor-not-allowed shadow-lg"
                                    style="background:#FF5C1A;box-shadow:0 4px 16px rgba(255,92,26,0.3)">
                                Proses Transaksi Walk-In
                            </button>
                            
                        </div>
                    </div>
                </div>
            </div>
        </form>
        </div>
        
    </div>

    {{-- TAB 2: QUEUE --}}
    <div x-show="activeTab === 'queue'" x-cloak class="flex-1 space-y-5">

{{-- ═══════════════════════════════════════════════════════════════════ --}}
{{-- STATS BAR                                                           --}}
{{-- ═══════════════════════════════════════════════════════════════════ --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
    {{-- Omzet Hari Ini --}}
    <div class="bg-white dark:bg-[#0D1018] border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-2xl p-4 flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-orange-500/10 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
            </svg>
        </div>
        <div class="min-w-0">
            <p class="text-[10px] text-zinc-500 uppercase tracking-wider font-bold">Omzet Hari Ini</p>
            <p class="text-lg font-extrabold text-zinc-900 dark:text-white truncate font-mono">Rp {{ number_format($todayStats['revenue'], 0, ',', '.') }}</p>
        </div>
    </div>
    {{-- Transaksi --}}
    <div class="bg-white dark:bg-[#0D1018] border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-2xl p-4 flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
            </svg>
        </div>
        <div>
            <p class="text-[10px] text-zinc-500 uppercase tracking-wider font-bold">Transaksi Selesai</p>
            <p class="text-lg font-extrabold text-zinc-900 dark:text-white">{{ $todayStats['transactions'] }}<span class="text-sm font-normal text-zinc-500"> txn</span></p>
        </div>
    </div>
    {{-- Antrian --}}
    <div class="bg-white dark:bg-[#0D1018] border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-2xl p-4 flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-yellow-500/10 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5 text-yellow-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
            </svg>
        </div>
        <div>
            <p class="text-[10px] text-zinc-500 uppercase tracking-wider font-bold">Menunggu Bayar</p>
            <p class="text-lg font-extrabold text-zinc-900 dark:text-white">{{ $todayStats['pending'] }}<span class="text-sm font-normal text-zinc-500"> antrian</span></p>
        </div>
    </div>
    {{-- Stok Rendah --}}
    <div class="bg-white dark:bg-[#0D1018] border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-2xl p-4 flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-red-500/10 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
            </svg>
        </div>
        <div>
            <p class="text-[10px] text-zinc-500 uppercase tracking-wider font-bold">Stok Kritis</p>
            <p class="text-lg font-extrabold text-zinc-900 dark:text-white">{{ $todayStats['low_stock'] }}<span class="text-sm font-normal text-zinc-500"> item</span></p>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════════════ --}}
{{-- MAIN 3-COLUMN GRID                                                  --}}
{{-- ═══════════════════════════════════════════════════════════════════ --}}
<div class="grid grid-cols-1 xl:grid-cols-4 gap-5">

    {{-- ── LEFT: Booking Queue (span 3) ─────────────────────────────── --}}
    <div class="xl:col-span-3 space-y-4">

        {{-- Section Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span class="relative flex h-3 w-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-orange-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-orange-500"></span>
                </span>
                <h3 class="font-bold text-zinc-900 dark:text-white text-base">Antrian Pembayaran</h3>
                <span class="px-2 py-0.5 text-xs rounded-full font-extrabold text-zinc-900 dark:text-white" style="background:#FF5C1A">
                    {{ $activeBookings->count() }}
                </span>
                <span class="text-xs text-zinc-500">Booking selesai dikerjakan, menunggu pembayaran</span>
            </div>
            <button @click="activeTab = 'walkin'" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold text-zinc-900 dark:text-white transition-all shadow-lg shadow-orange-500/25 hover:shadow-orange-500/40 hover:scale-[1.02] shrink-0" style="background:#FF5C1A"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>Buat Transaksi Baru</button>
        </div>

        {{-- Booking Cards --}}
        @if($activeBookings->isEmpty())
            <div class="bg-white dark:bg-[#0D1018] border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-2xl p-16 text-center">
                <div class="w-16 h-16 rounded-2xl bg-orange-500/10 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-orange-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/>
                    </svg>
                </div>
                <h4 class="font-bold text-zinc-900 dark:text-white mb-1">Semua Booking Sudah Lunas</h4>
                <p class="text-sm text-zinc-500">Tidak ada antrian pembayaran saat ini.</p>
                <button @click="resetWalkIn(); activeTab = 'walkin'"
                        class="mt-6 inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold text-zinc-900 dark:text-white transition-all"
                        style="background:#FF5C1A">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    Buat Transaksi Walk-In Baru
                </button>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($activeBookings as $booking)
                <div class="bg-white dark:bg-[#0D1018] border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-2xl p-5 flex flex-col justify-between group transition-all hover:border-orange-500/40 hover:shadow-lg hover:shadow-orange-500/5">

                    {{-- Card Top --}}
                    <div>
                        {{-- Badge row --}}
                        <div class="flex items-center justify-between mb-3">
                            <span class="font-mono text-xs font-bold px-2.5 py-1 rounded-lg text-orange-400"
                                  style="background:rgba(255,92,26,0.1);border:1px solid rgba(255,92,26,0.2)">
                                {{ $booking->booking_code }}
                            </span>
                            <span class="font-mono text-xs font-extrabold px-2.5 py-1 rounded-lg text-zinc-900 dark:text-white tracking-widest"
                                  style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1)">
                                {{ $booking->license_plate }}
                            </span>
                        </div>

                        {{-- Customer Info --}}
                        <div class="mb-3">
                            <h5 class="font-bold text-sm text-zinc-900 dark:text-white truncate mb-0.5">{{ $booking->user->name }}</h5>
                            <div class="flex items-center gap-1.5 text-xs text-zinc-500 flex-wrap">
                                <span>{{ $booking->vehicle_brand }} {{ $booking->vehicle_type }}</span>
                                @if($booking->user->phone)
                                    <span>•</span>
                                    <span>{{ $booking->user->phone }}</span>
                                @endif
                            </div>
                            @if($booking->mechanic)
                                <div class="mt-1.5 inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-semibold text-orange-400"
                                     style="background:rgba(255,92,26,0.08)">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                    </svg>
                                    Montir: {{ $booking->mechanic->name }}
                                </div>
                            @endif
                        </div>

                        {{-- Items breakdown --}}
                        <div class="space-y-1.5 pt-3 mb-3" style="border-top:1px dashed rgba(255,255,255,0.06)">
                            @if($booking->services->isNotEmpty())
                                <p class="text-[9px] uppercase tracking-widest font-bold text-zinc-600 mb-1">Jasa Layanan</p>
                                @foreach($booking->services as $svc)
                                    <div class="flex justify-between text-xs">
                                        <span class="text-zinc-500 dark:text-zinc-400 truncate max-w-[60%]">{{ $svc->name }}</span>
                                        <span class="text-zinc-600 dark:text-zinc-300 font-semibold font-mono">Rp {{ number_format($svc->pivot->price, 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            @endif
                            @if($booking->spareparts->isNotEmpty())
                                <p class="text-[9px] uppercase tracking-widest font-bold text-zinc-600 mb-1 mt-2">Sparepart</p>
                                @foreach($booking->spareparts as $sp)
                                    <div class="flex justify-between text-xs">
                                        <span class="text-zinc-500 dark:text-zinc-400 truncate max-w-[60%]">{{ $sp->name }} <span class="text-zinc-600">({{ $sp->pivot->quantity }}x)</span></span>
                                        <span class="text-zinc-600 dark:text-zinc-300 font-semibold font-mono">Rp {{ number_format($sp->pivot->subtotal, 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>

                    {{-- Card Footer --}}
                    <div class="flex items-center justify-between pt-3" style="border-top:1px solid rgba(255,255,255,0.05)">
                        <div>
                            <p class="text-[10px] text-zinc-600 uppercase tracking-wider">Total Tagihan</p>
                            <p class="text-lg font-extrabold text-orange-500 font-mono leading-none">
                                Rp {{ number_format($booking->grand_total, 0, ',', '.') }}
                            </p>
                        </div>
                        <button @click="openCheckout({{ json_encode($booking) }})"
                                class="flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-bold text-zinc-900 dark:text-white transition-all hover:scale-[1.03] shadow-md"
                                style="background:#FF5C1A;box-shadow:0 4px 12px rgba(255,92,26,0.3)">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z"/>
                            </svg>
                            Bayar Sekarang
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- ── RIGHT: Sidebar Info ────────────────────────────────────────── --}}
    <div class="space-y-4">

        {{-- Jam & Tanggal --}}
        <div style="background:linear-gradient(135deg,#0D1018 0%,#111520 100%);border:1px solid rgba(255,92,26,0.2)" class="rounded-2xl p-5">
            <div class="flex items-center gap-2 mb-2">
                <div class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></div>
                <span class="text-[10px] text-zinc-500 uppercase tracking-widest font-bold">Kasir AriMotor</span>
            </div>
            <p class="text-2xl font-extrabold text-zinc-900 dark:text-white" id="pos-clock">--:--:--</p>
            <p class="text-xs text-zinc-500 mt-0.5" id="pos-date">...</p>
            <script>
                (function() {
                    const days = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
                    const months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                    function tick() {
                        const now = new Date();
                        const c = document.getElementById('pos-clock');
                        const d = document.getElementById('pos-date');
                        if (c) c.textContent = now.toLocaleTimeString('id-ID', {hour:'2-digit',minute:'2-digit',second:'2-digit'});
                        if (d) d.textContent = days[now.getDay()] + ', ' + now.getDate() + ' ' + months[now.getMonth()] + ' ' + now.getFullYear();
                    }
                    tick();
                    setInterval(tick, 1000);
                })();
            </script>
        </div>

        {{-- Ringkasan Hari Ini --}}
        <div class="bg-white dark:bg-[#0D1018] border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-2xl p-5">
            <h4 class="text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-widest mb-4">Ringkasan Hari Ini</h4>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-xs text-zinc-500">Antrian Bayar</span>
                    <span class="text-sm font-extrabold text-yellow-400">{{ $todayStats['pending'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-zinc-500">Transaksi Lunas</span>
                    <span class="text-sm font-extrabold text-emerald-400">{{ $todayStats['transactions'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-zinc-500">Stok Kritis</span>
                    <span class="text-sm font-extrabold text-red-400">{{ $todayStats['low_stock'] }}</span>
                </div>
                <div style="border-top:1px solid rgba(255,255,255,0.05)" class="pt-3">
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-bold text-zinc-500 dark:text-zinc-400">Omzet Hari Ini</span>
                        <span class="text-sm font-extrabold text-orange-500 font-mono">Rp {{ number_format($todayStats['revenue'], 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tips Kasir --}}
        <div class="bg-white dark:bg-[#0D1018] border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-2xl p-5">
            <h4 class="text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-widest mb-3 flex items-center gap-2">
                <svg class="w-3.5 h-3.5 text-orange-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 0 0 1.5-.189m-1.5.189a6.01 6.01 0 0 1-1.5-.189m3.75 7.478a12.06 12.06 0 0 1-4.5 0m3.75 2.383a14.406 14.406 0 0 1-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 1 0-7.517 0c.85.493 1.509 1.333 1.509 2.316V18"/>
                </svg>
                Tips Kasir
            </h4>
            <div class="space-y-2.5 text-xs text-zinc-500">
                <div class="flex gap-2">
                    <span class="w-5 h-5 rounded-full bg-orange-500/10 text-orange-400 flex items-center justify-center font-bold text-[10px] shrink-0">1</span>
                    <p>Verifikasi plat nomor dengan kendaraan fisik sebelum proses bayar.</p>
                </div>
                <div class="flex gap-2">
                    <span class="w-5 h-5 rounded-full bg-orange-500/10 text-orange-400 flex items-center justify-center font-bold text-[10px] shrink-0">2</span>
                    <p>Walk-In: cari nama pelanggan dahulu agar poin masuk ke akun mereka.</p>
                </div>
                <div class="flex gap-2">
                    <span class="w-5 h-5 rounded-full bg-orange-500/10 text-orange-400 flex items-center justify-center font-bold text-[10px] shrink-0">3</span>
                    <p>Poin reward otomatis dikirim setelah transaksi berhasil.</p>
                </div>
                <div class="flex gap-2">
                    <span class="w-5 h-5 rounded-full bg-orange-500/10 text-orange-400 flex items-center justify-center font-bold text-[10px] shrink-0">4</span>
                    <p>Tekan <kbd class="px-1.5 py-0.5 rounded text-[9px] font-mono bg-zinc-50 dark:bg-[#111520] border-zinc-300 dark:border-[rgba(255,255,255,0.1)]">Esc</kbd> untuk menutup semua modal.</p>
                </div>
            </div>
        </div>
    </div>
</div>


{{-- ═══════════════════════════════════════════════════════════════════ --}}
{{-- MODAL 1: CHECKOUT PEMBAYARAN BOOKING                                --}}
{{-- ═══════════════════════════════════════════════════════════════════ --}}
<div x-show="paymentModalOpen"
     @keydown.escape.window="paymentModalOpen = false"
     class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6"
     style="display:none" x-cloak>
    {{-- Backdrop --}}
    <div @click="paymentModalOpen = false" x-show="paymentModalOpen"
         x-transition:enter="transition duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="absolute inset-0" style="background:rgba(0,0,0,0.75);backdrop-filter:blur(4px)"></div>

    {{-- Panel --}}
    <div x-show="paymentModalOpen"
         x-transition:enter="transition duration-300" x-transition:enter-start="opacity-0 scale-95 translate-y-4" x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
         class="relative w-full max-w-lg rounded-3xl overflow-hidden shadow-2xl bg-white dark:bg-[#0D1018] border-zinc-200 dark:border-[rgba(255,255,255,0.08)]">

        {{-- Orange accent bar --}}
        <div class="h-1 w-full" style="background:linear-gradient(90deg,#FF5C1A,#ff8c5a)"></div>

        {{-- Header --}}
        <div class="flex items-start justify-between px-6 pt-5 pb-4" style="border-bottom:1px solid rgba(255,255,255,0.06)">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-orange-500/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z"/>
                    </svg>
                </div>
                <div>
                    <h4 class="font-bold text-zinc-900 dark:text-white">Proses Pembayaran</h4>
                    <p class="text-xs text-zinc-500">Selesaikan transaksi & catat pembayaran</p>
                </div>
            </div>
            <button @click="paymentModalOpen = false" class="p-1.5 rounded-lg text-zinc-500 hover:text-zinc-900 dark:text-white transition-colors" style="hover:background:rgba(255,255,255,0.05)">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form :action="'/admin/pos/' + (selectedBooking ? selectedBooking.id : '') + '/checkout'" method="POST">
            @csrf
            <div class="px-6 py-5 space-y-5 max-h-[70vh] overflow-y-auto custom-scrollbar">

                {{-- Booking Summary Box --}}
                <div x-show="selectedBooking" class="rounded-xl p-4 space-y-2 bg-zinc-50 dark:bg-[#111520] border-zinc-200 dark:border-[rgba(255,255,255,0.06)]">
                    <div class="flex justify-between text-xs">
                        <span class="text-zinc-500">Kode Invoice</span>
                        <span class="font-mono font-bold text-zinc-900 dark:text-white" x-text="selectedBooking ? selectedBooking.booking_code : ''"></span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-zinc-500">Pelanggan</span>
                        <span class="font-bold text-zinc-900 dark:text-white" x-text="selectedBooking && selectedBooking.user ? selectedBooking.user.name : ''"></span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-zinc-500">Kendaraan</span>
                        <span class="font-bold text-zinc-900 dark:text-white" x-text="selectedBooking ? (selectedBooking.vehicle_brand + ' ' + selectedBooking.vehicle_type + ' — ' + selectedBooking.license_plate) : ''"></span>
                    </div>
                    <div class="flex justify-between items-center pt-2" style="border-top:1px solid rgba(255,255,255,0.06)">
                        <span class="text-sm font-bold text-zinc-600 dark:text-zinc-300">Total Tagihan</span>
                        <span class="text-xl font-extrabold text-orange-500 font-mono" x-text="selectedBooking ? 'Rp ' + Number(selectedBooking.grand_total).toLocaleString('id-ID') : ''"></span>
                    </div>
                    {{-- Points preview --}}
                    <div class="flex items-center justify-between pt-2" style="border-top:1px solid rgba(255,255,255,0.05)">
                        <span class="text-[10px] text-zinc-500">Poin reward pelanggan</span>
                        <span class="text-xs font-bold text-orange-400">+<span x-text="coPoints"></span> poin</span>
                    </div>
                </div>

                {{-- Checkout Voucher Reward --}}
                <div x-show="coVouchers.length > 0" class="rounded-xl p-4 space-y-2 bg-zinc-50 dark:bg-[#111520] border-zinc-200 dark:border-[rgba(255,255,255,0.06)]">
                    <h5 class="text-xs font-bold text-orange-400 uppercase tracking-widest flex items-center gap-2 mb-3">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" /></svg>
                        Klaim Reward
                    </h5>
                    
                    <div>
                        <select x-model="coSelectedVoucherId" @change="applyCoVoucher()" class="w-full px-3 py-2 rounded-lg text-sm font-bold text-zinc-900 dark:text-white mb-2 bg-white dark:bg-[#0D1018] border-zinc-200 dark:border-[rgba(255,255,255,0.08)]">
                            <option value="">-- Pilih Voucher --</option>
                            <template x-for="v in coVouchers" :key="v.id">
                                <option :value="v.id" x-text="v.reward_name + ' (' + v.claim_code + ')'"></option>
                            </template>
                        </select>
                        {{-- Show linked items badges --}}
                        <template x-if="coSelectedVoucherId !== ''">
                            <div x-data="{ get items() { return (coVouchers.find(v=>v.id==coSelectedVoucherId)||{}).linked_items || []; } }">
                                <template x-if="items.length === 1">
                                    <div class="space-y-1 mb-2">
                                        <div class="flex items-center justify-between px-3 py-1.5 rounded-lg" style="background:rgba(255,92,26,0.07);border:1px solid rgba(255,92,26,0.2)">
                                            <span class="text-xs text-orange-300 font-bold" x-text="'Item gratis: ' + items[0].name"></span>
                                            <span class="text-xs text-orange-400 font-mono" x-text="'Rp ' + items[0].price.toLocaleString('id-ID')"></span>
                                        </div>
                                    </div>
                                </template>
                                <template x-if="items.length > 1">
                                    <div class="mb-2">
                                        <select x-model="coSelectedLinkedItem" @change="applyCoSelectedLinkedItem()" class="w-full px-3 py-2 rounded-lg text-sm font-bold text-orange-300 focus:outline-none focus:ring-1 focus:ring-orange-500" style="background:rgba(255,92,26,0.07);border:1px solid rgba(255,92,26,0.2)">
                                            <option value="" class="text-black bg-white">-- Pilih Salah Satu Item Hadiah --</option>
                                            <template x-for="item in items" :key="item.type + ':' + item.id">
                                                <option :value="item.type + ':' + item.id" x-text="item.name + ' (Rp ' + item.price.toLocaleString('id-ID') + ')'" class="text-black bg-white"></option>
                                            </template>
                                        </select>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>

                    <div x-show="coSelectedVoucherId !== ''" class="flex items-center gap-2">
                        <div class="relative flex-1">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-zinc-500 dark:text-zinc-400 text-sm font-bold">Rp</span>
                            <input type="text" x-model="coDiscountAmountDisplay"
                                   placeholder="Nominal diskon"
                                   :readonly="((coVouchers.find(v=>v.id==coSelectedVoucherId)||{}).linked_items||[]).length > 0"
                                   @input="
                                       let raw = $event.target.value.replace(/\D/g, '');
                                       coDiscountAmount = parseInt(raw) || 0;
                                       coDiscountAmountDisplay = raw ? new Intl.NumberFormat('id-ID').format(raw) : '';
                                       if(coTotal < coPaidAmount) { coPaidAmount = coTotal; coPaidAmountDisplay = new Intl.NumberFormat('id-ID').format(coTotal); }
                                   "
                                   class="w-full pl-9 pr-3 py-2 rounded-lg text-sm font-bold text-orange-400 placeholder-zinc-600 focus:outline-none focus:ring-1 focus:ring-orange-500/50 bg-white dark:bg-[#0D1018] border-orange-200 dark:border-[rgba(255,92,26,0.3)]">
                        </div>
                        <input type="hidden" name="discount_amount" :value="coDiscountAmount">
                        <input type="hidden" name="reward_claim_id" :value="coSelectedVoucherId">
                    </div>
                </div>

                {{-- Payment Method --}}
                <div>
                    <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-2">Metode Pembayaran</label>
                    <div class="grid grid-cols-3 gap-2">
                        <label :class="coPayMethod === 'cash' ? 'border-orange-500 bg-orange-500/8 text-orange-400' : 'text-zinc-500'"
                               class="flex flex-col items-center gap-1.5 p-3 rounded-xl border cursor-pointer transition-all"
                               style="border-color:rgba(255,255,255,0.08)">
                            <input type="radio" name="payment_method" value="cash" x-model="coPayMethod" class="hidden">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5h16.5c.621 0 1.125.504 1.125 1.125v12.75c0 .621-.504 1.125-1.125 1.125H3.75A1.125 1.125 0 0 1 2.5 18.25V5.625C2.5 5.004 3.004 4.5 3.75 4.5Z"/>
                            </svg>
                            <span class="text-[10px] font-bold uppercase">Cash</span>
                        </label>
                        <label :class="coPayMethod === 'transfer' ? 'border-blue-500 bg-blue-500/8 text-blue-400' : 'text-zinc-500'"
                               class="flex flex-col items-center gap-1.5 p-3 rounded-xl border cursor-pointer transition-all"
                               style="border-color:rgba(255,255,255,0.08)">
                            <input type="radio" name="payment_method" value="transfer" x-model="coPayMethod" class="hidden">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5"/>
                            </svg>
                            <span class="text-[10px] font-bold uppercase">Transfer</span>
                        </label>
                        <label :class="coPayMethod === 'qris' ? 'border-purple-500 bg-purple-500/8 text-purple-400' : 'text-zinc-500'"
                               class="flex flex-col items-center gap-1.5 p-3 rounded-xl border cursor-pointer transition-all"
                               style="border-color:rgba(255,255,255,0.08)">
                            <input type="radio" name="payment_method" value="qris" x-model="coPayMethod" class="hidden">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z"/>
                            </svg>
                            <span class="text-[10px] font-bold uppercase">QRIS</span>
                        </label>
                    </div>
                </div>

                {{-- Cash fields --}}
                <div x-show="coPayMethod === 'cash'" x-transition class="space-y-3">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-zinc-500 dark:text-zinc-400 mb-1">Uang Diterima</label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-zinc-500 dark:text-zinc-400 text-sm font-bold">Rp</span>
                                <input type="text" 
                                       name="paid_amount" 
                                       x-model="coPaidAmountDisplay"
                                       @input="
                                           let raw = $event.target.value.replace(/\D/g, '');
                                           coPaidAmount = parseInt(raw) || 0;
                                           coPaidAmountDisplay = raw ? new Intl.NumberFormat('id-ID').format(raw) : '';
                                       "
                                       class="w-full pl-9 pr-3 py-2.5 rounded-xl text-sm font-bold text-zinc-900 dark:text-white bg-zinc-50 dark:bg-[#111520] border-zinc-200 dark:border-[rgba(255,255,255,0.08)]">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-zinc-500 dark:text-zinc-400 mb-1">Kembalian</label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-zinc-500 dark:text-zinc-400 text-sm font-bold">Rp</span>
                                <input type="text" readonly :value="coChange.toLocaleString('id-ID')"
                                       class="w-full pl-9 pr-3 py-2.5 rounded-xl text-sm font-bold text-orange-400 bg-zinc-50 dark:bg-[#111520] border-zinc-200 dark:border-[rgba(255,255,255,0.05)]">
                                <input type="hidden" name="change_amount" :value="coChange">
                            </div>
                        </div>
                    </div>
                    {{-- Quick Cash --}}
                    <div>
                        <p class="text-[10px] text-zinc-600 uppercase tracking-wider font-bold mb-1.5">Uang Pas / Cepat</p>
                        <div class="flex flex-wrap gap-1.5">
                            <template x-for="cash in quickCash(coTotal)" :key="cash">
                                <button type="button" @click="coPaidAmount = cash; coPaidAmountDisplay = new Intl.NumberFormat('id-ID').format(cash)"
                                        class="px-2.5 py-1 text-xs font-bold rounded-lg transition-all"
                                        :class="coPaidAmount === cash ? 'text-zinc-900 dark:text-white' : 'text-zinc-500 dark:text-zinc-400'"
                                        :style="coPaidAmount === cash ? 'background:#FF5C1A;border:1px solid #FF5C1A' : 'background:#111520;border:1px solid rgba(255,255,255,0.07)'"
                                        x-text="'Rp ' + cash.toLocaleString('id-ID')"></button>
                            </template>
                        </div>
                    </div>
                </div>

                {{-- Transfer info --}}
                <div x-show="coPayMethod === 'transfer'" x-transition class="rounded-xl p-4" style="background:rgba(59,130,246,0.05);border:1px solid rgba(59,130,246,0.2)">
                    <p class="text-xs text-blue-400 font-bold mb-1">Rekening Transfer AriMotor</p>
                    <p class="text-sm font-mono font-extrabold text-zinc-900 dark:text-white">1234567890 (BCA)</p>
                    <p class="text-xs text-zinc-500 mt-1">Nominal: <span class="font-bold text-zinc-900 dark:text-white" x-text="selectedBooking ? 'Rp ' + Number(selectedBooking.grand_total).toLocaleString('id-ID') : ''"></span></p>
                    <input type="hidden" name="paid_amount" :value="coTotal">
                    <input type="hidden" name="change_amount" value="0">
                </div>

                {{-- QRIS info --}}
                <div x-show="coPayMethod === 'qris'" x-transition class="rounded-xl p-4 text-center" style="background:rgba(168,85,247,0.05);border:1px solid rgba(168,85,247,0.2)">
                    <p class="text-xs text-purple-400 font-bold mb-3">Scan QRIS AriMotor</p>
                    <div class="inline-block p-3 rounded-xl" style="background:white">
                        <svg class="w-28 h-28" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="100" height="100" rx="4" fill="white"/>
                            <rect x="10" y="10" width="20" height="20" fill="#FF5C1A"/><rect x="14" y="14" width="12" height="12" fill="white"/><rect x="17" y="17" width="6" height="6" fill="#080A0F"/>
                            <rect x="70" y="10" width="20" height="20" fill="#FF5C1A"/><rect x="74" y="14" width="12" height="12" fill="white"/><rect x="77" y="17" width="6" height="6" fill="#080A0F"/>
                            <rect x="10" y="70" width="20" height="20" fill="#FF5C1A"/><rect x="14" y="74" width="12" height="12" fill="white"/><rect x="17" y="77" width="6" height="6" fill="#080A0F"/>
                            <rect x="42" y="42" width="16" height="16" rx="3" fill="#FF5C1A"/>
                            <text x="50" y="52" fill="white" font-size="7" font-weight="bold" text-anchor="middle" font-family="sans-serif">AM</text>
                            <rect x="40" y="10" width="4" height="4" fill="#080A0F"/><rect x="48" y="15" width="8" height="4" fill="#080A0F"/>
                            <rect x="10" y="40" width="8" height="4" fill="#080A0F"/><rect x="22" y="48" width="4" height="8" fill="#080A0F"/>
                            <rect x="70" y="40" width="4" height="8" fill="#080A0F"/><rect x="75" y="48" width="8" height="4" fill="#080A0F"/>
                        </svg>
                    </div>
                    <p class="text-xs text-zinc-500 mt-2">Total: <span class="font-bold text-zinc-900 dark:text-white" x-text="selectedBooking ? 'Rp ' + Number(selectedBooking.grand_total).toLocaleString('id-ID') : ''"></span></p>
                    <input type="hidden" name="paid_amount" :value="coTotal">
                    <input type="hidden" name="change_amount" value="0">
                </div>

                {{-- Admin Notes --}}
                <div>
                    <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-1.5">Catatan Kasir (Opsional)</label>
                    <textarea name="admin_notes" x-model="coAdminNotes" rows="2"
                              placeholder="Catatan tambahan untuk transaksi ini..."
                              class="w-full px-3 py-2.5 rounded-xl text-sm text-zinc-600 dark:text-zinc-300 resize-none placeholder-zinc-600 bg-zinc-50 dark:bg-[#111520] border-zinc-200 dark:border-[rgba(255,255,255,0.07)]"></textarea>
                </div>
            </div>

            {{-- Footer Buttons --}}
            <div class="flex gap-3 px-6 py-4" style="border-top:1px solid rgba(255,255,255,0.06);background:rgba(0,0,0,0.2)">
                <button type="button" @click="paymentModalOpen = false"
                        class="flex-1 py-2.5 rounded-xl text-sm font-bold text-zinc-500 dark:text-zinc-400 transition-all bg-zinc-50 dark:bg-[#111520] border-zinc-200 dark:border-[rgba(255,255,255,0.07)]">
                    Batal
                </button>
                <button type="submit"
                        :disabled="coPayMethod === 'cash' && coPaidAmount < coTotal"
                        class="flex-1 py-2.5 rounded-xl text-sm font-bold text-zinc-900 dark:text-white transition-all disabled:opacity-40 disabled:cursor-not-allowed shadow-lg"
                        style="background:#FF5C1A;box-shadow:0 4px 16px rgba(255,92,26,0.3)">
                    Selesaikan Pembayaran
                </button>
            </div>
        </form>
    </div>
</div>

<x-dashboard.confirm-modal />

@if(session('success_transaction'))
<div x-data="{ showModal: true }" x-show="showModal" class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-0" style="display: none;">
    <div class="fixed inset-0 bg-black/80 backdrop-blur-sm" @click="showModal = false"></div>
    <div class="relative transform overflow-hidden rounded-3xl bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.08)] p-6 sm:p-8 text-left shadow-2xl transition-all w-full max-w-sm m-auto text-center"
         x-show="showModal"
         x-transition.opacity.scale.90>
        
        <div class="w-16 h-16 rounded-full bg-emerald-500/10 flex items-center justify-center mx-auto mb-4 border border-emerald-500/20">
            <svg class="w-8 h-8 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"></path></svg>
        </div>
        
        <h3 class="text-xl font-black text-zinc-900 dark:text-white mb-1">Transaksi Berhasil!</h3>
        <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-6 font-mono font-bold">{{ session('success_transaction')['code'] }}</p>
        
        <div class="bg-white dark:bg-[#080A0F] rounded-2xl p-4 mb-6 text-left border border-zinc-200 dark:border-[rgba(255,255,255,0.04)] shadow-inner">
            <div class="flex justify-between mb-2">
                <span class="text-[11px] text-zinc-500 font-bold uppercase tracking-wider">Pelanggan</span>
                <span class="text-[11px] text-zinc-900 dark:text-white font-bold">{{ session('success_transaction')['customer_name'] }}</span>
            </div>
            <div class="flex justify-between mb-2">
                <span class="text-[11px] text-zinc-500 font-bold uppercase tracking-wider">Kendaraan</span>
                <span class="text-[11px] text-zinc-900 dark:text-white font-bold">{{ session('success_transaction')['license_plate'] }}</span>
            </div>
            <div class="flex justify-between mb-3">
                <span class="text-[11px] text-zinc-500 font-bold uppercase tracking-wider">Metode Bayar</span>
                <span class="text-[11px] text-zinc-900 dark:text-white font-bold">{{ session('success_transaction')['payment_method'] }}</span>
            </div>
            
            <div class="w-full h-px bg-zinc-200 dark:bg-[rgba(255,255,255,0.06)] my-3"></div>
            
            <div class="flex justify-between items-center mb-2">
                <span class="text-[11px] text-zinc-500 font-bold uppercase tracking-wider">Total Tagihan</span>
                <span class="text-sm text-zinc-900 dark:text-white font-black font-mono">Rp {{ number_format(session('success_transaction')['grand_total'], 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between mb-2">
                <span class="text-[11px] text-zinc-500 font-bold uppercase tracking-wider">Dibayar</span>
                <span class="text-xs text-zinc-600 dark:text-zinc-300 font-bold font-mono">Rp {{ number_format(session('success_transaction')['paid_amount'], 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-[11px] text-zinc-500 font-bold uppercase tracking-wider">Kembalian</span>
                <span class="text-xs text-orange-500 font-bold font-mono">Rp {{ number_format(session('success_transaction')['change_amount'], 0, ',', '.') }}</span>
            </div>
        </div>
        
        <div class="flex gap-3">
            <button type="button" @click="showModal = false" class="flex-1 py-3 rounded-xl text-xs font-bold text-zinc-600 dark:text-zinc-300 bg-zinc-100 dark:bg-[#2A2F3D] hover:bg-zinc-200 dark:bg-[#3A3F4D] transition-colors">
                Selesai
            </button>
            <button type="button" @click="window.open('/bookings/{{ session('success_transaction')['code'] }}/invoice?print=true', '_blank')" class="flex-1 py-3 rounded-xl text-xs font-bold text-zinc-900 dark:text-white transition-all shadow-lg flex items-center justify-center gap-2" style="background:#FF5C1A;box-shadow:0 4px 16px rgba(255,92,26,0.3)">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                Cetak Struk
            </button>
        </div>
    </div>
</div>
@endif

</div>
