<!-- Hero Section -->
<section class="lp-hero">
    <div class="lp-container">
        <div class="lp-hero-grid">
            <!-- Left: Text -->
            <div class="reveal">
                <div class="lp-badge">
                    <span class="pulse"></span>
                    Bengkel Motor Terpercaya Sejak 2006
                </div>

                <h1 class="hero-h1">
                    SOLUSI<br>
                    <em>SERVICE</em><br>
                    MOTOR ANDA
                </h1>

                <p class="hero-desc">
                    {{ $settings['workshop_description'] ?? 'Dengan pengalaman lebih dari 20 tahun, Ari Motor melayani berbagai jenis perbaikan dan perawatan motor. Teknisi bersertifikat, spare part OEM, dan layanan antar jemput untuk kenyamanan Anda.' }}
                </p>

                <div class="hero-actions">
                    <a href="{{ route('user.booking.create') }}" class="btn-primary-dark">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        Booking Service
                    </a>
                    <a href="{{ route('booking.track.search') }}" class="btn-ghost-dark">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        Cek Status Service
                    </a>
                </div>

                <div class="hero-points">
                    <span class="hero-point">Teknisi Bersertifikat</span>
                    <span class="hero-point">Spare Part OEM</span>
                    <span class="hero-point">Antar Jemput</span>
                </div>
            </div>

            <!-- Right: Stats Panel -->
            <div class="reveal" style="transition-delay: 0.15s;">
                <div class="hero-panel">
                    <div class="hero-panel-head">
                        <div>
                            <div class="hero-panel-title">Keunggulan Ari Motor</div>
                            <div class="hero-panel-subtitle">Standar layanan profesional untuk kebutuhan motor harian Anda</div>
                        </div>
                        <div class="hero-status">Buka 6 Hari / Minggu</div>
                    </div>

                    <div class="hero-stats">
                        <div class="hero-stat-card">
                            <div class="num">20+</div>
                            <div class="label">Tahun Pengalaman</div>
                        </div>
                        <div class="hero-stat-card">
                            <div class="num">500+</div>
                            <div class="label">Pelanggan Puas</div>
                        </div>
                        <div class="hero-stat-card">
                            <div class="num">100%</div>
                            <div class="label">Garansi Service</div>
                        </div>
                        <div class="hero-stat-card">
                            <div class="num">6</div>
                            <div class="label">Hari Operasional</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
