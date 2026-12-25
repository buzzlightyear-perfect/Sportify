@extends('layouts.app')

@section('title', 'Kelola Pembayaran - Sportify')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">

    <h1 class="text-2xl font-bold mb-6">
        Kelola Pembayaran
    </h1>

    <div class="bg-white rounded-xl shadow overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-100 text-gray-600">
                <tr>
                    <th class="px-6 py-4">Customer</th>
                    <th class="px-6 py-4">Tempat Olahraga</th>
                    <th class="px-6 py-4">Lapangan</th>
                    <th class="px-6 py-4">Jumlah</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Bukti Transfer</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($pembayaran as $item)
                    <tr class="border-t">
                        <td class="px-6 py-4">
                            {{ $item->pemesanan->pengguna->nama ?? '-' }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $item->pemesanan->lapangan->tempatOlahraga->nama ?? '-' }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $item->pemesanan->lapangan->nama ?? '-' }}
                        </td>

                        <td class="px-6 py-4">
                            Rp{{ number_format($item->jumlah, 0, ',', '.') }}
                        </td>

                        <td class="px-6 py-4">
                            {{ ucfirst($item->status) }}
                        </td>

                        <td class="px-6 py-4">
                            @if ($item->bukti_pembayaran)
                                <a
                                    href="{{ asset('storage/' . $item->bukti_pembayaran) }}"
                                    target="_blank"
                                    class="text-blue-600 hover:underline"
                                >
                                    Lihat Bukti
                                </a>
                            @else
                                <span class="text-gray-400">
                                    Belum diunggah
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center px-6 py-8 text-gray-500">
                            Belum ada data pembayaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection