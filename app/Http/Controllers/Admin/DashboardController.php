<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Paket;
use App\Models\Layanan;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }

    public function api()
    {
        return response()->json([
            'paket' => Paket::count(),
            'booking' => 0,
            'layanan' => Layanan::count()
        ]);
    }
}