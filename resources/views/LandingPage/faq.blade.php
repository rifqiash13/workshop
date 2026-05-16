<!-- FAQ -->
<section class="lp-section" style="background: #ffffff;">
    <div class="lp-container">
        <div class="section-header">
            <div class="label">FAQ</div>
            <h2>Pertanyaan yang Sering Ditanyakan</h2>
            <p>
                Informasi singkat yang membantu pelanggan memahami proses service, estimasi waktu, dan layanan yang tersedia.
            </p>
        </div>

        <div class="faq-wrap" x-data="{ open: 1 }" style="display: flex; flex-direction: column; gap: 14px;">
            <div class="lp-card faq-item" @click="open = open === 1 ? null : 1">
                <div class="faq-question">
                    <span>Apakah harus booking dulu sebelum datang?</span>
                    <div class="faq-icon" :style="open === 1 ? 'transform: rotate(45deg); background:#f97316; color:white;' : ''">+</div>
                </div>
                <div class="faq-answer" x-show="open === 1" x-collapse>
                    <p>
                        Tidak wajib. Anda tetap bisa datang langsung ke bengkel. Namun, booking online membantu Anda mendapatkan slot waktu yang lebih pasti dan mengurangi waktu tunggu.
                    </p>
                </div>
            </div>

            <div class="lp-card faq-item" @click="open = open === 2 ? null : 2">
                <div class="faq-question">
                    <span>Berapa lama waktu pengerjaan service?</span>
                    <div class="faq-icon" :style="open === 2 ? 'transform: rotate(45deg); background:#f97316; color:white;' : ''">+</div>
                </div>
                <div class="faq-answer" x-show="open === 2" x-collapse>
                    <p>
                        Waktu pengerjaan tergantung jenis service. Service ringan biasanya sekitar 15–30 menit, service besar 1–2 jam, sedangkan overhaul dapat memakan waktu 1–3 hari kerja.
                    </p>
                </div>
            </div>

            <div class="lp-card faq-item" @click="open = open === 3 ? null : 3">
                <div class="faq-question">
                    <span>Apakah ada garansi service?</span>
                    <div class="faq-icon" :style="open === 3 ? 'transform: rotate(45deg); background:#f97316; color:white;' : ''">+</div>
                </div>
                <div class="faq-answer" x-show="open === 3" x-collapse>
                    <p>
                        Ya, semua service di Ari Motor bergaransi. Jika setelah service masih ada kendala yang terkait dengan pengerjaan, silakan kembali dan tim kami akan menanganinya.
                    </p>
                </div>
            </div>

            <div class="lp-card faq-item" @click="open = open === 4 ? null : 4">
                <div class="faq-question">
                    <span>Apakah bisa antar jemput motor?</span>
                    <div class="faq-icon" :style="open === 4 ? 'transform: rotate(45deg); background:#f97316; color:white;' : ''">+</div>
                </div>
                <div class="faq-answer" x-show="open === 4" x-collapse>
                    <p>
                        Bisa. Kami menyediakan layanan antar jemput motor. Anda cukup menginformasikan kebutuhan tersebut saat booking dan tim kami akan mengatur penjemputannya.
                    </p>
                </div>
            </div>

            <div class="lp-card faq-item" @click="open = open === 5 ? null : 5">
                <div class="faq-question">
                    <span>Merek motor apa saja yang bisa diservis?</span>
                    <div class="faq-icon" :style="open === 5 ? 'transform: rotate(45deg); background:#f97316; color:white;' : ''">+</div>
                </div>
                <div class="faq-answer" x-show="open === 5" x-collapse>
                    <p>
                        Kami melayani berbagai merek motor seperti Honda, Yamaha, Suzuki, Kawasaki, dan lainnya. Dengan pengalaman panjang, kami siap menangani beragam kebutuhan service motor harian.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
