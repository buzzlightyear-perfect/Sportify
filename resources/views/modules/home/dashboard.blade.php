@extends('layouts.app')

@section('title', 'Dashboard - Sportify')

@section('content')
    @php
        $caborAktif = $olahraga->firstWhere('id', request('olahraga'));
    @endphp

    {{-- Toggle Pop-up Cabang Olahraga (Tanpa JavaScript) --}}
    <input type="checkbox" id="modal-cabor" class="peer/cabor sr-only">

   {{-- Hero Banner dengan Background Gambar --}}
    <section style="height: 240px;"
             class="relative bg-slate-900 text-white flex items-center justify-center overflow-hidden">
        @php
            $daftarBackground = [
                asset('images/bg5.jpeg'),
            ];
            $bgTerpilih = $daftarBackground[array_rand($daftarBackground)];
            
        @endphp

       <img src="{{ $bgTerpilih }}"
             alt="Arena Olahraga Sportify"
             class="absolute inset-0 w-full h-full object-cover opacity-55">
        <div class="absolute inset-0 bg-black/45"></div>

        <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 text-center">
            
        </div>
    </section>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        {{-- Bar Filter Cabang Olahraga (Dropdown) + Urutkan --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white border border-gray-200 rounded-2xl p-4 shadow-2xs">
                <form action="{{ route('dashboard') }}" method="GET" class="flex flex-wrap items-center gap-3">
                    {{-- Pertahankan nilai urut saat mengganti cabor --}}
                    @if (request('urut'))
                        <input type="hidden" name="urut" value="{{ request('urut') }}">
                    @endif

                    <label for="filter-olahraga" class="text-sm font-semibold text-gray-800 whitespace-nowrap">
                        Cabang Olahraga
                    </label>

                    <select id="filter-olahraga" name="olahraga" onchange="this.form.submit()"
                            class="text-sm font-semibold text-gray-900 bg-white border border-gray-300 hover:border-[#9E1420] rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#9E1420]/20 cursor-pointer min-w-[200px]">
                        <option value="">Semua Cabang Olahraga</option>
                        @foreach ($olahraga as $o)
                            <option value="{{ $o->id }}" @selected(request('olahraga') == $o->id)>
                                {{ $o->nama }}
                            </option>
                        @endforeach
                    </select>

                    @if ($caborAktif)
                        <a href="{{ route('dashboard', request()->only('urut')) }}"
                        class="text-xs font-semibold text-[#9E1420] hover:underline whitespace-nowrap">
                            Reset
                        </a>
                    @endif
                </form>

                <form action="{{ route('dashboard') }}" method="GET" class="flex items-center gap-2">
                    {{-- Pertahankan nilai olahraga saat mengganti urutan --}}
                    @if (request('olahraga'))
                        <input type="hidden" name="olahraga" value="{{ request('olahraga') }}">
                    @endif
                    <label for="urut-lapangan" class="text-xs text-gray-500 whitespace-nowrap">Urutkan berdasarkan</label>
                    <select id="urut-lapangan" name="urut" onchange="this.form.submit()"
                            class="text-xs font-semibold text-gray-800 bg-white border border-gray-300 rounded-lg px-3 py-2 focus:outline-none cursor-pointer">
                        <option value="termurah" @selected(request('urut', 'termurah') === 'termurah')>Harga Termurah</option>
                        <option value="termahal" @selected(request('urut') === 'termahal')>Harga Termahal</option>
                    </select>
                </form>
            </div>

        {{-- Daftar Lapangan --}}
        <section id="daftar-lapangan" class="space-y-4 pt-4 border-t border-gray-200">
            <p class="text-sm text-gray-600">
                Menampilkan <strong class="text-gray-900">{{ $lapangan->count() }} venue tersedia</strong>
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($lapangan as $l)
                    @php
                        $fotoPerCabor = [
                            'Badminton' => asset('images/Badminton.jpeg'),
                            'Basket' => asset('images/Basket.jpeg'),
                            'Futsal' => asset('images/Futsal.jpeg'),
                            'Mini Soccer' => asset('images/Minsoc.jpeg'),
                            'Tenis Lapangan' => asset('images/Tenis.jpg')
                        ];
                        $fotoUrl = $fotoPerCabor[$l->olahraga?->nama]
                            ?? $l->tempatOlahraga?->fotoTempat->first()?->url_foto;
                    @endphp
                    <article class="group rounded-2xl border border-gray-200 bg-white overflow-hidden hover:border-[#9E1420]/40 hover:shadow-md transition-all flex flex-col">
                       <div style="height: 200px;" class="relative bg-gradient-to-br from-slate-800 to-red-900 overflow-hidden">
                            @if ($fotoUrl)
                                <img src="{{ $fotoUrl }}"
                                        alt="{{ $l->nama }}"
                                        style="width: 100%; height: 100%; object-fit: cover;"
                                        class="group-hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-white/80 text-sm font-semibold">
                                    {{ $l->olahraga?->nama ?? 'Sportify Venue' }}
                                </div>
                            @endif

                            @if ($l->olahraga?->nama)
                                <span class="absolute top-3 left-3 inline-flex items-center rounded-full bg-white/95 px-3 py-1 text-xs font-semibold text-gray-900 shadow-xs">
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
                                    <p class="text-sm font-extrabold text-[#9E1420]">
                                        Rp {{ number_format((float) $l->harga_per_jam, 0, ',', '.') }}
                                        <span class="text-xs font-normal text-gray-500">/ jam</span>
                                    </p>
                                </div>

                                <a href="{{ route('lapangan.detail', $l->id) }}"
                                   class="inline-flex items-center justify-center rounded-xl bg-[#9E1420] hover:bg-red-900 text-white text-xs font-semibold px-4 py-2.5 transition-colors">
                                    Detail
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-xl border border-dashed border-gray-300 bg-gray-50 p-8 text-center">
                        <p class="text-sm text-gray-500">Belum ada lapangan untuk cabang olahraga ini.</p>
                        <a href="{{ route('dashboard') }}"
                           class="inline-block mt-3 text-sm font-semibold text-[#9E1420] hover:underline">
                            Tampilkan semua lapangan
                        </a>
                    </div>
                @endforelse
            </div>
        </section>
    </div>

    {{-- Pop-up Modal Pilih Cabang Olahraga (Gaya Kartu 3 Kolom) --}}
    <div id="pilihan-olahraga" class="fixed inset-0 z-50 hidden peer-checked/cabor:flex items-center justify-center p-4 overflow-y-auto">
        <label for="modal-cabor" aria-label="Tutup pop-up cabor"
               class="fixed inset-0 bg-slate-950/65 backdrop-blur-xs cursor-pointer"></label>

        <div class="relative z-10 w-full max-w-5xl bg-[#9E1420] text-white rounded-3xl shadow-2xl overflow-hidden my-auto max-h-[90vh] flex flex-col">
            <div class="px-6 py-5 border-b border-white/15 flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold">Pilih Cabang Olahraga</h2>
                    <p class="text-xs text-red-100 mt-0.5">Klik salah satu kartu untuk menyaring daftar venue.</p>
                </div>
                <label for="modal-cabor"
                       class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-white/15 hover:bg-white/25 text-white text-xl font-bold cursor-pointer transition-colors">
                    ×
                </label>
            </div>

            <div class="p-6 overflow-y-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($olahraga as $o)
                    @php
                        $aktif = request('olahraga') == $o->id;
                    @endphp
                    <div class="bg-white text-gray-900 rounded-2xl p-5 flex flex-col justify-between shadow-md
                        {{ $aktif ? 'ring-4 ring-amber-400' : '' }}">
                        <div>
                            <div class="flex items-start justify-between gap-2 mb-4">
                                <span class="w-10 h-10 rounded-xl flex items-center justify-center
                                    {{ $aktif ? 'bg-[#9E1420] text-white' : 'bg-red-50 text-[#9E1420]' }}">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172"/>
                                    </svg>
                                </span>

                                @if ($aktif)
                                    <span class="text-[11px] font-bold bg-amber-100 text-amber-800 px-2.5 py-0.5 rounded-full">
                                        Aktif
                                    </span>
                                @endif
                            </div>

                            <h3 class="text-lg font-bold text-gray-900">{{ $o->nama }}</h3>
                            <div class="mt-2 flex items-baseline gap-1.5">
                                <span class="text-2xl font-extrabold text-gray-900">{{ $o->lapangan_count ?? 0 }}</span>
                                <span class="text-xs text-gray-500">lapangan tersedia</span>
                            </div>

                            <a href="{{ $aktif ? route('dashboard') : route('dashboard', ['olahraga' => $o->id]) }}"
                               class="mt-4 w-full inline-flex items-center justify-center rounded-xl text-xs font-bold py-2.5 transition-colors
                               {{ $aktif
                                    ? 'bg-[#9E1420] hover:bg-red-900 text-white'
                                    : 'bg-gray-900 hover:bg-gray-800 text-white' }}">
                                {{ $aktif ? 'Tampilkan Semua Cabor' : 'Pilih ' . $o->nama }}
                            </a>
                        </div>

                        <ul class="mt-4 pt-4 border-t border-gray-100 space-y-1.5 text-xs text-gray-600">
                            <li class="flex items-center gap-2">
                                <span class="text-emerald-600 font-bold">✓</span>
                                <span>Jadwal & jam operasional lengkap</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="text-emerald-600 font-bold">✓</span>
                                <span>Foto & fasilitas venue terverifikasi</span>
                            </li>
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection