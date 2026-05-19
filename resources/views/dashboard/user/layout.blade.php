@include('dashboard.components.helpers')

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
    <title>{{ $pageMeta[$current]['title'] ?? 'Dashboard' }} — AriMotor</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Syne:wght@700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    @stack('styles')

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

        /* === ALERTS (MAC-STYLE TOAST) === */
        .toast-container {
            position: fixed;
            top: 96px; /* Positioned perfectly below the 80px topbar */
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
<body class="overflow-hidden text-[#F0F2F7]" style="background-color: #080A0F; height: 100vh; height: 100dvh;" x-data="{ mobileOpen: false }">
<div class="flex overflow-hidden" style="height: 100vh; height: 100dvh;">

    {{-- Mobile overlay --}}
    <div x-show="mobileOpen" x-transition.opacity class="fixed inset-0 z-30 bg-black/60 backdrop-blur-sm lg:hidden" @click="mobileOpen = false" style="display:none;"></div>

    {{-- Sidebar (user role) --}}
    @include('dashboard.components.sidebar', ['menuConfig' => $menuConfig, 'current' => $current, 'role' => 'user'])

    {{-- Main --}}
    <main class="flex min-w-0 flex-1 flex-col overflow-hidden" style="height: 100vh; height: 100dvh;">

        @include('dashboard.components.topbar')

        <div class="flex-1 overflow-y-auto overflow-x-hidden {{ $currentView === 'dashboard.user.pages.messages' ? 'p-0 h-full' : 'px-4 py-4 pb-24 md:px-6 md:py-8 lg:px-8 lg:py-8' }} custom-scrollbar">
            @if(isset($pageMeta[$current]) && !in_array($currentView, ['dashboard.user.pages.bookings-create', 'dashboard.user.pages.bookings-track', 'dashboard.user.pages.messages']))
                <div class="mb-8">
                    <h1 class="dash-page-title text-2xl md:text-3xl font-extrabold text-[#F0F2F7]">
                        {{ $pageMeta[$current]['title'] }}
                    </h1>
                    <p class="dash-page-desc mt-1.5 text-sm md:text-base text-[#7A8099]">
                        {{ $pageMeta[$current]['desc'] }}
                    </p>
                </div>
            @endif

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
                @if(session('error'))
                    <div class="mac-toast error" x-data="{ show: true }" x-show="show" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" x-init="setTimeout(() => show = false, 5000)">
                        <div class="toast-icon">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        </div>
                        <div class="toast-content">{{ session('error') }}</div>
                        <button @click="show = false" class="toast-close">&times;</button>
                    </div>
                @endif
            </div>

            @include($currentView)
        </div>
    </main>
</div>

{{-- Floating Support Widget --}}
@php
    $latestBooking = \App\Models\Booking::where('user_id', auth()->id())->latest()->first();
    $chatLink = $latestBooking 
        ? route('user.page', ['page' => 'messages', 'booking' => $latestBooking->id]) 
        : route('user.page', 'messages');
@endphp

<div x-data="draggableWidget" 
     :class="getLayoutClasses()"
     class="fixed bottom-6 right-6 z-50 flex gap-2 select-none touch-none">
    {{-- Popup Card --}}
    <div x-show="open" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-4 scale-95"
         class="w-72 rounded-2xl border border-[rgba(255,255,255,0.07)] bg-[#0d1018] p-5 shadow-[0_20px_50px_rgba(0,0,0,0.6)]"
         style="display: none;">
        <div class="flex items-center gap-3">
            <div class="relative flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] text-white">
                <svg class="w-5.5 h-5.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                </svg>
                <span class="absolute -right-0.5 -top-0.5 flex h-2.5 w-2.5 rounded-full bg-[#FF5C1A] ring-2 ring-[#0d1018]"></span>
            </div>
            <div>
                <div class="text-[13px] font-extrabold text-[#f0f2f7]">Hubungi Admin</div>
                <div class="text-[10px] font-bold text-[#FF5C1A] uppercase tracking-wider">Respon Cepat</div>
            </div>
        </div>
        <p class="mt-3.5 text-[12px] leading-relaxed text-[#7a8099]">Kirim pesan langsung ke admin bengkel Anda seputar pengerjaan, estimasi biaya, atau penjadwalan service.</p>
        <a href="{{ $chatLink }}" wire:navigate class="mt-4 flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#FF5C1A] to-[#FF7A3D] hover:from-[#e04b0f] hover:to-[#f0682b] px-4 py-3 text-[13px] font-bold text-white shadow-[0_4px_12px_rgba(255,92,26,0.25)] transition-all">
            Mulai Obrolan Sekarang
        </a>
    </div>

    {{-- Pulse/Glowing Button --}}
    <button @click="toggle" 
            class="relative flex h-11 w-11 md:h-13 md:w-13 lg:h-14 lg:w-14 items-center justify-center rounded-full bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] text-white shadow-[0_8px_32px_rgba(255,92,26,0.4)] transition-all hover:scale-110 hover:shadow-[0_12px_40px_rgba(255,92,26,0.6)] active:scale-95 active:cursor-grabbing">
        <span class="absolute -right-0.5 -top-0.5 md:-right-1 md:-top-1 flex h-3 w-3 md:h-4 md:w-4">
            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#FF5C1A] opacity-75"></span>
            <span class="relative inline-flex h-3 w-3 md:h-4 md:w-4 rounded-full bg-[#FF5C1A] border border-[#0d1018]"></span>
        </span>
        <svg class="h-5.5 w-5.5 md:h-6 md:w-6 lg:h-6.5 lg:w-6.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
        </svg>
    </button>
</div>

<script>
(function() {
    const registerDraggable = () => {
        Alpine.data('draggableWidget', () => ({
            open: false,
            isDragging: false,
            dragged: false,
            offsetX: 0,
            offsetY: 0,
            alignX: 'right',
            alignY: 'bottom',
            
            getLayoutClasses() {
                let classes = 'flex ';
                
                // Align left or right
                if (this.alignX === 'left') {
                    classes += 'items-start ';
                } else {
                    classes += 'items-end ';
                }
                
                // Direction top or bottom
                if (this.alignY === 'top') {
                    classes += 'flex-col-reverse ';
                } else {
                    classes += 'flex-col ';
                }
                
                return classes.trim();
            },
            
            init() {
                const el = this.$el;
                
                const dragStart = (e) => {
                    this.isDragging = true;
                    this.dragged = false;
                    
                    el.style.transition = 'none';
                    
                    const clientX = e.type === 'touchstart' ? e.touches[0].clientX : e.clientX;
                    const clientY = e.type === 'touchstart' ? e.touches[0].clientY : e.clientY;
                    
                    const rect = el.getBoundingClientRect();
                    this.offsetX = clientX - rect.left;
                    this.offsetY = clientY - rect.top;
                    
                    if (!el.style.left || el.style.left === 'auto') {
                        el.style.left = `${rect.left}px`;
                        el.style.top = `${rect.top}px`;
                        el.style.right = 'auto';
                        el.style.bottom = 'auto';
                    }
                    
                    const button = el.querySelector('button');
                    if (button) button.style.cursor = 'grabbing';
                };
                
                const drag = (e) => {
                    if (!this.isDragging) return;
                    
                    if (e.cancelable) e.preventDefault();
                    
                    const clientX = e.type === 'touchmove' ? e.touches[0].clientX : e.clientX;
                    const clientY = e.type === 'touchmove' ? e.touches[0].clientY : e.clientY;
                    
                    let x = clientX - this.offsetX;
                    let y = clientY - this.offsetY;
                    
                    const padding = 16;
                    const maxX = window.innerWidth - el.offsetWidth - padding;
                    const maxY = window.innerHeight - el.offsetHeight - padding;
                    
                    x = Math.max(padding, Math.min(x, maxX));
                    y = Math.max(padding, Math.min(y, maxY));
                    
                    el.style.left = `${x}px`;
                    el.style.top = `${y}px`;
                    el.style.right = 'auto';
                    el.style.bottom = 'auto';
                    
                    this.dragged = true;
                };
                
                const dragEnd = () => {
                    if (!this.isDragging) return;
                    this.isDragging = false;
                    
                    const button = el.querySelector('button');
                    if (button) button.style.cursor = 'grab';
                    
                    el.style.transition = 'left 0.35s cubic-bezier(0.25, 0.8, 0.25, 1), top 0.35s cubic-bezier(0.25, 0.8, 0.25, 1)';
                    
                    const elRect = el.getBoundingClientRect();
                    const elCenterX = elRect.left + elRect.width / 2;
                    const screenCenterX = window.innerWidth / 2;
                    const screenCenterY = window.innerHeight / 2;
                    
                    const padding = 16;
                    let targetX = padding;
                    
                    if (elCenterX < screenCenterX) {
                        targetX = padding;
                        this.alignX = 'left';
                    } else {
                        targetX = window.innerWidth - el.offsetWidth - padding;
                        this.alignX = 'right';
                    }
                    
                    let targetY = elRect.top;
                    const maxY = window.innerHeight - el.offsetHeight - padding;
                    targetY = Math.max(padding, Math.min(targetY, maxY));
                    
                    if (targetY < screenCenterY) {
                        this.alignY = 'top';
                    } else {
                        this.alignY = 'bottom';
                    }
                    
                    el.style.left = `${targetX}px`;
                    el.style.top = `${targetY}px`;
                    
                    setTimeout(() => {
                        el.style.transition = 'none';
                    }, 350);
                    
                    setTimeout(() => {
                        this.dragged = false;
                    }, 50);
                };
                
                const button = el.querySelector('button');
                if (button) {
                    button.style.cursor = 'grab';
                    
                    button.addEventListener('mousedown', dragStart);
                    button.addEventListener('touchstart', dragStart, { passive: false });
                    
                    window.addEventListener('mousemove', drag);
                    window.addEventListener('touchmove', drag, { passive: false });
                    
                    window.addEventListener('mouseup', dragEnd);
                    window.addEventListener('touchend', dragEnd);
                }
            },
            
            toggle() {
                if (!this.dragged) {
                    this.open = !this.open;
                }
            }
        }));
    };

    if (window.Alpine) {
        registerDraggable();
    } else {
        document.addEventListener('alpine:init', registerDraggable);
    }
})();
</script>

@stack('scripts')
@livewireScripts
</body>
</html>
