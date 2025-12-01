<x-client-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div
        class="lg:px-0 px-5 pt-[140px] pb-5 w-full lg:h-[300px] lg:pt-[120px] overflow-hidden flex justify-center items-center font-poppins bg-gradient-to-r from-blue-500 to-sky-400">
        <div class="text-center text-white">
            <h1 class="lg:text-5xl text-2xl font-bold">Pilih Berbagai Destinasi Wisata Favorit Anda</h1>
            <h2 class="text-md">Kami menyediakan pilihan dan fasilitas terbaik</h2>
        </div>
    </div>
    {{-- destinasi --}}
    <div class=" font-dmsans ">
        <div class="p-10">

            <div class="overflow-hidden flex justify-between flex-wrap gap-5 ">
                <a href="/travel/detail-destinasi" class="w-full lg:w-[15%] overflow-hidden rounded-md ">
                    <img src="{{ asset('img/destinasi/denpasar.jpg') }}" alt=""
                        class="lg:w-[224px] lg:h-[228px] object-cover">
                    <div class="p-5">
                        <div class="flex gap-1 justify-between pb-2 border-b border-gray-200">
                            <div class="">
                                <h1 class="text-md">Denpasar</h1>
                                <h1 class="text-sm text-gray-500 font-light">Bali</h1>
                            </div>
                            <div
                                class="border rounded-md  border-green-500 flex justify-center items-center p-2 text-sm  text-green-500 font-bold">
                                15%
                            </div>
                        </div>
                        <div class="flex justify-between pt-2">
                            <h1 class="text-sm text-gray-500">Rp.1.140.000</h1>
                            <div class="flex justify-center items-center gap-1 text-sm text-gray-500">
                                <img src="{{ asset('img/star.png') }}" alt="" class="w-[20px]">
                                <span>4.7</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

        </div>
    </div>
</x-client-layout>
