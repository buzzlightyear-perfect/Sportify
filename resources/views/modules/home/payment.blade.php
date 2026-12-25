@extends('layouts.app')

@section('title', 'Pembayaran - Sportify')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">

    <h1 class="text-2xl font-bold mb-6">Pembayaran Booking</h1>

    {{-- Notifikasi Berhasil --}}
    @if (session('success'))
        <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    {{-- Notifikasi Error --}}
    @if ($errors->any())
        <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-lg mb-6">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Informasi Booking --}}
    <div class="bg-white rounded-xl shadow p-6 mb-6">
        <h2 class="text-lg font-semibold mb-4">Detail Pemesanan</h2>

        <div class="space-y-3 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-500">Tempat Olahraga</span>
                <span class="font-medium">
                    {{ $pemesanan->lapangan->tempatOlahraga->nama }}
                </span>
            </div>

            <div class="flex justify-between">
                <span class="text-gray-500">Lapangan</span>
                <span class="font-medium">
                    {{ $pemesanan->lapangan->nama }}
                </span>
            </div>

            <div class="flex justify-between">
                <span class="text-gray-500">Tanggal</span>
                <span class="font-medium">
                    {{ $pemesanan->tanggal_booking->format('d-m-Y') }}
                </span>
            </div>

            <div class="flex justify-between">
                <span class="text-gray-500">Jam</span>
                <span class="font-medium">
                    {{ substr($pemesanan->jam_mulai, 0, 5) }}
                    -
                    {{ substr($pemesanan->jam_selesai, 0, 5) }}
                </span>
            </div>

            <div class="flex justify-between">
                <span class="text-gray-500">Status Pemesanan</span>
                <span class="font-semibold text-yellow-600">
                    {{ ucfirst($pemesanan->status) }}
                </span>
            </div>

            <div class="flex justify-between">
                <span class="text-gray-500">Status Pembayaran</span>
                <span class="font-semibold">
                    {{ ucfirst($pemesanan->pembayaran->status ?? 'Tidak tersedia') }}
                </span>
            </div>
        </div>

        <hr class="my-5">

        <div class="flex justify-between items-center">
            <span class="font-semibold">Total Pembayaran</span>
            <span class="text-xl font-bold text-blue-600">
                Rp{{ number_format($pemesanan->total_harga, 0, ',', '.') }}
            </span>
        </div>
    </div>

    {{-- Informasi Rekening --}}
    <div class="bg-white rounded-xl shadow p-6 mb-6">
        <h2 class="text-lg font-semibold mb-4">Transfer Pembayaran</h2>

        <p class="text-sm text-gray-500 mb-4">
            Silakan transfer sesuai nominal ke rekening berikut.
        </p>

        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
            <p class="text-sm text-gray-500">Bank BCA</p>
            <p class="text-2xl font-bold tracking-wider">1234567890</p>
            <p class="text-sm mt-1">Atas Nama: SPORTIFY DEMO</p>
        </div>

        <p class="text-xs text-red-500 mt-4">
            *Rekening ini hanya digunakan untuk simulasi project Sportify.
        </p>
    </div>

    {{-- Upload Bukti Pembayaran --}}
    @if (
        $pemesanan->status === 'pending' &&
        $pemesanan->pembayaran &&
        $pemesanan->pembayaran->status === 'unpaid'
    )
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-lg font-semibold mb-4">
                Upload Bukti Transfer
            </h2>

            <form
                action="{{ route('payment.upload', $pemesanan->id) }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                <label class="block text-sm font-medium mb-2">
                    Pilih Foto Bukti Transfer
                </label>

                <input
                    type="file"
                    name="bukti_pembayaran"
                    accept=".jpg,.jpeg,.png,.webp"
                    required
                    class="block w-full text-sm border border-gray-300 rounded-lg p-3 mb-2"
                >

                <p class="text-xs text-gray-500 mb-4">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                </p>

                <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg"
                >
                    Kirim Bukti Pembayaran
                </button>
            </form>

            {{-- Preview Bukti yang Sudah Diupload --}}
            @if ($pemesanan->pembayaran->bukti_pembayaran)
                <div class="mt-6 border-t pt-5">
                    <h3 class="font-semibold mb-3">
                        Bukti Transfer Terakhir
                    </h3>

                    <img
                        src="{{ asset('storage/' . $pemesanan->pembayaran->bukti_pembayaran) }}"
                        alt="Bukti Transfer"
                        class="max-w-sm w-full rounded-lg border"
                    >
                </div>
            @endif
        </div>
    @endif

</div>
@endsection