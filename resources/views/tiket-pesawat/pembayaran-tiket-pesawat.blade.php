<x-client-layout>
    <x-slot:title>
        {{ $title }}
    </x-slot:title>

    <div class="w-full  pt-[120px] print:pt-0 flex flex-col items-center bg-gray-200 font-dmsans">
        <div class="lg:w-[80%] w-[90%] mb-5">
            <div class=" px-5 py-2 rounded-full flex items-center bg-white mb-5">
                <div class="p-5 rounded-full bg-sky-500 text-white shadow">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-file-text-icon lucide-file-text">
                        <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z" />
                        <path d="M14 2v4a2 2 0 0 0 2 2h4" />
                        <path d="M10 9H8" />
                        <path d="M16 13H8" />
                        <path d="M16 17H8" />
                    </svg>
                </div>
                <div class=" border-t-4 border-sky-500 grow-2"></div>
                <div class="p-5 rounded-full bg-sky-500 text-white shadow">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-wallet-icon lucide-wallet">
                        <path
                            d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1" />
                        <path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4" />
                    </svg>
                </div>

                <div class=" border-t-4 border-gray-300 grow-2"></div>
                <div class="p-5 rounded-full bg-gray-300 text-white shadow">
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
                </div>
            </div>
            <div class="w-full flex lg:flex-row flex-col gap-5 text-[12px]">
                <div class="lg:w-[60%]">
                    <div class=" p-5 bg-white rounded-md shadow mb-5">
                        <div class="py-5 border-b border-gray-300 mb-5">
                            <h1 class="text-lg">Detail Pemesanan Tiket</h1>
                            <h2 class="text-gray-500 mb-1">Berikut adalah detail pemesanan dari tiket</h2>
                            <h2 class="px-5 py-1 inline-block rounded-full bg-sky-500 text-white text-[10px]">Kode
                                Booking : {{ $databooking['bookingCode'] }}</h2>
                        </div>
                        <div class="mb-5 ">
                            <table class="w-full">

                                <tr>
                                    <td class="pb-2">Maskapai Penerbangan</td>
                                    <td class="pb-2 text-end">{{ $databooking['flightdetail'][0]['flightName'] }}</td>
                                </tr>
                                <tr>
                                    <td class="pb-2">Kode Penerbangan</td>
                                    <td class="pb-2 text-end">{{ $databooking['flightdetail'][0]['flightCode'] }}</td>
                                </tr>
                                <tr>
                                    <td class="pb-2">Rute Penerbangan</td>
                                    <td class="pb-2 text-end">{{ $databooking['flightdetail'][0]['originName'] }} ->
                                        {{ $databooking['flightdetail'][0]['destinationName'] }}</td>
                                </tr>
                                <tr>
                                    <td class="pb-2">Tanggal & Jam Keberangkatan</td>
                                    <td class="pb-2 text-end">
                                        {{ \Carbon\Carbon::parse($databooking['flightdetail'][0]['departureDate'])->locale('id')->isoFormat('LL ') .$databooking['flightdetail'][0]['depart'] .' ' .$databooking['flightdetail'][0]['departureTimeZoneText'] }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="pb-2">Tanggal & Jam Kedatangan</td>
                                    <td class="pb-2 text-end">
                                        {{ \Carbon\Carbon::parse($databooking['flightdetail'][0]['arrivalDate'])->locale('id')->isoFormat('LL ') .$databooking['flightdetail'][0]['arrival'] .' ' .$databooking['flightdetail'][0]['arrivalTimeZoneText'] }}
                                    </td>

                                <tr>
                                    <td class="pb-2">Transit Penerbangan</td>
                                    <td
                                        class="pb-2 text-end {{ $databooking['flightdetail'][0]['transitTime'] != '0j0m' ? 'text-red-500' : 'text-green-500' }}">
                                        {{ $databooking['flightdetail'][0]['transitTime'] != '0j0m' ? $databooking['flightdetail'][0]['transitTime'] : 'Tidak Transit' }}
                                    </td>
                                </tr>
                            </table>
                        </div>

                    </div>
                    <div class="p-5 bg-white rounded-md shadow mb-5">
                        <div class="mb-5 border-b border-gray-300 pb-5">
                            <h1 class="text-lg">Detail Kontak</h1>
                            <h2 class="text-gray-500 text-md">Berikut adalah informasi detail kontak penerbangan
                            </h2>
                        </div>
                        <div class="">
                            <table class="w-full mb-5 ">
                                <tr>
                                    <td class="pb-2">Nama Lengkap</td>
                                    <td class="pb-2 text-end">{{ $databooking['buyer']['name'] }}</td>
                                </tr>
                                <tr>
                                    <td class="pb-2">Email</td>
                                    <td class="pb-2 text-end">{{ $databooking['buyer']['email'] }}</td>
                                </tr>
                                <tr>
                                    <td class="pb-2">Nomor Handphone</td>
                                    <td class="pb-2 text-end">{{ $databooking['buyer']['telp_number'] }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="p-5 bg-white rounded-md shadow mb-5">
                        <div class="mb-5 border-b border-gray-300 pb-5">
                            <h1 class="text-lg">Detail Penumpang</h1>
                            <h2 class="text-gray-500 text-md">Berikut adalah informasi detail penumpang
                            </h2>
                        </div>
                        @if (!empty($databooking['passengers']['adults']))
                            @foreach ($databooking['passengers']['adults'] as $index => $passenger)
                                <div class=" bg-gray-100">
                                    <table class="w-full  ">
                                        <tr class="bg-gray-100">
                                            <td class="px-2 py-1 text-start  w-[25%]">Nama Lengkap</td>
                                            <td class="px-2 py-1 text-start  w-[25%]">

                                                {{ $passenger['title'] . '.' . $passenger['first_name'] . ' ' . (isset($passenger['last_name']) ? $passenger['last_name'] : '') }}
                                            </td>
                                            <td class="px-2 py-1 text-start  w-[25%]">Tanggal Lahir</td>
                                            <td class="px-2 py-1 text-start  w-[25%]">{{ $passenger['date_of_birth'] }}
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            @endforeach
                        @endif
                        @if (!empty($databooking['passengers']['children']))
                            @foreach ($databooking['passengers']['children'] as $index => $passenger)
                                <div class=" bg-gray-100">
                                    <table class="w-full  ">
                                        <tr class="bg-gray-100">
                                            <td class="px-2 py-1 text-start  w-[25%]">Nama Lengkap</td>
                                            <td class="px-2 py-1 text-start  w-[25%]">
                                                {{ $passenger['title'] . '.' . $passenger['first_name'] . ' ' . (isset($passenger['last_name']) ? $passenger['last_name'] : '') }}
                                            </td>
                                            <td class="px-2 py-1 text-start  w-[25%]">Tanggal Lahir</td>
                                            <td class="px-2 py-1 text-start  w-[25%]">{{ $passenger['date_of_birth'] }}
                                            </td>
                                        </tr>

                                    </table>
                                </div>
                            @endforeach
                        @endif
                        @if (!empty($databooking['passengers']['infants']))
                            @foreach ($databooking['passengers']['infants'] as $index => $passenger)
                                <div class=" bg-gray-100">
                                    <table class="w-full  ">
                                        <tr class="bg-gray-100">
                                            <td class="px-2 py-1 text-start  w-[25%] ">Nama Lengkap</td>
                                            <td class="px-2 py-1 text-start  w-[25%] ">
                                                {{ $passenger['title'] . '.' . $passenger['first_name'] . ' ' . (isset($passenger['last_name']) ? $passenger['last_name'] : '') }}
                                            </td>
                                            <td class="px-2 py-1 text-start  w-[25%] ">Tanggal Lahir</td>
                                            <td class="px-2 py-1 text-start  w-[25%] ">
                                                {{ $passenger['date_of_birth'] }}</td>
                                        </tr>
                                    </table>
                                </div>
                            @endforeach
                        @endif

                    </div>
                </div>

                <div class="lg:w-[40%] order-1 lg:order-2 ">
                    <div class="flex flex-col items-center bg-white rounded-sm p-5 mb-5">
                        <div class="">
                            <table>
                                <tr>
                                    <td colspan="3">
                                        <div class="flex items-center justify-center my-1">
                                            <img src={{ $databooking['flightdetail'][0]['flightIcon'] }}
                                                alt="" class="w-[150px]">

                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-sm  ">
                                        <h1>{{ $databooking['flightdetail'][0]['originName'] }}</h1>
                                        <h1 class="text-[10px]">
                                            {{ \Carbon\Carbon::parse($databooking['flightdetail'][0]['departureDate'])->locale('id')->isoFormat('LL ') }}
                                        </h1>
                                        <h1 class="text-[10px]">
                                            {{ $databooking['flightdetail'][0]['depart'] . ' ' . $databooking['flightdetail'][0]['departureTimeZoneText'] }}
                                        </h1>
                                    </td>

                                    <td class="px-5  text-[10px] lg:text-[12px] text-gray-500">
                                        {{ $databooking['flightdetail'][0]['durationDetail'] }}</td>
                                    <td class="text-sm  text-center">
                                        <h1>{{ $databooking['flightdetail'][0]['destinationName'] }}</h1>
                                        <h1 class="text-[10px]">
                                            {{ \Carbon\Carbon::parse($databooking['flightdetail'][0]['arrivalDate'])->locale('id')->isoFormat('LL ') }}
                                        </h1>
                                        <h1 class="text-[10px]">
                                            {{ $databooking['flightdetail'][0]['arrival'] . ' ' . $databooking['flightdetail'][0]['arrivalTimeZoneText'] }}
                                        </h1>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="">
                                        <div class="flex items-center my-1">
                                            <div class="flex-grow border-t border-gray-200"></div>
                                            <span
                                                class="mx-3 text-[12px]  text-gray-500">{{ $databooking['flightdetail'][0]['transitTime'] != '0j0m' ? 'Direct' : 'Transit' }}</span>
                                            <div class="flex-grow border-t border-gray-200"></div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-center">{{ $databooking['flightdetail'][0]['origin'] }}</td>
                                    <td class="text-center"></td>
                                    <td class="text-center">{{ $databooking['flightdetail'][0]['destination'] }}</td>
                                </tr>
                            </table>
                        </div>

                    </div>
                    <div class="p-5 bg-white rounded-sm mb-5">
                        <div class="py-3 border-b border-gray-300">
                            <h1 class="font-bold text-lg">Detail Harga</h1>
                        </div>
                        <div class="mb-5">
                            <table class="w-full">
                                <tr>
                                    <td class="text-sm py-2">Harga Tiket</td>
                                    <td class="text-sm py-2 text-right">
                                        {{ 'Rp.' . number_format($databooking['nominal'], 0, '', '.') . ',-' }}</td>
                                </tr>
                                {{-- <tr>
                                    <td class="text-sm pb-2">Biaya Pajak</td>
                                    <td class="text-sm pb-2 text-right">Rp. 50.000</td>
                                </tr>
                                <tr>
                                    <td class="text-sm pb-2">Biaya Admin</td>
                                    <td class="text-sm pb-2 text-right">Rp. 30.000</td>
                                </tr> --}}
                                <tr>
                                    <td class="text-sm pb-2 font-bold">Total Harga</td>
                                    <td class="text-sm pb-2 font-bold text-right">
                                        {{ 'Rp.' . number_format($databooking['nominal'], 0, '', '.') . ',-' }}</td>
                                </tr>
                            </table>
                        </div>

                        <div class="">

                            @if (\Carbon\Carbon::parse($databooking['timeLimit'])->gt(now('Asia/Jakarta')))
                                <a href="/tiket-pesawat/pembayaran-tiket-pesawat/{{ $databooking['bookingCode'] }}"
                                    class="py-2 px-5 w-full inline-block rounded-md text-white text-center bg-sky-500 cursor-pointer hover:bg-sky-700">Bayar
                                    Sekarang</a>
                            @else
                                <div class="text-center text-[12px] mt-3">
                                    <span class="text-red-500">Data Booking telat melewati batas waktu
                                        pembayaran</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-client-layout>
