<x-client-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="w-full pt-[130px] flex justify-center bg-gray-100 font-dmsans">
        <div class="lg:w-[80%] w-[90%] mb-10">
            @if (count($data['listTrip']['keberangkatan']) > 0)
                <div class="w-full flex lg:flex-row flex-col lg:gap-10 gap-5">
                    <div class="lg:w-{{ !isset($data['listTrip']['kepulangan']) ? 'full' : '[50%]' }} w-full">
                        <div class="w-full mb-10">
                            <div class="mb-3">
                                <h1 class=" font-bold text-3xl text-sky-500">Jadwal Keberangkatan</h1>
                                <p class="text-[12px]">Silahkan pilih jadwal keberangkatan</p>
                            </div>
                            <div class="w-full ">
                                @if (count($data['listTrip']['keberangkatan']) > 0)
                                    @foreach ($data['listTrip']['keberangkatan'] as $index => $tripkeberangkatan)
                                        <div class="container-list-jadwal-sindo mb-3 shadow-md">
                                            <div class="py-3 px-3 bg-gradient-to-r from-blue-500 to-sky-600 text-white">
                                                <div class="flex    ">
                                                    <div class="w-[60%]  pl-5 ">
                                                        <div class="flex w-full justify-between ">
                                                            <div class="flex items-center gap-3">
                                                                <div class="font-bold text-lg">
                                                                    {{ $tripkeberangkatan['departureTime'] }}</div>
                                                                <span>
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        class="w-[30px]" viewBox="0 0 24 24">
                                                                        <path fill="currentColor"
                                                                            d="M14.143 15.962a.5.5 0 0 1-.244.68l-9.402 4.193c-1.495.667-3.047-.814-2.306-2.202l3.152-5.904c.245-.459.245-1 0-1.458L2.191 5.367c-.74-1.388.81-2.87 2.306-2.202l3.525 1.572a2 2 0 0 1 .974.932z" />
                                                                        <path fill="currentColor"
                                                                            d="M15.533 15.39a.5.5 0 0 0 .651.233l4.823-2.15c1.323-.59 1.323-2.355 0-2.945L12.109 6.56a.5.5 0 0 0-.651.68z"
                                                                            opacity="0.5" />
                                                                    </svg>
                                                                </span>
                                                                <div class=" font-bold  text-lg">
                                                                    {{ $tripkeberangkatan['arrivalTime'] }}</div>
                                                            </div>

                                                        </div>

                                                    </div>
                                                    <div class="w-[40%] flex items-center justify-end">
                                                        <input type="radio" name="id_trip_keberangkatan"
                                                            class="hidden"
                                                            id="pilihan-trip-keberangkatan-{{ $index }}">
                                                        <label for="pilihan-trip-keberangkatan-{{ $index }}"
                                                            data-departure-time={{ $tripkeberangkatan['departureTime'] }}
                                                            data-arrival-time={{ $tripkeberangkatan['arrivalTime'] }}
                                                            data-trip-id={{ $tripkeberangkatan['tripSchedID'] }}
                                                            data-trip-sched-id={{ $tripkeberangkatan['tripSchedID'] }}
                                                            data-gate-open={{ $tripkeberangkatan['gateOpen'] }}
                                                            data-gate-close={{ $tripkeberangkatan['gateClose'] }}
                                                            class="tombol-pilih-jadwal-keberangkatan  py-2 px-5 w-[80%] font-bold text-center  uppercase text-[12px] ring ring-white hover:ring-none hover:text-sky-500  hover:bg-white  cursor-pointer">Pilih</label>
                                                    </div>
                                                </div>
                                                <div class=" text-[12px] pl-5 ">
                                                    <span
                                                        class="tombol-informasi-detail-jadwal-sindo underline cursor-pointer">Informasi
                                                        Detail</span>

                                                </div>
                                            </div>

                                            <div
                                                class="container-detail-informasi-jadwal-sindo transition-all ease-out duration-500 w-full max-h-0 overflow-hidden bg-white text-[12px]">
                                                <div class="px-5 py-3">
                                                    <table class="w-full">
                                                        <tr>
                                                            <td>Kursi Tersedia</td>
                                                            <td>Gate Open</td>
                                                            <td>Gate Close</td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="flex items-center gap-2">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        class="w-[20px]" viewBox="0 0 24 24">
                                                                        <path fill="currentColor"
                                                                            d="M4 18v3h3v-3h10v3h3v-6H4zm15-8h3v3h-3zM2 10h3v3H2zm15 3H7V5a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2z" />
                                                                    </svg>
                                                                    <span>{{ $tripkeberangkatan['usedSeat'] }}</span>
                                                                </div>
                                                            </td>
                                                            <td>{{ $tripkeberangkatan['gateOpen'] }}</td>
                                                            <td>{{ $tripkeberangkatan['gateClose'] }}</td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif



                            </div>
                        </div>
                    </div>
                    @if (isset($data['listTrip']['kepulangan']))
                        <div class="lg:w-[50%] w-full  container-tombol-jadwal-kepulangan-sindo">
                            <div class="w-full mb-10">
                                <div class="mb-3">
                                    <h1 class=" font-bold text-3xl text-sky-500">Jadwal Kepulangan</h1>
                                    <p class="text-[12px]">Silahkan pilih jadwal keberangkatan</p>
                                </div>
                                <div class="w-full ">
                                    @if (count($data['listTrip']['kepulangan']) > 0)
                                        @foreach ($data['listTrip']['kepulangan'] as $index => $tripkepulangan)
                                            <div class="container-list-jadwal-sindo mb-3 shadow-md">
                                                <div
                                                    class="py-3 px-3 bg-gradient-to-r from-blue-500 to-sky-600 text-white">
                                                    <div class="flex    ">
                                                        <div class="w-[60%]  pl-5 ">
                                                            <div class="flex w-full justify-between ">
                                                                <div class="flex items-center gap-3">
                                                                    <div class="font-bold text-lg">
                                                                        {{ $tripkepulangan['departureTime'] }}</div>
                                                                    <span>
                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                            class="w-[30px]" viewBox="0 0 24 24">
                                                                            <path fill="currentColor"
                                                                                d="M14.143 15.962a.5.5 0 0 1-.244.68l-9.402 4.193c-1.495.667-3.047-.814-2.306-2.202l3.152-5.904c.245-.459.245-1 0-1.458L2.191 5.367c-.74-1.388.81-2.87 2.306-2.202l3.525 1.572a2 2 0 0 1 .974.932z" />
                                                                            <path fill="currentColor"
                                                                                d="M15.533 15.39a.5.5 0 0 0 .651.233l4.823-2.15c1.323-.59 1.323-2.355 0-2.945L12.109 6.56a.5.5 0 0 0-.651.68z"
                                                                                opacity="0.5" />
                                                                        </svg>
                                                                    </span>
                                                                    <div class=" font-bold  text-lg">
                                                                        {{ $tripkepulangan['arrivalTime'] }}</div>
                                                                </div>

                                                            </div>

                                                        </div>
                                                        <div class="w-[40%] flex items-center justify-end">
                                                            <input type="radio" name="id_trip_kepulangan"
                                                                class="hidden"
                                                                id="pilihan-trip-kepulangan-{{ $index }}">
                                                            <label for="pilihan-trip-kepulangan-{{ $index }}"
                                                                data-departure-time={{ $tripkepulangan['departureTime'] }}
                                                                data-arrival-time={{ $tripkepulangan['arrivalTime'] }}
                                                                data-trip-id={{ $tripkepulangan['tripSchedID'] }}
                                                                data-trip-sched-id={{ $tripkepulangan['tripSchedID'] }}
                                                                data-gate-open={{ $tripkepulangan['gateOpen'] }}
                                                                data-gate-close={{ $tripkepulangan['gateClose'] }}
                                                                class="tombol-pilih-jadwal-kepulangan py-2 px-5 w-[80%] font-bold text-center  uppercase text-[12px] ring ring-white hover:ring-none hover:text-sky-500  hover:bg-white  cursor-pointer">Pilih</label>
                                                        </div>
                                                    </div>
                                                    <div class=" text-[12px] pl-5 ">
                                                        <span
                                                            class="tombol-informasi-detail-jadwal-sindo underline cursor-pointer">Informasi
                                                            Detail</span>

                                                    </div>
                                                </div>

                                                <div
                                                    class="container-detail-informasi-jadwal-sindo transition-all ease-out duration-500 w-full max-h-0 overflow-hidden bg-white text-[12px]">
                                                    <div class="px-5 py-3">
                                                        <table class="w-full">
                                                            <tr>
                                                                <td>Kursi Tersedia</td>
                                                                <td>Gate Open</td>
                                                                <td>Gate Close</td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <div class="flex items-center gap-2">
                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                            class="w-[20px]" viewBox="0 0 24 24">
                                                                            <path fill="currentColor"
                                                                                d="M4 18v3h3v-3h10v3h3v-6H4zm15-8h3v3h-3zM2 10h3v3H2zm15 3H7V5a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2z" />
                                                                        </svg>
                                                                        <span>{{ $tripkepulangan['usedSeat'] }}</span>
                                                                    </div>
                                                                </td>
                                                                <td>{{ $tripkepulangan['gateOpen'] }}</td>
                                                                <td>{{ $tripkepulangan['gateClose'] }}</td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif



                                </div>
                            </div>

                        </div>
                    @endif
                </div>
                <form action="/sindo-create-booking" method="POST" class="w-full">
                    @csrf
                    <input type="hidden" name="tipe_rute" value="{{ $data['tipe_rute'] }}" class="">
                    <input type="hidden" name="tanggal_keberangkatan" value="{{ $data['tanggal_keberangkatan'] }}"
                        class="">
                    <input type="hidden" name="id_keberangkatan" value="{{ $data['id_keberangkatan'] }}"
                        class="">
                    <input type="hidden" name="id_trip_keberangkatan" class="">
                    <input type="hidden" name="trip_time_keberangkatan" class="">
                    <input type="hidden" name="trip_time_keberangkatan_tiba" class="">
                    <input type="hidden" name="gate_open_keberangkatan" class="">
                    <input type="hidden" name="gate_close_keberangkatan" class="">
                    <input type="hidden" name="tanggal_kepulangan" class=""
                        value="{{ $data['tanggal_kepulangan'] }}">
                    <input type="hidden" name="id_kepulangan" class="" value="{{ $data['id_kepulangan'] }}">
                    <input type="hidden" name="id_trip_kepulangan" class="">
                    <input type="hidden" name="trip_time_kepulangan" class="">
                    <input type="hidden" name="trip_time_kepulangan_tiba" class="">
                    <input type="hidden" name="gate_open_kepulangan" class="">
                    <input type="hidden" name="gate_close_kepulangan" class="">
                    <input type="hidden" name="dewasa" class="" value="{{ $data['dewasa'] }}">
                    <input type="hidden" name="anak" class="" value="{{ $data['anak'] }}">
                    <input type="hidden" name="balita" class="" value="{{ $data['balita'] }}">
                    <input type="hidden" name="kode_keberangkatan" class=""
                        value="{{ $data['kode_keberangkatan'] }}">
                    <input type="hidden" name="kode_kepulangan" class=""
                        value="{{ $data['kode_kepulangan'] }}">
                    <div class="w-full lg:block md:block sm:hidden hidden">
                        <div class="bg-white shadow-md">
                            <div class="border-b border-gray-200 p-3 bg- mb-2">
                                <h1 class="font-bold">Rute Keberangkatan</h1>
                            </div>
                            <div class="p-3">
                                <table class="w-full text-[12px] font-bold text-gray-500">
                                    <tr>
                                        <td class="pb-2">{{ $data['tanggal_keberangkatan'] }}</td>
                                        <td class="pb-2">{{ $data['kode_keberangkatan'] }}</td>

                                        <td class="pb-2 indikator-waktu-keberangkatan-sindo">--:--</td>
                                        <td class="pb-2 indikator-waktu-keberangkatan-tiba-sindo">--:--</td>
                                    </tr>
                                    @if (isset($data['listTrip']['kepulangan']))
                                        <tr>
                                            <td class="pb-2">{{ $data['tanggal_kepulangan'] }}</td>
                                            <td class="pb-2">{{ $data['kode_kepulangan'] }}</td>

                                            <td class="pb-2 indikator-waktu-kepulangan-sindo">--:--</td>
                                            <td class="pb-2 indikator-waktu-kepulangan-tiba-sindo">--:--</td>
                                        </tr>
                                    @endif

                                </table>
                            </div>
                            <button
                                class="w-full text-center py-2 bg-sky-500 text-white hover:bg-sky-700 text-[12px] cursor-pointer bg-gradient-to-rtext-[12px]">Booking
                                Pelayaran</button>
                        </div>
                    </div>
                    <div class="w-full lg:hidden md:hidden sm:block ">


                        <div class="bg-white shadow-md">
                            <div class="border-b border-gray-200 p-3 bg- mb-2">
                                <h1 class="font-bold">Rute Keberangkatan</h1>
                            </div>
                            <div class="p-3">
                                <table class="w-full text-[12px] font-bold text-gray-500">
                                    <tr>
                                        <td class="pb-2 w-[50%]">{{ $data['tanggal_keberangkatan'] }}</td>
                                        <td class="pb-2 w-[50%] ">
                                            <div class="flex items-center justify-center gap-5">
                                                <span class="indikator-waktu-keberangkatan-sindo">--:--</span>
                                                <span class="indikator-waktu-keberangkatan-tiba-sindo">--:--</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" class="pb-2 ">{{ $data['kode_keberangkatan'] }}</td>

                                    </tr>
                                    @if (isset($data['listTrip']['kepulangan']))
                                        <tr>
                                            <td class="pb-2 w-[50%]">{{ $data['tanggal_kepulangan'] }}</td>
                                            <td class="pb-2 w-[50%] ">
                                                <div class="flex items-center justify-center gap-5">
                                                    <span class="indikator-waktu-kepulangan-sindo">--:--</span>
                                                    <span class="indikator-waktu-kepulangan-tiba-sindo">--:--</span>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="2"class="pb-2 ">{{ $data['kode_kepulangan'] }}</td>

                                        </tr>
                                    @endif

                                </table>
                            </div>
                            <button type="submit"
                                class="w-full text-center py-2 bg-sky-500 text-white hover:bg-sky-700 text-[12px] cursor-pointer bg-gradient-to-rtext-[12px]">Booking
                                Pelayaran</button>
                        </div>
                    </div>
                </form>
            @else
                <div class="w-full h-[400px] flex justify-center items-center">
                    <div class="">
                        <div class="">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-[100px] text-sky-500" viewBox="0 0 32 32"><path fill="currentColor" d="M28.828 5a2.75 2.75 0 0 0-2.555 1.733L25 10h-1v-.198A.8.8 0 0 0 23.202 9H21V7.807a.749.749 0 0 0-.5-1.307a.749.749 0 0 0-.5 1.307V9h-2.192a.8.8 0 0 0-.798.802V10h-1.679a.82.82 0 0 0-.552.235l-.768.765H30V5.634A.633.633 0 0 0 29.365 5zM12 13l1.005-1H30v2H10.037l.54-.53c.31-.3.732-.47 1.163-.47zm18 2H9.019L8 16H4.587c-.962 0-1.711.848-1.57 1.786l.587 4.111c.165 1.918 1.012 3.645 2.288 5.006l.066.029a.8.8 0 0 0 .29.034c.18 0 .25-.021.283-.033c.054-.02.11-.049.298-.16l.012-.008C7.357 26.457 8.139 26 9.488 26c1.35 0 2.132.457 2.647.764l.011.006c.188.112.245.142.3.162a.8.8 0 0 0 .291.034a.8.8 0 0 0 .29-.034c.057-.02.114-.05.301-.162l.012-.006c.515-.306 1.297-.764 2.646-.764c1.35 0 2.131.457 2.646.764l.012.006c.09.054.2.126.3.162a.8.8 0 0 0 .29.034a.8.8 0 0 0 .291-.034c.056-.02.113-.05.3-.162l.012-.006c.515-.306 1.297-.764 2.647-.764s2.134.455 2.652.762l.012.008c.189.111.246.142.303.162a.9.9 0 0 0 .29.034a.9.9 0 0 0 .295-.035a2 2 0 0 0 .307-.164l.01-.006C26.87 26.456 27.653 26 29 26h1v-2H8.45c-.25 0-.45-.22-.45-.5s.199-.5.45-.5H30zM6.5 19c-.28 0-.5-.22-.5-.5c0-.27.22-.5.5-.5s.5.22.5.5s-.22.5-.5.5m3.84-1h.33c.19 0 .34.15.34.34v1.32c0 .19-.15.34-.34.34h-.33c-.19 0-.34-.15-.34-.34v-1.32c0-.19.15-.34.34-.34m1.66.34c0-.19.15-.34.34-.34h.33c.19 0 .34.15.34.34v1.32c0 .19-.15.34-.34.34h-.33c-.19 0-.34-.15-.34-.34zm2.35-.34h.33c.19 0 .34.15.34.34v1.32c0 .19-.15.34-.34.34h-.33c-.19 0-.34-.15-.34-.34v-1.32c0-.19.15-.34.34-.34m1.65.34c0-.19.15-.34.34-.34h.33c.19 0 .34.15.34.34v1.32c0 .19-.15.34-.34.34h-.33c-.19 0-.34-.15-.34-.34zm5.34-.34h.33c.19 0 .34.15.34.34v1.32c0 .19-.15.34-.34.34h-.33c-.19 0-.34-.15-.34-.34v-1.32c0-.19.15-.34.34-.34m1.66.34c0-.19.15-.34.34-.34h.33c.19 0 .34.15.34.34v1.32c0 .19-.15.34-.34.34h-.33c-.19 0-.34-.15-.34-.34zm2.34-.34h.33c.19 0 .34.15.34.34v1.32c0 .19-.15.34-.34.34h-.33c-.19 0-.34-.15-.34-.34v-1.32c0-.19.15-.34.34-.34m2 0h.33c.19 0 .34.15.34.34v1.32c0 .19-.15.34-.34.34h-.33c-.19 0-.34-.15-.34-.34v-1.32c0-.19.15-.34.34-.34M6.925 27.853a1.7 1.7 0 0 1-.676.112c-.538 0-.757-.13-1.102-.335l-.012-.007C4.675 27.35 4.081 27 3 27H2v4h28v-4h-1c-1.08 0-1.676.349-2.138.622l-.01.006c-.35.206-.571.337-1.11.337c-.537 0-.757-.13-1.103-.335l-.013-.008c-.463-.274-1.058-.622-2.142-.622c-1.081 0-1.675.35-2.136.623l-.011.007c-.345.205-.564.335-1.102.335s-.757-.13-1.102-.335l-.012-.007c-.46-.274-1.054-.623-2.135-.623s-1.675.35-2.135.623l-.012.007c-.345.205-.564.335-1.102.335c-.537 0-.757-.13-1.102-.335l-.011-.007c-.46-.274-1.055-.623-2.136-.623c-1.08 0-1.675.35-2.135.624l-.012.007c-.151.09-.277.165-.416.222"/></svg>
                        </div>
                        <h1 class="text-2xl text-sky-500 font-bold">TRIP TIDAK DITEMUKAN</h1>
                        <h3 class="text-sm text-gray-500">Mohon maaf,Rute tidak ditemukan</h3>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-client-layout>
