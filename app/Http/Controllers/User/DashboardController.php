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
                    ['key' => 'profile',  'label' => 'Profil Saya',  'icon' => 'user'],
                    ['key' => 'security', 'label' => 'Keamanan',     'icon' => 'shield'],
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
            'profile'   => ['title' => 'Profil Saya',  'desc' => 'Perbarui informasi pribadi dan detail akun Anda.'],
            'security'  => ['title' => 'Keamanan',     'desc' => 'Atur kata sandi dan keamanan akun Anda.'],
        ];
    }
}
