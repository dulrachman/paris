<x-ferry-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="w-full flex justify-center font-dmsans">
        <form action="/kapal-feri/form-booking" method="POST" class="w-full max-w-[90%] my-10 ">
            @csrf
            <input type="hidden" name="adultQty" value="{{ $data['adultQty'] }}">
            <input type="hidden" name="childQty" value="{{ $data['childQty'] }}">
            <input type="hidden" name="infantQty" value="{{ $data['infantQty'] }}">
            <input type="hidden" name="isRoundTrip" value="{{ $data['isRoundTrip'] }}">
            <input type="hidden" name="departPortOriginName" value="{{ $data['departPortOriginName'] }}">
            <input type="hidden" name="departPortDestinationName" value="{{ $data['departPortDestinationName'] }}">
            <input type="hidden" name="returnPortOriginName" value="{{ $data['returnPortOriginName'] }}">
            <input type="hidden" name="returnPortDestinationName" value="{{ $data['returnPortDestinationName'] }}">
            <input type="hidden" name="returnDate" value="{{ $data['returnDate'] }}">
            <input type="hidden" name="return_port_origin_id" value="{{ $data['returnPortOriginID'] }}">
            <input type="hidden" name="return_port_destination_id" value="{{ $data['returnPortDestinationID'] }}">
            <input type="hidden" name="departDate" value="{{ $data['departDate'] }}">
            <input type="hidden" name="depart_port_origin_id" value="{{ $data['departPortOriginId'] }}">
            <input type="hidden" name="depart_port_destination_id" value="{{ $data['departPortDestinationId'] }}">



            <div
                class="flex lg:flex-row flex-col {{ $data['returnTrips'] != null ? '' : 'justify-center' }}  gap-5 mb-3">
                <div class="  {{ $data['returnTrips'] != null ? 'lg:w-[50%] w-full' : 'lg:w-[80%] w-full' }}  ">
                    <div class="mb-5 flex items-center gap-2">
                        <div class="">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-[50px] text-green-500" viewBox="0 0 24 24">
                                <path fill="none" stroke="currentColor" stroke-linecap="round"
                                    stroke-linejoin="round" stroke-width="1.5"
                                    d="M4.5 12h15m0 0l-5.625-6m5.625 6l-5.625 6" />
                            </svg>
                        </div>
                        <div class="">
                            <h1 class="text-xl font-bold">List Kapal Pergi</h1>
                            <p class="text-gray-500">Silahkan klik pilih pada kapal dengan jadwal yang anda inginkan</p>
                        </div>
                    </div>
                    <div class=" lg:p-5 p-2">
                        @foreach ($data['departTrips'] as $trip)
                            <div data-port-origin-id={{ $trip['portOriginId'] }} data-trip-id={{ $trip['id'] }}
                                data-port-destination-id={{ $trip['portDestinationId'] }}
                                class="pilihan-pelayaran-tersedia w-full  bg-white text-[12px] mb-5 overflow-hidden rounded-md">
                                <div class="p-5">
                                    <div class="flex justify-between  items-start gap-5">

                                        <div class="flex items-center text-md gap-10 ">
                                            <div class="">
                                                <h1 class="lg:text-lg text-sm font-bold">{{ $trip['portOriginName'] }}
                                                </h1>

                                                <p>{{ $trip['etd'] . ' ' . $data['departTimeRegion'] }}</p>
                                            </div>
                                            <div class="flex items-center justify-center">
                                                <div class="w-2 h-2 rounded-full bg-gray-500"></div>
                                                <div class="w-10 border-t border-dashed border-gray-500"></div>
                                                <div class="w-2 h-2 rounded-full bg-gray-300"></div>
                                            </div>
                                            <div class="">
                                                <h1 class="lg:text-lg text-sm font-bold">
                                                    {{ $trip['portDestinationName'] }}</h1>

                                                <p>{{ $trip['eta'] . ' ' . $trip['timeRegion'] }}</p>
                                            </div>
                                        </div>
                                        <div class="font-bold text-xl text-orange-500 lg:block hidden">
                                            PERGI
                                        </div>
                                    </div>
                                    <div class="flex my-2 items-center  lg:gap-2 gap-5 ">
                                        <div class="w-[40%] ">
                                            <div
                                                class="tombol-detail-pelayaran-tersedia flex gap-2 font-bold items-center cursor-pointer hover:underline hover:text-sky-500">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-[30px]"
                                                    viewBox="0 0 24 24">
                                                    <path fill="currentColor"
                                                        d="M3 9a1 1 0 0 0 0 2h18a1 1 0 1 0 0-2zm0 4a1 1 0 1 0 0 2h12a1 1 0 1 0 0-2z" />
                                                </svg>
                                                <h1>Detail Informasi</h1>
                                            </div>
                                        </div>
                                        <input type="radio" id="{{ $trip['id'] }}" name="depart-trip-id"
                                            value="{{ $trip['id'] }}" class="hidden">
                                        <label for={{ $trip['id'] }}
                                            data-tanggal-keberangkatan="{{ \Carbon\Carbon::parse($trip['departDate'] . ' ' . $trip['etd'])->locale('id')->isoFormat('LL HH:mm') }} {{ $trip['timeRegion'] }}"
                                            class="pilihan-kapal-pergi cursor-pointer w-[60%] text-center hover:bg-sky-700 py-2 px-5 bg-sky-500 text-white rounded-md">Pilih</label>
                                    </div>

                                </div>
                                <div
                                    class="detail-pelayaran-tersedia transition-all duration-300 ease-out max-h-0 overflow-x-scroll bg-gray-100 ">
                                    <table class="w-[80%]">
                                        <tr>

                                            <td class="py-2 whitespace-nowrap pr-5">Nama Kapal </td>
                                            <td class="py-2 whitespace-nowrap pr-5">Kelas Kabin</td>
                                            <td class="py-2 whitespace-nowrap pr-5">Kapasitas Kursi</td>
                                            <td class="py-2 whitespace-nowrap pr-5">Kursi Tersedia</td>

                                        </tr>
                                        <tr>
                                            <td class="py-2 whitespace-nowrap pr-5">{{ $trip['vesselName'] }}</td>
                                            <td class="py-2 whitespace-nowrap pr-5">{{ $trip['cabinClass'] }}</td>
                                            <td class="py-2 whitespace-nowrap pr-5">{{ $trip['capacitySeats'] }}</td>
                                            <td class="py-2 whitespace-nowrap pr-5">{{ $trip['availableSeats'] }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        @endforeach
                    </div>

                </div>
                <div
                    class="mb-10 container-pilihan-kapal-pulang {{ $data['returnTrips'] != null ? 'lg:w-[50%] w-full' : 'hidden' }} ">
                    <div class="mb-5 flex items-center gap-2">
                        <div class="">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-[50px] text-red-500"
                                viewBox="0 0 24 24">
                                <path fill="none" stroke="currentColor" stroke-linecap="round"
                                    stroke-linejoin="round" stroke-width="1.5" d="M20 12H4m0 0l6-6m-6 6l6 6" />
                            </svg>
                        </div>
                        <div class="">
                            <h1 class="text-xl font-bold">List Kapal Pulang</h1>
                            <p class="text-gray-500">Silahkan klik pilih pada kapal dengan jadwal yang anda inginkan
                            </p>
                        </div>
                    </div>
                    <div class="  lg:p-5 p-2">
                        @if ($data['returnTrips'] != null)
                            @foreach ($data['returnTrips'] as $trip)
                                <div data-port-origin-id={{ $trip['portOriginId'] }} data-trip-id={{ $trip['id'] }}
                                    data-port-destination-id={{ $trip['portDestinationId'] }}
                                    class="pilihan-pelayaran-tersedia w-full  bg-white text-[12px] mb-5 overflow-hidden rounded-md">
                                    <div class="p-5 ">
                                        <div class="flex justify-between  items-start gap-5">

                                            <div class="flex items-center text-md gap-10 ">
                                                <div class="">
                                                    <h1 class="lg:text-lg text-sm font-bold">
                                                        {{ $trip['portOriginName'] }}</h1>

                                                    <p>{{ $trip['etd'] . ' ' . $data['departTimeRegion'] }}</p>
                                                </div>
                                                <div class="flex items-center justify-center">
                                                    <div class="w-2 h-2 rounded-full bg-gray-500"></div>
                                                    <div class="w-10 border-t border-dashed border-gray-500"></div>
                                                    <div class="w-2 h-2 rounded-full bg-gray-300"></div>
                                                </div>
                                                <div class="">
                                                    <h1 class="lg:text-lg text-sm font-bold">
                                                        {{ $trip['portDestinationName'] }}
                                                    </h1>

                                                    <p>{{ $trip['eta'] . ' ' . $trip['timeRegion'] }}</p>
                                                </div>
                                            </div>
                                            <div class="font-bold text-xl text-orange-500 lg:block hidden">
                                                PULANG
                                            </div>
                                        </div>
                                        <div class="flex my-2 items-center  lg:gap-2 gap-5 ">
                                            <div class="w-[40%] ">
                                                <div
                                                    class="tombol-detail-pelayaran-tersedia flex gap-2 font-bold items-center cursor-pointer hover:underline hover:text-sky-500">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[30px]"
                                                        viewBox="0 0 24 24">
                                                        <path fill="currentColor"
                                                            d="M3 9a1 1 0 0 0 0 2h18a1 1 0 1 0 0-2zm0 4a1 1 0 1 0 0 2h12a1 1 0 1 0 0-2z" />
                                                    </svg>
                                                    <h1>Detail Informasi</h1>
                                                </div>
                                            </div>
                                            <input type="radio" id="{{ $trip['id'] }}" name="return-trip-id"
                                                value="{{ $trip['id'] }}" class="hidden">
                                            <label for={{ $trip['id'] }}
                                                data-tanggal-pulang="{{ \Carbon\Carbon::parse($trip['departDate'] . ' ' . $trip['etd'])->locale('id')->isoFormat('LL HH:mm') }} {{ $trip['timeRegion'] }}"
                                                class="pilihan-kapal-pulang cursor-pointer w-[60%] text-center hover:bg-sky-700 py-2 px-5 bg-sky-500 text-white rounded-md">Pilih</label>
                                        </div>

                                    </div>
                                    <div
                                        class="detail-pelayaran-tersedia transition-all duration-300 ease-out max-h-0 overflow-x-scroll bg-gray-100 ">
                                        <table class="w-[80%]">
                                            <tr>

                                                <td class="py-2 whitespace-nowrap pr-5">Nama Kapal </td>
                                                <td class="py-2 whitespace-nowrap pr-5">Kelas Kabin</td>
                                                <td class="py-2 whitespace-nowrap pr-5">Kapasitas Kursi</td>
                                                <td class="py-2 whitespace-nowrap pr-5">Kursi Tersedia</td>

                                            </tr>
                                            <tr>
                                                <td class="py-2 whitespace-nowrap pr-5">{{ $trip['vesselName'] }}</td>
                                                <td class="py-2 whitespace-nowrap pr-5">{{ $trip['cabinClass'] }}</td>
                                                <td class="py-2 whitespace-nowrap pr-5">{{ $trip['capacitySeats'] }}
                                                </td>
                                                <td class="py-2 whitespace-nowrap pr-5">{{ $trip['availableSeats'] }}
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>

                </div>
            </div>
            <div class="container-tombol-bayar-kapal-feri">
                <div class="w-full bg-white p-5">
                    <table class="w-full text-sm lg:hidden md:hidden ">
                        <tr class="font-bold uppercase">
                            <td class="py-2 ">Tanggal Pergi</td>

                        </tr>
                        <tr>

                            <td class="indikator-tanggal-pergi py-2 ">Belum Dipilih</td>

                        </tr>
                        <tr>
                            <td
                                class="font-bold uppercase py-2 {{ $data['returnTrips'] != null ? 'table-cell' : 'hidden' }}">
                                Tanggal
                                Pulang</td>
                        </tr>
                        <tr>
                            <td
                                class="indikator-tanggal-pulang py-2 {{ $data['returnTrips'] != null ? 'table-cell' : 'hidden' }}">
                                Belum Dipilih</td>
                        </tr>
                    </table>
                    <table class="hidden sm:hidden lg:table md:table w-full text-sm">
                        <tr class="font-bold uppercase">
                            <td class="py-2 ">Tanggal Pergi</td>
                            <td
                                class="font-bold uppercase py-2 {{ $data['returnTrips'] != null ? 'table-cell' : 'hidden' }}">
                                Tanggal
                                Pulang</td>
                        </tr>
                        <tr class="">
                            <td class="indikator-tanggal-pergi py-2 ">Belum Dipilih</td>
                            <td
                                class="indikator-tanggal-pulang py-2 {{ $data['returnTrips'] != null ? 'table-cell' : 'hidden' }}">
                                Belum Dipilih
                            </td>
                        </tr>
                    </table>
                    <Button type="submit"
                        class="w-full py-2 px-5 text-white cursor-pointer hover:bg-sky-700 bg-sky-500 rounded-lg">Lanjutkan
                        Booking</Button>
                    <p class="text-[12px] text-red-500 text-center mt-2">*Pastikan kamu sudah memilih kapal yang
                        tersedia</p>
                </div>
            </div>
        </form>
    </div>
</x-ferry-layout>
<script>
    $('.tombol-detail-pelayaran-tersedia').on('click', function() {
        $(this).closest('.pilihan-pelayaran-tersedia').find('.detail-pelayaran-tersedia').toggleClass(
            'max-h-0 max-h-[400px] p-5')
    })

    $('.pilihan-kapal-pergi').on('click', function() {
        $('.pilihan-kapal-pergi').addClass('text-white bg-sky-500')
        $('.pilihan-kapal-pergi').html('Pilih')
        $(this).removeClass('text-white bg-sky-500').addClass('ring ring-sky-500 text-sky-500')
        $(this).html('Di Pilih')
        console.log()
        let tanggalBerangkat = $(this).data('tanggalKeberangkatan')
        $('.indikator-tanggal-pergi').html(tanggalBerangkat)
        $('.container-pilihan-kapal-pulang')[0].scrollIntoView({
            behavior: "smooth",
            block: "start"
        });

    })
    $('.pilihan-kapal-pulang').on('click', function() {
        $('.pilihan-kapal-pulang').addClass('text-white bg-sky-500')
        $('.pilihan-kapal-pulang').html('Pilih')
        $(this).removeClass('text-white bg-sky-500').addClass('ring ring-sky-500 text-sky-500')
        $(this).html('Di Pilih')
        let tanggalPulang = $(this).data('tanggalPulang')
        $('.indikator-tanggal-pulang').html(tanggalPulang)
        $('.container-tombol-bayar-kapal-feri')[0].scrollIntoView({
            behavior: "smooth",
            block: "start"
        });
    })
</script>
