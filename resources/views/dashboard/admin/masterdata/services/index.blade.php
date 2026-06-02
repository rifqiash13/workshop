<div x-data="{ 
    searchQuery: new URLSearchParams(window?.location?.search || '').get('search') || '',
    categoryFilter: 'all',
    deleteTarget: null,
    confirmDelete(id, name) {
        this.deleteTarget = { id, name };
        this.$dispatch('open-modal', 'service-delete-confirm');
    }
}" class="space-y-6 sm:space-y-8 animate-in fade-in duration-700">
    
    <!-- Top Stats Section -->
    <div class="grid grid-cols-2 gap-3.5 md:gap-5 xl:grid-cols-4">
        {{-- Card 1: Total --}}
        <div class="dashboard-card relative overflow-hidden md:rounded-[32px] p-3.5 sm:p-5 md:p-6 flex flex-col justify-between">
            <div class="relative z-10">
                <p class="text-[9px] min-[360px]:text-[10px] sm:text-xs font-black uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Total Layanan</p>
                <h3 class="mt-1 text-xl sm:text-2xl md:text-4xl font-extrabold text-zinc-900 dark:text-white">{{ count($services) }}</h3>
            </div>
            <div class="mt-2.5 sm:mt-4 text-[9px] min-[360px]:text-[10px] sm:text-xs font-bold text-zinc-500">
                <span class="inline-flex items-center rounded-lg bg-zinc-100 px-2 py-0.5 dark:bg-zinc-800">Master Data</span>
            </div>
        </div>

        {{-- Card 2: Active --}}
        <div class="dashboard-card relative overflow-hidden md:rounded-[32px] p-3.5 sm:p-5 md:p-6 flex flex-col justify-between">
            <div class="relative z-10">
                <p class="text-[9px] min-[360px]:text-[10px] sm:text-xs font-black uppercase tracking-wider text-emerald-500">Status Aktif</p>
                <h3 class="mt-1 text-xl sm:text-2xl md:text-4xl font-extrabold text-zinc-900 dark:text-white">{{ $services->where('is_active', true)->count() }}</h3>
            </div>
            <div class="mt-2.5 sm:mt-4 flex items-center gap-1 text-[9px] min-[360px]:text-[10px] sm:text-xs font-bold text-emerald-600">
                <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="truncate">Tersedia</span>
            </div>
        </div>

        {{-- Card 3: Featured --}}
        <div class="dashboard-card relative overflow-hidden md:rounded-[32px] p-3.5 sm:p-5 md:p-6 flex flex-col justify-between">
            <div class="relative z-10">
                <p class="text-[9px] min-[360px]:text-[10px] sm:text-xs font-black uppercase tracking-wider text-orange-500">Homepage</p>
                <h3 class="mt-1 text-xl sm:text-2xl md:text-4xl font-extrabold text-zinc-900 dark:text-white">{{ $services->where('show_on_homepage', true)->count() }}</h3>
            </div>
            <div class="mt-2.5 sm:mt-4 flex items-center gap-1 text-[9px] min-[360px]:text-[10px] sm:text-xs font-bold text-orange-600">
                <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                <span class="truncate">Tampil</span>
            </div>
        </div>

        {{-- Card 4: Action Button Card --}}
        <a href="{{ route('admin.services.create') }}" class="group relative flex flex-col justify-center items-center rounded-2xl md:rounded-[32px] border-2 border-dashed border-zinc-200 dark:border-zinc-700 bg-zinc-50/50 dark:bg-zinc-800/30 p-3.5 sm:p-5 transition-all hover:border-orange-500 hover:bg-orange-50 dark:hover:border-orange-500/50 dark:hover:bg-orange-500/10 active:scale-95 no-underline">
            <div class="flex h-10 w-10 sm:h-12 sm:w-12 items-center justify-center rounded-full bg-zinc-100 dark:bg-zinc-800 text-zinc-500 dark:text-zinc-400 group-hover:bg-orange-100 group-hover:text-orange-600 dark:group-hover:bg-orange-500/20 dark:group-hover:text-orange-400 transition-colors">
                <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            </div>
            <div class="mt-3 sm:mt-4 text-center">
                <div class="text-xs sm:text-sm font-extrabold text-zinc-900 dark:text-white group-hover:text-orange-600 dark:group-hover:text-orange-400 transition-colors">Layanan Baru</div>
                <div class="mt-0.5 text-[9px] min-[360px]:text-[10px] sm:text-xs font-bold text-zinc-500 dark:text-zinc-400">Tambah Layanan</div>
            </div>
        </a>
    </div>

    <!-- Main Content Area -->
    <div class="dashboard-card md:rounded-[40px] p-1.5 sm:p-2">
        
        <!-- Filter Bar -->
        <div class="p-4 sm:p-6 border-b border-zinc-100 dark:border-zinc-800">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
                <h2 class="text-base sm:text-lg md:text-xl font-bold tracking-tight text-zinc-900 dark:text-white">Semua Layanan</h2>
                
                <div class="relative w-full max-w-xs md:w-72">
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400 dark:text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" x-model="searchQuery" placeholder="Cari layanan..." class="w-full rounded-xl border border-zinc-200 bg-white py-2 pl-9 pr-4 text-xs sm:text-sm font-medium text-zinc-900 placeholder-zinc-400 outline-none transition-all focus:border-orange-500 focus:ring-1 focus:ring-orange-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white dark:placeholder-zinc-500">
                </div>
            </div>
            
            {{-- Swipable Categories List --}}
            <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar pt-2.5 border-t border-zinc-100 dark:border-zinc-800/40 -mx-4 px-4 sm:mx-0 sm:px-0 sm:flex-wrap">
                <button @click="categoryFilter = 'all'" :class="categoryFilter === 'all' ? 'bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] text-white shadow-[0_4px_12px_rgba(255,92,26,0.3)] border-transparent' : 'text-zinc-500 hover:bg-zinc-100 dark:hover:bg-zinc-800 bg-zinc-50 dark:bg-zinc-900/50 border border-zinc-200 dark:border-white/5'" class="rounded-xl px-4 py-2 text-[11px] font-bold transition-all shrink-0">Semua</button>
                @foreach(\App\Models\ServiceCategory::orderBy('name')->get() as $cat)
                    <button @click="categoryFilter = '{{ $cat->slug }}'" :class="categoryFilter === '{{ $cat->slug }}' ? 'bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] text-white shadow-[0_4px_12px_rgba(255,92,26,0.3)] border-transparent' : 'text-zinc-500 hover:bg-zinc-100 dark:hover:bg-zinc-800 bg-zinc-50 dark:bg-zinc-900/50 border border-zinc-200 dark:border-white/5'" class="rounded-xl px-4 py-2 text-[11px] font-bold transition-all shrink-0">{{ $cat->name }}</button>
                @endforeach
            </div>
        </div>

        <!-- Table / Mobile Cards Container -->
        <div class="overflow-hidden rounded-2xl sm:rounded-[32px] border border-zinc-100 dark:border-zinc-800">
            {{-- Desktop View Table --}}
            <table class="hidden md:table w-full text-left text-sm min-w-[900px]">
                <thead>
                    <tr class="bg-zinc-50/50 text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-400 dark:bg-zinc-800/50">
                        <th class="px-8 py-5">Info Layanan</th>
                        <th class="px-8 py-5 text-center">Estimasi</th>
                        <th class="px-8 py-5">Harga Jasa</th>
                        <th class="px-8 py-5">Visibilitas</th>
                        <th class="px-8 py-5 text-right">Kelola</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @foreach($services as $service)
                        <tr x-show="(categoryFilter === 'all' || categoryFilter === '{{ $service->category }}') && ('{{ strtolower($service->name) }}'.includes(searchQuery.toLowerCase()))" 
                            class="group transition-all hover:bg-zinc-50/80 dark:hover:bg-white/[0.01] dark:bg-zinc-800/40">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-zinc-100 text-zinc-600 transition-colors group-hover:bg-orange-100 group-hover:text-orange-600 dark:bg-zinc-800 dark:text-zinc-400 shrink-0">
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    </div>
                                    <div>
                                        <div class="font-black text-zinc-900 dark:text-white">{{ $service->name }}</div>
                                        <div class="mt-1 flex items-center gap-2 flex-wrap">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">{{ \App\Models\ServiceCategory::where('slug', $service->category)->value('name') ?? $service->category }}</span>
                                            <span class="h-1 w-1 rounded-full bg-zinc-300 dark:bg-zinc-700"></span>
                                            <span class="text-[10px] font-bold text-zinc-500 dark:text-zinc-400 italic">Order #{{ $service->sort_order }}</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6 text-center">
                                <span class="rounded-full bg-zinc-100 px-3 py-1 text-[11px] font-black tracking-tight text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400">
                                    {{ $service->estimated_duration ?? '-' }}
                                </span>
                            </td>
                            <td class="px-8 py-6">
                                <div class="font-mono text-lg font-black text-orange-600">
                                    Rp {{ number_format($service->price, 0, ',', '.') }}
                                </div>
                                <div class="text-[10px] font-extrabold text-[#FF5C1A] mt-0.5 flex items-center gap-0.5">
                                    <svg class="w-3 h-3 text-[#FF5C1A]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                    +{{ number_format(floor($service->price / 1000), 0, ',', '.') }} Poin
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex flex-col gap-1.5">
                                    @if($service->is_active)
                                        <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-emerald-600">
                                            <div class="h-2 w-2 animate-pulse rounded-full bg-emerald-500"></div> Booking Aktif
                                        </div>
                                    @else
                                        <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-zinc-500 dark:text-zinc-400">
                                            <div class="h-2 w-2 rounded-full bg-zinc-300"></div> Nonaktif
                                        </div>
                                    @endif
                                    
                                    @if($service->show_on_homepage)
                                        <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-orange-600">
                                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg> Featured Home
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-8 py-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.services.edit', $service->id) }}" class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-blue-600 transition-colors hover:bg-blue-600 hover:text-white dark:bg-blue-900/20 dark:text-blue-400 dark:hover:text-white no-underline shadow-sm border border-blue-100 dark:border-blue-800/30">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </a>
                                    <button @click="confirmDelete({{ $service->id }}, '{{ addslashes($service->name) }}')" class="flex h-9 w-9 items-center justify-center rounded-xl bg-red-50 text-red-600 transition-colors hover:bg-red-600 hover:text-white dark:bg-red-900/20 dark:text-red-400 dark:hover:text-white shadow-sm border border-red-100 dark:border-red-800/30">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- Mobile Beautiful List Card View --}}
            <div class="block md:hidden divide-y divide-zinc-150/80 dark:divide-zinc-800/60">
                @foreach($services as $service)
                    <div x-show="(categoryFilter === 'all' || categoryFilter === '{{ $service->category }}') && ('{{ strtolower($service->name) }}'.includes(searchQuery.toLowerCase()))"
                        class="p-4 flex flex-col justify-between gap-3 hover:bg-zinc-50/50 dark:hover:bg-zinc-50 dark:bg-zinc-850/10 transition-colors">
                        
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-zinc-100 text-zinc-650 dark:bg-zinc-800 dark:text-zinc-400">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                <div class="min-w-0">
                                    <div class="font-extrabold text-sm text-zinc-900 dark:text-white truncate">{{ $service->name }}</div>
                                    <div class="mt-0.5 flex items-center gap-1.5 flex-wrap">
                                        <span class="text-[9px] font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">{{ \App\Models\ServiceCategory::where('slug', $service->category)->value('name') ?? $service->category }}</span>
                                        <span class="h-0.5 w-0.5 rounded-full bg-zinc-300 dark:bg-zinc-700"></span>
                                        <span class="text-[9px] font-bold text-zinc-500 dark:text-zinc-400 italic">Order #{{ $service->sort_order }}</span>
                                    </div>
                                </div>
                            </div>
                            
                            <span class="shrink-0 rounded-lg bg-zinc-100 px-2 py-0.5 text-[9px] font-extrabold tracking-tight text-zinc-650 dark:bg-zinc-800 dark:text-zinc-400">
                                {{ $service->estimated_duration ?? '-' }}
                            </span>
                        </div>
                        
                        <div class="flex items-center justify-between border-t border-dashed border-zinc-150/70 dark:border-zinc-800/80 pt-2.5 mt-0.5">
                            <div>
                                <div class="text-[9px] font-bold text-zinc-500 dark:text-zinc-400 dark:text-zinc-500 uppercase tracking-widest">Harga Jasa</div>
                                <div class="font-mono text-base font-extrabold text-orange-600 mt-0.5">
                                    Rp {{ number_format($service->price, 0, ',', '.') }}
                                </div>
                                <div class="text-[9px] font-bold text-[#FF5C1A] mt-0.5 flex items-center gap-0.5">
                                    <svg class="w-3 h-3 text-[#FF5C1A]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                    +{{ number_format(floor($service->price / 1000), 0, ',', '.') }} Poin
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-3">
                                <div class="flex items-center gap-2">
                                    @if($service->is_active)
                                        <span class="inline-flex h-2 w-2 rounded-full bg-emerald-500"></span>
                                    @else
                                        <span class="inline-flex h-2 w-2 rounded-full bg-zinc-300 dark:bg-zinc-700"></span>
                                    @endif
                                    
                                    @if($service->show_on_homepage)
                                        <svg class="h-3.5 w-3.5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                    @endif
                                </div>
                                
                                <div class="flex items-center gap-1.5 ml-1">
                                    <a href="{{ route('admin.services.edit', $service->id) }}" class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-600 transition-colors hover:bg-blue-600 hover:text-white dark:bg-blue-900/20 dark:text-blue-400 dark:hover:text-white shadow-sm border border-blue-100 dark:border-blue-800/30">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </a>
                                    <button @click="confirmDelete({{ $service->id }}, '{{ addslashes($service->name) }}')" class="flex h-8 w-8 items-center justify-center rounded-lg bg-red-50 text-red-600 transition-colors hover:bg-red-600 hover:text-white dark:bg-red-900/20 dark:text-red-400 dark:hover:text-white shadow-sm border border-red-100 dark:border-red-800/30">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>


    <!-- Delete Confirm Modal -->
    <x-ui.modal name="service-delete-confirm" icon="trash" accent="red" maxWidth="sm">
        <x-slot:body>
            <div class="mb-1">
                <h3 class="text-lg font-bold tracking-tight text-zinc-900 dark:text-white">Hapus Layanan?</h3>
                <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                    Tindakan ini tidak dapat dibatalkan. Layanan 
                    <strong x-text="deleteTarget?.name" class="text-zinc-800 dark:text-zinc-200"></strong>
                    akan dihapus secara permanen dari database.
                </p>
            </div>
        </x-slot:body>

        <x-slot:footer>
            <button type="button" @click="$dispatch('close-modal', 'service-delete-confirm')"
                class="rounded-xl border border-zinc-200 bg-white px-5 py-2.5 text-sm font-semibold text-zinc-600 transition hover:bg-zinc-50 active:scale-95 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-700">
                Batal
            </button>
            <form :action="`/admin/services/${deleteTarget?.id}`" method="POST" x-ref="deleteServiceForm">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="flex items-center gap-2 rounded-xl bg-red-600 px-6 py-2.5 text-sm font-semibold text-zinc-900 dark:text-white shadow-sm transition hover:bg-red-700 active:scale-95">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    Ya, Hapus Permanen
                </button>
            </form>
        </x-slot:footer>
    </x-ui.modal>

    <style>
        [x-cloak] { display: none !important; }
        @keyframes fade-in { from { opacity: 0; } to { opacity: 1; } }
        .animate-in { animation: fade-in 0.5s ease-out forwards; }
    </style>
</div>
