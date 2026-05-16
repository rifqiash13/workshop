<div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
    <h3 class="text-sm font-semibold text-zinc-900 dark:text-white mb-4">Informasi Profil</h3>
    <form method="POST" action="{{ route('admin.profile.update') }}" class="space-y-4 max-w-md">
        @csrf
        <div>
            <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">Nama Lengkap</label>
            <input type="text" name="name" value="{{ auth()->user()->name }}"
                class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-2.5 text-sm text-zinc-900 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-500/15 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
        </div>
        <div>
            <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">Email</label>
            <input type="email" value="{{ auth()->user()->email }}" disabled
                class="w-full rounded-xl border border-zinc-200 bg-zinc-100 px-4 py-2.5 text-sm text-zinc-500 dark:border-zinc-700 dark:bg-zinc-800/50">
        </div>
        @if(session('success'))
            <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700 dark:bg-emerald-500/10 dark:border-emerald-500/20 dark:text-emerald-400">{{ session('success') }}</div>
        @endif
        <button type="submit" class="rounded-xl bg-orange-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-orange-600 transition">
            Simpan Perubahan
        </button>
    </form>
</div>
