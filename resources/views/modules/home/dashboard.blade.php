@extends('layouts.app')

@section('title', 'Dashboard - Sportify')

@section('content')
    {{-- Hero Banner terinspirasi tampilan AYO --}}
    <section class="relative bg-slate-900 text-white overflow-hidden">
        <img src="https://images.unsplash.com/photo-1574629810360-7efbbe195018?w=1600"
             alt="Arena Olahraga Sportify"
             class="absolute inset-0 w-full h-full object-cover opacity-50">
        <div class="absolute inset-0 bg-gradient-to-r from-slate-950/90 via-slate-900/75 to-slate-900/35"></div>

        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 py-10 sm:py-16">
            <div class="max-w-2xl">
                <div class="inline-flex flex-wrap items-center gap-2 bg-white/10 backdrop-blur-xs border border-white/15 rounded-full px-3.5 py-1 text-xs font-medium text-gray-100 mb-4">
                    <span class="h-2 w-2 rounded-full bg-green-400"></span>
                    <span>Halo, {{ $pengguna->nama }}</span>
                    <span class="text-white/40">&middot;</span>
                    <span class="text-gray-300">{{ $pengguna->email }}</span>
                    <span class="text-white/40">&middot;</span>
                    <span class="uppercase tracking-wide text-red-300 font-semibold">{{ $pengguna->role }}</span>
                </div>

                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                    Super Sport Community App
                </h1>
                <p class="mt-3 text-sm sm:text-base text-gray-200 leading-relaxed max-w-xl">
                    Platform all-in-one untuk sewa lapangan olahraga favoritmu. Pilih cabang olahraga, cek jadwal terdekat, dan lihat detail venue terbaik dengan cepat.
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <a href="#daftar-lapangan"
                       class="inline-flex items-center justify-center rounded-xl bg-red-700 hover:bg-red-800 text-white text-sm font-semibold px-5 py-3 shadow-sm transition-colors">
                        Lihat Lapangan Tersedia
                    </a>
                    @if (request('olahraga'))
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center justify-center rounded-xl bg-white/15 hover:bg-white/25 border border-white/25 text-white text-sm font-medium px-4 py-3 transition-colors">
                            Reset Filter Olahraga
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 -mt-6 relative z-10 space-y-5 sm:space-y-6">
        {{-- Ringkasan Pemesanan --}}
        <section class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
            @php
                $kartuRingkasan = [
                    'total' => ['label' => 'Total Pemesanan', 'accent' => 'border-t-slate-700 text-gray-900'],
                    'pending' => ['label' => 'Menunggu', 'accent' => 'border-t-amber-500 text-amber-700'],
                    'confirmed' => ['label' => 'Terkonfirmasi', 'accent' => 'border-t-emerald-600 text-emerald-700'],
                    'cancelled' => ['label' => 'Dibatalkan', 'accent' => 'border-t-red-600 text-red-700'],
                ];
            @endphp
            @foreach ($kartuRingkasan as $key => $item)
                <div class="bg-white border border-gray-200 border-t-4 {{ $item['accent'] }} rounded-2xl p-4 sm:p-5 shadow-xs">
                    <div class="text-2xl sm:text-3xl font-extrabold">
                        {{ $key === 'total' ? $ringkasan->sum() : ($ringkasan[$key] ?? 0) }}
                    </div>
                    <div class="text-xs font-medium text-gray-500 mt-1">{{ $item['label'] }}</div>
                </div>
            @endforeach
        </section>

        {{-- Pemesanan Terdekat --}}
        <section class="bg-white border border-gray-200 rounded-2xl p-5 sm:p-6 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="min-w-0">
                    <h2 class="text-base font-bold text-gray-900">Pemesanan Terdekat</h2>
                    @if ($terdekat)
                        <p class="text-sm text-gray-600 mt-1 truncate">
                            <strong class="text-gray-900">{{ $terdekat->lapangan?->nama }}</strong>
                            &middot; {{ $terdekat->tanggal_booking?->toDateString() }}
                            &middot; {{ substr($terdekat->jam_mulai, 0, 5) }}&ndash;{{ substr($terdekat->jam_selesai, 0, 5) }}
                        </p>
                    @else
                        <p class="text-sm text-gray-500 mt-1">Belum ada pemesanan.</p>
                    @endif
                </div>

                @if ($terdekat)
                    <span class="inline-flex items-center self-start sm:self-center shrink-0 rounded-full px-3 py-1 text-xs font-semibold capitalize
                        {{ ['confirmed' => 'bg-emerald-100 text-emerald-800', 'pending' => 'bg-amber-100 text-amber-800'][$terdekat->status] ?? 'bg-gray-100 text-gray-700' }}">
                        {{ $terdekat->status }}
                    </span>
                @endif
            </div>
        </section>

        {{-- Pilihan Olahraga --}}
        <section id="pilihan-olahraga" class="bg-white border border-gray-200 rounded-2xl p-5 sm:p-6 shadow-xs scroll-mt-24">
            <div class="flex items-center justify-between gap-2 mb-4">
                <div>
                    <h2 class="text-base font-bold text-gray-900">Pilihan Olahraga</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Klik cabang olahraga untuk menyaring daftar lapangan.</p>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3">
                <a href="{{ route('dashboard') }}"
                   class="rounded-xl border p-3.5 text-center text-sm font-semibold transition-colors
                   {{ ! request('olahraga')
                        ? 'bg-red-700 border-red-700 text-white shadow-xs'
                        : 'bg-gray-50 border-gray-200 text-gray-700 hover:border-red-500 hover:text-red-700' }}">
                    Semua
                </a>

                @foreach ($olahraga as $o)
                    <a href="{{ route('dashboard', ['olahraga' => $o->id]) }}"
                       class="rounded-xl border p-3.5 text-center text-sm font-semibold transition-colors
                       {{ request('olahraga') == $o->id
                            ? 'bg-red-700 border-red-700 text-white shadow-xs'
                            : 'bg-gray-50 border-gray-200 text-gray-700 hover:border-red-500 hover:text-red-700' }}">
                        {{ $o->nama }}
                    </a>
                @endforeach
            </div>
        </section>

        {{-- Daftar Lapangan --}}
        <section id="daftar-lapangan" class="bg-white border border-gray-200 rounded-2xl p-5 sm:p-6 shadow-xs scroll-mt-24">
            <div class="flex items-center justify-between gap-3 mb-5">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">
                        Lapangan Tersedia ({{ $lapangan->count() }})
                    </h2>
                    <p class="text-xs text-gray-500 mt-0.5">Pilih lapangan untuk melihat detail venue, kontak, dan tarif per jam.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @forelse ($lapangan as $l)
                    @php
                        $fotoUrl = $l->tempatOlahraga?->fotoTempat->first()?->url_foto;
                    @endphp
                    <article class="group rounded-2xl border border-gray-200 bg-white overflow-hidden hover:border-red-300 hover:shadow-md transition-all flex flex-col">
                        <div class="relative h-44 bg-gradient-to-br from-slate-800 to-red-900 overflow-hidden">
                            @if ($fotoUrl)
                                <img src="{{ $fotoUrl }}"
                                     alt="{{ $l->nama }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-white/80 text-sm font-semibold">
                                    {{ $l->olahraga?->nama ?? 'Sportify Venue' }}
                                </div>
                            @endif

                            @if ($l->olahraga?->nama)
                                <span class="absolute top-3 left-3 inline-flex items-center rounded-full bg-white/95 px-2.5 py-1 text-xs font-semibold text-gray-900 shadow-xs">
                                    {{ $l->olahraga->nama }}
                                </span>
                            @endif
                        </div>

                        <div class="p-4 flex-1 flex flex-col justify-between gap-4">
                            <div>
                                <h3 class="font-bold text-base text-gray-900 leading-snug">{{ $l->nama }}</h3>
                                <p class="text-sm font-medium text-gray-700 mt-1">{{ $l->tempatOlahraga?->nama }}</p>
                                <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ $l->tempatOlahraga?->alamat }}</p>
                            </div>

                            <div class="pt-3 border-t border-gray-100 flex items-center justify-between gap-2">
                                <div>
                                    <span class="text-xs text-gray-500 block">Mulai dari</span>
                                    <p class="text-sm font-extrabold text-red-700">
                                        Rp {{ number_format((float) $l->harga_per_jam, 0, ',', '.') }}
                                        <span class="text-xs font-normal text-gray-500">/ jam</span>
                                    </p>
                                </div>

                                <a href="{{ route('lapangan.detail', $l->id) }}"
                                   class="inline-flex items-center justify-center rounded-xl bg-red-700 hover:bg-red-800 text-white text-xs font-semibold px-4 py-2.5 transition-colors">
                                    Detail
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-xl border border-dashed border-gray-300 bg-gray-50 p-8 text-center">
                        <p class="text-sm text-gray-500">Belum ada lapangan untuk pilihan ini.</p>
                        @if (request('olahraga'))
                            <a href="{{ route('dashboard') }}"
                               class="inline-block mt-3 text-sm font-semibold text-red-700 hover:underline">
                                Tampilkan semua lapangan
                            </a>
                        @endif
                    </div>
                @endforelse
            </div>
        </section>
    </div>
@endsection
