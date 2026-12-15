<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Lapangan;
use App\Models\Olahraga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $pengguna = Auth::user();

        $ringkasan = $pengguna->pemesanan()
            ->selectRaw('status, count(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $terdekat = $pengguna->pemesanan()
            ->with('lapangan:id,nama')
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereDate('tanggal_booking', '>=', now()->toDateString())
            ->orderBy('tanggal_booking')
            ->orderBy('jam_mulai')
            ->first();

        $olahraga = Olahraga::query()
            ->withCount('lapangan')
            ->orderBy('nama')
            ->get();

        $olahragaId = $request->integer('olahraga') ?: null;
        $cari = trim((string) $request->query('cari', ''));
        $lokasi = trim((string) $request->query('lokasi', ''));
        $urut = $request->query('urut', 'termurah');

        $lapangan = Lapangan::query()
            ->with([
                'olahraga:id,nama,ikon',
                'tempatOlahraga:id,nama,alamat',
                'tempatOlahraga.fotoTempat:id,tempat_olahraga_id,url_foto',
            ])
            ->when($olahragaId, fn ($q, $id) => $q->where('olahraga_id', $id))
            ->when($cari !== '', function ($q) use ($cari) {
                $q->where(function ($sub) use ($cari) {
                    $sub->where('nama', 'like', "%{$cari}%")
                        ->orWhereHas('tempatOlahraga', fn ($t) => $t->where('nama', 'like', "%{$cari}%"));
                });
            })
            ->when($lokasi !== '', function ($q) use ($lokasi) {
                $q->whereHas('tempatOlahraga', fn ($t) => $t->where('alamat', 'like', "%{$lokasi}%"));
            })
            ->when(
                $urut === 'termahal',
                fn ($q) => $q->orderByDesc('harga_per_jam'),
                fn ($q) => $q->orderBy('harga_per_jam')
            )
            ->get();

        return view('modules.home.dashboard', compact('pengguna', 'ringkasan', 'terdekat', 'olahraga', 'lapangan'));
    }
}