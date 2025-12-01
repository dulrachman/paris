<x-client-layout>

    <x-slot:title>{{ $title }}</x-slot:title>

    {{-- modal pencarian stasiun --}}
    <div
        class="modal-pencarian-stasiun w-full h-screen hidden justify-center items-center fixed z-[99] font-dmsans backdrop-blur-sm">
        <div
            class="container-pencarian-stasiun bg-white lg:w-[40%] md:w-[50%] sm:w-[70%] w-[90%]   rounded-sm overflow-hidden text-sm shadow-md">
            <div class="w-full px-5 py-3 border-b border-gray-300  text-black   flex gap-2 items-center ">
                <span class="w-[20px]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-full" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-train-front-icon lucide-train-front">
                        <path d="M8 3.1V7a4 4 0 0 0 8 0V3.1" />
                        <path d="m9 15-1-1" />
                        <path d="m15 15 1-1" />
                        <path d="M9 19c-2.8 0-5-2.2-5-5v-4a8 8 0 0 1 16 0v4c0 2.8-2.2 5-5 5Z" />
                        <path d="m8 19-2 3" />
                        <path d="m16 19 2 3" />
                    </svg>
                </span>
                <h1>Cari Stasiun</h1>
            </div>
            <div class="w-full px-5 my-3 ">
                <input type="text"
                    class="input-cari-stasiun py-2 px-5 focus:outline-none border border-gray-300 w-full rounded-full"
                    placeholder="Masukkan nama stasiun atau kota">
            </div>
            <div class="w-full ">
                <div class=" bg-gray-200  px-5 py-3 flex gap-2 items-center">
                    <span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-locate-fixed-icon lucide-locate-fixed">
                            <line x1="2" x2="5" y1="12" y2="12" />
                            <line x1="19" x2="22" y1="12" y2="12" />
                            <line x1="12" x2="12" y1="2" y2="5" />
                            <line x1="12" x2="12" y1="19" y2="22" />
                            <circle cx="12" cy="12" r="7" />
                            <circle cx="12" cy="12" r="3" />
                        </svg></span>
                    <span>List Stasiun Berdasarkan Pencarian</span>
                </div>
                <div class="container-list-stasiun w-full max-h-[300px] overflow-y-scroll">



                </div>
            </div>
        </div>
    </div>

    {{-- modal jumlah penumpang --}}
    <div class="modal-jumlah-penumpang-kereta w-full fixed z-[99] h-screen hidden justify-center items-center font-dmsans text-sm  backdrop-blur-sm">
        <div class="container-jumlah-penumpang-kereta transition-all duration-300 ease-out lg:w-[30%] md:w-[50%] sm:w-[80%] w-[90%] bg-white  rounded-xs overflow-hidden opacity-0">
            <div class="w-full px-5 py-3  border-b border-gray-300 flex items-center gap-2">
                <span><svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-users-icon lucide-users">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <path d="M16 3.128a4 4 0 0 1 0 7.744" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                        <circle cx="9" cy="7" r="4" />
                    </svg></span>
                <span>Jumlah Penumpang</span>
            </div>
            <div class="flex items-center px-5 py-3 border-b border-gray-300">
                <div class=" items-center w-[50%]">
                    <h1 class="text-sm">Dewasa</h1>
                    <h2 class="text-[12px] text-gray-500">umur 18+ Tahun</h2>
                </div>
                <div class="flex items-center justify-between w-[50%]">
                    <span
                        class="bg-sky-500 px-5 py-2 text-white cursor-pointer tombol-kurangi-penumpang-kereta-api-dewasa">-</span>
                    <span class="indikator-jumlah-penumpang-kereta-dewasa">0</span>
                    <span
                        class="bg-sky-500 px-5 py-2 text-white cursor-pointer tombol-tambah-penumpang-kereta-api-dewasa">+</span>
                </div>
            </div>
            <div class="flex items-center px-5 py-3 border-b border-gray-300">
                <div class=" items-center w-[50%]">
                    <h1 class="text-sm">Anak</h1>
                    <h2 class="text-[12px] text-gray-500">umur 11-17 Tahun</h2>
                </div>
                <div class="flex items-center justify-between w-[50%]">
                    <span
                        class="bg-sky-500 px-5 py-2 text-white cursor-pointer tombol-kurangi-penumpang-kereta-api-anak">-</span>
                    <span class="indikator-jumlah-penumpang-kereta-anak">0</span>
                    <span
                        class="bg-sky-500 px-5 py-2 text-white cursor-pointer tombol-tambah-penumpang-kereta-api-anak">+</span>
                </div>
            </div>
            <div class="flex items-center px-5 py-3 border-b border-gray-300">
                <div class=" items-center w-[50%]">
                    <h1 class="text-sm">Balita</h1>
                    <h2 class="text-[12px] text-gray-500">umur 0 - 2 Tahun</h2>
                </div>
                <div class="flex items-center justify-between w-[50%]">
                    <span
                        class="bg-sky-500 px-5 py-2 text-white cursor-pointer tombol-kurangi-penumpang-kereta-api-balita">-</span>
                    <span class="indikator-jumlah-penumpang-kereta-balita">0</span>
                    <span
                        class="bg-sky-500 px-5 py-2 text-white cursor-pointer tombol-tambah-penumpang-kereta-api-balita">+</span>
                </div>
            </div>
        </div>
    </div>

    <div class="w-full h-[650px]  lg:h-[500px]     relative  font-dmsans">
        <div class="absolute -z-[1] w-full h-full ">
            <img src="{{ asset('img/kereta-api/whoosh2.png') }}" alt="" class="w-full h-full object-cover ">
        </div>
        <div class=" z-[2] bg-black/20 flex flex-col lg:justify-center justify-start   lg:p-0 h-full items-center pt-[120px]">
            <div data-aos="fade-up" data-aos-delay="200"
                class="text-center  px-5 py-10  lg:mb-0 w-full  flex flex-col  justify-center items-center">
                <h1
                    class="text-5xl mb-2 lg:text-6xl font-bold text-white text-shadow-md text-shadow-gray-500 capitalize">
                    Perjalanan cepat dengan Whoosh</h1>
                <h2 class="text-sm lg:text-lg text-white text-shadow-md text-shadow-gray-500 ">Pesan tiket kereta cepat
                    atau reguler ke seluruh Indonesia. Nikmati perjalanan darat yang aman, hemat, dan tepat waktu
                    bersama layanan kami.</h2>
            </div>

            <form action="/kereta-api/kereta-api-tersedia" method="GET"
                class="bg-white  absolute bottom-0 translate-y-[40%] lg:translate-y-[50%] left-[50%] -translate-x-1/2  flex lg:rounded-full rounded-sm lg:mx-none px-5 py-5   lg:px-10 lg:py-7 text-[12px] shadow-xl  font-poppins md:flex-nowrap flex-wrap items-center gap-2 justify-between lg:w-auto w-[95%] ">
                <!-- DARI -->
                <div class="flex flex-col w-full lg:w-auto ">
                    <input type="hidden" name="stasiun_asal" class="input-stasiun-asal">
                    <label class="mb-3 text-xs font-semibold text-gray-400 uppercase ">Dari</label>
                    <div class="relative group tombol-trigger-modal-stasiun" data-tombol="stasiun-asal">
                        <div
                            class="px-4 py-2 border transition-all duration-200 border-gray-200 rounded-full pr-15 whitespace-nowrap cursor-pointer group-hover:bg-sky-500 group-hover:text-white ">
                           
                            <p> Pilih Stasiun Keberangkatan</p>
                        </div>
                        <div
                            class="absolute transition-all duration-200 inset-y-0 right-3 flex items-center pointer-events-none ">
                            <div class="p-1 border-2 border-gray-400 rounded-full group-hover:border-white ">
                                <svg class="w-4 h-4 text-gray-400 group-hover:text-white" fill="none"
                                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TUJUAN -->
                <div class="flex flex-col w-full lg:w-auto ">
                    <label class="mb-3 text-xs font-semibold text-gray-400 uppercase ">Dari</label>
                    <input type="hidden" name="stasiun_tujuan" class="input-stasiun-tujuan">
                    <div class="relative group tombol-trigger-modal-stasiun " data-tombol="stasiun-tujuan">
                        <div
                            class="px-4 py-2 border transition-all duration-200 border-gray-200 rounded-full whitespace-nowrap pr-15 cursor-pointer group-hover:bg-sky-500 group-hover:text-white ">
                           
                            <p> Pilih Stasiun Tujuan</p>
                        </div>
                        <div
                            class="absolute transition-all duration-200 inset-y-0 right-3 flex items-center pointer-events-none ">
                            <div class="p-1 border-2 border-gray-400 rounded-full group-hover:border-white ">
                                <svg class="w-4 h-4 text-gray-400 group-hover:text-white" fill="none"
                                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TANGGAL -->
                <div class="flex flex-col lg:w-auto w-full">
                    <label class="mb-3 text-xs font-semibold text-gray-400 uppercase whitespace-nowrap ">Tanggal
                        Keberangkatan</label>
                    <div class="relative w-full lg:w-auto">
                        <input type="date" name="tanggal"
                            class="w-full border border-gray-200 rounded-xl px-4 py-2  text-gray-700 focus:outline-none focus:ring-2 focus:ring-sky-500">
                    </div>
                </div>

                {{-- JUMLAH PENUMPANG --}}
                <div class="flex flex-col w-full lg:w-auto">
                    <input type="hidden" class="input-jumlah-penumpang-kereta-dewasa" name="dewasa" value="0">
                    <input type="hidden" class="input-jumlah-penumpang-kereta-anak" name="anak" value="0">
                    <input type="hidden" class="input-jumlah-penumpang-kereta-balita" name="balita" value="0">
                    <label class="mb-3 text-xs font-semibold text-gray-400 uppercase ">Dari</label>
                    
                    <div class="relative group tombol-penumpang-kereta ">
                        <div
                            class="px-4 py-2 border transition-all duration-200 border-gray-200 rounded-full pr-15 whitespace-nowrap cursor-pointer group-hover:bg-sky-500 group-hover:text-white ">
                            <input type="hidden">
                            <p> Pilih Jumlah Penumpang</p>
                        </div>
                        <div
                            class="absolute transition-all duration-200 inset-y-0 right-3 flex items-center pointer-events-none ">
                            <div class="p-1 border-2 border-gray-400 rounded-full group-hover:border-white ">
                                <svg class="w-4 h-4 text-gray-400 group-hover:text-white" fill="none"
                                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TOMBOL CARI -->
                <div class="mt-6 sm:mt-0 lg:w-auto w-full">
                    <button class="bg-sky-500 hover:cursor-pointer hover:bg-sky-700 text-white rounded-full p-3 flex w-full items-center justify-center gap-2">
                        <span class="lg:hidden">Cari Kereta Api</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{ $slot }}
</x-client-layout>
