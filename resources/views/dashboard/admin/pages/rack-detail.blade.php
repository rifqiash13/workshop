@extends('components.layouts.admin')

@section('content')
<div class="space-y-8 animate-in fade-in duration-700">

    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.page', 'racks') }}" class="flex h-10 w-10 items-center justify-center rounded-2xl border border-zinc-200 bg-white text-zinc-600 transition hover:bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h2 class="text-2xl font-black text-zinc-900 dark:text-white">Detail Rak: {{ $rack->name }}</h2>
                <p class="text-sm font-medium text-zinc-500">Melihat isi sparepart di rak ini.</p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <span class="rounded-full px-4 py-1.5 text-xs font-black uppercase tracking-widest {{ $rack->is_active ? 'bg-emerald-50 text-emerald-600 dark:bg-emerald-900/20 dark:text-emerald-400' : 'bg-zinc-100 text-zinc-400 dark:bg-zinc-800' }}">
                {{ $rack->is_active ? '● Aktif' : '○ Nonaktif' }}
            </span>
        </div>
    </div>

    {{-- Rack Info --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="rounded-[28px] border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400">Kode Rak</p>
            <h3 class="mt-2 text-2xl font-black text-orange-500">{{ $rack->code }}</h3>
        </div>
        <div class="rounded-[28px] border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400">Kolom</p>
            <h3 class="mt-2 text-2xl font-black text-zinc-900 dark:text-white">{{ strtoupper($rack->column) }}</h3>
        </div>
        <div class="rounded-[28px] border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400">Tingkat</p>
            <h3 class="mt-2 text-2xl font-black text-zinc-900 dark:text-white">{{ $rack->level }}</h3>
        </div>
    </div>

    {{-- Spareparts List --}}
    <div class="overflow-hidden rounded-[32px] border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        <div class="border-b border-zinc-200 bg-zinc-50/50 px-6 py-5 dark:border-zinc-800 dark:bg-zinc-900/50">
            <h3 class="font-bold text-zinc-900 dark:text-white">Daftar Sparepart di Rak Ini</h3>
            <p class="mt-1 text-xs text-zinc-500">Menampilkan {{ $spareparts->count() }} item yang tersimpan.</p>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-zinc-600 dark:text-zinc-400">
                <thead class="bg-zinc-50 text-[10px] font-black uppercase tracking-widest text-zinc-400 dark:bg-zinc-800/50">
                    <tr>
                        <th class="px-6 py-4">Nama Barang</th>
                        <th class="px-6 py-4">Part Number</th>
                        <th class="px-6 py-4 text-center">Stok</th>
                        <th class="px-6 py-4">Posisi Spesifik</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                    @forelse($spareparts as $sp)
                        <tr class="transition hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                            <td class="px-6 py-4">
                                <p class="font-bold text-zinc-900 dark:text-white">{{ $sp->name }}</p>
                                <p class="text-xs text-zinc-500">{{ $sp->brand }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <code class="rounded-lg bg-orange-50 px-2.5 py-1 text-xs font-bold text-orange-600 dark:bg-orange-900/20 dark:text-orange-400">
                                    {{ $sp->part_number }}
                                </code>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl font-black {{ $sp->stock < 10 ? 'bg-red-50 text-red-600 dark:bg-red-900/20 dark:text-red-400' : 'bg-emerald-50 text-emerald-600 dark:bg-emerald-900/20 dark:text-emerald-400' }}">
                                    {{ $sp->stock }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                {{ $sp->rack_position ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.page', 'spareparts') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 dark:text-blue-400">Edit Sparepart &rarr;</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center">
                                <div class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-zinc-100 dark:bg-zinc-800">
                                    <svg class="h-6 w-6 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                                </div>
                                <p class="mt-4 font-bold text-zinc-900 dark:text-white">Rak masih kosong</p>
                                <p class="mt-1 text-sm text-zinc-500">Belum ada sparepart yang ditempatkan di rak ini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
