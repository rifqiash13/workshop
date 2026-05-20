<!-- FAQ Dark Theme -->
<section class="lp-section" style="background: var(--bg-base, #0f1117);">
    <div class="lp-container">
        <div class="section-header-centered reveal" style="margin-bottom: 48px;">
            <div class="section-label">FAQ</div>
            <h2 class="section-title">Pertanyaan yang Sering Ditanyakan</h2>
            <p class="section-desc" style="margin: 0 auto;">Informasi singkat yang membantu pelanggan memahami proses service, estimasi waktu, dan layanan yang tersedia.</p>
        </div>

        <div style="max-width: 820px; margin: 0 auto; display: flex; flex-direction: column; gap: 12px;" x-data="{ open: 1 }">

            @php
            $faqs = [
                [1, 'Apakah harus booking dulu sebelum datang?', 'Tidak wajib. Anda tetap bisa datang langsung ke bengkel. Namun, booking online membantu Anda mendapatkan slot waktu yang lebih pasti dan mengurangi waktu tunggu.'],
                [2, 'Berapa lama waktu pengerjaan service?', 'Waktu pengerjaan tergantung jenis service. Service ringan biasanya sekitar 15–30 menit, service besar 1–2 jam, sedangkan overhaul dapat memakan waktu 1–3 hari kerja.'],
                [3, 'Apakah ada garansi service?', 'Ya, semua service di Ari Motor bergaransi. Jika setelah service masih ada kendala yang terkait dengan pengerjaan, silakan kembali dan tim kami akan menanganinya tanpa biaya tambahan.'],
                [4, 'Apakah bisa antar jemput motor?', 'Bisa. Kami menyediakan layanan antar jemput motor di area Jakarta Barat. Cukup informasikan kebutuhan tersebut saat booking dan tim kami akan mengatur penjemputannya.'],
                [5, 'Merek motor apa saja yang bisa diservis?', 'Kami melayani berbagai merek motor seperti Honda, Yamaha, Suzuki, Kawasaki, dan lainnya. Dengan pengalaman panjang, kami siap menangani beragam kebutuhan service motor harian.'],
            ];
            @endphp

            @foreach($faqs as [$idx, $q, $a])
            <div class="reveal" style="border-radius: 16px; background: #161b26; border: 1px solid rgba(255,255,255,0.07); overflow: hidden; cursor: pointer; transition: border-color 0.25s ease;"
                 @click="open = open === {{ $idx }} ? null : {{ $idx }}"
                 :style="open === {{ $idx }} ? 'border-color: rgba(249,115,22,0.25);' : ''">
                <div style="padding: 20px 24px; display: flex; justify-content: space-between; align-items: center; gap: 16px;">
                    <span style="font-size: 15px; font-weight: 600; color: #f1f5f9; line-height: 1.5;">{{ $q }}</span>
                    <div style="width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 300; flex-shrink: 0; transition: all 0.25s ease; color: #f97316; border: 1px solid rgba(249,115,22,0.2); background: rgba(249,115,22,0.08);"
                         :style="open === {{ $idx }} ? 'transform: rotate(45deg); background: #f97316; color: white; border-color: #f97316;' : ''">+</div>
                </div>
                <div x-show="open === {{ $idx }}" x-collapse>
                    <div style="padding: 0 24px 20px; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 16px;">
                        <p style="margin: 0; font-size: 14px; color: #94a3b8; line-height: 1.8;">{{ $a }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
