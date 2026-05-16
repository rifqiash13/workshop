<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class WorkshopServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            // Servis Rutin
            [
                'name' => 'Servis Rutin Matic',
                'description' => 'Pembersihan filter udara, penyetelan rem, pengecekan lampu, aki, dan baut-baut motor matic.',
                'price' => 75000,
                'estimated_duration' => '45 Menit',
                'category' => 'servis_rutin',
                'is_active' => true,
                'show_on_homepage' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Servis Rutin Bebek/Sport',
                'description' => 'Pembersihan karburator/throttle body, stel rantai, cek rem, aki, dan pelumasan komponen bergerak.',
                'price' => 85000,
                'estimated_duration' => '60 Menit',
                'category' => 'servis_rutin',
                'is_active' => true,
                'show_on_homepage' => true,
                'sort_order' => 2,
            ],
            // Perawatan CVT
            [
                'name' => 'Servis CVT Lengkap',
                'description' => 'Bongkar blok CVT, pembersihan debu, pelumasan ulang (grease) pada bagian yang bergerak.',
                'price' => 65000,
                'estimated_duration' => '30 Menit',
                'category' => 'perawatan_cvt',
                'is_active' => true,
                'show_on_homepage' => true,
                'sort_order' => 3,
            ],
            // Sistem Pelumasan
            [
                'name' => 'Ganti Oli Mesin (Standard)',
                'description' => 'Penggantian oli mesin menggunakan merk SPX/MPX atau setara sesuai kebutuhan mesin.',
                'price' => 55000,
                'estimated_duration' => '15 Menit',
                'category' => 'pelumasan',
                'is_active' => true,
                'show_on_homepage' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Ganti Oli Gardan (Matic)',
                'description' => 'Penggantian oli transmisi akhir untuk motor matic agar gir tetap awet.',
                'price' => 25000,
                'estimated_duration' => '10 Menit',
                'category' => 'pelumasan',
                'is_active' => true,
                'show_on_homepage' => false,
                'sort_order' => 5,
            ],
            // Injeksi & Tune Up
            [
                'name' => 'Tune Up + Injeksi',
                'description' => 'Pembersihan throttle body menggunakan cairan khusus injector cleaner untuk performa maksimal.',
                'price' => 120000,
                'estimated_duration' => '40 Menit',
                'category' => 'tune_up',
                'is_active' => true,
                'show_on_homepage' => true,
                'sort_order' => 6,
            ],
            // Ban & Rem
            [
                'name' => 'Ganti Kampas Rem Depan',
                'description' => 'Jasa penggantian kampas rem cakram depan dan pembersihan piston kaliper.',
                'price' => 20000,
                'estimated_duration' => '20 Menit',
                'category' => 'pengereman',
                'is_active' => true,
                'show_on_homepage' => false,
                'sort_order' => 7,
            ],
            [
                'name' => 'Ganti Kampas Rem Belakang',
                'description' => 'Jasa penggantian kampas rem tromol atau cakram belakang.',
                'price' => 25000,
                'estimated_duration' => '25 Menit',
                'category' => 'pengereman',
                'is_active' => true,
                'show_on_homepage' => false,
                'sort_order' => 8,
            ],
            // Heavy Maintenance
            [
                'name' => 'Overhaul (Turun Mesin)',
                'description' => 'Perbaikan besar pada bagian ruang bakar, piston, dan klep. Harga jasa estimasi awal.',
                'price' => 500000,
                'estimated_duration' => '2-3 Hari',
                'category' => 'perbaikan_berat',
                'is_active' => true,
                'show_on_homepage' => false,
                'sort_order' => 9,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['name' => $service['name']],
                $service
            );
        }
    }
}
