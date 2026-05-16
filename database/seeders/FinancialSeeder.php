<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Sparepart;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class FinancialSeeder extends Seeder
{
    public function run(): void
    {
        $spareparts = Sparepart::all();
        if ($spareparts->isEmpty()) return;

        // Create some completed bookings for analysis
        for ($i = 0; $i < 40; $i++) {
            $date = Carbon::now()->subDays(rand(0, 45));
            
            $serviceTotal = [35000, 45000, 75000, 150000, 250000][rand(0, 4)];
            $sparepartTotal = 0;
            
            $booking = Booking::create([
                'booking_code' => 'BK-' . strtoupper(bin2hex(random_bytes(3))),
                'user_id' => 1,
                'vehicle_type' => ['Matic', 'Bebek', 'Sport'][rand(0, 2)],
                'vehicle_brand' => 'Honda',
                'vehicle_year' => rand(2015, 2023),
                'complaint' => ['Ganti oli dan servis rutin', 'Cek rem bunyi', 'Tune up mesin', 'Ganti ban luar', 'Servis CVT'][rand(0, 4)],
                'license_plate' => 'B ' . rand(1000, 9999) . ' ABC',
                'booking_date' => $date->toDateString(),
                'booking_time' => '10:00',
                'status' => 'completed',
                'service_total' => $serviceTotal,
                'sparepart_total' => 0,
                'grand_total' => $serviceTotal,
                'completed_at' => $date,
                'created_at' => $date,
            ]);

            // Add 1-3 random spareparts
            $selected = $spareparts->random(rand(1, 3));
            foreach ($selected as $s) {
                $qty = rand(1, 2);
                $sub = $s->price * $qty;
                
                $booking->spareparts()->attach($s->id, [
                    'quantity' => $qty,
                    'price' => $s->price,
                    'subtotal' => $sub,
                ]);
                $sparepartTotal += $sub;
            }

            $booking->update([
                'sparepart_total' => $sparepartTotal,
                'grand_total' => $serviceTotal + $sparepartTotal,
            ]);
        }
    }
}
