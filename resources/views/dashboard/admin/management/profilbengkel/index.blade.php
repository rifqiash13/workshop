<div class="space-y-8">
    <form method="POST" action="{{ route('admin.workshop.update') }}" class="space-y-8">
        @csrf

        {{-- Section: Profil Bengkel --}}
        <div class="rounded-2xl border border-[rgba(255,255,255,0.07)] bg-[#0D1018] shadow-[0_4px_24px_rgba(0,0,0,0.3)] overflow-hidden">
            <div class="px-6 py-4 bg-[#111520] border-b border-[rgba(255,255,255,0.07)]">
                <h3 class="font-bold text-[#F0F2F7]">Profil Bengkel</h3>
                <p class="text-xs text-[#7A8099] mt-0.5">Informasi utama bengkel yang tampil di website</p>
            </div>
            <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold text-[#7A8099] mb-1.5">Nama Bengkel *</label>
                    <input type="text" name="workshop_name" value="{{ $settings['workshop_name'] }}" required class="w-full px-4 py-3 bg-[#111520] border border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-[#F0F2F7] transition-all">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#7A8099] mb-1.5">Tagline</label>
                    <input type="text" name="workshop_tagline" value="{{ $settings['workshop_tagline'] }}" placeholder="Bengkel Motor Terpercaya" class="w-full px-4 py-3 bg-[#111520] border border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-[#F0F2F7] transition-all">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#7A8099] mb-1.5">Nomor Telepon / WhatsApp</label>
                    <input type="text" name="workshop_phone" value="{{ $settings['workshop_phone'] }}" placeholder="08xx-xxxx-xxxx" class="w-full px-4 py-3 bg-[#111520] border border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-[#F0F2F7] transition-all">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#7A8099] mb-1.5">Email Bengkel</label>
                    <input type="email" name="workshop_email" value="{{ $settings['workshop_email'] }}" placeholder="info@bengkel.com" class="w-full px-4 py-3 bg-[#111520] border border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-[#F0F2F7] transition-all">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#7A8099] mb-1.5">Kota</label>
                    <input type="text" name="workshop_city" value="{{ $settings['workshop_city'] }}" placeholder="Jakarta" class="w-full px-4 py-3 bg-[#111520] border border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-[#F0F2F7] transition-all">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#7A8099] mb-1.5">Alamat Lengkap</label>
                    <textarea name="workshop_address" rows="2" placeholder="Jl. Contoh No.1, Jakarta" class="w-full px-4 py-3 bg-[#111520] border border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-[#F0F2F7] resize-none transition-all">{{ $settings['workshop_address'] }}</textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-[#7A8099] mb-1.5">Deskripsi Bengkel</label>
                    <textarea name="workshop_description" rows="3" placeholder="Deskripsi singkat bengkel Anda..." class="w-full px-4 py-3 bg-[#111520] border border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-[#F0F2F7] resize-none transition-all">{{ $settings['workshop_description'] }}</textarea>
                </div>
            </div>
        </div>

        {{-- Section: Jam Operasional --}}
        <div class="rounded-2xl border border-[rgba(255,255,255,0.07)] bg-[#0D1018] shadow-[0_4px_24px_rgba(0,0,0,0.3)] overflow-hidden">
            <div class="px-6 py-4 bg-[#111520] border-b border-[rgba(255,255,255,0.07)]">
                <h3 class="font-bold text-[#F0F2F7]">Jam Operasional</h3>
            </div>
            <div class="p-6 grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div>
                    <label class="block text-xs font-semibold text-[#7A8099] mb-1.5">Hari Operasional</label>
                    <input type="text" name="open_days" value="{{ $settings['open_days'] }}" placeholder="Senin - Sabtu" class="w-full px-4 py-3 bg-[#111520] border border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-[#F0F2F7] transition-all">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#7A8099] mb-1.5">Jam Buka</label>
                    <input type="time" name="open_time" value="{{ $settings['open_time'] }}" class="w-full px-4 py-3 bg-[#111520] border border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-[#F0F2F7] transition-all">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#7A8099] mb-1.5">Jam Tutup</label>
                    <input type="time" name="close_time" value="{{ $settings['close_time'] }}" class="w-full px-4 py-3 bg-[#111520] border border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-[#F0F2F7] transition-all">
                </div>
                <div class="flex items-center gap-3 sm:col-span-3">
                    <input type="hidden" name="is_open_sunday" value="0">
                    <input type="checkbox" name="is_open_sunday" value="1" id="is_open_sunday" {{ $settings['is_open_sunday'] ? 'checked' : '' }} class="w-4 h-4 rounded text-[#FF5C1A] bg-[#111520] border-[rgba(255,255,255,0.07)] focus:ring-[#FF5C1A]">
                    <label for="is_open_sunday" class="text-[14px] font-medium text-[#F0F2F7]">Buka di hari Minggu</label>
                </div>
            </div>
        </div>

        {{-- Section: Lokasi & Antar Jemput --}}
        <div class="rounded-2xl border border-[rgba(255,255,255,0.07)] bg-[#0D1018] shadow-[0_4px_24px_rgba(0,0,0,0.3)] overflow-hidden">
            <div class="px-6 py-4 bg-[#111520] border-b border-[rgba(255,255,255,0.07)]">
                <h3 class="font-bold text-[#F0F2F7]">Lokasi & Layanan Antar Jemput</h3>
            </div>
            <div class="p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div>
                    <label class="block text-xs font-semibold text-[#7A8099] mb-1.5">Latitude Bengkel</label>
                    <input type="text" name="workshop_latitude" value="{{ $settings['workshop_latitude'] }}" placeholder="-6.1687" class="w-full px-4 py-3 bg-[#111520] border border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] font-mono focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-[#F0F2F7] transition-all">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#7A8099] mb-1.5">Longitude Bengkel</label>
                    <input type="text" name="workshop_longitude" value="{{ $settings['workshop_longitude'] }}" placeholder="106.7450" class="w-full px-4 py-3 bg-[#111520] border border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] font-mono focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-[#F0F2F7] transition-all">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#7A8099] mb-1.5">Biaya per KM (Rp)</label>
                    <input type="number" name="pickup_cost_per_km" value="{{ $settings['pickup_cost_per_km'] }}" min="0" class="w-full px-4 py-3 bg-[#111520] border border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-[#F0F2F7] transition-all">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#7A8099] mb-1.5">Jarak Min. (KM)</label>
                    <input type="number" name="pickup_min_km" value="{{ $settings['pickup_min_km'] }}" min="1" class="w-full px-4 py-3 bg-[#111520] border border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-[#F0F2F7] transition-all">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#7A8099] mb-1.5">Jarak Maks. (KM)</label>
                    <input type="number" name="pickup_max_km" value="{{ $settings['pickup_max_km'] }}" min="1" class="w-full px-4 py-3 bg-[#111520] border border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-[#F0F2F7] transition-all">
                </div>
            </div>
        </div>

        {{-- Section: Media Sosial --}}
        <div class="rounded-2xl border border-[rgba(255,255,255,0.07)] bg-[#0D1018] shadow-[0_4px_24px_rgba(0,0,0,0.3)] overflow-hidden">
            <div class="px-6 py-4 bg-[#111520] border-b border-[rgba(255,255,255,0.07)]">
                <h3 class="font-bold text-[#F0F2F7]">Media Sosial</h3>
            </div>
            <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold text-[#7A8099] mb-1.5">WhatsApp</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-[#7A8099] text-[14px]">+62</span>
                        <input type="text" name="social_whatsapp" value="{{ $settings['social_whatsapp'] }}" placeholder="8xx-xxxx-xxxx" class="w-full pl-12 pr-4 py-3 bg-[#111520] border border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-[#F0F2F7] transition-all">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#7A8099] mb-1.5">Instagram</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-[#7A8099] text-[14px]">@</span>
                        <input type="text" name="social_instagram" value="{{ $settings['social_instagram'] }}" placeholder="username" class="w-full pl-9 pr-4 py-3 bg-[#111520] border border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-[#F0F2F7] transition-all">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#7A8099] mb-1.5">Facebook</label>
                    <input type="text" name="social_facebook" value="{{ $settings['social_facebook'] }}" placeholder="URL atau username" class="w-full px-4 py-3 bg-[#111520] border border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-[#F0F2F7] transition-all">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#7A8099] mb-1.5">TikTok</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-[#7A8099] text-[14px]">@</span>
                        <input type="text" name="social_tiktok" value="{{ $settings['social_tiktok'] }}" placeholder="username" class="w-full pl-9 pr-4 py-3 bg-[#111520] border border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-[#F0F2F7] transition-all">
                    </div>
                </div>
            </div>
        </div>

        {{-- Section: Sistem --}}
        <div class="rounded-2xl border border-[rgba(255,255,255,0.07)] bg-[#0D1018] shadow-[0_4px_24px_rgba(0,0,0,0.3)] overflow-hidden">
            <div class="px-6 py-4 bg-[#111520] border-b border-[rgba(255,255,255,0.07)]">
                <h3 class="font-bold text-[#F0F2F7]">Pengaturan Sistem</h3>
            </div>
            <div class="p-6 grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div>
                    <label class="block text-xs font-semibold text-[#7A8099] mb-1.5">Batas Slot Booking/Hari</label>
                    <input type="number" name="booking_slot_limit" value="{{ $settings['booking_slot_limit'] }}" min="1" class="w-full px-4 py-3 bg-[#111520] border border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-[#F0F2F7] transition-all">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#7A8099] mb-1.5">Pajak (%)</label>
                    <input type="number" name="tax_percentage" value="{{ $settings['tax_percentage'] }}" min="0" max="100" class="w-full px-4 py-3 bg-[#111520] border border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-[#F0F2F7] transition-all">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#7A8099] mb-1.5">Simbol Mata Uang</label>
                    <input type="text" name="currency_symbol" value="{{ $settings['currency_symbol'] }}" placeholder="Rp" class="w-full px-4 py-3 bg-[#111520] border border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-[#F0F2F7] transition-all">
                </div>
                <div class="sm:col-span-3 space-y-4" x-data>
                    <div class="flex items-center gap-3">
                        <input type="hidden" name="notif_booking_email" value="0">
                        <input type="checkbox" name="notif_booking_email" value="1" id="notif_email" {{ $settings['notif_booking_email'] ? 'checked' : '' }} class="w-4 h-4 rounded text-[#FF5C1A] bg-[#111520] border-[rgba(255,255,255,0.07)] focus:ring-[#FF5C1A]">
                        <label for="notif_email" class="text-[14px] font-medium text-[#F0F2F7]">Kirim notifikasi email saat ada booking baru</label>
                    </div>
                    <div class="flex items-center gap-3" x-show="document.getElementById('notif_email').checked">
                        <label class="text-xs font-semibold text-[#7A8099] w-40 shrink-0">Email Notifikasi:</label>
                        <input type="email" name="notif_email_address" value="{{ $settings['notif_email_address'] }}" placeholder="admin@bengkel.com" class="flex-1 px-4 py-2.5 bg-[#111520] border border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-[#F0F2F7] transition-all">
                    </div>
                </div>
            </div>
        </div>

        {{-- Save Button --}}
        <div class="flex justify-end">
            <button type="submit" class="px-8 py-3.5 bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] text-white font-bold rounded-xl hover:shadow-[0_4px_24px_rgba(255,92,26,0.4)] transition-all text-[14px]">
                Simpan Pengaturan
            </button>
        </div>

    </form>
</div>
