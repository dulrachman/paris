<x-client-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="w-full flex justify-center font-dmsans bg-gray-100">
        <form action="/top-up/saldo-digital" method="POST" class="lg:w-[80%] w-[90%] pt-[130px] mb-10  ">
            @csrf
            <div class="w-full text-sm mb-5">
                <div class="mb-5">
                    <h1 class="text-2xl font-bold text-sky-500">TOP UP  {{ $provider }}</h1>
                    <p class="text-sm text-gray-500">Top Up kuota atau pulsa dengan mudah hanya di TiketQ</p>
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
                <input type="hidden" name="provider" value={{ $provider }}>
            </div>
            <div class="w-full mb-5">
                <div class="mb-5">
                    <h1 class="text-2xl font-bold text-sky-500">Pilih Jenis Produk</h1>
                    <p class="text-sm text-gray-500">Silahkan pilih jenis produk yang tersedia</p>
                </div>
                <div class="w-full flex justify-start  flex-wrap gap-3">
                  <a href="/top-up-pulsa/{{ $provider }}/kuota">
                    <div class="p-2 w-[100px] h-[100px] flex flex-col items-center justify-center shadow-md bg-sky-500 text-white hover:ring hover:ring-black rounded">
                      <svg xmlns="http://www.w3.org/2000/svg" class=" w-1/2 mb-2" viewBox="0 0 2048 2048"><path fill="currentColor" d="M896 640h128v1408H896zM372 244q-58 58-103 126t-77 144t-47 155t-17 163q0 82 16 162t48 156t76 143t104 127l-91 91q-136-137-208-311T0 832q0-193 72-367t209-312zm1267-91q136 137 208 311t73 368q0 193-72 367t-209 312l-91-91q58-58 103-126t77-144t47-155t17-163q0-82-16-162t-48-156t-76-143t-104-127zm-272 272q81 81 125 186t44 221q0 115-44 220t-125 187l-90-90q63-63 96-145t34-172q0-89-33-171t-97-146zm-724 90q-63 63-97 145t-34 172q0 89 34 171t97 146l-90 90q-81-81-125-186t-44-221q0-115 44-220t125-187z"/></svg>
                      <h1>Kuota</h1>
                    </div>
                  </a>
                  <a href="/top-up-pulsa/{{ $provider }}/pulsa">
                    <div class="p-2 w-[100px] h-[100px] flex flex-col items-center justify-center shadow-md bg-sky-500 text-white hover:ring hover:ring-black rounded">
                    <svg xmlns="http://www.w3.org/2000/svg" class=" w-1/2 mb-2" viewBox="0 0 512 512"><rect width="256" height="480" x="128" y="16" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="32" rx="48" ry="48"/><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="32" d="M176 16h24a8 8 0 0 1 8 8h0a16 16 0 0 0 16 16h64a16 16 0 0 0 16-16h0a8 8 0 0 1 8-8h24"/></svg>
                      <h1>Pulsa</h1>
                    </div>
                  </a>

                </div>
            </div>
           
        </form>
    </div>
</x-client-layout>
