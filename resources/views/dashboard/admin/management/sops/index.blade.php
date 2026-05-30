<div x-data="{ 
    createOpen: false,
    editOpen: false,
    viewOpen: false,
    viewData: { title: '', content: '' },
    editData: { id: '', title: '', target_role: 'all', content: '', is_active: true }
}" class="w-full max-w-full box-border">

    <div class="flex items-center justify-between mb-5">
        <div class="text-sm font-bold text-zinc-550 dark:text-zinc-400">Total SOP: {{ $sops->total() }}</div>
        @if(in_array(auth()->user()->role, ['super_admin', 'owner']))
            <button @click="createOpen = true" class="flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-[#FF5C1A] text-sm font-bold text-zinc-900 dark:text-white hover:bg-[#FF7A3D] shadow-[0_4px_16px_rgba(255,92,26,0.3)] transition-all cursor-pointer border-none">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                <span>Tambah SOP</span>
            </button>
        @endif
    </div>

    @if(session('success'))
        <div class="mb-5 p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/25 text-[#4ade80] text-sm font-semibold flex items-center gap-3">
            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="rounded-3xl border border-zinc-200 bg-white shadow-sm dark:border-white/10 dark:bg-zinc-900 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-zinc-100 dark:border-white/5 bg-zinc-50/50 dark:bg-white/[0.02]">
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Judul SOP</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Target Role</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Status</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-white/5">
                    @forelse($sops as $sop)
                        <tr class="hover:bg-zinc-50/50 dark:hover:bg-white/[0.01] transition-colors">
                            <td class="px-6 py-4">
                                <div class="text-sm font-bold text-zinc-900 dark:text-white">{{ $sop->title }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center rounded-xl bg-zinc-50 dark:bg-white/5 border border-zinc-100 dark:border-white/5 text-zinc-700 dark:text-zinc-300 px-2.5 py-0.5 text-xs font-bold uppercase">
                                    {{ $sop->target_role === 'all' ? 'Semua Role' : ($sop->target_role === 'admin' ? 'Admin Saja' : 'Montir Saja') }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if($sop->is_active)
                                    <span class="inline-flex items-center rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-700 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-400">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-xl border border-zinc-200 bg-zinc-50 text-zinc-600 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider dark:border-white/10 dark:bg-white/5 dark:text-zinc-400">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button 
                                        type="button"
                                        @click="
                                            editData = {
                                                id: '{{ $sop->id }}',
                                                title: '{{ addslashes($sop->title) }}',
                                                target_role: '{{ $sop->target_role }}',
                                                content: `{{ addslashes($sop->content) }}`,
                                                is_active: {{ $sop->is_active ? 'true' : 'false' }}
                                            };
                                            editOpen = {{ in_array(auth()->user()->role, ['super_admin', 'owner']) ? 'true' : 'false' }};
                                            if(!{{ in_array(auth()->user()->role, ['super_admin', 'owner']) ? 'true' : 'false' }}) {
                                                viewOpen = true;
                                                viewData = { title: editData.title, content: editData.content };
                                            }
                                        "
                                        class="p-2 rounded-xl {{ in_array(auth()->user()->role, ['super_admin', 'owner']) ? 'bg-zinc-100 text-zinc-600 hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-400 dark:hover:bg-zinc-700' : 'bg-[#FF5C1A]/10 text-[#FF5C1A] hover:bg-[#FF5C1A]/20' }} transition-colors"
                                    >
                                        @if(in_array(auth()->user()->role, ['super_admin', 'owner']))
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                            </svg>
                                        @else
                                            <span class="text-xs font-bold px-2">Baca SOP</span>
                                        @endif
                                    </button>
                                    @if(in_array(auth()->user()->role, ['super_admin', 'owner']))
                                        <form action="{{ route('admin.management.sops.destroy', $sop->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus SOP ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 rounded-xl bg-red-50 text-red-600 hover:bg-red-100 dark:bg-red-500/10 dark:text-red-400 dark:hover:bg-red-500/20 transition-colors">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-zinc-450 dark:text-zinc-600">
                                Belum ada SOP yang ditambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($sops->hasPages())
            <div class="border-t border-zinc-200 p-4 dark:border-white/5">
                {{ $sops->links() }}
            </div>
        @endif
    </div>

    {{-- View Modal for Non-Super Admin --}}
    <div x-show="viewOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6" style="display: none;">
        <div x-show="viewOpen" class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="viewOpen = false"></div>
        <div x-show="viewOpen" class="relative z-10 w-full max-w-3xl rounded-3xl border border-zinc-200 bg-white p-6 sm:p-8 shadow-2xl dark:border-white/10 dark:bg-zinc-900 transition-all overflow-hidden flex flex-col max-h-[90vh]">
            <div class="flex items-center justify-between mb-6 shrink-0 border-b border-zinc-100 dark:border-white/5 pb-4">
                <h3 class="text-xl font-black text-zinc-900 dark:text-white leading-tight" x-text="viewData.title"></h3>
                <button @click="viewOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-zinc-100 dark:bg-zinc-800 text-zinc-500 hover:bg-zinc-200 dark:hover:bg-zinc-700 dark:text-zinc-400 cursor-pointer border-none shrink-0 ml-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>
            
            <div class="overflow-y-auto pr-2 flex-1 text-sm text-zinc-700 dark:text-zinc-300 leading-relaxed whitespace-pre-wrap font-medium" x-text="viewData.content"></div>

            <div class="pt-6 mt-6 border-t border-zinc-100 dark:border-white/5 shrink-0 text-center">
                <button type="button" @click="viewOpen = false" class="w-full sm:w-auto px-8 py-3 rounded-2xl bg-[#FF5C1A] text-zinc-900 dark:text-white hover:bg-[#FF7A3D] text-sm font-bold transition-all cursor-pointer border-none shadow-[0_4px_16px_rgba(255,92,26,0.3)]">
                    Tutup Dokumen
                </button>
            </div>
        </div>
    </div>

    {{-- Create Modal --}}
    <div x-show="createOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6" style="display: none;">
        <div x-show="createOpen" class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="createOpen = false"></div>
        <div x-show="createOpen" class="relative z-10 w-full max-w-2xl rounded-3xl border border-zinc-200 bg-white p-6 shadow-2xl dark:border-white/10 dark:bg-zinc-900 transition-all overflow-hidden flex flex-col max-h-[90vh]">
            <div class="flex items-center justify-between mb-5 shrink-0">
                <h3 class="text-lg font-bold text-zinc-900 dark:text-white leading-none">Tambah SOP Baru</h3>
                <button @click="createOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-zinc-100 dark:bg-zinc-800 text-zinc-500 hover:bg-zinc-200 dark:hover:bg-zinc-700 dark:text-zinc-400 cursor-pointer border-none">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>
            
            <form action="{{ route('admin.management.sops.store') }}" method="POST" class="flex flex-col flex-1 overflow-hidden">
                @csrf
                <div class="space-y-4 overflow-y-auto pr-1 flex-1">
                    <div>
                        <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-2">Judul SOP</label>
                        <input type="text" name="title" required class="w-full rounded-2xl border border-zinc-200 bg-transparent px-4 py-3 text-sm text-zinc-900 outline-none focus:border-[#FF5C1A] dark:border-white/10 dark:text-white" />
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-2">Target Role</label>
                        <select name="target_role" required class="w-full rounded-2xl border border-zinc-200 bg-transparent px-4 py-3 text-sm text-zinc-900 outline-none focus:border-[#FF5C1A] dark:border-white/10 dark:text-white dark:bg-zinc-900">
                            <option value="all">Semua Role</option>
                            <option value="admin">Hanya Admin</option>
                            <option value="mechanic">Hanya Montir</option>
                        </select>
                    </div>

                    <div class="flex-1 flex flex-col h-full min-h-[300px]">
                        <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-2">Konten SOP</label>
                        <textarea name="content" required class="w-full flex-1 rounded-2xl border border-zinc-200 bg-transparent px-4 py-3 text-sm text-zinc-900 outline-none focus:border-[#FF5C1A] dark:border-white/10 dark:text-white min-h-[200px]" placeholder="Tuliskan prosedur standar operasional di sini..."></textarea>
                    </div>

                    <label class="flex items-center gap-3 cursor-pointer py-2">
                        <input type="checkbox" name="is_active" value="1" checked class="h-5 w-5 rounded border-zinc-300 text-[#FF5C1A] focus:ring-[#FF5C1A] dark:border-zinc-700 dark:bg-zinc-900 dark:checked:bg-[#FF5C1A]" />
                        <span class="text-sm font-semibold text-zinc-900 dark:text-white">Aktifkan SOP ini</span>
                    </label>
                </div>

                <div class="flex items-center gap-3 pt-4 mt-4 border-t border-zinc-100 dark:border-white/5 shrink-0">
                    <button type="button" @click="createOpen = false" class="flex-1 px-5 py-3 rounded-2xl border border-zinc-200 text-zinc-700 hover:bg-zinc-50 dark:border-white/10 dark:text-zinc-300 dark:hover:bg-white dark:bg-zinc-800 text-sm font-bold transition-all cursor-pointer bg-transparent">Batal</button>
                    <button type="submit" class="flex-1 px-5 py-3 rounded-2xl bg-[#FF5C1A] text-zinc-900 dark:text-white hover:bg-[#FF7A3D] text-sm font-bold transition-all cursor-pointer border-none shadow-[0_4px_16px_rgba(255,92,26,0.3)]">Simpan SOP</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Modal --}}
    <div x-show="editOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6" style="display: none;">
        <div x-show="editOpen" class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="editOpen = false"></div>
        <div x-show="editOpen" class="relative z-10 w-full max-w-2xl rounded-3xl border border-zinc-200 bg-white p-6 shadow-2xl dark:border-white/10 dark:bg-zinc-900 transition-all overflow-hidden flex flex-col max-h-[90vh]">
            <div class="flex items-center justify-between mb-5 shrink-0">
                <h3 class="text-lg font-bold text-zinc-900 dark:text-white leading-none">Edit SOP</h3>
                <button @click="editOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-zinc-100 dark:bg-zinc-800 text-zinc-500 hover:bg-zinc-200 dark:hover:bg-zinc-700 dark:text-zinc-400 cursor-pointer border-none">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>
            
            <form :action="`{{ url('admin/management/sops') }}/${editData.id}`" method="POST" class="flex flex-col flex-1 overflow-hidden">
                @csrf
                @method('PUT')
                <div class="space-y-4 overflow-y-auto pr-1 flex-1">
                    <div>
                        <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-2">Judul SOP</label>
                        <input type="text" name="title" x-model="editData.title" required class="w-full rounded-2xl border border-zinc-200 bg-transparent px-4 py-3 text-sm text-zinc-900 outline-none focus:border-[#FF5C1A] dark:border-white/10 dark:text-white" />
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-2">Target Role</label>
                        <select name="target_role" x-model="editData.target_role" required class="w-full rounded-2xl border border-zinc-200 bg-transparent px-4 py-3 text-sm text-zinc-900 outline-none focus:border-[#FF5C1A] dark:border-white/10 dark:text-white dark:bg-zinc-900">
                            <option value="all">Semua Role</option>
                            <option value="admin">Hanya Admin</option>
                            <option value="mechanic">Hanya Montir</option>
                        </select>
                    </div>

                    <div class="flex-1 flex flex-col h-full min-h-[300px]">
                        <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-2">Konten SOP</label>
                        <textarea name="content" x-model="editData.content" required class="w-full flex-1 rounded-2xl border border-zinc-200 bg-transparent px-4 py-3 text-sm text-zinc-900 outline-none focus:border-[#FF5C1A] dark:border-white/10 dark:text-white min-h-[200px]"></textarea>
                    </div>

                    <label class="flex items-center gap-3 cursor-pointer py-2">
                        <input type="checkbox" name="is_active" value="1" x-model="editData.is_active" class="h-5 w-5 rounded border-zinc-300 text-[#FF5C1A] focus:ring-[#FF5C1A] dark:border-zinc-700 dark:bg-zinc-900 dark:checked:bg-[#FF5C1A]" />
                        <span class="text-sm font-semibold text-zinc-900 dark:text-white">Aktifkan SOP ini</span>
                    </label>
                </div>

                <div class="flex items-center gap-3 pt-4 mt-4 border-t border-zinc-100 dark:border-white/5 shrink-0">
                    <button type="button" @click="editOpen = false" class="flex-1 px-5 py-3 rounded-2xl border border-zinc-200 text-zinc-700 hover:bg-zinc-50 dark:border-white/10 dark:text-zinc-300 dark:hover:bg-white dark:bg-zinc-800 text-sm font-bold transition-all cursor-pointer bg-transparent">Batal</button>
                    <button type="submit" class="flex-1 px-5 py-3 rounded-2xl bg-[#FF5C1A] text-zinc-900 dark:text-white hover:bg-[#FF7A3D] text-sm font-bold transition-all cursor-pointer border-none shadow-[0_4px_16px_rgba(255,92,26,0.3)]">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
