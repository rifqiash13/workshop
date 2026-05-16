<div class="space-y-8">

    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-8">
        @csrf

        {{-- Section: Profil Bengkel --}}
        <div class="rounded-2xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900 overflow-hidden">
            <div class="px-6 py-4 bg-zinc-50 dark:bg-zinc-800/50 border-b border-zinc-200 dark:border-zinc-800">
                <h3 class="font-bold text-zinc-900 dark:text-white">🏪 Profil Bengkel</h3>
                <p class="text-xs text-zinc-500 mt-0.5">Informasi utama bengkel yang tampil di website</p>
            </div>
            <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5">Nama Bengkel *</label>
                    <input type="text" name="workshop_name" value="{{ $settings['workshop_name'] }}" required class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5">Tagline</label>
                    <input type="text" name="workshop_tagline" value="{{ $settings['workshop_tagline'] }}" placeholder="Bengkel Motor Terpercaya" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5">Nomor Telepon / WhatsApp</label>
                    <input type="text" name="workshop_phone" value="{{ $settings['workshop_phone'] }}" placeholder="08xx-xxxx-xxxx" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5">Email Bengkel</label>
                    <input type="email" name="workshop_email" value="{{ $settings['workshop_email'] }}" placeholder="info@bengkel.com" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5">Kota</label>
                    <input type="text" name="workshop_city" value="{{ $settings['workshop_city'] }}" placeholder="Jakarta" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5">Alamat Lengkap</label>
                    <textarea name="workshop_address" rows="2" placeholder="Jl. Contoh No.1, Jakarta" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white resize-none">{{ $settings['workshop_address'] }}</textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5">Deskripsi Bengkel</label>
                    <textarea name="workshop_description" rows="3" placeholder="Deskripsi singkat bengkel Anda..." class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white resize-none">{{ $settings['workshop_description'] }}</textarea>
                </div>
            </div>
        </div>

        {{-- Section: Jam Operasional --}}
        <div class="rounded-2xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900 overflow-hidden">
            <div class="px-6 py-4 bg-zinc-50 dark:bg-zinc-800/50 border-b border-zinc-200 dark:border-zinc-800">
                <h3 class="font-bold text-zinc-900 dark:text-white">🕐 Jam Operasional</h3>
            </div>
            <div class="p-6 grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5">Hari Operasional</label>
                    <input type="text" name="open_days" value="{{ $settings['open_days'] }}" placeholder="Senin - Sabtu" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5">Jam Buka</label>
                    <input type="time" name="open_time" value="{{ $settings['open_time'] }}" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5">Jam Tutup</label>
                    <input type="time" name="close_time" value="{{ $settings['close_time'] }}" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
                </div>
                <div class="flex items-center gap-3 sm:col-span-3">
                    <input type="hidden" name="is_open_sunday" value="0">
                    <input type="checkbox" name="is_open_sunday" value="1" id="is_open_sunday" {{ $settings['is_open_sunday'] ? 'checked' : '' }} class="w-4 h-4 rounded text-orange-500">
                    <label for="is_open_sunday" class="text-sm font-medium text-zinc-700 dark:text-zinc-300">Buka di hari Minggu</label>
                </div>
            </div>
        </div>

        {{-- Section: Lokasi & Antar Jemput --}}
        <div class="rounded-2xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900 overflow-hidden">
            <div class="px-6 py-4 bg-zinc-50 dark:bg-zinc-800/50 border-b border-zinc-200 dark:border-zinc-800">
                <h3 class="font-bold text-zinc-900 dark:text-white">📍 Lokasi & Layanan Antar Jemput</h3>
            </div>
            <div class="p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5">Latitude Bengkel</label>
                    <input type="text" name="workshop_latitude" value="{{ $settings['workshop_latitude'] }}" placeholder="-6.1687" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm font-mono focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5">Longitude Bengkel</label>
                    <input type="text" name="workshop_longitude" value="{{ $settings['workshop_longitude'] }}" placeholder="106.7450" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm font-mono focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5">Biaya per KM (Rp)</label>
                    <input type="number" name="pickup_cost_per_km" value="{{ $settings['pickup_cost_per_km'] }}" min="0" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5">Jarak Min. (KM)</label>
                    <input type="number" name="pickup_min_km" value="{{ $settings['pickup_min_km'] }}" min="1" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5">Jarak Maks. (KM)</label>
                    <input type="number" name="pickup_max_km" value="{{ $settings['pickup_max_km'] }}" min="1" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
                </div>
            </div>
        </div>

        {{-- Section: Media Sosial --}}
        <div class="rounded-2xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900 overflow-hidden">
            <div class="px-6 py-4 bg-zinc-50 dark:bg-zinc-800/50 border-b border-zinc-200 dark:border-zinc-800">
                <h3 class="font-bold text-zinc-900 dark:text-white">📱 Media Sosial</h3>
            </div>
            <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5">WhatsApp</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-zinc-400 text-sm">+62</span>
                        <input type="text" name="social_whatsapp" value="{{ $settings['social_whatsapp'] }}" placeholder="8xx-xxxx-xxxx" class="w-full pl-12 pr-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5">Instagram</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-zinc-400 text-sm">@</span>
                        <input type="text" name="social_instagram" value="{{ $settings['social_instagram'] }}" placeholder="username" class="w-full pl-8 pr-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5">Facebook</label>
                    <input type="text" name="social_facebook" value="{{ $settings['social_facebook'] }}" placeholder="URL atau username" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5">TikTok</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-zinc-400 text-sm">@</span>
                        <input type="text" name="social_tiktok" value="{{ $settings['social_tiktok'] }}" placeholder="username" class="w-full pl-8 pr-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
                    </div>
                </div>
            </div>
        </div>

        {{-- Section: Sistem --}}
        <div class="rounded-2xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900 overflow-hidden">
            <div class="px-6 py-4 bg-zinc-50 dark:bg-zinc-800/50 border-b border-zinc-200 dark:border-zinc-800">
                <h3 class="font-bold text-zinc-900 dark:text-white">⚙️ Pengaturan Sistem</h3>
            </div>
            <div class="p-6 grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5">Batas Slot Booking/Hari</label>
                    <input type="number" name="booking_slot_limit" value="{{ $settings['booking_slot_limit'] }}" min="1" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5">Pajak (%)</label>
                    <input type="number" name="tax_percentage" value="{{ $settings['tax_percentage'] }}" min="0" max="100" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5">Simbol Mata Uang</label>
                    <input type="text" name="currency_symbol" value="{{ $settings['currency_symbol'] }}" placeholder="Rp" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
                </div>
                <div class="sm:col-span-3 space-y-3">
                    <div class="flex items-center gap-3">
                        <input type="hidden" name="notif_booking_email" value="0">
                        <input type="checkbox" name="notif_booking_email" value="1" id="notif_email" {{ $settings['notif_booking_email'] ? 'checked' : '' }} class="w-4 h-4 rounded text-orange-500">
                        <label for="notif_email" class="text-sm font-medium text-zinc-700 dark:text-zinc-300">Kirim notifikasi email saat ada booking baru</label>
                    </div>
                    <div class="flex items-center gap-3" x-show="document.getElementById('notif_email').checked">
                        <label class="text-xs font-semibold text-zinc-500 w-40 shrink-0">Email Notifikasi:</label>
                        <input type="email" name="notif_email_address" value="{{ $settings['notif_email_address'] }}" placeholder="admin@bengkel.com" class="flex-1 px-4 py-2.5 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
                    </div>
                </div>
            </div>
        </div>

        {{-- Save Button --}}
        <div class="flex justify-end">
            <button type="submit" class="px-8 py-3.5 bg-slate-900 hover:bg-orange-500 text-white font-bold rounded-2xl transition-colors shadow-sm text-sm">
                Simpan Pengaturan
            </button>
        </div>

    </form>
</div>
