<x-auth.layoutuser title="Daftar">
    {{-- Card --}}
    <div class="dark-card rounded-2xl p-6 sm:p-8">
        <div class="mb-6 text-center">
            <h1 class="text-xl sm:text-2xl font-bold mb-2">Buat Akun Pelanggan</h1>
            <p class="text-[13px] text-[#7A8099]">Daftar cepat dengan akun Google Anda.</p>
        </div>

        <x-dashboard.toast top="24px" />

        {{-- Benefits --}}
        <div class="space-y-3 mb-6 p-4 rounded-xl" style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05);">
            <div class="benefit-item">
                <div class="benefit-icon">
                    <svg width="10" height="10" fill="none" stroke="#FF5C1A" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <span>Booking servis motor lebih cepat & mudah</span>
            </div>
            <div class="benefit-item">
                <div class="benefit-icon">
                    <svg width="10" height="10" fill="none" stroke="#FF5C1A" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <span>Pantau status servis motor secara real-time</span>
            </div>
            <div class="benefit-item">
                <div class="benefit-icon">
                    <svg width="10" height="10" fill="none" stroke="#FF5C1A" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <span>Riwayat servis lengkap & notifikasi berkala</span>
            </div>
        </div>

        {{-- Google Register Button --}}
        <a href="{{ route('auth.google.redirect') }}" class="btn-google">
            <svg width="20" height="20" viewBox="0 0 24 24">
                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
            </svg>
            Daftar dengan Google
        </a>

        {{-- Divider --}}
        <div class="relative flex items-center my-5">
            <div class="flex-grow border-t" style="border-color: rgba(255,255,255,0.07);"></div>
            <span class="flex-shrink-0 mx-4 text-xs font-medium text-[#7A8099]">Sudah punya akun?</span>
            <div class="flex-grow border-t" style="border-color: rgba(255,255,255,0.07);"></div>
        </div>

        @if (Route::has('login'))
            <a href="{{ route('login') }}" class="btn-outline-light">
                Masuk ke Akun
            </a>
        @endif
    </div>

    <p class="text-center mt-5 text-[12px] text-[#4A5068] leading-relaxed px-2">
        Dengan mendaftar, Anda menyetujui <span class="text-[#7A8099]">Syarat & Ketentuan</span> serta
        <span class="text-[#7A8099]">Kebijakan Privasi</span> Ari Motor.
    </p>

    <div class="text-center mt-4 text-[12px] text-[#4A5068]">
        &copy; {{ date('Y') }} {{ config('app.name', 'Ari Motor') }}. All rights reserved.
    </div>
</x-auth.layoutuser>
