<div class="w-full max-w-full box-border">
    <div class="flex items-center justify-between mb-5">
        <h2 class="text-xl font-black text-zinc-900 dark:text-white uppercase tracking-tight">Absensi Montir Harian</h2>
        
        <form action="{{ route('admin.hrm.attendance.index') }}" method="GET" class="flex items-center gap-2">
            <input type="date" name="date" value="{{ $date->format('Y-m-d') }}" class="rounded-2xl border border-zinc-200 bg-white px-4 py-2.5 text-sm font-semibold text-zinc-900 outline-none focus:border-[#FF5C1A] dark:border-white/10 dark:bg-zinc-900 dark:text-white" onchange="this.form.submit()">
            <button type="submit" class="px-4 py-2.5 rounded-2xl bg-zinc-100 dark:bg-zinc-800 text-sm font-bold text-zinc-700 dark:text-zinc-300 hover:bg-zinc-200 dark:hover:bg-zinc-700 transition-all cursor-pointer border-none">
                Lihat
            </button>
        </form>
    </div>

    @if(session('success'))
        <div class="mb-5 p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/25 text-[#4ade80] text-sm font-semibold flex items-center gap-3">
            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-zinc-900">
        <div class="mb-6 flex items-center gap-3 text-sm font-medium text-zinc-600 dark:text-zinc-400">
            <svg class="h-5 w-5 text-zinc-500 dark:text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            Menampilkan data absensi untuk tanggal: <span class="font-bold text-zinc-900 dark:text-white">{{ $date->translatedFormat('l, d F Y') }}</span>
        </div>

        <form action="{{ route('admin.hrm.attendance.store') }}" method="POST">
            @csrf
            <input type="hidden" name="date" value="{{ $date->format('Y-m-d') }}">

            <div class="overflow-x-auto mb-6">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-zinc-100 dark:border-white/5 bg-zinc-50/50 dark:bg-white/[0.02]">
                            <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Montir</th>
                            <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400 w-48">Status Kehadiran</th>
                            <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Keterangan (Opsional)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-white/5">
                        @foreach($mechanics as $mechanic)
                            @php
                                $att = $attendances->get($mechanic->id);
                                $status = $att ? $att->status : 'present';
                                $notes = $att ? $att->notes : '';
                            @endphp
                            <tr class="hover:bg-zinc-50/50 dark:hover:bg-white/[0.01] transition-colors">
                                <td class="px-4 py-4">
                                    <div class="text-sm font-bold text-zinc-900 dark:text-white">{{ $mechanic->name }}</div>
                                    <div class="text-xs text-zinc-500 mt-0.5">{{ $mechanic->specialization ?? 'Umum' }}</div>
                                </td>
                                <td class="px-4 py-4">
                                    <select name="attendances[{{ $mechanic->id }}][status]" class="w-full rounded-xl border border-zinc-200 bg-white px-3 py-2 text-sm font-semibold text-zinc-900 outline-none focus:border-[#FF5C1A] dark:border-white/10 dark:bg-zinc-800 dark:text-white">
                                        <option value="present" {{ $status == 'present' ? 'selected' : '' }}>Hadir</option>
                                        <option value="absent" {{ $status == 'absent' ? 'selected' : '' }}>Alpa (Tanpa Kabar)</option>
                                        <option value="leave" {{ $status == 'leave' ? 'selected' : '' }}>Izin</option>
                                        <option value="sick" {{ $status == 'sick' ? 'selected' : '' }}>Sakit</option>
                                    </select>
                                </td>
                                <td class="px-4 py-4">
                                    <input type="text" name="attendances[{{ $mechanic->id }}][notes]" value="{{ $notes }}" placeholder="Tulis alasan jika tidak hadir..." class="w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm text-zinc-900 outline-none focus:border-[#FF5C1A] dark:border-white/10 dark:text-white">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-6 py-3 rounded-2xl bg-[#FF5C1A] text-sm font-bold text-zinc-900 dark:text-white hover:bg-[#FF7A3D] shadow-[0_4px_16px_rgba(255,92,26,0.3)] transition-all cursor-pointer border-none flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline>
                    </svg>
                    Simpan Kehadiran
                </button>
            </div>
        </form>
    </div>
</div>
