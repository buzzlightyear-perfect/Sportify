<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Olahraga;
use Illuminate\Http\JsonResponse;

class OlahragaController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => Olahraga::query()->orderBy('nama')->get(['id', 'nama', 'ikon']),
        ]);
    }
}
