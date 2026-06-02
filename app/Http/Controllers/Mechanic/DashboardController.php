<?php

namespace App\Http\Controllers\Mechanic;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\MechanicAttendance;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index($page = 'dashboard')
    {
        $user = auth()->user();
        $mechanic = $user->mechanic;

        if (!$mechanic) {
            abort(403, 'Akses ditolak.');
        }

        if (!$mechanic->name || !$mechanic->phone || !$mechanic->ktp_number || !$mechanic->address) {
            return redirect()->route('mechanic.profile.setup');
        }

        $now = now();
        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth = $now->copy()->endOfMonth();

        // 1. Kehadiran Bulan Ini
        $attendances = MechanicAttendance::where('mechanic_id', $mechanic->id)
            ->whereBetween('date', [$startOfMonth->format('Y-m-d'), $endOfMonth->format('Y-m-d')])
            ->get();
            
        $presentCount = $attendances->where('status', 'present')->count();

        // 2. Booking Selesai Bulan Ini
        $bookings = Booking::where('mechanic_id', $mechanic->id)
            ->whereIn('status', ['completed', 'delivered'])
            ->whereBetween('completed_at', [$startOfMonth, $endOfMonth])
            ->get();

        $completedCount = $bookings->count();
        $totalServiceRevenue = $bookings->sum('service_total');

        // 3. Estimasi Gaji
        $commissionRate = \App\Models\Setting::get('mechanic_commission_rate', 20);
        $commission = $totalServiceRevenue * ($commissionRate / 100);
        $baseSalary = $presentCount * $mechanic->daily_wage;
        $estimatedTotal = $baseSalary + $commission;

        $menuConfig = $this->getMenuConfig();
        $pageMeta = $this->getPageMeta();

        $viewMap = [
            'dashboard'   => 'dashboard.mechanic.dashboard',
            'attendances' => 'dashboard.mechanic.attendances',
            'services'    => 'dashboard.mechanic.services',
            'sops'        => 'dashboard.mechanic.sops',
            'settings'    => 'dashboard.user.akun.pengaturan',
        ];

        // Fetch active SOPs for mechanics
        $sops = \App\Models\Sop::where('is_active', true)
            ->whereIn('target_role', ['all', 'mechanic'])
            ->orderBy('id', 'desc')
            ->get();

        $viewPath = $viewMap[$page] ?? 'dashboard.mechanic.dashboard';

        if ($page === 'logs') {
            $viewPath = 'dashboard.shared.logs.index'; // We will create this view later
            $logs = \App\Models\ActivityLog::with('user')->where('user_id', $user->id)->latest()->paginate(20);
        }

        return view('components.dashboard.layouts.app', [
            'current'             => $page,
            'currentView'         => $viewPath,
            'menuConfig'          => $menuConfig,
            'pageMeta'            => $pageMeta,
            'mechanic'            => $mechanic,
            'attendances'         => $attendances,
            'presentCount'        => $presentCount,
            'completedCount'      => $completedCount,
            'totalServiceRevenue' => $totalServiceRevenue,
            'commissionRate'      => $commissionRate,
            'commission'          => $commission,
            'baseSalary'          => $baseSalary,
            'estimatedTotal'      => $estimatedTotal,
            'bookings'            => $bookings,
            'sops'                => $sops ?? collect(),
            'logs'                => $logs ?? null,
        ]);
    }

    private function getMenuConfig(): array
    {
        return [
            [
                'title' => 'Menu Utama',
                'items' => [
                    ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'home'],
                ],
            ],
            [
                'title' => 'Performa & Riwayat',
                'items' => [
                    ['key' => 'attendances', 'label' => 'Riwayat Kehadiran', 'icon' => 'calendar'],
                    ['key' => 'services', 'label' => 'Riwayat Servis', 'icon' => 'wrench'],
                ],
            ],
            [
                'title' => 'Informasi',
                'items' => [
                    ['key' => 'sops', 'label' => 'SOP Perusahaan', 'icon' => 'book'],
                    ['key' => 'logs', 'label' => 'Log Aktivitas',  'icon' => 'clock'],
                ],
            ],
            [
                'title' => 'Akun',
                'items' => [
                    ['key' => 'settings',  'label' => 'Pengaturan',  'icon' => 'user'],
                ],
            ],
        ];
    }

    private function getPageMeta(): array
    {
        return [
            'dashboard'   => ['title' => 'Dashboard Montir',    'desc' => 'Selamat datang kembali! Lihat ringkasan aktivitas, performa, dan estimasi gaji Anda.'],
            'attendances' => ['title' => 'Riwayat Kehadiran',   'desc' => 'Daftar riwayat kehadiran Anda pada bulan ini.'],
            'services'    => ['title' => 'Riwayat Servis',      'desc' => 'Daftar kendaraan pelanggan yang selesai Anda perbaiki bulan ini.'],
            'sops'        => ['title' => 'SOP Perusahaan',      'desc' => 'Daftar Standar Operasional Prosedur yang berlaku.'],
            'logs'        => ['title' => 'Log Aktivitas',       'desc' => 'Riwayat aktivitas Anda di dalam sistem.'],
            'settings'    => ['title' => 'Pengaturan',          'desc' => 'Kelola informasi pribadi dan profil Anda.'],
        ];
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $rules = [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email,' . $user->id,
            'avatar'   => 'nullable|image|max:2048',
        ];

        // If user wants to change password
        if ($request->filled('password')) {
            $rules['password'] = 'required|min:8|confirmed';
        }

        $request->validate($rules);

        $data = [
            'name'  => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($data);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function deleteAvatar()
    {
        $user = auth()->user();

        if ($user && $user->avatar) {
            // Only delete if it's a local file
            if (! \Illuminate\Support\Str::startsWith($user->avatar, ['http://', 'https://'])) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->avatar);
            }
            $user->update(['avatar' => null]);
        }

        return back()->with('success', 'Foto profil berhasil dihapus!');
    }
}
