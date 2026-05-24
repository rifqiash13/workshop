<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Booking {{ $booking->booking_code }} - {{ $profile['name'] }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Fira+Code:wght@400;500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'Plus Jakarta Sans', 'sans-serif'],
                        mono: ['Fira Code', 'monospace'],
                    }
                }
            }
        }
    </script>
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: #ffffff !important;
                color: #000000 !important;
            }
        }
    </style>
    </head>
<body class="bg-zinc-50 font-sans antialiased text-zinc-800 print:bg-white print:text-black">

    <div class="min-h-screen py-6 print:py-0">

        {{-- Utility Header (Non-Printable) --}}
        <div class="no-print max-w-3xl mx-auto mb-6 px-4 sm:px-0 flex flex-col sm:flex-row justify-between items-center gap-4">
            <a href="javascript:window.history.back();" class="inline-flex items-center gap-2 text-sm font-bold text-zinc-600 hover:text-zinc-950 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Kembali
            </a>
            
            <button onclick="downloadPDF();" class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white font-bold text-sm px-5 py-2.5 rounded-2xl shadow-lg shadow-orange-500/20 transition-all transform hover:-translate-y-0.5">
                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                Download / Simpan PDF
            </button>
        </div>

        {{-- ---------------------------------------------------- --}}
        {{-- 1. FORMAT A4 (PDF / INVOICE)                         --}}
        {{-- ---------------------------------------------------- --}}
        <div id="invoice-content" class="invoice-card max-w-3xl mx-auto bg-white border border-zinc-200 shadow-sm rounded-3xl p-5 sm:p-6 my-4 print:border-none print:shadow-none print:p-0 print:my-0 print:block">
            
            {{-- Header: Workshop Info --}}
            <div class="flex flex-col sm:flex-row justify-between items-start gap-4 pb-4 border-b border-zinc-100">
                <div class="flex items-center gap-3">
                    @if($profile['logo'])
                        <img src="{{ asset('storage/' . $profile['logo']) }}" alt="Logo" class="w-12 h-12 object-contain rounded-2xl">
                    @else
                        <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-red-600 rounded-2xl flex items-center justify-center text-white font-black text-xl shadow-md">
                            AM
                        </div>
                    @endif
                    <div>
                        <h1 class="text-xl font-black tracking-tight text-zinc-900">{{ $profile['name'] }}</h1>
                        <p class="text-[10px] text-zinc-400 font-semibold uppercase tracking-wider mt-0.5">Workshop & Service Center</p>
                        <p class="text-xs text-zinc-500 mt-0.5 leading-relaxed max-w-md">{{ $profile['address'] }}</p>
                    </div>
                </div>
                
                <div class="text-left sm:text-right text-xs text-zinc-500 space-y-0.5 mt-2 sm:mt-0">
                    <div class="flex sm:justify-end gap-1.5 font-bold text-zinc-800">
                        <span>Telp:</span>
                        <span>{{ $profile['phone'] }}</span>
                    </div>
                    @if($profile['email'])
                        <div class="flex sm:justify-end gap-1.5">
                            <span>Email:</span>
                            <span>{{ $profile['email'] }}</span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Invoice Meta: Code & Status --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 py-4 border-b border-zinc-100">
                <div class="space-y-2">
                    <div>
                        <span class="block text-[9px] font-bold text-zinc-400 uppercase tracking-widest">{{ Str::startsWith($booking->booking_code, ['INV-', 'POS-']) ? 'KODE INVOICE' : 'KODE BOOKING' }}</span>
                        <span class="text-lg font-black text-zinc-900 font-mono tracking-tight">{{ $booking->booking_code }}</span>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <span class="block text-[9px] font-bold text-zinc-400 uppercase tracking-widest">TANGGAL BOOKING</span>
                            <span class="text-xs font-bold text-zinc-800">{{ \Carbon\Carbon::parse($booking->booking_date)->format('d F Y') }}</span>
                        </div>
                        <div>
                            <span class="block text-[9px] font-bold text-zinc-400 uppercase tracking-widest">JAM SERVICE</span>
                            <span class="text-xs font-bold text-zinc-800">{{ \Carbon\Carbon::parse($booking->booking_time)->format('H:i') }} WIB</span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col md:items-end justify-between gap-2">
                    <div class="text-left md:text-right">
                        <span class="block text-[9px] font-bold text-zinc-400 uppercase tracking-widest mb-1">STATUS</span>
                        @if($booking->status === 'completed')
                            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-bold text-emerald-700">
                                <span class="w-1 h-1 rounded-full bg-emerald-500 animate-pulse"></span>
                                SELESAI / LUNAS
                            </span>
                        @elseif($booking->status === 'cancelled')
                            <span class="inline-flex items-center gap-1 rounded-full bg-zinc-150 px-2 py-0.5 text-[10px] font-bold text-zinc-500">
                                BATAL
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 rounded-full bg-orange-100 px-2 py-0.5 text-[10px] font-bold text-[#FF5C1A]">
                                {{ strtoupper($booking->status_label) }}
                            </span>
                        @endif
                    </div>

                    <div class="text-left md:text-right">
                        <span class="block text-[9px] font-bold text-zinc-400 uppercase tracking-widest">TANGGAL UNDUH</span>
                        <span class="text-[10px] font-medium text-zinc-500">{{ now()->translatedFormat('d F Y H:i') }} WIB</span>
                    </div>
                </div>
            </div>

            {{-- Customer & Vehicle Details --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 py-4 border-b border-zinc-100">
                <div>
                    <h3 class="text-[10px] font-extrabold uppercase tracking-wider text-zinc-400 mb-1.5">INFORMASI PELANGGAN</h3>
                    <div class="space-y-1 text-xs">
                        <div class="flex justify-between md:justify-start gap-4">
                            <span class="w-20 text-zinc-400 font-medium">Nama</span>
                            <span class="font-bold text-zinc-800">{{ $booking->user->name }}</span>
                        </div>
                        <div class="flex justify-between md:justify-start gap-4">
                            <span class="w-20 text-zinc-400 font-medium">No. Telepon</span>
                            <span class="font-bold text-zinc-800">{{ $booking->user->phone ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between md:justify-start gap-4">
                            <span class="w-20 text-zinc-400 font-medium">Email</span>
                            <span class="font-bold text-zinc-800">{{ $booking->user->email }}</span>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-[10px] font-extrabold uppercase tracking-wider text-zinc-400 mb-1.5">INFORMASI KENDARAAN</h3>
                    <div class="space-y-1 text-xs">
                        <div class="flex justify-between md:justify-start gap-4">
                            <span class="w-20 text-zinc-400 font-medium">Merek & Model</span>
                            <span class="font-bold text-zinc-800">{{ $booking->vehicle_brand }} {{ $booking->vehicle_type }}</span>
                        </div>
                        <div class="flex justify-between md:justify-start gap-4">
                            <span class="w-20 text-zinc-400 font-medium">Plat Nomor</span>
                            <span class="font-bold text-zinc-800 uppercase font-mono">{{ $booking->license_plate }}</span>
                        </div>
                        <div class="flex justify-between md:justify-start gap-4">
                            <span class="w-20 text-zinc-400 font-medium">Tahun</span>
                            <span class="font-bold text-zinc-800">{{ $booking->vehicle_year ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Services & Spareparts Breakdown Table --}}
            <div class="py-4">
                <h3 class="text-[10px] font-extrabold uppercase tracking-wider text-zinc-400 mb-2">RINCIAN PERBAIKAN & BIAYA</h3>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-zinc-650">
                        <thead>
                            <tr class="border-b border-zinc-200 text-[9px] font-bold uppercase tracking-wider text-zinc-400">
                                <th class="pb-1.5 w-10">No</th>
                                <th class="pb-1.5">Keterangan / Item</th>
                                <th class="pb-1.5 text-center w-16">Qty</th>
                                <th class="pb-1.5 text-right w-28">Harga Satuan</th>
                                <th class="pb-1.5 text-right w-32">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100">
                            @php $no = 1; @endphp
                            
                            {{-- Services --}}
                            @foreach($booking->services as $svc)
                                <tr class="align-middle">
                                    <td class="py-2 font-bold font-mono text-zinc-400">{{ $no++ }}</td>
                                    <td class="py-2">
                                        <div class="font-bold text-zinc-900">{{ $svc->name }}</div>
                                        <div class="text-[9px] text-zinc-400 font-semibold uppercase tracking-wider">Kategori: Jasa Layanan</div>
                                    </td>
                                    <td class="py-2 text-center font-bold">1</td>
                                    <td class="py-2 text-right font-mono">Rp {{ number_format($svc->pivot->price, 0, ',', '.') }}</td>
                                    <td class="py-2 text-right font-bold font-mono text-zinc-900">Rp {{ number_format($svc->pivot->price, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach

                            {{-- Spareparts --}}
                            @foreach($booking->spareparts as $sp)
                                <tr class="align-middle">
                                    <td class="py-2 font-bold font-mono text-zinc-400">{{ $no++ }}</td>
                                    <td class="py-2">
                                        <div class="font-bold text-zinc-900">{{ $sp->name }}</div>
                                        <div class="text-[9px] text-zinc-400 font-semibold uppercase tracking-wider">Kategori: Sparepart & Oli</div>
                                    </td>
                                    <td class="py-2 text-center font-bold font-mono">{{ $sp->pivot->quantity }}</td>
                                    <td class="py-2 text-right font-mono">Rp {{ number_format($sp->pivot->price, 0, ',', '.') }}</td>
                                    <td class="py-2 text-right font-bold font-mono text-zinc-900">Rp {{ number_format($sp->pivot->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach

                            {{-- Pickup --}}
                            @if($booking->pickup_delivery)
                                <tr class="align-middle">
                                    <td class="py-2 font-bold font-mono text-zinc-400">{{ $no++ }}</td>
                                    <td class="py-2">
                                        <div class="font-bold text-zinc-900">Layanan Antar Jemput</div>
                                        <div class="text-[9px] text-zinc-400 font-semibold uppercase tracking-wider">Jarak: {{ $booking->pickup_distance_km }} KM ({{ $booking->pickup_type === 'antar_jemput' ? 'Antar-Jemput' : 'Satu Arah' }})</div>
                                    </td>
                                    <td class="py-2 text-center font-bold">—</td>
                                    <td class="py-2 text-right font-mono">—</td>
                                    <td class="py-2 text-right font-bold font-mono text-zinc-900">Rp {{ number_format($booking->pickup_total_cost, 0, ',', '.') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Summary Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-zinc-200">
                {{-- Loyalty Points Earned --}}
                <div class="bg-orange-50/50 rounded-xl border border-orange-100 p-3 h-fit flex items-start gap-2.5">
                    <div class="text-orange-500 mt-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                    <div class="space-y-0.5">
                        <span class="block text-[10px] font-bold text-orange-850 uppercase tracking-wider font-mono">Point Reward Diperoleh</span>
                        <span class="block text-base font-black text-[#FF5C1A] font-mono">
                            +{{ number_format(floor(($booking->service_total ?? 0)/1000) + floor(($booking->sparepart_total ?? 0)/2000)) }} Poin
                        </span>
                        <p class="text-[9px] text-zinc-550 leading-tight">
                            1 Poin / Rp 1.000 Jasa, 1 Poin / Rp 2.000 Sparepart. Otomatis ditambahkan setelah selesai.
                        </p>
                    </div>
                </div>

                {{-- Totals --}}
                <div class="space-y-1.5 text-xs">
                    <div class="flex justify-between items-center font-semibold text-zinc-500">
                        <span>Total Jasa Layanan:</span>
                        <span class="font-mono text-zinc-800">Rp {{ number_format($booking->service_total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center font-semibold text-zinc-500">
                        <span>Total Sparepart & Oli:</span>
                        <span class="font-mono text-zinc-800">Rp {{ number_format($booking->sparepart_total, 0, ',', '.') }}</span>
                    </div>
                    @if($booking->pickup_delivery)
                        <div class="flex justify-between items-center font-semibold text-zinc-500">
                            <span>Total Antar Jemput:</span>
                            <span class="font-mono text-zinc-800">Rp {{ number_format($booking->pickup_total_cost, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="pt-2 border-t border-zinc-150 flex justify-between items-center">
                        <span class="text-sm font-extrabold text-zinc-900 uppercase">GRAND TOTAL</span>
                        <span class="text-xl font-black text-orange-500 font-mono tracking-tight">
                            Rp {{ number_format($booking->grand_total, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="mt-8 pt-4 border-t border-zinc-100 flex flex-col sm:flex-row justify-between items-center gap-2 text-center sm:text-left">
                <div>
                    <p class="text-[10px] font-bold text-zinc-700">Terima kasih atas kepercayaan Anda!</p>
                    <p class="text-[9px] text-zinc-400 mt-0.5">Harap simpan struk ini sebagai bukti pembayaran dan jaminan garansi service Anda.</p>
                </div>
                
                <div class="text-[10px] text-zinc-400 font-semibold uppercase tracking-wider">
                    {{ $profile['name'] }} Team
                </div>
            </div>
        </div>

        </div>

    {{-- HTML to PDF Logic --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        function downloadPDF() {
            const element = document.getElementById('invoice-content');
            
            // Temporary styles for PDF rendering if needed
            element.classList.remove('my-4', 'shadow-sm', 'border', 'border-zinc-200', 'rounded-3xl');
            
            const opt = {
                margin:       0.5,
                filename:     'Invoice_{{ $booking->booking_code }}.pdf',
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2, useCORS: true },
                jsPDF:        { unit: 'in', format: 'a4', orientation: 'portrait' }
            };
            
            html2pdf().set(opt).from(element).save().then(() => {
                // Restore styles
                element.classList.add('my-4', 'shadow-sm', 'border', 'border-zinc-200', 'rounded-3xl');
            });
        }
    </script>
</body>
</html>
