<x-client-layout>
     <x-slot:title>Test</x-slot:title>
    <div class="w-full min-h-screen  lg:h-[800px]  relative  font-dmsans">
        <div class="absolute z-[-1] w-full h-full ">
            <img src="{{ asset('img/hotel/hotel.png') }}" alt="" class="w-full h-full object-cover ">
        </div>
        <div class="flex flex-col pb-10  lg:p-0 h-full items-center pt-[120px]">
            <div class="text-center px-5 py-10  lg:mb-0 w-full h-full flex flex-col justify-center items-center">
                <h1 class="text-5xl mb-2 lg:text-6xl font-bold text-white text-shadow-2xs text-shadow-gray-500 capitalize">Nikmat sore hari di hotel mewah kami</h1>
                <h2 class="text-sm lg:text-lg text-white text-shadow-2xs text-shadow-gray-500 ">Booking hotel bintang 1 hingga 5 dengan harga terbaik. Tersedia ribuan pilihan akomodasi yang nyaman dan sesuai kebutuhan Anda di seluruh Indonesia.</h2>
            </div>

            <div
                class="bg-white lg:h-[144px] lg:absolute bottom-[10%]  flex rounded-3xl w-[80%]   px-10 shadow-xl py-8 font-poppins flex-wrap items-center gap-2 justify-between max-w-5xl mx-auto">
                <!-- DARI -->
                <div class="flex flex-col ">
                    <label class="mb-3 text-xs font-semibold text-gray-400 uppercase ">Dari</label>
                    <div class="relative">
                        <select
                            class="border hover:cursor-pointer  border-gray-200 rounded-xl px-4 py-2 pr-10 w-40 text-gray-700 appearance-none focus:outline-none focus:ring-2 focus:ring-sky-500">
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
                            class="border hover:cursor-pointer border-gray-200 rounded-xl px-4 py-2 pr-10 w-40 text-gray-700 appearance-none focus:outline-none focus:ring-2 focus:ring-sky-500">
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
                            class="border border-gray-200 rounded-xl px-4 py-2 w-48 text-gray-700 focus:outline-none focus:ring-2 focus:ring-sky-500">
                    </div>
                </div>

                <!-- KELAS -->
                <div class="flex flex-col ">
                    <label class="mb-3 text-xs font-semibold text-gray-400 uppercase ">Atur Kelas</label>
                    <div class="relative ">
                        <select
                            class="border hover:cursor-pointer border-gray-200 rounded-xl px-4 py-2 pr-10 w-40 text-gray-700 appearance-none focus:outline-none focus:ring-2 focus:ring-sky-500">
                            <option>Ekonomi</option>
                            <option>Bisnis</option>
                            <option>First Class</option>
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

                <!-- TOMBOL CARI -->
                <div class="mt-6 sm:mt-0">
                    <button class="bg-sky-600 hover:bg-sky-700 text-white rounded-full p-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-client-layout>
