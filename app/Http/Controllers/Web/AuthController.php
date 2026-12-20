<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Lapangan;
use App\Models\Olahraga;
use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function formLogin(): View
    {
        return view('modules.auth.login', $this->dataHalamanTamu());
    }

    public function login(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => strtolower($request->string('email')->toString()),
        ]);

        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($data)) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email', '_auth_form');
        }

        $request->session()->regenerate();

        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->intended(route('dashboard'));
    }

    public function formDaftar(): View
    {
        return view('modules.auth.register', $this->dataHalamanTamu());
    }

    public function daftar(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => strtolower($request->string('email')->toString()),
        ]);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:pengguna,email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ], [
            'email.unique' => 'Email sudah terdaftar.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $pengguna = Pengguna::create([
            'nama' => $data['nama'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 'customer',
        ]);

        Auth::login($pengguna);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }
        


    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function dataHalamanTamu(): array
    {
        return [
            'olahraga' => Olahraga::query()->orderBy('nama')->get(),
            'lapangan' => Lapangan::query()
                ->with([
                    'olahraga:id,nama,ikon',
                    'tempatOlahraga:id,nama,alamat',
                    'tempatOlahraga.fotoTempat:id,tempat_olahraga_id,url_foto',
                ])
                ->orderBy('harga_per_jam')
                ->take(6)
                ->get(),
        ];
    }
}
