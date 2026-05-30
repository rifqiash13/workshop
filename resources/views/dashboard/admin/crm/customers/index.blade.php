<div class="w-full max-w-full box-border">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
        <div class="text-sm font-bold text-zinc-550 dark:text-zinc-400">Total Pelanggan Terdaftar: {{ $customers->count() }}</div>
        
        <form method="GET" action="{{ route('admin.crm.customers.index') }}" class="w-full sm:w-auto block md:hidden">
            <div class="relative">
                <select name="sort" onchange="this.form.submit()" class="w-full sm:w-auto appearance-none px-4 py-2.5 pr-10 bg-white dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-sm font-bold text-zinc-700 dark:text-[#F0F2F7] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] outline-none transition cursor-pointer">
                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Pelanggan Terbaru</option>
                    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Member Terlama</option>
                    <option value="highest_spent" {{ request('sort') == 'highest_spent' ? 'selected' : '' }}>Total Transaksi Terbanyak</option>
                    <option value="lowest_spent" {{ request('sort') == 'lowest_spent' ? 'selected' : '' }}>Total Transaksi Terdikit</option>
                    <option value="most_vehicles" {{ request('sort') == 'most_vehicles' ? 'selected' : '' }}>Jumlah Kendaraan Terbanyak</option>
                    <option value="least_vehicles" {{ request('sort') == 'least_vehicles' ? 'selected' : '' }}>Jumlah Kendaraan Terdikit</option>
                    <option value="most_bookings" {{ request('sort') == 'most_bookings' ? 'selected' : '' }}>Jumlah Kunjungan Terbanyak</option>
                    <option value="least_bookings" {{ request('sort') == 'least_bookings' ? 'selected' : '' }}>Jumlah Kunjungan Terdikit</option>
                </select>
                <div class="pointer-events-none absolute right-3 top-0 bottom-0 flex items-center justify-center">
                    <svg class="h-4 w-4 text-zinc-500 dark:text-zinc-400 dark:text-[#7A8099] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </div>
            </div>
        </form>
    </div>

    <div class="rounded-3xl border border-zinc-200 bg-white shadow-sm dark:border-white/10 dark:bg-zinc-900 overflow-hidden">
        {{-- Desktop Table View --}}
        <div class="hidden md:block w-full border border-zinc-200 dark:border-white/5 bg-white dark:bg-[#0D1018]/50 backdrop-blur-xl rounded-[24px] overflow-hidden">
            <table class="w-full text-left table-fixed">
                <thead>
                    <tr class="border-b border-zinc-100 dark:border-white/5 bg-zinc-50/50 dark:bg-white/[0.02]">
                        <th class="px-4 py-4 w-[25%] text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">
                            <a href="{{ route('admin.crm.customers.index', ['sort' => request('sort') === 'newest' ? 'oldest' : 'newest']) }}" class="flex items-center gap-1.5 hover:text-zinc-800 dark:hover:text-zinc-900 dark:text-white transition">
                                Pelanggan
                                @if(in_array(request('sort'), ['newest', 'oldest']))
                                    <svg class="h-3.5 w-3.5 shrink-0 text-[#FF5C1A] {{ request('sort') === 'newest' ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                                @endif
                            </a>
                        </th>
                        <th class="px-4 py-4 w-[20%] text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Kontak</th>
                        <th class="px-4 py-4 w-[15%] text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">
                            <a href="{{ route('admin.crm.customers.index', ['sort' => request('sort') === 'most_vehicles' ? 'least_vehicles' : 'most_vehicles']) }}" class="flex items-center gap-1.5 hover:text-zinc-800 dark:hover:text-zinc-900 dark:text-white transition">
                                Jumlah Kendaraan
                                @if(in_array(request('sort'), ['most_vehicles', 'least_vehicles']))
                                    <svg class="h-3.5 w-3.5 shrink-0 text-[#FF5C1A] {{ request('sort') === 'least_vehicles' ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                                @endif
                            </a>
                        </th>
                        <th class="px-4 py-4 w-[12%] text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400 text-center">
                            <a href="{{ route('admin.crm.customers.index', ['sort' => request('sort') === 'most_bookings' ? 'least_bookings' : 'most_bookings']) }}" class="flex items-center justify-center gap-1.5 hover:text-zinc-800 dark:hover:text-zinc-900 dark:text-white transition text-center mx-auto">
                                <span class="text-center">Total Kunjungan</span>
                                @if(in_array(request('sort'), ['most_bookings', 'least_bookings']))
                                    <svg class="h-3.5 w-3.5 shrink-0 text-[#FF5C1A] {{ request('sort') === 'most_bookings' ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                                @endif
                            </a>
                        </th>
                        <th class="px-4 py-4 w-[15%] text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400 text-right">
                            <a href="{{ route('admin.crm.customers.index', ['sort' => request('sort') === 'highest_spent' ? 'lowest_spent' : 'highest_spent']) }}" class="flex items-center justify-end gap-1.5 hover:text-zinc-800 dark:hover:text-zinc-900 dark:text-white transition">
                                Total Transaksi
                                @if(in_array(request('sort'), ['highest_spent', 'lowest_spent']))
                                    <svg class="h-3.5 w-3.5 shrink-0 text-[#FF5C1A] {{ request('sort') === 'highest_spent' ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                                @endif
                            </a>
                        </th>
                        <th class="px-4 py-4 w-[13%] text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-white/5">
                    @forelse($customers as $c)
                        <tr class="hover:bg-zinc-50/50 dark:hover:bg-white/[0.01] transition-colors" x-data="{ previewOpen: false }">
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3">
                                    @if($c->avatar_url)
                                        <img src="{{ $c->avatar_url }}" alt="{{ $c->name }}" referrerpolicy="no-referrer" class="h-10 w-10 shrink-0 rounded-2xl object-cover border border-zinc-100 dark:border-white/5 shadow-sm">
                                    @else
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] text-xs font-bold text-zinc-900 dark:text-white shadow-sm">
                                            {{ $c->initials() }}
                                        </div>
                                    @endif
                                    <div class="min-w-0 flex-1">
                                        <div class="text-sm font-bold text-zinc-900 dark:text-white truncate">{{ $c->name }}</div>
                                        <div class="text-[11px] text-zinc-500 dark:text-zinc-400 truncate">Member sejak {{ $c->created_at->format('d M Y') }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 truncate">
                                <div class="text-sm font-medium text-zinc-900 dark:text-white break-words">{{ $c->email }}</div>
                                <div class="text-xs text-zinc-500 dark:text-zinc-400">{{ $c->phone ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-bold text-zinc-900 dark:text-white">
                                        {{ count($c->vehicles ?? []) }}
                                    </span>
                                    <span class="text-xs text-zinc-500 dark:text-zinc-400">Kendaraan</span>
                                </div>
                            </td>
                                        <div x-show="previewOpen" x-transition.opacity class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="previewOpen = false"></div>
                                        
                                        <div x-show="previewOpen" x-transition.scale.origin.bottom class="relative w-full max-w-md overflow-hidden rounded-[24px] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] bg-white dark:bg-[#0D1018] shadow-[0_20px_40px_rgba(0,0,0,0.5)] z-10 max-h-[90vh] flex flex-col">
                                            
                                            <div class="flex items-center justify-between p-5 border-b border-zinc-200 dark:border-white/5 shrink-0 bg-zinc-50 dark:bg-[#111520]">
                                                <div class="flex items-center gap-3">
                                                    @if($c->avatar_url)
                                                        <img src="{{ $c->avatar_url }}" alt="{{ $c->name }}" referrerpolicy="no-referrer" class="h-10 w-10 shrink-0 rounded-2xl object-cover border border-zinc-100 dark:border-white/5 shadow-sm">
                                                    @else
                                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] text-xs font-bold text-zinc-900 dark:text-white shadow-sm">
                                                            {{ $c->initials() }}
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <h3 class="text-sm font-bold text-zinc-900 dark:text-[#F0F2F7]">{{ $c->name }}</h3>
                                                        <div class="text-[11px] text-zinc-500 dark:text-[#7A8099]">{{ $c->email }}</div>
                                                    </div>
                                                </div>
                                                <button @click="previewOpen = false" class="text-zinc-500 dark:text-[#7A8099] hover:text-[#FF5C1A] transition border-none bg-transparent cursor-pointer">
                                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                </button>
                                            </div>

                                            <div class="flex-1 overflow-y-auto p-5 custom-scrollbar space-y-6">
                                                
                                                <div class="grid grid-cols-2 gap-4">
                                                    <div class="bg-zinc-50 dark:bg-[#111520] rounded-2xl p-4 border border-zinc-200 dark:border-[rgba(255,255,255,0.07)]">
                                                        <div class="text-[10px] text-zinc-500 dark:text-[#7A8099] uppercase tracking-wider font-bold mb-1">Nama Pelanggan</div>
                                                        <div class="text-sm font-bold text-zinc-900 dark:text-[#F0F2F7]">{{ $c->name }}</div>
                                                    </div>
                                                    <div class="bg-zinc-50 dark:bg-[#111520] rounded-2xl p-4 border border-zinc-200 dark:border-[rgba(255,255,255,0.07)]">
                                                        <div class="text-[10px] text-zinc-500 dark:text-[#7A8099] uppercase tracking-wider font-bold mb-1">Tanggal Bergabung</div>
                                                        <div class="text-sm font-bold text-zinc-900 dark:text-[#F0F2F7]">{{ $c->created_at->format('d M Y') }}</div>
                                                    </div>
                                                    <div class="bg-zinc-50 dark:bg-[#111520] rounded-2xl p-4 border border-zinc-200 dark:border-[rgba(255,255,255,0.07)]">
                                                        <div class="text-[10px] text-zinc-500 dark:text-[#7A8099] uppercase tracking-wider font-bold mb-1">Nomor WhatsApp</div>
                                                        <div class="text-sm font-bold text-zinc-900 dark:text-[#F0F2F7]">{{ $c->phone ?? '-' }}</div>
                                                    </div>
                                                    <div class="bg-zinc-50 dark:bg-[#111520] rounded-2xl p-4 border border-zinc-200 dark:border-[rgba(255,255,255,0.07)]">
                                                        <div class="text-[10px] text-zinc-500 dark:text-[#7A8099] uppercase tracking-wider font-bold mb-1">Jumlah Kendaraan</div>
                                                        <div class="text-sm font-bold text-zinc-900 dark:text-[#F0F2F7]">{{ count($c->vehicles ?? []) }} Motor</div>
                                                    </div>
                                                    <div class="bg-zinc-50 dark:bg-[#111520] rounded-2xl p-4 border border-zinc-200 dark:border-[rgba(255,255,255,0.07)]">
                                                        <div class="text-[10px] text-zinc-500 dark:text-[#7A8099] uppercase tracking-wider font-bold mb-1">Total Booking</div>
                                                        <div class="text-sm font-bold text-zinc-900 dark:text-[#F0F2F7]">{{ $c->bookings_count }}x Kunjungan</div>
                                                    </div>
                                                    <div class="bg-zinc-50 dark:bg-[#111520] rounded-2xl p-4 border border-zinc-200 dark:border-[rgba(255,255,255,0.07)]">
                                                        <div class="text-[10px] text-zinc-500 dark:text-[#7A8099] uppercase tracking-wider font-bold mb-1">Transaksi Selesai</div>
                                                        <div class="text-sm font-bold text-zinc-900 dark:text-[#F0F2F7]">{{ $c->completed_transactions }}x Transaksi</div>
                                                    </div>
                                                    <div class="bg-zinc-50 dark:bg-[#111520] rounded-2xl p-4 border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] col-span-2 flex items-center justify-between">
                                                        <div class="text-[10px] text-zinc-500 dark:text-[#7A8099] uppercase tracking-wider font-bold">Total Nilai Transaksi</div>
                                                        <div class="text-lg font-black text-[#4ade80]">Rp {{ number_format($c->total_spent, 0, ',', '.') }}</div>
                                                    </div>
                                                </div>

                                                {{-- Kelola Poin Section --}}
                                                <div x-data="{ mode: null }" class="bg-zinc-50 dark:bg-[#111520] rounded-2xl border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] p-4">
                                                    <div class="flex items-center justify-between">
                                                        <div>
                                                            <div class="text-[10px] text-zinc-500 dark:text-[#7A8099] uppercase tracking-wider font-bold mb-1">Poin Reward Saat Ini</div>
                                                            <div class="text-lg font-black text-[#FF5C1A]">{{ number_format($c->points, 0, ',', '.') }} Poin</div>
                                                        </div>
                                                        <div class="flex items-center gap-2">
                                                            <button @click="mode = mode === 'add' ? null : 'add'" class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-500 hover:bg-emerald-500/20 text-xs font-bold px-3 py-1.5 rounded-lg transition-colors">+ Tambah</button>
                                                            <button @click="mode = mode === 'deduct' ? null : 'deduct'" class="bg-red-500/10 border border-red-500/20 text-red-500 hover:bg-red-500/20 text-xs font-bold px-3 py-1.5 rounded-lg transition-colors">- Kurangi</button>
                                                        </div>
                                                    </div>
                                                    
                                                    <div x-show="mode === 'add'" x-collapse class="mt-4 pt-4 border-t border-zinc-100 dark:border-[rgba(255,255,255,0.05)]">
                                                        <form action="{{ route('admin.crm.customers.points.add', $c->id) }}" method="POST" class="flex items-end gap-2">
                                                            @csrf
                                                            <div class="flex-1">
                                                                <input type="number" name="points" min="1" required placeholder="Jml Poin" class="w-full bg-white dark:bg-[#0D1018] border border-zinc-300 dark:border-[rgba(255,255,255,0.1)] text-zinc-900 dark:text-white text-xs rounded-lg px-3 py-2 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none">
                                                            </div>
                                                            <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold px-4 py-2 rounded-lg transition-colors border-none cursor-pointer shadow-sm">Simpan</button>
                                                        </form>
                                                    </div>

                                                    <div x-show="mode === 'deduct'" x-collapse class="mt-4 pt-4 border-t border-zinc-100 dark:border-[rgba(255,255,255,0.05)]">
                                                        <form action="{{ route('admin.crm.customers.points.deduct', $c->id) }}" method="POST" class="flex items-end gap-2">
                                                            @csrf
                                                            <div class="flex-1">
                                                                <input type="number" name="points" min="1" max="{{ $c->points }}" required placeholder="Jml Poin" class="w-full bg-white dark:bg-[#0D1018] border border-zinc-300 dark:border-[rgba(255,255,255,0.1)] text-zinc-900 dark:text-white text-xs rounded-lg px-3 py-2 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">
                                                            </div>
                                                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-xs font-bold px-4 py-2 rounded-lg transition-colors border-none cursor-pointer shadow-sm">Simpan</button>
                                                        </form>
                                                    </div>
                                                </div>

                                                <div>
                                                    <div class="flex items-center justify-between mb-3">
                                                        <h4 class="text-[11px] font-bold text-zinc-500 dark:text-[#7A8099] uppercase tracking-wider">Detail Kendaraan Terdaftar</h4>
                                                    </div>
                                                    @if(empty($c->vehicles))
                                                        <div class="bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-2xl p-4 text-center">
                                                            <div class="text-[11px] text-zinc-500 dark:text-[#7A8099]">Belum ada kendaraan yang didaftarkan</div>
                                                        </div>
                                                    @else
                                                        <div class="space-y-3">
                                                            @foreach($c->vehicles as $vehicle)
                                                                <div class="bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-2xl p-4 flex items-center justify-between group hover:border-[#FF5C1A]/30 transition-colors">
                                                                    <div class="flex items-center gap-3">
                                                                        <div class="h-10 w-10 rounded-xl bg-[rgba(255,255,255,0.03)] flex items-center justify-center shrink-0 border border-zinc-200 dark:border-white/5">
                                                                            <svg class="h-5 w-5 text-zinc-500 dark:text-zinc-400 group-hover:text-[#FF5C1A] transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" /></svg>
                                                                        </div>
                                                                        <div>
                                                                            <div class="text-sm font-bold text-zinc-900 dark:text-[#F0F2F7]">{{ $vehicle['brand'] }} {{ $vehicle['model'] }}</div>
                                                                            <div class="text-[10px] font-bold text-orange-400 mt-0.5 px-2 py-0.5 bg-orange-500/10 rounded-md inline-block border border-orange-500/20 tracking-widest">{{ $vehicle['license_plate'] }}</div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            </td>
                            <td class="px-4 py-4 text-center text-sm font-bold text-zinc-900 dark:text-white whitespace-nowrap">
                                {{ $c->bookings_count }}x
                            </td>
                            <td class="px-4 py-4 text-right text-sm font-black text-emerald-600 dark:text-[#4ade80] whitespace-nowrap">
                                Rp {{ number_format($c->total_spent, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-4 text-right">
                                <div class="flex items-center justify-end gap-2 flex-wrap">
                                    <button @click="previewOpen = true" class="text-xs font-bold text-blue-500 hover:text-blue-400 transition flex items-center gap-1 border-none bg-transparent cursor-pointer">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /></svg>
                                        Detail
                                    </button>

                                    <form action="{{ route('admin.crm.customers.suspend', $c->id) }}" method="POST" class="inline m-0">
                                        @csrf
                                        <button type="submit" x-data @click.prevent="$dispatch('open-confirm', { message: '{{ $c->is_suspended ? 'Aktifkan kembali pelanggan ini?' : 'Tangguhkan (suspend) pelanggan ini?' }}', form: $el.closest('form') })" class="text-xs font-bold {{ $c->is_suspended ? 'text-emerald-500 hover:text-emerald-400' : 'text-zinc-500 hover:text-zinc-500 dark:text-zinc-400' }}">
                                            {{ $c->is_suspended ? 'Aktifkan' : 'Suspend' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.crm.customers.destroy', $c->id) }}" method="POST" class="inline m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" x-data @click.prevent="$dispatch('open-confirm', { message: 'Apakah Anda yakin ingin menghapus permanen pelanggan ini?', form: $el.closest('form') })" class="text-xs font-bold text-red-500 hover:text-red-400">Hapus</button>
                                    </form>
                                </div>
                                
                                {{-- Preview Modal --}}
                                <template x-teleport="body">
                                    <div x-show="previewOpen" class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6 text-left" style="display: none;">
                                        <div x-show="previewOpen" x-transition.opacity class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="previewOpen = false"></div>
                                    
                                    <div x-show="previewOpen" x-transition.scale.origin.bottom class="relative w-full max-w-md overflow-hidden rounded-[24px] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] bg-white dark:bg-[#0D1018] shadow-[0_20px_40px_rgba(0,0,0,0.5)] z-10 max-h-[90vh] flex flex-col">
                                        
                                        <div class="flex items-center justify-between p-5 border-b border-zinc-200 dark:border-white/5 shrink-0 bg-zinc-50 dark:bg-[#111520]">
                                            <div class="flex items-center gap-3">
                                                @if($c->avatar_url)
                                                    <img src="{{ $c->avatar_url }}" alt="{{ $c->name }}" referrerpolicy="no-referrer" class="h-10 w-10 shrink-0 rounded-2xl object-cover border border-zinc-100 dark:border-white/5 shadow-sm">
                                                @else
                                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] text-xs font-bold text-zinc-900 dark:text-white shadow-sm">
                                                        {{ $c->initials() }}
                                                    </div>
                                                @endif
                                                <div>
                                                    <h3 class="text-sm font-bold text-zinc-900 dark:text-[#F0F2F7]">{{ $c->name }}</h3>
                                                    <div class="text-[11px] text-zinc-500 dark:text-[#7A8099]">{{ $c->email }}</div>
                                                </div>
                                            </div>
                                            <button @click="previewOpen = false" class="text-zinc-500 dark:text-[#7A8099] hover:text-[#FF5C1A] transition border-none bg-transparent cursor-pointer">
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </button>
                                        </div>

                                        <div class="flex-1 overflow-y-auto p-5 custom-scrollbar space-y-6">
                                            
                                            <div class="grid grid-cols-2 gap-4">
                                                <div class="bg-zinc-50 dark:bg-[#111520] rounded-2xl p-4 border border-zinc-200 dark:border-[rgba(255,255,255,0.07)]">
                                                    <div class="text-[10px] text-zinc-500 dark:text-[#7A8099] uppercase tracking-wider font-bold mb-1">Nama Pelanggan</div>
                                                    <div class="text-sm font-bold text-zinc-900 dark:text-[#F0F2F7]">{{ $c->name }}</div>
                                                </div>
                                                <div class="bg-zinc-50 dark:bg-[#111520] rounded-2xl p-4 border border-zinc-200 dark:border-[rgba(255,255,255,0.07)]">
                                                    <div class="text-[10px] text-zinc-500 dark:text-[#7A8099] uppercase tracking-wider font-bold mb-1">Tanggal Bergabung</div>
                                                    <div class="text-sm font-bold text-zinc-900 dark:text-[#F0F2F7]">{{ $c->created_at->format('d M Y') }}</div>
                                                </div>
                                                <div class="bg-zinc-50 dark:bg-[#111520] rounded-2xl p-4 border border-zinc-200 dark:border-[rgba(255,255,255,0.07)]">
                                                    <div class="text-[10px] text-zinc-500 dark:text-[#7A8099] uppercase tracking-wider font-bold mb-1">Nomor WhatsApp</div>
                                                    <div class="text-sm font-bold text-zinc-900 dark:text-[#F0F2F7]">{{ $c->phone ?? '-' }}</div>
                                                </div>
                                                <div class="bg-zinc-50 dark:bg-[#111520] rounded-2xl p-4 border border-zinc-200 dark:border-[rgba(255,255,255,0.07)]">
                                                    <div class="text-[10px] text-zinc-500 dark:text-[#7A8099] uppercase tracking-wider font-bold mb-1">Jumlah Kendaraan</div>
                                                    <div class="text-sm font-bold text-zinc-900 dark:text-[#F0F2F7]">{{ count($c->vehicles ?? []) }} Motor</div>
                                                </div>
                                                <div class="bg-zinc-50 dark:bg-[#111520] rounded-2xl p-4 border border-zinc-200 dark:border-[rgba(255,255,255,0.07)]">
                                                    <div class="text-[10px] text-zinc-500 dark:text-[#7A8099] uppercase tracking-wider font-bold mb-1">Total Booking</div>
                                                    <div class="text-sm font-bold text-zinc-900 dark:text-[#F0F2F7]">{{ $c->bookings_count }}x Kunjungan</div>
                                                </div>
                                                <div class="bg-zinc-50 dark:bg-[#111520] rounded-2xl p-4 border border-zinc-200 dark:border-[rgba(255,255,255,0.07)]">
                                                    <div class="text-[10px] text-zinc-500 dark:text-[#7A8099] uppercase tracking-wider font-bold mb-1">Transaksi Selesai</div>
                                                    <div class="text-sm font-bold text-zinc-900 dark:text-[#F0F2F7]">{{ $c->completed_transactions }}x Transaksi</div>
                                                </div>
                                                <div class="bg-zinc-50 dark:bg-[#111520] rounded-2xl p-4 border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] col-span-2 flex items-center justify-between">
                                                    <div class="text-[10px] text-zinc-500 dark:text-[#7A8099] uppercase tracking-wider font-bold">Total Nilai Transaksi</div>
                                                    <div class="text-lg font-black text-[#4ade80]">Rp {{ number_format($c->total_spent, 0, ',', '.') }}</div>
                                                </div>
                                            </div>

                                            {{-- Kelola Poin Section --}}
                                            <div x-data="{ mode: null }" class="bg-zinc-50 dark:bg-[#111520] rounded-2xl border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] p-4">
                                                <div class="flex items-center justify-between">
                                                    <div>
                                                        <div class="text-[10px] text-zinc-500 dark:text-[#7A8099] uppercase tracking-wider font-bold mb-1">Poin Reward Saat Ini</div>
                                                        <div class="text-lg font-black text-[#FF5C1A]">{{ number_format($c->points, 0, ',', '.') }} Poin</div>
                                                    </div>
                                                    <div class="flex items-center gap-2">
                                                        <button @click="mode = mode === 'add' ? null : 'add'" class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-500 hover:bg-emerald-500/20 text-xs font-bold px-3 py-1.5 rounded-lg transition-colors cursor-pointer">+ Tambah</button>
                                                        <button @click="mode = mode === 'deduct' ? null : 'deduct'" class="bg-red-500/10 border border-red-500/20 text-red-500 hover:bg-red-500/20 text-xs font-bold px-3 py-1.5 rounded-lg transition-colors cursor-pointer">- Kurangi</button>
                                                    </div>
                                                </div>
                                                
                                                <div x-show="mode === 'add'" x-collapse class="mt-4 pt-4 border-t border-zinc-100 dark:border-[rgba(255,255,255,0.05)]">
                                                    <form action="{{ route('admin.crm.customers.points.add', $c->id) }}" method="POST" class="flex items-end gap-2">
                                                        @csrf
                                                        <div class="flex-1">
                                                            <input type="number" name="points" min="1" required placeholder="Jml Poin" class="w-full bg-white dark:bg-[#0D1018] border border-zinc-300 dark:border-[rgba(255,255,255,0.1)] text-zinc-900 dark:text-white text-xs rounded-lg px-3 py-2 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none">
                                                        </div>
                                                        <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold px-4 py-2 rounded-lg transition-colors border-none cursor-pointer shadow-sm">Simpan</button>
                                                    </form>
                                                </div>

                                                <div x-show="mode === 'deduct'" x-collapse class="mt-4 pt-4 border-t border-zinc-100 dark:border-[rgba(255,255,255,0.05)]">
                                                    <form action="{{ route('admin.crm.customers.points.deduct', $c->id) }}" method="POST" class="flex items-end gap-2">
                                                        @csrf
                                                        <div class="flex-1">
                                                            <input type="number" name="points" min="1" max="{{ $c->points }}" required placeholder="Jml Poin" class="w-full bg-white dark:bg-[#0D1018] border border-zinc-300 dark:border-[rgba(255,255,255,0.1)] text-zinc-900 dark:text-white text-xs rounded-lg px-3 py-2 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">
                                                        </div>
                                                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-xs font-bold px-4 py-2 rounded-lg transition-colors border-none cursor-pointer shadow-sm">Simpan</button>
                                                    </form>
                                                </div>
                                            </div>

                                            <div>
                                                <div class="flex items-center justify-between mb-3">
                                                    <h4 class="text-[11px] font-bold text-zinc-500 dark:text-[#7A8099] uppercase tracking-wider">Detail Kendaraan Terdaftar</h4>
                                                </div>
                                                @if(empty($c->vehicles))
                                                    <div class="bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-2xl p-4 text-center">
                                                        <div class="text-[11px] text-zinc-500 dark:text-[#7A8099]">Belum ada kendaraan yang didaftarkan</div>
                                                    </div>
                                                @else
                                                    <div class="space-y-3">
                                                        @foreach($c->vehicles as $vehicle)
                                                            <div class="bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-2xl p-4 flex items-center justify-between group hover:border-[#FF5C1A]/30 transition-colors">
                                                                <div class="flex items-center gap-3">
                                                                    <div class="h-10 w-10 rounded-xl bg-[rgba(255,255,255,0.03)] flex items-center justify-center shrink-0 border border-zinc-200 dark:border-white/5">
                                                                        <svg class="h-5 w-5 text-zinc-500 dark:text-zinc-400 group-hover:text-[#FF5C1A] transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" /></svg>
                                                                    </div>
                                                                    <div>
                                                                        <div class="text-sm font-bold text-zinc-900 dark:text-[#F0F2F7]">{{ $vehicle['brand'] }} {{ $vehicle['model'] }}</div>
                                                                        <div class="text-[10px] font-bold text-orange-400 mt-0.5 px-2 py-0.5 bg-orange-500/10 rounded-md inline-block border border-orange-500/20 tracking-widest">{{ $vehicle['license_plate'] }}</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-zinc-450 dark:text-zinc-600">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <svg class="h-8 w-8 text-zinc-600 dark:text-zinc-300 dark:text-zinc-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.109A2.31 2.31 0 0 1 12.69 21.5a2.31 2.31 0 0 1-2.31-2.263v-.11a9.308 9.308 0 0 0-2.622-.372 9.325 9.325 0 0 0-4.122.951 4.125 4.125 0 0 0 7.533 2.493M10.5 19.128v-.003c0-1.113.285-2.16.786-3.07M11.25 15.6a8.25 8.25 0 1 1 1.5 0M9.55 12.6h.008v.008H9.55v-.008Zm0-.008a.6.6 0 1 1 0 1.2.6.6 0 0 1 0-1.2Zm3 0h.008v.008h-.008v-.008Zm0-.008a.6.6 0 1 1 0 1.2.6.6 0 0 1 0-1.2Z" />
                                    </svg>
                                    <span class="text-sm font-semibold">Belum ada data pelanggan terdaftar</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile View --}}
        <div class="block md:hidden divide-y divide-zinc-150/80 dark:divide-zinc-800/60">
            @forelse($customers as $c)
                <div x-data="{ previewOpen: false }" class="p-4 flex flex-col gap-3 hover:bg-zinc-50/50 dark:hover:bg-zinc-50 dark:bg-zinc-850/10 transition-colors">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            @if($c->avatar_url)
                                <img src="{{ $c->avatar_url }}" alt="{{ $c->name }}" referrerpolicy="no-referrer" class="h-10 w-10 shrink-0 rounded-xl object-cover border border-zinc-100 dark:border-white/5 shadow-sm">
                            @else
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] text-xs font-black text-zinc-900 dark:text-white shadow-sm">
                                    {{ $c->initials() }}
                                </div>
                            @endif
                            <div class="min-w-0">
                                <div class="font-extrabold text-sm text-zinc-900 dark:text-white truncate">{{ $c->name }}</div>
                                <div class="text-[10px] text-zinc-550 dark:text-zinc-400">Sejak {{ $c->created_at->format('d M Y') }}</div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-xs font-bold text-[#FF5C1A]">{{ $c->bookings_count }}x Kunjungan</div>
                        </div>
                    </div>
                    
                    <div class="space-y-1 bg-zinc-50 dark:bg-white/[0.02] p-2.5 rounded-xl border border-zinc-100 dark:border-white/5 flex items-center justify-between">
                        <div>
                            <div class="text-xs text-zinc-550 dark:text-zinc-400 font-medium">
                                <span class="font-semibold text-zinc-700 dark:text-zinc-300">Email:</span> {{ $c->email }}
                            </div>
                            <div class="text-xs text-zinc-550 dark:text-zinc-400 font-medium">
                                <span class="font-semibold text-zinc-700 dark:text-zinc-300">Telp:</span> {{ $c->phone ?? '-' }}
                            </div>
                        </div>
                        <div class="text-right flex flex-col items-end gap-1">
                            <div class="text-[11px] font-bold text-zinc-900 dark:text-white">{{ count($c->vehicles) }} Kendaraan</div>
                            <button @click="previewOpen = true" class="text-[10px] font-bold uppercase tracking-wider text-[#FF5C1A] hover:text-[#FF7A3D] transition border-none bg-transparent cursor-pointer p-0">Preview Data</button>
                        </div>
                    </div>

                    {{-- Mobile Preview Modal --}}
                    <div x-show="previewOpen" class="fixed inset-0 z-[100] flex items-center justify-center p-4 text-left" style="display: none;">
                        <div x-show="previewOpen" x-transition.opacity class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="previewOpen = false"></div>
                        
                        <div x-show="previewOpen" x-transition.scale.origin.bottom class="relative w-full max-w-md overflow-hidden rounded-[24px] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] bg-white dark:bg-[#0D1018] shadow-[0_20px_40px_rgba(0,0,0,0.5)] z-10 max-h-[90vh] flex flex-col">
                            
                            <div class="flex items-center justify-between p-5 border-b border-zinc-200 dark:border-white/5 shrink-0 bg-zinc-50 dark:bg-[#111520]">
                                <div class="flex items-center gap-3">
                                    @if($c->avatar_url)
                                        <img src="{{ $c->avatar_url }}" alt="{{ $c->name }}" referrerpolicy="no-referrer" class="h-10 w-10 shrink-0 rounded-2xl object-cover border border-zinc-100 dark:border-white/5 shadow-sm">
                                    @else
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] text-xs font-bold text-zinc-900 dark:text-white shadow-sm">
                                            {{ $c->initials() }}
                                        </div>
                                    @endif
                                    <div>
                                        <h3 class="text-sm font-bold text-zinc-900 dark:text-[#F0F2F7]">{{ $c->name }}</h3>
                                        <div class="text-[11px] text-zinc-500 dark:text-[#7A8099]">{{ $c->email }}</div>
                                    </div>
                                </div>
                                <button @click="previewOpen = false" class="text-zinc-500 dark:text-[#7A8099] hover:text-[#FF5C1A] transition border-none bg-transparent cursor-pointer p-0">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>

                            <div class="flex-1 overflow-y-auto p-5 custom-scrollbar space-y-6">
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="bg-zinc-50 dark:bg-[#111520] rounded-2xl p-4 border border-zinc-200 dark:border-[rgba(255,255,255,0.07)]">
                                        <div class="text-[10px] text-zinc-500 dark:text-[#7A8099] uppercase tracking-wider font-bold mb-1">Kunjungan</div>
                                        <div class="text-xl font-black text-zinc-900 dark:text-[#F0F2F7]">{{ $c->bookings_count }}x</div>
                                    </div>
                                    <div class="bg-zinc-50 dark:bg-[#111520] rounded-2xl p-4 border border-zinc-200 dark:border-[rgba(255,255,255,0.07)]">
                                        <div class="text-[10px] text-zinc-500 dark:text-[#7A8099] uppercase tracking-wider font-bold mb-1">Transaksi</div>
                                        <div class="text-lg font-black text-[#4ade80]">Rp {{ number_format($c->total_spent, 0, ',', '.') }}</div>
                                    </div>
                                </div>

                                {{-- Kelola Poin Section --}}
                                <div x-data="{ mode: null }" class="bg-zinc-50 dark:bg-[#111520] rounded-2xl border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] p-4">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <div class="text-[10px] text-zinc-500 dark:text-[#7A8099] uppercase tracking-wider font-bold mb-1">Poin Saat Ini</div>
                                            <div class="text-lg font-black text-[#FF5C1A]">{{ number_format($c->points, 0, ',', '.') }}</div>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <button @click="mode = mode === 'add' ? null : 'add'" class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-500 hover:bg-emerald-500/20 text-[11px] font-bold px-2 py-1.5 rounded-lg transition-colors border-none cursor-pointer">+ Tambah</button>
                                            <button @click="mode = mode === 'deduct' ? null : 'deduct'" class="bg-red-500/10 border border-red-500/20 text-red-500 hover:bg-red-500/20 text-[11px] font-bold px-2 py-1.5 rounded-lg transition-colors border-none cursor-pointer">- Kurangi</button>
                                        </div>
                                    </div>
                                    
                                    <div x-show="mode === 'add'" x-collapse class="mt-4 pt-4 border-t border-zinc-100 dark:border-[rgba(255,255,255,0.05)]">
                                        <form action="{{ route('admin.crm.customers.points.add', $c->id) }}" method="POST" class="flex items-end gap-2">
                                            @csrf
                                            <div class="flex-1">
                                                <input type="number" name="points" min="1" required placeholder="Jml Poin" class="w-full bg-white dark:bg-[#0D1018] border border-zinc-300 dark:border-[rgba(255,255,255,0.1)] text-zinc-900 dark:text-white text-xs rounded-lg px-3 py-2 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none">
                                            </div>
                                            <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold px-4 py-2 rounded-lg transition-colors border-none cursor-pointer shadow-sm">Simpan</button>
                                        </form>
                                    </div>

                                    <div x-show="mode === 'deduct'" x-collapse class="mt-4 pt-4 border-t border-zinc-100 dark:border-[rgba(255,255,255,0.05)]">
                                        <form action="{{ route('admin.crm.customers.points.deduct', $c->id) }}" method="POST" class="flex items-end gap-2">
                                            @csrf
                                            <div class="flex-1">
                                                <input type="number" name="points" min="1" max="{{ $c->points }}" required placeholder="Jml Poin" class="w-full bg-white dark:bg-[#0D1018] border border-zinc-300 dark:border-[rgba(255,255,255,0.1)] text-zinc-900 dark:text-white text-xs rounded-lg px-3 py-2 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">
                                            </div>
                                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-xs font-bold px-4 py-2 rounded-lg transition-colors border-none cursor-pointer shadow-sm">Simpan</button>
                                        </form>
                                    </div>
                                </div>

                                <div>
                                    <div class="flex items-center justify-between mb-3">
                                        <h4 class="text-[11px] font-bold text-zinc-500 dark:text-[#7A8099] uppercase tracking-wider">Kendaraan Terdaftar ({{ count($c->vehicles ?? []) }})</h4>
                                    </div>
                                    @if(empty($c->vehicles))
                                        <div class="bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-2xl p-4 text-center">
                                            <div class="text-[11px] text-zinc-500 dark:text-[#7A8099]">Belum ada kendaraan terdaftar</div>
                                        </div>
                                    @else
                                        <div class="space-y-3">
                                            @foreach($c->vehicles as $vehicle)
                                                <div class="bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-2xl p-4 flex items-center justify-between group hover:border-[#FF5C1A]/30 transition-colors">
                                                    <div class="flex items-center gap-3">
                                                        <div class="h-10 w-10 rounded-xl bg-[rgba(255,255,255,0.03)] flex items-center justify-center shrink-0 border border-zinc-200 dark:border-white/5">
                                                            <svg class="h-5 w-5 text-zinc-500 dark:text-zinc-400 group-hover:text-[#FF5C1A] transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" /></svg>
                                                        </div>
                                                        <div>
                                                            <div class="text-sm font-bold text-zinc-900 dark:text-[#F0F2F7]">{{ $vehicle['brand'] }} {{ $vehicle['model'] }}</div>
                                                            <div class="text-[10px] font-bold text-orange-400 mt-0.5 px-2 py-0.5 bg-orange-500/10 rounded-md inline-block border border-orange-500/20 tracking-widest">{{ $vehicle['license_plate'] }}</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between border-t border-dashed border-zinc-150/70 dark:border-zinc-800/80 pt-2.5 mt-0.5">
                        <div class="text-[11px] font-bold text-zinc-500 dark:text-zinc-400 dark:text-zinc-500 uppercase tracking-wider">Total Belanja</div>
                        <div class="text-sm font-black text-emerald-600 dark:text-[#4ade80]">
                            Rp {{ number_format($c->total_spent, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="flex items-center justify-end gap-3 pt-2">
                        <form action="{{ route('admin.crm.customers.suspend', $c->id) }}" method="POST" class="inline m-0">
                            @csrf
                            <button type="submit" x-data @click.prevent="$dispatch('open-confirm', { message: '{{ $c->is_suspended ? 'Aktifkan kembali pelanggan ini?' : 'Tangguhkan pelanggan ini?' }}', form: $el.closest('form') })" class="shrink-0 text-xs font-black {{ $c->is_suspended ? 'text-emerald-500 hover:text-emerald-400' : 'text-zinc-500 hover:text-zinc-500 dark:text-zinc-400' }}">
                                {{ $c->is_suspended ? 'Aktifkan' : 'Suspend' }}
                            </button>
                        </form>
                        <form action="{{ route('admin.crm.customers.destroy', $c->id) }}" method="POST" class="inline m-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" x-data @click.prevent="$dispatch('open-confirm', { message: 'Hapus permanen pelanggan ini?', form: $el.closest('form') })" class="shrink-0 text-xs font-black text-red-500 hover:text-red-400">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-zinc-450 dark:text-zinc-650">
                    Belum ada data pelanggan terdaftar
                </div>
            @endforelse
        </div>
    </div>
</div>
