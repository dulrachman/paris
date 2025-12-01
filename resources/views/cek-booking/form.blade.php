<x-client-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="w-full  flex justify-center py-[150px] font-dmsans">
        <div class="w-[80%] ">
            <div class="w-full mb-5 text-center">
                <h1
                    class="text-4xl bg-gradient-to-r from-blue-500 to-sky-500 bg-clip-text text-transparent  font-bold font-poppins mb-1">
                    Cari Transaksi {{ $kategori }}</h1>
                <p class="text-sm ">Masukkan {{ $referensi }} transaksi anda pada kolom pencarian dan klik tombol cari ya travelers
                </p>
            </div>

            <div class="w-full flex justify-center py-5">
                <img src="{{ asset('img/illustration/ilustrasi-cari-data.svg') }}" alt="" class="w-[400px]">
            </div>
            <form action="{{ $url }}" method="POST"
                class="w-full flex lg:flex-row flex-col gap-2 justify-center">
                @csrf
                <input type="text" name="id_transaksi" required
                    class="py-1 lg:w-[40%] w-full px-5 focus:outline-none rounded-full border border-sky-500"
                    placeholder="Masukkan {{ $referensi }} anda disini">
                <button class="py-1 px-5 bg-sky-500 text-white rounded-full cursor-pointer hover:bg-sky-600">Cari
                    Transaksi</button>
            </form>
        </div>
    </div>
</x-client-layout>
