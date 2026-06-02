import re

with open('resources/views/dashboard/admin/hrm/mechanics/index.blade.php', 'r') as f:
    content = f.read()

# 1. Update root div
content = content.replace(
    '<div class="space-y-6">',
    '<div class="space-y-6" x-data="{ createModal: false, editModal: false, editData: null }">'
)

# 2. Update Tambah Montir button
old_add_btn = '''<a href="{{ route('admin.hrm.mechanics.create') }}" class="inline-flex items-center justify-center gap-2 px-5 sm:px-6 py-2.5 sm:py-3 bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] hover:shadow-[0_4px_20px_rgba(255,92,26,0.4)] text-white rounded-xl text-xs font-bold transition-all active:scale-95 no-underline w-full sm:w-fit shadow-[0_4px_16px_rgba(255,92,26,0.3)]">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Tambah Montir
        </a>'''
new_add_btn = '''<button type="button" @click="createModal = true" class="inline-flex items-center justify-center gap-2 px-5 sm:px-6 py-2.5 sm:py-3 bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] hover:shadow-[0_4px_20px_rgba(255,92,26,0.4)] text-white rounded-xl text-xs font-bold transition-all active:scale-95 border-none cursor-pointer w-full sm:w-fit shadow-[0_4px_16px_rgba(255,92,26,0.3)]">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Tambah Montir
        </button>'''
content = content.replace(old_add_btn, new_add_btn)

# 3. Update Edit button
old_edit_btn = '''<a href="{{ route('admin.hrm.mechanics.edit', $mechanic->id) }}" class="flex-1 flex justify-center items-center py-2 text-center text-[11px] font-bold border border-zinc-200 dark:border-zinc-700 text-zinc-650 dark:text-zinc-300 hover:border-orange-500 hover:text-orange-655 rounded-xl transition-all no-underline">Edit</a>'''
new_edit_btn = '''<button type="button" @click="editData = {{ $mechanic->toJson() }}; editModal = true" class="flex-1 flex justify-center items-center py-2 text-center text-[11px] font-bold border border-zinc-200 dark:border-zinc-700 text-zinc-650 dark:text-zinc-300 hover:border-orange-500 hover:text-orange-655 rounded-xl transition-all cursor-pointer bg-transparent">Edit</button>'''
content = content.replace(old_edit_btn, new_edit_btn)

# 4. Append Modals
modals = r'''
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
            <form method="POST" :action="`{{ route('admin.hrm.mechanics.update', '') }}/${editData?.id}`" class="space-y-4">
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
                <div class="flex items-center gap-3 bg-zinc-50 dark:bg-zinc-800/50 p-4 rounded-xl w-full">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" :checked="editData?.is_active" id="edit_active" class="w-4 h-4 rounded text-[#FF5C1A]">
                    <label for="edit_active" class="text-sm font-medium text-zinc-700 dark:text-zinc-300">Montir Aktif</label>
                </div>
                <div class="grid grid-cols-2 gap-3 pt-4">
                    <button type="button" @click="editModal = false" class="w-full py-2.5 rounded-xl border border-zinc-200 dark:border-white/10 text-sm font-bold text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-white/5 transition cursor-pointer bg-transparent">Batal</button>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#FF5C1A] text-sm font-bold text-white hover:bg-orange-600 transition border-none cursor-pointer">Perbarui</button>
                </div>
            </form>
        </div>
    </div>
</div>
'''

content = content.replace('\n</div>\n', '\n' + modals)

with open('resources/views/dashboard/admin/hrm/mechanics/index.blade.php', 'w') as f:
    f.write(content)
