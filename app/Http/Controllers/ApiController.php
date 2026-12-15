<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use App\Models\Olahraga;
use App\Models\Pengguna;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class ApiController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:pengguna,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'email.unique' => 'Email sudah terdaftar.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $pengguna = Pengguna::create([...$data, 'role' => 'customer']);

        return response()->json([
            'data' => $pengguna->toApi(),
            'token' => $pengguna->createToken($request->input('device_name', 'api'))->plainTextToken,
            'message' => 'Registrasi berhasil.',
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $pengguna = Pengguna::where('email', strtolower($request->string('email')->toString()))->first();

        if (! $pengguna || ! Hash::check($request->string('password')->toString(), $pengguna->password)) {
            throw ValidationException::withMessages(['email' => ['Email atau password salah.']]);
        }

        return response()->json([
            'data' => $pengguna->toApi(),
            'token' => $pengguna->createToken($request->input('device_name', 'api'))->plainTextToken,
            'message' => 'Login berhasil.',
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json(['data' => $request->user()->toApi()]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['message' => 'Logout berhasil.']);
    }

    public function olahraga(): JsonResponse
    {
        return response()->json([
            'data' => Olahraga::orderBy('nama')->get(['id', 'nama', 'ikon']),
        ]);
    }

    public function lapangan(Request $request): JsonResponse
    {
        $lapangan = Lapangan::with([
            'olahraga:id,nama,ikon',
            'tempatOlahraga:id,nama,alamat,telepon,deskripsi',
            'tempatOlahraga.fotoTempat:id,tempat_olahraga_id,url_foto',
        ])
            ->when($request->filled('olahraga_id'), fn ($q) => $q->where('olahraga_id', $request->integer('olahraga_id')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $kata = '%'.$request->string('q')->toString().'%';
                $q->where(fn ($w) => $w->where('lapangan.nama', 'like', $kata)
                    ->orWhereHas('tempatOlahraga', fn ($t) => $t->where('nama', 'like', $kata)));
            })
            ->orderBy('harga_per_jam')
            ->get();

        return response()->json([
            'data' => $lapangan->map(fn (Lapangan $l) => [
                'id' => $l->id,
                'nama' => $l->nama,
                'harga_per_jam' => (int) $l->harga_per_jam,
                'olahraga' => [
                    'id' => $l->olahraga?->id,
                    'nama' => $l->olahraga?->nama,
                    'ikon' => $l->olahraga?->ikon,
                ],
                'tempat' => [
                    'id' => $l->tempatOlahraga?->id,
                    'nama' => $l->tempatOlahraga?->nama,
                    'alamat' => $l->tempatOlahraga?->alamat,
                    'telepon' => $l->tempatOlahraga?->telepon,
                    'deskripsi' => $l->tempatOlahraga?->deskripsi,
                    'foto' => $l->tempatOlahraga?->fotoTempat->first()?->url_foto,
                ],
            ]),
        ]);
    }

    public function dashboard(Request $request): JsonResponse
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
                'pengguna' => $pengguna->toApi(),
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
