<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('AM.png') }}?v=2">
    <link rel="shortcut icon" type="image/png" href="{{ asset('AM.png') }}?v=2">
    <title>Admin - {{ config('app.name', 'Ari Motor') }}</title>
    {{-- Prevent indexing by search engines --}}
    <meta name="robots" content="noindex, nofollow">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Syne:wght@700;800&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'DM Sans', sans-serif; background-color: #060810; color: #F0F2F7; }
        h1, h2, h3, h4, .brand-text { font-family: 'Syne', sans-serif; }

        /* Slightly different tint from user login to distinguish admin panel */
        .admin-card {
            background: #0A0D16;
            border: 1px solid rgba(255, 255, 255, 0.07);
            box-shadow: 0 20px 60px rgba(0,0,0,0.6), 0 0 0 1px rgba(255, 92, 26, 0.05);
        }
        .form-input {
            background: #0D1020;
            border: 1px solid rgba(255, 255, 255, 0.07);
            color: #F0F2F7;
            width: 100%;
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 14px;
            transition: all 0.3s;
        }
        .form-input:focus {
            border-color: #FF5C1A;
            box-shadow: 0 0 0 2px rgba(255, 92, 26, 0.2);
            outline: none;
        }
        .form-input::placeholder { color: #3A4060; }
        .btn-admin {
            background: linear-gradient(135deg, #FF5C1A, #FF7A3D);
            box-shadow: 0 6px 20px rgba(255, 92, 26, 0.35);
            transition: all 0.25s;
            width: 100%;
            padding: 14px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            color: white;
            border: none;
            cursor: pointer;
        }
        .btn-admin:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 28px rgba(255, 92, 26, 0.45);
        }
        .btn-admin:active { transform: translateY(0); }
        .pattern-overlay {
            background-image: linear-gradient(rgba(255,255,255,0.015) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(255,255,255,0.015) 1px, transparent 1px);
            background-size: 60px 60px;
        }
        /* Admin shield badge */
        .admin-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 999px;
            background: rgba(255,92,26,0.1);
            border: 1px solid rgba(255,92,26,0.2);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #FF5C1A;
        }
        .security-note {
            font-size: 12px;
            color: #3A4060;
            text-align: center;
            line-height: 1.6;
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
        
        /* Google button */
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
            box-sizing: border-box;
        }
        .btn-google:hover {
            background: #f9f9f9;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        }
        .btn-google:active { transform: translateY(0); }
    </style>
</head>
<body class="antialiased min-h-screen relative overflow-x-hidden py-10 px-4 sm:px-6 flex flex-col">

    {{-- Background --}}
    <div class="fixed inset-0 pointer-events-none z-0">
        <div class="absolute inset-0 pattern-overlay"></div>
        {{-- Subtle blue-ish tint to distinguish from user login --}}
        <div class="absolute -top-[30%] -right-[10%] w-[800px] h-[800px] rounded-full"
             style="background: radial-gradient(circle, rgba(79,70,229,0.08) 0%, transparent 60%);"></div>
        <div class="absolute -bottom-[30%] -left-[10%] w-[800px] h-[800px] rounded-full"
             style="background: radial-gradient(circle, rgba(255,92,26,0.06) 0%, transparent 60%);"></div>
    </div>

    <div class="relative z-10 w-full max-w-sm mx-auto my-auto flex-shrink-0 py-6">

        @php
            $wName = \App\Models\Setting::get('workshop_name', 'Ari Motor');
            $wLogo = \App\Models\Setting::get('workshop_logo');
            $parts = explode(' ', $wName, 2);
            $first = $parts[0] ?? '';
            $rest = $parts[1] ?? '';
        @endphp
        <div class="text-center mb-6">
            <a href="{{ route('home') }}" class="inline-flex items-center justify-center gap-2 text-2xl sm:text-3xl font-extrabold brand-text hover:opacity-80 transition-opacity" style="text-decoration: none; color: #F0F2F7;">
                @if($wLogo)
                    <img src="{{ Storage::url($wLogo) }}" alt="{{ $wName }}" style="height: 36px; width: auto; object-fit: contain;">
                @endif
                <span>
                    <span style="color: #FF5C1A;">{{ $first }}</span>{{ $rest }}
                </span>
            </a>
            <div class="mt-3 flex justify-center">
                <span class="admin-badge">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/>
                    </svg>
                    Admin Panel
                </span>
            </div>
        </div>

        {{-- Form Card --}}
        <div class="admin-card rounded-2xl p-6 sm:p-8">
            <div class="mb-6 text-center">
                <h1 class="text-xl sm:text-2xl font-bold mb-2">Akses Administrator</h1>
                <p class="text-[13px] text-[#7A8099]">Masukkan kredensial admin Anda.</p>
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
                @if(session('lockout'))
                    <div class="mac-toast error" x-data="{ show: true }" x-show="show" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" x-init="setTimeout(() => show = false, 7000)">
                        <div class="toast-icon">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        </div>
                        <div class="toast-content">Terlalu banyak percobaan login. Akun Anda dikunci sementara demi keamanan.</div>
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

            {{-- Google Login Button --}}
            <a href="{{ route('admin.auth.google.redirect') }}" class="btn-google mb-5">
                {{-- Google "G" logo SVG --}}
                <svg width="20" height="20" viewBox="0 0 24 24">
                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                </svg>
                <span>Masuk dengan Google</span>
            </a>

            {{-- Divider --}}
            <div class="relative flex items-center mb-5">
                <div class="flex-grow border-t" style="border-color: rgba(255,255,255,0.07);"></div>
                <span class="flex-shrink-0 mx-4 text-xs font-medium text-[#7A8099]">atau email admin</span>
                <div class="flex-grow border-t" style="border-color: rgba(255,255,255,0.07);"></div>
            </div>

            <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
                @csrf

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-semibold mb-2" style="color: #CBD5E1;">
                        Email Admin
                    </label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                           required autofocus autocomplete="username"
                           class="form-input"
                           placeholder="admin@arimotor.com">
                </div>

                {{-- Password --}}
                <div x-data="{ show: false }">
                    <label for="password" class="block text-sm font-semibold mb-2" style="color: #CBD5E1;">
                        Password
                    </label>
                    <div class="relative">
                        <input id="password" :type="show ? 'text' : 'password'" name="password"
                               required autocomplete="current-password"
                               class="form-input pr-12"
                               placeholder="••••••••">
                        <button type="button" @click="show = !show"
                                class="absolute inset-y-0 right-0 flex items-center pr-4 text-[#7A8099] hover:text-[#FF5C1A] transition-colors focus:outline-none">
                            <svg x-show="!show" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg x-show="show" style="display: none;" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Submit --}}
                <div class="pt-2">
                    <button type="submit" class="btn-admin">
                        Masuk ke Panel Admin
                    </button>
                </div>
            </form>
        </div>

        {{-- Security note --}}
        <div class="mt-6 security-note">
            <svg class="w-3 h-3 inline mr-1 text-[#3A4060]" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/>
            </svg>
            Halaman ini dimonitor. Akses tanpa izin akan dicatat.
        </div>
    </div>

</body>
</html>
