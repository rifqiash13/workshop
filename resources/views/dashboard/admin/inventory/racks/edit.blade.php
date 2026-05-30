<div class="space-y-6 sm:space-y-8 animate-in fade-in duration-700 w-full max-w-2xl overflow-hidden box-border" x-data="{ is_active: {{ old('is_active', $rack->is_active) ? 'true' : 'false' }} }">

    <div class="flex items-center gap-3 sm:gap-4 w-full">
        <a href="{{ route('admin.racks.index') }}" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-zinc-100 text-zinc-600 transition hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-400 dark:hover:bg-zinc-700 dark:hover:text-zinc-900 dark:text-white no-underline">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <h2 class="text-lg sm:text-xl font-bold text-zinc-900 dark:text-white truncate">Edit Rak: <span class="text-orange-500">{{ $rack->name }}</span></h2>
    </div>

    @if($errors->any())
        <div class="flex flex-col gap-1 rounded-2xl border border-red-500/20 bg-red-500/10 px-4 py-3 sm:px-5 sm:py-4 text-sm font-semibold text-red-700 dark:text-red-400 box-border w-full">
            <div class="flex items-center gap-3">
                <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>Terdapat kesalahan pengisian form:</span>
            </div>
            <ul class="ml-8 list-disc text-xs mt-1 font-medium leading-normal">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="rounded-2xl md:rounded-[32px] border border-zinc-200 bg-white p-4 sm:p-6 md:p-8 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 w-full max-w-full box-border overflow-hidden">
        <form action="{{ route('admin.racks.update', $rack->id) }}" method="POST" class="w-full max-w-full box-border">
            @csrf
            @method('PUT')
            
            <div class="grid gap-6 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Nama Rak *</label>
                    <input type="text" name="name" value="{{ old('name', $rack->name) }}" required placeholder="Contoh: Rak Oli & Filter"
                        class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white box-border">
                </div>
                
                <div>
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Kolom (Column) *</label>
                    <input type="text" name="column" value="{{ old('column', $rack->column) }}" required placeholder="Contoh: A, B, atau 1, 2"
                        class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-bold outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white box-border">
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Tingkat (Level) *</label>
                    <input type="number" name="level" value="{{ old('level', $rack->level) }}" required min="1" max="20" placeholder="1"
                        class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-bold outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white box-border">
                </div>
                
                <div class="md:col-span-2">
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Keterangan / Deskripsi</label>
                    <textarea name="description" rows="3" placeholder="Catatan tambahan..." class="w-full resize-none rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 box-border">{{ old('description', $rack->description) }}</textarea>
                </div>
                
                <div class="md:col-span-2 flex items-center gap-3 bg-zinc-50 dark:bg-zinc-800/50 p-4 rounded-xl box-border w-full">
                    <div class="relative flex h-6 w-11 flex-shrink-0 cursor-pointer items-center rounded-full transition-colors" :class="is_active ? 'bg-emerald-500' : 'bg-zinc-300 dark:bg-zinc-600'">
                        <input type="checkbox" name="is_active" value="1" class="hidden" x-model="is_active">
                        <div class="h-4 w-4 transform rounded-full bg-white shadow transition-transform" :class="is_active ? 'translate-x-6' : 'translate-x-1'"></div>
                    </div>
                    <span class="text-sm font-bold text-zinc-700 dark:text-zinc-300">Rak Aktif (Dapat digunakan)</span>
                </div>
            </div>

            <div class="mt-8 flex flex-col-reverse sm:flex-row items-center justify-end gap-3 sm:gap-4 border-t border-zinc-100 dark:border-zinc-800 pt-6 w-full max-w-full box-border">
                <a href="{{ route('admin.racks.index') }}"
                    class="w-full sm:w-auto text-center rounded-xl border border-zinc-200 bg-white px-6 py-3 text-sm font-bold text-zinc-600 transition hover:bg-zinc-50 active:scale-95 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-700 no-underline box-border">
                    Batal
                </a>
                <button type="submit"
                    class="w-full sm:w-auto flex items-center justify-center gap-2 rounded-xl bg-orange-600 px-8 py-3 text-sm font-bold text-zinc-900 dark:text-white shadow-sm transition hover:bg-orange-700 active:scale-95 cursor-pointer border-none box-border">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
