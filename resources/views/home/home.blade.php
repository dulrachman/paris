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
                            class="search-bandara w-full    focus:outline-none  ">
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
    {{-- modal pencarian penerbangan --}}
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
                        <span class="text-sm text-gray-500">12 Tahun Keatas</span>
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
                        <span class="text-sm text-gray-500">2 - 11 Tahun</span>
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
                        <span class="text-sm text-gray-500">Dibawah 2 tahun</span>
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



    {{-- content --}}
    <div class="w-full">
        <div class="h-[650px] w-full  relative">
            <div class="bg-none w-full h-full  absolute z-[2] pt-[120px] flex flex-col items-center ">
                <div class="lg:w-[50%] flex flex-col items-center pt-20 ">
                    <div data-aos="fade-up" class="text-center px-2 flex flex-col items-center  mb-10">
                        @guest
                            <h1 class="text-[40px] lg:text-[50px]  text-white font-bold font-dmsans">Pesan Tiket Anda dengan
                                Mudah dan Aman
                            </h1>
                        @endguest
                        @auth
                            <h1 class="text-[40px] lg:text-[50px]  text-white font-bold font-dmsans">Hi <span
                                    class="text-shadow-md  text-shadow-sky-500">{{ Auth::user()->name }}</span>,
                                Pesan Tiket Anda dengan Mudah dan Aman
                            </h1>
                        @endauth
                        <div class="w-[70%] ">
                            <h2 class="text-[16px] font-poppins text-white ">Nikmati kemudahan dan keamanan dalam
                                memesan
                                tiket perjalanan Anda bersama TiketQ</h2>
                        </div>
                    </div>
                    @guest
                        <a href="/register"
                            class="py-2 px-5 bg-sky-500 text-white text-lg rounded-md font-dmsans hover:bg-sky-700 flex items-center justify-center gap-2">
                            <span>Daftar Sekarang</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-move-right-icon lucide-move-right">
                                <path d="M18 8L22 12L18 16" />
                                <path d="M2 12H22" />
                            </svg>
                        </a>
                    @endguest
                </div>


                <form action="/cari-penerbangan-tersedia" method="POST"
                    class="bg-white hidden sm:hidden  lg:flex md:hidden lg:h-[144px] absolute  max-w-[80%]  bottom-0 translate-y-[50%]  rounded-3xl  p-5  lg:px-10 shadow-xl lg:py-8 font-poppins flex-wrap md:flex-nowrap sm:flex-nowrap items-center gap-2  mx-auto">
                    @csrf
                    <!-- DARI -->
                    <div class="flex flex-col w-full md:w-auto  lg:w-auto">
                        <label class="mb-3 text-xs font-semibold text-gray-400 uppercase ">Dari</label>
                        <div class="relative">
                            <div
                                class="text-sm tombol-trigger-modal-cari-kota flex items-center whitespace-nowrap justify-between py-2 px-3 border gap-5 border-gray-200 rounded-xl text-gray-700 hover:cursor-pointer focus:outline-none focus:ring-2 focus:ring-sky-500">
                                <input required type="hidden" name="asal" id="" class="input-bandara-asal">
                                <h1 id="" class="label-bandara-asal text-[12px]">Pilih Bandara Asal</h1>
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
                    <div class="flex flex-col  w-full md:w-auto   lg:w-auto ">
                        <label class="mb-3 text-xs font-semibold text-gray-400 uppercase ">Tujuan</label>
                        <div class="relative  ">
                            <div
                                class="text-sm tombol-trigger-modal-cari-kota flex text-[12px] whitespace-nowrap justify-between items-center py-2 px-3 border gap-5 border-gray-200 rounded-xl text-gray-700 hover:cursor-pointer focus:outline-none focus:ring-2 focus:ring-sky-500">
                                <input required type="hidden" name="tujuan" id=""
                                    class="input-bandara-tujuan">
                                <h1 id="" class="label-bandara-tujuan text-[12px]">Pilih Bandara Tujuan</h1>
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
                    <div class="flex text-sm  flex-col md:w-auto  whitespace-nowrap">
                        <label class="mb-3 text-xs font-semibold text-gray-400 uppercase ">Tanggal
                            Keberangkatan</label>
                        <div class="relative">
                            <input required type="date" name="tanggal" value=""
                                class="border text-[12px] border-gray-200 rounded-xl px-4 py-3 min-w-[200px] text-gray-700 focus:outline-none focus:ring-2 focus:ring-sky-500">
                        </div>
                        @error('tanggal')
                            <p class="text-[10px] text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- TOMBOL TOTAL PENUMPANG --}}
                    <div
                        class="container-tombol-total-penumpang flex text-sm flex-col lg:w-auto  md:w-auto min-w-[200px]  items-start   cursor-pointer">
                        <input type="hidden" value="0" name="dewasa"
                            class="input-total-penumpang-penerbangan-dewasa">
                        <input type="hidden" value="0" name="anak"
                            class="input-total-penumpang-penerbangan-anak">
                        <input type="hidden" value="0" name="balita"
                            class="input-total-penumpang-penerbangan-balita">
                        <label class="mb-3 text-xs font-semibold text-gray-400 uppercase "> Jumlah
                            penumpang</label>
                        <div
                            class="indikator-jumlah-penumpang flex whitespace-nowrap gap-2 items-center relative text-[12px] px-3 py-2 text-gray-700 text-sm border border-gray-200 rounded-xl">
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
                    <div class="mt-6 sm:mt-0 h-full ">
                        <button type="submit"
                            class="cursor-pointer block bg-sky-600 hover:bg-sky-700 text-white rounded-full p-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
            <div class="slider-travel w-full h-[650px]  lg:h-full overflow-hidden absolute z-[1]">
                <img src="{{ asset('img/main-1.png') }}" alt="" class="w-full h-full object-cover">
                <img src="{{ asset('img/destinasi/borobudur.jpg') }}" alt=""
                    class="w-full h-full object-cover">
                <img src="{{ asset('img/destinasi/bromo.jpg') }}" alt="" class="w-full h-full object-cover">
            </div>
        </div>
        <div class="lg:pt-[72px] md:pt-[72px] pt-0 font-dmsans">
            <div class="p-10 flex flex-wrap justify-center gap-5">

                <a href="/tiket-pesawat"
                    class="flex gap-2 py-2 px-3 rounded-full bg-sky-500 text-white shadow-md hover:translate-y-[-25%] transition ease-out duration-500 hover:bg-sky-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-plane-icon lucide-plane">
                        <path
                            d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z" />
                    </svg>
                    Tiket Pesawat
                </a>

                <a href="/kereta-api"
                    class="flex gap-2 py-2 px-3 rounded-full bg-sky-500 text-white shadow-md hover:translate-y-[-25%] transition ease-out duration-500 hover:bg-sky-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-train-front-icon lucide-train-front">
                        <path d="M8 3.1V7a4 4 0 0 0 8 0V3.1" />
                        <path d="m9 15-1-1" />
                        <path d="m15 15 1-1" />
                        <path d="M9 19c-2.8 0-5-2.2-5-5v-4a8 8 0 0 1 16 0v4c0 2.8-2.2 5-5 5Z" />
                        <path d="m8 19-2 3" />
                        <path d="m16 19 2 3" />
                    </svg>
                    Tiket Kereta
                </a>
                <a href="/kapal-feri"
                    class="flex gap-2 py-2 px-3 rounded-full bg-sky-500 text-white shadow-md hover:translate-y-[-25%] transition ease-out duration-500 hover:bg-sky-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-sailboat-icon lucide-sailboat">
                        <path d="M22 18H2a4 4 0 0 0 4 4h12a4 4 0 0 0 4-4Z" />
                        <path d="M21 14 10 2 3 14h18Z" />
                        <path d="M10 2v16" />
                    </svg>
                    Tiket Ferry Batamfast
                </a>
                <a href="/kapal-feri-sindo"
                    class="flex gap-2 py-2 px-3 rounded-full bg-sky-500 text-white shadow-md hover:translate-y-[-25%] transition ease-out duration-500 hover:bg-sky-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 2048 2048">
                        <path fill="currentColor"
                            d="M1768 1792h152v128h-216q-12 24-29 47t-38 41t-46 29t-55 11q-41 0-71-9t-53-24t-42-30t-37-31t-39-23t-46-10q-26 0-46 9t-38 23t-36 30t-42 30t-53 23t-73 10q-42 0-72-9t-54-23t-41-30t-37-30t-38-23t-46-10q-26 0-46 9t-38 24t-37 30t-42 31t-54 23t-71 10q-31 0-56-10t-45-29t-37-41t-30-48l-2-3l-214 3v-128h152L0 1487v-157l256-85V768h152l128-256h232V256h384v256h232l128 256h152v477l256 85v157zM896 512h128V384H896zm640 690V896H384v306l576-192z" />
                    </svg>
                    Tiket Ferry Sindo
                </a>
                {{-- 
                <a href="/hotel"
                    class="flex gap-2 py-2 px-3 rounded-full bg-sky-500 text-white shadow-md hover:translate-y-[-25%] transition ease-out duration-500 hover:bg-sky-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-bed-double-icon lucide-bed-double">
                        <path d="M2 20v-8a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v8" />
                        <path d="M4 10V6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v4" />
                        <path d="M12 4v6" />
                        <path d="M2 18h20" />
                    </svg>
                    Booking Hotel
                </a>
                <a href="/bus"
                    class="flex gap-2 py-2 px-3 rounded-full bg-sky-500 text-white shadow-md hover:translate-y-[-25%] transition ease-out duration-500 hover:bg-sky-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-bus-icon lucide-bus">
                        <path d="M8 6v6" />
                        <path d="M15 6v6" />
                        <path d="M2 12h19.6" />
                        <path
                            d="M18 18h3s.5-1.7.8-2.8c.1-.4.2-.8.2-1.2 0-.4-.1-.8-.2-1.2l-1.4-5C20.1 6.8 19.1 6 18 6H4a2 2 0 0 0-2 2v10h3" />
                        <circle cx="7" cy="18" r="2" />
                        <path d="M9 18h5" />
                        <circle cx="16" cy="18" r="2" />
                    </svg>
                    Tiket Bus
                </a>
                <a href="/ppob"
                    class="flex gap-2 py-2 px-3 rounded-full bg-sky-500 text-white shadow-md hover:translate-y-[-25%] transition ease-out duration-500 hover:bg-sky-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-landmark-icon lucide-landmark">
                        <path d="M10 18v-7" />
                        <path
                            d="M11.12 2.198a2 2 0 0 1 1.76.006l7.866 3.847c.476.233.31.949-.22.949H3.474c-.53 0-.695-.716-.22-.949z" />
                        <path d="M14 18v-7" />
                        <path d="M18 18v-7" />
                        <path d="M3 22h18" />
                        <path d="M6 18v-7" />
                    </svg>
                    PPOB
                </a> --}}
            </div>
        </div>

        @if (count($alltour) > 0)
            {{-- destinasi --}}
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
                                                <h1 class="text-sm text-gray-500 font-light">
                                                    {{ Str::limit($at->city, 30) }}</h1>
                                            </div>
                                            @if ($at->discount != null)
                                                <div
                                                    class="border rounded-md  border-green-500 flex justify-center items-center p-2 text-sm  text-green-500 font-bold">
                                                    {{ $at->discount }}%
                                                </div>
                                            @endif
                                        </div>
                                        <div class="flex justify-between pt-2">
                                            <h1 class="text-sm text-gray-500">
                                                {{ 'Rp.' . number_format($at->price_adult, 0, '', '.') . ',-' }}</h1>
                                            <div class="flex justify-center items-center gap-1 text-sm text-gray-500">
                                                <img src="{{ asset('img/star.png') }}" alt=""
                                                    class="w-[20px]">
                                                <span>{{ $at->ratings }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                    <div class="w-full text-center mt-5">
                        <a href="/travel" class="py-2 px-5 bg-sky-500 hover:bg-sky-600 text-white rounded-md">Lihat
                            Selengkapnya</a>
                    </div>
                </div>
            </div>
        @endif

        {{-- why --}}
        <div class="p-10 w-full font-dmsans">
            <h1 class="text-center text-[50px] font-bold">Mengapa Memesan di TiketQ</h1>
            <div class=" flex flex-col lg:flex-row justify-center">
                <div class="my-20 lg:w-[80%] flex flex-wrap justify-center gap-2">
                    <div data-aos="fade-up" data-aos-anchor-placement="top-bottom"
                        class="home-why w-full lg:text-start text-center lg:w-[30%] mb-5 lg:mb-0 overflow-hidden bg-gray-50 rounded-lg px-5 py-10">
                        <div class="flex lg:justify-start justify-center items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-[50px]  text-orange-500 mb-2"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-smile-icon lucide-smile">
                                <circle cx="12" cy="12" r="10" />
                                <path d="M8 14s1.5 2 4 2 4-2 4-2" />
                                <line x1="9" x2="9.01" y1="9" y2="9" />
                                <line x1="15" x2="15.01" y1="9" y2="9" />
                            </svg>
                        </div>
                        <h1 class="text-[16px] my-2">Bantuan dan Dukungan</h1>
                        <h2 class="text-[12px] text-gray-500">Kami dapat membantu Anda mengetahui perubahan rencana
                            perjalanan, penundaan penerbangan, pembatalan, atau keadaan yang tidak terduga.</h2>
                    </div>
                    <div data-aos="fade-up" data-aos-anchor-placement="top-bottom"
                        class="home-why w-full lg:text-start text-center lg:w-[30%] mb-5 lg:mb-0 overflow-hidden bg-gray-50 rounded-lg px-5 py-10">
                        <div class="flex lg:justify-start justify-center items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-[50px]  text-sky-500 mb-2"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-circle-dollar-sign-icon lucide-circle-dollar-sign">
                                <circle cx="12" cy="12" r="10" />
                                <path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8" />
                                <path d="M12 18V6" />
                            </svg>
                        </div>
                        <h1 class="text-[16px] my-2">Transaksi Dijamin Aman</h1>
                        <h2 class="text-[12px] text-gray-500">Keamanan dan privasi transaksi online Anda dilindungi
                            oleh
                            teknologi resmi RapidSSL. Terima konfirmasi instan dan tiket elektronik langsung di email
                            Anda.
                        </h2>
                    </div>
                    <div data-aos="fade-up" data-aos-anchor-placement="top-bottom"
                        class="home-why w-full lg:text-start text-center lg:w-[30%] mb-5 lg:mb-0 overflow-hidden bg-gray-50 rounded-lg px-5 py-10">
                        <div class="flex lg:justify-start justify-center items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-[50px]  text-green-500 mb-2"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-hand-coins-icon lucide-hand-coins">
                                <path d="M11 15h2a2 2 0 1 0 0-4h-3c-.6 0-1.1.2-1.4.6L3 17" />
                                <path
                                    d="m7 21 1.6-1.4c.3-.4.8-.6 1.4-.6h4c1.1 0 2.1-.4 2.8-1.2l4.6-4.4a2 2 0 0 0-2.75-2.91l-4.2 3.9" />
                                <path d="m2 16 6 6" />
                                <circle cx="16" cy="9" r="2.9" />
                                <circle cx="6" cy="5" r="3" />
                            </svg>
                        </div>
                        <h1 class="text-[16px] my-2">Berbagai Opsi Pembayaran</h1>
                        <h2 class="text-[12px] text-gray-500">Transaksi mudah dengan berbagai pilihan pembayaran mulai
                            dari
                            Transfer ATM, Kartu Kredit hingga Internet Banking.</h2>
                    </div>
                </div>
            </div>
        </div>
        {{-- mitra pembayaran --}}
        <div class="p-10 w-full font-dmsans">
            <h1 class="text-center text-[50px] font-bold">Mitra Pembayaran</h1>
            <div class="flex justify-center">
                <div class="lg:my-20 my-10 lg:w-[80%]  grid grid-cols-3">
                    <div data-aos="zoom-out-up"
                        class="home-metode-pembayaran lg:p-10 p-5  flex justify-center items-center border-r border-b border-gray-300">
                        <img src="{{ asset('img/payment/dana.png') }}" alt="" class=" lg:w-[150px]">
                    </div>
                    <div data-aos="zoom-out-up"
                        class="home-metode-pembayaran lg:p-10 p-5 flex justify-center items-center border-b border-gray-300">
                        <img src="{{ asset('img/payment/bca.png') }}" alt="" class=" lg:w-[150px]">
                    </div>
                    <div data-aos="zoom-out-up"
                        class="home-metode-pembayaran lg:p-10 p-5 flex justify-center items-center border-l border-b border-gray-300">
                        <img src="{{ asset('img/payment/bni.png') }}" alt="" class=" lg:w-[150px]">
                    </div>
                    <div data-aos="zoom-out-up"
                        class="home-metode-pembayaran lg:p-10 p-5 flex justify-center items-center border-r border-gray-300">
                        <img src="{{ asset('img/payment/bri.png') }}" alt="" class=" lg:w-[150px]">
                    </div>
                    <div data-aos="zoom-out-up"
                        class="home-metode-pembayaran lg:p-10 p-5 flex justify-center items-center border-t border-gray-300">
                        <img src="{{ asset('img/payment/mandiri.png') }}" alt="" class=" lg:w-[150px]">
                    </div>
                    <div data-aos="zoom-out-up"
                        class="home-metode-pembayaran lg:p-10 p-5 flex justify-center items-center border-l border-gray-300">
                        <img src="{{ asset('img/payment/qris.png') }}" alt="" class=" lg:w-[150px]">
                    </div>
                </div>
            </div>
        </div>

        {{-- faq --}}
        <div class="p-10 w-full font-dmsans overflow-hidden">
            <h1 class="text-[10px] uppercase text-gray-500 font-poppins text-center font-bold">pelajari bagaimana
                memulai
            </h1>
            <h1 class="text-center text-[50px] font-bold">Pertanyaan yang Sering Diajukan</h1>
            <h1 class="text-[10px] uppercase text-gray-500 font-poppins text-center my-2">FAQ - Frequently Asked
                Questions
            </h1>
            <div class="flex justify-center my-10">
                <div class="lg:w-[80%]">
                    <div class="border-t border-gray-300 overflow-hidden mb-5 question-group group">
                        <div class="pt-5 pb-2 cursor-pointer flex justify-between">
                            <h1>Bagaimana cara memesan tiket di TiketQ?</h1>
                            <svg class="transition-all duration-300 ease-out arrow-fq"
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-chevron-right-icon lucide-chevron-right">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                        </div>

                        <div
                            class="transition-all ease-out duration-500  h-0 p-0 overflow-hidden group-[.active]:h-auto bg-gray-100 group-[.active]:p-5 ">
                            <span class="text-sm text-gray-500">Lorem, ipsum dolor sit amet consectetur adipisicing
                                elit...</span>
                        </div>
                    </div>
                    <div class="border-t border-gray-300 overflow-hidden mb-5 question-group group">
                        <div class="pt-5 pb-2 cursor-pointer flex justify-between">
                            <h1>Apakah transaksi di TiketQ aman?</h1>
                            <svg class="transition-all duration-300 ease-out arrow-fq"
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-chevron-right-icon lucide-chevron-right">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                        </div>

                        <div
                            class="transition-all ease-out duration-500  h-0 p-0 overflow-hidden group-[.active]:h-auto bg-gray-100 group-[.active]:p-5 ">
                            <span class="text-sm text-gray-500">Ya, transaksi di TiketQ dijamin aman. Keamanan dan
                                privasi
                                transaksi online Anda dilindungi oleh teknologi resmi RapidSSL. Anda akan menerima
                                konfirmasi instan dan tiket elektronik langsung di email Anda.</span>
                        </div>
                    </div>
                    <div class="border-t border-gray-300 overflow-hidden mb-5 question-group group">
                        <div class="pt-5 pb-2 cursor-pointer flex justify-between">
                            <h1>Apa saja metode pembayaran yang tersedia di TiketQ?</h1>
                            <svg class="transition-all duration-300 ease-out arrow-fq"
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-chevron-right-icon lucide-chevron-right">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                        </div>

                        <div
                            class="transition-all ease-out duration-500  h-0 p-0 overflow-hidden group-[.active]:h-auto bg-gray-100 group-[.active]:p-5 ">
                            <span class="text-sm text-gray-500">Lorem ipsum dolor sit amet consectetur adipisicing
                                elit.
                                Velit consequatur quod excepturi neque aut amet facilis beatae accusamus ratione!
                                Non?.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-client-layout>
