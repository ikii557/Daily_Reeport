<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DashboardController;

Route::resource('Dashboard', DashboardController::class);

Route::resource('laporan', LaporanController::class);
