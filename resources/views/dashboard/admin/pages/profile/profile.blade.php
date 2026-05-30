<form action="{{ route('admin.profile.update') }}" method="POST" class="rounded-[28px] border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 md:p-8">
    @csrf
    <div class="grid gap-8 lg:grid-cols-[1fr_2.5fr]">
        <!-- Avatar Section -->
        <div>
            <div class="relative mx-auto h-32 w-32 md:h-40 md:w-40">
                @if(auth()->user()->avatar_url)
                    <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" referrerpolicy="no-referrer" class="h-full w-full rounded-[32px] object-cover border border-zinc-200 dark:border-zinc-800 shadow-md">
                @else
                    <div class="flex h-full w-full items-center justify-center rounded-[32px] bg-zinc-100 dark:bg-zinc-900 text-3xl font-bold text-zinc-900 dark:text-white dark:bg-zinc-800 md:text-4xl">
                        {{ auth()->user()->initials() }}
                    </div>
                @endif
                <button type="button" class="absolute -bottom-2 -right-2 flex h-10 w-10 items-center justify-center rounded-2xl bg-orange-500 text-white shadow-lg ring-4 ring-white transition hover:bg-orange-600 dark:ring-zinc-900">
                    📷
                </button>
            </div>
            <div class="mt-6 text-center lg:text-left">
                <h2 class="text-xl font-extrabold text-zinc-950 dark:text-white">{{ auth()->user()->name }}</h2>
                <p class="text-sm text-zinc-500 dark:text-zinc-400 uppercase tracking-widest font-bold text-[10px]">{{ auth()->user()->role }}</p>
            </div>
        </div>

        <!-- Info Section -->
        <div class="space-y-6">
            <div class="grid gap-6 md:grid-cols-2">
                <div class="space-y-2">
                    <label class="text-xs font-bold uppercase tracking-wider text-zinc-500">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ auth()->user()->name }}" class="h-12 w-full rounded-2xl border border-zinc-200 bg-zinc-50 px-4 text-sm font-semibold focus:border-orange-500 focus:outline-none focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-800 dark:bg-zinc-950 dark:text-white">
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold uppercase tracking-wider text-zinc-500">Alamat Email</label>
                    <input type="email" value="{{ auth()->user()->email }}" disabled class="h-12 w-full rounded-2xl border border-zinc-200 bg-zinc-100 px-4 text-sm font-semibold text-zinc-500 dark:text-zinc-400 dark:border-zinc-800 dark:bg-zinc-950/50">
                    <p class="text-[10px] text-zinc-500 dark:text-zinc-400 italic">* Email tidak dapat diubah secara mandiri.</p>
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-xs font-bold uppercase tracking-wider text-zinc-500">Bio Singkat</label>
                <textarea class="w-full rounded-2xl border border-zinc-200 bg-zinc-50 p-4 text-sm font-semibold focus:border-orange-500 focus:outline-none focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-800 dark:bg-zinc-950 dark:text-white" rows="3">Penanggung jawab utama operasional harian bengkel AriMotor.</textarea>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="rounded-2xl bg-orange-500 px-8 py-3 text-sm font-bold text-white shadow-lg shadow-orange-500/20 transition hover:bg-orange-600 focus:outline-none focus:ring-4 focus:ring-orange-500/30 active:scale-95">
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </div>
</form>
