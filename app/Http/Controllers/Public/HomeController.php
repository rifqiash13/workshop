<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Service;

class HomeController extends Controller
{
    public function index()
    {
        $services = Service::active()->orderBy('sort_order')->take(6)->get();
        $settings = \App\Models\Setting::pluck('value', 'key')->toArray();
        return view('landingpage.page.home', compact('services', 'settings'));
    }

    public function services()
    {
        $services = Service::active()->orderBy('sort_order')->get();
        return view('landingpage.page.layanan', compact('services'));
    }
}
