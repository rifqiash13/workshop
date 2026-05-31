<div class="space-y-6" x-data="{ 
    openAddModal: false, 
    openEditModal: false,
    openPreviewModal: false,
    editId: '',
    editTitle: '',
    editColor: 'zinc',
    editIsPinned: false,
    editContent: '',
    previewTitle: '',
    previewContent: '',
    previewColor: 'zinc',
    previewIsPinned: false,
    previewUpdatedAt: '',
    colorMap: {
        zinc: '#a1a1aa',
        orange: '#f97316',
        rose: '#f43f5e',
        emerald: '#10b981',
        sky: '#0ea5e9',
        violet: '#8b5cf6'
    },
    setEditNote(note) {
        this.editId = note.id;
        this.editTitle = note.title;
        this.editColor = note.color;
        this.editIsPinned = note.is_pinned;
        this.editContent = note.content;
        this.openEditModal = true;
        
        // Populate CKEditor data dynamically
        this.$nextTick(() => {
            if (window.editEditorInstance) {
                window.editEditorInstance.setData(note.content);
            }
        });
    },
    setPreviewNote(note) {
        this.previewTitle = note.title;
        this.previewContent = note.content;
        this.previewColor = note.color;
        this.previewIsPinned = note.is_pinned;
        this.previewUpdatedAt = note.updated_at;
        this.openPreviewModal = true;
    }
}" @keydown.escape.window="openAddModal = false; openEditModal = false; openPreviewModal = false">

    {{-- Header & Action Controls --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-base sm:text-lg md:text-xl font-black tracking-tight text-zinc-900 dark:text-white">Catatan Internal Owner</h2>
            <p class="text-xs sm:text-sm text-zinc-500">Pencatatan ide, strategi bisnis, to-do list, dan catatan rahasia khusus untuk Anda.</p>
        </div>
        
        <div class="flex flex-wrap items-center gap-3">
            {{-- Search & Color Filter Form --}}
            <form method="GET" action="{{ route('admin.owner-notes.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full sm:w-auto">
                <div class="relative w-full sm:w-64">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari catatan..." class="w-full rounded-xl border border-zinc-200 bg-zinc-50 dark:border-[rgba(255,255,255,0.07)] dark:bg-[#111520] pl-9 pr-3 py-2.5 text-xs font-bold text-zinc-600 dark:text-zinc-300 shadow-sm focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] outline-none transition">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-zinc-400">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                </div>

                <select name="color" onchange="this.form.submit()" class="w-full sm:w-auto rounded-xl border border-zinc-200 bg-zinc-50 dark:border-[rgba(255,255,255,0.07)] dark:bg-[#111520] px-3 py-2.5 text-xs font-bold text-zinc-600 dark:text-zinc-300 shadow-sm focus:border-[#FF5C1A] focus:ring-1 focus:ring-[#FF5C1A] outline-none transition">
                    <option value="">Semua Warna</option>
                    @foreach($colorLabels as $val => $lbl)
                        <option value="{{ $val }}" {{ $selectedColor == $val ? 'selected' : '' }}>{{ $lbl }}</option>
                    @endforeach
                </select>

                @if($search || $selectedColor)
                    <a href="{{ route('admin.owner-notes.index') }}" class="flex items-center justify-center p-2.5 bg-zinc-100 hover:bg-zinc-200 text-zinc-600 rounded-xl dark:bg-zinc-800 dark:hover:bg-zinc-700 dark:text-zinc-300 transition-colors" title="Clear Filters">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </a>
                @endif
            </form>

            <button @click="openAddModal = true; if(window.addEditorInstance) window.addEditorInstance.setData('');" class="inline-flex items-center justify-center gap-1.5 px-5 py-2.5 bg-[#FF5C1A] hover:bg-[#FF7A3D] text-white rounded-2xl text-xs font-bold transition-all active:scale-95 shadow-[0_4px_16px_rgba(255,92,26,0.3)]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Buat Catatan
            </button>
        </div>
    </div>

    {{-- HELPER MACRO FOR RENDERING CARDS --}}
    @php
        $cardColorClasses = [
            'zinc'    => 'border-zinc-200 dark:border-zinc-800/80 bg-white dark:bg-zinc-900 text-zinc-900 dark:text-[#F0F2F7]',
            'orange'  => 'border-orange-200 dark:border-orange-950/40 bg-orange-50/10 dark:bg-orange-950/10 text-orange-950 dark:text-orange-200',
            'rose'    => 'border-rose-200 dark:border-rose-950/40 bg-rose-50/10 dark:bg-rose-950/10 text-rose-950 dark:text-rose-200',
            'emerald' => 'border-emerald-200 dark:border-emerald-950/40 bg-emerald-50/10 dark:bg-emerald-950/10 text-emerald-950 dark:text-emerald-200',
            'sky'     => 'border-sky-200 dark:border-sky-950/40 bg-sky-50/10 dark:bg-sky-950/10 text-sky-950 dark:text-sky-200',
            'violet'  => 'border-violet-200 dark:border-violet-950/40 bg-violet-50/10 dark:bg-violet-950/10 text-violet-950 dark:text-violet-200',
        ];

        $dotColorClasses = [
            'zinc'    => 'bg-zinc-400 dark:bg-zinc-550',
            'orange'  => 'bg-orange-500',
            'rose'    => 'bg-rose-500',
            'emerald' => 'bg-emerald-500',
            'sky'     => 'bg-sky-500',
            'violet'  => 'bg-violet-500',
        ];
    @endphp

    {{-- PINNED SECTION --}}
    @if($pinnedNotes->isNotEmpty())
        <div class="space-y-3">
            <h3 class="text-xs font-black uppercase tracking-[0.15em] text-[#FF5C1A] flex items-center gap-1.5 pl-1">
                <svg class="h-3.5 w-3.5 fill-[#FF5C1A]" viewBox="0 0 24 24"><path d="M16 12V4h1V2H7v2h1v8l-2 2v2h5.2v6h1.6v-6H18v-2l-2-2z"/></svg>
                Tersemat
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($pinnedNotes as $note)
                    <div class="rounded-3xl border p-5 flex flex-col justify-between group transition-all duration-300 hover:scale-[1.01] hover:shadow-lg {{ $cardColorClasses[$note->color] }}">
                        <div class="space-y-3.5 cursor-pointer" @click="setPreviewNote({
                            id: '{{ $note->id }}',
                            title: @js($note->title),
                            content: @js($note->content),
                            color: '{{ $note->color }}',
                            is_pinned: {{ $note->is_pinned ? 'true' : 'false' }},
                            updated_at: '{{ $note->updated_at->diffForHumans() }}'
                        })">
                            <div class="flex items-start justify-between gap-3">
                                <h4 class="font-extrabold text-sm md:text-base leading-snug tracking-tight">
                                    {{ $note->title }}
                                </h4>
                                <div class="flex items-center gap-1.5 shrink-0" @click.stop="">
                                    <form method="POST" action="{{ route('admin.owner-notes.toggle-pin', $note->id) }}">
                                        @csrf
                                        <button type="submit" class="p-1.5 rounded-xl hover:bg-zinc-100 dark:hover:bg-white dark:bg-zinc-800/80 text-[#FF5C1A] transition-all" title="Lepas Sematan">
                                            <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24"><path d="M16 12V4h1V2H7v2h1v8l-2 2v2h5.2v6h1.6v-6H18v-2l-2-2z"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <div class="text-xs md:text-sm font-medium opacity-80 leading-relaxed line-clamp-6 rich-note-content">
                                {!! $note->content !!}
                            </div>
                        </div>

                        <div class="mt-5 pt-3.5 border-t border-dashed border-black/5 dark:border-white/5 flex items-center justify-between">
                            <span class="text-[10px] font-bold opacity-60 flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full {{ $dotColorClasses[$note->color] }}"></span>
                                {{ $note->updated_at->diffForHumans() }}
                            </span>
                            <div class="flex items-center gap-1">
                                <button @click="setPreviewNote({
                                    id: '{{ $note->id }}',
                                    title: @js($note->title),
                                    content: @js($note->content),
                                    color: '{{ $note->color }}',
                                    is_pinned: {{ $note->is_pinned ? 'true' : 'false' }},
                                    updated_at: '{{ $note->updated_at->diffForHumans() }}'
                                })" class="p-1.5 rounded-lg hover:bg-black/5 dark:hover:bg-zinc-100 dark:bg-white/5 opacity-60 hover:opacity-100 transition-all text-current" title="Pratinjau">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                                <button @click="setEditNote({
                                    id: '{{ $note->id }}',
                                    title: @js($note->title),
                                    content: @js($note->content),
                                    color: '{{ $note->color }}',
                                    is_pinned: {{ $note->is_pinned ? 'true' : 'false' }}
                                })" class="p-1.5 rounded-lg hover:bg-black/5 dark:hover:bg-zinc-100 dark:bg-white/5 opacity-60 hover:opacity-100 transition-all text-current" title="Edit">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <form method="POST" action="{{ route('admin.owner-notes.destroy', $note->id) }}" class="inline-block" x-data @submit.prevent="$dispatch('open-confirm', { message: 'Hapus catatan internal ini?', form: $el })">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg hover:bg-red-50 dark:hover:bg-red-950/20 text-red-550 opacity-60 hover:opacity-100 transition-all" title="Hapus">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- UNPINNED SECTION --}}
    <div class="space-y-3">
        @if($pinnedNotes->isNotEmpty())
            <h3 class="text-xs font-black uppercase tracking-[0.15em] text-zinc-500 dark:text-zinc-400 dark:text-zinc-500 pl-1">
                Catatan Lainnya
            </h3>
        @endif

        @if($unpinnedNotes->isEmpty() && $pinnedNotes->isEmpty())
            <div class="rounded-[32px] border border-zinc-200 bg-white p-16 text-center dark:border-zinc-800 dark:bg-zinc-900">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-zinc-50 text-zinc-500 dark:text-zinc-400 dark:bg-zinc-850 dark:text-zinc-650">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                </div>
                <p class="font-extrabold text-sm text-zinc-700 dark:text-zinc-300">Belum ada catatan internal</p>
                <p class="text-xs text-zinc-450 mt-1 max-w-xs mx-auto">Gunakan catatan internal untuk menuangkan rencana, to-do list, atau memo rahasia bisnis Anda.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($unpinnedNotes as $note)
                    <div class="rounded-3xl border p-5 flex flex-col justify-between group transition-all duration-300 hover:scale-[1.01] hover:shadow-lg {{ $cardColorClasses[$note->color] }}">
                        <div class="space-y-3.5 cursor-pointer" @click="setPreviewNote({
                            id: '{{ $note->id }}',
                            title: @js($note->title),
                            content: @js($note->content),
                            color: '{{ $note->color }}',
                            is_pinned: {{ $note->is_pinned ? 'true' : 'false' }},
                            updated_at: '{{ $note->updated_at->diffForHumans() }}'
                        })">
                            <div class="flex items-start justify-between gap-3">
                                <h4 class="font-extrabold text-sm md:text-base leading-snug tracking-tight">
                                    {{ $note->title }}
                                </h4>
                                <div class="flex items-center gap-1.5 shrink-0 opacity-0 group-hover:opacity-100 focus-within:opacity-100 transition-opacity duration-200" @click.stop="">
                                    <form method="POST" action="{{ route('admin.owner-notes.toggle-pin', $note->id) }}">
                                        @csrf
                                        <button type="submit" class="p-1.5 rounded-xl hover:bg-black/5 dark:hover:bg-zinc-100 dark:bg-white/5 text-zinc-500 dark:text-zinc-400 dark:text-zinc-550 hover:text-zinc-700 dark:hover:text-zinc-200 transition-all" title="Sematkan di Atas">
                                            <svg class="h-4 w-4 fill-none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <div class="text-xs md:text-sm font-medium opacity-80 leading-relaxed line-clamp-6 rich-note-content">
                                {!! $note->content !!}
                            </div>
                        </div>

                        <div class="mt-5 pt-3.5 border-t border-dashed border-black/5 dark:border-white/5 flex items-center justify-between">
                            <span class="text-[10px] font-bold opacity-60 flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full {{ $dotColorClasses[$note->color] }}"></span>
                                {{ $note->updated_at->diffForHumans() }}
                            </span>
                            <div class="flex items-center gap-1">
                                <button @click="setPreviewNote({
                                    id: '{{ $note->id }}',
                                    title: @js($note->title),
                                    content: @js($note->content),
                                    color: '{{ $note->color }}',
                                    is_pinned: {{ $note->is_pinned ? 'true' : 'false' }},
                                    updated_at: '{{ $note->updated_at->diffForHumans() }}'
                                })" class="p-1.5 rounded-lg hover:bg-black/5 dark:hover:bg-zinc-100 dark:bg-white/5 opacity-60 hover:opacity-100 transition-all text-current" title="Pratinjau">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                                <button @click="setEditNote({
                                    id: '{{ $note->id }}',
                                    title: @js($note->title),
                                    content: @js($note->content),
                                    color: '{{ $note->color }}',
                                    is_pinned: {{ $note->is_pinned ? 'true' : 'false' }}
                                })" class="p-1.5 rounded-lg hover:bg-black/5 dark:hover:bg-zinc-100 dark:bg-white/5 opacity-60 hover:opacity-100 transition-all text-current" title="Edit">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <form method="POST" action="{{ route('admin.owner-notes.destroy', $note->id) }}" class="inline-block" x-data @submit.prevent="$dispatch('open-confirm', { message: 'Hapus catatan internal ini?', form: $el })">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg hover:bg-red-50 dark:hover:bg-red-950/20 text-red-550 opacity-60 hover:opacity-100 transition-all" title="Hapus">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- ADD NOTE MODAL --}}
    <div x-show="openAddModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;" x-transition>
        <div class="flex min-h-screen items-center justify-center p-4 text-center">
            <div class="fixed inset-0 bg-zinc-50 dark:bg-zinc-950/60 backdrop-blur-sm transition-opacity" @click="openAddModal = false"></div>

            <div class="relative w-full max-w-3xl transform overflow-hidden rounded-[28px] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] bg-white dark:bg-[#0D1018] p-6 text-left align-middle shadow-2xl transition-all">
                <div class="flex items-center justify-between pb-4 border-b border-zinc-200 dark:border-[rgba(255,255,255,0.07)]">
                    <h3 class="text-base font-black text-zinc-900 dark:text-white">Buat Catatan Internal Baru</h3>
                    <button @click="openAddModal = false" class="text-zinc-500 dark:text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-200 p-1 bg-zinc-50 dark:bg-zinc-800 hover:bg-zinc-100 dark:hover:bg-zinc-700 rounded-full transition-colors">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('admin.owner-notes.store') }}" class="mt-4 space-y-4">
                    @csrf
                    
                    {{-- Title --}}
                    <div>
                        <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-1.5">Judul Catatan</label>
                        <input type="text" name="title" required placeholder="Contoh: Rencana ekspansi cabang Depok" class="w-full rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-[#111520] px-3.5 py-2.5 text-xs font-bold text-zinc-900 dark:text-white shadow-sm focus:border-[#FF5C1A] focus:ring-[#FF5C1A]">
                    </div>

                    {{-- Color Selection --}}
                    <div>
                        <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-2">Pilih Label Warna</label>
                        <div class="grid grid-cols-3 sm:grid-cols-6 gap-2">
                            @foreach($colorLabels as $val => $lbl)
                                <label class="relative flex flex-col items-center justify-center p-2.5 rounded-2xl border border-zinc-200 dark:border-zinc-800 cursor-pointer hover:bg-zinc-50 dark:bg-zinc-850/50 transition-all text-center">
                                    <input type="radio" name="color" value="{{ $val }}" {{ $val === 'zinc' ? 'checked' : '' }} class="sr-only peer">
                                    <span class="w-4 h-4 rounded-full {{ $dotColorClasses[$val] }} mb-1"></span>
                                    <span class="text-[10px] font-black text-zinc-500 dark:text-zinc-400 peer-checked:text-[#FF5C1A] select-none leading-none">{{ $lbl }}</span>
                                    <div class="absolute inset-0 border-2 border-[#FF5C1A] rounded-2xl opacity-0 peer-checked:opacity-100 pointer-events-none transition-opacity"></div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Content --}}
                    <div>
                        <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-1.5">Konten / Isi Catatan</label>
                        <textarea id="add-note-editor" name="content" rows="6" placeholder="Tuliskan isi memo, to-do list, ide strategi, dll..." class="w-full rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-[#111520] px-3.5 py-2.5 text-xs font-bold text-zinc-900 dark:text-white shadow-sm focus:border-[#FF5C1A] focus:ring-[#FF5C1A]"></textarea>
                    </div>

                    {{-- Pinned Switch --}}
                    <div class="flex items-center justify-between p-3 rounded-2xl bg-zinc-100 dark:bg-zinc-900/50">
                        <div>
                            <span class="block text-xs font-extrabold text-zinc-600 dark:text-zinc-300">Sematkan Catatan</span>
                            <span class="block text-[10px] text-zinc-500">Tampilkan catatan ini di baris teratas.</span>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="is_pinned" value="1" class="sr-only peer">
                            <div class="w-9 h-5 bg-white dark:bg-zinc-800 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-zinc-900 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-zinc-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#FF5C1A]"></div>
                        </label>
                    </div>

                    {{-- Footer Actions --}}
                    <div class="mt-5 pt-4 border-t border-zinc-200 dark:border-[rgba(255,255,255,0.07)] flex items-center justify-end gap-2.5">
                        <button type="button" @click="openAddModal = false" class="px-4 py-2.5 border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] text-zinc-500 dark:text-zinc-400 hover:bg-zinc-50 dark:hover:bg-zinc-800 rounded-xl text-xs font-bold transition-all">Batal</button>
                        <button type="submit" class="px-5 py-2.5 bg-[#FF5C1A] hover:bg-[#FF7A3D] text-white rounded-xl text-xs font-bold transition-all active:scale-95 shadow-[0_4px_12px_rgba(255,92,26,0.2)]">Simpan Catatan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- EDIT NOTE MODAL --}}
    <div x-show="openEditModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;" x-transition>
        <div class="flex min-h-screen items-center justify-center p-4 text-center">
            <div class="fixed inset-0 bg-zinc-50 dark:bg-zinc-950/60 backdrop-blur-sm transition-opacity" @click="openEditModal = false"></div>

            <div class="relative w-full max-w-3xl transform overflow-hidden rounded-[28px] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] bg-white dark:bg-[#0D1018] p-6 text-left align-middle shadow-2xl transition-all">
                <div class="flex items-center justify-between pb-4 border-b border-zinc-200 dark:border-[rgba(255,255,255,0.07)]">
                    <h3 class="text-base font-black text-zinc-900 dark:text-white">Ubah Catatan Internal</h3>
                    <button @click="openEditModal = false" class="text-zinc-500 dark:text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-200 p-1 bg-zinc-50 dark:bg-zinc-800 hover:bg-zinc-100 dark:hover:bg-zinc-700 rounded-full transition-colors">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form method="POST" :action="`{{ route('admin.owner-notes.index') }}/${editId}`" class="mt-4 space-y-4">
                    @csrf
                    @method('PUT')
                    
                    {{-- Title --}}
                    <div>
                        <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-1.5">Judul Catatan</label>
                        <input type="text" name="title" required x-model="editTitle" placeholder="Contoh: Rencana ekspansi cabang Depok" class="w-full rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-[#111520] px-3.5 py-2.5 text-xs font-bold text-zinc-900 dark:text-white shadow-sm focus:border-[#FF5C1A] focus:ring-[#FF5C1A]">
                    </div>

                    {{-- Color Selection --}}
                    <div>
                        <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-2">Pilih Label Warna</label>
                        <div class="grid grid-cols-3 sm:grid-cols-6 gap-2">
                            @foreach($colorLabels as $val => $lbl)
                                <label class="relative flex flex-col items-center justify-center p-2.5 rounded-2xl border border-zinc-200 dark:border-zinc-800 cursor-pointer hover:bg-zinc-50 dark:bg-zinc-850/50 transition-all text-center">
                                    <input type="radio" name="color" value="{{ $val }}" x-model="editColor" class="sr-only peer">
                                    <span class="w-4 h-4 rounded-full {{ $dotColorClasses[$val] }} mb-1"></span>
                                    <span class="text-[10px] font-black text-zinc-500 dark:text-zinc-400 peer-checked:text-[#FF5C1A] select-none leading-none">{{ $lbl }}</span>
                                    <div class="absolute inset-0 border-2 border-[#FF5C1A] rounded-2xl opacity-0 peer-checked:opacity-100 pointer-events-none transition-opacity"></div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Content --}}
                    <div>
                        <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-1.5">Konten / Isi Catatan</label>
                        <textarea id="edit-note-editor" name="content" rows="6" x-model="editContent" placeholder="Tuliskan isi memo, to-do list, ide strategi, dll..." class="w-full rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-[#111520] px-3.5 py-2.5 text-xs font-bold text-zinc-900 dark:text-white shadow-sm focus:border-[#FF5C1A] focus:ring-[#FF5C1A]"></textarea>
                    </div>

                    {{-- Pinned Switch --}}
                    <div class="flex items-center justify-between p-3 rounded-2xl bg-zinc-100 dark:bg-zinc-900/50">
                        <div>
                            <span class="block text-xs font-extrabold text-zinc-600 dark:text-zinc-300">Sematkan Catatan</span>
                            <span class="block text-[10px] text-zinc-500">Tampilkan catatan ini di baris teratas.</span>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="is_pinned" value="1" x-model="editIsPinned" class="sr-only peer">
                            <div class="w-9 h-5 bg-white dark:bg-zinc-800 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-zinc-900 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-zinc-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#FF5C1A]"></div>
                        </label>
                    </div>

                    {{-- Footer Actions --}}
                    <div class="mt-5 pt-4 border-t border-zinc-200 dark:border-[rgba(255,255,255,0.07)] flex items-center justify-end gap-2.5">
                        <button type="button" @click="openEditModal = false" class="px-4 py-2.5 border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] text-zinc-500 dark:text-zinc-400 hover:bg-zinc-50 dark:hover:bg-zinc-800 rounded-xl text-xs font-bold transition-all">Batal</button>
                        <button type="submit" class="px-5 py-2.5 bg-[#FF5C1A] hover:bg-[#FF7A3D] text-white rounded-xl text-xs font-bold transition-all active:scale-95 shadow-[0_4px_12px_rgba(255,92,26,0.2)]">Perbarui Catatan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- PREVIEW NOTE MODAL --}}
    <div x-show="openPreviewModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;" x-transition>
        <div class="flex min-h-screen items-center justify-center p-4 text-center">
            <div class="fixed inset-0 bg-zinc-50 dark:bg-zinc-950/60 backdrop-blur-sm transition-opacity" @click="openPreviewModal = false"></div>

            <div class="relative w-full max-w-3xl transform overflow-hidden rounded-[28px] border border-zinc-200 dark:border-zinc-850 bg-white dark:bg-[#0D1018] p-6 text-left align-middle shadow-2xl transition-all">
                <div class="flex items-center justify-between pb-4 border-b border-zinc-200 dark:border-zinc-800">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full" :style="{ backgroundColor: colorMap[previewColor] || '#a1a1aa' }"></span>
                        <h3 class="text-base font-black text-zinc-900 dark:text-white" x-text="previewTitle">Pratinjau Catatan</h3>
                    </div>
                    <button @click="openPreviewModal = false" class="text-zinc-500 dark:text-zinc-400 hover:text-zinc-600 dark:text-zinc-300 p-1 bg-zinc-50 dark:bg-zinc-850 hover:bg-white dark:bg-zinc-800 rounded-full transition-colors">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="mt-4 space-y-4">
                    <div class="p-5 rounded-2xl bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-zinc-800/80 text-sm text-zinc-700 dark:text-zinc-300 overflow-y-auto max-h-[60vh] leading-relaxed rich-note-content" x-html="previewContent"></div>
                    
                    <div class="flex items-center justify-between text-[11px] text-zinc-550 font-bold px-1">
                        <span x-text="`Waktu: ${previewUpdatedAt}`"></span>
                        <span x-show="previewIsPinned" class="text-[#FF5C1A] flex items-center gap-1">
                            <svg class="h-3 w-3 fill-current" viewBox="0 0 24 24"><path d="M16 12V4h1V2H7v2h1v8l-2 2v2h5.2v6h1.6v-6H18v-2l-2-2z"/></svg>
                            Tersemat
                        </span>
                    </div>
                </div>

                <div class="mt-5 pt-4 border-t border-zinc-200 dark:border-[rgba(255,255,255,0.07)] flex items-center justify-end">
                    <button type="button" @click="openPreviewModal = false" class="px-5 py-2.5 bg-[#FF5C1A] hover:bg-[#FF7A3D] text-white rounded-xl text-xs font-bold transition-all active:scale-95 shadow-[0_4px_12px_rgba(255,92,26,0.2)]">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
    (function() {
        let addEditor = null;
        let editEditor = null;

        function initNotesCKEditors() {
            // Wait for CKEditor to load from CDN if navigating via Livewire
            if (typeof ClassicEditor === 'undefined') {
                setTimeout(initNotesCKEditors, 100);
                return;
            }

            // Destroy existing instances if any to avoid duplication/leaks
            if (addEditor) {
                addEditor.destroy().catch(() => {});
                addEditor = null;
            }
            if (editEditor) {
                editEditor.destroy().catch(() => {});
                editEditor = null;
            }

            const addTextarea = document.querySelector('#add-note-editor');
            const editTextarea = document.querySelector('#edit-note-editor');

            if (addTextarea) {
                ClassicEditor
                    .create(addTextarea, {
                        toolbar: {
                            items: [ 'heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', '|', 'undo', 'redo' ],
                            shouldNotGroupWhenFull: true
                        }
                    })
                    .then(editor => {
                        addEditor = editor;
                        window.addEditorInstance = editor;
                    })
                    .catch(error => console.error(error));
            }

            if (editTextarea) {
                ClassicEditor
                    .create(editTextarea, {
                        toolbar: {
                            items: [ 'heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', '|', 'undo', 'redo' ],
                            shouldNotGroupWhenFull: true
                        }
                    })
                    .then(editor => {
                        editEditor = editor;
                        window.editEditorInstance = editor;
                    })
                    .catch(error => console.error(error));
            }
        }

        // Initialize
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initNotesCKEditors);
        } else {
            // Already loaded
            initNotesCKEditors();
        }
        document.addEventListener('livewire:navigated', initNotesCKEditors);
    })();
