@props([
    'name',
    'title'       => '',
    'description' => '',
    'icon'        => '',
    'accent'      => 'orange',   // orange | blue | red | emerald | zinc
    'maxWidth'    => 'lg',       // sm | md | lg | xl | 2xl
    'show'        => false,
])

@php
$maxWidthClass = match($maxWidth) {
    'sm'  => 'max-w-sm',
    'md'  => 'max-w-md',
    'lg'  => 'max-w-lg',
    'xl'  => 'max-w-xl',
    '2xl' => 'max-w-2xl',
    default => 'max-w-lg',
};

$accentBar = match($accent) {
    'blue'    => 'bg-blue-500',
    'red'     => 'bg-red-500',
    'emerald' => 'bg-emerald-500',
    'zinc'    => 'bg-zinc-500',
    default   => 'bg-orange-500',
};

$accentIcon = match($accent) {
    'blue'    => 'bg-blue-50 text-blue-600 dark:bg-blue-500/15 dark:text-blue-400',
    'red'     => 'bg-red-50 text-red-600 dark:bg-red-500/15 dark:text-red-400',
    'emerald' => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-400',
    'zinc'    => 'bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400',
    default   => 'bg-orange-50 text-orange-600 dark:bg-orange-500/15 dark:text-orange-400',
};

$accentTitle = match($accent) {
    'blue'    => 'text-blue-600 dark:text-blue-400',
    'red'     => 'text-red-600 dark:text-red-400',
    'emerald' => 'text-emerald-600 dark:text-emerald-400',
    'zinc'    => 'text-zinc-600 dark:text-zinc-400',
    default   => 'text-orange-600 dark:text-orange-400',
};
@endphp

<div
    x-data="{
        show: @js($show),
        init() {
            this.$watch('show', val => {
                if (val) {
                    document.body.style.overflow = 'hidden';
                    this.$nextTick(() => {
                        const first = this.$el.querySelector('input, select, textarea, button');
                        if (first) first.focus();
                    });
                } else {
                    document.body.style.overflow = '';
                }
            });
        }
    }"
    x-on:open-modal.window="$event.detail === '{{ $name }}' && (show = true)"
    x-on:close-modal.window="$event.detail === '{{ $name }}' && (show = false)"
    x-on:keydown.escape.window="show && (show = false)"
    x-on:keydown.enter.window="if (show) {
        const active = document.activeElement;
        if (active && (active.tagName === 'TEXTAREA' || active.tagName === 'SELECT')) return;
        const submitBtn = $el.querySelector('button[type=\'submit\']') || $el.querySelector('form button') || $el.querySelector('.bg-red-600') || $el.querySelector('.bg-orange-600') || $el.querySelector('.bg-blue-600');
        if (submitBtn && submitBtn !== active) {
            submitBtn.click();
        }
    }"
>

    <template x-teleport="body">
        <div
            x-show="show"
            class="fixed inset-0 z-[200] flex items-center justify-center p-4 sm:p-6"
            x-cloak
            role="dialog"
            aria-modal="true"
            aria-labelledby="modal-title-{{ $name }}"
        >
            {{-- Backdrop --}}
            <div
                x-show="show"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="absolute inset-0 bg-zinc-950/60 backdrop-blur-sm"
                @click="show = false"
            ></div>

            {{-- Modal Panel --}}
            <div
                x-show="show"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                class="relative w-full {{ $maxWidthClass }} overflow-hidden rounded-3xl bg-white shadow-[0_8px_32px_rgba(0,0,0,0.12),0_32px_80px_rgba(0,0,0,0.08)] dark:bg-zinc-900 dark:shadow-[0_8px_32px_rgba(0,0,0,0.4),0_32px_80px_rgba(0,0,0,0.3)]"
            >
                {{-- Accent bar --}}
                <div class="h-1 w-full {{ $accentBar }}"></div>

                {{-- Header --}}
                <div class="flex items-start justify-between gap-4 px-6 py-5 sm:px-7 sm:py-6">
                    <div class="flex items-start gap-4">
                        @if($icon)
                            <div class="flex-shrink-0 flex h-11 w-11 items-center justify-center rounded-2xl {{ $accentIcon }}">
                                @if($icon === 'wrench')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                                @elseif($icon === 'package')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline stroke-linecap="round" stroke-linejoin="round" stroke-width="2" points="3.27 6.96 12 12.01 20.73 6.96"/><line stroke-linecap="round" stroke-linejoin="round" stroke-width="2" x1="12" y1="22.08" x2="12" y2="12"/></svg>
                                @elseif($icon === 'trash')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                @elseif($icon === 'user')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                @elseif($icon === 'shield')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                                @elseif($icon === 'check')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                @elseif($icon === 'plus')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                @elseif($icon === 'edit')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                @elseif($icon === 'archive')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8l1 12a2 2 0 002 2h8a2 2 0 002-2L19 8m-9 4h4"/></svg>
                                @elseif($icon === 'alert')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                @else
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="2"/></svg>
                                @endif
                            </div>
                        @endif

                        <div>
                            @if($title)
                                <h3
                                    id="modal-title-{{ $name }}"
                                    class="text-base font-bold tracking-tight text-zinc-900 dark:text-white sm:text-lg"
                                >{{ $title }}</h3>
                            @endif
                            @if($description)
                                <p class="mt-0.5 text-sm text-zinc-500 dark:text-zinc-400">{{ $description }}</p>
                            @endif
                        </div>
                    </div>

                    {{-- Close button --}}
                    <button
                        type="button"
                        @click="show = false"
                        class="flex-shrink-0 flex h-8 w-8 items-center justify-center rounded-xl text-zinc-400 transition-colors hover:bg-zinc-100 hover:text-zinc-600 dark:hover:bg-zinc-800 dark:hover:text-zinc-300 focus:outline-none focus:ring-2 focus:ring-zinc-300 dark:focus:ring-zinc-700"
                        aria-label="Tutup modal"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                {{-- Divider --}}
                <div class="h-px bg-zinc-100 dark:bg-zinc-800"></div>

                {{-- Body --}}
                <div class="max-h-[60vh] overflow-y-auto px-6 py-6 sm:px-7 sm:py-6 custom-scrollbar">
                    {{ $body }}
                </div>

                {{-- Footer --}}
                @if(isset($footer))
                    <div class="h-px bg-zinc-100 dark:bg-zinc-800"></div>
                    <div class="flex items-center justify-end gap-3 px-6 py-4 sm:px-7 sm:py-5 bg-zinc-50/70 dark:bg-zinc-800/40">
                        {{ $footer }}
                    </div>
                @endif
            </div>
        </div>
    </template>
</div>
