<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PenggunaResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $pengguna = $request->user();
        $pemesanan = $pengguna->pemesanan();

        $perStatus = (clone $pemesanan)
            ->selectRaw('status, count(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $terdekat = (clone $pemesanan)
            ->with('lapangan:id,nama,tempat_olahraga_id')
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereDate('tanggal_booking', '>=', now()->toDateString())
            ->orderBy('tanggal_booking')
            ->orderBy('jam_mulai')
            ->first();

        return response()->json([
            'data' => [
                'pengguna' => PenggunaResource::make($pengguna),
                'ringkasan_pemesanan' => [
                    'total' => (int) $perStatus->sum(),
                    'pending' => (int) ($perStatus['pending'] ?? 0),
                    'confirmed' => (int) ($perStatus['confirmed'] ?? 0),
                    'cancelled' => (int) ($perStatus['cancelled'] ?? 0),
                ],
                'pemesanan_terdekat' => $terdekat ? [
                    'id' => $terdekat->id,
                    'lapangan' => $terdekat->lapangan?->nama,
                    'tanggal_booking' => $terdekat->tanggal_booking?->toDateString(),
                    'jam_mulai' => substr($terdekat->jam_mulai, 0, 5),
                    'jam_selesai' => substr($terdekat->jam_selesai, 0, 5),
                    'status' => $terdekat->status,
                ] : null,
            ],
        ]);
    }
}
