<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\PenggunaResource;
use App\Models\Pengguna;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(RegisterRequest $request): JsonResponse
    {
        $pengguna = Pengguna::create([
            ...$request->validated(),
            'role' => 'customer',
        ]);

        return response()->json([
            'data' => PenggunaResource::make($pengguna),
            'token' => $pengguna->createToken($request->input('device_name', 'api'))->plainTextToken,
            'message' => 'Registrasi berhasil.',
        ], 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $pengguna = Pengguna::query()
            ->where('email', strtolower($request->string('email')->toString()))
            ->first();

        if (! $pengguna || ! Hash::check($request->string('password')->toString(), $pengguna->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah.'],
            ]);
        }

        return response()->json([
            'data' => PenggunaResource::make($pengguna),
            'token' => $pengguna->createToken($request->input('device_name', 'api'))->plainTextToken,
            'message' => 'Login berhasil.',
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'data' => PenggunaResource::make($request->user()),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['message' => 'Logout berhasil.']);
    }
}
