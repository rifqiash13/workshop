<div x-data="{ 
    editOpen: false, 
    createOpen: {{ $errors->any() && old('_type') === 'create' ? 'true' : 'false' }},
    userId: null, 
    userName: '', 
    userRole: '', 
    actionUrl: '',
    openEdit(id, name, role, url) {
        this.userId = id;
        this.userName = name;
        this.userRole = role;
        this.actionUrl = url;
        this.editOpen = true;
    }
}" class="w-full max-w-full box-border">

    <div class="flex items-center justify-between mb-5">
        <div class="text-sm font-bold text-zinc-550 dark:text-zinc-400">Total Pengguna: {{ $users->count() }}</div>
        <button @click="createOpen = true" class="flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-[#FF5C1A] text-sm font-bold text-white hover:bg-[#FF7A3D] shadow-[0_4px_16px_rgba(255,92,26,0.3)] transition-all cursor-pointer border-none">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            <span>Tambah Staff/Pengguna</span>
        </button>
    </div>

    <div class="rounded-3xl border border-zinc-200 bg-white shadow-sm dark:border-white/10 dark:bg-zinc-900 overflow-hidden">
        {{-- Desktop Table View --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-zinc-100 dark:border-white/5 bg-zinc-50/50 dark:bg-white/[0.02]">
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Pengguna</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Email</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Role</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-white/5">
                    @foreach($users as $u)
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
                                        <div class="text-sm font-bold text-zinc-900 dark:text-white">{{ $u->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-zinc-650 dark:text-zinc-400 font-medium">
                                {{ $u->email }}
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $roleColorClass = 'border-zinc-200 bg-zinc-50 text-zinc-600 dark:border-white/10 dark:bg-white/5 dark:text-zinc-400';
                                    if ($u->role === 'super_admin') {
                                        $roleColorClass = 'border-orange-200 bg-orange-50 text-orange-700 dark:border-orange-500/20 dark:bg-orange-500/10 dark:text-orange-400';
                                    } elseif ($u->role === 'admin') {
                                        $roleColorClass = 'border-emerald-200 bg-emerald-50 text-emerald-700 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-400';
                                    } elseif ($u->role === 'management') {
                                        $roleColorClass = 'border-blue-200 bg-blue-50 text-blue-700 dark:border-blue-500/20 dark:bg-blue-500/10 dark:text-blue-400';
                                    }
                                @endphp
                                <span class="inline-flex items-center rounded-xl border px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider {{ $roleColorClass }}">
                                    {{ str_replace('_', ' ', $u->role) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if($u->id === auth()->id())
                                    <span class="text-xs font-bold text-zinc-400 dark:text-zinc-650 cursor-not-allowed" title="Anda tidak dapat mengubah akun Anda sendiri">-</span>
                                @elseif($u->role === 'super_admin')
                                    <span class="text-xs font-bold text-zinc-400 dark:text-zinc-650 cursor-not-allowed" title="Akun Super Admin tidak dapat dimodifikasi">-</span>
                                @else
                                    <div class="flex items-center justify-end gap-3">
                                        <button @click="openEdit('{{ $u->id }}', '{{ addslashes($u->name) }}', '{{ $u->role }}', '{{ route('admin.users.update_role', $u->id) }}')" class="text-xs font-bold text-orange-655 hover:text-orange-700 dark:text-orange-400 dark:hover:text-orange-300">Edit</button>
                                        
                                        <form action="{{ route('admin.users.suspend', $u->id) }}" method="POST" class="inline m-0">
                                            @csrf
                                            <button type="submit" class="text-xs font-bold {{ $u->is_suspended ? 'text-emerald-500 hover:text-emerald-400' : 'text-zinc-500 hover:text-zinc-400' }}" onclick="return confirm('{{ $u->is_suspended ? 'Aktifkan kembali pengguna ini?' : 'Tangguhkan (suspend) pengguna ini?' }}');">
                                                {{ $u->is_suspended ? 'Aktifkan' : 'Suspend' }}
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" class="inline m-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-bold text-red-500 hover:text-red-400" onclick="return confirm('Apakah Anda yakin ingin menghapus permanen pengguna ini?');">Hapus</button>
                                        </form>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Mobile High Density Cards List --}}
        <div class="block md:hidden divide-y divide-zinc-150/80 dark:divide-zinc-800/60">
            @foreach($users as $u)
                <div class="p-4 flex flex-col gap-3 hover:bg-zinc-50/50 dark:hover:bg-zinc-850/10 transition-colors">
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
                                <div class="font-extrabold text-sm text-zinc-900 dark:text-white truncate">{{ $u->name }}</div>
                            </div>
                        </div>
                        @php
                            $roleColorClass = 'border-zinc-200 bg-zinc-50 text-zinc-600 dark:border-white/10 dark:bg-white/5 dark:text-zinc-400';
                            if ($u->role === 'super_admin') {
                                $roleColorClass = 'border-orange-200 bg-orange-50 text-orange-700 dark:border-orange-500/20 dark:bg-orange-500/10 dark:text-orange-400';
                            } elseif ($u->role === 'admin') {
                                $roleColorClass = 'border-emerald-200 bg-emerald-50 text-emerald-700 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-400';
                            } elseif ($u->role === 'management') {
                                $roleColorClass = 'border-blue-200 bg-blue-50 text-blue-700 dark:border-blue-500/20 dark:bg-blue-500/10 dark:text-blue-400';
                            }
                        @endphp
                        <span class="shrink-0 rounded-lg border px-2 py-0.5 text-[9px] font-black uppercase tracking-wider {{ $roleColorClass }}">
                            {{ str_replace('_', ' ', $u->role) }}
                        </span>
                    </div>
                    
                    <div class="flex items-center justify-between border-t border-dashed border-zinc-150/70 dark:border-zinc-800/80 pt-2.5 mt-0.5 gap-4">
                        <div class="text-[11px] font-semibold text-zinc-500 dark:text-zinc-450 truncate">
                            {{ $u->email }}
                        </div>
                        @if($u->id === auth()->id())
                            <span class="shrink-0 text-xs font-black text-zinc-400 dark:text-zinc-650 cursor-not-allowed">-</span>
                        @elseif($u->role === 'super_admin')
                            <span class="shrink-0 text-xs font-black text-zinc-400 dark:text-zinc-650 cursor-not-allowed">-</span>
                        @else
                            <div class="flex items-center gap-3">
                                <button @click="openEdit('{{ $u->id }}', '{{ addslashes($u->name) }}', '{{ $u->role }}', '{{ route('admin.users.update_role', $u->id) }}')" class="shrink-0 text-xs font-black text-orange-655 hover:text-orange-700 dark:text-orange-400 dark:hover:text-orange-300">
                                    Edit
                                </button>
                                <form action="{{ route('admin.users.suspend', $u->id) }}" method="POST" class="inline m-0">
                                    @csrf
                                    <button type="submit" class="shrink-0 text-xs font-black {{ $u->is_suspended ? 'text-emerald-500 hover:text-emerald-400' : 'text-zinc-500 hover:text-zinc-400' }}" onclick="return confirm('{{ $u->is_suspended ? 'Aktifkan kembali pengguna ini?' : 'Tangguhkan pengguna ini?' }}');">
                                        {{ $u->is_suspended ? 'Aktifkan' : 'Suspend' }}
                                    </button>
                                </form>
                                <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" class="inline m-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="shrink-0 text-xs font-black text-red-500 hover:text-red-400" onclick="return confirm('Hapus permanen pengguna ini?');">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Edit Role Modal --}}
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
            class="relative w-full max-w-md overflow-hidden rounded-[24px] border border-[rgba(255,255,255,0.07)] bg-[#0D1018] p-6 shadow-[0_20px_40px_rgba(0,0,0,0.5)] z-10"
        >
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-bold text-[#F0F2F7]">Ubah Peran Pengguna</h3>
                <button @click="editOpen = false" class="text-[#7A8099] hover:text-[#FF5C1A] transition-colors">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form :action="actionUrl" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                
                <div>
                    <label class="block text-[11px] font-bold text-[#7A8099] mb-1.5 uppercase tracking-wider">Nama Pengguna</label>
                    <div class="px-4 py-3 bg-[#111520] border border-[rgba(255,255,255,0.07)] rounded-xl text-sm font-bold text-[#F0F2F7]" x-text="userName"></div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-[#7A8099] mb-1.5 uppercase tracking-wider">Pilih Peran (Role)</label>
                    <div class="relative w-full">
                        <select name="role" x-model="userRole" required class="w-full appearance-none px-4 py-3 bg-[#111520] border border-[rgba(255,255,255,0.07)] rounded-xl text-sm text-[#F0F2F7] focus:ring-4 focus:ring-[#FF5C1A]/10 focus:border-[#FF5C1A] outline-none transition cursor-pointer pr-10">
                            <option value="user" class="bg-[#111520] text-[#F0F2F7]">User Biasa (Pelanggan)</option>
                            <option value="management" class="bg-[#111520] text-[#F0F2F7]">Manajemen (Staff/Kasir/Mekanik)</option>
                            <option value="admin" class="bg-[#111520] text-[#F0F2F7]">Admin</option>
                            <option value="super_admin" class="bg-[#111520] text-[#F0F2F7]">Super Admin</option>
                        </select>
                        <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-[#7A8099]">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </span>
                    </div>
                </div>

                <div class="mt-6 flex flex-col-reverse sm:flex-row items-center justify-end gap-3 pt-4 border-t border-[rgba(255,255,255,0.07)]">
                    <button type="button" @click="editOpen = false" class="w-full sm:w-auto px-5 py-2.5 rounded-xl border border-[rgba(255,255,255,0.07)] bg-[#111520] text-sm font-bold text-[#7A8099] hover:bg-[#151a28] transition">
                        Batal
                    </button>
                    <button type="submit" class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-[#FF5C1A] text-sm font-bold text-white hover:bg-[#FF7A3D] shadow-md transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Create User Modal --}}
    <div 
        x-show="createOpen" 
        class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6" 
        style="display: none;"
    >
        {{-- Backdrop --}}
        <div 
            x-show="createOpen"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-black/60 backdrop-blur-sm"
            @click="createOpen = false"
        ></div>

        {{-- Modal Content --}}
        <div 
            x-show="createOpen"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="relative w-full max-w-xl overflow-hidden rounded-[24px] border border-[rgba(255,255,255,0.07)] bg-[#0D1018] p-6 shadow-[0_20px_40px_rgba(0,0,0,0.5)] z-10 max-h-[90vh] flex flex-col"
        >
            <div class="flex items-center justify-between mb-4 shrink-0">
                <h3 class="text-lg font-bold text-[#F0F2F7]">Tambah Pengguna / Staff</h3>
                <button @click="createOpen = false" class="text-[#7A8099] hover:text-[#FF5C1A] transition-colors border-none bg-transparent cursor-pointer outline-none">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form action="{{ route('admin.users.store') }}" method="POST" class="flex-1 overflow-y-auto pr-1 space-y-4 custom-scrollbar">
                @csrf
                <input type="hidden" name="_type" value="create">
                
                {{-- Name --}}
                <div>
                    <label class="block text-[11px] font-bold text-[#7A8099] mb-1.5 uppercase tracking-wider">Nama Lengkap *</label>
                    <input type="text" name="name" value="{{ old('_type') === 'create' ? old('name') : '' }}" required placeholder="Contoh: Budi Santoso" class="w-full px-4 py-3 bg-[#111520] border border-[rgba(255,255,255,0.07)] rounded-xl text-sm text-[#F0F2F7] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] outline-none transition">
                    @if($errors->any() && old('_type') === 'create')
                        @error('name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    @endif
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    {{-- Email --}}
                    <div>
                        <label class="block text-[11px] font-bold text-[#7A8099] mb-1.5 uppercase tracking-wider">Alamat Email *</label>
                        <input type="email" name="email" value="{{ old('_type') === 'create' ? old('email') : '' }}" required placeholder="staff@arimotor.com" class="w-full px-4 py-3 bg-[#111520] border border-[rgba(255,255,255,0.07)] rounded-xl text-sm text-[#F0F2F7] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] outline-none transition">
                        @if($errors->any() && old('_type') === 'create')
                            @error('email') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        @endif
                    </div>

                    {{-- Phone --}}
                    <div>
                        <label class="block text-[11px] font-bold text-[#7A8099] mb-1.5 uppercase tracking-wider">Nomor Telepon (Opsional)</label>
                        <input type="text" name="phone" value="{{ old('_type') === 'create' ? old('phone') : '' }}" placeholder="08123456789" class="w-full px-4 py-3 bg-[#111520] border border-[rgba(255,255,255,0.07)] rounded-xl text-sm text-[#F0F2F7] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] outline-none transition">
                        @if($errors->any() && old('_type') === 'create')
                            @error('phone') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        @endif
                    </div>
                </div>

                {{-- Role --}}
                <div>
                    <label class="block text-[11px] font-bold text-[#7A8099] mb-1.5 uppercase tracking-wider">Peran (Role) *</label>
                    <div class="relative w-full">
                        <select name="role" required class="w-full appearance-none px-4 py-3 bg-[#111520] border border-[rgba(255,255,255,0.07)] rounded-xl text-sm text-[#F0F2F7] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] outline-none transition cursor-pointer pr-10">
                            <option value="user" {{ (old('_type') === 'create' && old('role') === 'user') ? 'selected' : '' }} class="bg-[#111520] text-[#F0F2F7]">User Biasa (Pelanggan)</option>
                            <option value="management" {{ (old('_type') === 'create' && old('role') === 'management') ? 'selected' : '' }} class="bg-[#111520] text-[#F0F2F7]">Manajemen (Staff/Kasir/Mekanik)</option>
                            <option value="admin" {{ (!old('_type') || (old('_type') === 'create' && old('role') === 'admin')) ? 'selected' : '' }} class="bg-[#111520] text-[#F0F2F7]">Admin</option>
                            <option value="super_admin" {{ (old('_type') === 'create' && old('role') === 'super_admin') ? 'selected' : '' }} class="bg-[#111520] text-[#F0F2F7]">Super Admin</option>
                        </select>
                        <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-[#7A8099]">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </span>
                    </div>
                    @if($errors->any() && old('_type') === 'create')
                        @error('role') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    @endif
                </div>

                {{-- Address --}}
                <div>
                    <label class="block text-[11px] font-bold text-[#7A8099] mb-1.5 uppercase tracking-wider">Alamat (Opsional)</label>
                    <textarea name="address" rows="2" placeholder="Alamat lengkap staff..." class="w-full px-4 py-3 bg-[#111520] border border-[rgba(255,255,255,0.07)] rounded-xl text-sm text-[#F0F2F7] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] outline-none transition resize-none">{{ old('_type') === 'create' ? old('address') : '' }}</textarea>
                    @if($errors->any() && old('_type') === 'create')
                        @error('address') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    @endif
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    {{-- Password --}}
                    <div>
                        <label class="block text-[11px] font-bold text-[#7A8099] mb-1.5 uppercase tracking-wider">Kata Sandi *</label>
                        <input type="password" name="password" required placeholder="Minimal 8 karakter" class="w-full px-4 py-3 bg-[#111520] border border-[rgba(255,255,255,0.07)] rounded-xl text-sm text-[#F0F2F7] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] outline-none transition">
                        @if($errors->any() && old('_type') === 'create')
                            @error('password') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        @endif
                    </div>

                    {{-- Confirm Password --}}
                    <div>
                        <label class="block text-[11px] font-bold text-[#7A8099] mb-1.5 uppercase tracking-wider">Konfirmasi Kata Sandi *</label>
                        <input type="password" name="password_confirmation" required placeholder="Ulangi kata sandi" class="w-full px-4 py-3 bg-[#111520] border border-[rgba(255,255,255,0.07)] rounded-xl text-sm text-[#F0F2F7] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] outline-none transition">
                    </div>
                </div>

                <div class="mt-6 flex flex-col-reverse sm:flex-row items-center justify-end gap-3 pt-4 border-t border-[rgba(255,255,255,0.07)] shrink-0">
                    <button type="button" @click="createOpen = false" class="w-full sm:w-auto px-5 py-2.5 rounded-xl border border-[rgba(255,255,255,0.07)] bg-[#111520] text-sm font-bold text-[#7A8099] hover:bg-[#151a28] transition border-none cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-[#FF5C1A] text-sm font-bold text-white hover:bg-[#FF7A3D] shadow-md transition border-none cursor-pointer">
                        Tambah Pengguna
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
