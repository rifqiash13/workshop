<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\ContactMessage;
use App\Models\Mechanic;
use App\Models\Rack;
use App\Models\Service;
use App\Models\Sparepart;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request, $page = 'dashboard')
    {
        $user = auth()->user();

        if (! $user || ! $user->isAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        $menuConfig = $this->getAdminMenuConfig();
        $pageMeta   = $this->getPageMeta();
        $statCards  = $this->getStatCards();

        $viewPath = in_array($page, ['profile', 'security', 'help'])
            ? "dashboard.admin.pages.profile.$page"
            : "dashboard.admin.pages.$page";

        $users         = [];
        $services      = [];
        $spareparts    = [];
        $racks         = [];
        $financialData = [];
        $mechanics     = [];

        if ($page === 'users') {
            $users = User::all();
        } elseif ($page === 'services') {
            $services = Service::orderBy('sort_order')->get();
        } elseif ($page === 'spareparts') {
            $spareparts = Sparepart::with('rack')->orderBy('name')->get();
            $racks      = Rack::active()->orderBy('name')->get();
        } elseif ($page === 'racks') {
            $racks = Rack::withCount('spareparts')
                ->with(['spareparts' => fn($q) => $q->orderBy('name')])
                ->orderBy('name')
                ->get();
        } elseif ($page === 'financials') {
            $financialData = $this->getFinancialData();
        } elseif ($page === 'mechanics') {
            $mechanics = Mechanic::withCount('bookings')->orderBy('name')->get();
        }

        return view('dashboard.admin.layout', [
            'current'       => $page,
            'currentView'   => $viewPath,
            'menuConfig'    => $menuConfig,
            'pageMeta'      => $pageMeta,
            'statCards'     => $statCards,
            'users'         => $users,
            'services'      => $services,
            'spareparts'    => $spareparts,
            'racks'         => $racks,
            'financialData' => $financialData,
            'mechanics'     => $mechanics,
        ]);
    }

    private function getAdminMenuConfig(): array
    {
        return [
            [
                'title' => 'Overview',
                'items' => [
                    ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'home'],
                ],
            ],
            [
                'title' => 'Transaksi',
                'items' => [
                    ['key' => 'bookings',  'label' => 'Booking',       'icon' => 'calendar'],
                    ['key' => 'messages',  'label' => 'Pesan Masuk',    'icon' => 'mail'],
                ],
            ],
            [
                'title' => 'Master Data',
                'items' => [
                    ['key' => 'services',   'label' => 'Layanan',        'icon' => 'wrench'],
                    ['key' => 'spareparts', 'label' => 'Sparepart',      'icon' => 'package'],
                    ['key' => 'racks',      'label' => 'Rak Gudang',     'icon' => 'archive'],
                    ['key' => 'mechanics',  'label' => 'Daftar Montir',  'icon' => 'user-cog'],
                ],
            ],
            [
                'title' => 'Manajemen',
                'items' => [
                    ['key' => 'financials', 'label' => 'Keuangan',   'icon' => 'chart-bar'],
                    ['key' => 'users',      'label' => 'Pengguna',   'icon' => 'users'],
                    ['key' => 'settings',   'label' => 'Pengaturan', 'icon' => 'settings'],
                ],
            ],
        ];
    }

    private function getStatCards(): array
    {
        $totalBookings   = Booking::count();
        $activeBookings  = Booking::whereNotIn('status', ['completed', 'cancelled', 'delivered'])->count();
        $unreadMessages  = ContactMessage::where('status', 'unread')->count();
        $completedToday  = Booking::where('status', 'completed')
                               ->whereDate('completed_at', today())->count();

        return [
            ['label' => 'Total Booking',   'value' => $totalBookings,  'sub' => 'Semua waktu',     'tone' => 'orange'],
            ['label' => 'Booking Aktif',   'value' => $activeBookings, 'sub' => 'Sedang diproses', 'tone' => 'orange'],
            ['label' => 'Pesan Baru',      'value' => $unreadMessages, 'sub' => 'Perlu dibalas',   'tone' => 'red'],
            ['label' => 'Selesai Hari Ini','value' => $completedToday, 'sub' => 'Hari ini',        'tone' => 'emerald'],
        ];
    }

    private function getPageMeta(): array
    {
        return [
            'dashboard'  => ['title' => 'Dashboard',       'desc' => 'Ringkasan operasional bengkel hari ini, performa booking, dan aktivitas terbaru.'],
            'bookings'   => ['title' => 'Booking',          'desc' => 'Kelola seluruh booking service, status pengerjaan, jadwal, dan detail pelanggan.'],
            'tracking'   => ['title' => 'Live Tracking',    'desc' => 'Pantau progres pengerjaan kendaraan secara real-time dan update status service.'],
            'messages'   => ['title' => 'Pesan Masuk',      'desc' => 'Lihat pertanyaan pelanggan, follow up leads, dan balas pesan yang belum ditangani.'],
            'services'   => ['title' => 'Layanan',          'desc' => 'Atur daftar layanan bengkel, harga, durasi estimasi, dan status layanan aktif.'],
            'spareparts' => ['title' => 'Sparepart',        'desc' => 'Kelola stok sparepart, lokasi rak gudang, dan peringatan stok menipis.'],
            'racks'      => ['title' => 'Rak Gudang',       'desc' => 'Kelola tata letak rak penyimpanan sparepart — baris, kolom, tingkat, dan zona gudang.'],
            'mechanics'  => ['title' => 'Daftar Montir',   'desc' => 'Kelola daftar teknisi/montir bengkel, spesialisasi, dan penugasan kendaraan.'],
            'users'      => ['title' => 'Pengguna',         'desc' => 'Manajemen akun admin, kasir, mekanik, dan pengaturan peran pengguna.'],
            'settings'   => ['title' => 'Pengaturan',       'desc' => 'Atur profil bengkel, jam operasional, kontak, notifikasi, dan preferensi sistem.'],
            'financials' => ['title' => 'Laporan Keuangan', 'desc' => 'Monitor omzet, laba bersih, dan analisis performa bisnis bengkel Anda secara detail.'],
            'profile'    => ['title' => 'Profil Saya',      'desc' => 'Kelola informasi pribadi, foto profil, dan detail akun administrator Anda.'],
            'security'   => ['title' => 'Keamanan Akun',    'desc' => 'Perbarui kata sandi, aktifkan otentikasi dua faktor, dan pantau sesi aktif.'],
            'help'       => ['title' => 'Pusat Bantuan',    'desc' => 'Temukan jawaban, panduan penggunaan, dan hubungi dukungan teknis kami.'],
            'booking-detail' => ['title' => 'Detail Booking', 'desc' => 'Kelola detail booking, update status pengerjaan, dan komunikasi dengan pelanggan.'],
        ];
    }

    private function getFinancialData(): array
    {
        $now = \Carbon\Carbon::now();

        $stats = [
            'daily'   => $this->calculateMetrics($now->copy()->startOfDay(),   $now->copy()->endOfDay()),
            'weekly'  => $this->calculateMetrics($now->copy()->startOfWeek(),  $now->copy()->endOfWeek()),
            'monthly' => $this->calculateMetrics($now->copy()->startOfMonth(), $now->copy()->endOfMonth()),
        ];

        $topServices = \DB::table('bookings')
            ->where('status', 'completed')
            ->select('vehicle_type as name', \DB::raw('SUM(service_total) as revenue'), \DB::raw('COUNT(*) as count'))
            ->groupBy('vehicle_type')
            ->orderByDesc('revenue')
            ->limit(5)
            ->get();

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

    private function calculateMetrics($start, $end): array
    {
        $completedBookings = Booking::where('status', 'completed')
            ->whereBetween('completed_at', [$start, $end])
            ->get();

        $omzet         = $completedBookings->sum('grand_total');
        $serviceProfit = $completedBookings->sum('service_total');

        $sparepartProfit = \DB::table('booking_spareparts')
            ->join('spareparts', 'booking_spareparts.sparepart_id', '=', 'spareparts.id')
            ->join('bookings', 'booking_spareparts.booking_id', '=', 'bookings.id')
            ->where('bookings.status', 'completed')
            ->whereBetween('bookings.completed_at', [$start, $end])
            ->select(\DB::raw('SUM(booking_spareparts.quantity * (booking_spareparts.price - IFNULL(spareparts.cost_price, 0))) as profit'))
            ->first()->profit ?? 0;

        return [
            'omzet'  => $omzet,
            'profit' => $serviceProfit + $sparepartProfit,
            'count'  => $completedBookings->count(),
        ];
    }

    public function updateProfile(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $user = auth()->user();
        if ($user) {
            $user->update(['name' => $request->name]);
        }
        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    // ── Service CRUD ──────────────────────────────────────────
    public function storeService(Request $request)
    {
        $validated = $request->validate([
            'name'               => 'required|string|max:255',
            'category'           => 'required|string|in:' . implode(',', array_keys(Service::CATEGORIES)),
            'price'              => 'required|numeric|min:0',
            'estimated_duration' => 'nullable|string|max:50',
            'description'        => 'required|string',
            'is_active'          => 'boolean',
            'show_on_homepage'   => 'boolean',
            'sort_order'         => 'integer',
        ]);

        Service::create(array_merge($validated, [
            'is_active'        => $request->has('is_active'),
            'show_on_homepage' => $request->has('show_on_homepage'),
        ]));

        return back()->with('success', 'Layanan berhasil ditambahkan!');
    }

    public function updateService(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name'               => 'required|string|max:255',
            'category'           => 'required|string|in:' . implode(',', array_keys(Service::CATEGORIES)),
            'price'              => 'required|numeric|min:0',
            'estimated_duration' => 'nullable|string|max:50',
            'description'        => 'required|string',
            'is_active'          => 'boolean',
            'show_on_homepage'   => 'boolean',
            'sort_order'         => 'integer',
        ]);

        $service->update(array_merge($validated, [
            'is_active'        => $request->has('is_active'),
            'show_on_homepage' => $request->has('show_on_homepage'),
        ]));

        return back()->with('success', 'Layanan berhasil diperbarui!');
    }

    public function destroyService(Service $service)
    {
        $service->delete();
        return back()->with('success', 'Layanan berhasil dihapus!');
    }

    // ── Sparepart CRUD ────────────────────────────────────────
    public function storeSparepart(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'brand'         => 'required|string|max:255',
            'part_number'   => 'required|string|max:255|unique:spareparts,part_number',
            'price'         => 'required|numeric|min:0',
            'stock'         => 'required|integer|min:0',
            'description'   => 'nullable|string',
            'is_active'     => 'boolean',
            'rack_id'       => 'nullable|exists:racks,id',
            'rack_position' => 'nullable|string|max:100',
        ]);

        Sparepart::create($validated);
        return back()->with('success', 'Sparepart berhasil didaftarkan!');
    }

    public function updateSparepart(Request $request, Sparepart $sparepart)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'brand'         => 'required|string|max:255',
            'part_number'   => 'required|string|max:255|unique:spareparts,part_number,' . $sparepart->id,
            'price'         => 'required|numeric|min:0',
            'stock'         => 'required|integer|min:0',
            'description'   => 'nullable|string',
            'is_active'     => 'boolean',
            'rack_id'       => 'nullable|exists:racks,id',
            'rack_position' => 'nullable|string|max:100',
        ]);

        $sparepart->update(array_merge($validated, [
            'is_active' => $request->has('is_active'),
        ]));

        return back()->with('success', 'Data sparepart berhasil diperbarui!');
    }

    public function destroySparepart(Sparepart $sparepart)
    {
        $sparepart->delete();
        return back()->with('success', 'Sparepart berhasil dihapus!');
    }

    public function quickStockUpdate(Request $request)
    {
        $request->validate([
            'part_number' => 'required|string',
            'quantity'    => 'required|integer|min:1',
        ]);

        $sparepart = Sparepart::where('part_number', $request->part_number)->first();

        if (! $sparepart) {
            return back()->with('error', 'Barang dengan Barcode/Part Number ini tidak ditemukan!');
        }

        $sparepart->increment('stock', $request->quantity);
        return back()->with('success', "Stok {$sparepart->name} berhasil ditambah {$request->quantity}!");
    }

    // ── Rack CRUD ─────────────────────────────────────────────
    public function storeRack(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'column'      => 'required|string|max:10',
            'level'       => 'required|integer|min:1|max:20',
            'description' => 'nullable|string',
            'is_active'   => 'boolean',
        ]);

        $code = Rack::generateCode($validated['name'], $validated['column'], $validated['level']);

        // Ensure unique code
        $baseCode = $code;
        $i = 2;
        while (Rack::where('code', $code)->exists()) {
            $code = $baseCode . '-' . $i++;
        }

        Rack::create(array_merge($validated, [
            'code'      => $code,
            'is_active' => $request->has('is_active'),
        ]));

        return back()->with('success', 'Rak berhasil ditambahkan!');
    }

    public function updateRack(Request $request, Rack $rack)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'column'      => 'required|string|max:10',
            'level'       => 'required|integer|min:1|max:20',
            'description' => 'nullable|string',
            'is_active'   => 'boolean',
        ]);

        $code = Rack::generateCode($validated['name'], $validated['column'], $validated['level']);

        // Ensure unique code (exclude current rack)
        $baseCode = $code;
        $i = 2;
        while (Rack::where('code', $code)->where('id', '!=', $rack->id)->exists()) {
            $code = $baseCode . '-' . $i++;
        }

        $rack->update(array_merge($validated, [
            'code'      => $code,
            'is_active' => $request->has('is_active'),
        ]));

        return back()->with('success', 'Rak berhasil diperbarui!');
    }

    public function showRack(Rack $rack)
    {
        $spareparts = $rack->spareparts()->latest()->get();
        return view('dashboard.admin.pages.rack-detail', compact('rack', 'spareparts'));
    }

    public function destroyRack(Rack $rack)
    {
        // Detach spareparts from this rack
        $rack->spareparts()->update(['rack_id' => null, 'rack_position' => null]);
        $rack->delete();
        return back()->with('success', 'Rak berhasil dihapus! Sparepart telah dilepas dari rak.');
    }
}
