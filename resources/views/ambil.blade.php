<x-app-layout>

<div class="p-10">

    <h1 class="text-3xl font-bold mb-6 text-red-600">
        Ambil Uang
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

    <form method="POST" action="/ambil"
        class="bg-white p-6 rounded-2xl shadow-lg">

        @csrf

        <input
            type="number"
            name="jumlah"
            placeholder="Masukkan jumlah"
            class="w-full border p-3 rounded-xl mb-4"
            required
        >

        <button
            type="submit"
            class="bg-red-600 text-white px-6 py-3 rounded-xl"
        >
            Ambil Uang
        </button>

    </form>

</div>

</x-app-layout>