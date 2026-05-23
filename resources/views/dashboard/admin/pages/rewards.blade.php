<div class="space-y-6" x-data="{ 
    activeTab: 'claims', 
    showAddForm: false, 
    editingRewardId: null,
    editingRewardName: '',
    editingRewardPoints: '',
    editingRewardDesc: '',
    editingRewardActive: true,
    
    openEdit(reward) {
        this.editingRewardId = reward.id;
        this.editingRewardName = reward.name;
        this.editingRewardPoints = reward.points_required;
        this.editingRewardDesc = reward.description || '';
        this.editingRewardActive = !!reward.is_active;
        this.showAddForm = false;
        // Scroll to form smoothly
        $nextTick(() => {
            document.getElementById('editFormContainer').scrollIntoView({ behavior: 'smooth' });
        });
    },
    
    closeEdit() {
        this.editingRewardId = null;
    }
}">
    {{-- High-end Custom Tab Navigation --}}
    <div class="flex border-b border-zinc-800 bg-[#0d1018] rounded-xl p-1 gap-2">
        <button type="button" 
                @click="activeTab = 'claims'"
                :class="activeTab === 'claims' ? 'bg-[#FF5C1A] text-white shadow-lg' : 'text-zinc-400 hover:text-white hover:bg-zinc-900/50'"
                class="flex-1 py-2.5 text-xs font-bold rounded-lg transition-all duration-300 flex items-center justify-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2z" />
            </svg>
            Daftar Klaim Voucher
        </button>
        <button type="button" 
                @click="activeTab = 'catalog'"
                :class="activeTab === 'catalog' ? 'bg-[#FF5C1A] text-white shadow-lg' : 'text-zinc-400 hover:text-white hover:bg-zinc-900/50'"
                class="flex-1 py-2.5 text-xs font-bold rounded-lg transition-all duration-300 flex items-center justify-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            Katalog & Syarat Poin Reward
        </button>
    </div>

    {{-- TAB 1: CLAIMS LIST --}}
    <div x-show="activeTab === 'claims'" x-transition:enter="transition ease-out duration-200" class="space-y-6">
        {{-- Search & Filter Controls --}}
        <div class="rounded-2xl border border-zinc-800 bg-[#0d1018] p-5">
            <form action="{{ route('admin.rewards') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                <div class="flex-1 relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-zinc-500">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}"
                           placeholder="Cari Kode Klaim atau Nama Pelanggan..."
                           class="block w-full pl-10 pr-4 py-2.5 rounded-xl border border-zinc-800 bg-zinc-950 text-white placeholder-zinc-500 text-sm focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] transition-colors">
                </div>
                
                <div class="w-full md:w-48">
                    <select name="status" 
                            onchange="this.form.submit()"
                            class="block w-full px-4 py-2.5 rounded-xl border border-zinc-800 bg-zinc-950 text-white text-sm focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] transition-colors">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending (Aktif)</option>
                        <option value="claimed" {{ request('status') === 'claimed' ? 'selected' : '' }}>Claimed (Selesai)</option>
                    </select>
                </div>

                <button type="submit" class="rounded-xl bg-gradient-to-r from-[#FF5C1A] to-[#FF7A3D] text-white px-5 py-2.5 text-sm font-bold transition-all hover:opacity-90 active:scale-95">
                    Cari
                </button>
                
                @if(request()->anyFilled(['search', 'status']))
                    <a href="{{ route('admin.rewards') }}" class="rounded-xl border border-zinc-800 hover:bg-zinc-900 text-zinc-400 px-4 py-2.5 text-sm font-bold flex items-center justify-center transition-all">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- Main List Container --}}
        <div class="rounded-2xl border border-zinc-800 bg-[#0d1018] overflow-hidden">
            <div class="border-b border-zinc-800/80 px-5 py-4">
                <h3 class="font-bold text-white text-sm">Daftar Klaim & Penukaran Voucher</h3>
                <p class="text-[11px] text-zinc-400 mt-1">Kelola dan verifikasi kode voucher penukaran service/oli gratis pelanggan.</p>
            </div>

            @if($claims->isEmpty())
                <div class="flex flex-col items-center justify-center p-12 text-center">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-zinc-900 border border-zinc-800 text-zinc-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <span class="text-xs text-zinc-400 mt-3 font-semibold">Tidak Ada Data Penukaran</span>
                    <span class="text-[10px] text-zinc-500 mt-1">Data penukaran poin pelanggan akan muncul di sini.</span>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-zinc-800 bg-zinc-900/40 text-[10px] font-bold text-zinc-400 uppercase tracking-wider">
                                <th class="px-5 py-3">Pelanggan</th>
                                <th class="px-5 py-3">Jenis Hadiah</th>
                                <th class="px-5 py-3">Poin Ditukar</th>
                                <th class="px-5 py-3">Kode Klaim</th>
                                <th class="px-5 py-3">Tanggal Pengajuan</th>
                                <th class="px-5 py-3 text-right">Aksi / Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-800/60 text-xs">
                            @foreach($claims as $item)
                                <tr class="hover:bg-zinc-900/20 transition-colors">
                                    <td class="px-5 py-4">
                                        <div class="font-bold text-white">{{ $item->user_name }}</div>
                                        <div class="text-[10px] text-zinc-500 mt-0.5">{{ $item->user_email }}</div>
                                    </td>
                                    <td class="px-5 py-4 font-bold text-zinc-300">
                                        {{ $item->reward_type }}
                                    </td>
                                    <td class="px-5 py-4 font-mono font-bold text-[#FF5C1A]">
                                        -{{ number_format($item->points_redeemed) }} Poin
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex items-center gap-1 rounded-lg bg-zinc-950 border border-zinc-800 px-3 py-1 text-xs font-bold text-white font-mono uppercase shadow-sm">
                                            {{ $item->claim_code }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-zinc-400 whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y, H:i') }}
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        @if($item->status === 'pending')
                                            <form action="{{ route('admin.rewards.claim', $item->id) }}" method="POST" class="inline-block" x-data @submit.prevent="$dispatch('open-confirm', { message: 'Apakah Anda yakin ingin menyelesaikan klaim voucher ini? Poin sudah dipotong dan layanan/oli gratis harus diberikan kepada pelanggan.', form: $el })">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-[#FF5C1A]/10 border border-[#FF5C1A]/20 hover:bg-[#FF5C1A]/20 px-3 py-1.5 text-[11px] font-bold text-[#FF5C1A] active:scale-95 transition-all">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                                    </svg>
                                                    Selesaikan Klaim
                                                </button>
                                            </form>
                                        @else
                                            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 px-2.5 py-0.5 text-[11px] font-bold text-emerald-400">
                                                Sudah Digunakan
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                @if($claims->hasPages())
                    <div class="border-t border-zinc-800/80 px-5 py-4 bg-zinc-900/10">
                        {{ $claims->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>

    {{-- TAB 2: CATALOG MANAGEMENT --}}
    <div x-show="activeTab === 'catalog'" x-transition:enter="transition ease-out duration-200" class="space-y-6" style="display: none;">
        <div class="flex justify-between items-center">
            <div>
                <h3 class="font-bold text-white text-base">Katalog Pilihan Reward</h3>
                <p class="text-xs text-zinc-400 mt-1">Daftarkan dan sesuaikan reward apa saja yang bisa ditukarkan pelanggan beserta jumlah poin minimumnya.</p>
            </div>
            <button type="button" 
                    @click="showAddForm = !showAddForm; editingRewardId = null;"
                    class="rounded-xl bg-[#FF5C1A] hover:bg-[#e04b0f] text-white px-4 py-2 text-xs font-bold transition-all active:scale-95 flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Tambah Reward
            </button>
        </div>

        {{-- ADD / EDIT FORM CONTAINER --}}
        <div id="editFormContainer">
            {{-- Add Form --}}
            <div x-show="showAddForm" x-collapse class="rounded-2xl border border-zinc-800 bg-[#0d1018] p-5 mb-6">
                <h4 class="text-sm font-bold text-white mb-4">Tambah Hadiah Baru</h4>
                <form action="{{ route('admin.rewards.catalog.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-zinc-400 mb-1.5">Nama Reward / Hadiah <span class="text-red-500">*</span></label>
                            <input type="text" name="name" required placeholder="Contoh: Oli Mesin Premium Gratis" class="block w-full px-4 py-2.5 rounded-xl border border-zinc-800 bg-zinc-950 text-white text-xs focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-zinc-400 mb-1.5">Jumlah Syarat Poin <span class="text-red-500">*</span></label>
                            <input type="number" name="points_required" required min="1" placeholder="Contoh: 1200" class="block w-full px-4 py-2.5 rounded-xl border border-zinc-800 bg-zinc-950 text-white text-xs focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] transition-colors">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-zinc-400 mb-1.5">Deskripsi Singkat</label>
                        <textarea name="description" rows="2" placeholder="Tuliskan syarat, ketentuan, atau kecocokan motor..." class="block w-full px-4 py-2.5 rounded-xl border border-zinc-800 bg-zinc-950 text-white text-xs focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] transition-colors resize-none"></textarea>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="is_active" id="add_active" checked value="1" class="rounded border-zinc-800 bg-zinc-950 text-[#FF5C1A] focus:ring-[#FF5C1A]">
                        <label for="add_active" class="text-xs font-semibold text-zinc-300 select-none">Aktifkan Langsung (Bisa langsung ditukar oleh pelanggan)</label>
                    </div>
                    <div class="flex gap-3 justify-end pt-2">
                        <button type="button" @click="showAddForm = false" class="rounded-xl border border-zinc-850 hover:bg-zinc-900 text-zinc-400 px-4 py-2 text-xs font-bold transition-all">Batal</button>
                        <button type="submit" class="rounded-xl bg-[#FF5C1A] hover:bg-[#e04b0f] text-white px-5 py-2 text-xs font-bold transition-all">Simpan Hadiah</button>
                    </div>
                </form>
            </div>

            {{-- Edit Form --}}
            <div x-show="editingRewardId !== null" x-collapse class="rounded-2xl border border-zinc-800 bg-[#0d1018] p-5 mb-6">
                <h4 class="text-sm font-bold text-white mb-4">Edit Detail Hadiah</h4>
                <form :action="'{{ url('admin/rewards/catalog') }}' + '/' + editingRewardId" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-zinc-400 mb-1.5">Nama Reward / Hadiah <span class="text-red-500">*</span></label>
                            <input type="text" name="name" required x-model="editingRewardName" class="block w-full px-4 py-2.5 rounded-xl border border-zinc-800 bg-zinc-950 text-white text-xs focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-zinc-400 mb-1.5">Jumlah Syarat Poin <span class="text-red-500">*</span></label>
                            <input type="number" name="points_required" required min="1" x-model="editingRewardPoints" class="block w-full px-4 py-2.5 rounded-xl border border-zinc-800 bg-zinc-950 text-white text-xs focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] transition-colors">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-zinc-400 mb-1.5">Deskripsi Singkat</label>
                        <textarea name="description" rows="2" x-model="editingRewardDesc" class="block w-full px-4 py-2.5 rounded-xl border border-zinc-800 bg-zinc-950 text-white text-xs focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] transition-colors resize-none"></textarea>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="is_active" id="edit_active" value="1" :checked="editingRewardActive" @change="editingRewardActive = $event.target.checked" class="rounded border-zinc-800 bg-zinc-950 text-[#FF5C1A] focus:ring-[#FF5C1A]">
                        <label for="edit_active" class="text-xs font-semibold text-zinc-300 select-none">Aktif (Tampilkan pilihan di menu pelanggan)</label>
                    </div>
                    <div class="flex gap-3 justify-end pt-2">
                        <button type="button" @click="closeEdit()" class="rounded-xl border border-zinc-850 hover:bg-zinc-900 text-zinc-400 px-4 py-2 text-xs font-bold transition-all">Batal</button>
                        <button type="submit" class="rounded-xl bg-[#FF5C1A] hover:bg-[#e04b0f] text-white px-5 py-2 text-xs font-bold transition-all">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Catalog List Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($catalogRewards as $reward)
                <div class="rounded-2xl border border-zinc-800 bg-[#0d1018] p-5 flex flex-col justify-between hover:border-[#FF5C1A]/20 transition-all duration-300">
                    <div>
                        <div class="flex justify-between items-start gap-4">
                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider
                                {{ $reward->is_active ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-zinc-800 text-zinc-450 border border-zinc-700/50' }}">
                                {{ $reward->is_active ? 'Aktif' : 'Non-Aktif' }}
                            </span>
                            <span class="font-extrabold text-[#FF5C1A] text-sm font-mono">{{ number_format($reward->points_required, 0, ',', '.') }} Poin</span>
                        </div>
                        <h4 class="text-base font-bold text-white mt-3">{{ $reward->name }}</h4>
                        <p class="text-xs text-zinc-400 mt-2 leading-relaxed">
                            {{ $reward->description ?: 'Tidak ada deskripsi.' }}
                        </p>
                    </div>
                    
                    <div class="flex gap-2.5 mt-5 pt-4 border-t border-zinc-800/80">
                        <button type="button" 
                                @click="openEdit({{ json_encode($reward) }})"
                                class="flex-1 flex items-center justify-center gap-1.5 rounded-lg border border-zinc-800 bg-zinc-950 text-zinc-300 hover:text-white hover:bg-zinc-900 py-2 text-xs font-bold transition-all">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                            Edit
                        </button>
                        
                        <form action="{{ route('admin.rewards.catalog.destroy', $reward->id) }}" method="POST" class="flex-1" x-data @submit.prevent="$dispatch('open-confirm', { message: 'Apakah Anda yakin ingin menghapus reward ini dari katalog? Tindakan ini tidak dapat dibatalkan.', form: $el })">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full flex items-center justify-center gap-1.5 rounded-lg border border-red-500/20 bg-red-500/5 hover:bg-red-500/10 text-red-400 py-2 text-xs font-bold transition-all">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 rounded-2xl border border-zinc-800 bg-[#0d1018] text-zinc-500 text-sm">
                    Katalog reward masih kosong. Silakan klik tombol "Tambah Reward" di atas untuk menambahkan item reward pertama Anda.
                </div>
            @endforelse
        </div>
    </div>
</div>
