<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Setting;

class HomeController extends Controller
{
    public function index()
    {
        $services = Service::homepage()->orderBy('sort_order')->get();
        $settings = Setting::pluck('value', 'key');

        return view('home', compact('services', 'settings'));
    }

    public function services()
    {
        $services = Service::active()->orderBy('sort_order')->get();
        $settings = Setting::pluck('value', 'key');

        return view('services', compact('services', 'settings'));
    }
}
