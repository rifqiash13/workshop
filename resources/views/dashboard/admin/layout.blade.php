@include('dashboard.components.helpers')

<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageMeta[$current]['title'] ?? 'Admin Dashboard' }} — AriMotor</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Syne:wght@700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        :root {
            --orange:       #FF5C1A;
            --bg:           #080A0F;
            --bg2:          #0D1018;
            --bg3:          #111520;
            --text:         #F0F2F7;
            --text-muted:   #7A8099;
            --border:       rgba(255, 255, 255, 0.07);
            --border2:      rgba(255, 92, 26, 0.25);
        }

        body { 
            font-family: 'DM Sans', sans-serif !important; 
            background-color: var(--bg);
            color: var(--text);
        }

        h1, h2, h3, h4, h5, h6, .font-syne { 
            font-family: 'Syne', sans-serif !important; 
            letter-spacing: -0.02em;
        }

        .custom-scrollbar::-webkit-scrollbar { width: 5px; height: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(255,92,26,0.5); }

        /* General dashboard card overrides */
        .dash-card {
            background: var(--bg2) !important;
            border: 1px solid var(--border) !important;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.3) !important;
        }
        .dash-card-hover:hover {
            border-color: var(--border2) !important;
            background: var(--bg3) !important;
        }

        @media (max-width: 767px) {
            .dash-page-title   { font-size: 1.25rem !important; }
            .dash-page-desc    { font-size: 0.8rem !important; }
        }
    </style>
</head>
<body class="h-screen overflow-hidden text-[#F0F2F7]" style="background-color: #080A0F;" x-data="{ mobileOpen: false }">
<div class="flex h-screen overflow-hidden">

    {{-- Mobile overlay --}}
    <div x-show="mobileOpen" x-transition.opacity class="fixed inset-0 z-30 bg-black/60 backdrop-blur-sm lg:hidden" @click="mobileOpen = false" style="display:none;"></div>

    {{-- Sidebar (admin role) --}}
    @include('dashboard.components.sidebar', ['menuConfig' => $menuConfig, 'current' => $current, 'role' => 'admin'])

    {{-- Main --}}
    <main class="flex h-screen min-w-0 flex-1 flex-col overflow-hidden">

        @include('dashboard.components.topbar')

        <div class="flex-1 overflow-y-auto px-4 py-4 md:px-6 md:py-8 lg:px-8 lg:py-8 custom-scrollbar">
            @php $metaKey = $current === 'bookings' && isset($booking) ? 'booking-detail' : $current; @endphp
            @if(isset($pageMeta[$metaKey]))
                <div class="mb-8">
                    <h1 class="dash-page-title text-2xl md:text-3xl font-extrabold text-[#F0F2F7]">
                        {{ $pageMeta[$metaKey]['title'] }}
                    </h1>
                    <p class="dash-page-desc mt-1.5 text-sm md:text-base text-[#7A8099]">
                        {{ $pageMeta[$metaKey]['desc'] }}
                    </p>
                </div>
            @endif

            @if(session('success'))
                <div class="mb-6 rounded-xl border border-[rgba(74,222,128,0.2)] bg-[rgba(74,222,128,0.05)] px-4 py-3 text-sm font-medium text-[#4ade80] flex items-center gap-2">
                    <span class="flex h-2 w-2 rounded-full bg-[#4ade80] shadow-[0_0_8px_#4ade80]"></span>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 rounded-xl border border-[rgba(248,113,113,0.2)] bg-[rgba(248,113,113,0.05)] px-4 py-3 text-sm font-medium text-red-400 flex items-center gap-2">
                    <span class="flex h-2 w-2 rounded-full bg-red-400 shadow-[0_0_8px_#f87171]"></span>
                    {{ session('error') }}
                </div>
            @endif

            @include($currentView)
        </div>
    </main>
</div>

@stack('scripts')
</body>
</html>
