<div class="space-y-6 sm:space-y-8 animate-in fade-in duration-700">
    <form method="POST" action="{{ route('admin.workshop.update') }}" enctype="multipart/form-data" class="space-y-6 sm:space-y-8">
        @csrf

        {{-- Section: Profil Bengkel --}}
        <div class="rounded-2xl border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] bg-white dark:bg-[#0D1018] shadow-[0_4px_24px_rgba(0,0,0,0.3)] overflow-hidden">
            <div class="px-5 py-4 bg-zinc-50 dark:bg-[#111520] border-b border-zinc-200 dark:border-[rgba(255,255,255,0.07)]">
                <h3 class="font-bold text-zinc-900 dark:text-[#F0F2F7] text-sm sm:text-base">Profil Bengkel</h3>
                <p class="text-xs text-zinc-500 dark:text-[#7A8099] mt-0.5">Informasi utama bengkel yang tampil di website</p>
            </div>
            <div class="p-4 sm:p-6 grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-2">Logo Bengkel</label>
                    <div class="flex flex-col sm:flex-row items-center gap-5 sm:gap-6 p-4 sm:p-5 rounded-2xl border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] bg-zinc-50 dark:bg-[#111520]/50 backdrop-blur-sm text-center sm:text-left">
                        <div class="relative group shrink-0">
                            @if($settings['workshop_logo'])
                                <img id="logo-preview" src="{{ Storage::url($settings['workshop_logo']) }}" alt="Logo Bengkel" class="h-20 w-auto max-w-[120px] rounded-xl object-contain border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] shadow-[0_4px_12px_rgba(0,0,0,0.25)] transition-transform group-hover:scale-105 duration-300 mx-auto">
                            @else
                                <div id="logo-placeholder" class="h-20 w-20 rounded-xl border border-dashed border-[rgba(255,255,255,0.15)] bg-zinc-50 dark:bg-[#111520] flex items-center justify-center text-zinc-500 dark:text-[#7A8099] group-hover:border-[#FF5C1A]/50 transition-colors duration-300 mx-auto">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                </div>
                            @endif
                            <img id="logo-preview-new" class="hidden h-20 w-auto max-w-[120px] rounded-xl object-contain border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] shadow-[0_4px_12px_rgba(0,0,0,0.25)] transition-transform group-hover:scale-105 duration-300 mx-auto">
                        </div>
                        <div class="flex-1 min-w-0 w-full">
                            <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2.5">
                                <label for="workshop_logo" class="inline-flex items-center justify-center gap-2 px-4.5 py-2.5 bg-[#181d2c] border border-zinc-200 dark:border-[rgba(255,255,255,0.08)] hover:border-[rgba(255,92,26,0.3)] hover:text-[#FF5C1A] text-zinc-900 dark:text-white rounded-xl text-[13px] font-bold cursor-pointer transition-all duration-300 shadow-sm shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                                    Pilih File Logo
                                </label>
                                @if($settings['workshop_logo'])
                                    <button type="button" onclick="document.getElementById('delete-logo-form').submit();" class="inline-flex items-center justify-center gap-2 px-4.5 py-2.5 bg-red-500/10 border border-red-500/20 hover:bg-red-500/20 hover:border-red-500/30 text-red-400 rounded-xl text-[13px] font-bold cursor-pointer transition-all duration-300 shadow-sm shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                                        Hapus Logo
                                    </button>
                                @endif
                            </div>
                            <input type="file" name="workshop_logo" id="workshop_logo" accept="image/*" class="hidden" onchange="previewLogo(this)">
                            <p class="text-[11px] text-zinc-500 dark:text-[#7A8099] mt-2.5 leading-relaxed">Rekomendasi ukuran square/landscape, maksimal 2MB (Format: JPG, JPEG, PNG, WEBP)</p>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">Nama Bengkel *</label>
                    <input type="text" name="workshop_name" value="{{ $settings['workshop_name'] }}" required class="w-full px-4 py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-zinc-900 dark:text-[#F0F2F7] transition-all">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">Tagline</label>
                    <input type="text" name="workshop_tagline" value="{{ $settings['workshop_tagline'] }}" placeholder="Bengkel Motor Terpercaya" class="w-full px-4 py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-zinc-900 dark:text-[#F0F2F7] transition-all">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">Nomor Telepon / WhatsApp</label>
                    <input type="text" name="workshop_phone" value="{{ $settings['workshop_phone'] }}" placeholder="08xx-xxxx-xxxx" class="w-full px-4 py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-zinc-900 dark:text-[#F0F2F7] transition-all">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">Email Bengkel</label>
                    <input type="email" name="workshop_email" value="{{ $settings['workshop_email'] }}" placeholder="info@bengkel.com" class="w-full px-4 py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-zinc-900 dark:text-[#F0F2F7] transition-all">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">Kota</label>
                    <input type="text" name="workshop_city" value="{{ $settings['workshop_city'] }}" placeholder="Jakarta" class="w-full px-4 py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-zinc-900 dark:text-[#F0F2F7] transition-all">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">Alamat Lengkap</label>
                    <textarea name="workshop_address" rows="2" placeholder="Jl. Contoh No.1, Jakarta" class="w-full px-4 py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-zinc-900 dark:text-[#F0F2F7] resize-none transition-all">{{ $settings['workshop_address'] }}</textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">Deskripsi Bengkel</label>
                    <textarea name="workshop_description" rows="3" placeholder="Deskripsi singkat bengkel Anda..." class="w-full px-4 py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-zinc-900 dark:text-[#F0F2F7] resize-none transition-all">{{ $settings['workshop_description'] }}</textarea>
                </div>
            </div>
        </div>

        {{-- Section: Jam Operasional --}}
        @php
            $opHours = json_decode($settings['workshop_operational_hours'] ?? '{}', true) ?: [
                'Senin'  => ['is_closed' => false, 'open' => '08:00', 'close' => '17:00'],
                'Selasa' => ['is_closed' => false, 'open' => '08:00', 'close' => '17:00'],
                'Rabu'   => ['is_closed' => false, 'open' => '08:00', 'close' => '17:00'],
                'Kamis'  => ['is_closed' => false, 'open' => '08:00', 'close' => '17:00'],
                'Jumat'  => ['is_closed' => true,  'open' => '08:00', 'close' => '17:00'],
                'Sabtu'  => ['is_closed' => false, 'open' => '08:00', 'close' => '17:00'],
                'Minggu' => ['is_closed' => false, 'open' => '08:00', 'close' => '17:00'],
            ];
        @endphp
        <div class="rounded-2xl border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] bg-white dark:bg-[#0D1018] shadow-[0_4px_24px_rgba(0,0,0,0.3)] overflow-hidden">
            <div class="px-5 py-4 bg-zinc-50 dark:bg-[#111520] border-b border-zinc-200 dark:border-[rgba(255,255,255,0.07)]">
                <h3 class="font-bold text-zinc-900 dark:text-[#F0F2F7] text-sm sm:text-base">Jam Operasional Harian</h3>
                <p class="text-xs text-zinc-500 dark:text-[#7A8099] mt-0.5">Tentukan jam buka, jam tutup, dan hari libur untuk setiap harinya</p>
            </div>
            <div class="p-4 sm:p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $day)
                        @php
                            $dayData = $opHours[$day] ?? ['is_closed' => false, 'open' => '08:00', 'close' => '17:00'];
                        @endphp
                        <div class="p-4 rounded-xl border border-zinc-100 dark:border-[rgba(255,255,255,0.05)] bg-zinc-50 dark:bg-[#111520]/40 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 transition-all hover:border-[rgba(255,92,26,0.15)]">
                            <div class="flex items-center gap-3">
                                <div class="w-2.5 h-2.5 rounded-full {{ $dayData['is_closed'] ? 'bg-red-500' : 'bg-green-500' }}"></div>
                                <span class="font-bold text-zinc-900 dark:text-[#F0F2F7] text-[14px] w-16">{{ $day }}</span>
                            </div>
                            <div class="flex items-center gap-4 flex-wrap sm:flex-nowrap w-full sm:w-auto justify-between sm:justify-end">
                                <div class="flex items-center gap-2">
                                    <input type="hidden" name="operational_hours[{{ $day }}][is_closed]" value="0">
                                    <input type="checkbox" name="operational_hours[{{ $day }}][is_closed]" value="1" id="is_closed_{{ $day }}" {{ $dayData['is_closed'] ? 'checked' : '' }} onchange="toggleDay('{{ $day }}')" class="w-4 h-4 rounded text-red-500 bg-zinc-50 dark:bg-[#111520] border-zinc-200 dark:border-[rgba(255,255,255,0.07)] focus:ring-red-500">
                                    <label for="is_closed_{{ $day }}" class="text-[13px] font-semibold text-red-400 select-none">Tutup / Libur</label>
                                </div>
                                <div class="flex items-center gap-2" id="time_inputs_{{ $day }}" style="{{ $dayData['is_closed'] ? 'display: none;' : '' }}">
                                    <input type="time" name="operational_hours[{{ $day }}][open]" value="{{ substr($dayData['open'], 0, 5) }}" class="px-2.5 py-1.5 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-lg text-[13px] focus:ring-1 focus:ring-[#FF5C1A] text-zinc-900 dark:text-[#F0F2F7]">
                                    <span class="text-zinc-500 dark:text-[#7A8099] text-xs">s/d</span>
                                    <input type="time" name="operational_hours[{{ $day }}][close]" value="{{ substr($dayData['close'], 0, 5) }}" class="px-2.5 py-1.5 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-lg text-[13px] focus:ring-1 focus:ring-[#FF5C1A] text-zinc-900 dark:text-[#F0F2F7]">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Section: Lokasi & Antar Jemput --}}
        <div class="rounded-2xl border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] bg-white dark:bg-[#0D1018] shadow-[0_4px_24px_rgba(0,0,0,0.3)] overflow-hidden">
            <div class="px-5 py-4 bg-zinc-50 dark:bg-[#111520] border-b border-zinc-200 dark:border-[rgba(255,255,255,0.07)]">
                <h3 class="font-bold text-zinc-900 dark:text-[#F0F2F7] text-sm sm:text-base">Lokasi & Layanan Antar Jemput</h3>
            </div>
            <div class="p-4 sm:p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                <div>
                    <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">Latitude Bengkel</label>
                    <input type="text" name="workshop_latitude" value="{{ $settings['workshop_latitude'] }}" placeholder="-6.1687" class="w-full px-4 py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] font-mono focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-zinc-900 dark:text-[#F0F2F7] transition-all">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">Longitude Bengkel</label>
                    <input type="text" name="workshop_longitude" value="{{ $settings['workshop_longitude'] }}" placeholder="106.7450" class="w-full px-4 py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] font-mono focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-zinc-900 dark:text-[#F0F2F7] transition-all">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">Biaya per KM (Rp)</label>
                    <input type="number" name="pickup_cost_per_km" value="{{ $settings['pickup_cost_per_km'] }}" min="0" class="w-full px-4 py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-zinc-900 dark:text-[#F0F2F7] transition-all">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">Jarak Min. (KM)</label>
                    <input type="number" name="pickup_min_km" value="{{ $settings['pickup_min_km'] }}" min="1" class="w-full px-4 py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-zinc-900 dark:text-[#F0F2F7] transition-all">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">Jarak Maks. (KM)</label>
                    <input type="number" name="pickup_max_km" value="{{ $settings['pickup_max_km'] }}" min="1" class="w-full px-4 py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-zinc-900 dark:text-[#F0F2F7] transition-all">
                </div>
            </div>
        </div>

        {{-- Section: Media Sosial --}}
        <div class="rounded-2xl border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] bg-white dark:bg-[#0D1018] shadow-[0_4px_24px_rgba(0,0,0,0.3)] overflow-hidden">
            <div class="px-5 py-4 bg-zinc-50 dark:bg-[#111520] border-b border-zinc-200 dark:border-[rgba(255,255,255,0.07)]">
                <h3 class="font-bold text-zinc-900 dark:text-[#F0F2F7] text-sm sm:text-base">Media Sosial</h3>
            </div>
            <div class="p-4 sm:p-6 grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                <div>
                    <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">WhatsApp</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-zinc-500 dark:text-[#7A8099] text-[14px]">+62</span>
                        <input type="text" name="social_whatsapp" value="{{ $settings['social_whatsapp'] }}" placeholder="8xx-xxxx-xxxx" class="w-full pl-12 pr-4 py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-zinc-900 dark:text-[#F0F2F7] transition-all">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">Instagram</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-zinc-500 dark:text-[#7A8099] text-[14px]">@</span>
                        <input type="text" name="social_instagram" value="{{ $settings['social_instagram'] }}" placeholder="username" class="w-full pl-9 pr-4 py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-zinc-900 dark:text-[#F0F2F7] transition-all">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">Facebook</label>
                    <input type="text" name="social_facebook" value="{{ $settings['social_facebook'] }}" placeholder="URL atau username" class="w-full px-4 py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-zinc-900 dark:text-[#F0F2F7] transition-all">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">TikTok</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-zinc-500 dark:text-[#7A8099] text-[14px]">@</span>
                        <input type="text" name="social_tiktok" value="{{ $settings['social_tiktok'] }}" placeholder="username" class="w-full pl-9 pr-4 py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-zinc-900 dark:text-[#F0F2F7] transition-all">
                    </div>
                </div>
            </div>
        </div>

        {{-- Section: Sistem --}}
        <div class="rounded-2xl border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] bg-white dark:bg-[#0D1018] shadow-[0_4px_24px_rgba(0,0,0,0.3)] overflow-hidden">
            <div class="px-5 py-4 bg-zinc-50 dark:bg-[#111520] border-b border-zinc-200 dark:border-[rgba(255,255,255,0.07)]">
                <h3 class="font-bold text-zinc-900 dark:text-[#F0F2F7] text-sm sm:text-base">Pengaturan Sistem</h3>
            </div>
            <div class="p-4 sm:p-6 grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6">
                <div>
                    <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">Batas Slot Booking/Hari</label>
                    <input type="number" name="booking_slot_limit" value="{{ $settings['booking_slot_limit'] }}" min="1" class="w-full px-4 py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-zinc-900 dark:text-[#F0F2F7] transition-all">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">Pajak (%)</label>
                    <input type="number" name="tax_percentage" value="{{ $settings['tax_percentage'] }}" min="0" max="100" class="w-full px-4 py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-zinc-900 dark:text-[#F0F2F7] transition-all">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">Simbol Mata Uang</label>
                    <input type="text" name="currency_symbol" value="{{ $settings['currency_symbol'] }}" placeholder="Rp" class="w-full px-4 py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-zinc-900 dark:text-[#F0F2F7] transition-all">
                </div>
                <div class="sm:col-span-3 space-y-4" x-data>
                    <div class="flex items-center gap-3">
                        <input type="hidden" name="notif_booking_email" value="0">
                        <input type="checkbox" name="notif_booking_email" value="1" id="notif_email" {{ $settings['notif_booking_email'] ? 'checked' : '' }} class="w-4 h-4 rounded text-[#FF5C1A] bg-zinc-50 dark:bg-[#111520] border-zinc-200 dark:border-[rgba(255,255,255,0.07)] focus:ring-[#FF5C1A]">
                        <label for="notif_email" class="text-[13px] sm:text-[14px] font-medium text-zinc-900 dark:text-[#F0F2F7]">Kirim notifikasi email saat ada booking baru</label>
                    </div>
                    <div class="flex items-center gap-3 flex-wrap sm:flex-nowrap" x-show="document.getElementById('notif_email').checked">
                        <label class="text-xs font-semibold text-zinc-500 dark:text-[#7A8099] w-full sm:w-40 shrink-0">Email Notifikasi:</label>
                        <input type="email" name="notif_email_address" value="{{ $settings['notif_email_address'] }}" placeholder="admin@bengkel.com" class="w-full sm:flex-1 px-4 py-2.5 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-zinc-900 dark:text-[#F0F2F7] transition-all">
                    </div>
                </div>
                <div class="sm:col-span-3 border-t border-zinc-200 dark:border-[rgba(255,255,255,0.07)] pt-6 mt-2">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-[#7A8099] mb-4">Fitur Aplikasi (Aktif / Nonaktif)</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">

                        {{-- Switch 1: Fitur Layanan --}}
                        <div class="flex items-center justify-between p-4.5 rounded-xl border border-zinc-100 dark:border-[rgba(255,255,255,0.05)] bg-zinc-50 dark:bg-[#111520]/40 transition-all hover:border-[rgba(255,92,26,0.15)] hover:bg-zinc-50 dark:bg-[#111520]/60 gap-4">
                            <div class="flex flex-col pr-2">
                                <span class="text-[13px] sm:text-[14px] font-bold text-zinc-900 dark:text-[#F0F2F7]">Fitur Layanan</span>
                                <span class="text-[11px] text-zinc-500 dark:text-[#7A8099] mt-0.5 leading-normal">Aktifkan modul pemilihan jenis servis di form booking pelanggan</span>
                            </div>
                            <label class="relative inline-flex items-center shrink-0 cursor-pointer">
                                <input type="hidden" name="feature_services" value="0">
                                <input type="checkbox" name="feature_services" value="1" id="feature_services" {{ $settings['feature_services'] ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-11 h-6 bg-[#181d2c] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-[#7A8099] peer-checked:after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#FF5C1A]"></div>
                            </label>
                        </div>

                        {{-- Switch 2: Layanan Antar Jemput --}}
                        <div class="flex items-center justify-between p-4.5 rounded-xl border border-zinc-100 dark:border-[rgba(255,255,255,0.05)] bg-zinc-50 dark:bg-[#111520]/40 transition-all hover:border-[rgba(255,92,26,0.15)] hover:bg-zinc-50 dark:bg-[#111520]/60 gap-4">
                            <div class="flex flex-col pr-2">
                                <span class="text-[13px] sm:text-[14px] font-bold text-zinc-900 dark:text-[#F0F2F7]">Layanan Antar Jemput</span>
                                <span class="text-[11px] text-zinc-500 dark:text-[#7A8099] mt-0.5 leading-normal">Aktifkan modul pengantaran/penjemputan kendaraan dengan peta lokasi</span>
                            </div>
                            <label class="relative inline-flex items-center shrink-0 cursor-pointer">
                                <input type="hidden" name="feature_pickup_dropoff" value="0">
                                <input type="checkbox" name="feature_pickup_dropoff" value="1" id="feature_pickup_dropoff" {{ $settings['feature_pickup_dropoff'] ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-11 h-6 bg-[#181d2c] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-[#7A8099] peer-checked:after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#FF5C1A]"></div>
                            </label>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        {{-- Save Button --}}
        <div class="flex justify-end">
            <button type="submit" class="w-full sm:w-auto px-8 py-3.5 bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] text-zinc-900 dark:text-white font-bold rounded-xl hover:shadow-[0_4px_24px_rgba(255,92,26,0.4)] transition-all text-[14px]">
                Simpan Pengaturan
            </button>
        </div>

    </form>
</div>

<script>
    function previewLogo(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                var preview = document.getElementById('logo-preview-new');
                var oldPreview = document.getElementById('logo-preview');
                var placeholder = document.getElementById('logo-placeholder');
                
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                
                if (oldPreview) oldPreview.classList.add('hidden');
                if (placeholder) placeholder.classList.add('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    function toggleDay(day) {
        var checkbox = document.getElementById('is_closed_' + day);
        var timeInputs = document.getElementById('time_inputs_' + day);
        if (checkbox.checked) {
            timeInputs.style.display = 'none';
        } else {
            timeInputs.style.display = 'flex';
        }
    }
</script>

<form id="delete-logo-form" action="{{ route('admin.workshop.delete-logo') }}" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>
