<div class="space-y-6 sm:space-y-8 animate-in fade-in duration-700">
    
    {{-- Toast Notifikasi --}}
    <div id="test-toast" class="fixed top-4 right-4 z-[9999] max-w-sm rounded-2xl border shadow-[0_20px_40px_rgba(0,0,0,0.5)] p-4 flex items-start gap-3 backdrop-blur-xl translate-x-12 opacity-0 pointer-events-none transition-all duration-300">
        <div id="toast-icon-container" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-zinc-900 dark:text-white"></div>
        <div class="flex-1 min-w-0">
            <div id="toast-title" class="text-[13px] font-bold text-zinc-900 dark:text-[#F0F2F7]"></div>
            <div id="toast-message" class="text-[12px] text-zinc-500 dark:text-[#7A8099] mt-0.5 leading-tight"></div>
        </div>
        <button type="button" onclick="hideToast()" class="text-zinc-500 dark:text-[#7A8099] hover:text-zinc-900 dark:text-[#F0F2F7] transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
    </div>

    <form method="POST" action="{{ route('admin.integrations.store') }}" class="space-y-6 sm:space-y-8">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-8">

            {{-- Kolom Kiri: Email SMTP --}}
            <div class="space-y-6">
                <div class="rounded-2xl border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] bg-white dark:bg-[#0D1018] shadow-[0_4px_24px_rgba(0,0,0,0.3)] overflow-hidden">
                    <div class="px-5 py-4 bg-zinc-50 dark:bg-[#111520] border-b border-zinc-200 dark:border-[rgba(255,255,255,0.07)] flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-[rgba(255,92,26,0.1)] text-[#FF5C1A]">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            </div>
                            <h3 class="font-bold text-zinc-900 dark:text-[#F0F2F7] text-sm sm:text-base">Integrasi Email (SMTP)</h3>
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-[0.1em] text-[#FF5C1A] bg-[rgba(255,92,26,0.1)] px-2.5 py-1 rounded-full border border-[rgba(255,92,26,0.2)]">Otomatis</span>
                    </div>
                    
                    <div class="p-5 sm:p-6 space-y-5">
                        
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">SMTP Host</label>
                                <input type="text" name="smtp_host" value="{{ old('smtp_host', $settings['smtp_host']) }}" placeholder="e.g. smtp.gmail.com" class="w-full px-4 py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] text-zinc-900 dark:text-[#F0F2F7] placeholder:text-[#4A5068] focus:outline-none focus:ring-2 focus:ring-[#FF5C1A]/20 focus:border-[#FF5C1A] transition-all">
                                @error('smtp_host') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">Port</label>
                                <input type="text" name="smtp_port" value="{{ old('smtp_port', $settings['smtp_port']) }}" placeholder="e.g. 587" class="w-full px-4 py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] text-zinc-900 dark:text-[#F0F2F7] placeholder:text-[#4A5068] focus:outline-none focus:ring-2 focus:ring-[#FF5C1A]/20 focus:border-[#FF5C1A] transition-all">
                                @error('smtp_port') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">Enkripsi Keamanan</label>
                            <select name="smtp_encryption" class="w-full px-4 py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] text-zinc-900 dark:text-[#F0F2F7] appearance-none pr-10 focus:outline-none focus:ring-2 focus:ring-[#FF5C1A]/20 focus:border-[#FF5C1A] transition-all">
                                <option value="none" {{ old('smtp_encryption', $settings['smtp_encryption']) === 'none' ? 'selected' : '' }}>Tanpa Enkripsi (None)</option>
                                <option value="tls" {{ old('smtp_encryption', $settings['smtp_encryption']) === 'tls' ? 'selected' : '' }}>TLS</option>
                                <option value="ssl" {{ old('smtp_encryption', $settings['smtp_encryption']) === 'ssl' ? 'selected' : '' }}>SSL</option>
                            </select>
                            @error('smtp_encryption') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">Username SMTP</label>
                                <input type="text" name="smtp_username" value="{{ old('smtp_username', $settings['smtp_username']) }}" placeholder="e.g. email@gmail.com" class="w-full px-4 py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] text-zinc-900 dark:text-[#F0F2F7] placeholder:text-[#4A5068] focus:outline-none focus:ring-2 focus:ring-[#FF5C1A]/20 focus:border-[#FF5C1A] transition-all">
                                @error('smtp_username') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">Password / Token SMTP</label>
                                <input type="password" name="smtp_password" value="{{ old('smtp_password', $settings['smtp_password']) }}" placeholder="••••••••••••••••" class="w-full px-4 py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] text-zinc-900 dark:text-[#F0F2F7] placeholder:text-[#4A5068] focus:outline-none focus:ring-2 focus:ring-[#FF5C1A]/20 focus:border-[#FF5C1A] transition-all">
                                @error('smtp_password') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <hr class="border-zinc-100 dark:border-[rgba(255,255,255,0.05)]">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">Alamat Email Pengirim</label>
                                <input type="email" name="smtp_from_address" value="{{ old('smtp_from_address', $settings['smtp_from_address']) }}" placeholder="e.g. noreply@arimotor.site" class="w-full px-4 py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] text-zinc-900 dark:text-[#F0F2F7] placeholder:text-[#4A5068] focus:outline-none focus:ring-2 focus:ring-[#FF5C1A]/20 focus:border-[#FF5C1A] transition-all">
                                @error('smtp_from_address') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">Nama Pengirim</label>
                                <input type="text" name="smtp_from_name" value="{{ old('smtp_from_name', $settings['smtp_from_name']) }}" placeholder="e.g. AriMotor Workshop" class="w-full px-4 py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] text-zinc-900 dark:text-[#F0F2F7] placeholder:text-[#4A5068] focus:outline-none focus:ring-2 focus:ring-[#FF5C1A]/20 focus:border-[#FF5C1A] transition-all">
                                @error('smtp_from_name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Uji Koneksi SMTP Card --}}
                <div class="rounded-2xl border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] bg-zinc-50 dark:bg-[#0C1017] p-5 sm:p-6 space-y-4">
                    <h4 class="text-xs font-bold uppercase tracking-[0.12em] text-zinc-500 dark:text-[#7A8099]">Uji Coba Koneksi SMTP</h4>
                    <p class="text-[12px] text-zinc-500 dark:text-[#7A8099] leading-relaxed">Kirim email pengujian untuk memastikan konfigurasi SMTP Anda bekerja dengan lancar.</p>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <input type="email" id="test_recipient_email" placeholder="Masukkan email penerima..." class="flex-1 px-4 py-3 bg-white dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[13px] text-zinc-900 dark:text-[#F0F2F7] placeholder:text-zinc-400 dark:placeholder:text-[#4A5068] focus:outline-none focus:ring-2 focus:ring-[#FF5C1A]/20 focus:border-[#FF5C1A] transition-all">
                        <button type="button" id="btn-test-email" onclick="performEmailTest()" class="px-5 py-3 rounded-xl bg-[#FF5C1A] hover:bg-[#FF7A3D] text-white font-bold text-[13px] transition-all flex items-center justify-center gap-2 shrink-0 shadow-[0_4px_12px_rgba(255,92,26,0.25)]">
                            <svg id="email-loader" class="animate-spin h-4 w-4 text-zinc-900 dark:text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            <span>Uji Kirim Email</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: WhatsApp Gateway --}}
            <div class="space-y-6">
                <div class="rounded-2xl border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] bg-white dark:bg-[#0D1018] shadow-[0_4px_24px_rgba(0,0,0,0.3)] overflow-hidden">
                    <div class="px-5 py-4 bg-zinc-50 dark:bg-[#111520] border-b border-zinc-200 dark:border-[rgba(255,255,255,0.07)] flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-[rgba(74,222,128,0.1)] text-[#4ade80]">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                            </div>
                            <h3 class="font-bold text-zinc-900 dark:text-[#F0F2F7] text-sm sm:text-base">Integrasi WhatsApp Gateway</h3>
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-[0.1em] text-[#4ade80] bg-[rgba(74,222,128,0.1)] px-2.5 py-1 rounded-full border border-[rgba(74,222,128,0.2)]">Otomatis</span>
                    </div>

                    <div class="p-5 sm:p-6 space-y-5">
                        
                        <div>
                            <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">Provider Gateway WhatsApp</label>
                            <select name="wa_provider" id="wa_provider" onchange="adjustWhatsAppProviderFields()" class="w-full px-4 py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] text-zinc-900 dark:text-[#F0F2F7] appearance-none pr-10 focus:outline-none focus:ring-2 focus:ring-[#FF5C1A]/20 focus:border-[#FF5C1A] transition-all">
                                <option value="fonnte" {{ old('wa_provider', $settings['wa_provider']) === 'fonnte' ? 'selected' : '' }}>Fonnte (Rekomendasi)</option>
                                <option value="wablas" {{ old('wa_provider', $settings['wa_provider']) === 'wablas' ? 'selected' : '' }}>Wablas</option>
                                <option value="starsender" {{ old('wa_provider', $settings['wa_provider']) === 'starsender' ? 'selected' : '' }}>Starsender</option>
                                <option value="ruangwa" {{ old('wa_provider', $settings['wa_provider']) === 'ruangwa' ? 'selected' : '' }}>RuangWA</option>
                                <option value="custom" {{ old('wa_provider', $settings['wa_provider']) === 'custom' ? 'selected' : '' }}>Custom Webhook / API Send</option>
                            </select>
                            @error('wa_provider') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">API Endpoint URL (Opsional)</label>
                            <input type="text" name="wa_api_url" id="wa_api_url" value="{{ old('wa_api_url', $settings['wa_api_url']) }}" placeholder="Biarkan kosong untuk default provider" class="w-full px-4 py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] text-zinc-900 dark:text-[#F0F2F7] placeholder:text-[#4A5068] focus:outline-none focus:ring-2 focus:ring-[#FF5C1A]/20 focus:border-[#FF5C1A] transition-all">
                            <span id="wa_api_url_help" class="block text-[11px] text-zinc-500 dark:text-[#7A8099] mt-1.5">Secara default menggunakan endpoint bawaan provider yang terpilih.</span>
                            @error('wa_api_url') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">API Token / API Key</label>
                            <input type="password" name="wa_api_token" value="{{ old('wa_api_token', $settings['wa_api_token']) }}" placeholder="••••••••••••••••••••••••••••••••" class="w-full px-4 py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] text-zinc-900 dark:text-[#F0F2F7] placeholder:text-[#4A5068] focus:outline-none focus:ring-2 focus:ring-[#FF5C1A]/20 focus:border-[#FF5C1A] transition-all">
                            @error('wa_api_token') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">Nomor Pengirim (Gateway/Sender Phone) - Opsional</label>
                            <input type="text" name="wa_sender_phone" value="{{ old('wa_sender_phone', $settings['wa_sender_phone']) }}" placeholder="e.g. 6281234567890" class="w-full px-4 py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[14px] text-zinc-900 dark:text-[#F0F2F7] placeholder:text-[#4A5068] focus:outline-none focus:ring-2 focus:ring-[#FF5C1A]/20 focus:border-[#FF5C1A] transition-all">
                            @error('wa_sender_phone') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                    </div>
                </div>

                {{-- Uji Koneksi WA Card --}}
                <div class="rounded-2xl border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] bg-zinc-50 dark:bg-[#0C1017] p-5 sm:p-6 space-y-4">
                    <h4 class="text-xs font-bold uppercase tracking-[0.12em] text-zinc-500 dark:text-[#7A8099]">Uji Coba WhatsApp Gateway</h4>
                    <p class="text-[12px] text-zinc-500 dark:text-[#7A8099] leading-relaxed">Kirim pesan WhatsApp pengujian untuk memastikan kredensial API Gateway terhubung dengan benar.</p>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <input type="text" id="test_recipient_phone" placeholder="Format: 62812xxxxxx (Negara + Nomor)..." class="flex-1 px-4 py-3 bg-white dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[13px] text-zinc-900 dark:text-[#F0F2F7] placeholder:text-zinc-400 dark:placeholder:text-[#4A5068] focus:outline-none focus:ring-2 focus:ring-[#FF5C1A]/20 focus:border-[#FF5C1A] transition-all">
                        <button type="button" id="btn-test-wa" onclick="performWhatsAppTest()" class="px-5 py-3 rounded-xl bg-[#FF5C1A] hover:bg-[#FF7A3D] text-white font-bold text-[13px] transition-all flex items-center justify-center gap-2 shrink-0 shadow-[0_4px_12px_rgba(255,92,26,0.25)]">
                            <svg id="wa-loader" class="animate-spin h-4 w-4 text-zinc-900 dark:text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            <span>Uji Kirim WA</span>
                        </button>
                    </div>
                </div>
            </div>

        </div>

        {{-- Save Button --}}
        <div class="flex justify-end pt-4 sm:pt-6 border-t border-zinc-100 dark:border-[rgba(255,255,255,0.05)] pb-6 sm:pb-0">
            <button type="submit" class="w-full sm:w-auto px-6 sm:px-8 py-3.5 bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] text-white font-bold rounded-xl hover:shadow-[0_4px_24px_rgba(255,92,26,0.4)] transition-all text-[14px] flex justify-center items-center">
                Simpan Konfigurasi Integrasi
            </button>
        </div>

    </form>
</div>

<script>
    function adjustWhatsAppProviderFields() {
        const providerSelect = document.getElementById('wa_provider');
        const urlInput = document.getElementById('wa_api_url');
        const urlHelp = document.getElementById('wa_api_url_help');
        
        if (!providerSelect || !urlInput) return;

        const val = providerSelect.value;
        if (val === 'fonnte') {
            urlInput.placeholder = 'e.g. https://api.fonnte.com/send';
            if (urlHelp) urlHelp.innerText = 'Secara default menggunakan endpoint bawaan Fonnte.';
        } else if (val === 'wablas') {
            urlInput.placeholder = 'e.g. https://api.wablas.com/api/send-message';
            if (urlHelp) urlHelp.innerText = 'Secara default menggunakan endpoint bawaan Wablas.';
        } else if (val === 'starsender') {
            urlInput.placeholder = 'e.g. https://api.starsender.online/api/send';
            if (urlHelp) urlHelp.innerText = 'Secara default menggunakan endpoint bawaan Starsender.';
        } else if (val === 'ruangwa') {
            urlInput.placeholder = 'e.g. https://ruangwa.com/api/send';
            if (urlHelp) urlHelp.innerText = 'Secara default menggunakan endpoint bawaan RuangWA.';
        } else {
            urlInput.placeholder = 'Wajib diisi! Masukkan API Endpoint pengiriman kustom Anda';
            if (urlHelp) urlHelp.innerText = 'Masukkan URL endpoint API gateway kustom lengkap Anda.';
        }
    }

    // Initialize provider fields
    document.addEventListener('DOMContentLoaded', () => {
        adjustWhatsAppProviderFields();
    });

    // Toast show helper
    function showToast(type, title, message) {
        const toast = document.getElementById('test-toast');
        const iconCont = document.getElementById('toast-icon-container');
        const titleEl = document.getElementById('toast-title');
        const msgEl = document.getElementById('toast-message');

        if (!toast || !iconCont || !titleEl || !msgEl) return;

        titleEl.innerText = title;
        msgEl.innerText = message;

        if (type === 'success') {
            toast.className = "fixed top-4 right-4 z-[9999] max-w-sm rounded-2xl border border-[rgba(74,222,128,0.2)] bg-white dark:bg-[#0D1018]/95 p-4 flex items-start gap-3 backdrop-blur-xl transition-all duration-300 opacity-100 shadow-[0_20px_40px_rgba(74,222,128,0.15)]";
            iconCont.className = "flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[rgba(74,222,128,0.1)] text-[#4ade80]";
            iconCont.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>`;
        } else {
            toast.className = "fixed top-4 right-4 z-[9999] max-w-sm rounded-2xl border border-[rgba(239,68,68,0.2)] bg-white dark:bg-[#0D1018]/95 p-4 flex items-start gap-3 backdrop-blur-xl transition-all duration-300 opacity-100 shadow-[0_20px_40px_rgba(239,68,68,0.15)]";
            iconCont.className = "flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[rgba(239,68,68,0.1)] text-[#ef4444]";
            iconCont.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>`;
        }

        toast.style.transform = "translateX(0)";
        toast.style.pointerEvents = "auto";
        
        // Auto hide after 6 seconds
        window.toastTimeout = setTimeout(() => {
            hideToast();
        }, 6000);
    }

    function hideToast() {
        const toast = document.getElementById('test-toast');
        if (!toast) return;
        toast.style.transform = "translateX(12px)";
        toast.style.opacity = "0";
        toast.style.pointerEvents = "none";
        if (window.toastTimeout) {
            clearTimeout(window.toastTimeout);
        }
    }

    function performEmailTest() {
        const emailInput = document.getElementById('test_recipient_email');
        const btn = document.getElementById('btn-test-email');
        const loader = document.getElementById('email-loader');

        if (!emailInput || !btn) return;
        
        const val = emailInput.value.trim();
        if (!val) {
            showToast('error', 'Validasi Pengujian', 'Harap masukkan alamat email penerima terlebih dahulu.');
            return;
        }

        btn.disabled = true;
        loader.classList.remove('hidden');
        hideToast();

        fetch("{{ route('admin.integrations.test_mail') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ test_email: val })
        })
        .then(response => response.json().then(data => ({ status: response.status, body: data })))
        .then(res => {
            btn.disabled = false;
            loader.classList.add('hidden');
            if (res.body.success) {
                showToast('success', 'Uji Coba SMTP Berhasil', res.body.message);
                emailInput.value = '';
            } else {
                showToast('error', 'Uji Coba SMTP Gagal', res.body.message || 'Terjadi kesalahan sistem.');
            }
        })
        .catch(err => {
            btn.disabled = false;
            loader.classList.add('hidden');
            showToast('error', 'Koneksi Gagal', 'Gagal menghubungi server backend.');
            console.error(err);
        });
    }

    function performWhatsAppTest() {
        const phoneInput = document.getElementById('test_recipient_phone');
        const btn = document.getElementById('btn-test-wa');
        const loader = document.getElementById('wa-loader');

        if (!phoneInput || !btn) return;

        const val = phoneInput.value.trim();
        if (!val) {
            showToast('error', 'Validasi Pengujian', 'Harap masukkan nomor HP penerima terlebih dahulu.');
            return;
        }

        btn.disabled = true;
        loader.classList.remove('hidden');
        hideToast();

        fetch("{{ route('admin.integrations.test_wa') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ test_phone: val })
        })
        .then(response => response.json().then(data => ({ status: response.status, body: data })))
        .then(res => {
            btn.disabled = false;
            loader.classList.add('hidden');
            if (res.body.success) {
                showToast('success', 'Uji Coba WA Berhasil', res.body.message);
                phoneInput.value = '';
            } else {
                showToast('error', 'Uji Coba WA Gagal', res.body.message || 'Terjadi kesalahan gateway.');
            }
        })
        .catch(err => {
            btn.disabled = false;
            loader.classList.add('hidden');
            showToast('error', 'Koneksi Gagal', 'Gagal menghubungi server backend.');
            console.error(err);
        });
    }
</script>
