<div x-data="{ 
    replyOpen: false, 
    feedbackId: null, 
    customerName: '', 
    comments: '', 
    complaint: '', 
    response: '', 
    status: 'pending',
    actionUrl: '',
    openReply(id, name, comments, complaint, response, status, url) {
        this.feedbackId = id;
        this.customerName = name;
        this.comments = comments;
        this.complaint = complaint;
        this.response = response || '';
        this.status = status;
        this.actionUrl = url;
        this.replyOpen = true;
    }
}" class="w-full max-w-full box-border">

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
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Pelanggan</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Rating</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Ulasan & Keluhan</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Rating Montir</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Status Keluhan</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-white/5">
                    @forelse($feedbacks as $f)
                        <tr class="hover:bg-zinc-50/50 dark:hover:bg-white/[0.01] transition-colors">
                            <td class="px-6 py-4">
                                <div class="text-sm font-bold text-zinc-900 dark:text-white">{{ $f->customer_name }}</div>
                                @if($f->booking)
                                    <div class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">Booking Code: <span class="font-semibold text-zinc-700 dark:text-zinc-300">{{ $f->booking->booking_code }}</span></div>
                                @endif
                                <div class="text-[10px] text-zinc-500 dark:text-zinc-400 dark:text-zinc-500 mt-1">{{ $f->created_at->format('d M Y - H:i') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="h-4.5 w-4.5 {{ $i <= $f->rating ? 'text-amber-450 fill-amber-450' : 'text-zinc-200 dark:text-zinc-700' }}" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                    @endfor
                                    <span class="text-xs font-bold text-zinc-700 dark:text-zinc-300 ml-1">({{ $f->rating }})</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-semibold text-zinc-900 dark:text-white">Ulasan:</div>
                                <div class="text-sm text-zinc-650 dark:text-zinc-350 max-w-[360px] break-words">{{ $f->comments }}</div>
                                
                                @if($f->complaint)
                                    <div class="text-sm font-semibold text-red-500 dark:text-red-400 mt-2">Komplain:</div>
                                    <div class="text-sm text-zinc-650 dark:text-zinc-350 italic max-w-[360px] break-words">"{{ $f->complaint }}"</div>
                                @endif

                                @if($f->response)
                                    <div class="text-xs bg-zinc-50 dark:bg-white/[0.02] p-2.5 rounded-xl border border-zinc-100 dark:border-white/5 mt-2.5 max-w-[360px]">
                                        <span class="font-bold text-zinc-700 dark:text-zinc-300 block mb-0.5">Tanggapan Bengkel:</span>
                                        <span class="text-zinc-600 dark:text-zinc-400 italic">"{{ $f->response }}"</span>
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($f->mechanic_rating)
                                    <div class="flex items-center gap-1 mb-1">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="h-4 w-4 {{ $i <= $f->mechanic_rating ? 'text-blue-500 fill-blue-500' : 'text-zinc-200 dark:text-zinc-700' }}" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                        @endfor
                                    </div>
                                    @if($f->booking && $f->booking->mechanic)
                                        <div class="text-[10px] font-bold text-blue-600 dark:text-blue-400 mb-1">{{ $f->booking->mechanic->name }}</div>
                                    @endif
                                    <div class="text-xs text-zinc-650 dark:text-zinc-400 max-w-[240px] break-words italic">"{{ $f->mechanic_comments }}"</div>
                                @else
                                    <span class="text-xs text-zinc-400">Tidak ada ulasan montir</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if(!$f->complaint)
                                    <span class="text-xs text-zinc-500 dark:text-zinc-400 dark:text-zinc-600">Tidak ada komplain</span>
                                @else
                                    @php
                                        $statusClass = match($f->status) {
                                            'pending' => 'border-yellow-200 bg-yellow-50 text-yellow-750 dark:border-yellow-500/20 dark:bg-yellow-500/10 dark:text-yellow-400',
                                            'resolved' => 'border-emerald-200 bg-emerald-50 text-emerald-700 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-400',
                                            'ignored' => 'border-zinc-200 bg-zinc-50 text-zinc-600 dark:border-white/10 dark:bg-white/5 dark:text-zinc-400',
                                            default => 'border-zinc-200 bg-zinc-50 text-zinc-600'
                                        };
                                        $statusLabel = match($f->status) {
                                            'pending' => 'Menunggu Solusi',
                                            'resolved' => 'Diselesaikan',
                                            'ignored' => 'Diabaikan',
                                            default => $f->status
                                        };
                                    @endphp
                                    <span class="inline-flex items-center rounded-xl border px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button 
                                    @click="openReply(
                                        '{{ $f->id }}', 
                                        '{{ addslashes($f->customer_name) }}', 
                                        '{{ addslashes($f->comments) }}', 
                                        '{{ addslashes($f->complaint ?? '') }}', 
                                        '{{ addslashes($f->response ?? '') }}', 
                                        '{{ $f->status }}', 
                                        '{{ route('admin.crm.feedback.reply', $f->id) }}'
                                    )" 
                                    class="px-3 py-1.5 rounded-xl bg-transparent border border-orange-200 hover:border-orange-500 dark:border-orange-500/30 text-xs font-bold text-[#FF5C1A] hover:bg-orange-50 dark:hover:bg-orange-500/10 transition-all cursor-pointer"
                                >
                                    Tanggapi
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-zinc-450 dark:text-zinc-600">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <svg class="h-8 w-8 text-zinc-600 dark:text-zinc-300 dark:text-zinc-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499c-1.072-1.1-2.825-1.139-3.92-.094l-3.3 3.13a2.91 2.91 0 00-.916 2.09c0 1.58.742 3.037 2.016 3.968a3.784 3.784 0 011.084 1.156L8.5 17h5l2.036-3.23a3.784 3.784 0 011.084-1.156c1.274-.93 2.016-2.387 2.016-3.967 0-.8-.329-1.573-.916-2.091l-3.3-3.13a2.909 2.909 0 00-3.92.094L11.48 3.5z" />
                                    </svg>
                                    <span class="text-sm font-semibold">Belum ada ulasan atau keluhan pelanggan</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile View --}}
        <div class="block md:hidden divide-y divide-zinc-150/80 dark:divide-zinc-800/60">
            @forelse($feedbacks as $f)
                <div class="p-4 flex flex-col gap-3 hover:bg-zinc-50/50 dark:hover:bg-zinc-50 dark:bg-zinc-850/10 transition-colors">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="font-extrabold text-sm text-zinc-900 dark:text-white">{{ $f->customer_name }}</div>
                            @if($f->booking)
                                <div class="text-[10px] text-zinc-500 dark:text-zinc-400 mt-0.5">Booking: {{ $f->booking->booking_code }}</div>
                            @endif
                        </div>
                        <div class="flex items-center gap-0.5 shrink-0">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="h-3.5 w-3.5 {{ $i <= $f->rating ? 'text-amber-450 fill-amber-450' : 'text-zinc-200 dark:text-zinc-700' }}" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            @endfor
                        </div>
                    </div>

                    <div class="space-y-2 bg-zinc-50 dark:bg-white/[0.02] p-3 rounded-xl border border-zinc-100 dark:border-white/5 text-xs">
                        <div>
                            <span class="font-bold text-zinc-700 dark:text-zinc-300 block mb-0.5">Ulasan:</span>
                            <span class="text-zinc-650 dark:text-zinc-350">{{ $f->comments }}</span>
                        </div>
                        @if($f->complaint)
                            <div>
                                <span class="font-bold text-red-500 dark:text-red-400 block mb-0.5">Komplain:</span>
                                <span class="text-zinc-650 dark:text-zinc-350 italic">"{{ $f->complaint }}"</span>
                            </div>
                        @endif
                        @if($f->response)
                            <div class="border-t border-dashed border-zinc-200 dark:border-zinc-800/80 pt-2 mt-1">
                                <span class="font-bold text-zinc-700 dark:text-zinc-300 block mb-0.5">Tanggapan Bengkel:</span>
                                <span class="text-zinc-600 dark:text-zinc-400 italic">"{{ $f->response }}"</span>
                            </div>
                        @endif
                        @if($f->mechanic_rating)
                            <div class="border-t border-dashed border-zinc-200 dark:border-zinc-800/80 pt-2 mt-1">
                                <span class="font-bold text-blue-600 dark:text-blue-400 block mb-0.5">
                                    Rating Montir: {{ $f->mechanic_rating }} Bintang
                                    @if($f->booking && $f->booking->mechanic)
                                        ({{ $f->booking->mechanic->name }})
                                    @endif
                                </span>
                                <span class="text-zinc-600 dark:text-zinc-400 italic">"{{ $f->mechanic_comments }}"</span>
                            </div>
                        @endif
                    </div>

                    <div class="flex items-center justify-between border-t border-dashed border-zinc-150/70 dark:border-zinc-800/80 pt-2.5 mt-0.5">
                        <div>
                            @if($f->complaint)
                                @php
                                    $statusClass = match($f->status) {
                                        'pending' => 'border-yellow-200 bg-yellow-50 text-yellow-750 dark:border-yellow-500/20 dark:bg-yellow-500/10 dark:text-yellow-400',
                                        'resolved' => 'border-emerald-200 bg-emerald-50 text-emerald-700 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-400',
                                        'ignored' => 'border-zinc-200 bg-zinc-50 text-zinc-600 dark:border-white/10 dark:bg-white/5 dark:text-zinc-400',
                                        default => 'border-zinc-200 bg-zinc-50 text-zinc-600'
                                    };
                                    $statusLabel = match($f->status) {
                                        'pending' => 'Menunggu',
                                        'resolved' => 'Selesai',
                                        'ignored' => 'Diabaikan',
                                        default => $f->status
                                    };
                                @endphp
                                <span class="inline-block rounded-lg border px-2 py-0.5 text-[9px] font-black uppercase tracking-wider {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                            @else
                                <span class="text-[10px] text-zinc-500 dark:text-zinc-400">Tidak ada komplain</span>
                            @endif
                        </div>
                        <button 
                            @click="openReply(
                                '{{ $f->id }}', 
                                '{{ addslashes($f->customer_name) }}', 
                                '{{ addslashes($f->comments) }}', 
                                '{{ addslashes($f->complaint ?? '') }}', 
                                '{{ addslashes($f->response ?? '') }}', 
                                '{{ $f->status }}', 
                                '{{ route('admin.crm.feedback.reply', $f->id) }}'
                            )" 
                            class="px-2.5 py-1 rounded-lg bg-transparent border border-orange-200 dark:border-orange-500/30 text-[11px] font-bold text-[#FF5C1A] hover:bg-orange-55"
                        >
                            Tanggapi
                        </button>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-zinc-450 dark:text-zinc-650">
                    Belum ada ulasan atau keluhan pelanggan
                </div>
            @endforelse
        </div>
    </div>

    {{-- Tanggapi Keluhan / Ulasan Modal --}}
    <div 
        x-show="replyOpen" 
        class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6" 
        style="display: none;"
    >
        {{-- Backdrop --}}
        <div 
            x-show="replyOpen"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-black/60 backdrop-blur-sm"
            @click="replyOpen = false"
        ></div>

        {{-- Modal Content --}}
        <div 
            x-show="replyOpen"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="relative z-10 w-full max-w-lg rounded-3xl border border-zinc-200 bg-white p-6 shadow-2xl dark:border-white/10 dark:bg-zinc-900 transition-all overflow-hidden"
        >
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-bold text-zinc-900 dark:text-white leading-none">Berikan Tanggapan CRM</h3>
                <button @click="replyOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-zinc-100 dark:bg-zinc-800 text-zinc-500 hover:bg-zinc-200 dark:hover:bg-zinc-700 dark:text-zinc-400 cursor-pointer border-none">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>

            <div class="mb-4 bg-zinc-50 dark:bg-white/[0.02] p-3 rounded-2xl border border-zinc-150 dark:border-white/5 text-xs text-zinc-600 dark:text-zinc-400 space-y-2">
                <div>
                    <span class="font-bold text-zinc-800 dark:text-zinc-200 block">Pelanggan:</span>
                    <span x-text="customerName"></span>
                </div>
                <div>
                    <span class="font-bold text-zinc-800 dark:text-zinc-200 block">Ulasan Pelanggan:</span>
                    <span x-text="comments" class="italic"></span>
                </div>
                <template x-if="complaint">
                    <div>
                        <span class="font-bold text-red-500 block">Keluhan/Komplain:</span>
                        <span x-text="complaint" class="italic"></span>
                    </div>
                </template>
            </div>

            <form :action="actionUrl" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-2">Tanggapan Bengkel</label>
                    <textarea 
                        name="response" 
                        rows="4" 
                        required 
                        placeholder="Tuliskan tanggapan penyelesaian atau terima kasih yang akan diterima pelanggan..."
                        x-model="response"
                        class="w-full rounded-2xl border border-zinc-200 bg-transparent p-4 text-sm text-zinc-900 outline-none focus:border-[#FF5C1A] dark:border-white/10 dark:text-white"
                    ></textarea>
                </div>

                <div x-show="complaint">
                    <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-2">Status Penyelesaian Keluhan</label>
                    <select 
                        name="status" 
                        required
                        x-model="status"
                        class="w-full rounded-2xl border border-zinc-200 bg-transparent px-4 py-3 text-sm text-zinc-900 outline-none focus:border-[#FF5C1A] dark:border-white/10 dark:text-white dark:bg-zinc-900"
                    >
                        <option value="pending">Menunggu Solusi (Pending)</option>
                        <option value="resolved">Keluhan Diselesaikan (Resolved)</option>
                        <option value="ignored">Diabaikan (Ignored)</option>
                    </select>
                </div>
                
                {{-- Fallback status if there is no complaint, so select value is submitted as ignored --}}
                <div x-show="!complaint" style="display: none;">
                    <input type="hidden" name="status" value="ignored" />
                </div>

                <div class="flex items-center gap-3 pt-4 border-t border-zinc-100 dark:border-white/5">
                    <button 
                        type="button" 
                        @click="replyOpen = false"
                        class="flex-1 px-5 py-3 rounded-2xl border border-zinc-200 text-zinc-700 hover:bg-zinc-50 dark:border-white/10 dark:text-zinc-300 dark:hover:bg-white dark:bg-zinc-800 text-sm font-bold transition-all cursor-pointer bg-transparent"
                    >Batal</button>
                    <button 
                        type="submit" 
                        class="flex-1 px-5 py-3 rounded-2xl bg-[#FF5C1A] text-zinc-900 dark:text-white hover:bg-[#FF7A3D] text-sm font-bold transition-all cursor-pointer border-none shadow-[0_4px_16px_rgba(255,92,26,0.3)]"
                    >Simpan Tanggapan</button>
                </div>
            </form>
        </div>
    </div>
</div>
