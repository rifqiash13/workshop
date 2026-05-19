<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\Sparepart;
use Illuminate\Database\Seeder;

class MasterBengkelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. DATA LAYANAN / SERVICES (Bengkel Service Master)
        $services = [
            [
                'name' => 'Servis Ringan Premium',
                'description' => 'Tune up komplit, pembersihan injector/karburator, penyetelan celah katup, pelumasan rantai, dan cek kelistrikan menyeluruh.',
                'price' => 125000,
                'estimated_duration' => '45 Menit',
                'category' => 'servis_rutin',
                'is_active' => true,
                'show_on_homepage' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Servis CVT + Roller Detailing',
                'description' => 'Pembongkaran blok CVT, pembersihan menyeluruh sisa gesekan kampas ganda, serta pemberian grease berkualitas tinggi.',
                'price' => 85000,
                'estimated_duration' => '35 Menit',
                'category' => 'perawatan_cvt',
                'is_active' => true,
                'show_on_homepage' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Servis Injeksi Fi-Clean',
                'description' => 'Pembersihan kerak karbon pada throttle body & saluran injektor menggunakan cairan pembersih bertekanan khusus.',
                'price' => 95000,
                'estimated_duration' => '30 Menit',
                'category' => 'tune_up',
                'is_active' => true,
                'show_on_homepage' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Gurah Mesin (Carbon Cleaner)',
                'description' => 'Pembersihan ruang bakar piston tanpa bongkar mesin untuk mengembalikan kompresi dan tarikan motor jadi enteng.',
                'price' => 150000,
                'estimated_duration' => '40 Menit',
                'category' => 'tune_up',
                'is_active' => true,
                'show_on_homepage' => false,
                'sort_order' => 4,
            ],
            [
                'name' => 'Jasa Ganti Ban & Tubeless Set',
                'description' => 'Pemasangan ban baru menggunakan mesin tyre changer profesional demi menghindari velg lecet.',
                'price' => 35000,
                'estimated_duration' => '15 Menit',
                'category' => 'ban_velg',
                'is_active' => true,
                'show_on_homepage' => false,
                'sort_order' => 5,
            ],
            [
                'name' => 'Reset ECU & Diagnostik Scanner OBD',
                'description' => 'Pengecekan kode error kelistrikan sensor FI (Fuel Injection) menggunakan komputer scanner OBD2 & kalibrasi ulang.',
                'price' => 50000,
                'estimated_duration' => '15 Menit',
                'category' => 'tune_up',
                'is_active' => true,
                'show_on_homepage' => true,
                'sort_order' => 6,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['name' => $service['name']],
                $service
            );
        }

        // 2. DATA SPAREPART / SUKU CADANG (Bengkel Sparepart Master)
        $spareparts = [
            [
                'name' => 'Oli Mesin Motul GP Matik 4T 10W-40 (1L)',
                'brand' => 'Motul',
                'part_number' => 'MTL-GP-MATIC-1L',
                'description' => 'Oli premium full synthetic khusus skuter matik, melumasi dengan sempurna & tahan panas tinggi.',
                'price' => 95000,
                'cost_price' => 75000,
                'stock' => 50,
                'is_active' => true,
            ],
            [
                'name' => 'Kampas Rem Belakang (NMAX/Aerox)',
                'brand' => 'Yamaha Genuine Part',
                'part_number' => '2DP-F5806-00',
                'description' => 'Kampas rem cakram belakang original YGP, pakem dan tidak berisik.',
                'price' => 70000,
                'cost_price' => 52000,
                'stock' => 30,
                'is_active' => true,
            ],
            [
                'name' => 'V-Belt Gates Powerlink Double Cog (Vario 150)',
                'brand' => 'Gates',
                'part_number' => 'GTS-V150-DBL',
                'description' => 'V-belt berkualitas premium dengan ketahanan tarikan tinggi, cocok untuk harian maupun touring.',
                'price' => 145000,
                'cost_price' => 110000,
                'stock' => 15,
                'is_active' => true,
            ],
            [
                'name' => 'Roller BRT Racing Super 11 Gram (Beat Fi/Scoopy)',
                'brand' => 'BRT',
                'part_number' => 'BRT-RLR-11G-BEAT',
                'description' => 'Roller racing BRT bahan berkualitas tinggi, awet, minim gesekan untuk akselerasi responsif.',
                'price' => 90000,
                'cost_price' => 65000,
                'stock' => 20,
                'is_active' => true,
            ],
            [
                'name' => 'Busi Iridium NGK CPR9EAIX-9',
                'brand' => 'NGK Iridium',
                'part_number' => 'CPR9EAIX9',
                'description' => 'Busi Iridium berkinerja tinggi, menghasilkan percikan api fokus dan menghemat konsumsi BBM.',
                'price' => 110000,
                'cost_price' => 85000,
                'stock' => 25,
                'is_active' => true,
            ],
            [
                'name' => 'Aki Kering GS Astra Otoparts GTZ-7V',
                'brand' => 'GS Astra',
                'part_number' => 'GTZ7V-MF',
                'description' => 'Aki kering bebas perawatan (Maintenance Free) terbaik dengan kapasitas ampere lebih besar.',
                'price' => 310000,
                'cost_price' => 245000,
                'stock' => 10,
                'is_active' => true,
            ],
        ];

        foreach ($spareparts as $sparepart) {
            Sparepart::updateOrCreate(
                ['part_number' => $sparepart['part_number']],
                $sparepart
            );
        }
    }
}
