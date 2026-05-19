<div class="rounded-3xl border border-zinc-200 bg-white shadow-sm dark:border-white/10 dark:bg-zinc-900 overflow-hidden">
    {{-- Desktop Table View --}}
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-zinc-100 dark:border-white/5 bg-zinc-50/50 dark:bg-white/[0.02]">
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Pengguna</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Email</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Role</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100 dark:divide-white/5">
                @foreach($users as $u)
                    <tr class="hover:bg-zinc-50/50 dark:hover:bg-white/[0.01] transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-zinc-100 text-xs font-bold text-zinc-700 dark:bg-zinc-800 dark:text-white">
                                    {{ $u->initials() }}
                                </div>
                                <div>
                                    <div class="text-sm font-bold text-zinc-900 dark:text-white">{{ $u->name }}</div>
                                    <div class="text-[10px] text-zinc-500">ID: #{{ $u->id }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-zinc-650 dark:text-zinc-400 font-medium">
                            {{ $u->email }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center rounded-xl border px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider {{ $u->role === 'super_admin' ? 'border-orange-200 bg-orange-50 text-orange-700 dark:border-orange-500/20 dark:bg-orange-500/10 dark:text-orange-400' : 'border-zinc-200 bg-zinc-50 text-zinc-600 dark:border-white/10 dark:bg-white/5 dark:text-zinc-400' }}">
                                {{ $u->role }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <button class="text-xs font-bold text-orange-650 hover:text-orange-700 dark:text-orange-400 dark:hover:text-orange-300">Edit</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Mobile High Density Cards List --}}
    <div class="block md:hidden divide-y divide-zinc-150/80 dark:divide-zinc-800/60">
        @foreach($users as $u)
            <div class="p-4 flex flex-col gap-3 hover:bg-zinc-50/50 dark:hover:bg-zinc-850/10 transition-colors">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-zinc-100 text-xs font-black text-zinc-700 dark:bg-zinc-800 dark:text-white">
                            {{ $u->initials() }}
                        </div>
                        <div class="min-w-0">
                            <div class="font-extrabold text-sm text-zinc-900 dark:text-white truncate">{{ $u->name }}</div>
                            <div class="text-[10px] text-zinc-400 mt-0.5">ID: #{{ $u->id }}</div>
                        </div>
                    </div>
                    <span class="shrink-0 rounded-lg border px-2 py-0.5 text-[9px] font-black uppercase tracking-wider {{ $u->role === 'super_admin' ? 'border-orange-200 bg-orange-50 text-orange-700 dark:border-orange-500/20 dark:bg-orange-500/10 dark:text-orange-400' : 'border-zinc-200 bg-zinc-50 text-zinc-600 dark:border-white/10 dark:bg-white/5 dark:text-zinc-400' }}">
                        {{ str_replace('_', ' ', $u->role) }}
                    </span>
                </div>
                
                <div class="flex items-center justify-between border-t border-dashed border-zinc-150/70 dark:border-zinc-800/80 pt-2.5 mt-0.5 gap-4">
                    <div class="text-[11px] font-semibold text-zinc-500 dark:text-zinc-450 truncate">
                        {{ $u->email }}
                    </div>
                    <button class="shrink-0 text-xs font-black text-orange-650 hover:text-orange-700 dark:text-orange-400 dark:hover:text-orange-300">
                        Edit
                    </button>
                </div>
            </div>
        @endforeach
    </div>
</div>
