<x-client-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="w-full flex justify-center pt-[130px] bg-gray-200 font-dmsans">
        <div class="lg:w-[80%] w-[95%] ">
            <div class="w-full flex items-center  gap-2 mb-5">
                <span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[30px] " viewBox="0 0 16 16">
                        <path fill="currentColor"
                            d="M5 1a.5.5 0 0 1 .5.5V2h2v-.5a.5.5 0 0 1 1 0V2h2v-.5a.5.5 0 0 1 1 0V2A1.5 1.5 0 0 1 13 3.5V10H9.5A1.5 1.5 0 0 0 8 11.5V15H4.5A1.5 1.5 0 0 1 3 13.5v-10A1.5 1.5 0 0 1 4.5 2v-.5A.5.5 0 0 1 5 1m.5 4.5A.5.5 0 0 0 6 6h4a.5.5 0 0 0 0-1H6a.5.5 0 0 0-.5.5m0 3A.5.5 0 0 0 6 9h4a.5.5 0 0 0 0-1H6a.5.5 0 0 0-.5.5m0 3a.5.5 0 0 0 .5.5h.5a.5.5 0 0 0 0-1H6a.5.5 0 0 0-.5.5M9 14.69q.077-.06.146-.13l3.415-3.414q.07-.07.128-.146H9.5a.5.5 0 0 0-.5.5z" />
                    </svg>
                </span>
                <div class=" ">
                    <h1 class="text-lg font-bold">Verifikasi Data Booking</h1>
                    <p class="text-sm ">Berikut adalah rekap data booking pelayaran</p>
                </div>
            </div>

            <div class="w-full ">
                <div class="w-full mb-5">
                    <div class="bg-white shadow-md mb-5  rounded-sm ">
                        <div class="p-4 border-b border-gray-300 ">
                            <h1 class="text-lg font-bold">Data Pelayaran</h1>

                        </div>
                        <div class="p-4">
                            {{-- pc --}}
                            <div class="">
                                <table class="text-[12px] whitespace-nowrap w-full ">

                                    <tr>
                                        <td class="pb-2 font-bold">Kode Booking</td>
                                        <td class="pb-2">{{ $dataTransaksi->booking_code }}</td>
                                    </tr>

                                    <tr>
                                        <td class="pb-2 font-bold">RUTE STATUS</td>
                                        <td class="pb-2">

                                            {{ $dataTransaksi->is_return_trip == 1 ? 'Two Way' : 'One Way' }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white shadow-md mb-5  rounded-sm ">
                        <div class="p-4 border-b border-gray-300 ">
                            <h1 class="text-lg font-bold">Data Penumpang</h1>
                        </div>
                        <div class="p-4">
                            {{-- pc --}}
                            <div class="hidden sm:hidden md:block lg:block">
                                <table class="text-[12px] whitespace-nowrap w-full ">
                                    <tr class="">
                                        <td class="pr-3 capitalize font-bold pb-2">Nomor Paspor</td>
                                        <td class="pr-3 capitalize font-bold pb-2">Nama Lengkap</td>
                                        <td class="pr-3 capitalize font-bold pb-2">Jenis Kelamin</td>
                                        <td class="pr-3 capitalize font-bold pb-2">Tanggal Lahir</td>
                                        <td class="pr-3 capitalize font-bold pb-2">Tanggal Pembuatan Paspor</td>
                                        <td class="pr-3 capitalize font-bold pb-2">Tanggal Expired Paspor</td>
                                        <td class="pr-3 capitalize font-bold pb-2">Negara Penerbit Paspor</td>
                                        <td class="pr-3 capitalize font-bold pb-2">Kewarganegaraan</td>
                                    </tr>
                                    @foreach ($data['data']['records'] as $passengerData)
                                        <tr class="">
                                            <td class="pr-3 capitalize  pb-2">
                                                {{ $passengerData['identification']['no'] }}</td>
                                            <td class="pr-3 capitalize  pb-2">
                                                {{ $passengerData['identification']['fullName'] }}</td>
                                            <td class="pr-3 capitalize  pb-2">
                                                {{ $passengerData['identification']['gender'] == 0 ? 'Laki-Laki' : 'Perempuan' }}
                                            </td>
                                            <td class="pr-3 capitalize  pb-2">
                                                {{ \Carbon\Carbon::parse($passengerData['identification']['dateOfBirth'])->locale('id')->isoFormat('LL') }}
                                            </td>
                                            <td class="pr-3 capitalize  pb-2">
                                                {{ \Carbon\Carbon::parse($passengerData['identification']['issueDate'])->locale('id')->isoFormat('LL') }}
                                            </td>
                                            <td class="pr-3 capitalize  pb-2">
                                                {{ \Carbon\Carbon::parse($passengerData['identification']['expiryDate'])->locale('id')->isoFormat('LL') }}
                                            </td>
                                            <td class="pr-3 capitalize  pb-2">
                                                {{ $passengerData['identification']['issuanceCountry']['name'] }}</td>
                                            <td class="pr-3 capitalize  pb-2">
                                                {{ $passengerData['identification']['nationality']['name'] }}</td>
                                        </tr>
                                    @endforeach

                                </table>
                            </div>

                            <div class="lg:hidden md:hidden sm:block block">
                                @foreach ($data['data']['records'] as $index => $passengerData)
                                    <table class="text-[12px] whitespace-nowrap w-full mb-5 ">
                                        <tr class="bg-gray-500 text-white">
                                            <td colspan="2" class="p-2">Penumpang {{ $index + 1 }}</td>
                                        </tr>
                                        <tr>
                                            <td class="p-2">Nomor Paspor</td>
                                            <td class="p-2"> {{ $passengerData['identification']['no'] }}</td>
                                        </tr>
                                        <tr>
                                            <td class="p-2">Nama Lengkap</td>
                                            <td class="p-2"> {{ $passengerData['identification']['fullName'] }}</td>
                                        </tr>
                                        <tr>
                                            <td class="p-2">Jenis Kelamin</td>
                                            <td class="p-2">
                                                {{ $passengerData['identification']['gender'] == 0 ? 'Laki-Laki' : 'Perempuan' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="p-2">Tanggal Lahir</td>
                                            <td class="p-2">
                                                {{ \Carbon\Carbon::parse($passengerData['identification']['dateOfBirth'])->locale('id')->isoFormat('LL') }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="p-2">Tanggal Pembuatan Paspor</td>
                                            <td class="p-2">
                                                {{ \Carbon\Carbon::parse($passengerData['identification']['issueDate'])->locale('id')->isoFormat('LL') }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="p-2">Tanggal Expired Paspor</td>
                                            <td class="p-2">
                                                {{ \Carbon\Carbon::parse($passengerData['identification']['expiryDate'])->locale('id')->isoFormat('LL') }}
                                            </td>

                                        </tr>
                                        <tr>
                                            <td class="p-2">Negara Penerbit paspor</td>
                                            <td class="p-2">
                                                {{ $passengerData['identification']['issuanceCountry']['name'] }}</td>
                                        </tr>
                                        <tr>
                                            <td class="p-2">Kewarganegaraan</td>
                                            <td class="p-2">
                                                {{ $passengerData['identification']['nationality']['name'] }}</td>
                                        </tr>
                                    </table>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="w-full ">
                    <div class="mb-5 flex items-center gap-3">
                        <span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-[25px]" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="M24 3.8A3.5 3.5 0 0 0 20.5.3h-17A3.52 3.52 0 0 0 0 3.8v13A4.52 4.52 0 0 0 3.31 21c12.13 2.83 11.39 2.7 11.93 2.7a2.67 2.67 0 0 0 1.76-.59a2.84 2.84 0 0 0 1-2.31v-9.69A4.27 4.27 0 0 0 14.89 7L4.06 4a.75.75 0 0 1 .39-1.45c3.73 1 3.52 1 3.57 1H20.5a.75.75 0 0 1 0 1.5h-5.24a.25.25 0 0 0-.24.22a.25.25 0 0 0 .18.28a5.72 5.72 0 0 1 3 1.91a.25.25 0 0 0 .2.09h2.1a.75.75 0 0 1 0 1.5h-1a.24.24 0 0 0-.2.11a.25.25 0 0 0 0 .22a5.6 5.6 0 0 1 .28 1.73v6.94a.25.25 0 0 0 .25.25h.75A3.5 3.5 0 0 0 24 14.8Zm-8.5 11.5a2 2 0 1 1-2-2a2 2 0 0 1 2 2" />
                            </svg>
                        </span>
                        <div class="">
                            <h1 class="text-lg font-bold">Biaya Perjalanan</h1>
                            <p class="text-sm">Berikut adalah rincian biaya pelayaran yang harus dibayar</p>
                        </div>

                    </div>
                    <div class="mb-5">
                        <div class="">
                            <div class="w-full flex bg-white">
                                <div class="w-full">
                                    <table class="w-full text-[12px]">
                                        <tr class="">
                                            <td colspan="2" class="">
                                                <div class="bg-gray-400 text-white font-bold text-center mb-2 py-2">
                                                    <h1>Rincian Kepergian</h1>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="w-[50%] pb-2 px-2">Rute Perjalanan Pergi</td>
                                            <td class="w-[50%] pb-2 px-2">{{ $dataTransaksi->departure_code }} </td>
                                        </tr>
                                        @if ($dataTransaksi->is_return_trip == 1)
                                            <tr>
                                                <td class="w-[50%] pb-2 px-2">Rute Perjalanan Pergi</td>
                                                <td class="w-[50%] pb-2 px-2">{{ $dataTransaksi->return_code }} </td>
                                            </tr>
                                        @endif

                                        <tr>
                                            <td class="w-[50%] pb-2 px-2">Jumlah Penumpang</td>
                                            <td class="w-[50%] pb-2 px-2">{{ $data['data']['totalRecords'] }} </td>
                                        </tr>
                                        <tr>
                                            <td class="w-[50%] pb-2 px-2">Harga Tiket</td>
                                            <td class="w-[50%] pb-2 px-2">
                                                {{ 'Rp.' . number_format($hargaTiket['pertiket'], 0, '', '.') }}</td>
                                        </tr>


                                        <tr class="bg-gray-500 text-white font-bold">
                                            <td class="w-[50%] p-2">Total Biaya</td>
                                            <td class="w-[50%] p-2">
                                                {{ 'Rp.' . number_format($dataTransaksi->total_price, 0, '', '.') }}
                                            </td>
                                        </tr>
                                    </table>
                                </div>

                            </div>
                        </div>

                        <form action="/kapal-feri-sindo/bayar-tiket" method="POST" class="my-2">
                            @csrf
                            <input type="hidden" name="id" value="{{ $dataTransaksi->id }}">
                            <button type="submit"
                                class="w-full py-2 text-sm mb-2 bg-sky-500 hover:bg-sky-700 cursor-pointer text-white ">Bayar
                                Tiket</button>

                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-client-layout>
