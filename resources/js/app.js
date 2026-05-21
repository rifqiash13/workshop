// Global Escape Key Listener to Close Modals
window.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        // Temukan semua modal aktif yang terlihat di halaman
        const activeModals = Array.from(document.querySelectorAll('.fixed.inset-0, [role="dialog"], [class*="modal"]')).filter(el => {
            // Pastikan elemen terlihat di layar
            return el.offsetWidth > 0 || el.offsetHeight > 0;
        });

        activeModals.forEach(modal => {
            // 1. Cari tombol silang (Close / Tutup) yang spesifik di pojok kanan atas
            const closeBtn = modal.querySelector('button[class*="close"], button[aria-label*="Tutup"], button[aria-label*="Close"], button[aria-label*="close"], button[class*="rounded-full"], button[class*="bg-zinc-850"]');
            if (closeBtn) {
                closeBtn.click();
                return;
            }

            // 2. Jika tidak ada tombol silang, cari tombol Batal / Tutup di bagian bawah modal
            const buttons = modal.querySelectorAll('button, a');
            for (let btn of buttons) {
                const txt = btn.textContent.trim().toLowerCase();
                if (txt === 'batal' || txt === 'tutup' || txt === 'cancel' || txt === 'close') {
                    btn.click();
                    break;
                }
            }
        });
    }
});
