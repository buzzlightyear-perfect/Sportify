<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    public function show(int $id): View
    {
        $pemesanan = Pemesanan::with('lapangan.tempatOlahraga', 'pembayaran')
            ->where('pengguna_id', Auth::id())
            ->findOrFail($id);

        return view('modules.home.payment', compact('pemesanan'));
    }

    public function upload(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'bukti_pembayaran' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $pemesanan = Pemesanan::with('pembayaran')
            ->where('pengguna_id', Auth::id())
            ->findOrFail($id);

        $pembayaran = $pemesanan->pembayaran;

        if (!$pembayaran) {
            abort(404, 'Data pembayaran tidak ditemukan.');
        }

        if (
            $pemesanan->status !== 'pending' ||
            $pembayaran->status !== 'unpaid'
        ) {
            return back()->withErrors([
                'bukti_pembayaran' => 'Booking ini tidak dapat menerima bukti pembayaran.',
            ]);
        }

        // Simpan file baru
        $pathBaru = $request->file('bukti_pembayaran')
            ->store('bukti-pembayaran', 'public');

        if (!$pathBaru) {
            return back()->withErrors([
                'bukti_pembayaran' => 'Gagal menyimpan bukti pembayaran.',
            ]);
        }

        $pathLama = $pembayaran->bukti_pembayaran;

        try {
            $pembayaran->update([
                'bukti_pembayaran' => $pathBaru,
            ]);
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($pathBaru);
            throw $e;
        }

        // Hapus bukti lama setelah update berhasil
        if ($pathLama) {
            Storage::disk('public')->delete($pathLama);
        }

        return redirect()
            ->route('payment.show', $pemesanan->id)
            ->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi admin.');
    }
}