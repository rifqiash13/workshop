@props(['title' => 'Admin Autentikasi'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('AM.png') }}?v=2">
    <link rel="shortcut icon" type="image/png" href="{{ asset('AM.png') }}?v=2">
    <title>{{ $title }} - {{ config('app.name', 'Ari Motor') }}</title>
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

        {{ $slot }}
    </div>

</body>
</html>
