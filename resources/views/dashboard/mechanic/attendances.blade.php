<div class="dash-card rounded-[2rem] p-2 shadow-sm">
    @forelse($attendances->sortByDesc('date') as $att)
        <div class="flex items-center justify-between p-4 border-b border-zinc-100 dark:border-[rgba(255,255,255,0.05)] last:border-0">
            <div>
                <p class="font-bold text-sm text-zinc-900 dark:text-[#F0F2F7]">{{ \Carbon\Carbon::parse($att->date)->translatedFormat('l, d F Y') }}</p>
                @if($att->notes)
                    <p class="text-xs text-zinc-500 dark:text-[#7A8099] mt-0.5">{{ $att->notes }}</p>
                @endif
            </div>
            <div>
                @if($att->status == 'present')
                    <span class="px-3 py-1 rounded-lg bg-emerald-500/10 text-emerald-400 text-xs font-bold border border-emerald-500/20">Hadir</span>
                @elseif($att->status == 'absent')
                    <span class="px-3 py-1 rounded-lg bg-red-500/10 text-red-400 text-xs font-bold border border-red-500/20">Alpa</span>
                @elseif($att->status == 'sick')
                    <span class="px-3 py-1 rounded-lg bg-orange-500/10 text-orange-400 text-xs font-bold border border-orange-500/20">Sakit</span>
                @elseif($att->status == 'leave')
                    <span class="px-3 py-1 rounded-lg bg-blue-500/10 text-blue-400 text-xs font-bold border border-blue-500/20">Izin</span>
                @endif
            </div>
        </div>
    @empty
        <div class="p-6 text-center text-sm font-semibold text-zinc-500 dark:text-[#7A8099]">
            Belum ada data kehadiran bulan ini.
        </div>
    @endforelse
</div>
