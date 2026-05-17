<?php

namespace App\Http\Controllers\Admin\Management;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends DashboardController
{
    public function index(Request $request, $page = 'dashboard')
    {
        return view('dashboard.admin.layout', [
            'current'       => 'users',
            'currentView'   => 'dashboard.admin.management.pengguna.index',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => $this->getPageMeta(),
            'statCards'     => [],
            'users'         => User::all(),
        ]);
    }
}
