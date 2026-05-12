<x-app-layout>

<div class="p-10">

    <h1 class="text-3xl font-bold mb-6 text-purple-600">
        Pembayaran Pinjaman
    </h1>

    <div class="bg-green-600 text-white p-4 rounded-2xl mb-6">
        Saldo Saat Ini:
        Rp {{ number_format($saldo,0,',','.') }}
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid md:grid-cols-2 gap-6">

        @foreach($pinjaman as $p)

            <div class="bg-white shadow-lg rounded-2xl p-6">

                <h2 class="text-xl font-bold mb-4">
                    Data Pinjaman
                </h2>

                <p class="mb-2">
                    Total:
                    Rp {{ number_format($p->jumlah_pinjaman,0,',','.') }}
                </p>

                <p class="mb-2">
                    Sisa:
                    Rp {{ number_format($p->sisa_pinjaman,0,',','.') }}
                </p>

                <p class="mb-4">
                    Status:
                    {{ $p->status }}
                </p>

                @if($p->status != 'Lunas')

                <form method="POST" action="/bayar/{{ $p->id }}">

                    @csrf

                    <input
                        type="number"
                        name="jumlah_bayar"
                        placeholder="Masukkan pembayaran"
                        class="w-full border p-3 rounded-xl mb-4"
                        required
                    >

                    <button
                        type="submit"
                        class="bg-purple-600 text-white px-6 py-3 rounded-xl"
                    >
                        Bayar
                    </button>

                </form>

                @else

                <div class="bg-green-100 text-green-700 p-3 rounded-xl">
                    Pinjaman Sudah Lunas
                </div>

                @endif

            </div>

        @endforeach

    </div>

</div>

</x-app-layout>