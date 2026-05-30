<div class="space-y-3">
    @forelse($bookings->sortByDesc('completed_at') as $booking)
        <div class="dash-card rounded-3xl p-4 shadow-sm flex justify-between items-center">
            <div>
                <p class="font-bold text-sm text-zinc-900 dark:text-[#F0F2F7]">{{ $booking->receipt_number }}</p>
                <p class="text-xs text-zinc-500 dark:text-[#7A8099] mt-1">{{ \Carbon\Carbon::parse($booking->completed_at)->translatedFormat('d M Y H:i') }}</p>
            </div>
            <div class="text-right">
                <p class="text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-0.5">Omzet</p>
                <p class="font-black text-[#FF5C1A] text-sm">Rp {{ number_format($booking->service_total, 0, ',', '.') }}</p>
            </div>
        </div>
    @empty
        <div class="dash-card rounded-3xl p-6 text-center text-sm font-semibold text-zinc-500 dark:text-[#7A8099] shadow-sm">
            Belum ada servis selesai.
        </div>
    @endforelse
</div>
