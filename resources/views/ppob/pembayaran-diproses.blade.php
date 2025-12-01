<x-client-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="w-full flex justify-center py-[150px] font-dmsans">
        <div class="w-[80%]">
            <div class="w-full text-center mb-5">
                <h1 class="text-2xl text-sky-500 font-bold">Pembayaran Sedang Di Proses</h1>
                <p>Hi! Pembayaran kamu sedang kami proses mohon menunggu sebentar dan cek secara berkala ya</p>
            </div>
            <div class="w-full flex justify-center">
                <img src="{{ asset('img/illustration/customer-service.png') }}" alt="" class="w-[500px]">
            </div>
        </div>
    </div>
</x-client-layout>
