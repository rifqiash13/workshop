@props(['top' => '96px'])

<style>
    /* === ALERTS (MAC-STYLE TOAST) === */
    .toast-container {
        position: fixed;
        top: {{ $top }};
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
    @if(isset($errors) && $errors->any())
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
