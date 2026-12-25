<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Lapangan;
use App\Models\Pemesanan;
use App\Models\Pembayaran;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        // 1. Validasi data dari form
        $data = $request->validate([
            'lapangan_id' => ['required', 'exists:lapangan,id'],
            'tanggal_booking' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
        ]);

        // 2. Hitung durasi booking
        $tanggal = Carbon::createFromFormat(
            'Y-m-d',
            $data['tanggal_booking']
        );

        $mulai = Carbon::createFromFormat(
            'Y-m-d H:i',
            $data['tanggal_booking'] . ' ' . $data['jam_mulai']
        );

        $selesai = Carbon::createFromFormat(
            'Y-m-d H:i',
            $data['tanggal_booking'] . ' ' . $data['jam_selesai']
        );

        $durasiMenit = $mulai->diffInMinutes($selesai);

        if ($durasiMenit < 60 || $durasiMenit % 60 !== 0) {
            throw ValidationException::withMessages([
                'jam_selesai' => 'Durasi booking minimal 1 jam dan harus kelipatan 1 jam.',
            ]);
        }

        $durasiJam = (int) ($durasiMenit / 60);

        // 3. Proses pengecekan dan penyimpanan booking
        $pemesanan = DB::transaction(function () use ($data, $tanggal, $durasiJam) {

            // Kunci data lapangan selama proses booking
            $lapangan = Lapangan::query()
                ->with('tempatOlahraga.jamOperasional')
                ->whereKey($data['lapangan_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // 4. Cek jam operasional berdasarkan hari
            $jamOperasional = $lapangan->tempatOlahraga
                ->jamOperasional()
                ->where('hari', $tanggal->dayOfWeek)
                ->first();

            if (!$jamOperasional) {
                throw ValidationException::withMessages([
                    'tanggal_booking' => 'Tempat olahraga tutup pada hari tersebut.',
                ]);
            }

            $jamBuka = substr($jamOperasional->jam_buka, 0, 5);
            $jamTutup = substr($jamOperasional->jam_tutup, 0, 5);

            if (
                $data['jam_mulai'] < $jamBuka ||
                $data['jam_selesai'] > $jamTutup
            ) {
                throw ValidationException::withMessages([
                    'jam_mulai' => 'Jadwal booking berada di luar jam operasional.',
                ]);
            }

            // 5. Cek bentrok dengan booking lain
            $jadwalBentrok = Pemesanan::query()
                ->where('lapangan_id', $lapangan->id)
                ->whereDate('tanggal_booking', $data['tanggal_booking'])
                ->whereIn('status', ['pending', 'confirmed'])
                ->where('jam_mulai', '<', $data['jam_selesai'])
                ->where('jam_selesai', '>', $data['jam_mulai'])
                ->exists();

            if ($jadwalBentrok) {
                throw ValidationException::withMessages([
                    'jam_mulai' => 'Jadwal tersebut sudah dipesan. Silakan pilih jam lain.',
                ]);
            }

            // 6. Hitung total harga dari database
            $totalHarga = (float) $lapangan->harga_per_jam * $durasiJam;

            // 7. Simpan booking
            $pemesanan = Pemesanan::create([
                'pengguna_id' => Auth::id(),
                'lapangan_id' => $lapangan->id,
                'tanggal_booking' => $data['tanggal_booking'],
                'jam_mulai' => $data['jam_mulai'],
                'jam_selesai' => $data['jam_selesai'],
                'total_harga' => $totalHarga,
                'status' => 'pending',
            ]);

            // 8. Buat data pembayaran terkait booking
            Pembayaran::create([
                'pemesanan_id' => $pemesanan->id,
                'metode_pembayaran' => 'Transfer_manual',
                'jumlah' => $totalHarga,
                'status' => 'unpaid',
            ]);

            // 9. kembalikan data pemesanan
            return $pemesanan;
        });


        // 10. arahkan customer ke halaman pembayaran
        return redirect()->route('payment.show', $pemesanan->id);
    }
}
