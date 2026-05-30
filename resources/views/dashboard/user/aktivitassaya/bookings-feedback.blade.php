<div class="max-w-3xl mx-auto space-y-6 animate-fade-in-up mt-8 mb-20 px-4">
    <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-white/10 rounded-3xl p-6 sm:p-8 shadow-sm">
        <h2 class="text-2xl font-black text-zinc-800 dark:text-white mb-2">Penilaian Pelayanan</h2>
        <p class="text-sm text-zinc-500 dark:text-zinc-400 mb-6">Silakan berikan ulasan Anda terhadap layanan kami untuk mendapatkan poin reward!</p>

        <form action="{{ route('booking.feedback.store', $booking->booking_code) }}" method="POST" class="space-y-8">
            @csrf

            <!-- Bengkel Rating -->
            <div class="space-y-4">
                <label class="block text-base font-bold text-zinc-700 dark:text-zinc-200">1. Penilaian Keseluruhan Bengkel</label>
                <div class="flex items-center gap-2 text-zinc-300 dark:text-zinc-700 rating-stars">
                    @for($i=1; $i<=5; $i++)
                        <label class="cursor-pointer transition-transform hover:scale-110">
                            <input type="radio" name="rating" value="{{ $i }}" class="hidden peer" required>
                            <svg class="w-10 h-10 fill-current peer-checked:text-orange-500" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                        </label>
                    @endfor
                </div>
                <textarea name="comments" rows="3" placeholder="Ceritakan pengalaman Anda di bengkel kami..." required class="w-full mt-3 bg-zinc-50 dark:bg-zinc-800/50 border border-zinc-200 dark:border-white/10 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#FF5C1A]/50 dark:text-white transition-all"></textarea>
            </div>

            <hr class="border-zinc-200 dark:border-white/10">

            <!-- Mechanic Rating -->
            <div class="space-y-4">
                <label class="block text-base font-bold text-zinc-700 dark:text-zinc-200">2. Penilaian untuk Montir: {{ $booking->mechanic->name ?? 'Tim Montir' }}</label>
                <p class="text-xs text-zinc-500 dark:text-zinc-400 -mt-2">Penilaian ini hanya untuk evaluasi internal admin dan tidak akan ditampilkan ke montir secara langsung.</p>
                
                <div class="flex items-center gap-2 text-zinc-300 dark:text-zinc-700 rating-stars">
                    @for($i=1; $i<=5; $i++)
                        <label class="cursor-pointer transition-transform hover:scale-110">
                            <input type="radio" name="mechanic_rating" value="{{ $i }}" class="hidden peer" required>
                            <svg class="w-10 h-10 fill-current peer-checked:text-orange-500" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                        </label>
                    @endfor
                </div>
                <textarea name="mechanic_comments" rows="3" placeholder="Bagaimana hasil kerja mekanik kami?" required class="w-full mt-3 bg-zinc-50 dark:bg-zinc-800/50 border border-zinc-200 dark:border-white/10 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#FF5C1A]/50 dark:text-white transition-all"></textarea>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full py-3.5 rounded-2xl bg-[#FF5C1A] hover:bg-[#FF7A3D] text-white font-extrabold text-sm shadow-[0_4px_16px_rgba(255,92,26,0.3)] transition-all flex items-center justify-center gap-2 border-none cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                    Kirim Ulasan & Dapatkan Poin
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.rating-stars').forEach(container => {
            const labels = Array.from(container.children);
            labels.forEach((label, index) => {
                // Handle click to set active stars
                label.addEventListener('click', () => {
                    labels.forEach((lbl, i) => {
                        const svg = lbl.querySelector('svg');
                        if (i <= index) {
                            svg.classList.add('text-orange-500');
                            svg.classList.remove('text-zinc-300', 'dark:text-zinc-700');
                        } else {
                            svg.classList.remove('text-orange-500');
                            svg.classList.add('text-zinc-300', 'dark:text-zinc-700');
                        }
                    });
                });

                // Handle hover effects visually without changing the input
                label.addEventListener('mouseenter', () => {
                    labels.forEach((lbl, i) => {
                        if (i <= index) lbl.querySelector('svg').style.color = '#f97316'; // orange-500 approx
                    });
                });
                
                label.addEventListener('mouseleave', () => {
                    labels.forEach((lbl, i) => {
                        lbl.querySelector('svg').style.color = '';
                    });
                });
            });
        });
    });
</script>
