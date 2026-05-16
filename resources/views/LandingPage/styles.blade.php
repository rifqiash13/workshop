@push('styles')
<style>
    :root {
        --primary: #f97316;
        --primary-dark: #ea580c;
        --black: #0b0f19;
        --black-soft: #111827;
        --dark-surface: #161f2d;
        --text: #0f172a;
        --text-soft: #475569;
        --muted: #94a3b8;
        --border: #e2e8f0;
        --bg-soft: #f8fafc;
        --bg-orange: #fff7ed;
        --white: #ffffff;

        --shadow-sm: 0 8px 24px rgba(15, 23, 42, 0.06);
        --shadow-md: 0 18px 48px rgba(15, 23, 42, 0.10);
        --shadow-lg: 0 24px 70px rgba(2, 6, 23, 0.20);

        --radius-sm: 12px;
        --radius-md: 18px;
        --radius-lg: 24px;

        --container: 1200px;
    }

    * {
        box-sizing: border-box;
    }

    /* Primary Fonts */
    body {
        font-family: 'Inter', sans-serif !important;
        background-color: var(--black); /* Fixes white gap sub-pixel rendering */
    }

    /* Heading Fonts */
    h1, h2, h3, h4, h5, h6 {
        font-family: 'Manrope', sans-serif !important;
    }

    .lp-section {
        padding: 96px 24px;
    }

    .lp-container {
        max-width: var(--container);
        margin: 0 auto;
    }

    .section-header {
        max-width: 760px;
        margin: 0 auto 56px;
        text-align: center;
    }

    .section-header .label {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 14px;
        border-radius: 999px;
        background: var(--bg-orange);
        color: var(--primary-dark);
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
        margin-bottom: 18px;
    }

    .section-header h2 {
        margin: 0 0 14px;
        font-size: clamp(30px, 4vw, 44px);
        line-height: 1.15;
        letter-spacing: -0.02em;
        color: var(--text);
        font-weight: 800;
    }

    .section-header p {
        margin: 0;
        font-size: 16px;
        line-height: 1.8;
        color: var(--text-soft);
    }

    .lp-card {
        background: var(--white);
        border: 1px solid rgba(226, 232, 240, 0.95);
        border-radius: var(--radius-md);
        box-shadow: var(--shadow-sm);
        transition: all .25s ease;
        height: 100%;
    }

    .lp-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
        border-color: rgba(249, 115, 22, 0.16);
    }

    .lp-btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 54px;
        padding: 0 28px;
        border-radius: 999px;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
        text-decoration: none;
        font-size: 15px;
        font-weight: 700;
        border: none;
        box-shadow: 0 14px 36px rgba(249, 115, 22, 0.30);
        transition: all .25s ease;
    }

    .lp-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 18px 40px rgba(249, 115, 22, 0.34);
    }

    .lp-btn-outline-dark {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 54px;
        padding: 0 28px;
        border-radius: 999px;
        background: transparent;
        color: white;
        text-decoration: none;
        font-size: 15px;
        font-weight: 700;
        border: 1px solid rgba(255,255,255,0.18);
        transition: all .25s ease;
    }

    .lp-btn-outline-dark:hover {
        background: rgba(255,255,255,0.06);
        border-color: rgba(255,255,255,0.30);
    }

    .lp-icon-wrap {
        width: 56px;
        height: 56px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(180deg, #fff7ed 0%, #ffedd5 100%);
        border: 1px solid rgba(249, 115, 22, 0.12);
        margin-bottom: 20px;
        flex-shrink: 0;
    }

    .lp-hero {
        background:
            radial-gradient(circle at top right, rgba(249, 115, 22, 0.18), transparent 28%),
            radial-gradient(circle at bottom left, rgba(249, 115, 22, 0.10), transparent 24%),
            linear-gradient(135deg, #0b1120 0%, #0f172a 45%, #111827 100%);
        color: white;
        position: relative;
        overflow: hidden;
    }

    .lp-hero-grid {
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        gap: 56px;
        align-items: center;
    }

    .lp-badge {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 10px 16px;
        border-radius: 999px;
        background: rgba(249, 115, 22, 0.12);
        border: 1px solid rgba(249, 115, 22, 0.18);
        color: #fdba74;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .08em;
        margin-bottom: 24px;
    }

    .lp-hero h1 {
        margin: 0 0 22px;
        font-size: clamp(36px, 5vw, 56px);
        line-height: 1.08;
        letter-spacing: -0.03em;
        font-weight: 800;
    }

    .lp-hero p {
        margin: 0 0 34px;
        color: #cbd5e1;
        font-size: 17px;
        line-height: 1.9;
        max-width: 620px;
    }

    .lp-hero-actions {
        display: flex;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 28px;
    }

    .lp-hero-points {
        display: flex;
        flex-wrap: wrap;
        gap: 16px 24px;
    }

    .lp-hero-point {
        color: #cbd5e1;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .lp-hero-point span:first-child {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--primary);
        display: inline-block;
    }

    .hero-panel {
        background: linear-gradient(180deg, rgba(255,255,255,0.06), rgba(255,255,255,0.03));
        border: 1px solid rgba(255,255,255,0.10);
        border-radius: 28px;
        padding: 30px;
        box-shadow: var(--shadow-lg);
        backdrop-filter: blur(10px);
    }

    .hero-panel-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 26px;
        gap: 16px;
    }

    .hero-panel-title {
        font-size: 18px;
        font-weight: 700;
        color: white;
    }

    .hero-panel-subtitle {
        font-size: 13px;
        color: #94a3b8;
        margin-top: 4px;
    }

    .hero-status {
        padding: 8px 12px;
        border-radius: 999px;
        background: rgba(34, 197, 94, 0.10);
        border: 1px solid rgba(34, 197, 94, 0.16);
        color: #86efac;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .hero-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .hero-stat-card {
        padding: 22px 18px;
        border-radius: 18px;
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.08);
        text-align: center;
    }

    .hero-stat-card .num {
        font-size: clamp(28px, 4vw, 40px);
        font-weight: 800;
        color: var(--primary);
        line-height: 1;
        margin-bottom: 8px;
    }

    .hero-stat-card .label {
        font-size: 13px;
        color: #cbd5e1;
        font-weight: 500;
        line-height: 1.5;
    }

    .feature-grid,
    .service-grid,
    .testimonial-grid {
        display: grid;
        gap: 24px;
    }

    .feature-grid {
        grid-template-columns: repeat(4, minmax(0, 1fr));
    }

    .service-grid {
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    }

    .testimonial-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .feature-card {
        padding: 28px;
    }

    .feature-card h3,
    .service-card h3 {
        margin: 0 0 10px;
        color: var(--text);
        font-size: 18px;
        font-weight: 700;
        line-height: 1.4;
    }

    .feature-card p,
    .service-card p,
    .step-card p,
    .testimonial-card p {
        margin: 0;
        color: var(--text-soft);
        font-size: 14px;
        line-height: 1.8;
    }

    .service-card {
        padding: 26px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .service-top {
        margin-bottom: 18px;
    }

    .service-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 12px;
    }

    .service-duration {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        white-space: nowrap;
        padding: 6px 10px;
        background: #f1f5f9;
        color: #64748b;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
    }

    .service-price {
        padding-top: 18px;
        margin-top: 18px;
        border-top: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .service-price .label {
        font-size: 13px;
        color: var(--muted);
        font-weight: 600;
    }

    .service-price .value {
        font-size: 22px;
        font-weight: 800;
        color: var(--primary);
        letter-spacing: -0.02em;
    }

    .steps-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 28px;
    }

    .step-card {
        position: relative;
        padding: 34px 28px;
        text-align: center;
    }

    .step-number {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 24px;
        font-weight: 800;
        color: white;
        box-shadow: 0 14px 28px rgba(15, 23, 42, 0.12);
    }

    .step-card h3 {
        margin: 0 0 10px;
        font-size: 19px;
        font-weight: 700;
        color: var(--text);
    }

    .testimonial-card {
        padding: 32px;
        position: relative;
        overflow: hidden;
    }

    .testimonial-card::before {
        content: "“";
        position: absolute;
        top: 10px;
        right: 18px;
        font-size: 72px;
        line-height: 1;
        color: rgba(249, 115, 22, 0.08);
        font-weight: 800;
    }

    .testimonial-stars {
        display: flex;
        gap: 4px;
        margin-bottom: 18px;
        color: var(--primary);
        font-size: 18px;
    }

    .testimonial-text {
        margin-bottom: 24px !important;
        min-height: 135px;
    }

    .testimonial-user {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .testimonial-avatar {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 14px;
        font-weight: 800;
        flex-shrink: 0;
    }

    .testimonial-name {
        font-size: 15px;
        font-weight: 700;
        color: var(--text);
        margin-bottom: 4px;
    }

    .testimonial-role {
        font-size: 12px;
        color: var(--muted);
    }

    .faq-wrap {
        max-width: 860px;
        margin: 0 auto;
    }

    .faq-item {
        overflow: hidden;
        border-radius: 18px;
    }

    .faq-question {
        padding: 22px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        cursor: pointer;
    }

    .faq-question span:first-child {
        font-size: 15px;
        font-weight: 700;
        color: var(--text);
        line-height: 1.6;
    }

    .faq-icon {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #fff7ed;
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        font-weight: 800;
        flex-shrink: 0;
        transition: all .25s ease;
    }

    .faq-answer {
        padding: 0 24px 24px;
    }

    .faq-answer p {
        margin: 0;
        color: var(--text-soft);
        font-size: 14px;
        line-height: 1.8;
    }

    @media (max-width: 1100px) {
        .feature-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .testimonial-grid {
            grid-template-columns: 1fr;
        }

        .steps-grid {
            grid-template-columns: 1fr;
        }

        .lp-hero-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .lp-section {
            padding: 56px 20px;
        }

        .section-header {
            margin-bottom: 32px;
        }

        .section-header h2 {
            font-size: 28px;
        }

        .section-header p {
            font-size: 14px;
        }

        .lp-hero h1 {
            font-size: 32px;
            margin-bottom: 16px;
        }

        .lp-hero p {
            font-size: 15px;
            margin-bottom: 24px;
        }

        .hero-stat-card .num {
            font-size: 28px;
        }

        .feature-grid,
        .service-grid {
            grid-template-columns: 1fr;
        }

        .hero-stats {
            grid-template-columns: 1fr 1fr;
        }

        .hero-panel {
            padding: 22px;
        }

        .hero-panel-head {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }

        .service-head {
            flex-direction: column;
            align-items: flex-start;
        }

        .lp-hero-actions {
            flex-direction: column;
            align-items: stretch;
            gap: 10px;
        }

        .lp-btn-primary,
        .lp-btn-outline-dark {
            width: 100%;
            min-height: 50px;
            font-size: 14px;
        }

        .lp-badge {
            font-size: 11px;
            padding: 8px 14px;
            margin-bottom: 20px;
        }
    }

    @media (max-width: 520px) {
        .hero-stats {
            grid-template-columns: 1fr;
        }

        .faq-question {
            padding: 18px 18px;
        }

        .faq-answer {
            padding: 0 18px 18px;
        }
    }
</style>
@endpush
