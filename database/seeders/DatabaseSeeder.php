<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Super Admin
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@arimotor.com',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'phone' => '08123456789',
        ]);

        // Create Admin
        User::create([
            'name' => 'Admin Bengkel',
            'email' => 'admin@arimotor.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '08987654321',
        ]);

        // Create User
        User::create([
            'name' => 'Pelanggan Demo',
            'email' => 'user@arimotor.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'phone' => '08111222333',
            'address' => 'Jl. Contoh No. 123',
        ]);

        // Services
        $services = [
            ['name' => 'Ganti Oli', 'description' => 'Penggantian oli mesin dengan oli berkualitas', 'price' => 75000, 'estimated_duration' => '15 menit', 'icon' => 'heroicon-o-beaker', 'sort_order' => 1],
            ['name' => 'Service Ringan', 'description' => 'Service ringan berkala meliputi cek mesin, busi, filter udara', 'price' => 100000, 'estimated_duration' => '30 menit', 'icon' => 'heroicon-o-wrench', 'sort_order' => 2],
            ['name' => 'Service Besar', 'description' => 'Service besar lengkap dengan pengecekan menyeluruh', 'price' => 250000, 'estimated_duration' => '1-2 jam', 'icon' => 'heroicon-o-wrench-screwdriver', 'sort_order' => 3],
            ['name' => 'Tune Up Mesin', 'description' => 'Tune up mesin untuk performa optimal', 'price' => 150000, 'estimated_duration' => '45 menit', 'icon' => 'heroicon-o-cog-6-tooth', 'sort_order' => 4],
            ['name' => 'Ganti Kampas Rem', 'description' => 'Penggantian kampas rem depan/belakang', 'price' => 50000, 'estimated_duration' => '20 menit', 'icon' => 'heroicon-o-stop', 'sort_order' => 5],
            ['name' => 'Ganti Ban', 'description' => 'Penggantian ban motor depan/belakang', 'price' => 35000, 'estimated_duration' => '15 menit', 'icon' => 'heroicon-o-circle-stack', 'sort_order' => 6],
            ['name' => 'Ganti Rantai & Gear', 'description' => 'Penggantian rantai dan gear set', 'price' => 50000, 'estimated_duration' => '30 menit', 'icon' => 'heroicon-o-link', 'sort_order' => 7],
            ['name' => 'Overhaul Mesin', 'description' => 'Bongkar pasang mesin menyeluruh', 'price' => 500000, 'estimated_duration' => '1-3 hari', 'icon' => 'heroicon-o-cpu-chip', 'sort_order' => 8],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }

        // Settings
        $settings = [
            ['key' => 'workshop_name', 'value' => 'Ari Motor', 'type' => 'text', 'group' => 'general'],
            ['key' => 'workshop_address', 'value' => 'Jl. Basmol Raya No.23, RT.11/RW.6, Kembangan Utara, Kec. Kembangan, Kota Jakarta Barat, DKI Jakarta 11610', 'type' => 'textarea', 'group' => 'general'],
            ['key' => 'workshop_phone', 'value' => '021-12345678', 'type' => 'text', 'group' => 'general'],
            ['key' => 'workshop_whatsapp', 'value' => '6281234567890', 'type' => 'text', 'group' => 'general'],
            ['key' => 'workshop_email', 'value' => 'info@arimotor.com', 'type' => 'text', 'group' => 'general'],
            ['key' => 'workshop_description', 'value' => 'Bengkel motor terpercaya sejak 2006 dengan pengalaman lebih dari 18 tahun. Semua jenis perbaikan motor sudah pernah kami tangani. Teknisi berpengalaman, spare part berkualitas, dan layanan antar jemput.', 'type' => 'textarea', 'group' => 'general'],
            ['key' => 'workshop_open_hours', 'value' => 'Sen-Kam, Sab-Min: 07:00 - 17:00 (Jumat Tutup)', 'type' => 'text', 'group' => 'general'],
            ['key' => 'pickup_cost_per_km', 'value' => '5000', 'type' => 'number', 'group' => 'pricing'],
            ['key' => 'workshop_latitude', 'value' => '-6.1687', 'type' => 'text', 'group' => 'location'],
            ['key' => 'workshop_longitude', 'value' => '106.7450', 'type' => 'text', 'group' => 'location'],
            ['key' => 'workshop_maps_url', 'value' => 'https://maps.google.com', 'type' => 'text', 'group' => 'social'],
            ['key' => 'workshop_instagram', 'value' => 'https://instagram.com/arimotor', 'type' => 'text', 'group' => 'social'],
            ['key' => 'workshop_facebook', 'value' => 'https://facebook.com/arimotor', 'type' => 'text', 'group' => 'social'],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}
