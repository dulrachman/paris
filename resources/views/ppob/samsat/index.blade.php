<x-client-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="w-full flex justify-center py-[130px] font-dmsans">
        <div class="w-[80%]">
            <div class="mb-5">
                <h1 class="text-3xl text-sky-500">Layanan Pembayaran Samsat</h1>
                <p class="text-sm">Selamat datang di menu layanan pembayaran samsat nasional</p>
            </div>
            <div class="w-full mb-5 h-[250px] overflow-hidden">
              <img src="{{ asset('img/ppob/ppob.png') }}" alt="" class="w-full object-cover object-center">
            </div>
            <div class="">
              <div class="mb-3">
                <h1 class="mb-2">Nomor Pelanggan</h1>
                <input type="text" name="idpel" placeholder="Masukkan nomor pelanggan anda" class="w-full py-2 px-5 focus:outline-none focus:ring-2 focus:ring-sky-500 border border-gray-300">
              </div>
              <div class="mb-3">
                <button class="w-full py-2 text-center text-white bg-sky-500 text-sm hover:bg-sky-600 cursor-pointer">Proses Pembayaran</button>
              </div>
            </div>
        </div>
    </div>
</x-client-layout>
