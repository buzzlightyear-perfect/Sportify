<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sportify')</title>
    @vite(['resources/css/app.css'])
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
                || request()->routeIs('login')
            );
        @endphp
        <input type="radio" name="auth_modal" id="auth-modal-none" class="peer/none sr-only" @checked(! $bukaDaftar && ! $bukaMasuk)>
        <input type="radio" name="auth_modal" id="auth-modal-login" class="peer/login sr-only" @checked($bukaMasuk)>
        <input type="radio" name="auth_modal" id="auth-modal-register" class="peer/register sr-only" @checked($bukaDaftar)>
    @endguest

   {{-- Top Navigation Bar --}}
    <header class="bg-white border-b border-gray-200 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-6 lg:gap-8 min-w-0">
                <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="flex items-center gap-2 shrink-0 group">
                    <span class="font-extrabold text-2xl tracking-tight italic text-[#9E1420] group-hover:text-red-900 transition-colors">
                        SPORTIFY
                    </span>
                </a>

                <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
                    <a href="{{ auth()->check() ? route('dashboard').'#daftar-lapangan' : '#sewa-lapangan' }}"
                       class="text-gray-600 hover:text-[#9E1420] transition-colors whitespace-nowrap">
                        Sewa Lapangan
                    </a>
                    <a href="{{ auth()->check() ? route('dashboard').'#pilihan-olahraga' : '#pilihan-olahraga' }}"
                       class="text-gray-600 hover:text-[#9E1420] transition-colors whitespace-nowrap">
                        Main Bareng
                    </a>
                    <a href="{{ auth()->check() ? route('dashboard') : '#cara-sewa' }}"
                       class="text-gray-600 hover:text-[#9E1420] transition-colors whitespace-nowrap">
                        Partner With Us
                    </a>
                    <a href="{{ auth()->check() ? route('dashboard') : '#tentang-kami' }}"
                       class="text-gray-600 hover:text-[#9E1420] transition-colors whitespace-nowrap">
                        Blog
                    </a>
                </nav>
            </div>

            <div class="flex items-center gap-4 shrink-0">
                {{-- Ikon Keranjang --}}
                <a href="{{ auth()->check() ? route('dashboard').'#daftar-lapangan' : '#sewa-lapangan' }}"
                   class="relative p-1.5 text-gray-700 hover:text-[#9E1420] transition-colors" aria-label="Keranjang">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/>
                    </svg>
                    <span class="absolute -top-0.5 -right-1 inline-flex items-center justify-center w-4 h-4 text-[10px] font-bold text-white bg-[#9E1420] rounded-full">
                        0
                    </span>
                </a>

                <span class="hidden sm:block h-5 w-px bg-gray-200"></span>

                @auth
                    <div class="hidden sm:flex items-center gap-2.5 pr-3 border-r border-gray-200">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-red-100 text-[#9E1420] font-bold text-xs uppercase">
                            {{ mb_substr(auth()->user()->nama, 0, 1) }}
                        </span>
                        <div class="leading-tight">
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
                    @if (request()->routeIs('login', 'register'))
                        <label for="auth-modal-login"
                               class="text-sm font-semibold text-gray-700 hover:text-[#9E1420] px-2 py-2 transition-colors cursor-pointer">
                            Masuk
                        </label>
                        <label for="auth-modal-register"
                               class="text-sm font-semibold bg-[#9E1420] hover:bg-red-900 text-white rounded-lg px-5 py-2 shadow-xs transition-colors cursor-pointer">
                            Daftar
                        </label>
                    @else
                        <a href="{{ route('login') }}"
                           class="text-sm font-semibold text-gray-700 hover:text-[#9E1420] px-2 py-2 transition-colors">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="text-sm font-semibold bg-[#9E1420] hover:bg-red-900 text-white rounded-lg px-5 py-2 shadow-xs transition-colors">
                            Daftar
                        </a>
                    @endif
                @endauth

                {{-- Pemilih Bahasa --}}
                <div class="hidden sm:flex items-center gap-1 text-xs font-semibold text-gray-700 pl-1 cursor-pointer">
                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418"/>
                    </svg>
                    <span>ID</span>
                    <svg class="w-3 h-3 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
                    </svg>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1 w-full">
        @yield('content')
    </main>

    <footer id="tentang-kami" class="bg-white border-t border-gray-200 mt-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-gray-500">
            <div class="flex items-center gap-2">
                <span class="font-extrabold italic text-red-700 text-sm">SPORTIFY</span>
                <span>&middot; Platform Sewa Lapangan Olahraga</span>
            </div>
            <p>Semua perpindahan halaman berjalan server-side dengan Laravel Blade.</p>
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
