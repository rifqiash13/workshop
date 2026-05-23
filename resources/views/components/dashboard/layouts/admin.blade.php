@include('components.dashboard.helpers')

<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <script>
        // Suppress browser extension and external content.js errors from console
        window.addEventListener('error', function(e) {
            if (e.filename && (e.filename.includes('content.js') || e.filename.includes('chrome-extension:'))) {
                e.preventDefault();
            }
        }, true);
    </script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('AM.png') }}?v=2">
    <link rel="shortcut icon" type="image/png" href="{{ asset('AM.png') }}?v=2">
    <title>{{ $pageMeta[$current]['title'] ?? 'Admin Dashboard' }} — AriMotor</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Syne:wght@700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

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
    <script>
        // Global escape key listener — closes both legacy hidden-class modals AND Alpine x-show modals
        window.addEventListener('keydown', function(e) {
            if (e.key !== 'Escape') return;

            // Legacy id-based modals
            ['cancelModal','checklistModal','paymentModal','receiptModal','walkInModal','qrisModal'].forEach(function(id) {
                var el = document.getElementById(id);
                if (el && !el.classList.contains('hidden')) el.classList.add('hidden');
            });

            // Alpine-powered POS modals (dispatch to x-on:keydown.escape.window)
            // Alpine handles this natively via x-on:keydown.escape.window on each modal div
        });
    </script>
</head>
<body class="overflow-hidden text-[#F0F2F7]" style="background-color: #080A0F; height: 100vh; height: 100dvh;" x-data="{ mobileOpen: false, sidebarCollapsed: localStorage.getItem('sidebarCollapsed') === 'true' }" x-init="$watch('sidebarCollapsed', val => localStorage.setItem('sidebarCollapsed', val))">
<div class="flex overflow-hidden" style="height: 100vh; height: 100dvh;">

    {{-- Mobile overlay --}}
    <div x-show="mobileOpen" x-transition.opacity class="fixed inset-0 z-30 bg-black/60 backdrop-blur-sm lg:hidden" @click="mobileOpen = false" style="display:none;"></div>

    {{-- Sidebar (admin role) --}}
    @include('components.dashboard.sidebar', ['menuConfig' => $menuConfig, 'current' => $current, 'role' => 'admin'])

    {{-- Main --}}
    <main class="flex min-w-0 flex-1 flex-col overflow-hidden" style="height: 100vh; height: 100dvh;">

        @include('components.dashboard.topbar')

        <div class="flex-1 overflow-y-auto overflow-x-hidden px-4 py-4 pb-24 md:px-6 md:py-8 lg:px-8 lg:py-8 custom-scrollbar">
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

            <x-dashboard.toast />
            <x-dashboard.confirm-modal />

            @include($currentView)
        </div>
    </main>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const currencyInputs = document.querySelectorAll('.currency-input');
        
        currencyInputs.forEach(input => {
            // Format on load
            if (input.value) {
                let val = input.value.replace(/\D/g, '');
                if(val) input.value = new Intl.NumberFormat('id-ID').format(val);
            }

            // Format on input
            input.addEventListener('input', function(e) {
                let val = this.value.replace(/\D/g, '');
                if(val) {
                    this.value = new Intl.NumberFormat('id-ID').format(val);
                } else {
                    this.value = '';
                }
            });

            // Remove formatting on submit
            let form = input.closest('form');
            if (form) {
                form.addEventListener('submit', function() {
                    input.value = input.value.replace(/\./g, '');
                });
            }
        });
    });
</script>

@stack('scripts')
@livewireScripts
</body>
</html>
