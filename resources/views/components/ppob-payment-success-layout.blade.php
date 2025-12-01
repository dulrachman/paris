<x-client-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="w-full flex justify-center pt-[120px] font-dmsans">
        <div class="lg:w-[80%] flex flex-col justify-center items-center mb-10">
            <img src="{{ asset('img/illustration/payment.png') }}" alt="" class="w-[450px] ">
            <h1 class="text-2xl font-bold">{{ 'Rp.'.number_format($totalprice,0,'','.')  }}</h1>
            <h1 class="text-xl font-bold text-sky-500 ">Pembayaran Berhasil</h1>
            <h1 class="text-md mb-2">Terima Kasih Telah Melakukan Pembayaran</h1>
            <div class="w-full">
                {{ $slot }}
            </div>
        </div>
    </div>
</x-client-layout>
