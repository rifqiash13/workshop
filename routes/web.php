<?php

use Illuminate\Support\Facades\Route;





/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Routes are split across dedicated files by area of concern:
|   routes/public.php  → Public / guest routes
|   routes/user.php    → Authenticated user routes
|   routes/admin.php   → Admin-only routes
|   routes/settings.php→ Fortify / settings auth routes
|--------------------------------------------------------------------------
*/

require __DIR__ . '/public.php';
require __DIR__ . '/user.php';
require __DIR__ . '/admin.php';
require __DIR__ . '/settings.php';
