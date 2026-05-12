<x-app-layout>

<div class="p-10">

    <h1 class="text-3xl font-bold mb-6 text-blue-600">
        Pinjam Uang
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

    <form method="POST" action="/pinjam"
        class="bg-white p-6 rounded-2xl shadow-lg">

        @csrf

        <input
            type="number"
            name="jumlah"
            placeholder="Masukkan jumlah pinjaman"
            class="w-full border p-3 rounded-xl mb-4"
            required
        >

        <button
            type="submit"
            class="bg-blue-600 text-white px-6 py-3 rounded-xl"
        >
            Pinjam Uang
        </button>

    </form>

</div>

</x-app-layout>