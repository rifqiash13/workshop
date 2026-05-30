<div x-data="{
    addModalOpen: false,
    editModalOpen: false,
    deleteModalOpen: false,
    selectedVehicle: null,
    
    openEdit(vehicle) {
        this.selectedVehicle = vehicle;
        this.editModalOpen = true;
    },
    
    openDelete(vehicle) {
        this.selectedVehicle = vehicle;
        this.deleteModalOpen = true;
    }
}">

    {{-- Header Actions --}}
    <div class="mb-6 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
        <div class="flex-1">
            <h2 class="text-xl font-bold text-zinc-900 dark:text-[#F0F2F7]">Daftar Kendaraan Anda</h2>
            <p class="text-sm text-zinc-500 dark:text-[#7A8099] mt-1">Tambahkan data motor Anda agar lebih mudah saat melakukan booking servis.</p>
        </div>
        <button @click="addModalOpen = true" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold text-zinc-900 dark:text-white transition-all shadow-lg hover:scale-[1.02]" style="background:var(--orange)">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
            Tambah Motor
        </button>
    </div>

    {{-- Vehicles List --}}
    @if($myVehicles->isEmpty())
        <div class="dash-card flex flex-col items-center justify-center py-16 px-4 text-center rounded-2xl">
            <div class="w-16 h-16 rounded-2xl bg-orange-500/10 flex items-center justify-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-orange-500"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
            </div>
            <h3 class="text-lg font-bold text-zinc-900 dark:text-white mb-2">Garasi Masih Kosong</h3>
            <p class="text-zinc-500 dark:text-[#7A8099] max-w-sm">Anda belum menambahkan motor. Klik tombol tambah di atas untuk mendaftarkan motor pertama Anda.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($myVehicles as $vehicle)
                <div class="dash-card rounded-2xl p-5 relative group overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-bl from-orange-500/10 to-transparent rounded-bl-3xl"></div>
                    
                    <div class="flex justify-between items-start mb-4 relative z-10">
                        <div>
                            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-zinc-100 dark:bg-white/5 border border-zinc-200 dark:border-white/10 text-xs font-semibold text-zinc-600 dark:text-zinc-300 mb-2 uppercase tracking-wide">
                                {{ $vehicle->license_plate }}
                            </div>
                            <h3 class="text-xl font-bold text-zinc-900 dark:text-white leading-tight">{{ $vehicle->brand }}</h3>
                            <p class="text-zinc-500 dark:text-[#7A8099] text-sm">{{ $vehicle->model }} {{ $vehicle->year ? '('.$vehicle->year.')' : '' }}</p>
                        </div>
                        <div class="flex items-center gap-1">
                            <button @click="openEdit({{ $vehicle->toJson() }})" class="p-2 rounded-lg text-zinc-500 dark:text-zinc-400 hover:text-zinc-900 dark:text-white hover:bg-white/10 transition-colors" title="Edit">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"/></svg>
                            </button>
                            <button @click="openDelete({{ $vehicle->toJson() }})" class="p-2 rounded-lg text-zinc-500 dark:text-zinc-400 hover:text-red-400 hover:bg-red-400/10 transition-colors" title="Hapus">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                            </button>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4 mt-6 pt-4 border-t border-zinc-100 dark:border-[rgba(255,255,255,0.05)] relative z-10">
                        <div>
                            <p class="text-[10px] text-zinc-500 dark:text-[#7A8099] uppercase font-bold tracking-wider mb-0.5">Warna</p>
                            <p class="text-sm text-zinc-200">{{ $vehicle->color ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] text-zinc-500 dark:text-[#7A8099] uppercase font-bold tracking-wider mb-0.5">No Mesin</p>
                            <p class="text-sm text-zinc-200">{{ $vehicle->engine_number ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif


    {{-- Modal Add Vehicle --}}
    <div x-show="addModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6" style="display: none;">
        <div x-show="addModalOpen" x-transition.opacity class="absolute inset-0 bg-black/80 backdrop-blur-sm" @click="addModalOpen = false"></div>
        <div x-show="addModalOpen" x-transition.scale.origin.bottom class="relative w-full max-w-md bg-zinc-50 dark:bg-[#111520] rounded-2xl shadow-2xl border border-zinc-300 dark:border-[rgba(255,255,255,0.1)] flex flex-col max-h-full overflow-hidden">
            <div class="px-6 py-4 border-b border-zinc-100 dark:border-[rgba(255,255,255,0.05)] flex justify-between items-center shrink-0">
                <h3 class="text-lg font-bold text-zinc-900 dark:text-white">Tambah Motor Baru</h3>
                <button @click="addModalOpen = false" class="text-zinc-500 dark:text-[#7A8099] hover:text-zinc-900 dark:text-white transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            
            <form action="{{ route('user.vehicles.store') }}" method="POST" class="overflow-y-auto p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-zinc-500 dark:text-[#7A8099] uppercase tracking-wide mb-1.5">Merek Motor <span class="text-red-500">*</span></label>
                    <select name="brand" required class="w-full h-11 px-3 bg-white dark:bg-[#080A0F] border border-zinc-300 dark:border-[rgba(255,255,255,0.1)] rounded-xl text-zinc-900 dark:text-white focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] outline-none">
                        <option value="Honda">Honda</option>
                        <option value="Yamaha">Yamaha</option>
                        <option value="Suzuki">Suzuki</option>
                        <option value="Kawasaki">Kawasaki</option>
                        <option value="Vespa">Vespa</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-zinc-500 dark:text-[#7A8099] uppercase tracking-wide mb-1.5">Model / Tipe Motor <span class="text-red-500">*</span></label>
                    <input type="text" name="model" required placeholder="Contoh: Vario 150 eSP" class="w-full h-11 px-3 bg-white dark:bg-[#080A0F] border border-zinc-300 dark:border-[rgba(255,255,255,0.1)] rounded-xl text-zinc-900 dark:text-white focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-zinc-500 dark:text-[#7A8099] uppercase tracking-wide mb-1.5">Plat Nomor <span class="text-red-500">*</span></label>
                    <input type="text" name="license_plate" required placeholder="Contoh: B 1234 ABC" class="w-full h-11 px-3 bg-white dark:bg-[#080A0F] border border-zinc-300 dark:border-[rgba(255,255,255,0.1)] rounded-xl text-zinc-900 dark:text-white focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] outline-none uppercase">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-zinc-500 dark:text-[#7A8099] uppercase tracking-wide mb-1.5">Tahun</label>
                        <input type="text" name="year" placeholder="2020" class="w-full h-11 px-3 bg-white dark:bg-[#080A0F] border border-zinc-300 dark:border-[rgba(255,255,255,0.1)] rounded-xl text-zinc-900 dark:text-white focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-zinc-500 dark:text-[#7A8099] uppercase tracking-wide mb-1.5">Warna</label>
                        <input type="text" name="color" placeholder="Hitam" class="w-full h-11 px-3 bg-white dark:bg-[#080A0F] border border-zinc-300 dark:border-[rgba(255,255,255,0.1)] rounded-xl text-zinc-900 dark:text-white focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-zinc-500 dark:text-[#7A8099] uppercase tracking-wide mb-1.5">No Mesin (Opsional)</label>
                    <input type="text" name="engine_number" placeholder="Bisa dilihat di STNK" class="w-full h-11 px-3 bg-white dark:bg-[#080A0F] border border-zinc-300 dark:border-[rgba(255,255,255,0.1)] rounded-xl text-zinc-900 dark:text-white focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] outline-none uppercase">
                </div>
                
                <div class="pt-4 border-t border-zinc-100 dark:border-[rgba(255,255,255,0.05)] mt-6">
                    <button type="submit" class="w-full py-3 rounded-xl text-sm font-bold text-zinc-900 dark:text-white shadow-lg" style="background:var(--orange)">
                        Simpan Motor
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit Vehicle --}}
    <div x-show="editModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6" style="display: none;">
        <div x-show="editModalOpen" x-transition.opacity class="absolute inset-0 bg-black/80 backdrop-blur-sm" @click="editModalOpen = false"></div>
        <div x-show="editModalOpen" x-transition.scale.origin.bottom class="relative w-full max-w-md bg-zinc-50 dark:bg-[#111520] rounded-2xl shadow-2xl border border-zinc-300 dark:border-[rgba(255,255,255,0.1)] flex flex-col max-h-full overflow-hidden">
            <div class="px-6 py-4 border-b border-zinc-100 dark:border-[rgba(255,255,255,0.05)] flex justify-between items-center shrink-0">
                <h3 class="text-lg font-bold text-zinc-900 dark:text-white">Edit Kendaraan</h3>
                <button @click="editModalOpen = false" class="text-zinc-500 dark:text-[#7A8099] hover:text-zinc-900 dark:text-white transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            
            <form :action="selectedVehicle ? '/vehicles/' + selectedVehicle.id : '#'" method="POST" class="overflow-y-auto p-6 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-zinc-500 dark:text-[#7A8099] uppercase tracking-wide mb-1.5">Merek Motor <span class="text-red-500">*</span></label>
                    <select name="brand" x-model="selectedVehicle.brand" required class="w-full h-11 px-3 bg-white dark:bg-[#080A0F] border border-zinc-300 dark:border-[rgba(255,255,255,0.1)] rounded-xl text-zinc-900 dark:text-white focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] outline-none">
                        <option value="Honda">Honda</option>
                        <option value="Yamaha">Yamaha</option>
                        <option value="Suzuki">Suzuki</option>
                        <option value="Kawasaki">Kawasaki</option>
                        <option value="Vespa">Vespa</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-zinc-500 dark:text-[#7A8099] uppercase tracking-wide mb-1.5">Model / Tipe Motor <span class="text-red-500">*</span></label>
                    <input type="text" name="model" x-model="selectedVehicle.model" required class="w-full h-11 px-3 bg-white dark:bg-[#080A0F] border border-zinc-300 dark:border-[rgba(255,255,255,0.1)] rounded-xl text-zinc-900 dark:text-white focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-zinc-500 dark:text-[#7A8099] uppercase tracking-wide mb-1.5">Plat Nomor <span class="text-red-500">*</span></label>
                    <input type="text" name="license_plate" x-model="selectedVehicle.license_plate" required class="w-full h-11 px-3 bg-white dark:bg-[#080A0F] border border-zinc-300 dark:border-[rgba(255,255,255,0.1)] rounded-xl text-zinc-900 dark:text-white focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] outline-none uppercase">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-zinc-500 dark:text-[#7A8099] uppercase tracking-wide mb-1.5">Tahun</label>
                        <input type="text" name="year" x-model="selectedVehicle.year" class="w-full h-11 px-3 bg-white dark:bg-[#080A0F] border border-zinc-300 dark:border-[rgba(255,255,255,0.1)] rounded-xl text-zinc-900 dark:text-white focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-zinc-500 dark:text-[#7A8099] uppercase tracking-wide mb-1.5">Warna</label>
                        <input type="text" name="color" x-model="selectedVehicle.color" class="w-full h-11 px-3 bg-white dark:bg-[#080A0F] border border-zinc-300 dark:border-[rgba(255,255,255,0.1)] rounded-xl text-zinc-900 dark:text-white focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-zinc-500 dark:text-[#7A8099] uppercase tracking-wide mb-1.5">No Mesin</label>
                    <input type="text" name="engine_number" x-model="selectedVehicle.engine_number" class="w-full h-11 px-3 bg-white dark:bg-[#080A0F] border border-zinc-300 dark:border-[rgba(255,255,255,0.1)] rounded-xl text-zinc-900 dark:text-white focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] outline-none uppercase">
                </div>
                
                <div class="pt-4 border-t border-zinc-100 dark:border-[rgba(255,255,255,0.05)] mt-6">
                    <button type="submit" class="w-full py-3 rounded-xl text-sm font-bold text-zinc-900 dark:text-white shadow-lg" style="background:var(--orange)">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Delete Vehicle --}}
    <div x-show="deleteModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6" style="display: none;">
        <div x-show="deleteModalOpen" x-transition.opacity class="absolute inset-0 bg-black/80 backdrop-blur-sm" @click="deleteModalOpen = false"></div>
        <div x-show="deleteModalOpen" x-transition.scale.origin.bottom class="relative w-full max-w-sm bg-zinc-50 dark:bg-[#111520] rounded-2xl shadow-2xl border border-zinc-300 dark:border-[rgba(255,255,255,0.1)] overflow-hidden">
            <div class="p-6 text-center">
                <div class="w-16 h-16 rounded-full bg-red-500/10 flex items-center justify-center mx-auto mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-red-500"><path d="M10 11v6"/><path d="M14 11v6"/><path d="M4 7h16"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12"/><path d="M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3"/></svg>
                </div>
                <h3 class="text-lg font-bold text-zinc-900 dark:text-white mb-2">Hapus Kendaraan</h3>
                <p class="text-sm text-zinc-500 dark:text-[#7A8099]">Apakah Anda yakin ingin menghapus <span class="font-bold text-zinc-900 dark:text-white" x-text="selectedVehicle ? selectedVehicle.license_plate : ''"></span> dari garasi Anda? Tindakan ini tidak dapat dibatalkan.</p>
                
                <form :action="selectedVehicle ? '/vehicles/' + selectedVehicle.id : '#'" method="POST" class="mt-6 flex gap-3">
                    @csrf
                    @method('DELETE')
                    <button type="button" @click="deleteModalOpen = false" class="flex-1 py-2.5 rounded-xl text-sm font-bold text-zinc-600 dark:text-zinc-300 bg-zinc-100 dark:bg-white/5 border border-zinc-200 dark:border-white/10 hover:bg-white/10 transition-colors">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 py-2.5 rounded-xl text-sm font-bold text-zinc-900 dark:text-white bg-red-500 hover:bg-red-600 transition-colors">
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
