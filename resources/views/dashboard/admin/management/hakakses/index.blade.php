<div x-data="{ 
    editOpen: false, 
    userId: null, 
    userName: '', 
    userRole: '',
    userPermissions: [], 
    actionUrl: '',
    openEdit(id, name, role, permissionsJson, url) {
        this.userId = id;
        this.userName = name;
        this.userRole = role;
        this.userPermissions = JSON.parse(permissionsJson) || [];
        this.actionUrl = url;
        this.editOpen = true;
    },
    hasPerm(key) {
        return this.userPermissions.includes(key);
    }
}" class="w-full max-w-full box-border">

    <div class="rounded-3xl border border-zinc-200 bg-white shadow-sm dark:border-white/10 dark:bg-zinc-900 overflow-hidden">
        {{-- Desktop Table View --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-zinc-100 dark:border-white/5 bg-zinc-50/50 dark:bg-white/[0.02]">
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Pengguna</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Email</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Hak Akses Fitur</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-white/5">
                    @forelse($managementUsers as $u)
                        <tr class="hover:bg-zinc-50/50 dark:hover:bg-white/[0.01] transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if($u->avatar_url)
                                        <img src="{{ $u->avatar_url }}" alt="{{ $u->name }}" referrerpolicy="no-referrer" class="h-10 w-10 shrink-0 rounded-2xl object-cover border border-zinc-100 dark:border-white/5 shadow-sm">
                                    @else
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-zinc-100 text-xs font-bold text-zinc-700 dark:bg-zinc-800 dark:text-white">
                                            {{ $u->initials() }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <div class="text-sm font-bold text-zinc-900 dark:text-white">{{ $u->name }}</div>
                                            @php
                                                $roleColorClass = 'border-zinc-200 bg-zinc-50 text-zinc-600 dark:border-white/10 dark:bg-white/5 dark:text-zinc-400';
                                                if ($u->role === 'admin') {
                                                    $roleColorClass = 'border-emerald-200 bg-emerald-50 text-emerald-700 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-400';
                                                } elseif ($u->role === 'management') {
                                                    $roleColorClass = 'border-blue-200 bg-blue-50 text-blue-700 dark:border-blue-500/20 dark:bg-blue-500/10 dark:text-blue-400';
                                                }
                                            @endphp
                                            <span class="inline-flex items-center rounded-lg border px-1.5 py-0.5 text-[8px] font-bold uppercase tracking-wider {{ $roleColorClass }}">
                                                {{ str_replace('_', ' ', $u->role) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-zinc-600 dark:text-zinc-400 font-medium">
                                {{ $u->email }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-1.5 max-w-[480px]">
                                    @if(empty($u->permissions))
                                        <span class="inline-flex items-center rounded-lg border border-blue-500/20 bg-blue-500/10 px-2.5 py-0.5 text-[10px] font-bold text-blue-400 uppercase tracking-wider">
                                            Akses Standar (Default)
                                        </span>
                                    @else
                                        @foreach($u->permissions as $p)
                                            <span class="inline-flex items-center rounded-lg border border-orange-500/20 bg-orange-500/10 px-2.5 py-0.5 text-[10px] font-bold text-orange-400 uppercase tracking-wider">
                                                {{ str_replace('_', ' ', $p) }}
                                            </span>
                                        @endforeach
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button @click="openEdit('{{ $u->id }}', '{{ addslashes($u->name) }}', '{{ $u->role }}', '{{ json_encode($u->permissions ?: []) }}', '{{ route('admin.permissions.update', $u->id) }}')" class="text-xs font-bold text-orange-600 hover:text-orange-700 dark:text-orange-400 dark:hover:text-orange-300">Atur Akses</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-sm text-zinc-550 dark:text-zinc-400">
                                Tidak ada akun dengan peran Manajemen saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile High Density Cards List --}}
        <div class="block md:hidden divide-y divide-zinc-150/80 dark:divide-zinc-800/60">
            @forelse($managementUsers as $u)
                <div class="p-4 flex flex-col gap-3 hover:bg-zinc-50/50 dark:hover:bg-zinc-50 dark:bg-zinc-850/10 transition-colors">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            @if($u->avatar_url)
                                <img src="{{ $u->avatar_url }}" alt="{{ $u->name }}" referrerpolicy="no-referrer" class="h-10 w-10 shrink-0 rounded-xl object-cover border border-zinc-100 dark:border-white/5 shadow-sm">
                            @else
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-zinc-100 text-xs font-black text-zinc-700 dark:bg-zinc-800 dark:text-white">
                                    {{ $u->initials() }}
                                </div>
                            @endif
                            <div class="min-w-0">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <div class="font-extrabold text-sm text-zinc-900 dark:text-white truncate">{{ $u->name }}</div>
                                    @php
                                        $roleColorClass = 'border-zinc-200 bg-zinc-50 text-zinc-600 dark:border-white/10 dark:bg-white/5 dark:text-zinc-400';
                                        if ($u->role === 'admin') {
                                            $roleColorClass = 'border-emerald-200 bg-emerald-50 text-emerald-700 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-400';
                                        } elseif ($u->role === 'management') {
                                            $roleColorClass = 'border-blue-200 bg-blue-50 text-blue-700 dark:border-blue-500/20 dark:bg-blue-500/10 dark:text-blue-400';
                                        }
                                    @endphp
                                    <span class="shrink-0 rounded border px-1.5 py-0.2 text-[8px] font-bold uppercase tracking-wider {{ $roleColorClass }}">
                                        {{ str_replace('_', ' ', $u->role) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <button @click="openEdit('{{ $u->id }}', '{{ addslashes($u->name) }}', '{{ $u->role }}', '{{ json_encode($u->permissions ?: []) }}', '{{ route('admin.permissions.update', $u->id) }}')" class="shrink-0 text-xs font-black text-orange-600 hover:text-orange-700 dark:text-orange-400 dark:hover:text-orange-300">
                            Atur Akses
                        </button>
                    </div>

                    <div class="text-[11px] font-semibold text-zinc-500 dark:text-zinc-400">
                        Email: {{ $u->email }}
                    </div>

                    <div class="flex flex-wrap gap-1 border-t border-dashed border-zinc-150/70 dark:border-zinc-800/80 pt-2.5 mt-0.5">
                        @if(empty($u->permissions))
                            <span class="inline-flex items-center rounded-lg border border-blue-500/20 bg-blue-500/10 px-2 py-0.5 text-[9px] font-bold text-blue-400 uppercase tracking-wider">
                                Akses Standar
                            </span>
                        @else
                            @foreach($u->permissions as $p)
                                <span class="inline-flex items-center rounded-lg border border-orange-500/20 bg-orange-500/10 px-2 py-0.5 text-[9px] font-bold text-orange-400 uppercase tracking-wider">
                                    {{ str_replace('_', ' ', $p) }}
                                </span>
                            @endforeach
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-zinc-550 dark:text-zinc-400">
                    Tidak ada akun dengan peran Manajemen saat ini.
                </div>
            @endforelse
        </div>
    </div>

    {{-- Edit Permissions Modal --}}
    <div 
        x-show="editOpen" 
        class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6" 
        style="display: none;"
    >
        {{-- Backdrop --}}
        <div 
            x-show="editOpen"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-black/60 backdrop-blur-sm"
            @click="editOpen = false"
        ></div>

        {{-- Modal Content --}}
        <div 
            x-show="editOpen"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="relative w-full max-w-2xl overflow-hidden rounded-[28px] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] bg-white dark:bg-[#0D1018] p-6 sm:p-8 shadow-[0_24px_50px_rgba(0,0,0,0.6)] z-10 max-h-[90vh] flex flex-col"
        >
            <div class="flex items-center justify-between mb-5 shrink-0">
                <h3 class="text-xl font-bold text-zinc-900 dark:text-[#F0F2F7]">Pengaturan Hak Akses</h3>
                <button @click="editOpen = false" class="text-zinc-500 dark:text-[#7A8099] hover:text-[#FF5C1A] transition-colors">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form :action="actionUrl" method="POST" class="flex-1 overflow-y-auto pr-2 custom-scrollbar space-y-6">
                @csrf
                @method('PUT')
                
                <div class="bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-2xl p-4 shrink-0 flex items-center justify-between">
                    <div>
                        <div class="text-[10px] font-bold text-zinc-500 dark:text-[#7A8099] uppercase tracking-wider mb-1">Pengguna</div>
                        <div class="text-base font-extrabold text-zinc-900 dark:text-[#F0F2F7]" x-text="userName"></div>
                    </div>
                    <span class="rounded-xl border border-blue-500/20 bg-blue-500/10 px-3 py-1 text-[10px] font-black uppercase tracking-widest text-blue-400" x-text="userRole.toUpperCase()">
                    </span>
                </div>

                {{-- Permissions Groups --}}
                <div class="space-y-6">
                    @foreach($availablePermissions as $group => $items)
                        <div>
                            <h4 class="text-xs font-bold text-[#FF5C1A] mb-3 uppercase tracking-widest">{{ $group }}</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @foreach($items as $key => $label)
                                    <label class="relative flex items-center gap-3 p-3.5 rounded-2xl bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.04)] hover:border-[#FF5C1A]/20 cursor-pointer transition group">
                                        <input type="checkbox" name="permissions[]" value="{{ $key }}" :checked="hasPerm('{{ $key }}')" class="rounded border-[rgba(255,255,255,0.15)] bg-white dark:bg-[#080A0F] text-[#FF5C1A] focus:ring-0 outline-none w-4 h-4 cursor-pointer transition">
                                        <span class="text-xs sm:text-sm font-bold text-zinc-900 dark:text-[#F0F2F7] group-hover:text-zinc-900 dark:text-white transition">{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6 flex flex-col-reverse sm:flex-row items-center justify-end gap-3 pt-5 border-t border-zinc-200 dark:border-[rgba(255,255,255,0.07)] shrink-0">
                    <button type="button" @click="editOpen = false" class="w-full sm:w-auto px-5 py-3 rounded-xl border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] bg-zinc-50 dark:bg-[#111520] text-sm font-bold text-zinc-500 dark:text-[#7A8099] hover:bg-[#151a28] transition">
                        Batal
                    </button>
                    <button type="submit" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-[#FF5C1A] text-sm font-bold text-zinc-900 dark:text-white hover:bg-[#FF7A3D] shadow-[0_4px_16px_rgba(255,92,26,0.3)] transition">
                        Simpan Hak Akses
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
