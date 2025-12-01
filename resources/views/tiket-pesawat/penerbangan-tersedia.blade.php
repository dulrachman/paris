<x-client-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div
        class="w-full min-h-screen pt-[120px] flex justify-center relative bg-gray-100 bg-cover bg-no-repeat bg-center font-dmsans">
        <div class="lg:w-[80%] w-[90%]">

            <div class="flex flex-col lg:flex-row gap-5 mb-5">

                <div class="lg:w-full min-h-[300px] max-h-[600px] overflow-y-scroll">
                    <div class="flex flex-col gap-5 h-full">
                    
                        @if (count($datapenerbangan) > 0)
                                @foreach ($datapenerbangan as $dt)
                                    <form action="/tiket-pesawat/form-booking-tiket-pesawat" method="POST"
                                        
                                        class=" w-full px-5 py-6  justify-between bg-white rounded-lg   text-[13px] hover:shadow-lg hover:cursor-pointer transition-all ease-in-out duration-200">
                                        @csrf
                                        <div class="w-full mb-5  lg:hidden flex items-center justify-between ">
                                            <div class="flex gap-5 items-center">
                                                <img src="{{ $dt['airlineIcon'] }}" alt=""
                                                    class="lg:w-[80px] lg:h-[50px] w-[50px] h-[30px] ">
                                                <h1>{{ $dt['airlineName'] }}</h1>
                                            </div>

                                            <span class="flex gap-2 py-1 px-2 rounded bg-sky-500 text-white ">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-[15px]"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-briefcase-icon lucide-briefcase">
                                                    <path d="M16 20V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" />
                                                    <rect width="20" height="14" x="2" y="6" rx="2" />
                                                </svg>
                                                <span>20 Kg</span>
                                            </span>

                                        </div>
                                        <div class="flex  lg:flex-row flex-col gap-5  justify-between items-center ">
                                            <div class="flex  justify-between  w-full items-center">
                                                <div class=" gap-5 hidden lg:flex overflow-hidden">
                                                    <img src="{{ $dt['airlineIcon'] }}" alt=""
                                                        class="lg:w-[50px]  h-[50px] object-contain  ">
                                                    <div class="">
                                                        <div class="">
                                                            <h1 class="text-lg font-bold mb-1">{{ $dt['airlineName'] }}
                                                            </h1>
                                                            <h1 class="text-[12px] mb-3">
                                                                <span>{{ $asal['name'] }}</span>-
                                                                <span>{{ $tujuan['name'] }} </span>

                                                            </h1>
                                                            <div class="flex gap-2 text-[10px]">
                                                                <span
                                                                    class="flex gap-2 py-1 px-3 rounded bg-sky-500 text-white ">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        class="w-[15px]" viewBox="0 0 24 24"
                                                                        fill="none" stroke="currentColor"
                                                                        stroke-width="2" stroke-linecap="round"
                                                                        stroke-linejoin="round"
                                                                        class="lucide lucide-tickets-plane-icon lucide-tickets-plane">
                                                                        <path
                                                                            d="M10.5 17h1.227a2 2 0 0 0 1.345-.52L18 12" />
                                                                        <path d="m12 13.5 3.75.5" />
                                                                        <path
                                                                            d="m4.5 8 10.58-5.06a1 1 0 0 1 1.342.488L18.5 8" />
                                                                        <path d="M6 10V8" />
                                                                        <path d="M6 14v1" />
                                                                        <path d="M6 19v2" />
                                                                        <rect x="2" y="8" width="20" height="13"
                                                                            rx="2" />
                                                                    </svg>
                                                                    <span>{{ $dt['classes'][0][0]['availability'] }}
                                                                        Tersisa</span>
                                                                </span>
                                                                <span
                                                                    class="flex gap-2 py-1 px-3 rounded bg-sky-500 text-white ">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        class="w-[15px]" viewBox="0 0 24 24"
                                                                        fill="none" stroke="currentColor"
                                                                        stroke-width="2" stroke-linecap="round"
                                                                        stroke-linejoin="round"
                                                                        class="lucide lucide-briefcase-icon lucide-briefcase">
                                                                        <path
                                                                            d="M16 20V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" />
                                                                        <rect width="20" height="14" x="2" y="6"
                                                                            rx="2" />
                                                                    </svg>
                                                                    <span>20 Kg</span>
                                                                </span>
                                                                <span
                                                                    class="flex gap-2 py-1 px-3 rounded bg-sky-500 text-white ">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        class="w-[15px]" viewBox="0 0 24 24"
                                                                        fill="none" stroke="currentColor"
                                                                        stroke-width="2" stroke-linecap="round"
                                                                        stroke-linejoin="round"
                                                                        class="lucide lucide-utensils-icon lucide-utensils">
                                                                        <path
                                                                            d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2" />
                                                                        <path d="M7 2v20" />
                                                                        <path
                                                                            d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7" />
                                                                    </svg>
                                                                    <span>-</span>
                                                                </span>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                                <div class="">
                                                    <table>
                                                        <tr>
                                                            <td class="font-bold text-sm lg:text-lg text-center">
                                                                {{ $dt['detailTitle'][0]['depart'] }}
                                                                {{ $dt['detailTitle'][0]['departureTimeZoneText'] }}
                                                            </td>
                                                            <td class="px-5  text-[10px] lg:text-[12px] text-gray-500">
                                                                {{ $dt['detailTitle'][0]['durationDetail'] }}
                                                            </td>
                                                            <td class="font-bold text-sm lg:text-lg text-center">
                                                                {{ $dt['detailTitle'][0]['arrival'] }}
                                                                {{ $dt['detailTitle'][0]['arrivalTimeZoneText'] }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="3" class="">
                                                                <div class="flex items-center my-1">
                                                                    <div class="flex-grow border-t border-gray-200">
                                                                    </div>
                                                                    <span
                                                                        class="mx-3 text-[12px]  text-gray-500">{{ $dt['isTransit'] ? 'Transit' : 'Direct' }}</span>
                                                                    <div class="flex-grow border-t border-gray-200">
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-center">
                                                                {{ $dt['detailTitle'][0]['origin'] }}
                                                            </td>
                                                            <td class="text-center"></td>
                                                            <td class="text-center">
                                                                {{ $dt['detailTitle'][0]['destination'] }}</td>
                                                        </tr>
                                                    </table>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <span>{{ 'Rp.' . number_format($dt['classes'][0][0]['price'], 0, '', '.') . ',-' }}</span>

                                                </div>
                                            </div>
                                            
                                            <input type="hidden" name="flightCode" value="{{ $dt['classes'][0][0]['flightCode'] }}">
                                            <input type="hidden" name="isInternational" value="{{ $dt['classes'][0][0]['isInternational'] }}">
                                            <input type="hidden" name="searchId" value="{{ $dt['searchId'] }}">
                                            <input type="hidden" name="dewasa" value="{{ $dewasa }}">
                                            <input type="hidden" name="anak" value="{{ $anak }}">
                                            <input type="hidden" name="balita" value="{{ $balita }}">
                                            <input type="hidden" name="price" id=""
                                                value="{{ $dt['classes'][0][0]['price'] }}">
                                            <input type="hidden" name="asal" id=""
                                                value="{{ $asal['bandara'] }}">
                                            <input type="hidden" name="tujuan" id=""
                                                value="{{ $tujuan['bandara'] }}">
                                            <input type="hidden" name="tanggal_keberangkatan" id=""
                                                value="{{ $dt['departureDate'] }}">
                                            <input type="hidden" name="tanggal_kedatangan" id=""
                                                value="{{ $dt['arrivalDate'] }}">
                                            <input type="hidden" name="jam_keberangkatan" id=""
                                                value="{{ $dt['detailTitle'][0]['depart'] . ' ' . $dt['detailTitle'][0]['departureTimeZoneText'] }}">
                                            <input type="hidden" name="jam_kedatangan" id=""
                                                value="{{ $dt['detailTitle'][0]['arrival'] . ' ' . $dt['detailTitle'][0]['arrivalTimeZoneText'] }}">
                                            <input type="hidden" name="kode_bandara_asal" id=""
                                                value="{{ $dt['detailTitle'][0]['origin'] }}">
                                            <input type="hidden" name="kode_bandara_tujuan" id=""
                                                value="{{ $dt['detailTitle'][0]['destination'] }}">
                                            <input type="hidden" name="waktu_penerbangan" id=""
                                                value="{{ $dt['duration'] }}">
                                            <input type="hidden" name="jenis_penerbangan" id=""
                                                value="{{ $dt['isTransit'] ? 'Transit' : 'Direct' }}">
                                            <input type="hidden" name="logo_maskapai" id=""
                                                value="{{ $dt['airlineIcon'] }}">
                                            <div class="w-full lg:w-auto">
                                                <button type="submit"
                                                    class="py-2 px-5 w-full lg:w-auto bg-sky-500 text-white cursor-pointer">Pilih</button>
                                            </div>
                                        </div>

                                    </form>
                                @endforeach
                           
                        @else
                            <div class="flex h-full justify-center items-center text-sm text-gray-500">
                                <h1>Data Penerbangan tidak ditemukan</h1>
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>
</x-client-layout>
