<x-app-layout>

<div class="min-h-screen bg-gray-100 p-10">

    <!-- HEADER -->
    <div class="bg-white rounded-3xl shadow-lg p-8 mb-8">

        <h1 class="text-4xl font-bold text-gray-800 mb-2">
            Dashboard Simpan Pinjam
        </h1>

        <p class="text-gray-500">
            Kelola tabungan, pinjaman, dan pembayaran dengan mudah.
        </p>

    </div>

    <!-- SALDO -->
    <div class="bg-gradient-to-r from-green-500 to-green-700
        text-white rounded-3xl shadow-lg p-8 mb-10">

        <h2 class="text-xl font-semibold mb-2">
            Saldo Terkini
        </h2>

        <h1 class="text-5xl font-bold">
            Rp {{ number_format($saldo,0,',','.') }}
        </h1>

    </div>

    <!-- MENU -->
    <div class="grid md:grid-cols-4 gap-6 mb-10">

        <!-- TABUNG -->
        <a href="/tabung"
            class="bg-white rounded-3xl shadow-lg p-8
            hover:scale-105 duration-300 text-center">

            <div class="text-5xl mb-4">
                💰
            </div>

            <h2 class="text-2xl font-bold text-green-600">
                Tabung
            </h2>

            <p class="text-gray-500 mt-2">
                Menambahkan saldo tabungan
            </p>

        </a>

        <!-- AMBIL -->
        <a href="/ambil"
            class="bg-white rounded-3xl shadow-lg p-8
            hover:scale-105 duration-300 text-center">

            <div class="text-5xl mb-4">
                💸
            </div>

            <h2 class="text-2xl font-bold text-red-600">
                Ambil Uang
            </h2>

            <p class="text-gray-500 mt-2">
                Mengambil saldo tabungan
            </p>

        </a>

        <!-- PINJAM -->
        <a href="/pinjam"
            class="bg-white rounded-3xl shadow-lg p-8
            hover:scale-105 duration-300 text-center">

            <div class="text-5xl mb-4">
                🏦
            </div>

            <h2 class="text-2xl font-bold text-blue-600">
                Pinjam
            </h2>

            <p class="text-gray-500 mt-2">
                Membuat pinjaman baru
            </p>

        </a>

        <!-- PEMBAYARAN -->
        <a href="/pembayaran"
            class="bg-white rounded-3xl shadow-lg p-8
            hover:scale-105 duration-300 text-center">

            <div class="text-5xl mb-4">
                📄
            </div>

            <h2 class="text-2xl font-bold text-purple-600">
                Pembayaran
            </h2>

            <p class="text-gray-500 mt-2">
                Membayar pinjaman
            </p>

        </a>

    </div>

    <!-- RIWAYAT TRANSAKSI -->
    <div class="bg-white rounded-3xl shadow-lg p-8">

        <h2 class="text-3xl font-bold mb-6">
            Semua Riwayat Transaksi
        </h2>

        <div class="overflow-x-auto">

            <table class="w-full border-collapse">

                <thead>

                    <tr class="bg-gray-100">

                        <th class="p-4 text-left">
                            Jenis Transaksi
                        </th>

                        <th class="p-4 text-left">
                            Jumlah
                        </th>

                        <th class="p-4 text-left">
                            Tanggal
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($transaksi as $t)

                    <tr class="border-b hover:bg-gray-50">

                        <td class="p-4">

                            @if($t['warna'] == 'green')

                                <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full">
                                    {{ $t['jenis'] }}
                                </span>

                            @elseif($t['warna'] == 'red')

                                <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full">
                                    {{ $t['jenis'] }}
                                </span>

                            @elseif($t['warna'] == 'blue')

                                <span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full">
                                    {{ $t['jenis'] }}
                                </span>

                            @else

                                <span class="bg-purple-100 text-purple-700 px-4 py-2 rounded-full">
                                    {{ $t['jenis'] }}
                                </span>

                            @endif

                        </td>

                        <td class="p-4 font-semibold">

                            Rp {{ number_format($t['jumlah'],0,',','.') }}

                        </td>

                        <td class="p-4 text-gray-500">

                            {{ $t['tanggal'] }}

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="3"
                            class="p-6 text-center text-gray-500">

                            Belum ada transaksi

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

</x-app-layout>