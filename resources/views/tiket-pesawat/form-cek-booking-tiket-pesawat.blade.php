<x-client-layout>
    <x-slot:title>
        {{ $title }}
    </x-slot:title>
    <div class="w-full flex justify-center pt-[130px] font-dmsans">
        <form action="/cek-booking-tiket-pesawat" method="POST"
            class="lg:w-[80%] w-[95%] min-h-[550px] flex items-center justify-center mb-5">
            @csrf
            <div class="lg:w-[50%]">
                <img src="{{ asset('img/pesawat/plane-sky-with-balloon-flat-style.png') }}" alt="">
                <h1 class="lg:text-lg text-md mb-2">Silahkan masukan nomor booking</h1>
                <input type="text" name="booking_code"
                    class="focus:outline-none py-2 px-2 border text-sm border-gray-300 w-full mb-3"
                    placeholder="Masukkan nomor booking anda">
                    <button class="py-2 w-full text-center bg-sky-500  text-white text-sm cursor-pointer hover:bg-sky-700">Cari Booking Saya</button>
            </div>
        </form>
    </div>
</x-client-layout>
