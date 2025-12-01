<x-kereta-api-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="w-full flex justify-center pt-[170px] lg:pt-[60px]   pb-10 bg-gray-100 ">
        <div class="lg:w-[80%] w-full   py-3 px-5 rounded-md">
            <div class="w-full flex justify-center lg:gap-5 gap-5 flex-wrap items-start">

                @if (count($alltrain) > 0)
                    @foreach ($alltrain as $train)
                        <div data-aos="fade-right"
                            class="list-kereta-tersedia  lg:w-[48%] w-full transition-all duration-300 ease-out cursor-pointer shadow-md bg-white   rounded-md  text-[12px]  ">
                            <div class="flex p-5 items-center justify-between ">
                                <div class="hidden lg:block">
                                    <h1 class="font-bold">{{ $train['trainname'] }}</h1>
                                    <h2 class="text-sm text-gray-500">{{ $train['noka'] }}</h2>
                                </div>
                                <div class="  flex justify-center gap-5 ">
                                    <div class="">
                                        <h1 class="font-bold ">
                                            {{ \Carbon\Carbon::parse($train['departdatetime'])->format('H:i') }} WIB
                                        </h1>
                                        <h2 class="text-gray-500 text-center">{{ $train['stasiunorgcode'] }}</h2>
                                    </div>
                                    <div class=" flex flex-col items-center justify-center">
                                        <span>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-move-right-icon lucide-move-right">
                                                <path d="M18 8L22 12L18 16" />
                                                <path d="M2 12H22" />
                                            </svg>
                                        </span>

                                    </div>
                                    <div class="">
                                        <h1 class="font-bold ">
                                            {{ \Carbon\Carbon::parse($train['arrivaldatetime'])->format('H:i') }} WIB
                                        </h1>
                                        <h2 class="text-gray-500 text-center">{{ $train['stasiundestcode'] }}</h2>
                                    </div>
                                </div>

                                <form action="/kereta-api/form-booking" method="GET" class="">
                                   
                                    <input type="hidden" name="fareid" value="{{ $train['fareid'] }}">
                                    <input type="hidden" name="dewasa" value="{{ $jumlahpenumpang['dewasa'] }}">
                                    <input type="hidden" name="anak" value="{{ $jumlahpenumpang['anak'] }}">
                                    <input type="hidden" name="balita" value="{{ $jumlahpenumpang['balita'] }}">
                                    <input type="hidden" name="trainname" value="{{ $train['trainname'] }}">
                                    <input type="hidden" name="departdatetime" value="{{ $train['departdatetime'] }}">
                                    <input type="hidden" name="arrivaldatetime"
                                        value=" {{ $train['arrivaldatetime'] }}">
                                    <input type="hidden" name="stasiunorgcode" value="{{ $train['stasiunorgcode'] }}">
                                    <input type="hidden" name="stasiundestcode"
                                        value="{{ $train['stasiundestcode'] }}">
                                    <input type="hidden" name="noka" value="{{ $train['noka'] }}">
                                    <input type="hidden" name="subclass" value="{{ $train['subclass'] }}">
                                    <input type="hidden" name="amount" value="{{ $train['amount'] }}">
                                    <h1 class="text-sky-500 font-bold text-lg mb-2">
                                        {{ 'Rp.' . number_format($train['amount'], 0, '', '.') . ',-' }}</h1>
                                    <button type="submit"
                                        class="w-full cursor-pointer border-2 border-sky-500 text-sky-500 py-1 px-5 rounded-md hover:bg-sky-500 hover:text-white">Pilih</button>
                                </form>
                            </div>
                            <div
                                class="detail-list-kereta max-h-0  transition-all duration-300 ease-in-out overflow-hidden  border-t-2 border-gray-300  text-[12px]">
                                <div class="flex lg:flex-row flex-col gap-10">
                                    <div class="">
                                        <h1 class="font-bold mb-2">Detail information</h1>

                                        <div class="">
                                            <h1 class="">{{ $train['trainname'] }}</h1>
                                            <h2 class="text-sm text-gray-500">{{ $train['noka'] }}</h2>
                                            <h2 class="text-sm text-gray-500">Subclass : {{ $train['subclass'] }}</h2>
                                        </div>
                                    </div>
                                    <div class="">
                                        <div
                                            class="relative  border-l-2 border-dashed border-sky-500 flex gap-5 pl-3 pb-10">
                                            <div
                                                class="w-[10px] h-[10px] bg-sky-500 rounded-full absolute top-0 left-0 -translate-y-[90%] -translate-x-[55%]">
                                            </div>
                                            <div class="">
                                                <h1 class="font-bold">
                                                    {{ \Carbon\Carbon::parse($train['departdatetime'])->format('H:i') }}
                                                    WIB</h1>
                                                <h1 class="">
                                                    {{ \Carbon\Carbon::parse($train['departdatetime'])->locale('id')->isoFormat('dddd,LL') }}
                                                </h1>
                                            </div>
                                            <div class="">
                                                <h1 class="font-bold">{{ $train['stasiunorgcode'] }}</h1>

                                            </div>
                                        </div>
                                        <div
                                            class="relative  border-l-2 border-dashed border-sky-500 flex gap-5 pl-3 pb-0">
                                            <div
                                                class="w-[10px] h-[10px] bg-sky-500 rounded-full absolute top-0 left-0 -translate-y-[90%] -translate-x-[55%]">
                                            </div>
                                            <div
                                                class="w-[10px] h-[10px] border-2 border-sky-500 rounded-full absolute bottom-0 left-0 translate-y-[120%] -translate-x-[55%]">
                                            </div>
                                            <div class="">
                                                <h1 class="font-bold">
                                                    {{ \Carbon\Carbon::parse($train['arrivaldatetime'])->format('H:i') }}
                                                    WIB</h1>
                                                <h1 class="">
                                                    {{ \Carbon\Carbon::parse($train['arrivaldatetime'])->locale('id')->isoFormat('dddd,LL') }}
                                                </h1>
                                            </div>
                                            <div class="">
                                                <h1 class="font-bold">{{ $train['stasiundestcode'] }}</h1>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="w-full h-screen flex justify-center items-center">
                        <h1 class="text-sm text-gray-500">Ups... tidak ada kereta yang tersedia</h1>
                    </div>
                @endif


            </div>
        </div>
</x-kereta-api-layout>
