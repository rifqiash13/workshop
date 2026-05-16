<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar
            sticky
            collapsible="mobile"
            class="h-screen border-e border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-950"
        >
            <div class="flex h-full flex-col">
                <!-- Header Brand -->
                <div class="border-b border-zinc-200 px-4 py-5 dark:border-zinc-800">
                    <div class="flex items-center justify-between gap-3">
                        <a href="/admin" class="flex min-w-0 items-center gap-3">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-orange-500 to-orange-600 text-white shadow-lg shadow-orange-500/20">
                                <flux:icon.wrench-screwdriver variant="mini" />
                            </div>

                            <div class="min-w-0">
                                <div class="truncate text-lg font-extrabold tracking-tight text-zinc-950 dark:text-white">
                                    Ari<span class="text-orange-600">Motor</span>
                                </div>
                                <div class="text-[11px] font-semibold uppercase tracking-[0.20em] text-zinc-500 dark:text-zinc-400">
                                    Workshop Admin
                                </div>
                            </div>
                        </a>

                        <flux:sidebar.collapse class="lg:hidden" />
                    </div>

                    <div class="mt-4 rounded-2xl border border-orange-100 bg-gradient-to-r from-orange-50 to-white p-4 dark:border-orange-500/10 dark:from-orange-500/10 dark:to-zinc-900">
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                            <span class="text-xs font-bold text-zinc-700 dark:text-zinc-200">
                                Sistem aktif
                            </span>
                        </div>
                        <p class="mt-2 text-[12px] leading-5 text-zinc-500 dark:text-zinc-400">
                            Kelola booking, layanan, sparepart, pelanggan, dan pengaturan bengkel dari satu dashboard.
                        </p>
                    </div>
                </div>

                <!-- Navigation -->
                <div class="flex-1 overflow-y-auto px-4 py-5 space-y-6">
                    <!-- Overview -->
                    <div>
                        <div class="mb-3 px-2 text-[11px] font-extrabold uppercase tracking-[0.22em] text-zinc-400 dark:text-zinc-500">
                            Overview
                        </div>

                        <div class="rounded-3xl border border-zinc-200 bg-zinc-50 p-2 dark:border-zinc-800 dark:bg-zinc-900/60">
                            <flux:sidebar.item
                                icon="home"
                                href="/admin"
                                :current="request()->is('admin')"
                                class="rounded-2xl data-[current=true]:bg-orange-50 data-[current=true]:text-orange-700 data-[current=true]:shadow-sm dark:data-[current=true]:bg-orange-500/10 dark:data-[current=true]:text-orange-300"
                            >
                                Dashboard
                            </flux:sidebar.item>
                        </div>
                    </div>

                    <!-- Transaksi -->
                    <div>
                        <div class="mb-3 px-2 text-[11px] font-extrabold uppercase tracking-[0.22em] text-zinc-400 dark:text-zinc-500">
                            Transaksi
                        </div>

                        <div class="rounded-3xl border border-zinc-200 bg-zinc-50 p-2 dark:border-zinc-800 dark:bg-zinc-900/60">
                            <flux:sidebar.item
                                icon="clipboard-document-check"
                                href="/admin/bookings"
                                :current="request()->is('admin/bookings*')"
                                class="rounded-2xl data-[current=true]:bg-orange-50 data-[current=true]:text-orange-700 data-[current=true]:shadow-sm dark:data-[current=true]:bg-orange-500/10 dark:data-[current=true]:text-orange-300"
                            >
                                Booking
                            </flux:sidebar.item>

                            <flux:sidebar.item
                                icon="map"
                                href="/admin/live-tracking"
                                :current="request()->is('admin/live-tracking*')"
                                class="rounded-2xl data-[current=true]:bg-orange-50 data-[current=true]:text-orange-700 data-[current=true]:shadow-sm dark:data-[current=true]:bg-orange-500/10 dark:data-[current=true]:text-orange-300"
                            >
                                Live Tracking
                            </flux:sidebar.item>

                            <flux:sidebar.item
                                icon="envelope"
                                href="/admin/contact-messages"
                                :current="request()->is('admin/contact-messages*')"
                                class="rounded-2xl data-[current=true]:bg-orange-50 data-[current=true]:text-orange-700 data-[current=true]:shadow-sm dark:data-[current=true]:bg-orange-500/10 dark:data-[current=true]:text-orange-300"
                            >
                                Pesan Masuk
                            </flux:sidebar.item>
                        </div>
                    </div>

                    <!-- Master Data -->
                    <div>
                        <div class="mb-3 px-2 text-[11px] font-extrabold uppercase tracking-[0.22em] text-zinc-400 dark:text-zinc-500">
                            Master Data
                        </div>

                        <div class="rounded-3xl border border-zinc-200 bg-zinc-50 p-2 dark:border-zinc-800 dark:bg-zinc-900/60">
                            <flux:sidebar.item
                                icon="wrench-screwdriver"
                                href="/admin/services"
                                :current="request()->is('admin/services*')"
                                class="rounded-2xl data-[current=true]:bg-orange-50 data-[current=true]:text-orange-700 data-[current=true]:shadow-sm dark:data-[current=true]:bg-orange-500/10 dark:data-[current=true]:text-orange-300"
                            >
                                Layanan
                            </flux:sidebar.item>

                            <flux:sidebar.item
                                icon="archive-box"
                                href="/admin/spareparts"
                                :current="request()->is('admin/spareparts*')"
                                class="rounded-2xl data-[current=true]:bg-orange-50 data-[current=true]:text-orange-700 data-[current=true]:shadow-sm dark:data-[current=true]:bg-orange-500/10 dark:data-[current=true]:text-orange-300"
                            >
                                Sparepart
                            </flux:sidebar.item>
                        </div>
                    </div>

                    <!-- Manajemen -->
                    <div>
                        <div class="mb-3 px-2 text-[11px] font-extrabold uppercase tracking-[0.22em] text-zinc-400 dark:text-zinc-500">
                            Manajemen
                        </div>

                        <div class="rounded-3xl border border-zinc-200 bg-zinc-50 p-2 dark:border-zinc-800 dark:bg-zinc-900/60">
                            <flux:sidebar.item
                                icon="users"
                                href="/admin/users"
                                :current="request()->is('admin/users*')"
                                class="rounded-2xl data-[current=true]:bg-orange-50 data-[current=true]:text-orange-700 data-[current=true]:shadow-sm dark:data-[current=true]:bg-orange-500/10 dark:data-[current=true]:text-orange-300"
                            >
                                Pengguna
                            </flux:sidebar.item>

                            <flux:sidebar.item
                                icon="cog-6-tooth"
                                href="/admin/settings"
                                :current="request()->is('admin/settings*')"
                                class="rounded-2xl data-[current=true]:bg-orange-50 data-[current=true]:text-orange-700 data-[current=true]:shadow-sm dark:data-[current=true]:bg-orange-500/10 dark:data-[current=true]:text-orange-300"
                            >
                                Pengaturan
                            </flux:sidebar.item>
                        </div>
                    </div>
                </div>

                <!-- Bottom User -->
                <div class="border-t border-zinc-200 px-4 py-4 dark:border-zinc-800">
                    <div class="rounded-3xl border border-zinc-200 bg-white p-2 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                        <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
                    </div>
                </div>
            </div>
        </flux:sidebar>

        {{ $slot }}

        @fluxScripts
    </body>
</html>
