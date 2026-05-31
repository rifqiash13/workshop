<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sparepart;
use App\Models\Service;
use App\Models\User;
use App\Models\Booking;

class GlobalSearchController extends Controller
{
    public function search(Request $request)
    {
        $query = strtolower(trim($request->input('q', '')));
        if (empty($query)) {
            return response()->json([]);
        }

        $results = [];

        // 1. Search Menus/Pages (Static Mapping)
        $menus = [
            ['title' => 'Dashboard', 'url' => route('dashboard')],
            ['title' => 'Booking Masuk', 'url' => route('admin.bookings')],
            ['title' => 'Kasir POS', 'url' => route('admin.pos.index')],
            ['title' => 'Manajemen Pengguna', 'url' => route('admin.users.index')],
            ['title' => 'Katalog Sparepart', 'url' => route('admin.spareparts.index')],
            ['title' => 'Barang Masuk', 'url' => route('admin.inventory.restock.index')],
            ['title' => 'Stock Opname', 'url' => route('admin.inventory.opname.index')],
            ['title' => 'Daftar Layanan', 'url' => route('admin.services.index')],
            ['title' => 'Kategori Layanan', 'url' => route('admin.service-categories.index')],
            ['title' => 'Pengaturan Bengkel', 'url' => route('admin.workshop.index')],
            ['title' => 'Dashboard Keuangan', 'url' => route('admin.finance.dashboard.index')],
            ['title' => 'Buku Kas & Transaksi', 'url' => route('admin.finance.transactions.index')],
            ['title' => 'Biaya Operasional', 'url' => route('admin.finance.expenses.index')],
            ['title' => 'Laba Rugi & Analisis', 'url' => route('admin.finance.reports.index')],
            ['title' => 'Cash Flow', 'url' => route('admin.finance.cashflow.index')],
            ['title' => 'Daftar Montir', 'url' => route('admin.hrm.mechanics.index')],
            ['title' => 'Gaji & Komisi', 'url' => route('admin.management.commissions.index')],
        ];

        $matchedMenus = array_filter($menus, function($menu) use ($query) {
            return str_contains(strtolower($menu['title']), $query);
        });

        if (!empty($matchedMenus)) {
            $menuItems = [];
            foreach (array_slice($matchedMenus, 0, 5) as $menu) {
                $menuItems[] = [
                    'title' => $menu['title'],
                    'url' => $menu['url'],
                    'subtitle' => 'Halaman / Menu'
                ];
            }
            if (!empty($menuItems)) {
                $results[] = [
                    'group' => 'Menu & Halaman',
                    'items' => $menuItems
                ];
            }
        }

        // 2. Search Spareparts
        $spareparts = Sparepart::where('name', 'like', "%{$query}%")
            ->orWhere('part_number', 'like', "%{$query}%")
            ->take(5)
            ->get();
            
        if ($spareparts->count() > 0) {
            $items = $spareparts->map(function($sp) {
                return [
                    'title' => $sp->name,
                    'url' => route('admin.spareparts.index', ['search' => $sp->part_number]),
                    'subtitle' => 'Kode: ' . $sp->part_number . ' | Stok: ' . $sp->stock
                ];
            });
            $results[] = [
                'group' => 'Sparepart',
                'items' => $items
            ];
        }

        // 3. Search Services
        $services = Service::where('name', 'like', "%{$query}%")
            ->take(5)
            ->get();
            
        if ($services->count() > 0) {
            $items = $services->map(function($svc) {
                // Determine category name
                $catName = $svc->category;
                $catModel = \App\Models\ServiceCategory::where('slug', $svc->category)->first();
                if ($catModel) {
                    $catName = $catModel->name;
                }

                return [
                    'title' => $svc->name,
                    'url' => route('admin.services.index', ['search' => $svc->name]),
                    'subtitle' => 'Kategori: ' . $catName
                ];
            });
            $results[] = [
                'group' => 'Layanan & Jasa',
                'items' => $items
            ];
        }

        // 4. Search Customers (Users)
        $customers = User::where('role', 'user')
            ->where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('email', 'like', "%{$query}%")
                  ->orWhere('phone', 'like', "%{$query}%");
            })
            ->take(5)
            ->get();
            
        if ($customers->count() > 0) {
            $items = $customers->map(function($c) {
                return [
                    'title' => $c->name,
                    'url' => route('admin.users.index', ['search' => $c->email]),
                    'subtitle' => 'Email: ' . $c->email . ($c->phone ? ' | ' . $c->phone : '')
                ];
            });
            $results[] = [
                'group' => 'Pelanggan',
                'items' => $items
            ];
        }

        // 5. Search Bookings
        $bookings = Booking::where('booking_code', 'like', "%{$query}%")
            ->orWhere('license_plate', 'like', "%{$query}%")
            ->take(5)
            ->get();
            
        if ($bookings->count() > 0) {
            $items = $bookings->map(function($b) {
                return [
                    'title' => $b->booking_code,
                    'url' => route('admin.bookings.show', $b->id),
                    'subtitle' => 'Plat: ' . $b->license_plate . ' | Status: ' . $b->status
                ];
            });
            $results[] = [
                'group' => 'Transaksi Booking',
                'items' => $items
            ];
        }

        return response()->json($results);
    }
}
