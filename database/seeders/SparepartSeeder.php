<?php

namespace Database\Seeders;

use App\Models\Sparepart;
use Illuminate\Database\Seeder;

class SparepartSeeder extends Seeder
{
    public function run(): void
    {
        $spareparts = [
            [
                'name' => 'Kampas Rem Depan (Vario/Beat)',
                'brand' => 'Astra Honda Motor',
                'part_number' => '06455-KVB-401',
                'description' => 'Kampas rem cakram depan original AHM.',
                'price' => 55000,
                'cost_price' => 38000,
                'stock' => 25,
                'is_active' => true,
            ],
            [
                'name' => 'Oli Mesin SPX 2 (800ml)',
                'brand' => 'AHM Oil',
                'part_number' => '08234-2MA-K8N',
                'description' => 'Oli mesin motor matic full synthetic.',
                'price' => 65000,
                'cost_price' => 45000,
                'stock' => 48,
                'is_active' => true,
            ],
            [
                'name' => 'Filter Udara Vario 125/150',
                'brand' => 'Astra Honda Motor',
                'part_number' => '17210-KZR-600',
                'description' => 'Saringan udara original untuk performa maksimal.',
                'price' => 50000,
                'cost_price' => 32000,
                'stock' => 12,
                'is_active' => true,
            ],
            [
                'name' => 'Busi NGK CPR9EA-9',
                'brand' => 'NGK',
                'part_number' => 'CPR9EA9',
                'description' => 'Busi standar untuk motor injeksi Honda.',
                'price' => 25000,
                'cost_price' => 15000,
                'stock' => 30,
                'is_active' => true,
            ],
            [
                'name' => 'V-Belt Kit (Vario 150)',
                'brand' => 'Astra Honda Motor',
                'part_number' => '23100-K36-J01',
                'description' => 'Satu set V-belt dan roller original.',
                'price' => 185000,
                'cost_price' => 145000,
                'stock' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Aki GS Astra GTZ-6V',
                'brand' => 'GS Astra',
                'part_number' => 'GTZ6V',
                'description' => 'Aki kering maintenance free kualitas tinggi.',
                'price' => 285000,
                'cost_price' => 210000,
                'stock' => 8,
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
