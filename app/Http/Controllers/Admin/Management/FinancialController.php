<?php

namespace App\Http\Controllers\Admin\Management;

use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Http\Request;

class FinancialController extends DashboardController
{
    public function index(Request $request, $page = 'dashboard')
    {
        return view('components.dashboard.layouts.admin', [
            'current'       => 'financials',
            'currentView'   => 'dashboard.admin.management.keuangan.index',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => $this->getPageMeta(),
            'statCards'     => $this->getStatCards(),
            'financialData' => $this->getFinancialData(),
        ]);
    }
}
