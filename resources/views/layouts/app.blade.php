<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sportify')</title>
    @vite(['resources/css/app.css'])
    <style>
        @font-face {
            font-family: 'Scorety';
            src: url('{{ asset('fonts/Scorety.otf') }}') format('truetype');
            font-weight: normal;
            font-style: normal;
            font-display: swap;
        }
        @font-face {
            font-family: 'Marathon';
            src: url('{{ asset('fonts/Marathon.otf') }}') format('truetype');
            font-weight: normal;
            font-style: normal;
            font-display: swap;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 min-h-screen flex flex-col antialiased">
    @guest
        @php
            $bukaDaftar = old('_auth_form') === 'register'
                || ($errors->hasAny(['nama', 'password_confirmation']) && old('_auth_form') !== 'login')
                || (request()->routeIs('register') && old('_auth_form') !== 'login');
            $bukaMasuk = ! $bukaDaftar && (
                old('_auth_form') === 'login'
                || $errors->has('email')
            );
        @endphp
        <input type="radio" name="auth_modal" id="auth-modal-none" class="peer/none sr-only" @checked(! $bukaDaftar && ! $bukaMasuk)>
        <input type="radio" name="auth_modal" id="auth-modal-login" class="peer/login sr-only" @checked($bukaMasuk)>
        <input type="radio" name="auth_modal" id="auth-modal-register" class="peer/register sr-only" @checked($bukaDaftar)>
    @endguest

    {{-- Top Navigation Bar --}}
    <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-gray-200">
        @php
            $authRoute = request()->routeIs('login', 'register');
            $tautanLapangan = auth()->check() ? route('dashboard').'#daftar-lapangan' : '#sewa-lapangan';
            $tautanOlahraga = auth()->check() ? route('dashboard').'#pilihan-olahraga' : '#pilihan-olahraga';
        @endphp

        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}"
               class="shrink-0 group">
                <span style="font-family: 'Scorety', sans-serif;"
                      class="text-3xl text-[#9E1420] group-hover:text-red-900 transition-colors">
                    Sportify
                </span>
            </a>

            <nav class="hidden md:flex items-center gap-6 text-sm font-medium" aria-label="Navigasi utama">
                <a href="{{ $tautanLapangan }}" class="text-gray-600 hover:text-[#9E1420] transition-colors whitespace-nowrap">Sewa Lapangan</a>
                <a href="{{ $tautanOlahraga }}" class="text-gray-600 hover:text-[#9E1420] transition-colors whitespace-nowrap">Main Bareng</a>
                <a href="{{ auth()->check() ? route('dashboard') : '#cara-sewa' }}" class="text-gray-600 hover:text-[#9E1420] transition-colors whitespace-nowrap">Partner With Us</a>
                <a href="{{ auth()->check() ? route('dashboard') : '#tentang-kami' }}" class="text-gray-600 hover:text-[#9E1420] transition-colors whitespace-nowrap">Blog</a>
            </nav>

            <div class="flex items-center gap-3 shrink-0">
                @auth
                    <div class="hidden sm:flex items-center gap-2.5">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-red-100 text-[#9E1420] font-bold text-xs uppercase">
                            {{ mb_substr(auth()->user()->nama, 0, 1) }}
                        </span>
                        <div class="leading-tight hidden lg:block">
                            <p class="text-sm font-semibold text-gray-900">{{ auth()->user()->nama }}</p>
                            <p class="text-xs text-gray-500 capitalize">{{ auth()->user()->role }}</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="text-sm font-semibold text-gray-700 hover:text-[#9E1420] border border-gray-300 hover:border-red-300 bg-white rounded-lg px-3.5 py-2 transition-colors cursor-pointer">
                            Keluar
                        </button>
                    </form>
                @else
                    @if ($authRoute)
                        <label for="auth-modal-login" class="text-sm font-semibold text-gray-700 hover:text-[#9E1420] px-2 py-2 transition-colors cursor-pointer">Masuk</label>
                        <label for="auth-modal-register" class="text-sm font-semibold bg-[#9E1420] hover:bg-red-900 text-white rounded-lg px-4 sm:px-5 py-2 shadow-xs transition-colors cursor-pointer">Daftar</label>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-700 hover:text-[#9E1420] px-2 py-2 transition-colors">Masuk</a>
                        <a href="{{ route('register') }}" class="text-sm font-semibold bg-[#9E1420] hover:bg-red-900 text-white rounded-lg px-4 sm:px-5 py-2 shadow-xs transition-colors">Daftar</a>
                    @endif
                @endauth

                {{-- Menu seluler (tanpa JavaScript) --}}
                <details class="md:hidden relative group">
                    <summary class="list-none inline-flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200 text-gray-700 hover:border-red-300 hover:text-[#9E1420] cursor-pointer transition-colors" aria-label="Buka menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                        </svg>
                    </summary>
                    <div class="absolute right-0 top-11 z-40 w-56 rounded-xl border border-gray-200 bg-white p-2 shadow-lg text-sm">
                        <a href="{{ $tautanLapangan }}" class="block rounded-lg px-3 py-2 text-gray-700 hover:bg-red-50 hover:text-[#9E1420]">Sewa Lapangan</a>
                        <a href="{{ $tautanOlahraga }}" class="block rounded-lg px-3 py-2 text-gray-700 hover:bg-red-50 hover:text-[#9E1420]">Main Bareng</a>
                        <a href="{{ auth()->check() ? route('dashboard') : '#cara-sewa' }}" class="block rounded-lg px-3 py-2 text-gray-700 hover:bg-red-50 hover:text-[#9E1420]">Partner With Us</a>
                        <a href="{{ auth()->check() ? route('dashboard') : '#tentang-kami' }}" class="block rounded-lg px-3 py-2 text-gray-700 hover:bg-red-50 hover:text-[#9E1420]">Blog</a>
                        @auth
                            <div class="mt-1 border-t border-gray-100 pt-2 px-3 py-1">
                                <p class="text-sm font-semibold text-gray-900 truncate">{{ auth()->user()->nama }}</p>
                                <p class="text-xs text-gray-500 capitalize">{{ auth()->user()->role }}</p>
                            </div>
                        @endauth
                    </div>
                </details>
            </div>
        </div>
    </header>

    <main class="flex-1 w-full">
        @yield('content')
    </main>

    <footer id="tentang-kami" class="mt-12 bg-white border-t border-gray-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 flex flex-col sm:flex-row sm:items-start sm:justify-between gap-6">
            <div class="max-w-sm">
                <span class="font-extrabold italic text-lg text-[#9E1420]">SPORTIFY</span>
                <p class="text-sm text-gray-600 mt-1.5 leading-relaxed">
                    Platform sewa lapangan olahraga: cari venue, cek jadwal, dan lihat tarif dalam satu tempat.
                </p>
            </div>

            <nav class="flex flex-wrap gap-x-6 gap-y-2 text-sm text-gray-600" aria-label="Tautan footer">
                <a href="{{ $tautanLapangan }}" class="hover:text-[#9E1420] transition-colors">Sewa Lapangan</a>
                <a href="{{ $tautanOlahraga }}" class="hover:text-[#9E1420] transition-colors">Pilihan Olahraga</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="hover:text-[#9E1420] transition-colors">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="hover:text-[#9E1420] transition-colors">Masuk</a>
                    <a href="{{ route('register') }}" class="hover:text-[#9E1420] transition-colors">Daftar</a>
                @endauth
            </nav>
        </div>

        <div class="border-t border-gray-100">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-1 text-xs text-gray-500">
                <p>&copy; {{ date('Y') }} Sportify. Semua hak dilindungi.</p>
                <p>Dibuat dengan Laravel</p>
            </div>
        </div>
    </footer>

    @guest
        {{-- Pop-up Modal Masuk (Tanpa JavaScript) --}}
        <div class="fixed inset-0 z-50 hidden peer-checked/login:flex items-center justify-center p-4 overflow-y-auto">
            <label for="auth-modal-none" aria-label="Tutup pop-up masuk"
                   class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs cursor-pointer"></label>

            <div class="relative z-10 w-full max-w-md bg-white border border-gray-200 rounded-2xl shadow-2xl overflow-hidden my-auto">
                <div class="bg-gradient-to-r from-red-700 to-red-800 px-6 py-5 text-white flex items-start justify-between gap-4">
                    <div>
                        <span class="inline-block text-[11px] font-bold uppercase tracking-wider bg-white/15 px-2.5 py-0.5 rounded-full mb-1.5">
                            Sportify Member
                        </span>
                        <h2 class="text-xl font-bold">Masuk ke Sportify</h2>
                        <p class="text-xs text-red-100 mt-0.5">Gunakan email dan password yang sudah terdaftar.</p>
                    </div>
                    <label for="auth-modal-none" title="Tutup"
                           class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-white/15 hover:bg-white/25 text-white text-lg font-bold leading-none cursor-pointer transition-colors">
                        &times;
                    </label>
                </div>

                <div class="p-6">
                    <form method="POST" action="{{ route('login') }}" class="space-y-4">
                        @csrf
                        <input type="hidden" name="_auth_form" value="login">

                        <div>
                            <label for="login-email" class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                            <input id="login-email"
                                   name="email"
                                   type="email"
                                   value="{{ old('_auth_form') === 'login' ? old('email') : '' }}"
                                   required
                                   autocomplete="email"
                                   placeholder="nama@email.com"
                                   class="w-full rounded-xl bg-white border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:border-red-600 focus:ring-2 focus:ring-red-600/20">
                        </div>

                        <div>
                            <label for="login-password" class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                            <input id="login-password"
                                   name="password"
                                   type="password"
                                   required
                                   autocomplete="current-password"
                                   placeholder="Masukkan password"
                                   class="w-full rounded-xl bg-white border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:border-red-600 focus:ring-2 focus:ring-red-600/20">
                        </div>

                        @if (old('_auth_form', 'login') === 'login' && $errors->has('email'))
                            <div class="rounded-xl border border-red-200 bg-red-50 px-3.5 py-2.5 text-sm text-red-700">
                                {{ $errors->first('email') }}
                            </div>
                        @endif

                        <button type="submit"
                                class="w-full rounded-xl bg-red-700 hover:bg-red-800 text-white font-semibold text-sm py-3 shadow-xs transition-colors cursor-pointer">
                            Masuk
                        </button>
                    </form>

                    <p class="text-sm text-gray-600 mt-5 text-center">
                        Belum punya akun?
                        <label for="auth-modal-register" class="font-semibold text-red-700 hover:text-red-800 hover:underline cursor-pointer">
                            Daftar sekarang
                        </label>
                    </p>
                </div>
            </div>
        </div>

        {{-- Pop-up Modal Daftar / Registrasi (Tanpa JavaScript) --}}
        <div class="fixed inset-0 z-50 hidden peer-checked/register:flex items-center justify-center p-4 overflow-y-auto">
            <label for="auth-modal-none" aria-label="Tutup pop-up daftar"
                   class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs cursor-pointer"></label>

            <div class="relative z-10 w-full max-w-lg bg-white border border-gray-200 rounded-2xl shadow-2xl overflow-hidden my-auto">
                <div class="bg-gradient-to-r from-red-700 to-red-800 px-6 py-5 text-white flex items-start justify-between gap-4">
                    <div>
                        <span class="inline-block text-[11px] font-bold uppercase tracking-wider bg-white/15 px-2.5 py-0.5 rounded-full mb-1.5">
                            Gabung Sekarang
                        </span>
                        <h2 class="text-xl font-bold">Daftar Akun Sportify</h2>
                        <p class="text-xs text-red-100 mt-0.5">Buat akun untuk mulai mencari dan memesan lapangan olahraga.</p>
                    </div>
                    <label for="auth-modal-none" title="Tutup"
                           class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-white/15 hover:bg-white/25 text-white text-lg font-bold leading-none cursor-pointer transition-colors">
                        &times;
                    </label>
                </div>

                <div class="p-6">
                    <form method="POST" action="{{ route('register') }}" class="space-y-4">
                        @csrf
                        <input type="hidden" name="_auth_form" value="register">

                        <div>
                            <label for="register-nama" class="block text-sm font-medium text-gray-700 mb-1.5">Nama Lengkap</label>
                            <input id="register-nama"
                                   name="nama"
                                   type="text"
                                   value="{{ old('nama') }}"
                                   required
                                   autocomplete="name"
                                   placeholder="Nama lengkap"
                                   class="w-full rounded-xl bg-white border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:border-red-600 focus:ring-2 focus:ring-red-600/20">
                        </div>

                        <div>
                            <label for="register-email" class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                            <input id="register-email"
                                   name="email"
                                   type="email"
                                   value="{{ old('_auth_form') === 'register' ? old('email') : '' }}"
                                   required
                                   autocomplete="email"
                                   placeholder="nama@email.com"
                                   class="w-full rounded-xl bg-white border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:border-red-600 focus:ring-2 focus:ring-red-600/20">
                        </div>

                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label for="register-password" class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                                <input id="register-password"
                                       name="password"
                                       type="password"
                                       required
                                       autocomplete="new-password"
                                       placeholder="Minimal 8 karakter"
                                       class="w-full rounded-xl bg-white border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:border-red-600 focus:ring-2 focus:ring-red-600/20">
                            </div>

                            <div>
                                <label for="register-password-confirm" class="block text-sm font-medium text-gray-700 mb-1.5">Ulangi Password</label>
                                <input id="register-password-confirm"
                                       name="password_confirmation"
                                       type="password"
                                       required
                                       autocomplete="new-password"
                                       placeholder="Ulangi password"
                                       class="w-full rounded-xl bg-white border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:border-red-600 focus:ring-2 focus:ring-red-600/20">
                            </div>
                        </div>

                        @if (old('_auth_form') === 'register' && $errors->any())
                            <div class="rounded-xl border border-red-200 bg-red-50 px-3.5 py-2.5 text-sm text-red-700">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <button type="submit"
                                class="w-full rounded-xl bg-red-700 hover:bg-red-800 text-white font-semibold text-sm py-3 shadow-xs transition-colors cursor-pointer">
                            Daftar
                        </button>
                    </form>

                    <p class="text-sm text-gray-600 mt-5 text-center">
                        Sudah punya akun?
                        <label for="auth-modal-login" class="font-semibold text-red-700 hover:text-red-800 hover:underline cursor-pointer">
                            Masuk di sini
                        </label>
                    </p>
                </div>
            </div>
        </div>
    @endguest
</body>
</html>
