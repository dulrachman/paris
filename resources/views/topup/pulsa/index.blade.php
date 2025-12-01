<x-client-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="w-full flex justify-center font-dmsans bg-gray-100">
        <form action="/top-up/saldo-digital" method="POST" class="lg:w-[80%] w-[90%] pt-[130px] mb-10  ">
            @csrf
            <div class="w-full text-sm mb-5">
                <div class="mb-5">
                    <h1 class="text-2xl font-bold text-sky-500">TOP UP PULSA / INTERNET</h1>
                    <p class="text-sm text-gray-500">Anda bisa melakukan topup pulsa dengan memilih berbagai provider
                        tersedia</p>
                </div>
                <div class="mb-5 relative">
                    <div class="w-full">
                        <img src="{{ asset('img/pulsa/pulsa.png') }}" alt=""
                            class="w-full h-[250px] object-cover">
                    </div>
                    <div class="w-full lg:flex md:flex sm:hidden hidden items-start gap-5">
                        <div class="py-5">
                            <div class="flex gap-5 ">
                                <div
                                    class="py-2 px-5 text-[12px] flex items-center gap-2 rounded-full bg-sky-500 text-white">
                                    <span><svg xmlns="http://www.w3.org/2000/svg" class="w-[12px]" viewBox="0 0 48 48">
                                            <path fill="currentColor" stroke="currentColor" stroke-linecap="round"
                                                stroke-linejoin="round" stroke-width="4"
                                                d="M4.189 22.173A2 2 0 0 1 6.181 20H10a2 2 0 0 1 2 2v19a2 2 0 0 1-2 2H7.834a2 2 0 0 1-1.993-1.827zM18 21.375c0-.836.52-1.584 1.275-1.94c1.649-.778 4.458-2.341 5.725-4.454c1.633-2.724 1.941-7.645 1.991-8.772c.007-.158.003-.316.024-.472c.271-1.953 4.04.328 5.485 2.74c.785 1.308.885 3.027.803 4.37c-.089 1.436-.51 2.823-.923 4.201l-.88 2.937h10.857a2 2 0 0 1 1.925 2.543l-5.37 19.016A2 2 0 0 1 36.986 43H20a2 2 0 0 1-2-2z" />
                                        </svg></span>
                                    <span>Layanan Terbaik</span>
                                </div>
                                <div
                                    class="py-2 px-5 text-[12px] flex items-center gap-2 rounded-full bg-sky-500 text-white">
                                    <span><svg xmlns="http://www.w3.org/2000/svg" class="w-[12px]" viewBox="0 0 24 24">
                                            <path fill="currentColor"
                                                d="M12.75 3.94c1-.72 2.16-1.08 3.47-1.08c.72 0 1.51.19 2.37.59q1.29.585 2.04 1.38c1.03 1.28 1.46 2.77 1.31 4.47c-.16 1.7-.72 3.03-1.69 3.97l-7.59 7.59c-.19.19-.43.28-.71.28s-.51-.09-.7-.28a.94.94 0 0 1-.28-.7c0-.28.09-.52.28-.71l4.59-4.59c.25-.22.25-.45 0-.7s-.48-.25-.7 0l-4.59 4.59a.95.95 0 0 1-.71.28c-.28 0-.51-.09-.7-.28a.94.94 0 0 1-.28-.7c0-.28.09-.52.28-.71l4.59-4.59q.405-.375 0-.75c-.23-.25-.45-.25-.7 0l-4.59 4.64a.98.98 0 0 1-.71.28c-.28 0-.52-.09-.73-.28c-.2-.19-.3-.42-.3-.7q0-.42.33-.75l4.6-4.6c.25-.25.25-.48 0-.7s-.49-.22-.71 0L6.28 14.5c-.22.2-.45.31-.7.31c-.28 0-.52-.1-.7-.31c-.19-.2-.29-.44-.29-.72s.1-.51.29-.7C7.94 10 9.83 8.14 10.55 7.45l3.56 3.52c.39.37.84.56 1.39.56c.7 0 1.25-.28 1.66-.84c.28-.41.38-.86.3-1.36s-.29-.92-.63-1.27zm2.06 6.33L10.55 6l-7.08 7.08c-.84-.85-1.32-2.15-1.43-3.92c-.11-1.76.37-3.29 1.43-4.57c1.19-1.18 2.61-1.78 4.26-1.78c1.66 0 3.07.6 4.22 1.78l4.27 4.27c.19.19.28.42.28.7s-.09.52-.28.71c-.19.18-.42.28-.72.28c-.27 0-.5-.1-.69-.28" />
                                        </svg></span>
                                    <span>Pembayaran yang Aman</span>
                                </div>
                                <div
                                    class="py-2 px-5 text-[12px] flex items-center gap-2 rounded-full bg-sky-500 text-white">
                                    <span><svg xmlns="http://www.w3.org/2000/svg" class="w-[12px]" viewBox="0 0 24 24">
                                            <path fill="currentColor"
                                                d="M24 3.8A3.5 3.5 0 0 0 20.5.3h-17A3.52 3.52 0 0 0 0 3.8v13A4.52 4.52 0 0 0 3.31 21c12.13 2.83 11.39 2.7 11.93 2.7a2.67 2.67 0 0 0 1.76-.59a2.84 2.84 0 0 0 1-2.31v-9.69A4.27 4.27 0 0 0 14.89 7L4.06 4a.75.75 0 0 1 .39-1.45c3.73 1 3.52 1 3.57 1H20.5a.75.75 0 0 1 0 1.5h-5.24a.25.25 0 0 0-.24.22a.25.25 0 0 0 .18.28a5.72 5.72 0 0 1 3 1.91a.25.25 0 0 0 .2.09h2.1a.75.75 0 0 1 0 1.5h-1a.24.24 0 0 0-.2.11a.25.25 0 0 0 0 .22a5.6 5.6 0 0 1 .28 1.73v6.94a.25.25 0 0 0 .25.25h.75A3.5 3.5 0 0 0 24 14.8Zm-8.5 11.5a2 2 0 1 1-2-2a2 2 0 0 1 2 2" />
                                        </svg></span>
                                    <span>Harga Termurah</span>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
            <div class="w-full mb-5">
                <div class="mb-5">
                    <h1 class="text-2xl font-bold text-sky-500">Pilih Provider Anda</h1>
                    <p class="text-sm text-gray-500">Silahkan pilih terlebih dahulu provider layanan yang anda inginkan
                    </p>
                </div>
                <div class="w-full flex justify-start flex-wrap gap-3">

                    <a href="/top-up-pulsa/pilihan-produk/axis">
                      <div class="rounded-md p-2 bg-white shadow-md hover:ring hover:ring-sky-500 hover:shadow-sky-500">
                        <img src="{{ asset('img/pulsa/axis.svg') }}" alt="" class="lg:w-[100px] lg:h-[100px] w-[50px] h-[50px]">
                      </div>
                    </a>
                    <a href="/top-up-pulsa/pilihan-produk/3">
                      <div class="rounded-md p-2 bg-white shadow-md hover:ring hover:ring-sky-500 hover:shadow-sky-500">
                        <img src="{{ asset('img/pulsa/3.svg') }}" alt="" class="lg:w-[100px] lg:h-[100px] w-[50px] h-[50px]">
                      </div>
                    </a>
          
                    <a href="/top-up-pulsa/pilihan-produk/xl">
                      <div class="rounded-md p-2 bg-white shadow-md hover:ring hover:ring-sky-500 hover:shadow-sky-500">
                        <img src="{{ asset('img/pulsa/xl.svg') }}" alt="" class="lg:w-[100px] lg:h-[100px] w-[50px] h-[50px]">
                      </div>
                    </a>
                    <a href="/top-up-pulsa/pilihan-produk/telkomsel">
                      <div class="rounded-md p-2 bg-white shadow-md hover:ring hover:ring-sky-500 hover:shadow-sky-500">
                        <img src="{{ asset('img/pulsa/telkomsel.svg') }}" alt="" class="lg:w-[100px] lg:h-[100px] w-[50px] h-[50px]">
                      </div>
                    </a>
                    <a href="/top-up-pulsa/pilihan-produk/smartfren">
                      <div class="rounded-md p-2 bg-white shadow-md hover:ring hover:ring-sky-500 hover:shadow-sky-500">
                        <img src="{{ asset('img/pulsa/smartfren.png') }}" alt="" class="lg:w-[100px] lg:h-[100px] w-[50px] h-[50px]">
                      </div>
                    </a>
                </div>
            </div>

        </form>
    </div>
</x-client-layout>
