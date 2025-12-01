<x-client-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div id="container-modal-pilih-pelabuhan-sindo"
        class="w-full h-screen hidden items-center justify-center fixed z-[2] text-sm font-dmsans backdrop-blur-sm">
        <div id="modal-pilih-pelabuhan-sindo" class=" w-[90%] lg:w-[50%] shadow-lg rounded-md bg-white ">
            <div class="p-3 flex gap-5 items-center border-b border-gray-300">
                <span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24">
                        <path fill="currentColor"
                            d="M6 6h12v3.96L12 8L6 9.96M3.94 19H4c1.6 0 3-.88 4-2c1 1.12 2.4 2 4 2s3-.88 4-2c1 1.12 2.4 2 4 2h.05l1.9-6.69c.08-.25.05-.53-.06-.77c-.13-.24-.34-.42-.6-.5L20 10.62V6a2 2 0 0 0-2-2h-3V1H9v3H6a2 2 0 0 0-2 2v4.62l-1.29.42c-.26.08-.47.26-.6.5c-.11.24-.14.52-.06.77M20 21c-1.39 0-2.78-.47-4-1.33c-2.44 1.71-5.56 1.71-8 0C6.78 20.53 5.39 21 4 21H2v2h2c1.37 0 2.74-.35 4-1c2.5 1.3 5.5 1.3 8 0c1.26.65 2.62 1 4 1h2v-2z" />
                    </svg>
                </span>
                <span>
                    Cari nama pelabuhan
                </span>
            </div>
            <div class="p-3">
                <input type="text" autofocus
                    class="input-keyword-nama-rute-sindo px-5 py-1 w-full focus:outline-none rounded-full border border-gray-300 "
                    placeholder="Masukkan nama pelabuhan">
            </div>
            <div class="bg-gray-300 p-3  flex gap-3 items-center">
                <span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 512 512">
                        <path fill="currentColor"
                            d="M256 15.99c-8.8 0-16 14.33-16 32c0 8.47 1.7 16.59 4.7 22.57c-4.7.21-9 1.16-13.7 2.43v15.85c17.1-2.42 34.1-2.31 50 0V72.99c-4.5-1.35-9.4-2.11-13.7-2.43c3-5.98 4.7-14.1 4.7-22.57c0-17.67-7.2-32-16-32M86.23 86.28c-6.25 6.25-1.19 21.42 11.3 33.92c6.07 6 12.97 10.6 19.37 12.7c-3.2 3.5-5.6 7.2-8 11.4l11.3 11.2c9.9-13.4 21.9-25.4 35.3-35.3l-11.2-11.3c-4.2 2.2-8 5.2-11.4 8c-2.1-6.4-6.7-13.3-12.7-19.3c-8-6.21-24.55-20.4-33.97-11.32m305.57 11.3c-6 6.02-10.6 12.92-12.7 19.32c-3.5-3.2-7.2-5.6-11.4-8l-11.2 11.3c13.4 9.9 25.4 21.9 35.3 35.3l11.3-11.2c-2.2-4.2-5.2-8-8-11.4c6.3-2.2 13.2-6.7 19.2-12.7c12.5-12.5 17.6-27.69 11.3-33.93c-9.9-7.87-28 5.62-33.8 11.31m-142.3 7.52c-36.8 1.6-70.2 16.3-95.6 39.6c-3.3 3.1-6.6 6.3-9.2 9.2c-23.3 25.4-38 58.8-39.6 95.7c0 4.5-.2 9.1.1 13c1.5 36.8 16.2 70.2 39.5 95.6c3.1 3.2 6.4 6.5 9.2 9.2c25.4 23.2 58.8 37.9 95.6 39.5h.2c4.1.2 8.7 0 12.8 0c36.8-1.6 70.2-16.3 95.6-39.6c3.3-3.1 6.6-6.3 9.2-9.2c23.3-25.4 38-58.8 39.6-95.6v-.2c.2-4.2 0-8.7 0-12.8c-1.6-36.8-16.3-70.2-39.6-95.6c-3.1-3.3-6.3-6.6-9.2-9.2c-25.4-23.3-58.8-38-95.6-39.6c-4.5-.2-9.1 0-13 0m6.5 10.7c4.4 0 8 3.6 8 8s-3.6 8-8 8s-8-3.6-8-8s3.6-8 8-8m6.9 28.4c25.7 1.6 49.1 11.8 67.3 27.9c3.4 3.1 6.7 6.3 9.7 9.7c16.1 18.2 26.3 41.6 27.9 67.4c.4 4.6 0 9.2 0 13.7c-1.6 25.7-11.8 49.1-27.9 67.3c-3.1 3.4-6.3 6.7-9.7 9.7c-18.2 16.1-41.6 26.3-67.4 27.9c-4.6.1-9.2.4-13.7 0c-25.7-1.6-49.1-11.8-67.2-27.9h-.1c-3.4-3-6.6-6.3-9.6-9.7c-16.1-18.1-26.4-41.5-28-67.3c-.1-4.6-.4-9.1 0-13.6c.5-25.8 13.3-50.5 27.9-67.5c3.1-3.4 6.3-6.7 9.7-9.7c18.2-16.1 41.6-26.3 67.4-27.9c4.6-.4 9.2 0 13.7 0m-94.8 12.6c3.1 3.1 3.1 8.2 0 11.3s-8.2 3.1-11.3 0s-3.1-8.2 0-11.3c3.5-2.9 8.2-2.9 11.3 0m187.1 0c3.1 3.1 3.1 8.2 0 11.3s-8.2 3.1-11.3 0s-3.1-8.2 0-11.3c3.5-2.9 8.2-2.9 11.3 0M240 163.3v8.7c2.5 3.2 4.4 5.5 7.8 6.8c-.7 12.4-1.6 25.1-2.8 37.7c7.4-1.9 15.2-2 22.1.1c-1.2-12.7-2.2-25.4-2.9-37.9c7.9-2.1 7.8-8.6 7.8-15.4c-11-1.7-21.8-1.6-32 0m-38.3 15.8c-8.7 6.2-16.4 13.9-22.6 22.6l6.2 6.2c4 .5 7 .8 10.3-.7c8.3 9.3 16.6 18.9 24.7 28.7c3.7-6.5 9.1-11.9 15.7-15.6c-9.9-8.1-19.5-16.4-28.8-24.7c1.8-3.1 1.3-6.7.7-10.3zm108.6 0l-6.2 6.2c-.7 4-.8 6.9.6 10.3c-9.2 8.3-18.9 16.6-28.7 24.7c6.5 3.7 11.9 9.1 15.6 15.7c8.1-9.9 16.5-19.5 24.7-28.8c3.2 1.7 6.7 1.3 10.3.7l6.2-6.2c-6.2-8.7-13.8-16.4-22.5-22.6M423.1 231c2.5 17.1 2.3 34.1 0 50H439c1.5-4.5 2-9.4 2.3-13.7c6 3 14.2 4.7 22.7 4.7c17.7 0 32-7.2 32-16s-14.3-16-32-16c-8.5 0-16.7 1.7-22.7 4.7c-.1-4.7-1-9-2.3-13.7zm-350.07.1c-1.35 4.5-2.11 9.2-2.4 13.6c-6.02-3-14.15-4.6-22.6-4.6c-17.67 0-32 7.2-32 16s14.33 16 32 16c8.48 0 16.61-1.7 22.6-4.7c.15 4.7 1.12 9 2.4 13.7h15.8c-2.38-17.1-2.5-34.1 0-50zM256 233c-12.9 0-23 10.2-23 23s10.1 23 23 23c12.8 0 23-10.2 23-23s-10.2-23-23-23m84 7c-3.2 2.5-5.5 4.4-6.8 7.8c-12.4-.7-25.1-1.6-37.7-2.8c1.9 7.5 1.9 15.2 0 22.1c12.6-1.2 25.2-2.2 37.7-2.9c1 3.5 3.8 5.7 6.8 7.8h8.7c1.7-11 1.6-21.8 0-32zm-176.7.1c-1.7 10.9-1.5 21.8 0 32h8.7c3.1-2.5 5.6-4.3 6.7-7.8c12.5.6 25.1 1.6 37.8 2.8c-2-7.5-2-15.2-.1-22.1c-12.6 1.2-25.3 2.1-37.7 2.8c-.9-3.5-3.8-5.7-6.7-7.7zm224.9 7.9c4.4 0 8 3.6 8 8s-3.6 8-8 8s-8-3.6-8-8s3.6-8 8-8m-264.4.1c4.4 0 8 3.6 8 8s-3.6 8-8 8s-8-3.6-8-8s3.6-8 8-8m167.9 28c-3.7 6.5-9.1 11.9-15.7 15.6c9.9 8.1 19.5 16.4 28.8 24.7c-1.8 3.1-1.3 6.7-.7 10.3l6.2 6.2c8.7-6.2 16.4-13.9 22.6-22.6l-6.2-6.2c-4-.5-7-.8-10.3.7c-8.3-9.3-16.6-18.9-24.7-28.7m-71.4 0c-8.1 9.8-16.4 19.4-24.7 28.7c-3.1-1.8-6.7-1.3-10.2-.7l-6.3 6.2c6.2 8.8 13.9 16.5 22.7 22.6l6.2-6.2c.5-4 .8-7-.7-10.3c9.3-8.3 18.9-16.6 28.7-24.7c-6.5-3.7-12-9.1-15.7-15.6m24.6 19.3c1.2 12.7 2.2 25.4 2.9 37.9c-3.5.8-5.8 3.8-7.8 6.7v8.7c11 1.7 21.8 1.6 32 0V340c-2.5-3.2-4.4-5.5-7.8-6.8c.7-12.4 1.6-25.1 2.8-37.7c-7.7 1.3-15.8 1.7-22.1-.1m-76.7 48.5c3.1 3.1 3.1 8.2 0 11.3s-8.2 3.1-11.3 0s-3.1-8.2 0-11.3c3.5-3 8.2-3 11.3 0m187 0c3.1 3.1 3.1 8.2 0 11.3s-8.2 3.1-11.3 0s-3.1-8.2 0-11.3c3.5-3 8.3-3 11.3 0m36.6 12.6c-9.9 13.4-21.9 25.4-35.3 35.3l11.2 11.3c4.2-2.2 8-5.2 11.4-8c2.1 6.4 6.7 13.3 12.7 19.3c12.5 12.5 27.6 17.5 33.9 11.3c6.2-6.3 1.2-21.4-11.3-33.9c-6-6-12.9-10.6-19.3-12.7c3.2-3.5 5.6-7.2 8-11.4zm-271.6 0L109 367.7c2.3 4.1 5.1 8.2 8 11.4c-6.4 2.1-13.3 6.7-19.37 12.7c-12.47 12.5-17.52 27.6-11.3 33.9c6.24 6.3 21.47 1.2 33.97-11.3c6-6 10.6-12.9 12.7-19.3c3.5 3.2 7.2 5.6 11.4 8l11.2-11.2c-13.5-10-25.4-21.9-35.4-35.4M256 380.2c4.4 0 8 3.6 8 8s-3.6 8-8 8s-8-3.6-8-8s3.6-8 8-8m-25 43V439c4.5 1.4 9.4 2.1 13.7 2.4c-3 6-4.7 14.1-4.7 22.6c0 17.7 7.2 32 16 32s16-14.3 16-32c0-8.5-1.7-16.6-4.7-22.6c4.7-.2 9-1.1 13.7-2.4v-15.9c-17.1 2.5-34.1 2.4-50 .1" />
                    </svg>
                </span>
                <h1>List Pelabuhan berdasarkan hasil pencarian</h1>
            </div>

            <div class="container-list-rute-sindo max-h-[300px] overflow-y-scroll">

            </div>
            {{-- <div class="flex justify-center items-center  h-[200px]">
                <h1 class="text-gray-500">Data tidak ditemukan</h1>
            </div> --}}
        </div>
    </div>

    <div id="container-modal-pilih-jumlah-penumpang-sindo"
        class="w-full h-screen hidden items-center justify-center fixed z-[2] text-sm font-dmsans backdrop-blur-sm">
        <div id="modal-pilih-jumlah-penumpang-sindo" class=" w-[90%] lg:w-[40%] shadow-lg rounded-md bg-white ">
            <div class="p-3 flex gap-5 items-center border-b border-gray-300  ">

                <span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 16 16">
                        <path fill="currentColor"
                            d="M9.5 7.5a1.5 1.5 0 1 1-3.001-.001A1.5 1.5 0 0 1 9.5 7.5M14.27 4h-2.54A1.73 1.73 0 0 0 10 5.73V9a1 1 0 0 0 1 1v6h4v-6a1 1 0 0 0 1-1V5.73A1.73 1.73 0 0 0 14.27 4" />
                        <path fill="currentColor"
                            d="M15 2a2 2 0 1 1-3.999.001A2 2 0 0 1 15 2M4.27 5H1.73a1.73 1.73 0 1 0 .001 3.461A1.73 1.73 0 0 0 1.73 5A1.73 1.73 0 0 0 0 6.73V9a1 1 0 0 0 1 1l-1 3h1v3h4v-3h1l-1-3a1 1 0 0 0 1-1V6.73A1.73 1.73 0 0 0 4.27 5" />
                        <path fill="currentColor"
                            d="M5 3a2 2 0 1 1-3.999.001A2 2 0 0 1 5 3m2 10v3h2v-3a1 1 0 0 0 1-1v-1.54A1.46 1.46 0 0 0 8.54 9H7.46A1.46 1.46 0 0 0 6 10.46V12a1 1 0 0 0 1 1" />
                    </svg>
                </span>
                <span>
                    Sesuaikan Jumlah Penumpang
                </span>
            </div>
            <div class="p-3">
                <div class="flex justify-between mb-5">
                    <div class="flex gap-5 items-center w-[50%]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 20 20">
                            <path fill="currentColor"
                                d="M10 2a4 4 0 1 0 0 8a4 4 0 0 0 0-8m-4.991 9A2 2 0 0 0 3 13c0 1.691.833 2.966 2.135 3.797C6.417 17.614 8.145 18 10 18s3.583-.386 4.865-1.203C16.167 15.967 17 14.69 17 13a2 2 0 0 0-2-2z" />
                        </svg>
                        <span>Dewasa</span>
                    </div>
                    <div class="w-[50%] flex justify-between">
                        <div id="tombol-kurang-jumlah-penumpang-kapal-dewasa-sindo"
                            class="py-1 px-5 bg-gray-500 hover:bg-gray-700 text-white cursor-pointer">-</div>
                        <div id="indikator-jumlah-penumpang-kapal-dewasa-sindo" class="py-1 px-5">0</div>
                        <div id="tombol-tambah-jumlah-penumpang-kapal-dewasa-sindo"
                            class="py-1 px-5 bg-gray-500 hover:bg-gray-700 text-white cursor-pointer">+</div>
                    </div>
                </div>
                <div class="flex justify-between mb-5">
                    <div class="flex gap-5 items-center w-[50%]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 20 20">
                            <path fill="currentColor"
                                d="M10 2a4 4 0 1 0 0 8a4 4 0 0 0 0-8m-4.991 9A2 2 0 0 0 3 13c0 1.691.833 2.966 2.135 3.797C6.417 17.614 8.145 18 10 18s3.583-.386 4.865-1.203C16.167 15.967 17 14.69 17 13a2 2 0 0 0-2-2z" />
                        </svg>
                        <span>Anak</span>
                    </div>
                    <div class="w-[50%] flex justify-between">
                        <div id="tombol-kurang-jumlah-penumpang-kapal-anak-sindo"
                            class="py-1 px-5 bg-gray-500 hover:bg-gray-700 text-white cursor-pointer">-</div>
                        <div id="indikator-jumlah-penumpang-kapal-anak-sindo" class="py-1 px-5">0</div>
                        <div id="tombol-tambah-jumlah-penumpang-kapal-anak-sindo"
                            class="py-1 px-5 bg-gray-500 hover:bg-gray-700 text-white cursor-pointer">+</div>
                    </div>
                </div>
                <div class="flex justify-between mb-5">
                    <div class="flex gap-5 items-center w-[50%]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 20 20">
                            <path fill="currentColor"
                                d="M10 2a4 4 0 1 0 0 8a4 4 0 0 0 0-8m-4.991 9A2 2 0 0 0 3 13c0 1.691.833 2.966 2.135 3.797C6.417 17.614 8.145 18 10 18s3.583-.386 4.865-1.203C16.167 15.967 17 14.69 17 13a2 2 0 0 0-2-2z" />
                        </svg>
                        <span>Balita</span>
                    </div>
                    <div class="w-[50%] flex justify-between">
                        <div id="tombol-kurang-jumlah-penumpang-kapal-balita-sindo"
                            class="py-1 px-5 bg-gray-500 hover:bg-gray-700 text-white cursor-pointer">-</div>
                        <div id="indikator-jumlah-penumpang-kapal-balita-sindo" class="py-1 px-5">0</div>
                        <div id="tombol-tambah-jumlah-penumpang-kapal-balita-sindo"
                            class="py-1 px-5 bg-gray-500 hover:bg-gray-700 text-white cursor-pointer">+</div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="w-full h-[650px]  lg:h-[500px]     relative  font-dmsans">
        <div class="absolute -z-[1] w-full h-full ">
            <img src="{{ asset('img/feri-sindo/feri.jpg') }}" alt="" class="w-full h-full object-cover ">
        </div>
        <div
            class=" z-[2] flex flex-col lg:justify-center justify-start  bg-black/20 lg:p-0 h-full items-center pt-[120px]">
            <div data-aos="fade-up" data-aos-delay="200"
                class="text-center  px-5 py-10  lg:mb-0 w-full  flex flex-col  justify-center items-center">
                <h1
                    class="text-5xl mb-2 text-shadow-md lg:text-6xl font-bold text-white  text-shadow-gray-500 capitalize">
                    Perjalanan cepat dengan kapal feri sindo</h1>
                <h2 class="text-sm lg:text-lg text-white text-shadow-md text-shadow-gray-500 ">Pesan tiket kapal feri
                    Sindo
                    tanpa ribet,nikmati perjalanan laut anda dengan nyaman dan aman.</h2>


                <div class="my-2 flex gap-2 ">
                    <div
                        class="tombol-hide-pp-sindo flex items-center gap-2 py-2 cursor-pointer px-5 rounded-md ring-sky-500 text-sky-500 bg-white  hover:bg-sky-700 hover:text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24">
                            <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="1.5" d="M4.5 12h15m0 0l-5.625-6m5.625 6l-5.625 6" />
                        </svg>
                        <span>Pergi</span>
                    </div>

                    <div
                        class="tombol-pp-sindo flex items-center gap-2 py-2 cursor-pointer px-5 rounded-md ring-sky-500 text-sky-500 bg-white  hover:bg-sky-700 hover:text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 36 36">
                            <path fill="currentColor"
                                d="M23.43 16.83A1 1 0 0 0 22 18.24L25.72 22H7.83a1 1 0 0 0 0 2h17.89L22 27.7a1 1 0 1 0 1.42 1.41L29.53 23Z"
                                class="clr-i-outline clr-i-outline-path-1" />
                            <path fill="currentColor"
                                d="M13.24 18.45a1 1 0 0 0 .71-1.71L10.24 13h17.88a1 1 0 0 0 0-2H10.24l3.71-3.73a1 1 0 0 0-1.42-1.41L6.42 12l6.11 6.14a1 1 0 0 0 .71.31"
                                class="clr-i-outline clr-i-outline-path-2" />
                            <path fill="none" d="M0 0h36v36H0z" />
                        </svg>
                        <span>Pulang - Pergi</span>
                    </div>

                </div>

            </div>

            <form action="/kapal-sindo/pelayaran-tersedia" method="GET"
                class="bg-white  absolute bottom-0 translate-y-[40%] lg:translate-y-[50%] left-1/2 -translate-x-1/2  flex lg:rounded-full rounded-sm  px-5 py-5   lg:px-10 lg:py-7 text-[12px] shadow-xl  font-poppins md:flex-nowrap flex-wrap items-center gap-2 justify-between  lg:w-auto  w-[95%] ">
                <input type="hidden" name="tipe_rute" value="p" class="input-tipe-form">
                <!-- ONE WAY -->
                <div class="container-input-pergi-sindo flex flex-col w-full lg:w-auto  whitespace-nowrap">
                    <input type="hidden" name="id_keberangkatan" class="input-rute-id-keberangkatan-sindo">
                    <input type="hidden" name="kode_keberangkatan" class="input-kode-rute-keberangkatan-sindo">
                    <h1 class="mb-3 text-xs font-semibold text-gray-400 uppercase ">Pergi</h1>
                    <div data-jenis-rute="keberangkatan"
                        class="relative group tombol-trigger-modal-pilihan-rute-sindo" data-tombol="pelabuhan-asal">
                        <div
                            class="indikator-rute-keberangkatan-sindo px-4 py-2 border transition-all duration-200 border-gray-200 rounded-full pr-15 cursor-pointer group-hover:bg-sky-500 group-hover:text-white ">

                            <p> Pilih Rute Tujuan</p>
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
                    <label class="mb-3 text-xs font-semibold text-gray-400 uppercase ">Tanggal
                        Berangkat</label>
                    <div class="relative w-full lg:w-auto">
                        <input type="date" name="tanggal_keberangkatan"
                            class="w-full text-[12px] border border-gray-200 rounded-xl px-4 py-2  text-gray-700 focus:outline-none focus:ring-2 focus:ring-sky-500">
                    </div>
                </div>
                <!-- TWO WAY -->
                <div class="container-input-pulang-sindo hidden flex-col w-full lg:w-auto  whitespace-nowrap">
                    <h1 class="mb-3 text-xs font-semibold text-gray-400 uppercase ">Kembali</h1>
                    <input type="hidden" name="id_kepulangan" class="input-rute-id-kepulangan-sindo">
                    <input type="hidden" name="kode_kepulangan" class="input-kode-rute-kepulangan-sindo">
                    <div data-jenis-rute="kepulangan" class="relative group tombol-trigger-modal-pilihan-rute-sindo "
                        data-tombol="pelabuhan-tujuan">
                        <div
                            class="indikator-rute-kepulangan-sindo px-4 py-2 border transition-all duration-200 border-gray-200 rounded-full pr-15 cursor-pointer group-hover:bg-sky-500 group-hover:text-white">
                            <p> Pilih Rute Kembali</p>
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
                <div class="container-input-tanggal-pulang-sindo hidden flex-col lg:w-auto w-full">
                    <label class="mb-3 text-xs font-semibold text-gray-400 uppercase ">Tanggal
                        Pulang</label>
                    <div class="relative w-full lg:w-auto">
                        <input type="date" name="tanggal_kepulangan"
                            class="w-full text-[12px] border border-gray-200 rounded-xl px-4 py-2  text-gray-700 focus:outline-none focus:ring-2 focus:ring-sky-500">
                    </div>
                </div>

                {{-- JUMLAH PENUMPANG --}}
                <div class="flex flex-col w-full lg:w-auto  whitespace-nowrap">
                    <input type="hidden" class="input-jumlah-penumpang-sindo-dewasa" name="dewasa" value="0">
                    <input type="hidden" class="input-jumlah-penumpang-sindo-anak" name="anak" value="0">
                    <input type="hidden" class="input-jumlah-penumpang-sindo-balita" name="balita" value="0">
                    <label class="mb-3 text-xs font-semibold text-gray-400 uppercase ">Jumlah penumpang</label>

                    <div class="relative group tombol-trigger-pilih-jumlah-penumpang-sindo ">
                        <div
                            class="px-4 py-2 border transition-all duration-200 border-gray-200 rounded-full pr-15 cursor-pointer group-hover:bg-sky-500 group-hover:text-white ">
                            <input type="hidden">
                            <p id="indikator-tombol-pilih-jumlah-penumpang-sindo"> Pilih Jumlah Penumpang</p>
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
                    <button type="submit"
                        class="bg-sky-500 hover:cursor-pointer hover:bg-sky-700 text-white rounded-full p-3 flex w-full items-center justify-center gap-2">
                        <span class="lg:hidden">Cari Pelayaran</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </div>
    <div class="lg:pt-[80px] pt-[200px] bg-gray-200 font-dmsans ">
        @if (count($alltour) > 0)
            {{-- destinasi --}}
            <div class="w-full font-dmsans">
                <div class="p-5 w-full">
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
                    @if (count($alltour) > 10)
                        <div class="w-full text-center ">
                            <a href="" class="py-2 px-5 bg-sky-500 text-white rounded-md">Lihat
                                Selengkapnya</a>
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>


</x-client-layout>
