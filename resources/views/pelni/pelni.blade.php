<x-client-layout>
     <x-slot:title>Test</x-slot:title>
    <div class="w-full min-h-screen  lg:h-[800px]  relative  font-dmsans">
        <div class="absolute z-[-1] w-full h-full ">
            <img src="{{ asset('img/pelni/pelni-besar-2.png') }}" alt="" class="w-full h-full object-cover ">
        </div>
        <div class="flex flex-col pb-10  lg:p-0 h-full items-center pt-[120px]">
            <div class="text-center px-5 py-10  lg:mb-0 w-full h-full flex flex-col justify-center items-center">
                <h1
                    class="text-5xl mb-2 lg:text-6xl font-bold text-white text-shadow-2xs text-shadow-gray-500 capitalize">
                    Berlayar dengan pelni kebanggan indonesia</h1>
                <h2 class="text-sm lg:text-lg text-white text-shadow-2xs text-shadow-gray-500 ">Dapatkan tiket kapal laut
                    Pelni dengan mudah. Rasakan pengalaman menyusuri kepulauan Indonesia bersama transportasi laut yang
                    terpercaya.</h2>
            </div>

            <div
                class="bg-white lg:h-[144px] lg:absolute bottom-[10%]  flex rounded-3xl   max-w-[90%] px-10 shadow-xl py-8 font-poppins flex-wrap items-center gap-2 justify-between  mx-auto">
                <!-- DARI -->
                <div class="flex flex-col ">
                    <label class="mb-3 text-xs font-semibold text-gray-400 uppercase ">Dari</label>
                    <div class="relative">
                        <select
                            class="border hover:cursor-pointer  border-gray-200 rounded-xl px-4 py-2 pr-10 w-full text-gray-700 appearance-none focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option>Bandara</option>
                            <!-- Tambahkan pilihan lain di sini -->
                        </select>
                        <div class="absolute  inset-y-0 right-3 flex items-center pointer-events-none">
                            <div class="p-1 border-2 border-gray-400 rounded-full">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TUJUAN -->
                <div class="flex flex-col">
                    <label class="mb-3 text-xs font-semibold text-gray-400 uppercase ">Tujuan</label>
                    <div class="relative">
                        <select
                            class="border hover:cursor-pointer border-gray-200 rounded-xl px-4 py-2 pr-10 w-full text-gray-700 appearance-none focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option>Bandara</option>
                        </select>
                        <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none">
                            <div class="p-1 border-2 border-gray-400 rounded-full">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TANGGAL -->
                <div class="flex flex-col">
                    <label class="mb-3 text-xs font-semibold text-gray-400 uppercase ">Tanggal
                        Keberangkatan</label>
                    <div class="relative">
                        <input type="date" value="2025-01-01"
                            class="border border-gray-200 rounded-xl px-4 py-2 w-48  focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <!-- DEWASA -->
                <div class="flex flex-col ">
                    <label class="mb-3 text-xs font-semibold text-gray-400 uppercase ">Dewasa</label>
                    <div class="relative ">
                        <input type="number" min="0" name="" id=""
                            class=" border-gray-200 py-2 px-1 focus:outline-none border rounded-lg max-w-[100px] text-gray-700 ">
                    </div>
                </div>
                <!-- BAYI -->
                <div class="flex flex-col ">
                    <label class="mb-3 text-xs font-semibold text-gray-400 uppercase ">Bayi</label>
                    <div class="relative ">
                        <input type="number" min="0" name="" id=""
                            class=" border-gray-200 py-2 px-1 focus:outline-none border rounded-lg max-w-[100px] text-gray-700 ">
                    </div>
                </div>

                <!-- DARI -->
                <div class="flex flex-col ">
                    <label class="mb-3 text-xs font-semibold text-gray-400 uppercase ">Jenis Kelamin</label>
                    <div class="relative">
                        <select
                            class="border hover:cursor-pointer  border-gray-200 rounded-xl px-4 py-2 pr-10 w-full text-gray-700 appearance-none focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option>LAKI-LAKI</option>
                            <!-- Tambahkan pilihan lain di sini -->
                        </select>
                        <div class="absolute  inset-y-0 right-3 flex items-center pointer-events-none">
                            <div class="p-1 border-2 border-gray-400 rounded-full">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TOMBOL CARI -->
                <div class="mt-6 sm:mt-0">
                    <button class="bg-blue-600 hover:cursor-pointer hover:bg-blue-700 text-white rounded-full p-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-client-layout>
