<x-client-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="w-full flex justify-center py-[130px] font-dmsans">
        <div class="lg:w-[80%] w-[90%]">
            <div class="mb-5">
                <h1 class="text-3xl text-sky-500">Layanan BPJS Kesehatan</h1>
                <p class="text-sm">Selamat datang di menu layanan pembayaran BPJS Kesehatan</p>
            </div>
            <div class="w-full mb-5 lg:h-[250px] overflow-hidden">
                <img src="{{ asset('img/ppob/ppob.png') }}" alt="" class="w-full object-cover object-center">
            </div>
            <form action="/ppob/bpjskes/inquiry" method="POST" class="text-[12px]">
              @csrf
                <div class="mb-3">
                    <h1 class="mb-2">Nomor Pelanggan</h1>
                    <input type="number" required name="idpel" placeholder="Masukkan nomor pelanggan anda"
                        class="w-full py-2 px-5 focus:outline-none focus:ring-2 focus:ring-sky-500 border border-gray-300">
                </div>
                <div class="mb-3">
                    <h1 class="mb-2">Nomor Handphone</h1>
                    <input type="number" required name="nohp" placeholder="Masukkan nomor handphone anda yang terdaftar"
                        class="w-full py-2 px-5 focus:outline-none focus:ring-2 focus:ring-sky-500 border border-gray-300">
                </div>
                <div class="mb-3">
                    <button
                        class="w-full py-2 text-center text-white bg-sky-500 text-sm hover:bg-sky-600 cursor-pointer">Proses
                        Pembayaran</button>
                </div>
            </form>
        </div>
    </div>
</x-client-layout>
