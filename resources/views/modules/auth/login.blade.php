@extends('layouts.app')

@section('title', request()->routeIs('register') ? 'Daftar - Sportify' : 'Masuk - Sportify')

@section('content')
{{-- Hero Banner --}}
    <section id="sewa-lapangan" class="relative bg-slate-900 text-white overflow-hidden">
        @php
            $daftarBackground = [
                asset('images/bg1.jpeg'),
                asset('images/bg2.jpeg'),
                asset('images/bg3.jpg'),
                asset('images/bg4.jpeg'),
                ];
            $bgTerpilih = $daftarBackground[array_rand($daftarBackground)];
        @endphp
        <img src="{{ $bgTerpilih }}"
             alt="Arena Olahraga Sportify"
             class="absolute inset-0 w-full h-full object-cover opacity-65">
        <div class="absolute inset-0 bg-gradient-to-r from-black/75 via-black/45 to-transparent"></div>

        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 pt-14 pb-24 sm:pt-20 sm:pb-28">
            <div class="max-w-lg">
                <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight leading-[1.08]">
                    Super Sport<br>
                    Community<br>
                    App
                </h1>
                <p class="mt-4 text-sm sm:text-base text-gray-100 leading-relaxed">
                    Platform all-in-one untuk sewa lapangan, cari lawan sparring, atau cari kawan main bareng. Olahraga makin mudah dan menyenangkan!
                </p>

                {{-- Tombol Download App --}}
                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <a href="#pilihan-olahraga"
                       class="inline-flex items-center gap-3 bg-white text-gray-900 hover:bg-gray-100 rounded-lg px-4 py-2.5 shadow-sm transition-colors">
                        <svg class="w-6 h-6 text-gray-900 shrink-0" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M3.61 1.814L13.793 12 3.61 22.186a1.75 1.75 0 0 1-.61-1.334V3.148c0-.52.23-.995.61-1.334zm1.06-.602L15.27 7.12l-2.68 2.68L4.67 1.212zm11.88 6.64l2.74 1.56c.95.54.95 1.64 0 2.18l-2.74 1.56-2.96-2.96 2.96-2.34zM4.67 22.788l7.92-8.588 2.68 2.68-10.6 5.908z"/>
                        </svg>
                        <div class="text-left leading-tight">
                            <span class="block text-[10px] text-gray-500 font-medium">Get it on</span>
                            <span class="block text-sm font-bold text-gray-900">Google Play</span>
                        </div>
                    </a>

                    <a href="#pilihan-olahraga"
                       class="inline-flex items-center gap-3 bg-white text-gray-900 hover:bg-gray-100 rounded-lg px-4 py-2.5 shadow-sm transition-colors">
                        <svg class="w-6 h-6 text-gray-900 shrink-0" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M15.97 6.33c.64-.78 1.08-1.86.96-2.94-.93.04-2.06.62-2.72 1.4-.58.68-1.1 1.79-.96 2.84 1.04.08 2.08-.52 2.72-1.3z"/>
                        </svg>
                        <div class="text-left leading-tight">
                            <span class="block text-[10px] text-gray-500 font-medium">Download on the</span>
                            <span class="block text-sm font-bold text-gray-900">App Store</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Bar Pencarian Merah Mengambang --}}
    <div class="max-w-5xl mx-auto px-4 sm:px-6 -mt-12 relative z-20">
        <form action="{{ auth()->check() ? route('dashboard') : '#pilihan-olahraga' }}" method="GET"
              class="bg-[#9E1420] text-white rounded-2xl shadow-xl p-4 sm:p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-center">
            {{-- Kolom Aktivitas --}}
            <div class="flex items-center gap-3 lg:border-r lg:border-white/25 lg:pr-4">
                <span class="w-10 h-10 rounded-full bg-white text-[#9E1420] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z"/>
                    </svg>
                </span>
                <div class="min-w-0 flex-1">
                    <label class="block text-xs font-bold text-white">Aktivitas</label>
                    <select name="aktivitas" class="w-full bg-transparent text-sm text-white/90 focus:outline-none cursor-pointer">
                        <option value="sewa" class="text-gray-900">Sewa Lapangan</option>
                        <option value="mabar" class="text-gray-900">Main Bareng</option>
                        <option value="sparring" class="text-gray-900">Sparring</option>
                    </select>
                </div>
            </div>

            {{-- Kolom Lokasi --}}
            <div class="flex items-center gap-3 lg:border-r lg:border-white/25 lg:pr-4">
                <span class="w-10 h-10 rounded-full bg-white text-[#9E1420] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
                    </svg>
                </span>
                <div class="min-w-0 flex-1">
                    <label class="block text-xs font-bold text-white">Lokasi</label>
                    <select name="lokasi" class="w-full bg-transparent text-sm text-white/90 focus:outline-none cursor-pointer">
                        <option value="" class="text-gray-900">Pilih Lokasi</option>
                        <option value="bandung" class="text-gray-900">Bandung</option>
                        <option value="jakarta" class="text-gray-900">Jakarta</option>
                    </select>
                </div>
            </div>

            {{-- Kolom Cabang Olahraga --}}
            <div class="flex items-center gap-3">
                <span class="w-10 h-10 rounded-full bg-white text-[#9E1420] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z"/>
                    </svg>
                </span>
                <div class="min-w-0 flex-1">
                    <label class="block text-xs font-bold text-white">Cabang Olahraga</label>
                    <select name="olahraga" class="w-full bg-transparent text-sm text-white/90 focus:outline-none cursor-pointer">
                        <option value="" class="text-gray-900">Cabor</option>
                        @foreach ($olahraga as $o)
                            <option value="{{ $o->id }}" class="text-gray-900">{{ $o->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Tombol Temukan --}}
            <div class="flex justify-end">
                @auth
                    <button type="submit"
                            class="w-full lg:w-auto inline-flex items-center justify-center gap-2 bg-white hover:bg-gray-100 text-[#9E1420] font-bold text-sm rounded-xl px-6 py-3.5 shadow-sm transition-colors cursor-pointer">
                        <span>Temukan</span>
                        <span aria-hidden="true">→</span>
                    </button>
                @else
                    <label for="auth-modal-login"
                           class="w-full lg:w-auto inline-flex items-center justify-center gap-2 bg-white hover:bg-gray-100 text-[#9E1420] font-bold text-sm rounded-xl px-6 py-3.5 shadow-sm transition-colors cursor-pointer">
                        <span>Temukan</span>
                        <span aria-hidden="true">→</span>
                    </label>
                @endauth
            </div>
        </form>
    </div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 space-y-10">
        {{-- Pilihan Olahraga --}}
        <section id="pilihan-olahraga" class="bg-white border border-gray-200 rounded-2xl p-6 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-5">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Cabang Olahraga Tersedia</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Masuk atau daftar untuk mulai menyaring dan melihat detail lapangan.</p>
                </div>
                <label for="auth-modal-register"
                       class="text-xs font-semibold text-red-700 hover:text-red-800 hover:underline cursor-pointer">
                    Daftar gratis &rarr;
                </label>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3">
                @forelse ($olahraga as $o)
                    <label for="auth-modal-login"
                           class="rounded-xl border border-gray-200 bg-gray-50 hover:border-red-500 hover:text-red-700 p-4 text-center text-sm font-semibold text-gray-800 transition-colors cursor-pointer">
                        {{ $o->nama }}
                    </label>
                @empty
                    <p class="col-span-full text-sm text-gray-500">Data olahraga akan tampil setelah seeder dijalankan.</p>
                @endforelse
            </div>
        </section>

        {{-- Preview Lapangan --}}
        <section class="bg-white border border-gray-200 rounded-2xl p-6 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-5">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Rekomendasi Lapangan</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Pilihan venue terbaik yang siap dipesan lewat akun Sportify Anda.</p>
                </div>
                <label for="auth-modal-login"
                       class="text-xs font-semibold text-red-700 hover:text-red-800 hover:underline cursor-pointer">
                    Masuk untuk lihat detail &rarr;
                </label>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @forelse ($lapangan as $l)
                    @php
                        $fotoUrl = $l->tempatOlahraga?->fotoTempat->first()?->url_foto;
                    @endphp
                    <article class="rounded-2xl border border-gray-200 bg-white overflow-hidden flex flex-col">
                        <div class="relative h-44 bg-gradient-to-br from-slate-800 to-red-900 overflow-hidden">
                            @if ($fotoUrl)
                                <img src="{{ $fotoUrl }}" alt="{{ $l->nama }}" class="w-full h-full object-cover">
                            @endif
                            @if ($l->olahraga?->nama)
                                <span class="absolute top-3 left-3 inline-flex items-center rounded-full bg-white/95 px-2.5 py-1 text-xs font-semibold text-gray-900 shadow-xs">
                                    {{ $l->olahraga->nama }}
                                </span>
                            @endif
                        </div>

                        <div class="p-4 flex-1 flex flex-col justify-between gap-4">
                            <div>
                                <h3 class="font-bold text-base text-gray-900">{{ $l->nama }}</h3>
                                <p class="text-sm font-medium text-gray-700 mt-1">{{ $l->tempatOlahraga?->nama }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ $l->tempatOlahraga?->alamat }}</p>
                            </div>

                            <div class="pt-3 border-t border-gray-100 flex items-center justify-between gap-2">
                                <p class="text-sm font-extrabold text-red-700">
                                    Rp {{ number_format((float) $l->harga_per_jam, 0, ',', '.') }}
                                    <span class="text-xs font-normal text-gray-500">/ jam</span>
                                </p>

                                <label for="auth-modal-login"
                                       class="inline-flex items-center justify-center rounded-xl bg-red-700 hover:bg-red-800 text-white text-xs font-semibold px-4 py-2 transition-colors cursor-pointer">
                                    Masuk &amp; Cek
                                </label>
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="col-span-full text-sm text-gray-500">Belum ada data lapangan.</p>
                @endforelse
            </div>
        </section>

        {{-- Cara Sewa --}}
        <section id="cara-sewa" class="grid sm:grid-cols-3 gap-4">
            <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-xs">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-red-100 text-red-700 font-bold text-sm mb-3">1</span>
                <h3 class="font-bold text-sm text-gray-900">Daftar Akun</h3>
                <p class="text-xs text-gray-500 mt-1 leading-relaxed">Klik tombol Daftar di kanan atas untuk membuka form registrasi pop-up dan buat akun dalam hitungan detik.</p>
            </div>
            <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-xs">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-red-100 text-red-700 font-bold text-sm mb-3">2</span>
                <h3 class="font-bold text-sm text-gray-900">Pilih Cabang Olahraga</h3>
                <p class="text-xs text-gray-500 mt-1 leading-relaxed">Filter lapangan sesuai olahraga favorit seperti futsal, badminton, basket, atau mini soccer.</p>
            </div>
            <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-xs">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-red-100 text-red-700 font-bold text-sm mb-3">3</span>
                <h3 class="font-bold text-sm text-gray-900">Cek Detail Venue</h3>
                <p class="text-xs text-gray-500 mt-1 leading-relaxed">Lihat alamat lengkap, nomor telepon, fasilitas, jam operasional, dan harga sewa per jam.</p>
            </div>
        </section>
    </div>
@endsection
