<div x-data="{ 
    priceDisplay: '{{ old('price', number_format($service->price, 0, '', '')) }}' ? new Intl.NumberFormat('id-ID').format('{{ old('price', number_format($service->price, 0, '', '')) }}') : '', 
    price: '{{ old('price', number_format($service->price, 0, '', '')) }}',
    is_active: {{ old('is_active', $service->is_active) ? 'true' : 'false' }},
    show_on_homepage: {{ old('show_on_homepage', $service->show_on_homepage) ? 'true' : 'false' }},
    formatPrice(e) {
        const raw = e.target.value.replace(/\D/g, '');
        this.price = raw;
        this.priceDisplay = raw ? new Intl.NumberFormat('id-ID').format(raw) : '';
        this.$nextTick(() => { e.target.value = this.priceDisplay; });
    }
}" class="space-y-6 sm:space-y-8 animate-in fade-in duration-700 w-full max-w-full overflow-hidden">

    <div class="flex items-center gap-3 sm:gap-4 w-full">
        <a href="{{ route('admin.services.index') }}" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-zinc-100 text-zinc-600 transition hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-400 dark:hover:bg-zinc-700 dark:hover:text-zinc-900 dark:text-white no-underline">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <h2 class="text-lg sm:text-xl font-bold text-zinc-900 dark:text-white truncate">Edit Layanan: <span class="text-orange-500">{{ $service->name }}</span></h2>
    </div>

    <div class="rounded-2xl md:rounded-[32px] border border-zinc-200 bg-white p-4 sm:p-6 md:p-8 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 w-full max-w-full box-border overflow-hidden">
        <form action="{{ route('admin.services.update', $service->id) }}" method="POST" class="w-full max-w-full box-border">
            @csrf
            @method('PUT')

            <div class="grid gap-5 sm:gap-6 md:grid-cols-2 w-full max-w-full box-border">
                <div class="md:col-span-2">
                    <label class="mb-2 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Nama Layanan / Paket</label>
                    <input type="text" name="name" value="{{ old('name', $service->name) }}" required placeholder="Contoh: Paket Servis CVT Pro" 
                        class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium text-zinc-900 outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-orange-500 dark:focus:bg-white dark:bg-zinc-800 box-border">
                    @error('name') <span class="mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="mb-2 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Kategori</label>
                    <select name="category" required 
                        class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium text-zinc-900 outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white appearance-none box-border">
                        <option value="">Pilih Kategori</option>
                        @foreach(\App\Models\ServiceCategory::orderBy('name')->get() as $cat)
                            <option value="{{ $cat->slug }}" {{ old('category', $service->category) == $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category') <span class="mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="mb-2 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Biaya Jasa (Rp)</label>
                    <div class="relative w-full">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-bold text-zinc-500 dark:text-zinc-400">Rp</span>
                        <input type="text" inputmode="numeric" :value="priceDisplay" @input="formatPrice($event)" @focus="$event.target.select()" required placeholder="0" autocomplete="off"
                            class="w-full rounded-xl border border-zinc-200 bg-zinc-50 py-3 pl-11 pr-4 text-sm font-bold text-orange-600 outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:focus:border-orange-500 box-border">
                        <input type="hidden" name="price" :value="price">
                    </div>
                    @error('price') <span class="mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="mb-2 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Deskripsi Singkat (Untuk Card)</label>
                    <textarea name="short_description" rows="2" required maxlength="150" placeholder="Deskripsi singkat, ringkas dan jelas. (Maks 150 karakter)" 
                        class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium text-zinc-900 outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-orange-500 dark:focus:bg-white dark:bg-zinc-800 resize-none box-border">{{ old('short_description', $service->short_description) }}</textarea>
                    <span class="mt-1 block text-[10px] text-zinc-500 dark:text-zinc-400 leading-normal">Akan ditampilkan di halaman depan / card layanan.</span>
                    @error('short_description') <span class="mt-1 block text-xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="md:col-span-2 w-full max-w-full box-border overflow-hidden">
                    <label class="mb-2 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Detail Pengerjaan (Lengkap)</label>
                    <div class="w-full max-w-full box-border overflow-hidden">
                        <textarea id="editor" name="description" rows="4" placeholder="Jelaskan apa saja yang dikerjakan dalam layanan ini..." 
                            class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium text-zinc-700 outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:focus:border-orange-500 dark:focus:bg-white dark:bg-zinc-800 resize-none box-border">{{ old('description', $service->description) }}</textarea>
                    </div>
                    @error('description') <span class="mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="mb-2 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Estimasi Durasi</label>
                    <input type="text" name="estimated_duration" value="{{ old('estimated_duration', $service->estimated_duration) }}" placeholder="Contoh: 1 Jam 30 Menit" 
                        class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium text-zinc-900 outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-orange-500 box-border">
                    @error('estimated_duration') <span class="mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="mb-2 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Urutan Tampil</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $service->sort_order) }}" 
                        class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium text-zinc-900 outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-orange-500 box-border">
                    @error('sort_order') <span class="mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col gap-5 md:col-span-2 md:flex-row md:items-center mt-4 p-4 sm:p-5 rounded-2xl bg-zinc-50 dark:bg-zinc-800/50 box-border w-full max-w-full overflow-hidden">
                    <label class="group flex cursor-pointer items-center gap-3">
                        <div class="relative flex h-6 w-11 flex-shrink-0 items-center rounded-full transition-colors" :class="is_active ? 'bg-emerald-500' : 'bg-zinc-300 dark:bg-zinc-600'">
                            <input type="checkbox" name="is_active" value="1" class="hidden" x-model="is_active">
                            <div class="h-4 w-4 transform rounded-full bg-white shadow transition-transform" :class="is_active ? 'translate-x-6' : 'translate-x-1'"></div>
                        </div>
                        <span class="text-sm font-bold text-zinc-700 dark:text-zinc-300 leading-normal break-words">Tersedia Untuk Booking (Layanan Aktif)</span>
                    </label>

                    <div class="hidden md:block h-8 w-px bg-zinc-200 dark:bg-zinc-700 shrink-0"></div>

                    <label class="group flex cursor-pointer items-center gap-3">
                        <div class="relative flex h-6 w-11 flex-shrink-0 items-center rounded-full transition-colors" :class="show_on_homepage ? 'bg-orange-500' : 'bg-zinc-300 dark:bg-zinc-600'">
                            <input type="checkbox" name="show_on_homepage" value="1" class="hidden" x-model="show_on_homepage">
                            <div class="h-4 w-4 transform rounded-full bg-white shadow transition-transform" :class="show_on_homepage ? 'translate-x-6' : 'translate-x-1'"></div>
                        </div>
                        <span class="text-sm font-bold text-zinc-700 dark:text-zinc-300 leading-normal break-words">Tampilkan di Halaman Depan</span>
                    </label>
                </div>
            </div>

            <div class="mt-8 flex flex-col-reverse sm:flex-row items-center justify-end gap-3 sm:gap-4 border-t border-zinc-100 dark:border-zinc-800 pt-6 w-full max-w-full box-border">
                <a href="{{ route('admin.services.index') }}"
                    class="w-full sm:w-auto text-center rounded-xl border border-zinc-200 bg-white px-6 py-3 text-sm font-bold text-zinc-600 transition hover:bg-zinc-50 active:scale-95 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-700 no-underline box-border">
                    Batal
                </a>
                <button type="submit"
                    class="w-full sm:w-auto flex items-center justify-center gap-2 rounded-xl bg-orange-600 px-8 py-3 text-sm font-bold text-zinc-900 dark:text-white shadow-sm transition hover:bg-orange-700 active:scale-95 cursor-pointer border-none box-border">
                    Simpan Perubahan
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#editor'), {
            toolbar: {
                items: [ 'heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', '|', 'undo', 'redo' ],
                shouldNotGroupWhenFull: true
            }
        })
        .catch(error => {
            console.error(error);
        });
