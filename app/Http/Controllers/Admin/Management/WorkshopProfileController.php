<?php

namespace App\Http\Controllers\Admin\Management;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\Setting;
use Illuminate\Http\Request;

class WorkshopProfileController extends DashboardController
{
    public function index(Request $request, $page = 'dashboard')
    {
        $settings = [
            // Workshop Profile
            'workshop_logo'        => Setting::get('workshop_logo', ''),
            'workshop_name'        => Setting::get('workshop_name', 'Ari Motor'),
            'workshop_tagline'     => Setting::get('workshop_tagline', 'Bengkel Motor Terpercaya'),
            'workshop_description' => Setting::get('workshop_description', ''),
            'workshop_phone'       => Setting::get('workshop_phone', ''),
            'workshop_email'       => Setting::get('workshop_email', ''),
            'workshop_address'     => Setting::get('workshop_address', ''),
            'workshop_city'        => Setting::get('workshop_city', ''),

            // Operating Hours
            'open_days'            => Setting::get('open_days', 'Senin - Sabtu'),
            'open_time'            => Setting::get('open_time', '08:00'),
            'close_time'           => Setting::get('close_time', '17:00'),
            'is_open_sunday'       => Setting::get('is_open_sunday', false),
            'workshop_operational_hours' => Setting::get('workshop_operational_hours', json_encode([
                'Senin'  => ['is_closed' => false, 'open' => '08:00', 'close' => '17:00'],
                'Selasa' => ['is_closed' => false, 'open' => '08:00', 'close' => '17:00'],
                'Rabu'   => ['is_closed' => false, 'open' => '08:00', 'close' => '17:00'],
                'Kamis'  => ['is_closed' => false, 'open' => '08:00', 'close' => '17:00'],
                'Jumat'  => ['is_closed' => true,  'open' => '08:00', 'close' => '17:00'],
                'Sabtu'  => ['is_closed' => false, 'open' => '08:00', 'close' => '17:00'],
                'Minggu' => ['is_closed' => false, 'open' => '08:00', 'close' => '17:00'],
            ])),

            // Maps
            'workshop_latitude'    => Setting::get('workshop_latitude', '-6.1687'),
            'workshop_longitude'   => Setting::get('workshop_longitude', '106.7450'),

            // Pickup / Delivery
            'pickup_cost_per_km'   => Setting::get('pickup_cost_per_km', 5000),
            'pickup_min_km'        => Setting::get('pickup_min_km', 1),
            'pickup_max_km'        => Setting::get('pickup_max_km', 30),

            // Social Media
            'social_instagram'     => Setting::get('social_instagram', ''),
            'social_facebook'      => Setting::get('social_facebook', ''),
            'social_whatsapp'      => Setting::get('social_whatsapp', ''),
            'social_tiktok'        => Setting::get('social_tiktok', ''),

            // Notifications
            'notif_booking_email'  => Setting::get('notif_booking_email', true),
            'notif_booking_wa'     => Setting::get('notif_booking_wa', false),
            'notif_email_address'  => Setting::get('notif_email_address', ''),

            // System
            'tax_percentage'       => Setting::get('tax_percentage', 0),
            'currency_symbol'      => Setting::get('currency_symbol', 'Rp'),
            'booking_slot_limit'   => Setting::get('booking_slot_limit', 10),
            'feature_services'     => Setting::get('feature_services', true),
            'feature_pickup_dropoff' => Setting::get('feature_pickup_dropoff', true),
        ];

        return view('components.dashboard.layouts.admin', [
            'current'     => 'workshop',
            'currentView' => 'dashboard.admin.management.profilbengkel.index',
            'menuConfig'  => $this->getAdminMenuConfig(),
            'pageMeta'    => $this->getPageMeta(),
            'statCards'   => [],
            'settings'    => $settings,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'workshop_logo'        => 'nullable|image|max:2048',
            'workshop_name'        => 'required|string|max:255',
            'workshop_tagline'     => 'nullable|string|max:255',
            'workshop_description' => 'nullable|string',
            'workshop_phone'       => 'nullable|string|max:20',
            'workshop_email'       => 'nullable|email',
            'workshop_address'     => 'nullable|string',
            'workshop_city'        => 'nullable|string|max:100',
            'open_days'            => 'nullable|string',
            'open_time'            => 'nullable|string',
            'close_time'           => 'nullable|string',
            'is_open_sunday'       => 'boolean',
            'workshop_latitude'    => 'nullable|string',
            'workshop_longitude'   => 'nullable|string',
            'pickup_cost_per_km'   => 'nullable|numeric|min:0',
            'pickup_min_km'        => 'nullable|integer|min:1',
            'pickup_max_km'        => 'nullable|integer|min:1',
            'social_instagram'     => 'nullable|string|max:255',
            'social_facebook'      => 'nullable|string|max:255',
            'social_whatsapp'      => 'nullable|string|max:20',
            'social_tiktok'        => 'nullable|string|max:255',
            'notif_booking_email'  => 'boolean',
            'notif_booking_wa'     => 'boolean',
            'notif_email_address'  => 'nullable|email',
            'tax_percentage'       => 'nullable|integer|min:0|max:100',
            'currency_symbol'      => 'nullable|string|max:10',
            'booking_slot_limit'   => 'nullable|integer|min:1',
            'operational_hours'    => 'nullable|array',
            'feature_services'     => 'boolean',
            'feature_pickup_dropoff' => 'boolean',
        ]);

        if ($request->hasFile('workshop_logo')) {
            $oldLogo = Setting::get('workshop_logo');
            if ($oldLogo) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($oldLogo);
            }
            $path = $request->file('workshop_logo')->store('workshop', 'public');
            Setting::set('workshop_logo', $path);
        }

        if ($request->has('operational_hours')) {
            $hours = $request->input('operational_hours');
            $formatted = [];
            $daysOfWeek = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
            foreach ($daysOfWeek as $day) {
                $isClosed = isset($hours[$day]['is_closed']) && $hours[$day]['is_closed'] == '1';
                $formatted[$day] = [
                    'is_closed' => $isClosed,
                    'open'      => $hours[$day]['open'] ?? '08:00',
                    'close'     => $hours[$day]['close'] ?? '17:00',
                ];
            }
            Setting::set('workshop_operational_hours', json_encode($formatted));
        }

        // Exclude logo and operational hours from simple loop mapping since they are already stored
        unset($validated['workshop_logo']);
        unset($validated['operational_hours']);

        foreach ($validated as $key => $value) {
            Setting::set($key, $value ?? '');
        }

        // Booleans need explicit handling
        Setting::set('is_open_sunday',          $request->boolean('is_open_sunday'));
        Setting::set('notif_booking_email',     $request->boolean('notif_booking_email'));
        Setting::set('notif_booking_wa',        $request->boolean('notif_booking_wa'));
        Setting::set('feature_services',        $request->boolean('feature_services'));
        Setting::set('feature_pickup_dropoff',  $request->boolean('feature_pickup_dropoff'));

        return back()->with('success', 'Profil bengkel berhasil disimpan!');
    }

    public function deleteLogo()
    {
        $oldLogo = Setting::get('workshop_logo');
        if ($oldLogo) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($oldLogo);
            Setting::set('workshop_logo', '');
        }

        return back()->with('success', 'Logo bengkel berhasil dihapus!');
    }
}
