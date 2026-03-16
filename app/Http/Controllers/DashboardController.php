<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laporan;

class DashboardController extends Controller
{
    public function index()
    {
        $laporan = Laporan::latest()->get();
        return view('dashboard.index', compact('laporan'));
    }
}
