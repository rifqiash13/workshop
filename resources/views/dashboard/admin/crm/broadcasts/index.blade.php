<div x-data="{ createOpen: false }" class="w-full max-w-full box-border">
    <div class="flex items-center justify-between mb-5">
        <div class="text-sm font-bold text-zinc-550 dark:text-zinc-400">Total Siaran Promo: {{ $broadcasts->count() }}</div>
        <button @click="createOpen = true" class="flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-[#FF5C1A] text-sm font-bold text-zinc-900 dark:text-white hover:bg-[#FF7A3D] shadow-[0_4px_16px_rgba(255,92,26,0.3)] transition-all cursor-pointer border-none">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            <span>Buat Siaran Baru</span>
        </button>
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
        {{-- Desktop Table View --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-zinc-100 dark:border-white/5 bg-zinc-50/50 dark:bg-white/[0.02]">
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Kampanye Siaran</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Target Audiens</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Pesan</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400 text-center">Penerima</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Dikirim Oleh</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-white/5">
                    @forelse($broadcasts as $b)
                        <tr class="hover:bg-zinc-50/50 dark:hover:bg-white/[0.01] transition-colors">
                            <td class="px-6 py-4">
                                <div class="text-sm font-bold text-zinc-900 dark:text-white">{{ $b->title }}</div>
                                <div class="text-xs text-zinc-500 dark:text-zinc-400">{{ $b->created_at->format('d M Y - H:i') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $targetLabel = match($b->target_type) {
                                        'all' => 'Semua Pelanggan',
                                        'active_customers' => 'Pelanggan Aktif',
                                        'inactive_customers' => 'Pelanggan Inaktif',
                                        default => $b->target_type
                                    };
                                    $targetColor = match($b->target_type) {
                                        'all' => 'bg-blue-50 dark:bg-blue-500/10 text-blue-700 dark:text-blue-400 border-blue-100 dark:border-transparent',
                                        'active_customers' => 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 border-emerald-100 dark:border-transparent',
                                        'inactive_customers' => 'bg-red-50 dark:bg-red-500/10 text-red-700 dark:text-red-400 border-red-100 dark:border-transparent',
                                        default => 'bg-zinc-50 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-400 border-zinc-200'
                                    };
                                @endphp
                                <span class="inline-flex items-center rounded-xl border px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider {{ $targetColor }}">
                                    {{ $targetLabel }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-zinc-650 dark:text-zinc-350 max-w-[400px] truncate" title="{{ $b->message }}">
                                    {{ $b->message }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center text-sm font-bold text-zinc-900 dark:text-white">
                                {{ $b->sent_count }} Pelanggan
                            </td>
                            <td class="px-6 py-4 text-sm text-zinc-650 dark:text-zinc-400 font-medium">
                                {{ $b->sender->name ?? 'System' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-zinc-450 dark:text-zinc-600">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <svg class="h-8 w-8 text-zinc-600 dark:text-zinc-300 dark:text-zinc-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
                                    </svg>
                                    <span class="text-sm font-semibold">Belum ada riwayat siaran dikirim</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile View --}}
        <div class="block md:hidden divide-y divide-zinc-150/80 dark:divide-zinc-800/60">
            @forelse($broadcasts as $b)
                <div class="p-4 flex flex-col gap-3 hover:bg-zinc-50/50 dark:hover:bg-zinc-50 dark:bg-zinc-850/10 transition-colors">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="font-extrabold text-sm text-zinc-900 dark:text-white">{{ $b->title }}</div>
                            <div class="text-[10px] text-zinc-500 dark:text-zinc-400 mt-0.5">{{ $b->created_at->format('d M Y - H:i') }}</div>
                        </div>
                        @php
                            $targetLabel = match($b->target_type) {
                                'all' => 'Semua',
                                'active_customers' => 'Aktif',
                                'inactive_customers' => 'Inaktif',
                                default => $b->target_type
                            };
                            $targetColor = match($b->target_type) {
                                'all' => 'bg-blue-50 dark:bg-blue-500/10 text-blue-700 dark:text-blue-400 border-blue-100 dark:border-transparent',
                                'active_customers' => 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 border-emerald-100 dark:border-transparent',
                                'inactive_customers' => 'bg-red-50 dark:bg-red-500/10 text-red-700 dark:text-red-400 border-red-100 dark:border-transparent',
                                default => 'bg-zinc-50 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-400 border-zinc-200'
                            };
                        @endphp
                        <span class="rounded-lg border px-2 py-0.5 text-[9px] font-black uppercase tracking-wider {{ $targetColor }}">
                            {{ $targetLabel }}
                        </span>
                    </div>

                    <div class="text-xs text-zinc-650 dark:text-zinc-350 bg-zinc-50 dark:bg-white/[0.02] p-3 rounded-xl border border-zinc-100 dark:border-white/5 line-clamp-3">
                        {{ $b->message }}
                    </div>

                    <div class="flex items-center justify-between border-t border-dashed border-zinc-150/70 dark:border-zinc-800/80 pt-2.5 mt-0.5">
                        <div class="text-[11px] font-semibold text-zinc-500 dark:text-zinc-400">Pengirim: {{ $b->sender->name ?? 'System' }}</div>
                        <div class="text-xs font-extrabold text-[#FF5C1A]">
                            {{ $b->sent_count }} Pelanggan
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-zinc-450 dark:text-zinc-650">
                    Belum ada riwayat siaran dikirim
                </div>
            @endforelse
        </div>
    </div>

    {{-- Create Broadcast Modal --}}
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
            class="relative z-10 w-full max-w-lg rounded-3xl border border-zinc-200 bg-white p-6 shadow-2xl dark:border-white/10 dark:bg-zinc-900 transition-all overflow-hidden"
        >
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-bold text-zinc-900 dark:text-white leading-none">Buat Siaran Baru</h3>
                <button @click="createOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-zinc-100 dark:bg-zinc-800 text-zinc-500 hover:bg-zinc-200 dark:hover:bg-zinc-700 dark:text-zinc-400 cursor-pointer border-none">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>

            <form action="{{ route('admin.crm.broadcasts.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-2">Judul Siaran / Kampanye</label>
                    <input 
                        type="text" 
                        name="title" 
                        required 
                        placeholder="Contoh: Diskon Servis Rutin Akhir Pekan 20%"
                        class="w-full rounded-2xl border border-zinc-200 bg-transparent px-4 py-3 text-sm text-zinc-900 outline-none focus:border-[#FF5C1A] dark:border-white/10 dark:text-white"
                    />
                </div>

                <div>
                    <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-2">Target Pelanggan</label>
                    <select 
                        name="target_type" 
                        required
                        class="w-full rounded-2xl border border-zinc-200 bg-transparent px-4 py-3 text-sm text-zinc-900 outline-none focus:border-[#FF5C1A] dark:border-white/10 dark:text-white dark:bg-zinc-900"
                    >
                        <option value="all">Semua Pelanggan (Est. {{ $counts['all'] }} orang)</option>
                        <option value="active_customers">Pelanggan Aktif - Servis dalam 60 hari terakhir (Est. {{ $counts['active_customers'] }} orang)</option>
                        <option value="inactive_customers">Pelanggan Inaktif - Belum servis kembali (Est. {{ $counts['inactive_customers'] }} orang)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-2">Isi Pesan Promosi</label>
                    <textarea 
                        name="message" 
                        rows="5" 
                        required 
                        placeholder="Tuliskan pesan promosi atau pemberitahuan di sini secara detail..."
                        class="w-full rounded-2xl border border-zinc-200 bg-transparent p-4 text-sm text-zinc-900 outline-none focus:border-[#FF5C1A] dark:border-white/10 dark:text-white"
                    ></textarea>
                </div>

                <div class="flex items-center gap-3 pt-4 border-t border-zinc-100 dark:border-white/5">
                    <button 
                        type="button" 
                        @click="createOpen = false"
                        class="flex-1 px-5 py-3 rounded-2xl border border-zinc-200 text-zinc-700 hover:bg-zinc-50 dark:border-white/10 dark:text-zinc-300 dark:hover:bg-white dark:bg-zinc-800 text-sm font-bold transition-all cursor-pointer bg-transparent"
                    >Batal</button>
                    <button 
                        type="submit" 
                        class="flex-1 px-5 py-3 rounded-2xl bg-[#FF5C1A] text-zinc-900 dark:text-white hover:bg-[#FF7A3D] text-sm font-bold transition-all cursor-pointer border-none shadow-[0_4px_16px_rgba(255,92,26,0.3)]"
                    >Kirim & Siarkan</button>
                </div>
            </form>
        </div>
    </div>
</div>
