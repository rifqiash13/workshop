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
    <style id="dynamic-print-styles">
        @media print {
            @page {
                size: A4;
                margin: 10mm;
            }
        }
    </style>
</head>
<body class="bg-zinc-50 font-sans antialiased text-zinc-800 print:bg-white print:text-black">

    <div x-data="{ 
        format: 'a4',
        updatePrintStyles() {
            let styleTag = document.getElementById('dynamic-print-styles');
            if (this.format === 'thermal') {
                styleTag.innerHTML = `
                    @media print {
                        @page {
                            size: 80mm auto;
                            margin: 0mm;
                        }
                        body {
                            width: 80mm !important;
                            margin: 0 !important;
                            padding: 4mm !important;
                            background: white !important;
                        }
                        .invoice-card {
                            border: none !important;
                            box-shadow: none !important;
                            margin: 0 !important;
                            padding: 0 !important;
                            max-width: 100% !important;
                            width: 100% !important;
                        }
                    }
                `;
            } else {
                styleTag.innerHTML = `
                    @media print {
                        @page {
                            size: A4;
                            margin: 10mm;
                        }
                        body {
                            width: auto !important;
                            margin: auto !important;
                            padding: 0 !important;
                        }
                        .invoice-card {
                            border: none !important;
                            box-shadow: none !important;
                            margin: 0 !important;
                            padding: 0 !important;
                            max-width: 100% !important;
                        }
                    }
                `;
            }
        }
    }" x-init="$watch('format', value => updatePrintStyles())" class="min-h-screen py-6 print:py-0">

        {{-- Utility Header (Non-Printable) --}}
        <div class="no-print max-w-3xl mx-auto mb-6 px-4 sm:px-0 flex flex-col sm:flex-row justify-between items-center gap-4">
            <a href="javascript:window.history.back();" class="inline-flex items-center gap-2 text-sm font-bold text-zinc-600 hover:text-zinc-950 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Kembali
            </a>
            
            {{-- Format Selector Tab --}}
            <div class="flex items-center p-1 bg-zinc-200/60 dark:bg-zinc-800/40 rounded-2xl border border-zinc-250/20 shadow-inner">
                <button @click="format = 'a4'" :class="format === 'a4' ? 'bg-white text-zinc-950 shadow-sm' : 'text-zinc-500 hover:text-zinc-800'" class="px-4 py-2 rounded-xl text-xs font-bold transition-all">
                    Format A4 (PDF / Lembar)
                </button>
                <button @click="format = 'thermal'" :class="format === 'thermal' ? 'bg-white text-zinc-950 shadow-sm' : 'text-zinc-500 hover:text-zinc-800'" class="px-4 py-2 rounded-xl text-xs font-bold transition-all">
                    Struk Kasir (Thermal 80mm)
                </button>
            </div>

            <button onclick="window.print();" class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white font-bold text-sm px-5 py-2.5 rounded-2xl shadow-lg shadow-orange-500/20 transition-all transform hover:-translate-y-0.5">
                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318-4.171a3 3 0 0 0 0-5.658L12 5.072 6.34 8.171a3 3 0 0 0 0 5.658m11.318-4.171V13.5a2.25 2.25 0 0 1-2.25 2.25h-6.75a2.25 2.25 0 0 1-2.25-2.25V9.75m11.318-4.171a10.292 10.292 0 0 0-11.318 0M12 31c.24.03.48.062.72.096" />
                </svg>
                Cetak Struk Sekarang
            </button>
        </div>

        {{-- ---------------------------------------------------- --}}
        {{-- 1. FORMAT A4 (PDF / INVOICE)                         --}}
        {{-- ---------------------------------------------------- --}}
        <div x-show="format === 'a4'" class="invoice-card max-w-3xl mx-auto bg-white border border-zinc-200 shadow-sm rounded-3xl p-5 sm:p-6 my-4 print:border-none print:shadow-none print:p-0 print:my-0 print:block">
            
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
                        <span class="block text-[9px] font-bold text-zinc-400 uppercase tracking-widest">KODE BOOKING</span>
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
                        <span class="block text-[9px] font-bold text-zinc-400 uppercase tracking-widest">TANGGAL CETAK</span>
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

        {{-- ---------------------------------------------------- --}}
        {{-- 2. FORMAT THERMAL STRUK KASIR (80MM / NARROW)        --}}
        {{-- ---------------------------------------------------- --}}
        <div x-show="format === 'thermal'" class="invoice-card max-w-[80mm] mx-auto bg-white border border-zinc-200 p-4 shadow-sm rounded-none my-6 print:border-none print:shadow-none print:p-0 print:my-0 print:block" style="font-size: 11px; line-height: 1.35; color: black;">
            
            {{-- Center Head --}}
            <div class="text-center space-y-1 pb-4 border-b border-dashed border-zinc-350">
                <h1 class="text-sm font-black tracking-tight uppercase">{{ $profile['name'] }}</h1>
                <p class="text-[9px] uppercase tracking-wider font-semibold">{{ $profile['tagline'] ?? 'WORKSHOP MOTOR' }}</p>
                <p class="text-[9px] text-zinc-650 leading-normal">{{ $profile['address'] }}</p>
                <p class="text-[9px] font-bold">Telp: {{ $profile['phone'] }}</p>
            </div>

            {{-- Struk Metadata --}}
            <div class="py-3 border-b border-dashed border-zinc-350 text-[10px] space-y-1">
                <div class="flex justify-between font-mono">
                    <span>No. Booking:</span>
                    <span class="font-bold">{{ $booking->booking_code }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Tgl Service:</span>
                    <span>{{ \Carbon\Carbon::parse($booking->booking_date)->format('d-m-Y') }} {{ \Carbon\Carbon::parse($booking->booking_time)->format('H:i') }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Pelanggan:</span>
                    <span class="font-bold uppercase">{{ $booking->user->name }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Kendaraan:</span>
                    <span class="font-bold uppercase">{{ $booking->vehicle_brand }} {{ $booking->vehicle_type }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Plat Nomor:</span>
                    <span class="font-mono font-bold uppercase">{{ $booking->license_plate }}</span>
                </div>
                @if($booking->mechanic)
                    <div class="flex justify-between">
                        <span>Montir:</span>
                        <span>{{ $booking->mechanic->name }}</span>
                    </div>
                @endif
            </div>

            {{-- Breakdown --}}
            <div class="py-3 border-b border-dashed border-zinc-350">
                <div class="font-bold text-[9px] uppercase tracking-wider mb-2 text-zinc-400">RINCIAN LAYANAN & SPAREPART</div>
                <div class="space-y-3">
                    {{-- Services --}}
                    @foreach($booking->services as $svc)
                        <div>
                            <div class="font-bold text-[10px]">{{ $svc->name }}</div>
                            <div class="flex justify-between text-[10px] pl-2 mt-0.5">
                                <span>1 x Rp {{ number_format($svc->pivot->price, 0, ',', '.') }}</span>
                                <span class="font-mono">Rp {{ number_format($svc->pivot->price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @endforeach

                    {{-- Spareparts --}}
                    @foreach($booking->spareparts as $sp)
                        <div>
                            <div class="font-bold text-[10px]">{{ $sp->name }}</div>
                            <div class="flex justify-between text-[10px] pl-2 mt-0.5">
                                <span>{{ $sp->pivot->quantity }} x Rp {{ number_format($sp->pivot->price, 0, ',', '.') }}</span>
                                <span class="font-mono">Rp {{ number_format($sp->pivot->subtotal, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @endforeach

                    {{-- Pickup --}}
                    @if($booking->pickup_delivery)
                        <div>
                            <div class="font-bold text-[10px]">Layanan Antar Jemput</div>
                            <div class="flex justify-between text-[10px] pl-2 mt-0.5">
                                <span>Jarak: {{ $booking->pickup_distance_km }} KM</span>
                                <span class="font-mono">Rp {{ number_format($booking->pickup_total_cost, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Summary Subtotals --}}
            <div class="py-3 border-b border-dashed border-zinc-350 space-y-1.5 text-[10px]">
                <div class="flex justify-between">
                    <span>Total Jasa Layanan:</span>
                    <span class="font-mono">Rp {{ number_format($booking->service_total, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Total Sparepart & Oli:</span>
                    <span class="font-mono">Rp {{ number_format($booking->sparepart_total, 0, ',', '.') }}</span>
                </div>
                @if($booking->pickup_delivery)
                    <div class="flex justify-between">
                        <span>Total Antar Jemput:</span>
                        <span class="font-mono">Rp {{ number_format($booking->pickup_total_cost, 0, ',', '.') }}</span>
                    </div>
                @endif
                <div class="flex justify-between text-xs font-black border-t border-dashed border-zinc-200 pt-2">
                    <span>TOTAL TAGIHAN:</span>
                    <span class="font-mono">Rp {{ number_format($booking->grand_total, 0, ',', '.') }}</span>
                </div>
            </div>

            {{-- Points & Status --}}
            <div class="py-2.5 bg-zinc-50 border border-zinc-100 rounded-lg p-2 text-center text-[10px] space-y-1 my-3">
                <div class="font-bold text-[#FF5C1A]">
                    Poin Reward Diperoleh: +{{ number_format(floor(($booking->service_total ?? 0)/1000) + floor(($booking->sparepart_total ?? 0)/2000)) }} Poin
                </div>
                <div class="text-[9px] text-zinc-500 uppercase tracking-widest font-bold">
                    Status: {{ $booking->status === 'completed' ? 'LUNAS / SELESAI' : strtoupper($booking->status_label) }}
                </div>
            </div>

            {{-- Footer Struk --}}
            <div class="text-center space-y-1 mt-6 text-[9px] text-zinc-500">
                <p class="font-bold text-zinc-700">Terima Kasih Atas Kunjungan Anda!</p>
                <p>Harap simpan struk ini sebagai bukti resmi</p>
                <p>Garansi Service: 1 Minggu setelah selesai</p>
                <p class="pt-4 text-[8px] font-semibold uppercase tracking-widest border-t border-dashed border-zinc-200">Powered by {{ $profile['name'] }}</p>
            </div>
        </div>

    </div>

    {{-- Automatic Print Parameter Handling --}}
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('print')) {
                setTimeout(() => {
                    window.print();
                }, 800);
            }
        });
    </script>
</body>
</html>
