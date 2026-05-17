<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * AdminSeeder — Creates the initial super admin account.
 *
 * PRODUCTION USAGE:
 *   php artisan db:seed --class=AdminSeeder
 *
 * IMPORTANT: After seeding, immediately change the password via the admin panel.
 * Delete this seeder or comment it out after first use in production.
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail    = env('ADMIN_SEED_EMAIL', 'admin@arimotor.com');
        $adminPassword = env('ADMIN_SEED_PASSWORD');

        if (! $adminPassword) {
            $this->command->error('ADMIN_SEED_PASSWORD is not set in .env. Aborting for security.');
            return;
        }

        $admin = User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name'              => env('ADMIN_SEED_NAME', 'Super Admin'),
                'email'             => $adminEmail,
                'password'          => Hash::make($adminPassword),
                'role'              => 'super_admin',
                'email_verified_at' => now(),
            ]
        );

        $this->command->info("Admin account created/updated: {$admin->email}");
        $this->command->warn("REMINDER: Remove ADMIN_SEED_PASSWORD from .env after seeding!");
    }
}
