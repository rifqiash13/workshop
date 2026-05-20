<x-landingpage.layout :title="'Hubungi Kami - Ari Motor'">
    @push('styles')
    @include('landingpage.section.styles')
    <style>
        .page-hero {
            background:
                radial-gradient(ellipse 70% 50% at 50% 0%, var(--orange-dim), transparent 60%),
                var(--bg);
            padding: 120px 24px 80px;
            position: relative;
            overflow: hidden;
        }
        .page-hero::after {
            content: '';
            position: absolute;
            inset: 0;
            background-image: linear-gradient(rgba(255,255,255,0.02) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(255,255,255,0.02) 1px, transparent 1px);
            background-size: 60px 60px;
            pointer-events: none;
        }
        .page-hero > .lp-container { position: relative; z-index: 1; }
    </style>
    @endpush

    <!-- Page Hero -->
    <section class="page-hero">
        <div class="lp-container" style="text-align: center;">
            <div class="section-label">Informasi</div>
            <h1 class="section-title" style="font-size: clamp(32px, 6vw, 64px); margin-bottom: 20px;">Hubungi &amp; Kunjungi Kami</h1>
            <p class="section-desc" style="margin: 0 auto; max-width: 540px; font-size: 17px;">
                Kami siap membantu Anda dengan layanan service terbaik. Kunjungi bengkel kami atau hubungi melalui kanal di bawah ini.
            </p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="lp-section" style="background: var(--bg);">
        <div class="lp-container">
            <div class="grid grid-cols-1 lg:grid-cols-[1fr_1.3fr] gap-8 lg:gap-14 items-start">
                <!-- Left: Contact Info -->
                <div class="reveal">
                    <div class="section-label" style="margin-bottom: 28px;">Detail Kontak</div>

                    <div class="contact-info-card">
                        <div class="contact-icon">
                            <svg width="20" height="20" fill="none" stroke="var(--orange)" stroke-width="2" viewBox="0 0 24 24"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; color: var(--text-dim); margin-bottom: 4px;">Alamat</div>
                            <div style="font-size: 15px; font-weight: 600; color: var(--text); line-height: 1.6;">Jl. Basmol Raya No.23, RT.11/RW.6<br>Kembangan Utara, Jakarta Barat 11610</div>
                        </div>
                    </div>

                    <div class="contact-info-card">
                        <div class="contact-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="var(--orange)"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        </div>
                        <div>
                            <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; color: var(--text-dim); margin-bottom: 4px;">WhatsApp</div>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['workshop_whatsapp'] ?? '6281234567890') }}" target="_blank" style="font-size: 15px; font-weight: 600; color: var(--green); text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='#22c55e'" onmouseout="this.style.color='var(--green)'">
                                {{ $settings['workshop_phone'] ?? '021-12345678 / 0812-3456-7890' }}
                            </a>
                        </div>
                    </div>

                    <div class="contact-info-card">
                        <div class="contact-icon">
                            <svg width="20" height="20" fill="none" stroke="var(--orange)" stroke-width="2" viewBox="0 0 24 24"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; color: var(--text-dim); margin-bottom: 4px;">Email</div>
                            <div style="font-size: 15px; font-weight: 600; color: var(--text);">{{ $settings['workshop_email'] ?? 'info@arimotor.com' }}</div>
                        </div>
                    </div>

                    <div class="contact-info-card">
                        <div class="contact-icon">
                            <svg width="20" height="20" fill="none" stroke="var(--orange)" stroke-width="2" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; color: var(--text-dim); margin-bottom: 8px;">Jam Operasional</div>
                            @php
                                $opHours = json_decode(\App\Models\Setting::get('workshop_operational_hours'), true) ?: [
                                    'Senin'  => ['is_closed' => false, 'open' => '08:00', 'close' => '17:00'],
                                    'Selasa' => ['is_closed' => false, 'open' => '08:00', 'close' => '17:00'],
                                    'Rabu'   => ['is_closed' => false, 'open' => '08:00', 'close' => '17:00'],
                                    'Kamis'  => ['is_closed' => false, 'open' => '08:00', 'close' => '17:00'],
                                    'Jumat'  => ['is_closed' => true,  'open' => '08:00', 'close' => '17:00'],
                                    'Sabtu'  => ['is_closed' => false, 'open' => '08:00', 'close' => '17:00'],
                                    'Minggu' => ['is_closed' => false, 'open' => '08:00', 'close' => '17:00'],
                                ];
                            @endphp
                            <div style="font-size: 13px; line-height: 1.6; text-align: left; min-width: 180px;">
                                @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $d)
                                    @php $dData = $opHours[$d] ?? ['is_closed' => false, 'open' => '08:00', 'close' => '17:00']; @endphp
                                    <div style="display: flex; justify-content: space-between; gap: 24px; margin-bottom: 3px;">
                                        <span style="font-weight: 600; color: var(--text-soft);">{{ $d }}</span>
                                        @if($dData['is_closed'])
                                            <span style="color: #f87171; font-weight: 500;">Tutup</span>
                                        @else
                                            <span style="color: var(--green); font-weight: 500;">{{ substr($dData['open'], 0, 5) }} – {{ substr($dData['close'], 0, 5) }}</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Map + Form -->
                <div class="reveal" style="transition-delay: 0.15s;">
                    <!-- Map -->
                    <div style="border-radius: 20px; overflow: hidden; border: 1px solid rgba(255,255,255,0.07); margin-bottom: 32px; box-shadow: 0 20px 60px rgba(0,0,0,0.5);">
                        @php
                            $lat = \App\Models\Setting::get('workshop_latitude') ?: '-6.1687';
                            $lng = \App\Models\Setting::get('workshop_longitude') ?: '106.7450';
                        @endphp
                        <iframe
                            src="https://maps.google.com/maps?q={{ $lat }},{{ $lng }}&z=16&output=embed"
                            width="100%"
                            style="border:0; display: block; height: 420px !important;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>

                    <!-- Contact Form -->
                    <div class="dark-card" style="padding: 36px;">
                        <h3 style="font-size: 20px; font-weight: 700; color: #f1f5f9; margin: 0 0 8px;">Kirim Pesan</h3>
                        <p style="font-size: 14px; color: #64748b; margin: 0 0 24px;">Kami akan merespons dalam 1×24 jam kerja.</p>
                        <form method="POST" action="{{ route('contact.store') }}">
                            @csrf
                            <div style="margin-bottom: 16px;">
                                <label style="display: block; font-size: 13px; font-weight: 600; color: #94a3b8; margin-bottom: 8px;">Nama Lengkap</label>
                                <input type="text" name="name" required placeholder="Contoh: Budi Santoso" class="contact-form-field">
                            </div>
                            <div style="margin-bottom: 16px;">
                                <label style="display: block; font-size: 13px; font-weight: 600; color: #94a3b8; margin-bottom: 8px;">Email / No. HP</label>
                                <input type="text" name="contact" required placeholder="email@domain.com atau 08xx-xxxx-xxxx" class="contact-form-field">
                            </div>
                            <div style="margin-bottom: 24px;">
                                <label style="display: block; font-size: 13px; font-weight: 600; color: #94a3b8; margin-bottom: 8px;">Pesan Anda</label>
                                <textarea name="message" rows="4" required placeholder="Tuliskan pertanyaan atau keluhan Anda..." class="contact-form-field" style="resize: none;"></textarea>
                            </div>
                            <!-- Cloudflare Turnstile Widget -->
                            <div style="margin-bottom: 20px; display: flex; justify-content: center;">
                                <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}" data-theme="dark"></div>
                            </div>
                            <button type="submit" class="btn-primary-dark" style="width: 100%; justify-content: center; padding: 16px;">
                                Kirim Pesan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('landingpage.section.ctasection')

    @push('scripts')
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endpush
</x-landingpage.layout>