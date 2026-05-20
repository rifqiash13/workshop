<div class="space-y-6" x-data="{ chatMessage: '' }">

    {{-- Top Bar --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.bookings') }}" class="text-zinc-400 hover:text-orange-500 transition-colors">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h2 class="font-bold text-zinc-900 dark:text-white">{{ $booking->booking_code }}</h2>
                <p class="text-xs text-zinc-500">{{ $booking->created_at->locale('id')->translatedFormat('d M Y, H:i') }}</p>
            </div>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('bookings.invoice', $booking->booking_code) }}?print=true" target="_blank" class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-bold text-zinc-700 bg-zinc-50 border border-zinc-200 hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-700 rounded-xl transition-colors">
                <svg class="w-4 h-4 text-zinc-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318-4.171a3 3 0 0 0 0-5.658L12 5.072 6.34 8.171a3 3 0 0 0 0 5.658m11.318-4.171V13.5a2.25 2.25 0 0 1-2.25 2.25h-6.75a2.25 2.25 0 0 1-2.25-2.25V9.75m11.318-4.171a10.292 10.292 0 0 0-11.318 0M12 31c.24.03.48.062.72.096" />
                </svg>
                Cetak Struk
            </a>
            <a href="{{ route('admin.messages', ['booking' => $booking->id]) }}" class="px-4 py-2 text-sm font-bold text-orange-600 bg-orange-50 hover:bg-orange-100 rounded-xl transition-colors">Pesan</a>
            @if($booking->status === 'pending')
                <form method="POST" action="{{ route('admin.bookings.confirm', $booking) }}">
                    @csrf
                    <button class="px-4 py-2 text-sm font-bold text-white bg-blue-500 hover:bg-blue-600 rounded-xl transition-colors">Konfirmasi Booking</button>
                </form>
            @endif
            @if(!in_array($booking->status, ['completed','cancelled','delivered']))
                <form method="POST" action="{{ route('admin.bookings.complete', $booking) }}">
                    @csrf
                    <button class="px-4 py-2 text-sm font-bold text-white bg-emerald-500 hover:bg-emerald-600 rounded-xl transition-colors">Tandai Selesai</button>
                </form>
            @endif
            @if(!in_array($booking->status, ['completed','cancelled']))
                <button onclick="document.getElementById('cancelModal').classList.remove('hidden')" class="px-4 py-2 text-sm font-bold text-red-600 border border-red-200 hover:bg-red-50 rounded-xl transition-colors">Batalkan</button>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        {{-- Left Column --}}
        <div class="xl:col-span-2 space-y-6">

            {{-- Status Progress --}}
            <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-zinc-900 dark:text-white">Progress Service</h3>
                    <span class="text-xs font-bold px-3 py-1 rounded-full text-white" style="background:{{ $booking->status_color }}">
                        {{ $booking->status_label }}
                    </span>
                </div>
                <div class="h-3 w-full bg-zinc-100 dark:bg-zinc-800 rounded-full overflow-hidden">
                    <div class="h-full rounded-full transition-all duration-500" style="width:{{ $booking->status_percentage }}%;background:{{ $booking->status_color }}"></div>
                </div>
                <div class="mt-2 text-right text-xs font-semibold text-zinc-500">{{ $booking->status_percentage }}%</div>

                {{-- Update Status Form --}}
                <form method="POST" action="{{ route('admin.bookings.update_status', $booking) }}" enctype="multipart/form-data" class="mt-6 pt-6 border-t border-zinc-100 dark:border-zinc-800 space-y-4">
                    @csrf
                    <p class="text-sm font-bold text-zinc-700 dark:text-zinc-300">Update Status</p>
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1">Status Baru</label>
                            <div class="relative w-full">
                                <select name="status" required class="w-full appearance-none px-4 py-2.5 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white pr-10">
                                    <option value="confirmed" {{ $booking->status === 'confirmed' ? 'selected' : '' }}>Dikonfirmasi</option>
                                    
                                    @if($booking->pickup_delivery && in_array($booking->pickup_type, ['both', 'pickup']))
                                        <option value="vehicle_picked_up" {{ $booking->status === 'vehicle_picked_up' ? 'selected' : '' }}>motor sudah di jemput</option>
                                    @endif
                                    
                                    <option value="in_progress" {{ $booking->status === 'in_progress' ? 'selected' : '' }}>sedang dikerjakan</option>
                                    
                                    @if($booking->pickup_delivery && in_array($booking->pickup_type, ['both', 'delivery']))
                                        <option value="delivery_on_the_way" {{ $booking->status === 'delivery_on_the_way' ? 'selected' : '' }}>Dalam Pengantaran</option>
                                    @endif
                                    
                                    <option value="completed" {{ $booking->status === 'completed' ? 'selected' : '' }}>Selesai</option>

                                    {{-- Fallback options if current status is legacy / removed --}}
                                    @if(!in_array($booking->status, ['confirmed', 'vehicle_picked_up', 'in_progress', 'delivery_on_the_way', 'completed']))
                                        <option value="{{ $booking->status }}" selected>{{ $booking->status_label }}</option>
                                    @endif
                                </select>
                                <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-zinc-450 dark:text-zinc-500">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1">Catatan</label>
                        <textarea name="description" rows="2" placeholder="Tuliskan catatan perkembangan perbaikan..." class="w-full px-3 py-2.5 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white resize-none"></textarea>
                    </div>
                    <button type="submit" class="px-5 py-2.5 bg-orange-500 hover:bg-orange-600 text-white rounded-xl text-sm font-bold transition-colors">Perbarui Status</button>
                </form>
            </div>

            {{-- Assign Mechanic --}}
            <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                <h3 class="font-bold text-zinc-900 dark:text-white mb-4">Penugasan Montir</h3>
                @if($booking->mechanic)
                    <div class="flex items-center gap-3 mb-4 p-3 bg-orange-50 dark:bg-orange-900/20 rounded-xl">
                        <div class="w-10 h-10 rounded-full bg-orange-500 flex items-center justify-center text-white font-bold">
                            {{ substr($booking->mechanic->name, 0, 1) }}
                        </div>
                        <div>
                            <div class="font-bold text-zinc-900 dark:text-white">{{ $booking->mechanic->name }}</div>
                            <div class="text-xs text-zinc-500">{{ $booking->mechanic->specialization ?? 'Montir Umum' }}</div>
                        </div>
                    </div>
                @endif
                <form method="POST" action="{{ route('admin.bookings.assign_mechanic', $booking) }}" class="flex gap-3">
                    @csrf
                    <div class="relative flex-1">
                        <select name="mechanic_id" required class="w-full appearance-none px-4 py-2.5 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white pr-10">
                            <option value="">-- Pilih Montir --</option>
                            @foreach($mechanics as $mechanic)
                                <option value="{{ $mechanic->id }}" {{ $booking->mechanic_id === $mechanic->id ? 'selected' : '' }}>
                                    {{ $mechanic->name }}{{ $mechanic->specialization ? ' — '.$mechanic->specialization : '' }}
                                </option>
                            @endforeach
                        </select>
                        <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-zinc-450 dark:text-zinc-500">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </span>
                    </div>
                    <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-orange-500 text-white rounded-xl text-sm font-bold transition-colors whitespace-nowrap">Tugaskan</button>
                </form>
            </div>

            {{-- Add Sparepart & Photo (Only when In Progress) --}}
            @if($booking->status === 'in_progress')
            <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                <h3 class="font-bold text-zinc-900 dark:text-white mb-4">Update Pekerjaan, Layanan & Sparepart</h3>
                <form method="POST" action="{{ route('admin.bookings.add_sparepart', $booking) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    
                    {{-- Select Service (Optional) --}}
                    <div>
                        <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1">Pilih Layanan Tambahan (Opsional)</label>
                        <div class="relative">
                            <select name="service_id" class="w-full appearance-none px-4 py-2.5 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white pr-10">
                                <option value="">-- Pilih Layanan Tambahan --</option>
                                @foreach($services as $svc)
                                    <option value="{{ $svc->id }}">{{ $svc->name }} — Rp {{ number_format($svc->price,0,',','.') }}</option>
                                @endforeach
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-zinc-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </div>
                        </div>
                    </div>

                    {{-- Select Sparepart (Optional) --}}
                    <div class="flex flex-col sm:flex-row gap-3">
                        <div class="flex-1">
                            <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1">Pilih Sparepart Tambahan (Opsional)</label>
                            <div class="relative">
                                <select name="sparepart_id" class="w-full appearance-none px-4 py-2.5 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white pr-10">
                                    <option value="">-- Pilih Sparepart --</option>
                                    @foreach($spareparts as $sp)
                                        <option value="{{ $sp->id }}">{{ $sp->name }} — Rp {{ number_format($sp->price,0,',','.') }} (Stok: {{ $sp->stock }})</option>
                                    @endforeach
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-zinc-400">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </div>
                            </div>
                        </div>
                        <div class="sm:w-24">
                            <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1">Jumlah</label>
                            <input type="number" name="quantity" min="1" value="1" class="w-full px-3 py-2.5 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white text-center">
                        </div>
                    </div>

                    {{-- Foto Bukti --}}
                    <div>
                        <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1">Foto Bukti</label>
                        <input type="file" name="photos[]" multiple accept="image/*" class="w-full px-3 py-2 bg-zinc-50 border border-zinc-200 rounded-xl text-sm dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
                    </div>

                    {{-- Catatan Pekerjaan --}}
                    <div>
                        <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1">Catatan Pekerjaan</label>
                        <textarea name="work_notes" rows="2" placeholder="Detail penambahan layanan atau sparepart..." class="w-full px-3 py-2.5 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white resize-none"></textarea>
                    </div>

                    <button type="submit" class="w-full px-5 py-2.5 bg-slate-900 hover:bg-orange-500 text-white rounded-xl text-sm font-bold transition-colors whitespace-nowrap">Simpan Update</button>
                </form>
            </div>
            @endif

            {{-- Tracking Timeline --}}
            <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                <h3 class="font-bold text-orange-500 mb-6">Riwayat Status</h3>
                <div class="relative pl-4">
                    @php
                        $filteredTracking = $booking->trackingHistory->filter(function($track) use ($booking) {
                            if (!$booking->pickup_delivery) {
                                return !in_array($track->status, [
                                    'pickup_on_the_way', 
                                    'vehicle_picked_up', 
                                    'delivery_on_the_way', 
                                    'delivered', 
                                    'checking', 
                                    'waiting_sparepart', 
                                    'almost_done'
                                ]);
                            }
                            return true;
                        });
                    @endphp
                    @forelse($filteredTracking->values() as $idx => $track)
                    <div class="relative pb-8 last:pb-0">
                        @if($idx < $filteredTracking->count() - 1)
                            <div class="absolute left-[-9px] top-5 bottom-0 w-0.5 bg-zinc-200 dark:bg-zinc-700"></div>
                        @endif
                        <div class="absolute left-[-15px] top-1 h-3 w-3 rounded-full {{ $idx === 0 ? 'bg-orange-500 ring-2 ring-orange-200' : 'bg-zinc-300 dark:bg-zinc-600' }}"></div>
                        <div class="ml-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="font-bold text-sm text-zinc-900 dark:text-white">{{ $track->status_label }}</span>
                                <span class="text-xs text-zinc-400 bg-zinc-50 dark:bg-zinc-800 px-2 py-0.5 rounded-md">{{ $track->created_at->locale('id')->translatedFormat('d M Y, H:i') }}</span>
                            </div>
                            @if($track->description)
                                <p class="text-sm text-zinc-500 mt-1">{{ $track->description }}</p>
                            @endif
                            <p class="text-xs text-zinc-400 mt-1">oleh: {{ $track->updated_by }}</p>
                            @if($track->photos)
                                <div class="flex flex-wrap gap-2 mt-2">
                                    @foreach($track->photos as $photo)
                                        <a href="{{ Storage::url($photo) }}" target="_blank">
                                            <img src="{{ Storage::url($photo) }}" class="h-16 w-16 object-cover rounded-lg border border-zinc-200 hover:opacity-80 transition-opacity">
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                    @empty
                        <p class="text-sm text-zinc-400 italic">Belum ada riwayat status.</p>
                    @endforelse
                </div>
            </div>

        </div>

        {{-- Right Column --}}
        <div class="space-y-6">

            {{-- Customer & Vehicle Info --}}
            <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                <h3 class="font-bold text-orange-500 mb-4">Info Pelanggan & Kendaraan</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between"><span class="text-zinc-500">Nama</span><span class="font-semibold dark:text-white">{{ $booking->user->name }}</span></div>
                    <div class="flex justify-between"><span class="text-zinc-500">Telp</span><span class="font-semibold dark:text-white">{{ $booking->user->phone ?? '-' }}</span></div>
                    <div class="flex justify-between"><span class="text-zinc-500">Loyalty Poin</span><span class="font-bold text-[#FF5C1A]">{{ number_format($booking->user->points ?? 0) }} Poin</span></div>
                    <div class="border-t border-zinc-100 dark:border-zinc-800 my-2"></div>
                    <div class="flex justify-between"><span class="text-zinc-500">Motor</span><span class="font-semibold dark:text-white">{{ $booking->vehicle_brand }} {{ $booking->vehicle_type }}</span></div>
                    <div class="flex justify-between"><span class="text-zinc-500">Tahun</span><span class="font-semibold dark:text-white">{{ $booking->vehicle_year ?? '-' }}</span></div>
                    <div class="flex justify-between"><span class="text-zinc-500">Plat</span><span class="font-semibold uppercase dark:text-white">{{ $booking->license_plate }}</span></div>
                    <div class="border-t border-zinc-100 dark:border-zinc-800 my-2"></div>
                    <div class="flex justify-between"><span class="text-zinc-500">Jadwal</span><span class="font-semibold dark:text-white">{{ $booking->booking_date->locale('id')->translatedFormat('d M Y') }}</span></div>
                    <div class="flex justify-between"><span class="text-zinc-500">Jam</span><span class="font-semibold dark:text-white">{{ \Carbon\Carbon::parse($booking->booking_time)->format('H:i') }} WIB</span></div>
                    @if($booking->pickup_delivery)
                        <div class="flex justify-between"><span class="text-zinc-500">Jemput</span><span class="font-semibold text-orange-500">{{ $booking->pickup_type === 'both' ? 'Antar + Jemput' : 'Jemput Saja' }}</span></div>
                        <div class="flex justify-between"><span class="text-zinc-500">Jarak</span><span class="font-semibold dark:text-white">{{ $booking->pickup_distance_km }} KM</span></div>
                    @endif
                </div>
                @if($booking->complaint)
                    <div class="mt-4 pt-4 border-t border-zinc-100 dark:border-zinc-800">
                        <p class="text-xs font-bold text-zinc-500 mb-1">Keluhan</p>
                        <p class="text-sm text-zinc-700 dark:text-zinc-300">{{ $booking->complaint }}</p>
                    </div>
                @endif
            </div>

            {{-- Cost Breakdown --}}
            <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                <h3 class="font-bold text-orange-500 mb-4">Rincian Biaya</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between"><span class="text-zinc-500">Layanan</span><span class="font-semibold dark:text-white">Rp {{ number_format($booking->service_total,0,',','.') }}</span></div>
                    @foreach($booking->services as $svc)
                        <div class="flex justify-between pl-3 text-xs text-zinc-400">
                            <span>↳ {{ $svc->name }}</span><span>Rp {{ number_format($svc->pivot->price,0,',','.') }}</span>
                        </div>
                    @endforeach
                    <div class="flex justify-between pt-2 border-t border-zinc-100 dark:border-zinc-800"><span class="text-zinc-500">Sparepart</span><span class="font-semibold dark:text-white">Rp {{ number_format($booking->sparepart_total,0,',','.') }}</span></div>
                    @foreach($booking->spareparts as $sp)
                        <div class="flex justify-between pl-3 text-xs text-zinc-400">
                            <span>↳ {{ $sp->name }} (x{{ $sp->pivot->quantity }})</span><span>Rp {{ number_format($sp->pivot->subtotal,0,',','.') }}</span>
                        </div>
                    @endforeach
                    @if($booking->pickup_delivery)
                        <div class="flex justify-between pt-2 border-t border-zinc-100 dark:border-zinc-800"><span class="text-zinc-500">Antar Jemput</span><span class="font-semibold dark:text-white">Rp {{ number_format($booking->pickup_total_cost,0,',','.') }}</span></div>
                    @endif
                    <div class="flex justify-between pt-2 border-t border-zinc-100 dark:border-zinc-800">
                        <span class="text-zinc-500">Poin Diperoleh</span>
                        <span class="font-bold text-[#FF5C1A]">+{{ number_format(floor(($booking->service_total ?? 0)/1000) + floor(($booking->sparepart_total ?? 0)/2000)) }} Poin</span>
                    </div>
                    <div class="flex justify-between pt-3 border-t-2 border-orange-200 dark:border-orange-900">
                        <span class="font-black text-zinc-900 dark:text-white">TOTAL</span>
                        <span class="font-black text-lg text-orange-500">Rp {{ number_format($booking->grand_total,0,',','.') }}</span>
                    </div>
                </div>
            </div>

            {{-- Live Chat Removed. Handled in new Messages interface. --}}

        </div>
    </div>
</div>

{{-- Cancel Modal --}}
<div id="cancelModal" class="hidden fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-zinc-900 rounded-2xl p-6 w-full max-w-md shadow-2xl">
        <h3 class="font-bold text-zinc-900 dark:text-white mb-2">Batalkan Booking</h3>
        <p class="text-sm text-zinc-500 mb-4">Tuliskan alasan pembatalan (opsional):</p>
        <form method="POST" action="{{ route('admin.bookings.cancel', $booking) }}">
            @csrf
            <textarea name="reason" rows="3" placeholder="Alasan pembatalan..." class="w-full px-3 py-2.5 bg-zinc-50 border border-zinc-200 rounded-xl text-sm mb-4 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white resize-none"></textarea>
            <div class="flex gap-3">
                <button type="button" onclick="document.getElementById('cancelModal').classList.add('hidden')" class="flex-1 px-4 py-2.5 border border-zinc-200 text-zinc-600 rounded-xl text-sm font-semibold hover:bg-zinc-50 transition-colors">Tutup</button>
                <button type="submit" class="flex-1 px-4 py-2.5 bg-red-500 hover:bg-red-600 text-white rounded-xl text-sm font-bold transition-colors">Batalkan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
@endpush
