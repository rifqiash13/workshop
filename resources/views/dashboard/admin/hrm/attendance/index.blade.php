<div class="space-y-6 sm:space-y-8 animate-in fade-in duration-700">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg sm:text-xl md:text-2xl font-black text-zinc-900 dark:text-white tracking-tight">Absensi Montir Harian</h2>
            <p class="text-xs sm:text-sm text-zinc-500 mt-1">Kelola kehadiran dan status montir untuk penugasan operasional bengkel.</p>
        </div>
        
        <form action="{{ route('admin.hrm.attendance.index') }}" method="GET" class="flex items-center gap-2 w-full sm:w-auto">
            <input type="date" name="date" value="{{ $date->format('Y-m-d') }}" class="w-full sm:w-auto rounded-xl border border-zinc-200 bg-white px-4 py-2.5 text-sm font-semibold text-zinc-900 outline-none focus:border-[#FF5C1A] focus:ring-2 focus:ring-[#FF5C1A]/20 dark:border-[rgba(255,255,255,0.07)] dark:bg-zinc-900 dark:text-white transition-all shadow-sm" onchange="this.form.submit()">
            <button type="submit" class="shrink-0 px-4 py-2.5 rounded-xl bg-zinc-100 dark:bg-zinc-800 text-sm font-bold text-zinc-700 dark:text-zinc-300 hover:bg-zinc-200 dark:hover:bg-zinc-700 transition-all cursor-pointer border-none flex items-center justify-center shadow-sm" title="Refresh Data">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
            </button>
        </form>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/25 text-[#4ade80] text-sm font-bold flex items-center gap-3 animate-in slide-in-from-top-2">
            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#4ade80]/20">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
            </div>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="rounded-[28px] border border-zinc-200 bg-white p-5 sm:p-6 shadow-[0_4px_24px_rgba(0,0,0,0.02)] dark:border-[rgba(255,255,255,0.07)] dark:bg-[#0D1018]">
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-zinc-100 dark:border-[rgba(255,255,255,0.05)]">
            <div class="flex items-center gap-3.5 text-sm font-bold text-zinc-700 dark:text-zinc-300">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[#FF5C1A]/10 text-[#FF5C1A]">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <div class="text-[11px] font-extrabold uppercase tracking-widest text-zinc-500 mb-0.5">Tanggal Absensi</div>
                    <div class="text-zinc-900 dark:text-white text-[14px]">{{ $date->translatedFormat('l, d F Y') }}</div>
                </div>
            </div>
            <div class="text-[12px] font-bold text-zinc-500 bg-zinc-50 dark:bg-[#111520] px-3.5 py-1.5 rounded-full border border-zinc-200 dark:border-[rgba(255,255,255,0.07)]">
                Total: <span class="text-[#FF5C1A]">{{ $mechanics->count() }} Montir</span>
            </div>
        </div>

        <form action="{{ route('admin.hrm.attendance.store') }}" method="POST">
            @csrf
            <input type="hidden" name="date" value="{{ $date->format('Y-m-d') }}">

            <div class="space-y-4 mb-6">
                <!-- Header Row (Hidden on mobile) -->
                <div class="hidden md:grid md:grid-cols-12 gap-4 px-5 py-3.5 text-[11px] font-extrabold uppercase tracking-wider text-zinc-500 dark:text-[#7A8099] border-b border-zinc-100 dark:border-[rgba(255,255,255,0.05)] bg-zinc-50/50 dark:bg-white/[0.02] rounded-2xl">
                    <div class="md:col-span-4">Profil Montir</div>
                    <div class="md:col-span-3">Status Kehadiran</div>
                    <div class="md:col-span-5">Keterangan Tambahan</div>
                </div>

                <!-- Items -->
                @foreach($mechanics as $mechanic)
                    @php
                        $att = $attendances->get($mechanic->id);
                        $status = $att ? $att->status : 'present';
                        $notes = $att ? $att->notes : '';
                    @endphp
                    <div class="flex flex-col md:grid md:grid-cols-12 gap-4 md:gap-5 p-4 sm:p-5 md:items-center rounded-2xl border border-zinc-100 dark:border-[rgba(255,255,255,0.05)] bg-zinc-50/30 dark:bg-white/[0.01] hover:bg-white dark:hover:bg-[#111520] transition-all shadow-sm hover:shadow-md">
                        <!-- Montir Info -->
                        <div class="md:col-span-4 flex items-center gap-3.5">
                            <div class="h-12 w-12 shrink-0 rounded-2xl bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] text-white flex items-center justify-center font-black text-xl shadow-[0_4px_12px_rgba(255,92,26,0.2)]">
                                {{ substr($mechanic->name, 0, 1) }}
                            </div>
                            <div>
                                <div class="text-[14px] font-black text-zinc-900 dark:text-[#F0F2F7] leading-tight">{{ $mechanic->name }}</div>
                                <div class="text-[12px] font-medium text-zinc-500 mt-1">{{ $mechanic->specialization ?? 'Mekanik Umum' }}</div>
                            </div>
                        </div>

                        <!-- Status Dropdown -->
                        <div class="md:col-span-3">
                            <label class="md:hidden block text-[10px] font-extrabold uppercase tracking-wider text-zinc-500 mb-2">Status Kehadiran</label>
                            <div class="relative">
                                <select name="attendances[{{ $mechanic->id }}][status]" class="w-full rounded-xl border border-zinc-200 bg-white px-4 py-3 text-[13px] font-bold text-zinc-900 appearance-none outline-none focus:border-[#FF5C1A] focus:ring-2 focus:ring-[#FF5C1A]/20 dark:border-[rgba(255,255,255,0.07)] dark:bg-[#0D1018] dark:text-white transition-all cursor-pointer">
                                    <option value="present" {{ $status == 'present' ? 'selected' : '' }}>Hadir</option>
                                    <option value="absent" {{ $status == 'absent' ? 'selected' : '' }}>Alpa (Tanpa Kabar)</option>
                                    <option value="leave" {{ $status == 'leave' ? 'selected' : '' }}>Izin</option>
                                    <option value="sick" {{ $status == 'sick' ? 'selected' : '' }}>Sakit</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-zinc-500">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="md:col-span-5">
                            <label class="md:hidden block text-[10px] font-extrabold uppercase tracking-wider text-zinc-500 mb-2">Keterangan Tambahan</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-zinc-400">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </div>
                                <input type="text" name="attendances[{{ $mechanic->id }}][notes]" value="{{ $notes }}" placeholder="Tulis alasan jika tidak hadir..." class="w-full rounded-xl border border-zinc-200 bg-white pl-10 pr-4 py-3 text-[13px] font-medium text-zinc-900 outline-none focus:border-[#FF5C1A] focus:ring-2 focus:ring-[#FF5C1A]/20 dark:border-[rgba(255,255,255,0.07)] dark:bg-[#0D1018] dark:text-white dark:placeholder-zinc-600 transition-all">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="flex justify-end mt-2 sm:mt-6 pt-5 border-t border-zinc-100 dark:border-[rgba(255,255,255,0.05)]">
                <button type="submit" class="w-full sm:w-auto px-8 py-3.5 rounded-xl bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] text-[14px] font-bold text-white hover:shadow-[0_4px_24px_rgba(255,92,26,0.4)] transition-all cursor-pointer border-none flex items-center justify-center gap-2.5 active:scale-95">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                    </svg>
                    Simpan Kehadiran
                </button>
            </div>
        </form>
    </div>
</div>
