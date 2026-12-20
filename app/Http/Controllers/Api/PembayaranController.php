<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PembayaranController extends Controller
{
    public function bayar(Request $request, Pemesanan $pemesanan): JsonResponse
    {
        abort_unless($pemesanan->pengguna_id === $request->user()->id, 403, 'Pemesanan ini bukan milik Anda.');

        $data = $request->validate([
            'metode_pembayaran' => ['required', Rule::in(['transfer_bank', 'qris', 'ewallet', 'cash'])],
        ], [
            'metode_pembayaran.in' => 'Metode pembayaran tidak dikenal.',
        ]);

        if ($pemesanan->status === 'cancelled') {
            throw ValidationException::withMessages([
                'pemesanan' => ['Pemesanan sudah dibatalkan.'],
            ]);
        }

        if ($pemesanan->pembayaran()->where('status', 'paid')->exists()) {
            throw ValidationException::withMessages([
                'pemesanan' => ['Pemesanan ini sudah dibayar.'],
            ]);
        }

        DB::transaction(function () use ($pemesanan, $data): void {
            $pemesanan->pembayaran()->updateOrCreate([], [
                'metode_pembayaran' => $data['metode_pembayaran'],
                'jumlah' => $pemesanan->total_harga,
                'status' => 'paid',
                'dibayar_pada' => now(),
            ]);

            $pemesanan->update(['status' => 'confirmed']);
        });

        $pemesanan->load('pembayaran', 'lapangan.tempatOlahraga');

        return response()->json([
            'data' => [
                'pemesanan_id' => $pemesanan->id,
                'status_pemesanan' => $pemesanan->status,
                'pembayaran' => [
                    'id' => $pemesanan->pembayaran->id,
                    'metode_pembayaran' => $pemesanan->pembayaran->metode_pembayaran,
                    'jumlah' => (float) $pemesanan->pembayaran->jumlah,
                    'status' => $pemesanan->pembayaran->status,
                    'dibayar_pada' => $pemesanan->pembayaran->dibayar_pada?->toIso8601String(),
                ],
            ],
            'message' => 'Pembayaran berhasil.',
        ]);
    }
}
