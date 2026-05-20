@props(['title' => 'Autentikasi'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('AM.png') }}?v=2">
    <link rel="shortcut icon" type="image/png" href="{{ asset('AM.png') }}?v=2">
    <title>{{ $title }} - {{ config('app.name', 'Ari Motor') }}</title>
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
        }
        .btn-google:hover {
            background: #f9f9f9;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        }
        .btn-google:active { transform: translateY(0); }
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

        {{ $slot }}
    </div>

</body>
</html>
