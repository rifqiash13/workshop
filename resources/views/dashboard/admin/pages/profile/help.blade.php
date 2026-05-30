<div class="rounded-[28px] border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 md:p-8">
    <div class="max-w-4xl space-y-8">
        <!-- FAQ Section -->
        <section class="space-y-6">
            <h3 class="text-xl font-extrabold text-zinc-950 dark:text-white">Pertanyaan Sering Diajukan (FAQ)</h3>
            <div class="grid gap-4 md:grid-cols-2">
                @foreach([
                    ['Cara tambah booking baru?', 'Anda dapat melalui dashboard atau menu Booking.'],
                    ['Lupa kata sandi?', 'Gunakan fitur keamanan akun untuk memperbarui sandi.'],
                    ['Update stok sparepart?', 'Masuk ke menu Master Data > Sparepart.'],
                    ['Panduan Role User?', 'Admin memiliki akses penuh, Kasir hanya transaksi.'],
                ] as [$q, $a])
                    <div class="rounded-3xl border border-zinc-100 bg-zinc-50/50 p-6 dark:border-zinc-800 dark:bg-white/[0.02]">
                        <h4 class="font-bold text-zinc-900 dark:text-white">{{ $q }}</h4>
                        <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">{{ $a }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Support Channels -->
        <section class="rounded-3xl bg-orange-500 p-8 text-white shadow-xl shadow-orange-500/20">
            <div class="flex flex-col items-center justify-between gap-6 md:flex-row">
                <div>
                    <h3 class="text-2xl font-extrabold">Masih butuh bantuan?</h3>
                    <p class="mt-1 text-orange-100">Tim dukungan teknis kami siap membantu operasional Anda.</p>
                </div>
                <div class="flex gap-3">
                    <button class="rounded-2xl bg-white px-6 py-3 text-sm font-bold text-orange-600 transition hover:bg-zinc-100">
                        Chat WhatsApp
                    </button>
                    <button class="rounded-2xl bg-orange-600 px-6 py-3 text-sm font-bold text-zinc-900 dark:text-white transition hover:bg-orange-700">
                        Kirim Email
                    </button>
                </div>
            </div>
        </section>
    </div>
</div>
