<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index(Request $request, $page = 'dashboard')
    {
        $user = auth()->user();
        
        // Define menu configuration based on role
        if ($user && ($user->role === 'super_admin' || $user->role === 'admin')) {
            $menuConfig = [
                [
                    'title' => 'Overview',
                    'items' => [
                        ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'home'],
                    ],
                ],
                [
                    'title' => 'Transaksi',
                    'items' => [
                        ['key' => 'bookings', 'label' => 'Booking', 'icon' => 'calendar'],
                        ['key' => 'tracking', 'label' => 'Live Tracking', 'icon' => 'map'],
                        ['key' => 'messages', 'label' => 'Pesan Masuk', 'icon' => 'mail'],
                    ],
                ],
                [
                    'title' => 'Master Data',
                    'items' => [
                        ['key' => 'services', 'label' => 'Layanan', 'icon' => 'wrench'],
                        ['key' => 'spareparts', 'label' => 'Sparepart', 'icon' => 'package'],
                    ],
                ],
                [
                    'title' => 'Manajemen',
                    'items' => [
                        ['key' => 'financials', 'label' => 'Keuangan', 'icon' => 'chart-bar'],
                        ['key' => 'users', 'label' => 'Pengguna', 'icon' => 'users'],
                        ['key' => 'settings', 'label' => 'Pengaturan', 'icon' => 'settings'],
                    ],
                ],
            ];
        } else {
            // Role 'user' or guest
            $menuConfig = [
                [
                    'title' => 'Main Menu',
                    'items' => [
                        ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'home'],
                    ],
                ],
                [
                    'title' => 'Aktifitas Saya',
                    'items' => [
                        ['key' => 'bookings', 'label' => 'Booking Saya', 'icon' => 'calendar'],
                        ['key' => 'messages', 'label' => 'Pesan Saya', 'icon' => 'mail'],
                    ],
                ],
            ];
        }

        $pageMeta = [
            'dashboard' => [
                'title' => 'Dashboard',
                'desc' => 'Ringkasan operasional bengkel hari ini, performa booking, dan aktivitas terbaru.',
            ],
            'bookings' => [
                'title' => 'Booking',
                'desc' => 'Kelola seluruh booking service, status pengerjaan, jadwal, dan detail pelanggan.',
            ],
            'tracking' => [
                'title' => 'Live Tracking',
                'desc' => 'Pantau progres pengerjaan kendaraan secara real-time dan update status service.',
            ],
            'messages' => [
                'title' => 'Pesan Masuk',
                'desc' => 'Lihat pertanyaan pelanggan, follow up leads, dan balas pesan yang belum ditangani.',
            ],
            'services' => [
                'title' => 'Layanan',
                'desc' => 'Atur daftar layanan bengkel, harga, durasi estimasi, dan status layanan aktif.',
            ],
            'spareparts' => [
                'title' => 'Sparepart',
                'desc' => 'Kelola stok sparepart, supplier, item populer, dan peringatan stok menipis.',
            ],
            'users' => [
                'title' => 'Pengguna',
                'desc' => 'Manajemen akun admin, kasir, mekanik, dan pengaturan peran pengguna.',
            ],
            'settings' => [
                'title' => 'Pengaturan',
                'desc' => 'Atur profil bengkel, jam operasional, kontak, notifikasi, dan preferensi sistem.',
            ],
            'financials' => [
                'title' => 'Laporan Keuangan',
                'desc' => 'Monitor omzet, laba bersih, dan analisis performa bisnis bengkel Anda secara detail.',
            ],
            'profile' => [
                'title' => 'Profil Saya',
                'desc' => 'Kelola informasi pribadi, foto profil, dan detail akun administrator Anda.',
            ],
            'security' => [
                'title' => 'Keamanan Akun',
                'desc' => 'Perbarui kata sandi, aktifkan otentikasi dua faktor, dan pantau sesi aktif.',
            ],
            'help' => [
                'title' => 'Pusat Bantuan',
                'desc' => 'Temukan jawaban, panduan penggunaan, dan hubungi dukungan teknis kami.',
            ],
        ];

        $statCards = [
            ['label' => 'Total Booking', 'value' => '128', 'sub' => '+12 minggu ini', 'tone' => 'orange'],
            ['label' => 'Booking Aktif', 'value' => '21', 'sub' => 'Sedang diproses', 'tone' => 'orange'],
            ['label' => 'Pesan Baru', 'value' => '7', 'sub' => 'Perlu dibalas', 'tone' => 'red'],
            ['label' => 'Service Selesai', 'value' => '84', 'sub' => 'Bulan ini', 'tone' => 'emerald'],
        ];

        $viewPath = in_array($page, ['profile', 'security', 'help']) 
            ? "admin.PagesAdmin.profile.$page" 
            : "admin.PagesAdmin.$page";

        // Fetch data based on page
        $users = [];
        $services = [];
        $spareparts = [];
        $financialData = [];
        
        if ($page === 'users') {
            $users = User::all();
        } elseif ($page === 'services') {
            $services = \App\Models\Service::orderBy('sort_order')->get();
        } elseif ($page === 'spareparts') {
            $spareparts = \App\Models\Sparepart::orderBy('name')->get();
        } elseif ($page === 'financials') {
            $financialData = $this->getFinancialData();
        }

        return view('admin.dashboard', [
            'current' => $page,
            'currentView' => $viewPath,
            'menuConfig' => $menuConfig,
            'pageMeta' => $pageMeta,
            'statCards' => $statCards,
            'users' => $users,
            'services' => $services,
            'spareparts' => $spareparts,
            'financialData' => $financialData,
        ]);
    }

    private function getFinancialData()
    {
        $now = \Carbon\Carbon::now();
        
        $stats = [
            'daily' => $this->calculateMetrics($now->copy()->startOfDay(), $now->copy()->endOfDay()),
            'weekly' => $this->calculateMetrics($now->copy()->startOfWeek(), $now->copy()->endOfWeek()),
            'monthly' => $this->calculateMetrics($now->copy()->startOfMonth(), $now->copy()->endOfMonth()),
        ];

        // Analysis: Top Services (based on completed bookings)
        $topServices = \DB::table('bookings')
            ->where('status', 'completed')
            ->select('vehicle_type as name', \DB::raw('SUM(service_total) as revenue'), \DB::raw('COUNT(*) as count'))
            ->groupBy('vehicle_type')
            ->orderByDesc('revenue')
            ->limit(5)
            ->get();

        // Analysis: Top Spareparts
        $topSpareparts = \DB::table('booking_spareparts')
            ->join('spareparts', 'booking_spareparts.sparepart_id', '=', 'spareparts.id')
            ->join('bookings', 'booking_spareparts.booking_id', '=', 'bookings.id')
            ->where('bookings.status', 'completed')
            ->select('spareparts.name', \DB::raw('SUM(booking_spareparts.quantity) as total_qty'), \DB::raw('SUM(booking_spareparts.subtotal) as revenue'))
            ->groupBy('spareparts.id', 'spareparts.name')
            ->orderByDesc('revenue')
            ->limit(5)
            ->get();

        return compact('stats', 'topServices', 'topSpareparts');
    }

    private function calculateMetrics($start, $end)
    {
        $completedBookings = \App\Models\Booking::where('status', 'completed')
            ->whereBetween('completed_at', [$start, $end])
            ->get();

        $omzet = $completedBookings->sum('grand_total');
        
        // Profit calculation
        $serviceProfit = $completedBookings->sum('service_total');
        
        // Sparepart Profit: (Sold Price - Cost Price) * Quantity
        $sparepartProfit = \DB::table('booking_spareparts')
            ->join('spareparts', 'booking_spareparts.sparepart_id', '=', 'spareparts.id')
            ->join('bookings', 'booking_spareparts.booking_id', '=', 'bookings.id')
            ->where('bookings.status', 'completed')
            ->whereBetween('bookings.completed_at', [$start, $end])
            ->select(\DB::raw('SUM(booking_spareparts.quantity * (booking_spareparts.price - IFNULL(spareparts.cost_price, 0))) as profit'))
            ->first()->profit ?? 0;

        return [
            'omzet' => $omzet,
            'profit' => $serviceProfit + $sparepartProfit,
            'count' => $completedBookings->count(),
        ];
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $user = auth()->user();
        if ($user) {
            $user->update([
                'name' => $request->name,
            ]);
        }

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function storeService(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|in:' . implode(',', array_keys(\App\Models\Service::CATEGORIES)),
            'price' => 'required|numeric|min:0',
            'estimated_duration' => 'nullable|string|max:50',
            'description' => 'required|string',
            'is_active' => 'boolean',
            'show_on_homepage' => 'boolean',
            'sort_order' => 'integer',
        ]);

        $service = \App\Models\Service::create(array_merge($validated, [
            'is_active' => $request->has('is_active'),
            'show_on_homepage' => $request->has('show_on_homepage'),
        ]));

        return back()->with('success', 'Layanan berhasil ditambahkan!');
    }

    public function updateService(Request $request, \App\Models\Service $service)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|in:' . implode(',', array_keys(\App\Models\Service::CATEGORIES)),
            'price' => 'required|numeric|min:0',
            'estimated_duration' => 'nullable|string|max:50',
            'description' => 'required|string',
            'is_active' => 'boolean',
            'show_on_homepage' => 'boolean',
            'sort_order' => 'integer',
        ]);

        $service->update(array_merge($validated, [
            'is_active' => $request->has('is_active'),
            'show_on_homepage' => $request->has('show_on_homepage'),
        ]));

        return back()->with('success', 'Layanan berhasil diperbarui!');
    }

    public function destroyService(\App\Models\Service $service)
    {
        $service->delete();
        return back()->with('success', 'Layanan berhasil dihapus!');
    }

    // Sparepart Management
    public function storeSparepart(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'part_number' => 'nullable|string|max:255|unique:spareparts,part_number',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        \App\Models\Sparepart::create($validated);

        return back()->with('success', 'Sparepart berhasil didaftarkan!');
    }

    public function updateSparepart(Request $request, \App\Models\Sparepart $sparepart)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'part_number' => 'nullable|string|max:255|unique:spareparts,part_number,' . $sparepart->id,
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $sparepart->update(array_merge($validated, [
            'is_active' => $request->has('is_active'),
        ]));

        return back()->with('success', 'Data sparepart berhasil diperbarui!');
    }

    public function destroySparepart(\App\Models\Sparepart $sparepart)
    {
        $sparepart->delete();
        return back()->with('success', 'Sparepart berhasil dihapus!');
    }

    public function quickStockUpdate(Request $request)
    {
        $request->validate([
            'part_number' => 'required|string',
            'quantity' => 'required|integer|min:1',
        ]);

        $sparepart = \App\Models\Sparepart::where('part_number', $request->part_number)->first();

        if (!$sparepart) {
            return back()->with('error', 'Barang dengan Barcode/Part Number ini tidak ditemukan!');
        }

        $sparepart->increment('stock', $request->quantity);

        return back()->with('success', "Stok {$sparepart->name} berhasil ditambah {$request->quantity}!");
    }
}
