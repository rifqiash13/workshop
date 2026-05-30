<div x-data="{ mode: 'single' }" class="space-y-6 sm:space-y-8 animate-in fade-in duration-700 w-full max-w-2xl overflow-hidden">

    <div class="flex items-center gap-3 sm:gap-4 w-full">
        <a href="{{ route('admin.vehicle-models.index') }}" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-zinc-100 text-zinc-600 transition hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-400 dark:hover:bg-zinc-700 dark:hover:text-zinc-900 dark:text-white no-underline">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <h2 class="text-lg sm:text-xl font-bold text-zinc-900 dark:text-white truncate">Tambah Model Motor Baru</h2>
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

    {{-- Mode Switcher --}}
    <div class="flex p-1 bg-zinc-150 dark:bg-zinc-800 rounded-xl max-w-sm border border-zinc-200/55 dark:border-zinc-700/50">
        <button type="button" @click="mode = 'single'" :class="mode === 'single' ? 'bg-white text-zinc-950 shadow-sm dark:bg-zinc-700 dark:text-white' : 'text-zinc-500'" class="flex-1 py-2 text-xs font-bold rounded-lg transition border-none cursor-pointer">
            Single Entry
        </button>
        <button type="button" @click="mode = 'bulk'" :class="mode === 'bulk' ? 'bg-white text-zinc-950 shadow-sm dark:bg-zinc-700 dark:text-white' : 'text-zinc-500'" class="flex-1 py-2 text-xs font-bold rounded-lg transition border-none cursor-pointer">
            Bulk
        </button>
    </div>

    <div class="rounded-2xl md:rounded-[32px] border border-zinc-200 bg-white p-4 sm:p-6 md:p-8 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 w-full max-w-full box-border overflow-hidden">
        <form action="{{ route('admin.vehicle-models.store') }}" method="POST" class="w-full max-w-full box-border">
            @csrf
            
            <div class="space-y-6">
                {{-- Single Mode --}}
                <div x-show="mode === 'single'">
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Nama Model *</label>
                    <input type="text" name="name" :required="mode === 'single'" value="{{ old('name') }}" placeholder="Contoh: Vario 150"
                        class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-orange-500 box-border">
                </div>

                {{-- Bulk Mode --}}
                <div x-show="mode === 'bulk'" style="display: none;">
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Daftar Model (Bulk) *</label>
                    <textarea name="names_bulk" :required="mode === 'bulk'" rows="6" placeholder="Contoh:&#10;Vario 125&#10;Vario 150&#10;Beat&#10;Scoopy"
                        class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-orange-500 box-border font-mono"></textarea>
                    <p class="mt-2 text-[11px] font-bold text-zinc-500 dark:text-zinc-400 dark:text-zinc-500 leading-normal">
                        * Masukkan beberapa model sekaligus. Anda dapat memisahkan setiap model dengan <strong>baris baru (Enter)</strong> atau <strong>tanda koma (,)</strong>. Duplikat yang sudah terdaftar akan otomatis dilewati.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Merek *</label>
                        <div class="relative w-full">
                            <select name="vehicle_brand_id" required class="w-full appearance-none rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white box-border">
                                <option value="">Pilih Merek</option>
                                @foreach($vehicleBrands as $b)
                                    <option value="{{ $b->id }}" {{ old('vehicle_brand_id') == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                                @endforeach
                            </select>
                            <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-zinc-500 dark:text-zinc-400 dark:text-zinc-500">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </span>
                        </div>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Jenis *</label>
                        <div class="relative w-full">
                            <select name="vehicle_type_id" required class="w-full appearance-none rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white box-border">
                                <option value="">Pilih Jenis</option>
                                @foreach($vehicleTypes as $t)
                                    <option value="{{ $t->id }}" {{ old('vehicle_type_id') == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                                @endforeach
                            </select>
                            <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-zinc-500 dark:text-zinc-400 dark:text-zinc-500">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex flex-col-reverse sm:flex-row items-center justify-end gap-3 sm:gap-4 border-t border-zinc-100 dark:border-zinc-800 pt-6 w-full max-w-full box-border">
                <a href="{{ route('admin.vehicle-models.index') }}"
                    class="w-full sm:w-auto text-center rounded-xl border border-zinc-200 bg-white px-6 py-3 text-sm font-bold text-zinc-600 transition hover:bg-zinc-50 active:scale-95 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-700 no-underline box-border">
                    Batal
                </a>
                <button type="submit"
                    class="w-full sm:w-auto flex items-center justify-center gap-2 rounded-xl bg-orange-600 px-8 py-3 text-sm font-bold text-zinc-900 dark:text-white shadow-sm transition hover:bg-orange-700 active:scale-95 cursor-pointer border-none box-border">
                    Tambahkan Model
                </button>
            </div>
        </form>
    </div>
</div>