</script>
<style>
    /* Dark Theme Overrides for CKEditor 5 */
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
    .dark .ck.ck-editor__main > .ck-editor__editable {
        background-color: #27272a !important; /* zinc-800 */
        border-color: #3f3f46 !important; /* zinc-700 */
        border-bottom-left-radius: 0.75rem !important;
        border-bottom-right-radius: 0.75rem !important;
        color: #f4f4f5 !important;
    }
    .dark .ck.ck-editor__main > .ck-editor__editable.ck-focused {
        border-color: #f97316 !important; /* orange-500 */
        box-shadow: 0 0 0 4px rgba(249, 115, 22, 0.1) !important;
    }
    .dark .ck.ck-toolbar {
        background-color: #18181b !important; /* zinc-900 */
        border-color: #3f3f46 !important;
        border-top-left-radius: 0.75rem !important;
        border-top-right-radius: 0.75rem !important;
    }
    .dark .ck.ck-toolbar .ck-button {
        color: #a1a1aa !important;
        cursor: pointer;
    }
    .dark .ck.ck-toolbar .ck-button:hover,
    .dark .ck.ck-toolbar .ck-button.ck-on {
        background-color: #3f3f46 !important;
        color: #f4f4f5 !important;
    }
    .dark .ck.ck-dropdown__panel {
        background-color: #18181b !important;
        border-color: #3f3f46 !important;
    }
    .dark .ck.ck-list__item > .ck-button {
        color: #f4f4f5 !important;
    }
    .dark .ck.ck-list__item > .ck-button:hover {
        background-color: #27272a !important;
    }
</style>
@endpush
