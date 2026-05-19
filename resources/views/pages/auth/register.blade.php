<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('AM.png') }}?v=2">
    <link rel="shortcut icon" type="image/png" href="{{ asset('AM.png') }}?v=2">
    <title>Daftar - {{ config('app.name', 'Ari Motor') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Syne:wght@700;800&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'DM Sans', sans-serif; background-color: #080A0F; color: #F0F2F7; }
        h1, h2, h3, h4, .brand-text { font-family: 'Syne', sans-serif; }
        .dark-card {
            background: #0D1018;
            border: 1px solid rgba(255, 255, 255, 0.07);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }
        .pattern-overlay {
            background-image: linear-gradient(rgba(255,255,255,0.02) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(255,255,255,0.02) 1px, transparent 1px);
            background-size: 60px 60px;
        }
        .btn-google {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: 100%;
            padding: 13px 20px;
            border-radius: 12px;
            background: #fff;
            color: #1F2937;
            font-size: 15px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.25s;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        .btn-google:hover {
            background: #f9f9f9;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        }
        .btn-outline-light {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 13px 20px;
            border-radius: 12px;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.1);
            color: #F0F2F7;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.25s;
        }
        .btn-outline-light:hover {
            background: rgba(255,255,255,0.08);
            border-color: rgba(255,255,255,0.2);
        }
        /* Benefit list */
        .benefit-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 13px;
            color: #94A3B8;
            line-height: 1.5;
        }
        .benefit-icon {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: rgba(255,92,26,0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 1px;
        }

        /* === ALERTS (MAC-STYLE TOAST) === */
        .toast-container {
            position: fixed;
            top: 24px;
            right: 24px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 12px;
            pointer-events: none;
        }
        .mac-toast {
            pointer-events: auto;
            background: rgba(13, 16, 24, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
            border-radius: 16px;
            padding: 16px 20px;
            display: flex;
            align-items: flex-start;
            gap: 14px;
            min-width: 320px;
            max-width: 420px;
            color: #f0f2f7;
            animation: slideInRight 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            transition: all 0.3s ease;
        }
        .mac-toast.success {
            border-left: 4px solid #10b981;
        }
        .mac-toast.error {
            border-left: 4px solid #ef4444;
        }
        .mac-toast.success .toast-icon { color: #10b981; }
        .mac-toast.error .toast-icon { color: #ef4444; }
        .toast-icon { flex-shrink: 0; margin-top: 2px; }
        .toast-content { font-size: 13px; line-height: 1.5; flex: 1; font-weight: 600; font-family: 'DM Sans', sans-serif !important; }
        .toast-close {
            background: none; border: none; color: #7a8099; font-size: 18px; cursor: pointer; padding: 0; line-height: 1; margin-top: -1px; transition: color 0.2s;
        }
        .toast-close:hover { color: #fff; }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(100px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateX(0) scale(1);
            }
        }
    </style>
</head>
<body class="antialiased min-h-screen relative overflow-x-hidden py-10 px-4 sm:px-6 flex flex-col">

    {{-- Background --}}
    <div class="fixed inset-0 pointer-events-none z-0">
        <div class="absolute inset-0 pattern-overlay"></div>
        <div class="absolute -top-[30%] -right-[10%] w-[800px] h-[800px] rounded-full"
             style="background: radial-gradient(circle, rgba(255,92,26,0.12) 0%, transparent 60%);"></div>
        <div class="absolute -bottom-[30%] -left-[10%] w-[800px] h-[800px] rounded-full"
             style="background: radial-gradient(circle, rgba(255,92,26,0.08) 0%, transparent 60%);"></div>
    </div>

    <div class="relative z-10 w-full max-w-sm mx-auto my-auto flex-shrink-0 py-6">

        @php
            $wName = \App\Models\Setting::get('workshop_name', 'Ari Motor');
            $wLogo = \App\Models\Setting::get('workshop_logo');
            $parts = explode(' ', $wName, 2);
            $first = $parts[0] ?? '';
            $rest = $parts[1] ?? '';
        @endphp
        <div class="text-center mb-6 sm:mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center justify-center gap-2 text-2xl sm:text-3xl font-extrabold brand-text hover:opacity-80 transition-opacity" style="text-decoration: none; color: #F0F2F7;">
                @if($wLogo)
                    <img src="{{ Storage::url($wLogo) }}" alt="{{ $wName }}" style="height: 36px; width: auto; object-fit: contain;">
                @endif
                <span>
                    <span style="color: #FF5C1A;">{{ $first }}</span>{{ $rest }}
                </span>
            </a>
        </div>

        {{-- Card --}}
        <div class="dark-card rounded-2xl p-6 sm:p-8">
            <div class="mb-6 text-center">
                <h1 class="text-xl sm:text-2xl font-bold mb-2">Buat Akun Pelanggan</h1>
                <p class="text-[13px] text-[#7A8099]">Daftar cepat dengan akun Google Anda.</p>
            </div>

            <!-- MAC-STYLE TOAST CONTAINER -->
            <div class="toast-container">
                @if(session('success'))
                    <div class="mac-toast success" x-data="{ show: true }" x-show="show" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" x-init="setTimeout(() => show = false, 5000)">
                        <div class="toast-icon">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div class="toast-content">{{ session('success') }}</div>
                        <button @click="show = false" class="toast-close">&times;</button>
                    </div>
                @endif
                @if(session('status'))
                    <div class="mac-toast success" x-data="{ show: true }" x-show="show" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" x-init="setTimeout(() => show = false, 5000)">
                        <div class="toast-icon">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div class="toast-content">{{ session('status') }}</div>
                        <button @click="show = false" class="toast-close">&times;</button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="mac-toast error" x-data="{ show: true }" x-show="show" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" x-init="setTimeout(() => show = false, 5000)">
                        <div class="toast-icon">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        </div>
                        <div class="toast-content">{{ session('error') }}</div>
                        <button @click="show = false" class="toast-close">&times;</button>
                    </div>
                @endif
                @if($errors->any())
                    @foreach($errors->all() as $error)
                        <div class="mac-toast error" x-data="{ show: true }" x-show="show" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" x-init="setTimeout(() => show = false, 6000)">
                            <div class="toast-icon">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            </div>
                            <div class="toast-content">{{ $error }}</div>
                            <button @click="show = false" class="toast-close">&times;</button>
                        </div>
                    @endforeach
                @endif
            </div>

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
    </div>

</body>
</html>
