<div class="space-y-6 sm:space-y-8 animate-in fade-in duration-700 w-full max-w-2xl overflow-hidden box-border">

    <div class="flex items-center gap-3 sm:gap-4 w-full">
        <a href="{{ route('admin.hrm.mechanics.index') }}" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-zinc-100 text-zinc-600 transition hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-400 dark:hover:bg-zinc-700 dark:hover:text-zinc-900 dark:text-white no-underline">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <h2 class="text-lg sm:text-xl font-bold text-zinc-900 dark:text-white truncate">Edit Montir: <span class="text-[#FF5C1A]">{{ $mechanic->name }}</span></h2>
    </div>

    @if($errors->any())
        <div class="flex flex-col gap-1 rounded-2xl border border-red-500/20 bg-red-500/10 px-4 py-3 sm:px-5 sm:py-4 text-sm font-semibold text-red-700 dark:text-red-400 box-border w-full">
            <div class="flex items-center gap-3">
                <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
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
        <form method="POST" action="{{ route('admin.hrm.mechanics.update', $mechanic->id) }}" class="space-y-4 w-full max-w-full box-border">
            @csrf @method('PUT')
            
            <div>
                <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5 uppercase tracking-widest">Nama Montir *</label>
                <input type="text" name="name" value="{{ old('name', $mechanic->name) }}" required class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-4 focus:ring-[#FF5C1A]/10 focus:border-[#FF5C1A] dark:bg-zinc-800 dark:border-zinc-700 dark:text-white dark:focus:border-[#FF5C1A] box-border outline-none transition">
            </div>
            
            <div>
                <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5 uppercase tracking-widest">No. Telp</label>
                <input type="text" name="phone" value="{{ old('phone', $mechanic->phone) }}" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-4 focus:ring-[#FF5C1A]/10 focus:border-[#FF5C1A] dark:bg-zinc-800 dark:border-zinc-700 dark:text-white dark:focus:border-[#FF5C1A] box-border outline-none transition">
            </div>
            
            <div>
                <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5 uppercase tracking-widest">Email (Untuk Akses Dashboard Montir)</label>
                <input type="email" name="email" value="{{ old('email', $mechanic->email) }}" placeholder="email@gmail.com" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-4 focus:ring-[#FF5C1A]/10 focus:border-[#FF5C1A] dark:bg-zinc-800 dark:border-zinc-700 dark:text-white dark:focus:border-[#FF5C1A] box-border outline-none transition">
            </div>
            
            <div>
                <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5 uppercase tracking-widest">Spesialisasi</label>
                <input type="text" name="specialization" value="{{ old('specialization', $mechanic->specialization) }}" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-4 focus:ring-[#FF5C1A]/10 focus:border-[#FF5C1A] dark:bg-zinc-800 dark:border-zinc-700 dark:text-white dark:focus:border-[#FF5C1A] box-border outline-none transition">
            </div>
            
            <div>
                <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5 uppercase tracking-widest">Gaji Harian (Rp)</label>
                <input type="text" name="daily_wage" value="{{ old('daily_wage', $mechanic->daily_wage) }}" class="currency-input w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-4 focus:ring-[#FF5C1A]/10 focus:border-[#FF5C1A] dark:bg-zinc-800 dark:border-zinc-700 dark:text-white dark:focus:border-[#FF5C1A] box-border outline-none transition">
            </div>
            
            <div>
                <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5 uppercase tracking-widest">Catatan</label>
                <textarea name="notes" rows="3" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-4 focus:ring-[#FF5C1A]/10 focus:border-[#FF5C1A] dark:bg-zinc-800 dark:border-zinc-700 dark:text-white dark:focus:border-[#FF5C1A] box-border outline-none transition resize-none">{{ old('notes', $mechanic->notes) }}</textarea>
            </div>
            
            <div class="flex items-center gap-3 mt-4 bg-zinc-50 dark:bg-zinc-800/50 p-4 rounded-xl w-full box-border">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $mechanic->is_active) ? 'checked' : '' }} id="edit_active" class="w-4 h-4 rounded text-[#FF5C1A]">
                <label for="edit_active" class="text-sm font-medium text-zinc-700 dark:text-zinc-300">Montir Aktif</label>
            </div>
            
            <div class="mt-8 flex flex-col-reverse sm:flex-row items-center justify-end gap-3 sm:gap-4 border-t border-zinc-100 dark:border-zinc-800 pt-6 w-full max-w-full box-border">
                <a href="{{ route('admin.hrm.mechanics.index') }}"
                    class="w-full sm:w-auto text-center rounded-xl border border-zinc-200 bg-white px-6 py-3 text-sm font-bold text-zinc-600 transition hover:bg-zinc-50 active:scale-95 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-700 no-underline box-border">
                    Batal
                </a>
                <button type="submit"
                    class="w-full sm:w-auto flex items-center justify-center gap-2 rounded-xl bg-[#FF5C1A] px-8 py-3 text-sm font-bold text-zinc-900 dark:text-white shadow-sm transition hover:bg-[#FF7A3D] active:scale-95 cursor-pointer border-none box-border">
                    Perbarui
                </button>
            </div>
        </form>
    </div>
</div>