</script>

<style>
    /* Dark Theme Overrides for CKEditor 5 in Modal */
    .ck-editor__editable_inline {
        min-height: 200px;
    }
    .ck.ck-editor {
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
    }
    .ck.ck-toolbar {
        flex-wrap: wrap !important;
    }
    /* Base/Light Theme Overrides for CKEditor 5 */
    .ck.ck-editor__main > .ck-editor__editable {
        border-bottom-left-radius: 1rem !important;
        border-bottom-right-radius: 1rem !important;
    }
    .ck.ck-toolbar {
        border-top-left-radius: 1rem !important;
        border-top-right-radius: 1rem !important;
    }
    .ck.ck-editor__main > .ck-editor__editable.ck-focused {
        border-color: #FF5C1A !important;
        box-shadow: 0 0 0 1px #FF5C1A !important;
    }

    /* Dark Theme Overrides for CKEditor 5 in Modal */
    .dark .ck.ck-editor__main > .ck-editor__editable {
        background-color: #111520 !important;
        border-color: #27272a !important; /* zinc-800 */
        color: #f4f4f5 !important;
        font-size: 0.875rem !important;
        font-weight: 500 !important;
        padding: 1.25rem 1.5rem !important;
        line-height: 1.625 !important;
    }
    .dark .ck.ck-editor__main > .ck-editor__editable ul {
        list-style-type: disc !important;
        padding-left: 1.5rem !important;
        margin-top: 0.5rem !important;
        margin-bottom: 0.5rem !important;
    }
    .dark .ck.ck-editor__main > .ck-editor__editable ol {
        list-style-type: decimal !important;
        padding-left: 1.5rem !important;
        margin-top: 0.5rem !important;
        margin-bottom: 0.5rem !important;
    }
    .dark .ck.ck-editor__main > .ck-editor__editable p {
        margin-bottom: 0.75rem !important;
    }
    .dark .ck.ck-editor__main > .ck-editor__editable blockquote {
        border-left: 3px solid #FF5C1A !important;
        padding-left: 0.75rem !important;
        color: #a1a1aa !important;
        font-style: italic !important;
        margin-bottom: 0.75rem !important;
    }
    .dark .ck.ck-editor__main > .ck-editor__editable.ck-focused {
        border-color: #FF5C1A !important;
        box-shadow: 0 0 0 1px #FF5C1A !important;
    }
    .dark .ck.ck-toolbar {
        background-color: #0D1018 !important;
        border-color: #27272a !important;
    }
    .dark .ck.ck-toolbar .ck-button {
        color: #a1a1aa !important;
        cursor: pointer;
    }
    .dark .ck.ck-toolbar .ck-button:hover,
    .dark .ck.ck-toolbar .ck-button.ck-on {
        background-color: #181d2c !important;
        color: #FF5C1A !important;
    }
    .dark .ck.ck-dropdown__panel {
        background-color: #0D1018 !important;
        border-color: #27272a !important;
    }
    .dark .ck.ck-list {
        background-color: #0D1018 !important;
    }
    .dark .ck.ck-list__item > .ck-button {
        color: #f4f4f5 !important;
    }
    .dark .ck.ck-list__item > .ck-button:hover {
        background-color: #111520 !important;
        color: #FF5C1A !important;
    }
    .dark .ck.ck-toolbar__separator {
        background-color: #27272a !important;
    }
    
    /* Rich text note content renderer style inside cards */
    .rich-note-content p {
        margin-bottom: 0.5rem;
    }
    .rich-note-content p:last-child {
        margin-bottom: 0;
    }
    .rich-note-content ul {
        list-style-type: disc !important;
        padding-left: 1.25rem !important;
        margin-bottom: 0.5rem !important;
    }
    .rich-note-content ol {
        list-style-type: decimal !important;
        padding-left: 1.25rem !important;
        margin-bottom: 0.5rem !important;
    }
    .rich-note-content strong {
        font-weight: 700 !important;
    }
    .rich-note-content em {
        font-style: italic !important;
    }
    .rich-note-content blockquote {
        border-left: 3px solid #FF5C1A !important;
        padding-left: 0.75rem !important;
        color: #a1a1aa !important;
        font-style: italic !important;
        margin-bottom: 0.5rem !important;
    }
</style>
