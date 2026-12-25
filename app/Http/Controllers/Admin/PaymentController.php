<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(): View
    {
        // Ambil semua pembayaran beserta data booking dan customer
        $pembayaran = Pembayaran::with([
            'pemesanan.pengguna',
            'pemesanan.lapangan.tempatOlahraga',
        ])
            ->latest()
            ->get();

        return view('admin.pembayaran.index', compact('pembayaran'));
    }
}