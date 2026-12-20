<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lapangan;
use App\Models\Pengguna;
use App\Models\Pemesanan;
use App\Models\Pembayaran;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPengguna = Pengguna::count();

        $totalLapangan = Lapangan::count();

        $totalPemesanan = Pemesanan::count();

        $totalPendapatan = Pembayaran::where('status', 'berhasil')->sum('jumlah');

        return view('admin.dashboard', compact(
            'totalPengguna',
            'totalLapangan',
            'totalPemesanan',
            'totalPendapatan'
        ));
    }
}
