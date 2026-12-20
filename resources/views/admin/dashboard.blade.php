<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Sportify</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-slate-800">
    <div class="min-h-screen flex">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-slate-900 text-white hidden md:flex flex-col">
        <div class="p-6 border-b border-slate-700">
            <h1 class="text-2xl font-bold tracking-wide">
                SPORTIFY
            </h1>
            <p class="text-xs text-slate-400 mt-1">ADMIN PANEL</p>
        </div>

        <nav class="flex-1 p-4 space-y-2">
            <p class="text-xs text-slate-500 uppercase mb-3">
                Menu Utama
            </p>

            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg bg-blue-600 text-white">
                <span>▦</span>
                Dashboard
            </a>

            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-300 hover:bg-slate-800">
                <span>♙</span>
                Pengguna
            </a>

            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-300 hover:bg-slate-800">
                <span>⚽</span>
                Lapangan
            </a>

            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-300 hover:bg-slate-800">
                <span>▣</span>
                Pemesanan
            </a>
        </nav>

        <div class="p-4 border-t border-slate-700">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full text-left px-4 py-3 rounded-lg text-red-400 hover:bg-slate-800">
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 min-w-0">

        <!-- NAVBAR -->
        <header class="bg-white shadow-sm px-6 py-4 flex justify-between items-center">
            <div>
                <h2 class="text-xl font-bold">Dashboard</h2>
                <p class="text-sm text-slate-500">
                    Selamat datang di panel admin Sportify
                </p>
            </div>

            <div class="text-right">
                <p class="font-semibold">{{ auth()->user()->nama ?? 'Administrator' }}</p>
                <p class="text-xs text-blue-600">Administrator</p>
            </div>
        </header>

        <!-- CONTENT -->
        <div class="p-6">

            <div class="mb-6">
                <h2 class="text-2xl font-bold">Ringkasan Dashboard</h2>
                <p class="text-slate-500 text-sm mt-1">
                    Informasi dan aktivitas Sportify.
                </p>
            </div>

            <!-- STATISTICS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                    <p class="text-sm text-slate-500">Total Pengguna</p>
                    <h3 class="text-3xl font-bold mt-3 text-blue-600">{{ $totalPengguna }}</h3>
                    <p class="text-xs text-slate-400 mt-2">Data pengguna terdaftar</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                    <p class="text-sm text-slate-500">Total Lapangan</p>
                    <h3 class="text-3xl font-bold mt-3 text-emerald-600">{{ $totalLapangan }}</h3>
                    <p class="text-xs text-slate-400 mt-2">Lapangan tersedia</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                    <p class="text-sm text-slate-500">Total Pemesanan</p>
                    <h3 class="text-3xl font-bold mt-3 text-orange-500">{{ $totalPemesanan }}</h3>
                    <p class="text-xs text-slate-400 mt-2">Seluruh pemesanan</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                    <p class="text-sm text-slate-500">Total Pendapatan</p>
                    <h3 class="text-3xl font-bold mt-3 text-purple-600">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                    <p class="text-xs text-slate-400 mt-2">Pendapatan tercatat</p>
                </div>

            </div>

            <!-- RECENT ACTIVITY -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 mt-8">

                <div class="p-6 border-b border-slate-200">
                    <h3 class="font-bold text-lg">Aktivitas Terbaru</h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Ringkasan aktivitas sistem Sportify.
                    </p>
                </div>

                <div class="p-6 text-center text-slate-400">
                    Belum ada data aktivitas yang ditampilkan.
                </div>

            </div>

        </div>
    </main>
</div>

</body>
</html>