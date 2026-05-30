<div class="space-y-6" x-data="{ chatMessage: '' }">

    {{-- Top Bar --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.bookings') }}" class="text-zinc-500 dark:text-zinc-400 hover:text-orange-500 transition-colors">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h2 class="font-bold text-zinc-900 dark:text-white">{{ $booking->booking_code }}</h2>
                <p class="text-xs text-zinc-500">{{ $booking->created_at->locale('id')->translatedFormat('d M Y, H:i') }}</p>
            </div>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('bookings.invoice', $booking->booking_code) }}?print=true" target="_blank" class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-bold text-zinc-700 bg-zinc-50 dark:bg-[#111520] border-zinc-200 dark:border-white/5 hover:bg-zinc-100    :bg-zinc-700 rounded-xl transition-colors">
                <svg class="w-4 h-4 text-zinc-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318-4.171a3 3 0 0 0 0-5.658L12 5.072 6.34 8.171a3 3 0 0 0 0 5.658m11.318-4.171V13.5a2.25 2.25 0 0 1-2.25 2.25h-6.75a2.25 2.25 0 0 1-2.25-2.25V9.75m11.318-4.171a10.292 10.292 0 0 0-11.318 0M12 31c.24.03.48.062.72.096" />
                </svg>
                Cetak Struk
            </a>
            <a href="{{ route('admin.messages', ['booking' => $booking->id]) }}" class="px-4 py-2 text-sm font-bold text-orange-600 bg-orange-50 hover:bg-orange-100 rounded-xl transition-colors">Pesan</a>
            @if($booking->status === 'pending')
                <form method="POST" action="{{ route('admin.bookings.confirm', $booking) }}">
                    @csrf
                    <button class="px-4 py-2 text-sm font-bold text-zinc-900 dark:text-white bg-blue-500 hover:bg-blue-600 rounded-xl transition-colors">Konfirmasi Booking</button>
                </form>
            @endif
            @if(!in_array($booking->status, ['completed','cancelled','delivered']))
                <form method="POST" action="{{ route('admin.bookings.complete', $booking) }}">
                    @csrf
                    <button class="px-4 py-2 text-sm font-bold text-zinc-900 dark:text-white bg-emerald-500 hover:bg-emerald-600 rounded-xl transition-colors">Tandai Selesai</button>
                </form>
            @endif
            @if(!in_array($booking->status, ['completed','cancelled']))
                <button onclick="document.getElementById('cancelModal').classList.remove('hidden')" class="px-4 py-2 text-sm font-bold text-red-600 border border-red-200 hover:bg-red-50 rounded-xl transition-colors">Batalkan</button>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-4 gap-6">

        {{-- Left Column --}}
        <div class="xl:col-span-3 space-y-6">

            {{-- Status Progress --}}
            <div class="rounded-2xl border border-zinc-200 dark:border-white/5 bg-white dark:bg-[#0D1018] p-6 shadow-lg">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-zinc-900 dark:text-white">Progress Service</h3>
                    <span class="text-xs font-bold px-3 py-1 rounded-full text-zinc-900 dark:text-white" style="background:{{ $booking->status_color }}">
                        {{ $booking->status_label }}
                    </span>
                </div>
                <div class="h-3 w-full bg-zinc-50 dark:bg-[#111520] rounded-full overflow-hidden">
                    <div class="h-full rounded-full transition-all duration-500" style="width:{{ $booking->status_percentage }}%;background:{{ $booking->status_color }}"></div>
                </div>
                <div class="mt-2 text-right text-xs font-semibold text-zinc-500">{{ $booking->status_percentage }}%</div>

                {{-- Update Status Form --}}
                <form method="POST" action="{{ route('admin.bookings.update_status', $booking) }}" enctype="multipart/form-data" class="mt-6 pt-6 border-t border-zinc-100  space-y-4">
                    @csrf
                    <p class="text-sm font-bold text-zinc-600 dark:text-zinc-300">Update Status</p>
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-zinc-500 dark:text-zinc-400 mb-1">Status Baru</label>
                            <div class="relative w-full">
                                <select name="status" required class="w-full appearance-none px-4 py-2.5 bg-zinc-50 dark:bg-[#111520] border-zinc-200 dark:border-white/5 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500    pr-10">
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
                                <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-zinc-450 ">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-zinc-500 dark:text-zinc-400 mb-1">Catatan</label>
                        <textarea name="description" rows="2" placeholder="Tuliskan catatan perkembangan perbaikan..." class="w-full px-3 py-2.5 bg-zinc-50 dark:bg-[#111520] border-zinc-200 dark:border-white/5 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500    resize-none"></textarea>
                    </div>
                    <button type="submit" class="px-5 py-2.5 bg-orange-500 hover:bg-orange-600 text-white rounded-xl text-sm font-bold transition-colors">Perbarui Status</button>
                </form>
            </div>

            {{-- Pre-Inspection Checklist Card --}}
            <div class="rounded-2xl border border-zinc-200 dark:border-white/5 bg-white dark:bg-[#0D1018] p-6 shadow-lg" x-data="{ checklistOpen: false }">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-zinc-900 dark:text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Lembar Inspeksi Awal (Pre-Inspection)
                    </h3>
                    @if($booking->checklist)
                        <span class="text-xs font-bold px-3 py-1 rounded-full bg-emerald-500/10 text-emerald-500 /25 animate-pulse">
                            Selesai Diinspeksi
                        </span>
                    @else
                        <span class="text-xs font-bold px-3 py-1 rounded-full bg-yellow-500/10 text-yellow-500 /25">
                            Belum Diinspeksi
                        </span>
                    @endif
                </div>

                @if($booking->checklist)
                    {{-- Display existing checklist details --}}
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 p-4 bg-zinc-50 dark:bg-[#111520] rounded-xl text-sm">
                            <div>
                                <span class="text-xs text-zinc-500 block">Odometer</span>
                                <span class="font-semibold text-zinc-900 dark:text-white">{{ $booking->checklist->odometer ? number_format((int)$booking->checklist->odometer, 0, ',', '.') . ' KM' : '-' }}</span>
                            </div>
                            <div>
                                <span class="text-xs text-zinc-500 block">Bahan Bakar</span>
                                <span class="font-semibold text-zinc-900 dark:text-white">{{ $booking->checklist->fuel_level ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-xs text-zinc-500 block">Pemeriksa</span>
                                <span class="font-semibold text-zinc-900 dark:text-white">{{ $booking->checklist->inspected_by ?? 'Service Advisor' }}</span>
                            </div>
                            <div>
                                <span class="text-xs text-zinc-500 block">Waktu Inspeksi</span>
                                <span class="font-semibold text-zinc-900 dark:text-white">{{ $booking->checklist->created_at->locale('id')->translatedFormat('d M Y, H:i') }}</span>
                            </div>
                        </div>

                        @if($booking->checklist->body_condition)
                            <div>
                                <h4 class="text-xs font-bold text-zinc-500 mb-1">Kondisi Fisik / Body Kendaraan</h4>
                                <p class="text-sm text-zinc-600 dark:text-zinc-300 bg-zinc-50 /35 p-3 rounded-xl border border-zinc-100 ">{{ $booking->checklist->body_condition }}</p>
                            </div>
                        @endif

                        {{-- Item Checklist Grid --}}
                        @if($booking->checklist->items_checked)
                            <div>
                                <h4 class="text-xs font-bold text-zinc-500 mb-2">Pemeriksaan Komponen</h4>
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                                    @foreach($booking->checklist->items_checked as $item => $status)
                                        <div class="flex items-center justify-between p-2.5 rounded-xl border border-zinc-100  bg-zinc-50/50 ">
                                            <span class="text-xs font-semibold text-zinc-500 dark:text-zinc-400 capitalize">{{ str_replace('_', ' ', $item) }}</span>
                                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-md 
                                                {{ $status === 'bagus' ? 'bg-emerald-500/10 text-emerald-500' : ($status === 'cukup' ? 'bg-yellow-500/10 text-yellow-500' : 'bg-red-500/10 text-red-500') }}">
                                                {{ ucfirst($status) }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if($booking->checklist->additional_notes)
                            <div>
                                <h4 class="text-xs font-bold text-zinc-500 mb-1">Catatan Tambahan</h4>
                                <p class="text-sm text-zinc-600 dark:text-zinc-300 bg-zinc-50 /35 p-3 rounded-xl border border-zinc-100 ">{{ $booking->checklist->additional_notes }}</p>
                            </div>
                        @endif

                        @if($booking->checklist->customer_signature)
                            <div>
                                <h4 class="text-xs font-bold text-zinc-500 mb-1">Tanda Tangan Pelanggan</h4>
                                <div class="border border-zinc-200 dark:border-white/5 rounded-xl p-2 bg-zinc-50 dark:bg-[#111520] inline-block">
                                    <img src="{{ $booking->checklist->customer_signature }}" class="h-24 object-contain" alt="Signature">
                                </div>
                            </div>
                        @endif

                        @if($booking->status !== 'completed' && $booking->status !== 'cancelled')
                            <button @click="checklistOpen = true; $nextTick(() => { $dispatch('init-canvas'); })" class="w-full mt-2 px-4 py-2.5 bg-zinc-50 dark:bg-[#111520] hover:bg-white dark:bg-[#0D1018]/5 text-zinc-900 dark:text-white rounded-xl text-sm font-bold transition-colors">
                                Edit Lembar Inspeksi
                            </button>
                        @endif
                    </div>
                @else
                    {{-- Empty state --}}
                    <div class="text-center py-6">
                        <div class="w-12 h-12 rounded-full bg-orange-100 /30 flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </div>
                        <p class="text-sm text-zinc-500 mb-4">Inspeksi fisik awal belum diisi. Lakukan pengecekan kendaraan masuk untuk jaminan keamanan & transparansi.</p>
                        @if($booking->status !== 'completed' && $booking->status !== 'cancelled')
                            <button @click="checklistOpen = true; $nextTick(() => { $dispatch('init-canvas'); })" class="px-5 py-2.5 bg-orange-500 hover:bg-orange-600 text-white rounded-xl text-sm font-bold transition-colors">
                                Mulai Inspeksi Sekarang
                            </button>
                        @endif
                    </div>
                @endif

                {{-- Modal Pre-Inspection Checklist --}}
                <div id="checklistModal" x-show="checklistOpen" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4" x-transition x-cloak>
                    <div class="bg-white dark:bg-[#0D1018] rounded-2xl w-full max-w-3xl max-h-[90vh] overflow-y-auto shadow-2xl border border-zinc-200 dark:border-white/5" @click.away="checklistOpen = false">
                        <div class="flex items-center justify-between px-6 py-4 border-b border-zinc-200 dark:border-white/5">
                            <h3 class="font-bold text-zinc-900 dark:text-white text-lg">Lembar Inspeksi Awal Kendaraan</h3>
                            <button type="button" @click="checklistOpen = false" class="text-zinc-500 dark:text-zinc-400 hover:text-zinc-600 :text-zinc-200">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <form method="POST" action="{{ route('admin.bookings.checklist.store', $booking) }}" class="p-6 space-y-6">
                            @csrf
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                {{-- Odometer Input --}}
                                <div>
                                    <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 mb-1">Odometer (KM)</label>
                                    <input type="number" name="odometer" value="{{ $booking->checklist->odometer ?? '' }}" placeholder="Contoh: 15300" class="w-full px-4 py-2.5 bg-zinc-50 dark:bg-[#111520] border-zinc-200 dark:border-white/5 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500   ">
                                </div>
                                {{-- Fuel level slider/segmented --}}
                                <div>
                                    <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 mb-2">Tingkat Bahan Bakar</label>
                                    <div class="grid grid-cols-5 gap-1.5 p-1 bg-zinc-50 dark:bg-[#111520] rounded-xl">
                                        @foreach(['E', '1/4', '1/2', '3/4', 'F'] as $fuel)
                                            <label class="cursor-pointer">
                                                <input type="radio" name="fuel_level" value="{{ $fuel }}" class="sr-only peer" {{ ($booking->checklist->fuel_level ?? '1/2') === $fuel ? 'checked' : '' }}>
                                                <div class="py-2 text-center text-xs font-bold rounded-lg text-zinc-500 dark:text-zinc-400 hover:bg-white dark:bg-[#0D1018]/50 :bg-zinc-700/50 peer-checked:bg-orange-500 peer-checked:text-white peer-checked:shadow-sm transition-all">
                                                    {{ $fuel }}
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            {{-- Component Grid Checklist --}}
                            <div>
                                <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 mb-3">Status Kelayakan Komponen</label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-h-[300px] overflow-y-auto pr-2 custom-scrollbar">
                                    @php
                                        $components = [
                                            'ban_depan' => 'Ban Depan',
                                            'ban_belakang' => 'Ban Belakang',
                                            'rem_depan' => 'Rem Depan',
                                            'rem_belakang' => 'Rem Belakang',
                                            'oli_mesin' => 'Oli Mesin',
                                            'lampu_depan' => 'Lampu Depan',
                                            'lampu_belakang' => 'Lampu Belakang',
                                            'lampu_sein' => 'Lampu Sein',
                                            'klakson' => 'Klakson',
                                            'aki' => 'Kaki-kaki / Aki',
                                            'spion' => 'Kaca Spion',
                                        ];
                                    @endphp
                                    @foreach($components as $key => $label)
                                        @php
                                            $currentVal = $booking->checklist->items_checked[$key] ?? 'bagus';
                                        @endphp
                                        <div class="flex flex-col p-3 rounded-xl border border-zinc-200 dark:border-white/5 bg-zinc-50/40 /20">
                                            <span class="text-xs font-bold text-zinc-600 dark:text-zinc-300 mb-2">{{ $label }}</span>
                                            <div class="grid grid-cols-3 gap-1">
                                                @foreach(['bagus' => 'Bagus', 'cukup' => 'Cukup', 'rusak' => 'Rusak'] as $status => $statusLabel)
                                                    <label class="cursor-pointer">
                                                        <input type="radio" name="items_checked[{{ $key }}]" value="{{ $status }}" class="sr-only peer" {{ $currentVal === $status ? 'checked' : '' }}>
                                                        <div class="py-1.5 text-center text-[10px] font-bold rounded-lg border border-zinc-200 dark:border-white/10 text-zinc-500 dark:text-zinc-400 peer-checked:border-transparent transition-all
                                                            peer-checked:bg-emerald-500 peer-checked:text-white {{ $status === 'bagus' ? 'hover:text-emerald-500' : ($status === 'cukup' ? 'hover:text-yellow-500' : 'hover:text-red-500') }}
                                                            {{ $status === 'cukup' ? 'peer-checked:bg-yellow-500' : '' }}
                                                            {{ $status === 'rusak' ? 'peer-checked:bg-red-500' : '' }}">
                                                            {{ $statusLabel }}
                                                        </div>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Physical body condition & Notes --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 mb-1">Kondisi Fisik / Goresan / Body Kendaraan</label>
                                    <textarea name="body_condition" rows="3" placeholder="Sebutkan jika ada lecet, goresan, penyok pada body motor..." class="w-full px-3 py-2.5 bg-zinc-50 dark:bg-[#111520] border-zinc-200 dark:border-white/5 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500    resize-none">{{ $booking->checklist->body_condition ?? '' }}</textarea>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 mb-1">Catatan Tambahan</label>
                                    <textarea name="additional_notes" rows="3" placeholder="Catatan tambahan seperti barang bawaan pelanggan, helm ditaruh, dll..." class="w-full px-3 py-2.5 bg-zinc-50 dark:bg-[#111520] border-zinc-200 dark:border-white/5 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500    resize-none">{{ $booking->checklist->additional_notes ?? '' }}</textarea>
                                </div>
                            </div>

                            {{-- Signature pad canvas --}}
                            <div x-data="signaturePad()" @init-canvas.window="init()" class="space-y-2">
                                <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400">Tanda Tangan Digital Pelanggan (Goreskan di bawah)</label>
                                <div class="relative border-2 border-dashed border-zinc-300  rounded-xl bg-zinc-50 dark:bg-[#111520] p-2 overflow-hidden h-40">
                                    <canvas x-ref="canvas" class="w-full h-full cursor-crosshair touch-none bg-zinc-50 dark:bg-[#111520] rounded-lg" @mousedown="startDrawing" @mousemove="draw" @mouseup="stopDrawing" @mouseleave="stopDrawing" @touchstart="startDrawing" @touchmove="draw" @touchend="stopDrawing"></canvas>
                                    <button type="button" @click="clear" class="absolute bottom-2 right-2 px-3 py-1 bg-zinc-200 hover:bg-zinc-300  :bg-zinc-650 text-zinc-600 dark:text-zinc-300 text-xs font-bold rounded-lg transition-colors">Hapus</button>
                                    <input type="hidden" name="customer_signature" x-ref="signatureInput" value="{{ $booking->checklist->customer_signature ?? '' }}">
                                </div>
                            </div>

                            {{-- Inspected By Advisor Name --}}
                            <div>
                                <label class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 mb-1">Nama Service Advisor Pemeriksa</label>
                                <input type="text" name="inspected_by" value="{{ $booking->checklist->inspected_by ?? Auth::user()->name }}" class="w-full px-4 py-2.5 bg-zinc-50 dark:bg-[#111520] border-zinc-200 dark:border-white/5 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500   ">
                            </div>

                            <div class="flex gap-3 pt-2">
                                <button type="button" @click="checklistOpen = false" class="flex-1 px-4 py-2.5 border border-zinc-200 text-zinc-500 dark:text-zinc-400  rounded-xl text-sm font-semibold hover:bg-zinc-50 :bg-zinc-50 dark:bg-zinc-850 transition-colors">Tutup</button>
                                <button type="submit" class="flex-1 px-4 py-2.5 bg-orange-500 hover:bg-orange-600 text-white rounded-xl text-sm font-bold transition-colors">Simpan Lembar Inspeksi</button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>

            {{-- Assign Mechanic --}}
            <div class="rounded-2xl border border-zinc-200 dark:border-white/5 bg-white dark:bg-[#0D1018] p-6 shadow-lg">
                <h3 class="font-bold text-zinc-900 dark:text-white mb-4">Penugasan Montir</h3>
                @if($booking->mechanic)
                    <div class="flex items-center gap-3 mb-4 p-3 bg-orange-50 /20 rounded-xl">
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
                        <select name="mechanic_id" required class="w-full appearance-none px-4 py-2.5 bg-zinc-50 dark:bg-[#111520] border-zinc-200 dark:border-white/5 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500    pr-10">
                            <option value="">-- Pilih Montir --</option>
                            @foreach($mechanics as $mechanic)
                                <option value="{{ $mechanic->id }}" {{ $booking->mechanic_id === $mechanic->id ? 'selected' : '' }}>
                                    {{ $mechanic->name }}{{ $mechanic->specialization ? ' — '.$mechanic->specialization : '' }}
                                </option>
                            @endforeach
                        </select>
                        <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-zinc-450 ">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </span>
                    </div>
                    <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-orange-500 text-white rounded-xl text-sm font-bold transition-colors whitespace-nowrap">Tugaskan</button>
                </form>
            </div>

            {{-- Add Sparepart & Photo (Only when In Progress) --}}
            @if($booking->status === 'in_progress')
            <div class="rounded-2xl border border-zinc-200 dark:border-white/5 bg-white dark:bg-[#0D1018] p-6 shadow-lg">
                <h3 class="font-bold text-zinc-900 dark:text-white mb-4">Update Pekerjaan, Layanan & Sparepart</h3>
                <form method="POST" action="{{ route('admin.bookings.add_sparepart', $booking) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    
                    {{-- Select Service (Optional) --}}
                    <div>
                        <label class="block text-xs font-semibold text-zinc-500 dark:text-zinc-400 mb-1">Pilih Layanan Tambahan (Opsional)</label>
                        <div class="relative">
                            <select name="service_id" class="w-full appearance-none px-4 py-2.5 bg-zinc-50 dark:bg-[#111520] border-zinc-200 dark:border-white/5 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500    pr-10">
                                <option value="">-- Pilih Layanan Tambahan --</option>
                                @foreach($services as $svc)
                                    <option value="{{ $svc->id }}">{{ $svc->name }} — Rp {{ number_format($svc->price,0,',','.') }}</option>
                                @endforeach
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-zinc-500 dark:text-zinc-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </div>
                        </div>
                    </div>

                    {{-- Select Sparepart (Optional) --}}
                    <div class="flex flex-col sm:flex-row gap-3">
                        <div class="flex-1">
                            <label class="block text-xs font-semibold text-zinc-500 dark:text-zinc-400 mb-1">Pilih Sparepart Tambahan (Opsional)</label>
                            <div class="relative">
                                <select name="sparepart_id" class="w-full appearance-none px-4 py-2.5 bg-zinc-50 dark:bg-[#111520] border-zinc-200 dark:border-white/5 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500    pr-10">
                                    <option value="">-- Pilih Sparepart --</option>
                                    @foreach($spareparts as $sp)
                                        <option value="{{ $sp->id }}">{{ $sp->name }} — Rp {{ number_format($sp->price,0,',','.') }} (Stok: {{ $sp->stock }})</option>
                                    @endforeach
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-zinc-500 dark:text-zinc-400">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </div>
                            </div>
                        </div>
                        <div class="sm:w-24">
                            <label class="block text-xs font-semibold text-zinc-500 dark:text-zinc-400 mb-1">Jumlah</label>
                            <input type="number" name="quantity" min="1" value="1" class="w-full px-3 py-2.5 bg-zinc-50 dark:bg-[#111520] border-zinc-200 dark:border-white/5 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500    text-center">
                        </div>
                    </div>

                    {{-- Foto Bukti --}}
                    <div>
                        <label class="block text-xs font-semibold text-zinc-500 dark:text-zinc-400 mb-1">Foto Bukti</label>
                        <input type="file" name="photos[]" multiple accept="image/*" class="w-full px-3 py-2 bg-zinc-50 dark:bg-[#111520] border-zinc-200 dark:border-white/5 rounded-xl text-sm   ">
                    </div>

                    {{-- Catatan Pekerjaan --}}
                    <div>
                        <label class="block text-xs font-semibold text-zinc-500 dark:text-zinc-400 mb-1">Catatan Pekerjaan</label>
                        <textarea name="work_notes" rows="2" placeholder="Detail penambahan layanan atau sparepart..." class="w-full px-3 py-2.5 bg-zinc-50 dark:bg-[#111520] border-zinc-200 dark:border-white/5 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500    resize-none"></textarea>
                    </div>

                    <button type="submit" class="w-full px-5 py-2.5 bg-slate-900 hover:bg-orange-500 text-white rounded-xl text-sm font-bold transition-colors whitespace-nowrap">Simpan Update</button>
                </form>
            </div>
            @endif

            {{-- Tracking Timeline --}}
            <div class="rounded-2xl border border-zinc-200 dark:border-white/5 bg-white dark:bg-[#0D1018] p-6 shadow-lg">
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
                            <div class="absolute left-[-9px] top-5 bottom-0 w-0.5 bg-white dark:bg-[#0D1018]/10"></div>
                        @endif
                        <div class="absolute left-[-15px] top-1 h-3 w-3 rounded-full {{ $idx === 0 ? 'bg-orange-500 ring-2 ring-orange-200' : 'bg-zinc-300 ' }}"></div>
                        <div class="ml-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="font-bold text-sm text-zinc-900 dark:text-white">{{ $track->status_label }}</span>
                                <span class="text-xs text-zinc-500 dark:text-zinc-400 bg-zinc-50  px-2 py-0.5 rounded-md">{{ $track->created_at->locale('id')->translatedFormat('d M Y, H:i') }}</span>
                            </div>
                            @if($track->description)
                                <p class="text-sm text-zinc-500 mt-1">{{ $track->description }}</p>
                            @endif
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">oleh: {{ $track->updated_by }}</p>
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
                        <p class="text-sm text-zinc-500 dark:text-zinc-400 italic">Belum ada riwayat status.</p>
                    @endforelse
                </div>
            </div>

        </div>

        {{-- Right Column --}}
        <div class="space-y-6">

            {{-- Customer & Vehicle Info --}}
            <div class="rounded-2xl border border-zinc-200 dark:border-white/5 bg-white dark:bg-[#0D1018] p-6 shadow-lg">
                <h3 class="font-bold text-orange-500 mb-4">Info Pelanggan & Kendaraan</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between"><span class="text-zinc-500">Nama</span><span class="font-semibold ">{{ $booking->user->name }}</span></div>
                    <div class="flex justify-between"><span class="text-zinc-500">Telp</span><span class="font-semibold ">{{ $booking->user->phone ?? '-' }}</span></div>
                    <div class="flex justify-between"><span class="text-zinc-500">Loyalty Poin</span><span class="font-bold text-[#FF5C1A]">{{ number_format($booking->user->points ?? 0) }} Poin</span></div>
                    <div class="border-t border-zinc-100  my-2"></div>
                    <div class="flex justify-between"><span class="text-zinc-500">Motor</span><span class="font-semibold ">{{ $booking->vehicle_brand }} {{ $booking->vehicle_type }}</span></div>
                    <div class="flex justify-between"><span class="text-zinc-500">Tahun</span><span class="font-semibold ">{{ $booking->vehicle_year ?? '-' }}</span></div>
                    <div class="flex justify-between"><span class="text-zinc-500">Plat</span><span class="font-semibold uppercase ">{{ $booking->license_plate }}</span></div>
                    <div class="border-t border-zinc-100  my-2"></div>
                    <div class="flex justify-between"><span class="text-zinc-500">Jadwal</span><span class="font-semibold ">{{ $booking->booking_date->locale('id')->translatedFormat('d M Y') }}</span></div>
                    <div class="flex justify-between"><span class="text-zinc-500">Jam</span><span class="font-semibold ">{{ \Carbon\Carbon::parse($booking->booking_time)->format('H:i') }} WIB</span></div>
                    @if($booking->pickup_delivery)
                        <div class="flex justify-between"><span class="text-zinc-500">Jemput</span><span class="font-semibold text-orange-500">{{ $booking->pickup_type === 'both' ? 'Antar + Jemput' : 'Jemput Saja' }}</span></div>
                        <div class="flex justify-between"><span class="text-zinc-500">Jarak</span><span class="font-semibold ">{{ $booking->pickup_distance_km }} KM</span></div>
                    @endif
                </div>
                @if($booking->complaint)
                    <div class="mt-4 pt-4 border-t border-zinc-100 ">
                        <p class="text-xs font-bold text-zinc-500 mb-1">Keluhan</p>
                        <p class="text-sm text-zinc-600 dark:text-zinc-300">{{ $booking->complaint }}</p>
                    </div>
                @endif
            </div>

            {{-- Cost Breakdown --}}
            <div class="rounded-2xl border border-zinc-200 dark:border-white/5 bg-white dark:bg-[#0D1018] p-6 shadow-lg">
                <h3 class="font-bold text-orange-500 mb-4">Rincian Biaya</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between"><span class="text-zinc-500">Layanan</span><span class="font-semibold ">Rp {{ number_format($booking->service_total,0,',','.') }}</span></div>
                    @foreach($booking->services as $svc)
                        <div class="flex justify-between pl-3 text-xs text-zinc-500 dark:text-zinc-400">
                            <span>↳ {{ $svc->name }}</span><span>Rp {{ number_format($svc->pivot->price,0,',','.') }}</span>
                        </div>
                    @endforeach
                    <div class="flex justify-between pt-2 border-t border-zinc-100 "><span class="text-zinc-500">Sparepart</span><span class="font-semibold ">Rp {{ number_format($booking->sparepart_total,0,',','.') }}</span></div>
                    @foreach($booking->spareparts as $sp)
                        <div class="flex justify-between pl-3 text-xs text-zinc-500 dark:text-zinc-400">
                            <span>↳ {{ $sp->name }} (x{{ $sp->pivot->quantity }})</span><span>Rp {{ number_format($sp->pivot->subtotal,0,',','.') }}</span>
                        </div>
                    @endforeach
                    @if($booking->pickup_delivery)
                        <div class="flex justify-between pt-2 border-t border-zinc-100 "><span class="text-zinc-500">Antar Jemput</span><span class="font-semibold ">Rp {{ number_format($booking->pickup_total_cost,0,',','.') }}</span></div>
                    @endif
                    <div class="flex justify-between pt-2 border-t border-zinc-100 ">
                        <span class="text-zinc-500">Poin Diperoleh</span>
                        <span class="font-bold text-[#FF5C1A]">+{{ number_format(floor(($booking->service_total ?? 0)/1000) + floor(($booking->sparepart_total ?? 0)/2000)) }} Poin</span>
                    </div>
                    <div class="flex justify-between pt-3 border-t-2 border-orange-200 ">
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
    <div class="bg-white dark:bg-[#0D1018] rounded-2xl p-6 w-full max-w-md shadow-2xl">
        <h3 class="font-bold text-zinc-900 dark:text-white mb-2">Batalkan Booking</h3>
        <p class="text-sm text-zinc-500 mb-4">Tuliskan alasan pembatalan (opsional):</p>
        <form method="POST" action="{{ route('admin.bookings.cancel', $booking) }}">
            @csrf
            <textarea name="reason" rows="3" placeholder="Alasan pembatalan..." class="w-full px-3 py-2.5 bg-zinc-50 dark:bg-[#111520] border-zinc-200 dark:border-white/5 rounded-xl text-sm mb-4    resize-none"></textarea>
            <div class="flex gap-3">
                <button type="button" onclick="document.getElementById('cancelModal').classList.add('hidden')" class="flex-1 px-4 py-2.5 border border-zinc-200 text-zinc-600 rounded-xl text-sm font-semibold hover:bg-zinc-50 transition-colors">Tutup</button>
                <button type="submit" class="flex-1 px-4 py-2.5 bg-red-500 hover:bg-red-600 text-white rounded-xl text-sm font-bold transition-colors">Batalkan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function signaturePad() {
    return {
        isDrawing: false,
        ctx: null,
        canvas: null,
        init() {
            this.canvas = this.$refs.canvas;
            if (!this.canvas) return;
            
            this.ctx = this.canvas.getContext('2d');
            
            const resize = () => {
                const rect = this.canvas.getBoundingClientRect();
                this.canvas.width = rect.width;
                this.canvas.height = rect.height;
                
                // Draw existing signature if it exists
                const initialVal = this.$refs.signatureInput.value;
                if (initialVal && initialVal.startsWith('data:image')) {
                    const img = new Image();
                    img.onload = () => {
                        this.ctx.drawImage(img, 0, 0);
                    };
                    img.src = initialVal;
                }
                
                this.ctx.strokeStyle = '#f97316'; // orange-500
                this.ctx.lineWidth = 3;
                this.ctx.lineCap = 'round';
                this.ctx.lineJoin = 'round';
            };
            
            // Execute resize after a tiny timeout to let the modal fully render
            setTimeout(resize, 150);
            
            window.addEventListener('resize', resize);
        },
        startDrawing(e) {
            this.isDrawing = true;
            const pos = this.getPos(e);
            this.ctx.beginPath();
            this.ctx.moveTo(pos.x, pos.y);
            e.preventDefault();
        },
        draw(e) {
            if (!this.isDrawing) return;
            const pos = this.getPos(e);
            this.ctx.lineTo(pos.x, pos.y);
            this.ctx.stroke();
            e.preventDefault();
        },
        stopDrawing() {
            if (!this.isDrawing) return;
            this.isDrawing = false;
            this.save();
        },
        clear() {
            this.ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);
            this.$refs.signatureInput.value = '';
        },
        save() {
            this.$refs.signatureInput.value = this.canvas.toDataURL();
        },
        getPos(e) {
            const rect = this.canvas.getBoundingClientRect();
            let clientX = e.clientX;
            let clientY = e.clientY;
            
            if (e.touches && e.touches.length > 0) {
                clientX = e.touches[0].clientX;
                clientY = e.touches[0].clientY;
            }
            
            return {
                x: clientX - rect.left,
                y: clientY - rect.top
            };
        }
    }
}
</script>
@endpush
