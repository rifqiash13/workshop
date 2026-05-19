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

        $viewPath = "dashboard.user.pages.$page";

        return view('dashboard.user.layout', [
            'current'       => $page,
            'currentView'   => $viewPath,
            'menuConfig'    => $menuConfig,
            'pageMeta'      => $pageMeta,
            'myBookings'    => $myBookings,
            'activeBooking' => $activeBooking,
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
                    ['key' => 'bookings', 'label' => 'Booking Saya', 'icon' => 'calendar'],
                    ['key' => 'messages', 'label' => 'Pesan Saya',   'icon' => 'mail'],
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
            'bookings'  => ['title' => 'Booking Saya', 'desc' => 'Daftar seluruh booking service motor Anda, termasuk status dan histori.'],
            'messages'  => ['title' => 'Pesan Saya',   'desc' => 'Kelola pesan dan notifikasi yang berkaitan dengan akun Anda.'],
            'settings'  => ['title' => 'Pengaturan',   'desc' => 'Kelola informasi pribadi, ubah foto profil, dan atur kata sandi akun Anda.'],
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
