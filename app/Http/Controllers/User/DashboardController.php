<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request, $page = 'dashboard')
    {
        $user = auth()->user();

        $menuConfig = $this->getUserMenuConfig();
        $pageMeta   = $this->getPageMeta();

        $myBookings = Booking::where('user_id', Auth::id())
            ->with(['services', 'messages' => function($q) {
                $q->latest();
            }])
            ->latest()
            ->get();

        $activeBooking = null;
        if ($page === 'messages') {
            if ($request->has('booking')) {
                $activeBooking = $myBookings->where('id', $request->booking)->first();
            } else {
                $bookingsWithChat = $myBookings->filter(fn($b) => $b->messages->isNotEmpty());
                if ($bookingsWithChat->isNotEmpty()) {
                    $activeBooking = $bookingsWithChat->sortByDesc(fn($b) => $b->messages->first()->created_at)->first();
                }
            }

            if ($activeBooking) {
                $activeBooking->messages()->where('sender_type', 'admin')->whereNull('read_at')->update(['read_at' => now()]);
            }
        }

        
        $myVehicles = [];
        if ($page === 'vehicles') {
            $myVehicles = \App\Models\CustomerVehicle::where('user_id', Auth::id())->latest()->get();
        }

        $redemptions = [];
        $catalogRewards = [];
        if ($page === 'rewards') {
            $redemptions = \App\Models\RewardClaim::with('reward')
                ->where('user_id', Auth::id())
                ->orderBy('created_at', 'desc')
                ->get();
            $catalogRewards = \App\Models\Reward::active()->orderBy('points_required', 'asc')->get();
        }

        $viewMap = [
            'dashboard' => 'dashboard.user.menuutama.dashboard',
            'vehicles'  => 'dashboard.user.aktivitassaya.garasi',
            'bookings'  => 'dashboard.user.aktivitassaya.bookingsaya',
            'messages'  => 'dashboard.user.aktivitassaya.pesansaya',
            'rewards'   => 'dashboard.user.aktivitassaya.poinreward',
            'settings'  => 'dashboard.user.akun.pengaturan',
        ];

        $viewPath = $viewMap[$page] ?? 'dashboard.user.menuutama.dashboard';

        if ($page === 'logs') {
            $viewPath = 'dashboard.shared.logs.index'; // We will create this view later
            $logs = \App\Models\ActivityLog::with('user')->where('user_id', $user->id)->latest()->paginate(20);
        }

        return view('components.dashboard.layouts.app', [
            'current'       => $page,
            'currentView'   => $viewPath,
            'menuConfig'    => $menuConfig,
            'pageMeta'      => $pageMeta,
            'myBookings'    => $myBookings,
            'activeBooking' => $activeBooking,
            'myVehicles'    => $myVehicles,
            'redemptions'   => $redemptions,
            'catalogRewards'=> $catalogRewards,
            'logs'          => $logs ?? null,
        ]);
    }

    private function getUserMenuConfig(): array
    {
        return [
            [
                'title' => 'Menu Utama',
                'items' => [
                    ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'home'],
                ],
            ],
            [
                'title' => 'Aktivitas Saya',
                'items' => [
                    ['key' => 'vehicles', 'label' => 'Garasi Virtual', 'icon' => 'archive'],
                    ['key' => 'bookings', 'label' => 'Riwayat Servis', 'icon' => 'calendar'],
                    ['key' => 'messages', 'label' => 'Pesan Saya',   'icon' => 'mail'],
                    ['key' => 'rewards',  'label' => 'Poin Reward',  'icon' => 'gift'],
                    ['key' => 'logs',     'label' => 'Riwayat Aktivitas', 'icon' => 'clock'],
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
            'dashboard' => ['title' => 'Dashboard',    'desc' => 'Selamat datang kembali! Lihat ringkasan aktivitas dan booking Anda.'],
            'vehicles'  => ['title' => 'Garasi Virtual', 'desc' => 'Daftar kendaraan Anda yang terdaftar di bengkel kami. Tambah atau kelola kendaraan di sini.'],
            'bookings'  => ['title' => 'Riwayat Servis', 'desc' => 'Daftar riwayat servis dan perbaikan kendaraan Anda.'],
            'messages'  => ['title' => 'Pesan Saya',   'desc' => 'Kelola pesan dan notifikasi yang berkaitan dengan akun Anda.'],
            'rewards'   => ['title' => 'Poin Reward',  'desc' => 'Tukarkan poin reward Anda dengan layanan service gratis atau ganti oli gratis.'],
            'logs'      => ['title' => 'Riwayat Aktivitas', 'desc' => 'Riwayat aktivitas Anda di dalam sistem AriMotor.'],
            'settings'  => ['title' => 'Pengaturan',   'desc' => 'Kelola informasi pribadi, ubah foto profil, dan atur kata sandi akun Anda.'],
        ];
    }

    public function redeemReward(Request $request)
    {
        $request->validate([
            'reward_id' => 'required|exists:rewards,id',
        ]);

        $user   = auth()->user();
        $reward = \App\Models\Reward::findOrFail($request->reward_id);

        if (!$reward->is_active) {
            return back()->with('error', 'Hadiah reward ini sedang tidak aktif dan tidak dapat ditukarkan.');
        }

        $pointsCost  = $reward->points_required;
        $rewardLabel = $reward->name;

        if ($user->points < $pointsCost) {
            return back()->with('error', "Poin Anda tidak mencukupi untuk menukar dengan {$rewardLabel}. Anda butuh {$pointsCost} poin.");
        }

        // Deduct points
        $user->decrement('points', $pointsCost);

        // Generate unique claim code
        $prefix = 'RWD-' . strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $reward->name), 0, 3));
        $code   = $prefix . '-' . strtoupper(substr(uniqid(), -5));

        // Create reward claim record (usable directly at POS)
        \App\Models\RewardClaim::create([
            'user_id'         => $user->id,
            'reward_id'       => $reward->id,
            'claim_code'      => $code,
            'points_redeemed' => $pointsCost,
            'status'          => 'pending',
        ]);

        return back()->with('success', "Selamat! Anda berhasil menukarkan {$pointsCost} poin dengan {$rewardLabel}. Tunjukkan kode klaim {$code} ke kasir saat berkunjung.");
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

    public function markMessageRead($id)
    {
        $msg = \App\Models\BookingMessage::findOrFail($id);
        if ($msg->booking->user_id === auth()->id()) {
            $msg->update(['read_at' => now()]);
        }
        return response()->json(['success' => true]);
    }

    public function markBookingRead($id)
    {
        $readBookings = session('user_read_bookings', []);
        if (!in_array($id, $readBookings)) {
            $readBookings[] = (int) $id;
            session(['user_read_bookings' => $readBookings]);
        }
        return response()->json(['success' => true]);
    }

    public function markAllRead()
    {
        $userId = auth()->id();

        // BookingMessages from admin
        \App\Models\BookingMessage::where('sender_type', 'admin')
            ->whereNull('read_at')
            ->whereHas('booking', function($q) use ($userId) {
                $q->where('user_id', $userId);
            })->update(['read_at' => now()]);

        // Status Changes
        $statusChangeIds = \App\Models\Booking::where('user_id', $userId)
            ->where('status', '!=', 'pending')
            ->where('updated_at', '>=', now()->subDays(3))
            ->pluck('id')->toArray();
            
        session(['user_read_bookings' => $statusChangeIds]);

        return response()->json(['success' => true]);
    }
}
