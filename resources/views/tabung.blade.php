<x-app-layout>

<div class="min-h-screen bg-gray-100 p-10">

    <!-- HEADER -->
    <div class="bg-white rounded-3xl shadow-lg p-8 mb-8">

        <h1 class="text-4xl font-bold text-green-600 mb-2">
            Tabung Uang
        </h1>

        <p class="text-gray-500">
            Tambahkan saldo tabungan Anda.
        </p>

    </div>

    <!-- SALDO -->
    <div class="bg-gradient-to-r from-green-500 to-green-700
        text-white rounded-3xl shadow-lg p-8 mb-8">

        <h2 class="text-xl font-semibold mb-2">
            Saldo Saat Ini
        </h2>

        <h1 class="text-5xl font-bold">
            Rp {{ number_format($saldo,0,',','.') }}
        </h1>

    </div>

    <!-- ALERT -->
    @if(session('success'))

        <div class="bg-green-100 border border-green-300
            text-green-700 p-4 rounded-2xl mb-6">

            {{ session('success') }}

        </div>

    @endif

    @if($errors->any())

        <div class="bg-red-100 border border-red-300
            text-red-700 p-4 rounded-2xl mb-6">

            <ul class="list-disc ml-5">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <!-- FORM -->
    <div class="bg-white rounded-3xl shadow-lg p-8 max-w-2xl">

        <form method="POST" action="/tabung">

            @csrf

            <div class="mb-6">

                <label class="block text-lg font-semibold mb-3">
                    Jumlah Tabungan
                </label>

                <input
                    type="number"
                    name="jumlah"
                    placeholder="Masukkan jumlah tabungan"
                    class="w-full border border-gray-300
                    rounded-2xl p-4 focus:outline-none
                    focus:ring-2 focus:ring-green-500"
                    required
                >

            </div>

            <button
                type="submit"
                class="bg-green-600 hover:bg-green-700
                text-white px-8 py-4 rounded-2xl
                font-semibold text-lg duration-300"
            >
                Simpan Tabungan
            </button>

        </form>

    </div>

</div>

</x-app-layout>