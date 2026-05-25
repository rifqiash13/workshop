<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class UpdateUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-users';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $emailsToDelete = [
            'superadmin@arimotor.com',
            'aridjoekam13@gmail.com',
            'admin@arimotor.com'
        ];

        \App\Models\User::whereIn('email', $emailsToDelete)->delete();

        \App\Models\User::create([
            'id' => (string) \Illuminate\Support\Str::ulid(),
            'name' => 'Admin Utama',
            'email' => 'admin.utama@arimotor.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'admin',
            'is_profile_completed' => 1,
        ]);

        \App\Models\User::create([
            'id' => (string) \Illuminate\Support\Str::ulid(),
            'name' => 'Montir Handal 1',
            'email' => 'montir1@arimotor.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'mechanic',
            'is_profile_completed' => 1,
        ]);

        \App\Models\User::create([
            'id' => (string) \Illuminate\Support\Str::ulid(),
            'name' => 'Montir Cepat 2',
            'email' => 'montir2@arimotor.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'mechanic',
            'is_profile_completed' => 1,
        ]);

        $this->info('Users updated successfully.');
    }
}
