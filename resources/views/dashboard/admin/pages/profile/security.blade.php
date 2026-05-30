<div class="rounded-[28px] border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 md:p-8">
    <div class="max-w-2xl space-y-8">
        <!-- Password Change -->
        <div class="space-y-6">
            <div class="flex items-center gap-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </span>
                <h3 class="text-lg font-extrabold text-zinc-950 dark:text-white">Ubah Kata Sandi</h3>
            </div>
            
            <div class="space-y-4">
                <div class="space-y-2">
                    <label class="text-xs font-bold uppercase tracking-wider text-zinc-500">Kata Sandi Saat Ini</label>
                    <input type="password" placeholder="••••••••" class="h-12 w-full rounded-2xl border border-zinc-200 bg-zinc-50 px-4 text-sm font-semibold dark:border-zinc-800 dark:bg-zinc-950">
                </div>
                <div class="grid gap-4 md:grid-cols-2">
                    <div class="space-y-2">
                        <label class="text-xs font-bold uppercase tracking-wider text-zinc-500">Kata Sandi Baru</label>
                        <input type="password" placeholder="••••••••" class="h-12 w-full rounded-2xl border border-zinc-200 bg-zinc-50 px-4 text-sm font-semibold dark:border-zinc-800 dark:bg-zinc-950">
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs font-bold uppercase tracking-wider text-zinc-500">Konfirmasi Sandi Baru</label>
                        <input type="password" placeholder="••••••••" class="h-12 w-full rounded-2xl border border-zinc-200 bg-zinc-50 px-4 text-sm font-semibold dark:border-zinc-800 dark:bg-zinc-950">
                    </div>
                </div>
            </div>
            <button class="rounded-2xl bg-zinc-100 dark:bg-zinc-900 px-8 py-3 text-sm font-bold text-zinc-900 dark:text-white transition hover:bg-orange-500 dark:bg-white/10 dark:hover:bg-orange-500">
                Perbarui Kata Sandi
            </button>
        </div>

        <hr class="border-zinc-100 dark:border-zinc-800">

        <!-- Two Factor -->
        <div class="flex items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </span>
                <div>
                    <h3 class="text-lg font-extrabold text-zinc-950 dark:text-white">Otentikasi Dua Faktor</h3>
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">Tambahkan lapisan keamanan tambahan ke akun Anda.</p>
                </div>
            </div>
            <button class="rounded-2xl border border-zinc-200 bg-zinc-50 px-5 py-2.5 text-sm font-bold text-zinc-900 dark:border-zinc-800 dark:bg-zinc-900 dark:text-white">
                Aktifkan
            </button>
        </div>
    </div>
</div>
