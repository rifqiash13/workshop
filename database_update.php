
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

$emailsToDelete = [
    'superadmin@arimotor.com',
    'aridjoekam13@gmail.com',
    'admin@arimotor.com'
];

User::whereIn('email', $emailsToDelete)->delete();

User::create([
    'id' => (string) Str::ulid(),
    'name' => 'Admin Utama',
    'email' => 'admin.utama@arimotor.com',
    'password' => Hash::make('password'),
    'role' => 'admin',
    'is_profile_completed' => 1,
]);

User::create([
    'id' => (string) Str::ulid(),
    'name' => 'Montir Handal 1',
    'email' => 'montir1@arimotor.com',
    'password' => Hash::make('password'),
    'role' => 'mechanic',
    'is_profile_completed' => 1,
]);

User::create([
    'id' => (string) Str::ulid(),
    'name' => 'Montir Cepat 2',
    'email' => 'montir2@arimotor.com',
    'password' => Hash::make('password'),
    'role' => 'mechanic',
    'is_profile_completed' => 1,
]);

echo "Users modified successfully.\n";
