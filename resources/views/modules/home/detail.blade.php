@extends('layouts.app')

@section('title', 'Detail Lapangan - Sportify')

@section('content')
    @php
        $tempat = $lapangan->tempatOlahraga;
        $fotoPerCabor = [
            'Badminton' => asset('images/Badminton.jpeg'),
            'Basket' => asset('images/Basket.jpeg'),
            'Futsal' => asset('images/Futsal.jpeg'),
            'Mini Soccer' => asset('images/Minsoc.jpeg'),
        ];
        $fotoUrl = $fotoPerCabor[$lapangan->olahraga?->nama]
            ?? $tempat?->fotoTempat->first()?->url_foto;
        $namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    @endphp

    <div class="max-w-4xl mx-auto px-4 sm:px-6 py-8">
        <div class="mb-4">
            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center gap-1.5 text-sm font-semibold text-gray-600 hover:text-red-700 transition-colors">
                <span>&larr;</span>
                <span>Kembali ke Dashboard</span>
            </a>
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-xs">
           @if ($fotoUrl)
                <div style="height: 320px;" class="relative bg-slate-900 overflow-hidden">
                    <img src="{{ $fotoUrl }}"
                         alt="{{ $lapangan->nama }}"
                         style="width: 100%; height: 100%; object-fit: cover;">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/65 via-transparent to-transparent"></div>
                    @if ($lapangan->olahraga?->nama)
                        <span class="absolute top-4 left-4 inline-flex items-center rounded-full bg-red-700 text-white px-3 py-1 text-xs font-semibold shadow-xs">
                            {{ $lapangan->olahraga->nama }}
                        </span>
                    @endif
                </div>
            @else
                <div class="h-44 bg-gradient-to-r from-slate-900 to-red-900 flex items-center justify-between px-6 sm:px-8 text-white">
                    <div>
                        <span class="inline-block rounded-full bg-red-700 px-3 py-1 text-xs font-semibold mb-2">
                            {{ $lapangan->olahraga?->nama ?? 'Lapangan' }}
                        </span>
                        <p class="text-sm text-gray-200">{{ $tempat?->nama }}</p>
                    </div>
                </div>
            @endif

            <div class="p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 pb-6 border-b border-gray-200">
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900">{{ $lapangan->nama }}</h1>
                        <p class="text-sm font-medium text-gray-600 mt-1">{{ $tempat?->nama }}</p>
                    </div>

                    <div class="sm:text-right bg-red-50 border border-red-100 rounded-xl px-4 py-3 shrink-0">
                        <span class="text-xs font-medium text-gray-500 block">Tarif Sewa</span>
                        <span class="text-xl font-extrabold text-red-700">
                            Rp {{ number_format((float) $lapangan->harga_per_jam, 0, ',', '.') }}
                        </span>
                        <span class="text-xs text-gray-500">/ jam</span>
                    </div>
                </div>

                <dl class="mt-6 divide-y divide-gray-100 text-sm">
                    <div class="py-3 flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-4">
                        <dt class="text-gray-500 font-medium">Alamat</dt>
                        <dd class="text-gray-900 sm:text-right">{{ $tempat?->alamat ?? '-' }}</dd>
                    </div>
                    <div class="py-3 flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-4">
                        <dt class="text-gray-500 font-medium">Telepon</dt>
                        <dd class="text-gray-900 sm:text-right font-medium">{{ $tempat?->telepon ?? '-' }}</dd>
                    </div>
                    <div class="py-3 flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-4">
                        <dt class="text-gray-500 font-medium">Olahraga</dt>
                        <dd class="text-gray-900 sm:text-right font-medium">{{ $lapangan->olahraga?->nama ?? '-' }}</dd>
                    </div>
                    <div class="py-3 flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-4">
                        <dt class="text-gray-500 font-medium">Harga / jam</dt>
                        <dd class="text-red-700 font-bold sm:text-right">
                            Rp {{ number_format((float) $lapangan->harga_per_jam, 0, ',', '.') }}
                        </dd>
                    </div>
                </dl>

                @if ($tempat?->deskripsi)
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <h2 class="text-sm font-bold text-gray-900 mb-2">Deskripsi Tempat</h2>
                        <p class="text-sm text-gray-600 leading-relaxed">{{ $tempat->deskripsi }}</p>
                    </div>
                @endif

                @if ($tempat && $tempat->fasilitas->isNotEmpty())
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <h2 class="text-sm font-bold text-gray-900 mb-3">Fasilitas Tersedia</h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($tempat->fasilitas as $fasilitas)
                                <span class="inline-flex items-center rounded-lg bg-gray-100 border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-700">
                                    {{ $fasilitas->nama }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($tempat && $tempat->jamOperasional->isNotEmpty())
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <h2 class="text-sm font-bold text-gray-900 mb-3">Jam Operasional</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                            @foreach ($tempat->jamOperasional->sortBy('hari') as $jam)
                                <div class="flex items-center justify-between rounded-lg bg-gray-50 border border-gray-200 px-3 py-2">
                                    <span class="font-medium text-gray-700">{{ $namaHari[$jam->hari] ?? 'Hari '.$jam->hari }}</span>
                                    <span class="text-gray-900 font-semibold">
                                        {{ substr($jam->jam_buka, 0, 5) }} &ndash; {{ substr($jam->jam_tutup, 0, 5) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="mt-8 pt-6 border-t border-gray-200 flex items-center justify-between">
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center justify-center rounded-xl bg-red-700 hover:bg-red-800 text-white text-sm font-semibold px-5 py-2.5 transition-colors">
                        Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
