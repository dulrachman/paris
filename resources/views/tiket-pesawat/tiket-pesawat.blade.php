<x-client-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    {{-- modal pencarian penerbangan --}}
    <div class="modal-pencarian-penerbangan w-full h-screen hidden fixed   justify-center items-center  z-[99] bg-black/50 font-dmsans"
        id="">
        <div class="isi-modal-pencarian-penerbangan transition-all text-[12px] duration-500  ease-out w-[90%]  lg:w-[30%] md:w-[50%] bg-white rounded-xs opacity-0"
            id="">
            <div class="w-full px-5 py-3 border-b border-gray-300  text-black   flex gap-2 items-center ">
                <span class="w-[20px]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-plane-icon lucide-plane">
                        <path
                            d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z" />
                    </svg>
                </span>
                <h1>Cari Penerbangan</h1>
            </div>
            <div class="p-5">

                <div class="flex items-center gap-3">
                    <div class="px-3 py-2 border border-gray-300 rounded-full flex items-center gap-3 w-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-search-icon lucide-search">
                            <path d="m21 21-4.34-4.34" />
                            <circle cx="11" cy="11" r="8" />
                        </svg>
                        <input type="text" id="" placeholder="Cari nama kota atau bandara"
                            class="search-bandara w-full border-none py-1 pr-5 focus:outline-none   ">
                    </div>
                </div>
            </div>
            <div class="px-5 py-2 bg-gray-100 text-gray-500 border-y border-gray-300">
                <h1>Daftar kota atau bandara pencarian</h1>
            </div>
            <div class="overflow-y-scroll h-[250px]" id="list-penerbangan-tersedia">



            </div>
        </div>
    </div>
    {{-- modal atur jumlah penumpang penerbangan --}}
    <div class="modal-jumlah-penumpang-penerbangan w-full h-screen hidden  fixed   justify-center items-center  z-[99] bg-black/50 font-dmsans"
        id="">
        <div class="isi-modal-jumlah-penumpang-penerbangan transition-all duration-500 max-h-[600px] ease-out lg:w-[30%] md:w-[50%] bg-white overflow-hidden opacity-0"
            id="">
            <div class="p-5 text-start bg-sky-500 text-white ">
                <h1 class="">Atur Jumlah Penumpang Penerbangan</h1>
            </div>
            <div class="border-b border-gray-200">
                <div class="p-5 flex items-center justify-between ">
                    <div class="">
                        <h1>Dewasa</h1>
                        <span class="text-[12px] text-gray-500">12 Tahun Keatas</span>
                    </div>
                    <div class="">
                        <span
                            class="py-1 px-5 bg-sky-500 text-white cursor-pointer tombol-kurang-penumpang-penerbangan-dewasa">-</span>
                        <span class="py-1 px-5 total-penumpang-penerbangan-dewasa">0</span>
                        <span
                            class="py-1 px-5 bg-sky-500 text-white cursor-pointer tombol-tambah-penumpang-penerbangan-dewasa">+</span>
                    </div>
                </div>
            </div>
            <div class="border-b border-gray-200">
                <div class="p-5 flex items-center justify-between ">
                    <div class="">
                        <h1>Anak</h1>
                        <span class="text-[12px] text-gray-500">2 - 11 Tahun</span>
                    </div>
                    <div class="">
                        <span
                            class="py-1 px-5 bg-sky-500 text-white cursor-pointer  tombol-kurang-penumpang-penerbangan-anak">-</span>
                        <span class="py-1 px-5 total-penumpang-penerbangan-anak">0</span>
                        <span
                            class="py-1 px-5 bg-sky-500 text-white cursor-pointer tombol-tambah-penumpang-penerbangan-anak">+</span>
                    </div>
                </div>
            </div>
            <div class="border-b border-gray-200">
                <div class="p-5 flex items-center justify-between ">
                    <div class="">
                        <h1>Balita</h1>
                        <span class="text-[12px] text-gray-500">Dibawah 2 tahun</span>
                    </div>
                    <div class="">
                        <span
                            class="py-1 px-5 bg-sky-500 text-white cursor-pointer tombol-kurang-penumpang-penerbangan-balita">-</span>
                        <span class="py-1 px-5 total-penumpang-penerbangan-balita">0</span>
                        <span
                            class="py-1 px-5 bg-sky-500 text-white cursor-pointer tombol-tambah-penumpang-penerbangan-balita">+</span>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="w-full h-[650px]  lg:h-[450px]  relative  font-dmsans">
        <div class="absolute z-[-1] w-full h-full ">
            <img src="{{ asset('img/penerbangan/garuda.png') }}" alt="" class="w-full h-full object-cover ">
        </div>
        <div
            class=" flex  flex-col pb-10 bg-black/20   lg:p-0 h-full items-center lg:justify-center justify-start gap-5 pt-[120px]">
            <div class="text-center px-5 py-10  lg:mb-0 w-full  flex flex-col justify-center items-center ">
                <h1
                    class="text-5xl mb-2 lg:text-6xl font-bold text-white text-shadow-md text-shadow-gray-500 capitalize">
                    Nikmati Terbang Bersama kami</h1>
                <h2 class="text-[12px] lg:text-lg text-white text-shadow-md text-shadow-gray-500  ">Temukan kemudahan
                    dalam
                    memesan tiket pesawat ke berbagai tujuan domestik dan internasional dengan harga terbaik dan proses
                    yang cepat.</h2>
            </div>


            <form action="/cari-penerbangan-tersedia" method="POST"
                class="absolute bottom-0 translate-y-1/2 bg-white  lg:flex md:flex lg:h-[144px] justify-center   w-[90%] lg:w-auto lg:max-w-[80%]     lg:rounded-full  p-5  lg:px-10 shadow-xl lg:py-8 font-poppins flex-wrap md:flex-nowrap sm:flex-nowrap items-center gap-2  mx-auto">
                @csrf
                <!-- DARI -->
                <div class="flex flex-col w-full md:w-auto  lg:w-auto mb-2 lg:mb-0">
                    <label class="mb-3 text-xs font-semibold text-gray-400 uppercase ">Dari</label>
                    <div class="relative">
                        <div
                            class="text-[12px] tombol-trigger-modal-cari-kota flex whitespace-nowrap items-center justify-between py-2 px-3 border gap-5 border-gray-200 rounded-xl text-gray-700 hover:cursor-pointer focus:outline-none focus:ring-2 focus:ring-sky-500">
                            <input required type="hidden" name="asal" id="" class="input-bandara-asal">
                            <h1 id="" class="label-bandara-asal">Pilih Bandara Asal</h1>
                            <div class="   right-3 flex items-center   pointer-events-none">
                                <div class="p-1 border-2 border-gray-400 rounded-full">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                    @error('asal')
                        <p class="text-[10px] text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- TUJUAN -->
                <div class="flex flex-col  w-full md:w-auto   lg:w-auto mb-2 lg:mb-0">
                    <label class="mb-3 text-xs font-semibold text-gray-400 uppercase ">Tujuan</label>
                    <div class="relative  ">
                        <div
                            class="text-[12px] tombol-trigger-modal-cari-kota whitespace-nowrap flex justify-between items-center py-2 px-3 border gap-5 border-gray-200 rounded-xl text-gray-700 hover:cursor-pointer focus:outline-none focus:ring-2 focus:ring-sky-500">
                            <input required type="hidden" name="tujuan" id=""
                                class="input-bandara-tujuan">
                            <h1 id="" class="label-bandara-tujuan">Pilih Bandara Tujuan</h1>
                            <div class="   right-3 flex items-center pointer-events-none">
                                <div class="p-1 border-2 border-gray-400 rounded-full">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                    @error('tujuan')
                        <p class="text-[10px] text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- TANGGAL -->
                <div class="flex text-[12px]  flex-col lg:w-auto md:w-auto w-full mb-2 lg:mb-0">
                    <label class="mb-3 text-xs font-semibold text-gray-400 uppercase ">Tanggal
                        Keberangkatan</label>
                    <div class="relative">
                        <input required type="date" name="tanggal" value=""
                            class="border border-gray-200 rounded-xl w-full px-4 py-3 min-w-[200px] text-gray-700 focus:outline-none focus:ring-2 focus:ring-sky-500">
                    </div>
                    @error('tanggal')
                        <p class="text-[10px] text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- TOMBOL TOTAL PENUMPANG --}}
                <div
                    class="mb-2 lg:mb-0 container-tombol-total-penumpang whitespace-nowrap flex text-[12px] flex-col lg:w-auto w-full  md:w-auto  items-start   cursor-pointer">
                    <input type="hidden" value="0" name="dewasa"
                        class="input-total-penumpang-penerbangan-dewasa">
                    <input type="hidden" value="0" name="anak"
                        class="input-total-penumpang-penerbangan-anak">
                    <input type="hidden" value="0" name="balita"
                        class="input-total-penumpang-penerbangan-balita">
                    <label class="mb-3 text-xs font-semibold text-gray-400 uppercase "> Jumlah
                        penumpang</label>
                    <div
                        class="indikator-jumlah-penumpang flex  w-full justify-between gap-2 items-center relative px-3 py-2 text-gray-700 text-[12px] border border-gray-200 rounded-xl">
                        <span>
                            Pilih Jumlah
                            penumpang
                        </span>
                        <div class="   right-3 flex items-center pointer-events-none">
                            <div class="p-1 border-2 border-gray-400 rounded-full">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                                    stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    @error('dewasa')
                        <p class="text-[10px] text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                    @error('anak')
                        <p class="text-[10px] text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                    @error('balita')
                        <p class="text-[10px] text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- TOMBOL CARI -->
                <div class="mt-6 sm:mt-0 h-full lg:w-auto w-full flex items-end pb-5 mb-2 lg:mb-0">
                    <button type="submit"
                        class="cursor-pointer  lg:w-auto w-full flex items-center justify-center gap-2 bg-sky-600 hover:bg-sky-700 text-white rounded-full p-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                        </svg>

                    </button>
                </div>
            </form>

        </div>

    </div>
    <div class="w-full pt-[250px] lg:pt-[100px]">
        <div class=" font-dmsans">
            <div class="p-10">
                <h1 class="text-4xl font-bold mb-10 text-center">Destinasi TiketQ</h1>
                <div
                    class="overflow-hidden flex {{ count($alltour) > 5 ? 'justify-between' : 'justify-center' }} flex-wrap gap-5 ">



                    @foreach ($alltour as $at)
                        <a href="/travel/detail-destinasi/{{ $at->id }}" class="w-full lg:w-[15%]">
                            <div class="home-destinasi w-full  overflow-hidden rounded-md " data-aos="fade-up"
                                data-aos-anchor-placement="top-bottom">
                                <img src="{{ asset('storage/' . $at->destination_img) }}" alt=""
                                    class="lg:w-[224px] lg:h-[228px] object-cover">
                                <div class="py-5 px-1">
                                    <div class="flex gap-1 justify-between pb-2 border-b border-gray-200">
                                        <div class="">
                                            <h1 class="text-md">{{ Str::limit($at->destination_name, 30) }}</h1>
                                            <h1 class="text-[12px] text-gray-500 font-light">
                                                {{ Str::limit($at->city, 30) }}</h1>
                                        </div>
                                        @if ($at->discount != null)
                                            <div
                                                class="border rounded-md  border-green-500 flex justify-center items-center p-2 text-[12px]  text-green-500 font-bold">
                                                {{ $at->discount }}%
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex justify-between pt-2">
                                        <h1 class="text-[12px] text-gray-500">
                                            {{ 'Rp.' . number_format($at->price_adult, 0, '', '.') . ',-' }}</h1>
                                        <div class="flex justify-center items-center gap-1 text-[12px] text-gray-500">
                                            <img src="{{ asset('img/star.png') }}" alt="" class="w-[20px]">
                                            <span>{{ $at->ratings }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
                @if (count($alltour) > 10)
                    <div class="w-full text-center">
                        <a href="" class="py-2 px-5 bg-sky-500 text-white rounded-md">Lihat
                            Selengkapnya</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-client-layout>
<script></script>
