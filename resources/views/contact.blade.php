<x-layouts.guest-layout :title="'Hubungi Kami - Ari Motor'">
    <!-- Hero Section -->
    <section class="lp-hero">
        <div class="lp-container" style="text-align: center;">
            <div class="lp-badge">Kontak Kami</div>
            <h1>Butuh Bantuan <span style="color: var(--primary);">Atau Konsultasi?</span></h1>
            <p style="max-width: 700px; margin: 0 auto; color: #94a3b8; font-size: 18px; line-height: 1.8;">
                Kami siap membantu menjawab pertanyaan Anda seputar layanan servis, suku cadang, atau bantuan teknis lainnya.
            </p>
        </div>
    </section>

    <!-- Contact Info Section -->
    <section class="lp-section" style="background: white;">
        <div class="lp-container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 48px;">
                <!-- Contact Methods -->
                <div>
                    <h2 style="font-size: 32px; font-weight: 800; margin-bottom: 32px;">Informasi Kontak</h2>
                    
                    <div style="display: grid; gap: 32px;">
                        <div style="display: flex; gap: 20px;">
                            <div style="width: 52px; height: 52px; background: var(--bg-light); border-radius: 16px; display: flex; align-items: center; justify-content: center; color: var(--primary); flex-shrink: 0;">
                                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div>
                                <h4 style="font-weight: 700; margin-bottom: 4px;">Alamat Workshop</h4>
                                <p style="color: var(--text-body); font-size: 15px;">Jl. Basmol Raya No.23, Kembangan Utara, Jakarta Barat 11610</p>
                            </div>
                        </div>

                        <div style="display: flex; gap: 20px;">
                            <div style="width: 52px; height: 52px; background: var(--bg-light); border-radius: 16px; display: flex; align-items: center; justify-content: center; color: var(--primary); flex-shrink: 0;">
                                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </div>
                            <div>
                                <h4 style="font-weight: 700; margin-bottom: 4px;">Telepon & WhatsApp</h4>
                                <p style="color: var(--text-body); font-size: 15px;">021-12345678 / 0812-3456-7890</p>
                            </div>
                        </div>

                        <div style="display: flex; gap: 20px;">
                            <div style="width: 52px; height: 52px; background: var(--bg-light); border-radius: 16px; display: flex; align-items: center; justify-content: center; color: var(--primary); flex-shrink: 0;">
                                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <div>
                                <h4 style="font-weight: 700; margin-bottom: 4px;">Email Support</h4>
                                <p style="color: var(--text-body); font-size: 15px;">info@arimotor.com</p>
                            </div>
                        </div>

                        <div style="display: flex; gap: 20px;">
                            <div style="width: 52px; height: 52px; background: var(--bg-light); border-radius: 16px; display: flex; align-items: center; justify-content: center; color: var(--primary); flex-shrink: 0;">
                                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <h4 style="font-weight: 700; margin-bottom: 4px;">Jam Operasional</h4>
                                <p style="color: var(--text-body); font-size: 15px;">Sen-Kam, Sab-Min: 07:00 – 17:00<br><span style="color:#ef4444; font-weight:600;">Jumat Tutup</span></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <div class="lp-card" style="padding: 40px;">
                    <h3 style="margin-bottom: 24px;">Kirim Pesan</h3>
                    <form method="POST" action="{{ route('contact.store') }}">
                        @csrf
                        <div style="margin-bottom: 20px;">
                            <label style="display: block; font-size: 14px; font-weight: 700; margin-bottom: 8px;">Nama Lengkap</label>
                            <input type="text" name="name" required style="width:100%; padding:14px; border-radius:12px; border:1px solid var(--border); outline:none;">
                        </div>
                        <div style="margin-bottom: 20px;">
                            <label style="display: block; font-size: 14px; font-weight: 700; margin-bottom: 8px;">Email / No. HP</label>
                            <input type="text" name="contact" required style="width:100%; padding:14px; border-radius:12px; border:1px solid var(--border); outline:none;">
                        </div>
                        <div style="margin-bottom: 24px;">
                            <label style="display: block; font-size: 14px; font-weight: 700; margin-bottom: 8px;">Pesan Anda</label>
                            <textarea name="message" rows="4" required style="width:100%; padding:14px; border-radius:12px; border:1px solid var(--border); outline:none; resize:none;"></textarea>
                        </div>
                        <button type="submit" class="btn-primary" style="width: 100%; justify-content: center;">Kirim Pesan Sekarang</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    @include('LandingPage.google-maps')

    @include('LandingPage.cta')
</x-layouts.guest-layout>