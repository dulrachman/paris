<x-customer-info-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="">
        <div class="w-full bg-gradient-to-r from-sky-500 to-blue-500 text-white p-5">
            <div class="w-full flex items-center gap-2 mb-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="lucide lucide-tickets-plane-icon lucide-tickets-plane">
                    <path d="M10.5 17h1.227a2 2 0 0 0 1.345-.52L18 12" />
                    <path d="m12 13.5 3.75.5" />
                    <path d="m4.5 8 10.58-5.06a1 1 0 0 1 1.342.488L18.5 8" />
                    <path d="M6 10V8" />
                    <path d="M6 14v1" />
                    <path d="M6 19v2" />
                    <rect x="2" y="8" width="20" height="13" rx="2" />
                </svg>
                <h1 class="font-bold">TIKET KERETA API</h1>
            </div>
            <h2 class="text-[12px]">Berikut adalah tiket kereta api anda</h2>
        </div>
        <div class="w-full p-5 flex justify-center gap-5 flex-wrap ">
            @foreach ($seluruhtiket as $tiket)
                <a href="/kereta-api/bukti-pembayaran/{{ $tiket->id }}"
                    class="relative block  bg-sky-500 transform hover:scale-105 transition-all duration-300 ease-out  overflow-hidden h-[100px] w-[350px] rounded">

                    {{-- bentuk tiket --}}
                    <div
                        class="absolute w-[20px] h-[20px]  rounded-full bg-white top-0 -translate-y-[50%] z-3 left-1/4">
                    </div>
                    <div
                        class="absolute w-[20px]   h-full border-r-2 border-white border-dashed z-3 left-1/5 translate-x-[8px]">
                    </div>
                    <div
                        class="absolute w-[20px] h-[20px] rounded-full bg-white bottom-0 translate-y-[50%] z-3 left-1/4">
                    </div>
                    {{-- content --}}
                    <div class="w-full h-full flex  ">
                        <div class=" w-[30%] flex items-center justify-center">
                            <span class="text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-[30px]" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-train-front-icon lucide-train-front">
                                    <path d="M8 3.1V7a4 4 0 0 0 8 0V3.1" />
                                    <path d="m9 15-1-1" />
                                    <path d="m15 15 1-1" />
                                    <path d="M9 19c-2.8 0-5-2.2-5-5v-4a8 8 0 0 1 16 0v4c0 2.8-2.2 5-5 5Z" />
                                    <path d="m8 19-2 3" />
                                    <path d="m16 19 2 3" />
                                </svg>
                            </span>
                        </div>
                        <div class=" w-[70%] p-2 text-center flex flex-col justify-center items-center text-white">

                            <div class="grid grid-cols-2 gap-2 text-[12px]">
                                <div class="">
                                    <h1 class="text-lg font-bold ">{{ $tiket->bookingcode }}</h1>
                                </div>
                                <div class="">
                                    <h1 class="text-sm ">
                                        <h1 class="text-[12px]">
                                            {{ \Carbon\Carbon::parse($tiket->departdate)->locale('id')->isoFormat('LL') }}
                                        </h1>
                                    </h1>
                                </div>
                                <div class="">{{ $tiket->stasiun_origin_name }}</div>
                                <div class="">{{ $tiket->stasiun_dest_name }}</div>
                            </div>

                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</x-customer-info-layout>

<script>
    $(document).ready(function() {
        $('a').on('click', function() {
            $('#loading-screen')
                .removeClass('hidden opacity-0')
                .addClass('flex opacity-100');
        })
    })
</script>
