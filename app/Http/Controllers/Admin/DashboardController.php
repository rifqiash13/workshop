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

        $viewData = [
            'current'       => $page,
            'currentView'   => $viewPath,
            'menuConfig'    => $menuConfig,
            'pageMeta'      => $pageMeta,
            'statCards'     => $statCards,
        ];

        if ($page === 'dashboard') {
            $viewData['financialData'] = $this->getFinancialData();
            // Recent activities (latest 5 bookings)
            $viewData['recentBookings'] = Booking::latest()->take(5)->get();
        }

        if ($page === 'logs') {
            $viewData['currentView'] = 'dashboard.shared.logs.index';
            
            if ($user->role === 'super_admin' || $user->role === 'owner') {
                $viewData['logs'] = \App\Models\ActivityLog::with('user')->latest()->paginate(20);
            } else {
                $viewData['logs'] = \App\Models\ActivityLog::with('user')->where('user_id', $user->id)->latest()->paginate(20);
            }
        }

        return view('components.dashboard.layouts.app', $viewData);
    }

    protected function getAdminMenuConfig(): array
    {
        $user = auth()->user();

        $menu = [
            [
                'title' => 'Overview',
                'items' => [
                    ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'home'],
                ],
            ],
            [
                'title' => 'Transaksi',
                'items' => [
                    ['key' => 'bookings',  'label' => 'Booking',       'icon' => 'calendar', 'route' => 'admin.bookings'],
                    ['key' => 'pos',       'label' => 'Kasir POS',     'icon' => 'shopping-cart', 'route' => 'admin.pos.index'],
                    ['key' => 'messages',  'label' => 'Pesan Masuk',    'icon' => 'mail', 'route' => 'admin.messages'],
                    ['key' => 'rewards',   'label' => 'Klaim Reward',   'icon' => 'gift', 'route' => 'admin.rewards'],
                ],
            ],
            [
                'title' => 'CRM',
                'items' => [
                    ['key' => 'crm-customers',  'label' => 'Pelanggan & Motor', 'icon' => 'users',          'route' => 'admin.crm.customers.index'],
                    ['key' => 'crm-broadcasts', 'label' => 'Promo & Broadcast', 'icon' => 'mail',           'route' => 'admin.crm.broadcasts.index'],
                    ['key' => 'crm-feedback',   'label' => 'Ulasan & Keluhan',  'icon' => 'message-square', 'route' => 'admin.crm.feedback.index'],
                ],
            ],
            [
                'title' => 'Integrasi & Otomatisasi',
                'items' => [
                    ['key' => 'integrations',      'label' => 'Integrasi Email & WA', 'icon' => 'share-2', 'route' => 'admin.integrations.index'],
                    ['key' => 'attendance-device', 'label' => 'Mesin Absen Otomatis', 'icon' => 'cpu',     'route' => 'admin.attendance-device.index'],
                ],
            ],
            [
                'title' => 'HRM & Penggajian',
                'items' => [
                    ['key' => 'hrm-mechanics',  'label' => 'Daftar Montir',  'icon' => 'user-cog',    'route' => 'admin.hrm.mechanics.index'],
                    ['key' => 'hrm-attendance', 'label' => 'Kehadiran Karyawan', 'icon' => 'calendar',    'route' => 'admin.hrm.attendance.index'],
                    ['key' => 'hrm-payroll',    'label' => 'Gaji & Komisi',     'icon' => 'dollar-sign',    'route' => 'admin.hrm.payroll.index'],
                ],
            ],
            [
                'title' => 'Keuangan',
                'items' => [
                    ['key' => 'finance-dashboard',    'label' => 'Dashboard Keuangan',  'icon' => 'trending-up',  'route' => 'admin.finance.dashboard.index'],
                    ['key' => 'finance-transactions', 'label' => 'Buku Kas & Transaksi', 'icon' => 'book-open',   'route' => 'admin.finance.transactions.index'],
                    ['key' => 'finance-expenses',     'label' => 'Biaya Operasional',   'icon' => 'credit-card',  'route' => 'admin.finance.expenses.index'],
                    ['key' => 'finance-reports',      'label' => 'Laba Rugi & Analisis','icon' => 'bar-chart-2',  'route' => 'admin.finance.reports.index'],
                    ['key' => 'finance-cashflow',     'label' => 'Cash Flow',           'icon' => 'activity',     'route' => 'admin.finance.cashflow.index'],
                ],
            ],
            [
                'title' => 'Master Data',
                'items' => [
                    ['key' => 'services',   'label' => 'Layanan',        'icon' => 'wrench',   'route' => 'admin.services.index'],
                    ['key' => 'service-categories', 'label' => 'Kategori Layanan', 'icon' => 'tag', 'route' => 'admin.service-categories.index'],
                    ['key' => 'vehicle-brands', 'label' => 'Merek Motor',    'icon' => 'star',     'route' => 'admin.vehicle-brands.index'],
                    ['key' => 'vehicle-types',  'label' => 'Jenis Motor',    'icon' => 'tag',      'route' => 'admin.vehicle-types.index'],
                    ['key' => 'vehicle-models', 'label' => 'Model Motor',    'icon' => 'truck',    'route' => 'admin.vehicle-models.index'],
                ],
            ],
            [
                'title' => 'Inventory & Gudang',
                'items' => [
                    ['key' => 'spareparts', 'label' => 'Katalog Sparepart',  'icon' => 'package',  'route' => 'admin.spareparts.index'],
                    ['key' => 'inventory-restock', 'label' => 'Barang Masuk', 'icon' => 'download', 'route' => 'admin.inventory.restock.index'],
                    ['key' => 'inventory-opname', 'label' => 'Stock Opname', 'icon' => 'refresh-cw', 'route' => 'admin.inventory.opname.index'],
                    ['key' => 'inventory-history', 'label' => 'Riwayat Stok', 'icon' => 'clock', 'route' => 'admin.inventory.history.index'],
                    ['key' => 'racks',      'label' => 'Rak Gudang',     'icon' => 'archive',  'route' => 'admin.racks.index'],
                ],
            ],
            [
                'title' => 'Manajemen',
                'items' => [
                    ['key' => 'owner-notes', 'label' => 'Catatan Owner', 'icon' => 'book-open', 'route' => 'admin.owner-notes.index'],
                    ['key' => 'margin-management', 'label' => 'Manajemen Margin', 'icon' => 'percent', 'route' => 'admin.inventory.margins.index'],
                    ['key' => 'commissions', 'label' => 'Manajemen Komisi', 'icon' => 'dollar-sign', 'route' => 'admin.management.commissions.index'],
                    ['key' => 'sops',       'label' => 'SOP Bengkel', 'icon' => 'book',      'route' => 'admin.management.sops.index'],
                    ['key' => 'users',      'label' => 'Pengguna',       'icon' => 'users',     'route' => 'admin.users.index'],
                    ['key' => 'permissions', 'label' => 'Hak Akses',     'icon' => 'lock',      'route' => 'admin.permissions.index'],
                    ['key' => 'workshop',   'label' => 'Profil Bengkel', 'icon' => 'building',  'route' => 'admin.workshop.index'],
                    ['key' => 'settings',   'label' => 'Pengaturan',     'icon' => 'user',      'route' => 'admin.settings.index'],
                    ['key' => 'logs',       'label' => 'Log Sistem',     'icon' => 'clock'],
                ],
            ],
        ];

        if ($user && in_array($user->role, ['super_admin', 'owner'])) {
            return $menu;
        }

        $filteredMenu = [];
        foreach ($menu as $group) {
            $filteredItems = [];
            foreach ($group['items'] as $item) {
                $permKey = $item['key'];
                if ($permKey === 'rewards' || $permKey === 'pos') {
                    $filteredItems[] = $item;
                    continue;
                }
                if (in_array($permKey, ['service-categories'])) {
                    $permKey = 'services';
                }
                if (in_array($permKey, ['integrations', 'attendance-device'])) {
                    $permKey = 'crm-broadcasts'; // Default fallback permission for integrations group
                }
                if (in_array($permKey, ['vehicle-brands', 'vehicle-types', 'vehicle-models'])) {
                    $permKey = 'vehicles';
                }
                if (in_array($permKey, ['racks', 'inventory-restock', 'inventory-opname', 'inventory-history'])) {
                    $permKey = 'spareparts';
                }
                if ($user && $user->hasPermission($permKey)) {
                    $filteredItems[] = $item;
                }
            }
            if (!empty($filteredItems)) {
                $group['items'] = $filteredItems;
                $filteredMenu[] = $group;
            }
        }

        return $filteredMenu;
    }

    protected function getStatCards(): array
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

    protected function getPageMeta(): array
    {
        return [
            'dashboard'  => ['title' => 'Dashboard',       'desc' => 'Ringkasan operasional bengkel hari ini, performa booking, dan aktivitas terbaru.'],
            'pos'        => ['title' => 'Kasir POS & Cetak Struk', 'desc' => 'Kasir modern dengan multi-metode pembayaran, kalkulasi real-time, cetak struk termal, dan transaksi Walk-In.'],
            'owner-notes' => ['title' => 'Catatan Internal Owner', 'desc' => 'Pencatatan ide, to-do list, catatan bisnis, dan strategi internal yang aman dan eksklusif untuk Anda.'],
            'bookings'   => ['title' => 'Booking',          'desc' => 'Kelola seluruh booking service, status pengerjaan, jadwal, dan detail pelanggan.'],
            'tracking'   => ['title' => 'Live Tracking',    'desc' => 'Pantau progres pengerjaan kendaraan secara real-time dan update status service.'],
            'messages'   => ['title' => 'Pesan Masuk',      'desc' => 'Lihat pertanyaan pelanggan, follow up leads, dan balas pesan yang belum ditangani.'],
            'logs'       => ['title' => 'Log Sistem',       'desc' => 'Riwayat aktivitas pengguna dalam sistem untuk keamanan dan pemantauan.'],
            'rewards'    => ['title' => 'Klaim Reward',    'desc' => 'Kelola penukaran poin reward pelanggan dengan ganti oli gratis atau service gratis.'],
            'services'   => ['title' => 'Layanan Bengkel', 'desc' => 'Kelola daftar layanan dan jasa yang ditawarkan bengkel.'],
            'service-categories' => ['title' => 'Kategori Layanan', 'desc' => 'Kelola kategori layanan untuk mengelompokkan jasa bengkel.'],
            'vehicle-brands' => ['title' => 'Merek Kendaraan', 'desc' => 'Kelola daftar merek motor yang didukung bengkel.'],
            'vehicle-types'  => ['title' => 'Jenis Kendaraan', 'desc' => 'Kelola tipe atau jenis motor.'],
            'vehicle-models' => ['title' => 'Model Kendaraan', 'desc' => 'Kelola varian spesifik dari tipe motor.'],
            'spareparts' => ['title' => 'Katalog Sparepart', 'desc' => 'Pantau master data katalog sparepart dan atur posisi penyimpanan barang.'],
            'inventory-restock' => ['title' => 'Barang Masuk (Restock)', 'desc' => 'Catat penambahan stok dari supplier untuk memastikan HPP dan ketersediaan barang.'],
            'inventory-opname' => ['title' => 'Stock Opname', 'desc' => 'Sesuaikan stok fisik dengan sistem jika terdapat selisih, barang rusak, atau hilang.'],
            'inventory-history' => ['title' => 'Riwayat Stok (Kartu Stok)', 'desc' => 'Pantau riwayat pergerakan barang (masuk, keluar, penyesuaian) layaknya rekening koran.'],
            'racks'      => ['title' => 'Rak Gudang',       'desc' => 'Kelola tata letak rak penyimpanan sparepart — baris, kolom, tingkat, dan zona gudang.'],
            'users'      => ['title' => 'Pengguna',         'desc' => 'Manajemen akun admin, kasir, mekanik, dan pengaturan peran pengguna.'],
            'permissions'=> ['title' => 'Hak Akses',        'desc' => 'Atur hak akses menu dan fitur untuk setiap peran manajemen.'],
            'workshop'   => ['title' => 'Profil Bengkel',   'desc' => 'Atur profil bengkel, jam operasional, kontak, notifikasi, dan preferensi sistem.'],
            'settings'   => ['title' => 'Pengaturan',       'desc' => 'Kelola informasi pribadi, ubah foto profil, dan atur kata sandi akun Anda.'],
            'finance-dashboard'    => ['title' => 'Dashboard Keuangan Owner', 'desc' => 'Ringkasan keuangan bisnis bengkel: omzet, profit, cash flow, dan KPI utama dalam satu layar.'],
            'finance-transactions' => ['title' => 'Buku Kas & Transaksi', 'desc' => 'Buku kas digital: catat & monitor seluruh uang masuk dan keluar lengkap dengan saldo berjalan.'],
            'finance-expenses'     => ['title' => 'Biaya Operasional',   'desc' => 'Kelola biaya operasional tetap (fixed cost) dan variabel (variable cost) bengkel Anda.'],
            'finance-reports'      => ['title' => 'Laba Rugi & Analisis', 'desc' => 'Laporan P&L standar akuntansi UMKM: pendapatan, HPP, beban operasional, laba kotor & bersih.'],
            'finance-cashflow'     => ['title' => 'Cash Flow', 'desc' => 'Monitor arus kas masuk dan keluar, prediksi saldo 30 hari ke depan, dan grafik tren harian.'],
            'profile'    => ['title' => 'Profil Saya',      'desc' => 'Kelola informasi pribadi, foto profil, dan detail akun administrator Anda.'],
            'security'   => ['title' => 'Keamanan Akun',    'desc' => 'Perbarui kata sandi, aktifkan otentikasi dua faktor, dan pantau sesi aktif.'],
            'help'       => ['title' => 'Pusat Bantuan',    'desc' => 'Temukan jawaban, panduan penggunaan, dan hubungi dukungan teknis kami.'],
            'booking-detail' => ['title' => 'Detail Booking', 'desc' => 'Kelola detail booking, update status pengerjaan, dan komunikasi dengan pelanggan.'],
            'crm-customers'  => ['title' => 'Pelanggan & Motor', 'desc' => 'Pantau daftar pelanggan terdaftar, riwayat booking, total transaksi belanja, dan riwayat kendaraan mereka.'],
            'crm-broadcasts' => ['title' => 'Promo & Broadcast', 'desc' => 'Buat, jadwalkan, dan kirim pesan promosi massal kepada pelanggan untuk meningkatkan repeat order.'],
            'crm-feedback'   => ['title' => 'Keluhan & Ulasan', 'desc' => 'Pantau ulasan kepuasan, rating layanan, serta tanggapi komplain langsung dari pelanggan.'],
            'integrations'   => ['title' => 'Integrasi Email & WA', 'desc' => 'Kelola konfigurasi gateway pengiriman email otomatis (SMTP) dan notifikasi WhatsApp.'],
            'attendance-device' => ['title' => 'Mesin Absen Otomatis', 'desc' => 'Integrasi dan sinkronisasi data kehadiran otomatis dari mesin absensi bengkel.'],
            'hrm-mechanics'  => ['title' => 'Daftar Montir',   'desc' => 'Kelola daftar teknisi/montir bengkel, spesialisasi, dan penugasan kendaraan.'],
            'hrm-payroll'    => ['title' => 'Gaji & Komisi Mekanik', 'desc' => 'Hitung komisi servis mekanik secara otomatis berdasarkan performa penyelesaian booking dan kelola penggajian bulanan.'],
        ];
    }

    protected function getFinancialData(): array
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

    public function markBookingRead($id)
    {
        $readBookings = session('admin_read_bookings', []);
        if (!in_array($id, $readBookings)) {
            $readBookings[] = (int) $id;
            session(['admin_read_bookings' => $readBookings]);
        }
        return response()->json(['success' => true]);
    }

    public function markMessageRead($id)
    {
        $msg = \App\Models\ContactMessage::findOrFail($id);
        $msg->update(['status' => 'read']);
        return response()->json(['success' => true]);
    }

    public function markBookingChatRead($id)
    {
        $msg = \App\Models\BookingMessage::findOrFail($id);
        $msg->update(['read_at' => now()]);
        return response()->json(['success' => true]);
    }

    public function markUserRead($id)
    {
        $readUsers = session('admin_read_users', []);
        if (!in_array($id, $readUsers)) {
            $readUsers[] = (int) $id;
            session(['admin_read_users' => $readUsers]);
        }
        return response()->json(['success' => true]);
    }

    public function markAllRead()
    {
        $pendingBookings = \App\Models\Booking::where('status', 'pending')->pluck('id')->toArray();
        session(['admin_read_bookings' => $pendingBookings]);

        \App\Models\ContactMessage::where('status', 'unread')->update(['status' => 'read']);

        \App\Models\BookingMessage::where('sender_type', 'user')->whereNull('read_at')->update(['read_at' => now()]);

        $newUsers = \App\Models\User::where('role', 'user')->where('created_at', '>=', now()->subDays(3))->pluck('id')->toArray();
        session(['admin_read_users' => $newUsers]);

        return response()->json(['success' => true]);
    }
}
