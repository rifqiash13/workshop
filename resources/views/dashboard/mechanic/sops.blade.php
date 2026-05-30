<div x-data="{ 
    viewOpen: false,
    viewData: { title: '', content: '' }
}" class="w-full max-w-full box-border">

    <div class="rounded-3xl border border-zinc-200 bg-white shadow-sm dark:border-white/10 dark:bg-zinc-900 overflow-hidden">
        <div class="p-6 border-b border-zinc-100 dark:border-white/5">
            <h3 class="text-lg font-bold text-zinc-900 dark:text-white">Daftar SOP Berlaku</h3>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">Silakan baca dan pahami Standar Operasional Prosedur berikut dalam melakukan pekerjaan Anda.</p>
        </div>

        <div class="divide-y divide-zinc-100 dark:divide-white/5">
            @forelse($sops as $sop)
                <div class="p-4 sm:p-6 flex flex-col sm:flex-row gap-4 items-start sm:items-center justify-between hover:bg-zinc-50/50 dark:hover:bg-white/[0.01] transition-colors cursor-pointer"
                    @click="
                        viewData = {
                            title: '{{ addslashes($sop->title) }}',
                            content: `{{ addslashes($sop->content) }}`
                        };
                        viewOpen = true;
                    "
                >
                    <div class="flex items-start gap-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-orange-50 text-[#FF5C1A] dark:bg-[#FF5C1A]/10">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-base font-bold text-zinc-900 dark:text-white">{{ $sop->title }}</h4>
                            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1 line-clamp-1">Klik untuk membaca detail prosedur ini.</p>
                        </div>
                    </div>
                    <button class="shrink-0 rounded-xl bg-zinc-100 px-4 py-2 text-xs font-bold text-zinc-700 transition hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-700 border-none">
                        Baca SOP
                    </button>
                </div>
            @empty
                <div class="p-8 text-center text-zinc-450 dark:text-zinc-650">
                    <div class="flex flex-col items-center justify-center gap-2">
                        <svg class="h-8 w-8 text-zinc-600 dark:text-zinc-300 dark:text-zinc-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <span class="text-sm font-semibold">Belum ada dokumen SOP untuk saat ini.</span>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    {{-- View Modal --}}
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
</div>
