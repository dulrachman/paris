<x-client-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="w-full flex justify-center pt-[130px] print:pt-0 bg-gray-200 font-dmsans">
        <div class="lg:w-[80%] w-full ">
            <div class="bg-white shadow-md mb-10">
                <div class="flex lg:flex-row flex-col p-5 border-b mb-5 border-gray-300">
                    <div class="lg:w-[80%] lg:order-1 order-2">
                        <table class="w-full text-[12px] whitespace-nowrap ">

                            <tr>
                                <td class="capitalize pb-2 pr-2">Nomor Booking</td>
                                <td class="pb-2 pr-2">{{ $data['no'] }}</td>
                            </tr>
                            <tr>
                                <td class="capitalize pb-2 pr-2">Id Booking</td>
                                <td class="pb-2 pr-2">{{ $data['id'] }}</td>
                            </tr>

                            <tr>
                                <td class="capitalize pb-2 pr-2">Waktu Transaksi</td>
                                <td class="pb-2 pr-2">
                                    {{ \Carbon\Carbon::parse($data['transactionTime'])->locale('id')->isoFormat('dddd, LL HH:mm') }}
                                </td>
                            </tr>
                            <tr>
                                <td class="capitalize pb-2 pr-2">Waktu Submit</td>
                                <td class="pb-2 pr-2">
                                    {{ \Carbon\Carbon::parse($data['submittedAt'])->locale('id')->isoFormat('dddd, LL HH:mm') }}
                                </td>
                            </tr>
                            <tr>
                                <td class="capitalize pb-2 pr-2">Status Transaksi</td>
                                <td class="pb-2 pr-2">
                                    <h1
                                        class="font-bold  {{ $dataTransaksi->transaction_status == 'paid' ? 'text-green-500' : 'text-red-500' }} uppercase">
                                        {{ $dataTransaksi->transaction_status == 'paid' ? 'Lunas' : 'Belum Lunas' }}
                                    </h1>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div
                        class="lg:w-[20%] w-full flex items-center justify-center bg-sky-950 lg:order-2 order-1 lg:mb-none mb-5">
                        <div class="lg:h-[100px] lg:w-[100px] w-[70px] h-[70px] flex justify-center items-center">
                            <img src="{{ asset('img/tiket-putih.png') }}" alt="" class="w-full">
                        </div>
                    </div>
                </div>
                <div class="">
                    <div class=" w-full px-5">
                        <h1 class="text-md font-bold">Data Kepergian</h1>
                        <p class="text-[12px]">Berikut adalah data kepergian pelayaran</p>
                    </div>
                    <div class="w-full p-5 text-[12px]">
                        <div class="">
                            <table class="w-full border ">
                                <tr>
                                    <td class="px-2 pb-2 border border-gray-300 pt-2">Tanggal Kepergian</td>
                                    <td class="px-2 pb-2 border border-gray-300">
                                        {{ \Carbon\Carbon::parse($data['departureCoreApiTrip']['date'])->locale('id')->isoFormat('dddd, LL') }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-2 pb-2 border border-gray-300">Jam Keberangkatan</td>
                                    <td class="px-2 pb-2 border border-gray-300">
                                        {{ Str::substr($data['departureCoreApiTrip']['time'], 0, 2) . ':' . Str::substr($data['departureCoreApiTrip']['time'], 2, 2) }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-2 pb-2 border border-gray-300">Gate open</td>
                                    <td class="px-2 pb-2 border border-gray-300">
                                        {{ Str::substr($data['departureCoreApiTrip']['gateOpen'], 0, 2) . ':' . Str::substr($data['departureCoreApiTrip']['gateOpen'], 2, 2) }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-2 pb-2 border border-gray-300">Gate close</td>
                                    <td class="px-2 pb-2 border border-gray-300">
                                        {{ Str::substr($data['departureCoreApiTrip']['gateClose'], 0, 2) . ':' . Str::substr($data['departureCoreApiTrip']['gateClose'], 2, 2) }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-2 pb-2 border border-gray-300">Rute Kepergian</td>
                                    <td class="px-2 pb-2 border border-gray-300">
                                        {{ $data['departureCoreApiTrip']['route']['name'] }}</td>
                                </tr>
                                <tr>
                                    <td class="px-2 pb-2 border border-gray-300">Pelabuhan keberangkatan</td>
                                    <td class="px-2 pb-2 border border-gray-300">
                                        {{ $data['departureCoreApiTrip']['route']['embarkationPort']['name'] }}</td>
                                </tr>
                                <tr>
                                    <td class="px-2 pb-2 border border-gray-300">Pelabuhan Tujuan</td>
                                    <td class="px-2 pb-2 border border-gray-300">
                                        {{ $data['departureCoreApiTrip']['route']['destinationPort']['name'] }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                @if ($data['returnCoreApiTrip'] != null)
                    <div class="">
                        <div class=" w-full px-5">
                            <h1 class="text-md font-bold">Data Kembali</h1>
                            <p class="text-[12px]">Berikut adalah data Kembali pelayaran</p>
                        </div>
                        <div class="w-full p-5 text-[12px]">
                            <div class="">
                                <table class="w-full border ">
                                    <tr>
                                        <td class="px-2 pb-2 border border-gray-300 pt-2">Tanggal Kembali</td>
                                        <td class="px-2 pb-2 border border-gray-300">
                                            {{ \Carbon\Carbon::parse($data['returnCoreApiTrip']['date'])->locale('id')->isoFormat('dddd, LL') }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-2 pb-2 border border-gray-300">Jam Keberangkatan</td>
                                        <td class="px-2 pb-2 border border-gray-300">
                                            {{ Str::substr($data['returnCoreApiTrip']['time'], 0, 2) . ':' . Str::substr($data['returnCoreApiTrip']['time'], 2, 2) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-2 pb-2 border border-gray-300">Gate open</td>
                                        <td class="px-2 pb-2 border border-gray-300">
                                            {{ Str::substr($data['returnCoreApiTrip']['gateOpen'], 0, 2) . ':' . Str::substr($data['returnCoreApiTrip']['gateOpen'], 2, 2) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-2 pb-2 border border-gray-300">Gate close</td>
                                        <td class="px-2 pb-2 border border-gray-300">
                                            {{ Str::substr($data['returnCoreApiTrip']['gateClose'], 0, 2) . ':' . Str::substr($data['returnCoreApiTrip']['gateClose'], 2, 2) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-2 pb-2 border border-gray-300">Rute Kembali</td>
                                        <td class="px-2 pb-2 border border-gray-300">
                                            {{ $data['returnCoreApiTrip']['route']['name'] }}</td>
                                    </tr>
                                    <tr>
                                        <td class="px-2 pb-2 border border-gray-300">Pelabuhan keberangkatan</td>
                                        <td class="px-2 pb-2 border border-gray-300">
                                            {{ $data['returnCoreApiTrip']['route']['embarkationPort']['name'] }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-2 pb-2 border border-gray-300">Pelabuhan Tujuan</td>
                                        <td class="px-2 pb-2 border border-gray-300">
                                            {{ $data['returnCoreApiTrip']['route']['destinationPort']['name'] }}
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif



                <div class="px-5 py-2  bg-sky-950 text-white">
                    <table class="w-full">
                        <tr>
                            <td class="py-2 font-bold text-lg uppercase">Confirmation Code</td>
                            <td class="py-2 font-bold text-lg uppercase"> {!! DNS2D::getBarcodeHTML($data['confirmationCode'], 'QRCODE', 5, 5,'white') !!}</td>
                        </tr>
                    </table>
                </div>
                <div class="mt-2 print:hidden">
                    <button
                        class="tombol-cetal-bukti-pembayaran-sindo w-full py-2 bg-sky-700 hover:bg-sky-800 font-bold text-white cursor-pointer ">Cetak
                        Bukti</button>
                </div>
            </div>
        </div>
    </div>
</x-client-layout>
