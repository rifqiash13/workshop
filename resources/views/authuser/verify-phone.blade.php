<x-auth.layoutuser title="Lengkapi Nomor WhatsApp">
    {{-- Card --}}
    <div class="dark-card rounded-2xl p-6 sm:p-8">
        <div class="mb-6 text-center">
            <h1 class="text-xl sm:text-2xl font-bold mb-2 text-[#F0F2F7]">Nomor WhatsApp</h1>
            <p class="text-[13px] text-[#7A8099]">Silakan masukkan nomor WhatsApp aktif Anda untuk menyelesaikan pendaftaran profil pelanggan.</p>
        </div>

        <x-dashboard.toast top="24px" />

        <form method="POST" action="{{ route('user.verify-phone.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="phone" class="block text-xs font-semibold text-[#7A8099] mb-1.5">Nomor WhatsApp *</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-xs font-medium text-[#4A5068]">
                        {{-- WhatsApp / Phone Icon SVG --}}
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[#7A8099]"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    </span>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" placeholder="Contoh: 08123456789" required autofocus
                        class="w-full pl-11 pr-4 py-3 bg-[#111520] border border-[rgba(255,255,255,0.07)] rounded-xl text-[13px] sm:text-[14px] text-[#F0F2F7] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] focus:outline-none transition-all placeholder-[#4A5068]"
                        style="outline: none;">
                </div>
                @error('phone') 
                    <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> 
                @enderror
                <p class="mt-1.5 text-[11px] text-[#5C637E] leading-relaxed">Format yang diterima: 08XXXXXXXXXX atau 628XXXXXXXXXX. Nomor ini akan digunakan untuk mengirimkan notifikasi booking servis motor Anda.</p>
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full flex items-center justify-center py-3 bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] text-white font-bold rounded-xl hover:shadow-[0_4px_24px_rgba(255,92,26,0.4)] hover:brightness-105 active:scale-[0.98] transition-all text-sm">
                    Simpan & Lanjutkan
                </button>
            </div>
        </form>

        {{-- Divider --}}
        <div class="relative flex items-center my-5">
            <div class="flex-grow border-t" style="border-color: rgba(255,255,255,0.07);"></div>
            <span class="flex-shrink-0 mx-4 text-xs font-medium text-[#7A8099]">Bukan akun Anda?</span>
            <div class="flex-grow border-t" style="border-color: rgba(255,255,255,0.07);"></div>
        </div>

        {{-- Logout form --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full btn-outline-light text-xs font-semibold text-[#F0F2F7] flex items-center justify-center gap-2">
                {{-- Logout icon --}}
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Keluar / Logout
            </button>
        </form>
    </div>

    <div class="text-center mt-6 text-[12px] text-[#4A5068]">
        &copy; {{ date('Y') }} {{ config('app.name', 'Ari Motor') }}. All rights reserved.
    </div>
</x-auth.layoutuser>
