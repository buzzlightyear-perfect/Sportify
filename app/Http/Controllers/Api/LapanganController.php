<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lapangan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LapanganController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $lapangan = Lapangan::query()
            ->with([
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
}
