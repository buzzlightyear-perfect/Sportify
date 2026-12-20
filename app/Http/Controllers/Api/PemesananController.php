<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lapangan;
use App\Models\Pemesanan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PemesananController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $pemesanan = $request->user()->pemesanan()
            ->with([
                'lapangan:id,nama,tempat_olahraga_id',
                'lapangan.tempatOlahraga:id,nama,alamat',
                'pembayaran',
            ])
            ->when(
                $request->filled('status'),
                fn ($query) => $query->where('status', $request->string('status')->toString())
            )
            ->latest()
            ->get();

        return response()->json([
            'data' => $pemesanan->map(fn (Pemesanan $item) => $this->toApi($item)),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'lapangan_id' => ['required', 'integer', 'exists:lapangan,id'],
            'tanggal_booking' => ['required', 'date', 'after_or_equal:today'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
        ], [
            'lapangan_id.exists' => 'Lapangan tidak ditemukan.',
            'tanggal_booking.after_or_equal' => 'Tanggal booking tidak boleh di masa lalu.',
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai.',
        ]);

        $lapangan = Lapangan::with('tempatOlahraga.jamOperasional')->findOrFail($data['lapangan_id']);
        $tanggal = Carbon::parse($data['tanggal_booking']);
        $jamMulai = Carbon::createFromFormat('H:i', $data['jam_mulai']);
        $jamSelesai = Carbon::createFromFormat('H:i', $data['jam_selesai']);

        $this->pastikanDalamJamOperasional($lapangan, $tanggal, $data['jam_mulai'], $data['jam_selesai']);

        $durasiMenit = (int) $jamMulai->diffInMinutes($jamSelesai);
        $totalHarga = round((float) $lapangan->harga_per_jam * ($durasiMenit / 60), 2);

        $pemesanan = DB::transaction(function () use ($request, $lapangan, $tanggal, $data, $totalHarga): Pemesanan {
            Lapangan::whereKey($lapangan->id)->lockForUpdate()->first();

            $bentrok = Pemesanan::where('lapangan_id', $lapangan->id)
                ->whereDate('tanggal_booking', $tanggal->toDateString())
                ->whereIn('status', ['pending', 'confirmed'])
                ->where('jam_mulai', '<', $data['jam_selesai'])
                ->where('jam_selesai', '>', $data['jam_mulai'])
                ->lockForUpdate()
                ->exists();

            if ($bentrok) {
                throw ValidationException::withMessages([
                    'jam_mulai' => ['Jadwal tersebut sudah dipesan. Pilih jam lain.'],
                ]);
            }

            return Pemesanan::create([
                'pengguna_id' => $request->user()->id,
                'lapangan_id' => $lapangan->id,
                'tanggal_booking' => $tanggal->toDateString(),
                'jam_mulai' => $data['jam_mulai'],
                'jam_selesai' => $data['jam_selesai'],
                'total_harga' => $totalHarga,
                'status' => 'pending',
            ]);
        });

        return response()->json([
            'data' => $this->toApi($pemesanan->load('lapangan.tempatOlahraga', 'pembayaran')),
            'message' => 'Pemesanan berhasil dibuat.',
        ], 201);
    }

    public function batal(Request $request, Pemesanan $pemesanan): JsonResponse
    {
        abort_unless($pemesanan->pengguna_id === $request->user()->id, 403, 'Pemesanan ini bukan milik Anda.');

        if ($pemesanan->status !== 'pending') {
            throw ValidationException::withMessages([
                'status' => ['Hanya pemesanan berstatus pending yang bisa dibatalkan.'],
            ]);
        }

        $pemesanan->update(['status' => 'cancelled']);
        $pemesanan->pembayaran()->where('status', 'unpaid')->update(['status' => 'failed']);

        return response()->json([
            'data' => $this->toApi($pemesanan->load('lapangan.tempatOlahraga', 'pembayaran')),
            'message' => 'Pemesanan dibatalkan.',
        ]);
    }

    private function pastikanDalamJamOperasional(Lapangan $lapangan, Carbon $tanggal, string $jamMulai, string $jamSelesai): void
    {
        $jamOperasional = $lapangan->tempatOlahraga?->jamOperasional
            ->firstWhere('hari', (int) $tanggal->dayOfWeek);

        if (! $jamOperasional) {
            throw ValidationException::withMessages([
                'tanggal_booking' => ['Tempat tutup pada hari tersebut.'],
            ]);
        }

        $jamBuka = substr((string) $jamOperasional->jam_buka, 0, 5);
        $jamTutup = substr((string) $jamOperasional->jam_tutup, 0, 5);

        if ($jamMulai < $jamBuka || $jamSelesai > $jamTutup) {
            throw ValidationException::withMessages([
                'jam_mulai' => ["Jam operasional tempat adalah {$jamBuka} - {$jamTutup}."],
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function toApi(Pemesanan $pemesanan): array
    {
        return [
            'id' => $pemesanan->id,
            'lapangan' => [
                'id' => $pemesanan->lapangan?->id,
                'nama' => $pemesanan->lapangan?->nama,
                'tempat' => $pemesanan->lapangan?->tempatOlahraga?->nama,
                'alamat' => $pemesanan->lapangan?->tempatOlahraga?->alamat,
            ],
            'tanggal_booking' => $pemesanan->tanggal_booking?->toDateString(),
            'jam_mulai' => substr((string) $pemesanan->jam_mulai, 0, 5),
            'jam_selesai' => substr((string) $pemesanan->jam_selesai, 0, 5),
            'total_harga' => (float) $pemesanan->total_harga,
            'status' => $pemesanan->status,
            'pembayaran' => $pemesanan->pembayaran ? [
                'id' => $pemesanan->pembayaran->id,
                'metode_pembayaran' => $pemesanan->pembayaran->metode_pembayaran,
                'jumlah' => (float) $pemesanan->pembayaran->jumlah,
                'status' => $pemesanan->pembayaran->status,
                'dibayar_pada' => $pemesanan->pembayaran->dibayar_pada?->toIso8601String(),
            ] : null,
        ];
    }
}
