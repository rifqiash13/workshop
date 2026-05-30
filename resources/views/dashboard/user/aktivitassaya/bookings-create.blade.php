@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        .leaflet-container { z-index: 10; border-radius: 0.75rem; }
    </style>
@endpush

<div class="space-y-8 animate-in fade-in duration-700">

    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3 sm:gap-4">
            <a href="{{ route('dashboard.page', 'bookings') }}" class="flex h-9 w-9 sm:h-10 sm:w-10 items-center justify-center rounded-2xl border border-zinc-200 bg-white text-zinc-600 transition hover:bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-400 dark:hover:bg-white dark:bg-zinc-800">
                <svg class="h-4.5 w-4.5 sm:h-5 sm:w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h2 class="text-xl sm:text-2xl font-black text-zinc-900 dark:text-white leading-tight">Booking Service Baru</h2>
                <p class="text-xs sm:text-sm font-medium text-zinc-500 mt-0.5">Isi formulir di bawah untuk menjadwalkan service motor Anda.</p>
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="rounded-2xl border border-red-500/20 bg-red-500/10 p-5 text-sm font-medium text-red-600 dark:text-red-400">
            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('user.booking.store') }}" 
          x-data="bookingForm()" 
          class="space-y-6">
        @csrf

        @if(isset($myVehicles) && $myVehicles->isNotEmpty())
        {{-- 1a. Pilih dari Garasi --}}
        <div class="rounded-2xl border border-zinc-200 bg-white p-4 sm:p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <h3 class="mb-3 flex items-center gap-2.5 sm:gap-3 text-base font-bold text-zinc-900 dark:text-white">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-orange-500"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                Pilih Dari Garasi Virtual
            </h3>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                <label class="relative flex cursor-pointer rounded-xl border p-4 transition"
                       :class="selectedGarageVehicle === '' ? 'border-orange-500 bg-orange-50/50 ring-1 ring-orange-500 dark:bg-orange-500/10' : 'border-zinc-200 bg-zinc-50 hover:border-orange-500 hover:bg-orange-50/50 dark:border-zinc-800 dark:bg-zinc-900 dark:hover:bg-orange-500/10'">
                    <input type="radio" name="customer_vehicle_id" value="" x-model="selectedGarageVehicle" @change="fillVehicleData(null)" class="hidden">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-zinc-200 text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        </div>
                        <div>
                            <p class="font-bold text-zinc-900 dark:text-white text-sm">Motor Baru</p>
                            <p class="text-xs text-zinc-500 mt-0.5">Isi data manual</p>
                        </div>
                    </div>
                </label>
                @foreach($myVehicles as $v)
                    <label class="relative flex cursor-pointer rounded-xl border p-4 transition"
                           :class="selectedGarageVehicle == '{{ $v->id }}' ? 'border-orange-500 bg-orange-50/50 ring-1 ring-orange-500 dark:bg-orange-500/10' : 'border-zinc-200 bg-zinc-50 hover:border-orange-500 hover:bg-orange-50/50 dark:border-zinc-800 dark:bg-zinc-900 dark:hover:bg-orange-500/10'">
                        <input type="radio" name="customer_vehicle_id" value="{{ $v->id }}" x-model="selectedGarageVehicle" @change="fillVehicleData({{ $v->toJson() }})" class="hidden">
                        <div class="flex items-center gap-3 w-full">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-orange-100 text-orange-500 dark:bg-orange-500/20">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                            </div>
                            <div class="min-w-0">
                                <p class="font-bold text-zinc-900 dark:text-white text-sm truncate">{{ $v->brand }} {{ $v->model }}</p>
                                <p class="text-xs text-zinc-500 mt-0.5 uppercase">{{ $v->license_plate }}</p>
                            </div>
                        </div>
                    </label>
                @endforeach
            </div>
        </div>
        @endif

        {{-- 1. Vehicle Info --}}
        <div class="rounded-2xl border border-zinc-200 bg-white p-4 sm:p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <h3 class="mb-4 sm:mb-5 flex items-center gap-2.5 sm:gap-3 text-base sm:text-lg font-bold text-zinc-900 dark:text-white">
                <span class="flex h-7 w-7 sm:h-8 sm:w-8 items-center justify-center rounded-lg bg-orange-500 text-xs sm:text-sm font-bold text-white">1</span>
                Informasi Kendaraan
            </h3>
            
            <div class="grid grid-cols-1 gap-4 sm:gap-5 md:grid-cols-2">
                <div x-show="!selectedGarageVehicle">
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Merek Motor <span x-show="!selectedGarageVehicle" class="text-red-500">*</span></label>
                    <select name="vehicle_brand" x-model="selectedBrand" @change="selectedModel = ''" :required="!selectedGarageVehicle" class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-3 py-2.5 sm:px-4 sm:py-3 text-xs sm:text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white appearance-none">
                        <option value="">— Pilih Merek —</option>
                        @foreach($vehicleBrands as $brand)
                            <option value="{{ $brand->name }}">{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div x-show="!selectedGarageVehicle">
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Model Motor <span x-show="!selectedGarageVehicle" class="text-red-500">*</span></label>
                    <select name="vehicle_type" x-model="selectedModel" :required="!selectedGarageVehicle" class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-3 py-2.5 sm:px-4 sm:py-3 text-xs sm:text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white appearance-none">
                        <option value="">— Pilih Model —</option>
                        <template x-for="model in filteredModels" :key="model.id">
                            <option :value="model.name" x-text="model.name"></option>
                        </template>
                    </select>
                </div>
                <div x-show="!selectedGarageVehicle">
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Tahun Kendaraan</label>
                    <input type="text" name="vehicle_year" x-model="selectedYear" placeholder="Contoh: 2024" class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-3 py-2.5 sm:px-4 sm:py-3 text-xs sm:text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                </div>
                <div x-show="!selectedGarageVehicle">
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Plat Nomor <span x-show="!selectedGarageVehicle" class="text-red-500">*</span></label>
                    <input type="text" name="license_plate" x-model="selectedPlate" placeholder="B 1234 ABC" :required="!selectedGarageVehicle" class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-3 py-2.5 sm:px-4 sm:py-3 text-xs sm:text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white uppercase">
                </div>
                <div class="md:col-span-2">
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Keluhan / Masalah *</label>
                    <textarea name="complaint" rows="3" required placeholder="Deskripsikan keluhan motor Anda..." class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-3 py-2.5 sm:px-4 sm:py-3 text-xs sm:text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">{{ old('complaint') }}</textarea>
                </div>
            </div>
        </div>

        {{-- 2. Services --}}
        @if($featureServices)
        <div class="rounded-2xl border border-zinc-200 bg-white p-4 sm:p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <h3 class="mb-4 sm:mb-5 flex items-center gap-2.5 sm:gap-3 text-base sm:text-lg font-bold text-zinc-900 dark:text-white">
                <span class="flex h-7 w-7 sm:h-8 sm:w-8 items-center justify-center rounded-lg bg-orange-500 text-xs sm:text-sm font-bold text-white">2</span>
                Pilih Layanan
            </h3>
            
            <div class="grid grid-cols-1 gap-3 sm:gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach($services as $service)
                    <label class="relative flex cursor-pointer rounded-xl border border-zinc-200 bg-zinc-50 p-3.5 sm:p-4 transition hover:border-orange-500 hover:bg-orange-50/50 dark:border-zinc-800 dark:bg-zinc-900/50 dark:hover:border-orange-500/50 dark:hover:bg-orange-500/10" 
                           :class="services.some(s => s.value == {{ $service->id }}) ? 'border-orange-500 bg-orange-50/50 ring-1 ring-orange-500 dark:border-orange-500/50 dark:bg-orange-500/10' : ''">
                        <div class="flex h-5 items-center">
                            <input type="checkbox" name="services[]" value="{{ $service->id }}" 
                                   class="service-checkbox h-4 w-4 rounded border-zinc-300 text-orange-500 focus:ring-orange-500 dark:border-zinc-700 dark:bg-zinc-900 dark:checked:bg-orange-500"
                                   data-price="{{ $service->price }}"
                                   @change="toggleService($el)"
                                   {{ in_array($service->id, old('services', [])) ? 'checked' : '' }}>
                        </div>
                        <div class="ml-3 text-xs sm:text-sm">
                            <span class="font-bold text-zinc-900 dark:text-white">{{ $service->name }}</span>
                            <p class="mt-0.5 text-[10px] sm:text-xs text-zinc-500 leading-tight">{{ $service->estimated_duration }}</p>
                            <div class="flex items-center gap-2 mt-1 flex-wrap">
                                <span class="font-bold text-orange-500">Rp {{ number_format($service->price, 0, ',', '.') }}</span>
                                <span class="inline-flex items-center gap-0.5 rounded-full bg-orange-100 dark:bg-orange-500/10 px-1.5 py-0.5 text-[9px] font-bold text-[#FF5C1A] whitespace-nowrap">
                                    +{{ number_format(floor($service->price / 1000), 0, ',', '.') }} Poin
                                </span>
                            </div>
                        </div>
                    </label>
                @endforeach
            </div>
        </div>
        @endif

        {{-- 3. Schedule --}}
        <div class="rounded-2xl border border-zinc-200 bg-white p-4 sm:p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <h3 class="mb-4 sm:mb-5 flex items-center gap-2.5 sm:gap-3 text-base sm:text-lg font-bold text-zinc-900 dark:text-white">
                <span class="flex h-7 w-7 sm:h-8 sm:w-8 items-center justify-center rounded-lg bg-orange-500 text-xs sm:text-sm font-bold text-white">3</span>
                Jadwal Service
            </h3>
            
            <div class="grid grid-cols-1 gap-4 sm:gap-5 md:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Tanggal Booking *</label>
                    <input type="date" name="booking_date" min="{{ date('Y-m-d') }}" value="{{ old('booking_date') }}" required x-model="bookingDate" @change="validateDate($event)" class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-3 py-2.5 sm:px-4 sm:py-3 text-xs sm:text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Jam Booking *</label>
                    <input type="time" name="booking_time" value="{{ old('booking_time', '09:00') }}" required class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-3 py-2.5 sm:px-4 sm:py-3 text-xs sm:text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                </div>
            </div>
        </div>

        {{-- 4. Pickup Delivery (Advanced) --}}
        @if($featurePickup)
        <div class="rounded-2xl border border-zinc-200 bg-white p-4 sm:p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <h3 class="mb-4 sm:mb-5 flex items-center gap-2.5 sm:gap-3 text-base sm:text-lg font-bold text-zinc-900 dark:text-white">
                <span class="flex h-7 w-7 sm:h-8 sm:w-8 items-center justify-center rounded-lg bg-orange-500 text-xs sm:text-sm font-bold text-white">4</span>
                Layanan Antar Jemput
            </h3>
            
            <label class="flex cursor-pointer items-start sm:items-center gap-2.5 sm:gap-3 mb-2">
                <input type="checkbox" name="pickup_delivery" value="1" x-model="isPickup" @change="if(isPickup) { setTimeout(() => initMap(), 100); }" class="h-5 w-5 rounded border-zinc-300 text-orange-500 focus:ring-orange-500 dark:border-zinc-700 dark:bg-zinc-900 dark:checked:bg-orange-500 mt-0.5 sm:mt-0">
                <span class="text-xs sm:text-sm font-semibold text-zinc-900 dark:text-white">Saya ingin layanan antar jemput kendaraan</span>
            </label>
            
            <div x-show="isPickup" style="display: none;" class="mt-4 sm:mt-5 space-y-4 sm:space-y-5 rounded-xl border border-orange-200 bg-orange-50 p-4 sm:p-5 dark:border-orange-900/30 dark:bg-orange-500/5">
                
                {{-- Layanan Type Selection --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 sm:gap-3">
                    <label class="relative flex cursor-pointer items-center gap-2.5 sm:gap-3 rounded-xl border border-orange-200 bg-white p-3 sm:p-4 transition hover:bg-orange-50 dark:border-orange-900/50 dark:bg-zinc-900"
                           :class="pickupType === 'jemput_saja' ? 'ring-2 ring-orange-500 bg-orange-50 dark:bg-orange-500/10' : ''">
                        <input type="radio" name="pickup_type" value="jemput_saja" x-model="pickupType" class="h-4 w-4 text-orange-500 focus:ring-orange-500 dark:border-zinc-700 dark:bg-zinc-900 dark:checked:bg-orange-500">
                        <div>
                            <span class="block text-xs sm:text-sm font-bold text-zinc-900 dark:text-white leading-tight">Jemput Saja</span>
                            <span class="block text-[10px] sm:text-xs text-zinc-500 mt-0.5 leading-tight">Dari lokasi Anda ke bengkel</span>
                        </div>
                    </label>
                    <label class="relative flex cursor-pointer items-center gap-2.5 sm:gap-3 rounded-xl border border-orange-200 bg-white p-3 sm:p-4 transition hover:bg-orange-50 dark:border-orange-900/50 dark:bg-zinc-900"
                           :class="pickupType === 'antar_saja' ? 'ring-2 ring-orange-500 bg-orange-50 dark:bg-orange-500/10' : ''">
                        <input type="radio" name="pickup_type" value="antar_saja" x-model="pickupType" class="h-4 w-4 text-orange-500 focus:ring-orange-500 dark:border-zinc-700 dark:bg-zinc-900 dark:checked:bg-orange-500">
                        <div>
                            <span class="block text-xs sm:text-sm font-bold text-zinc-900 dark:text-white leading-tight">Antar Saja</span>
                            <span class="block text-[10px] sm:text-xs text-zinc-500 mt-0.5 leading-tight">Dari bengkel ke lokasi Anda</span>
                        </div>
                    </label>
                    <label class="relative flex cursor-pointer items-center gap-2.5 sm:gap-3 rounded-xl border border-orange-200 bg-white p-3 sm:p-4 transition hover:bg-orange-50 dark:border-orange-900/50 dark:bg-zinc-900"
                           :class="pickupType === 'antar_jemput' ? 'ring-2 ring-orange-500 bg-orange-50 dark:bg-orange-500/10' : ''">
                        <input type="radio" name="pickup_type" value="antar_jemput" x-model="pickupType" class="h-4 w-4 text-orange-500 focus:ring-orange-500 dark:border-zinc-700 dark:bg-zinc-900 dark:checked:bg-orange-500">
                        <div>
                            <span class="block text-xs sm:text-sm font-bold text-zinc-900 dark:text-white leading-tight">Antar Jemput</span>
                            <span class="block text-[10px] sm:text-xs font-bold text-orange-500 mt-0.5 leading-tight">(Biaya x2)</span>
                        </div>
                    </label>
                </div>
 
                {{-- Map Area --}}
                <div class="mt-4">
                    <label class="mb-1 block text-[10px] sm:text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Tentukan Titik Lokasi Anda</label>
                    <p class="text-[10px] sm:text-xs text-zinc-500 mb-2 leading-relaxed">Geser dan klik pada peta untuk menentukan lokasi Anda. Jarak akan dihitung otomatis secara presisi menggunakan rute berkendara.</p>
                    <div id="pickupMap" class="w-full h-48 sm:h-64 md:h-80 rounded-xl border-2 border-zinc-200 bg-zinc-100 dark:border-zinc-700 overflow-hidden relative z-0"></div>
                </div>
                
                {{-- Address Field --}}
                <div>
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Alamat Lengkap *</label>
                    <textarea name="pickup_address" rows="2" placeholder="Detail alamat, RT/RW, patokan rumah..." required class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-3 py-2.5 sm:px-4 sm:py-3 text-xs sm:text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-100 dark:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">{{ old('pickup_address') }}</textarea>
                </div>
                
                {{-- Calculations display --}}
                <div class="grid grid-cols-1 gap-4 sm:gap-5 md:grid-cols-3 bg-white dark:bg-zinc-900 p-3 sm:p-4 rounded-xl border border-zinc-200 dark:border-zinc-800">
                    <div>
                        <label class="block text-[9px] sm:text-[10px] font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Jarak Rute (Motor)</label>
                        <div class="flex items-center gap-1.5 mt-0.5">
                            <span class="text-lg sm:text-xl font-black text-zinc-900 dark:text-white" x-text="distance">0</span>
                            <span class="text-xs sm:text-sm font-bold text-zinc-500">KM</span>
                        </div>
                        <input type="hidden" name="pickup_distance_km" x-model="distance">
                    </div>
                    <div>
                        <label class="block text-[9px] sm:text-[10px] font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Tarif / KM</label>
                        <div class="text-base sm:text-lg font-bold text-zinc-600 dark:text-zinc-400 mt-0.5">
                            Rp {{ number_format($pickupCostPerKm, 0, ',', '.') }}
                        </div>
                    </div>
                    <div>
                        <label class="block text-[9px] sm:text-[10px] font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Estimasi Biaya Antar Jemput</label>
                        <div class="text-lg sm:text-xl font-black text-emerald-600 dark:text-emerald-400 mt-0.5" x-text="formatRupiah(pickupCost)">
                            Rp 0
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- 5. Summary & Submit --}}
        <div class="rounded-2xl border-2 border-orange-100 bg-orange-50/50 p-4 sm:p-6 dark:border-orange-900/30 dark:bg-orange-500/5">
            <h3 class="mb-3 sm:mb-4 text-base sm:text-lg font-bold text-zinc-900 dark:text-white">Ringkasan Tagihan</h3>
            
            <div class="space-y-2.5 sm:space-y-3">
                @if($featureServices)
                <div class="flex items-center justify-between text-xs sm:text-sm">
                    <span class="text-zinc-600 dark:text-zinc-400">Biaya Layanan Servis:</span>
                    <span class="font-bold text-zinc-900 dark:text-white" x-text="formatRupiah(serviceTotal)">Rp 0</span>
                </div>
                @endif
                
                @if($featurePickup)
                <div class="flex items-center justify-between text-xs sm:text-sm" x-show="isPickup" style="display: none;">
                    <span class="text-zinc-600 dark:text-zinc-400">
                        Biaya <span x-text="pickupType === 'antar_jemput' ? 'Antar & Jemput' : (pickupType === 'antar_saja' ? 'Antar Saja' : 'Jemput Saja')"></span>:
                    </span>
                    <span class="font-bold text-zinc-900 dark:text-white" x-text="formatRupiah(pickupCost)">Rp 0</span>
                </div>
                @endif
                
                <div class="border-t border-orange-200 pt-3.5 sm:pt-4 dark:border-orange-900/30">
                    <div class="flex items-center justify-between">
                        <span class="font-black text-xs sm:text-sm text-zinc-900 dark:text-white">Estimasi Total:</span>
                        <span class="text-xl sm:text-2xl font-black text-orange-500" x-text="formatRupiah(grandTotal)">Rp 0</span>
                    </div>

                    {{-- Dynamic Reward Points Estimation --}}
                    <div class="flex items-center justify-between mt-2.5 bg-orange-500/10 border border-orange-500/20 rounded-xl px-3 py-2 text-xs text-[#FF5C1A] font-bold">
                        <span class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-[#FF5C1A]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                            Estimasi Poin Diperoleh:
                        </span>
                        <span class="font-mono text-sm" x-text="'+' + new Intl.NumberFormat('id-ID').format(Math.floor(serviceTotal / 1000)) + ' Poin'">+0 Poin</span>
                    </div>

                    <p class="mt-2.5 text-[10px] sm:text-xs text-zinc-500 leading-normal">* Poin dihitung 1 Poin per Rp 1.000 untuk jasa servis, dan 1 Poin per Rp 2.000 untuk ganti sparepart. Biaya tambahan sparepart setelah pengecekan mekanik juga akan menambah poin reward Anda secara otomatis.</p>
                </div>
            </div>
        </div>

        <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-orange-500 px-5 py-3 sm:px-6 sm:py-4 text-sm sm:text-base font-bold text-white transition hover:bg-orange-600 focus:ring-4 focus:ring-orange-500/20">
            <svg class="h-4.5 w-4.5 sm:h-5 sm:w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Konfirmasi Booking
        </button>
    </form>

</div>

@stack('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    function bookingForm() {
        return {
            services: [],
            isPickup: {{ old('pickup_delivery') ? 'true' : 'false' }},
            pickupType: 'jemput_saja',
            distance: {{ old('pickup_distance_km', '0') }},
            costPerKm: {{ $pickupCostPerKm }},
            workshopLat: {{ $workshopLat }},
            workshopLng: {{ $workshopLng }},
            map: null,
            userMarker: null,
            routeLine: null,
            
            selectedGarageVehicle: '',
            selectedBrand: '{{ old('vehicle_brand') }}',
            selectedModel: '{{ old('vehicle_type') }}',
            selectedYear: '{{ old('vehicle_year') }}',
            selectedPlate: '{{ old('license_plate') }}',
            bookingDate: '{{ old('booking_date') }}',
            closedDays: @json($closedDays ?? []),
            allModels: @json($vehicleModels->map(function($m) { return ['id' => $m->id, 'name' => $m->name, 'brand_name' => $m->brand->name ?? '']; })),
            
            validateDate(e) {
                if (!this.bookingDate) return;
                const selected = new Date(this.bookingDate);
                const day = selected.getDay();
                if (this.closedDays.includes(day)) {
                    alert("Maaf, bengkel sedang tutup pada hari tersebut. Silakan pilih hari lain sesuai jadwal operasional kami.");
                    this.bookingDate = '';
                    e.target.value = '';
                }
            },
            fillVehicleData(vehicle) {
                if (vehicle) {
                    this.selectedBrand = vehicle.brand;
                    setTimeout(() => {
                        this.selectedModel = vehicle.model;
                    }, 50);
                    this.selectedYear = vehicle.year;
                    this.selectedPlate = vehicle.license_plate;
                } else {
                    this.selectedBrand = '';
                    this.selectedModel = '';
                    this.selectedYear = '';
                    this.selectedPlate = '';
                }
            },

            get filteredModels() {
                if(!this.selectedBrand) return this.allModels;
                return this.allModels.filter(m => m.brand_name === this.selectedBrand);
            },

            get serviceTotal() {
                let total = 0;
                this.services.forEach(el => {
                    total += parseFloat(el.dataset.price || 0);
                });
                return total;
            },
            get pickupCost() {
                if (!this.isPickup) return 0;
                let multiplier = this.pickupType === 'antar_jemput' ? 2 : 1;
                return (parseFloat(this.distance) || 0) * this.costPerKm * multiplier;
            },
            get grandTotal() {
                return this.serviceTotal + this.pickupCost;
            },
            formatRupiah(num) {
                return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(num);
            },
            init() {
                this.$watch('isPickup', val => { 
                    if(!val) {
                        this.distance = 0; 
                    } else {
                        setTimeout(() => this.initMap(), 100);
                    }
                });
                document.querySelectorAll('.service-checkbox:checked').forEach(el => {
                    this.services.push(el);
                });
                if(this.isPickup) {
                    setTimeout(() => this.initMap(), 100);
                }
            },
            toggleService(el) {
                if (el.checked) {
                    this.services.push(el);
                } else {
                    this.services = this.services.filter(i => i.value !== el.value);
                }
            },
            initMap() {
                if (this.map) {
                    setTimeout(() => this.map.invalidateSize(), 200);
                    return; // already initialized
                }
                
                const mapEl = document.getElementById('pickupMap');
                if(!mapEl) return;

                this.map = L.map(mapEl).setView([this.workshopLat, this.workshopLng], 14);
                
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(this.map);

                // Workshop Marker
                const workshopIcon = L.divIcon({
                    html: `<div style="background: #f97316; width: 24px; height: 24px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.3);"></div>`,
                    className: '',
                    iconSize: [24, 24]
                });
                L.marker([this.workshopLat, this.workshopLng], {icon: workshopIcon})
                 .addTo(this.map)
                 .bindPopup('<b>Ari Motor (Bengkel)</b><br>Lokasi Bengkel Utama')
                 .openPopup();

                // User click event
                this.map.on('click', (e) => {
                    this.setUserLocation(e.latlng.lat, e.latlng.lng);
                });

                // Fix tile loading after transition
                setTimeout(() => this.map.invalidateSize(), 300);
            },
            setUserLocation(lat, lng) {
                if (this.userMarker) {
                    this.userMarker.setLatLng([lat, lng]);
                } else {
                    const userIcon = L.divIcon({
                        html: `<div style="background: #3b82f6; width: 24px; height: 24px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.3);"></div>`,
                        className: '',
                        iconSize: [24, 24]
                    });
                    this.userMarker = L.marker([lat, lng], {icon: userIcon}).addTo(this.map).bindPopup('Lokasi Anda');
                }
                this.calculateRoute(lat, lng);
            },
            async calculateRoute(userLat, userLng) {
                // Free OSRM routing API for driving (motorcycle equivalent)
                const url = `https://router.project-osrm.org/route/v1/driving/${this.workshopLng},${this.workshopLat};${userLng},${userLat}?overview=full&geometries=geojson`;
                
                try {
                    const res = await fetch(url);
                    const data = await res.json();
                    
                    if (data.code === 'Ok' && data.routes.length > 0) {
                        // Distance in meters
                        const distMeters = data.routes[0].distance;
                        // Convert to KM
                        let rawKm = distMeters / 1000;
                        // Apply rounding rules: min 1km, round to nearest integer
                        this.distance = Math.max(1, Math.round(rawKm));

                        // Draw line
                        if (this.routeLine) {
                            this.map.removeLayer(this.routeLine);
                        }
                        const coords = data.routes[0].geometry.coordinates.map(c => [c[1], c[0]]);
                        this.routeLine = L.polyline(coords, {color: '#f97316', weight: 4, opacity: 0.7, dashArray: '10, 10'}).addTo(this.map);
                        
                        this.map.fitBounds(this.routeLine.getBounds(), {padding: [30, 30]});
                    }
                } catch(e) {
                    console.error('Routing failed', e);
                    // Fallback to straight line distance if routing fails
                    const distMeters = this.map.distance([this.workshopLat, this.workshopLng], [userLat, userLng]);
                    let rawKm = distMeters / 1000 * 1.3; // 1.3 is a road detours approximation
                    this.distance = Math.max(1, Math.round(rawKm));
                }
            }
        };
    }
</script>
