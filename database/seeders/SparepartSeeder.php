<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SparepartSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $spareparts = [
            [
                'name' => 'Oli Mesin Yamalube Super Matic 10W-40',
                'brand' => 'Yamalube',
                'part_number' => 'YML-SM-10W40',
                'description' => 'Oli mesin khusus motor matic Yamaha berkapasitas 1L.',
                'price' => 65000,
                'cost_price' => 50000,
                'stock' => 50,
                'is_active' => true,
            ],
            [
                'name' => 'Oli Mesin AHM MPX 2 10W-30',
                'brand' => 'AHM',
                'part_number' => 'AHM-MPX2-10W30',
                'description' => 'Oli mesin standar motor matic Honda berkapasitas 0.8L.',
                'price' => 55000,
                'cost_price' => 45000,
                'stock' => 45,
                'is_active' => true,
            ],
            [
                'name' => 'Kampas Rem Depan Honda Beat / Vario',
                'brand' => 'Honda Genuine Parts',
                'part_number' => '06455-K44-V01',
                'description' => 'Kampas rem cakram depan original untuk Honda Beat dan Vario series.',
                'price' => 60000,
                'cost_price' => 45000,
                'stock' => 30,
                'is_active' => true,
            ],
            [
                'name' => 'Kampas Rem Belakang Honda (Tromol)',
                'brand' => 'Honda Genuine Parts',
                'part_number' => '43130-KZL-930',
                'description' => 'Kampas rem tromol belakang original Honda matic.',
                'price' => 55000,
                'cost_price' => 40000,
                'stock' => 25,
                'is_active' => true,
            ],
            [
                'name' => 'Busi NGK CPR9EA-9',
                'brand' => 'NGK',
                'part_number' => 'CPR9EA-9',
                'description' => 'Busi standar untuk motor Honda Vario 125/150, Beat FI.',
                'price' => 20000,
                'cost_price' => 12000,
                'stock' => 100,
                'is_active' => true,
            ],
            [
                'name' => 'Busi Denso U27EPR-N9',
                'brand' => 'Denso',
                'part_number' => 'U27EPR-N9',
                'description' => 'Busi alternatif berkualitas tinggi.',
                'price' => 22000,
                'cost_price' => 15000,
                'stock' => 80,
                'is_active' => true,
            ],
            [
                'name' => 'V-Belt Honda Beat FI / Scoopy FI',
                'brand' => 'Honda Genuine Parts',
                'part_number' => '23100-K44-V01',
                'description' => 'V-Belt original untuk CVT Honda Beat FI eSP.',
                'price' => 145000,
                'cost_price' => 120000,
                'stock' => 20,
                'is_active' => true,
            ],
            [
                'name' => 'V-Belt Yamaha NMAX 155',
                'brand' => 'Yamaha Genuine Parts',
                'part_number' => '2DP-E7641-00',
                'description' => 'V-Belt original untuk CVT Yamaha NMAX 155.',
                'price' => 165000,
                'cost_price' => 140000,
                'stock' => 15,
                'is_active' => true,
            ],
            [
                'name' => 'Roller CVT Honda Beat (15 Gram)',
                'brand' => 'Honda Genuine Parts',
                'part_number' => '22123-K44-V00',
                'description' => 'Roller weight set (6 pcs) original Honda.',
                'price' => 55000,
                'cost_price' => 42000,
                'stock' => 30,
                'is_active' => true,
            ],
            [
                'name' => 'Oli Gardan AHM Transmission Gear Oil',
                'brand' => 'AHM',
                'part_number' => 'AHM-GEAR-120ML',
                'description' => 'Oli gardan standar motor matic Honda 120ml.',
                'price' => 18000,
                'cost_price' => 12000,
                'stock' => 60,
                'is_active' => true,
            ],
            [
                'name' => 'Oli Gardan Yamalube Gear Motor Oil',
                'brand' => 'Yamalube',
                'part_number' => 'YML-GEAR-150ML',
                'description' => 'Oli gardan motor matic Yamaha 150ml.',
                'price' => 20000,
                'cost_price' => 14000,
                'stock' => 55,
                'is_active' => true,
            ],
            [
                'name' => 'Filter Udara Honda Vario 125/150',
                'brand' => 'Honda Genuine Parts',
                'part_number' => '17210-K59-A10',
                'description' => 'Filter udara original untuk Honda Vario LED.',
                'price' => 65000,
                'cost_price' => 50000,
                'stock' => 25,
                'is_active' => true,
            ],
            [
                'name' => 'Filter Udara Yamaha NMAX 155',
                'brand' => 'Yamaha Genuine Parts',
                'part_number' => '2DP-E4451-00',
                'description' => 'Filter udara original untuk Yamaha NMAX lama.',
                'price' => 70000,
                'cost_price' => 55000,
                'stock' => 20,
                'is_active' => true,
            ],
            [
                'name' => 'Ban Luar Depan FDR Spartax 80/90-14',
                'brand' => 'FDR',
                'part_number' => 'FDR-SP-809014',
                'description' => 'Ban luar tubetype motif trail untuk velg 14 inci.',
                'price' => 175000,
                'cost_price' => 150000,
                'stock' => 10,
                'is_active' => true,
            ],
            [
                'name' => 'Ban Luar Belakang Maxxis Diamond 90/90-14',
                'brand' => 'Maxxis',
                'part_number' => 'MXX-D-909014',
                'description' => 'Ban luar tubeless grip optimal velg 14 inci.',
                'price' => 220000,
                'cost_price' => 190000,
                'stock' => 12,
                'is_active' => true,
            ],
            [
                'name' => 'Lampu Depan Bohlam Halogen H6 (Osram)',
                'brand' => 'Osram',
                'part_number' => 'OS-H6-35W',
                'description' => 'Bohlam lampu utama motor bebek/matic standar 35W.',
                'price' => 25000,
                'cost_price' => 15000,
                'stock' => 40,
                'is_active' => true,
            ],
            [
                'name' => 'Lampu LED Ayoto M2B (H6)',
                'brand' => 'Ayoto',
                'part_number' => 'AYT-M2B-H6',
                'description' => 'Lampu LED terang untuk socket H6 arus AC/DC.',
                'price' => 55000,
                'cost_price' => 40000,
                'stock' => 30,
                'is_active' => true,
            ],
            [
                'name' => 'Aki Kering GS Astra GTZ4V',
                'brand' => 'GS Astra',
                'part_number' => 'GTZ4V',
                'description' => 'Aki kering MF 3 Ah untuk Honda Beat, Vario 110, Mio Soul.',
                'price' => 235000,
                'cost_price' => 200000,
                'stock' => 15,
                'is_active' => true,
            ],
            [
                'name' => 'Aki Kering Yuasa YTZ5S',
                'brand' => 'Yuasa',
                'part_number' => 'YTZ5S',
                'description' => 'Aki kering MF 3.5 Ah berkualitas prima.',
                'price' => 245000,
                'cost_price' => 210000,
                'stock' => 12,
                'is_active' => true,
            ],
            [
                'name' => 'Air Radiator (Coolant) AHM 500ml',
                'brand' => 'AHM',
                'part_number' => 'AHM-COOL-500',
                'description' => 'Cairan pendingin radiator standar motor Honda.',
                'price' => 25000,
                'cost_price' => 18000,
                'stock' => 40,
                'is_active' => true,
            ]
        ];

        // Format data with timestamps
        $data = array_map(function ($item) use ($now) {
            $item['created_at'] = $now;
            $item['updated_at'] = $now;
            return $item;
        }, $spareparts);

        DB::table('spareparts')->insert($data);
    }
}
