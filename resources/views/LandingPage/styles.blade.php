@push('styles')
<style>
    /* ================================================================
       AriMotor — Premium Dark Design System
       ================================================================ */

    @import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Syne:wght@700;800&family=DM+Sans:wght@400;500;600;700&display=swap');

    /* ──────────────────────────────────────────────
       AriMotor Color Palette (from design reference)
       ────────────────────────────────────────────── */

    :root {
        /* Accent / Brand */
        --orange:       #FF5C1A;
        --orange-glow:  #FF7A3D;
        --orange-dim:   rgba(255, 92, 26, 0.15);
        --orange-mid:   rgba(255, 92, 26, 0.35);

        /* Backgrounds */
        --bg:           #080A0F;   /* BG Primary */
        --bg2:          #0D1018;   /* BG Secondary */
        --bg3:          #111520;   /* BG Tertiary */
        --surface:      rgba(255, 255, 255, 0.04); /* Glass card */

        /* Typography */
        --text:         #F0F2F7;   /* Primary */
        --text-muted:   #7A8099;   /* Muted */
        --text-dim:     #4A5068;   /* Dim / placeholder */

        /* Semantic */
        --green:        #4ade80;   /* Open / Online */
        --whatsapp:     #25D366;   /* WhatsApp */

        /* Borders */
        --border:       rgba(255, 255, 255, 0.07);  /* 7% white */
        --border2:      rgba(255, 92, 26, 0.25);    /* 25% orange */

        /* Aliases (used by some components) */
        --primary:      var(--orange);
        --primary-dark: var(--orange-glow);
        --bg-base:      var(--bg);
        --bg-card:      var(--bg2);
        --bg-card-hover:var(--bg3);
        --text-soft:    var(--text-muted);

        --container:    1200px;
        --radius-sm:    12px;
        --radius-md:    18px;
        --radius-lg:    24px;
        --shadow-glow:  0 0 40px rgba(255, 92, 26, 0.15);
        --shadow-card:  0 4px 24px rgba(0, 0, 0, 0.5);
    }

    body {
        font-family: 'DM Sans', sans-serif !important;
        background-color: var(--bg);
        color: var(--text);
        -webkit-font-smoothing: antialiased;
        overflow-x: hidden;
        width: 100%;
    }

    html {
        overflow-x: hidden;
    }

    h1, h2, h3, h4, h5, h6 {
        font-family: 'Syne', sans-serif !important;
        line-height: 1.15;
        letter-spacing: -0.02em;
    }

    /* ── Noise texture overlay ── */
    body::before {
        content: '';
        position: fixed;
        inset: 0;
        background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 512 512' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.03'/%3E%3C/svg%3E");
        pointer-events: none;
        z-index: 0;
        opacity: 0.4;
    }

    /* ── Grid pattern subtle ── */
    .lp-hero::after {
        content: '';
        position: absolute;
        inset: 0;
        background-image: linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                          linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
        background-size: 72px 72px;
        pointer-events: none;
        z-index: 0;
    }

    /* ── Layout Primitives ── */
    .lp-section {
        padding: 100px 24px;
        position: relative;
        z-index: 1;
    }

    .lp-container {
        max-width: var(--container);
        margin: 0 auto;
        padding: 0 24px;
        width: 100%;
    }

    .section-label {
        display: inline-block;
        font-family: 'DM Sans', sans-serif !important;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        color: var(--primary);
        margin-bottom: 16px;
    }

    .section-title {
        font-family: 'Syne', sans-serif !important;
        font-size: clamp(32px, 4vw, 52px);
        font-weight: 800;
        color: var(--text);
        margin: 0 0 16px;
        line-height: 1.1;
    }

    .section-desc {
        font-size: 16px;
        line-height: 1.8;
        color: var(--text-soft);
        margin: 0;
        max-width: 640px;
    }

    .section-header-centered {
        text-align: center;
        margin-bottom: 64px;
    }
    .section-header-centered .section-desc {
        margin: 0 auto;
    }

    /* ── Buttons ── */
    .btn-primary-dark {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 14px 28px;
        border-radius: 999px;
        background: var(--orange);
        color: white;
        font-family: 'DM Sans', sans-serif !important;
        font-size: 15px;
        font-weight: 700;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all 0.25s ease;
        box-shadow: 0 8px 28px var(--orange-mid);
        position: relative;
        overflow: hidden;
    }
    .btn-primary-dark::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(255,255,255,0.12), transparent);
        pointer-events: none;
    }
    .btn-primary-dark:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 36px var(--orange-mid);
        background: var(--orange-glow);
    }

    .btn-ghost-dark {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 13px 24px;
        border-radius: 999px;
        background: transparent;
        color: var(--text);
        font-family: 'DM Sans', sans-serif !important;
        font-size: 15px;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid var(--border);
        cursor: pointer;
        transition: all 0.25s ease;
    }
    .btn-ghost-dark:hover {
        border-color: var(--border2);
        color: var(--orange);
        background: var(--orange-dim);
    }

    /* ── Badge ── */
    .lp-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        border-radius: 999px;
        background: var(--orange-dim);
        border: 1px solid var(--border2);
        color: var(--orange-glow);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        margin-bottom: 28px;
    }

    .lp-badge .pulse {
        width: 6px;
        height: 6px;
        background: var(--green);
        border-radius: 50%;
        display: inline-block;
        animation: pulse-dot 2s infinite;
    }

    @keyframes pulse-dot {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.5; transform: scale(0.8); }
    }

    /* ── Card ── */
    .dark-card {
        background: var(--bg2);
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        transition: all 0.25s ease;
        position: relative;
        overflow: hidden;
    }
    .dark-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent, var(--orange-mid), transparent);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    .dark-card:hover {
        border-color: var(--border2);
        background: var(--bg3);
        transform: translateY(-4px);
        box-shadow: 0 20px 60px rgba(0,0,0,0.5), 0 0 0 1px var(--orange-dim);
    }
    .dark-card:hover::before { opacity: 1; }

    /* ── Icon Wrap ── */
    .icon-wrap {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--orange-dim);
        border: 1px solid var(--border2);
        margin-bottom: 18px;
        flex-shrink: 0;
    }

    /* ================================================================
       HERO SECTION
       ================================================================ */
    .lp-hero {
        min-height: 95vh;
        background:
            radial-gradient(ellipse 80% 60% at 60% 0%, var(--orange-dim) 0%, transparent 65%),
            radial-gradient(ellipse 50% 40% at 10% 80%, rgba(255,92,26,0.07) 0%, transparent 55%),
            var(--bg);
        display: flex;
        align-items: center;
        color: white;
        position: relative;
        overflow: hidden;
        padding: 120px 24px 80px;
    }

    .lp-hero > .lp-container { position: relative; z-index: 1; width: 100%; }

    .lp-hero-grid {
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        gap: 60px;
        align-items: center;
    }

    .hero-h1 {
        font-family: 'Bebas Neue', sans-serif !important;
        font-size: clamp(64px, 9vw, 120px);
        line-height: 0.95;
        letter-spacing: 0.02em;
        color: var(--text);
        margin: 0 0 28px;
        font-weight: 400;
    }

    .hero-h1 em {
        color: var(--orange);
        font-style: normal;
    }

    .hero-desc {
        font-size: 16px;
        line-height: 1.8;
        color: var(--text-soft);
        margin: 0 0 36px;
        max-width: 540px;
    }

    .hero-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 40px;
    }

    .hero-points {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
    }

    .hero-point {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: var(--text-soft);
        font-weight: 500;
    }

    .hero-point::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--orange);
        display: block;
        flex-shrink: 0;
    }

    /* Hero Panel (Stats Card) */
    .hero-panel {
        background: linear-gradient(145deg, rgba(255,255,255,0.05), rgba(255,255,255,0.02));
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 28px;
        padding: 32px;
        backdrop-filter: blur(20px);
        box-shadow: 0 40px 80px rgba(0,0,0,0.5);
        position: relative;
        overflow: hidden;
    }

    .hero-panel::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent, var(--orange-mid), transparent);
    }

    .hero-panel-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 28px;
        gap: 16px;
    }

    .hero-panel-title {
        font-family: 'Syne', sans-serif !important;
        font-size: 18px;
        font-weight: 700;
        color: white;
    }

    .hero-panel-subtitle {
        font-size: 13px;
        color: var(--text-muted);
        margin-top: 4px;
        line-height: 1.6;
    }

    .hero-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 999px;
        background: rgba(74,222,128,0.1);
        border: 1px solid rgba(74,222,128,0.2);
        color: var(--green);
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .hero-status::before {
        content: '●';
        font-size: 8px;
        animation: pulse-dot 2s infinite;
    }

    .hero-stats {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    .hero-stat-card {
        padding: 20px 16px;
        border-radius: 16px;
        background: var(--surface);
        border: 1px solid var(--border);
        text-align: center;
        transition: all 0.25s ease;
    }

    .hero-stat-card:hover {
        background: var(--orange-dim);
        border-color: var(--border2);
    }

    .hero-stat-card .num {
        font-family: 'Syne', sans-serif !important;
        font-size: 36px;
        font-weight: 800;
        color: var(--orange);
        line-height: 1;
        margin-bottom: 6px;
    }

    .hero-stat-card .label {
        font-size: 12px;
        color: var(--text-soft);
        font-weight: 500;
    }

    /* ================================================================
       FEATURES
       ================================================================ */
    .features-section {
        background:
            radial-gradient(ellipse 60% 40% at 80% 50%, var(--orange-dim), transparent 60%),
            var(--bg);
    }

    .feature-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }

    .feature-card {
        padding: 28px;
    }

    .feature-card h3 {
        font-size: 17px;
        font-weight: 700;
        color: var(--text);
        margin: 0 0 10px;
    }

    .feature-card p {
        font-size: 14px;
        color: var(--text-soft);
        line-height: 1.8;
        margin: 0;
    }

    /* ================================================================
       SERVICES
       ================================================================ */
    .services-section {
        background: var(--bg2);
    }

    .services-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 48px;
        gap: 24px;
    }

    .service-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .service-card {
        padding: 28px;
        display: flex;
        flex-direction: column;
    }

    .service-card h3 {
        font-size: 18px;
        font-weight: 700;
        color: var(--text);
        margin: 16px 0 10px;
    }

    .service-card p {
        font-size: 14px;
        color: var(--text-soft);
        line-height: 1.8;
        margin: 0;
        flex-grow: 1;
    }

    .service-price-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid rgba(255,255,255,0.07);
    }

    .price-label {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: var(--text-muted);
        margin-bottom: 4px;
    }

    .price-value {
        font-family: 'Syne', sans-serif !important;
        font-size: 22px;
        font-weight: 800;
        color: var(--primary);
    }

    .btn-booking {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 20px;
        border-radius: 10px;
        background: var(--orange-dim);
        color: var(--orange);
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        border: 1px solid var(--border2);
        cursor: pointer;
        transition: all 0.2s ease;
        white-space: nowrap;
    }
    .btn-booking:hover {
        background: var(--orange);
        color: white;
        border-color: var(--orange);
    }

    /* ================================================================
       HOW IT WORKS (PROCESS)
       ================================================================ */
    .process-section {
        background: var(--bg);
        position: relative;
    }

    .process-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 0;
        position: relative;
    }

    .process-grid::before {
        content: '';
        position: absolute;
        top: 40px;
        left: 12.5%;
        right: 12.5%;
        height: 1px;
        background: linear-gradient(90deg, transparent, var(--orange-mid), var(--orange-mid), transparent);
        z-index: 0;
        transform: none;
    }

    .step-card {
        position: relative;
        padding: 0 20px;
        text-align: center;
        z-index: 1;
    }

    .step-number {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 24px;
        background: var(--bg2);
        border: 2px solid var(--orange);
        box-shadow: 0 0 30px var(--orange-dim), 0 0 0 8px rgba(255,92,26,0.05);
        font-family: 'Bebas Neue', sans-serif !important;
        font-size: 28px;
        font-weight: 400;
        color: var(--orange);
    }

    .step-card h3 {
        font-size: 17px;
        font-weight: 700;
        color: var(--text);
        margin: 0 0 10px;
    }

    .step-card p {
        font-size: 13px;
        color: var(--text-soft);
        line-height: 1.8;
        margin: 0;
    }

    /* ================================================================
       TESTIMONIALS
       ================================================================ */
    .testimonials-section {
        background: var(--bg2);
        position: relative;
    }

    .testimonials-layout {
        display: grid;
        grid-template-columns: 0.7fr 1fr;
        gap: 60px;
        align-items: center;
    }

    .stats-grid-2x2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-top: 40px;
    }

    .stat-big-card {
        padding: 24px;
        border-radius: 18px;
        background: var(--surface);
        border: 1px solid var(--border);
        transition: all 0.25s ease;
    }

    .stat-big-card:hover {
        border-color: var(--border2);
        background: var(--orange-dim);
    }

    .stat-big-card .val {
        font-family: 'Syne', sans-serif !important;
        font-size: 40px;
        font-weight: 800;
        color: var(--orange);
        line-height: 1;
        margin-bottom: 6px;
    }

    .stat-big-card .lbl {
        font-size: 13px;
        color: var(--text-muted);
    }

    .review-stack {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .review-card {
        padding: 24px 28px;
    }

    .review-stars {
        color: var(--orange);
        font-size: 16px;
        margin-bottom: 12px;
        letter-spacing: 2px;
    }

    .review-text {
        font-size: 14px;
        color: var(--text-soft);
        line-height: 1.8;
        margin: 0 0 16px;
        font-style: italic;
    }

    .reviewer {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .reviewer-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 700;
        color: white;
        flex-shrink: 0;
    }

    .reviewer-name {
        font-size: 14px;
        font-weight: 700;
        color: var(--text);
    }

    .reviewer-vehicle {
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 2px;
    }

    /* ================================================================
       CTA SECTION
       ================================================================ */
    .cta-section {
        background:
            radial-gradient(ellipse 70% 80% at 50% 0%, var(--orange-mid), transparent 65%),
            var(--bg2);
        text-align: center;
        padding: 120px 24px;
        position: relative;
        overflow: hidden;
    }

    .cta-section::before {
        content: '';
        position: absolute;
        top: -40%;
        left: 50%;
        transform: translateX(-50%);
        width: 500px;
        height: 500px;
        border-radius: 50%;
        background: radial-gradient(circle, var(--orange-dim) 0%, transparent 70%);
        pointer-events: none;
    }

    .cta-section h2 {
        font-family: 'Syne', sans-serif !important;
        font-size: clamp(36px, 5vw, 60px);
        font-weight: 800;
        color: var(--text);
        margin: 0 0 20px;
        position: relative;
        z-index: 1;
    }

    .cta-section p {
        font-size: 17px;
        color: var(--text-soft);
        line-height: 1.8;
        margin: 0 auto 36px;
        max-width: 560px;
        position: relative;
        z-index: 1;
    }

    .cta-buttons {
        display: flex;
        gap: 12px;
        justify-content: center;
        flex-wrap: wrap;
        position: relative;
        z-index: 1;
    }

    /* ================================================================
       CONTACT
       ================================================================ */
    .contact-info-card {
        padding: 24px 28px;
        border-radius: var(--radius-md);
        background: var(--bg2);
        border: 1px solid var(--border);
        display: flex;
        align-items: flex-start;
        gap: 16px;
        transition: all 0.25s ease;
        margin-bottom: 16px;
    }

    .contact-info-card:hover {
        border-color: var(--border2);
        background: var(--bg3);
    }

    .contact-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--orange-dim);
        border: 1px solid var(--border2);
        flex-shrink: 0;
    }

    .contact-form-field {
        display: block;
        width: 100%;
        padding: 14px 18px;
        border-radius: 12px;
        background: var(--surface);
        border: 1px solid var(--border);
        color: var(--text);
        font-family: 'DM Sans', sans-serif;
        font-size: 15px;
        outline: none;
        transition: border-color 0.2s ease;
    }

    .contact-form-field:focus {
        border-color: var(--border2);
        background: var(--orange-dim);
    }

    .contact-form-field::placeholder {
        color: var(--text-dim);
    }

    /* ================================================================
       SCROLL REVEAL ANIMATION
       ================================================================ */
    .reveal {
        opacity: 0;
        transform: translateY(28px);
        transition: opacity 0.7s ease, transform 0.7s ease;
    }

    .reveal.visible {
        opacity: 1;
        transform: translateY(0);
    }

    /* ================================================================
       RESPONSIVE — COMPREHENSIVE MOBILE FIXES
       ================================================================ */

    /* === Tablet (≤ 1100px) === */
    @media (max-width: 1100px) {
        .feature-grid { grid-template-columns: repeat(2, 1fr); }
        .process-grid { grid-template-columns: repeat(2, 1fr); gap: 40px 0; }
        .process-grid::before { display: none; }
        .testimonials-layout { grid-template-columns: 1fr; }
        .service-grid { grid-template-columns: repeat(2, 1fr); }
        .contact-3col { grid-template-columns: repeat(2, 1fr); }
        .hero-panel { padding: 24px; }
    }

    /* === Mobile (≤ 768px) === */
    @media (max-width: 768px) {
        /* Base */
        .lp-section    { padding: 64px 0; }
        .lp-container  { padding: 0 20px; }

        /* Hero */
        .lp-hero       { padding: 96px 0 56px; min-height: auto; text-align: center; }
        .lp-hero > .lp-container { padding: 0 20px; }
        .lp-hero-grid  { grid-template-columns: 1fr; gap: 40px; }
        .hero-h1       { font-size: clamp(48px, 12vw, 80px); line-height: 1.05; }
        .hero-desc     { font-size: 15px; margin-left: auto; margin-right: auto; }
        .hero-actions  { flex-direction: column; gap: 10px; align-items: center; }
        .hero-actions a, .hero-actions button {
            width: 100%;
            justify-content: center;
            text-align: center;
        }
        .hero-points   { gap: 10px 16px; flex-wrap: wrap; justify-content: center; }
        .hero-point    { font-size: 12px; margin: 0; }

        /* Hero Panel */
        .hero-panel    { padding: 22px 18px; border-radius: 20px; text-align: left; }
        .hero-panel-head { flex-direction: column; align-items: flex-start; gap: 12px; }
        .hero-panel-title { font-size: 16px; }
        .hero-status   { align-self: flex-start; font-size: 11px; padding: 6px 12px; }
        .hero-stats    { grid-template-columns: repeat(2, 1fr); gap: 10px; }
        .hero-stat-card { padding: 16px 12px; }
        .hero-stat-card .num { font-size: 28px; }
        .hero-stat-card .label { font-size: 11px; }

        /* Sections */
        .section-title { font-size: clamp(24px, 6vw, 34px); line-height: 1.25; }
        .feature-grid  { grid-template-columns: 1fr; gap: 14px; }
        .service-grid  { grid-template-columns: 1fr; }
        .services-header { flex-direction: column; align-items: flex-start; gap: 16px; text-align: left; }
        .services-header .btn-ghost-dark { width: 100%; justify-content: center; }

        /* Process */
        .process-grid  { grid-template-columns: repeat(2, 1fr); gap: 36px 20px; }
        .step-number   { width: 64px; height: 64px; font-size: 22px; }

        /* Testimonials */
        .testimonials-layout { grid-template-columns: 1fr; gap: 40px; }
        .stats-grid-2x2 { grid-template-columns: repeat(2, 1fr); gap: 10px; margin-top: 28px; }
        .stat-big-card .val { font-size: 30px; }

        /* CTA */
        .cta-section   { padding: 80px 0; }
        .cta-section h2 { font-size: clamp(28px, 6vw, 42px); }
        .cta-buttons   { flex-direction: column; align-items: center; }
        .cta-buttons a, .cta-buttons button {
            width: 100%;
            max-width: 340px;
            justify-content: center;
        }

        /* Contact */
        .contact-3col  { grid-template-columns: 1fr !important; }
        .contact-2col  { grid-template-columns: 1fr !important; }
    }

    /* === Small Phone (≤ 480px) === */
    @media (max-width: 480px) {
        .lp-container  { padding: 0 16px; }
        .lp-section    { padding: 56px 0; }
        .lp-hero       { padding: 90px 0 52px; }
        .lp-hero > .lp-container { padding: 0 16px; }
        .hero-h1       { font-size: 48px; }
        .hero-panel    { padding: 18px 14px; border-radius: 16px; }
        .hero-stats    { grid-template-columns: repeat(2, 1fr); gap: 8px; }
        .hero-stat-card .num { font-size: 24px; }
        .process-grid  { grid-template-columns: 1fr; }
        .stats-grid-2x2 { grid-template-columns: repeat(2, 1fr); }
        .stat-big-card .val { font-size: 28px; }
        .feature-card, .service-card { padding: 22px 18px; }
        .review-card   { padding: 20px 18px; }
        .section-title { font-size: clamp(24px, 8vw, 34px); }
    }

    /* === Fix: prevent images and elements from breaking layout === */
    img, video, iframe, svg {
        max-width: 100%;
        height: auto;
    }

    /* === Fix: text overflow on all screens === */
    p, h1, h2, h3, h4, h5, h6, span, a, div {
        word-wrap: break-word;
        overflow-wrap: break-word;
    }

</style>
@endpush

