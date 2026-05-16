<!-- Hero Section -->
<section class="lp-section lp-hero">
    <div class="lp-container">
        <div class="lp-hero-grid">
            <div>
                <div class="lp-badge">Bengkel Motor Terpercaya Sejak 2006</div>

                <h1>
                    Solusi Service Motor
                    yang Cepat, Tepat,
                    dan Profesional
                </h1>

                <p>
                    {{ $settings['workshop_description'] ?? 'Dengan pengalaman lebih dari 20 tahun, Ari Motor melayani berbagai jenis perbaikan dan perawatan motor. Didukung teknisi berpengalaman, spare part berkualitas, serta layanan antar jemput untuk kenyamanan Anda.' }}
                </p>

                <div class="lp-hero-actions">
                    <a href="{{ route('user.booking.create') }}" class="lp-btn-primary">
                        Booking Service
                    </a>
                    <a href="{{ route('booking.track.search') }}" class="lp-btn-outline-dark">
                        Cek Status Service
                    </a>
                </div>

                <div class="lp-hero-points">
                    <div class="lp-hero-point">
                        <span></span>
                        <span>Teknisi berpengalaman</span>
                    </div>
                    <div class="lp-hero-point">
                        <span></span>
                        <span>Spare part berkualitas</span>
                    </div>
                    <div class="lp-hero-point">
                        <span></span>
                        <span>Layanan antar jemput</span>
                    </div>
                </div>
            </div>

            <div>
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
                            <div class="label">Hari Operasional / Minggu</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
