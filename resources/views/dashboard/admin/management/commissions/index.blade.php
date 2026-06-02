<div class="space-y-6 sm:space-y-8 animate-in fade-in duration-700">

    {{-- Top Controls --}}
    <div class="flex flex-col sm:flex-row justify-between gap-4">
        {{-- Search --}}
        <form action="{{ route('admin.management.commissions.index') }}" method="GET" class="relative w-full sm:max-w-md shrink-0">
            <svg class="absolute left-3.5 top-1/2 h-4.5 w-4.5 -translate-y-1/2 text-zinc-500 dark:text-zinc-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama karyawan..." class="w-full rounded-2xl border border-zinc-200 bg-white py-3 pl-10 pr-4 text-sm font-medium outline-none focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-800 dark:bg-zinc-900 dark:text-white dark:focus:border-orange-500" autocomplete="off">
        </form>
    </div>

    @if (session('success'))
        <div class="rounded-2xl bg-emerald-50 p-4 border border-emerald-100 dark:bg-emerald-500/10 dark:border-emerald-500/20">
            <p class="text-sm font-semibold text-emerald-600 dark:text-emerald-400">{{ session('success') }}</p>
        </div>
    @endif

    {{-- Table --}}
    <div class="dashboard-card overflow-hidden">
        {{-- Desktop Table --}}
        <div class="hidden xl:block overflow-x-auto">
            <table class="w-full text-left text-sm text-zinc-600 dark:text-zinc-400">
                <thead class="bg-zinc-50/80 text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-400 dark:bg-zinc-800/50">
                    <tr>
                        <th class="px-6 py-5">Nama Karyawan</th>
                        <th class="px-6 py-5">Role</th>
                        <th class="px-6 py-5 text-right w-1/3">Pengaturan Komisi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                    @forelse($users as $user)
                        <tr class="transition hover:bg-zinc-50/50 dark:hover:bg-white/[0.01]">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-orange-100 text-orange-600 dark:bg-orange-500/20 dark:text-orange-400">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    </div>
                                    <div>
                                        <p class="font-extrabold text-zinc-900 dark:text-white">{{ $user->name }}</p>
                                        <p class="mt-0.5 text-xs text-zinc-500">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @if($user->role === 'admin')
                                    <span class="inline-block rounded-full bg-blue-50 px-2.5 py-1 text-[10px] font-bold tracking-wider uppercase text-blue-600 dark:bg-blue-900/20 dark:text-blue-400">Admin</span>
                                @else
                                    <span class="inline-block rounded-full bg-zinc-100 px-2.5 py-1 text-[10px] font-bold tracking-wider uppercase text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400">Montir</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <form action="{{ route('admin.management.commissions.update', $user->id) }}" method="POST" class="flex flex-col sm:flex-row items-end sm:items-center justify-end gap-2">
                                    @csrf
                                    @method('PUT')
                                    <select name="commission_type" class="w-full sm:w-32 rounded-xl border border-zinc-200 bg-white px-3 py-2 text-xs font-semibold outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-orange-500 cursor-pointer">
                                        <option value="">Tidak ada</option>
                                        <option value="percentage" {{ $user->commission_type === 'percentage' ? 'selected' : '' }}>Persentase (%)</option>
                                        <option value="fixed" {{ $user->commission_type === 'fixed' ? 'selected' : '' }}>Nominal (Rp)</option>
                                    </select>
                                    
                                    <input type="number" step="0.01" min="0" name="commission_amount" value="{{ floatval($user->commission_amount) }}" class="w-full sm:w-28 rounded-xl border border-zinc-200 bg-white px-3 py-2 text-xs font-semibold outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-orange-500 text-right" placeholder="0">
                                    
                                    <button type="submit" class="shrink-0 rounded-xl bg-orange-600 px-4 py-2 text-xs font-bold text-white transition hover:bg-orange-700 focus:ring-2 focus:ring-orange-500/20 active:scale-95">
                                        Simpan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-12 text-center text-sm text-zinc-500">
                                Belum ada data karyawan (Admin/Montir).
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="block xl:hidden divide-y divide-zinc-200 dark:divide-zinc-800/60">
            @forelse($users as $user)
                <div class="p-4 sm:p-5 flex flex-col gap-4 hover:bg-zinc-50/50 dark:hover:bg-white/[0.02] transition-colors">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-orange-100 text-orange-600 dark:bg-orange-500/20 dark:text-orange-400">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                            <div>
                                <p class="font-extrabold text-zinc-900 dark:text-white">{{ $user->name }}</p>
                                <p class="mt-0.5 text-xs text-zinc-500">{{ $user->email }}</p>
                            </div>
                        </div>
                        <div>
                            @if($user->role === 'admin')
                                <span class="inline-block rounded-full bg-blue-50 px-2.5 py-1 text-[10px] font-bold tracking-wider uppercase text-blue-600 dark:bg-blue-900/20 dark:text-blue-400">Admin</span>
                            @else
                                <span class="inline-block rounded-full bg-zinc-100 px-2.5 py-1 text-[10px] font-bold tracking-wider uppercase text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400">Montir</span>
                            @endif
                        </div>
                    </div>

                    <div class="pt-3 border-t border-dashed border-zinc-200 dark:border-zinc-800/60">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-zinc-500 mb-2">Pengaturan Komisi</p>
                        <form action="{{ route('admin.management.commissions.update', $user->id) }}" method="POST" class="flex flex-col gap-2">
                            @csrf
                            @method('PUT')
                            <div class="flex flex-col sm:flex-row gap-2">
                                <select name="commission_type" class="w-full sm:flex-1 rounded-xl border border-zinc-200 bg-white px-3 py-2 text-xs font-semibold outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-orange-500 cursor-pointer">
                                    <option value="">Tidak ada</option>
                                    <option value="percentage" {{ $user->commission_type === 'percentage' ? 'selected' : '' }}>Persentase (%)</option>
                                    <option value="fixed" {{ $user->commission_type === 'fixed' ? 'selected' : '' }}>Nominal (Rp)</option>
                                </select>
                                <input type="number" step="0.01" min="0" name="commission_amount" value="{{ floatval($user->commission_amount) }}" class="w-full sm:flex-1 rounded-xl border border-zinc-200 bg-white px-3 py-2 text-xs font-semibold outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-orange-500 sm:text-right" placeholder="0">
                            </div>
                            <button type="submit" class="w-full rounded-xl bg-orange-600 px-4 py-2 text-xs font-bold text-white transition hover:bg-orange-700 focus:ring-2 focus:ring-orange-500/20 active:scale-95">
                                Simpan
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="py-12 text-center text-sm text-zinc-500">
                    Belum ada data karyawan (Admin/Montir).
                </div>
            @endforelse
        </div>
        @if($users->hasPages())
            <div class="border-t border-zinc-200 p-4 dark:border-zinc-800">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
