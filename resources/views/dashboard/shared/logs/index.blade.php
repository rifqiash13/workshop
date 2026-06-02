<div class="w-full max-w-full box-border overflow-x-hidden">

    <div class="flex items-center justify-between mb-5">
        <div class="text-sm font-bold text-zinc-500 dark:text-[#7A8099]">Total Aktivitas: {{ $logs->total() }}</div>
    </div>

    <div class="dashboard-card overflow-hidden">
        {{-- Desktop Table View --}}
        <div class="hidden xl:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-zinc-100 dark:border-white/5 bg-zinc-50/50 dark:bg-white/[0.02]">
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Waktu</th>
                        @if(auth()->user()->isSuperAdmin())
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Pengguna</th>
                        @endif
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Aksi</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Deskripsi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-white/5">
                    @forelse($logs as $log)
                        <tr class="hover:bg-zinc-50/50 dark:hover:bg-white/[0.01] transition-colors">
                            <td class="px-6 py-4">
                                <div class="text-sm font-bold text-zinc-900 dark:text-[#F0F2F7]">
                                    {{ $log->created_at->translatedFormat('d M Y') }}
                                </div>
                                <div class="text-xs text-zinc-500 dark:text-[#7A8099] mt-0.5">
                                    {{ $log->created_at->format('H:i') }}
                                </div>
                            </td>
                            @if(auth()->user()->isSuperAdmin())
                                <td class="px-6 py-4">
                                    @if($log->user)
                                        <div class="flex items-center gap-3">
                                            @if($log->user->avatar_url)
                                                <img src="{{ $log->user->avatar_url }}" alt="{{ $log->user->name }}" class="h-8 w-8 shrink-0 rounded-xl object-cover border border-zinc-100 dark:border-white/5 shadow-sm">
                                            @else
                                                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-zinc-100 text-[10px] font-bold text-zinc-700 dark:bg-zinc-800 dark:text-white">
                                                    {{ $log->user->initials() }}
                                                </div>
                                            @endif
                                            <div>
                                                <div class="text-sm font-bold text-zinc-900 dark:text-white">{{ $log->user->name }}</div>
                                                <div class="text-[10px] font-medium text-zinc-500 dark:text-zinc-450">{{ str_replace('_', ' ', $log->user->role) }}</div>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-sm text-zinc-500 italic">Sistem</span>
                                    @endif
                                </td>
                            @endif
                            <td class="px-6 py-4 text-sm font-bold text-zinc-900 dark:text-[#F0F2F7]">
                                {{ $log->action }}
                            </td>
                            <td class="px-6 py-4 text-sm text-zinc-600 dark:text-[#7A8099] font-medium max-w-sm truncate" title="{{ $log->description }}">
                                {{ $log->description ?: '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->isSuperAdmin() ? '4' : '3' }}" class="px-6 py-8 text-center text-zinc-500 dark:text-zinc-400 font-medium text-sm">
                                Belum ada riwayat aktivitas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile High Density Cards List --}}
        <div class="block xl:hidden divide-y divide-zinc-100 dark:divide-[rgba(255,255,255,0.05)]">
            @forelse($logs as $log)
                <div class="p-4 sm:p-5 flex flex-col gap-3 hover:bg-zinc-50/50 dark:hover:bg-white/[0.01] transition-colors">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <div class="font-bold text-[14px] text-zinc-900 dark:text-[#F0F2F7] truncate">{{ $log->action }}</div>
                            <div class="text-[12px] font-medium text-zinc-500 dark:text-[#7A8099] mt-1">
                                {{ $log->created_at->translatedFormat('d M Y, H:i') }}
                            </div>
                        </div>
                        @if(auth()->user()->isSuperAdmin() && $log->user)
                            <div class="shrink-0 flex items-center gap-2.5 bg-zinc-50 dark:bg-[#111520] px-3 py-1.5 rounded-lg border border-zinc-200 dark:border-[rgba(255,255,255,0.07)]">
                                @if($log->user->avatar_url)
                                    <img src="{{ $log->user->avatar_url }}" alt="{{ $log->user->name }}" class="h-6 w-6 rounded-full object-cover">
                                @else
                                    <div class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] text-[9px] font-bold text-white">
                                        {{ $log->user->initials() }}
                                    </div>
                                @endif
                                <div class="text-right">
                                    <div class="text-[11px] font-bold text-zinc-900 dark:text-[#F0F2F7] leading-tight">{{ $log->user->name }}</div>
                                    <div class="text-[9px] font-semibold text-zinc-500 dark:text-[#7A8099] uppercase leading-tight">{{ str_replace('_', ' ', $log->user->role) }}</div>
                                </div>
                            </div>
                        @elseif(auth()->user()->isSuperAdmin())
                            <div class="shrink-0 text-xs font-medium text-zinc-500 dark:text-[#7A8099] italic">
                                Sistem
                            </div>
                        @endif
                    </div>
                    
                    @if($log->description)
                        <div class="mt-1 text-[13px] text-zinc-600 dark:text-zinc-400 leading-relaxed bg-zinc-50/50 dark:bg-[#111520]/50 p-3 rounded-xl border border-zinc-100 dark:border-[rgba(255,255,255,0.02)]">
                            {{ $log->description }}
                        </div>
                    @endif
                </div>
            @empty
                <div class="p-8 text-center text-zinc-500 dark:text-zinc-400 font-medium text-sm">
                    Belum ada riwayat aktivitas.
                </div>
            @endforelse
        </div>
    </div>

    @if($logs->hasPages())
        <div class="mt-5">
            {{ $logs->links('pagination::tailwind') }}
        </div>
    @endif
</div>
