<div class="space-y-8 animate-in fade-in duration-700 w-full max-w-2xl">

    <div class="flex items-center gap-4">
        <a href="{{ route('admin.mechanics.index') }}" class="flex h-10 w-10 items-center justify-center rounded-xl bg-zinc-100 text-zinc-600 transition hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-400 dark:hover:bg-zinc-700 dark:hover:text-white no-underline">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <h2 class="text-xl font-bold text-zinc-900 dark:text-white">Edit Montir: <span class="text-orange-500">{{ $mechanic->name }}</span></h2>
    </div>

    @if($errors->any())
        <div class="flex flex-col gap-1 rounded-2xl border border-red-500/20 bg-red-500/10 px-5 py-4 text-sm font-semibold text-red-700 dark:text-red-400">
            <div class="flex items-center gap-3">
                <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>Terdapat kesalahan pengisian form:</span>
            </div>
            <ul class="ml-8 list-disc text-xs mt-1 font-medium">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white dark:bg-zinc-900 rounded-[32px] p-6 md:p-8 shadow-sm border border-zinc-200 dark:border-zinc-800">
        <form method="POST" action="{{ route('admin.mechanics.update', $mechanic->id) }}" class="space-y-4">
            @csrf @method('PUT')
            
            <div>
                <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5">Nama Montir *</label>
                <input type="text" name="name" value="{{ old('name', $mechanic->name) }}" required class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
            </div>
            
            <div>
                <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5">No. Telp</label>
                <input type="text" name="phone" value="{{ old('phone', $mechanic->phone) }}" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
            </div>
            
            <div>
                <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5">Spesialisasi</label>
                <input type="text" name="specialization" value="{{ old('specialization', $mechanic->specialization) }}" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
            </div>
            
            <div>
                <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5">Catatan</label>
                <textarea name="notes" rows="3" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white resize-none">{{ old('notes', $mechanic->notes) }}</textarea>
            </div>
            
            <div class="flex items-center gap-3 mt-4 bg-zinc-50 dark:bg-zinc-800/50 p-4 rounded-xl">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $mechanic->is_active) ? 'checked' : '' }} id="edit_active" class="w-4 h-4 rounded text-orange-500">
                <label for="edit_active" class="text-sm font-medium text-zinc-700 dark:text-zinc-300">Montir Aktif</label>
            </div>
            
            <div class="mt-8 flex items-center justify-end gap-4 border-t border-zinc-100 dark:border-zinc-800 pt-6">
                <a href="{{ route('admin.mechanics.index') }}"
                    class="rounded-xl border border-zinc-200 bg-white px-6 py-3 text-sm font-bold text-zinc-600 transition hover:bg-zinc-50 active:scale-95 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-700 no-underline">
                    Batal
                </a>
                <button type="submit"
                    class="flex items-center gap-2 rounded-xl bg-orange-600 px-8 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-orange-700 active:scale-95 cursor-pointer border-none">
                    Perbarui
                </button>
            </div>
        </form>
    </div>
</div>
