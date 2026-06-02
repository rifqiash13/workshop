<div class="space-y-6" x-data="{ createModal: false, editModal: false, editData: {} }">

    {{-- Header Actions --}}
    <div class="flex justify-end">
        <button type="button" @click="createModal = true" class="inline-flex items-center justify-center gap-2 px-5 sm:px-6 py-2.5 sm:py-3 bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] hover:shadow-[0_4px_20px_rgba(255,92,26,0.4)] text-white rounded-xl text-xs font-bold transition-all active:scale-95 border-none cursor-pointer w-full sm:w-fit shadow-[0_4px_16px_rgba(255,92,26,0.3)]">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Tambah Montir
        </button>
    </div>

    {{-- Grid Cards --}}
    @if($mechanics->isEmpty())
        <div class="rounded-[24px] border border-dashed border-zinc-300 dark:border-zinc-700 p-16 text-center">
            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-orange-50 text-[#FF5C1A] dark:bg-orange-950/40 dark:text-orange-400">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </div>
            <p class="font-extrabold text-sm text-zinc-700 dark:text-zinc-300">Belum ada montir</p>
            <p class="text-xs text-zinc-450 mt-1 max-w-xs mx-auto">Tambahkan data montir bengkel Anda untuk melayani order service secara profesional.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 sm:gap-5">
            @foreach($mechanics as $mechanic)
            <div class="dashboard-card p-4 sm:p-5 {{ !$mechanic->is_active ? 'opacity-65' : '' }} flex flex-col justify-between hover:shadow-md transition-shadow">
                <div>
                    <div class="flex items-start justify-between gap-2.5 sm:gap-3 mb-3.5">
                        <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                            <div class="h-10 w-10 sm:h-12 sm:w-12 shrink-0 rounded-2xl bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] text-white flex items-center justify-center font-black text-lg sm:text-xl shadow-lg shadow-[#FF5C1A]/20">
                                {{ substr($mechanic->name ?: $mechanic->email, 0, 1) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <h3 class="font-black text-sm sm:text-base text-zinc-900 dark:text-white truncate">
                                    {{ $mechanic->name ?: $mechanic->email }}
                                </h3>
                                <div class="text-[11px] sm:text-xs text-zinc-500 dark:text-zinc-400 truncate mt-0.5">{{ $mechanic->specialization ?? 'Montir Umum' }}</div>
                            </div>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[9px] sm:text-[10px] font-black uppercase tracking-wider shrink-0 {{ $mechanic->is_active ? 'bg-emerald-50 text-emerald-600 dark:bg-emerald-950 dark:text-emerald-450' : 'bg-zinc-150 text-zinc-500 dark:bg-zinc-800' }}">
                            {{ $mechanic->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                    <div class="space-y-2 text-xs sm:text-sm text-zinc-505/90 dark:text-zinc-400/90 pt-1">
                        @if($mechanic->phone)
                            <div class="flex items-center gap-2">
                                <svg class="h-3.5 w-3.5 text-zinc-500 dark:text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                <span class="font-medium">{{ $mechanic->phone }}</span>
                            </div>
                        @endif
                        <div class="flex items-center gap-2">
                            <svg class="h-3.5 w-3.5 text-zinc-500 dark:text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            <span class="font-medium">{{ $mechanic->bookings_count }} Booking Dikerjakan</span>
                        </div>
                    </div>
                </div>
                <div class="mt-4 pt-3.5 border-t border-dashed border-zinc-150 dark:border-zinc-800 flex items-center gap-2 w-full">
                    <button type="button" @click='editData = @json($mechanic); editModal = true' class="flex-1 flex justify-center items-center py-2 text-center text-[11px] font-bold border border-zinc-200 dark:border-zinc-700 text-zinc-650 dark:text-zinc-300 hover:border-orange-500 hover:text-orange-655 rounded-xl transition-all cursor-pointer bg-transparent">Edit</button>
                    <form method="POST" action="{{ route('admin.hrm.mechanics.toggle', $mechanic) }}" class="flex-1 flex">
                        @csrf
                        <button type="submit" x-data @click.prevent="$dispatch('open-confirm', { message: '{{ $mechanic->is_active ? 'Nonaktifkan' : 'Aktifkan' }} montir ini?', form: $el.closest('form') })" class="w-full py-2 text-[11px] font-bold border {{ $mechanic->is_active ? 'border-amber-200 text-amber-500 hover:bg-amber-50 dark:border-amber-900/30 dark:hover:bg-amber-950/20' : 'border-emerald-200 text-emerald-500 hover:bg-emerald-50 dark:border-emerald-900/30 dark:hover:bg-emerald-950/20' }} rounded-xl transition-all bg-transparent cursor-pointer">
                            {{ $mechanic->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.hrm.mechanics.destroy', $mechanic) }}" class="flex-1 flex">
                        @csrf @method('DELETE')
                        <button type="submit" x-data @click.prevent="$dispatch('open-confirm', { message: 'Hapus permanen data montir ini?', form: $el.closest('form') })" class="w-full py-2 text-[11px] font-bold border border-red-150 text-red-500 hover:bg-red-50 dark:border-red-900/30 dark:hover:bg-red-950/20 rounded-xl transition-all bg-transparent cursor-pointer">Hapus</button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    @endif

    {{-- Create Modal --}}
    <div x-show="createModal" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm" style="display:none">
        <div @click.outside="createModal = false" class="dashboard-card w-full max-w-lg p-6 max-h-[90vh] overflow-y-auto">
            <h3 class="font-black text-zinc-900 dark:text-white mb-4">Tambah Montir Baru</h3>
            <form method="POST" action="{{ route('admin.hrm.mechanics.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5 uppercase tracking-widest">Email Montir *</label>
                    <input type="email" name="email" required placeholder="email@gmail.com" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-4 focus:ring-[#FF5C1A]/10 focus:border-[#FF5C1A] dark:bg-zinc-800 dark:border-zinc-700 dark:text-white outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5 uppercase tracking-widest">Spesialisasi</label>
                    <input type="text" name="specialization" placeholder="Mesin, Kelistrikan, Injeksi, dll." class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-4 focus:ring-[#FF5C1A]/10 focus:border-[#FF5C1A] dark:bg-zinc-800 dark:border-zinc-700 dark:text-white outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5 uppercase tracking-widest">Gaji Harian (Rp)</label>
                    <input type="text" name="daily_wage" class="currency-input w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-4 focus:ring-[#FF5C1A]/10 focus:border-[#FF5C1A] dark:bg-zinc-800 dark:border-zinc-700 dark:text-white outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5 uppercase tracking-widest">Catatan</label>
                    <textarea name="notes" rows="3" placeholder="Catatan tambahan..." class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-4 focus:ring-[#FF5C1A]/10 focus:border-[#FF5C1A] dark:bg-zinc-800 dark:border-zinc-700 dark:text-white outline-none transition resize-none"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-3 pt-4">
                    <button type="button" @click="createModal = false" class="w-full py-2.5 rounded-xl border border-zinc-200 dark:border-white/10 text-sm font-bold text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-white/5 transition cursor-pointer bg-transparent">Batal</button>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#FF5C1A] text-sm font-bold text-white hover:bg-orange-600 transition border-none cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Modal --}}
    <div x-show="editModal" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm" style="display:none">
        <div @click.outside="editModal = false" class="dashboard-card w-full max-w-lg p-6 max-h-[90vh] overflow-y-auto">
            <h3 class="font-black text-zinc-900 dark:text-white mb-4">Edit Data Montir</h3>
            <form method="POST" :action="editData ? '{{ route('admin.hrm.mechanics.update', 'ID_PLACEHOLDER') }}'.replace('ID_PLACEHOLDER', editData.id) : '#'" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5 uppercase tracking-widest">Nama Montir *</label>
                    <input type="text" name="name" x-model="editData.name" required class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-4 focus:ring-[#FF5C1A]/10 focus:border-[#FF5C1A] dark:bg-zinc-800 dark:border-zinc-700 dark:text-white outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5 uppercase tracking-widest">No. Telp</label>
                    <input type="text" name="phone" x-model="editData.phone" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-4 focus:ring-[#FF5C1A]/10 focus:border-[#FF5C1A] dark:bg-zinc-800 dark:border-zinc-700 dark:text-white outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5 uppercase tracking-widest">Email (Untuk Akses Dashboard Montir)</label>
                    <input type="email" name="email" x-model="editData.email" required class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-4 focus:ring-[#FF5C1A]/10 focus:border-[#FF5C1A] dark:bg-zinc-800 dark:border-zinc-700 dark:text-white outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5 uppercase tracking-widest">Spesialisasi</label>
                    <input type="text" name="specialization" x-model="editData.specialization" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-4 focus:ring-[#FF5C1A]/10 focus:border-[#FF5C1A] dark:bg-zinc-800 dark:border-zinc-700 dark:text-white outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5 uppercase tracking-widest">Gaji Harian (Rp)</label>
                    <input type="text" name="daily_wage" x-model="editData.daily_wage" class="currency-input w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-4 focus:ring-[#FF5C1A]/10 focus:border-[#FF5C1A] dark:bg-zinc-800 dark:border-zinc-700 dark:text-white outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5 uppercase tracking-widest">Catatan</label>
                    <textarea name="notes" rows="3" x-model="editData.notes" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-4 focus:ring-[#FF5C1A]/10 focus:border-[#FF5C1A] dark:bg-zinc-800 dark:border-zinc-700 dark:text-white outline-none transition resize-none"></textarea>
                </div>
                <div class="flex items-center justify-between bg-zinc-50 dark:bg-zinc-800/50 p-4 rounded-xl w-full">
                    <label for="edit_active" class="text-sm font-medium text-zinc-700 dark:text-zinc-300 cursor-pointer select-none">Montir Aktif</label>
                    <input type="hidden" name="is_active" value="0">
                    <button type="button" 
                            id="edit_active"
                            class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
                            :class="editData?.is_active ? 'bg-[#FF5C1A]' : 'bg-zinc-200 dark:bg-zinc-700'"
                            @click="if(editData) editData.is_active = !editData.is_active">
                        <span class="sr-only">Toggle active status</span>
                        <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"
                              :class="editData?.is_active ? 'translate-x-5' : 'translate-x-0'"></span>
                    </button>
                    <!-- Hidden input to submit the value -->
                    <input type="checkbox" name="is_active" value="1" :checked="editData?.is_active" class="hidden">
                </div>
                <div class="grid grid-cols-2 gap-3 pt-4">
                    <button type="button" @click="editModal = false" class="w-full py-2.5 rounded-xl border border-zinc-200 dark:border-white/10 text-sm font-bold text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-white/5 transition cursor-pointer bg-transparent">Batal</button>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#FF5C1A] text-sm font-bold text-white hover:bg-orange-600 transition border-none cursor-pointer">Perbarui</button>
                </div>
            </form>
        </div>
    </div>
</div>
